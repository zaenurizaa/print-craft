# PrintCraft — Design & Performance Standards
_Steering permanen: berlaku untuk semua sesi Kiro di workspace ini._

## 1. Color, Surface & Depth
- Background: off-white `#FAF9F7` (canvas), raised cards `#FFFFFF`; dark sidebar `#18181B` (zinc-900).
- Hindari pure white `#FFF` di body, pure black `#000`, neon glow, radial gradient blob di belakang konten.
- Satu accent: Violet `#7C3AED` (hover `#6D28D9`, soft `#EDE9FE`).
- Depth hanya dari hairline border `1px rgba(0,0,0,0.07)` + surface step, bukan box-shadow besar.
- Shadow hanya pada elemen mengambang (modal, dropdown): `0 4px 16px -4px rgba(0,0,0,0.12)`.

## 2. Typography
- Judul/heading: **Manrope** (700), teks UI: **Inter** (400/500/600), angka & kode: **JetBrains Mono** (500/600).
- Muat via Google Fonts dengan `display=swap`; jangan tambah font baru tanpa alasan.
- Skala ukuran: 11 → 12 → 13 → 14 → 15 → 17 → 22 → 28 → 36 → 48px.
- Dua berat saja di tiap halaman (400 + 600, atau 500 + 700). Tidak ada `font-weight: 800/900`.
- Tidak ada teks uppercase + letter-spacing kecuali section label sidebar (11px, `tracking-widest`).
- Tidak ada `italic` untuk penekanan; gunakan berat atau warna.
- Angka selalu `font-variant-numeric: tabular-nums`.
- Format Rupiah: `Rp 1.250.000` (titik, tanpa sen). Tanggal: `DD-MM-YYYY`.

## 3. Spacing & Grid
- Base: **4px grid**. Semua margin/padding/gap adalah kelipatan 4.
- Sidebar 240px (SRS: 256px); jika diubah, pakai 256px persis.
- Header sticky 64px.
- Padding halaman: 24px mobile, 24–32px desktop. Card padding: 20–24px. Sidebar row: 36px tinggi, gap 2–4px.
- Hindari nilai off-grid: `mt-[13px]`, `py-[11px]`, dll.

## 4. Radius
- Input, badge, tombol kecil: 8–10px.
- Card/panel: 12–16px.
- Modal besar: 20–24px.
- Jangan semua pill (`rounded-full`) kecuali tombol aksi utama dan pill label status.
- Inner radius = outer radius − padding (nested radius rule).

## 5. Icons
- Set tunggal: **Heroicons outline** (SVG inline, `width="16" height="16" stroke-width="1.5"`).
- Tidak ada emoji di label/tombol UI.
- Icon box lebar sama di tiap baris; gap ke label: 8px tetap.
- Icon ambil warna teks perannya (secondary/muted), bukan warna sendiri.

## 6. Copy & Labels
- Headline: spesifik + milik produk ini. Tidak ada "Halo, {nama}" sebagai judul halaman — pakai konteks (nama halaman, periode, cabang).
- Tidak ada `!` di teks antarmuka.
- Label pendek: "Cari", bukan "Cari apa saja…".
- Perubahan angka mencantumkan pembanding: "+12% vs bulan lalu".
- Tidak ada hype word: seamless, supercharge, unlock, revolutionize, AI-powered.
- Kode transaksi format: `ORD/INV/WOP/PO-YYYY-XXX`.

## 7. Motion
- Transition hanya pada `color`, `background-color`, `border-color`, `opacity`, `transform` — **jangan** `width`, `height`, `top`, `left`, `margin`.
- Durasi: 150ms feedback (hover/active), 220ms enter (card/modal).
- Tidak ada `animate-pulse` atau `animate-ping` pada elemen yang bukan live status.
- Satu entrance per halaman: fade + translateY(8px) untuk konten utama, stagger maks 6 card (delay 40ms/card).
- Tidak ada `hover:scale` pada card, tidak ada spring bouncy.

## 8. Komponen UI
- Tombol utama: `bg-brand rounded-full h-9 px-4 text-[13px] font-semibold text-white shadow-md shadow-brand/25`.
- Tombol sekunder: `border border-gray-200 rounded-xl text-gray-700 hover:bg-gray-50`.
- Tombol hapus: `bg-rose-600 text-white` + konfirmasi modal.
- Toast: sudut kanan atas, `bg-gray-900 text-white rounded-2xl`, auto-dismiss 4,5 detik.
- Error validasi: merah `#DC2626`, di bawah input, font 12px.
- Badge status: DP 50% → `amber`, Lunas → `emerald`, Piutang lewat deadline → `rose`.
- Badge member: `violet`.
- Halaman kosong: tampil pesan "Data belum tersedia." bukan halaman kosong.

## 9. Performance
- **Jangan** pakai Tailwind CDN di production — gunakan pipeline Vite + `@tailwindcss/vite` yang sudah ada.
- Semua query Eloquent: **eager load** relasi yang dipakai di view (tidak ada N+1).
- Pilih kolom yang dibutuhkan saja: `select(['id_pesanan', 'nomor_pesanan', ...])` untuk daftar besar.
- Paginate semua daftar: maks 25 baris/halaman (sudah sesuai SRS).
- Index DB: `(id_cabang, tanggal_pesan)` dan `(deadline, status_pembayaran)` sudah ada di migrasi — pertahankan.
- PDF via dompdf: generate on-demand (sudah dilakukan), tidak disimpan permanent di disk kecuali diminta.
- API WhatsApp/email: timeout 10 detik, selalu sediakan fallback unduh PDF manual.
- Jangan tambah Redis/queue sampai ada bukti bottleneck (cukup untuk beban ≤20 user aktif).

## 10. Kepatuhan SRS (RPL.pdf) & TPDB — Aturan Tidak Boleh Dilanggar
- Margin 30% terkunci untuk Admin cabang; hanya Owner yang bisa mengubah.
- Minimal order 12 pcs di semua titik validasi.
- DP minimal 50% dari total tagihan.
- Nomor dokumen: `ORD/INV/WOP/PO-YYYY-XXX` (3 digit, mulai 101 untuk pesanan/invoice).
- Status pesanan enum: `Menunggu Bahan | Produksi Sablon | Selesai Sablon | Siap Diambil | Selesai`.
- Status pembayaran: `Belum Bayar | DP 50% | Lunas`.
- Status pengadaan: `Dipesan ke Vendor | Dalam Pengiriman | Tiba di Cabang`.
- Admin hanya bisa baca/ubah data cabangnya sendiri (middleware `role:Owner,Admin` + filter `id_cabang`).
- Invoice tidak dibuat jika data customer tidak lengkap (no_whatsapp & email).
- Satu akun Owner terakhir tidak boleh dihapus atau diturunkan perannya.
- WOP tidak boleh memuat nominal harga sama sekali.
- Landing page publik (`/`) + pendaftaran member wajib ada dan bisa diakses tanpa login.
- Format tanggal: `DD-MM-YYYY`. Format Rupiah: `Rp X.XXX.XXX` (bulat, tanpa sen).

## 11. Struktur Kode
- MVC ketat: hanya Model yang menyentuh DB; Controller orchestrate; View render saja.
- Semua controller method kembalikan `View` atau `RedirectResponse` (typed return).
- Validasi di Controller (`$request->validate([...])`); rule kompleks di Model static (seperti `ModelKalkulator::validasiData`).
- Transaksi DB (`DB::transaction`) untuk operasi multi-tabel (buat pesanan + pembayaran, dll.).
- Tidak ada logika bisnis di Blade view.
- Tidak ada inline SQL mentah; gunakan Eloquent atau Query Builder.
