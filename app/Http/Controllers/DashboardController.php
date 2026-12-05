<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $cabangId = $user->isOwner() ? $request->query('cabang_id') : $user->id_cabang;

        $baseQuery = Pesanan::query();
        if ($cabangId) {
            $baseQuery->where('id_cabang', $cabangId);
        }

        $cutoff = now()->addDays(3)->toDateString();
        $agg = (clone $baseQuery)->selectRaw(
            'COUNT(*) as total_pesanan,
             COALESCE(SUM(total_harga), 0) as total_omset,
             COALESCE(SUM(jumlah), 0) as total_pcs,
             COALESCE(SUM(CASE WHEN sisa_piutang > 0 THEN sisa_piutang ELSE 0 END), 0) as sisa_piutang,
             SUM(CASE WHEN sisa_piutang > 0 THEN 1 ELSE 0 END) as jumlah_piutang_invoice,
             SUM(CASE WHEN status_pesanan != \'Selesai\' AND DATE(deadline) <= ? THEN 1 ELSE 0 END) as tenggat_kritis',
            [$cutoff]
        )->first();

        $totalOmset = (int) $agg->total_omset;
        $totalPesanan = (int) $agg->total_pesanan;
        $totalPcs = (int) $agg->total_pcs;
        $sisaPiutang = (int) $agg->sisa_piutang;
        $jumlahPiutangInvoice = (int) $agg->jumlah_piutang_invoice;
        $tenggatKritis = (int) $agg->tenggat_kritis;

        $stageOrder = ['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'];
        $stageCounts = (clone $baseQuery)
            ->selectRaw('status_pesanan, COUNT(*) as total')
            ->groupBy('status_pesanan')
            ->pluck('total', 'status_pesanan');

        $tahapanProduksi = collect($stageOrder)->mapWithKeys(fn ($st) => [$st => (int) ($stageCounts[$st] ?? 0)]);

        $pesananAktif = Pesanan::with(['customer', 'cabang', 'bahan', 'jenisSablon'])
            ->when($cabangId, fn ($q) => $q->where('id_cabang', $cabangId))
            ->orderBy('deadline')
            ->limit(10)
            ->get();

        $cabangs = $user->isOwner() ? Cabang::where('status_aktif', true)->get() : collect();
        $bebanCabang = $user->isOwner()
            ? Cabang::where('status_aktif', true)
                ->withCount('pesanan')
                ->withSum('pesanan', 'total_harga')
                ->orderByDesc('pesanan_sum_total_harga')
                ->get()
            : collect();

        return view('dashboard.index', compact(
            'user',
            'totalOmset',
            'totalPesanan',
            'totalPcs',
            'sisaPiutang',
            'jumlahPiutangInvoice',
            'tenggatKritis',
            'tahapanProduksi',
            'pesananAktif',
            'cabangs',
            'bebanCabang',
            'cabangId'
        ));
    }
}
