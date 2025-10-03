<!-- User Dashboard Sidebar -->
<div id="sidebar"
     class="fixed inset-y-0 left-0 z-50 w-64 bg-[#171717] shadow-lg transform lg:translate-x-0 -translate-x-full lg:block transition-transform duration-300 ease-in-out flex flex-col border-r border-gray-800">

    <!-- Sidebar Header -->
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-800">
        <a href="/dashboard" class="text-2xl font-bold text-white">
            DuitKU
        </a>
        <button id="close-sidebar"
                class="lg:hidden p-2 text-gray-400 hover:text-gray-200 rounded-lg hover:bg-gray-800 transition-colors duration-200">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>


    <!-- Navigation Menu -->
    <nav class="flex-1 mt-4 px-4 space-y-1 overflow-y-auto scrollbar-hide">
        <!-- Dashboard / Beranda -->
        <a href="/"
           class="nav-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-gray-800 {{ request()->routeIs('user.dashboard') ? 'bg-gray-800 text-white border-r-2 border-blue-500' : 'text-gray-300 hover:text-white' }}">
            <i class="fas fa-home mr-3 {{ request()->routeIs('user.dashboard') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
            <span>Dashboard</span>
        </a>

        <!-- Kategori -->
        <a href="#"
           class="nav-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-gray-800 {{ request()->routeIs('categories.*') ? 'bg-gray-800 text-white border-r-2 border-blue-500' : 'text-gray-300 hover:text-white' }}">
            <i class="fas fa-folder mr-3 {{ request()->routeIs('categories.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
            <span>Kategori</span>
        </a>

        <!-- Produk -->
        <a href="{{ route('products.index') }}"
           class="nav-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-gray-800 {{ request()->routeIs('products.*') ? 'bg-gray-800 text-white border-r-2 border-blue-500' : 'text-gray-300 hover:text-white' }}">
            <i class="fas fa-box mr-3 {{ request()->routeIs('products.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
            <span>Produk</span>
        </a>

        <!-- Profile -->
        <a href="{{ route('profile.index') }}"
           class="nav-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-gray-800 {{ request()->routeIs('profile.*') ? 'bg-gray-800 text-white border-r-2 border-blue-500' : 'text-gray-300 hover:text-white' }}">
            <i class="fas fa-user-circle mr-3 {{ request()->routeIs('profile.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
            <span>Profile</span>
        </a>

        @if(auth()->user()->role === 'admin')
        <!-- Divider for Admin Section -->
        <div class="my-2 border-t border-gray-800"></div>
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Admin</p>

        <!-- Manajemen Pengguna (Admin Only) -->
        <a href="{{ route('users.index') }}"
           class="nav-item group flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 hover:bg-gray-800 {{ request()->routeIs('users.*') ? 'bg-gray-800 text-white border-r-2 border-blue-500' : 'text-gray-300 hover:text-white' }}">
            <i class="fas fa-users-cog mr-3 {{ request()->routeIs('users.*') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
            <span>Manajemen Pengguna</span>
        </a>
        @endif
    </nav>

    <!-- Logout Button -->
    <div class="px-4 py-4 border-t border-gray-800">
        <button onclick="logout()"
                class="w-full flex items-center px-4 py-3 text-red-400 hover:bg-red-900/20 hover:text-red-300 rounded-lg transition-all duration-200">
            <i class="fas fa-sign-out-alt mr-3"></i>
            <span class="text-sm font-medium">Keluar</span>
        </button>
    </div>
</div>
