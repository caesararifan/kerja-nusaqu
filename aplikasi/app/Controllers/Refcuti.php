<?php

namespace App\Controllers;
use App\Models\Refcuti_model;

use CodeIgniter\Controller;
 
class Refcuti extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Refcuti_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Referensi Cuti',
            'nav' => 'Refcuti'
        );

        $data = array(
            'getRefcuti' => $model->getRefcuti()
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/refcuti', $data);
        echo view('index/footer');
    }

    public function add()
    {
        
        $model = new Refcuti_model;
        $data = array(
            'nm_cuti' => $this->request->getPost('nama'),
            'status' => $this->request->getPost('sts')
        );

        //validasi input
        if(!$this->validate([
            "nama" => 'required|is_unique[r_cuti.nm_cuti]'
        ])){
            session()->setFlashdata('error','Refcuti tidak boleh sama');
            return redirect()->to('/Refcuti');
        }

       
        $success = $model->saveRefcuti($data);
        if($success){
            session()->setFlashdata('success','Ditambahkan');
            return redirect()->to('/Refcuti');
        }else{
            session()->setFlashdata('error','Ditambahkan');
            return redirect()->to('/Refcuti');
        }
       
        
        
    }

    public function update()
    {
        $model = new Refcuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'nm_cuti' => $this->request->getPost('nama'),
            'status' => $this->request->getPost('sts')
        );

        //update data
        $success = $model->editRefcuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Refcuti');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Refcuti');
        }
    }

    
    public function hapus()
    {
        $model = new Refcuti_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusRefcuti($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Refcuti');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Refcuti');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Refcuti');
        }
    }
}
