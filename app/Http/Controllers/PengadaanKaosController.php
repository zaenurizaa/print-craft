<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\HargaBeliKaos;
use App\Models\PengadaanKaos;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengadaanKaosController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isOwner = $user->isOwner();

        $query = PengadaanKaos::with([
            'pesanan.customer',
            'pesanan.cabang',
            'pesanan.bahan',
            'pesanan.ukuran',
            'hargaBeli',
        ]);

        if (! $isOwner) {
            $query->whereHas('pesanan', fn ($q) => $q->where('id_cabang', $user->id_cabang));
        } elseif ($request->filled('cabang')) {
            $query->whereHas('pesanan', fn ($q) => $q->where('id_cabang', $request->integer('cabang')));
        }

        if ($request->filled('status')) {
            $query->where('status_pengadaan', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor_po', 'like', "%{$search}%")
                    ->orWhere('pemasok', 'like', "%{$search}%")
                    ->orWhereHas('pesanan', fn ($pq) => $pq->where('nomor_pesanan', 'like', "%{$search}%"));
            });
        }

        $pengadaanList = $query->orderByDesc('id_pengadaan')->paginate(25)->withQueryString();

        // FR-21: Pesanan yang masih menunggu bahan dan belum memiliki PO pengadaan
        $pesananMenungguQuery = Pesanan::with(['customer', 'cabang', 'bahan', 'ukuran'])
            ->where('status_pesanan', 'Menunggu Bahan')
            ->doesntHave('pengadaanKaos');

        if (! $isOwner) {
            $pesananMenungguQuery->where('id_cabang', $user->id_cabang);
        }

        $pesananTanpaPo = $pesananMenungguQuery->orderBy('deadline')->get();

        $hargaBeliList = HargaBeliKaos::with('bahan')
            ->orderByDesc('id_harga_beli')
            ->get();

        $cabangs = $isOwner ? Cabang::orderBy('nama_cabang')->get() : collect();

        return view('pengadaan.index', compact(
            'pengadaanList',
            'pesananTanpaPo',
            'hargaBeliList',
            'cabangs',
            'isOwner'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'id_pesanan' => ['required', 'integer', 'exists:pesanan,id_pesanan'],
            'id_harga_beli' => ['nullable', 'integer', 'exists:harga_beli_kaos,id_harga_beli'],
            'pemasok' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pengadaan' => ['required', 'date'],
        ]);

        $pesanan = Pesanan::findOrFail($validated['id_pesanan']);

        if (! $user->isOwner() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda tidak memiliki akses ke pesanan cabang lain.');
        }

        if (PengadaanKaos::where('id_pesanan', $pesanan->id_pesanan)->exists()) {
            return back()->with('error', 'Pesanan ini sudah memiliki PO pengadaan kaos.');
        }

        $idHargaBeli = $validated['id_harga_beli'] ?? HargaBeliKaos::where('id_bahan', $pesanan->id_bahan)
            ->orderByDesc('id_harga_beli')
            ->value('id_harga_beli');

        if (! $idHargaBeli) {
            $idHargaBeli = HargaBeliKaos::orderByDesc('id_harga_beli')->value('id_harga_beli');
        }

        $po = DB::transaction(function () use ($pesanan, $idHargaBeli, $validated) {
            return PengadaanKaos::create([
                'nomor_po' => PengadaanKaos::generateNomorPo(),
                'id_pesanan' => $pesanan->id_pesanan,
                'id_harga_beli' => $idHargaBeli,
                'pemasok' => $validated['pemasok'],
                'jumlah' => $validated['jumlah'],
                'tanggal_pengadaan' => $validated['tanggal_pengadaan'],
                'status_pengadaan' => 'Dipesan ke Vendor',
            ]);
        });

        return back()->with('success', "PO Pengadaan {$po->nomor_po} berhasil dibuat.");
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $pengadaan = PengadaanKaos::with('pesanan')->findOrFail($id);

        if (! $user->isOwner() && (int) $pengadaan->pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda tidak memiliki akses ke pengadaan cabang lain.');
        }

        $validated = $request->validate([
            'status_pengadaan' => ['required', 'in:Dipesan ke Vendor,Dalam Pengiriman,Tiba di Cabang'],
        ]);

        $pengadaan->update(['status_pengadaan' => $validated['status_pengadaan']]);

        // Otomatis majukan status pesanan jika bahan sudah tiba dan pesanan masih Menunggu Bahan
        if ($validated['status_pengadaan'] === 'Tiba di Cabang' && $pengadaan->pesanan->status_pesanan === 'Menunggu Bahan') {
            $pengadaan->pesanan->update(['status_pesanan' => 'Produksi Sablon']);
        }

        return back()->with('success', "Status PO {$pengadaan->nomor_po} diperbarui menjadi {$validated['status_pengadaan']}.");
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        $pengadaan = PengadaanKaos::with('pesanan')->findOrFail($id);

        if (! $user->isOwner() && (int) $pengadaan->pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda tidak memiliki akses ke pengadaan cabang lain.');
        }

        if ($pengadaan->status_pengadaan !== 'Dipesan ke Vendor') {
            return back()->with('error', 'PO yang sudah dikirim atau tiba tidak dapat dihapus.');
        }

        $nomor = $pengadaan->nomor_po;
        $pengadaan->delete();

        return back()->with('success', "PO {$nomor} berhasil dihapus.");
    }
}
