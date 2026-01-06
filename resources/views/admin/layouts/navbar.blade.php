<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-30 border-b border-gray-100">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Left: Logo & Toggle -->
            <div class="flex items-center gap-4">
                <style>
                    /* Hamburger Animation Styles */
                    .hamburger-line { 
                        display: block; 
                        transition: all 0.3s ease-in-out; 
                        transform-origin: center; 
                    }
                    /* Active State: Form X */
                    #sidebar-toggle.active .line-1 { transform: translateY(9px) rotate(45deg); }
                    #sidebar-toggle.active .line-2 { opacity: 0; transform: translateX(10px); }
                    #sidebar-toggle.active .line-3 { transform: translateY(-9px) rotate(-45deg); }
                </style>
                
                <button id="sidebar-toggle" class="md:hidden p-2 text-gray-600 hover:bg-red-50 hover:text-red-600 rounded-xl transition-colors focus:outline-none z-50 relative" aria-label="Toggle Sidebar">
                    <div class="w-6 h-5 flex flex-col justify-between overflow-hidden relative">
                        <span class="hamburger-line line-1 w-full h-0.5 bg-current rounded-full"></span>
                        <span class="hamburger-line line-2 w-full h-0.5 bg-current rounded-full"></span>
                        <span class="hamburger-line line-3 w-full h-0.5 bg-current rounded-full"></span>
                    </div>
                </button>

                <!-- Brand -->
                <div class="flex items-center gap-2">
                    <div class="bg-red-500 text-white p-1.5 rounded-lg shadow-sm shadow-red-200">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-gray-800 tracking-tight">Admin Panel</span>
                </div>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-3">

                <!-- View Website Button -->
                <a href="{{ url('/') }}" target="_blank" class="hidden sm:flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 00-2 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Lihat Website</span>
                </a>

                <div class="h-6 w-px bg-gray-200 mx-1 hidden sm:block"></div>

                <!-- Profile Dropdown -->
                <div class="relative flex items-center gap-2">
                    <a href="{{ route('admin.profile') }}" class="flex items-center gap-2 mr-1 hover:bg-gray-50 p-1.5 rounded-xl transition-all group border border-transparent hover:border-gray-100">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-red-200 group-hover:scale-105 transition-transform">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-xs font-bold text-gray-700 group-hover:text-red-600 transition-colors">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-gray-400 font-medium leading-none mt-0.5">Edit Profil</p>
                        </div>
                    </a>
                    
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                    <button onclick="handleLogout(event)" class="text-gray-400 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50" title="Keluar">
                         <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                        </svg>
                    </button>
                </div>

                <script>
                    function handleLogout(event) {
                        event.preventDefault();
                        Swal.fire({
                            title: 'Keluar?',
                            text: 'Anda akan kembali ke halaman login.',
                            icon: 'question',
                            iconColor: '#DC2626',
                            showCancelButton: true,
                            confirmButtonColor: '#DC2626',
                            cancelButtonColor: '#F3F4F6',
                            confirmButtonText: 'Ya, Keluar',
                            cancelButtonText: 'Batal',
                            cancelButtonColor: '#374151',
                            customClass: {
                                popup: 'rounded-2xl border border-gray-100 shadow-xl',
                                title: 'text-lg font-bold text-gray-900',
                                confirmButton: 'font-semibold rounded-xl px-6',
                                cancelButton: 'text-gray-700 font-semibold rounded-xl px-6'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('logout-form').submit();
                            }
                        });
                    }
                </script>

            </div>
        </div>
    </div>
</nav>
