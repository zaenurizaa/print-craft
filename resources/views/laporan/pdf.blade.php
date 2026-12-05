<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan PrintCraft {{ $tahun }}-{{ str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; margin: 20px; }
        .header { border-bottom: 2px solid #7c3aed; padding-bottom: 10px; margin-bottom: 14px; }
        .title { font-size: 16px; font-weight: bold; margin: 0; }
        .muted { font-size: 10px; color: #64748b; margin-top: 3px; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .kpi-table td { border: 1px solid #cbd5e1; padding: 8px 10px; background: #f8fafc; width: 25%; }
        .kpi-val { font-size: 13px; font-weight: bold; margin-top: 3px; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { background: #0f172a; color: #ffffff; padding: 7px; font-size: 9px; text-transform: uppercase; text-align: left; }
        .data-table td { border-bottom: 1px solid #e2e8f0; padding: 7px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">LAPORAN KEUANGAN &amp; OPERASIONAL — PRINTCRAFT (DUTA MEDIA)</p>
        <p class="muted">
            Periode: {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
            | Cabang: {{ $selectedCabang ? $selectedCabang->nama_cabang : 'Semua Cabang (Konsolidasi)' }}
            | Dicetak: {{ now()->format('d M Y H:i') }}
        </p>
    </div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="muted">Total Pesanan</div>
                <div class="kpi-val">{{ number_format($ringkasan['total_pesanan']) }} Order ({{ number_format($ringkasan['total_kaos']) }} pcs)</div>
            </td>
            <td>
                <div class="muted">Total Omzet</div>
                <div class="kpi-val">Rp {{ number_format($ringkasan['total_omzet'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="muted">Sisa Piutang</div>
                <div class="kpi-val">Rp {{ number_format($ringkasan['total_piutang'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="muted">Estimasi Laba Kotor</div>
                <div class="kpi-val">Rp {{ number_format($ringkasan['estimasi_laba'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Cabang</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Total Tagihan</th>
                <th class="text-right">Sisa Piutang</th>
                <th>Status Bayar</th>
                <th>Status Produksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesananList as $p)
                <tr>
                    <td>{{ $p->nomor_pesanan }}</td>
                    <td>{{ $p->tanggal_pesan->format('d/m/Y') }}</td>
                    <td>{{ $p->customer->nama }}</td>
                    <td>{{ $p->cabang->nama_cabang }}</td>
                    <td class="text-center">{{ $p->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->sisa_piutang, 0, ',', '.') }}</td>
                    <td>{{ $p->status_pembayaran }}</td>
                    <td>{{ $p->status_pesanan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
