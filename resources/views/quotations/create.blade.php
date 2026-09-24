<x-app-layout>
    @section('title', 'Quotations - Create')
    <style>
        .no-spinner::-webkit-inner-spin-button, 
        .no-spinner::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
        .no-spinner {
            -moz-appearance: textfield;
        }
    </style>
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
                        @php
                            $availableRoles = [
                                'gunman' => 'Gun man',
                                'sup' => 'Security Supervisor',
                                'guard' => 'Security Guard',
                                'lady' => 'Lady Guard',
                                'bouncer' => 'Bouncer'
                            ];
                        @endphp

                        <!-- Top Row: Ref No, Date -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="q_no" :value="__('Ref No.')" />
                                @php
                                    $currentYear = date('Y');
                                    $nextSeq = \App\Models\Quotation::whereYear('date', $currentYear)->max('sequence_number') ?? 0;
                                    $nextSeq++;
                                @endphp
                                <x-text-input id="q_no" type="text" class="mt-1 block w-full bg-gray-100"
                                    value="AISS/{{ $currentYear }}/{{ str_pad($nextSeq, 4, '0', STR_PAD_LEFT) }}"
                                    readonly />
                            </div>

                            <div>
                                <x-input-label for="date" :value="__('Effective/Quotation Date')" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                    :value="old('date', $quotation->date)" required />
                            </div>
                        </div>

                        <!-- Category & Type Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label :value="__('Quotation Category')" />
                                <div class="flex items-center gap-6 mt-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="category" value="company" id="category_company"
                                            class="text-indigo-600 focus:ring-indigo-500 border-gray-300"
                                            {{ old('category', 'company') === 'company' ? 'checked' : '' }}>
                                        <span class="text-sm font-bold text-gray-700 group-hover:text-indigo-600 uppercase tracking-wide">
                                            <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                            Company
                                        </span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="category" value="local" id="category_local"
                                            class="text-emerald-600 focus:ring-emerald-500 border-gray-300"
                                            {{ old('category') === 'local' ? 'checked' : '' }}>
                                        <span class="text-sm font-bold text-gray-700 group-hover:text-emerald-600 uppercase tracking-wide">
                                            <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            Local
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <x-input-label for="type" :value="__('Quotation Type')" />
                                <select id="type" name="type"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required>
                                    <option value="commercial_b" data-categories="company,local">Non-Compliance (Standard Table)</option>
                                    <option value="commercial_a" data-categories="company">Compliance (Wage Breakdown Grid)</option>
                                    
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="client_name" :value="__('Select Client')" />
                                <div class="flex items-center gap-2 mt-1">
                                    <div x-data="{
                                            open: false,
                                            search: '',
                                            selected: '',
                                            options: [
                                                @foreach($clients as $client)
                                                '{{ addslashes($client->name) }}',
                                                @endforeach
                                            ],
                                            get filteredOptions() {
                                                if (this.search === '') {
                                                    return this.options;
                                                }
                                                return this.options.filter(i => i.toLowerCase().includes(this.search.toLowerCase()));
                                            }
                                        }" 
                                        @client-added.window="if(!options.includes($event.detail)) options.push($event.detail); selected = $event.detail;"
                                        class="relative w-full">
                                        
                                        <input type="hidden" name="client_name" id="client_name" x-model="selected" required>
                                        
                                        <div @click="open = true; $nextTick(() => $refs.searchInput.focus())" @click.away="open = false" 
                                             class="block w-full border border-gray-300 focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500 rounded-md shadow-sm bg-white cursor-text px-3 py-2 flex justify-between items-center h-[42px]">
                                            <input type="text" x-model="search" x-show="open" 
                                                   class="border-0 p-0 w-full focus:ring-0 text-sm" 
                                                   placeholder="Search client..." x-ref="searchInput">
                                            <span x-show="!open" x-text="selected === '' ? 'Select Client' : selected" class="text-gray-700 text-sm truncate w-full" :class="{'text-gray-400': selected === ''}"></span>
                                            
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>

                                        <div x-show="open" x-transition 
                                             class="absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-auto" style="display: none;">
                                            <template x-for="option in filteredOptions" :key="option">
                                                <div @click="selected = option; open = false; search = ''" 
                                                     class="px-4 py-2 text-sm cursor-pointer hover:bg-indigo-50 hover:text-indigo-600"
                                                     :class="{'bg-indigo-50 text-indigo-600 font-semibold': selected === option}">
                                                    <span x-text="option"></span>
                                                </div>
                                            </template>
                                            <div x-show="filteredOptions.length === 0" class="px-4 py-2 text-sm text-gray-500 italic">No clients found</div>
                                        </div>
                                    </div>
                                    <button type="button" onclick="openClientModal()"
                                        class="flex-shrink-0 p-2.5 bg-indigo-600 text-white rounded-md hover:bg-slate-900 transition-all shadow-sm"
                                        title="Add New Client">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div id="standard-hours-label">
                                <x-input-label for="hours" :value="__('Standard Shift Hours')" />
                                <x-text-input id="hours" name="hours" type="text" class="mt-1 block w-full"
                                    :value="old('hours', $quotation->hours)" placeholder="e.g. 12 HOURS" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="contact_person" :value="__('Contact Person')" />
                                <x-text-input id="contact_person" name="contact_person" type="text"
                                    class="mt-1 block w-full" :value="old('contact_person', $quotation->contact_person)"
                                    placeholder="Mr. Name" />
                            </div>

                            <div>
                                <x-input-label for="contact_phone" :value="__('Contact Number')" />
                                <x-text-input id="contact_phone" name="contact_phone" type="text"
                                    class="mt-1 block w-full" :value="old('contact_phone', $quotation->contact_phone)"
                                    placeholder="+91-XXXXX-XXXXX" />
                            </div>
                        </div>

                        <!-- 1. Standard Items Table (Non-Compliance) -->
                        <div id="standard-items" class="border-t pt-6">
                            <div class="mb-6">
                                <x-input-label :value="__('Quick Select Roles (Adds to Table)')" />
                                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-2 bg-white border border-gray-200 p-4 rounded-md shadow-sm">
                                    @foreach($availableRoles as $key => $label)
                                        <label class="flex items-center space-x-2 cursor-pointer group">
                                            <input type="checkbox" data-role="{{ $key }}"
                                                class="nc-role-checkbox rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                                                onchange="toggleNonComplianceRole(this)">
                                            <span class="text-sm font-medium text-gray-700 group-hover:text-amber-600">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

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

                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 bg-blue-50/50 p-4 rounded-lg">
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
                                <div class="col-span-1">
                                    <x-input-label for="working_days" :value="__('Working Days')" />
                                    <select name="items[working_days]" id="working_days" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="recalculateAll()">
                                        <option value="26">26 Days</option>
                                        <option value="30">30 Days</option>
                                        <option value="30.42">30.42 Days</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Role Column Selection -->
                            <div>
                                <x-input-label :value="__('Select Target Roles (Columns to Show)')" />
                                <div
                                    class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-2 bg-white border border-gray-200 p-4 rounded-md">
                                    @php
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
                                                    {{ $rLabel }}<br>(12H 30/31D)
                                                </th>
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
                                                "SERVICE CHARGES @ <input type='number' name='items[service_charge_pct]' value='8' step='0.01' oninput='recalculateAll()' onwheel='this.blur()' class='w-10 p-0 border-0 bg-transparent focus:ring-0 text-xs font-bold text-indigo-700 underline underline-offset-2 no-spinner' style='width: 35px;'> % OF SUB TOTAL \"A\"",
                                                "GROSS TOTAL",
                                                "RATE PER DAY"
                                            ];
                                            $totalIndices = [5, 10, 14, 15, 16, 17]; // Subtotal and Grand total indices (Readonly)
                                        @endphp
                                        @foreach($rowLabels as $i => $label)
                                            <tr
                                                class="{{ in_array($i + 1, [6, 11, 15, 16, 17, 18, 19, 20]) ? 'bg-indigo-50/50 font-bold' : '' }} group hover:bg-white transition-colors">
                                                <td class="p-1 border border-gray-200 text-center text-xs text-gray-500">
                                                    {{ $i + 1 }}
                                                </td>
                                                <td class="p-2 border border-gray-200 text-xs text-gray-800">{!! $label !!}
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
                        </div>

                        <div id="standard-terms-box" class="border-t pt-6">
                            <x-input-label for="terms_and_conditions" :value="__('Global Terms & Conditions')" />
                            <textarea id="terms_and_conditions" name="terms_and_conditions"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm font-sans"
                                rows="12">{{ $quotation->terms_and_conditions ?? old('terms_and_conditions') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button class="ml-3">{{ __('Generate Quotation') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Add Client Modal -->
    <div id="quick-client-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-300">
            <div class="bg-indigo-600 p-6 flex justify-between items-center text-white">
                <h3 class="text-lg font-black uppercase tracking-widest">New Site Client</h3>
                <button type="button" onclick="closeClientModal()"
                    class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            <form id="quick-client-form" class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Company / Entity Name</label>
                        <input type="text" id="new_client_name" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold" placeholder="e.g. Reliance Group" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">GST No</label>
                        <input type="text" id="new_client_gst_no" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold" placeholder="Optional">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email Address</label>
                        <input type="email" id="new_client_email" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold" placeholder="Optional">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Primary Phone</label>
                        <input type="text" id="new_client_phone" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold" placeholder="+91">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Bill Period (Calendar)</label>
                    <input type="date" id="new_client_bill_period" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Full Site Address</label>
                    <textarea id="new_client_address" class="w-full border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold" rows="3" placeholder="Street, Area, City..."></textarea>
                </div>

                <div class="pt-2">
                    <button type="button" id="save-client-btn" onclick="saveQuickClient()"
                        class="w-full bg-slate-900 text-white rounded-xl py-4 font-black uppercase tracking-widest text-xs hover:bg-indigo-600 transition-all shadow-lg active:scale-[0.98]">
                        Save Client
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
            <script>
                function openClientModal() {
                    document.getElementById('quick-client-modal').classList.remove('hidden');
                    document.getElementById('quick-client-modal').classList.add('flex');
                }

                function closeClientModal() {
                    document.getElementById('quick-client-modal').classList.add('hidden');
                    document.getElementById('quick-client-modal').classList.remove('flex');
                }

                async function saveQuickClient() {
                    const name = document.getElementById('new_client_name').value;
                    const address = document.getElementById('new_client_address').value;
                    const phone = document.getElementById('new_client_phone').value;
                    const email = document.getElementById('new_client_email').value;
                    const gst_no = document.getElementById('new_client_gst_no').value;
                    const bill_period = document.getElementById('new_client_bill_period').value;
                    const btn = document.getElementById('save-client-btn');

                    if (!name) { alert('Client name is required'); return; }

                    btn.disabled = true;
                    btn.innerHTML = 'Saving...';

                    try {
                        const response = await fetch("{{ route('clients.store-ajax') }}", {
                            method: 'POST',
                            headers: {
                                'Header': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ name, address, phone, email, gst_no, bill_period })
                        });

                        const data = await response.json();

                        if (data.success) {
                            const select = document.getElementById('client_name');
                            if (select && select.tagName === 'SELECT') {
                                const option = new Option(data.name, data.name);
                                select.add(option);
                                select.value = data.name;
                            } else {
                                window.dispatchEvent(new CustomEvent('client-added', { detail: data.name }));
                            }
                            closeClientModal();
                            document.getElementById('quick-client-form').reset();
                        } else {
                            // Collect validation errors
                            let errorMsg = 'Error saving client: ';
                            if (data.errors) {
                                errorMsg += Object.values(data.errors).flat().join(', ');
                            } else {
                                errorMsg += data.message || 'Unknown error';
                            }
                            alert(errorMsg);
                        }
                    } catch (err) {
                        console.error(err);
                        alert('Network error - check console for details');
                    } finally {
                        btn.disabled = false;
                        btn.innerHTML = 'Save Client';
                    }
                }

                const stdNotes = `1) Weekly one night visit and 2 day visit by our supervisors.
        2) We provide guards with complete uniform along with Torch and Stick.
        3) Payment should be made on or before 5th of the succeeding month.
        4) GST will be Extra.
        5) Any other taxes are in client scope.
        6) We do not accept any deductions in the total bill amount on account of penalty or charges. Kindly pay the full bill amount.
        7) 1-month Prior notice is necessary before changing our agency.
        8) Please read our company terms and conditions carefully.
        9) Age limit 35 years to 50 years`;

                const compNotes = `I) Applicable GST under RCM (Reverse charges mechanism).
        II) Payment within 10 days from the date of submission of invoice/Billing.
        III) Bonus reimbust annually subject to feasibility.`;

                // Category Filtering for Type Options
                function filterTypeOptions() {
                    const category = document.querySelector('input[name="category"]:checked').value;
                    const typeSelect = document.getElementById('type');
                    const options = typeSelect.querySelectorAll('option');
                    let firstVisible = null;
                    let currentSelectedStillVisible = false;

                    options.forEach(opt => {
                        const allowedCats = opt.getAttribute('data-categories') ? opt.getAttribute('data-categories').split(',') : [];
                        if (allowedCats.includes(category)) {
                            opt.style.display = 'block';
                            opt.disabled = false;
                            if (!firstVisible) firstVisible = opt;
                            if (opt.value === typeSelect.value) currentSelectedStillVisible = true;
                        } else {
                            opt.style.display = 'none';
                            opt.disabled = true;
                        }
                    });

                    // If current selection is hidden, switch to first visible
                    if (!currentSelectedStillVisible && firstVisible) {
                        typeSelect.value = firstVisible.value;
                        typeSelect.dispatchEvent(new Event('change'));
                    }
                }

                document.querySelectorAll('input[name="category"]').forEach(radio => {
                    radio.addEventListener('change', filterTypeOptions);
                });

                // Initial filter run
                document.addEventListener('DOMContentLoaded', filterTypeOptions);

                // Category Toggles
                document.getElementById('type').addEventListener('change', function () {
                    const isCompliance = this.value === 'commercial_a';
                    document.getElementById('compliance-grid').classList.toggle('hidden', !isCompliance);
                    document.getElementById('standard-items').classList.toggle('hidden', isCompliance);
                    document.getElementById('standard-hours-label').classList.toggle('hidden', isCompliance);
                    document.getElementById('standard-terms-box').classList.toggle('hidden', isCompliance);

                    // Switch default text if not manually edited
                    if (isCompliance) {
                        const ct = document.getElementById('terms_compliance');
                        if (!ct.dataset.edited) ct.value = compNotes;
                    } else {
                        const st = document.getElementById('terms_and_conditions');
                        if (!st.dataset.edited) st.value = stdNotes;
                    }
                });

                // Mark as edited so we don't overwrite user changes
                document.getElementById('terms_and_conditions').addEventListener('input', function () { this.dataset.edited = true; });
                document.getElementById('terms_compliance').addEventListener('input', function () { this.dataset.edited = true; });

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
                    const activeInput = document.activeElement;
                    const activeIdx = (activeInput && activeInput.hasAttribute('data-index')) ? parseInt(activeInput.dataset.index) : null;
                    const drivers = [0, 1, 2, 3, 4, 11, 12, 13];
                    const isDriverChange = activeIdx === null || drivers.includes(activeIdx);

                    const getVal = (idx) => parseFloat(document.querySelector(`input[data-index="${idx}"][data-role="${role}"]`).value) || 0;
                    const setVal = (idx, val) => {
                        const input = document.querySelector(`input[data-index="${idx}"][data-role="${role}"]`);
                        if (!input) return;

                        const isSubtotal = [5, 10, 14, 15, 16, 17].includes(idx);
                        
                        // Rule: Subtotals always update. Intermediates only update if a driver field was changed.
                        // Also never overwrite the field currently being changed by the user.
                        if (isSubtotal || (isDriverChange && input !== activeInput)) {
                            input.value = val.toFixed(2);
                        }
                    };

                    // Auto-fill Row 1 (Monthly) from Row 0 (PER DAY)
                    const row0Input = document.querySelector(`input[data-index="0"][data-role="${role}"]`);
                    const row0Value = parseFloat(row0Input.value) || 0;
                    const row1Input = document.querySelector(`input[data-index="1"][data-role="${role}"]`);
                    const row2Input = document.querySelector(`input[data-index="2"][data-role="${role}"]`);
                    const row3Input = document.querySelector(`input[data-index="3"][data-role="${role}"]`);
                    const workingDays = parseFloat(document.getElementById('working_days')?.value) || 26;
                    
                    if (row0Input === activeInput || activeIdx === null) {
                        row1Input.value = (row0Value * workingDays).toFixed(2);
                        row2Input.value = (parseFloat(row1Input.value) / 2).toFixed(2);
                        row3Input.value = (row0Value * 1.5 * 4).toFixed(2);
                    }

                    // 1. Calculate SUB TOTAL A (Row 1 + Row 2 + Row 3 + Row 4)
                    let subA_calc = getVal(1) + getVal(2) + getVal(3) + getVal(4);
                    setVal(5, subA_calc);
                    let subA = getVal(5); 

                    // 2. Calculate Deductions & Sub B
                    let minWageMonthly = getVal(1); 
                    setVal(6, minWageMonthly * 0.13); // PF
                    setVal(7, subA * 0.0325);         // ESIC
                    setVal(8, minWageMonthly * 0.0833); // Bonus
                    setVal(9, minWageMonthly * 0.05);   // Leave

                    let subB = getVal(6) + getVal(7) + getVal(8) + getVal(9);
                    setVal(10, subB);

                    // 3. Sub Total C (Uniform, Acc, Training)
                    let subC = getVal(11) + getVal(12) + getVal(13);
                    setVal(14, subC);

                    let grandTotal = getVal(5) + getVal(10) + getVal(14);
                    setVal(15, grandTotal);

                    const scInput = document.querySelector('input[name="items[service_charge_pct]"]');
                    const scPct = scInput ? (parseFloat(scInput.value) || 0) : 8;
                    setVal(16, getVal(5) * (scPct / 100)); // Dynamic Service Charge

                    let grossTotal = getVal(15) + getVal(16);
                    setVal(17, grossTotal);

                    // 5. Rate Per Day (Formula: Gross Total / 30.42)
                    setVal(18, getVal(17) / 30.42);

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
                    const totalEl = document.getElementById('total_amount');
                    if (totalEl) {
                        totalEl.value = Math.round(runningSum);
                    }
                }

                // Standard Table logic
                let itemCount = 0;
                function addItem(desc = '', rate = '', remark = '', roleKey = '') {
                    itemCount++;
                    const tbody = document.getElementById('items-body');
                    const tr = document.createElement('tr');
                    tr.dataset.role = roleKey;
                    tr.innerHTML = `
                            <td class="py-3 px-1 text-sm font-medium text-gray-500 item-sr">${itemCount}</td>
                            <td class="py-3 px-1"><input type="text" name="items[${itemCount}][description]" value="${desc}" class="w-full text-sm border-gray-300 rounded" required></td>
                            <td class="py-3 px-1"><input type="text" name="items[${itemCount}][rate]" value="${rate}" class="w-full text-sm border-gray-300 rounded"></td>
                            <td class="py-3 px-1"><input type="text" name="items[${itemCount}][remark]" value="${remark}" class="w-full text-sm border-gray-300 rounded"></td>
                            <td class="py-3 px-1 text-right"><button type="button" onclick="this.closest('tr').remove(); syncNCCheckboxes();" class="text-red-400 hover:text-red-600">&times;</button></td>
                        `;
                    tbody.appendChild(tr);
                }

                function toggleNonComplianceRole(checkbox) {
                    const roleKey = checkbox.dataset.role;
                    const roleLabels = {
                        'sup': 'SECURITY SUPERVISOR',
                        'guard': 'SECURITY GUARD (CIVIL)',
                        'lady': 'LADY GUARD',
                        'bouncer': 'BOUNCER',
                        'gunman': 'SECURITY GUN MAN'
                    };
                    const roleRates = {
                        'guard': ''
                    };
                    const roleRemarks = {
                        'guard': ''
                    };

                    if (checkbox.checked) {
                        // Check if already exists
                        const existing = document.querySelector(`#items-body tr[data-role="${roleKey}"]`);
                        if (!existing) {
                            addItem(roleLabels[roleKey] || '', roleRates[roleKey] || '', roleRemarks[roleKey] || '', roleKey);
                        }
                    } else {
                        // Remove if exists
                        const existing = document.querySelector(`#items-body tr[data-role="${roleKey}"]`);
                        if (existing) {
                            existing.remove();
                        }
                    }
                }

                function syncNCCheckboxes() {
                    const checkboxes = document.querySelectorAll('.nc-role-checkbox');
                    checkboxes.forEach(cb => {
                        const roleKey = cb.dataset.role;
                        const tr = document.querySelector(`#items-body tr[data-role="${roleKey}"]`);
                        cb.checked = !!tr;
                    });
                }

                function recalculateAll() {
                    const roles = ['gunman', 'sup', 'guard', 'lady', 'bouncer'];
                    roles.forEach(role => {
                        const checkbox = document.querySelector(`.role-checkbox[value="${role}"]`);
                        if (checkbox && checkbox.checked) {
                            calculateWageRow(role);
                        }
                    });
                }

                window.onload = () => { 
                    if (document.getElementById('type').value !== 'commercial_a') { 
                        // Default checkboxes
                        const defaultRoles = ['sup', 'guard', 'lady'];
                        defaultRoles.forEach(rk => {
                            const cb = document.querySelector(`.nc-role-checkbox[data-role="${rk}"]`);
                            if(cb) {
                                cb.checked = true;
                                toggleNonComplianceRole(cb);
                            }
                        });
                    } 
                };
            </script>
    @endpush
</x-app-layout>