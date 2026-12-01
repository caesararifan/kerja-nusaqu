<?php

namespace App\Controllers;
use App\Models\Divisi_model;

use CodeIgniter\Controller;
 
class Divisi extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Divisi_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Divisi',
            'nav' => 'Divisi'
        );

        $data = array(
            'getDivisi' => $model->getdivisi()
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/divisi', $data);
        echo view('index/footer');
    }

    public function add()
    {
        
        $model = new Divisi_model;
        $data = array(
            'nm_divisi' => $this->request->getPost('nm_divisi')
            
        );

        //validasi input
        if(!$this->validate([
            "nm_divisi" => 'required|is_unique[r_divisi.nm_divisi]'
        ])){
            session()->setFlashdata('validation','divisi tidak boleh sama');
            return redirect()->to('/Divisi');
        }

       
        $success = $model->savedivisi($data);
        if($success){
            session()->setFlashdata('success','Ditambahkan');
            return redirect()->to('/Divisi');
        }else{
            session()->setFlashdata('error','Ditambahkan');
            return redirect()->to('/Divisi');
        }
       
        
        
    }

    public function update()
    {
        $model = new Divisi_model;
        $id = $this->request->getPost('id');
        $data = array(
            'nm_divisi' => $this->request->getPost('nm_divisi')
           
        );

        //update data
        $success = $model->editdivisi($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Divisi');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Divisi');
        }
    }

    
    public function hapus()
    {
        $model = new Divisi_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusdivisi($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Divisi');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Divisi');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Divisi');
        }
    }
}
