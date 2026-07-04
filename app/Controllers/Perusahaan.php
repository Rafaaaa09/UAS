<?php

namespace App\Controllers;

use App\Models\PerusahaanModel;

class Perusahaan extends BaseController
{

    public function index()
    {
        $model = new PerusahaanModel();

        $data['perusahaan'] = $model->first();

        return view('admin/perusahaan/index', $data);
    }


    public function update()
    {
        $model = new PerusahaanModel();

        $data = [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'alamat'          => $this->request->getPost('alamat'),
            'email'           => $this->request->getPost('email'),
            'telepon'         => $this->request->getPost('telepon')
        ];

        $model->update(1, $data);

        return redirect()->to('/perusahaan');
    }

}