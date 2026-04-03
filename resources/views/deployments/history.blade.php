<x-app-layout>
    @section('title', 'Deployments - History')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Past Employee Deployments</h2>
                        <a href="{{ route('deployments.index') }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Back to Active Deployments
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                    <th class="px-6 py-4 font-bold border-b text-center">ID</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Employee Name</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Client / Site</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Start Date</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">End Date</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Duration</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($deployments as $deployment)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-gray-900 text-center">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 text-gray-700 font-semibold text-center">{{ $deployment->employee->name }}</td>
                                        <td class="px-6 py-4 text-gray-700 text-center">{{ $deployment->client->name }}</td>
                                        <td class="px-6 py-4 text-gray-500 text-center">{{ \Carbon\Carbon::parse($deployment->start_date)->format('d M, Y') }}</td>
                                        <td class="px-6 py-4 text-gray-500 text-center">{{ \Carbon\Carbon::parse($deployment->end_date)->format('d M, Y') }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                                                {{ \Carbon\Carbon::parse($deployment->start_date)->diffInDays(\Carbon\Carbon::parse($deployment->end_date)) }} Days
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-8 text-center text-gray-500 italic">No past deployment records found.</td>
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
