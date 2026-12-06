@extends('layouts.app')

@section('title', 'Preview ' . $nomorWop)
@section('page_title', 'Work order produksi ' . $nomorWop)

@section('content')
<div class="max-w-4xl space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('wop.index') }}" class="h-9 px-3.5 inline-flex items-center rounded-lg bg-white border border-[#E2E8F0] text-[#334155] hover:bg-slate-50 text-xs font-medium transition-colors">
            &larr; Kembali ke daftar WOP
        </a>
        <a href="{{ route('wop.pdf', $pesanan->id_pesanan) }}" class="h-9 px-4 inline-flex items-center rounded-lg bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-xs font-medium transition-colors">
            Unduh WOP PDF
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
            <div>
                <p class="text-xs font-medium text-[#6D28D9]">Work order produksi (internal workshop)</p>
                <h2 class="text-lg font-semibold font-mono text-[#0F172A] mt-1 tabular-nums">{{ $nomorWop }}</h2>
                <p class="text-xs text-[#64748B]">Referensi pesanan: <span class="font-mono font-medium text-[#334155] tabular-nums">{{ $pesanan->nomor_pesanan }}</span> &middot; {{ $pesanan->cabang->nama_cabang }}</p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#6D28D9]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#7C3AED]"></span>{{ $pesanan->status_pesanan }}
                </span>
                <p class="text-xs text-[#64748B] font-mono tabular-nums mt-1.5">Tgl masuk: {{ $pesanan->tanggal_pesan->format('d M Y') }}</p>
                <p class="text-xs font-medium font-mono text-[#DC2626] tabular-nums">Deadline: {{ $pesanan->deadline->format('d M Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[13px]">
            <div class="bg-[#F7F8FA] rounded-lg p-4 border border-[#E2E8F0]">
                <p class="text-xs font-medium text-[#64748B] mb-1.5">Identitas pemesan</p>
                <p class="font-medium text-[#0F172A]">{{ $pesanan->customer->nama }}</p>
                <p class="text-xs text-[#475569] mt-0.5">Cabang pengerjaan: {{ $pesanan->cabang->nama_cabang }}</p>
            </div>
            <div class="bg-[#F7F8FA] rounded-lg p-4 border border-[#E2E8F0]">
                <p class="text-xs font-medium text-[#64748B] mb-1.5">Status bahan kaos (PO)</p>
                @php $po = $pesanan->pengadaanKaos->first(); @endphp
                @if($po)
                    <p class="font-mono font-medium text-[#0F172A] tabular-nums">{{ $po->nomor_po }}</p>
                    <p class="text-xs text-[#475569] mt-0.5">Vendor: {{ $po->pemasok }} ({{ $po->status_pengadaan }})</p>
                @else
                    <p class="text-xs font-medium text-amber-700">Belum ada PO pengadaan kaos tercatat</p>
                @endif
            </div>
        </div>

        <div class="border border-[#E2E8F0] rounded-lg overflow-hidden">
            <table class="w-full text-left text-[13px] border-collapse">
                <thead>
                    <tr class="bg-[#F7F8FA] border-b border-[#E2E8F0] text-xs font-medium text-[#64748B]">
                        <th class="px-4 py-3">Bahan kaos</th>
                        <th class="px-4 py-3">Ukuran</th>
                        <th class="px-4 py-3">Jenis sablon</th>
                        <th class="px-4 py-3 text-center">Titik sablon</th>
                        <th class="px-4 py-3 text-center">Total qty</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="font-medium text-[#0F172A]">
                        <td class="px-4 py-4">{{ $pesanan->bahan->nama_bahan }}</td>
                        <td class="px-4 py-4">{{ $pesanan->ukuran->nama_ukuran }}</td>
                        <td class="px-4 py-4">{{ $pesanan->jenisSablon->nama_sablon }}</td>
                        <td class="px-4 py-4 text-center font-mono tabular-nums">{{ $pesanan->titik_sablon }} titik</td>
                        <td class="px-4 py-4 text-center font-mono font-semibold text-[#6D28D9] tabular-nums">{{ $pesanan->jumlah }} pcs</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="bg-[#F7F8FA] rounded-lg p-4 border border-[#E2E8F0]">
            <p class="text-xs font-medium text-[#64748B] mb-1.5">Catatan desain &amp; file artwork</p>
            <p class="text-[13px] text-[#0F172A]">{{ $pesanan->catatan_desain ?: 'Tidak ada catatan khusus desain.' }}</p>
            @if($pesanan->file_desain)
                <p class="text-xs text-[#6D28D9] font-mono mt-2">File desain: {{ $pesanan->file_desain }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
