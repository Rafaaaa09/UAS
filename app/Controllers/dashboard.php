<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\GaleriModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $produk = new ProdukModel();
        $galeri = new GaleriModel();
        $user = new UserModel();

        $data = [
            'totalProduk' => $produk->countAll(),
            'totalGaleri' => $galeri->countAll(),
            'totalUser' => $user->countAll()
        ];

        return view('admin/dashboard', $data);
    }
}