<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BengkelSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('categories')->insertBatch([
            ['name' => 'Service Rutin', 'description' => 'Service berkala seperti oli, filter, dll'],
            ['name' => 'Perbaikan Mesin', 'description' => 'Perbaikan masalah mesin dan komponennya'],
            ['name' => 'Perawatan Ban', 'description' => 'Ganti ban, balancing, alignment'],
            ['name' => 'Body & Cat', 'description' => 'Perbaikan body dan pengecatan ulang'],
            ['name' => 'Kelistrikan', 'description' => 'Perbaikan sistem lampu, aki, dan komponen listrik'],
        ]);

        $this->db->table('services')->insertBatch([
            ['category_id' => 1, 'name' => 'Service Ringan (Oli + Filter)', 'price' => 150000, 'description' => 'Ganti oli mesin dan filter oli', 'estimated_time' => 30, 'is_active' => 1],
            ['category_id' => 1, 'name' => 'Service Sedang (Oli + Filter + Cek)', 'price' => 200000, 'description' => 'Service lengkap+inspeksi整体', 'estimated_time' => 45, 'is_active' => 1],
            ['category_id' => 1, 'name' => 'Service Berat (Full Service)', 'price' => 350000, 'description' => 'Full service semua komponen', 'estimated_time' => 90, 'is_active' => 1],
            ['category_id' => 2, 'name' => 'Tune Up', 'price' => 250000, 'description' => 'Penyetelan mesin dan busi', 'estimated_time' => 60, 'is_active' => 1],
            ['category_id' => 2, 'name' => 'Ganti Kampas Rem', 'price' => 180000, 'description' => 'Ganti kampas rem depan/belakang', 'estimated_time' => 40, 'is_active' => 1],
            ['category_id' => 2, 'name' => 'Perbaikan Kopling', 'price' => 400000, 'description' => 'Perbaikan sistem kopling', 'estimated_time' => 120, 'is_active' => 1],
            ['category_id' => 3, 'name' => 'Ganti Ban Depan', 'price' => 500000, 'description' => 'Ganti 2 ban depan+penyetelan', 'estimated_time' => 30, 'is_active' => 1],
            ['category_id' => 3, 'name' => 'Ganti Ban Belakang', 'price' => 500000, 'description' => 'Ganti 2 ban belakang+penyetelan', 'estimated_time' => 30, 'is_active' => 1],
            ['category_id' => 3, 'name' => 'Wheel Balancing', 'price' => 50000, 'description' => 'Penyeimbangan roda', 'estimated_time' => 20, 'is_active' => 1],
            ['category_id' => 3, 'name' => 'Wheel Alignment', 'price' => 100000, 'description' => 'Penyekanan sudut roda', 'estimated_time' => 30, 'is_active' => 1],
            ['category_id' => 4, 'name' => ' Poles Body', 'price' => 300000, 'description' => 'Pemolesan body mobil', 'estimated_time' => 120, 'is_active' => 1],
            ['category_id' => 4, 'name' => 'Cat Spot (1 panel)', 'price' => 500000, 'description' => 'Pengecatan 1 panel body', 'estimated_time' => 180, 'is_active' => 1],
            ['category_id' => 5, 'name' => 'Ganti Aki', 'price' => 350000, 'description' => 'Ganti aki baru+install', 'estimated_time' => 20, 'is_active' => 1],
            ['category_id' => 5, 'name' => 'Perbaikan Lampu', 'price' => 100000, 'description' => 'Perbaikan sistem lampu', 'estimated_time' => 30, 'is_active' => 1],
            ['category_id' => 5, 'name' => 'Audio/ multimedia', 'price' => 250000, 'description' => 'Install audio baru', 'estimated_time' => 60, 'is_active' => 1],
        ]);

        $this->db->table('users')->insertBatch([
            ['name' => 'Admin Utama', 'email' => 'admin@bengkel.com', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'no_hp' => '081234567890', 'alamat' => 'Jl. Merdeka No.1 Jakarta'],
            ['name' => 'Budi Mekanik', 'email' => 'budi@bengkel.com', 'password' => password_hash('budi123', PASSWORD_DEFAULT), 'role' => 'mechanic', 'no_hp' => '081234567891', 'alamat' => 'Jl. Kemang No.5 Jakarta'],
            ['name' => 'Joko Mekanik', 'email' => 'joko@bengkel.com', 'password' => password_hash('joko123', PASSWORD_DEFAULT), 'role' => 'mechanic', 'no_hp' => '081234567892', 'alamat' => 'Jl. Blok M No.3 Jakarta'],
            ['name' => 'Andi Customer', 'email' => 'andi@bengkel.com', 'password' => password_hash('andi123', PASSWORD_DEFAULT), 'role' => 'customer', 'no_hp' => '081234567893', 'alamat' => 'Jl. Sudirman No.10 Jakarta'],
            ['name' => 'Siti Customer', 'email' => 'siti@bengkel.com', 'password' => password_hash('siti123', PASSWORD_DEFAULT), 'role' => 'customer', 'no_hp' => '081234567894', 'alamat' => 'Jl. Thamrin No.5 Jakarta'],
        ]);

        $this->db->table('vehicles')->insertBatch([
            ['user_id' => 4, 'plat_no' => 'B 1234 ABC', 'merk' => 'Toyota', 'tipe' => 'Avanza', 'tahun' => 2020],
            ['user_id' => 4, 'plat_no' => 'B 5678 DEF', 'merk' => 'Honda', 'tipe' => 'Civic', 'tahun' => 2018],
            ['user_id' => 5, 'plat_no' => 'B 9012 GHI', 'merk' => 'Suzuki', 'tipe' => 'Ertiga', 'tahun' => 2021],
        ]);

        $this->db->table('bookings')->insertBatch([
            ['user_id' => 4, 'vehicle_id' => 1, 'service_id' => 1, 'mechanic_id' => 2, 'booking_date' => '2026-04-25', 'booking_time' => '09:00:00', 'status' => 'done', 'complaint' => 'Service berkala', 'diagnosis' => 'Oli perlu diganti, filter kotor', 'total_price' => 175000, 'created_at' => '2026-04-20 10:00:00'],
            ['user_id' => 4, 'vehicle_id' => 2, 'service_id' => 4, 'mechanic_id' => 3, 'booking_date' => '2026-04-28', 'booking_time' => '10:00:00', 'status' => 'process', 'complaint' => 'Mesin kurang responsif', 'diagnosis' => 'Perlu tune up', 'total_price' => null, 'created_at' => '2026-04-26 14:00:00'],
            ['user_id' => 5, 'vehicle_id' => 3, 'service_id' => 7, 'mechanic_id' => 2, 'booking_date' => '2026-04-30', 'booking_time' => '08:00:00', 'status' => 'confirmed', 'complaint' => 'Ban bocor', 'diagnosis' => null, 'total_price' => null, 'created_at' => '2026-04-27 09:00:00'],
        ]);

        $this->db->table('reviews')->insertBatch([
            ['booking_id' => 1, 'rating' => 5, 'comment' => 'Service cepat dan memuaskan', 'created_at' => '2026-04-25 12:00:00'],
        ]);
    }
}