@extends('layouts.guest')
@section('title', 'Sablon kaos custom')

@php
    $bahanPertama = $bahans->first();
    $hargaAwal = $bahanPertama?->hargaAktif?->nilai_harga ?? 32000;
    $estQty = 24;
    $estHpp = $hargaAwal * $estQty;
    $estMargin = (int) round($estHpp * 0.3);
    $estTotal = $estHpp + $estMargin;
    $estPcs = (int) round($estTotal / $estQty);
@endphp

@section('content')
<style>
    .hero { display: grid; gap: 48px; padding: 72px 0 64px; align-items: center; grid-template-columns: 1fr; }
    @media (min-width: 900px) { .hero { grid-template-columns: 5fr 4fr; } }
    .hero h1 { font-size: 40px; }
    @media (min-width: 900px) { .hero h1 { font-size: 48px; } }
    .hero p.lead { margin-top: 16px; font-size: 16px; color: var(--ink-soft); max-width: 46ch; }
    .hero-ctas { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
    .hero-meta { display: flex; gap: 24px; margin-top: 36px; font-size: 13px; color: var(--ink-mute); }
    .hero-meta strong { display: block; font-size: 17px; color: var(--ink); font-weight: 600; }

    /* Kartu estimasi — momen visual halaman */
    .spec-card { border-radius: 20px; background: #211d2e; color: #e9e5f7; padding: 28px; box-shadow: 0 24px 48px -24px rgba(33, 29, 46, .45); }
    .spec-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .spec-head .code { font-size: 12px; letter-spacing: .04em; color: #9c93c9; }
    .spec-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid rgba(233, 229, 247, .1); font-size: 14px; }
    .spec-row span:first-child { color: #9c93c9; }
    .spec-total { display: flex; justify-content: space-between; align-items: baseline; margin-top: 20px; }
    .spec-total .amount { font-family: 'JetBrains Mono', monospace; font-size: 28px; font-weight: 600; color: #fff; }
    .spec-total .per-pcs { font-size: 13px; color: #9c93c9; }
    .spec-stamp { margin-top: 20px; display: inline-flex; align-items: center; gap: 8px; font-size: 12px; color: #c4b5fd; }

    section { padding: 64px 0; }
    section + section { border-top: 1px solid var(--line); }
    .section-title { font-size: 28px; margin-bottom: 6px; }
    .section-sub { color: var(--ink-soft); font-size: 15px; margin-bottom: 32px; max-width: 52ch; }

    /* Kalkulator */
    .calc { display: grid; gap: 24px; grid-template-columns: 1fr; }
    @media (min-width: 900px) { .calc { grid-template-columns: 1fr 1fr; } }
    .calc-form { display: grid; gap: 20px; }
    .calc-grid { display: grid; gap: 16px; grid-template-columns: 1fr 1fr; }
    .calc-result { background: var(--paper-raised); border: 1px solid var(--line); border-radius: 16px; padding: 24px; }
    .calc-result .big { font-family: 'JetBrains Mono', monospace; font-size: 32px; font-weight: 600; }
    .calc-result .rows { margin-top: 16px; }
    .calc-result .row { display: flex; justify-content: space-between; font-size: 13.5px; padding: 8px 0; border-bottom: 1px solid var(--line); color: var(--ink-soft); }
    .calc-result .row b { color: var(--ink); font-weight: 600; }

    /* Katalog */
    .catalog { display: grid; gap: 20px; grid-template-columns: 1fr; }
    @media (min-width: 640px) { .catalog { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .catalog { grid-template-columns: repeat(3, 1fr); } }
    .catalog-card { padding: 20px; display: flex; flex-direction: column; gap: 8px; }
    .catalog-card h3 { font-size: 15px; font-weight: 600; }
    .catalog-card .price { font-size: 12.5px; color: var(--ink-mute); margin-top: auto; }
    .swatch { width: 40px; height: 40px; border-radius: 10px; background: var(--violet-soft); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; color: var(--violet-deep); }

    /* Member CTA */
    .member-band { background: #211d2e; color: #e9e5f7; border-radius: 20px; padding: 40px; display: grid; gap: 24px; grid-template-columns: 1fr; align-items: center; }
    @media (min-width: 900px) { .member-band { grid-template-columns: 2fr 1fr; padding: 48px; } }
    .member-band h2 { font-size: 28px; color: #fff; }
    .member-band p { color: #b8b0d6; margin-top: 10px; max-width: 48ch; font-size: 14.5px; }
    .member-band ul { list-style: none; margin-top: 18px; display: grid; gap: 10px; font-size: 14px; }
    .member-band li { display: flex; gap: 10px; align-items: baseline; }
    .member-band li::before { content: ""; width: 6px; height: 6px; border-radius: 99px; background: var(--violet); flex: none; transform: translateY(-2px); }
</style>

<div class="container">
    <div class="hero">
        <div>
            <p class="kicker">Konveksi & sablon custom — Duta Media Yogyakarta</p>
            <h1>Kaos sablonan komunitas Anda, dihitung jujur per lembar</h1>
            <p class="lead">
                Pilih bahan, ukuran, dan teknik sablon — estimasi harga keluar sekarang,
                bukan besok. Pengerjaan di workshop sendiri, deadline jelas, invoice rapi via WhatsApp.
            </p>
            <div class="hero-ctas">
                <a class="btn btn-primary" href="#kalkulator">Hitung estimasi</a>
                <a class="btn btn-quiet" href="{{ route('daftar-member.create') }}">Daftar member, dapat potongan</a>
            </div>
            <div class="hero-meta">
                <div><strong>11 th</strong>beroperasi</div>
                <div><strong>3 cabang</strong>Yogyakarta & Solo</div>
                <div><strong>12 pcs</strong>minimal order</div>
            </div>
        </div>

        <div class="spec-card rise">
            <div class="spec-head">
                <span class="code mono">EST-2026-024</span>
                <span class="badge" style="background:rgba(124,58,237,.25); color:#d6ccf7">Contoh estimasi</span>
            </div>
            <div class="spec-row"><span>Bahan</span><span>{{ $bahanPertama?->nama_bahan ?? 'Cotton Combed 30s' }}</span></div>
            <div class="spec-row"><span>Ukuran</span><span>L (all size)</span></div>
            <div class="spec-row"><span>Sablon</span><span>{{ $sablons->first()?->nama_sablon ?? 'Plastisol' }}</span></div>
            <div class="spec-row"><span>Titik cetak</span><span>1</span></div>
            <div class="spec-row"><span>Jumlah</span><span class="mono">{{ number_format($estQty) }} pcs</span></div>
            <div class="spec-total">
                <div>
                    <div class="amount">Rp {{ number_format($estTotal, 0, ',', '.') }}</div>
                    <div class="per-pcs">≈ Rp {{ number_format($estPcs, 0, ',', '.') }}/pcs · margin 30%</div>
                </div>
            </div>
            <div class="spec-stamp">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                Harga terkunci saat pesanan dibuat
            </div>
        </div>
    </div>
</div>

<section id="kalkulator">
    <div class="container">
        <h2 class="section-title">Kalkulator estimasi mandiri</h2>
        <p class="section-sub">
            Perhitungan yang sama dengan yang dipakai Admin di workshop. Harga member
            diterapkan otomatis setelah pendaftaran disetujui.
        </p>
        <form class="calc" method="POST" action="{{ route('landing.estimasi') }}">
            @csrf
            <div class="calc-form">
                <div class="calc-grid">
                    <div class="field">
                        <label for="id_bahan">Bahan kaos</label>
                        <select id="id_bahan" name="id_bahan" required>
                            @foreach($bahans as $b)
                                <option value="{{ $b->id_bahan }}" {{ (string)($input['id_bahan'] ?? '') === (string)$b->id_bahan ? 'selected' : '' }}>{{ $b->nama_bahan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="id_ukuran">Ukuran</label>
                        <select id="id_ukuran" name="id_ukuran" required>
                            @foreach($ukurans as $u)
                                <option value="{{ $u->id_ukuran }}" {{ (string)($input['id_ukuran'] ?? '') === (string)$u->id_ukuran ? 'selected' : '' }}>{{ $u->nama_ukuran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="id_jenis_sablon">Teknik sablon</label>
                        <select id="id_jenis_sablon" name="id_jenis_sablon" required>
                            @foreach($sablons as $s)
                                <option value="{{ $s->id_jenis_sablon }}" {{ (string)($input['id_jenis_sablon'] ?? '') === (string)$s->id_jenis_sablon ? 'selected' : '' }}>{{ $s->nama_sablon }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="titik_sablon">Titik cetak</label>
                        <select id="titik_sablon" name="titik_sablon">
                            @for($t = 1; $t <= 3; $t++)
                                <option value="{{ $t }}" {{ (int)($input['titik_sablon'] ?? 1) === $t ? 'selected' : '' }}>{{ $t }} titik</option>
                            @endfor
                        </select>
                    </div>
                    <div class="field" style="grid-column: span 2">
                        <label for="jumlah">Jumlah pesanan</label>
                        <input id="jumlah" name="jumlah" type="number" min="12" step="1" value="{{ $input['jumlah'] ?? 24 }}" required>
                        <p class="hint">Minimal 12 pcs — syarat produksi workshop.</p>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark">Hitung estimasi</button>
            </div>

            <div class="calc-result">
                @if($estimasi)
                    <p class="kicker" style="margin-bottom:10px">Hasil estimasi</p>
                    <div class="big">Rp {{ number_format($estimasi['total_estimasi'], 0, ',', '.') }}</div>
                    <div class="rows">
                        <div class="row"><span>Harga per pcs</span><b class="mono">Rp {{ number_format($estimasi['harga_per_pcs'], 0, ',', '.') }}</b></div>
                        <div class="row"><span>HPP kaos</span><b class="mono">Rp {{ number_format($estimasi['total_biaya_kaos'], 0, ',', '.') }}</b></div>
                        <div class="row"><span>Biaya sablon</span><b class="mono">Rp {{ number_format($estimasi['total_biaya_sablon'], 0, ',', '.') }}</b></div>
                        <div class="row"><span>Margin {{ $estimasi['margin_persen'] }}%</span><b class="mono">Rp {{ number_format($estimasi['nominal_margin'], 0, ',', '.') }}</b></div>
                        <div class="row"><span>DP minimal (50%)</span><b class="mono">Rp {{ number_format($estimasi['dp_minimal_50'], 0, ',', '.') }}</b></div>
                    </div>
                    <p style="margin-top:16px; font-size:13px; color:var(--ink-mute)">
                        Angka final dikonfirmasi Admin saat kesepakatan desain. Member mendapat potongan
                        bertingkat hingga {{ $potongan?->persentase_potongan ?? 5 }}%.
                    </p>
                @else
                    <p class="kicker" style="margin-bottom:10px">Estimasi Anda muncul di sini</p>
                    <p style="font-size:14px; color:var(--ink-soft); max-width:36ch">
                        Isi spesifikasi di sebelah kiri, lalu tekan Hitung estimasi.
                        Tidak perlu login, tidak perlu minta penawaran.
                    </p>
                @endif
            </div>
        </form>
    </div>
</section>

<section id="katalog">
    <div class="container">
        <h2 class="section-title">Katalog bahan & sablon</h2>
        <p class="section-sub">Harga beli kaos polos diperbarui mengikuti harga pasar — riwayatnya tersimpan di sistem.</p>
        <div class="catalog">
            @foreach($bahans as $b)
                <div class="card catalog-card">
                    <span class="swatch">{{ \Illuminate\Support\Str::of($b->nama_bahan)->match('/(\d+s)/i') ?: 'CT' }}</span>
                    <h3>{{ $b->nama_bahan }}</h3>
                    <p style="font-size:13px; color:var(--ink-soft)">{{ $b->gramasi ?? '—' }}</p>
                    <p class="price mono">Rp {{ number_format($b->hargaAktif?->nilai_harga ?? 0, 0, ',', '.') }}/lembar polos</p>
                </div>
            @endforeach
            @foreach($sablons as $s)
                <div class="card catalog-card">
                    <span class="swatch">SL</span>
                    <h3>{{ $s->nama_sablon }}</h3>
                    <p style="font-size:13px; color:var(--ink-soft)">Area {{ $s->area_cetak ?? 'standar' }}</p>
                    <p class="price mono">Rp {{ number_format($s->tarif, 0, ',', '.') }}/pcs per titik</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="member">
    <div class="container">
        <div class="member-band rise">
            <div>
                <h2>Member Duta Media</h2>
                <p>
                    Komunitas dan instansi yang sering memesan mendapat potongan harga otomatis
                    setiap kali estimasi dihitung — tanpa perlu negosiasi ulang.
                </p>
                <ul>
                    @if($potongan)
                        <li>Potongan {{ $potongan->persentase_potongan }}% untuk pesanan ≥ Rp {{ number_format($potongan->batas_min_nilai_pesanan, 0, ',', '.') }}</li>
                    @endif
                    <li>Penawaran & invoice PDF dikirim via WhatsApp</li>
                    <li>Prioritas antrean produksi saat musram komunitas</li>
                </ul>
            </div>
            <div>
                <a class="btn btn-primary" style="width:100%" href="{{ route('daftar-member.create') }}">Daftar member online</a>
                <p style="font-size:12.5px; color:#b8b0d6; margin-top:10px">Gratis. Data diverifikasi Admin cabang.</p>
            </div>
        </div>
    </div>
</section>
@endsection
