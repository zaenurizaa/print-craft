<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\JenisSablon;
use App\Models\ModelKalkulator;
use App\Models\ModelMasterData;
use App\Models\Ukuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KalkulatorHargaController extends Controller
{
    public function index(): View
    {
        $bahans = Bahan::with('hargaAktif')->orderBy('id_bahan')->get();
        $ukurans = Ukuran::orderBy('id_ukuran')->get();
        $sablons = JenisSablon::orderBy('id_jenis_sablon')->get();
        $user = Auth::user();

        $input = [
            'id_bahan' => $bahans->first()?->id_bahan,
            'id_ukuran' => $ukurans->first()?->id_ukuran,
            'id_jenis_sablon' => $sablons->first()?->id_jenis_sablon,
            'titik_sablon' => 2,
            'jumlah' => 100,
            'margin_persen' => 30,
            'kategori_customer' => 'Member',
            'harga_beli_kaos' => $bahans->first()?->hargaAktif?->nilai_harga ?? 32000,
        ];

        $estimasi = null;
        if ($input['id_bahan'] && $input['id_ukuran'] && $input['id_jenis_sablon']) {
            $tarif = ModelMasterData::ambilTarifKomponen(
                $input['id_bahan'],
                $input['id_ukuran'],
                $input['id_jenis_sablon'],
                $input['kategori_customer']
            );
            $estimasi = ModelKalkulator::hitungEstimasi($input, $tarif, $user->isAdmin());
        }

        return view('kalkulator.index', compact('bahans', 'ukurans', 'sablons', 'input', 'estimasi', 'user'));
    }

    public function hitung(Request $request)
    {
        $user = Auth::user();
        $validator = ModelKalkulator::validasiData($request->all());

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $tarif = ModelMasterData::ambilTarifKomponen(
            (int) $data['id_bahan'],
            (int) $data['id_ukuran'],
            (int) $data['id_jenis_sablon'],
            $data['kategori_customer']
        );

        $estimasi = ModelKalkulator::hitungEstimasi($data, $tarif, $user->isAdmin());

        $bahans = Bahan::with('hargaAktif')->orderBy('id_bahan')->get();
        $ukurans = Ukuran::orderBy('id_ukuran')->get();
        $sablons = JenisSablon::orderBy('id_jenis_sablon')->get();
        $input = $data;

        return view('kalkulator.index', compact('bahans', 'ukurans', 'sablons', 'input', 'estimasi', 'user'));
    }
}
