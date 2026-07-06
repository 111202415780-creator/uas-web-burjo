<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table            = 'menu';
    protected $primaryKey       = 'id_menu';

    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nama_menu',
        'kategori',
        'harga',
        'stok'
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'nama_menu' => 'required|min_length[3]',
        'kategori'  => 'required',
        'harga'     => 'required|numeric',
        'stok'      => 'required|numeric'
    ];

    protected $validationMessages = [
        'nama_menu' => [
            'required'   => 'Nama menu wajib diisi.',
            'min_length' => 'Nama menu minimal 3 karakter.'
        ],
        'kategori' => [
            'required' => 'Kategori wajib dipilih.'
        ],
        'harga' => [
            'required' => 'Harga wajib diisi.',
            'numeric'  => 'Harga harus berupa angka.'
        ],
        'stok' => [
            'required' => 'Stok wajib diisi.',
            'numeric'  => 'Stok harus berupa angka.'
        ]
    ];
}