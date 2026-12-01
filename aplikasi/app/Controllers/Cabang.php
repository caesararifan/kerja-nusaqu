<?php

namespace App\Controllers;
use App\Models\CabangModel;
use CodeIgniter\Controller;

class Cabang extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new CabangModel();
        $datanav = [
            'nama' => session()->get('nama'),
            'title' => 'Cabang',
            'nav' => 'Cabang'
        ];

        $data = [
            'getCabang' => $model->getActiveCabang()
        ];

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/cabang', $data);
        echo view('index/footer');
    }

    public function add()
{
    $model = new CabangModel();
    $data = [
        'nama_cabang' => $this->request->getPost('nama_cabang'),
        'alamat'      => $this->request->getPost('alamat'),
        'kota'        => $this->request->getPost('kota'),
        'telepon'     => $this->request->getPost('telepon'),
        'status'      => $this->request->getPost('status'),
        'lat'         => $this->request->getPost('lat'),
        'lng'         => $this->request->getPost('lng')
    ];

    // Validasi input
    if(!$this->validate([
        "nama_cabang" => 'required|is_unique[cabang.nama_cabang]'
    ])){
        session()->setFlashdata('validation','Cabang tidak boleh sama');
        return redirect()->to('/Cabang');
    }

    $success = $model->insert($data);
    if($success){
        session()->setFlashdata('success','Ditambahkan');
    }else{
        session()->setFlashdata('error','Gagal ditambahkan');
    }
    return redirect()->to('/Cabang');
}

public function edit($id)
{
    if(empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $model = new CabangModel();
    $cabang = $model->find($id); // ambil data cabang by id

    if (!$cabang) {
        session()->setFlashdata('error', 'Cabang tidak ditemukan');
        return redirect()->to('/Cabang');
    }

    // Data navbar
    $datanav = [
        'nama' => session()->get('nama'),
        'title' => 'Edit Cabang',
        'nav' => 'Cabang'
    ];

    $data = [
        'cabang' => $cabang
    ];

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('cabang/edit', $data); // sesuaikan nama file view
    echo view('index/footer');
}


public function update()
{
    $model = new CabangModel();
    $id = $this->request->getPost('id');

    $data = [
        'nama_cabang' => $this->request->getPost('nama_cabang'),
        'alamat'      => $this->request->getPost('alamat'),
        'kota'        => $this->request->getPost('kota'),
        'telepon'     => $this->request->getPost('telepon'),
        'status'      => $this->request->getPost('status'),
        'lat'         => $this->request->getPost('lat'),
        'lng'         => $this->request->getPost('lng')
    ];

    if($model->update($id, $data)){
        session()->setFlashdata('success','Data cabang berhasil diupdate');
    } else {
        session()->setFlashdata('error','Gagal update cabang');
    }
    return redirect()->to('/Cabang');
}

}
