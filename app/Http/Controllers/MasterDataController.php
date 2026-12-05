<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\HargaBeliKaos;
use App\Models\JenisSablon;
use App\Models\Pesanan;
use Illuminate\Validation\Rule;
use App\Models\PotonganMember;
use App\Models\Ukuran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'bahan');
        $q = trim((string) $request->query('q', ''));

        $bahans = Bahan::with('hargaAktif')
            ->when($q !== '' && $tab === 'bahan', fn ($qr) => $qr->where('nama_bahan', 'like', "%{$q}%"))
            ->orderBy('id_bahan')
            ->get();

        $riwayatHarga = HargaBeliKaos::with('bahan:id_bahan,nama_bahan')
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id_harga_beli')
            ->get();

        $ukurans = Ukuran::when($q !== '' && $tab === 'ukuran', fn ($qr) => $qr->where('nama_ukuran', 'like', "%{$q}%"))
            ->orderBy('id_ukuran')
            ->get();

        $sablons = JenisSablon::when($q !== '' && $tab === 'sablon', fn ($qr) => $qr->where('nama_sablon', 'like', "%{$q}%"))
            ->orderBy('id_jenis_sablon')
            ->get();

        $potongans = PotonganMember::orderBy('batas_min_nilai_pesanan')->get();

        return view('master.index', compact('tab', 'q', 'bahans', 'riwayatHarga', 'ukurans', 'sablons', 'potongans'));
    }

    public function storeBahan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100', 'unique:bahan,nama_bahan'],
            'gramasi' => ['nullable', 'string', 'max:50'],
            'nilai_harga' => ['required', 'integer', 'min:1000'],
        ]);

        $bahan = Bahan::create([
            'nama_bahan' => $validated['nama_bahan'],
            'gramasi' => $validated['gramasi'],
        ]);

        HargaBeliKaos::create([
            'id_bahan' => $bahan->id_bahan,
            'nilai_harga' => $validated['nilai_harga'],
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => null,
        ]);

        return redirect()->route('master.index', ['tab' => 'bahan'])->with('success', 'Data bahan & HPP kaos berhasil ditambahkan.');
    }

    public function updateBahan(Request $request, int $id): RedirectResponse
    {
        $bahan = Bahan::findOrFail($id);
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100'],
            'gramasi' => ['nullable', 'string', 'max:50'],
            'nilai_harga' => ['required', 'integer', 'min:1000'],
        ]);

        $bahan->update([
            'nama_bahan' => $validated['nama_bahan'],
            'gramasi' => $validated['gramasi'],
        ]);

        $hargaAktif = $bahan->hargaAktif;
        if (!$hargaAktif || (int) $hargaAktif->nilai_harga !== (int) $validated['nilai_harga']) {
            if ($hargaAktif) {
                $hargaAktif->update(['tanggal_akhir' => now()->subDay()->toDateString()]);
            }
            HargaBeliKaos::create([
                'id_bahan' => $bahan->id_bahan,
                'nilai_harga' => $validated['nilai_harga'],
                'tanggal_mulai' => now()->toDateString(),
                'tanggal_akhir' => null,
            ]);
        }

        return redirect()->route('master.index', ['tab' => 'bahan'])->with('success', 'Data bahan berhasil diperbarui.');
    }

    public function destroyBahan(int $id): RedirectResponse
    {
        if (Pesanan::where('id_bahan', $id)->exists()) {
            return redirect()->route('master.index', ['tab' => 'bahan'])->with('error', 'Data tidak dapat dihapus karena masih dipakai pada pesanan.');
        }
        Bahan::findOrFail($id)->delete();
        return redirect()->route('master.index', ['tab' => 'bahan'])->with('success', 'Data bahan berhasil dihapus.');
    }

    public function storeUkuran(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_ukuran' => ['required', 'string', 'max:20', 'unique:ukuran,nama_ukuran'],
            'biaya_tambahan' => ['required', 'integer', 'min:0'],
        ]);

        Ukuran::create($validated);
        return redirect()->route('master.index', ['tab' => 'ukuran'])->with('success', 'Data ukuran berhasil ditambahkan.');
    }
    public function updateUkuran(Request $request, int $id): RedirectResponse
    {
        $ukuran = Ukuran::findOrFail($id);
        $validated = $request->validate([
            'nama_ukuran' => ['required', 'string', 'max:20', Rule::unique('ukuran', 'nama_ukuran')->ignore($ukuran->id_ukuran, 'id_ukuran')],
            'biaya_tambahan' => ['required', 'integer', 'min:0'],
        ]);
        $ukuran->update($validated);
        return redirect()->route('master.index', ['tab' => 'ukuran'])->with('success', 'Data ukuran berhasil diperbarui.');
    }


    public function destroyUkuran(int $id): RedirectResponse
    {
        if (Pesanan::where('id_ukuran', $id)->exists()) {
            return redirect()->route('master.index', ['tab' => 'ukuran'])->with('error', 'Data tidak dapat dihapus karena masih dipakai pada pesanan.');
        }
        Ukuran::findOrFail($id)->delete();
        return redirect()->route('master.index', ['tab' => 'ukuran'])->with('success', 'Data ukuran berhasil dihapus.');
    }

    public function storeSablon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sablon' => ['required', 'string', 'max:100', 'unique:jenis_sablon,nama_sablon'],
            'area_cetak' => ['nullable', 'string', 'max:50'],
            'tarif' => ['required', 'integer', 'min:1000'],
        ]);

        JenisSablon::create($validated);
        return redirect()->route('master.index', ['tab' => 'sablon'])->with('success', 'Data jenis sablon berhasil ditambahkan.');
    }

    public function updateSablon(Request $request, int $id): RedirectResponse
    {
        $sablon = JenisSablon::findOrFail($id);
        $validated = $request->validate([
            'nama_sablon' => ['required', 'string', 'max:100'],
            'area_cetak' => ['nullable', 'string', 'max:50'],
            'tarif' => ['required', 'integer', 'min:1000'],
        ]);

        $sablon->update($validated);
        return redirect()->route('master.index', ['tab' => 'sablon'])->with('success', 'Tarif sablon berhasil diperbarui.');
    }

    public function destroySablon(int $id): RedirectResponse
    {
        if (Pesanan::where('id_jenis_sablon', $id)->exists()) {
            return redirect()->route('master.index', ['tab' => 'sablon'])->with('error', 'Data tidak dapat dihapus karena masih dipakai pada pesanan.');
        }
        JenisSablon::findOrFail($id)->delete();
        return redirect()->route('master.index', ['tab' => 'sablon'])->with('success', 'Data jenis sablon berhasil dihapus.');
    }

    public function storePotongan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'batas_min_nilai_pesanan' => ['required', 'integer', 'min:0'],
            'persentase_potongan' => ['required', 'integer', 'min:1', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        PotonganMember::create($validated);
        return redirect()->route('master.index', ['tab' => 'potongan'])->with('success', 'Aturan potongan member berhasil ditambahkan.');
    }
    public function updatePotongan(Request $request, int $id): RedirectResponse
    {
        $potongan = PotonganMember::findOrFail($id);
        $validated = $request->validate([
            'batas_min_nilai_pesanan' => ['required', 'integer', 'min:0'],
            'persentase_potongan' => ['required', 'integer', 'min:1', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);
        $potongan->update($validated);
        return redirect()->route('master.index', ['tab' => 'potongan'])->with('success', 'Aturan potongan member berhasil diperbarui.');
    }

    public function destroyPotongan(int $id): RedirectResponse
    {
        PotonganMember::findOrFail($id)->delete();
        return redirect()->route('master.index', ['tab' => 'potongan'])->with('success', 'Aturan potongan member berhasil dihapus.');
    }
}
