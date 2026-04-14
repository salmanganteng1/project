<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SampleSeeder extends Seeder
{
    public function run()
    {
        // Admin default: admin / admin123
        $this->db->table('users')->insert([
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ]);

        $this->db->table('cafe')->insertBatch([
            ['nama' => 'Cafe Rinjani', 'alamat' => 'Selong Barat', 'fasilitas' => 'WiFi, AC, Parkir', 'harga' => 25000, 'rating' => 4.5],
            ['nama' => 'Kopi Selaparang', 'alamat' => 'Selong Timur', 'fasilitas' => 'WiFi, Smoking Area', 'harga' => 18000, 'rating' => 4.2],
            ['nama' => 'Lombok Beans', 'alamat' => 'Selong Tengah', 'fasilitas' => 'WiFi, Meeting Room', 'harga' => 30000, 'rating' => 4.7],
        ]);

        $this->db->table('kriteria')->insertBatch([
            ['nama_kriteria' => 'Harga', 'tipe' => 'cost', 'prioritas_roc' => 1, 'bobot' => 0],
            ['nama_kriteria' => 'Rating', 'tipe' => 'benefit', 'prioritas_roc' => 2, 'bobot' => 0],
            ['nama_kriteria' => 'Fasilitas', 'tipe' => 'benefit', 'prioritas_roc' => 3, 'bobot' => 0],
        ]);
    }
}
