<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Geist: font utama Tend. Fallback ke Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        /* ── Sidebar (violet gelap, analog Tend hijau gelap) ── */
                        sidebar: {
                            bg:      '#1e1b2e',   /* violet tua gelap */
                            hover:   '#2a2640',
                            active:  '#312c4a',
                            border:  '#2a2640',
                            text:    '#c4bfe8',
                            muted:   '#6b6485',
                            label:   '#3d3860',
                        },
                        /* ── Canvas (Tend pakai #eef2ef, kita pakai violet sangat muda) ── */
                        canvas:  '#f5f3ff',
                        /* ── Accent violet (dari RPL.pdf) ── */
                        brand: {
                            DEFAULT: '#7c3aed',
                            hover:   '#6d28d9',
                            soft:    '#ede9fe',
                            text:    '#6d28d9',
                        },
                    },
                    borderRadius: {
                        '2xl': '1rem',
                        '3xl': '1.5rem',
                    },
                    animation: {
                        'fade-in':      'fadeIn 0.18s ease-out both',
                        'slide-up':     'slideUp 0.22s ease-out both',
                        'slide-in-left':'slideInLeft 0.22s ease-out both',
                    },
                    keyframes: {
                        fadeIn:      { from: { opacity: 0 },              to: { opacity: 1 } },
                        slideUp:     { from: { opacity: 0, transform: 'translateY(8px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                        slideInLeft: { from: { opacity: 0, transform: 'translateX(-8px)' }, to: { opacity: 1, transform: 'translateX(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        /* Tabular nums untuk semua angka operasional */
        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Scroll sidebar */
        #app-sidebar ::-webkit-scrollbar       { width: 3px; }
        #app-sidebar ::-webkit-scrollbar-track { background: transparent; }
        #app-sidebar ::-webkit-scrollbar-thumb { background: #3d3860; border-radius: 99px; }

        /* Focus ring brand */
        *:focus-visible { outline: 2px solid #7c3aed; outline-offset: 2px; border-radius: 6px; }

        /* Transition default halus */
        a, button { transition: background-color .15s ease, color .15s ease, border-color .15s ease, opacity .15s ease; }

        /* Stagger animation untuk cards */
        .stagger-1 { animation-delay: .04s; }
        .stagger-2 { animation-delay: .08s; }
        .stagger-3 { animation-delay: .12s; }
        .stagger-4 { animation-delay: .16s; }
        .stagger-5 { animation-delay: .20s; }
        .stagger-6 { animation-delay: .24s; }
    </style>
</head>
<body class="bg-canvas font-sans text-gray-900 antialiased min-h-screen">

    {{-- ═══ TOAST ═══ --}}
    @if(session('success') || session('error'))
        <div id="pc-toast"
             class="fixed top-4 right-4 z-50 flex items-center gap-3 rounded-2xl bg-gray-900 px-4 py-3
                    text-[13px] font-medium text-white shadow-2xl animate-slide-up border border-white/5">
            <span class="w-1.5 h-1.5 rounded-full {{ session('success') ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
            <span>{{ session('success') ?? session('error') }}</span>
            <button onclick="this.closest('#pc-toast').remove()"
                    class="ml-1 text-white/40 hover:text-white leading-none text-lg">&times;</button>
        </div>
        <script>setTimeout(()=>document.getElementById('pc-toast')?.remove(), 4500)</script>
    @endif

    <div class="flex min-h-screen">

        {{-- Mobile backdrop --}}
        <div id="sidebar-backdrop" onclick="closeSidebar()"
             class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden backdrop-blur-sm"></div>

        {{-- ══════════════════════════════════════════════════════
             SIDEBAR — clone Tend, violet gelap, 240px
             ══════════════════════════════════════════════════════ --}}
        <aside id="app-sidebar"
               class="fixed lg:static inset-y-0 left-0 z-40 w-60 shrink-0 flex flex-col
                      bg-sidebar-bg
                      transform -translate-x-full lg:translate-x-0 transition-transform duration-200">

            {{-- Brand — clone persis Tend: nama + sub di bawah logo --}}
            <div class="h-16 px-4 flex items-center gap-3 border-b border-sidebar-border shrink-0">
                <div class="w-8 h-8 rounded-xl bg-brand flex items-center justify-center shrink-0 shadow-lg shadow-brand/30">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect width="12" height="8" x="6" y="14"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-bold text-[15px] text-white leading-tight tracking-tight">PrintCraft</div>
                    <div class="text-[11px] text-sidebar-muted leading-none mt-0.5">Duta Media</div>
                </div>
                <button onclick="closeSidebar()"
                        class="lg:hidden ml-auto p-1.5 text-sidebar-muted hover:text-white rounded-lg transition-colors"
                        aria-label="Tutup">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Nav items --}}
            <nav class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">

                <p class="px-3 pb-1.5 pt-1 text-[10px] font-semibold text-sidebar-label uppercase tracking-widest">
                    Operasional
                </p>

                @php
                    $navItems = [
                        ['route'=>'dashboard',        'label'=>'Ringkasan',        'match'=>'dashboard*',
                         'icon'=>'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
                        ['route'=>'kalkulator.index', 'label'=>'Kalkulator harga', 'match'=>'kalkulator*',
                         'icon'=>'M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.613 4.5 4.698V18a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0019.5 18V4.698c0-1.085-.807-1.998-1.907-2.126A48.507 48.507 0 0012 2.25z'],
                        ['route'=>'pesanan.index',    'label'=>'Data pesanan',      'match'=>'pesanan*',
                         'icon'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
                        ['route'=>'customer.index',   'label'=>'Pelanggan',         'match'=>'customer*',
                         'icon'=>'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                        ['route'=>'pengadaan.index',  'label'=>'Pengadaan kaos',    'match'=>'pengadaan*',
                         'icon'=>'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z'],
                        ['route'=>'invoice.index',    'label'=>'Faktur invoice',    'match'=>'invoice*',
                         'icon'=>'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                        ['route'=>'wop.index',        'label'=>'SPK sablon',        'match'=>'wop*',
                         'icon'=>'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z'],
                        ['route'=>'laporan.index',    'label'=>'Rekap keuangan',    'match'=>'laporan*',
                         'icon'=>'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="group flex items-center gap-3 px-3 h-9 rounded-xl text-[13.5px] font-medium
                              {{ $active
                                  ? 'bg-sidebar-active text-white'
                                  : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
                        <svg class="shrink-0 {{ $active ? 'text-brand-DEFAULT' : 'text-sidebar-muted group-hover:text-sidebar-text' }}"
                             width="16" height="16" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                        {{-- Badge angka untuk pesanan kritis (opsional) --}}
                    </a>
                @endforeach

                @if(auth()->user()->isOwner())
                    <div class="pt-4">
                        <p class="px-3 pb-1.5 text-[10px] font-semibold text-sidebar-label uppercase tracking-widest">
                            Sistem
                        </p>
                        @php
                            $sysItems = [
                                ['route'=>'master.index','label'=>'Master komponen','match'=>'master*',
                                 'icon'=>'M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                                ['route'=>'cabang.index','label'=>'Cabang workshop','match'=>'cabang*',
                                 'icon'=>'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z'],
                                ['route'=>'akun.index',  'label'=>'Manajemen akun', 'match'=>'akun*',
                                 'icon'=>'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z'],
                            ];
                        @endphp
                        @foreach($sysItems as $item)
                            @php $active = request()->routeIs($item['match']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="group flex items-center gap-3 px-3 h-9 rounded-xl text-[13.5px] font-medium
                                      {{ $active
                                          ? 'bg-sidebar-active text-white'
                                          : 'text-sidebar-text hover:bg-sidebar-hover hover:text-white' }}">
                                <svg class="shrink-0 {{ $active ? 'text-brand-DEFAULT' : 'text-sidebar-muted group-hover:text-sidebar-text' }}"
                                     width="16" height="16" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.5"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="{{ $item['icon'] }}"/>
                                </svg>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </nav>

            {{-- User chip — clone Tend: avatar + nama + jabatan + tombol ⋯ --}}
            @php
                $authUser = auth()->user();
                $initials = collect(explode(' ', $authUser->nama))
                    ->take(2)->map(fn($w)=>strtoupper(substr($w,0,1)))->implode('');
                $avatarColors = ['#7c3aed','#2563eb','#059669','#d97706','#dc2626'];
                $avatarBg = $avatarColors[$authUser->id_akun % count($avatarColors)];
            @endphp
            <div class="p-3 border-t border-sidebar-border shrink-0">
                <div class="flex items-center gap-2.5 px-2 py-2 rounded-xl">
                    <div class="w-8 h-8 rounded-full text-white text-[12px] font-bold flex items-center justify-center shrink-0 select-none"
                         style="background:{{ $avatarBg }}">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-[13px] font-semibold text-white truncate leading-tight">{{ $authUser->nama }}</div>
                        <div class="text-[11px] text-sidebar-muted truncate leading-none mt-0.5">
                            {{ $authUser->isOwner() ? 'Owner' : ($authUser->cabang->nama_cabang ?? 'Admin') }}
                        </div>
                    </div>
                    <button onclick="openLogoutModal()"
                            title="Keluar"
                            class="p-1 text-sidebar-muted hover:text-rose-400 rounded-lg transition-colors shrink-0">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                        </svg>
                    </button>
                </div>
            </div>
        </aside>

        {{-- ══════════════════════════════════════════════════════
             MAIN WORKSPACE
             ══════════════════════════════════════════════════════ --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- TOPBAR — clone Tend: search pill di tengah, tombol + New kanan --}}
            <header class="sticky top-0 z-20 h-14 bg-canvas/80 backdrop-blur-md border-b border-black/5
                           px-5 flex items-center justify-between gap-4">

                {{-- Kiri: hamburger + search --}}
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button onclick="openSidebar()"
                            class="lg:hidden w-9 h-9 rounded-xl bg-white border border-black/[0.08] shadow-sm
                                   text-gray-500 hover:text-gray-900 flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>

                    {{-- Search pill — clone Tend --}}
                    <form action="{{ route('pesanan.index') }}" method="GET"
                          class="hidden md:flex items-center gap-2 bg-white border border-black/[0.08] shadow-sm
                                 rounded-full px-4 h-9 w-80 max-w-sm
                                 focus-within:border-brand-DEFAULT focus-within:ring-2 focus-within:ring-brand-DEFAULT/15
                                 transition-all">
                        <svg class="text-gray-400 shrink-0" width="13" height="13" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari pesanan, pelanggan, invoice…"
                               class="bg-transparent text-[13px] text-gray-700 placeholder-gray-400 focus:outline-none w-full">
                        <kbd class="hidden lg:inline-flex items-center gap-0.5 text-[10px] font-medium
                                    text-gray-400 bg-gray-100 rounded px-1.5 py-0.5 shrink-0">⌘K</kbd>
                    </form>
                </div>

                {{-- Kanan: status + bell + CTA --}}
                <div class="flex items-center gap-2 shrink-0">
                    {{-- Live status dot --}}
                    <div class="hidden sm:flex items-center gap-1.5 text-[12px] font-medium text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        {{ now()->translatedFormat('l') }}
                    </div>

                    {{-- Deadline bell --}}
                    <a href="{{ route('pesanan.index', ['filter'=>'deadline']) }}"
                       title="Pesanan kritis deadline"
                       class="relative w-9 h-9 rounded-xl bg-white border border-black/[0.08] shadow-sm
                              text-gray-500 flex items-center justify-center hover:text-gray-900">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 border-2 border-canvas"></span>
                    </a>

                    {{-- + Buat pesanan — clone Tend "+ New" button (gelap) --}}
                    <a href="{{ route('pesanan.create') }}"
                       class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full bg-brand hover:bg-brand-hover
                              text-white text-[13px] font-semibold shadow-md shadow-brand/25">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Buat pesanan
                    </a>
                </div>
            </header>

            {{-- Page content --}}
            <main class="flex-1 overflow-auto">
                <div class="px-6 pt-6 pb-8 max-w-screen-xl mx-auto">
                    @if($errors->any())
                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-[13px] text-rose-700 animate-slide-up">
                            <div class="font-semibold mb-1">Periksa kembali isian berikut</div>
                            <ul class="list-disc list-inside space-y-0.5 text-[12px] text-rose-600">
                                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- ═══ MODAL LOGOUT ═══ --}}
    <div id="logout-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl animate-slide-up">
            <h3 class="font-bold text-[16px] text-gray-900">Keluar dari sesi?</h3>
            <p class="mt-1.5 text-[13px] text-gray-500">Anda harus masuk kembali untuk mengakses data.</p>
            <div class="mt-6 flex justify-end gap-2">
                <button onclick="closeLogoutModal()"
                        class="h-9 px-4 rounded-xl border border-gray-200 text-[13px] font-medium
                               text-gray-700 hover:bg-gray-50">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="h-9 px-4 rounded-xl bg-rose-600 hover:bg-rose-700
                                   text-[13px] font-semibold text-white">
                        Ya, keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openSidebar()  {
            document.getElementById('app-sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.remove('hidden');
        }
        function closeSidebar() {
            document.getElementById('app-sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.add('hidden');
        }
        function openLogoutModal()  {
            const m = document.getElementById('logout-modal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeLogoutModal() {
            const m = document.getElementById('logout-modal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
    </script>
    @stack('scripts')
</body>
</html>
