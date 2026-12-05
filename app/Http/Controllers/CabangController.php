<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabangController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $cabangs = Cabang::withCount(['akun', 'pesanan'])
            ->when($q !== '', fn ($query) => $query->where('nama_cabang', 'like', "%{$q}%"))
            ->orderBy('id_cabang')
            ->paginate(25)
            ->withQueryString();

        return view('cabang.index', compact('cabangs', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_cabang' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_telp' => ['required', 'regex:/^[0-9]{10,15}$/'],
        ], [
            'no_telp.regex' => 'Nomor telepon cabang harus berupa 10-15 digit angka.',
        ]);

        Cabang::create([
            'nama_cabang' => $validated['nama_cabang'],
            'alamat' => $validated['alamat'],
            'no_telp' => $validated['no_telp'],
            'status_aktif' => true,
        ]);

        return redirect()->route('cabang.index')->with('success', 'Data cabang berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $cabang = Cabang::findOrFail($id);

        $validated = $request->validate([
            'nama_cabang' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_telp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $cabang->update([
            'nama_cabang' => $validated['nama_cabang'],
            'alamat' => $validated['alamat'],
            'no_telp' => $validated['no_telp'],
            'status_aktif' => $request->boolean('status_aktif', true),
        ]);

        return redirect()->route('cabang.index')->with('success', 'Data cabang berhasil diubah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $cabang = Cabang::withCount(['akun', 'pesanan'])->findOrFail($id);

        if ($cabang->akun_count > 0 || $cabang->pesanan_count > 0) {
            return redirect()->route('cabang.index')->with('error', 'Data tidak dapat dihapus karena cabang masih memiliki akun atau pesanan.');
        }

        $cabang->delete();

        return redirect()->route('cabang.index')->with('success', 'Data cabang berhasil dihapus.');
    }
}
