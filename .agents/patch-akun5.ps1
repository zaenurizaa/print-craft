$f = 'app\Http\Controllers\AkunController.php'
$t = [System.IO.File]::ReadAllText($f)

# Fix joined guard/update brace
$t = $t.Replace("        }        `$akun->update([", "        }`n`n        `$akun->update([")

# Insert $selfEdit in update() (after its findOrFail + blank line)
$pUpdate = '(public function update\(Request \$request, int \$id\): RedirectResponse\r?\n\s*\{\r?\n\s+\$akun = Akun::findOrFail\(\$id\);\r?\n)'
$t = [regex]::Replace($t, $pUpdate, { param($m) $m.Value + '        $selfEdit = $akun->id_akun === Auth::id();' + "`n" }, 1)

# Remove the stray $selfEdit lines that landed in resetPassword/destroy
$t = [regex]::Replace($t, '\r?\n\s+\$selfEdit = \$akun->id_akun === Auth::id\(\);\r?\n(?=\s+\$validated|\s+if)', "`n", 'Singleline')

[System.IO.File]::WriteAllText($f, $t)
php -l $f
