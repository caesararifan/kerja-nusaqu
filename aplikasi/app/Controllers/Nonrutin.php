<?php

namespace App\Controllers;
use App\Models\KegiatanModel;

class Nonrutin extends BaseController
{
    public function index()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new KegiatanModel();

        // ambil bulan & tahun dari filter (GET), default bulan & tahun sekarang
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $datanav = [
            'nama'  => session()->get('nama'),
            'title' => 'Daftar Kegiatan Non Rutin',
            'nav'   => 'Nonrutin'
        ];

        $data = [
            'getKegiatan' => $model->where('MONTH(mulai)', $bulan)
                                   ->where('YEAR(mulai)', $tahun)
                                   ->findAll(),
            'bulan'       => $bulan,
            'tahun'       => $tahun
        ];

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('kegiatan/nonrutin_index', $data);
        echo view('index/footer');
    }
}
