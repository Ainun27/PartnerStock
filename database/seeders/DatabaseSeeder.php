<?php

namespace Database\Seeders;

use App\Models\CrmAlert;
use App\Models\CrmFollowUp;
use App\Models\PengajuanStok;
use App\Models\Product;
use App\Models\StockConfirmation;
use App\Models\StockRecommendation;
use App\Models\StockRequest;
use App\Models\StokPenjualan;
use App\Models\Supplier;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Warung;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed database dengan 5 data dummy fiktif mitra warung yang siap uji & demo UAS.
     */
    public function run(): void
    {
        // 1. Akun Demo Pemilik Usaha / Supplier
        $supplierUser = User::updateOrCreate(
            ['email' => 'admin@keripikpisang.com'],
            [
                'name' => 'Pak Aceng (Demo Supplier)',
                'password' => Hash::make('admin123'),
                'role' => 'supplier',
                'is_active' => true,
            ]
        );

        $supplier = Supplier::updateOrCreate(
            ['user_id' => $supplierUser->id],
            [
                'business_name' => 'Keripik Pisang Original PartnerStock',
                'phone' => '081200009999',
                'address' => 'Sentra UMKM Demo No. 10, Bantul, D.I. Yogyakarta',
            ]
        );

        // 2. Master Produk Utama Konsinyasi
        $product = Product::updateOrCreate(
            [
                'product_code' => 'KRP-ORI',
            ],
            [
                'name' => 'Keripik Pisang Original',
                'unit' => 'bungkus',
                'agreed_price' => 15000,
                'cost_price' => 12000,
                'is_active' => true,
            ]
        );

        // 3. Konfigurasi Parameter Sistem
        SystemSetting::set('wma_weights', [0.20, 0.30, 0.50], 'Bobot peramalan Weighted Moving Average (X1 terlama 20%, X2 tengah 30%, X3 terbaru 50%)', $supplier->id);
        SystemSetting::set('consignment_mode', 'A', 'Mode Konsinyasi: A (Stok lama ditarik seluruhnya & diganti baru), B (Stok lama tetap dijual)', $supplier->id);
        SystemSetting::set('delivery_interval_days', 14, 'Interval rutin pengiriman konsinyasi (hari)', $supplier->id);
        SystemSetting::set('initial_stock_quota', 20, 'Kuota stok awal untuk warung mitra baru', $supplier->id);

        // 4. Tepat 5 Data Dummy Fiktif Warung Mitra (Siap Uji CRUD, Search, WMA, CRM & Portal)
        $warungsData = [
            [
                'name' => 'Warung Berkah Bu Siti',
                'nama_warung' => 'Warung Berkah Bu Siti',
                'owner_name' => 'Ibu Siti Aminah',
                'nama_pemilik' => 'Ibu Siti Aminah',
                'alamat' => 'Jl. Mawar No. 12, Condongcatur, Sleman',
                'phone' => '081200001001',
                'kontak' => '081200001001',
                'kode_unik' => 'WRG-BERKAH',
                'pin' => '1234',
                'stok_saat_ini' => 4,
                'harga_titip' => 12000,
                'harga_jual' => 15000,
                'partnership_start_date' => Carbon::now()->subMonths(3),
                'delivery_interval_days' => 14,
                'partnership_status' => 'aktif',
                'is_aktif' => true,
                'catatan' => 'Lokasi strategis dekat area kos mahasiswa. Tren penjualan meningkat 3 periode berturut-turut.',
                'email' => 'mitra1@demo-partnerstock.test',
            ],
            [
                'name' => 'Toko Barokah Pak Hendra',
                'nama_warung' => 'Toko Barokah Pak Hendra',
                'owner_name' => 'Bapak Hendra Kusuma',
                'nama_pemilik' => 'Bapak Hendra Kusuma',
                'alamat' => 'Pasar Sentral Kios Blok B-05, Bantul',
                'phone' => '081200001002',
                'kontak' => '081200001002',
                'kode_unik' => 'WRG-BAROKAH',
                'pin' => '2345',
                'stok_saat_ini' => 5,
                'harga_titip' => 12000,
                'harga_jual' => 15000,
                'partnership_start_date' => Carbon::now()->subMonths(3),
                'delivery_interval_days' => 14,
                'partnership_status' => 'aktif',
                'is_aktif' => true,
                'catatan' => 'Kios pasar ramai di pagi hari. Penjualan konsisten stabil 15 bungkus per siklus.',
                'email' => 'mitra2@demo-partnerstock.test',
            ],
            [
                'name' => 'Warung Pojok Mbak Rina',
                'nama_warung' => 'Warung Pojok Mbak Rina',
                'owner_name' => 'Rina Anggraini',
                'nama_pemilik' => 'Rina Anggraini',
                'alamat' => 'Jl. Melati Gang Jeruk No. 4, Sleman',
                'phone' => '081200001003',
                'kontak' => '081200001003',
                'kode_unik' => 'WRG-POJOK',
                'pin' => '3456',
                'stok_saat_ini' => 6,
                'harga_titip' => 12000,
                'harga_jual' => 15000,
                'partnership_start_date' => Carbon::now()->subMonths(1),
                'delivery_interval_days' => 14,
                'partnership_status' => 'aktif',
                'is_aktif' => true,
                'catatan' => 'Mitra baru bergabung 1 bulan (2 periode). Penjualan mulai bertumbuh baik.',
                'email' => 'mitra3@demo-partnerstock.test',
            ],
            [
                'name' => 'Warung Nusantara Cak Rozaq',
                'nama_warung' => 'Warung Nusantara Cak Rozaq',
                'owner_name' => 'Bapak Rozaq Hakim',
                'nama_pemilik' => 'Bapak Rozaq Hakim',
                'alamat' => 'Jl. Anggrek Raya No. 88, Depok, Sleman',
                'phone' => '081200001004',
                'kontak' => '081200001004',
                'kode_unik' => 'WRG-MADURA',
                'pin' => '4567',
                'stok_saat_ini' => 14,
                'harga_titip' => 12000,
                'harga_jual' => 15000,
                'partnership_start_date' => Carbon::now()->subMonths(4),
                'delivery_interval_days' => 14,
                'partnership_status' => 'aktif',
                'is_aktif' => true,
                'catatan' => 'Buka 24 jam. Tiga periode terakhir mengalami penurunan karena posisi display tergeser.',
                'email' => 'mitra4@demo-partnerstock.test',
            ],
            [
                'name' => 'Kios Snack Sejahtera Mas Danang',
                'nama_warung' => 'Kios Snack Sejahtera Mas Danang',
                'owner_name' => 'Danang Prasetyo',
                'nama_pemilik' => 'Danang Prasetyo',
                'alamat' => 'Jl. Kenanga Kios No. 03, Yogyakarta',
                'phone' => '081200001005',
                'kontak' => '081200001005',
                'kode_unik' => 'WRG-SEJAHTERA',
                'pin' => '5678',
                'stok_saat_ini' => 12,
                'harga_titip' => 12000,
                'harga_jual' => 15000,
                'partnership_start_date' => Carbon::now()->subMonths(5),
                'delivery_interval_days' => 14,
                'partnership_status' => 'aktif',
                'is_aktif' => true,
                'catatan' => 'Sudah 35 hari belum ada pengiriman ulang (melebihi 2 siklus rutin). Perlu evaluasi keaktifan.',
                'email' => 'mitra5@demo-partnerstock.test',
            ],
        ];

        $createdWarungs = [];
        foreach ($warungsData as $data) {
            $userEmail = $data['email'];
            unset($data['email']);

            $warungUser = User::updateOrCreate(
                ['email' => $userEmail],
                [
                    'name' => $data['owner_name'],
                    'password' => Hash::make('warung123'),
                    'role' => 'warung',
                    'is_active' => true,
                ]
            );

            $data['user_id'] = $warungUser->id;

            $warung = Warung::updateOrCreate(
                ['kode_unik' => $data['kode_unik']],
                $data
            );
            $createdWarungs[] = $warung;
        }

        // ==========================================
        // 5. RIWAYAT PENJUALAN & SIKLUS KONSINYASI (5 WARUNG DUMMY)
        // ==========================================

        // WARUNG 1: Warung Berkah Bu Siti (Tren Meningkat: 12 -> 16 -> 22)
        $this->seedConsignmentCycle(
            $createdWarungs[0],
            $product,
            Carbon::now()->subDays(42),
            Carbon::now()->subDays(28),
            20, 12, 8, 8,
            'Penjualan perdana lancar, kemasan diminati pembeli.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[0],
            $product,
            Carbon::now()->subDays(28),
            Carbon::now()->subDays(14),
            20, 16, 4, 4,
            'Permintaan meningkat, banyak pembeli di malam hari.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[0],
            $product,
            Carbon::now()->subDays(14),
            Carbon::now()->subDays(1),
            25, 22, 3, 3,
            'Sangat laris, stok hampir habis sebelum jadwal kunjungan.'
        );

        StockConfirmation::updateOrCreate(
            [
                'warung_id' => $createdWarungs[0]->id,
                'confirmation_date' => Carbon::now()->subDays(1)->toDateString(),
            ],
            [
                'supplier_id' => $supplier->id,
                'reported_remaining_stock' => 4,
                'physically_checked_stock' => null,
                'data_status' => 'menunggu_pemeriksaan',
                'notes' => 'Konfirmasi stok mandiri: tersisa 4 bungkus di toples.',
            ]
        );

        // WARUNG 2: Toko Barokah Pak Hendra (Tren Stabil: 15 -> 15 -> 15)
        $this->seedConsignmentCycle(
            $createdWarungs[1],
            $product,
            Carbon::now()->subDays(42),
            Carbon::now()->subDays(28),
            20, 15, 5, 5,
            'Penjualan kios pasar stabil.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[1],
            $product,
            Carbon::now()->subDays(28),
            Carbon::now()->subDays(14),
            20, 15, 5, 5,
            'Penjualan stabil sesuai rata-rata.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[1],
            $product,
            Carbon::now()->subDays(14),
            Carbon::now()->subDays(2),
            20, 15, 5, 5,
            'Konsisten terjual 15 bungkus per 2 minggu.'
        );

        StockConfirmation::updateOrCreate(
            [
                'warung_id' => $createdWarungs[1]->id,
                'confirmation_date' => Carbon::now()->subDays(2)->toDateString(),
            ],
            [
                'supplier_id' => $supplier->id,
                'reported_remaining_stock' => 5,
                'physically_checked_stock' => null,
                'data_status' => 'menunggu_pemeriksaan',
                'notes' => 'Konfirmasi stok mandiri: sisa 5 bungkus.',
            ]
        );

        // WARUNG 3: Warung Pojok Mbak Rina (2 Periode Bertumbuh: 14 -> 18)
        $this->seedConsignmentCycle(
            $createdWarungs[2],
            $product,
            Carbon::now()->subDays(28),
            Carbon::now()->subDays(14),
            20, 14, 6, 6,
            'Penjualan perdana cukup baik.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[2],
            $product,
            Carbon::now()->subDays(14),
            Carbon::now()->subDays(3),
            20, 18, 2, 2,
            'Penjualan meningkat dibanding siklus pertama.'
        );

        // WARUNG 4: Warung Nusantara Cak Rozaq (Tren Menurun: 22 -> 16 -> 10)
        $this->seedConsignmentCycle(
            $createdWarungs[3],
            $product,
            Carbon::now()->subDays(42),
            Carbon::now()->subDays(28),
            25, 22, 3, 3,
            'Penjualan awal sangat baik.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[3],
            $product,
            Carbon::now()->subDays(28),
            Carbon::now()->subDays(14),
            25, 16, 9, 9,
            'Mulai menurun karena perbaikan jalan depan warung.'
        );
        $this->seedConsignmentCycle(
            $createdWarungs[3],
            $product,
            Carbon::now()->subDays(14),
            Carbon::now()->subDays(2),
            24, 10, 14, 14,
            'Penjualan turun, posisi toples tergeser ke belakang meja kasir.'
        );

        StockConfirmation::updateOrCreate(
            [
                'warung_id' => $createdWarungs[3]->id,
                'confirmation_date' => Carbon::now()->subDays(2)->toDateString(),
            ],
            [
                'supplier_id' => $supplier->id,
                'reported_remaining_stock' => 14,
                'physically_checked_stock' => null,
                'data_status' => 'menunggu_pemeriksaan',
                'notes' => 'Konfirmasi stok mandiri: masih tersisa sekitar 14 bungkus.',
            ]
        );

        // WARUNG 5: Kios Snack Sejahtera Mas Danang (Tidak restock 35 hari)
        $this->seedConsignmentCycle(
            $createdWarungs[4],
            $product,
            Carbon::now()->subDays(49),
            Carbon::now()->subDays(35),
            20, 8, 12, 12,
            'Pengiriman terakhir 35 hari lalu. Belum ada restock lanjutan.'
        );

        // ==========================================
        // 6. PERINGATAN CRM & TINDAK LANJUT
        // ==========================================
        $alertChurnRozaq = CrmAlert::updateOrCreate(
            [
                'warung_id' => $createdWarungs[3]->id,
                'trigger_type' => 'penurunan_penjualan_3_periode',
            ],
            [
                'supplier_id' => $supplier->id,
                'category' => 'churn_prevention',
                'trigger_period' => Carbon::now()->format('Y-m'),
                'description' => 'Penjualan aktual di Warung Nusantara Cak Rozaq mengalami penurunan selama 3 periode berturut-turut (22 -> 16 -> 10 bungkus). Disarankan hubungi pemilik warung untuk evaluasi display produk.',
                'evidence_data' => [
                    'sales_history' => [22, 16, 10],
                    'last_sales' => 10,
                    'drop_percentage' => 54.5,
                ],
                'status' => 'dalam_tindak_lanjut',
            ]
        );

        CrmFollowUp::create([
            'crm_alert_id' => $alertChurnRozaq->id,
            'supplier_id' => $supplier->id,
            'warung_id' => $createdWarungs[3]->id,
            'follow_up_date' => Carbon::now()->subDays(1),
            'contact_method' => 'whatsapp',
            'result_notes' => 'Sudah menghubungi pemilik via WhatsApp. Toples sempat tergeser karena penataan ulang rak dan akan diletakkan kembali di depan kasir.',
            'next_action' => 'Cek posisi display saat pengiriman rutin berikutnya.',
            'status' => 'dalam_proses',
        ]);

        CrmAlert::updateOrCreate(
            [
                'warung_id' => $createdWarungs[4]->id,
                'trigger_type' => 'tanpa_restock_2_siklus',
            ],
            [
                'supplier_id' => $supplier->id,
                'category' => 'churn_prevention',
                'trigger_period' => Carbon::now()->format('Y-m'),
                'description' => 'Sudah 35 hari belum ada pengiriman ulang ke Kios Snack Sejahtera Mas Danang (melebihi 2 siklus rutin 28 hari). Perlu konfirmasi keaktifan mitra.',
                'evidence_data' => [
                    'last_visit' => Carbon::now()->subDays(35)->format('Y-m-d'),
                    'days_inactive' => 35,
                    'delivery_interval' => 14,
                ],
                'status' => 'perlu_dihubungi',
            ]
        );

        // ==========================================
        // 7. REKOMENDASI WMA AWAL
        // ==========================================
        StockRecommendation::updateOrCreate(
            [
                'warung_id' => $createdWarungs[0]->id,
                'calculation_date' => Carbon::now()->toDateString(),
            ],
            [
                'supplier_id' => $supplier->id,
                'product_id' => $product->id,
                'forecast_quantity' => 18.2,
                'recommended_quantity' => 19,
                'approved_quantity' => 19,
                'consignment_mode' => 'A',
                'source_periods' => [12, 16, 22],
                'weights_used' => [0.20, 0.30, 0.50],
                'data_status' => 'cukup',
                'adjustment_reason' => 'Sesuai rekomendasi WMA 3 periode meningkat.',
            ]
        );

        // ==========================================
        // 8. DATA CONTOH PERMINTAAN TAMBAHAN STOK (3 STATUS BERBEDA)
        // ==========================================
        PengajuanStok::firstOrCreate(
            [
                'warung_id' => $createdWarungs[0]->id,
                'tanggal_pengajuan' => Carbon::now()->subDays(2)->toDateString(),
            ],
            [
                'jumlah_diminta' => 15,
                'status' => 'pending',
                'catatan' => 'Toples keripik pisang hampir kosong menjelang akhir pekan, mohon tambahan 15 bungkus.',
                'catatan_pemasok' => null,
            ]
        );

        PengajuanStok::firstOrCreate(
            [
                'warung_id' => $createdWarungs[1]->id,
                'tanggal_pengajuan' => Carbon::now()->subDays(4)->toDateString(),
            ],
            [
                'jumlah_diminta' => 10,
                'status' => 'diproses',
                'catatan' => 'Persiapan hari pasar minggu ini, mohon tambahan 10 bungkus.',
                'catatan_pemasok' => 'Sudah masuk rencana muatan pengiriman jadwal berikutnya.',
                'tanggal_diproses' => Carbon::now()->subDay(),
            ]
        );

        PengajuanStok::firstOrCreate(
            [
                'warung_id' => $createdWarungs[2]->id,
                'tanggal_pengajuan' => Carbon::now()->subDays(10)->toDateString(),
            ],
            [
                'jumlah_diminta' => 10,
                'status' => 'selesai',
                'catatan' => 'Pesanan tambahan untuk acara warga sekitar warung.',
                'catatan_pemasok' => 'Stok telah diserahterimakan pada kunjungan reguler.',
                'tanggal_diproses' => Carbon::now()->subDays(9),
            ]
        );

        StockRequest::firstOrCreate(
            [
                'warung_id' => $createdWarungs[0]->id,
                'supplier_id' => $supplier->id,
                'product_id' => $product->id,
                'requested_quantity' => 15,
            ],
            [
                'reason' => 'Toples keripik pisang hampir kosong menjelang akhir pekan.',
                'status' => 'menunggu',
                'requested_at' => Carbon::now()->subDays(2),
            ]
        );
    }

    /**
     * Helper untuk membuat 1 siklus konsinyasi di tabel stok_penjualans (idempotent).
     */
    private function seedConsignmentCycle(
        Warung $warung,
        Product $product,
        Carbon $startDate,
        Carbon $endDate,
        int $distributed,
        int $sold,
        int $remaining,
        int $withdrawn,
        string $notes
    ): void {
        $decision = StokPenjualan::hitungKeputusan($distributed, $remaining);
        $rekomendasiTitip = (int) $decision['rekomendasi_titip'];
        $keputusanText = $decision['ringkasan'] . ' (' . $decision['label'] . ')';

        StokPenjualan::updateOrCreate(
            [
                'warung_id' => $warung->id,
                'tanggal_titip' => $startDate->toDateString(),
                'tanggal_cek' => $endDate->toDateString(),
            ],
            [
                'product_id' => $product->id,
                'tipe_transaksi' => 'sesi',
                'jumlah_titip' => $rekomendasiTitip,
                'old_stock_withdrawn' => $withdrawn,
                'stok_sebelumnya' => $distributed,
                'jumlah_laku' => $sold,
                'sisa_stok' => $remaining,
                'sisa_fisik' => $remaining,
                'total_pendapatan' => $sold * 12000,
                'catatan' => $notes,
                'keputusan_stok' => $keputusanText,
            ]
        );
    }
}
