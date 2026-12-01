<?php

namespace App\Controllers;
use App\Models\Absensi_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Pegawai_model;
use App\Models\Shift_model;
use App\Models\Ajuanijin_model;
use App\Models\Ajuanijinterlambat_model;

use CodeIgniter\Controller;

class Ijin extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $m_ajuan = new Ajuanijin_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Ijin',
            'nav' => 'Ijin/approve'
        );

        
        $data = array(
            'getijin' => $m_ajuan->getAjuanijinapprove()
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/ijin', $data);
        echo view('index/footer');
    }
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_ajuan = new Ajuanijin_model;

        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Ijin',
            'nav' => 'Ijin'
        );

        $data = array(
            'getIjin' => $m_ajuan->getAjuanijinapprove()
        );
 
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/daftarijin', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Lembur_model;
        $id_ptk = $this->request->getPost('approve');
        $ket = $this->request->getPost('ket');
        $tgl = $this->request->getPost('tgl');
        $jml_data=count($id_ptk);

        for ($i = 0; $i < $jml_data; $i++){
            $data = [
                
                [
                    'id_ptk' => $id_ptk[$i],
                    'tgl_lembur' =>  $tgl[$i],
                    'tgl_approve' => date('Y-m-d'),
                    'keterangan' => $ket[$i],
                    'id_user' => session()->get('id_user')
                ],
                
            ];

        //insert data
        $success = $model->saveLembur($data);
        }

        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Lembur');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Lembur');
        }
        
    }
    public function pengajuan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijin_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Pengajuan Ijin',
            'nav' => 'Ijin/pengajuan'
        );

        $data = array(
            'getIjin' => $model->getAjuan()
        );
         
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/approveajuanijin', $data);
        echo view('index/footer');
    }
     
    public function approve()
    {
        $model   = new Ajuanijin_model;
        $m_absen = new Absensi_model;

        $id       = $this->request->getPost('id');
        $id_ptk  = $this->request->getPost('id_ptk');
        $status  = $this->request->getPost('sts');

        $tglMulai   = $this->request->getPost('tgl_mulai');
        $tglSelesai = $this->request->getPost('tgl_selesai');

        // 🔍 validasi
        if ($status == 0) {
            session()->setFlashdata('error', 'Gagal! Status belum dipilih.');
            return redirect()->to('/Ijin/pengajuan');
        }

        // 🔁 loop per tanggal
        $start = new \DateTime($tglMulai);
        $end   = new \DateTime($tglSelesai);
        $end->modify('+1 day'); // inklusif

        foreach (new \DatePeriod($start, new \DateInterval('P1D'), $end) as $dt) {

            $dataijin = [
                'NO_INDUK'      => $this->request->getPost('nomor_absensi'),
                'ID_PEGAWAI'    => $id_ptk,
                'TANGGAL_ABSEN'=> $dt->format('Y-m-d'),
                'STATUS'       => $status,
                'KETERANGAN'   => $this->request->getPost('alasan'),
                'TANGGAL_AKSES'=> date('Y-m-d H:i:s')
            ];

            // OPTIONAL: cegah double insert
            $m_absen->saveAbsensinon($dataijin);
        }

        // update status ajuan
        $updateAjuan = [
            'tgl_approve' => date('Y-m-d'),
            'sts_ajuan'   => 2
        ];

        $success = $model->editAjuanijin($updateAjuan, $id);

        session()->setFlashdata(
            $success ? 'success' : 'error',
            $success ? 'Izin berhasil di-approve' : 'Gagal approve'
        );

        return redirect()->to('/Ijin/pengajuan');
    }

    public function reject()
    {
        $model = new Ajuanijin_model;

        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d'),
            'sts_ajuan' => 3
        );

       
        //update data
        $success = $model->editAjuanijin($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Ijin/pengajuan');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Ijin/pengajuan');
        }
    }
    public function pengajuanterlambat()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanijinterlambat_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Pengajuan Ijin Terlmbat',
            'nav' => 'Ijin/pengajuan'
        );

        $data = array(
            'getIjin' => $model->getAjuanterlambat()
        );
         
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/approveajuanijinterlambat', $data);
        echo view('index/footer');
    }
    public function approveterlambat()
    {
        $model = new Ajuanijinterlambat_model;
       
        $id = $this->request->getPost('id');
        $nm = $this->request->getPost('nm');
        $data = array(
            'tgl_approve' => date('Y-m-d'),
            'sts_ajuan' => 2
        );

        //update data
        $success = $model->editAjuanijinterlambat($data, $id);

        

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Ijin/pengajuanterlambat');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Ijin/pengajuanterlambat');
        }
    }
    public function rejectterlambat()
    {
        $model = new Ajuanijinterlambat_model;

        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d'),
            'sts_ajuan' => 3
        );

       
        //update data
        $success = $model->editAjuanijinterlambat($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Ijin/pengajuanterlambat');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Ijin/pengajuanterlambat');
        }
    }
    public function reportterlambat()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_ajuan = new Ajuanijinterlambat_model;

        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Ijin Terlambat',
            'nav' => 'Ijin/reportterlambat'
        );

        $data = array(
            'getijin' => $m_ajuan->getAjuanijinterlambatapprove()
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/daftarijinterlambat', $data);
        echo view('index/footer');
    }
}
