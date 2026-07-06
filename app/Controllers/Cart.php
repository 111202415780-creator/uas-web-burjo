<?php

namespace App\Controllers;

use App\Models\MenuModel;
use App\Libraries\Cart as CartLibrary;

class Cart extends BaseController
{
    protected $cart;
    protected $menu;

    public function __construct()
    {
        $this->cart = new CartLibrary();
        $this->menu = new MenuModel();
    }

    public function index()
    {
        $data = [
            'cart' => $this->cart->contents(),
            'total' => $this->cart->total()
        ];

        return view('cart/index', $data);
    }

    public function insert($id)
    {
        $menu = $this->menu->find($id);

        if(!$menu){
            return redirect()->to('/menu');
        }

        $this->cart->insert([
            'id' => $menu['id_menu'],
            'name' => $menu['nama_menu'],
            'price' => $menu['harga'],
            'qty' => 1
        ]);

        return redirect()->to('/cart');
    }

    public function update()
    {
        $qty = $this->request->getPost('qty');

        foreach($qty as $id=>$jumlah){

            $this->cart->update($id,$jumlah);

        }

        return redirect()->to('/cart');
    }

    public function remove($id)
    {
        $this->cart->remove($id);

        return redirect()->to('/cart');
    }

    public function destroy()
    {
        $this->cart->destroy();

        return redirect()->to('/cart');
    }
}