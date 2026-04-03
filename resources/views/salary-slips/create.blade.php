<x-app-layout>
    @section('title', 'Salary-slips - Create')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center mb-6">
                        <a href="{{ route('salary-slips.index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </a>
                        <h2 class="text-2xl font-bold text-gray-800">Generate Salary Slip</h2>
                    </div>

                    <form action="{{ route('salary-slips.store') }}" method="POST" class="space-y-8" id="salaryForm">
                        @csrf
                        
                        <!-- Hidden Bank Details for Store -->
                        <input type="hidden" name="bank_name" id="hidden_bank_name">
                        <input type="hidden" name="account_number" id="hidden_account_number">
                        <input type="hidden" name="ifsc_code" id="hidden_ifsc_code">

                        <!-- Basic Info Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Salary Type & Employee</h3>
                                <div class="flex gap-6 p-3 bg-indigo-50 rounded-lg border border-indigo-100 mb-4">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="type" value="Local" checked class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                        <span class="ml-2 text-sm font-bold text-gray-700">Local Salary</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="type" value="Company" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                        <span class="ml-2 text-sm font-bold text-gray-700">Company Salary</span>
                                    </label>
                                </div>
                                <div>
                                    <x-input-label for="employee_select" :value="__('Select Employee')" />
                                    <select id="employee_select" name="name" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required autofocus>
                                        <option value="" disabled selected>Select Employee</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->name }}" 
                                                    data-designation="{{ $emp->designation }}"
                                                    data-salary="{{ $emp->salary }}"
                                                    data-loan="{{ $emp->loan_total ?? 0 }}"
                                                    data-penalty="{{ $emp->penalty_total ?? 0 }}"
                                                    data-uniform="{{ $emp->uniform_total ?? 0 }}"
                                                    data-rasan="{{ $emp->rasan_total ?? 0 }}"
                                                    data-bank_name="{{ $emp->bank_name }}"
                                                    data-account_number="{{ $emp->account_number }}"
                                                    data-ifsc_code="{{ $emp->ifsc_code }}">
                                                {{ $emp->name }} ({{ $emp->designation }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="design" :value="__('Designation')" />
                                    <x-text-input id="design" name="design" type="text" class="mt-1 block w-full bg-gray-50" :value="old('design')" required readonly />
                                </div>
                                <div>
                                    <x-input-label for="site" :value="__('Site (Location)')" />
                                    <x-text-input id="site" name="site" type="text" class="mt-1 block w-full" :value="old('site')" required />
                                </div>

                                <!-- Display Bank Info (Read-only for verification) -->
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mt-4">
                                    <h4 class="text-sm font-bold text-blue-800 mb-2">Automated Bank Details</h4>
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="text-blue-600 font-semibold">Bank:</div>
                                        <div id="display_bank_name" class="text-gray-700">Select Employee...</div>
                                        <div class="text-blue-600 font-semibold">A/C:</div>
                                        <div id="display_account_number" class="text-gray-700">Select Employee...</div>
                                        <div class="text-blue-600 font-semibold">IFSC:</div>
                                        <div id="display_ifsc_code" class="text-gray-700">Select Employee...</div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Earnings</h3>
                                <div>
                                    <x-input-label for="fixed_salary" :value="__('Fixed Salary')" />
                                    <x-text-input id="fixed_salary" name="fixed_salary" type="number" step="0.01" class="mt-1 block w-full calc-trigger bg-gray-50" :value="old('fixed_salary', 0)" required readonly />
                                </div>
                                <div>
                                    <x-input-label for="over_time_days" :value="__('Over Time Days')" />
                                    <x-text-input id="over_time_days" name="over_time_days" type="number" step="0.5" class="mt-1 block w-full calc-trigger" :value="old('over_time_days', 0)" required />
                                </div>
                                <div>
                                    <x-input-label for="gross_salary" :value="__('Gross Salary (Fixed + OT)')" />
                                    <x-text-input id="gross_salary" name="gross_salary" type="number" step="0.01" class="mt-1 block w-full bg-gray-50 font-bold" :value="old('gross_salary', 0)" readonly />
                                </div>
                            </div>
                        </div>

                        <!-- Deduction Section -->
                        <div class="space-y-4 bg-red-50 p-6 rounded-xl border border-red-100">
                            <h3 class="text-lg font-bold text-red-800 border-b border-red-200 pb-2 flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Deduction Section
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="loan_advance" :value="__('Loan / Advance')" class="text-red-700" />
                                    <x-text-input id="loan_advance" name="loan_advance" type="number" step="0.01" class="mt-1 block w-full border-red-200 focus:border-red-500 focus:ring-red-500 calc-trigger" :value="old('loan_advance', 0)" />
                                </div>
                                <div>
                                    <x-input-label for="penalties" :value="__('Penalties')" class="text-red-700" />
                                    <x-text-input id="penalties" name="penalties" type="number" step="0.01" class="mt-1 block w-full border-red-200 focus:border-red-500 focus:ring-red-500 calc-trigger" :value="old('penalties', 0)" />
                                </div>
                                <div>
                                    <x-input-label for="uniform" :value="__('Uniform')" class="text-red-700" />
                                    <x-text-input id="uniform" name="uniform" type="number" step="0.01" class="mt-1 block w-full border-red-200 focus:border-red-500 focus:ring-red-500 calc-trigger" :value="old('uniform', 0)" />
                                </div>
                                <div>
                                    <x-input-label for="rasan" :value="__('Rasan')" class="text-red-700" />
                                    <x-text-input id="rasan" name="rasan" type="number" step="0.01" class="mt-1 block w-full border-red-200 focus:border-red-500 focus:ring-red-500 calc-trigger" :value="old('rasan', 0)" />
                                </div>
                            </div>
                        </div>

                        <!-- Summary Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-6 rounded-xl border border-gray-200">
                            <div>
                                <x-input-label for="total_deduction" :value="__('Total Deduction')" />
                                <x-text-input id="total_deduction" name="total_deduction" type="number" step="0.01" class="mt-1 block w-full font-bold text-red-600 bg-white" :value="old('total_deduction', 0)" readonly />
                            </div>
                            <div>
                                <x-input-label for="net_salary" :value="__('Net Salary')" class="text-green-700 font-bold" />
                                <x-text-input id="net_salary" name="net_salary" type="number" step="0.01" class="mt-1 block w-full font-black text-green-700 text-xl bg-white" :value="old('net_salary', 0)" readonly />
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button class="bg-green-600 hover:bg-green-700">
                                {{ __('Save & Generate Slip') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const employeeSelect = document.getElementById('employee_select');
            const inputs = document.querySelectorAll('.calc-trigger');
            
            // Auto-fill logic
            employeeSelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                
                // Set visible/calculated fields
                document.getElementById('design').value = selected.dataset.designation || '';
                document.getElementById('fixed_salary').value = selected.dataset.salary || 0;
                
                // Set Deduction fields from automated totals
                document.getElementById('loan_advance').value = selected.dataset.loan || 0;
                document.getElementById('penalties').value = selected.dataset.penalty || 0;
                document.getElementById('uniform').value = selected.dataset.uniform || 0;
                document.getElementById('rasan').value = selected.dataset.rasan || 0;
                
                // Set hidden fields for submission
                document.getElementById('hidden_bank_name').value = selected.dataset.bank_name || '';
                document.getElementById('hidden_account_number').value = selected.dataset.account_number || '';
                document.getElementById('hidden_ifsc_code').value = selected.dataset.ifsc_code || '';
                
                // Update display info
                document.getElementById('display_bank_name').textContent = selected.dataset.bank_name || 'N/A';
                document.getElementById('display_account_number').textContent = selected.dataset.account_number || 'N/A';
                document.getElementById('display_ifsc_code').textContent = selected.dataset.ifsc_code || 'N/A';
                
                calculate();
            });

            function calculate() {
                const fixed = parseFloat(document.getElementById('fixed_salary').value) || 0;
                const otDays = parseFloat(document.getElementById('over_time_days').value) || 0;
                
                // Gross = Fixed Salary + (Daily Rate * OT Days)
                const gross = fixed + ((fixed / 30) * otDays);
                document.getElementById('gross_salary').value = gross.toFixed(2);
                
                const loan = parseFloat(document.getElementById('loan_advance').value) || 0;
                const penalty = parseFloat(document.getElementById('penalties').value) || 0;
                const uniform = parseFloat(document.getElementById('uniform').value) || 0;
                const rasan = parseFloat(document.getElementById('rasan').value) || 0;
                
                const totalDed = loan + penalty + uniform + rasan;
                document.getElementById('total_deduction').value = totalDed.toFixed(2);
                
                const net = gross - totalDed;
                document.getElementById('net_salary').value = net.toFixed(2);
            }

            inputs.forEach(input => {
                input.addEventListener('input', calculate);
            });
        });
    </script>
</x-app-layout>
