<!-- Mobile Backdrop Overlay -->
<div x-show="sidebarOpen"
     @click="sidebarOpen = false"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs z-40 md:hidden"
     style="display: none;"></div>

<!-- Left Sidebar (Deep Navy #0F172A) -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0F172A] border-r border-slate-800 text-slate-100 flex flex-col transition-transform duration-300 ease-in-out shadow-xl md:shadow-none">

    <!-- Top of Sidebar: CargoTrace Globe Logo -->
    <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800 bg-[#0B132B]">
        <button type="button" onclick="openGlobeModal()" class="flex items-center text-left hover:opacity-90 transition focus:outline-none focus:ring-2 focus:ring-sky-500/50 rounded-lg p-0.5 cursor-pointer" title="Buka 3D Global Shipment Globe">
            <x-application-logo class="block h-8 w-auto text-white" />
        </button>

        <!-- Close button for mobile screens -->
        <button @click="sidebarOpen = false" type="button" class="md:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition" aria-label="Tutup Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    @php
        $unreadNavCount = Auth::user()->notifications()->where('is_read', false)->count();
    @endphp

    <!-- Vertical Navigation Menu -->
    <div class="flex-1 overflow-y-auto py-5 px-3 space-y-1.5">
        <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Navigasi Utama</p>

        @if (Auth::user()->isCustomer())
            <!-- Customer Navigation: Home, Shipments, Notifications -->
            <!-- Home -->
            <a href="{{ route('home') }}"
               class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('home') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('home') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>{{ __('Home') }}</span>
            </a>

            <!-- Shipments -->
            <a href="{{ route('shipments.index') }}"
               class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('shipments.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('shipments.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>{{ __('Shipments') }}</span>
            </a>

            <!-- Notifications -->
            <a href="{{ route('notifications.index') }}"
               class="group flex items-center justify-between px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('notifications.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                <div class="flex items-center min-w-0">
                    <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('notifications.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="truncate">{{ __('Notifications') }}</span>
                </div>
                @if($unreadNavCount > 0)
                    <span class="ms-2 px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-600 text-white shrink-0">
                        {{ $unreadNavCount > 9 ? '9+' : $unreadNavCount }}
                    </span>
                @endif
            </a>
        @else
            <!-- Admin / Operator Navigation: Dashboard, Shipments, Notifications -->
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>{{ __('Dashboard') }}</span>
            </a>

            <!-- Shipments -->
            <a href="{{ route('shipments.index') }}"
               class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('shipments.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('shipments.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span>{{ __('Shipments') }}</span>
            </a>

            <!-- Notifications -->
            <a href="{{ route('notifications.index') }}"
               class="group flex items-center justify-between px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('notifications.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                <div class="flex items-center min-w-0">
                    <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('notifications.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="truncate">{{ __('Notifications') }}</span>
                </div>
                @if($unreadNavCount > 0)
                    <span class="ms-2 px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-600 text-white shrink-0">
                        {{ $unreadNavCount > 9 ? '9+' : $unreadNavCount }}
                    </span>
                @endif
            </a>

            <!-- Admin Only Management Links -->
            @if (Auth::user()->isAdmin())
                <div class="pt-4 mt-3 border-t border-slate-800">
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Administrasi</p>

                    <!-- Carriers -->
                    <a href="{{ route('carriers.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('carriers.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                        <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('carriers.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h2"/>
                        </svg>
                        <span>{{ __('Carriers') }}</span>
                    </a>

                    <!-- Locations -->
                    <a href="{{ route('locations.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('locations.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                        <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('locations.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ __('Locations') }}</span>
                    </a>

                    <!-- Audit Logs -->
                    <a href="{{ route('audit-logs.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm rounded-lg transition-colors duration-150 {{ request()->routeIs('audit-logs.*') ? 'bg-[#0284C7] text-white font-semibold shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800 font-medium' }}">
                        <svg class="w-5 h-5 me-3 shrink-0 {{ request()->routeIs('audit-logs.*') ? 'text-white' : 'text-slate-400 group-hover:text-sky-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>{{ __('Audit Logs') }}</span>
                    </a>
                </div>
            @endif
        @endif

        <!-- 3D Global Shipment Globe Banner / Button -->
        <div class="pt-4 mt-3 border-t border-slate-800">
            <button type="button"
                    onclick="openGlobeModal()"
                    class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-slate-800/60 hover:bg-slate-800 text-sky-400 border border-slate-700/80 transition text-xs font-semibold group cursor-pointer">
                <span class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-sky-400 group-hover:rotate-45 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    <span>3D Globe Explorer</span>
                </span>
                <span class="px-1.5 py-0.5 rounded text-[10px] bg-sky-950 text-sky-300 border border-sky-800">3D</span>
            </button>
        </div>
    </div>

    <!-- Bottom Sidebar: Quick User Info -->
    <div class="p-3.5 border-t border-slate-800 bg-[#0B132B]/90 flex items-center justify-between">
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-8 h-8 rounded-lg bg-sky-950 border border-sky-800 flex items-center justify-center font-bold text-xs text-sky-300 shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 truncate">
                <p class="text-xs font-bold text-slate-200 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">{{ Auth::user()->role }}</p>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition" title="Pengaturan Profil">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </a>
    </div>
</aside>

<!-- 3D Global Shipment Globe Modal Component -->
@include('components.globe-modal')
