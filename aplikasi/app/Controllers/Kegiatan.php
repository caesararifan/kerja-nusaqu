<?php

namespace App\Controllers;

use App\Models\KegiatanModel;
use CodeIgniter\Controller;

class Kegiatan extends Controller
{
    public function index()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new KegiatanModel();

        $datanav = [
            'nama'  => session()->get('nama'),
            'title' => 'Daftar Kegiatan Non Rutin',
            'nav'   => 'Kegiatan'
        ];

        $data = [
            'getKegiatan' => $model->findAll()
        ];

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('kegiatan/kegiatan_index', $data);
        echo view('index/footer');
    }

    public function add()
    {
        $model = new KegiatanModel();

        $data = [
            'kode'          => $this->request->getPost('kode'),
            'projek'        => $this->request->getPost('projek'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'mulai'         => $this->request->getPost('mulai'),
            'pelaksanaan'   => $this->request->getPost('pelaksanaan'),
            'status'        => $this->request->getPost('status'),
            'pic'           => $this->request->getPost('pic'),
            'rab'           => $this->request->getPost('rab'),
            'realisasi_rab' => $this->request->getPost('realisasi_rab')
        ];

        // validasi input
        if (!$this->validate([
            'kode'    => 'required|is_unique[kegiatan.kode]',
            'projek'  => 'required',
            'status'  => 'required'
        ])) {
            session()->setFlashdata('error', 'Kode, Projek, dan Status wajib diisi. Kode harus unik.');
            return redirect()->to('/Kegiatan');
        }

        $success = $model->insert($data);
        if ($success) {
            session()->setFlashdata('success', 'Kegiatan berhasil ditambahkan');
        } else {
            session()->setFlashdata('error', 'Kegiatan gagal ditambahkan');
        }

        return redirect()->to('/Kegiatan');
    }

    public function update()
    {
        $model = new KegiatanModel();
        $id    = $this->request->getPost('id');

        $data = [
            'kode'          => $this->request->getPost('kode'),
            'projek'        => $this->request->getPost('projek'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'mulai'         => $this->request->getPost('mulai'),
            'pelaksanaan'   => $this->request->getPost('pelaksanaan'),
            'status'        => $this->request->getPost('status'),
            'pic'           => $this->request->getPost('pic'),
            'rab'           => $this->request->getPost('rab'),
            'realisasi_rab' => $this->request->getPost('realisasi_rab')
        ];

        $success = $model->update($id, $data);
        if ($success) {
            session()->setFlashdata('success', 'Kegiatan berhasil diupdate');
        } else {
            session()->setFlashdata('error', 'Kegiatan gagal diupdate');
        }

        return redirect()->to('/Kegiatan');
    }

    public function hapus()
    {
        $model = new KegiatanModel();
        $id    = $this->request->getPost('id');

        if ($id) {
            $success = $model->delete($id);
            if ($success) {
                session()->setFlashdata('success', 'Kegiatan berhasil dihapus');
            } else {
                session()->setFlashdata('error', 'Kegiatan gagal dihapus');
            }
        } else {
            session()->setFlashdata('error', 'ID Kegiatan tidak ditemukan');
        }

        return redirect()->to('/Kegiatan');
    }

    public function report()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $model = new KegiatanModel();

    // Ambil filter bulan & tahun dari request
    $bulan = $this->request->getGet('bulan'); 
    $tahun = $this->request->getGet('tahun'); 

    // Default: bulan & tahun sekarang
    if (empty($bulan)) {
        $bulan = date('m');
    }
    if (empty($tahun)) {
        $tahun = date('Y');
    }

    // Ambil data kegiatan sesuai bulan & tahun dari kolom "mulai"
    $getKegiatan = $model->where("MONTH(mulai)", $bulan)
                         ->where("YEAR(mulai)", $tahun)
                         ->orderBy('mulai', 'ASC')
                         ->findAll();

    // Data untuk navbar
    $datanav = [
        'nama'  => session()->get('nama'),
        'title' => 'Report Kegiatan Non Rutin',
        'nav'   => 'Kegiatan'
    ];

    // Data untuk view
    $data = [
        'getKegiatan' => $getKegiatan,
        'bulan'       => $bulan,
        'tahun'       => $tahun
    ];

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('kegiatan/kegiatan_report', $data);
    echo view('index/footer');
}


}
