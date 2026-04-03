<x-app-layout>
    @section('title', 'Deductions - List')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Financial Deductions</h2>
                        <a href="{{ route('deductions.create', ['preselect_advance' => request('type') == 'Advance']) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-indigo-100">
                            + Add New Record
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-400 text-emerald-700 text-sm font-medium rounded-r-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto bg-gray-50 rounded-2xl border border-gray-100">
                        <table class="w-full text-sm text-left">
                            <thead>
                                <tr class="text-xs text-gray-400 uppercase tracking-widest border-b border-gray-200">
                                    <th class="px-6 py-4 font-black">Employee & Father Name</th>
                                    <th class="px-6 py-4 font-black">Unit / Site</th>
                                    <th class="px-6 py-4 font-black">Type(s)</th>
                                    <th class="px-6 py-4 font-black">Amount</th>
                                    <th class="px-6 py-4 font-black">Payment Mode</th>
                                    <th class="px-6 py-4 font-black text-right">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($deductions as $deduction)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs mr-3 shrink-0">
                                                    {{ substr($deduction->user->name, 0, 1) }}
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-gray-900">{{ $deduction->user->name }}</span>
                                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">F/H: {{ $deduction->father_name ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 font-medium">
                                            {{ $deduction->unit ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs">
                                            <div class="flex flex-col gap-2">
                                                <div class="flex flex-wrap gap-1">
                                                    @php $types = is_array($deduction->type) ? $deduction->type : explode(',', $deduction->type); @endphp
                                                    @foreach($types as $type)
                                                        @php $type = trim($type); @endphp
                                                        <span class="px-2 py-1 rounded-lg font-black uppercase tracking-wider
                                                            {{ $type == 'Penalty' ? 'bg-red-100 text-red-700' : 
                                                            ($type == 'Loan' ? 'bg-blue-100 text-blue-700' : 
                                                            ($type == 'Advance' ? 'bg-indigo-100 text-indigo-700' : 
                                                            ($type == 'Uniform' ? 'bg-orange-100 text-orange-700' : 
                                                            ($type == 'Rasan' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700')))) }}">
                                                            {{ $type }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                                @if(in_array('Uniform', $types) && !empty($deduction->uniform_items))
                                                    <div class="flex flex-wrap gap-1">
                                                        @foreach($deduction->uniform_items as $item)
                                                            <span class="text-[9px] font-bold text-orange-600 bg-orange-50 px-1.5 py-0.5 rounded border border-orange-100 italic">
                                                                + {{ $item }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-black text-gray-900">₹{{ number_format($deduction->amount, 2) }}</td>
                                        <td class="px-6 py-4">
                                            @if($deduction->payment_mode)
                                                <div class="flex flex-col">
                                                    <span class="text-[10px] font-black uppercase {{ $deduction->payment_mode == 'online' ? 'text-indigo-600' : 'text-gray-500' }}">
                                                        {{ $deduction->payment_mode }}
                                                    </span>
                                                    @if($deduction->payment_mode == 'online')
                                                        <span class="text-[9px] text-gray-400 leading-tight">
                                                            {{ strtoupper($deduction->online_id_type) }}: {{ $deduction->online_id_value }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-right text-gray-500 font-medium">{{ \Carbon\Carbon::parse($deduction->date)->format('d M, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">No deductions found.</td>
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