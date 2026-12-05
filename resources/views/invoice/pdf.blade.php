<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $invoice->nomor_invoice }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; margin: 24px; }
        .header { border-bottom: 2px solid #7c3aed; padding-bottom: 14px; margin-bottom: 18px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .title { font-size: 18px; font-weight: bold; color: #0f172a; margin: 0; }
        .muted { color: #64748b; font-size: 11px; margin: 2px 0; }
        .inv-no { font-size: 16px; font-weight: bold; color: #7c3aed; text-align: right; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; background: #ede9fe; color: #5b21b6; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .info-table td { vertical-align: top; width: 50%; padding: 4px 0; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .items-table th { background: #f8fafc; border-bottom: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 10px; text-transform: uppercase; color: #475569; }
        .items-table td { border-bottom: 1px solid #e2e8f0; padding: 10px 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-table { width: 260px; margin-left: auto; border-collapse: collapse; }
        .summary-table td { padding: 4px 0; }
        .summary-total td { border-top: 1px solid #cbd5e1; font-weight: bold; font-size: 13px; padding-top: 6px; }
        .footer { margin-top: 32px; border-top: 1px solid #e2e8f0; padding-top: 10px; font-size: 10px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <p class="title">DUTA MEDIA SABLON &amp; KONVEKSI</p>
                    <p class="muted">{{ $pesanan->cabang->nama_cabang }} — {{ $pesanan->cabang->alamat }}</p>
                    <p class="muted">Telp: {{ $pesanan->cabang->no_telp }}</p>
                </td>
                <td class="text-right">
                    <span class="badge">{{ strtoupper($pesanan->status_pembayaran) }}</span>
                    <div class="inv-no">{{ $invoice->nomor_invoice }}</div>
                    <p class="muted">Tanggal Invoice: {{ $invoice->tanggal_invoice->format('d M Y') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-table">
        <tr>
            <td>
                <strong>Ditagihkan Kepada:</strong><br>
                {{ $pesanan->customer->nama }}<br>
                <span class="muted">WA: {{ $pesanan->customer->no_whatsapp }}</span><br>
                @if($pesanan->customer->email)<span class="muted">Email: {{ $pesanan->customer->email }}</span>@endif
            </td>
            <td class="text-right">
                <strong>Detail Pesanan:</strong><br>
                No. Order: {{ $pesanan->nomor_pesanan }}<br>
                <span class="muted">Tanggal Pesan: {{ $pesanan->tanggal_pesan->format('d M Y') }}</span><br>
                <span class="muted">Deadline: {{ $pesanan->deadline->format('d M Y') }}</span>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Deskripsi Produk</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>Kaos Sablon Custom — {{ $pesanan->bahan->nama_bahan }}</strong><br>
                    <span class="muted">Ukuran: {{ $pesanan->ukuran->nama_ukuran }} | Sablon: {{ $pesanan->jenisSablon->nama_sablon }} ({{ $pesanan->titik_sablon }} titik)</span>
                </td>
                <td class="text-center">{{ $pesanan->jumlah }} pcs</td>
                <td class="text-right">Rp {{ number_format((int) round(($pesanan->total_harga + $pesanan->potongan) / max(1, $pesanan->jumlah)), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($pesanan->total_harga + $pesanan->potongan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="summary-table">
        @if($pesanan->potongan > 0)
            <tr>
                <td>Potongan Member</td>
                <td class="text-right">- Rp {{ number_format($pesanan->potongan, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="summary-total">
            <td>Total Tagihan</td>
            <td class="text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Terbayar</td>
            <td class="text-right">Rp {{ number_format($pesanan->total_harga - $pesanan->sisa_piutang, 0, ',', '.') }}</td>
        </tr>
        <tr class="summary-total">
            <td>Sisa Piutang</td>
            <td class="text-right">Rp {{ number_format($pesanan->sisa_piutang, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah mempercayakan produksi sablon &amp; konveksi Anda kepada Duta Media (PrintCraft).
    </div>
</body>
</html>
