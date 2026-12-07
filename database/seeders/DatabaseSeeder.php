<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kondisi;
use App\Models\Lokasi;
use App\Models\Mutasi;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin Inventaris',
            'email' => 'admin@inventaris.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Laborans
        $laboran1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@inventaris.test',
            'password' => bcrypt('password'),
            'role' => 'laboran',
            'email_verified_at' => now(),
        ]);

        $laboran2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@inventaris.test',
            'password' => bcrypt('password'),
            'role' => 'laboran',
            'email_verified_at' => now(),
        ]);

        // Create Lokasi
        $lokasi1 = Lokasi::create(['nama' => 'Lab Komputer 1', 'keterangan' => 'Laboratorium komputer lantai 1']);
        $lokasi2 = Lokasi::create(['nama' => 'Lab Komputer 2', 'keterangan' => 'Laboratorium komputer lantai 2']);
        $lokasi3 = Lokasi::create(['nama' => 'Lab Jaringan', 'keterangan' => 'Laboratorium jaringan dan keamanan']);
        $lokasi4 = Lokasi::create(['nama' => 'Lab Multimedia', 'keterangan' => 'Laboratorium desain dan multimedia']);
        $lokasi5 = Lokasi::create(['nama' => 'Gudang Barang', 'keterangan' => 'Gudang penyimpanan barang cadangan']);

        // Create Kondisi
        $kondisiBaik = Kondisi::create(['kode' => 'Baik', 'nama' => 'Baik', 'keterangan' => 'Barang dalam kondisi baik dan siap pakai']);
        $kondisiRusakRingan = Kondisi::create(['kode' => 'Rusak Ringan', 'nama' => 'Rusak Ringan', 'keterangan' => 'Barang rusak ringan, bisa diperbaiki']);
        $kondisiRusakBerat = Kondisi::create(['kode' => 'Rusak Berat', 'nama' => 'Rusak Berat', 'keterangan' => 'Barang rusak berat, tidak bisa diperbaiki']);
        $kondisiDihapuskan = Kondisi::create(['kode' => 'Dihapuskan', 'nama' => 'Dihapuskan', 'keterangan' => 'Barang sudah dihapuskan dari inventaris']);

        // Create Barang
        $barangs = [
            [
                'kode' => 'BRG-001',
                'nama' => 'Desktop PC Dell OptiPlex 7090',
                'spesifikasi' => 'Intel i7-11700, 16GB RAM, 512GB SSD, Windows 11 Pro',
                'lokasi_id' => $lokasi1->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 20,
                'harga_satuan' => 12500000,
                'tanggal_perolehan' => '2023-01-15',
                'sumber_dana' => 'Dana BOS',
            ],
            [
                'kode' => 'BRG-002',
                'nama' => 'Monitor Dell 24" P2422H',
                'spesifikasi' => '24 inch, Full HD, IPS, 75Hz, HDMI/DP',
                'lokasi_id' => $lokasi1->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 20,
                'harga_satuan' => 2200000,
                'tanggal_perolehan' => '2023-01-15',
                'sumber_dana' => 'Dana BOS',
            ],
            [
                'kode' => 'BRG-003',
                'nama' => 'Laptop ASUS Vivobook 15',
                'spesifikasi' => 'AMD Ryzen 5 5500U, 8GB RAM, 512GB SSD, 15.6" FHD',
                'lokasi_id' => $lokasi2->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 15,
                'harga_satuan' => 7800000,
                'tanggal_perolehan' => '2023-03-20',
                'sumber_dana' => 'Dana DIPA',
            ],
            [
                'kode' => 'BRG-004',
                'nama' => 'Switch Cisco Catalyst 2960X',
                'spesifikasi' => '24 Port Gigabit, 4 SFP+, Layer 2',
                'lokasi_id' => $lokasi3->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 5,
                'harga_satuan' => 8500000,
                'tanggal_perolehan' => '2022-11-10',
                'sumber_dana' => 'Hibah Kemendikbud',
            ],
            [
                'kode' => 'BRG-005',
                'nama' => 'Router MikroTik CCR1009',
                'spesifikasi' => '9 Port Gigabit, 1GB RAM, RouterOS Level 6',
                'lokasi_id' => $lokasi3->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 2,
                'harga_satuan' => 4200000,
                'tanggal_perolehan' => '2022-11-10',
                'sumber_dana' => 'Hibah Kemendikbud',
            ],
            [
                'kode' => 'BRG-006',
                'nama' => 'MacBook Pro 14 M2 Pro',
                'spesifikasi' => 'M2 Pro 10-core, 16GB RAM, 512GB SSD, 14.2" Liquid Retina XDR',
                'lokasi_id' => $lokasi4->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 10,
                'harga_satuan' => 28500000,
                'tanggal_perolehan' => '2023-06-01',
                'sumber_dana' => 'Dana Penelitian',
            ],
            [
                'kode' => 'BRG-007',
                'nama' => 'Drawing Tablet Wacom Cintiq 16',
                'spesifikasi' => '15.6" Full HD, 8192 level pressure, Pen Pro 2',
                'lokasi_id' => $lokasi4->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 8,
                'harga_satuan' => 9800000,
                'tanggal_perolehan' => '2023-06-01',
                'sumber_dana' => 'Dana Penelitian',
            ],
            [
                'kode' => 'BRG-008',
                'nama' => 'Proyektor Epson EB-1785W',
                'spesifikasi' => '3000 Lumens, WXGA, Wireless, 1.6kg',
                'lokasi_id' => $lokasi1->id,
                'kondisi_id' => $kondisiRusakRingan->id,
                'jumlah' => 3,
                'harga_satuan' => 6500000,
                'tanggal_perolehan' => '2021-08-15',
                'sumber_dana' => 'Dana BOS',
            ],
            [
                'kode' => 'BRG-009',
                'nama' => 'Printer HP LaserJet Pro M404dn',
                'spesifikasi' => 'Monochrome, 40ppm, Duplex, Ethernet/WiFi',
                'lokasi_id' => $lokasi5->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 4,
                'harga_satuan' => 3800000,
                'tanggal_perolehan' => '2023-02-10',
                'sumber_dana' => 'Dana BOS',
            ],
            [
                'kode' => 'BRG-010',
                'nama' => 'UPS APC Back-UPS 1200VA',
                'spesifikasi' => '1200VA/720W, 6 Outlets, AVR, LCD Display',
                'lokasi_id' => $lokasi3->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 6,
                'harga_satuan' => 1800000,
                'tanggal_perolehan' => '2022-11-10',
                'sumber_dana' => 'Hibah Kemendikbud',
            ],
            [
                'kode' => 'BRG-011',
                'nama' => 'Kabel UTP Cat6 305m',
                'spesifikasi' => 'Solid Copper, 305 meter/box, Biru',
                'lokasi_id' => $lokasi5->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 10,
                'harga_satuan' => 1200000,
                'tanggal_perolehan' => '2023-04-01',
                'sumber_dana' => 'Dana Operasional',
            ],
            [
                'kode' => 'BRG-012',
                'nama' => 'Access Point Ubiquiti U6-Lite',
                'spesifikasi' => 'WiFi 6, 2x2 MIMO, PoE+, 300Mbps 2.4GHz + 1200Mbps 5GHz',
                'lokasi_id' => $lokasi3->id,
                'kondisi_id' => $kondisiBaik->id,
                'jumlah' => 8,
                'harga_satuan' => 2100000,
                'tanggal_perolehan' => '2023-05-15',
                'sumber_dana' => 'Dana Penelitian',
            ],
        ];

        foreach ($barangs as $data) {
            Barang::create($data);
        }

        // Create Peminjaman samples
        $barangList = Barang::all();

        $peminjamanData = [
            [
                'kode' => 'PJM-20240115-ABCDE',
                'user_id' => $laboran1->id,
                'barang_id' => $barangList->where('kode', 'BRG-003')->first()->id,
                'jumlah' => 2,
                'tanggal_pinjam' => '2024-01-15',
                'tanggal_kembali_rencana' => '2024-01-22',
                'tanggal_kembali_aktual' => '2024-01-20',
                'status' => 'dikembalikan',
                'keperluan' => 'Praktikum Pemrograman Web',
                'catatan' => 'Dikembalikan tepat waktu',
                'approved_by' => $admin->id,
                'approved_at' => '2024-01-14 10:00:00',
            ],
            [
                'kode' => 'PJM-20240118-FGHIJ',
                'user_id' => $laboran2->id,
                'barang_id' => $barangList->where('kode', 'BRG-006')->first()->id,
                'jumlah' => 1,
                'tanggal_pinjam' => '2024-01-18',
                'tanggal_kembali_rencana' => '2024-01-25',
                'tanggal_kembali_aktual' => '2024-01-30',
                'status' => 'dikembalikan',
                'keperluan' => 'Desain UI/UX Mata Kuliah Multimedia',
                'catatan' => 'Terlambat 5 hari',
                'approved_by' => $admin->id,
                'approved_at' => '2024-01-17 14:30:00',
            ],
            [
                'kode' => 'PJM-20240120-KLMNO',
                'user_id' => $laboran1->id,
                'barang_id' => $barangList->where('kode', 'BRG-004')->first()->id,
                'jumlah' => 1,
                'tanggal_pinjam' => '2024-01-20',
                'tanggal_kembali_rencana' => '2024-01-27',
                'status' => 'dipinjam',
                'keperluan' => 'Praktikum Jaringan Komputer',
                'catatan' => 'Sedang dipakai',
                'approved_by' => $admin->id,
                'approved_at' => '2024-01-19 09:00:00',
            ],
            [
                'kode' => 'PJM-20240122-PQRST',
                'user_id' => $laboran2->id,
                'barang_id' => $barangList->where('kode', 'BRG-012')->first()->id,
                'jumlah' => 2,
                'tanggal_pinjam' => '2024-01-22',
                'tanggal_kembali_rencana' => '2024-01-29',
                'status' => 'dipinjam',
                'keperluan' => 'Survey Area WiFi Kampus',
                'catatan' => 'Menunggu persetujuan',
                'approved_by' => $admin->id,
                'approved_at' => '2024-01-21 16:00:00',
            ],
        ];

        foreach ($peminjamanData as $data) {
            Peminjaman::create($data);
        }

        // Create Mutasi samples (lokasi/kondisi barang di atas adalah kondisi sesudah mutasi)
        Mutasi::create([
            'kode' => 'MTS-20261005-AB12C',
            'barang_id' => $barangList->where('kode', 'BRG-008')->first()->id,
            'lokasi_asal_id' => $lokasi2->id,
            'lokasi_tujuan_id' => $lokasi1->id,
            'kondisi_lama_id' => $kondisiBaik->id,
            'kondisi_baru_id' => $kondisiRusakRingan->id,
            'user_id' => $admin->id,
            'tanggal' => '2026-10-05',
            'keterangan' => 'Dipindah ke Lab Komputer 1, lampu proyektor redup',
        ]);
        Mutasi::create([
            'kode' => 'MTS-20261102-DE34F',
            'barang_id' => $barangList->where('kode', 'BRG-009')->first()->id,
            'lokasi_asal_id' => $lokasi1->id,
            'lokasi_tujuan_id' => $lokasi5->id,
            'kondisi_lama_id' => $kondisiBaik->id,
            'kondisi_baru_id' => $kondisiBaik->id,
            'user_id' => $admin->id,
            'tanggal' => '2026-11-02',
            'keterangan' => 'Disimpan di gudang sebagai cadangan',
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@inventaris.test / password');
        $this->command->info('Laboran 1: budi@inventaris.test / password');
        $this->command->info('Laboran 2: siti@inventaris.test / password');
    }
}