<?php

namespace App\Controllers;
use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function process()
    {
        $model = new UserModel();
        $user = $model->where('username', $this->request->getPost('username'))->first();

        if($user && $user['password'] == $this->request->getPost('password')){
            echo "Login Berhasil";
        } else {
            echo "Login Gagal";
        }
    }
}