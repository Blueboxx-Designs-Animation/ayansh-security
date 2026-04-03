<x-app-layout>
    @section('title', 'Deductions - Record New')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center mb-8">
                        <a href="{{ route('deductions.index') }}" class="mr-4 p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </a>
                        <h2 class="text-2xl font-bold text-gray-900">Record New Deduction</h2>
                    </div>

                    <form action="{{ route('deductions.store') }}" method="POST" class="space-y-6"
                        x-data="{ 
                            selectedTypes: @js(is_array(old('type')) ? old('type') : (request()->has('preselect_advance') ? ['Advance'] : [])),
                            employees: @js($employees),
                            selectedEmployeeId: @js(old('user_id', '')),
                            paymentMode: @js(old('payment_mode', 'cash')),
                            onlineType: @js(old('online_id_type', 'mobile')),
                            
                            get isAdvance() { return this.selectedTypes.includes('Advance') },
                            get selectedEmployee() { 
                                return this.employees.find(e => e.id == this.selectedEmployeeId) || { designation: '-', active_unit: '-', father_name: '-' } 
                            }
                        }">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="user_id" :value="__('1. Select Employee')" class="font-bold text-gray-700" />
                                    <select id="user_id" name="user_id" x-model="selectedEmployeeId" required class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm transition-all py-3 text-sm">
                                        <option value="" disabled selected>Choose an employee...</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}">
                                                {{ $emp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="father_name" :value="__('Father / Husband Name')" class="font-bold text-gray-700" />
                                    <div class="relative mt-2">
                                        <input type="text" id="father_name" name="father_name" x-model="selectedEmployee.father_name" class="block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm transition-all py-3 pl-12 text-sm font-bold text-gray-700" placeholder="Father's Name">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-xs font-black text-indigo-400 uppercase">F/H:</span>
                                        </div>
                                    </div>
                                    <x-input-error :messages="$errors->get('father_name')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Designation & Unit (Auto-filled for Advance) -->
                            <template x-if="isAdvance">
                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 bg-indigo-50/50 p-4 rounded-xl border border-indigo-100">
                                    <div>
                                        <label class="block text-xs font-bold text-indigo-400 uppercase tracking-widest mb-1">Designation</label>
                                        <div class="text-sm font-bold text-indigo-900" x-text="selectedEmployee.designation"></div>
                                        <input type="hidden" name="designation" :value="selectedEmployee.designation">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-indigo-400 uppercase tracking-widest mb-1">Current Unit (Site)</label>
                                        <div class="text-sm font-bold text-indigo-900" x-text="selectedEmployee.active_unit"></div>
                                        <input type="hidden" name="unit" :value="selectedEmployee.active_unit">
                                    </div>
                                </div>
                            </template>

                            <!-- Deduction Type -->
                            <div class="md:col-span-2">
                                <x-input-label :value="__('2. Deduction Type(s)')" class="font-bold text-gray-700 mb-2" />
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                    @foreach(['Uniform', 'Loan', 'Advance', 'Penalty', 'Rasan', 'Other'] as $type)
                                        <label class="relative flex items-center p-3 rounded-xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-indigo-200 transition-all cursor-pointer group">
                                            <input type="checkbox" name="type[]" value="{{ $type }}" x-model="selectedTypes" class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 transition-all">
                                            <span class="ml-4 text-sm font-bold text-gray-700 group-hover:text-indigo-600 transition-colors">{{ $type }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>

                            <template x-data="{ 
                                isUniform: false,
                                init() { this.$watch('selectedTypes', value => { this.isUniform = value.includes('Uniform') }) }
                            }" x-if="selectedTypes.includes('Uniform')">
                                <div class="md:col-span-2 bg-indigo-50/30 p-6 rounded-2xl border border-indigo-100/50 space-y-4">
                                    <x-input-label :value="__('3. Uniform Equipment Issued')" class="font-bold text-indigo-700" />
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                        @foreach(['Belt', 'Cap', 'Line Yard', 'Whistle', 'Shoes', 'Batch', 'Supervisor Star', 'Other'] as $item)
                                            <label class="flex items-center space-x-2 cursor-pointer group">
                                                <input type="checkbox" name="uniform_items[]" value="{{ $item }}" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                                <span class="text-xs font-bold text-gray-600 group-hover:text-indigo-600 transition-colors">{{ $item }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </template>

                            <!-- Advance Specific: Mode of Advance -->
                            <template x-if="isAdvance">
                                <div class="md:col-span-2 bg-gray-50 p-6 rounded-2xl border border-gray-100 space-y-4">
                                    <x-input-label :value="__('4. Mode of Advance')" class="font-bold text-gray-700" />
                                    <div class="flex space-x-6">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="payment_mode" value="cash" x-model="paymentMode" class="text-indigo-600 focus:ring-indigo-500">
                                            <span class="ml-2 text-sm font-bold text-gray-700 tracking-tight">CASH</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="payment_mode" value="online" x-model="paymentMode" class="text-indigo-600 focus:ring-indigo-500">
                                            <span class="ml-2 text-sm font-bold text-gray-700 tracking-tight">ONLINE</span>
                                        </label>
                                    </div>

                                    <div x-show="paymentMode === 'online'" x-transition class="pt-4 border-t border-gray-200 grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Online Type</label>
                                            <div class="flex space-x-4">
                                                <label class="flex items-center">
                                                    <input type="radio" name="online_id_type" value="mobile" x-model="onlineType" class="text-indigo-600">
                                                    <span class="ml-2 text-xs font-medium">Mobile Number</span>
                                                </label>
                                                <label class="flex items-center">
                                                    <input type="radio" name="online_id_type" value="upi" x-model="onlineType" class="text-indigo-600">
                                                    <span class="ml-2 text-xs font-medium">UPI ID</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2" x-text="onlineType === 'mobile' ? 'Enter Mobile Number' : 'Enter UPI ID'"></label>
                                            <input type="text" name="online_id_value" :placeholder="onlineType === 'mobile' ? 'e.g. 9876543210' : 'e.g. name@upi'"
                                                class="w-full rounded-xl border-gray-200 bg-white focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-sm">
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Amount -->
                            <div>
                                <x-input-label for="amount" :value="__('4. Advance / Deduction Amount (₹)')" class="font-bold text-gray-700" />
                                <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3" :value="old('amount')" required placeholder="0.00" />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>

                            <!-- Date -->
                            <div>
                                <x-input-label for="date" :value="__('5. Transaction Date')" class="font-bold text-gray-700" />
                                <x-text-input id="date" name="date" type="date" class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3" :value="old('date', date('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <x-input-label for="description" :value="__('6. Purpose / Remarks')" class="font-bold text-gray-700" />
                                <textarea id="description" name="description" rows="3" class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3" placeholder="Enter the purpose for this advance or deduction...">{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-50">
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 py-4 px-10 rounded-2xl shadow-xl shadow-indigo-100 text-sm font-black uppercase tracking-wider transition-all">
                                {{ __('Confirm & Record Entry') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
