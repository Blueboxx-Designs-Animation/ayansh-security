<?php

namespace App\Http\Controllers;
 
use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
class CompanySettingController extends Controller
{
    public function index()
    {
        $settings = CompanySetting::first() ?: new CompanySetting();
        return view('company-settings.index', compact('settings'));
    }
 
    public function update(Request $request)
    {
        $settings = CompanySetting::first() ?: new CompanySetting();
 
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'address' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'gstin' => 'nullable|string',
            'pan' => 'nullable|string',
            'msme_no' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'account_no' => 'nullable|string',
            'ifsc_code' => 'nullable|string',
            'branch_name' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
 
        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('company', 'public');
        }
 
        if ($request->hasFile('signature')) {
            if ($settings->signature_path) {
                Storage::disk('public')->delete($settings->signature_path);
            }
            $validated['signature_path'] = $request->file('signature')->store('company', 'public');
        }
 
        $settings->fill($validated);
        $settings->save();
 
        return redirect()->back()->with('success', 'Company settings updated successfully.');
    }
}
