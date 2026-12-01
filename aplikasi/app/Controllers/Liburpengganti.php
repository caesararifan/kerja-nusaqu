<?php

namespace App\Controllers;
use App\Models\Ajuanlibur_model;
use App\Models\Liburpengganti_model;
use App\Models\Pegawai_model;
use App\Models\Jenisketenagaan_model;

use CodeIgniter\Controller;
date_default_timezone_set('Asia/Jakarta');
class Liburpengganti extends Controller
{
    public function approve()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }

        $model = new Ajuanlibur_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan Libur Pengganti',
            'nav' => 'Liburpengganti'
        ); 
        $bln = date('m');
        $data = array(
            'getAjuanlibur' => $model->getAjuanliburapprove(),
            'getAjuanapprove' => $model->getAjuanliburapprovebulan($bln),
            'getAjuanreject' => $model->getAjuanliburrejectbulan($bln)
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/approveliburpengganti', $data);
        echo view('index/footer');
    }
     
    public function reportbulanan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlibur_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Libur Pengganti Bulanan',
            'nav' => 'Liburpengganti/reportbulanan'
        );
        
        if(empty($this->request->getPost('bln'))){
            $bln = date('m');
            $thn = date('Y');
        }else{
            $bln = $this->request->getPost('bln');
            $thn = $this->request->getPost('thn');
        }
        $data = array(
            'getAjuanlibur' => $model->getAjuanliburbulantahun($bln,$thn),
            'getBulan' => $bln,
            'getTahun' => $thn
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('report/liburbulanan', $data);
        echo view('index/footer');
    }
    public function reportperpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlibur_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Libur Pengganti Bulanan',
            'nav' => 'Liburpengganti/reportbulanan'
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
            'getAjuanlibur' => $model->getAjuanliburkaryawan($id_ptk, date('Y')),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('report/liburperpegawai', $data);
        echo view('index/footer');
    } 
    public function reportsisalibur()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Sisa Libur Pegawai',
            'nav' => 'Liburpengganti/reportsisalibur'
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
        echo view('report/sisalibur', $data);
        echo view('index/footer');
    }
    public function printsisalibur()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
         
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Sisa Cuti Pegawai',
            'nav' => 'Liburpengganti/reportsisacuti'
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
        echo view('print/sisalibur', $data);

    }
    public function printperpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlibur_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Libur Pengganti Bulanan',
            'nav' => 'Liburpengganti/reportbulanan'
        );
        
        
        $id_ptk = $this->request->getVar('id_ptk');

        $db = \Config\Database::connect();
        //nama ptk
        $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk = $id_ptk");
        $row = $query->getRow();
        $nm = $row->nama_ptk;
       
        $data = array(
            'getAjuanlibur' => $model->getAjuanliburkaryawan($id_ptk, date('Y')),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

        echo view('func');
        echo view('print/liburperpegawai', $data);
    }
    public function printbulanan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Ajuanlibur_model;
        $m_pegawai = new Pegawai_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Daftar Libur Pengganti Bulanan',
            'nav' => 'Liburpengganti/reportbulanan'
        );

        $bln = $this->request->getVar('bln');
        $thn = $this->request->getVar('thn');
     
        $data = array(
            'getAjuanlibur' => $model->getAjuanliburbulantahun($bln,$thn),
            'getBulan' => $bln,
            'getTahun' => $thn
        );

        echo view('func');
        echo view('print/liburbulanan', $data);
    }
    
    public function prosesapprove()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlibur_model;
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
        $success = $model->editAjuanlibur($data, $id);

        //notif wa
        $token = '$2y$10$2E.5jZEqepbZ19T1t58JcOvq1GNXA0eW8e0prWDrgZZx2jTwnh11q';
        $target = $this->request->getPost('hp');

$getPesan = 'Selamat, '.$nm.'

Pengajuan Libur Pengganti kamu telah di setujui
Dari tanggal : *'.$this->request->getPost('tgl1').'*
Sampai tanggal : *'.$this->request->getPost('tgl2').'*
Sisa Libur : *'.sisalibur($id_ptk,date('Y')).'*
                                         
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
            return redirect()->to('/Liburpengganti/approve');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Liburpengganti/approve');
        }
    }
    public function prosesreject()
    {
        date_default_timezone_set("Asia/Bangkok");
        $model = new Ajuanlibur_model;
        $id = $this->request->getPost('id');
        $nm = $this->request->getPost('nm');
        $id_ptk = $this->request->getPost('id_ptk');
        $data = array(
            'sts_approve' => 3,
            'id_user' => session()->get('id_user'),
            'tgl_approve' => date('Y-m-d H:i:s')
        );

        //update data
        $success = $model->editAjuanlibur($data, $id);

//notif wa
$token = '$2y$10$MgDyzxU/szL5fZH1SnG5v.5LLURTbrktUAG/BxeyiPrbQiX9RVRIm9';
$target = $this->request->getPost('hp');

$getPesan = 'Selamat, '.$nm.'

Pengajuan Libur Pengganti kamu telah di tolak
Dari tanggal : *'.$this->request->getPost('tgl1').'*
Sampai tanggal : *'.$this->request->getPost('tgl2').'*
Sisa Libur : *'.sisalibur($id_ptk,date('Y')).'*
                                 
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
            return redirect()->to('/Liburpengganti/approve');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Liburpengganti/approve');
        }
    }
    public function updateadmin()
    {
        $model = new Ajuanlibur_model;
        $id = $this->request->getPost('id');
        $id_ptk = $this->request->getPost('id_ptk');
        $data = array(
            'alasan' => $this->request->getPost('alasan')
        );

        //update data
        $success = $model->editAjuanlibur($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Liburpengganti/reportperpegawai/?id_ptk='.$id_ptk);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Liburpengganti/reportperpegawai/?id_ptk='.$id_ptk);
        }
    }
    public function hapusadmin()
    {
        $model = new Ajuanlibur_model;
        $id = $this->request->getPost('id');
        $id_ptk = $this->request->getPost('id_ptk');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusCuti($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Liburpengganti/reportperpegawai/?id_ptk='.$id_ptk);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Liburpengganti/reportperpegawai/?id_ptk='.$id_ptk);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Liburpengganti/reportperpegawai/?id_ptk='.$id_ptk);
        }
    }
}
