<?php

namespace App\Controllers;
use App\Models\Ajuanijin_model;
use App\Models\Ajuanijinterlambat_model;
use App\Models\Lembur_model;

use CodeIgniter\Controller;

class Pengajuanijin extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijin_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan Ijin',
            'nav' => 'Pengajuanijin'
        );

        $data = array(
            'getIjin' => $model->getAjuanijin($id)
        ); 
       
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/pengajuanijin', $data);
        echo view('index/footer');
    }
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijin_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Ijin',
            'nav' => 'Pengajuanijin/report'
        );

        $data = array(
            'getIjin' => $model->getAjuanijinperpegawai($id)
        );
       
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/daftarijin', $data);
        echo view('index/footer');
    }
    public function approveman()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijin_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar lembur',
            'nav' => 'PengAjuanijin'
        );

        $data = array(
            'getLembur' => $model->getAjuanijinapproveman()
        );
      
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/approvelemburman', $data);
        echo view('index/footer');
    }
    public function prosesapprove()
    {
        $model = new Ajuanijin_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 2
        );

        //update data
        $success = $model->editAjuanijin($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/PengAjuanijin/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/PengAjuanijin/approveman');
        }
    }
    public function prosesreject()
    {
        $model = new Ajuanijin_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 3
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/PengAjuanijin/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/PengAjuanijin/approveman');
        }
    }
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijin_model;
        $file = $this->request->getFile('file');
        $fileName = $file->getRandomName();
        $extension = $file->guessExtension();
        $sts_ijin = $this->request->getPost('sts_ijin');
        $tglMulai   = $this->request->getPost('tgl_mulai');
        $tglSelesai = $this->request->getPost('tgl_selesai');


        // 🔍 Filter: sts_ijin tidak boleh 0
        if ($sts_ijin == 0) {
            session()->setFlashdata('error', 'Gagal menambahkan! Jenis izin belum dipilih.');
            return redirect()->to('/Pengajuanijin');
        }

        // fallback kalau masih pakai form lama
        if (!$tglMulai || !$tglSelesai) {
            $tglMulai   = $this->request->getPost('tgl');
            $tglSelesai = $this->request->getPost('tgl');
        }

        // validasi
        if ($tglSelesai < $tglMulai) {
            session()->setFlashdata('error','Tanggal selesai tidak boleh lebih kecil dari tanggal mulai');
            return redirect()->to('/Pengajuanijin');
        }

        $data = [
            'id_ptk'      => session()->get('id_user'),
            'tgl_pengajuan' => date('Y-m-d'), 
            'tgl_mulai'   => $tglMulai,
            'tgl_selesai' => $tglSelesai,
            'alasan'      => $this->request->getPost('alasan'),
            'sts_ajuan'   => 1,
            'sts_ijin'    => $this->request->getPost('sts_ijin'),
            'file'        => $fileName
        ];


        if($extension=='pdf'){ 
            $file->move('file', $fileName);
        }else{
            session()->setFlashdata('error','Ditambahkan, File terdeteksi bukan pdf');
            return redirect()->to('/Pengajuanijin');
        }

        $success = $model->saveAjuanijin($data);
       
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pengajuanijin');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pengajuanijin');
        }
        
    }
    
    public function update()
    {
        $model = new Ajuanijin_model;
        $id = $this->request->getPost('id');
        $file = $this->request->getFile('file');
    
        $tglMulai   = $this->request->getPost('tgl_mulai');
        $tglSelesai = $this->request->getPost('tgl_selesai');
        $stsIjin    = $this->request->getPost('sts_ijin');
    
        // validasi: status wajib dipilih
        if (empty($stsIjin)) {
            session()->setFlashdata('error', 'Gagal update! Jenis izin belum dipilih.');
            return redirect()->to('/Pengajuanijin');
        }
    
        if ($tglSelesai < $tglMulai) {
            session()->setFlashdata('error', 'Tanggal selesai tidak boleh lebih kecil dari tanggal mulai');
            return redirect()->to('/Pengajuanijin');
        }
    
        $data = [
            'tgl_mulai'   => $tglMulai,
            'tgl_selesai' => $tglSelesai,
            'alasan'      => $this->request->getPost('alasan'),
            'sts_ijin'    => $stsIjin
        ];
    
        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            if ($file->guessExtension() !== 'pdf') {
                session()->setFlashdata('error','File harus PDF');
                return redirect()->to('/Pengajuanijin');
            }
            $file->move('file', $fileName);
            $data['file'] = $fileName;
        }
    
        $success = $model->editAjuanijin($data, $id);
    
        session()->setFlashdata(
            $success ? 'success' : 'error',
            $success ? 'Diupdate' : 'Gagal update'
        );
    
        return redirect()->to('/Pengajuanijin');
    }

    public function approve()
    {
        $model = new Ajuanijin_model;
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d'),
            'sts_ajuan' => $this->request->getPost('sts')
        );

        //update data
        $success = $model->editAjuanijin($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Lembur/pengajuan');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Lembur/pengajuan');
        }
    }
    public function terlambat()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijinterlambat_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan Ijin Terlambat',
            'nav' => 'Pengajuanijin/terlambat'
        );

        $data = array(
            'getIjin' => $model->getAjuanijinterlambat($id)
        );
       
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/pengajuanijinterlambat', $data);
        echo view('index/footer');
    }
    public function addterlambat()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijinterlambat_model;
       
        $data = array(
            'id_ptk' => session()->get('id_user'),
            'tgl_pengajuan' => $this->request->getPost('tgl'),
            'alasan' => $this->request->getPost('alasan'),
            'sts_ajuan' => 1,
            'jam_datang' => $this->request->getPost('jam')
        );
 
        //validasi input
        if(!$this->validate([
            "tgl" => 'required|is_unique[ajuan_ijin_terlambat.tgl_pengajuan]'
        ])){
            session()->setFlashdata('error','Ditambahkan,Tanggal pengajuan sudah terdaftar');
            return redirect()->to('/Pengajuanijin/terlambat');
        }
       

        $success = $model->saveAjuanijinterlambat($data);
       
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pengajuanijin/terlambat');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pengajuanijin/terlambat');
        }
        
    }
    public function updateterlambat()
    {
        $model = new Ajuanijinterlambat_model;
        $id = $this->request->getPost('id');
       

        $data = array(
            'tgl_pengajuan' => $this->request->getPost('tgl'),
            'alasan' => $this->request->getPost('alasan'),
            'jam_datang' => $this->request->getPost('jam')
        );
        
        //update data
        $success = $model->editAjuanijinterlambat($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanijin/terlambat');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanijin/terlambat');
        }
    }
}
