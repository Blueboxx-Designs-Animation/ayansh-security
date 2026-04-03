<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-4 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('company-settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Info -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-700 border-b pb-2">Basic Information</h3>
                                
                                <div>
                                    <x-input-label for="company_name" :value="__('Company Name')" />
                                    <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full" :value="old('company_name', $settings->company_name)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('company_name')" />
                                </div>

                                <div>
                                    <x-input-label for="email" :value="__('Email Address')" />
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $settings->email)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                                </div>

                                <div>
                                    <x-input-label for="phone" :value="__('Phone Number')" />
                                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $settings->phone)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                                </div>

                                <div>
                                    <x-input-label for="address" :value="__('Office Address')" />
                                    <textarea id="address" name="address" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" required>{{ old('address', $settings->address) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                                </div>
                            </div>

                            <!-- Statutory Info -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-700 border-b pb-2">Statutory Information</h3>
                                
                                <div>
                                    <x-input-label for="gstin" :value="__('GSTIN')" />
                                    <x-text-input id="gstin" name="gstin" type="text" class="mt-1 block w-full" :value="old('gstin', $settings->gstin)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('gstin')" />
                                </div>

                                <div>
                                    <x-input-label for="pan" :value="__('PAN Number')" />
                                    <x-text-input id="pan" name="pan" type="text" class="mt-1 block w-full" :value="old('pan', $settings->pan)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('pan')" />
                                </div>

                                <div>
                                    <x-input-label for="msme_no" :value="__('MSME / Udyam No.')" />
                                    <x-text-input id="msme_no" name="msme_no" type="text" class="mt-1 block w-full" :value="old('msme_no', $settings->msme_no)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('msme_no')" />
                                </div>
                            </div>

                            <!-- Bank Details -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-700 border-b pb-2">Bank Details</h3>
                                
                                <div>
                                    <x-input-label for="bank_name" :value="__('Bank Name')" />
                                    <x-text-input id="bank_name" name="bank_name" type="text" class="mt-1 block w-full" :value="old('bank_name', $settings->bank_name)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('bank_name')" />
                                </div>

                                <div>
                                    <x-input-label for="account_no" :value="__('Account Number')" />
                                    <x-text-input id="account_no" name="account_no" type="text" class="mt-1 block w-full" :value="old('account_no', $settings->account_no)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('account_no')" />
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="ifsc_code" :value="__('IFSC Code')" />
                                        <x-text-input id="ifsc_code" name="ifsc_code" type="text" class="mt-1 block w-full" :value="old('ifsc_code', $settings->ifsc_code)" />
                                    </div>
                                    <div>
                                        <x-input-label for="branch_name" :value="__('Branch Name')" />
                                        <x-text-input id="branch_name" name="branch_name" type="text" class="mt-1 block w-full" :value="old('branch_name', $settings->branch_name)" />
                                    </div>
                                </div>
                            </div>

                            <!-- Images -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-700 border-b pb-2">Branding & Signature</h3>
                                
                                <div>
                                    <x-input-label for="logo" :value="__('Company Logo')" />
                                    @if($settings->logo_path)
                                        <div class="mt-2 mb-2">
                                            <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Logo" class="h-20 w-auto border rounded p-1">
                                        </div>
                                    @endif
                                    <input type="file" name="logo" id="logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                                    <x-input-error class="mt-2" :messages="$errors->get('logo')" />
                                </div>

                                <div>
                                    <x-input-label for="signature" :value="__('Authorized Signature / Stamp')" />
                                    @if($settings->signature_path)
                                        <div class="mt-2 mb-2">
                                            <img src="{{ asset('storage/' . $settings->signature_path) }}" alt="Signature" class="h-20 w-auto border rounded p-1">
                                        </div>
                                    @endif
                                    <input type="file" name="signature" id="signature" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                                    <x-input-error class="mt-2" :messages="$errors->get('signature')" />
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex items-center justify-end border-t pt-6">
                            <x-primary-button>
                                {{ __('Save Settings') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
