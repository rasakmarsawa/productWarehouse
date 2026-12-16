<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="flex h-screen overflow-hidden">

            <!-- Sidebar (AdminLTE style) -->
            <aside
                class="fixed left-0 top-0 h-full w-64 bg-slate-900 text-white transform transition-transform duration-300 z-50 lg:relative lg:translate-x-0"
                x-data="{ sidebarOpen: false }"
                @click.away="sidebarOpen = false"
            >
                <div class="flex items-center justify-between h-16 px-4 bg-slate-900 border-b border-slate-800 shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-xl text-white tracking-tight">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span class="hidden sm:inline">{{ config('app.name') }}</span>
                    </a>
                    <button @click="sidebarOpen = ! sidebarOpen" class="lg:hidden p-1 text-slate-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <div class="mt-6 px-3 space-y-1">
                    <x-responsive-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="text-sm"
                    >
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link
                        :href="route('items.index')"
                        :active="request()->routeIs('items.*')"
                        class="text-sm"
                    >
                        {{ __('Data Barang') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link
                        :href="route('transactions.in')"
                        :active="request()->routeIs('transactions.in*')"
                        class="text-sm"
                    >
                        {{ __('Barang Masuk') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link
                        :href="route('transactions.out')"
                        :active="request()->routeIs('transactions.out*')"
                        class="text-sm"
                    >
                        {{ __('Barang Keluar') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link
                        :href="route('transactions.correction')"
                        :active="request()->routeIs('transactions.correction*')"
                        class="text-sm"
                    >
                        {{ __('Transaksi Koreksi') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link
                        :href="route('reports.monthly')"
                        :active="request()->routeIs('reports.*')"
                        class="text-sm"
                    >
                        {{ __('Rekap Bulanan') }}
                    </x-responsive-nav-link>

                    <div class="mt-8 border-t border-slate-800 pt-4">
                        <x-responsive-nav-link :href="route('profile.edit')" class="text-sm">
                            {{ __('Profile') }}
                        </x-responsive-nav-link>

                        <form method="POST" action="{{ route('logout') }}" class="mt-2">
                            @csrf
                            <button
                                type="submit"
                                class="flex w-full items-center gap-2 px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white rounded-lg transition-colors"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                {{ __('Keluar') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile overlay -->
                <div
                    x-show="sidebarOpen"
                    x-transition
                    class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40"
                    @click="sidebarOpen = false"
                ></div>
            </aside>

            <div class="flex-1 flex flex-col min-w-0">
                <!-- Topbar -->
                <header class="flex-shrink-0 bg-white border-b border-gray-200">
                <div class="flex items-center justify-between h-16 px-4">
                    <div class="hidden lg:flex items-center gap-4 text-sm font-medium text-gray-600">
                        <span>{{ Auth::user()->name }}</span>
                        <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700 border border-green-200">{{ ucfirst(Auth::user()->role) }}</span>
                    </div>

                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = ! sidebarOpen" class="lg:hidden p-2 text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>

                        <div class="relative">
                            <button class="flex items-center gap-2 px-3 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors">
                                <img
                                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random"
                                    alt="Profile"
                                    class="w-8 h-8 rounded-full"
                                >
                                <span class="hidden sm:inline text-sm font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-data="{ open: false }" x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-xs font-semibold text-gray-400 uppercase">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-600">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors">{{ __('Profile') }}</a>
                                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        {{ __('Keluar') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

                <!-- Main Content -->
                <main class="flex-1 overflow-y-auto p-6 lg:p-8">
                <!-- Page Header -->
                @isset($header)
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Content Slot -->
                <div class="space-y-6">
                    {{ $slot }}
                </div>
            </main>
            </div>
        </div>
    </body>
</html>
