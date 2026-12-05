<?php

namespace App\Models;

use Illuminate\Support\Facades\Validator;

/**
 * Class Model ModelKalkulator (sesuai Class Diagram PC-002 pada RPL.pdf).
 */
class ModelKalkulator
{
    public static function validasiData(array $data): \Illuminate\Validation\Validator
    {
        return Validator::make($data, [
            'id_bahan' => ['required', 'integer', 'exists:bahan,id_bahan'],
            'id_ukuran' => ['required', 'integer', 'exists:ukuran,id_ukuran'],
            'id_jenis_sablon' => ['required', 'integer', 'exists:jenis_sablon,id_jenis_sablon'],
            'titik_sablon' => ['required', 'integer', 'min:1', 'max:10'],
            'jumlah' => ['required', 'integer', 'min:12'],
            'harga_beli_kaos' => ['nullable', 'integer', 'min:1000'],
            'margin_persen' => ['nullable', 'integer', 'min:0', 'max:200'],
            'kategori_customer' => ['required', 'in:Member,Non-Member'],
        ], [
            'jumlah.min' => 'Jumlah pesanan minimal 12 pcs.',
            'jumlah.required' => 'Jumlah pesanan wajib diisi.',
        ]);
    }

    public static function hitungEstimasi(array $data, array $tarifKomponen, bool $isAdminCabang = false): array
    {
        $qty = (int) $data['jumlah'];
        $titik = (int) ($data['titik_sablon'] ?? 1);
        $hargaKaosPerPcs = isset($data['harga_beli_kaos']) && (int) $data['harga_beli_kaos'] > 0
            ? (int) $data['harga_beli_kaos']
            : (int) $tarifKomponen['harga_beli_kaos'];

        $biayaUkuranPerPcs = (int) $tarifKomponen['biaya_ukuran'];
        $tarifSablonPerTitik = (int) $tarifKomponen['tarif_sablon'];

        // Margin terkunci 30% untuk Admin Cabang (sesuai RPL.pdf 3.1 & 5.2.1.e)
        $marginPersen = $isAdminCabang ? 30 : (int) ($data['margin_persen'] ?? 30);

        $totalBiayaKaos = ($hargaKaosPerPcs + $biayaUkuranPerPcs) * $qty;
        $totalBiayaSablon = $tarifSablonPerTitik * $titik * $qty;
        $biayaSettingAfdruk = 100000;

        $totalHpp = $totalBiayaKaos + $totalBiayaSablon + $biayaSettingAfdruk;
        $nominalMargin = (int) round($totalHpp * ($marginPersen / 100));
        $subtotalJual = $totalHpp + $nominalMargin;

        $persenDiskon = 0;
        if (($data['kategori_customer'] ?? 'Non-Member') === 'Member') {
            $potonganRule = PotonganMember::aktifUntukNilai($subtotalJual);
            $persenDiskon = $potonganRule ? (int) $potonganRule->persentase_potongan : 0;
        }

        $nominalDiskon = (int) round($subtotalJual * ($persenDiskon / 100));
        $totalEstimasi = $subtotalJual - $nominalDiskon;
        $hargaPerPcs = (int) round($totalEstimasi / $qty);
        $dpMinimal50 = (int) ceil($totalEstimasi * 0.5);

        return [
            'qty' => $qty,
            'titik_sablon' => $titik,
            'harga_kaos_per_pcs' => $hargaKaosPerPcs,
            'biaya_ukuran_per_pcs' => $biayaUkuranPerPcs,
            'tarif_sablon_per_titik' => $tarifSablonPerTitik,
            'total_biaya_kaos' => $totalBiayaKaos,
            'total_biaya_sablon' => $totalBiayaSablon,
            'biaya_setting_afdruk' => $biayaSettingAfdruk,
            'total_hpp' => $totalHpp,
            'margin_persen' => $marginPersen,
            'nominal_margin' => $nominalMargin,
            'subtotal_jual' => $subtotalJual,
            'persen_diskon' => $persenDiskon,
            'nominal_diskon' => $nominalDiskon,
            'total_estimasi' => $totalEstimasi,
            'harga_per_pcs' => $hargaPerPcs,
            'dp_minimal_50' => $dpMinimal50,
        ];
    }
}
