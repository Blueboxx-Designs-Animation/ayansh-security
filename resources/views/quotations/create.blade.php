<x-app-layout>
    @section('title', 'Quotations - Create')
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center mb-6">
                        <a href="{{ route('quotations.index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </a>
                        <h2 class="text-2xl font-bold text-gray-800">Add New Quotation</h2>
                    </div>

                    <form action="{{ route('quotations.store') }}" method="POST" id="quotation-form" class="space-y-6">
                        @csrf

                        <!-- Top Row: Ref No, Date, Category -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="q_no" :value="__('Ref No.')" />
                                <x-text-input id="q_no" type="text" class="mt-1 block w-full bg-gray-100"
                                    value="AISS/{{ date('Y') }}/{{ str_pad((\App\Models\Quotation::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT) }}"
                                    readonly />
                            </div>

                            <div>
                                <x-input-label for="date" :value="__('Effective/Quotation Date')" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                    :value="old('date', $quotation->date)" required />
                            </div>

                            <div>
                                <x-input-label for="type" :value="__('Quotation Category')" />
                                <select id="type" name="type"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required>
                                    <option value="commercial_b">Non-Compliance (Standard Table)</option>
                                    <option value="commercial_a">Compliance (Wage Breakdown Grid)</option>
                                    <option value="residencia">Residencia Lumpsum</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="client_name" :value="__('Select Client')" />
                                <select id="client_name" name="client_name"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required>
                                    <option value="" disabled selected>Select Client</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->name }}">{{ $client->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="standard-hours-label">
                                <x-input-label for="hours" :value="__('Standard Shift Hours')" />
                                <x-text-input id="hours" name="hours" type="text" class="mt-1 block w-full"
                                    :value="old('hours', $quotation->hours)" placeholder="e.g. 12 HOURS" />
                            </div>
                        </div>

                        <!-- 1. Standard Items Table (Non-Compliance) -->
                        <div id="standard-items" class="border-t pt-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-700">Services/Items Table</h3>
                                <button type="button" onclick="addItem()"
                                    class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">+ Add
                                    Row</button>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg overflow-x-auto">
                                <table class="w-full text-left" id="items-table">
                                    <thead>
                                        <tr class="text-xs uppercase font-bold text-gray-600 border-b">
                                            <th class="pb-2 w-16">SR</th>
                                            <th class="pb-2 min-w-[250px]">Description</th>
                                            <th class="pb-2 w-40">Rate/Guard</th>
                                            <th class="pb-2 w-48">Remark</th>
                                            <th class="pb-2 w-10"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="items-body" class="divide-y divide-gray-200"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 2. Compliance Wage Grid (Compliance Only) -->
                        <div id="compliance-grid" class="hidden border-t pt-6 space-y-6">
                            <div class="flex justify-between items-center bg-gray-50 p-4 rounded-lg">
                                <h3 class="text-lg font-bold text-indigo-700">Wage Breakdown Settings</h3>
                                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded">Compliance
                                    Quotation Features</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-blue-50/50 p-4 rounded-lg">
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label for="wage_period" :value="__('Wage Period (Dynamic)')" />
                                    <x-text-input name="items[wage_period]" type="text" class="mt-1 block w-full"
                                        :value="old('items.wage_period', '1ST APRIL 2025 TO 30 SEPTEMBER 2025')" />
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label for="wage_zone" :value="__('Zone/Compliance Info')" />
                                    <x-text-input name="items[wage_zone]" type="text" class="mt-1 block w-full"
                                        :value="old('items.wage_zone', 'ZONE-II (ESIC:-12 HRS)')" />
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label for="contact_person" :value="__('Contact Person')" />
                                    <x-text-input name="items[contact_person]" type="text" class="mt-1 block w-full"
                                        placeholder="Mr. Name" />
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <x-input-label for="contact_number" :value="__('Contact Number')" />
                                    <x-text-input name="items[contact_number]" type="text" class="mt-1 block w-full"
                                        placeholder="+91-XXXXX-XXXXX" />
                                </div>
                            </div>

                            <!-- Role Column Selection -->
                            <div>
                                <x-input-label :value="__('Select Target Roles (Columns to Show)')" />
                                <div
                                    class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-2 bg-white border border-gray-200 p-4 rounded-md">
                                    @php
                                        $availableRoles = [
                                            'gunman' => 'Gun man',
                                            'sup' => 'Security Supervisor',
                                            'guard' => 'Security Guard',
                                            'lady' => 'Lady Guard',
                                            'bouncer' => 'Bouncer'
                                        ];
                                        $defaultSelected = ['sup', 'guard', 'lady'];
                                    @endphp
                                    @foreach($availableRoles as $key => $label)
                                        <label class="flex items-center space-x-2 cursor-pointer group">
                                            <input type="checkbox" name="items[selected_roles][]" value="{{ $key }}"
                                                class="role-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                {{ in_array($key, $defaultSelected) ? 'checked' : '' }}
                                                onchange="toggleWageColumns()">
                                            <span
                                                class="text-sm font-medium text-gray-700 group-hover:text-indigo-600">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="overflow-x-auto shadow ring-1 ring-black ring-opacity-5 rounded-lg">
                                <table class="w-full border-collapse" id="compliance-table">
                                    <thead>
                                        <tr
                                            class="bg-gray-100 text-[10px] font-bold uppercase text-center text-gray-700">
                                            <th class="p-2 border border-blue-200 w-10">SR</th>
                                            <th class="p-2 border border-blue-200 text-left min-w-[200px]">Description
                                            </th>
                                            @foreach($availableRoles as $rKey => $rLabel)
                                                <th
                                                    class="p-2 border border-blue-200 role-col role-{{ $rKey }} {{ !in_array($rKey, $defaultSelected) ? 'hidden' : '' }}">
                                                    {{ $rLabel }}<br>(12H 30/31D)</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $rowLabels = [
                                                "MINIMUM WAGES PER DAY",
                                                "MINIMUM WAGES FOR 8 HRS.",
                                                "WAGES FOR 4 HRS.",
                                                "SPECIAL ALLOWANCE",
                                                "REMOTE AREA ALLOWANCE",
                                                "SUB TOTAL ( A)",
                                                "P.F. @ 13% OF MINIMUM WAGES 26DAYS",
                                                "ESIC @3.25 % OFSUB TOTAL A",
                                                "Bonus @ 8.33% on minimum wages 26 Days",
                                                "Leavy salary @5% on minimum wages 26",
                                                "SUB TOTAL ( B )",
                                                "UNIFORMS",
                                                "ACCOMANDATION",
                                                "TRAINING COST",
                                                "SUB TOTAL ( C)",
                                                "GRAND TOTAL(A+B+C)",
                                                "SERVICE CHARGES @ 8 % OF SUB TOTAL \"A\"",
                                                "GROSS TOTAL",
                                                "RATE PER DAY"
                                            ];
                                            $totalIndices = [5, 6, 7, 8, 9, 10, 14, 15, 16, 17, 18]; // Rows to be readonly/auto-calculated
                                        @endphp
                                        @foreach($rowLabels as $i => $label)
                                            <tr
                                                class="{{ in_array($i + 1, [6, 11, 15, 16, 18, 19]) ? 'bg-indigo-50/50 font-bold' : '' }} group hover:bg-white transition-colors">
                                                <td class="p-1 border border-gray-200 text-center text-xs text-gray-500">
                                                    {{ $i + 1 }}</td>
                                                <td class="p-2 border border-gray-200 text-xs text-gray-800">{{ $label }}
                                                </td>
                                                @foreach(['gunman', 'sup', 'guard', 'lady', 'bouncer'] as $rKey)
                                                    <td
                                                        class="p-0 border border-gray-200 role-col role-{{ $rKey }} {{ !in_array($rKey, $defaultSelected) ? 'hidden' : '' }}">
                                                        <input type="text" name="items[rows][{{ $i }}][{{ $rKey }}]"
                                                            data-index="{{ $i }}" data-role="{{ $rKey }}"
                                                            oninput="calculateWageRow('{{ $rKey }}')"
                                                            class="wage-input w-full text-xs p-2 border-0 bg-transparent focus:ring-0 text-center text-gray-900 {{ in_array($i, $totalIndices) ? 'bg-gray-50' : '' }}"
                                                            {{ in_array($i, $totalIndices) ? 'readonly' : '' }} placeholder="-">
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Compliance Specific Text Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <x-input-label for="terms_compliance" :value="__('Custom Terms & Conditions (Compliance Only)')" />
                                    <textarea id="terms_compliance" name="items[custom_terms]"
                                        class="mt-1 block w-full border-gray-300 rounded-md text-sm" rows="10">I) Applicable GST under RCM (Reverse charges mechanism).
II) Payment within 10 days from the date of submission of invoice/Billing.
III) Bonus reimbust annually subject to feasibility.</textarea>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <x-input-label for="our_commitment" :value="__('Our Commitment (Compliance Only)')" />
                                    <textarea id="our_commitment" name="items[our_commitment]"
                                        class="mt-1 block w-full border-gray-300 rounded-md text-sm" rows="10">i) Age group 21-50 Years.
ii) Qualification - 10th for guard & 12th pass for supervisor.
iii) Height - 5.6" and above.
iv) Experience 02 years and more.
v) Uniform set will be provided by AISS.
vi) Compulsory 03 to 04 Night Check per month.
vii) Two monthly training.
viii) Regular day visit.
ix) Stick & Touch will also be provided to our Guards.</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- General Fields -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t pt-6">
                            <div>
                                <x-input-label for="total_amount" :value="__('Final Grand Total (₹)')" />
                                <x-text-input id="total_amount" name="total_amount" type="number" step="1"
                                    class="mt-1 block w-full" placeholder="0" />
                            </div>
                        </div>

                        <div id="standard-terms-box" class="border-t pt-6">
                            <x-input-label for="terms_and_conditions" :value="__('Global Terms & Conditions')" />
                            <textarea id="terms_and_conditions" name="terms_and_conditions"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm"
                                rows="8">{{ $quotation->terms_and_conditions }}</textarea>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button class="ml-3">{{ __('Generate Quotation') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Category Toggles
            document.getElementById('type').addEventListener('change', function () {
                const isCompliance = this.value === 'commercial_a';
                document.getElementById('compliance-grid').classList.toggle('hidden', !isCompliance);
                document.getElementById('standard-items').classList.toggle('hidden', isCompliance);
                document.getElementById('standard-hours-label').classList.toggle('hidden', isCompliance);
                document.getElementById('standard-terms-box').classList.toggle('hidden', isCompliance);
            });

            // Wage Column Visibility
            function toggleWageColumns() {
                const checkboxes = document.querySelectorAll('.role-checkbox');
                checkboxes.forEach(cb => {
                    const roleKey = cb.value;
                    const columns = document.querySelectorAll(`.role-${roleKey}`);
                    columns.forEach(col => { col.classList.toggle('hidden', !cb.checked); });
                });
                updateMainTotal();
            }

            // Auto-Calculation Logic (COMPLIANCE ONLY)
            function calculateWageRow(role) {
                const getVal = (idx) => parseFloat(document.querySelector(`input[data-index="${idx}"][data-role="${role}"]`).value) || 0;
                const setVal = (idx, val) => {
                    const input = document.querySelector(`input[data-index="${idx}"][data-role="${role}"]`);
                    input.value = val.toFixed(2);
                };

                // Auto-fill Row 1 (8 HR) from Row 0 (PER DAY)
                const row0Value = document.querySelector(`input[data-index="0"][data-role="${role}"]`).value;
                const row1Input = document.querySelector(`input[data-index="1"][data-role="${role}"]`);
                if (row0Value) {
                    row1Input.value = row0Value;
                }

                // 1. Calculate SUB TOTAL A (Rows 0, 2, 3, 4 - Exclude Row 1)
                let subA = getVal(0) + getVal(2) + getVal(3) + getVal(4);
                setVal(5, subA);

                // 2. Calculate Deductions & Sub B
                let minWage = getVal(1); // Row 1: Min Wage for 8 Hrs
                let pf = (minWage * 26) * 0.13;
                let esic = subA * 0.0325;
                let bonus = (minWage * 26) * 0.0833;
                let leavy = (minWage * 26) * 0.05;

                setVal(6, pf);
                setVal(7, esic);
                setVal(8, bonus);
                setVal(9, leavy);

                let subB = pf + esic + bonus + leavy;
                setVal(10, subB);

                // 3. Sub Total C (Uniform, Acc, Training)
                let subC = getVal(11) + getVal(12) + getVal(13);
                setVal(14, subC);

                // 4. Grand Totals
                let grandTotal = subA + subB + subC;
                setVal(15, grandTotal);

                let serviceCharge = subA * 0.08;
                setVal(16, serviceCharge);

                let grossTotal = grandTotal + serviceCharge;
                setVal(17, grossTotal);

                // 5. Rate Per Day (Client Formula: Wage / 16.45)
                let ratePerDay = getVal(0) / 16.45;
                setVal(18, ratePerDay);

                // Update main Total Amount field if this is the primary role (e.g. guard or sup if checked)
                updateMainTotal();
            }

            function updateMainTotal() {
                let runningSum = 0;
                const roles = ['gunman', 'sup', 'guard', 'lady', 'bouncer'];
                roles.forEach(role => {
                    const checkbox = document.querySelector(`.role-checkbox[value="${role}"]`);
                    if (checkbox && checkbox.checked) {
                        const gross = parseFloat(document.querySelector(`input[data-index="17"][data-role="${role}"]`).value) || 0;
                        runningSum += gross;
                    }
                });
                document.getElementById('total_amount').value = Math.round(runningSum);
            }

            // Standard Table logic
            let itemCount = 0;
            function addItem(desc = '', rate = '', remark = '') {
                itemCount++;
                const tbody = document.getElementById('items-body');
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="py-3 px-1 text-sm font-medium text-gray-500 item-sr">${itemCount}</td>
                    <td class="py-3 px-1"><input type="text" name="items[${itemCount}][description]" value="${desc}" class="w-full text-sm border-gray-300 rounded" required></td>
                    <td class="py-3 px-1"><input type="text" name="items[${itemCount}][rate]" value="${rate}" class="w-full text-sm border-gray-300 rounded"></td>
                    <td class="py-3 px-1"><input type="text" name="items[${itemCount}][remark]" value="${remark}" class="w-full text-sm border-gray-300 rounded"></td>
                    <td class="py-3 px-1 text-right"><button type="button" onclick="this.closest('tr').remove();" class="text-red-400 hover:text-red-600">&times;</button></td>
                `;
                tbody.appendChild(tr);
            }

            window.onload = () => { if (document.getElementById('type').value !== 'commercial_a') { addItem('SECURITY GUARD (CIVIL)', '13000', 'LOCAL GUARD'); } };
        </script>
    @endpush
</x-app-layout>