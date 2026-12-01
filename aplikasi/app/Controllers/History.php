<?php

namespace App\Controllers;
use App\Models\History_model;

use CodeIgniter\Controller;

class History extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new History_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'History',
            'nav' => 'History'
        );
 
        $data = array(
            'getAsset' => $model->getAsset(),
            'Cari' => 0
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/history', $data);
        echo view('index/footer');
    }

    public function proses()
    {
        $model = new History_model;
        $id = $this->request->getPost('id_asset');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'History',
            'nav' => 'History'
        );
 
        $data = array(
            'getHistory' => $model->getHistory($id),
            'getAsset' => $model->getAsset(),
            'Cari' => $id
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/history', $data);
        echo view('index/footer');

    }

    
}
