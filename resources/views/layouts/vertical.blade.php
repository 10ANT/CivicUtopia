<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.shared/title-meta', ['title' => $title ?? 'Civic Utopia'])
    @include('layouts.shared/head-css')

    {{-- 1. TAILWIND CSS (Via CDN) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        'primary-700': '#1d4ed8',
                    }
                }
            }
        }
    </script>

    {{-- 2. REMIX ICONS --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    {{-- 3. LIVEWIRE STYLES --}}
    @livewireStyles
    
    @yield('css')

    <style>
        /* Custom Scrollbar for Sidebar */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans antialiased overflow-hidden">

    {{-- MAIN FLEX CONTAINER (Full Height) --}}
    <div class="flex h-screen overflow-hidden">

        {{-- SIDEBAR --}}
        @include('layouts.shared/sidenav')

        {{-- CONTENT AREA (Takes remaining width) --}}
        <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
            
            {{-- TOPBAR --}}
            @include('layouts.shared/topbar')

            {{-- MAIN CONTENT --}}
            <main class="w-full flex-grow p-6">
                {{-- Support both Slot (Livewire) and Yield (Standard Blade) --}}
                @if(isset($slot))
                    {{ $slot }}
                @else
                    @yield('content')
                @endif
            </main>

            {{-- FOOTER --}}
            @include('layouts.shared/footer')

        </div>
    </div>

    @include('layouts.shared/footer-scripts')

    {{-- 4. LIVEWIRE SCRIPTS --}}
    @livewireScripts

    {{-- 5. PUSHER & ECHO (Via CDN) --}}
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>

    <script>
        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true
        });
    </script>

    @yield('script')

</body>
</html>