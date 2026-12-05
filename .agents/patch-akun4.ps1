$f = 'app\Http\Controllers\AkunController.php'
$t = [System.IO.File]::ReadAllText($f)

$p1 = 'int \$id\): RedirectResponse\r?\n\s*\{\r?\n\s+\$akun = Akun::findOrFail\(\$id\);\r?\n'
$t = [regex]::Replace($t, $p1, { param($m)
    $m.Value + '        $selfEdit = $akun->id_akun === Auth::id();' + "`n"
}, 1)

$guard = @'
        if ($selfEdit && ($validated['peran'] !== 'Owner' || $validated['status'] !== 'Aktif')) {
            return redirect()->route('akun.index')->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun yang sedang Anda gunakan.');
        }
        if ($akun->isOwner() && $validated['peran'] !== 'Owner'
            && Akun::where('peran', 'Owner')->where('status', 'Aktif')->where('id_akun', '!=', $akun->id_akun)->doesntExist()) {
            return redirect()->route('akun.index')->with('error', 'Minimal harus tersisa satu akun Owner aktif.');
        }
'@
$p2 = "Rule::in\(\['Aktif', 'Nonaktif'\]\)\],\r?\n(\s+)\]\);\r?\n\s+\`$akun->update\(\["
$p2 = 'Rule::in\(\[''Aktif'', ''Nonaktif''\]\)\],\r?\n(\s+)\]\);\r?\n\s+\$akun->update\(\['
$t = [regex]::Replace($t, $p2, { param($m)
    "Rule::in(['Aktif', 'Nonaktif'])],`n" + $m.Groups[1].Value + "]);`n" + $guard + "        " + '$akun->update(['
}, 1)

[System.IO.File]::WriteAllText($f, $t)
php -l $f
