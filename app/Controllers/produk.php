<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Produk extends BaseController
{

    public function index()
    {
        $model = new ProdukModel();
        $data['produk'] = $model->findAll();

        return view('admin/produk/index', $data);
    }

    public function create()
    {
        return view('admin/produk/create');
    }

    public function store()
    {
        $model = new ProdukModel();

        $file = $this->request->getFile('foto');
        $namaFoto = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFoto = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $namaFoto);
        }

        $model->save([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto' => $namaFoto
        ]);

        return redirect()->to('/produk');
    }

    public function edit($id)
    {
        $model = new ProdukModel();
        $data['produk'] = $model->find($id);

        return view('admin/produk/edit', $data);
    }

    public function update($id)
    {
        $model = new ProdukModel();

        $produk = $model->find($id);

        $file = $this->request->getFile('foto');
        $namaFoto = $produk['foto'];

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $namaFoto = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $namaFoto);
        }

        $model->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => $this->request->getPost('harga'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto' => $namaFoto
        ]);

        return redirect()->to('/produk');
    }

    public function delete($id)
    {
        $model = new ProdukModel();

        $produk = $model->find($id);

        if ($produk['foto'] && file_exists(ROOTPATH . 'public/uploads/' . $produk['foto'])) {
            unlink(ROOTPATH . 'public/uploads/' . $produk['foto']);
        }

        $model->delete($id);

        return redirect()->to('/produk');
    }
}