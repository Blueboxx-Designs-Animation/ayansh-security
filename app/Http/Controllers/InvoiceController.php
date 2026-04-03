<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('client')->latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = Client::where('status', 'Active')->orderBy('name')->get();
        return view('invoices.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|unique:invoices',
            'invoice_date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'msme_no' => 'nullable|string',
            'reverse_charge' => 'required|boolean',
            'state_code' => 'required|string',
            'state' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.service_name' => 'required|string',
            'items.*.sac' => 'nullable|string',
            'items.*.duty_oum' => 'nullable|string',
            'items.*.qty_number' => 'nullable|string',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.service_charge' => 'required|numeric|min:0',
            'items.*.taxable_value' => 'required|numeric|min:0',
            'total_taxable_amount' => 'required|numeric|min:0',
            'cgst_rate' => 'nullable|numeric|min:0',
            'cgst_amount' => 'nullable|numeric|min:0',
            'sgst_rate' => 'nullable|numeric|min:0',
            'sgst_amount' => 'nullable|numeric|min:0',
            'igst_rate' => 'nullable|numeric|min:0',
            'igst_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'amount_in_words' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $invoiceData = collect($validated)->except('items')->toArray();
            $invoice = Invoice::create($invoiceData);

            foreach ($validated['items'] as $item) {
                $invoice->items()->create($item);
            }

            return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
        });
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('client', 'items');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('items');
        $clients = Client::where('status', 'Active')->orderBy('name')->get();
        return view('invoices.edit', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|unique:invoices,invoice_no,' . $invoice->id,
            'invoice_date' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'msme_no' => 'nullable|string',
            'reverse_charge' => 'required|boolean',
            'state_code' => 'required|string',
            'state' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.service_name' => 'required|string',
            'items.*.sac' => 'nullable|string',
            'items.*.duty_oum' => 'nullable|string',
            'items.*.qty_number' => 'nullable|string',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.amount' => 'required|numeric|min:0',
            'items.*.service_charge' => 'required|numeric|min:0',
            'items.*.taxable_value' => 'required|numeric|min:0',
            'total_taxable_amount' => 'required|numeric|min:0',
            'cgst_rate' => 'nullable|numeric|min:0',
            'cgst_amount' => 'nullable|numeric|min:0',
            'sgst_rate' => 'nullable|numeric|min:0',
            'sgst_amount' => 'nullable|numeric|min:0',
            'igst_rate' => 'nullable|numeric|min:0',
            'igst_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'amount_in_words' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $invoice) {
            $invoiceData = collect($validated)->except('items')->toArray();
            $invoice->update($invoiceData);
            $invoice->items()->delete();

            foreach ($validated['items'] as $item) {
                $invoice->items()->create($item);
            }

            return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
        });
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}
