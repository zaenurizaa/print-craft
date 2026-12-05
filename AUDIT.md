# Audit PrintCraft — Kepatuhan SRS (RPL) + TPDB + Ponitail

Basis: RPL.pdf (SRS), TPDB.pdf (desain DB), MPTI.pdf (manajemen proyek).
Asumsi beban: tim kecil Duta Media (Owner + 2-3 Admin), ≤20 pengguna aktif.

## A. Melenceng dari dokumen (Wajib diperbaiki)

1. **Landing page & pendaftaran member tidak ada** (PC-003). `GET /` redirect ke login; catatan di routes menyebut "ditunda". SRS mewajibkan landing publik (profil, katalog bahan & sablon, kalkulator estimasi mandiri, tombol Daftar Member) + `GET/POST /daftar-member` + `/daftar-member/berhasil` + model `DaftarMember` (sudah ada, tidak terpakai).
2. **Halaman lupa password 500** — route `password.request` memanggil view `auth.forgot-password` yang tidak ada.
3. **Tautan reset password tidak dikirim** — `AuthController::sendResetLink` hanya `logger()->info`. SRS: kirim email SMTP. Config `services.whatsapp` / `services.email_api` yang dibaca `kirimInvoice` juga tidak ada di `config/services.php`.
4. **Master data tanpa fungsi Ubah untuk Ukuran & Potongan member** — SRS PC-002: tambah/ubah/hapus/cari. `updateUkuran`/`updatePotongan` dan route-nya tidak ada.
5. **Rekap keuangan tanpa pengeluaran pengadaan** (D14 TPDB) — Laporan hanya omzet/piutang/estimasi HPP; biaya pembelian kaos (pengadaan) tidak masuk.
6. **Pengadaan dibatasi 1 PO per pesanan** — TPDB: relasi 1..N; pesanan bisa dibeli sebagian dari beberapa pemasok.
7. **Invoice tidak mengecek kelengkapan data customer** — alur alternatif SRS PC-005: data customer belum lengkap → pesan, jangan buat.
8. **Tailwind via CDN** (`cdn.tailwindcss.com`) padahal pipeline Vite + Tailwind 4 sudah ada — CDN hanya untuk dev, dan blok `tailwind.config` inline ikut hilang di build. Font Manrope (judul, SRS 5.1.1) tidak dipakai sama sekali; `app.css` malah menyebut "Instrument Sans".
9. **Dimensi UI melenceng dari SRS 5.1.1** — sidebar 240px (harus 256px), header 56px (harus 64px), toast bukan #0F172A.

## B. Bug / risiko (Should fix)

10. **Owner bisa mengedit peran/status akunnya sendiri** → bisa mengunci diri keluar dari sistem; tidak ada proteksi akun Owner terakhir.
11. **Dashboard SQL `"Selesai"` pakai kutip ganda** — berbahaya bila ANSI_QUOTES aktif / pindah DB; pakai parameter/`'Selesai'`.
12. **`biaya_setting_afdruk` = 100000 hardcoded** di ModelKalkulator — konstanta biaya tidak terdokumentasi dan tidak bisa diatur Owner.
13. **`welcome.blade.php` mati** — tidak direferensin route mana pun.

## C. Slop UI (unslop)

14. Judul dashboard "Halo, {nama}" — greeting headline; seharusnya konteks (periode/cabang).
15. Keycap "⌘K" palsu di search (tidak ada handler, dan Windows).
16. `animate-pulse` di status dot, komentar "clone Tend" di seluruh layout, badge nomor tak terpakai.
17. Label uppercase + tracking-widest di sidebar, ikon berwarna-warni di stat cards (harus quiet chrome; warna hanya di momen).
18. Banyak nilai spacing off-grid (pt-1.5, gap-2.5, h-9 → 36px ok tapi campur dengan 10px).

## D. Tidak dikerjakan (disengaja, dicatat)

- Audit log (NFR-14): TPDB tidak menyediakan tabelnya — keputusan desain, bukan kelalaian implementasi.
- `harga_beli_kaos` tanpa `id_ukuran`: mengikuti struktur tabel 5b (acuan TPDB).
- Status pembayaran awal: implementasi paksa DP ≥50% saat buat pesanan (C10), jadi 'Belum Bayar' hanya transien.

## Verdict
Fitur inti (PC-001/002/004/005/006) sudah solid dan dekat dengan SRS; yang bolong adalah PC-003 publik, beberapa alur alternatif, dan build frontend. Perbaiki A.1–A.9 dulu, lalu B, lalu passes unslop C.

Lean: -1 view mati, -CDN, +Vite build. Tidak menambah dependensi baru.
