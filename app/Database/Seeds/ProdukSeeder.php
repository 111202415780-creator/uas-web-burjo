<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_produk' => 'Detergen',
                'harga' => 25000,
                'stok' => 10
            ],
            [
                'nama_produk' => 'Pewangi',
                'harga' => 15000,
                'stok' => 20
            ],
            [
                'nama_produk' => 'Pemutih',
                'harga' => 18000,
                'stok' => 15
            ]
        ];

        $this->db->table('produk')->insertBatch($data);
    }
}