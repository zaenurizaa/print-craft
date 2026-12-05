# Ekstraksi Kebutuhan Basis Data — PrintCraft (TPDB)

Sumber: `TPDB.txt` (teks hasil ekstraksi dokumen Ujian Tengah Semester Proyek Digital Bisnis, 64 halaman).
Tim: Ahmad Zaenuri Zafa Muzaky, Rezza Alfat Harya Sambada, Nailah Putri Alidya. Prodi S1 Sistem Informasi, Universitas Amikom Yogyakarta, 2026. Dosen: Donni Prabowo, S.Kom., M.Kom.

> **Catatan keterbacaan:** Seluruh teks sumber terbaca lengkap, KECUALI gambar/diagram (Use Case, Class, Sequence, ERD) yang dalam file teks hanya tersedia sebagai keterangan gambar tanpa isi visual. Struktur tabel berikut diekstraksi dari "5. Pemodelan Database → b. Struktur Tabel". Diagram ERD (Gambar 18) hanya dideskripsikan naratif, sehingga kardinalitas di bagian 3 direkonstruksi dari deskripsi naratif + struktur tabel + class diagram.

---

## 1. Kamus Data Lengkap

Konvensi: PK = Primary Key, FK = Foreign Key. Relasi ditulis sebagai `tabel_anak.kolom -> tabel_induk.kolom (1..N)`.

### 1.1 Tabel `cabang`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_cabang | int | - | NOT NULL | - | PK |
| nama_cabang | varchar | 100 | NOT NULL | - | Nama unit cabang |
| alamat | text | - | NOT NULL | - | Alamat lengkap cabang |
| no_telp | varchar | 20 | NOT NULL | - | Nomor telepon cabang |

Status aktif cabang disebut di Class Diagram (atribut `status_aktif` pada class Cabang, Gambar 4) tetapi TIDAK muncul pada struktur tabel `cabang` di bagian 5b — kemungkinan kelalaian dokumen; perlu keputusan saat migrasi.

**Relasi:** `akun.id_cabang -> cabang.id_cabang` (1 cabang : N akun); `pesanan.id_cabang -> cabang.id_cabang` (1 cabang : N pesanan).

### 1.2 Tabel `akun`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_akun | int | - | NOT NULL | - | PK |
| nama | varchar | 100 | NOT NULL | - | Nama lengkap petugas |
| email | varchar | 100 | NOT NULL | - | Email login petugas |
| username | varchar | 50 | NOT NULL | - | Username login |
| password_hash | varchar | 255 | NOT NULL | - | Hash bcrypt sandi |
| peran | enum('owner','admin') | - | NOT NULL | - | Peran akses |
| id_cabang | int | - | NULL | - | FK -> cabang.id_cabang (NULL untuk Owner) |
| status | enum('Aktif','Nonaktif') | - | NOT NULL | - | Status akun |

Catatan: use case Akun menyebut operasi "reset password" dan pencarian; struktur tabel tidak memuat kolom reset token (dikelola via alur lupa password, bukan kolom permanen).

**Aturan akses (dari FR-04/NFR-07):** Owner melihat semua cabang; Admin hanya cabangnya (id_cabang Admin = cabang pesanan).

### 1.3 Tabel `customer`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_customer | int | - | NOT NULL | - | PK |
| nama | varchar | 100 | NOT NULL | - | Nama pemesan |
| no_whatsapp | varchar | 20 | NOT NULL | - | Nomor WhatsApp |
| email | varchar | 100 | NULL | - | Email pemesan |
| alamat | text | - | NULL | - | Alamat pengiriman lengkap |
| kategori | enum('Member','Non-Member') | - | NOT NULL | 'Non-Member' | Kategori keanggotaan |

Class Diagram Landing Page menyebut `id_kategori_customer` (FK ke KategoriCustomer) pada DaftarMember, sedangkan struktur tabel memakai enum `kategori` — dua representasi yang tidak konsisten; enum pada struktur tabel 5b adalah acuan utama dokumen.

**Relasi:** `pesanan.id_customer -> customer.id_customer` (1 customer : N pesanan, "0..*" di class diagram — customer boleh belum punya pesanan).

### 1.4 Tabel `bahan`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_bahan | int | - | NOT NULL | - | PK |
| nama_bahan | varchar | 100 | NOT NULL | - | Contoh nilai: Cotton Combed 30s, 24s, dll. |
| gramasi | varchar | 50 | NULL | - | Ketebalan kain (gsm) |

**Relasi:** `harga_beli_kaos.id_bahan -> bahan.id_bahan` (1 bahan : N harga beli); `pesanan.id_bahan -> bahan.id_bahan` (1 bahan : N pesanan).

### 1.5 Tabel `ukuran`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_ukuran | int | - | NOT NULL | - | PK |
| nama_ukuran | varchar | 20 | NOT NULL | - | S, M, L, XL, XXL, 3XL |
| biaya_tambahan | int | - | NOT NULL | 0 | Surcharge ukuran besar (Rp) |

**Relasi:** `harga_beli_kaos` mengacu bahan+ukuran (class diagram: Bahan dan Ukuran masing-masing 1..* ke HargaBeliKaos); `pesanan.id_ukuran -> ukuran.id_ukuran` (1 ukuran : N pesanan).

### 1.6 Tabel `jenis_sablon`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_jenis_sablon | int | - | NOT NULL | - | PK |
| nama_sablon | varchar | 100 | NOT NULL | - | Plastisol, DTF, Discharge |
| area_cetak | varchar | 50 | NULL | - | A3, A4, Logo Dada |
| tarif | int | - | NOT NULL | - | Tarif sablon per pcs (Rp) |

**Relasi:** `pesanan.id_jenis_sablon -> jenis_sablon.id_jenis_sablon` (1 jenis : N pesanan).

### 1.7 Tabel `harga_beli_kaos` (harga vendor)

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_harga_beli | int | - | NOT NULL | - | PK |
| id_bahan | int | - | NOT NULL | - | FK -> bahan.id_bahan |
| nilai_harga | int | - | NOT NULL | - | Harga modal beli kaos polos (Rp) |
| tanggal_mulai | date | - | NOT NULL | - | Tanggal mulai berlaku |
| tanggal_akhir | date | - | NULL | - | Batas berlaku (NULL = aktif terus) |

Struktur tabel hanya memuat FK `id_bahan`; class diagram menyatakan HargaBeliKaos terhubung ke Bahan DAN Ukuran. Kemungkinan kolom `id_ukuran` hilang dari struktur tabel — **inkonsistensi dokumen**, perlu keputusan (lihat bagian 6, isu terbuka).

**Relasi:** `pengadaan_kaos.id_harga_beli -> harga_beli_kaos.id_harga_beli` (1 harga : N pengadaan). Riwayat harga dipertahankan lewat baris periode (tanggal_mulai/tanggal_akhir), mendukung FR-08 dan strategi ST2.

### 1.8 Tabel `potongan_member`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_potongan | int | - | NOT NULL | - | PK |
| batas_min_nilai_pesanan | int | - | NOT NULL | - | Minimal transaksi (Rp) |
| persentase_potongan | int | - | NOT NULL | - | Diskon (%), mis. 5 |
| tanggal_mulai | date | - | NOT NULL | - | Tanggal mulai berlaku |
| tanggal_akhir | date | - | NULL | - | Batas berlaku (NULL = aktif terus) |

Digunakan oleh FR-32 (Owner mengatur tabel potongan) dan FR-33 (potongan dihitung otomatis berdasar nilai pesanan). Nilai default/awal BELUM ditetapkan (W7: "belum disetujui mitra").

### 1.9 Tabel `pesanan` (tabel inti transaksi)

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_pesanan | int | - | NOT NULL | - | PK |
| nomor_pesanan | varchar | 30 | NOT NULL | - | Kode transaksi unik (format ORD-2026-101) |
| id_customer | int | - | NOT NULL | - | FK -> customer.id_customer |
| id_cabang | int | - | NOT NULL | - | FK -> cabang.id_cabang |
| id_bahan | int | - | NOT NULL | - | FK -> bahan.id_bahan |
| id_ukuran | int | - | NOT NULL | - | FK -> ukuran.id_ukuran |
| id_jenis_sablon | int | - | NOT NULL | - | FK -> jenis_sablon.id_jenis_sablon |
| titik_sablon | int | - | NOT NULL | 1 | Jumlah titik cetak (depan/belakang) |
| jumlah | int | - | NOT NULL | - | Jumlah pesanan (minimal 12 pcs) |
| harga_dasar | int | - | NOT NULL | - | Total HPP produksi (Rp) |
| margin_persen | int | - | NOT NULL | 30 | Margin keuntungan (%) |
| potongan | int | - | NOT NULL | 0 | Nominal potongan member (Rp) |
| total_harga | int | - | NOT NULL | - | Total tagihan akhir (Rp) |
| tanggal_pesan | date | - | NOT NULL | - | Tanggal pesanan masuk |
| deadline | date | - | NOT NULL | - | Batas waktu pengerjaan |
| status_pesanan | enum | - | NOT NULL | 'Menunggu Bahan' | Nilai: Menunggu Bahan, Produksi Sablon, Selesai Sablon, Siap Diambil, Selesai |
| status_pembayaran | enum | - | NOT NULL | 'DP 50%' | Nilai: Belum Bayar, DP 50%, Lunas |

Catatan:
- `status_pembayaran` default 'DP 50%' tercatat begitu di tabel 5b, tetapi logika bisnis (DP minimal 50% saat pesanan dibuat, sequence diagram Pesanan) menyiratkan pesanan baru lebih mungkin berstatus 'Belum Bayar'. **Default ini patut dikonfirmasi** — lihat bagian 6.
- Class Diagram Pesanan (Gambar 10) menyebut atribut tambahan: `catatan_desain`, `total_biaya`, `sisa_tagihan`. Struktur tabel 5b memakai `total_harga` dan TIDAK memuat `catatan_desain`/`sisa_tagihan` (piutang = turunan, lihat bagian 4).

**Relasi:**
- `pembayaran.id_pesanan -> pesanan.id_pesanan` (1 pesanan : N pembayaran)
- `invoice.id_pesanan -> pesanan.id_pesanan` (1 pesanan : N invoice; praktis 1..1, lihat bagian 2)
- `pengadaan_kaos.id_pesanan -> pesanan.id_pesanan` (1 pesanan : N pengadaan)

### 1.10 Tabel `pembayaran`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_pembayaran | int | - | NOT NULL | - | PK |
| id_pesanan | int | - | NOT NULL | - | FK -> pesanan.id_pesanan |
| jenis_pembayaran | enum('DP 50%','Pelunasan') | - | NOT NULL | - | Jenis setoran |
| metode_pembayaran | varchar | 50 | NOT NULL | 'Tunai' | Tunai/Cash, Transfer Bank, QRIS, dll. |
| nominal | int | - | NOT NULL | - | Nominal uang diterima (Rp) |
| tanggal_bayar | datetime | - | NOT NULL | CURRENT_TIMESTAMP | Waktu kasir mencatat |

### 1.11 Tabel `pengadaan_kaos` (PO vendor)

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_pengadaan | int | - | NOT NULL | - | PK |
| nomor_po | varchar | 30 | NOT NULL | - | Nomor PO (format PO-2026-088) |
| id_pesanan | int | - | NOT NULL | - | FK -> pesanan.id_pesanan |
| id_harga_beli | int | - | NOT NULL | - | FK -> harga_beli_kaos.id_harga_beli |
| pemasok | varchar | 100 | NOT NULL | - | Nama toko/vendor supplier polos |
| jumlah | int | - | NOT NULL | - | Jumlah pcs kaos polos |
| tanggal_pengadaan | date | - | NOT NULL | - | Tanggal pemesanan |
| status_pengadaan | enum | - | NOT NULL | 'Dipesan ke Vendor' | Nilai: Dipesan ke Vendor, Dalam Pengiriman, Tiba di Cabang |

Catatan: use case deskripsi "Ubah status pengadaan" hanya menyebut dua pilihan (Dipesan/Diterima) di pilihan UI, sedangkan enum struktur tabel memuat tiga status — gunakan tiga status sesuai struktur tabel (juga sesuai Lean Canvas Solution #2).
Class Diagram Pengadaan (Gambar 5) memisahkan entitas `Vendor`, `PengadaanKaos` (nomor_po, total_pcs, biaya_pengadaan, status_pengiriman), dan `ItemPengadaan` (ukuran, gramasi 30s/24s, warna). Struktur tabel 5b MERATAKAN semuanya menjadi satu tabel `pengadaan_kaos` dengan kolom `pemasok` (teks bebas, tanpa tabel vendor) dan tanpa tabel item. **Inkonsistensi class diagram vs struktur tabel** — struktur tabel 5b adalah acuan skema, class diagram hanya konseptual.

### 1.12 Tabel `invoice`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_invoice | int | - | NOT NULL | - | PK |
| id_pesanan | int | - | NOT NULL | - | FK -> pesanan.id_pesanan |
| nomor_invoice | varchar | 30 | NOT NULL | - | Kode unik (format INV-2026-101, class diagram: INV-YYYY-XXX) |
| tanggal_invoice | date | - | NOT NULL | - | Tanggal penerbitan |
| file_pdf | varchar | 255 | NULL | NULL | Path berkas PDF A4 |

### 1.13 Tabel `pengiriman_invoice`

| Kolom | Tipe | Panjang | Null | Default | Keterangan |
|---|---|---|---|---|---|
| id_pengiriman | int | - | NOT NULL | - | PK |
| id_invoice | int | - | NOT NULL | - | FK -> invoice.id_invoice |
| channel | enum('WhatsApp','Email') | - | NOT NULL | - | Kanal kirim |
| tujuan | varchar | 100 | NOT NULL | - | Nomor WhatsApp atau email tujuan |
| status_kirim | enum('Pending','Terkirim','Gagal') | - | NOT NULL | 'Pending' | Status pengiriman |
| waktu_kirim | datetime | - | NULL | NULL | Waktu berhasil terkirim |

**Relasi:** `pengiriman_invoice.id_invoice -> invoice.id_invoice` (1 invoice : N pengiriman — satu invoice bisa dikirim via WhatsApp dan email, atau dikirim ulang saat gagal).

---

## 2. Aturan Integritas / Constraint Unik

Tidak ada bagian "constraint" eksplisit di dokumen; berikut constraint yang dapat ditarik dari struktur tabel, use case, dan aturan bisnis:

| # | Constraint | Dasar di dokumen |
|---|---|---|
| C1 | `nomor_pesanan` UNIQUE, format `ORD-YYYY-XXX` | Struktur tabel pesanan ("kode transaksi unik") |
| C2 | `nomor_invoice` UNIQUE, format `INV-YYYY-XXX` | Struktur tabel invoice + class diagram Invoice |
| C3 | `nomor_po` UNIQUE, format `PO-YYYY-XXX` | Struktur tabel pengadaan ("nomor PO (PO-2026-088)") |
| C4 | `akun.username` UNIQUE (use case: "username sudah dipakai" → pesan error) | Use case Akun — tambah/ubah |
| C5 | `akun.email` unik per akun (implied; email = kredensial login) | Struktur tabel akun |
| C6 | `customer.no_whatsapp` UNIQUE (use case member: "mengecek nomor WhatsApp belum terdaftar" → error bila sudah ada) | Use case Daftar Member |
| C7 | `harga_beli_kaos`: satu bahan tidak boleh punya dua periode harga tumpang tindih (implied dari periode tanggal_mulai/tanggal_akhir; NULL = aktif) | Struktur tabel + strategi ST2 |
| C8 | `potongan_member`: batas_min_nilai_pesanan tidak tumpang tindih antar baris aktif (implied agar potongan bertingkat deterministik) | FR-32/FR-33 |
| C9 | `pesanan.jumlah >= 12` (minimal order 12 pcs) | Deskripsi produk + struktur tabel pesanan |
| C10 | DP (pembayaran pertama, jenis 'DP 50%') `nominal >= 50% × total_harga` sebelum pesanan diproses | Deskripsi produk + Sequence Diagram Pesanan |
| C11 | Total pembayaran tidak boleh melebihi `total_harga` (use case: "jika nominal melebihi total harga → pesan error") | Use case Catat pembayaran |
| C12 | `margin_persen` minimal 30% (margin terkunci 30% untuk admin cabang) | Lean Canvas Solution #1 |
| C13 | Penghapusan terlarang bila masih ada referensi: cabang yang masih memiliki akun/pesanan tidak boleh dihapus; customer yang masih memiliki pesanan tidak boleh dihapus; data master yang masih dipakai pesanan tidak boleh dihapus; akun yang sedang login tidak boleh dihapus | Use case Akun, Cabang, Master Data, Customer |
| C14 | `akun.id_cabang` NULL hanya untuk peran owner (owner lintas cabang) | Struktur tabel akun |
| C15 | Nominal `pembayaran` > 0, valid (use case: validasi nominal) | Use case Catat pembayaran |

---

## 3. Relasi ERD (Deskripsi Tekstual)

Rekonstruksi dari narasi Gambar 18 + struktur tabel + class diagram:

| Induk (1) | Anak (N) | Kardinalitas | Kolom penghubung |
|---|---|---|---|
| cabang | akun | 1..N (satu cabang membayangi banyak akun admin; akun owner tanpa cabang) | akun.id_cabang |
| cabang | pesanan | 1..N (pesanan tercatat di satu cabang) | pesanan.id_cabang |
| customer | pesanan | 1..N (class diagram: 0..* — customer boleh tanpa pesanan, terutama member baru dari landing page) | pesanan.id_customer |
| bahan | harga_beli_kaos | 1..N (riwayat harga per bahan) | harga_beli_kaos.id_bahan |
| ukuran | harga_beli_kaos | 1..N (menurut class diagram; lihat isu terbuka #1) | (harga_beli_kaos.id_ukuran — tidak ada di struktur 5b) |
| bahan | pesanan | 1..N | pesanan.id_bahan |
| ukuran | pesanan | 1..N | pesanan.id_ukuran |
| jenis_sablon | pesanan | 1..N | pesanan.id_jenis_sablon |
| pesanan | pembayaran | 1..N (DP + pelunasan, bisa beberapa mutasi) | pembayaran.id_pesanan |
| pesanan | invoice | 1..N pada skema; secara bisnis 1..1 (satu invoice per pesanan, penerbitan ulang menghasilkan catatan baru) | invoice.id_pesanan |
| invoice | pengiriman_invoice | 1..N (WhatsApp, email, kirim ulang) | pengiriman_invoice.id_invoice |
| pesanan | pengadaan_kaos | 1..N (pengadaan tercatat per pesanan; class diagram Pengadaan: PengadaanKaos 1..1..* ItemPengadaan, diratakan di 5b) | pengadaan_kaos.id_pesanan |
| harga_beli_kaos | pengadaan_kaos | 1..N (harga beli yang dipakai saat PO) | pengadaan_kaos.id_harga_beli |
| potongan_member | (pesanan.potongan) | relasi logis, bukan FK: potongan dihitung dari tier aktif saat transaksi | tidak ada kolom FK; nilai nominal disimpan di pesanan.potongan |

Entitas yang muncul di class diagram tetapi TIDAK ada sebagai tabel di struktur 5b: `vendor` (diratakan ke kolom `pengadaan_kaos.pemasok`), `item_pengadaan` (diratakan), `kategori_customer` (diratakan ke enum `customer.kategori`), `pengiriman`/`delivery` lainnya tidak disebut.

---

## 4. Trigger / Prosedur Tersimpan / Aturan Turunan

**Dokumen sumber TIDAK memuat definisi trigger atau stored procedure apa pun** (tidak ada bagian trigger/PL-SQL di teks). Berikut aturan turunan (derived) yang tersirat dan wajib dijamin di level aplikasi (Laravel) atau trigger:

| # | Aturan turunan | Sumber |
|---|---|---|
| D1 | **Piutang / sisa tagihan** = `total_harga − SUM(pembayaran.nominal per id_pesanan)`. Tidak disimpan sebagai kolom di 5b (class diagram menyebut `sisa_tagihan` — computed). FR-15. | FR-15, class diagram Pesanan |
| D2 | **status_pembayaran otomatis**: 'Belum Bayar' (belum ada pembayaran), 'DP 50%' (ada DP < total), 'Lunas' (total pembayaran ≥ total_harga). | FR-14, use case pembayaran |
| D3 | **Harga dasar (HPP)** dihitung dari: harga beli kaos (bahan+ukuran) + biaya_tambahan ukuran + (tarif sablon × titik_sablon) × jumlah. Rumus eksplisit TIDAK ditulis di dokumen; komponen tersirat dari FR-09/FR-10 dan master data. | FR-09, FR-10, kalkulator |
| D4 | **total_harga** = `harga_dasar × (1 + margin_persen/100) − potongan`. Rumus eksplisit tidak ditulis; disimpulkan dari kolom harga_dasar, margin_persen, potongan, total_harga. | Struktur tabel pesanan |
| D5 | **Potongan member**: `pesanan.potongan` = persentase dari tier `potongan_member` aktif yang batas_min_nilai_pesanan-nya ≤ total (setelah margin), hanya bila `customer.kategori = 'Member'`. | FR-33, Lean Canvas |
| D6 | **Harga beli kaos aktif**: ambil baris `harga_beli_kaos` dengan tanggal_mulai ≤ hari ini < tanggal_akhir (atau NULL). | Struktur tabel harga_beli_kaos |
| D7 | **Status pesanan 'Menunggu Bahan'** bertahan sampai pengadaan terkait berstatus 'Tiba di Cabang', lalu boleh pindah ke 'Produksi Sablon'. (Tersirat dari urutan enum status + alur pengadaan.) | Enum status + FR-18..FR-21 |
| D8 | **Nomor dokumen otomatis**: ORD-YYYY-XXX (pesanan), PO-YYYY-XXX (pengadaan), INV-YYYY-XXX (invoice) — increment per tahun. | Format di struktur tabel & class diagram |
| D9 | **Audit trail**: setiap perubahan/penghapusan transaksi meninggalkan jejak (NFR-14). Tidak ada tabel audit_log di 5b — harus ditambahkan bila NFR-14 diterapkan penuh. | NFR-14 |
| D10 | **Validasi pesanan dari estimasi**: kalkulator "simpan estimasi menjadi pesanan" (FR-11) — pesanan dapat dibuat dari data estimasi kalkulator. | FR-11 |
| D11 | **Kuantitas pengadaan** idealnya = jumlah kaos polos kebutuhan pesanan (FR-18: "catat kebutuhan kaos untuk setiap pesanan"). | FR-18 |
| D12 | **Filter data per cabang**: Admin hanya melihat/mengubah data cabangnya (session branching); Owner semua cabang. | FR-04, NFR-07, class diagram dashboard |
| D13 | **WOP menyembunyikan nominal**: dokumen WOP (dihasilkan dari data pesanan) tidak memuat harga/biaya — aturan tampilan dokumen, bukan DB, tapi memengaruhi desain endpoint. | NFR-07, class diagram Invoice/WOP |
| D14 | **Kalkulasi laporan**: rekap penjualan = SUM total_harga; piutang = D1 per cabang/bulan; pengeluaran termasuk pembelian kaos (dari pengadaan: jumlah × nilai harga beli). | FR-26..FR-28, class diagram dashboard |

---

## 5. Data Master Awal yang Diharuskan

Nilai-nilai berikut disebut eksplisit di dokumen (contoh pada kolom "Deskripsi" struktur tabel dan Lean Canvas/SWOT):

### bahan
- Cotton Combed 30s, Cotton Combed 24s ("30s, 24s, dll." — daftar terbuka, minimal dua itu)
- gramasi: 30s / 24s (dipakai juga di ItemPengadaan class diagram)

### ukuran
- S, M, L, XL, XXL, 3XL; biaya_tambahan default 0 (surcharge untuk ukuran besar; nilai nominal TIDAK didokumentasikan)

### jenis_sablon
- Plastisol, DTF, Discharge; area_cetak: A3, A4, Logo Dada; tarif per pcs (nominal TIDAK didokumentasikan — diserahkan ke Owner)

### harga_beli_kaos
- Tidak ada nilai awal; wajib diisi Owner/Admin dan diriwayatkan per periode (FR-08)

### potongan_member
- Nilai awal BELUM ditetapkan (W7: batas nilai pesanan dan persentase belum disetujui mitra; WT4: harus ditetapkan bersama mitra sebelum peluncuran, dengan batas maksimum dan masa berlaku). Contoh persentase yang muncul di dokumen: 5%.

### cabang
- Minimal 1 cabang (Duta Media sebagai pilot, punya beberapa cabang di Yogyakarta). Data cabang nyata tidak dirinci.

### akun
- Minimal 1 akun Owner (id_cabang NULL) + 1 akun Admin per cabang. Kredensial awal tidak didokumentasikan.

### Nilai default bawaan skema
- `ukuran.biaya_tambahan` = 0
- `pesanan.margin_persen` = 30
- `pesanan.potongan` = 0
- `pesanan.titik_sablon` = 1
- `pesanan.status_pesanan` = 'Menunggu Bahan'
- `pesanan.status_pembayaran` = 'DP 50%' (baca catatan isu #2)
- `pembayaran.metode_pembayaran` = 'Tunai'
- `pembayaran.tanggal_bayar` = CURRENT_TIMESTAMP
- `pengadaan_kaos.status_pengadaan` = 'Dipesan ke Vendor'
- `pengiriman_invoice.status_kirim` = 'Pending'
- `customer.kategori` = 'Non-Member'

---

## 6. Isu Terbuka / Inkonsistensi Dokumen (wajib diverifikasi terhadap migrasi)

1. **`harga_beli_kaos` tanpa `id_ukuran`** — class diagram menghubungkan Bahan DAN Ukuran ke HargaBeliKaos, tetapi struktur 5b hanya ber-FK ke bahan. Padahal harga beli kaos nyata bergantung kombinasi bahan+ukuran (FR-09 menyebut keduanya). Rekomendasi: tambahkan `id_ukuran` + unique (id_bahan, id_ukuran, periode).
2. **Default `status_pembayaran` = 'DP 50%'** di struktur tabel, padahal alur bisnis membolehkan pesanan baru 'Belum Bayar' (DP baru dibayar saat transaksi). Konfirmasi ke tim.
3. **`cabang.status_aktif`** ada di class diagram, tidak ada di struktur tabel. Gun case menyebut "nonaktifkan" akun (bukan cabang) — cabang hanya tambah/ubah/hapus. Kecil kemungkinan kolom ini diperlukan, tapi tercantum di class diagram.
4. **`pesanan.catatan_desain`** ada di class diagram, tidak ada di 5b. FR-13 tidak menyebut catatan desain eksplisit ("spesifikasi pesanan"). Opsional.
5. **Tabel vendor & item pengadaan** diratakan ke `pengadaan_kaos` (kolom teks `pemasok`, tanpa detail item ukuran/gramasi/warna). Bila FR-19 ("pemasok, jumlah, harga beli, tanggal") cukup, skema 5b memadai.
6. **Enum `customer.kategori`** vs class diagram `id_kategori_customer` → gunakan enum 5b (Member/Non-Member).
7. **Tabel potongan tier** belum berisi data dan belum disetujui mitra (W7/WT4) — migrasi harus memungkinkan Owner mengelolanya (FR-32).
8. **Audit log** (NFR-14) tidak punya tabel di 5b.
9. Dokumen tidak menyebut soft delete; use case menyebut penghapusan fisik dengan pemeriksaan referensi (C13).
10. Diagram ERD asli (Gambar 18) hanya tersedia sebagai gambar, tidak bisa dibaca dari teks; kardinalitas di bagian 3 direkonstruksi.
