<?php

namespace App\Controllers;
use App\Models\Cuti_model;
use App\Models\Refcuti_model;
use App\Models\Pegawai_model;

use CodeIgniter\Controller;

class Pengajuancuti extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        } 
        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $m_refcuti = new Refcuti_model;
        $id_ptk = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan Cuti',
            'nav' => 'Pengajuancuti'
        );
        echo view('func'); 
        $data = array(
            'getCuti' => $model->getCutikaryawan($id_ptk,date('Y')),
            'getRefcuti' => $m_refcuti->getRefcuti(),
            'Id_ptk' => $id_ptk,
            'Sisa' => sisacuti($id_ptk,date('Y'))
        );
  
        echo view('index/sidebar');
        echo view('index/navbar', $datanav);
        echo view('master/pengajuancuti', $data);
        echo view('index/footer');
    }  
    
    public function add()
    {
        
        $model = new Cuti_model;
        $sisa = $this->request->getPost('sisa');
        $id_ptk = session()->get('id_user');
        $id_refcuti = $this->request->getPost('id_refcuti');
        echo view('func');
        //menghitung jumlah hari
        $tgl1 = $this->request->getPost('tgl'); 
        $tgl2 = $this->request->getPost('tgl_akhir'); 

        $sum = 0;
        
        while (strtotime($tgl1) <= strtotime($tgl2)) {
            $tanggal = $tgl1;
            $tgl1 = date ("Y-m-d", strtotime("+1 day", strtotime($tgl1)));//looping tambah 1 date
            $namahari = date('l', strtotime($tanggal));

            $db = \Config\Database::connect();
            $builder_lbrbesar = $db->table('libur_besar');
            $builder_lbrbesar->where('tgl_libur', $tanggal);
            $liburbesar =  $builder_lbrbesar->countAllResults();
    
            if($namahari=='Monday' || $namahari=='Tuesday' || $namahari=='Wednesday' || $namahari=='Thursday' || $namahari=='Friday'){
                if($liburbesar==0){
                    $sum++;
                }
                
            }
        }
        $hari = $sum;


        if($sisa>=$hari || $sisa==99 || $id_refcuti!=1){
            $file = $this->request->getFile('file');
            $fileName = $file->getRandomName();
            $file->move('image/cuti/', $fileName);

            $data = array(
                'tgl_cuti' => $this->request->getPost('tgl'),
                'tgl_akhircuti' => $this->request->getPost('tgl_akhir'),
                'alasan' => $this->request->getPost('alasan'),
                'jml_cuti' => $hari,
                'sts_approve' => 1,
                'id_ptk' => session()->get('id_user'),
                'tgl_entri' => date('Y-m-d'),
                'id_refcuti' => $this->request->getPost('id_refcuti'),
                'foto' => $fileName
            );
    
            $success = $model->saveCuti($data);

            if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pengajuancuti');
            }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pengajuancuti');
            }
        }else{
            session()->setFlashdata('error','Ditambahkan, Jumlah hari cuti yang di ambil melebihi dari sisa');
            return redirect()->to('/Pengajuancuti');
        }

    }

    public function update()
    {
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        if($this->request->getFile('file')->isValid()){
            $file = $this->request->getFile('file');
            $fileName = $file->getRandomName();
            $file->move('image/pegawai/', $fileName);
            $data = array(
                'tgl_cuti' => $this->request->getPost('tgl'),
                'alasan' => $this->request->getPost('alasan'),
                'foto' => $fileName
            );
        }else{
            $data = array(
                'tgl_cuti' => $this->request->getPost('tgl'),
                'alasan' => $this->request->getPost('alasan')
            );
        }
       

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuancuti');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuancuti');
        }
    }
    public function prosesapprove()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 2,
            'id_user_line' => session()->get('id_user'),
            'tgl_approve_line' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuancuti/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuancuti/approveman');
        }
    }
    public function prosesreject()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 3,
            'id_user_line' => session()->get('id_user'),
            'tgl_approve_line' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuancuti/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuancuti/approveman');
        }
    }

    public function hapus()
    {
        $model = new Cuti_model;
        $id = $this->request->getPost('id');

        if (isset($id)) {
            //hapus data
            $success = $model->hapusCuti($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Pengajuancuti');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Pengajuancuti');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Pengajuancuti');
        }
    }
    public function prosesapprovespv()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_spv' => 2,
            'id_user_spv' => session()->get('id_user'),
            'tgl_approve_spv' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuancuti/approvespv');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuancuti/approvespv');
        }
    }
    public function prosesrejectspv()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_spv' => 3,
            'id_user_spv' => session()->get('id_user'),
            'tgl_approve_spv' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuancuti/approvespv');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuancuti/approvespv');
        }
    }
}
