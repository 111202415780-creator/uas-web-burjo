<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelanggan;

    public function __construct()
    {
        $this->pelanggan = new PelangganModel();
        helper(['form']);
    }

    public function index()
    {
        $data = [
            'pelanggan' => $this->pelanggan->findAll()
        ];

        return view('pelanggan/index', $data);
    }

    public function tambah()
    {
        return view('pelanggan/tambah');
    }

    public function simpan()
    {
        $this->pelanggan->save([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat'         => $this->request->getPost('alamat'),
            'no_hp'          => $this->request->getPost('no_hp')
        ]);

        return redirect()->to('/pelanggan')
            ->with('success', 'Data pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['pelanggan'] = $this->pelanggan->find($id);

        return view('pelanggan/edit', $data);
    }

    public function update($id)
    {
        $this->pelanggan->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat'         => $this->request->getPost('alamat'),
            'no_hp'          => $this->request->getPost('no_hp')
        ]);

        return redirect()->to('/pelanggan')
            ->with('success', 'Data pelanggan berhasil diubah');
    }

    public function hapus($id)
    {
        $this->pelanggan->delete($id);

        return redirect()->to('/pelanggan')
            ->with('success', 'Data pelanggan berhasil dihapus');
    }
}