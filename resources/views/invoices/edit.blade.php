<x-app-layout>
    @section('title', 'Edit Tax Invoice')

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Edit Tax Invoice: {{ $invoice->invoice_no }}</h2>

                    <form action="{{ route('invoices.update', $invoice->id) }}" method="POST" id="invoiceForm">
                        @csrf
                        @method('PUT')
                        @if ($errors->any())
                            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                                <p class="font-bold">Please fix the following errors:</p>
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Header Information -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 bg-gray-50 p-6 rounded-xl border border-gray-100">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Invoice No</label>
                                <input type="text" name="invoice_no" value="{{ old('invoice_no', $invoice->invoice_no) }}" required class="w-full rounded-lg border-gray-300 @error('invoice_no') border-red-500 @enderror focus:ring-indigo-500 focus:border-indigo-500">
                                @error('invoice_no') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Invoice Date</label>
                                <input type="date" name="invoice_date" value="{{ $invoice->invoice_date->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Client</label>
                                <select name="client_id" required class="w-full rounded-lg border-gray-300 @error('client_id') border-red-500 @enderror focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                                    @endforeach
                                </select>
                                @error('client_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">MSME No</label>
                                <input type="text" name="msme_no" value="{{ $invoice->msme_no }}" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">Reverse Charge</label>
                                <select name="reverse_charge" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="1" {{ $invoice->reverse_charge ? 'selected' : '' }}>YES</option>
                                    <option value="0" {{ !$invoice->reverse_charge ? 'selected' : '' }}>NO</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">State Code</label>
                                <input type="text" name="state_code" value="{{ $invoice->state_code }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-1">State</label>
                                <input type="text" name="state" value="{{ $invoice->state }}" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <!-- Service Items Table -->
                        <div class="mb-8 overflow-x-auto">
                            <h3 class="text-lg font-bold mb-4 border-b pb-2"Service Items</h3>
                            <table class="min-w-full divide-y divide-gray-200" id="itemsTable">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase">Service Description</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-24">SAC</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-20">OUM/Days</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-20">Qty</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-28">Rate</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-32">Amount</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-24">S.Charge</th>
                                        <th class="px-2 py-3 text-left text-xs font-bold text-gray-500 uppercase w-32">Taxable Val</th>
                                        <th class="px-2 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="itemsBody">
                                    @foreach($invoice->items as $index => $item)
                                    <tr class="item-row">
                                        <td class="p-2">
                                            <textarea name="items[{{ $index }}][service_name]" rows="2" required class="w-full rounded-lg border-gray-300 text-sm">{{ $item->service_name }}</textarea>
                                        </td>
                                        <td class="p-2">
                                            <input type="text" name="items[{{ $index }}][sac]" value="{{ $item->sac }}" class="w-full rounded-lg border-gray-300 text-sm">
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][duty_oum]" value="{{ $item->duty_oum }}" class="w-full rounded-lg border-gray-300 text-sm duty-input">
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="1" name="items[{{ $index }}][qty_number]" value="{{ $item->qty_number }}" class="w-full rounded-lg border-gray-300 text-sm qty-input">
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][rate]" value="{{ $item->rate }}" class="w-full rounded-lg border-gray-300 text-sm rate-input">
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][amount]" value="{{ $item->amount }}" readonly class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm amount-input">
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][service_charge]" value="{{ $item->service_charge }}" class="w-full rounded-lg border-gray-300 text-sm scharge-input">
                                        </td>
                                        <td class="p-2">
                                            <input type="number" step="0.01" name="items[{{ $index }}][taxable_value]" value="{{ $item->taxable_value }}" readonly class="w-full rounded-lg border-gray-200 bg-gray-50 text-sm taxable-input">
                                        </td>
                                        <td class="p-2 text-center text-red-600">
                                            <button type="button" class="remove-row"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-4">
                                <button type="button" id="addRow" class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg font-bold border border-indigo-200 hover:bg-indigo-100 transition-colors">+ Add Item</button>
                            </div>
                        </div>

                        <!-- Summary & Totals -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 uppercase mb-2">Notes / Bank Details</label>
                                <textarea name="notes" rows="4" class="w-full rounded-lg border-gray-300">{{ $invoice->notes }}</textarea>
                            </div>
                            <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center text-gray-600">
                                        <span class="font-medium">Total Taxable Value:</span>
                                        <input type="number" step="0.01" name="total_taxable_amount" id="total_taxable" value="{{ $invoice->total_taxable_amount }}" readonly class="text-right font-bold w-40 bg-transparent border-none focus:ring-0">
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="flex flex-col">
                                            <label class="text-xs text-gray-500 font-bold uppercase">CGST (%)</label>
                                            <input type="number" step="0.01" name="cgst_rate" value="{{ $invoice->cgst_rate }}" class="tax-rate rounded-lg border-gray-300 text-sm">
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-xs text-gray-500 font-bold uppercase">CGST Amount</label>
                                            <input type="number" step="0.01" name="cgst_amount" value="{{ $invoice->cgst_amount }}" readonly class="tax-amount text-right rounded-lg border-gray-200 bg-white text-sm">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="flex flex-col">
                                            <label class="text-xs text-gray-500 font-bold uppercase">SGST (%)</label>
                                            <input type="number" step="0.01" name="sgst_rate" value="{{ $invoice->sgst_rate }}" class="tax-rate rounded-lg border-gray-300 text-sm">
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-xs text-gray-500 font-bold uppercase">SGST Amount</label>
                                            <input type="number" step="0.01" name="sgst_amount" value="{{ $invoice->sgst_amount }}" readonly class="tax-amount text-right rounded-lg border-gray-200 bg-white text-sm">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="flex flex-col">
                                            <label class="text-xs text-gray-500 font-bold uppercase">IGST (%)</label>
                                            <input type="number" step="0.01" name="igst_rate" value="{{ $invoice->igst_rate }}" class="tax-rate rounded-lg border-gray-300 text-sm">
                                        </div>
                                        <div class="flex flex-col">
                                            <label class="text-xs text-gray-500 font-bold uppercase">IGST Amount</label>
                                            <input type="number" step="0.01" name="igst_amount" value="{{ $invoice->igst_amount }}" readonly class="tax-amount text-right rounded-lg border-gray-200 bg-white text-sm">
                                        </div>
                                    </div>

                                    <div class="border-t pt-4 flex justify-between items-center text-indigo-700">
                                        <span class="text-lg font-black uppercase">Total Invoice Amount:</span>
                                        <input type="number" step="0.01" name="total_amount" id="final_total" value="{{ $invoice->total_amount }}" readonly class="text-right text-xl font-black w-48 bg-transparent border-none focus:ring-0">
                                    </div>

                                    <div class="pt-2">
                                        <label class="block text-xs text-gray-400 font-bold uppercase mb-1">Amount In Words</label>
                                        <input type="text" name="amount_in_words" id="amount_words" value="{{ $invoice->amount_in_words }}" readonly class="w-full text-xs bg-transparent border-none text-gray-500 italic p-0 focus:ring-0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-12 flex justify-end space-x-4">
                            <a href="{{ route('invoices.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-xl transition-colors">Cancel</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3 px-12 rounded-xl shadow-lg shadow-indigo-200 transition-all">Update Invoice</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let rowCount = {{ $invoice->items->count() }};

            // Add Row
            document.getElementById('addRow').addEventListener('click', function() {
                const body = document.getElementById('itemsBody');
                const newRow = document.querySelector('.item-row').cloneNode(true);
                
                // Clear inputs and update names
                newRow.querySelectorAll('input, textarea').forEach(input => {
                    const name = input.getAttribute('name');
                    input.setAttribute('name', name.replace(/\[\d+\]/, `[${rowCount}]`));
                    if(input.tagName === 'INPUT' && input.getAttribute('name').includes('[sac]')) {
                        // keep sac
                    } else if(input.tagName === 'INPUT' && input.getAttribute('name').includes('[service_charge]')) {
                        input.value = "0";
                    } else {
                        input.value = "";
                    }
                });

                body.appendChild(newRow);
                rowCount++;
                attachListeners(newRow);
                calculateAll();
            });

            // Ensure calculation before submit
            document.getElementById('invoiceForm').addEventListener('submit', function(e) {
                calculateAll();
            });

            // Remove Row
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-row')) {
                    const rows = document.querySelectorAll('.item-row');
                    if (rows.length > 1) {
                        e.target.closest('.item-row').remove();
                        calculateAll();
                    }
                }
            });

            function attachListeners(row) {
                row.querySelectorAll('.duty-input, .qty-input, .rate-input, .scharge-input').forEach(input => {
                    input.addEventListener('input', calculateAll);
                });
            }

            document.querySelectorAll('.item-row').forEach(row => attachListeners(row));
            
            // Tax listeners
            document.querySelectorAll('.tax-rate').forEach(input => {
                input.addEventListener('input', calculateAll);
            });

            function calculateAll() {
                let totalTaxable = 0;
                const rows = document.querySelectorAll('.item-row');

                rows.forEach(row => {
                    const duty = parseFloat(row.querySelector('.duty-input').value) || 0;
                    const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                    const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
                    const sCharge = parseFloat(row.querySelector('.scharge-input').value) || 0;

                    // Revised Logic:
                    let amount = 0;
                    if (duty > 0 && qty > 0) {
                        amount = duty * qty * rate;
                    } else if (duty > 0) {
                        amount = duty * rate;
                    } else if (qty > 0) {
                        amount = qty * rate;
                    }
                    
                    row.querySelector('.amount-input').value = amount.toFixed(2);
                    
                    const taxable = amount + sCharge;
                    row.querySelector('.taxable-input').value = taxable.toFixed(2);
                    
                    totalTaxable += taxable;
                });

                document.getElementById('total_taxable').value = totalTaxable.toFixed(2);

                let finalTotal = totalTaxable;
                const taxRates = document.querySelectorAll('.tax-rate');
                const taxAmounts = document.querySelectorAll('.tax-amount');

                taxRates.forEach((rateInput, index) => {
                    const rate = parseFloat(rateInput.value) || 0;
                    const amount = (totalTaxable * rate) / 100;
                    taxAmounts[index].value = amount.toFixed(2);
                    finalTotal += amount;
                });

                const roundedTotal = Math.round(finalTotal);
                document.getElementById('final_total').value = finalTotal.toFixed(2);
                document.getElementById('amount_words').value = (roundedTotal > 0 ? numberToWords(roundedTotal) + " ONLY" : "");
            }

            function numberToWords(num) {
                const a = ['', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE', 'SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN', 'ELEVEN', 'TWELVE', 'THIRTEEN', 'FOURTEEN', 'FIFTEEN', 'SIXTEEN', 'SEVENTEEN', 'EIGHTEEN', 'NINETEEN'];
                const b = ['', '', 'TWENTY', 'THIRTY', 'FORTY', 'FIFTY', 'SIXTY', 'SEVENTY', 'EIGHTY', 'NINETY'];

                if ((num = num.toString()).length > 9) return 'overflow';
                const n = ('000000000' + num).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
                if (!n) return ''; 
                let str = '';
                str += (n[1] != 0) ? (a[Number(n[1])] || b[n[1][0]] + ' ' + a[n[1][1]]) + ' CRORE ' : '';
                str += (n[2] != 0) ? (a[Number(n[2])] || b[n[2][0]] + ' ' + a[n[2][1]]) + ' LAKH ' : '';
                str += (n[3] != 0) ? (a[Number(n[3])] || b[n[3][0]] + ' ' + a[n[3][1]]) + ' THOUSAND ' : '';
                str += (n[4] != 0) ? (a[Number(n[4])] || b[n[4][0]] + ' ' + a[n[4][1]]) + ' HUNDRED ' : '';
                str += (n[5] != 0) ? ((str != '') ? 'AND ' : '') + (a[Number(n[5])] || b[n[5][0]] + ' ' + a[n[5][1]]) : '';
                return str.trim();
            }

            // Initial calculation
            calculateAll();
        });
    </script>
    @endpush
</x-app-layout>
