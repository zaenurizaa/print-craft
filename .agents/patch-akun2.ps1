$f = 'app\Http\Controllers\AkunController.php'
$t = [System.IO.File]::ReadAllText($f)

# 1. selfEdit flag in update()
$t = $t -replace "(public function update\(Request \$request, int \$id\): RedirectResponse\r?\n\{\r?\n\s+\$akun = Akun::findOrFail\(\$id\);)",
    { param($m) $m.Groups[1].Value + "`n        `$selfEdit = `$akun->id_akun === Auth::id();" }

# 2. guards after validate (before $akun->update)
$guard = @'
        ]);
        if ($selfEdit && ($validated['peran'] !== 'Owner' || $validated['status'] !== 'Aktif')) {
            return redirect()->route('akun.index')->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun yang sedang Anda gunakan.');
        }
        if ($akun->isOwner() && $validated['peran'] !== 'Owner'
            && Akun::where('peran', 'Owner')->where('status', 'Aktif')->where('id_akun', '!=', $akun->id_akun)->doesntExist()) {
            return redirect()->route('akun.index')->with('error', 'Minimal harus tersisa satu akun Owner aktif.');
        }
        $akun->update([
'@
$t = [regex]::Replace($t, "        \]\);\r?\n\s+\$akun->update\(\[", $guard.TrimEnd() + "`n", 'Singleline')

[System.IO.File]::WriteAllText($f, $t)
php -l $f
