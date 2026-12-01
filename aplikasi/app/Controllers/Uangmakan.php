<?php

namespace App\Controllers;
use App\Models\Potongum_model;
use App\Models\Absensi_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Pegawai_model;
use App\Models\Shift_model;

use CodeIgniter\Controller;
 
class Uangmakan extends Controller
{
    public function potong()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Potongum_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Setting Potong Uang Makan',
            'nav' => 'Uangmakan/potong'
        );

        $data = array(
            'getPotongum' => $model->getPotongum()
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/potongum', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Potongum_model;
        $data = array(
            'jam1' => $this->request->getPost('jam1'),
            'jam2' => $this->request->getPost('jam2'),
            'nominal' => $this->request->getPost('nominal')
        );

      
        $success = $model->savePotongum($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Uangmakan/potong');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Uangmakan/potong');
        }
        
    }
    public function update()
    {
        $model = new Potongum_model;
        $id = $this->request->getPost('id');
        $data = array(
            'jam1' => $this->request->getPost('jam1'),
            'jam2' => $this->request->getPost('jam2'),
            'nominal' => $this->request->getPost('nominal')
        );

        //update data
        $success = $model->editPotongum($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Uangmakan/potong');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Uangmakan/potong');
        }
    }
    public function hapus()
    {
        $model = new Potongum_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusPotongum($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Uangmakan/potong');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Uangmakan/potong');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Uangmakan/potong');
        }
    }
    public function harian()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
        $m_pegawai = new Pegawai_model;
        $jenis = $this->request->getPost('jenis');
        $shift = $this->request->getPost('shift');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Uang Makan',
            'nav' => 'Uangmakan/harian'
        );

        if(empty($this->request->getPost('jenis'))){
            $tgl = date('Y-m-d');
            $data = array(
                'getAbsensi' => $model->getAbsensi($tgl),
                'getJenis' => $m_jenis->getJenis(),
                'getShift' => $m_shift->getShift(),
                'getTanggal' => $tgl,
                'Jenis' => 0,
                'Shift' => 0
            );
        }else{
            $tgl = $this->request->getPost('tgl');
            
            if($jenis=="All" AND $shift=="All"){
                $data = array(
                    'getAbsensi' => $m_pegawai->getPegawaiall(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal' => $tgl,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }elseif($jenis=="All"){
                $data = array(
                    'getAbsensi' => $m_pegawai->getPegshift($shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal' => $tgl,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }elseif($shift=="All"){
                $data = array(
                    'getAbsensi' => $m_pegawai->getPegawaijenis($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal' => $tgl,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }else{
                $data = array(
                    'getAbsensi' => $m_pegawai->getPegfilter($jenis,$shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal' => $tgl,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }
        }

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/uangmakanharian', $data);
        echo view('index/footer');
    }
    public function bulanan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Uang Makan',
            'nav' => 'Uangmakan/bulanan'
        );

        if(empty($this->request->getPost('jenis'))){
            $bln = date('m');
            $data = array(
                'getPegawai' => $model->getPegawai(),
                'getJenis' => $m_jenis->getJenis(),
                'getShift' => $m_shift->getShift(),
                'getBulan' => $bln,
                'Jenis' => 0,
                'Shift' => 0
            );
        }else{
            $bln = $this->request->getPost('bln');
            $jenis = $this->request->getPost('jenis');
            $shift = $this->request->getPost('shift');
            if($jenis=="All" AND $shift=="All"){
                $data = array(
                    'getPegawai' => $model->getPegawai(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln,
                    'Jenis' => 0,
                    'Shift' => 0
                ); 
            }elseif($jenis=="All"){
                $data = array(
                    'getPegawai' => $model->getPegshift($shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln,
                    'Jenis' => 0,
                    'Shift' => $shift
                );
            }elseif($shift=="All"){
                $data = array(
                    'getPegawai' => $model->getPegawaijenis($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln,
                    'Jenis' => $jenis,
                    'Shift' => 0
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegfilter($jenis,$shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }
        }
        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/uangmakanbulanan', $data);
        echo view('index/footer');
    }
}
