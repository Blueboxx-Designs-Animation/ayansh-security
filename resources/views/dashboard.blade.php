<x-app-layout>
    @section('title', 'Dashboard')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            
            @php 
                $user = auth()->user();
                $today = $today ?? now()->format('Y-m-d');
                $sites = $sites ?? collect([]);
                $tasks = $tasks ?? collect([]);
                $incidents = $incidents ?? collect([]);
                $guards = $guards ?? collect([]);

                // Summary Counts Fallbacks
                $totalSites = $totalSites ?? 0;
                $totalGuards = $totalGuards ?? 0;
                $presentGuards = $presentGuards ?? 0;
                $absentGuards = $absentGuards ?? 0;
                $totalTeamMembers = $totalTeamMembers ?? 0;
                $totalClients = $totalClients ?? 0;
                $totalRevenue = $totalRevenue ?? 0;
                $totalQuotations = $totalQuotations ?? 0;
                $leads = $leads ?? 0;
                $converted = $converted ?? 0;
            @endphp

            @if(auth()->check() && $user->isHR() && !$user->isAdmin())
                <!-- Unified HR Metrics Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">


                    <!-- Total Employees -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-indigo-50 text-indigo-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total Employees</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalEmployees ?? '0' }}</p>
                    </div>

                    <!-- Active Employees -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-emerald-50 text-emerald-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Active Employees</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $activeEmployees ?? '0' }}</p>
                    </div>

                    <!-- New Joinees -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-blue-50 text-blue-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">New Joinees</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $newJoinees ?? '0' }}</p>
                    </div>


                    <!-- Top Performers -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-emerald-50 text-emerald-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Top Performers</p>
                        <p class="text-3xl font-bold text-gray-900">12</p>
                    </div>

                    <!-- Low Performance -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-red-50 text-red-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Low Performance</p>
                        <p class="text-3xl font-bold text-gray-900">3</p>
                    </div>

                    <!-- Pending Reviews -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-yellow-50 text-yellow-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Pending Reviews</p>
                        <p class="text-3xl font-bold text-gray-900">15</p>
                    </div>

                    <!-- Processed Payroll -->
                    <div class="bg-indigo-600 rounded-xl shadow-md border border-indigo-700 p-6 flex flex-col items-start hover:shadow-lg transition-shadow relative overflow-hidden text-white">
                        <div class="absolute right-0 top-0 opacity-10">
                            <svg class="w-32 h-32 -mr-8 -mt-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="p-3 rounded-lg bg-white bg-opacity-20 backdrop-blur-sm text-white mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-indigo-100 text-sm font-medium uppercase tracking-wider mb-1">Payroll Processed</p>
                        <p class="text-3xl font-black">₹14.5L</p>
                    </div>

                    <!-- Pending Approvals -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-orange-50 text-orange-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Salary Pending</p>
                        <p class="text-3xl font-bold text-gray-900">18</p>
                    </div>

                    <!-- Bonus/Incentives -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow">
                        <div class="p-3 rounded-lg bg-blue-50 text-blue-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Bonus / Incentives</p>
                        <p class="text-3xl font-bold text-gray-900">₹45K</p>
                    </div>

                </div>

                <!-- Main Content Sections -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- Recent Quotations -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Recent Quotations</h3>
                            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">View All &rarr;</a>
                        </div>
                        <div class="p-0">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                        <th class="p-4 font-medium">Client</th>
                                        <th class="p-4 font-medium">Type</th>
                                        <th class="p-4 font-medium">Status</th>
                                        <th class="p-4 font-medium text-right">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm divide-y divide-gray-100">
                                    @forelse($recentQuotations as $quotation)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="p-4 font-medium text-gray-900">{{ $quotation->client_name }}</td>
                                            <td class="p-4 text-gray-500">{{ $quotation->type }}</td>
                                            <td class="p-4">
                                                <span class="px-2 py-1 {{ $quotation->status === 'Approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full text-xs font-medium">
                                                    {{ $quotation->status }}
                                                </span>
                                            </td>
                                            <td class="p-4 text-right text-gray-500">{{ \Carbon\Carbon::parse($quotation->date)->format('d M') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="p-4 text-center text-gray-500 italic">No recent quotations.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recent Deductions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Recent Deductions</h3>
                            <button class="text-sm bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg hover:bg-indigo-100 font-medium transition-colors">+ Add Deduction</button>
                        </div>
                        <div class="p-0">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                        <th class="p-4 font-medium">Employee</th>
                                        <th class="p-4 font-medium">Type</th>
                                        <th class="p-4 font-medium text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm divide-y divide-gray-100">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-4 flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-xs">AM</div>
                                            <span class="font-medium text-gray-900">Amit Mishra</span>
                                        </td>
                                        <td class="p-4 text-gray-500">Advance</td>
                                        <td class="p-4 text-right font-medium text-red-600">- ₹5,000</td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-4 flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-xs">VK</div>
                                            <span class="font-medium text-gray-900">Vikas Kumar</span>
                                        </td>
                                        <td class="p-4 text-gray-500">Uniform</td>
                                        <td class="p-4 text-right font-medium text-red-600">- ₹1,200</td>
                                    </tr>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="p-4 flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-xs">SK</div>
                                            <span class="font-medium text-gray-900">Sunil Khanna</span>
                                        </td>
                                        <td class="p-4 text-gray-500">Penalty - Late</td>
                                        <td class="p-4 text-right font-medium text-red-600">- ₹500</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            @elseif(auth()->check() && ($user->isSuperAdmin() || $user->isAdmin()))
                <!-- Admin Metrics Grid -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Admin Overview ({{ $user->role }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">


                        <!-- Total Guards -->
                        <div class="lg:col-span-3 md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow relative overflow-hidden group">
                            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                            <div class="p-3 rounded-xl bg-blue-100 text-blue-700 mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500 mb-1 z-10 w-full">Total Guards</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $totalGuards ?? 0 }}</p>
                        </div>

                        <!-- Total Team Members -->
                        <div class="lg:col-span-3 md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow relative overflow-hidden group">
                            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-purple-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                            <div class="p-3 rounded-xl bg-purple-100 text-purple-700 mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500 mb-1 z-10 w-full">Team Members</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $totalTeamMembers ?? 0 }}</p>
                        </div>

                        <!-- Total Clients -->
                        <div class="lg:col-span-3 md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow relative overflow-hidden group">
                            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-cyan-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                            <div class="p-3 rounded-xl bg-cyan-100 text-cyan-700 mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500 mb-1 z-10 w-full">Total Clients</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $totalClients ?? 0 }}</p>
                        </div>

                        <!-- Total Revenue -->
                        <div class="lg:col-span-3 md:col-span-1 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-xl shadow-lg border border-indigo-700 p-6 flex flex-col items-start hover:shadow-xl transition-shadow relative overflow-hidden group text-white">
                            <div class="absolute right-0 top-0 opacity-10 group-hover:opacity-20 transition-opacity duration-500">
                                <svg class="w-32 h-32 -mr-8 -mt-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                            </div>
                            <div class="p-3 rounded-xl bg-white bg-opacity-20 backdrop-blur-sm text-white mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-indigo-100 text-sm font-semibold tracking-wide mb-1 z-10 uppercase w-full">Total Revenue</p>
                            <p class="text-3xl font-black z-10">₹{{ number_format($totalRevenue ?? 0, 2) }}</p>
                        </div>

                        <!-- Total Quotations -->
                        <div class="lg:col-span-4 md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow relative overflow-hidden group">
                            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-orange-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                            <div class="p-3 rounded-xl bg-orange-100 text-orange-700 mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500 mb-1 z-10 w-full">Total Quotations</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $totalQuotations ?? 0 }}</p>
                        </div>

                        <!-- Leads -->
                        <div class="lg:col-span-4 md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow relative overflow-hidden group">
                            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                            <div class="p-3 rounded-xl bg-amber-100 text-amber-700 mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500 mb-1 z-10 w-full">Leads (Pending)</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $leads ?? 0 }}</p>
                        </div>

                        <!-- Converted -->
                        <div class="lg:col-span-4 md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start hover:shadow-md transition-shadow relative overflow-hidden group">
                            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                            <div class="p-3 rounded-xl bg-emerald-100 text-emerald-700 mb-4 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-500 mb-1 z-10 w-full">Converted (Approved)</p>
                            <p class="text-3xl font-black text-gray-900 z-10">{{ $converted ?? 0 }}</p>
                        </div>

                    </div>
                </div>
            @elseif(auth()->check() && $user->isSupervisor())
                <!-- Supervisor Dashboard -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Supervisor Overview</h2>

                    <!-- 1. Top Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start">
                            <div class="p-3 rounded-lg bg-blue-50 text-blue-600 mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Assigned Sites</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalSites ?? 0 }}</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-start">
                            <div class="p-3 rounded-lg bg-purple-50 text-purple-600 mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Guards</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalGuards ?? 0 }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- 3. Site Management -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-800 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    Assigned Sites
                                </h3>
                            </div>
                            <div class="p-4 space-y-4">
                                @foreach($sites as $site)
                                    <div class="p-3 border border-gray-100 rounded-lg bg-gray-50">
                                        <div class="flex justify-between items-start mb-2">
                                            <h4 class="font-bold text-gray-900">{{ $site->name }}</h4>
                                            <span class="text-xs text-indigo-600 font-semibold">{{ $site->deployments->count() }} Guards</span>
                                        </div>
                                        <p class="text-xs text-gray-500 mb-3"><svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>{{ $site->address }}</p>
                                        <div class="flex space-x-2">
                                            <button class="flex-1 text-[10px] bg-white border border-gray-200 py-1.5 rounded hover:bg-gray-100 transition-colors">Mark Site Visit</button>
                                            <button class="flex-1 text-[10px] bg-white border border-gray-200 py-1.5 rounded hover:bg-gray-100 transition-colors">Site Report</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 5. Tasks & Duty Assignment -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-2">
                            <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                <h3 class="font-bold text-gray-800 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Daily Tasks & Assignments
                                </h3>
                                <button onclick="document.getElementById('taskModal').classList.remove('hidden')" class="text-xs bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700 transition-colors">Assign Task</button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
                                <div class="md:col-span-2">
                                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Pending Tasks</h4>
                                    <div class="space-y-3">
                                        @forelse($tasks as $task)
                                            <div class="flex items-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                                                <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center mr-4">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                                </div>
                                                <div class="flex-1">
                                                    <h5 class="text-sm font-bold text-gray-900">{{ $task->title }}</h5>
                                                    <p class="text-xs text-gray-500">{{ $task->assignedGuard->name }} @ {{ $task->site->name }}</p>
                                                </div>
                                                <span class="text-[10px] px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full font-bold">{{ $task->status }}</span>
                                            </div>
                                        @empty
                                            <p class="text-sm text-gray-500 italic">No tasks assigned for today.</p>
                                        @endforelse
                                    </div>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Instructions</h4>
                                    <p class="text-xs text-gray-600 leading-relaxed mb-4 italic italic">Ensure all entry/exit points are logged. Special focus on the main warehouse gate for today's delivery.</p>
                                    <div class="p-3 bg-white rounded-lg border border-gray-200">
                                        <p class="text-[10px] font-bold text-gray-900 mb-1">Emergency Contact</p>
                                        <p class="text-xs text-indigo-600 font-bold">Admin: +91 9998887776</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Incident Reporting -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                <h3 class="font-bold text-gray-800 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    Incident Logs
                                </h3>
                                <button onclick="document.getElementById('incidentModal').classList.remove('hidden')" class="text-xs bg-red-600 text-white px-3 py-1.5 rounded-lg hover:bg-red-700 transition-colors">Report Incident</button>
                            </div>
                            <div class="p-4 space-y-3">
                                @forelse($incidents as $incident)
                                    <div class="p-3 border-l-4 border-red-500 bg-red-50 rounded-r-lg">
                                        <h5 class="text-sm font-bold text-gray-900">{{ $incident->title }}</h5>
                                        <p class="text-[11px] text-gray-600 mb-1">{{ Str::limit($incident->description, 60) }}</p>
                                        <div class="flex justify-between items-center">
                                            <span class="text-[10px] text-gray-400">{{ $incident->created_at->diffForHumans() }}</span>
                                            <span class="text-[10px] px-2 py-0.5 bg-red-100 text-red-700 rounded-full font-bold uppercase">{{ $incident->priority }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-8">
                                        <svg class="w-12 h-12 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="text-sm text-gray-400">All quiet for now. No incidents reported.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- 7. Daily Report Submission -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-800 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Submit End-of-Day Report
                                </h3>
                            </div>
                            <div class="p-6">
                                <form action="{{ route('supervisor.reports.store') }}" method="POST" class="space-y-4">
                                    @csrf
                                    <input type="hidden" name="date" value="{{ $today }}">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Activities Summary</label>
                                        <textarea name="site_activity" rows="2" class="w-full text-sm border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Summarize today's site activities..."></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Issues & Remarks</label>
                                        <textarea name="issues_remarks" rows="2" class="w-full text-sm border-gray-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Any issues encountered?"></textarea>
                                    </div>
                                    <button type="submit" class="w-full py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200">Submit Daily Report to Admin</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modals -->
                <!-- Task Assignment Modal -->
                <div id="taskModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-gray-900">Assign New Task</h3>
                            <button onclick="document.getElementById('taskModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <form action="{{ route('supervisor.tasks.store') }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <input type="hidden" name="due_date" value="{{ $today }}">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Select Guard</label>
                                <select name="guard_id" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    @foreach($guards as $guard)
                                        <option value="{{ $guard->id }}">{{ $guard->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Select Site</label>
                                <select name="client_id" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Task Title</label>
                                <input type="text" name="title" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g., Night Shift Checklist">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Instructions</label>
                                <textarea name="description" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Special instructions..."></textarea>
                            </div>
                            <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors">Confirm Assignment</button>
                        </form>
                    </div>
                </div>

                <!-- Incident Report Modal -->
                <div id="incidentModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-xl font-bold text-gray-900">Report Incident</h3>
                            <button onclick="document.getElementById('incidentModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <form action="{{ route('supervisor.incidents.store') }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Site Location</label>
                                <select name="client_id" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Incident Type</label>
                                <select name="type" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Security Breach">Security Breach</option>
                                    <option value="Medical Emergency">Medical Emergency</option>
                                    <option value="Fire Incident">Fire Incident</option>
                                    <option value="Staff Dispute">Staff Dispute</option>
                                    <option value="Other Issue">Other Issue</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Priority</label>
                                <select name="priority" class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                    <option value="URGENT">URGENT</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Incident Details</label>
                                <input type="text" name="title" required class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Brief title">
                                <textarea name="description" rows="3" required class="w-full mt-2 rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Detailed description..."></textarea>
                            </div>
                            <button type="submit" class="w-full py-3 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition-colors font-bold uppercase tracking-wider animate-pulse">Trigger Alert & Submit</button>
                        </form>
                    </div>
                </div>

            @elseif(auth()->check() && $user->isGuard())
                <!-- Security Guard Dashboard -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Guard Portal ({{ $user->name }})</h2>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


                        <!-- My Active Deployment -->
                        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                Current Assignment
                            </h3>
                            @if($deployment)
                                <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-100">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 class="text-xl font-bold text-indigo-900">{{ $deployment->client->name }}</h4>
                                            <p class="text-indigo-600">{{ $deployment->client->address }}</p>
                                        </div>
                                        <span class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-full uppercase tracking-wider">Active</span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div class="bg-white p-3 rounded-lg shadow-sm">
                                            <p class="text-gray-500 text-xs">Started On</p>
                                            <p class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($deployment->start_date)->format('d M, Y') }}</p>
                                        </div>
                                        <div class="bg-white p-3 rounded-lg shadow-sm">
                                            <p class="text-gray-500 text-xs">Supervisor</p>
                                            <p class="font-bold text-gray-900">{{ $deployment->supervisor->name ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                                    <p class="text-gray-500 italic">No active site assignment found. Please contact HR.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Useful Links -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Links</h3>
                            <div class="space-y-3">
                                <a href="#" class="block p-3 rounded-lg bg-gray-50 hover:bg-indigo-50 text-gray-700 hover:text-indigo-700 font-medium transition-colors">My Shift Schedule</a>
                                <a href="#" class="block p-3 rounded-lg bg-gray-50 hover:bg-indigo-50 text-gray-700 hover:text-indigo-700 font-medium transition-colors">Training Materials</a>
                                <a href="#" class="block p-3 rounded-lg bg-gray-50 hover:bg-indigo-50 text-gray-700 hover:text-indigo-700 font-medium transition-colors">Emergency Contacts</a>
                            </div>
                        </div>

                    </div>
                </div>

            @elseif(auth()->check() && $user->isAccounts())
                <!-- Accounts Dashboard -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Finance Overview</h2>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Revenue (Approved)</p>
                            <p class="text-3xl font-black text-indigo-600">₹{{ number_format($totalRevenue ?? 0, 2) }}</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <p class="text-sm font-medium text-gray-500 mb-1">Total Payroll (This Month)</p>
                            <p class="text-3xl font-black text-emerald-600">₹{{ number_format($totalPayroll ?? 0, 2) }}</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
                            <a href="{{ route('salary-slips.create') }}" class="py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors text-center">Process New Payroll</a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Recent Slips -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-4 border-b border-gray-100 flex justify-between items-center">
                                <h3 class="font-bold text-gray-800">Recent Salary Slips</h3>
                                <a href="{{ route('salary-slips.index') }}" class="text-xs text-indigo-600 font-bold">View All &rarr;</a>
                            </div>
                            <div class="p-0">
                                <table class="w-full text-sm text-left">
                                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                                        <tr>
                                            <th class="p-4">Employee</th>
                                            <th class="p-4">Net Salary</th>
                                            <th class="p-4 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @forelse($recentSlips as $slip)
                                            <tr class="hover:bg-gray-50">
                                                <td class="p-4 font-medium">{{ $slip->user->name }}</td>
                                                <td class="p-4 font-bold text-gray-900">₹{{ number_format($slip->net_salary, 2) }}</td>
                                                <td class="p-4 text-right">
                                                    <a href="{{ route('salary-slips.pdf', $slip->id) }}" class="text-indigo-600 hover:text-indigo-900">PDF</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="p-4 text-center text-gray-500 italic">No slips generated recently.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 class="font-bold text-gray-800 mb-4">Accounting Actions</h3>
                            <div class="grid grid-cols-1 gap-3">
                                <a href="{{ route('quotations.index') }}" class="p-4 border border-gray-100 rounded-xl bg-gray-50 hover:bg-white hover:shadow-md transition-all flex items-center">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center mr-4"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg></div>
                                    <span class="font-bold text-gray-700">Manage Invoices & Billing</span>
                                </a>
                                <a href="#" class="p-4 border border-gray-100 rounded-xl bg-gray-50 hover:bg-white hover:shadow-md transition-all flex items-center">
                                    <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center mr-4"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                                    <span class="font-bold text-gray-700">Track Expenses</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            @elseif(auth()->check() && $user->isClient())
                <!-- Client Dashboard -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Client Portal</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        @forelse($sites as $site)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-start space-x-4">
                                <div class="p-4 rounded-xl bg-indigo-50 text-indigo-600">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900">{{ $site->name }}</h3>
                                    <p class="text-gray-500 mb-4">{{ $site->address }}</p>
                                    <div class="flex space-x-3">
                                        <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs font-bold">{{ $site->deployments->count() }} Guards Active</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 text-center py-12 bg-white rounded-xl border border-dashed border-gray-300">
                                <p class="text-gray-500">No sites associated with your account yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            @else
                <!-- Default Role Dashboard -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center my-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Welcome, {{ auth()->user()->name }}!</h2>
                    <p class="text-gray-600 italic mb-4">Role: {{ auth()->user()->role }}</p>
                    <p class="text-gray-500 max-w-md mx-auto">Your portal is currently being tailored for your role. Please use the sidebar to access your assigned modules.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
