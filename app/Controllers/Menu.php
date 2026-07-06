<?php

namespace App\Controllers;

use App\Models\MenuModel;

class Menu extends BaseController
{
    protected $menu;

    public function __construct()
    {
        $this->menu = new MenuModel();
        helper(['form']);
    }

    public function index()
    {
        $data = [
            'menu' => $this->menu->findAll()
        ];

        return view('menu/index', $data);
    }

    public function tambah()
    {
        return view('menu/tambah');
    }

    public function simpan()
    {

        $rules = [
            'nama_menu' => 'required',
            'kategori'  => 'required',
            'harga'     => 'required|numeric',
            'stok'      => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $this->menu->save([
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => $this->request->getPost('harga'),
            'stok'      => $this->request->getPost('stok')
        ]);

        return redirect()->to('/menu')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'menu' => $this->menu->find($id)
        ];

        return view('menu/edit', $data);
    }

    public function update($id)
    {

        $rules = [
            'nama_menu' => 'required',
            'kategori'  => 'required',
            'harga'     => 'required|numeric',
            'stok'      => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $this->menu->update($id, [
            'nama_menu' => $this->request->getPost('nama_menu'),
            'kategori'  => $this->request->getPost('kategori'),
            'harga'     => $this->request->getPost('harga'),
            'stok'      => $this->request->getPost('stok')
        ]);

        return redirect()->to('/menu')
            ->with('success', 'Menu berhasil diubah');
    }

    public function hapus($id)
    {
        $this->menu->delete($id);

        return redirect()->to('/menu')
            ->with('success', 'Menu berhasil dihapus');
    }
}