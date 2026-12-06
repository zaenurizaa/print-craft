@extends('layouts.app')

@section('title', 'Preview Invoice ' . $invoice->nomor_invoice)
@section('page_title', 'Preview invoice ' . $invoice->nomor_invoice)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Dokumen Invoice --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-[#E2E8F0] p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 pb-6 border-b border-[#E2E8F0]">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/duta-media-logo.png') }}" alt="Duta Media" width="40" height="40" class="w-10 h-10 rounded-lg object-contain">
                <div>
                    <h2 class="text-base font-semibold text-[#0F172A]">Duta Media Sablon &amp; Konveksi</h2>
                    <p class="text-xs text-[#64748B]">{{ $pesanan->cabang->nama_cabang }} &middot; {{ $pesanan->cabang->alamat }}</p>
                    <p class="text-xs text-[#64748B] font-mono tabular-nums">Telp: {{ $pesanan->cabang->no_telp }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center gap-1.5 text-xs font-medium
                    {{ $pesanan->status_pembayaran === 'Lunas' ? 'text-emerald-700' : 'text-amber-700' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $pesanan->status_pembayaran === 'Lunas' ? 'bg-emerald-600' : 'bg-amber-600' }}"></span>
                    {{ $pesanan->status_pembayaran }}
                </span>
                <p class="font-mono text-base font-semibold text-[#6D28D9] mt-1 tabular-nums">{{ $invoice->nomor_invoice }}</p>
                <p class="text-xs text-[#64748B] font-mono tabular-nums">Tanggal: {{ $invoice->tanggal_invoice->format('d M Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-5 border-b border-[#E2E8F0] text-[13px]">
            <div>
                <p class="text-xs font-medium text-[#64748B]">Ditagihkan kepada</p>
                <p class="font-medium text-[#0F172A] mt-1">{{ $pesanan->customer->nama }}</p>
                <p class="text-xs text-[#475569] font-mono tabular-nums">WA: {{ $pesanan->customer->no_whatsapp }}</p>
                @if($pesanan->customer->email)
                    <p class="text-xs text-[#475569]">Email: {{ $pesanan->customer->email }}</p>
                @endif
            </div>
            <div class="sm:text-right">
                <p class="text-xs font-medium text-[#64748B]">Detail order</p>
                <p class="font-mono font-medium text-[#0F172A] mt-1 tabular-nums">{{ $pesanan->nomor_pesanan }}</p>
                <p class="text-xs text-[#475569] font-mono tabular-nums">Tgl pesan: {{ $pesanan->tanggal_pesan->format('d M Y') }}</p>
                <p class="text-xs text-[#DC2626] font-mono font-medium tabular-nums">Deadline: {{ $pesanan->deadline->format('d M Y') }}</p>
            </div>
        </div>

        <div class="py-5">
            <table class="w-full text-left text-[13px] border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0] text-xs font-medium text-[#64748B]">
                        <th class="py-2.5">Deskripsi produk</th>
                        <th class="py-2.5 text-center">Qty</th>
                        <th class="py-2.5 text-right">Harga satuan</th>
                        <th class="py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1F5F9]">
                    <tr>
                        <td class="py-3.5">
                            <p class="font-medium text-[#0F172A]">Kaos sablon custom — {{ $pesanan->bahan->nama_bahan }}</p>
                            <p class="text-xs text-[#64748B]">Ukuran: {{ $pesanan->ukuran->nama_ukuran }} &middot; Sablon: {{ $pesanan->jenisSablon->nama_sablon }} ({{ $pesanan->titik_sablon }} titik)</p>
                        </td>
                        <td class="py-3.5 text-center font-mono tabular-nums">{{ $pesanan->jumlah }} pcs</td>
                        <td class="py-3.5 text-right font-mono tabular-nums">
                            Rp {{ number_format((int) round(($pesanan->total_harga + $pesanan->potongan) / max(1, $pesanan->jumlah)), 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 text-right font-mono font-medium tabular-nums">
                            Rp {{ number_format($pesanan->total_harga + $pesanan->potongan, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4 pt-4 border-t border-[#E2E8F0] space-y-1.5 text-[13px] max-w-xs ml-auto">
                @if($pesanan->potongan > 0)
                    <div class="flex justify-between text-emerald-700">
                        <span>Potongan member</span>
                        <span class="font-mono tabular-nums">- Rp {{ number_format($pesanan->potongan, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between font-semibold text-[#0F172A] text-sm pt-1">
                    <span>Total tagihan</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-[#475569]">
                    <span>Total terbayar</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format($pesanan->total_harga - $pesanan->sisa_piutang, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-medium {{ $pesanan->sisa_piutang > 0 ? 'text-[#DC2626]' : 'text-emerald-700' }} pt-1 border-t border-[#F1F5F9]">
                    <span>Sisa piutang</span>
                    <span class="font-mono tabular-nums">Rp {{ number_format($pesanan->sisa_piutang, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        @if($pesanan->pembayaran->count() > 0)
            <div class="mt-4 pt-4 border-t border-[#E2E8F0]">
                <p class="text-xs font-medium text-[#64748B] mb-2">Riwayat pembayaran</p>
                <div class="space-y-1 text-xs text-[#475569]">
                    @foreach($pesanan->pembayaran as $bayar)
                        <div class="flex justify-between">
                            <span>{{ $bayar->tanggal_bayar->format('d M Y H:i') }} — {{ $bayar->jenis_pembayaran }} ({{ $bayar->metode_pembayaran }})</span>
                            <span class="font-mono font-medium text-[#0F172A] tabular-nums">Rp {{ number_format($bayar->nominal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Panel Aksi Unduh & Kirim --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-[#E2E8F0] p-5 space-y-2.5">
            <h3 class="text-sm font-medium text-[#0F172A]">Aksi dokumen</h3>
            <a href="{{ route('invoice.pdf', $pesanan->id_pesanan) }}"
                class="w-full h-9 inline-flex items-center justify-center rounded-lg bg-[#7c3aed] hover:bg-[#6d28d9] text-white text-xs font-medium transition-colors">
                Unduh invoice PDF
            </a>
            <a href="{{ route('invoice.index') }}"
                class="w-full h-9 inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] text-[#334155] hover:bg-slate-50 text-xs font-medium transition-colors">
                Kembali ke daftar
            </a>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] p-5">
            <h3 class="text-sm font-medium text-[#0F172A] mb-1">Kirim invoice</h3>
            <p class="text-xs text-[#64748B] mb-4">Batas waktu gateway 10 detik. Jika gagal, gunakan tombol unduh PDF untuk kirim manual.</p>
            <form method="POST" action="{{ route('invoice.kirim', $invoice->id_invoice) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1">Channel pengiriman</label>
                    <select name="channel" id="channelSelect" onchange="updateTujuan()"
                        class="w-full h-9 px-3 text-[13px] bg-[#F7F8FA] border border-[#CBD5E1] rounded-lg focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                        <option value="WhatsApp">WhatsApp</option>
                        <option value="Email">Email</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#334155] mb-1">Tujuan</label>
                    <input type="text" name="tujuan" id="tujuanInput" value="{{ $pesanan->customer->no_whatsapp }}" required
                        class="w-full h-9 px-3 text-[13px] bg-[#F7F8FA] border border-[#CBD5E1] rounded-lg focus:outline-none focus:bg-white focus:border-[#7C3AED]">
                </div>
                <button type="submit" class="w-full h-9 rounded-lg bg-[#7C3AED] hover:bg-[#6D28D9] text-white text-xs font-medium transition-colors">
                    Kirim sekarang
                </button>
            </form>

            @if($invoice->pengiriman->count() > 0)
                <div class="mt-5 pt-4 border-t border-[#E2E8F0]">
                    <p class="text-xs font-medium text-[#64748B] mb-2">Log pengiriman</p>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        @foreach($invoice->pengiriman->sortByDesc('id_pengiriman') as $log)
                            <div class="text-xs p-2.5 rounded-lg bg-[#F7F8FA] border border-[#F1F5F9]">
                                <div class="flex justify-between font-medium">
                                    <span>{{ $log->channel }} &rarr; {{ $log->tujuan }}</span>
                                    <span class="{{ $log->status_kirim === 'Terkirim' ? 'text-emerald-700' : 'text-[#DC2626]' }}">{{ $log->status_kirim }}</span>
                                </div>
                                <div class="text-[11px] text-[#64748B] font-mono tabular-nums mt-0.5">{{ $log->waktu_kirim?->format('d M Y H:i:s') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function updateTujuan() {
    const channel = document.getElementById('channelSelect').value;
    const input = document.getElementById('tujuanInput');
    input.value = channel === 'WhatsApp'
        ? @json($pesanan->customer->no_whatsapp)
        : @json($pesanan->customer->email ?? '');
}
</script>
@endsection
