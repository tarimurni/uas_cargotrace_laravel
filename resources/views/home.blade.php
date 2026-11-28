<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Home - Pelacakan Kargo Kapal Laut & Kontainer
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Portal mandiri monitoring pelayaran kapal, status kontainer laut, dan pelabuhan tujuan CargoTrace.
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('shipments.index') }}" class="inline-flex items-center px-3.5 py-1.5 bg-[#0284C7] hover:bg-sky-600 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Semua Pengiriman
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Greeting Banner (Deep Navy to Ocean Blue with Cargo Ship Illustration) -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#0B1E3D] to-[#0284C7] text-white p-6 sm:p-8 shadow-lg border border-sky-900/40">
                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-3 max-w-xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-200 text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Portal Logistik Maritim Pelanggan
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Halo, {{ Auth::user()->name }}! 👋
                        </h1>
                        <p class="text-sm text-slate-200 leading-relaxed">
                            Pantau pergerakan kontainer laut (FCL/LCL/Reefer), armada kapal kargo, estimasi sandar pelabuhan (ETA), serta update status logistik maritime Anda secara transparan dan akurat.
                        </p>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <button type="button" onclick="openGlobeModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl text-xs sm:text-sm font-semibold backdrop-blur-sm transition cursor-pointer">
                                <svg class="w-4 h-4 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                Jelajah 3D Globe
                            </button>
                            <a href="{{ route('notifications.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0284C7] hover:bg-sky-500 rounded-xl text-xs sm:text-sm font-semibold shadow-md transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                Pemberitahuan
                            </a>
                        </div>
                    </div>

                    <!-- Realistic Container Cargo Ship Vessel Image -->
                    <div class="w-full lg:w-96 shrink-0">
                        <img src="{{ asset('images/cargo-ship.jpg') }}" alt="CargoTrace Vessel" class="w-full h-44 md:h-52 object-cover rounded-xl shadow-lg border border-white/10">
                    </div>
                </div>

                <!-- Subtle Decorative Background Pattern (Waves) -->
                <div class="absolute -right-10 -bottom-14 opacity-15 pointer-events-none">
                    <svg class="w-80 h-80" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 16.5L18.5 21H5.5L4 16.5H20ZM6 11H9V14.5H6V11ZM10.5 11H13.5V14.5H10.5V11ZM15 11H18V14.5H15V11ZM8 7.5H11V9.5H8V7.5ZM12.5 7.5H15.5V9.5H12.5V7.5ZM14 3H16V6H14V3Z"/>
                    </svg>
                </div>
            </div>

            <!-- Quick Summary Metrics for Customer -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- Total Kargo Saya -->
                <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Kargo</p>
                        <h3 class="text-2xl font-bold text-slate-900 mt-0.5">{{ $totalCount }}</h3>
                    </div>
                </div>

                <!-- Dalam Perjalanan -->
                <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">In Transit</p>
                        <h3 class="text-2xl font-bold text-sky-600 mt-0.5">{{ $inTransitCount }}</h3>
                    </div>
                </div>

                <!-- Tiba / Selesai -->
                <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Tiba / Delivered</p>
                        <h3 class="text-2xl font-bold text-emerald-600 mt-0.5">{{ $deliveredCount }}</h3>
                    </div>
                </div>

                <!-- Perhatian / Delay -->
                <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Delay / Tertahan</p>
                        <h3 class="text-2xl font-bold text-rose-600 mt-0.5">{{ $delayedCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Quick Shipment Search Box -->
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs">
                <form method="GET" action="{{ route('home') }}" class="flex flex-col sm:flex-row items-center gap-3">
                    <div class="relative flex-1 w-full">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Lacak cepat nomor shipment / BL (contoh: CT-2026-001) atau jenis kontainer..."
                               class="w-full pl-11 pr-4 py-2.5 text-sm rounded-xl border border-slate-300 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 outline-none transition">
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#0284C7] hover:bg-sky-600 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition inline-flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            Cari Kargo
                        </button>

                        @if(request('search'))
                            <a href="{{ route('home') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs sm:text-sm font-medium rounded-xl transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Customer's Active & Recent Shipments Table -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Daftar Pengiriman Kargo Saya
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Menampilkan seluruh riwayat pengiriman kargo milik akun Anda.
                        </p>
                    </div>

                    <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-[#0284C7] hover:underline flex items-center gap-1">
                        Lihat Selengkapnya &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-xs text-left">
                        <thead class="bg-slate-50/75 text-slate-600 uppercase font-semibold tracking-wider text-[11px]">
                            <tr>
                                <th class="px-5 py-3.5">No. Shipment</th>
                                <th class="px-5 py-3.5">Carrier / Kargo</th>
                                <th class="px-5 py-3.5">Rute Pengiriman</th>
                                <th class="px-5 py-3.5">Status Kargo</th>
                                <th class="px-5 py-3.5">Estimasi Tiba (ETA)</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($shipments as $s)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-4 font-mono font-bold text-[#0284C7]">
                                        <a href="{{ route('shipments.show', $s) }}" class="hover:underline flex items-center gap-1.5">
                                            <span>🚢</span>
                                            <span>{{ $s->shipment_number }}</span>
                                        </a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-slate-900">{{ $s->carrier?->name ?? 'N/A' }}</div>
                                        <div class="text-slate-500 text-[11px]">{{ $s->cargo_type ?? 'General Cargo' }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-medium text-slate-800 flex items-center gap-1">
                                            <span>{{ $s->origin?->city }}</span>
                                            <span class="text-slate-400">&rarr;</span>
                                            <span>{{ $s->destination?->city }}</span>
                                        </div>
                                        <div class="text-slate-400 text-[11px]">{{ $s->origin?->name }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                                @if(in_array(strtoupper($s->current_status), ['DELIVERED'])) bg-emerald-100 text-emerald-800 border border-emerald-200
                                                @elseif(in_array(strtoupper($s->current_status), ['IN_TRANSIT', 'PICKED_UP'])) bg-sky-100 text-sky-800 border border-sky-200
                                                @elseif(in_array(strtoupper($s->current_status), ['BOOKED'])) bg-purple-100 text-purple-800 border border-purple-200
                                                @else bg-amber-100 text-amber-800 border border-amber-200 @endif">
                                                {{ str_replace('_', ' ', $s->current_status) }}
                                            </span>

                                            @if($s->is_delayed)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                    DELAY +{{ $s->delay_hours }}j
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        <div class="font-medium text-slate-800">
                                            {{ $s->estimated_arrival ? $s->estimated_arrival->format('d M Y, H:i') : ($s->expected_arrival ? $s->expected_arrival->format('d M Y, H:i') : '-') }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            {{ $s->estimated_arrival ? $s->estimated_arrival->diffForHumans() : '' }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('shipments.show', $s) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-[#0284C7] text-slate-700 hover:text-white rounded-lg text-xs font-semibold transition">
                                            <span>Lihat Detail</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                        <p class="mt-2 text-sm font-semibold text-slate-700">Tidak ada pengiriman kargo yang ditemukan</p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            @if(request('search'))
                                                Tidak ada pengiriman kargo yang cocok dengan pencarian "{{ request('search') }}".
                                            @else
                                                Saat ini akun Anda belum memiliki pengiriman kargo aktif.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($shipments->hasPages())
                    <div class="p-4 border-t border-slate-100 bg-slate-50">
                        {{ $shipments->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
