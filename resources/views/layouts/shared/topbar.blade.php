<!-- Topbar Start -->
<header class="sticky top-0 z-40 flex h-16 w-full bg-white dark:bg-slate-900 border-b border-gray-200 dark:border-gray-800 shadow-sm">
    <div class="flex flex-grow items-center justify-between px-4 md:px-6">
        
        <!-- Mobile Menu Button & Search -->
        <div class="flex items-center gap-4">
            <button type="button" class="text-gray-500 hover:text-primary focus:outline-none lg:hidden" data-hs-overlay="#app-menu">
                <i class="ri-menu-2-line text-2xl"></i>
            </button>

            <!-- Search Bar -->
            <div class="hidden md:block">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="ri-search-line text-lg"></i>
                    </span>
                    <input type="text" class="w-64 py-2 pl-10 pr-4 text-sm text-gray-700 bg-gray-100 border-none rounded-full focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-200 dark:placeholder-gray-500" placeholder="Search topics...">
                </div>
            </div>
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-4">
            
            <!-- Notifications -->
            <button class="relative p-2 text-gray-500 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                <i class="ri-notification-3-line text-xl"></i>
                <span class="absolute top-2 right-2 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-900"></span>
            </button>

            <!-- User Dropdown -->
            <div class="hs-dropdown relative inline-flex">
                <button id="hs-dropdown-default" type="button" class="hs-dropdown-toggle flex items-center gap-2">
                    <img class="inline-block h-9 w-9 rounded-full ring-2 ring-white dark:ring-gray-800 object-cover" src="/images/users/avatar-1.jpg" alt="User Avatar">
                    <div class="hidden text-left md:block">
                        <span class="block text-sm font-semibold text-gray-800 dark:text-white">{{ Auth::user()->name ?? 'Citizen' }}</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Verified</span>
                    </div>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </button>

                <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-[12rem] bg-white dark:bg-gray-800 shadow-xl rounded-xl p-2 mt-2 border border-gray-100 dark:border-gray-700 z-50">
                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700" href="{{ route('profile.edit') }}">
                        <i class="ri-user-line"></i> Profile
                    </a>
                    <div class="border-t border-gray-100 dark:border-gray-700 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                            <i class="ri-logout-box-line"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</header>
<!-- Topbar End -->