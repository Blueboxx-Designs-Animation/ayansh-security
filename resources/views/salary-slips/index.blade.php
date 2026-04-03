<x-app-layout>
    @section('title', 'Salary-slips')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Salary Slips</h2>
                        <div class="flex space-x-3">
                            <a href="{{ route('salary-slips.download-sheet', ['type' => 'Local']) }}" class="inline-flex items-center px-4 py-2 bg-orange-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-orange-600 focus:bg-orange-600 active:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Download Local Sheet
                            </a>
                            <a href="{{ route('salary-slips.download-sheet', ['type' => 'Company']) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Download Company Sheet
                            </a>
                            <a href="{{ route('salary-slips.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                + Generate Salary Slip
                            </a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[1000px]">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-medium border-b">Sr No.</th>
                                    <th class="p-4 font-medium border-b">Type</th>
                                    <th class="p-4 font-medium border-b">Name</th>
                                    <th class="p-4 font-medium border-b">Design.</th>
                                    <th class="p-4 font-medium border-b">Site/Loc.</th>
                                    <th class="p-4 font-medium border-b text-right">Fixed Sal.</th>
                                    <th class="p-4 font-medium border-b text-center">OT Days</th>
                                    <th class="p-4 font-medium border-b text-right text-indigo-600 font-bold">Gross Sal.</th>
                                    <th class="p-4 font-medium border-b text-right text-red-600 font-bold">Total Ded.</th>
                                    <th class="p-4 font-medium border-b text-right text-green-600 font-bold">Net Sal.</th>
                                    <th class="p-4 font-medium border-b text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($salarySlips as $slip)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-4 text-gray-500">{{ $loop->iteration }}</td>
                                        <td class="p-4">
                                            <span class="px-2 py-1 text-xs font-bold rounded {{ $slip->type === 'Company' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                                {{ $slip->type }}
                                            </span>
                                        </td>
                                        <td class="p-4 font-bold text-gray-900">{{ $slip->name }}</td>
                                        <td class="p-4 text-gray-600">{{ $slip->design }}</td>
                                        <td class="p-4 text-gray-600">{{ $slip->site }}</td>
                                        <td class="p-4 text-right">₹{{ number_format($slip->fixed_salary, 2) }}</td>
                                        <td class="p-4 text-center">{{ $slip->over_time_days }}</td>
                                        <td class="p-4 text-right font-semibold text-indigo-700">₹{{ number_format($slip->gross_salary, 2) }}</td>
                                        <td class="p-4 text-right font-semibold text-red-600">₹{{ number_format($slip->total_deduction, 2) }}</td>
                                        <td class="p-4 text-right font-bold text-green-700 text-lg">₹{{ number_format($slip->net_salary, 2) }}</td>
                                        <td class="p-4 text-right space-x-2">
                                            <a href="{{ route('salary-slips.pdf', $slip->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium" target="_blank">PDF</a>
                                            <form action="{{ route('salary-slips.destroy', $slip->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure?')">
                                                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="p-8 text-center text-gray-500 italic">No salary slips generated yet.</td>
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
