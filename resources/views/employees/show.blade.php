<x-app-layout>
    @section('title', 'Employee Profile - ' . $employee->name)

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center">
                    <a href="{{ route('employees.index') }}" class="mr-6 p-3 bg-white text-gray-400 hover:text-gray-900 rounded-2xl shadow-sm border border-gray-100 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <div>
                        <h2 class="text-3xl font-black text-gray-900 tracking-tight">{{ $employee->name }}</h2>
                        <p class="text-sm text-indigo-600 font-black uppercase tracking-widest mt-1">{{ $employee->role }} • {{ $employee->profile->employee_number ?? 'ID: PENDING' }}</p>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('employees.edit', $employee->id) }}" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all">
                        Edit Profile
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Sidebar Summary -->
                <div class="space-y-8">
                    <!-- Identity Card -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 -z-0"></div>
                        <div class="relative z-10">
                            <div class="w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center text-white text-3xl font-black mb-6 shadow-xl shadow-indigo-100">
                                {{ substr($employee->name, 0, 1) }}
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest">Post Applied For</h4>
                                <p class="text-lg font-bold text-gray-900">{{ $employee->profile->post_applied_for ?? $employee->designation }}</p>
                            </div>
                            <div class="mt-6 pt-6 border-t border-gray-50 flex items-center justify-between">
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Base Salary</h4>
                                    <p class="text-xl font-black text-indigo-600">₹{{ number_format($employee->salary ?? 0, 2) }}</p>
                                </div>
                                <div class="text-right">
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</h4>
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $employee->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $employee->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Contacts -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                        <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6">Contact Channels</h3>
                        <div class="space-y-6">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Mobile</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $employee->phone }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div class="truncate">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Email</p>
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ $employee->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-red-50 text-red-600 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-red-400 uppercase tracking-widest">Emergency</p>
                                    <p class="text-sm font-bold text-red-700">{{ $employee->profile->emergency_contact ?? 'NOT PROVIDED' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Info -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Personal Profile -->
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50 flex items-center">
                            <div class="w-2 h-8 bg-indigo-600 rounded-full mr-4"></div>
                            <h3 class="text-lg font-black text-gray-900 tracking-tight">Personal Background</h3>
                        </div>
                        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-6">
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Father / Husband Name</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->father_husband_name ?? '-' }}</p>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Mother Name (Age)</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->mother_name ?? '-' }} ({{ $employee->profile->mother_age ?? '-' }})</p>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Date of Birth</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->dob ? $employee->profile->dob->format('d M, Y') : '-' }}</p>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Blood Group / Height / Weight</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->blood_group ?? '-' }} • {{ $employee->profile->height ?? '-' }}cm • {{ $employee->profile->weight ?? '-' }}kg</p>
                                </div>
                            </div>
                            <div class="space-y-6">
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Nominee & Relation</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->nominee_name ?? '-' }} ({{ $employee->profile->nominee_relation ?? '-' }})</p>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Marital Status</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->marital_status ?? '-' }}</p>
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Education</h4>
                                    <p class="text-sm font-bold text-gray-800">{{ $employee->profile->education ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documentation -->
                    <div class="bg-indigo-900 text-white rounded-3xl shadow-2xl p-8 relative overflow-hidden">
                        <div class="absolute top-0 right-0 opacity-10 -mr-8 -mt-8">
                            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                        </div>
                        <h3 class="text-xs font-black text-indigo-300 uppercase tracking-[0.2em] mb-8">Official Documentation</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                            <div>
                                <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Aadhar Card</h4>
                                <p class="text-lg font-black tracking-widest">{{ $employee->profile->aadhar_no ?? 'NOT RECORDED' }}</p>
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">PAN Card</h4>
                                <p class="text-lg font-black tracking-widest">{{ $employee->profile->pan_card_no ?? 'NOT RECORDED' }}</p>
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Election Card</h4>
                                <p class="text-sm font-bold">{{ $employee->profile->election_card_no ?? '-' }}</p>
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Driving Licence</h4>
                                <p class="text-sm font-bold">{{ $employee->profile->driving_licence_no ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Family & Children -->
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50 flex items-center">
                            <div class="w-2 h-8 bg-green-500 rounded-full mr-4"></div>
                            <h3 class="text-lg font-black text-gray-900 tracking-tight">Family Details</h3>
                        </div>
                        <div class="p-8">
                            @php $children = $employee->profile->children_details ?? []; @endphp
                            @if(count($children) > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($children as $child)
                                        <div class="flex items-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-600 mr-4 shadow-sm font-bold">
                                                C
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-800">{{ $child['name'] }}</p>
                                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Age: {{ $child['age'] }} Years</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-400 italic text-sm">No children details recorded.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Experience History -->
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-8 border-b border-gray-50 flex items-center">
                            <div class="w-2 h-8 bg-emerald-500 rounded-full mr-4"></div>
                            <h3 class="text-lg font-black text-gray-900 tracking-tight">Professional History</h3>
                        </div>
                        <div class="p-8 space-y-6">
                            @php $experiences = $employee->profile->work_experience ?? []; @endphp
                            @forelse($experiences as $exp)
                                <div class="relative pl-8 border-l-2 border-emerald-100 pb-2">
                                    <div class="absolute -left-[9px] top-0 w-4 h-4 bg-emerald-500 rounded-full border-4 border-white shadow-sm"></div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                        <h4 class="text-md font-black text-gray-800">{{ $exp['org'] }}</h4>
                                        <span class="text-[10px] font-black bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full uppercase tracking-widest">
                                            {{ \Carbon\Carbon::parse($exp['from'])->format('M Y') }} - {{ \Carbon\Carbon::parse($exp['to'])->format('M Y') }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-bold text-indigo-600">{{ $exp['designation'] }}</p>
                                    <p class="text-xs text-gray-500 mt-2 font-medium">Reason for leaving: <span class="text-gray-700 italic">{{ $exp['reason'] }}</span></p>
                                    <p class="text-xs font-black text-gray-400 mt-2">Last Salary: ₹{{ number_format($exp['salary'] ?? 0, 2) }}</p>
                                </div>
                            @empty
                                <p class="text-gray-400 italic text-sm">No previous experience recorded.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
