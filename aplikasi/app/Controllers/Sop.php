<?php

namespace App\Controllers;

use App\Models\SopModel;
use App\Models\SopKategoriModel;
use CodeIgniter\Controller;

class Sop extends Controller
{
    public function index()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new SopModel();
        $kategoriModel = new SopKategoriModel();

        $datanav = [
            'nama'  => session()->get('nama'),
            'title' => 'Daftar SOP',
            'nav'   => 'Sop'
        ];

        $data = [
            'getSop'      => $model->select('sop.*, sop_kategori.nama_kategori')
                                   ->join('sop_kategori', 'sop.kategori_id = sop_kategori.id', 'left')
                                   ->findAll(),
            'getKategori' => $kategoriModel->findAll()
        ];

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('sop/sop_index', $data);
        echo view('index/footer');
    }

    public function add()
    {
        $model = new SopModel();

        $file = $this->request->getFile('file_path');
        $newName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sop', $newName);
        }

        $data = [
            'judul'       => $this->request->getPost('judul'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'file_path'   => $newName
        ];

        if (!$this->validate([
            'judul'       => 'required|is_unique[sop.judul]',
            'kategori_id' => 'required'
        ])) {
            session()->setFlashdata('error', 'Judul SOP tidak boleh sama dan kategori harus dipilih');
            return redirect()->to('/Sop');
        }

        $success = $model->insert($data);
        session()->setFlashdata($success ? 'success' : 'error', $success ? 'SOP berhasil ditambahkan' : 'SOP gagal ditambahkan');

        return redirect()->to('/Sop');
    }


    public function update()
    {
        $model = new SopModel();
        $id    = $this->request->getPost('id');
    
        $file = $this->request->getFile('file_path');
        $newName = null;
    
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/sop', $newName);
    
            // hapus file lama kalau ada
            $old = $model->find($id);
            if (!empty($old['file_path']) && file_exists(FCPATH . 'uploads/sop/' . $old['file_path'])) {
                unlink(FCPATH . 'uploads/sop/' . $old['file_path']);
            }
        }
    
        $data = [
            'judul'       => $this->request->getPost('judul'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'kategori_id' => $this->request->getPost('kategori_id')
        ];
    
        if ($newName) {
            $data['file_path'] = $newName;
        }
    
        $success = $model->update($id, $data);
        session()->setFlashdata($success ? 'success' : 'error', $success ? 'SOP berhasil diupdate' : 'SOP gagal diupdate');
    
        return redirect()->to('/Sop');
    }
    

    public function hapus()
    {
        $model = new SopModel();
        $id    = $this->request->getPost('id');

        if ($id) {
            $old = $model->find($id);
            if ($old && !empty($old['file_path']) && file_exists(FCPATH . 'uploads/sop/' . $old['file_path'])) {
                unlink(FCPATH . 'uploads/sop/' . $old['file_path']);
            }

            $success = $model->delete($id);
            session()->setFlashdata($success ? 'success' : 'error', $success ? 'SOP berhasil dihapus' : 'SOP gagal dihapus');
        } else {
            session()->setFlashdata('error', 'ID SOP tidak ditemukan');
        }

        return redirect()->to('/Sop');
    }

}
