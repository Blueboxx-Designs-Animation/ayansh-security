<x-app-layout>
    @section('title', 'Quotations')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Quotations</h2>
                        <a href="{{ route('quotations.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            + Add Quotation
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
                                    <th class="px-6 py-4 font-bold border-b text-center">ID</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Client Name</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Type</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Total Amount</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Status</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Date</th>
                                    <th class="px-6 py-4 font-bold border-b text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-100">
                                @forelse($quotations as $quotation)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-gray-900 text-center">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 text-gray-700 font-semibold text-center">{{ $quotation->client_name }}</td>
                                        <td class="px-6 py-4 text-gray-500 text-center">
                                            @if($quotation->type === 'commercial_a') Compliance Quotation
                                            @elseif($quotation->type === 'commercial_b') Non-Compliance Quotation
                                            @elseif($quotation->type === 'residencia') Lumpsum Quotation
                                            @else {{ $quotation->type }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 text-center">₹{{ number_format($quotation->total_amount, 2) }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 {{ $quotation->status === 'Approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full text-xs font-medium">
                                                {{ $quotation->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 text-center">{{ \Carbon\Carbon::parse($quotation->date)->format('d M, Y') }}</td>
                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('quotations.pdf', $quotation->id) }}" class="text-red-500 hover:text-red-700 font-medium mr-3" target="_blank">PDF</a>
                                            <a href="{{ route('quotations.edit', $quotation->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                                            <form action="{{ route('quotations.destroy', $quotation->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-8 text-center text-gray-500 italic">No quotations found. Click "Add Quotation" to create one.</td>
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
