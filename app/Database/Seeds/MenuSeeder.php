<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_menu' => 'Indomie Goreng',
                'kategori' => 'Makanan',
                'harga' => 12000,
                'stok' => 20
            ],
            [
                'nama_menu' => 'Nasi Telur',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'stok' => 15
            ],
            [
                'nama_menu' => 'Es Teh',
                'kategori' => 'Minuman',
                'harga' => 5000,
                'stok' => 30
            ]
        ];

        $this->db->table('menu')->insertBatch($data);
    }
}