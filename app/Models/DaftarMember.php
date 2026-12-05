<?php

namespace App\Models;

use Illuminate\Support\Facades\Validator;

/**
 * Class Model DaftarMember (sesuai Class Diagram PC-003 pada RPL.pdf).
 */
class DaftarMember extends Customer
{
    public static function validasiData(array $data): \Illuminate\Validation\Validator
    {
        return Validator::make($data, [
            'nama' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\-\']+$/u'],
            'no_whatsapp' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Nomor WhatsApp wajib diawali angka 08 atau 628 (10-14 digit).',
            'email.email' => 'Format email tidak valid.',
            'alamat.required' => 'Alamat domisili pengiriman wajib diisi.',
        ]);
    }

    public static function nomorWhatsappTerdaftar(string $nomorWhatsapp): bool
    {
        return self::where('no_whatsapp', $nomorWhatsapp)->exists();
    }

    public static function ambilKategoriMember(): string
    {
        return 'Member';
    }

    public static function buatDataMember(array $data, string $kategori = 'Member'): array
    {
        return [
            'nama' => trim($data['nama']),
            'no_whatsapp' => trim($data['no_whatsapp']),
            'email' => $data['email'] ?? null,
            'alamat' => trim($data['alamat']),
            'kategori' => $kategori,
        ];
    }

    public static function simpanMember(array $dataMember): int
    {
        $customer = self::create($dataMember);
        return $customer->id_customer;
    }

    public static function ambilInfoPotonganMember(): ?PotonganMember
    {
        $today = now()->toDateString();

        return PotonganMember::where('tanggal_mulai', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('tanggal_akhir')
                  ->orWhere('tanggal_akhir', '>=', $today);
            })
            ->orderBy('batas_min_nilai_pesanan')
            ->first();
    }
}
