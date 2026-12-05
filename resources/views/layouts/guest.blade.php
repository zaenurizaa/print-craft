<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PrintCraft') — PrintCraft Duta Media</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1c1917;
            --ink-soft: #57534e;
            --ink-mute: #a8a29e;
            --paper: #faf9f7;
            --paper-raised: #ffffff;
            --line: rgba(28, 25, 23, 0.08);
            --violet: #7c3aed;
            --violet-deep: #6d28d9;
            --violet-soft: #ede9fe;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            font-size: 15px; line-height: 1.55;
            color: var(--ink); background: var(--paper);
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4 { font-family: 'Manrope', 'Inter', sans-serif; font-weight: 700; line-height: 1.15; letter-spacing: -0.02em; }
        .mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1120px; margin: 0 auto; padding: 0 24px; }

        /* Chrome nav */
        .nav { position: sticky; top: 0; z-index: 30; background: rgba(250, 249, 247, 0.92); backdrop-filter: blur(8px); border-bottom: 1px solid var(--line); }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-mark { width: 32px; height: 32px; border-radius: 9px; background: var(--violet); display: flex; align-items: center; justify-content: center; }
        .brand-name { font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 16px; }
        .brand-sub { font-size: 11px; color: var(--ink-mute); }
        .nav-links { display: none; gap: 28px; font-size: 14px; color: var(--ink-soft); }
        .nav-links a:hover { color: var(--ink); }
        @media (min-width: 768px) { .nav-links { display: flex; } }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 44px; padding: 0 20px; border-radius: 10px; font-size: 14px; font-weight: 600; border: 1px solid transparent; cursor: pointer; transition: background-color .15s ease, color .15s ease, border-color .15s ease; }
        .btn-primary { background: var(--violet); color: #fff; }
        .btn-primary:hover { background: var(--violet-deep); }
        .btn-quiet { background: transparent; color: var(--ink-soft); border-color: var(--line); }
        .btn-quiet:hover { color: var(--ink); border-color: rgba(28,25,23,.25); }
        .btn-dark { background: var(--ink); color: #fff; }
        .btn-dark:hover { background: #38322e; }

        /* Cards & forms */
        .card { background: var(--paper-raised); border: 1px solid var(--line); border-radius: 16px; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
        .field input, .field select, .field textarea {
            width: 100%; height: 44px; padding: 0 12px; font-size: 14px; font-family: inherit;
            color: var(--ink); background: var(--paper-raised);
            border: 1px solid var(--line); border-radius: 10px; transition: border-color .15s ease;
        }
        .field textarea { height: auto; padding: 10px 12px; resize: vertical; }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--violet); box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12); }
        .field .hint { font-size: 12px; color: var(--ink-mute); margin-top: 5px; }
        .field .error { font-size: 12px; color: #dc2626; margin-top: 5px; }
        .field.invalid input, .field.invalid select { border-color: #fca5a5; }

        .badge { display: inline-flex; align-items: center; gap: 6px; height: 24px; padding: 0 10px; border-radius: 6px; background: var(--violet-soft); color: var(--violet-deep); font-size: 12px; font-weight: 600; }
        .kicker { font-size: 12px; font-weight: 600; color: var(--violet-deep); margin-bottom: 12px; }

        /* Footer */
        .footer { border-top: 1px solid var(--line); margin-top: 96px; padding: 40px 0 48px; font-size: 13px; color: var(--ink-mute); }
        .footer-grid { display: grid; gap: 32px; grid-template-columns: 1fr; }
        @media (min-width: 768px) { .footer-grid { grid-template-columns: 2fr 1fr 1fr; } }

        /* Toast */
        .toast { position: fixed; top: 16px; right: 16px; z-index: 50; display: flex; align-items: center; gap: 10px; max-width: 380px;
            background: #0f172a; color: #fff; font-size: 13px; padding: 12px 16px; border-radius: 12px;
            animation: rise .2s ease-out both; }
        @keyframes rise { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        .rise { animation: rise .25s ease-out both; }
    </style>
</head>
<body>
    @if(session('success') || session('error'))
        <div class="toast">
            <span style="width:6px;height:6px;border-radius:99px;background:{{ session('success') ? '#34d399' : '#fb7185' }}"></span>
            <span>{{ session('success') ?? session('error') }}</span>
        </div>
    @endif

    <nav class="nav">
        <div class="container nav-inner">
            <a href="{{ route('landing') }}" class="brand">
                <span class="brand-mark">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
                    </svg>
                </span>
                <span>
                    <span class="brand-name">PrintCraft</span><br>
                    <span class="brand-sub">Duta Media Yogyakarta</span>
                </span>
            </a>
            <div class="nav-links">
                <a href="#kalkulator">Kalkulator harga</a>
                <a href="#katalog">Katalog</a>
                <a href="#member">Member</a>
                <a href="{{ route('login') }}">Masuk</a>
            </div>
            <a class="btn btn-primary" href="{{ route('daftar-member.create') }}">Daftar member</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <div class="brand-name" style="color: var(--ink)">PrintCraft</div>
                <p style="margin-top:8px; max-width: 34ch;">
                    Vendor konveksi & sablon Duta Media. Jl. Kanggotan, Pleret, Jejeran, Bantul, DI Yogyakarta.
                </p>
            </div>
            <div>
                <div style="font-weight:600; color:var(--ink-soft); margin-bottom:8px">Kontak</div>
                <p>WhatsApp 0831-0427-8639</p>
                <p>Senin–Sabtu, 08.00–17.00 WIB</p>
            </div>
            <div>
                <div style="font-weight:600; color:var(--ink-soft); margin-bottom:8px">Sistem</div>
                <p><a href="{{ route('login') }}">Login internal</a></p>
                <p><a href="{{ route('daftar-member.create') }}">Daftar member</a></p>
            </div>
        </div>
    </footer>
</body>
</html>
