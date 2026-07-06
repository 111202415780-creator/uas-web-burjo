<?php

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $menuModel       = new MenuModel();
        $pelangganModel  = new PelangganModel();
        $transaksiModel  = new TransaksiModel();

        // Keranjang
        $cart = session()->get('cart') ?? [];

        $totalCart = 0;

        foreach ($cart as $item) {
            $totalCart += $item['qty'];
        }

        // Total Pendapatan
        $pendapatan = $transaksiModel
            ->selectSum('total')
            ->first();

        // Total Transaksi
        $totalTransaksi = $transaksiModel->countAllResults();

        $data = [

            'namaAdmin'       => session()->get('nama'),

            'totalMenu'       => $menuModel->countAllResults(),

            'totalPelanggan'  => $pelangganModel->countAllResults(),

            'totalCart'       => $totalCart,

            'pendapatan'      => $pendapatan['total'] ?? 0,

            'totalTransaksi'  => $totalTransaksi,

            'tanggal'         => date('d F Y'),

            'jam'             => date('H:i')

        ];

        return view('dashboard/index', $data);
    }
}