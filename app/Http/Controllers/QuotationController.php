<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::latest()->get();
        return view('quotations.index', compact('quotations'));
    }

    public function create()
    {
        $clients = \App\Models\Client::where('status', 'Active')->orderBy('name')->get();
        $termsLibrary = \App\Models\Term::orderBy('title')->get();

        // Default notes
        $defaultNotes = "1) Weekly one night visit and 2 day visit by our supervisors.\n" .
            "2) We provide guards with complete uniform along with Torch and Stick.\n" .
            "3) Payment should be made on or before 5th of the succeeding month.\n" .
            "4) GST will be Extra.\n" .
            "5) Any other taxes are in client scope.\n" .
            "6) We do not accept any deductions in the total bill amount on account of penalty or charges. Kindly pay the full bill amount.\n" .
            "7) 1-month Prior notice is necessary before changing our agency.\n" .
            "8) Please read our company terms and conditions carefully.\n" .
            "9) Age limit 35 years to 50 years";

        $quotation = new Quotation([
            'date' => now()->format('Y-m-d'),
            'terms_and_conditions' => $defaultNotes,
            'hours' => '12 HOURS'
        ]);

        return view('quotations.create', compact('clients', 'termsLibrary', 'quotation'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'type' => 'required|string|in:commercial_a,commercial_b,residencia',
            'hours' => 'required|string|max:255',
            'date' => 'required|date',
            'total_amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'terms_and_conditions' => 'nullable|string',
            'items' => 'nullable|array',
        ]);

        Quotation::create($validated);

        return redirect()->route('quotations.index')->with('success', 'Quotation created successfully.');
    }

    public function edit(\App\Models\Quotation $quotation)
    {
        $clients = \App\Models\Client::where('status', 'Active')->orderBy('name')->get();
        $termsLibrary = \App\Models\Term::orderBy('title')->get();
        return view('quotations.edit', compact('quotation', 'clients', 'termsLibrary'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'type' => 'required|string|in:commercial_a,commercial_b,residencia',
            'hours' => 'nullable|string|max:255',
            'date' => 'required|date',
            'total_amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'terms_and_conditions' => 'nullable|string',
            'status' => 'nullable|string|in:Pending,Approved,Rejected',
            'items' => 'nullable|array',
        ]);

        $quotation->update(array_filter($validated, fn($value) => !is_null($value)));

        return redirect()->route('quotations.index')->with('success', 'Quotation updated successfully.');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();
        return redirect()->route('quotations.index')->with('success', 'Quotation deleted successfully.');
    }
    public function pdf(Quotation $quotation)
    {
        $company = \App\Models\CompanySetting::first();
        $client = \App\Models\Client::where('name', $quotation->client_name)->first();

        $view = ($quotation->type === 'commercial_a') ? 'quotations.pdf_compliance' : 'quotations.pdf';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, compact('quotation', 'company', 'client'));

        return $pdf->stream('Quotation-' . $quotation->id . '.pdf');
    }
}
