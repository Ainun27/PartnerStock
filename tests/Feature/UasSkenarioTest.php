<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Warung;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UasSkenarioTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        if (Warung::count() === 0) {
            $this->seed();
        }
    }

    /**
     * Skenario 1: Login Supplier (valid & invalid) + Proteksi akses halaman admin
     */
    public function test_uas_skenario_1_login_dan_proteksi_akses(): void
    {
        // Tanpa login -> diarahkan ke /login
        $this->get('/admin/warung')->assertRedirect('/login');

        // Login gagal (password salah) -> error validasi
        $failResp = $this->post('/login', [
            'email' => 'admin@keripikpisang.com',
            'password' => 'salah123',
        ]);
        $failResp->assertSessionHasErrors('email');
        $this->assertGuest();

        // Login berhasil -> redirect ke halaman tujuan (intended: /admin/warung)
        $okResp = $this->post('/login', [
            'email' => 'admin@keripikpisang.com',
            'password' => 'admin123',
        ]);
        $okResp->assertRedirect('/admin/warung');
        $this->assertAuthenticated();
    }

    /**
     * Skenario 2: Tambah Data Mitra Warung + Validasi Input Wajib
     */
    public function test_uas_skenario_2_tambah_data_mitra_warung_dan_validasi(): void
    {
        $admin = User::where('role', 'supplier')->firstOrFail();

        // Validasi input kosong harus ditolak
        $invalidResp = $this->actingAs($admin)->post('/admin/warung', [
            'nama_warung' => '',
            'nama_pemilik' => '',
            'alamat' => '',
            'kontak' => '',
            'kode_unik' => '',
            'pin' => '12', // kurang dari 4 digit
            'harga_titip' => -100,
            'harga_jual' => -100,
        ]);
        $invalidResp->assertSessionHasErrors([
            'nama_warung',
            'nama_pemilik',
            'alamat',
            'kontak',
            'kode_unik',
            'pin',
            'harga_titip',
            'harga_jual',
        ]);

        // Tambah data valid
        $kode = 'WRG-UAS-TEST';
        $response = $this->actingAs($admin)->post('/admin/warung', [
            'nama_warung' => 'Warung Uji UAS Melati',
            'nama_pemilik' => 'Ibu Melati Sari',
            'alamat' => 'Jl. Anggrek No. 25, Sleman',
            'kontak' => '081200008888',
            'kode_unik' => $kode,
            'pin' => '8899',
            'stok_awal' => 20,
            'harga_titip' => 12000,
            'harga_jual' => 15000,
        ]);

        $warung = Warung::where('kode_unik', $kode)->first();
        $this->assertNotNull($warung);
        $response->assertRedirect(route('admin.warung.show', $warung->id));
        $response->assertSessionHas('success');

        // Tampil pada daftar & halaman detail
        $this->actingAs($admin)
            ->get('/admin/warung')
            ->assertStatus(200)
            ->assertSee('Warung Uji UAS Melati');
    }

    /**
     * Skenario 3: Lihat Detail & Ubah Data Mitra Warung (mengikuti payload asli form edit.blade.php)
     */
    public function test_uas_skenario_3_ubah_data_mitra_warung(): void
    {
        $admin = User::where('role', 'supplier')->firstOrFail();
        $warung = Warung::where('kode_unik', 'WRG-POJOK')->firstOrFail();

        // Buka halaman detail & form edit
        $this->actingAs($admin)->get(route('admin.warung.show', $warung->id))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.warung.edit', $warung->id))->assertStatus(200);

        // Submit perubahan persis seperti field di edit.blade.php (menggunakan is_aktif)
        $response = $this->actingAs($admin)->put(route('admin.warung.update', $warung->id), [
            'nama_warung' => 'Warung Pojok Mbak Rina (Updated)',
            'nama_pemilik' => 'Rina Anggraini',
            'kontak' => '081200001099',
            'alamat' => 'Jl. Melati Baru No. 9, Sleman',
            'kode_unik' => $warung->kode_unik,
            'pin' => '3456',
            'harga_titip' => 12000,
            'harga_jual' => 15000,
            'is_aktif' => '0',
        ]);

        $response->assertRedirect(route('admin.warung.show', $warung->id));
        $response->assertSessionHas('success');

        $warung->refresh();
        $this->assertEquals('Warung Pojok Mbak Rina (Updated)', $warung->nama_warung);
        $this->assertEquals('081200001099', $warung->kontak);
        $this->assertFalse($warung->is_aktif);
        $this->assertEquals('nonaktif', $warung->partnership_status);
    }

    /**
     * Skenario 4: Hapus Data Mitra Warung (Soft Delete)
     */
    public function test_uas_skenario_4_hapus_data_mitra_warung(): void
    {
        $admin = User::where('role', 'supplier')->firstOrFail();
        $warung = Warung::where('kode_unik', 'WRG-SEJAHTERA')->firstOrFail();

        $countBefore = Warung::count();
        $response = $this->actingAs($admin)->delete(route('admin.warung.destroy', $warung->id));

        $response->assertRedirect(route('admin.warung.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('warungs', ['id' => $warung->id]);
        $this->assertEquals($countBefore - 1, Warung::count());

        // Tidak tampil lagi pada daftar kartu mitra aktif
        $this->actingAs($admin)
            ->get('/admin/warung')
            ->assertStatus(200)
            ->assertDontSee($warung->nama_pemilik);
    }

    /**
     * Skenario 5: Pencarian & Filter Data (Mitra Warung + Laporan Rekapitulasi)
     */
    public function test_uas_skenario_5_pencarian_dan_filter_data(): void
    {
        $admin = User::where('role', 'supplier')->firstOrFail();

        // Cari berdasarkan nama warung
        $searchResp = $this->actingAs($admin)->get('/admin/warung?search=Berkah');
        $searchResp->assertStatus(200);
        $searchResp->assertSee('Warung Berkah Bu Siti');
        $searchResp->assertDontSee('Warung Pojok Mbak Rina');

        // Filter status aktif
        $statusResp = $this->actingAs($admin)->get('/admin/warung?status=aktif');
        $statusResp->assertStatus(200);
        $statusResp->assertSee('Warung Berkah Bu Siti');

        // Filter laporan berdasarkan warung & rentang tanggal
        $warung = Warung::where('kode_unik', 'WRG-BERKAH')->firstOrFail();
        $laporanResp = $this->actingAs($admin)->get('/admin/laporan?' . http_build_query([
            'warung_id' => $warung->id,
            'start_date' => now()->subMonths(2)->format('Y-m-d'),
            'end_date' => now()->format('Y-m-d'),
        ]));
        $laporanResp->assertStatus(200);
        $laporanResp->assertSee('Warung Berkah Bu Siti');
        $laporanResp->assertSee('Rincian Penjualan Aktual');
    }

    /**
     * Skenario 6 (Bonus): Verifikasi 5 Data Contoh Tersedia di Database
     */
    public function test_uas_minimal_lima_data_contoh_tersedia(): void
    {
        $this->assertGreaterThanOrEqual(5, Warung::count());
    }
}
