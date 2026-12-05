<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\JenisSablon;
use App\Models\ModelKalkulator;
use App\Models\ModelMasterData;
use App\Models\PotonganMember;
use App\Models\Ukuran;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PC-003 (RPL.pdf): Landing page publik tanpa login —
 * profil konveksi, katalog bahan & sablon, kalkulator estimasi mandiri,
 * dan pintu pendaftaran member.
 */
class LandingPageController extends Controller
{
    public function index(): View
    {
        return $this->renderEstimasi(null);
    }

    public function estimasi(Request $request): View
    {
        $input = $request->only(['id_bahan', 'id_ukuran', 'id_jenis_sablon', 'titik_sablon', 'jumlah']);
        $estimasi = null;

        $data = array_merge([
            'kategori_customer' => 'Non-Member',
            'titik_sablon' => 1,
            'jumlah' => 24,
        ], $input);
        $data['kategori_customer'] = 'Non-Member';

        $validator = ModelKalkulator::validasiData($data);
        if (! $validator->fails()) {
            $validated = $validator->validated();
            $tarif = ModelMasterData::ambilTarifKomponen(
                (int) $validated['id_bahan'],
                (int) $validated['id_ukuran'],
                (int) $validated['id_jenis_sablon'],
                'Non-Member'
            );
            $estimasi = ModelKalkulator::hitungEstimasi($validated, $tarif, false);
        }

        return $this->renderEstimasi($estimasi, $data);
    }

    private function renderEstimasi(?array $estimasi, array $input = []): View
    {
        $bahans = Bahan::with('hargaAktif')->orderBy('id_bahan')->get();
        $sablons = JenisSablon::orderBy('id_jenis_sablon')->get();
        $ukurans = Ukuran::orderBy('id_ukuran')->get();
        $potongan = PotonganMember::orderByDesc('batas_min_nilai_pesanan')->first();

        $input = $input ?: [
            'id_bahan' => $bahans->first()?->id_bahan,
            'id_ukuran' => $ukurans->firstWhere('biaya_tambahan', 0)?->id_ukuran ?? $ukurans->first()?->id_ukuran,
            'id_jenis_sablon' => $sablons->first()?->id_jenis_sablon,
            'titik_sablon' => 1,
            'jumlah' => 24,
        ];

        return view('landing.index', compact('bahans', 'sablons', 'ukurans', 'potongan', 'input', 'estimasi'));
    }
}
