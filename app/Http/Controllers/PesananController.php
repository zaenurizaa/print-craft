<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Cabang;
use App\Models\Customer;
use App\Models\JenisSablon;
use App\Models\ModelKalkulator;
use App\Models\ModelMasterData;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Ukuran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $q = trim((string) $request->query('q', ''));
        $statusBayar = $request->query('status_pembayaran', '');
        $filter = $request->query('filter', '');
        $cabangId = $user->isOwner() ? $request->query('cabang_id', '') : $user->id_cabang;

        $pesanans = Pesanan::with(['customer:id_customer,nama,kategori', 'cabang:id_cabang,nama_cabang', 'bahan:id_bahan,nama_bahan', 'jenisSablon:id_jenis_sablon,nama_sablon'])
            ->when($cabangId !== '' && $cabangId !== null, fn ($qr) => $qr->where('id_cabang', $cabangId))
            ->when($statusBayar !== '', fn ($qr) => $qr->where('status_pembayaran', $statusBayar))
            ->when($filter === 'deadline', fn ($qr) => $qr->where('status_pesanan', '!=', 'Selesai')->whereDate('deadline', '<=', now()->addDays(3)->toDateString()))
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('nomor_pesanan', 'like', "%{$q}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$q}%"));
                });
            })
            ->orderBy('deadline')
            ->paginate(25)
            ->withQueryString();

        $cabangs = $user->isOwner() ? Cabang::where('status_aktif', true)->get() : collect();

        return view('pesanan.index', compact('pesanans', 'cabangs', 'user', 'q', 'statusBayar', 'filter', 'cabangId'));
    }

    public function create(Request $request): View
    {
        $user = Auth::user();
        $customers = Customer::orderBy('nama')->get();
        $cabangs = $user->isOwner() ? Cabang::where('status_aktif', true)->get() : Cabang::where('id_cabang', $user->id_cabang)->get();
        $bahans = Bahan::with('hargaAktif')->orderBy('id_bahan')->get();
        $ukurans = Ukuran::orderBy('id_ukuran')->get();
        $sablons = JenisSablon::orderBy('id_jenis_sablon')->get();

        $prefill = $request->only(['id_bahan', 'id_ukuran', 'id_jenis_sablon', 'titik_sablon', 'jumlah', 'margin_persen', 'total_harga', 'harga_dasar', 'potongan']);

        return view('pesanan.create', compact('user', 'customers', 'cabangs', 'bahans', 'ukurans', 'sablons', 'prefill'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $minDeadline = now()->addDays(3)->toDateString();

        $validated = $request->validate([
            'id_customer' => ['required', 'exists:customer,id_customer'],
            'id_cabang' => [$user->isOwner() ? 'required' : 'nullable', 'exists:cabang,id_cabang'],
            'id_bahan' => ['required', 'exists:bahan,id_bahan'],
            'id_ukuran' => ['required', 'exists:ukuran,id_ukuran'],
            'id_jenis_sablon' => ['required', 'exists:jenis_sablon,id_jenis_sablon'],
            'titik_sablon' => ['required', 'integer', 'min:1', 'max:10'],
            'jumlah' => ['required', 'integer', 'min:12'],
            'margin_persen' => ['nullable', 'integer', 'min:0', 'max:200'],
            'deadline' => ['required', 'date', "after_or_equal:{$minDeadline}"],
            'nominal_dp' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'Transfer Bank', 'QRIS'])],
            'catatan_desain' => ['nullable', 'string', 'max:1000'],
            'file_desain' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'jumlah.min' => 'Jumlah pesanan minimal 12 pcs.',
            'deadline.after_or_equal' => 'Deadline minimal berjarak 3 hari kerja dari hari ini.',
        ]);

        $customer = Customer::findOrFail($validated['id_customer']);
        $tarif = ModelMasterData::ambilTarifKomponen(
            (int) $validated['id_bahan'],
            (int) $validated['id_ukuran'],
            (int) $validated['id_jenis_sablon'],
            $customer->kategori
        );

        $kalkulasi = ModelKalkulator::hitungEstimasi([
            'jumlah' => $validated['jumlah'],
            'titik_sablon' => $validated['titik_sablon'],
            'margin_persen' => $validated['margin_persen'] ?? 30,
            'kategori_customer' => $customer->kategori,
        ], $tarif, $user->isAdmin());

        $totalHarga = $kalkulasi['total_estimasi'];
        $minDp = (int) ceil($totalHarga * 0.5);

        if ((int) $validated['nominal_dp'] < $minDp) {
            return back()->withInput()->withErrors([
                'nominal_dp' => 'Pembayaran uang muka (DP) minimal 50% (Rp ' . number_format($minDp, 0, ',', '.') . ').',
            ]);
        }

        if ((int) $validated['nominal_dp'] > $totalHarga) {
            return back()->withInput()->withErrors([
                'nominal_dp' => 'Nominal pembayaran tidak boleh melebihi total tagihan (Rp ' . number_format($totalHarga, 0, ',', '.') . ').',
            ]);
        }

        $filePath = null;
        if ($request->hasFile('file_desain')) {
            $filePath = $request->file('file_desain')->store('desain', 'public');
        }

        $sisaPiutang = $totalHarga - (int) $validated['nominal_dp'];
        $statusBayar = $sisaPiutang === 0 ? 'Lunas' : 'DP 50%';
        $jenisBayar = $sisaPiutang === 0 ? 'Pelunasan' : 'DP 50%';
        $cabangId = $user->isOwner() ? (int) $validated['id_cabang'] : (int) $user->id_cabang;

        $pesanan = DB::transaction(function () use ($validated, $customer, $cabangId, $kalkulasi, $totalHarga, $sisaPiutang, $statusBayar, $jenisBayar, $filePath) {
            $pesanan = Pesanan::create([
                'nomor_pesanan' => Pesanan::generateNomorPesanan(),
                'id_customer' => $customer->id_customer,
                'id_cabang' => $cabangId,
                'id_bahan' => $validated['id_bahan'],
                'id_ukuran' => $validated['id_ukuran'],
                'id_jenis_sablon' => $validated['id_jenis_sablon'],
                'titik_sablon' => $validated['titik_sablon'],
                'jumlah' => $validated['jumlah'],
                'harga_dasar' => $kalkulasi['total_hpp'],
                'margin_persen' => $kalkulasi['margin_persen'],
                'potongan' => $kalkulasi['nominal_diskon'],
                'total_harga' => $totalHarga,
                'tanggal_pesan' => now()->toDateString(),
                'deadline' => $validated['deadline'],
                'status_pesanan' => 'Menunggu Bahan',
                'status_pembayaran' => $statusBayar,
                'sisa_piutang' => $sisaPiutang,
                'file_desain' => $filePath,
                'catatan_desain' => $validated['catatan_desain'] ?? null,
            ]);

            Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'jenis_pembayaran' => $jenisBayar,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'nominal' => (int) $validated['nominal_dp'],
                'tanggal_bayar' => now(),
            ]);

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan->id_pesanan)
            ->with('success', "Pesanan {$pesanan->nomor_pesanan} berhasil dibuat.");
    }

    public function show(int $id): View
    {
        $user = Auth::user();
        $pesanan = Pesanan::with([
            'customer',
            'cabang',
            'bahan',
            'ukuran',
            'jenisSablon',
            'pembayaran',
            'pengadaanKaos',
            'invoice.pengiriman',
        ])->findOrFail($id);

        if ($user->isAdmin() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403, 'Anda hanya dapat mengakses pesanan pada cabang Anda.');
        }

        return view('pesanan.show', compact('pesanan', 'user'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::findOrFail($id);

        if ($user->isAdmin() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403);
        }

        $validated = $request->validate([
            'status_pesanan' => ['required', Rule::in(['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'])],
        ]);

        $pesanan->update(['status_pesanan' => $validated['status_pesanan']]);

        return redirect()->route('pesanan.show', $pesanan->id_pesanan)
            ->with('success', "Status produksi diperbarui ke: {$validated['status_pesanan']}.");
    }

    public function catatPembayaran(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::findOrFail($id);

        if ($user->isAdmin() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403);
        }

        $validated = $request->validate([
            'nominal' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', Rule::in(['Tunai', 'Transfer Bank', 'QRIS'])],
        ]);

        $errorMsg = null;
        DB::transaction(function () use ($id, $validated, &$errorMsg) {
            $locked = Pesanan::lockForUpdate()->findOrFail($id);

            if ((int) $validated['nominal'] > (int) $locked->sisa_piutang) {
                $errorMsg = 'Nominal melebihi sisa piutang (Rp ' . number_format($locked->sisa_piutang, 0, ',', '.') . ').';
                return;
            }

            $sisaBaru = (int) $locked->sisa_piutang - (int) $validated['nominal'];
            $statusBaru = $sisaBaru === 0 ? 'Lunas' : 'DP 50%';
            $jenisBaru = $sisaBaru === 0 ? 'Pelunasan' : 'DP 50%';

            Pembayaran::create([
                'id_pesanan' => $locked->id_pesanan,
                'jenis_pembayaran' => $jenisBaru,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'nominal' => (int) $validated['nominal'],
                'tanggal_bayar' => now(),
            ]);

            $locked->update([
                'sisa_piutang' => $sisaBaru,
                'status_pembayaran' => $statusBaru,
            ]);
        });

        if ($errorMsg) {
            return back()->withErrors(['nominal' => $errorMsg]);
        }

        return redirect()->route('pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::withCount(['pengadaanKaos', 'invoice'])->findOrFail($id);

        if ($user->isAdmin() && (int) $pesanan->id_cabang !== (int) $user->id_cabang) {
            abort(403);
        }

        if ($pesanan->pengadaan_kaos_count > 0 || $pesanan->invoice_count > 0) {
            return redirect()->route('pesanan.index')->with('error', 'Data tidak dapat dihapus karena memiliki data pengadaan atau invoice terkait.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->pembayaran()->delete();
            $pesanan->delete();
        });

        return redirect()->route('pesanan.index')->with('success', 'Data pesanan berhasil dihapus.');
    }
}
