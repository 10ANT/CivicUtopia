<!-- Start Sidebar -->
<aside id="app-menu"
    class="hs-overlay fixed inset-y-0 start-0 z-[60] hidden w-64 bg-slate-900 dark:bg-slate-950 overflow-y-auto transform -translate-x-full transition-all duration-300 
    lg:translate-x-0 lg:block lg:static lg:z-auto flex-shrink-0 border-r border-slate-800">

    <div class="flex flex-col h-full">
        <!-- Logo Area -->
        <div class="flex h-16 items-center justify-center px-6 border-b border-slate-800 bg-slate-900 dark:bg-slate-950 sticky top-0 z-10">
            <a href="{{ route('feed') }}" class="flex items-center gap-2 font-bold text-white text-xl tracking-wider">
                <i class="ri-government-fill text-blue-500"></i>
                <span>CIVIC<span class="text-blue-500">UTOPIA</span></span>
            </a>
        </div>

        <!-- Menu Items -->
        <div class="p-4 flex-grow no-scrollbar overflow-y-auto">
            <ul class="flex w-full flex-col gap-1.5">
                
                <li class="px-3 py-2 text-xs font-bold text-gray-500 uppercase tracking-wider mt-2">Platform</li>

                <li class="menu-item">
                    <a class="group flex items-center gap-x-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition-all hover:bg-blue-600 hover:text-white {{ request()->routeIs('feed') ? 'bg-blue-600 text-white' : '' }}"
                        href="{{ route('feed') }}">
                        <i class="ri-discuss-line text-lg"></i>
                        Town Square
                    </a>
                </li>

                <li class="menu-item">
                    <a class="group flex items-center gap-x-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition-all hover:bg-white/10 hover:text-white"
                        href="{{ route('feed', ['archive' => 1]) }}">
                        <i class="ri-archive-line text-lg"></i>
                        Archives
                    </a>
                </li>

                <li class="px-3 py-2 text-xs font-bold text-gray-500 uppercase tracking-wider mt-4">Personal</li>

                <li class="menu-item">
                    <a class="group flex items-center gap-x-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition-all hover:bg-white/10 hover:text-white"
                        href="{{ route('profile.edit') }}">
                        <i class="ri-user-settings-line text-lg"></i>
                        My Profile
                    </a>
                </li>

                @if(auth()->user() && auth()->user()->email === 'tnt528722@gmail.com')
                <li class="px-3 py-2 text-xs font-bold text-gray-500 uppercase tracking-wider mt-4">Admin</li>
                <li class="menu-item">
                    <a class="group flex items-center gap-x-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition-all hover:bg-red-600 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="ri-shield-keyhole-line text-lg"></i>
                        Control Panel
                    </a>
                </li>
                @endif

            </ul>
        </div>
        
        <!-- Dark Mode Toggle (Sticky Bottom) -->
        <div class="p-4 border-t border-slate-800 bg-slate-900">
            <button id="theme-toggle" class="flex items-center justify-center w-full gap-2 px-4 py-2 text-sm font-medium text-gray-400 bg-slate-800 rounded-lg hover:bg-slate-700 hover:text-white transition">
                <i class="ri-moon-line dark:hidden"></i>
                <i class="ri-sun-line hidden dark:block"></i>
                <span class="dark:hidden">Dark Mode</span>
                <span class="hidden dark:block">Light Mode</span>
            </button>
        </div>
    </div>
</aside>

<script>
    const themeToggleBtn = document.getElementById('theme-toggle');
    const html = document.documentElement;
    
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.classList.add('dark');
    }

    themeToggleBtn.addEventListener('click', function() {
        if (html.classList.contains('dark')) {
            html.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        } else {
            html.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        }
    });
</script>