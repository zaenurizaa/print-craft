<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased flex items-center justify-center p-6"
      style="background:var(--color-canvas); color:var(--color-text-primary)">

    @if(session('success') || session('error'))
        <div id="login-toast"
             class="fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl px-4 py-3 text-[13px] font-medium text-white shadow-lg animate-slide-up"
             style="background:var(--color-surface-inverse); border:1px solid rgba(167, 139, 250, 0.35)">
            <span class="w-2 h-2 rounded-full shrink-0" style="background:{{ session('success') ? '#34d399' : '#fb7185' }}"></span>
            <span>{{ session('success') ?? session('error') }}</span>
            <button type="button" onclick="this.closest('#login-toast').remove()" class="ml-1 text-white/60 hover:text-white text-base leading-none cursor-pointer">&times;</button>
        </div>
        <script>setTimeout(() => document.getElementById('login-toast')?.remove(), 4500)</script>
    @endif

    <div class="w-full max-w-sm rounded-2xl border p-7 animate-slide-up"
         style="background:var(--color-surface-base); border-color:var(--color-border-strong)">

        {{-- Brand (Centered) --}}
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-3"
                 style="background:var(--color-surface-brand)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect width="12" height="8" x="6" y="14"/>
                </svg>
            </div>
            <div class="font-display font-bold text-[18px] leading-tight" style="color:var(--color-text-primary)">PrintCraft</div>
            <div class="text-[12px] mt-0.5" style="color:var(--color-text-secondary)">Duta Media Sablon &amp; Konveksi</div>
        </div>

        <div class="text-center mb-6">
            <h1 class="font-display font-bold text-[20px] leading-tight" style="color:var(--color-text-primary)">Masuk ke portal</h1>
            <p class="mt-1 text-[13px]" style="color:var(--color-text-secondary)">
                Kelola pesanan, produksi sablon, dan keuangan workshop.
            </p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="identity" class="block text-[12px] font-semibold mb-1.5" style="color:var(--color-text-primary)">
                    Email atau username
                </label>
                <input id="identity" name="identity" type="text"
                       value="{{ old('identity') }}"
                       required autofocus autocomplete="username"
                       class="w-full h-10 px-3.5 rounded-lg border text-[13px] focus:outline-none transition-colors"
                       style="background:var(--color-surface-subtle); border-color:{{ $errors->has('identity') ? 'var(--color-status-danger)' : 'var(--color-border-strong)' }}; color:var(--color-text-primary)"
                       placeholder="owner@dutamedia.com">
                @error('identity')
                    <p class="mt-1 text-[12px]" style="color:var(--color-status-danger)">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="text-[12px] font-semibold" style="color:var(--color-text-primary)">Kata sandi</label>
                    <a href="{{ route('password.request') }}"
                       class="text-[12px] font-medium hover:underline" style="color:var(--color-text-brand)">
                        Lupa kata sandi?
                    </a>
                </div>
                <div class="relative">
                    <input id="password" name="password" type="password"
                           required autocomplete="current-password"
                           class="w-full h-10 pl-3.5 pr-10 rounded-lg border text-[13px] focus:outline-none transition-colors"
                           style="background:var(--color-surface-subtle); border-color:{{ $errors->has('password') ? 'var(--color-status-danger)' : 'var(--color-border-strong)' }}; color:var(--color-text-primary)"
                           placeholder="Minimal 8 karakter">
                    <button type="button" onclick="togglePasswordVisibility()"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 px-3 flex items-center justify-center cursor-pointer"
                            style="color:var(--color-text-muted)">
                        <svg id="eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eye-closed" class="hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                            <line x1="2" x2="22" y1="2" y2="22"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-[12px]" style="color:var(--color-status-danger)">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember"
                       class="w-4 h-4 rounded border-purple-300 text-purple-600 focus:ring-purple-600">
                <label for="remember" class="text-[12px] cursor-pointer select-none" style="color:var(--color-text-secondary)">
                    Ingat perangkat ini
                </label>
            </div>

            <button type="submit"
                    class="w-full h-10 rounded-full text-white text-[13px] font-semibold cursor-pointer transition-colors"
                    style="background:var(--color-surface-brand)"
                    onmouseover="this.style.background='var(--color-surface-brand-hover)'"
                    onmouseout="this.style.background='var(--color-surface-brand)'">
                Masuk
            </button>
        </form>

    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const openIcon = document.getElementById('eye-open');
            const closedIcon = document.getElementById('eye-closed');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            openIcon.classList.toggle('hidden', isHidden);
            closedIcon.classList.toggle('hidden', !isHidden);
        }
    </script>
</body>
</html>
