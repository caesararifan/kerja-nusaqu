<?php

namespace App\Controllers;
use App\Models\Kasbon_model;

use CodeIgniter\Controller;
date_default_timezone_set('Asia/Jakarta');
class Pengajuankasbon extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan kasbon',
            'nav' => 'Pengajuankasbon'
        );

        $data = array(
            'getKasbon' => $model->getKasbon($id)
        );
      
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/pengajuankasbon', $data);
        echo view('index/footer');
    }
    
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        helper('email');
        $nominal = preg_replace('/\D/', '', $this->request->getPost('nominal'));
        $bulanan = preg_replace('/\D/', '', $this->request->getPost('bulanan'));
        echo view('func');
        $data = array(
            'id_ptk' => session()->get('id_user'),
            'tgl_kasbon' => date('Y-m-d'),
            'nominal' => $nominal,
            'usulan_tenor' => $this->request->getPost('tenor'),
            'bulanan' => $bulanan,
            'keterangan' => $this->request->getPost('keterangan'),
            'sts_kasbon' => 1
        );
 
       
        $success = $model->saveKasbon($data);
       
        //email send notif
       
        $nmpegawai = nmpegawai(session()->get('id_user'));
        $to = nmemail();
        $subject = 'Notifikasi Pengajuan Kasbon';
        $message = '<p>Data Pengajuan Cuti '.$nmpegawai.' sudah berhasil disimpan.</p>';

        $viewData = [
            'aktifitas' => "Pengajuan Kasbon",
            'nama'      => $nmpegawai,
            'alasan'      => $this->request->getPost('keterangan'),
            'tanggal'   => date('d-m-Y'),
            'tenor'   => $this->request->getPost('tenor'),
            'jml_bulan'   => rupiah($bulanan),
            'nominal'   => rupiah($nominal)
        ];
        
        $message = view('email/notifikasiajuankasbon', $viewData);

        kirim_email($to, $subject, $message);

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pengajuankasbon');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pengajuankasbon');
        }
        
    } 
    public function update()
    {
        $model = new Kasbon_model;
        $id = $this->request->getPost('id');

        $data = array(
            'nominal' => $this->request->getPost('nominal'),
            'usulan_tenor' => $this->request->getPost('tenor'),
            'bulanan' => $this->request->getPost('bulanan'),
            'keterangan' => $this->request->getPost('keterangan')
        );
        
        //update data
        $success = $model->editKasbon($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuankasbon');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuankasbon');
        }
    }
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Pengajuan Kasbon',
            'nav' => 'Pengajuankasbon/report'
        );

        $data = array(
            'getKasbon' => $model->getKasbon($id)
        );
      
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/daftarkasbon', $data);
        echo view('index/footer');
    }
    public function approveman()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Pengajuan Kasbon',
            'nav' => 'Pengajuankasbon/approveman'
        );

        echo view('func');
        $id_manajer = idmanajer($id);

        $data = array(
            'getKasbon' => $model->getKasbonapproveman($id_manajer)
        );
   
        echo view('index/sidebar');
        
        echo view('index/navbar', $datanav);
        echo view('master/approvekasbonman', $data);
        echo view('index/footer');
    }
    public function approveline()
    {
        $model = new Kasbon_model;
        $id = $this->request->getPost('id');

        $data = array(
            'sts_kasbon_line' => 2,
            'tgl_approve_line' => date('Y-m-d H:i:s')
        );
        
        //update data
        $success = $model->editKasbon($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuankasbon/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuankasbon/approveman');
        }
    }
    public function rejectline()
    {
        $model = new Kasbon_model;
        $id = $this->request->getPost('id');

        $data = array(
            'sts_kasbon_line' => 3,
            'tgl_approve_line' => date('Y-m-d H:i:s')
        );
        
        //update data
        $success = $model->editKasbon($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuankasbon/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuankasbon/approveman');
        }
    }
}
