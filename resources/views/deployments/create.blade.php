<x-app-layout>
    @section('title', 'Deployments - Create')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center mb-6">
                        <a href="{{ route('deployments.index') }}" class="mr-4 text-gray-500 hover:text-gray-700">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </a>
                        <h2 class="text-2xl font-bold text-gray-800">Assign Employee to Client</h2>
                    </div>

                    <form action="{{ route('deployments.store') }}" method="POST" class="space-y-6" id="deploymentForm">
                        @csrf
                        
                        <div>
                            <x-input-label for="user_ids" :value="__('Select Employees (Multiple Selection Allowed)')" />
                            <select id="user_ids" name="user_ids[]" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required multiple size="8">
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ (is_array(old('user_ids')) && in_array($employee->id, old('user_ids'))) ? 'selected' : '' }}>
                                        {{ $employee->name }} ({{ $employee->designation ?? 'No Role' }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1 italic">Note: Only employees who are currently not assigned to any site are shown. Hold Ctrl (Cmd) to select multiple.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('user_ids')" />
                        </div>

                        <div>
                            <x-input-label for="client_id" :value="__('Select Client / Site')" />
                            <select id="client_id" name="client_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="" disabled selected>Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('client_id')" />
                        </div>

                        <div>
                            <x-input-label for="start_date" :value="__('Deployment Start Date')" />
                            <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', date('Y-m-d'))" required />
                            <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Deploy Now') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
