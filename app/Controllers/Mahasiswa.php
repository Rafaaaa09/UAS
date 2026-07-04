<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswa;

    public function __construct()
    {
        $this->mahasiswa = new MahasiswaModel();

        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    // ================= DASHBOARD
    public function dashboard()
    {
        $data['total'] = $this->mahasiswa->countAll();

        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT jurusan, COUNT(*) as jumlah
            FROM mahasiswa
            GROUP BY jurusan
        ");

        $data['grafik'] = $query->getResult();

        return view('dashboard', $data);
    }

    // ================= DATA MAHASISWA
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $this->mahasiswa->like('nama', $keyword)
                ->orLike('nim', $keyword);
        }

        $data['mahasiswa'] = $this->mahasiswa->paginate(8);
        $data['pager'] = $this->mahasiswa->pager;

        return view('mahasiswa/index', $data);
    }

    // ================= CREATE
    public function create()
    {
        return view('mahasiswa/create');
    }

    // ================= STORE DATA + FOTO
    public function store()
    {
        $file = $this->request->getFile('foto');
        $namaFoto = "default.png";

        if ($file && $file->isValid()) {
            // Simpan di public/uploads agar bisa diakses browser
            $namaFoto = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $namaFoto);
        }

        // SIMPAN DATA KE DATABASE
        $this->mahasiswa->save([
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'jurusan' => $this->request->getPost('jurusan'),
            'foto' => $namaFoto   // <- PENTING: harus ada di $allowedFields MahasiswaModel
        ]);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // ================= DETAIL
    public function detail($id)
    {
        $data['mahasiswa'] = $this->mahasiswa->find($id);

        return view('mahasiswa/detail', $data);
    }

    // ================= EDIT
    public function edit($id)
    {
        $data['mahasiswa'] = $this->mahasiswa->find($id);

        return view('mahasiswa/edit', $data);
    }

    // ================= UPDATE + FOTO
    public function update($id)
    {
        $file = $this->request->getFile('foto');
        $dataLama = $this->mahasiswa->find($id);
        $namaFoto = $dataLama['foto'] ?? 'default.png'; // pakai foto lama atau default

        if ($file && $file->isValid()) {
            // Simpan foto baru di public/uploads
            $namaFoto = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $namaFoto);
        }

        // UPDATE DATABASE
        $this->mahasiswa->update($id, [
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'jurusan' => $this->request->getPost('jurusan'),
            'foto' => $namaFoto   // <- PASTIKAN ADA DI ALLOWEDFIELDS
        ]);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data berhasil diupdate');
    }

    // ================= DELETE
    public function delete($id)
    {
        $this->mahasiswa->delete($id);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data berhasil dihapus');
    }

    // ================= LAPORAN
    public function laporan()
    {
        $data['mahasiswa'] = $this->mahasiswa->findAll();

        return view('mahasiswa/laporan', $data);
    }
}