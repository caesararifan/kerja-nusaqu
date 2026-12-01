<?php

namespace App\Controllers;
use App\Models\Absensi_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Pegawai_model;
use App\Models\Shift_model;
use App\Models\Lembur_model;
use App\Models\Ajuanlembur_model;

use CodeIgniter\Controller;

class Lemburan extends Controller
{
    
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_ajuan = new Ajuanlembur_model;
        $m_jenis = new Jenisketenagaan_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Total Pendapatan Lemburan',
            'nav' => 'Lemburan'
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
        echo view('report/lemburan', $data);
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
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Total Pendapatan Lemburan',
            'nav' => 'Lemburan'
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
        echo view('print/lemburan', $data);
    }
}
