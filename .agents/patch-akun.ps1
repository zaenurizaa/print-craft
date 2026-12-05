$f = 'app\Http\Controllers\AkunController.php'
$t = Get-Content $f -Raw
function Replace-Both([string]$text, [string]$old, [string]$new) {
    if ($text.Contains($old)) { return $text.Replace($old, $new) }
    return $text.Replace($old.Replace("`n", "`r`n"), $new.Replace("`n", "`r`n"))
}

$old1 = "        if (`$akun->id_akun === Auth::id()) {`n            return redirect()->route('akun.index')->with('error', 'Data tidak dapat dihapus karena akun sedang dipakai login.');`n        }"
$new1 = "        if (`$akun->id_akun === Auth::id()) {`n            return redirect()->route('akun.index')->with('error', 'Data tidak dapat dihapus karena akun sedang dipakai login.');`n        }`n        if (`$akun->isOwner() && Akun::where('peran', 'Owner')->where('id_akun', '!=', `$akun->id_akun)->doesntExist()) {`n            return redirect()->route('akun.index')->with('error', 'Akun Owner terakhir tidak dapat dihapus.');`n        }"
$t = Replace-Both $t $old1 $new1

$old2 = "        `$akun = Akun::findOrFail(`$id);`n        `$validated = `$request->validate(["
$new2 = "        `$akun = Akun::findOrFail(`$id);`n        `$selfEdit = `$akun->id_akun === Auth::id();`n        `$validated = `$request->validate(["
$t = Replace-Both $t $old2 $new2

$old3 = "        ]);`n        `$akun->update([`n            'nama' => `$validated['nama'],"
$new3 = "        ]);`n        if (`$selfEdit && (`$validated['peran'] !== 'Owner' || `$validated['status'] !== 'Aktif')) {`n            return redirect()->route('akun.index')->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun yang sedang Anda gunakan.');`n        }`n        if (`$akun->isOwner() && `$validated['peran'] !== 'Owner'`n            && Akun::where('peran', 'Owner')->where('status', 'Aktif')->where('id_akun', '!=', `$akun->id_akun)->doesntExist()) {`n            return redirect()->route('akun.index')->with('error', 'Minimal harus tersisa satu akun Owner aktif.');`n        }`n        `$akun->update([`n            'nama' => `$validated['nama'],"
$t = Replace-Both $t $old3 $new3

Set-Content $f $t -NoNewline
php -l $f
