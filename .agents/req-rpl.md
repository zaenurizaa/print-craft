# Ekstraksi Kebutuhan PrintCraft (dari RPL.txt / SRS)

> Sumber: `RPL.txt` (SRS PrintCraft, Universitas Amikom Yogyakarta, 2026, Ahmad Zaenuri Zafa Muzaky 24.12.3197 & Nailah Putri Alidya 24.12.3373, 50%/50%).
> Dokumen ini mengekstrak seluruh kebutuhan untuk verifikasi implementasi. Bagian yang tidak terbaca/tidak didokumentasikan di SRS ditandai eksplisit dengan **[TIDAK TERDOKUMENTASI]**.

Produk: **PrintCraft** — sistem manajemen internal dan kalkulator harga custom berbasis web untuk vendor konveksi & sablon **Duta Media**. Stack: PHP 8.3, Laravel 12 (MVC, Blade), MySQL 8.4 (database `printcraft_db`), Tailwind CSS via CDN, library `barryvdh/laravel-dompdf`. Basis data tunggal terpusat untuk seluruh cabang. Bahasa antarmuka: Indonesia. Tanpa aplikasi native, tanpa mode offline, tanpa pembayaran online.

---

## 1. Aktor dan Perannya

| Aktor | Jenis | Peran & Hak Akses |
|---|---|---|
| **Owner** | Internal (login) | Pemilik bisnis. Akses penuh seluruh fitur PC-001 s.d. PC-006 di **semua cabang**. Mengelola Akun, Cabang, Master Data. Melihat dashboard konsolidasi dan rekap penjualan/piutang/keuangan semua cabang, filter per cabang dan per bulan. Bisa mengatur margin keuntungan. Menerima reset password via email. |
| **Admin** | Internal (login) | Pengelola operasional harian. Hanya PC-001 Login, PC-002 **hanya kalkulator harga** (tidak boleh kelola master data; margin terkunci 30%), PC-003 s.d. PC-006 **hanya pada cabang yang ditugaskan**. Mencatat pesanan, pembayaran/piutang, pengadaan kaos, membuat/mengirim invoice, mencetak WOP, melihat dashboard & rekap cabangnya (filter hanya bulan, tidak bisa filter cabang). |
| **Customer** | Eksternal (TIDAK login) | Memesan produk via komunikasi dengan Admin (di luar sistem), mengakses **landing page publik** (PC-003), mendaftar member untuk mendapat potongan harga, menerima invoice PDF via WhatsApp dan/atau email. |
| **Sistem eksternal** | — | API WhatsApp pihak ketiga (kirim invoice PDF, JSON via HTTPS, timeout 10 detik); layanan email SMTP (kirim invoice dan tautan reset password). |

Relasi use case: seluruh fitur utama Owner/Admin punya `<<include>>` ke Login. Use case Landing Page & Daftar Member TIDAK include Login (Customer tanpa akun).

---

## 2. Kebutuhan Fungsional per Fitur (Use Case)

Fitur utama enam (kode PC-001…PC-006). PC-001 mencakup Login+Akun+Cabang; Landing Page & Daftar Member digabung ke PC-003 (member disimpan sebagai customer kategori Member).

### PC-001 — LOGIN

- **Nama**: Login | **Aktor**: Owner, Admin | **Prasyarat**: username & password aktif | **Post**: dashboard sesuai peran.
- **Alur utama (login pengguna)**: Aktor buka website → sistem tampilkan halaman login → isi username & password → klik login → sistem cek validitas → tampilkan dashboard sesuai peran.
- **Alternatif**: username/password salah → pesan error (maks. tampil dalam 1 detik).
- **Logout**: klik logout → konfirmasi logout → klik Ya → sesi diakhiri → halaman login. Alternatif: batal → kembali ke halaman terakhir.
- **Lupa password**: buka website → klik lupa password → halaman cek username → isi username → kirim → sistem cek username → kirim tautan reset ke email → pesan "tautan reset telah dikirim" → buka tautan → sistem periksa keabsahan tautan → halaman input password baru → isi password baru → klik ubah → validasi → simpan → konfirmasi ubah password.
  - Alternatif: (a) username tidak ditemukan → pesan netral "tautan reset telah dikirim" TANPA mengirim email (anti user-enumeration); (b) tautan tidak valid/kedaluwarsa → pesan, kembali ke login; (c) password baru tak sesuai ketentuan → pesan, kembali ke form password baru.
  - **Aturan bisnis**: tautan reset berlaku **60 menit**, sekali pakai. Rate limiting login: maks **5 kali gagal dalam 15 menit** → akun terkunci **15 menit**. Sesi berakhir saat logout; idle timeout **30 menit**. Password di-hash bcrypt (cost ≥ 10), tidak pernah ditampilkan ulang.

### PC-001 — AKUN (Owner saja)

- **Aktor**: Owner. **Prasyarat**: Owner login. **Post**: daftar akun diperbarui.
- **Tampil**: klik menu Akun → daftar akun. Alternatif: belum ada data → pesan "data belum tersedia".
- **Tambah**: klik Akun → klik Tambah → form → isi email, nama, username, password, peran, cabang → Simpan → validasi → simpan → daftar + pesan sukses. Alternatif: data tidak valid atau **username sudah dipakai** → pesan.
- **Ubah**: klik Ubah pada akun → form berisi data lama → ubah email/nama/username/peran/cabang → Simpan → validasi → simpan. Alternatif sama (validasi/username duplikat).
- **Hapus**: klik Hapus → konfirmasi → Ya → sistem **cek apakah akun sedang dipakai login** → hapus. Alternatif: batal → kembali; akun sedang login aktif → pesan "data tidak dapat dihapus".
- **Reset password akun**: klik Reset Password → form password baru → Simpan → validasi → simpan → konfirmasi. Alternatif: password tak sesuai ketentuan → pesan.
- **Cari**: isi nama atau username → Cari → daftar sesuai. Alternatif: tidak ditemukan → pesan.

### PC-001 — CABANG (Owner saja)

- **Tampil/CRUD/Cari** pola sama. Field: nama, alamat, nomor telepon.
- **Aturan hapus**: cek apakah cabang **masih memiliki akun atau pesanan** → jika ya, pesan "data tidak dapat dihapus".
- Cari berdasarkan nama.

### PC-002 — MASTER DATA dan KALKULATOR HARGA (Owner, Admin)

- **Aktor**: Owner (kelola master), Admin (hanya kalkulator). **Prasyarat**: login. **Post**: data master / hasil estimasi / pesanan baru.
- **Master data** (Owner): tampil (pilih kelompok data), tambah (nama + nilai/harga/tarif), ubah, hapus (cek apakah **data masih dipakai pada pesanan** → tolak jika ya), cari (nama).
- Kelompok master (5 tabel ternormalisasi): **bahan, ukuran, jenis_sablon, harga_beli_kaos, potongan_member**.
- **Hitung estimasi harga** (Owner & Admin): klik Kalkulator Harga → form → **pilih bahan, ukuran, jenis sablon, kategori customer; isi jumlah pesanan dan harga beli kaos** → Hitung → validasi → sistem hitung harga satuan & total berdasarkan data master → tampil hasil + rincian perhitungan. Alternatif: kolom belum terisi / jumlah tidak valid → pesan.
- **Simpan estimasi menjadi pesanan**: klik "Buat Pesanan" pada hasil estimasi → form pesanan berisi data estimasi → pilih customer + deadline → Simpan → validasi → simpan → daftar pesanan + pesan sukses. Alternatif: data tidak valid → pesan.
- **Arsitektur class**: `ModelMasterData.ambilTarifKomponen(id_bahan, id_ukuran, id_jenis_sablon)` mengambil tarif dasar bahan, biaya ukuran, tarif sablon, potongan member; `ModelKalkulator.validasiData(data)` (jumlah minimal 12 pcs) dan `hitungEstimasi(data, tarif_komponen)`; `KalkulatorHargaController.index()` dan `hitung(request)`; route `POST /kalkulator/hitung`.

#### RUMUS PERHITUNGAN HARGA (sebagaimana didokumentasikan)

Komponen yang disebut SRS terlibat dalam perhitungan:
1. **HPP kaos polos** — dari `harga_beli_kaos` (harga beli kaos diinput di form; riwayat harga di tabel).
2. **Biaya tambahan ukuran (surcharge ukuran jumbo)** — dari tabel `ukuran`.
3. **Biaya/tarif jasa sablon** — dari tabel `jenis_sablon` (teknik dan area sablon).
4. **Tarif dasar bahan kain** — dari tabel `bahan`.
5. **Margin keuntungan** — **30%**; **terkunci otomatis 30% untuk Admin cabang; dapat diatur oleh Owner**.
6. **Potongan member** — persentase dari tabel `potongan_member`, diterapkan bila kategori customer = Member; **berlaku minimal pemesanan 12 pcs**.
7. Estimasi = fungsi dari: `data = {id_bahan, id_ukuran, id_sablon, id_kategori_customer, jumlah_pesanan, harga_beli_kaos, margin_persen}` dan `tarif_komponen`; output: harga satuan, total, HPP, biaya sablon.

**[TIDAK TERDOKUMENTASI]**: SRS **tidak memuat rumus matematis eksplisit** (mis. "harga = (HPP + sablon + surcharge) × (1+margin) × (1−diskon)") — hanya daftar komponen dan konstanta di atas (margin 30%, minimal 12 pcs, DP 50%). Rumus persis berada dalam `ModelKalkulator::hitungEstimasi(data, tarif_komponen)` dan harus diverifikasi dari implementasi/konsep proyek. Konstanta yang eksplisit: **margin 30% (kunci untuk Admin)**, **minimal order 12 pcs**, **DP minimal 50%**, format pembulatan **Rupiah bulat tanpa sen**.

### PC-003 — PESANAN dan DATA CUSTOMER (Owner, Admin; Admin hanya cabangnya)

- **Tampil pesanan**: klik menu Pesanan → daftar. Alternatif: kosong → pesan.
- **Tambah pesanan**: klik Tambah → form → **pilih customer, isi spesifikasi pesanan, total harga, deadline** → Simpan → validasi → simpan. Nomor pesanan otomatis **ORD-YYYY-XXX** (unik).
- **Ubah pesanan**: form data lama → ubah → simpan.
- **Hapus pesanan**: konfirmasi → Ya → **cek apakah pesanan memiliki data terkait** (pengadaan/invoice/pembayaran) → jika ya, "data tidak dapat dihapus".
- **Catat pembayaran**: klik Pembayaran → form → **pilih status DP atau Lunas + nominal dibayar** → Simpan → validasi nominal → simpan pembayaran & hitung sisa piutang → tampil detail pesanan. Alternatif: **nominal melebihi total harga** atau tidak valid → pesan.
- **Cari & filter pesanan**: isi nama customer ATAU pilih status pembayaran dan deadline → Cari → daftar sesuai.
- **Data customer**: tampil, tambah (nama, nomor WhatsApp, email, alamat, kategori Member/Non-Member), ubah, hapus (cek **customer masih memiliki pesanan** → tolak), cari (nama atau nomor WhatsApp).

### PC-003 — LANDING PAGE dan DAFTAR MEMBER (Customer, tanpa login)

- **Tampil landing page**: buka landing page → tampil. Tidak ada alur alternatif. Landing page memuat: profil konveksi, katalog bahan kain dan sablon, kalkulator estimasi mandiri, tombol "Daftar Member Online". Statis — Controller tidak memanggil Model.
- **Daftar member**: buka landing page → klik tombol Daftar Member → form (nama, nomor WhatsApp, email, alamat) → klik Daftar → **validasi data + cek nomor WhatsApp belum terdaftar** → simpan data member → konfirmasi sukses + informasi potongan harga. Alternatif: data tidak valid / nomor sudah terdaftar → pesan, kembali ke form.
- **Aturan bisnis**: data member disimpan **langsung ke tabel `customer` dengan kategori 'Member'**; info persentase potongan & masa berlaku dibaca dari tabel `potongan_member`. Tidak ada tabel/model LandingPage. Routes: `GET /`, `GET /daftar-member`, `POST /daftar-member`, `GET /daftar-member/berhasil`.

### PC-004 — PENGADAAN KAOS (Owner, Admin; Admin cabangnya)

- **Prasyarat**: login **dan data pesanan sudah tercatat**.
- **Tampil/CRUD**: field form = **pilih pesanan, pemasok, jumlah, harga beli, tanggal beli**.
- **Hapus**: konfirmasi → Ya → hapus (tanpa cek relasi tambahan).
- **Ubah status pengadaan**: klik Ubah Status → pilih **"Dipesan" atau "Diterima"** (di ketentuan data disebut juga: Dipesan ke Vendor, Dalam Pengiriman, Tiba di Cabang — **[CATATAN: dua daftar status berbeda antara use case (Dipesan/Diterima) dan ketentuan data (3 status)]**) → Simpan.
- **Cari** berdasarkan nomor pesanan. Nomor PO otomatis **PO-YYYY-XXX**.
- **Batasan**: hanya pencatatan pembelian kaos dari pihak ketiga per pesanan; **tidak mengelola stok gudang**, tidak memproses pemesanan langsung ke pemasok.

### PC-005 — INVOICE dan WOP (Owner, Admin; Admin cabangnya; Customer penerima invoice)

- **Prasyarat**: login dan data pesanan tersedia.
- **Tampil data invoice**: daftar pesanan beserta status invoice.
- **Buat invoice PDF**: pilih pesanan → Buat Invoice → **cek kelengkapan data customer** → buat PDF dari data pesanan → pratinjau. Alternatif: data customer belum lengkap → pesan. Nomor otomatis **INV-YYYY-XXX**.
- **Kirim invoice**: pilih pesanan → Kirim WhatsApp ATAU Kirim Email → kirim PDF ke nomor WhatsApp / email customer → **catat status pengiriman (terkirim/gagal)** → konfirmasi. Alternatif: gagal → pesan, bisa kirim ulang. Batas tunggu respons API **10 detik**; jika gagal/timeout sistem tidak hang, tampil status "Gagal", dan tersedia **unduh PDF manual** sebagai mitigasi.
- **Cetak WOP**: pilih pesanan → Cetak WOP → **cek kelengkapan data pesanan** → buat WOP **tanpa nominal harga** → pratinjau → klik Cetak → cetak. Nomor **WOP-YYYY-XXX**.
- **Cari** data invoice berdasarkan nomor pesanan.

#### Perbedaan Invoice vs WOP

| | Invoice | WOP (Work Order Print) |
|---|---|---|
| Kapan dibuat | Setelah pesanan tercatat & kesepakatan harga | Setelah pesanan tercatat, sebagai acuan **PIC produksi** |
| Isi | Rincian transaksi pesanan dan riwayat pembayaran | **TIDAK memuat nominal harga, total biaya, maupun rincian pembayaran** |
| Format | PDF A4, berformat INV-YYYY-XXX | PDF A4, WOP-YYYY-XXX |
| Distribusi | Dikirim ke customer via API WhatsApp dan/atau email SMTP; status pengiriman dicatat | Dicetak (internal) |
| Library | `barryvdh/laravel-dompdf`, target ≤5 detik/dokumen | sama |

### PC-006 — DASHBOARD dan REKAP LAPORAN (Owner, Admin)

- **Tampil ringkasan dashboard**: berisi **jumlah pesanan, total penjualan, total piutang, pesanan mendekati deadline**.
- **Tampil rekap laporan**: rekap **penjualan, piutang, dan keuangan**.
- **Filter laporan**: Owner → pilih **cabang + bulan**; Admin → hanya **bulan** (data cabang sendiri). Klik Tampilkan → laporan sesuai filter. Alternatif: tidak ada data → pesan.
- **Aturan akses**: Owner melihat semua cabang; Admin hanya cabangnya. Perubahan Admin langsung tersedia bagi Owner (DB terpusat).
- **[TIDAK TERDOKUMENTASI secara eksplisit]**: rincian kolom/baris tiap jenis laporan (penjualan vs keuangan) tidak dirinci; hanya disebut "rekap penjualan, piutang, dan keuangan". Deadline ≤ 3 hari diberi penanda oranye; piutang lewat deadline penanda merah.

---

## 3. Aturan Status, Alur, dan Akses

### Status pesanan
- Status pengerjaan pesanan "memilih otomatis dari tahapan workshop yang tersedia" — **[daftar nilai enum tahapan TIDAK dirinci di SRS]**.
- Deadline ≤ 3 hari → highlight oranye (bg-orange-50, text-orange-700).
- Deadline minimal **3 hari kerja** dari tanggal input.

### Status pembayaran (DP / Lunas / piutang)
- Sistem mencatat status pembayaran (DP atau Lunas) + sisa piutang; **tidak ada pembayaran online, tidak memverifikasi pembayaran otomatis**.
- **DP minimal 50%** dari total tagihan.
- Metode pembayaran pilihan: tunai, transfer bank, QRIS.
- Nominal kasir **tidak boleh melebihi sisa piutang**.
- Status otomatis Lunas saat **akumulasi pembayaran terpenuhi**.
- Badge: DP 50% amber (bg-amber-50/text-amber-700, #F59E0B), Lunas emerald (#10B981), piutang lewat deadline rose (#EF4444/#DC2626).

### Alur pengadaan kaos
Pesanan tercatat → tambah pengadaan (pilih pesanan, pemasok, jumlah, harga beli, tanggal beli) → status (Dipesan/Diterima per use case; Dipesan ke Vendor / Dalam Pengiriman / Tiba di Cabang per ketentuan data) → hanya pencatatan, tanpa manajemen stok gudang.

### Alur bisnis keseluruhan (paragraf 2.1)
Customer hubungi Admin (spesifikasi bahan, ukuran, sablon, jumlah, tenggat) → Admin hitung estimasi (dengan status member) → kesepakatan harga → pembayaran (DP/lunas) → Admin catat detail pesanan, status pembayaran, piutang, pembelian kaos pihak ketiga → cetak WOP (acuan PIC produksi) → buat invoice → kirim via WhatsApp dan/atau email. Owner memantau seluruh pesanan, piutang, transaksi semua cabang (audit).

### Aturan akses per cabang
- Admin hanya dapat **membaca dan mengubah data cabangnya** (middleware `auth`, `role:owner`, `role:admin`).
- Admin tidak melihat menu Akun, Cabang, Master Data; kalkulator dengan margin terkunci 30%.
- Dashboard/report: Owner semua cabang, Admin cabang sendiri.

---

## 4. Kebutuhan Non-Fungsional Penting

**Keamanan (5.1.2.3)**: bcrypt cost ≥ 10; RBAC middleware; CSRF token pada POST/PUT/DELETE; Eloquent ORM + PDO prepared statements (anti SQL injection); escaping Blade `{{ }}` (anti XSS); rate limiting login 5 gagal/15 menit → kunci 15 menit; HTTPS SSL/TLS (TLS 1.3); tautan reset 60 menit sekali pakai; sesi idle 30 menit; pesan netral anti enumerasi username.

**Performa (5.1.2.1)**: muat halaman 3–5 detik (koneksi ≥2 Mbps); kalkulator <2 detik (tujuan proses: estimasi dari 15 menit → <2 menit); error login ≤1 detik; PDF invoice/WOP ≤5 detik; API WhatsApp/email timeout 10 detik + fallback unduh manual; uptime 99%/bulan; ≥20 pengguna aktif bersamaan; rekap laporan ≤5 detik (indeks DB untuk >10.000 baris); paginasi Laravel maks. 25 baris/halaman.

**Space (5.1.2.2)**: hosting ≥10 GB SSD (3.2 menyebut juga 5 GB — **[CATATAN: nilai 5 GB (3.2c) vs 10 GB (5.1.2.2a) tidak konsisten]**); database ≥1 GB; RAM server ≥2 GB (rekomendasi 4 GB); bandwidth ≥100 GB/bulan, ≥10 Mbps.

**Usability (5.1.1)**: sidebar kiri 256 px, header 64 px sticky, pencarian global real-time; responsif 1440/1024 px desktop, 360 px mobile, target sentuh 44×44 px; warna tombol: utama Vibrant Violet #7C3AED (hover #6D28D9, rounded-xl, kanan bawah), sekunder border #E2E8F0 teks #334155, Hapus #DC2626 + konfirmasi, Kirim Invoice/Konfirmasi Pelunasan #16A34A; toast kanan atas latar #0F172A; error validasi merah #DC2626 di bawah input; font Manrope (judul), Inter (UI ≥14 px), JetBrains Mono (Rupiah & kode); format Rp bulat tanpa sen (Rp 1.250.000), tanggal DD-MM-YYYY; kode transaksi ORD/PO/INV/WOP-YYYY-XXX; PDF A4; loading indicator, pesan "data belum tersedia"/"tidak ditemukan"; navigasi keyboard + indikator fokus + label-input terhubung; badge member violet.

**Eksternal/lingkungan (3.x)**: browser Chrome/Firefox/Edge ≥100, Safari ≥15; PDF reader; hardware user dual-core 1,6 GHz, RAM 4 GB, 1366×768; Android 8+/iOS 13+; server: PHP 8.3, Laravel 12, MySQL 8.4, Composer; pengembangan: Laragon/Docker, VS Code, Draw.io, Figma.

**Komunikasi (3.4)**: HTTPS; JSON via HTTPS untuk API pihak ketiga; SMTP untuk email; data terpusat.

---

## 5. Validasi Input (5.2)

**Login**: username huruf+angka kecil semua, 4–30 karakter; password min 8 karakter kombinasi huruf dan angka; kecocokan username-password dengan database; maks 5 percobaan gagal beruntun.

**Akun**: nama lengkap huruf, maks 100 karakter; email format standar & unik; peran pilih (Owner/Admin); cabang pilih dari data; keunikan username & email.

**Cabang**: nama cabang huruf+angka maks 100 karakter; alamat teks deskriptif; nomor telepon 10–15 digit angka; validasi hapus cabang yang masih punya relasi pesanan aktif.

**Master data**: nama bahan/sablon huruf maks 100 karakter; tarif sablon & HPP bilangan bulat Rupiah; ukuran pilih otomatis (S, M, L, XL, XXL, 3XL); surcharge ukuran jumbo bilangan bulat Rupiah; potongan member angka persentase, minimal pemesanan 12 pcs.

**Kalkulator**: jumlah pesanan bilangan bulat **minimal 12 pcs**; bahan, teknik & area sablon pilih otomatis; status keanggotaan pilih reguler/member; margin terkunci 30% (Admin), atur Owner; kalkulasi HPP/margin/harga per pcs otomatis.

**Pesanan & customer**: nomor ORD-YYYY-XXX otomatis unik; nama customer maks 100 karakter; **nomor WhatsApp angka diawali 08 atau 628, panjang 10–14 digit**; qty minimal 12; deadline tanggal valid minimal 3 hari kerja dari input; total harga bilangan bulat Rupiah; status pengerjaan pilih otomatis; **DP minimal 50%**; metode pembayaran pilih (tunai/transfer/QRIS); nominal tidak melebihi sisa piutang; status otomatis Lunas saat akumulasi terpenuhi.

**Pengadaan kaos**: nomor PO-YYYY-XXX otomatis; nama pemasok huruf maks 100; jumlah bilangan bulat sesuai kebutuhan pesanan; total biaya bilangan bulat Rupiah; status pilih otomatis.

**Invoice & WOP**: nomor INV-YYYY-XXX otomatis; WOP-YYYY-XXX otomatis; WOP tanpa nominal harga/biaya/pembayaran; cetak invoice sesuai rincian transaksi & riwayat pembayaran.

**Dashboard & laporan**: filter cabang pilih dari daftar/semua; periode bulan+tahun; hak akses laporan sesuai peran.

**Landing page & daftar member**: nama maks 100 karakter; nomor WhatsApp diawali 08/628, 10–14 digit, **belum terdaftar**; alamat teks; kelengkapan isian.

---

## 6. Struktur Data / Model (untuk verifikasi implementasi)

**Database `printcraft_db`, 13 tabel**: cabang, akun, bahan, ukuran, jenis_sablon, harga_beli_kaos, potongan_member, customer, pesanan, pembayaran, pengadaan_kaos, invoice, pengiriman_invoice.

**Model DaftarMember** (PC-003): atribut id_customer:int, nama, no_whatsapp, email, alamat, kategori:String; fungsi validasiData(data), buatDataMember(data, id_kategori_customer), nomorWhatsappTerdaftar(nomor), ambilKategoriMember(), simpanMember(data_member), ambilInfoPotonganMember(id_kategori_customer).

**ModelMasterData** (PC-002): id_bahan, id_ukuran, id_jenis_sablon, id_harga_beli, id_potongan; ambilTarifKomponen(id_bahan, id_ukuran, id_jenis_sablon, kategori, total_estimasi) — mengambil tarif bahan+harga_beli_kaos aktif, biaya ukuran, tarif sablon, potongan member.

**ModelKalkulator** (PC-002): atribut id_bahan, id_ukuran, id_sablon, id_kategori_customer, jumlah_pesanan:int, harga_beli_kaos:Decimal, margin_persen:Decimal; validasiData(data) (min 12 pcs), hitungEstimasi(data, tarif_komponen) — HPP, biaya sablon, margin 30%, potongan member → rincian estimasi.

**Controllers**: LandingPageController (index), DaftarMemberController (create, store, berhasil), KalkulatorHargaController (index, hitung). MVC ketat: hanya Model yang menyentuh Database; View → Controller → Model.

**Views**: view_landing_page, form_member, view_konfirmasi_member; form_kalkulator, view_hasil_estimasi.

**ERD/PDM**: Gambar 52 (gambar tidak terbaca dari teks — struktur relasi antar 13 tabel harus diverifikasi dari file Draw.io; SRS hanya menyebut nama tabel dan kardinalitas kontekstual member→kategori 1:1, member→pesanan 1:0..*). **[GAMBAR ERD & SEMUA DIAGRAM (use case, activity, class, sequence) berupa gambar, tidak terekstrak dalam teks.]**

---

## 7. Catatan Inkonsistensi / Ambiguitas dalam SRS

1. Rumus harga eksplisit tidak ada; hanya komponen + konstanta (30%, 12 pcs, 50% DP).
2. Status pengadaan: use case menyebut 2 status (Dipesan/Diterima); ketentuan data menyebut 3 (Dipesan ke Vendor, Dalam Pengiriman, Tiba di Cabang).
3. Penyimpanan hosting: 5 GB (3.2) vs 10 GB (5.1.2.2).
4. Nomor WhatsApp: use case deskripsi customer menyebut "diawali 08 atau 628" (validasi menulis "628"); panjang 10–14 digit konsisten.
5. Kategori customer di kalkulator disebut "reguler/member" di beberapa tempat, "Member/Non-Member" di tempat lain; tabel master menyebut `potongan_member`.
6. Daftar ukuran: S, M, L, XL, XXL, 3XL (5.2.1d.3) — tidak ada "jumbo" eksplisit tetapi ada "surcharge ukuran jumbo".
7. Nama database: `printcraft_db` (revisi 8 & 4.5.1).
