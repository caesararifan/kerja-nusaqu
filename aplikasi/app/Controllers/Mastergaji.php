<?php

namespace App\Controllers;
use App\Models\Pegawai_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Divisi_model;
use App\Models\Mastergaji_model;

use CodeIgniter\Controller;

class Mastergaji extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_divisi = new Divisi_model;
        $thn = $this->request->getVar('thn');
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Pegawai',
            'nav' => 'Pegawai'
        );

        $data = array(
            'getPegawai' => $model->getPegawai(), 
            'getJenis' => $m_jenis->getJenis(),
            'getDivisi' => $m_divisi->getDivisi(),
            'Tahun' => $thn
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/mastergaji', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        
        $model = new Mastergaji_model;
        $thn = $this->request->getPost('tahun');
        $data = array(
            'id_ptk' => $this->request->getPost('id'),
            'tahun' => $this->request->getPost('tahun'),
            'gaji_pokok' => $this->request->getPost('gajipokok'),
            'jabatan' => $this->request->getPost('jabatan'),
            'kinerja' => $this->request->getPost('kinerja'),
            'transport' => $this->request->getPost('transport'),
            'komunikasi' => $this->request->getPost('komunikasi')
           
        );

       
       
        $success = $model->saveMastergaji($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Mastergaji/?thn='.$thn);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Mastergaji/?thn='.$thn);
        }
        
    }
    public function update()
    {
        $model = new Mastergaji_model;
        $id = $this->request->getPost('id');
        $thn = $this->request->getPost('tahun');
        $data = array(
            'gaji_pokok' => $this->request->getPost('gajipokok'),
            'jabatan' => $this->request->getPost('jabatan'),
            'kinerja' => $this->request->getPost('kinerja'),
            'transport' => $this->request->getPost('transport'),
            'komunikasi' => $this->request->getPost('komunikasi')
        );
        
       
        //update data
        $success = $model->editMastergaji($data, $id,$thn);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Mastergaji/?thn='.$thn);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Mastergaji/?thn='.$thn);
        }
    }
    
    public function hapus()
    {
        $model = new Mastergaji_model;
        $id = $this->request->getPost('id');
        $thn = $this->request->getPost('tahun');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusMastergaji($id,$thn);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Mastergaji/?thn='.$thn);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Mastergaji/?thn='.$thn);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Mastergaji/?thn='.$thn);
        }
    }
}
