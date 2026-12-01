<?php

namespace App\Controllers;
use App\Models\Liburbesar_model;
use App\Models\Cuti_model;

use CodeIgniter\Controller;

class Liburbesar extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Liburbesar_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Libur Hari Besar',
            'nav' => 'Liburbesar'
        );

        $data = array(
            'getLiburbesar' => $model->getLiburbesar()
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/liburbesar', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Liburbesar_model;
        $m_cuti = new Cuti_model;
        $total_dates = 0;
        $sts_libur = $this->request->getPost('sts_libur');
        $startDate = strtotime($this->request->getPost('tgl_mulai'));
        $endDate = strtotime($this->request->getPost('tgl_akhir'));
        $jarak = $endDate - $startDate;

        $hari = ($jarak / 60 / 60 / 24)+1;

        for ( $currentDate = $startDate; $currentDate <= $endDate; $currentDate += (86400)) 
        {
                                
            $date = date('Y-m-d', $currentDate);

            //save into array
            $datesArray[] = $date;

            //count total dates between two dates
            $total_dates++; 
        }

        foreach ($datesArray as $key => $value) {
            $data = array(
                'keterangan' => $this->request->getPost('keterangan'),
                'tgl_libur' => $value,
                'sts_libur' => $sts_libur
            );

            $success = $model->saveLiburbesar($data);
        }

        if($sts_libur==1){
            //ambil semua data karyawan
            $db = \Config\Database::connect();
            $query = $db->query("SELECT id_ptk FROM t_ptk where status_ptk=1");
            foreach ($query->getResult() as $row) {
                $datacuti = array(
                    'tgl_cuti' => $this->request->getPost('tgl_mulai'),
                    'tgl_akhircuti' => $this->request->getPost('tgl_akhir'),
                    'alasan' => $this->request->getPost('keterangan'),
                    'jml_cuti' => $hari,
                    'sts_approve' => 2,
                    'sts_approve_manajer' => 2,
                    'id_ptk' => $row->id_ptk,
                    'id_user' => 1,
                    'id_user_line' => 1,
                    'tgl_approve' => date('Y-m-d'),
                    'tgl_approve_line' => date('Y-m-d'),
                    'tgl_entri' => date('Y-m-d')
                );
                $success1 = $m_cuti->saveCuti($datacuti);
            }
        }

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Liburbesar');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Liburbesar');
        }
        
    }
    public function update()
    {
        $model = new Liburbesar_model;
        $id = $this->request->getPost('id');
        $data = array(
            'keterangan' => $this->request->getPost('keterangan'),
            'tgl_libur' => $this->request->getPost('tgl'),
            'sts_libur' => $this->request->getPost('sts_libur')
        );

        //update data
        $success = $model->editLiburbesar($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Liburbesar');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Liburbesar');
        }
    }
    public function hapus()
    {
        $model = new Liburbesar_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusLiburbesar($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Liburbesar');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Liburbesar');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Liburbesar');
        }
    }
}
