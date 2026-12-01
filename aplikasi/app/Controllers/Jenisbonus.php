<?php

namespace App\Controllers;
use App\Models\Jenisbonus_model;

use CodeIgniter\Controller;

class Jenisbonus extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_jenis = new Jenisbonus_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Jenis Bonus',
            'nav' => 'Jenisbonus'
        );

        $data = array(
            'getJenis' => $m_jenis->getJenis()
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/jenisbonus', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Jenisbonus_model;
        $data = array(
            'nm_jenis_bonus' => $this->request->getPost('nama'),
            'nominal_jenis_bonus' => $this->request->getPost('nominal')
        );

        //validasi input
        if(!$this->validate([
            "nama" => 'required|is_unique[r_bonus.nm_jenis_bonus]'
        ])){
            session()->setFlashdata('error','Ditambahkan, Nama Jenis Bonus tidak boleh sama');
            return redirect()->to('/Jenisbonus');
        }

        $success = $model->saveJenis($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Jenisbonus');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Jenisbonus');
        }
        
    }
    public function update()
    {
        $model = new Jenisbonus_model;
        $id = $this->request->getPost('id');
        $data = array(
            'nm_jenis_bonus' => $this->request->getPost('nama'),
            'nominal_jenis_bonus' => $this->request->getPost('nominal')
        );

        //update data
        $success = $model->editJenis($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Jenisbonus');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Jenisbonus');
        }
    }
    public function hapus()
    {
        $model = new Jenisbonus_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusJenis($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Jenisbonus');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Jenisbonus');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Jenisbonus');
        }
    }
}
