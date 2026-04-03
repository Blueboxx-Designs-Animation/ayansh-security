<x-app-layout>
    @section('title', 'Employees')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Employee Management</h2>
                        <a href="{{ route('employees.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            + Add Employee
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-center border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-medium border-b">ID</th>
                                    <th class="p-4 font-medium border-b">Name</th>
                                    <th class="p-4 font-medium border-b">Designation</th>
                                    <th class="p-4 font-medium border-b">Bank A/C</th>
                                    <th class="p-4 font-medium border-b">Status</th>
                                    <th class="p-4 font-medium border-b text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($employees as $employee)
                                    <tr class="hover:bg-gray-50 transition-colors text-center">
                                        <td class="p-4 font-medium text-gray-900">{{ $loop->iteration }}</td>
                                        <td class="p-4">
                                            <div class="font-semibold text-gray-700">{{ $employee->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $employee->email }}</div>
                                        </td>
                                        <td class="p-4 text-gray-500 italic">{{ $employee->designation ?? 'N/A' }}</td>
                                        <td class="p-4 text-gray-500">
                                            <div class="text-xs font-semibold">{{ $employee->bank_name ?? 'N/A' }}</div>
                                            <div class="text-xs">{{ $employee->account_number ?? 'N/A' }}</div>
                                        </td>
                                        <td class="p-4">
                                            <span class="px-2 py-1 {{ $employee->status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} rounded-full text-xs font-medium">
                                                {{ $employee->status }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-right">
                                            <a href="{{ route('employees.edit', $employee->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                                            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-8 text-center text-gray-500 italic">No employees found. Click "Add Employee" to create one.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
