<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — PrintCraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen font-sans antialiased flex items-center justify-center p-6" style="background:var(--color-canvas); color:var(--color-text-primary)">

    <div class="w-full max-w-sm">

        <div class="flex items-center gap-3 mb-10">
            <div class="w-9 h-9 rounded-xl bg-[#7c3aed] flex items-center justify-center shrink-0">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>
                </svg>
            </div>
            <div>
                <div class="font-display font-bold text-[15px] text-gray-900 leading-tight">PrintCraft</div>
                <div class="text-[11px] text-gray-400 leading-none mt-0.5">Duta Media Sablon &amp; Konveksi</div>
            </div>
        </div>

        <h1 class="font-display font-bold text-[24px] text-gray-900 leading-tight">Lupa kata sandi</h1>
        <p class="mt-2 mb-8 text-[14px] text-gray-500">
            Isi username atau email. Tautan reset berlaku 60 menit dan hanya bisa dipakai satu kali.
        </p>

        @if(session('status'))
            <div class="mb-6 flex items-center gap-3 rounded-xl px-4 py-3 text-[13px] font-medium text-white shadow-sm"
                 style="background:var(--color-surface-inverse); border:1px solid rgba(167, 139, 250, 0.35)">
                <span class="w-2 h-2 rounded-full shrink-0" style="background:#34d399"></span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Username atau email</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                       class="w-full h-11 px-4 rounded-xl bg-white border {{ $errors->has('username') ? 'border-rose-400' : 'border-gray-200' }}
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-colors">
                @error('username')<p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit"
                    class="w-full h-11 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                           text-white text-[14px] font-semibold shadow-md shadow-violet-500/20 transition-colors">
                Kirim tautan reset
            </button>
        </form>

        <p class="mt-8 text-center text-[12px] text-gray-400">
            <a href="{{ route('login') }}" class="hover:text-gray-700 transition-colors">← Kembali masuk</a>
        </p>
    </div>

</body>
</html>
