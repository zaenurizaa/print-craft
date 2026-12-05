<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Bahan;
use App\Models\Cabang;
use App\Models\Customer;
use App\Models\HargaBeliKaos;
use App\Models\Invoice;
use App\Models\JenisSablon;
use App\Models\Pembayaran;
use App\Models\PengadaanKaos;
use App\Models\PengirimanInvoice;
use App\Models\Pesanan;
use App\Models\PotonganMember;
use App\Models\Ukuran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cabang Workshop Duta Media
        $pusat = Cabang::create([
            'nama_cabang' => 'Pusat Yogyakarta (Bantul)',
            'alamat' => 'Jl. Kanggotan, Pleret, Jejeran, Bantul, DI Yogyakarta',
            'no_telp' => '083104278639',
            'status_aktif' => true,
        ]);

        $sleman = Cabang::create([
            'nama_cabang' => 'Cabang Sleman (UGM)',
            'alamat' => 'Jl. Kaliurang KM 6, Depok, Sleman, DI Yogyakarta',
            'no_telp' => '081299887766',
            'status_aktif' => true,
        ]);

        $solo = Cabang::create([
            'nama_cabang' => 'Cabang Solo',
            'alamat' => 'Jl. Slamet Riyadi No. 142, Surakarta',
            'no_telp' => '081344556677',
            'status_aktif' => true,
        ]);

        // 2. Akun Internal (Owner & Admin Cabang)
        Akun::create([
            'id_cabang' => null,
            'nama' => 'Gus Malik (Owner)',
            'email' => 'owner@dutamedia.com',
            'username' => 'owner',
            'password_hash' => Hash::make('password123'),
            'peran' => 'Owner',
            'status' => 'Aktif',
        ]);

        Akun::create([
            'id_cabang' => $pusat->id_cabang,
            'nama' => 'Rizky Pratama',
            'email' => 'admin.pusat@dutamedia.com',
            'username' => 'adminpusat',
            'password_hash' => Hash::make('password123'),
            'peran' => 'Admin',
            'status' => 'Aktif',
        ]);

        Akun::create([
            'id_cabang' => $sleman->id_cabang,
            'nama' => 'Dina Marlina',
            'email' => 'admin.sleman@dutamedia.com',
            'username' => 'adminsleman',
            'password_hash' => Hash::make('password123'),
            'peran' => 'Admin',
            'status' => 'Aktif',
        ]);

        // 3. Master Bahan & Riwayat Harga Beli Kaos
        $combed30 = Bahan::create(['nama_bahan' => 'Cotton Combed 30s', 'gramasi' => '140-150 gsm']);
        $combed24 = Bahan::create(['nama_bahan' => 'Cotton Combed 24s', 'gramasi' => '180-190 gsm']);
        $bamboo = Bahan::create(['nama_bahan' => 'Cotton Bamboo 30s', 'gramasi' => '150-160 gsm']);
        $lacoste = Bahan::create(['nama_bahan' => 'Lacoste CVC (Polo)', 'gramasi' => '210-220 gsm']);

        $hb30 = HargaBeliKaos::create([
            'id_bahan' => $combed30->id_bahan,
            'nilai_harga' => 32000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_akhir' => null,
        ]);
        $hb24 = HargaBeliKaos::create([
            'id_bahan' => $combed24->id_bahan,
            'nilai_harga' => 35000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_akhir' => null,
        ]);
        HargaBeliKaos::create([
            'id_bahan' => $bamboo->id_bahan,
            'nilai_harga' => 42000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_akhir' => null,
        ]);
        $hbLacoste = HargaBeliKaos::create([
            'id_bahan' => $lacoste->id_bahan,
            'nilai_harga' => 46000,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_akhir' => null,
        ]);

        // 4. Master Ukuran
        $uS = Ukuran::create(['nama_ukuran' => 'S', 'biaya_tambahan' => 0]);
        $uM = Ukuran::create(['nama_ukuran' => 'M', 'biaya_tambahan' => 0]);
        $uL = Ukuran::create(['nama_ukuran' => 'L', 'biaya_tambahan' => 0]);
        $uXL = Ukuran::create(['nama_ukuran' => 'XL', 'biaya_tambahan' => 0]);
        Ukuran::create(['nama_ukuran' => 'XXL', 'biaya_tambahan' => 5000]);
        Ukuran::create(['nama_ukuran' => '3XL', 'biaya_tambahan' => 10000]);

        // 5. Master Jenis Sablon
        $plastisol = JenisSablon::create(['nama_sablon' => 'Sablon Plastisol Doff', 'area_cetak' => 'A3 (30x42 cm)', 'tarif' => 12000]);
        $dtf = JenisSablon::create(['nama_sablon' => 'Sablon DTF Premium', 'area_cetak' => 'A3 Full Color', 'tarif' => 15000]);
        $discharge = JenisSablon::create(['nama_sablon' => 'Discharge Waterbased', 'area_cetak' => 'A3 Cabut Warna', 'tarif' => 14000]);
        $bordir = JenisSablon::create(['nama_sablon' => 'Bordir Komputer Presisi', 'area_cetak' => 'Dada Kiri & Punggung', 'tarif' => 16000]);

        // 6. Potongan Member Bertingkat
        PotonganMember::create([
            'batas_min_nilai_pesanan' => 1000000,
            'persentase_potongan' => 5,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_akhir' => null,
        ]);
        PotonganMember::create([
            'batas_min_nilai_pesanan' => 5000000,
            'persentase_potongan' => 8,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_akhir' => null,
        ]);

        // 7. Customer
        $cust1 = Customer::create([
            'nama' => 'BEM FT UGM (Kharis Pradana)',
            'no_whatsapp' => '081298765432',
            'email' => 'bemft@ugm.ac.id',
            'alamat' => 'Jl. Grafika No. 2, Sekip, Yogyakarta',
            'kategori' => 'Member',
        ]);
        $cust2 = Customer::create([
            'nama' => 'Honda CB Jogja Community',
            'no_whatsapp' => '085611223344',
            'email' => 'cbjogja@gmail.com',
            'alamat' => 'Jl. Magelang KM 5, Sleman',
            'kategori' => 'Non-Member',
        ]);
        $cust3 = Customer::create([
            'nama' => 'PT Nusantara Digital',
            'no_whatsapp' => '081900112233',
            'email' => 'procurement@nusantaradigital.id',
            'alamat' => 'Jl. Slamet Riyadi No. 88, Solo',
            'kategori' => 'Member',
        ]);

        // 8. Sampel Pesanan, Pembayaran, Pengadaan Kaos, Invoice & Pengiriman
        $ord1 = Pesanan::create([
            'nomor_pesanan' => 'ORD-2026-101',
            'id_customer' => $cust1->id_customer,
            'id_cabang' => $pusat->id_cabang,
            'id_bahan' => $combed30->id_bahan,
            'id_ukuran' => $uL->id_ukuran,
            'id_jenis_sablon' => $plastisol->id_jenis_sablon,
            'titik_sablon' => 2,
            'jumlah' => 120,
            'harga_dasar' => 6820000,
            'margin_persen' => 30,
            'potongan' => 443300,
            'total_harga' => 6070500,
            'tanggal_pesan' => now()->subDays(5)->toDateString(),
            'deadline' => now()->addDays(2)->toDateString(),
            'status_pesanan' => 'Produksi Sablon',
            'status_pembayaran' => 'DP 50%',
            'sisa_piutang' => 3035250,
            'catatan_desain' => 'Hitam Reaktif, Tinta White Plastisol & Gold Metallic. Size: S(25), M(45), L(35), XL(15).',
        ]);

        Pembayaran::create([
            'id_pesanan' => $ord1->id_pesanan,
            'jenis_pembayaran' => 'DP 50%',
            'metode_pembayaran' => 'Transfer Bank BCA',
            'nominal' => 3035250,
            'tanggal_bayar' => now()->subDays(5),
        ]);

        PengadaanKaos::create([
            'nomor_po' => 'PO-2026-088',
            'id_pesanan' => $ord1->id_pesanan,
            'id_harga_beli' => $hb30->id_harga_beli,
            'pemasok' => 'Grosir Kaos Polos Jogja (Pak Hendra)',
            'jumlah' => 120,
            'tanggal_pengadaan' => now()->subDays(4)->toDateString(),
            'status_pengadaan' => 'Tiba di Cabang',
        ]);

        $inv1 = Invoice::create([
            'id_pesanan' => $ord1->id_pesanan,
            'nomor_invoice' => 'INV-2026-101',
            'tanggal_invoice' => now()->subDays(5)->toDateString(),
            'file_pdf' => null,
        ]);

        PengirimanInvoice::create([
            'id_invoice' => $inv1->id_invoice,
            'channel' => 'WhatsApp',
            'tujuan' => $cust1->no_whatsapp,
            'status_kirim' => 'Terkirim',
            'waktu_kirim' => now()->subDays(5),
        ]);

        $ord2 = Pesanan::create([
            'nomor_pesanan' => 'ORD-2026-102',
            'id_customer' => $cust2->id_customer,
            'id_cabang' => $sleman->id_cabang,
            'id_bahan' => $combed24->id_bahan,
            'id_ukuran' => $uXL->id_ukuran,
            'id_jenis_sablon' => $dtf->id_jenis_sablon,
            'titik_sablon' => 2,
            'jumlah' => 75,
            'harga_dasar' => 4975000,
            'margin_persen' => 30,
            'potongan' => 0,
            'total_harga' => 4650000,
            'tanggal_pesan' => now()->subDays(3)->toDateString(),
            'deadline' => now()->addDays(5)->toDateString(),
            'status_pesanan' => 'Selesai Sablon',
            'status_pembayaran' => 'Lunas',
            'sisa_piutang' => 0,
            'catatan_desain' => 'Navy Dongker, DTF Full Color Dada & Punggung.',
        ]);

        Pembayaran::create([
            'id_pesanan' => $ord2->id_pesanan,
            'jenis_pembayaran' => 'Pelunasan',
            'metode_pembayaran' => 'QRIS',
            'nominal' => 4650000,
            'tanggal_bayar' => now()->subDays(3),
        ]);

        PengadaanKaos::create([
            'nomor_po' => 'PO-2026-089',
            'id_pesanan' => $ord2->id_pesanan,
            'id_harga_beli' => $hb24->id_harga_beli,
            'pemasok' => 'Bandung Cotton Supply',
            'jumlah' => 75,
            'tanggal_pengadaan' => now()->subDays(2)->toDateString(),
            'status_pengadaan' => 'Dalam Pengiriman',
        ]);

        $ord3 = Pesanan::create([
            'nomor_pesanan' => 'ORD-2026-103',
            'id_customer' => $cust3->id_customer,
            'id_cabang' => $solo->id_cabang,
            'id_bahan' => $lacoste->id_bahan,
            'id_ukuran' => $uM->id_ukuran,
            'id_jenis_sablon' => $bordir->id_jenis_sablon,
            'titik_sablon' => 2,
            'jumlah' => 50,
            'harga_dasar' => 3000000,
            'margin_persen' => 30,
            'potongan' => 187500,
            'total_harga' => 3750000,
            'tanggal_pesan' => now()->subDays(1)->toDateString(),
            'deadline' => now()->addDays(6)->toDateString(),
            'status_pesanan' => 'Menunggu Bahan',
            'status_pembayaran' => 'DP 50%',
            'sisa_piutang' => 1875000,
            'catatan_desain' => 'Polo Merah Maroon, Bordir Logo Perusahaan.',
        ]);

        Pembayaran::create([
            'id_pesanan' => $ord3->id_pesanan,
            'jenis_pembayaran' => 'DP 50%',
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'nominal' => 1875000,
            'tanggal_bayar' => now()->subDays(1),
        ]);

        PengadaanKaos::create([
            'nomor_po' => 'PO-2026-090',
            'id_pesanan' => $ord3->id_pesanan,
            'id_harga_beli' => $hbLacoste->id_harga_beli,
            'pemasok' => 'Polo Solo Sentra',
            'jumlah' => 50,
            'tanggal_pengadaan' => now()->toDateString(),
            'status_pengadaan' => 'Dipesan ke Vendor',
        ]);
    }
}
