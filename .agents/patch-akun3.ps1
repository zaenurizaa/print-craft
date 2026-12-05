$f = 'app\Http\Controllers\AkunController.php'
$t = [System.IO.File]::ReadAllText($f)

$pattern1 = 'public function update\(Request \$request, int \$id\): RedirectResponse\r?\n\{\r?\n(\s+)\$akun = Akun::findOrFail\(\$id\);'
$t = [regex]::Replace($t, $pattern1, { param($m)
    $m.Value + "`n" + $m.Groups[1].Value + '$selfEdit = $akun->id_akun === Auth::id();'
})

$guard = @'
        if ($selfEdit && ($validated['peran'] !== 'Owner' || $validated['status'] !== 'Aktif')) {
            return redirect()->route('akun.index')->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun yang sedang Anda gunakan.');
        }
        if ($akun->isOwner() && $validated['peran'] !== 'Owner'
            && Akun::where('peran', 'Owner')->where('status', 'Aktif')->where('id_akun', '!=', $akun->id_akun)->doesntExist()) {
            return redirect()->route('akun.index')->with('error', 'Minimal harus tersisa satu akun Owner aktif.');
        }
'@
$pattern2 = "        \]\);\r?\n(\s+)\$akun->update\(\["
$t = [regex]::Replace($t, $pattern2, { param($m)
    "        ]);`n" + $guard + $m.Groups[1].Value + '$akun->update(['
})

[System.IO.File]::WriteAllText($f, $t)
php -l $f
