<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['Inter','sans-serif'], mono: ['JetBrains Mono','monospace'] },
                animation: {
                    'fade-in':  'fadeIn .2s ease-out both',
                    'slide-up': 'slideUp .25s ease-out both',
                },
                keyframes: {
                    fadeIn:  { from: { opacity: 0 }, to: { opacity: 1 } },
                    slideUp: { from: { opacity: 0, transform: 'translateY(10px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                }
            }}
        }
    </script>
</head>
<body class="min-h-screen bg-[#f5f3ff] font-sans text-gray-900 antialiased">

    @if(session('success') || session('error'))
        <div class="fixed top-4 right-4 z-50 flex items-center gap-3 rounded-2xl bg-gray-900 px-4 py-3
                    text-[13px] font-medium text-white shadow-2xl animate-slide-up">
            <span class="w-1.5 h-1.5 rounded-full {{ session('success') ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
            <span>{{ session('success') ?? session('error') }}</span>
        </div>
    @endif

    {{-- Split: form kiri 55% · hero kanan 45% — persis Tend --}}
    <div class="min-h-screen grid lg:grid-cols-[55%_45%]">

        {{-- ══ KIRI: Form ══ --}}
        <div class="flex flex-col justify-center px-8 py-16 sm:px-16 lg:px-20 bg-white">
            <div class="w-full max-w-sm mx-auto animate-slide-up">

                {{-- Brand --}}
                <div class="flex items-center gap-3 mb-10">
                    <div class="w-9 h-9 rounded-xl bg-[#7c3aed] flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/30">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <rect width="12" height="8" x="6" y="14"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-[15px] text-gray-900 leading-tight">PrintCraft</div>
                        <div class="text-[11px] text-gray-400 leading-none mt-0.5">Duta Media Sablon &amp; Konveksi</div>
                    </div>
                </div>

                <h1 class="font-bold text-[26px] text-gray-900 leading-tight tracking-tight">Selamat datang</h1>
                <p class="mt-2 text-[14px] text-gray-500 leading-relaxed">
                    Masuk ke portal internal untuk mengelola pesanan dan produksi sablon.
                </p>

                <form action="{{ route('login.post') }}" method="POST" class="mt-8 space-y-4">
                    @csrf

                    <div>
                        <label for="identity" class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                            Email atau username
                        </label>
                        <input id="identity" name="identity" type="text"
                               value="{{ old('identity') }}"
                               required autofocus autocomplete="username"
                               class="w-full h-11 px-4 rounded-2xl bg-gray-50 border
                                      {{ $errors->has('identity') ? 'border-rose-400' : 'border-gray-200' }}
                                      text-[14px] text-gray-900 placeholder-gray-400
                                      focus:outline-none focus:bg-white focus:border-[#7c3aed]
                                      focus:ring-3 focus:ring-violet-500/15 transition-all"
                               placeholder="owner@dutamedia.com">
                        @error('identity')
                            <p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="text-[13px] font-semibold text-gray-700">Kata sandi</label>
                            <a href="{{ route('password.request') }}"
                               class="text-[12px] font-medium text-[#7c3aed] hover:text-[#6d28d9]">
                                Lupa kata sandi?
                            </a>
                        </div>
                        <input id="password" name="password" type="password"
                               required autocomplete="current-password"
                               class="w-full h-11 px-4 rounded-2xl bg-gray-50 border
                                      {{ $errors->has('password') ? 'border-rose-400' : 'border-gray-200' }}
                                      text-[14px] text-gray-900 placeholder-gray-400
                                      focus:outline-none focus:bg-white focus:border-[#7c3aed]
                                      focus:ring-3 focus:ring-violet-500/15 transition-all"
                               placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2.5">
                        <input type="checkbox" id="remember" name="remember"
                               class="w-4 h-4 rounded border-gray-300 text-[#7c3aed] focus:ring-[#7c3aed] focus:ring-offset-0">
                        <label for="remember" class="text-[13px] text-gray-500 cursor-pointer select-none">
                            Ingat perangkat ini
                        </label>
                    </div>

                    {{-- Tombol — clone Tend: rounded-full, solid green → kita solid violet --}}
                    <button type="submit"
                            class="w-full h-11 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] active:bg-[#5b21b6]
                                   text-white text-[14px] font-semibold
                                   shadow-lg shadow-violet-500/30 transition-all">
                        Masuk
                    </button>
                </form>
            </div>
        </div>

        {{-- ══ KANAN: Hero — dark sidebar color, violet gelap ══ --}}
        <div class="hidden lg:flex bg-[#1e1b2e] flex-col justify-between px-12 py-12">

            <div class="text-[11px] font-semibold text-[#6b6485] uppercase tracking-widest">
                Duta Media · Yogyakarta
            </div>

            <div class="space-y-8">
                <h2 class="font-bold text-[24px] text-white leading-snug max-w-xs">
                    Dari HPP ke meja sablon, semua di satu sistem.
                </h2>

                {{-- Steps card — clone Tend workflow list --}}
                <div class="rounded-2xl border border-white/10 overflow-hidden">
                    @php
                        $steps = [
                            ['no'=>'01','title'=>'Hitung HPP & margin',    'sub'=>'Bahan, ukuran, sablon, diskon member'],
                            ['no'=>'02','title'=>'Catat pesanan & DP',     'sub'=>'Min. DP 50%, status produksi live'],
                            ['no'=>'03','title'=>'SPK tanpa nominal harga','sub'=>'Work Order ke meja sablon'],
                            ['no'=>'04','title'=>'Invoice PDF & pelunasan','sub'=>'Kirim via WhatsApp atau email'],
                        ];
                    @endphp
                    @foreach($steps as $i => $s)
                        <div class="flex items-start gap-4 px-5 py-4 bg-white/[0.04] hover:bg-white/[0.07] transition-colors
                                    {{ $i < count($steps)-1 ? 'border-b border-white/5' : '' }}">
                            <span class="font-mono text-[11px] font-bold text-[#a78bfa] mt-0.5 shrink-0">{{ $s['no'] }}</span>
                            <div>
                                <div class="text-[13px] font-semibold text-white">{{ $s['title'] }}</div>
                                <div class="text-[12px] text-[#6b6485] mt-0.5">{{ $s['sub'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-1.5 bg-white/5 border border-white/10 rounded-full px-3 py-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span class="text-[11px] font-medium text-white/60">Multi-cabang</span>
                    </div>
                    <div class="flex items-center gap-1.5 bg-white/5 border border-white/10 rounded-full px-3 py-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#a78bfa]"></span>
                        <span class="text-[11px] font-medium text-white/60">RBAC Owner & Admin</span>
                    </div>
                </div>
            </div>

            <div class="font-mono text-[11px] text-[#3d3860]">
                Sesi dienkripsi · PrintCraft v1
            </div>
        </div>
    </div>

</body>
</html>
