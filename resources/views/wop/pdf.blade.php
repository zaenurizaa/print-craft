<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $nomorWop }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0f172a; margin: 24px; }
        .header { border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .label-top { font-size: 10px; font-weight: bold; color: #7c3aed; letter-spacing: 1px; }
        .title { font-size: 18px; font-weight: bold; margin: 3px 0; }
        .muted { font-size: 11px; color: #64748b; margin: 2px 0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .box-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .box { border: 1px solid #cbd5e1; padding: 10px; background: #f8fafc; vertical-align: top; width: 50%; }
        .spec-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .spec-table th { background: #0f172a; color: #ffffff; padding: 8px; font-size: 10px; text-transform: uppercase; text-align: left; }
        .spec-table td { border: 1px solid #cbd5e1; padding: 10px 8px; font-weight: bold; }
        .notes { border: 1px solid #cbd5e1; padding: 12px; background: #f8fafc; margin-bottom: 20px; }
        .qc-table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        .qc-table td { border: 1px solid #cbd5e1; padding: 10px; text-align: center; font-size: 10px; height: 50px; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="label-top">WORK ORDER PRODUKSI — WORKSHOP SABLON</div>
                    <div class="title">{{ $nomorWop }}</div>
                    <div class="muted">No. Pesanan: {{ $pesanan->nomor_pesanan }} | Cabang: {{ $pesanan->cabang->nama_cabang }}</div>
                </td>
                <td class="text-right">
                    <div class="muted">Status: <strong>{{ $pesanan->status_pesanan }}</strong></div>
                    <div class="muted">Tanggal Masuk: {{ $pesanan->tanggal_pesan->format('d M Y') }}</div>
                    <div style="font-size: 13px; font-weight: bold; color: #dc2626; margin-top: 4px;">
                        DEADLINE: {{ $pesanan->deadline->format('d M Y') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="box-table">
        <tr>
            <td class="box">
                <div class="muted"><strong>PEMESAN</strong></div>
                <div style="font-weight: bold; margin-top: 4px;">{{ $pesanan->customer->nama }}</div>
                <div class="muted">Cabang Produksi: {{ $pesanan->cabang->nama_cabang }}</div>
            </td>
            <td class="box">
                <div class="muted"><strong>PENGADAAN KAOS (PO)</strong></div>
                @php $po = $pesanan->pengadaanKaos->first(); @endphp
                @if($po)
                    <div style="font-weight: bold; margin-top: 4px;">{{ $po->nomor_po }}</div>
                    <div class="muted">{{ $po->pemasok }} ({{ $po->status_pengadaan }})</div>
                @else
                    <div class="muted" style="margin-top: 4px;">Belum ada PO pengadaan tercatat</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="spec-table">
        <thead>
            <tr>
                <th>Bahan Kaos</th>
                <th>Ukuran</th>
                <th>Jenis Sablon</th>
                <th class="text-center">Titik Sablon</th>
                <th class="text-center">Total Qty</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pesanan->bahan->nama_bahan }}</td>
                <td>{{ $pesanan->ukuran->nama_ukuran }}</td>
                <td>{{ $pesanan->jenisSablon->nama_sablon }}</td>
                <td class="text-center">{{ $pesanan->titik_sablon }} titik</td>
                <td class="text-center">{{ $pesanan->jumlah }} pcs</td>
            </tr>
        </tbody>
    </table>

    <div class="notes">
        <div class="muted"><strong>CATATAN DESAIN &amp; ARTWORK</strong></div>
        <div style="margin-top: 6px;">{{ $pesanan->catatan_desain ?: 'Tidak ada catatan khusus desain.' }}</div>
        @if($pesanan->file_desain)
            <div class="muted" style="margin-top: 6px;">File Desain: {{ $pesanan->file_desain }}</div>
        @endif
    </div>

    <table class="qc-table">
        <tr>
            <td><strong>Potong / Bahan Siap</strong><br><br>Paraf: __________</td>
            <td><strong>Proses Sablon</strong><br><br>Paraf: __________</td>
            <td><strong>Quality Control (QC)</strong><br><br>Paraf: __________</td>
            <td><strong>Packing &amp; Siap Ambil</strong><br><br>Paraf: __________</td>
        </tr>
    </table>
</body>
</html>
