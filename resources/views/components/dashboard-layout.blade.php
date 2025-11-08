@props(['breadcrumbs' => null, 'header' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-bind:class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <div x-data="{ 
        sidebarOpen: false,
        sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
        }
    }" class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <div x-bind:class="sidebarCollapsed ? 'w-16' : 'w-64'" 
             class="hidden lg:flex lg:flex-shrink-0 transition-all duration-300 ease-in-out">
            <div class="flex flex-col w-full">
                <!-- Sidebar component -->
                <livewire:layout.sidebar />
            </div>
        </div>

        <!-- Mobile sidebar overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 lg:hidden">
            <div class="absolute inset-0 bg-gray-600 opacity-75" @click="sidebarOpen = false"></div>
        </div>

        <!-- Mobile sidebar -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 lg:hidden">
            <livewire:layout.sidebar :mobile="true" />
        </div>

        <!-- Main content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top navigation -->
            <livewire:layout.topbar />

            <!-- Page content -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none">
                <!-- Toast notifications -->
                <livewire:components.toast-manager />
                
                <!-- Breadcrumbs -->
                @if(isset($breadcrumbs) && $breadcrumbs)
                    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <div class="px-4 sm:px-6 lg:px-8 py-3">
                            <nav class="flex" aria-label="Breadcrumb">
                                <ol class="flex items-center space-x-4">
                                    @foreach($breadcrumbs as $breadcrumb)
                                        <li>
                                            <div class="flex items-center">
                                                @if(!$loop->first)
                                                    <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                                @if(isset($breadcrumb['url']) && !$loop->last)
                                                    <a href="{{ $breadcrumb['url'] }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                                                        {{ $breadcrumb['title'] }}
                                                    </a>
                                                @else
                                                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-gray-100">
                                                        {{ $breadcrumb['title'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            </nav>
                        </div>
                    </div>
                @endif

                <!-- Page header -->
                @if(isset($header) && $header)
                    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <div class="px-4 sm:px-6 lg:px-8 py-6">
                            {{ $header }}
                        </div>
                    </div>
                @endif

                <!-- Page content -->
                <div class="px-4 sm:px-6 lg:px-8 py-6">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    
    <!-- Dark mode toggle script -->
    <script>
        function toggleDarkMode() {
            const isDark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', isDark);
            localStorage.setItem('darkMode', isDark);
        }
    </script>
</body>
</html>
