<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#faf9f7] font-sans text-gray-900 antialiased flex items-center justify-center p-6">

    @if(session('success') || session('error'))
        <div class="fixed top-4 right-4 z-50 flex items-center gap-3 rounded-2xl bg-gray-900 px-4 py-3
                    text-[13px] font-medium text-white shadow-lg animate-slide-up">
            <span class="w-1.5 h-1.5 rounded-full {{ session('success') ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
            <span>{{ session('success') ?? session('error') }}</span>
        </div>
    @endif

    <div class="w-full max-w-sm animate-slide-up">

        {{-- Brand --}}
        <div class="flex items-center gap-3 mb-10">
            <div class="w-9 h-9 rounded-xl bg-[#7c3aed] flex items-center justify-center shrink-0">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect width="12" height="8" x="6" y="14"/>
                </svg>
            </div>
            <div>
                <div class="font-display font-bold text-[15px] text-gray-900 leading-tight">PrintCraft</div>
                <div class="text-[11px] text-gray-400 leading-none mt-0.5">Duta Media Sablon &amp; Konveksi</div>
            </div>
        </div>

        <h1 class="font-display font-bold text-[24px] text-gray-900 leading-tight">Masuk ke portal</h1>
        <p class="mt-2 mb-8 text-[14px] text-gray-500">
            Kelola pesanan, produksi, dan keuangan workshop.
        </p>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="identity" class="block text-[13px] font-semibold text-gray-700 mb-1.5">
                    Email atau username
                </label>
                <input id="identity" name="identity" type="text"
                       value="{{ old('identity') }}"
                       required autofocus autocomplete="username"
                       class="w-full h-11 px-4 rounded-xl bg-white border
                              {{ $errors->has('identity') ? 'border-rose-400' : 'border-gray-200' }}
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15
                              transition-colors"
                       placeholder="owner@dutamedia.com">
                @error('identity')
                    <p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="text-[13px] font-semibold text-gray-700">Kata sandi</label>
                    <a href="{{ route('password.request') }}"
                       class="text-[12px] font-medium text-gray-500 hover:text-gray-900">
                        Lupa kata sandi?
                    </a>
                </div>
                <input id="password" name="password" type="password"
                       required autocomplete="current-password"
                       class="w-full h-11 px-4 rounded-xl bg-white border
                              {{ $errors->has('password') ? 'border-rose-400' : 'border-gray-200' }}
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15
                              transition-colors"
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

            <button type="submit"
                    class="w-full h-11 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                           text-white text-[14px] font-semibold
                           shadow-md shadow-violet-500/20 transition-colors">
                Masuk
            </button>
        </form>

        <p class="mt-8 text-center text-[12px] text-gray-400">
            <a href="{{ route('landing') }}" class="hover:text-gray-700 transition-colors">← Beranda publik</a>
        </p>

    </div>

</body>
</html>
