<?php

namespace App\Libraries;

class Cart
{
    protected $session;
    protected $cart;

    public function __construct()
    {
        $this->session = session();
        $this->cart = $this->session->get('cart') ?? [];
    }

    public function insert($data)
    {
        $id = $data['id'];

        if(isset($this->cart[$id])){

            $this->cart[$id]['qty'] += $data['qty'];

        }else{

            $this->cart[$id] = $data;

        }

        $this->session->set('cart',$this->cart);
    }

    public function update($id,$qty)
    {
        if(isset($this->cart[$id])){

            $this->cart[$id]['qty']=$qty;

            $this->session->set('cart',$this->cart);

        }
    }

    public function remove($id)
    {
        unset($this->cart[$id]);

        $this->session->set('cart',$this->cart);
    }

    public function destroy()
    {
        $this->session->remove('cart');
    }

    public function contents()
    {
        return $this->session->get('cart') ?? [];
    }

    public function total()
    {

        $total=0;

        foreach($this->contents() as $item){

            $total += $item['price']*$item['qty'];

        }

        return $total;

    }

}