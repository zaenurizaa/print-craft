<?php

namespace App\Models;

/**
 * Class Model ModelMasterData (sesuai Class Diagram PC-002 pada RPL.pdf).
 * Mengakses 5 tabel master ternormalisasi secara terpadu.
 */
class ModelMasterData
{
    public static function ambilTarifKomponen(
        int $idBahan,
        int $idUkuran,
        int $idSablon,
        string $kategoriCustomer = 'Non-Member',
        int $nilaiEstimasiAwal = 0
    ): array {
        $bahan = Bahan::with('hargaAktif')->findOrFail($idBahan);
        $ukuran = Ukuran::findOrFail($idUkuran);
        $sablon = JenisSablon::findOrFail($idSablon);

        $hargaBeliKaos = $bahan->hargaAktif ? (int) $bahan->hargaAktif->nilai_harga : 32000;
        $potonganAktif = $kategoriCustomer === 'Member'
            ? PotonganMember::aktifUntukNilai($nilaiEstimasiAwal)
            : null;

        return [
            'bahan' => $bahan,
            'ukuran' => $ukuran,
            'sablon' => $sablon,
            'harga_beli_kaos' => $hargaBeliKaos,
            'biaya_ukuran' => (int) $ukuran->biaya_tambahan,
            'tarif_sablon' => (int) $sablon->tarif,
            'persentase_potongan' => $potonganAktif ? (int) $potonganAktif->persentase_potongan : 0,
        ];
    }
}
