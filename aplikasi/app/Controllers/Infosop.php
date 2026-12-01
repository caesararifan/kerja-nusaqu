<?php

namespace App\Controllers;
use App\Models\SopModel;
use App\Models\SopKategoriModel;

class Infosop extends BaseController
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
            'nav'   => 'Infosop'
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
        echo view('sop/infosop_index', $data); // khusus view pegawai
        echo view('index/footer');
    }
}
