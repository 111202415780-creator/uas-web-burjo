<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function proses()
    {
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                session()->set([
                    'login'    => true,
                    'username' => $user['username'],
                    'nama'     => $user['nama'],
                    'level'    => 'Administrator'
                ]);

                return redirect()->to('/dashboard');
            }
        }

        return redirect()->back()->with('error', 'Username atau Password Salah');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}