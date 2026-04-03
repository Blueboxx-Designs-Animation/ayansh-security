<x-app-layout>
    @section('title', 'Deployments')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Employee Deployment Summary</h2>
                        <a href="{{ route('deployments.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            + Deploy Employee
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="space-y-6">
                        @forelse($clients as $client)
                            <div class="border rounded-lg overflow-hidden shadow-sm">
                                <div class="bg-gray-50 px-6 py-4 flex justify-between items-center border-b">
                                    <h3 class="text-lg font-bold text-gray-700">{{ $client->name }}</h3>
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full">
                                        {{ $client->deployments->count() }} Employees
                                    </span>
                                </div>
                                <div class="p-0">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-white text-gray-500 text-xs uppercase tracking-wider">
                                                <th class="px-6 py-3 font-bold border-b text-center">Employee Name</th>
                                                <th class="px-6 py-3 font-bold border-b text-center">Designation</th>
                                                <th class="px-6 py-3 font-bold border-b text-center">Start Date</th>
                                                <th class="px-6 py-3 font-bold border-b text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-sm divide-y divide-gray-100">
                                            @forelse($client->deployments as $deployment)
                                                <tr class="hover:bg-gray-50 transition-colors">
                                                    <td class="px-6 py-4 text-gray-700 font-semibold text-center">{{ $deployment->employee->name }}</td>
                                                    <td class="px-6 py-4 text-gray-500 text-center">{{ $deployment->employee->designation ?? 'N/A' }}</td>
                                                    <td class="px-6 py-4 text-gray-500 text-center">{{ \Carbon\Carbon::parse($deployment->start_date)->format('d M, Y') }}</td>
                                                    <td class="px-6 py-4 text-center">
                                                        <form action="{{ route('deployments.destroy', $deployment->id) }}" method="POST" class="inline">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs" onclick="return confirm('End this deployment?')">End Deployment</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400 italic">No employees assigned to this client.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-gray-500 italic">No clients found. Add a client first to deploy employees.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
