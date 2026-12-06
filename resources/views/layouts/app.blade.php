<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ringkasan') — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if (window.innerWidth >= 1024 && localStorage.getItem('pc_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sb-collapsed');
        }
    </script>
    <style>
        /* Sidebar collapsed (icon-only rail) on desktop — applied on <html> before paint to prevent flicker */
        @media (min-width: 1024px) {
            html.sb-ready #app-sidebar {
                transition: width 200ms ease, min-width 200ms ease;
            }
            html.sb-collapsed #app-sidebar {
                width: 72px !important;
                min-width: 72px !important;
            }
            html.sb-collapsed #app-sidebar .sb-text,
            html.sb-collapsed #app-sidebar .sb-section-label,
            html.sb-collapsed #app-sidebar .sb-status-card,
            html.sb-collapsed #app-sidebar .sb-user-meta {
                display: none !important;
            }
            html.sb-collapsed #app-sidebar .sb-brand-wrap {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            html.sb-collapsed #app-sidebar .sb-brand-logo {
                display: none;
            }
            html.sb-collapsed #app-sidebar .sb-nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            html.sb-collapsed #app-sidebar .sb-user-row {
                flex-direction: column;
                gap: 8px;
                padding-left: 0;
                padding-right: 0;
            }
            html.sb-collapsed #app-sidebar .sb-icon-collapse {
                display: none;
            }
            html.sb-collapsed #app-sidebar .sb-icon-expand {
                display: block;
            }
        }
    </style>
</head>
<body class="h-full font-sans antialiased" style="background:var(--color-canvas); color:var(--color-text-primary)">

{{-- Toast Notification --}}
@if(session('success') || session('error'))
    <div id="pc-toast"
         class="fixed top-4 right-4 z-50 flex items-center gap-3 text-white text-[13px] font-medium px-4 py-3 rounded-xl shadow-lg animate-slide-up"
         style="background:var(--color-surface-inverse); border:1px solid rgba(167, 139, 250, 0.35)">
        <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ session('success') ? '#34d399' : '#fb7185' }}"></span>
        <span>{{ session('success') ?? session('error') }}</span>
        <button type="button" onclick="this.closest('#pc-toast').remove()" class="ml-1 text-white/60 hover:text-white text-base leading-none cursor-pointer">&times;</button>
    </div>
    <script>setTimeout(() => document.getElementById('pc-toast')?.remove(), 4500)</script>
@endif

<div class="flex h-full">

    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" onclick="closeSidebar()"
         class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

    {{-- Sidebar (256px expanded, 72px icon-only rail when collapsed) --}}
    <aside id="app-sidebar"
           class="fixed lg:static inset-y-0 left-0 z-40 flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 lg:transition-none shrink-0"
           style="width:256px; min-width:256px; background:var(--color-sidebar-bg)">

        {{-- Brand Header + Collapse Toggle --}}
        <div class="sb-brand-wrap flex items-center justify-between gap-2 px-4 shrink-0" style="height:64px">
            <div class="sb-brand-logo flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
                     style="background:var(--color-sidebar-active); color:var(--color-sidebar-active-text)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect x="6" y="14" width="12" height="8"/>
                    </svg>
                </div>
                <div class="sb-text min-w-0">
                    <div class="font-display font-bold text-[15px] text-white leading-tight">PrintCraft</div>
                    <div class="text-[11px] leading-none mt-0.5 truncate" style="color:var(--color-sidebar-muted)">Duta Media Konveksi</div>
                </div>
            </div>

            {{-- Desktop Collapse / Expand Icon Button --}}
            <button type="button" onclick="toggleSidebarCollapse()" title="Sembunyikan / tampilkan sidebar"
                    aria-label="Sembunyikan atau tampilkan sidebar"
                    class="hidden lg:flex w-8 h-8 rounded-lg items-center justify-center hover:bg-white/15 shrink-0 cursor-pointer"
                    style="color:var(--color-sidebar-text)">
                {{-- Panel-left-close icon (when expanded) --}}
                <svg class="sb-icon-collapse" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2"/>
                    <path d="M9 3v18"/>
                    <path d="m16 15-3-3 3-3"/>
                </svg>
                {{-- Panel-left-open icon (when collapsed) --}}
                <svg class="sb-icon-expand hidden" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2"/>
                    <path d="M9 3v18"/>
                    <path d="m14 9 3 3-3 3"/>
                </svg>
            </button>

            {{-- Mobile Close Button --}}
            <button type="button" onclick="closeSidebar()" class="lg:hidden ml-auto p-1 rounded-lg" style="color:var(--color-sidebar-muted)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 sidebar-scroll overflow-y-auto px-3 py-2 space-y-0.5">
            <p class="sb-section-label px-3 pb-1.5 pt-1 text-[11px] font-semibold" style="color:var(--color-sidebar-label)">Operasional</p>
            @php
                $navItems = [
                    ['route'=>'dashboard',        'label'=>'Ringkasan',        'match'=>'dashboard*',
                     'icon'=>'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
                    ['route'=>'pesanan.index',    'label'=>'Data pesanan',     'match'=>'pesanan*',
                     'icon'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
                    ['route'=>'customer.index',   'label'=>'Pelanggan',        'match'=>'customer*',
                     'icon'=>'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                    ['route'=>'kalkulator.index', 'label'=>'Kalkulator harga', 'match'=>'kalkulator*',
                     'icon'=>'M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z'],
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
                <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                   class="sb-nav-link group flex items-center gap-2.5 px-3 rounded-xl text-[13px] transition-colors {{ $active ? 'font-semibold' : 'font-medium' }}"
                   style="height:38px; color:{{ $active ? 'var(--color-sidebar-active-text)' : 'var(--color-sidebar-text)' }};
                          background:{{ $active ? 'var(--color-sidebar-active)' : 'transparent' }};"
                   @if(!$active)
                   onmouseover="this.style.background='var(--color-sidebar-hover)'; this.style.color='#ffffff'"
                   onmouseout="this.style.background='transparent'; this.style.color='var(--color-sidebar-text)'"
                   @endif>
                    <svg class="shrink-0" width="17" height="17" viewBox="0 0 24 24" fill="none"
                         stroke="{{ $active ? 'var(--color-sidebar-active-text)' : 'var(--color-sidebar-muted)' }}"
                         stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="sb-text truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach

            @if(auth()->user()->isOwner())
                <div class="pt-4">
                    <p class="sb-section-label px-3 pb-1.5 text-[11px] font-semibold" style="color:var(--color-sidebar-label)">Sistem</p>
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
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                           class="sb-nav-link group flex items-center gap-2.5 px-3 rounded-xl text-[13px] transition-colors {{ $active ? 'font-semibold' : 'font-medium' }}"
                           style="height:38px; color:{{ $active ? 'var(--color-sidebar-active-text)' : 'var(--color-sidebar-text)' }};
                                  background:{{ $active ? 'var(--color-sidebar-active)' : 'transparent' }};"
                           @if(!$active)
                           onmouseover="this.style.background='var(--color-sidebar-hover)'; this.style.color='#ffffff'"
                           onmouseout="this.style.background='transparent'; this.style.color='var(--color-sidebar-text)'"
                           @endif>
                            <svg class="shrink-0" width="17" height="17" viewBox="0 0 24 24" fill="none"
                                 stroke="{{ $active ? 'var(--color-sidebar-active-text)' : 'var(--color-sidebar-muted)' }}"
                                 stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $item['icon'] }}"/>
                            </svg>
                            <span class="sb-text truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </nav>

        {{-- Workshop Status Card + User Chip --}}
        @php
            $authUser = auth()->user();
            $initials = collect(explode(' ', $authUser->nama))->take(2)->map(fn($w) => strtoupper(substr($w,0,1)))->implode('');
        @endphp
        <div class="shrink-0 p-3 space-y-2 border-t border-white/10">
            <div class="sb-status-card flex items-center gap-2.5 px-3 py-2.5 rounded-xl" style="background:var(--color-sidebar-card)">
                <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                <div class="min-w-0 flex-1">
                    <div class="text-[12px] font-semibold text-white leading-tight">Workshop aktif</div>
                    <div class="text-[11px] truncate mt-0.5" style="color:var(--color-sidebar-muted)">
                        {{ $authUser->isOwner() ? 'Semua cabang terhubung' : ($authUser->cabang->nama_cabang ?? 'Cabang aktif') }}
                    </div>
                </div>
            </div>

            <div class="sb-user-row flex items-center gap-2.5 px-2 py-1.5 rounded-xl">
                <div class="w-8 h-8 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0 select-none"
                     title="{{ $authUser->nama }}"
                     style="background:var(--color-sidebar-active); color:var(--color-sidebar-active-text)">{{ $initials }}</div>
                <div class="sb-user-meta min-w-0 flex-1">
                    <div class="text-[13px] font-medium text-white truncate leading-tight">{{ $authUser->nama }}</div>
                    <div class="text-[11px] truncate leading-none mt-0.5" style="color:var(--color-sidebar-muted)">
                        {{ $authUser->isOwner() ? 'Owner' : ($authUser->cabang->nama_cabang ?? 'Admin') }}
                    </div>
                </div>
                <button type="button" onclick="openLogoutModal()" title="Keluar"
                        class="p-1.5 rounded-lg hover:bg-white/10 cursor-pointer" style="color:var(--color-sidebar-muted)">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                </button>
            </div>
        </div>
    </aside>

    {{-- Main Shell --}}
    <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">

        {{-- Topbar (64px) --}}
        <header class="sticky top-0 z-20 flex items-center justify-between gap-4 px-6 border-b shrink-0"
                style="height:64px; background:var(--color-surface-base); border-color:var(--color-border)">

            {{-- Left: Hamburger + Command Palette Search --}}
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <button type="button" onclick="openSidebar()" class="lg:hidden w-9 h-9 rounded-lg border flex items-center justify-center"
                        style="border-color:var(--color-border); color:var(--color-text-secondary)">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>

                <button type="button" onclick="openCommandPalette()"
                        class="hidden sm:flex items-center justify-between gap-3 rounded-full border px-3.5 h-9 text-left cursor-pointer hover:border-purple-400"
                        style="width:340px; background:var(--color-surface-subtle); border-color:var(--color-border)">
                    <span class="flex items-center gap-2 min-w-0">
                        <svg class="shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <span class="text-[13px] truncate" style="color:var(--color-text-muted)">Cari pesanan, pelanggan, halaman...</span>
                    </span>
                    <kbd class="px-1.5 py-0.5 text-[11px] font-mono rounded border shrink-0"
                         style="background:var(--color-surface-base); border-color:var(--color-border-strong); color:var(--color-text-secondary)">Ctrl K</kbd>
                </button>
            </div>

            {{-- Right: Real-time Clock + Notifications + "+ Baru" --}}
            <div class="flex items-center gap-2.5 shrink-0">
                <div class="hidden md:flex items-center gap-2 h-8 px-3 rounded-full border text-[12px]"
                     style="background:var(--color-surface-subtle); border-color:var(--color-border); color:var(--color-text-secondary)">
                    <span class="w-2 h-2 rounded-full" style="background:var(--color-status-success)"></span>
                    <span id="live-clock" class="font-mono font-semibold tabular-nums" style="color:var(--color-text-primary)">{{ now()->format('H:i:s') }}</span>
                    <span>WIB</span>
                </div>

                {{-- Notifications Popover --}}
                <div class="relative" id="notif-menu-wrap">
                    <button type="button" onclick="toggleNotifMenu()" title="Notifikasi"
                            class="relative w-9 h-9 rounded-full border flex items-center justify-center hover:bg-purple-50/50 cursor-pointer"
                            style="border-color:var(--color-border); color:var(--color-text-secondary)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                        <span id="notif-dot" class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full" style="background:var(--color-status-danger)"></span>
                    </button>

                    <div id="notif-menu"
                         class="hidden absolute right-0 top-full mt-2 w-80 rounded-xl border shadow-lg z-50 overflow-hidden"
                         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
                        <div class="flex items-center justify-between px-4 py-3 border-b" style="border-color:var(--color-border)">
                            <span class="font-semibold text-[13px]" style="color:var(--color-text-primary)">Notifikasi</span>
                            <button type="button" id="notif-mark-btn" onclick="markAllNotifRead()"
                                    class="text-[11px] font-semibold px-2.5 py-1 rounded-full border hover:bg-purple-50 cursor-pointer"
                                    style="border-color:var(--color-border); color:var(--color-text-brand)">Tandai dibaca</button>
                        </div>
                        <div id="notif-items" class="divide-y" style="border-color:var(--color-border)">
                            <a href="{{ route('pesanan.index', ['filter' => 'deadline']) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-purple-50/40" data-notif-age="1">
                                <span class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background:var(--color-status-danger)"></span>
                                <div class="min-w-0">
                                    <div class="text-[12px] font-semibold" style="color:var(--color-text-primary)">Cek pesanan deadline kritis</div>
                                    <div class="text-[11px] mt-0.5" style="color:var(--color-text-secondary)">Pantau pesanan dengan tenggat ≤ 3 hari</div>
                                </div>
                            </a>
                            <a href="{{ route('pengadaan.index') }}" class="flex items-start gap-3 px-4 py-3 hover:bg-purple-50/40" data-notif-age="2">
                                <span class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background:var(--color-brand)"></span>
                                <div class="min-w-0">
                                    <div class="text-[12px] font-semibold" style="color:var(--color-text-primary)">Status pengadaan kaos</div>
                                    <div class="text-[11px] mt-0.5" style="color:var(--color-text-secondary)">Periksa PO bahan yang sedang dikirim pemasok</div>
                                </div>
                            </a>
                            <a href="{{ route('invoice.index') }}" class="flex items-start gap-3 px-4 py-3 hover:bg-purple-50/40" data-notif-age="3">
                                <span class="w-2 h-2 rounded-full mt-1.5 shrink-0" style="background:var(--color-status-warning)"></span>
                                <div class="min-w-0">
                                    <div class="text-[12px] font-semibold" style="color:var(--color-text-primary)">Tagihan &amp; pelunasan</div>
                                    <div class="text-[11px] mt-0.5" style="color:var(--color-text-secondary)">Kelola invoice dan sisa piutang customer</div>
                                </div>
                            </a>
                        </div>
                        <div id="notif-empty" class="hidden py-8 px-4 text-center text-[12px]" style="color:var(--color-text-muted)">
                            Tidak ada notifikasi baru.
                        </div>
                    </div>
                </div>

                {{-- "+ Baru" Dropdown --}}
                <div class="relative" id="new-menu-wrap">
                    <button type="button" onclick="toggleNewMenu()"
                            class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full text-white text-[13px] font-semibold cursor-pointer"
                            style="background:var(--color-surface-brand)"
                            onmouseover="this.style.background='var(--color-surface-brand-hover)'"
                            onmouseout="this.style.background='var(--color-surface-brand)'">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Baru
                    </button>
                    <div id="new-menu"
                         class="hidden absolute right-0 top-full mt-2 w-56 rounded-xl border shadow-lg z-50 py-1.5 overflow-hidden"
                         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
                        <a href="{{ route('pesanan.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-purple-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-brand)"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Buat pesanan baru</span>
                        </a>
                        <a href="{{ route('customer.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-purple-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-secondary)"><path d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                            <span>Tambah pelanggan</span>
                        </a>
                        <a href="{{ route('pengadaan.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-purple-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-secondary)"><path d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                            <span>PO pengadaan kaos</span>
                        </a>
                        <div class="my-1 border-t" style="border-color:var(--color-border)"></div>
                        <a href="{{ route('kalkulator.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] hover:bg-purple-50/60" style="color:var(--color-text-primary)">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-secondary)"><path d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm2.498-2.25h.008v.008h-.008v-.008zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z"/></svg>
                            <span>Kalkulator estimasi</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content Area --}}
        <main class="flex-1 overflow-y-auto">
            <div class="px-6 py-6 max-w-[1400px] mx-auto">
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

{{-- Command Palette Modal (Ctrl+K) --}}
<div id="cmd-palette" class="fixed inset-0 z-50 hidden items-start justify-center pt-[12vh] bg-black/45 p-4" onclick="if(event.target===this) closeCommandPalette()">
    <div id="cmd-palette-box" class="w-full max-w-lg rounded-2xl border shadow-xl overflow-hidden"
         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">
        <form action="{{ route('pesanan.index') }}" method="GET" class="flex items-center gap-3 px-4 h-12 border-b" style="border-color:var(--color-border)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-text-muted)"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input id="cmd-input" name="q" type="text" autocomplete="off"
                   placeholder="Cari nomor pesanan, nama pelanggan, atau lompat ke halaman..."
                   class="flex-1 bg-transparent text-[14px] focus:outline-none"
                   style="color:var(--color-text-primary)">
            <button type="button" onclick="closeCommandPalette()" class="px-2 py-0.5 text-[11px] font-mono rounded border"
                    style="border-color:var(--color-border); color:var(--color-text-muted)">ESC</button>
        </form>
        <div class="max-h-80 overflow-y-auto p-2" id="cmd-list">
            <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider" style="color:var(--color-text-muted)">Halaman</div>
            @php
                $cmdPages = [
                    ['label'=>'Ringkasan operasional', 'sub'=>'Halaman utama', 'url'=>route('dashboard')],
                    ['label'=>'Data pesanan', 'sub'=>'Daftar & status pesanan', 'url'=>route('pesanan.index')],
                    ['label'=>'Buat pesanan baru', 'sub'=>'Input order sablon', 'url'=>route('pesanan.create')],
                    ['label'=>'Pelanggan', 'sub'=>'Data member & non-member', 'url'=>route('customer.index')],
                    ['label'=>'Kalkulator harga', 'sub'=>'Hitung HPP & estimasi', 'url'=>route('kalkulator.index')],
                    ['label'=>'Pengadaan kaos', 'sub'=>'PO kaos polos ke pemasok', 'url'=>route('pengadaan.index')],
                    ['label'=>'Faktur & invoice', 'sub'=>'Tagihan & kirim PDF', 'url'=>route('invoice.index')],
                    ['label'=>'SPK sablon (WOP)', 'sub'=>'Work order produksi', 'url'=>route('wop.index')],
                    ['label'=>'Rekap keuangan', 'sub'=>'Laporan omzet & pengadaan', 'url'=>route('laporan.index')],
                ];
                if ($authUser->isOwner()) {
                    $cmdPages[] = ['label'=>'Master komponen', 'sub'=>'Bahan, ukuran, sablon, potongan', 'url'=>route('master.index')];
                    $cmdPages[] = ['label'=>'Cabang workshop', 'sub'=>'Kelola cabang', 'url'=>route('cabang.index')];
                    $cmdPages[] = ['label'=>'Akun pengguna', 'sub'=>'Owner & admin cabang', 'url'=>route('akun.index')];
                }
            @endphp
            @foreach($cmdPages as $cp)
                <a href="{{ $cp['url'] }}" data-cmd-item="{{ strtolower($cp['label'].' '.$cp['sub']) }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-purple-50/70 transition-colors">
                    <div>
                        <div class="text-[13px] font-medium" style="color:var(--color-text-primary)">{{ $cp['label'] }}</div>
                        <div class="text-[11px]" style="color:var(--color-text-muted)">{{ $cp['sub'] }}</div>
                    </div>
                    <span class="text-[12px]" style="color:var(--color-text-muted)">&rsaquo;</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Modal Logout --}}
<div id="logout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-2xl p-6 shadow-xl animate-slide-up" style="background:var(--color-surface-base)">
        <h3 class="font-display font-bold text-base" style="color:var(--color-text-primary)">Keluar dari sesi?</h3>
        <p class="mt-2 text-[13px]" style="color:var(--color-text-secondary)">Anda harus masuk kembali untuk mengakses data workshop.</p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" onclick="closeLogoutModal()" class="h-9 px-4 rounded-xl border text-[13px] font-medium cursor-pointer" style="border-color:var(--color-border); color:var(--color-text-primary)">Batal</button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="h-9 px-4 rounded-xl text-[13px] font-semibold text-white cursor-pointer" style="background:var(--color-status-danger)">Ya, keluar</button>
            </form>
        </div>
    </div>
</div>

<script>
// Real-time WIB clock
(function startLiveClock() {
    const el = document.getElementById('live-clock');
    if (!el) return;
    const fmt = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit', minute: '2-digit', second: '2-digit',
        hour12: false, timeZone: 'Asia/Jakarta'
    });
    const tick = () => { el.textContent = fmt.format(new Date()).replace(/\./g, ':'); };
    tick();
    setInterval(tick, 1000);
})();

function openSidebar()     { document.getElementById('app-sidebar').classList.remove('-translate-x-full'); document.getElementById('sidebar-backdrop').classList.remove('hidden'); }
function closeSidebar()    { document.getElementById('app-sidebar').classList.add('-translate-x-full'); document.getElementById('sidebar-backdrop').classList.add('hidden'); }
function toggleSidebarCollapse() {
    const sb = document.getElementById('app-sidebar');
    sb.classList.toggle('is-collapsed');
    localStorage.setItem('pc_sidebar_collapsed', sb.classList.contains('is-collapsed') ? '1' : '0');
}

function openLogoutModal() { const m=document.getElementById('logout-modal'); m.classList.remove('hidden'); m.classList.add('flex'); }
function closeLogoutModal(){ const m=document.getElementById('logout-modal'); m.classList.add('hidden'); m.classList.remove('flex'); }

function toggleNewMenu() {
    const m = document.getElementById('new-menu');
    document.getElementById('notif-menu')?.classList.add('hidden');
    m.classList.toggle('hidden');
    if (!m.classList.contains('hidden')) {
        window.motionReveal?.(m);
        const close = (e) => { if (!document.getElementById('new-menu-wrap').contains(e.target)) { m.classList.add('hidden'); document.removeEventListener('click', close); } };
        setTimeout(() => document.addEventListener('click', close), 0);
    }
}

function toggleNotifMenu() {
    const m = document.getElementById('notif-menu');
    document.getElementById('new-menu')?.classList.add('hidden');
    m.classList.toggle('hidden');
    if (!m.classList.contains('hidden')) {
        window.motionReveal?.(m);
        const close = (e) => { if (!document.getElementById('notif-menu-wrap').contains(e.target)) { m.classList.add('hidden'); document.removeEventListener('click', close); } };
        setTimeout(() => document.addEventListener('click', close), 0);
    }
}

function applyNotifClearedState() {
    document.getElementById('notif-dot')?.classList.add('hidden');
    document.getElementById('notif-items')?.classList.add('hidden');
    document.getElementById('notif-mark-btn')?.classList.add('hidden');
    document.getElementById('notif-empty')?.classList.remove('hidden');
}

function markAllNotifRead() {
    localStorage.setItem('pc_notif_read_at', String(Date.now()));
    applyNotifClearedState();
}

// Hide notifications if marked read or expired (> 24 hours)
(function initNotifState() {
    const readAt = Number(localStorage.getItem('pc_notif_read_at') || 0);
    if (readAt > 0) {
        applyNotifClearedState();
    }
})();

function openCommandPalette() {
    const modal = document.getElementById('cmd-palette');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    window.motionReveal?.(document.getElementById('cmd-palette-box'));
    setTimeout(() => document.getElementById('cmd-input')?.focus(), 20);
}

function closeCommandPalette() {
    const modal = document.getElementById('cmd-palette');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openCommandPalette();
    } else if (e.key === 'Escape') {
        closeCommandPalette();
        closeLogoutModal();
    }
});

document.getElementById('cmd-input')?.addEventListener('input', (e) => {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('[data-cmd-item]').forEach((el) => {
        el.style.display = !q || el.dataset.cmdItem.includes(q) ? 'flex' : 'none';
    });
});
</script>
@stack('scripts')
</body>
</html>
