<x-app-layout>
    @section('title', 'Edit Employee - ' . $employee->name)

    <div class="py-12" x-data="{ 
        step: 1,
        children: @js($employee->profile->children_details ?? [['name' => '', 'age' => '']]),
        experiences: @js($employee->profile->work_experience ?? [['org' => '', 'designation' => '', 'from' => '', 'to' => '', 'salary' => '', 'reason' => '']]),
        
        addChild() { this.children.push({ name: '', age: '' }) },
        removeChild(index) { this.children.splice(index, 1) },
        
        addExperience() { this.experiences.push({ org: '', designation: '', from: '', to: '', salary: '', reason: '' }) },
        removeExperience(index) { this.experiences.splice(index, 1) }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100">
                <div class="p-8 md:p-12 text-gray-900">
                    <!-- Progress Header -->
                    <div class="mb-12">
                        <div class="flex items-center mb-8">
                            <a href="{{ route('employees.index') }}" class="mr-6 p-3 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-2xl transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            </a>
                            <div>
                                <h2 class="text-3xl font-black text-gray-900 tracking-tight">Edit Profile: {{ $employee->name }}</h2>
                                <p class="text-sm text-gray-500 font-medium mt-1">Review and update employee information.</p>
                            </div>
                        </div>

                        <!-- Stepper UI -->
                        <div class="flex items-center justify-between relative">
                            <div class="absolute left-0 top-1/2 w-full h-1 bg-gray-100 -z-10"></div>
                            <div class="absolute left-0 top-1/2 h-1 bg-indigo-600 transition-all duration-500 -z-10" :style="'width: ' + ((step-1)*25) + '%'"></div>
                            
                            <template x-for="i in 5">
                                <button @click="step = i" :class="step >= i ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'bg-white text-gray-400 border-2 border-gray-100'" 
                                    class="w-10 h-10 rounded-full flex items-center justify-center font-black transition-all duration-300 relative">
                                    <span x-text="i"></span>
                                    <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 text-[10px] uppercase font-black tracking-widest hidden md:block whitespace-nowrap"
                                        :class="step >= i ? 'text-indigo-600' : 'text-gray-400'">
                                        <span x-show="i == 1">Identity</span>
                                        <span x-show="i == 2">Personal</span>
                                        <span x-show="i == 3">Family</span>
                                        <span x-show="i == 4">Professional</span>
                                        <span x-show="i == 5">Review</span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="space-y-12">
                        @csrf
                        @method('PUT')
                        
                        <!-- STEP 1: Professional Identity -->
                        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-8">
                            <div class="bg-gray-50/50 p-8 rounded-3xl border border-gray-100">
                                <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em] mb-8 border-b border-indigo-100 pb-4">Professional Identity</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                                    <div class="lg:col-span-2">
                                        <x-input-label for="name" :value="__('Full Name of Employee')" class="font-bold text-gray-700" />
                                        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full border-gray-100 bg-white focus:ring-indigo-500 rounded-2xl shadow-sm py-4" :value="old('name', $employee->name)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                    </div>

                                    <div>
                                        <x-input-label for="employee_number" :value="__('Employee Number (ID)')" class="font-bold text-gray-700" />
                                        <x-text-input id="employee_number" name="employee_number" type="text" class="mt-2 block w-full border-gray-100 bg-white focus:ring-indigo-500 rounded-2xl shadow-sm py-4" :value="old('employee_number', $employee->profile->employee_number ?? '')" />
                                    </div>

                                    <div>
                                        <x-input-label for="client_id" :value="__('Currently Assigned Client')" class="font-bold text-gray-700" />
                                        <select id="client_id" name="client_id" class="mt-2 block w-full border-gray-100 bg-white focus:ring-indigo-500 rounded-2xl shadow-sm py-4">
                                            <option value="">Select Client Site</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}" {{ old('client_id', $employee->profile->client_id ?? '') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <x-input-label for="role" :value="__('Post Applied For / Designation')" class="font-bold text-gray-700" />
                                        <select id="role" name="role" class="mt-2 block w-full border-gray-100 bg-white focus:ring-indigo-500 rounded-2xl shadow-sm py-4" required onchange="document.getElementById('designation').value = this.value; document.getElementById('post_applied_for').value = this.value">
                                            <option value="">Select Designation</option>
                                            @foreach($roles as $role)
                                                @if($role->name !== 'Super Admin' && $role->name !== 'Admin')
                                                    <option value="{{ $role->name }}" {{ old('role', $employee->role) == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="designation" id="designation" value="{{ old('designation', $employee->designation) }}">
                                        <input type="hidden" name="post_applied_for" id="post_applied_for" value="{{ old('post_applied_for', $employee->profile->post_applied_for ?? $employee->designation) }}">
                                    </div>

                                    <div>
                                        <x-input-label for="email" :value="__('System Login Email')" class="font-bold text-gray-700" />
                                        <x-text-input id="email" name="email" type="email" class="mt-2 block w-full border-gray-100 bg-white focus:ring-indigo-500 rounded-2xl shadow-sm py-4" :value="old('email', $employee->email)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                                    </div>
                                    
                                    <div>
                                        <x-input-label for="password" :value="__('New Password (Leave blank to keep current)')" class="font-bold text-gray-700" />
                                        <x-text-input id="password" name="password" type="password" class="mt-2 block w-full border-gray-100 bg-white focus:ring-indigo-500 rounded-2xl shadow-sm py-4" />
                                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="button" @click="step = 2" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-sm shadow-xl shadow-indigo-100 hover:scale-[1.02] active:scale-[0.98] transition-all">Next: Personal Details</button>
                            </div>
                        </div>

                        <!-- STEP 2: Personal Profile -->
                        <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-8">
                            <div class="bg-gray-50/50 p-8 rounded-3xl border border-gray-100">
                                <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em] mb-8 border-b border-indigo-100 pb-4">Personal & Contact Profile</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                                    <div class="lg:col-span-2">
                                        <x-input-label for="father_husband_name" :value="__('Father / Husband Name')" class="font-bold text-gray-700" />
                                        <x-text-input id="father_husband_name" name="father_husband_name" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('father_husband_name', $employee->profile->father_husband_name ?? '')" />
                                    </div>

                                    <div>
                                        <x-input-label for="mother_name" :value="__('Mother Name')" class="font-bold text-gray-700" />
                                        <x-text-input id="mother_name" name="mother_name" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('mother_name', $employee->profile->mother_name ?? '')" />
                                    </div>

                                    <div>
                                        <x-input-label for="mother_age" :value="__('Mother Age')" class="font-bold text-gray-700" />
                                        <x-text-input id="mother_age" name="mother_age" type="number" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('mother_age', $employee->profile->mother_age ?? '')" />
                                    </div>

                                    <div>
                                        <x-input-label for="dob" :value="__('Date of Birth')" class="font-bold text-gray-700" />
                                        <x-text-input id="dob" name="dob" type="date" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('dob', ($employee->profile->dob ?? null) ? $employee->profile->dob->format('Y-m-d') : '')" />
                                    </div>

                                    <div>
                                        <x-input-label for="blood_group" :value="__('Blood Group')" class="font-bold text-gray-700" />
                                        <select id="blood_group" name="blood_group" class="mt-2 block w-full border-gray-100 rounded-2xl py-4">
                                            <option value="">Select</option>
                                            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                                <option value="{{ $bg }}" {{ old('blood_group', $employee->profile->blood_group ?? '') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <x-input-label for="marital_status" :value="__('Marital Status')" class="font-bold text-gray-700" />
                                        <select id="marital_status" name="marital_status" class="mt-2 block w-full border-gray-100 rounded-2xl py-4">
                                            @foreach(['Single', 'Married', 'Divorced', 'Widowed'] as $status)
                                                <option value="{{ $status }}" {{ old('marital_status', $employee->profile->marital_status ?? '') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <x-input-label for="phone" :value="__('Primary Contact Number')" class="font-bold text-gray-700" />
                                        <x-text-input id="phone" name="phone" type="text" maxlength="10" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('phone', $employee->phone)" />
                                    </div>

                                    <div class="lg:col-span-2">
                                        <x-input-label for="present_address" :value="__('Present Address')" class="font-bold text-gray-700" />
                                        <textarea id="present_address" name="present_address" rows="2" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4 shadow-sm focus:ring-indigo-500">{{ old('present_address', $employee->profile->present_address ?? '') }}</textarea>
                                    </div>

                                    <div class="lg:col-span-2">
                                        <x-input-label for="permanent_address" :value="__('Permanent Address')" class="font-bold text-gray-700" />
                                        <textarea id="permanent_address" name="permanent_address" rows="2" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4 shadow-sm focus:ring-indigo-500">{{ old('permanent_address', $employee->profile->permanent_address ?? '') }}</textarea>
                                    </div>

                                    <div class="lg:col-span-2">
                                        <x-input-label for="nominee_name" :value="__('Nominee Full Name')" class="font-bold text-gray-700" />
                                        <x-text-input id="nominee_name" name="nominee_name" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('nominee_name', $employee->profile->nominee_name ?? '')" />
                                    </div>

                                    <div class="lg:col-span-2">
                                        <x-input-label for="nominee_relation" :value="__('Relation with Nominee')" class="font-bold text-gray-700" />
                                        <x-text-input id="nominee_relation" name="nominee_relation" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('nominee_relation', $employee->profile->nominee_relation ?? '')" />
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between">
                                <button type="button" @click="step = 1" class="text-gray-500 font-black uppercase tracking-widest text-xs hover:text-indigo-600 transition-colors">Previous</button>
                                <button type="button" @click="step = 3" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-sm shadow-xl shadow-indigo-100 hover:scale-[1.02] transition-all">Next: Family & IDs</button>
                            </div>
                        </div>

                        <!-- STEP 3: Family & IDs -->
                        <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-8">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Dynamic Family Members -->
                                <div class="bg-gray-50/50 p-8 rounded-3xl border border-gray-100 h-full">
                                    <div class="flex justify-between items-center mb-8 border-b border-indigo-100 pb-4">
                                        <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em]">Children Details</h3>
                                        <button type="button" @click="addChild()" class="bg-indigo-50 text-indigo-600 p-2 rounded-xl hover:bg-indigo-600 hover:text-white transition-all transform hover:rotate-90">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                        </button>
                                    </div>
                                    
                                    <div class="space-y-4">
                                        <template x-for="(child, index) in children" :key="index">
                                            <div class="flex gap-4 items-end bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
                                                <div class="flex-1">
                                                    <label class="text-[10px] uppercase font-black text-gray-400">Child Name</label>
                                                    <input type="text" :name="'children['+index+'][name]'" x-model="child.name" class="w-full border-none p-0 focus:ring-0 font-bold text-gray-700 bg-transparent" placeholder="Full Name">
                                                </div>
                                                <div class="w-20">
                                                    <label class="text-[10px] uppercase font-black text-gray-400">Age</label>
                                                    <input type="number" :name="'children['+index+'][age]'" x-model="child.age" class="w-full border-none p-0 focus:ring-0 font-bold text-gray-700 bg-transparent" placeholder="00">
                                                </div>
                                                <button type="button" @click="removeChild(index)" x-show="children.length > 1" class="text-red-300 hover:text-red-500 transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Gov IDs -->
                                <div class="bg-gray-50/50 p-8 rounded-3xl border border-gray-100">
                                    <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em] mb-8 border-b border-indigo-100 pb-4">Government Documentation</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <x-input-label for="aadhar_no" :value="__('Aadhar Card Number')" class="font-bold text-gray-700" />
                                            <x-text-input id="aadhar_no" name="aadhar_no" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('aadhar_no', $employee->profile->aadhar_no ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="pan_card_no" :value="__('PAN Card Number')" class="font-bold text-gray-700" />
                                            <x-text-input id="pan_card_no" name="pan_card_no" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('pan_card_no', $employee->profile->pan_card_no ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="election_card_no" :value="__('Election Card Details')" class="font-bold text-gray-700" />
                                            <x-text-input id="election_card_no" name="election_card_no" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('election_card_no', $employee->profile->election_card_no ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="driving_licence_no" :value="__('Driving Licence No')" class="font-bold text-gray-700" />
                                            <x-text-input id="driving_licence_no" name="driving_licence_no" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('driving_licence_no', $employee->profile->driving_licence_no ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="height" :value="__('Height (cm)')" class="font-bold text-gray-700" />
                                            <x-text-input id="height" name="height" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('height', $employee->profile->height ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="weight" :value="__('Weight (kg)')" class="font-bold text-gray-700" />
                                            <x-text-input id="weight" name="weight" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('weight', $employee->profile->weight ?? '')" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between">
                                <button type="button" @click="step = 2" class="text-gray-500 font-black uppercase tracking-widest text-xs hover:text-indigo-600 transition-colors">Previous</button>
                                <button type="button" @click="step = 4" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-sm shadow-xl shadow-indigo-100 hover:scale-[1.02] transition-all">Next: Professional Background</button>
                            </div>
                        </div>

                        <!-- STEP 4: Professional & Bank -->
                        <div x-show="step === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-8">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Bank Info -->
                                <div class="bg-gray-50/50 p-8 rounded-3xl border border-gray-100">
                                    <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em] mb-8 border-b border-indigo-100 pb-4">Bank & Financials</h3>
                                    <div class="space-y-6">
                                        <div>
                                            <x-input-label for="bank_name" :value="__('Name of the Bank')" class="font-bold text-gray-700" />
                                            <x-text-input id="bank_name" name="bank_name" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('bank_name', $employee->bank_name)" />
                                        </div>
                                        <div>
                                            <x-input-label for="account_number" :value="__('Account Number')" class="font-bold text-gray-700" />
                                            <x-text-input id="account_number" name="account_number" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('account_number', $employee->account_number)" />
                                        </div>
                                        <div class="grid grid-cols-2 gap-6">
                                            <div>
                                                <x-input-label for="ifsc_code" :value="__('IFSC Code')" class="font-bold text-gray-700" />
                                                <x-text-input id="ifsc_code" name="ifsc_code" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('ifsc_code', $employee->ifsc_code)" />
                                            </div>
                                            <div>
                                                <x-input-label for="pf_uan_no" :value="__('PF UAN Number')" class="font-bold text-gray-700" />
                                                <x-text-input id="pf_uan_no" name="pf_uan_no" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('pf_uan_no', $employee->profile->pf_uan_no ?? '')" />
                                            </div>
                                        </div>
                                        <div>
                                            <x-input-label for="salary" :value="__('Current Monthly Salary (Gross)')" class="font-bold text-gray-700" />
                                            <x-text-input id="salary" name="salary" type="number" step="0.01" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('salary', $employee->salary)" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Address & Emergency -->
                                <div class="bg-gray-50/50 p-8 rounded-3xl border border-gray-100">
                                    <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em] mb-8 border-b border-indigo-100 pb-4">Education & Career</h3>
                                    <div class="space-y-6">
                                        <div>
                                            <x-input-label for="education" :value="__('Highest Education / Qualification')" class="font-bold text-gray-700" />
                                            <x-text-input id="education" name="education" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('education', $employee->profile->education ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="total_experience" :value="__('Total Years of Experience')" class="font-bold text-gray-700" />
                                            <x-text-input id="total_experience" name="total_experience" type="text" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4" :value="old('total_experience', $employee->profile->total_experience ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="emergency_contact" :value="__('Emergency Contact Number')" class="font-bold text-gray-700" />
                                            <x-text-input id="emergency_contact" name="emergency_contact" type="text" maxlength="10" class="mt-2 block w-full border-gray-100 bg-white rounded-2xl py-4 shadow-lg shadow-red-50/50" :value="old('emergency_contact', $employee->profile->emergency_contact ?? '')" />
                                        </div>
                                        <div>
                                            <x-input-label for="status" :value="__('Employment Status')" class="font-bold text-gray-700" />
                                            <select id="status" name="status" class="mt-2 block w-full border-gray-100 rounded-2xl py-4">
                                                <option value="Active" {{ old('status', $employee->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                                <option value="Inactive" {{ old('status', $employee->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- DYNAMIC Work Experience -->
                                <div class="lg:col-span-2 bg-gray-50/50 p-8 rounded-3xl border border-gray-100">
                                    <div class="flex justify-between items-center mb-8 border-b border-indigo-100 pb-4">
                                        <h3 class="text-xs font-black text-indigo-600 uppercase tracking-[0.2em]">Previous Work Experience History</h3>
                                        <button type="button" @click="addExperience()" class="bg-indigo-50 text-indigo-600 p-2 rounded-xl hover:bg-indigo-600 hover:text-white transition-all transform hover:rotate-90">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                        </button>
                                    </div>

                                    <div class="space-y-6">
                                        <template x-for="(exp, index) in experiences" :key="index">
                                            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-50 grid grid-cols-1 md:grid-cols-3 gap-6 relative group">
                                                <button type="button" @click="removeExperience(index)" x-show="experiences.length > 1" class="absolute -top-3 -right-3 bg-red-500 text-white p-2 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                                
                                                <div class="md:col-span-2">
                                                    <label class="text-[10px] uppercase font-black text-gray-400">Name of Organization</label>
                                                    <input type="text" :name="'experience['+index+'][org]'" x-model="exp.org" class="w-full border-none p-0 focus:ring-0 font-bold text-gray-800" placeholder="Organization Name">
                                                </div>
                                                <div>
                                                    <label class="text-[10px] uppercase font-black text-gray-400">Designation</label>
                                                    <input type="text" :name="'experience['+index+'][designation]'" x-model="exp.designation" class="w-full border-none p-0 focus:ring-0 font-bold text-gray-800" placeholder="Your Title">
                                                </div>
                                                <div>
                                                    <label class="text-[10px] uppercase font-black text-gray-400">From Date</label>
                                                    <input type="date" :name="'experience['+index+'][from]'" x-model="exp.from" class="w-full border-none p-0 focus:ring-0 font-bold text-gray-500">
                                                </div>
                                                <div>
                                                    <label class="text-[10px] uppercase font-black text-gray-400">To Date</label>
                                                    <input type="date" :name="'experience['+index+'][to]'" x-model="exp.to" class="w-full border-none p-0 focus:ring-0 font-bold text-gray-500">
                                                </div>
                                                <div>
                                                    <label class="text-[10px] uppercase font-black text-gray-400">Salary Drawn</label>
                                                    <input type="number" :name="'experience['+index+'][salary]'" x-model="exp.salary" class="w-full border-none p-0 focus:ring-0 font-bold text-emerald-600" placeholder="₹0.00">
                                                </div>
                                                <div class="md:col-span-3">
                                                    <label class="text-[10px] uppercase font-black text-gray-400">Reason for Leaving</label>
                                                    <input type="text" :name="'experience['+index+'][reason]'" x-model="exp.reason" class="w-full border-none p-0 focus:ring-0 font-medium text-gray-500" placeholder="Describe why you left...">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between">
                                <button type="button" @click="step = 3" class="text-gray-500 font-black uppercase tracking-widest text-xs hover:text-indigo-600 transition-colors">Previous</button>
                                <button type="button" @click="step = 5" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest text-sm shadow-xl shadow-indigo-100 hover:scale-[1.02] transition-all">Final Step: Review & Save</button>
                            </div>
                        </div>

                        <!-- STEP 5: Final Review -->
                        <div x-show="step === 5" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0" class="text-center py-12 space-y-8">
                            <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-8">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h3 class="text-3xl font-black text-gray-900">Review Complete</h3>
                            <p class="text-gray-500 max-w-md mx-auto">Please confirm that all updated identity and contact details are accurate before saving the changes to the employee profile.</p>
                            
                            <div class="flex items-center justify-center space-x-6 pt-12">
                                <button type="button" @click="step = 4" class="text-gray-500 font-black uppercase tracking-widest text-xs hover:text-indigo-600 transition-colors">Go back</button>
                                <x-primary-button class="bg-indigo-600 py-5 px-16 rounded-3xl font-black uppercase tracking-[0.2em] shadow-2xl shadow-indigo-200">
                                    Update Profile
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
