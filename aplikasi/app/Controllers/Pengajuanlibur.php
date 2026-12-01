<?php

namespace App\Controllers;
use App\Models\Liburpengganti_model;
use App\Models\Ajuanlibur_model;
use App\Models\Pegawai_model;

use CodeIgniter\Controller;

class Pengajuanlibur extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlibur_model;

        $id_ptk = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan libur pengganti',
            'nav' => 'Pengajuanlibur'
        );
        echo view('func');
        $data = array(
            'getAjuanlibur' => $model->getAjuanliburkaryawan($id_ptk, date('Y')),
            'Id_ptk' => $id_ptk,
            'Sisa' => sisalibur($id_ptk,date('Y'))
        );
 
        echo view('index/sidebar');
        echo view('index/navbar', $datanav);
        echo view('master/pengajuanlibur', $data);
        echo view('index/footer');
    } 
    public function approveman()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlibur_model;

        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Pengajuan libur',
            'nav' => 'Pengajuanlibur/approveman'
        );

        echo view('func');
        $id_manajer = idmanajer($id);

        $data = array(
            'getAjuanlibur' => $model->getAjuanliburapproveman($id_manajer)
        );
   
        echo view('index/sidebar');
        
        echo view('index/navbar', $datanav);
        echo view('master/approveliburman', $data);
        echo view('index/footer');
    }
    public function add()
    {
        
        $model = new Ajuanlibur_model;
        $sisa = $this->request->getPost('sisa');
        $id_ptk = session()->get('id_user');
        //menghitung jumlah hari
        $tgl1 = strtotime($this->request->getPost('tgl')); 
        $tgl2 = strtotime($this->request->getPost('tgl_akhir')); 

        $jarak = $tgl2 - $tgl1;

        $hari = ($jarak / 60 / 60 / 24)+1;

        if($sisa>=$hari || $sisa==99){
            //cek apakah dia manajer line
            $db = \Config\Database::connect();
            $builder = $db->table('manajer');
            $builder->where('id_ptk', $id_ptk);
            $all =  $builder->countAllResults();
            if($all>0){ 
                $sts = 2;
            }else{
                $sts = 1;
            }
            $data = array(
                'tgl_libur' => $this->request->getPost('tgl'),
                'tgl_akhirlibur' => $this->request->getPost('tgl_akhir'),
                'alasan' => $this->request->getPost('alasan'),
                'jml_libur' => $hari,
                'sts_approve' => 1,
                'sts_approve_manajer' => $sts,
                'id_ptk' => session()->get('id_user'),
                'tgl_entri' => date('Y-m-d')
            );
    
            $success = $model->saveAjuanlibur($data);

            if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pengajuanlibur');
            }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pengajuanlibur');
            }
        }else{
            session()->setFlashdata('error','Ditambahkan, Jumlah hari libur yang di ambil melebihi dari sisa');
            return redirect()->to('/Pengajuanlibur');
        }

    }

    public function update()
    {
        $model = new libur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_libur' => $this->request->getPost('tgl'),
            'alasan' => $this->request->getPost('alasan')
        );

        //update data
        $success = $model->editlibur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanlibur');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanlibur');
        }
    }
    public function prosesapprove()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlibur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 2,
            'id_user_line' => session()->get('id_user'),
            'tgl_approve_line' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editAjuanlibur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanlibur/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanlibur/approveman');
        }
    }
    public function prosesreject()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlibur_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve_manajer' => 3,
            'id_user_line' => session()->get('id_user'),
            'tgl_approve_line' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editAjuanlibur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pengajuanlibur/approveman');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pengajuanlibur/approveman');
        }
    }

    public function hapus()
    {
        $model = new libur_model;
        $id = $this->request->getPost('id');

        if (isset($id)) {
            //hapus data
            $success = $model->hapuslibur($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Pengajuanlibur');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Pengajuanlibur');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Pengajuanlibur');
        }
    }
}
