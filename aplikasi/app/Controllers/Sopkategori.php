<?php

namespace App\Controllers;
use App\Models\SopKategoriModel;
use CodeIgniter\Controller;

class Sopkategori extends Controller
{
    public function index()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new SopKategoriModel();

        $datanav = [
            'nama'  => session()->get('nama'),
            'title' => 'Kategori SOP',
            'nav'   => 'Sopkategori'
        ];

        $data = [
            'getKategori' => $model->findAll()
        ];

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('sop/kategori_index', $data);
        echo view('index/footer');
    }

    public function add()
    {
        $model = new SopKategoriModel();

        $data = [
            'nama_kategori' => $this->request->getPost('nama')
        ];

        // validasi input
        if (!$this->validate([
            'nama' => 'required|is_unique[sop_kategori.nama_kategori]'
        ])) {
            session()->setFlashdata('error', 'Kategori SOP tidak boleh sama');
            return redirect()->to('/Sopkategori');
        }

        $success = $model->insert($data);
        if ($success) {
            session()->setFlashdata('success', 'Kategori berhasil ditambahkan');
        } else {
            session()->setFlashdata('error', 'Kategori gagal ditambahkan');
        }

        return redirect()->to('/Sopkategori');
    }

    public function update()
    {
        $model = new SopKategoriModel();
        $id    = $this->request->getPost('id');

        $data = [
            'nama_kategori' => $this->request->getPost('nama')
        ];

        $success = $model->update($id, $data);
        if ($success) {
            session()->setFlashdata('success', 'Kategori berhasil diupdate');
        } else {
            session()->setFlashdata('error', 'Kategori gagal diupdate');
        }

        return redirect()->to('/Sopkategori');
    }

    public function hapus()
    {
        $model = new SopKategoriModel();
        $id    = $this->request->getPost('id');

        if ($id) {
            $success = $model->delete($id);
            if ($success) {
                session()->setFlashdata('success', 'Kategori berhasil dihapus');
            } else {
                session()->setFlashdata('error', 'Kategori gagal dihapus');
            }
        } else {
            session()->setFlashdata('error', 'ID kategori tidak ditemukan');
        }

        return redirect()->to('/Sopkategori');
    }
}
