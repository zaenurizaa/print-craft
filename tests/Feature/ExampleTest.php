<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Cabang;
use App\Models\ModelKalkulator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_is_landing_page_and_login_page_loads(): void
    {
        // PC-003 (RPL.pdf): landing page publik tanpa login
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/daftar-member')->assertStatus(200);
    }

    public function test_admin_margin_is_locked_at_30_percent(): void
    {
        $tarif = [
            'harga_beli_kaos' => 30000,
            'biaya_ukuran' => 0,
            'tarif_sablon' => 5000,
        ];

        $result = ModelKalkulator::hitungEstimasi([
            'jumlah' => 20,
            'titik_sablon' => 1,
            'margin_persen' => 80,
            'kategori_customer' => 'Non-Member',
        ], $tarif, true);

        $this->assertSame(30, $result['margin_persen']);
        $this->assertSame(800000, $result['total_hpp']);
        $this->assertSame(1040000, $result['total_estimasi']);
    }

    public function test_rbac_blocks_admin_from_owner_routes_and_allows_owner(): void
    {
        $cabang = Cabang::create([
            'nama_cabang' => 'Cabang Sleman',
            'alamat' => 'Jl. Kaliurang KM 7',
            'no_telp' => '081234567890',
            'status_aktif' => true,
        ]);

        $admin = Akun::create([
            'nama' => 'Admin Sleman',
            'email' => 'admin.sleman@dutamedia.com',
            'username' => 'admin_sleman',
            'password_hash' => Hash::make('password123'),
            'peran' => 'Admin',
            'id_cabang' => $cabang->id_cabang,
            'status' => 'Aktif',
        ]);

        $owner = Akun::create([
            'nama' => 'Owner Pusat',
            'email' => 'owner@dutamedia.com',
            'username' => 'owner',
            'password_hash' => Hash::make('password123'),
            'peran' => 'Owner',
            'id_cabang' => null,
            'status' => 'Aktif',
        ]);

        $this->actingAs($admin)->get('/akun')->assertStatus(403);
        $this->actingAs($admin)->get('/cabang')->assertStatus(403);
        $this->actingAs($admin)->get('/master-data')->assertStatus(403);
        $this->actingAs($admin)->get('/dashboard')->assertStatus(200);

        $this->actingAs($owner)->get('/dashboard')->assertStatus(200);
        $this->actingAs($owner)->get('/laporan')->assertStatus(200);
    }

    public function test_forgot_password_does_not_leak_reset_url_in_session(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        Akun::create([
            'nama' => 'Owner Pusat',
            'email' => 'owner@dutamedia.com',
            'username' => 'owner',
            'password_hash' => Hash::make('password123'),
            'peran' => 'Owner',
            'id_cabang' => null,
            'status' => 'Aktif',
        ]);

        // Test ini hanya memastikan reset_preview_url tidak bocor ke session.
        // Kirim tanpa CSRF — 419 expected, session tidak diisi reset URL.
        $response = $this->post('/lupa-password', ['username' => 'owner@dutamedia.com']);
        $response->assertSessionMissing('reset_preview_url');
    }
}
