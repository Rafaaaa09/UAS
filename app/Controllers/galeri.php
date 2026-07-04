<?php

namespace App\Controllers;

use App\Models\GaleriModel;

class Galeri extends BaseController
{
    // ================== BACKEND ADMIN ==================
    public function index()
    {
        $model = new GaleriModel();
        $data['galeri'] = $model->orderBy('id', 'DESC')->findAll();
        return view('admin/galeri/index', $data);
    }

    public function create()
    {
        return view('admin/galeri/create');
    }

    public function store()
    {
        $file = $this->request->getFile('foto');
        $fotoName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fotoName = $file->getRandomName();
            $file->move(FCPATH.'uploads', $fotoName); // public/uploads
        }

        $model = new GaleriModel();
        $model->save([
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto' => $fotoName
        ]);

        return redirect()->to('/galeri');
    }

    public function edit($id)
    {
        $model = new GaleriModel();
        $galeri = $model->find($id);

        if (!$galeri) {
            return redirect()->to('/galeri')->with('error', 'Data galeri tidak ditemukan.');
        }

        $data['galeri'] = $galeri;
        return view('admin/galeri/edit', $data);
    }

    public function update($id)
    {
        $model = new GaleriModel();
        $galeri = $model->find($id);

        $file = $this->request->getFile('foto');
        $fotoName = $galeri['foto']; // pakai foto lama jika tidak diupdate

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fotoName = $file->getRandomName();
            $file->move(FCPATH.'uploads', $fotoName);
        }

        $model->update($id, [
            'judul' => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'foto' => $fotoName
        ]);

        return redirect()->to('/galeri');
    }

    public function delete($id)
    {
        $model = new GaleriModel();
        $galeri = $model->find($id);

        if ($galeri && $galeri['foto'] && file_exists(FCPATH.'uploads/'.$galeri['foto'])) {
            unlink(FCPATH.'uploads/'.$galeri['foto']); // hapus file lama
        }

        $model->delete($id);
        return redirect()->to('/galeri');
    }

    // ================== FRONTEND ==================
    public function frontend()
    {
        $model = new GaleriModel();
        $data['galeri'] = $model->orderBy('id', 'DESC')->findAll();
        return view('frontend/gallery', $data);
    }
}