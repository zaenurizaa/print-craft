@extends('layouts.guest')
@section('title', 'Pendaftaran Berhasil')

@section('content')
<style>
    .sukses-wrap { max-width: 480px; margin: 96px auto; padding: 0 24px 96px; text-align: center; }
    .sukses-icon { width: 64px; height: 64px; border-radius: 20px; background: var(--violet-soft); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
    .sukses-wrap h1 { font-size: 28px; margin-bottom: 10px; }
    .sukses-wrap p { color: var(--ink-soft); font-size: 15px; max-width: 42ch; margin: 0 auto; }
    .info-box { background: var(--paper-raised); border: 1px solid var(--line); border-radius: 14px; padding: 20px 24px; margin: 28px 0; text-align: left; display: grid; gap: 10px; }
    .info-row { display: flex; justify-content: space-between; font-size: 14px; }
    .info-row span:first-child { color: var(--ink-mute); }
    .info-row strong { font-weight: 600; }
</style>

<div class="sukses-wrap">
    <div class="sukses-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6 9 17l-5-5"/>
        </svg>
    </div>
    <h1>Pendaftaran diterima</h1>
    <p>Data Anda sudah masuk ke sistem. Admin cabang akan memverifikasi dan mengaktifkan status member.</p>

    <div class="info-box">
        <div class="info-row"><span>Nama</span><strong>{{ $member->nama }}</strong></div>
        <div class="info-row"><span>WhatsApp</span><strong>{{ $member->no_whatsapp }}</strong></div>
        @if($member->email)
            <div class="info-row"><span>Email</span><strong>{{ $member->email }}</strong></div>
        @endif
        <div class="info-row">
            <span>Status</span>
            <strong style="color:#7c3aed">Member (menunggu verifikasi)</strong>
        </div>
        @if($potongan)
            <div class="info-row">
                <span>Potongan aktif</span>
                <strong>{{ $potongan->persentase_potongan }}% untuk pesanan ≥ Rp {{ number_format($potongan->batas_min_nilai_pesanan, 0, ',', '.') }}</strong>
            </div>
        @endif
    </div>

    <p style="font-size:14px">
        Konfirmasi akan dikirim ke WhatsApp Anda setelah diverifikasi.
        Simpan nomor WhatsApp workshop: <strong>0831-0427-8639</strong>.
    </p>
    <div style="margin-top: 28px; display:flex; gap:12px; justify-content:center; flex-wrap:wrap">
        <a href="{{ route('landing') }}" class="btn btn-quiet">Kembali ke beranda</a>
        <a href="{{ route('landing') }}#kalkulator" class="btn btn-primary">Hitung estimasi harga</a>
    </div>
</div>
@endsection
