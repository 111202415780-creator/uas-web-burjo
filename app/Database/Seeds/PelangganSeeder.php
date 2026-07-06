<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama' => 'Andi',
                'alamat' => 'Jl. Merdeka No. 10',
                'no_hp' => '081234567890'
            ],
            [
                'nama' => 'Budi',
                'alamat' => 'Jl. Mawar No. 5',
                'no_hp' => '082345678901'
            ],
            [
                'nama' => 'Siti',
                'alamat' => 'Jl. Melati No. 8',
                'no_hp' => '083456789012'
            ]
        ];

        $this->db->table('pelanggan')->insertBatch($data);
    }
}