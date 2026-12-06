<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased" style="background:var(--color-canvas); color:var(--color-text-primary)">

{{-- ── TOAST ── --}}
@if(session('success') || session('error'))
    <div id="pc-toast"
         class="fixed top-4 right-4 z-50 flex items-center gap-3
                bg-zinc-900 text-white text-[13px] font-medium
                px-4 py-3 rounded-2xl border border-white/[0.06] shadow-lg
                animate-slide-up">
        <span class="w-1.5 h-1.5 rounded-full {{ session('success') ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
        <span>{{ session('success') ?? session('error') }}</span>
        <button onclick="this.closest('#pc-toast').remove()" class="ml-1 text-white/40 hover:text-white text-lg leading-none">&times;</button>
    </div>
    <script>setTimeout(() => document.getElementById('pc-toast')?.remove(), 4500)</script>
@endif

<div class="flex h-full">

    {{-- Mobile backdrop --}}
    <div id="sidebar-backdrop" onclick="closeSidebar()"
         class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden"></div>

    {{-- ── SIDEBAR 240px ── --}}
    <aside id="app-sidebar"
           class="fixed lg:static inset-y-0 left-0 z-40 flex flex-col
                  -translate-x-full lg:translate-x-0 transition-transform duration-200"
           style="width:240px; min-width:240px; background:var(--color-sidebar-bg)">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-4 border-b shrink-0"
             style="height:56px; border-color:var(--color-sidebar-label)/20">
            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0"
                 style="background:var(--color-brand)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
            </div>
            <div class="min-w-0">
                <div class="font-display font-bold text-sm text-white leading-tight">PrintCraft</div>
                <div class="text-[11px] leading-none mt-0.5" style="color:var(--color-sidebar-muted)">Duta Media</div>
            </div>
            <button onclick="closeSidebar()" class="lg:hidden ml-auto p-1 rounded" style="color:var(--color-sidebar-muted)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 sidebar-scroll overflow-y-auto py-3 px-2 space-y-px">
            <p class="px-3 pb-1 pt-1 text-[10px] font-semibold uppercase tracking-widest"
               style="color:var(--color-sidebar-label)">Operasional</p>
            @php
                $navItems = [
                    ['route'=>'dashboard',        'label'=>'Ringkasan',       'match'=>'dashboard*',
                     'icon'=>'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
                    ['route'=>'kalkulator.index', 'label'=>'Kalkulator harga','match'=>'kalkulator*',
                     'icon'=>'M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z'],
                    ['route'=>'pesanan.index',    'label'=>'Data pesanan',     'match'=>'pesanan*',
                     'icon'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
                    ['route'=>'customer.index',   'label'=>'Pelanggan',        'match'=>'customer*',
                     'icon'=>'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                    ['route'=>'pengadaan.index',  'label'=>'Pengadaan kaos',   'match'=>'pengadaan*',
                     'icon'=>'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z'],
                    ['route'=>'invoice.index',    'label'=>'Faktur & invoice', 'match'=>'invoice*',
                     'icon'=>'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                    ['route'=>'wop.index',        'label'=>'SPK sablon',       'match'=>'wop*',
                     'icon'=>'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z'],
                    ['route'=>'laporan.index',    'label'=>'Rekap keuangan',   'match'=>'laporan*',
                     'icon'=>'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
                ];
            @endphp

            @foreach($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="group flex items-center gap-2.5 px-3 rounded-lg text-[13px] font-medium transition-colors"
                   style="height:36px; color:{{ $active ? '#fff' : 'var(--color-sidebar-text)' }};
                          background:{{ $active ? 'var(--color-sidebar-active)' : 'transparent' }};"
                   onmouseover="{{ !$active ? "this.style.background='var(--color-sidebar-hover)'; this.style.color='#fff'" : '' }}"
                   onmouseout="{{ !$active ? "this.style.background='transparent'; this.style.color='var(--color-sidebar-text)'" : '' }}">
                    <svg class="shrink-0" width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="{{ $active ? 'var(--color-brand)' : 'var(--color-sidebar-muted)' }}"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            @if(auth()->user()->isOwner())
                <div class="pt-4">
                    <p class="px-3 pb-1 text-[10px] font-semibold uppercase tracking-widest"
                       style="color:var(--color-sidebar-label)">Sistem</p>
                    @php
                        $sysItems = [
                            ['route'=>'master.index','label'=>'Master komponen','match'=>'master*',
                             'icon'=>'M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['route'=>'cabang.index','label'=>'Cabang',         'match'=>'cabang*',
                             'icon'=>'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z'],
                            ['route'=>'akun.index',  'label'=>'Akun pengguna',  'match'=>'akun*',
                             'icon'=>'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z'],
                        ];
                    @endphp
                    @foreach($sysItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="group flex items-center gap-2.5 px-3 rounded-lg text-[13px] font-medium transition-colors"
                           style="height:36px; color:{{ $active ? '#fff' : 'var(--color-sidebar-text)' }};
                                  background:{{ $active ? 'var(--color-sidebar-active)' : 'transparent' }};"
                           onmouseover="{{ !$active ? "this.style.background='var(--color-sidebar-hover)'; this.style.color='#fff'" : '' }}"
                           onmouseout="{{ !$active ? "this.style.background='transparent'; this.style.color='var(--color-sidebar-text)'" : '' }}">
                            <svg class="shrink-0" width="15" height="15" viewBox="0 0 24 24" fill="none"
                                 stroke="{{ $active ? 'var(--color-brand)' : 'var(--color-sidebar-muted)' }}"
                                 stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $item['icon'] }}"/>
                            </svg>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </nav>

        {{-- User chip (bottom of sidebar) --}}
        @php
            $authUser = auth()->user();
            $initials = collect(explode(' ', $authUser->nama))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode('');
            $avColors = ['#7c3aed','#2563eb','#059669','#d97706','#dc2626'];
            $avBg = $avColors[$authUser->id_akun % 5];
        @endphp
        <div class="shrink-0 p-3 border-t" style="border-color:var(--color-sidebar-label)/20">
            <div class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg">
                <div class="w-7 h-7 rounded-full text-white text-[11px] font-semibold flex items-center justify-center shrink-0 select-none"
                     style="background:{{ $avBg }}">{{ $initials }}</div>
                <div class="min-w-0 flex-1">
                    <div class="text-[13px] font-medium text-white truncate leading-tight">{{ $authUser->nama }}</div>
                    <div class="text-[11px] truncate leading-none mt-0.5" style="color:var(--color-sidebar-muted)">
                        {{ $authUser->isOwner() ? 'Owner' : ($authUser->cabang->nama_cabang ?? 'Admin') }}
                    </div>
                </div>
                <button onclick="openLogoutModal()" title="Keluar" class="p-1 rounded-lg" style="color:var(--color-sidebar-muted)">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                </button>
            </div>
        </div>
    </aside>

    {{-- ── MAIN ── --}}
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">

        {{-- Topbar 56px — Tend style --}}
        <header class="sticky top-0 z-20 flex items-center gap-4 px-6 border-b shrink-0"
                style="height:56px; background:var(--color-surface-base); border-color:var(--color-border)">

            {{-- Left: hamburger + search --}}
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <button onclick="openSidebar()" class="lg:hidden w-8 h-8 rounded-lg border flex items-center justify-center"
                        style="border-color:var(--color-border); color:var(--color-text-secondary)">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>

                {{-- Search bar — Tend style: rounded, width ~320px --}}
                <form action="{{ route('pesanan.index') }}" method="GET"
                      class="hidden md:flex items-center gap-2 rounded-xl border px-3 h-9"
                      style="width:320px; background:var(--color-surface-subtle); border-color:var(--color-border)">
                    <svg class="shrink-0" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari pesanan, pelanggan…"
                           class="bg-transparent text-sm focus:outline-none w-full"
                           style="color:var(--color-text-primary)">
                </form>
            </div>

            {{-- Right: date + bell + new button --}}
            <div class="flex items-center gap-3 shrink-0">
                <span class="hidden sm:block text-[12px] tabular-nums" style="color:var(--color-text-muted)">
                    {{ now()->translatedFormat('d M Y') }}
                </span>
                <a href="{{ route('pesanan.index', ['filter'=>'deadline']) }}"
                   title="Pesanan kritis"
                   class="relative w-8 h-8 rounded-lg border flex items-center justify-center"
                   style="border-color:var(--color-border); color:var(--color-text-secondary)">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                    <span class="absolute top-1 right-1 w-1.5 h-1.5 rounded-full" style="background:#dc2626"></span>
                </a>

                {{-- "+ Buat pesanan" — Tend style: solid brand, rounded-full --}}
                <div class="relative" id="new-menu-wrap">
                    <button onclick="toggleNewMenu()"
                            class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full text-white text-[13px] font-semibold"
                            style="background:var(--color-brand)">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Baru
                    </button>
                    {{-- Dropdown — Tend "+ New" menu --}}
                    <div id="new-menu"
                         class="hidden absolute right-0 top-full mt-1.5 w-52 rounded-xl border shadow-lg bg-white z-50 py-1 overflow-hidden animate-slide-up"
                         style="border-color:var(--color-border)">
                        <a href="{{ route('pesanan.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-gray-50">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Buat pesanan</span>
                        </a>
                        <a href="{{ route('customer.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-gray-50">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)"><path d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                            <span>Tambah customer</span>
                        </a>
                        <a href="{{ route('pengadaan.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-gray-50">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)"><path d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                            <span>PO pengadaan kaos</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto">
            <div class="px-6 py-6 max-w-screen-xl mx-auto">
                @if($errors->any())
                    <div class="mb-5 rounded-xl border px-4 py-3 text-[13px] animate-slide-up"
                         style="background:#fef2f2; border-color:#fecaca; color:#991b1b">
                        <div class="font-semibold mb-1">Periksa kembali isian berikut</div>
                        <ul class="list-disc list-inside space-y-0.5 text-[12px]" style="color:#dc2626">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Modal Logout --}}
<div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl animate-slide-up">
        <h3 class="font-display font-bold text-base" style="color:var(--color-text-primary)">Keluar dari sesi?</h3>
        <p class="mt-2 text-[13px]" style="color:var(--color-text-secondary)">Anda harus masuk kembali untuk mengakses data.</p>
        <div class="mt-6 flex justify-end gap-2">
            <button onclick="closeLogoutModal()" class="h-9 px-4 rounded-xl border text-[13px] font-medium" style="border-color:var(--color-border); color:var(--color-text-primary)">Batal</button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="h-9 px-4 rounded-xl text-[13px] font-semibold text-white" style="background:#dc2626">Ya, keluar</button>
            </form>
        </div>
    </div>
</div>

<script>
function openSidebar()     { document.getElementById('app-sidebar').classList.remove('-translate-x-full'); document.getElementById('sidebar-backdrop').classList.remove('hidden'); }
function closeSidebar()    { document.getElementById('app-sidebar').classList.add('-translate-x-full');    document.getElementById('sidebar-backdrop').classList.add('hidden'); }
function openLogoutModal() { const m=document.getElementById('logout-modal'); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeLogoutModal(){ const m=document.getElementById('logout-modal'); m.classList.add('hidden');    m.classList.remove('flex'); }
function toggleNewMenu()   {
    const m=document.getElementById('new-menu');
    m.classList.toggle('hidden');
    if(!m.classList.contains('hidden')) {
        const close = (e) => { if(!document.getElementById('new-menu-wrap').contains(e.target)){ m.classList.add('hidden'); document.removeEventListener('click',close); } };
        setTimeout(()=>document.addEventListener('click',close),0);
    }
}
</script>
@stack('scripts')
</body>
</html>
