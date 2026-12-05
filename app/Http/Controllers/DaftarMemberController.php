<?php

namespace App\Http\Controllers;

use App\Models\DaftarMember;
use App\Models\PotonganMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * PC-003 (RPL.pdf): pendaftaran member online dari landing page.
 * Data member disimpan langsung ke tabel customer dengan kategori 'Member'.
 */
class DaftarMemberController extends Controller
{
    public function create(): View
    {
        $potongan = DaftarMember::ambilInfoPotonganMember();

        return view('landing.member-form', compact('potongan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = DaftarMember::validasiData($request->all());
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = $validator->validated();

        // Aturan bisnis SRS: nomor WhatsApp belum terdaftar
        if (DaftarMember::nomorWhatsappTerdaftar(trim($data['no_whatsapp']))) {
            return back()->withInput()->withErrors([
                'no_whatsapp' => 'Nomor WhatsApp ini sudah terdaftar. Silakan hubungi Admin kami.',
            ]);
        }

        $idCustomer = DaftarMember::simpanMember(
            DaftarMember::buatDataMember($data, DaftarMember::ambilKategoriMember())
        );

        return redirect()
            ->route('daftar-member.berhasil', ['id' => $idCustomer])
            ->with('success', 'Pendaftaran member berhasil.');
    }

    public function berhasil(Request $request, int $id): View
    {
        $member = DaftarMember::findOrFail($id);
        $potongan = PotonganMember::aktifUntukNilai(PHP_INT_MAX);

        return view('landing.member-sukses', compact('member', 'potongan'));
    }
}
