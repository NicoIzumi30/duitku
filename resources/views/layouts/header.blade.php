<!-- User Dashboard Header -->
<header class="bg-[#171717] shadow-sm border-b border-gray-800 sticky top-0 z-30">
    <div class="flex items-center justify-between h-16 px-4 md:px-6">
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button"
                class="lg:hidden p-2 text-gray-400 hover:text-gray-200 rounded-lg hover:bg-gray-800 transition-colors duration-200">
            <i class="fas fa-bars text-lg"></i>
        </button>

        <!-- Page Title (Desktop Only) -->
        <div class="hidden lg:block">
            <h1 class="text-lg font-semibold text-white">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>

        <!-- Header Actions -->
        <div class="flex items-center space-x-2 sm:space-x-4">
            <!-- User Profile Dropdown -->
            <div class="relative">
                <button id="user-profile-button"
                        class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-700"
                        onclick="toggleProfileDropdown()">
                    <!-- User Avatar -->
                    <div class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 object-cover rounded-full">
                    @else
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1))}}
                    @endif
                    </div>

                    <!-- User Info (Hidden on mobile) -->
                    <div class="hidden sm:block text-left">
                        <span class="text-sm font-medium text-gray-200 block">
                            {{ auth()->user()->name ?? 'User' }}
                        </span>
                        <p class="text-xs text-gray-400">
                            {{ auth()->user()->email ?? 'No Email' }}
                        </p>
                    </div>

                    <!-- Dropdown Arrow -->
                    <i id="dropdown-arrow"
                       class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200"></i>
                </button>

                <!-- Dropdown Menu -->
                <div id="profile-dropdown"
                     class="absolute right-0 mt-2 w-56 bg-[#171717] rounded-xl shadow-lg border border-gray-800 py-1 z-50 hidden transform opacity-0 scale-95 transition-all duration-200 origin-top-right">

                    <!-- User Info Header -->
                    <div class="px-4 py-3 border-b border-gray-800">
                        <p class="text-sm font-medium text-white">
                            {{ auth()->user()->name ?? 'User' }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ auth()->user()->email ?? 'No Email' }}
                        </p>
                    </div>

                    <!-- Menu Items -->
                    <div class="py-1">
                        <a href="{{ route('profile.index') }}"
                           class="dropdown-item flex items-center px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 hover:text-white transition-colors duration-200">
                            <i class="fas fa-user mr-3 text-gray-400"></i>
                            Profile
                        </a>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-800"></div>

                    <!-- Logout -->
                    <div class="py-1">
                        <button onclick="logout()"
                                class="dropdown-item w-full text-left flex items-center px-4 py-2 text-sm text-red-400 hover:bg-red-900/20 hover:text-red-300 transition-colors duration-200">
                            <i class="fas fa-sign-out-alt mr-3 text-red-400"></i>
                            Keluar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</header>
