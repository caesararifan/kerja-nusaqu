<?php

namespace App\Controllers;
use App\Models\Absensi_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Pegawai_model;
use App\Models\Shift_model;
use App\Models\Lembur_model;
use App\Models\Ajuanlembur_model;

use CodeIgniter\Controller;

class Lembur extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $m_ajuan = new Ajuanlembur_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Lembur',
            'nav' => 'Lembur'
        );

        //ambil data batas lembur
        $db = \Config\Database::connect();
        $query = $db->query("SELECT jam_lembur FROM t_setting_aplikasi");
        $row = $query->getRow();
        $jam = $row->jam_lembur;

        $data = array(
            'getLembur' => $m_ajuan->getAjuanlemburapprove(),
            'getBatasjam' => $jam
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/lembur', $data);
        echo view('index/footer');
    }
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlembur_model;
       
        if(empty($this->request->getPost('tgl1'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
        }
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Lembur',
            'nav' => 'Lembur'
        );
 
        $data = array(
            'getLembur' => $model->getAjuanlemburtgl($tgl1,$tgl2),
            'getTanggal1' => $tgl1,
            'getTanggal2' => $tgl2
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/lembur', $data);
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
        $model = new Ajuanlembur_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Pengajuan Lembur',
            'nav' => 'Lembur/pengajuan'
        );

        $data = array(
            'getLembur' => $model->getAjuan()
        ); 
       
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/approveajuan', $data);
        echo view('index/footer');
    }
    public function totaljam()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_ajuan = new Ajuanlembur_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Total Jam Lembur',
            'nav' => 'Lembur/totaljam'
        );
        $jenis = $this->request->getPost('jenis');
        if(empty($this->request->getPost('jenis'))){
            $bln = date('m');
            $data = array(
                'getPegawai' => $m_ajuan->getAjuanlemburjenis($jenis,$bln),
                'getJenis' => $m_jenis->getJenis(),
                'getBulan' => $bln,
                'Jenis' => 0
            );
        }else{
            $bln = $this->request->getPost('bln');
            
            if($jenis=="All"){
                $data = array(
                    'getPegawai' => $m_ajuan->getAjuanlemburjenisall($bln),
                    'getJenis' => $m_jenis->getJenis(),
                    'getBulan' => $bln,
                    'Jenis' => 0
                );
            }else{
                $data = array(
                    'getPegawai' => $m_ajuan->getAjuanlemburjenis($jenis,$bln),
                    'getJenis' => $m_jenis->getJenis(),
                    'getBulan' => $bln,
                    'Jenis' => $jenis
                );
            }
        }
       
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/totaljamlembur', $data);
        echo view('index/footer');
    }
    public function print()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_ajuan = new Ajuanlembur_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Total Jam Lembur',
            'nav' => 'Lembur/totaljam'
        );
        $jenis = $this->request->getVar('jen');
        $bln = $this->request->getVar('bln');
            
            if($jenis==0){
                $data = array(
                    'getPegawai' => $m_ajuan->getAjuanlemburjenisall($bln),
                    'getJenis' => $m_jenis->getJenis(),
                    'getBulan' => $bln,
                    'Jenis' => 0
                );
            }else{
                $data = array(
                    'getPegawai' => $m_ajuan->getAjuanlemburjenis($jenis,$bln),
                    'getJenis' => $m_jenis->getJenis(),
                    'getBulan' => $bln,
                    'Jenis' => $jenis
                );
            }
        
        echo view('func');
        echo view('print/totaljamlembur', $data);
    }
}
