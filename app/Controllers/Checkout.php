<?php

namespace App\Controllers;

use App\Libraries\Cart as CartLibrary;
use App\Models\TransaksiModel;

class Checkout extends BaseController
{
    protected $cart;
    protected $transaksi;

    public function __construct()
    {
        $this->cart = new CartLibrary();
        $this->transaksi = new TransaksiModel();
    }

    public function index()
    {
        $data = [
            'cart'  => $this->cart->contents(),
            'total' => $this->cart->total()
        ];

        return view('checkout/index', $data);
    }

    public function simpan()
    {
        if (empty($this->cart->contents())) {

            return redirect()->to('/cart');

        }

        $nota = 'TRX' . date('YmdHis');

        $data = [

            'no_nota' => $nota,

            'nama' => $this->request->getPost('nama'),

            'meja' => $this->request->getPost('meja'),

            'total' => $this->cart->total(),

            'tanggal' => date('Y-m-d H:i:s')

        ];

        $this->transaksi->insert($data);

        session()->set('checkout', [

            'nota' => $nota,

            'nama' => $data['nama'],

            'meja' => $data['meja'],

            'cart' => $this->cart->contents(),

            'total' => $data['total'],

            'tanggal' => $data['tanggal']

        ]);

        $this->cart->destroy();

        return redirect()->to('/pdf');
    }
}