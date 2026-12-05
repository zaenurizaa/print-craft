@extends('layouts.guest')
@section('title', 'Daftar Member')

@section('content')
<style>
    .signup-wrap { max-width: 540px; margin: 72px auto; padding: 0 24px 96px; }
    .signup-wrap h1 { font-size: 32px; margin-bottom: 10px; }
    .signup-wrap .lead { font-size: 15px; color: var(--ink-soft); margin-bottom: 36px; max-width: 48ch; }
    .signup-form { display: grid; gap: 20px; }
    .form-row { display: grid; gap: 16px; grid-template-columns: 1fr 1fr; }
    @media (max-width: 540px) { .form-row { grid-template-columns: 1fr; } }
    .perk { background: var(--violet-soft); border: 1px solid #ddd6fe; border-radius: 12px; padding: 16px 20px; font-size: 14px; color: var(--violet-deep); display: flex; gap: 10px; align-items: center; }
    .perk svg { flex: none; }
</style>

<div class="signup-wrap">
    <a href="{{ route('landing') }}" style="font-size:13px; color:var(--ink-mute); display:inline-flex; align-items:center; gap:6px; margin-bottom:28px">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        Kembali ke beranda
    </a>

    <h1>Daftar member Duta Media</h1>
    <p class="lead">Gratis. Data Anda diverifikasi Admin cabang sebelum potongan aktif.</p>

    @if($potongan)
        <div class="perk" style="margin-bottom: 28px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            Potongan <strong>{{ $potongan->persentase_potongan }}%</strong> untuk pesanan
            ≥ Rp {{ number_format($potongan->batas_min_nilai_pesanan, 0, ',', '.') }} — diterapkan otomatis saat estimasi dihitung.
        </div>
    @endif

    <form class="signup-form" method="POST" action="{{ route('daftar-member.store') }}">
        @csrf
        <div class="form-row">
            <div class="field {{ $errors->has('nama') ? 'invalid' : '' }}">
                <label for="nama">Nama lengkap</label>
                <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autocomplete="name" placeholder="Nama komunitas atau instansi">
                @error('nama')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field {{ $errors->has('no_whatsapp') ? 'invalid' : '' }}">
                <label for="no_whatsapp">Nomor WhatsApp</label>
                <input id="no_whatsapp" name="no_whatsapp" type="text" value="{{ old('no_whatsapp') }}" required autocomplete="tel" placeholder="08xx atau 628xx">
                @error('no_whatsapp')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
            <label for="email">Email <span style="font-weight:400; color:var(--ink-mute)">(opsional — untuk terima invoice PDF)</span></label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="email@contoh.com">
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field {{ $errors->has('alamat') ? 'invalid' : '' }}">
            <label for="alamat">Alamat pengiriman</label>
            <textarea id="alamat" name="alamat" rows="3" placeholder="Jl., kelurahan, kecamatan, kota">{{ old('alamat') }}</textarea>
            @error('alamat')<p class="error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary" style="justify-content:center; height:48px; font-size:15px">Daftar sekarang</button>
        <p style="font-size:12px; color:var(--ink-mute); text-align:center">
            Dengan mendaftar Anda menyetujui penggunaan data pribadi untuk keperluan operasional workshop.
        </p>
    </form>
</div>
@endsection
