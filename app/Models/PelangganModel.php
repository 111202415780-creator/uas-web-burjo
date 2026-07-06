<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $returnType = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nama',
        'alamat',
        'no_hp'
    ];

    protected $validationRules = [
        'nama'    => 'required|min_length[3]',
        'alamat'  => 'required',
        'no_hp'   => 'required|numeric'
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama wajib diisi',
            'min_length' => 'Minimal 3 karakter'
        ],
        'alamat' => [
            'required' => 'Alamat wajib diisi'
        ],
        'no_hp' => [
            'required' => 'No HP wajib diisi',
            'numeric'  => 'No HP harus angka'
        ]
    ];
}