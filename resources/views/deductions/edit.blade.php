<x-app-layout>
    @section('title', 'Deductions - Edit Record')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center mb-8">
                        <a href="{{ route('deductions.index') }}" class="mr-4 p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </a>
                        <h2 class="text-2xl font-bold text-gray-900">Edit Deduction Record</h2>
                    </div>

                    <form action="{{ route('deductions.update', $deduction) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="user_id" :value="__('1. Select Employee')" class="font-bold text-gray-700" />
                                    <select id="user_id" name="user_id" required class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm transition-all py-3 text-sm">
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}" {{ (old('user_id', $deduction->user_id) == $emp->id) ? 'selected' : '' }}>
                                                {{ $emp->name }} ({{ $emp->designation }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="father_name" :value="__('Father / Husband Name')" class="font-bold text-gray-700" />
                                    <div class="relative mt-2">
                                        <input type="text" id="father_name" name="father_name" value="{{ old('father_name', $deduction->father_name) }}" class="block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm transition-all py-3 pl-12 text-sm font-bold text-gray-700" placeholder="Father's Name">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-xs font-black text-indigo-400 uppercase">F/H:</span>
                                        </div>
                                    </div>
                                    <x-input-error :messages="$errors->get('father_name')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Deduction Type -->
                            <div class="md:col-span-2">
                                <x-input-label :value="__('Deduction Type(s)')" class="font-bold text-gray-700 mb-2" />
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                    @php
                                        $types = ['Uniform', 'Loan', 'Advance', 'Penalty', 'Rasan', 'Other'];
                                        $selectedTypes = is_array(old('type')) ? old('type') : explode(',', $deduction->type);
                                        $selectedTypes = array_map('trim', $selectedTypes);
                                    @endphp
                                    @foreach($types as $type)
                                        <label class="relative flex items-center p-3 rounded-xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-indigo-200 transition-all cursor-pointer group">
                                            <input type="checkbox" name="type[]" value="{{ $type }}" class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 transition-all" {{ in_array($type, $selectedTypes) ? 'checked' : '' }}>
                                            <span class="ml-4 text-sm font-bold text-gray-700 group-hover:text-indigo-600 transition-colors">{{ $type }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>

                            <!-- Amount -->
                            <div>
                                <x-input-label for="amount" :value="__('Amount (₹)')" class="font-bold text-gray-700" />
                                <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3" :value="old('amount', $deduction->amount)" required />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>

                            <!-- Date -->
                            <div>
                                <x-input-label for="date" :value="__('Transaction Date')" class="font-bold text-gray-700" />
                                <x-text-input id="date" name="date" type="date" class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3" :value="old('date', $deduction->date)" required />
                                <x-input-error :messages="$errors->get('date')" class="mt-2" />
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <x-input-label for="description" :value="__('Description / Remarks')" class="font-bold text-gray-700" />
                                <textarea id="description" name="description" rows="3" class="mt-2 block w-full border-gray-100 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm py-3">{{ old('description', $deduction->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-50">
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 py-3 px-8 rounded-xl shadow-lg shadow-indigo-100 text-sm font-black uppercase tracking-wider transition-all">
                                {{ __('Update Record') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
