<?php

namespace App\Controllers;
use App\Models\Kondisi_model;

use CodeIgniter\Controller;

class Kondisi extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kondisi_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Kondisi Asset',
            'nav' => 'Kondisi asset'
        );

        $data = array(
            'getKondisi' => $model->getKondisi()
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/kondisi', $data);
        echo view('index/footer');
    }

    public function add()
    {
        
        $model = new Kondisi_model;
        $data = array(
            'nm_kondisi' => $this->request->getPost('nm_kondisi')
        );

        //validasi input
        if(!$this->validate([
            "nm_kondisi" => 'required|is_unique[r_Kondisi.nm_kondisi]'
        ])){
            session()->setFlashdata('validation','Nama Kondisi Asset tidak boleh sama');
            return redirect()->to('/Kondisi');
        }

       
        $success = $model->saveKondisi($data);
        if($success){
            session()->setFlashdata('success','Ditambahkan');
            return redirect()->to('/Kondisi');
        }else{
            session()->setFlashdata('error','Ditambahkan');
            return redirect()->to('/Kondisi');
        }
       
        
        
    }

    public function update()
    {
        $model = new Kondisi_model;
        $id = $this->request->getPost('id');
        $data = array(
            'nm_kondisi' => $this->request->getPost('nm_kondisi')
        );

        //update data
        $success = $model->editKondisi($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kondisi');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kondisi');
        }
    }

    
    public function hapus()
    {
        $model = new Kondisi_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusKondisi($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Kondisi');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Kondisi');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Kondisi');
        }
    }
}
