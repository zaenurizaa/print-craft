<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi — PrintCraft</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif']}}}}</script>
</head>
<body class="min-h-screen bg-[#f5f3ff] font-sans text-gray-900 antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white rounded-3xl border border-black/[0.06] shadow-xl px-8 py-10">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-9 h-9 rounded-xl bg-[#7c3aed] flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/30">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>
                </svg>
            </div>
            <div>
                <div class="font-bold text-[15px] text-gray-900 leading-tight">PrintCraft</div>
                <div class="text-[11px] text-gray-400 leading-none mt-0.5">Duta Media</div>
            </div>
        </div>

        <h1 class="font-bold text-[22px] text-gray-900 tracking-tight">Buat kata sandi baru</h1>
        <p class="mt-2 text-[13px] text-gray-500">Minimal 8 karakter, kombinasi huruf dan angka.</p>

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Email akun</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required readonly
                       class="w-full h-11 px-4 rounded-2xl bg-gray-100 border border-gray-200 text-[14px] text-gray-500 cursor-not-allowed">
            </div>
            <div>
                <label for="password" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Kata sandi baru</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full h-11 px-4 rounded-2xl bg-gray-50 border {{ $errors->has('password') ? 'border-rose-400' : 'border-gray-200' }}
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
                @error('password')<p class="mt-1.5 text-[12px] text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-[13px] font-semibold text-gray-700 mb-1.5">Konfirmasi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full h-11 px-4 rounded-2xl bg-gray-50 border border-gray-200
                              text-[14px] text-gray-900 placeholder-gray-400
                              focus:outline-none focus:bg-white focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
            </div>
            <button type="submit"
                    class="w-full h-11 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[14px] font-semibold
                           shadow-lg shadow-violet-500/25 transition-all">
                Simpan kata sandi baru
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-[13px] font-medium text-gray-500 hover:text-gray-900 transition-colors">
                ← Kembali ke halaman masuk
            </a>
        </div>
    </div>
</body>
</html>
