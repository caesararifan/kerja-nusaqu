<?php

namespace App\Controllers;
use App\Models\Ajuanlembur_model;
use App\Models\Lembur_model;

use CodeIgniter\Controller;

class Pengajuanlembur extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlembur_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan Lembur',
            'nav' => 'Pengajuanlembur'
        );

        $data = array(
            'getLembur' => $model->getAjuanlembur($id)
        );
       
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/pengajuanlembur', $data);
        echo view('index/footer');
    }
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlembur_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar lembur',
            'nav' => 'Pengajuanlembur'
        );

        $data = array(
            'getLembur' => $model->getAjuanlemburperpegawai($id)
        );
      
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/daftarlembur', $data);
        echo view('index/footer');
    }
    public function approveman()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlembur_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar lembur',
            'nav' => 'Pengajuanlembur'
        );

        $data = array(
            'getLembur' => $model->getAjuanlemburapproveman()
        );
      
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/approvelemburman', $data);
        echo view('index/footer');
    }
    public function prosesapprove()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlembur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 2,
            'tgl_approve_line' => date('Y-m-d H:i:s'),
            'id_user_line' => session()->get('id_user')
        );
 
        //update data
        $success = $model->editAjuanlembur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanlembur/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanlembur/approveman');
        }
    }
    public function prosesreject()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlembur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 3
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanlembur/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanlembur/approveman');
        }
    }
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlembur_model;

        $data = array(
            'id_ptk' => session()->get('id_user'),
            'tgl_pengajuan' => $this->request->getPost('tgl'),
            'jam1' => $this->request->getPost('jam1'),
            'jam2' => $this->request->getPost('jam2'),
            'alasan' => $this->request->getPost('alasan'),
            'sts_ajuan' => 1,
            'sts_approve_manajer' => 1
        );
 
        //validasi input
        if(!$this->validate([
            "tgl" => 'required|is_unique[ajuan_lembur.tgl_pengajuan]'
        ])){
            session()->setFlashdata('error','Ditambahkan,Tanggal pengajuan sudah terdaftar');
            return redirect()->to('/Pengajuanlembur');
        }

        $success = $model->saveAjuanlembur($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pengajuanlembur');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pengajuanlembur');
        }
        
    }
    public function update()
    {
        $model = new Ajuanlembur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_pengajuan' => $this->request->getPost('tgl'),
            'alasan' => $this->request->getPost('alasan')
        );

        //update data
        $success = $model->editAjuanlembur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanlembur');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanlembur');
        }
    }
    public function approve()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlembur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d H:i:s'),
            'sts_ajuan' => $this->request->getPost('sts'),
            'id_user' => session()->get('id_user')
        );

        //update data
        $success = $model->editAjuanlembur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Lembur/pengajuan');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Lembur/pengajuan');
        }
    }
    public function reject()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlembur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d H:i:s'),
            'sts_ajuan' => $this->request->getPost('sts'),
            'id_user' => session()->get('id_user')
        );

        //update data
        $success = $model->editAjuanlembur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Lembur/pengajuan');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Lembur/pengajuan');
        }
    }
   
}
