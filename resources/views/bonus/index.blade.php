<x-app-layout>
    @section('title', 'Bonus Calculation')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Bonus Calculation Statement</h2>
                        <div class="flex space-x-3">
                            <a href="{{ route('bonus.export') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150">
                                Export Bonus Statement (PDF)
                            </a>
                        </div>
                    </div>

                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
                        <strong>Calculation Rule:</strong> Bonus is calculated as **8.33%** of the monthly salary. Annualized values are based on 12 months.
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[1000px]">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                    <th class="p-4 font-medium border-b">Sr No.</th>
                                    <th class="p-4 font-medium border-b">Employee Name</th>
                                    <th class="p-4 font-medium border-b">Designation</th>
                                    <th class="p-4 font-medium border-b text-right">Basic Salary (Monthly)</th>
                                    <th class="p-4 font-medium border-b text-right text-indigo-600 font-bold">Monthly Bonus (8.33%)</th>
                                    <th class="p-4 font-medium border-b text-right text-indigo-700 font-bold">Annual Bonus</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($employees as $emp)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-4 text-gray-500">{{ $loop->iteration }}</td>
                                        <td class="p-4 font-bold text-gray-900">{{ $emp->name }}</td>
                                        <td class="p-4 text-gray-600">{{ $emp->designation ?? 'N/A' }}</td>
                                        <td class="p-4 text-right font-medium">₹{{ number_format($emp->salary, 2) }}</td>
                                        <td class="p-4 text-right font-bold text-indigo-600">₹{{ number_format($emp->bonus_monthly, 2) }}</td>
                                        <td class="p-4 text-right font-bold text-indigo-800 text-base">₹{{ number_format($emp->bonus_annual, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-8 text-center text-gray-500 italic">No employees found in the system.</td>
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
