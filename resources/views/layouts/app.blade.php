<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F8FAFC]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CargoTrace') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Globe.gl 3D Interactive WebGL Library (CDN) -->
        <script src="https://unpkg.com/globe.gl"></script>

        @stack('styles')
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#F8FAFC] min-h-full" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex flex-col">
            <!-- Left Sidebar Navigation Component -->
            @include('layouts.navigation')

            <!-- Right-side Main Layout Area (Offset by sidebar width on desktop) -->
            <div class="flex-1 flex flex-col min-w-0 md:pl-64">
                <!-- Topbar (White Thin Bar) -->
                <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-2xs">
                    <div class="h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                        <!-- Left Topbar: Mobile Hamburger & App Subtitle -->
                        <div class="flex items-center gap-3">
                            <!-- Mobile Hamburger Button -->
                            <button @click="sidebarOpen = true"
                                    type="button"
                                    class="md:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-sky-500 transition"
                                    aria-label="Buka Menu Navigasi">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>

                            <!-- Mobile Brand Text when sidebar closed -->
                            <div class="md:hidden flex items-center">
                                <button type="button" onclick="openGlobeModal()" class="flex items-center gap-1.5 focus:outline-none" title="Buka 3D Globe">
                                    <span class="font-extrabold text-base tracking-tight text-slate-900">Cargo<span class="text-[#0284C7]">Trace</span></span>
                                </button>
                            </div>

                            <!-- Desktop Context Breadcrumb / Tagline -->
                            <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Sistem Manajemen & Pelacakan Kargo Global</span>
                            </div>
                        </div>

                        <!-- Right Topbar: Role Badge, Notifications, Profile Dropdown -->
                        <div class="flex items-center">
                            <!-- Role Badge (ADMIN / OPERATOR / CUSTOMER) -->
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold me-3 uppercase tracking-wider
                                @if(Auth::user()->isAdmin()) bg-purple-100 text-purple-800 border border-purple-200
                                @elseif(Auth::user()->role === 'operator') bg-sky-100 text-sky-800 border border-sky-200
                                @else bg-emerald-100 text-emerald-800 border border-emerald-200 @endif">
                                {{ Auth::user()->role }}
                            </span>

                            <!-- Notification Bell Icon with Counter -->
                            <div class="relative me-3">
                                <a href="{{ route('notifications.index') }}"
                                   class="relative p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition inline-flex items-center"
                                   title="Pusat Notifikasi">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    @php
                                        $unreadNavCount = Auth::user()->notifications()->where('is_read', false)->count();
                                    @endphp
                                    @if($unreadNavCount > 0)
                                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-rose-600 rounded-full">
                                            {{ $unreadNavCount > 9 ? '9+' : $unreadNavCount }}
                                        </span>
                                    @endif
                                </a>
                            </div>

                            <!-- User Profile Dropdown -->
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-sm leading-4 font-semibold rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition ease-in-out duration-150 cursor-pointer">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-full bg-sky-100 text-[#0284C7] text-xs font-bold flex items-center justify-center">
                                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                            </span>
                                            <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                                        </div>

                                        <div class="ms-1.5">
                                            <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                                        <p class="text-xs font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                    </div>

                                    <x-dropdown-link :href="route('profile.edit')">
                                        {{ __('Profile') }}
                                    </x-dropdown-link>

                                    <!-- Authentication -->
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                <!-- Page Heading (if present) -->
                @isset($header)
                    <div class="bg-white border-b border-slate-200/80 shadow-2xs">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 pb-10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                        @if (session('success'))
                            <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-xs">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ms-3">
                                        <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-xs">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ms-3">
                                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-4 bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg shadow-xs">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-amber-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ms-3">
                                        <h3 class="text-sm font-medium text-amber-800">Terdapat kesalahan pada input form:</h3>
                                        <ul class="mt-2 list-disc list-inside text-sm text-amber-700">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
