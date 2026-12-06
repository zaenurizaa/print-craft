<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Kata Sandi Baru — PrintCraft</title>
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

        <h1 class="font-display font-bold text-[24px] text-gray-900 leading-tight">Buat kata sandi baru</h1>
        <p class="mt-2 mb-8 text-[14px] text-gray-500">Minimal 8 karakter, kombinasi huruf dan angka.</p>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email akun</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required readonly
                       class="w-full h-11 px-4 rounded-xl bg-gray-100 border border-gray-200 text-[14px] text-gray-500 cursor-not-allowed">
            </div>

            <div>
                <label for="password" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Kata sandi baru</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full h-11 px-4 rounded-xl bg-white border {{ $errors->has('password') ? 'border-rose-400' : 'border-gray-200' }}
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-colors">
                @error('password')<p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Konfirmasi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full h-11 px-4 rounded-xl bg-white border border-gray-200
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-colors">
            </div>

            <button type="submit"
                    class="w-full h-11 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                           text-white text-[14px] font-semibold shadow-md shadow-violet-500/20 transition-colors">
                Simpan kata sandi baru
            </button>
        </form>

        <p class="mt-8 text-center text-[12px] text-gray-400">
            <a href="{{ route('login') }}" class="hover:text-gray-700 transition-colors">← Kembali masuk</a>
        </p>
    </div>

</body>
</html>
