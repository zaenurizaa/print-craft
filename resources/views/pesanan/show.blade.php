@extends('layouts.app')
@section('title', 'Pesanan ' . $pesanan->nomor_pesanan)

@section('content')

{{-- Header --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6 animate-fade-in">
    <div>
        <p class="text-[12px] font-semibold text-gray-400 uppercase tracking-wide mb-1">Detail pesanan</p>
        <h1 class="font-bold text-[28px] text-gray-900 leading-none tracking-tight font-mono tabular-nums">
            {{ $pesanan->nomor_pesanan }}
        </h1>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pesanan.index') }}"
           class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full bg-white border border-gray-200 shadow-sm
                  text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-all">
            ← Kembali
        </a>
        <a href="{{ route('invoice.preview', $pesanan->id_pesanan) }}"
           class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full bg-white border border-gray-200 shadow-sm
                  text-[13px] font-semibold text-gray-700 hover:bg-gray-50 transition-all">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
            Invoice
        </a>
        <a href="{{ route('wop.preview', $pesanan->id_pesanan) }}"
           class="inline-flex items-center gap-1.5 h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9]
                  text-white text-[13px] font-semibold shadow-md shadow-violet-500/25 transition-all">
            SPK / WOP
        </a>
    </div>
</div>

{{-- Summary card --}}
<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm px-6 py-5 mb-4 animate-slide-up">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-1">
                @php
                    $avColors = ['#7c3aed','#2563eb','#059669','#d97706','#dc2626'];
                    $avBg = $avColors[$pesanan->id_customer % count($avColors)];
                    $words = explode(' ', $pesanan->customer->nama);
                    $av = strtoupper(substr($words[0],0,1).(isset($words[1])?substr($words[1],0,1):''));
                @endphp
                <div class="w-8 h-8 rounded-full text-white text-[12px] font-bold flex items-center justify-center select-none"
                     style="background:{{ $avBg }}">{{ $av }}</div>
                <span class="font-bold text-[16px] text-gray-900">{{ $pesanan->customer->nama }}</span>
                @if($pesanan->customer->kategori === 'Member')
                    <span class="inline-flex items-center h-5 px-2 rounded-full bg-violet-50 text-[#7c3aed] text-[10px] font-bold">Member</span>
                @endif
            </div>
            <div class="text-[13px] text-gray-500 ml-10">
                {{ $pesanan->jumlah }} pcs {{ $pesanan->bahan->nama_bahan }}
                · {{ $pesanan->jenisSablon->nama_sablon }}
                · <span class="font-semibold text-gray-700">{{ $pesanan->cabang->nama_cabang }}</span>
                · Deadline <span class="font-mono font-bold text-gray-900 tabular-nums">{{ $pesanan->deadline->format('d-m-Y') }}</span>
            </div>
        </div>
        @if($pesanan->status_pembayaran === 'Lunas')
            <span class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full bg-emerald-50 text-emerald-700 text-[12px] font-semibold shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Lunas
            </span>
        @else
            <span class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full bg-amber-50 text-amber-700 text-[12px] font-semibold shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>{{ $pesanan->status_pembayaran }}
            </span>
        @endif
    </div>
</div>

{{-- Milestone produksi --}}
@php
    $stages = ['Menunggu Bahan','Produksi Sablon','Selesai Sablon','Siap Diambil','Selesai'];
    $currentIdx = array_search($pesanan->status_pesanan, $stages, true);
@endphp
<div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm px-6 py-5 mb-4 animate-slide-up stagger-1">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h2 class="font-bold text-[14px] text-gray-900">Tahapan produksi</h2>
        <form action="{{ route('pesanan.status', $pesanan->id_pesanan) }}" method="POST" class="flex items-center gap-2">
            @csrf @method('PATCH')
            <select name="status_pesanan"
                    class="h-9 pl-3 pr-7 rounded-full bg-gray-50 border border-gray-200 text-[13px] font-medium text-gray-700
                           focus:outline-none focus:border-[#7c3aed] focus:ring-2 focus:ring-violet-500/15 transition-all">
                @foreach($stages as $st)
                    <option value="{{ $st }}" {{ $pesanan->status_pesanan === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="h-9 px-5 rounded-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-[13px] font-semibold
                           shadow-sm shadow-violet-500/25 transition-all">
                Perbarui
            </button>
        </form>
    </div>
    <div class="grid grid-cols-5 gap-2">
        @foreach($stages as $idx => $st)
            @php
                $done   = $pesanan->status_pesanan === 'Selesai' || $idx < $currentIdx;
                $active = !$done && $idx === $currentIdx;
            @endphp
            <div class="rounded-xl border p-3
                {{ $done   ? 'border-emerald-100 bg-emerald-50'
                          : ($active ? 'border-[#7c3aed] bg-violet-50'
                                     : 'border-gray-100 bg-gray-50') }}">
                <span class="inline-flex w-5 h-5 rounded-full text-[11px] font-bold items-center justify-center mb-2
                    {{ $done   ? 'bg-emerald-500 text-white'
                              : ($active ? 'bg-[#7c3aed] text-white'
                                         : 'bg-gray-200 text-gray-500') }}">
                    {{ $idx + 1 }}
                </span>
                <div class="text-[11px] font-semibold leading-tight
                    {{ $done   ? 'text-emerald-700'
                              : ($active ? 'text-[#7c3aed]'
                                         : 'text-gray-400') }}">
                    {{ $st }}
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- Detail & Pembayaran --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 animate-slide-up stagger-2">

    {{-- Spesifikasi --}}
    <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm px-6 py-5">
        <h3 class="font-bold text-[14px] text-gray-900 mb-4">Spesifikasi sablon</h3>
        <dl class="space-y-3">
            @foreach([
                'Bahan kain'    => $pesanan->bahan->nama_bahan.' ('.$pesanan->bahan->gramasi.')',
                'Ukuran acuan'  => $pesanan->ukuran->nama_ukuran,
                'Teknik sablon' => $pesanan->jenisSablon->nama_sablon.' ('.$pesanan->titik_sablon.' titik)',
            ] as $label => $val)
                <div class="flex items-center justify-between gap-4 text-[13px]">
                    <dt class="text-gray-500 shrink-0">{{ $label }}</dt>
                    <dd class="font-semibold text-gray-900 text-right">{{ $val }}</dd>
                </div>
            @endforeach
            <div class="flex items-center justify-between gap-4 text-[13px]">
                <dt class="text-gray-500">Kuantitas</dt>
                <dd class="font-mono font-bold text-gray-900 tabular-nums">{{ $pesanan->jumlah }} pcs</dd>
            </div>
            <div class="pt-3 border-t border-gray-100">
                <dt class="text-[12px] font-semibold text-gray-500 mb-2">Catatan desain</dt>
                <dd class="text-[13px] text-gray-700 bg-gray-50 rounded-xl px-4 py-3 leading-relaxed">
                    {{ $pesanan->catatan_desain ?? 'Tidak ada catatan.' }}
                </dd>
            </div>
            @if($pesanan->file_desain)
                <div>
                    <a href="{{ asset('storage/'.$pesanan->file_desain) }}" target="_blank"
                       class="text-[13px] font-semibold text-[#7c3aed] hover:underline">
                        Lihat lampiran desain →
                    </a>
                </div>
            @endif
        </dl>
    </div>

    {{-- Pembayaran --}}
    <div class="bg-white rounded-2xl border border-black/[0.06] shadow-sm px-6 py-5">
        <h3 class="font-bold text-[14px] text-gray-900 mb-4">Pembayaran</h3>

        <div class="space-y-2 pb-4 border-b border-gray-100 mb-4">
            <div class="flex justify-between text-[13px]">
                <span class="text-gray-500">Total tagihan</span>
                <span class="font-mono font-bold text-gray-900 tabular-nums">Rp {{ number_format($pesanan->total_harga,0,',','.') }}</span>
            </div>
            <div class="flex justify-between text-[13px]">
                <span class="text-gray-500">Sisa piutang</span>
                <span class="font-mono font-bold tabular-nums {{ $pesanan->sisa_piutang > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                    Rp {{ number_format($pesanan->sisa_piutang,0,',','.') }}
                </span>
            </div>
        </div>

        <div class="space-y-2 mb-5">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wide mb-2">Riwayat pembayaran</p>
            @foreach($pesanan->pembayaran as $pb)
                <div class="flex items-center justify-between bg-gray-50 rounded-xl px-4 py-2.5 text-[13px]">
                    <div>
                        <span class="font-semibold text-gray-900">{{ $pb->jenis_pembayaran }}</span>
                        <span class="text-gray-500"> · {{ $pb->metode_pembayaran }}</span>
                        <div class="font-mono text-[11px] text-gray-400 tabular-nums">{{ $pb->tanggal_bayar->format('d-m-Y') }}</div>
                    </div>
                    <span class="font-mono font-bold text-emerald-600 tabular-nums">
                        Rp {{ number_format($pb->nominal,0,',','.') }}
                    </span>
                </div>
            @endforeach
        </div>

        @if($pesanan->sisa_piutang > 0)
            <form action="{{ route('pesanan.pembayaran', $pesanan->id_pesanan) }}" method="POST"
                  class="space-y-3 pt-4 border-t border-gray-100">
                @csrf
                <p class="text-[13px] font-bold text-gray-900">Catat pelunasan</p>
                <div class="grid grid-cols-2 gap-2">
                    <input name="nominal" type="number" min="1" max="{{ $pesanan->sisa_piutang }}"
                           value="{{ $pesanan->sisa_piutang }}" required
                           class="h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] font-mono font-bold
                                  text-gray-900 tabular-nums focus:outline-none focus:border-[#7c3aed]
                                  focus:ring-2 focus:ring-violet-500/15 transition-all">
                    <select name="metode_pembayaran"
                            class="h-10 px-3 rounded-xl bg-gray-50 border border-gray-200 text-[13px] text-gray-700
                                   focus:outline-none focus:border-[#7c3aed] transition-all">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                @error('nominal')<p class="text-[12px] text-rose-600">{{ $message }}</p>@enderror
                <button type="submit"
                        class="w-full h-10 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-[13px]
                               font-semibold shadow-sm transition-all">
                    Konfirmasi pembayaran
                </button>
            </form>
        @endif
    </div>

</div>
@endsection
