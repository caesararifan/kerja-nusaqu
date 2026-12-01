<?php

namespace App\Controllers;
use App\Models\Cuti_model;
use App\Models\Pegawai_model;
use App\Models\Jenisketenagaan_model;

use CodeIgniter\Controller;
date_default_timezone_set('Asia/Jakarta');
class Cuti extends Controller
{
    public function approve()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan Cuti',
            'nav' => 'Pengajuancuti'
        ); 
        $bln = date('m');
        $data = array( 
            'getCuti' => $model->getCutiapprove(),
            'getCutiapprove' => $model->getCutiapprovebulan($bln),
            'getCutireject' => $model->getCutirejectbulan($bln)
        ); 
    
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/approvecuti', $data);
        echo view('index/footer');
    }
     
    public function reportbulanan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Cuti Bulanan',
            'nav' => 'Cuti/reportbulanan'
        );
        
        if(empty($this->request->getPost('bln'))){
            $bln = date('m');
            $thn = date('Y');
        }else{
            $bln = $this->request->getPost('bln');
            $thn = $this->request->getPost('thn');
        }
        $data = array(
            'getCuti' => $model->getCutibulanthn($bln,$thn),
            'getBulan' => $bln,
            'getTahun' => $thn
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('report/cutibulanan', $data);
        echo view('index/footer');
    }
    public function reportperpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Cuti Bulanan',
            'nav' => 'Cuti/reportbulanan'
        );
        
        if(empty($this->request->getVar('id_ptk'))){
            $id_ptk = 0;
            $nm = "";
        }else{
            $id_ptk = $this->request->getVar('id_ptk');

            $db = \Config\Database::connect();
            //nama ptk
            $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk = $id_ptk");
            $row = $query->getRow();
            $nm = $row->nama_ptk;
        }
        $data = array(
            'getCuti' => $model->getCutiperpegawai($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('report/cutiperpegawai', $data);
        echo view('index/footer');
    } 
    public function reportsisacuti()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Sisa Cuti Pegawai',
            'nav' => 'Cuti/reportsisacuti'
        );
        if(empty($this->request->getVar('jenis'))){
            $data = array(
                'getPegawai' => $model->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'Jenis' => 'All'
            );
        }else{
            $jenis = $this->request->getVar('jenis');
            $bln = $this->request->getVar('bln');
            if($jenis=='All'){
                $data = array(
                    'getPegawai' => $model->getPegawaiall(),
                    'getJenis' => $m_jenis->getJenis(),
                    'Jenis' => $jenis
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegawaipil($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'Jenis' => $jenis
                );
            }
            
        }

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/sisacuti', $data);
        echo view('index/footer');
    }
    public function printsisacuti()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
         
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Sisa Cuti Pegawai',
            'nav' => 'Cuti/reportsisacuti'
        );
        if(empty($this->request->getVar('jenis'))){
            $data = array(
                'getPegawai' => $model->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'Jenis' => 'All'
            );
        }else{
            $jenis = $this->request->getVar('jenis');
            $bln = $this->request->getVar('bln');
            if($jenis=='All'){
                $data = array(
                    'getPegawai' => $model->getPegawaiall(),
                    'getJenis' => $m_jenis->getJenis(),
                    'Jenis' => $jenis
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegawaipil($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'Jenis' => $jenis
                );
            }
            
        }

       
        echo view('func');
        echo view('print/sisacuti', $data);

    }
    public function printperpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Cuti Bulanan',
            'nav' => 'Cuti/reportbulanan'
        );
        
        
        $id_ptk = $this->request->getVar('id_ptk');

        $db = \Config\Database::connect();
        //nama ptk
        $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk = $id_ptk");
        $row = $query->getRow();
        $nm = $row->nama_ptk;
       
        $data = array(
            'getCuti' => $model->getCutiperpegawai($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

        echo view('func');
        echo view('print/cutiperpegawai', $data);
    }
    public function printbulanan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Cuti Bulanan',
            'nav' => 'Cuti/reportbulanan'
        );

        $bln = $this->request->getVar('bln');
        $thn = $this->request->getVar('thn');
     
        $data = array(
            'getCuti' => $model->getCutibulanthn($bln,$thn),
            'getBulan' => $bln,
            'getTahun' => $thn
        );

        echo view('func');
        echo view('print/cutibulanan', $data);
    }
    public function add()
    {
        
        $model = new Cuti_model;

        $data = array(
            'tgl_cuti' => $this->request->getPost('tgl'),
            'alasan' => $this->request->getPost('alasan'),
            'sts_approve' => 1,
            'sts_approve_manajer' => 1,
            'id_ptk' => session()->get('id_user')
        );

        $success = $model->saveCuti($data);
     
        if($success){
            session()->setFlashdata('success','Ditambahkan');
            return redirect()->to('/Pengajuancuti');
        }else{
            session()->setFlashdata('error','Ditambahkan');
            return redirect()->to('/Pengajuancuti');
        }

    }

    public function update()
    {
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_cuti' => $this->request->getPost('tgl'),
            'alasan' => $this->request->getPost('alasan')
        );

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
        $id_ptk = $this->request->getPost('id_ptk');
        $nm = $this->request->getPost('nm');
        $data = array(
            'sts_approve' => 2,
            'id_user' => session()->get('id_user'),
            'tgl_approve' => date('Y-m-d H:i:s')
        );
        echo view('func');
        //update data
        $success = $model->editCuti($data, $id);

        //notif wa
        $token = '$2y$10$2E.5jZEqepbZ19T1t58JcOvq1GNXA0eW8e0prWDrgZZx2jTwnh11q';
        $target = $this->request->getPost('hp');

$getPesan = 'Selamat, '.$nm.'

Pengajuan cuti kamu telah di setujui
Dari tanggal : *'.$this->request->getPost('tgl1').'*
Sampai tanggal : *'.$this->request->getPost('tgl2').'*
Sisa Cuti : *'.sisacuti($id_ptk,date('Y')).'*
                                         
*Terima Kasih*';

        $curl = curl_init();
         
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://notificationwa.com/api/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'isi_pesan'     => $getPesan,
            'nomor_recieved'   => $target
        ),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token" //change TOKEN to your actual token
        ),
        ));
         
        $response = curl_exec($curl);
         
        curl_close($curl);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Cuti/approve');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Cuti/approve');
        }
    }
    public function prosesreject()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $data = array(
            'sts_approve' => 3,
            'id_user' => session()->get('id_user'),
            'tgl_approve' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Cuti/approve');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Cuti/approve');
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
    public function potong()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Cuti_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Potong Cuti',
            'nav' => 'Cuti/potong'
        );
        
        if(empty($this->request->getVar('id_ptk'))){
            $id_ptk = 0;
            $nm = "";
        }else{
            $id_ptk = $this->request->getVar('id_ptk');

            $db = \Config\Database::connect();
            //nama ptk
            $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk = $id_ptk");
            $row = $query->getRow();
            $nm = $row->nama_ptk;
        }
        $data = array(
            'getCuti' => $model->getCutiperpegawai($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/potongcuti', $data);
        echo view('index/footer');
    }
    public function prosespotong()
    {
        
        $model = new Cuti_model;
        echo view('func');
        $sisa = $this->request->getPost('sisa');
        $id_ptk = $this->request->getPost('id_ptk');
        //menghitung jumlah hari
        $tgl1 = strtotime($this->request->getPost('tgl')); 
        $tgl2 = strtotime($this->request->getPost('tgl_akhir')); 

        $jarak = $tgl2 - $tgl1;

        $hari = ($jarak / 60 / 60 / 24)+1;

        if($sisa>=$hari || $sisa==99){
            
            $data = array(
                'tgl_cuti' => $this->request->getPost('tgl'),
                'tgl_akhircuti' => $this->request->getPost('tgl_akhir'),
                'alasan' => $this->request->getPost('alasan'),
                'jml_cuti' => $hari,
                'sts_approve' => 2,
                'sts_approve_manajer' => 2,
                'id_ptk' => $id_ptk,
                'id_user' => session()->get('id_user'),
                'id_user_line' => idlinemanajer($id_ptk),
                'tgl_entri' => date('Y-m-d'),
                'tgl_approve' => date('Y-m-d H:i:s'),
                'tgl_approve_line' => date('Y-m-d H:i:s')
            );
    
            $success = $model->saveCuti($data);

            if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Cuti/potong/?id_ptk='.$id_ptk);
            }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Cuti/potong/?id_ptk='.$id_ptk);
            }
        }else{
            session()->setFlashdata('error','Ditambahkan, Jumlah hari cuti yang di ambil melebihi dari sisa');
            return redirect()->to('/Cuti/potong/?id_ptk='.$id_ptk);
        }
    }
    public function updateadmin()
    {
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $id_ptk = $this->request->getPost('id_ptk');
        $data = array(
            'alasan' => $this->request->getPost('alasan')
        );

        //update data
        $success = $model->editCuti($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Cuti/reportperpegawai/?id_ptk='.$id_ptk);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Cuti/reportperpegawai/?id_ptk='.$id_ptk);
        }
    }
    public function hapusadmin()
    {
        $model = new Cuti_model;
        $id = $this->request->getPost('id');
        $id_ptk = $this->request->getPost('id_ptk');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusCuti($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Cuti/reportperpegawai/?id_ptk='.$id_ptk);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Cuti/reportperpegawai/?id_ptk='.$id_ptk);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Cuti/reportperpegawai/?id_ptk='.$id_ptk);
        }
    }
}
