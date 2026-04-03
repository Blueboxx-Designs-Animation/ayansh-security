<x-app-layout>
    @section('title', 'Roles')
    <style>
        /* Custom Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #e5e7eb; /* gray-200 */
            transition: .4s;
            border-radius: 24px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        input:checked + .toggle-slider {
            background-color: #4f46e5; /* indigo-600 */
        }

        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }

        /* Hover effect */
        .toggle-switch:hover .toggle-slider {
            background-color: #d1d5db; /* gray-300 */
        }
        .toggle-switch input:checked:hover + .toggle-slider {
            background-color: #4338ca; /* indigo-700 */
        }
    </style>

    <div class="py-12" x-data="{ showModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative">
                
                <div class="p-8">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-8 border-b pb-6">
                        <div>
                            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Roles Management</h2>
                            <p class="text-sm text-gray-500 mt-1">Manage all system access levels and permissions from here.</p>
                        </div>
                        <button @click="showModal = true" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Add New Role
                        </button>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center shadow-sm">
                            <svg class="w-5 h-5 mr-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Roles List -->
                    <div class="space-y-8">
                        @forelse($roles as $role)
                            <div class="bg-gray-50 rounded-2xl border border-gray-100 p-6 shadow-sm overflow-hidden transition-all hover:shadow-md">
                                <form action="{{ route('roles.permissions.update', $role) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-lg mr-4 shadow-lg shadow-indigo-100 flex-shrink-0">
                                                {{ strtoupper(substr($role->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h3 class="text-xl font-black text-gray-900 leading-none capitalize">{{ $role->name }}</h3>
                                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Module Access Permissions</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-4">
                                            <div class="text-right hidden sm:block mr-4">
                                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Created At</div>
                                                <div class="text-xs font-bold text-gray-700">{{ $role->created_at->format('d M, Y') }}</div>
                                            </div>
                                            <button type="submit" class="px-5 py-2.5 bg-gray-900 border border-transparent rounded-lg font-black text-[10px] text-white uppercase tracking-widest hover:bg-black active:scale-[0.98] transition-all shadow-lg shadow-gray-200">
                                                Save Permissions
                                            </button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                        @foreach($modules as $id => $name)
                                            <div class="flex items-center justify-between p-3 bg-white border border-gray-100 rounded-xl hover:border-indigo-100 transition-colors group">
                                                <span class="text-sm font-bold text-gray-700 group-hover:text-indigo-600 transition-colors pr-2">
                                                    {{ $name }}
                                                </span>
                                                
                                                <label class="toggle-switch">
                                                    <input type="checkbox" name="permissions[]" value="{{ $id }}" id="perm_{{ $role->id }}_{{ $id }}" 
                                                           {{ $role->hasPermission($id) ? 'checked' : '' }}>
                                                    <span class="toggle-slider"></span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </form>
                            </div>
                        @empty
                            <div class="bg-gray-50 rounded-2xl border border-gray-100 p-12 text-center">
                                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <p class="text-gray-400 font-bold">No roles found.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Add Role Modal -->
                <div x-show="showModal" 
                     class="fixed inset-0 z-50 overflow-y-auto" 
                     x-cloak
                     @keydown.escape.window="showModal = false">
                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                        <!-- Backdrop -->
                        <div x-show="showModal" 
                             x-transition:enter="ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             @click="showModal = false"
                             class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 backdrop-blur-sm" 
                             aria-hidden="true"></div>

                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                        <!-- Modal content -->
                        <div x-show="showModal"
                             x-transition:enter="ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave="ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                             class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 border border-gray-100">
                            
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Add New System Role</h3>
                                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>

                            <form action="{{ route('roles.store') }}" method="POST">
                                @csrf
                                <div class="space-y-4">
                                    <div>
                                        <label for="name" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Role Title</label>
                                        <input type="text" name="name" id="name" required placeholder="e.g. Project Supervisor" 
                                               class="block w-full px-4 py-3 bg-gray-50 border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold placeholder-gray-300">
                                        @error('name')
                                            <p class="mt-2 text-xs font-bold text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100/50 mt-6">
                                        <p class="text-xs font-bold text-blue-600/80 leading-relaxed">
                                            <span class="mr-1">ℹ️</span> Note: Creating a new role doesn't automatically grant permissions. Permissions must be configured after addition.
                                        </p>
                                    </div>

                                    <div class="flex space-x-3 mt-8">
                                        <button type="button" @click="showModal = false" 
                                                class="flex-1 px-4 py-3 bg-white border border-gray-200 rounded-xl font-bold text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                                            Cancel
                                        </button>
                                        <button type="submit" 
                                                class="flex-1 px-4 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 shadow-md shadow-indigo-100 transition-all active:scale-[0.98]">
                                            Create Role
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
