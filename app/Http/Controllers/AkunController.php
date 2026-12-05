<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Cabang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $akuns = Akun::with('cabang:id_cabang,nama_cabang')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id_akun')
            ->paginate(25)
            ->withQueryString();

        $cabangs = Cabang::where('status_aktif', true)->orderBy('nama_cabang')->get();

        return view('akun.index', compact('akuns', 'cabangs', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\-\']+$/u'],
            'email' => ['required', 'email', 'max:100', 'unique:akun,email'],
            'username' => ['required', 'string', 'min:4', 'max:30', 'regex:/^[a-z0-9]+$/', 'unique:akun,username'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'peran' => ['required', Rule::in(['Owner', 'Admin'])],
            'id_cabang' => ['nullable', 'required_if:peran,Admin', 'exists:cabang,id_cabang'],
        ], [
            'nama.regex' => 'Nama lengkap hanya boleh berisi huruf.',
            'username.regex' => 'Username harus huruf kecil dan angka tanpa spasi (4-30 karakter).',
            'password.regex' => 'Password minimal 8 karakter kombinasi huruf dan angka.',
            'id_cabang.required_if' => 'Cabang penugasan wajib dipilih untuk Admin.',
        ]);

        Akun::create([
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'username' => strtolower($validated['username']),
            'password_hash' => Hash::make($validated['password']),
            'peran' => $validated['peran'],
            'id_cabang' => $validated['peran'] === 'Owner' ? null : $validated['id_cabang'],
            'status' => 'Aktif',
        ]);

        return redirect()->route('akun.index')->with('success', 'Data akun berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $akun = Akun::findOrFail($id);
        $selfEdit = $akun->id_akun === Auth::id();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\-\']+$/u'],
            'email' => ['required', 'email', 'max:100', Rule::unique('akun', 'email')->ignore($akun->id_akun, 'id_akun')],
            'username' => ['required', 'string', 'min:4', 'max:30', 'regex:/^[a-z0-9]+$/', Rule::unique('akun', 'username')->ignore($akun->id_akun, 'id_akun')],
            'peran' => ['required', Rule::in(['Owner', 'Admin'])],
            'id_cabang' => ['nullable', 'required_if:peran,Admin', 'exists:cabang,id_cabang'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ]);
        if ($selfEdit && ($validated['peran'] !== 'Owner' || $validated['status'] !== 'Aktif')) {
            return redirect()->route('akun.index')->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun yang sedang Anda gunakan.');
        }
        if ($akun->isOwner() && $validated['peran'] !== 'Owner'
            && Akun::where('peran', 'Owner')->where('status', 'Aktif')->where('id_akun', '!=', $akun->id_akun)->doesntExist()) {
            return redirect()->route('akun.index')->with('error', 'Minimal harus tersisa satu akun Owner aktif.');
        }

        $akun->update([
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'username' => strtolower($validated['username']),
            'peran' => $validated['peran'],
            'id_cabang' => $validated['peran'] === 'Owner' ? null : $validated['id_cabang'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('akun.index')->with('success', 'Data akun berhasil diubah.');
    }

    public function resetPassword(Request $request, int $id): RedirectResponse
    {
        $akun = Akun::findOrFail($id);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], [
            'password.regex' => 'Password baru harus minimal 8 karakter kombinasi huruf dan angka.',
        ]);

        $akun->update([
            'password_hash' => Hash::make($validated['password']),
        ]);

        return redirect()->route('akun.index')->with('success', "Password akun {$akun->username} berhasil direset.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $akun = Akun::findOrFail($id);

        if ($akun->id_akun === Auth::id()) {
            return redirect()->route('akun.index')->with('error', 'Data tidak dapat dihapus karena akun sedang dipakai login.');
        }
        if ($akun->isOwner() && Akun::where('peran', 'Owner')->where('id_akun', '!=', $akun->id_akun)->doesntExist()) {
            return redirect()->route('akun.index')->with('error', 'Akun Owner terakhir tidak dapat dihapus.');
        }

        $akun->delete();

        return redirect()->route('akun.index')->with('success', 'Data akun berhasil dihapus.');
    }
}
