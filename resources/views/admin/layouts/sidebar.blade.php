<aside id="sidebar"
       class="fixed left-0 top-16 h-[calc(100vh-4rem)] w-64 bg-white border-r border-gray-100 px-4 py-6 transform -translate-x-full md:translate-x-0 transition-transform z-30 overflow-y-auto">
    
    <div class="space-y-1">
        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 mt-2">Main Menu</p>

        <!-- Dasbor -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center space-x-3 px-4 py-3 rounded-lg group transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-red-50 text-red-600 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 flex-shrink-0 transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-red-500' : 'text-gray-400 group-hover:text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Produk -->
        <a href="{{ route('admin.products.index') }}"
           class="flex items-center space-x-3 px-4 py-3 rounded-lg group transition-all duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-red-50 text-red-600 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 flex-shrink-0 transition-colors {{ request()->routeIs('admin.products.*') ? 'text-red-500' : 'text-gray-400 group-hover:text-gray-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span>Produk Yoghurt</span>
        </a>

        <!-- Transaksi -->
        <a href="{{ route('admin.inquiries.index') }}"
           class="flex items-center space-x-3 px-4 py-3 rounded-lg group transition-all duration-200 {{ request()->routeIs('admin.inquiries.*') ? 'bg-red-50 text-red-600 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 flex-shrink-0 transition-colors {{ request()->routeIs('admin.inquiries.*') ? 'text-red-500' : 'text-gray-400 group-hover:text-gray-600' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span>Data Pesanan</span>
            @php
                $unreadCount = \App\Models\Inquiry::where('status', 'new')->count();
            @endphp
            @if($unreadCount > 0)
            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm">{{ $unreadCount }}</span>
            @endif
        </a>
    </div>

    <!-- User Profile Summary at Bottom -->

</aside>
