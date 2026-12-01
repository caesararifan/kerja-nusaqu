<?php

namespace App\Controllers;
use App\Models\Kasbon_model;
use App\Models\Kasbonkaryawan_model;
use App\Models\Pegawai_model;
use App\Models\Bayar_model;
use App\Models\Gaji_model;

use CodeIgniter\Controller;
date_default_timezone_set('Asia/Jakarta');
class Kasbon extends Controller
{
    public function index()
    {
        if(session()->get('level') !=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Approve Pengajuan kasbon',
            'nav' => 'Kasbon'
        );

        $data = array(
            'getKasbon' => $model->getKasbonajuan()
        );
        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/ajuankasbon', $data);
        echo view('index/footer');
    }   
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
       
        if(empty($this->request->getPost('tgl1'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
        }
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Pengajuan Kasbon Approve',
            'nav' => 'Kasbon/report'
        );

        $data = array(
            'getKasbon' => $model->getKasbontgl($tgl1,$tgl2),
            'getTanggal1' => $tgl1,
            'getTanggal2' => $tgl2
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/kasbon', $data);
        echo view('index/footer');
    }
   
    public function reportreject()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
       
        if(empty($this->request->getPost('tgl1'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
        }
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Pengajuan Kasbon Reject',
            'nav' => 'Kasbon/report'
        );

        $data = array(
            'getKasbon' => $model->getKasbonrejecttgl($tgl1,$tgl2),
            'getTanggal1' => $tgl1,
            'getTanggal2' => $tgl2
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/kasbonreject', $data);
        echo view('index/footer');
    }
    public function listkasbon()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbonkaryawan_model;
       
        if(empty($this->request->getPost('tgl1'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
        }
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Kasbon Karyawan Disetujui',
            'nav' => 'Kasbon/listkasbon'
        );
 
        $data = array(
            'getKasbon' => $model->getKasbonkaryawantgl($tgl1,$tgl2),
            'getTanggal1' => $tgl1,
            'getTanggal2' => $tgl2
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/kasbonacc', $data);
        echo view('index/footer');
    }
    public function approve()
    {
        $model = new Kasbon_model;
        $m_kaskar = new Kasbonkaryawan_model;
       
        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d H:i:s'),
            'sts_kasbon' => 2
        );

        $datakas = array(
            'id_ajuan_kasbon' => $this->request->getPost('id'),
            'id_ptk' => $this->request->getPost('id_ptk'),
            'nominal_kasbon' => $this->request->getPost('nominal'),
            'tenor' => $this->request->getPost('tenor'),
            'nominal_bulanan' => $this->request->getPost('bulanan')
        );

        //update data
        $success = $model->editKasbon($data, $id);

        //entri kasbon karyawan
        $success1 = $m_kaskar->saveKasbonkaryawan($datakas);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kasbon');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kasbon');
        }
    }
    public function reject()
    {
        $model = new Kasbon_model;

        $id = $this->request->getPost('id');
        $data = array(
            'tgl_approve' => date('Y-m-d H:i:s'),
            'sts_kasbon' => 3
        );

       
        //update data
        $success = $model->editKasbon($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kasbon');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kasbon');
        }
    }
    public function pegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $m_kaskar = new Kasbonkaryawan_model;
        $m_pegawai = new Pegawai_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'History Kasbon Perpegawai',
            'nav' => 'Kasbon/pegawai'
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
            'getKasbon' => $model->getKasbonperpegawai($id_ptk),
            'getKasbonkaryawan' => $m_kaskar->getKasbonkaryawan($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('report/kasbonperpegawai', $data);
        echo view('index/footer');
    }  
    public function printperpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $m_pegawai = new Pegawai_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'History Kasbon Perpegawai',
            'nav' => 'Kasbon/pegawai'
        );

        $id_ptk = $this->request->getVar('id_ptk');

        $db = \Config\Database::connect();
        //nama ptk
        $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk = $id_ptk");
        $row = $query->getRow();
        $nm = $row->nama_ptk;
        
        $data = array(
            'getKasbon' => $model->getKasbonperpegawai($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

       
        echo view('func');
        echo view('print/kasbonperpegawai', $data);

    }  
    public function printkasbonperpegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbon_model;
        $m_kaskar = new Kasbonkaryawan_model;
        $m_pegawai = new Pegawai_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'History Kasbon Perpegawai',
            'nav' => 'Kasbon/pegawai'
        );

        $id_ptk = $this->request->getVar('id_ptk');

        $db = \Config\Database::connect();
        //nama ptk
        $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk = $id_ptk");
        $row = $query->getRow();
        $nm = $row->nama_ptk;
        
        $data = array(
            'getKasbonkaryawan' => $m_kaskar->getKasbonkaryawan($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'getPtk' => $id_ptk,
            'getNamaptk' => $nm
        );

       
        echo view('func');
        echo view('print/kasbonaccperpegawai', $data);

    }  
    public function updateadmin()
    {
        $model = new Kasbon_model;
       
        $id = $this->request->getPost('id');
        $data = array(
            'nominal' => $this->request->getPost('nominal'),
            'keterangan' => $this->request->getPost('keterangan')
        );

        //update data
        $success = $model->editKasbon($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kasbon/pegawai');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kasbon/pegawai');
        }
    }
    public function hapusadmin()
    {
        $model = new Kasbon_model;
        $id = $this->request->getPost('id');

        if (isset($id)) {
            //hapus data
            $success = $model->hapusKasbon($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Kasbon/pegawai');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Kasbon/pegawai');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Kasbon/pegawai');
        }
    }
    public function aktif()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_kaskar = new Kasbonkaryawan_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Kasbon AKtif',
            'nav' => 'Kasbon/aktif'
        );
        
        $data = array(
           
            'getKasbonkaryawan' => $m_kaskar->getKasbonkaryawanaktif()
        ); 

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('report/kasbonaktif', $data);
        echo view('index/footer');
    }  
    public function updatestatus()
    {
        $model = new Kasbonkaryawan_model;

        $id = $this->request->getPost('id');
        $data = array(
            'sts_bayarkasbon' => 1
        );

       
        //update data
        $success = $model->editKasbonkaryawan($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kasbon/aktif');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kasbon/aktif');
        }
    }
    public function printkasbonaktif()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_kaskar = new Kasbonkaryawan_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Kasbon AKtif',
            'nav' => 'Kasbon/aktif'
        );
        
        $data = array(
            'getKasbonkaryawan' => $m_kaskar->getKasbonkaryawanaktif()
        );

        echo view('func');
        echo view('print/kasbonaktif', $data);
    }  
    public function bayar()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_kaskar = new Kasbonkaryawan_model;
       
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Bayar Kasbon',
            'nav' => 'Kasbon/bayar'
        );

        if(empty($this->request->getVar('bln'))){
            $bln = date('m');
            $thn = date('Y');
        }else{
            $bln = $this->request->getVar('bln');
            $thn = $this->request->getVar('thn');
        }
        
        
        $data = array(
            'getKasbonkaryawan' => $m_kaskar->getKasbonkaryawanaktif(),
            'Bulan' => $bln,
            'Tahun' => $thn
        );
    
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar', $datanav);
        echo view('master/bayarkasbon', $data);
        echo view('index/footer');
    }  
    public function addbayar()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Bayar_model;
        $m_gaji = new Gaji_model;
        $id = $this->request->getPost('id');
        $nominal = $this->request->getPost('nominal');
        $id_ptk = $this->request->getPost('id_ptk');
        $sts = $this->request->getPost('sts');
     
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        echo view('func');
        if(isset($id)){
            $jml_data=count($id);
        }else{
            $jml_data=0;
            $success=0;
        }

        if(isset($sts)){
            $jmlsts_data=count($sts);
        }else{
            $jmlsts_data=0;
        }
        

        if($jmlsts_data==0){
            for ($i = 0; $i < $jml_data; $i++){
                //ambil data kasbon
                $id_kasbon = $id[$i];
    
                $db = \Config\Database::connect();
                $query = $db->query("SELECT id_ptk,nominal_bulanan FROM kasbon_karyawan where id_kasbon_karyawan='$id_kasbon'");
                $row = $query->getRow();
                $id_ptk = $row->id_ptk;
    
                $sisa = sisakasbon($id_ptk);
                $nominal_bulanan = $row->nominal_bulanan;
                if($sisa<$nominal_bulanan){
                    $angsuran = $sisa;
                }else{
                    $angsuran = $nominal_bulanan;
                }
    
                //insert bayar kasbon
                $data = [
                    
                    [
                        'id_kasbon_karyawan' => $id[$i],
                        'nominal_bayar' =>  $angsuran,
                        'tgl_bayar' => date('Y-m-d'),
                        'bulan' =>  $bln,
                        'tahun' =>  $thn,
                    ],
                    
                ];
                 //insert data
                $success = $model->saveBayar($data);

                $datagaji = [
                
                    [
                        'id_ptk' => $id_ptk,
                        'id_kat_gaji' =>  6,
                        'nominal' =>  $angsuran,
                        'bln' =>  $bln,
                        'thn' =>  $thn,
                        'tgl_entri' => date('Y-m-d'),
                        'id_user' =>  1
                    ],
                    
                ];
                $success1 = $m_gaji->saveGaji($datagaji);
            }
        }else{
            for ($i = 0; $i < $jml_data; $i++){
                //ambil data kasbon
                $id_kasbon = $id[$i];
    
                $db = \Config\Database::connect();
                $query = $db->query("SELECT id_ptk,nominal_bulanan FROM kasbon_karyawan where id_kasbon_karyawan='$id_kasbon'");
                $row = $query->getRow();
                $id_ptk = $row->id_ptk;
    
                $sisa = sisakasbon($id_ptk);
                $nominal_bulanan = $row->nominal_bulanan;
                if($sisa<$nominal_bulanan){
                    $angsuran = $sisa;
                }else{
                    $angsuran = $nominal_bulanan;
                }
    
                //insert bayar kasbon
                $data = [
                    
                    [
                        'id_kasbon_karyawan' => $id[$i],
                        'nominal_bayar' =>  $angsuran,
                        'tgl_bayar' => date('Y-m-d'),
                        'bulan' =>  $bln,
                        'tahun' =>  $thn,
                    ],
                    
                ];
                 //insert data
                $success = $model->saveBayar($data);
            }

            for ($j = 0; $j < $jmlsts_data; $j++){
                //ambil data kasbon
                $id_kas = $sts[$j];
               
                $db = \Config\Database::connect();
                $query = $db->query("SELECT id_ptk,nominal_bulanan FROM kasbon_karyawan where id_kasbon_karyawan='$id_kas'");
                $row = $query->getRow();
                $id_ptk = $row->id_ptk;
    
                $sisa = sisakasbon($id_ptk);
                $nominal_bulanan = $row->nominal_bulanan;
                if($sisa<$nominal_bulanan){
                    $angsuran = $sisa;
                }else{
                    $angsuran = $nominal_bulanan;
                }
    
                $datagaji = [
                    
                    [
                        'id_ptk' => $id_ptk,
                        'id_kat_gaji' =>  6,
                        'nominal' =>  $angsuran,
                        'bln' =>  $bln,
                        'thn' =>  $thn,
                        'tgl_entri' => date('Y-m-d'),
                        'id_user' =>  1
                    ],
                    
                ];
                $success1 = $m_gaji->saveGaji($datagaji);
            }
        }
        

        if($success){
                session()->setFlashdata('success','Dibayarkan');
                return redirect()->to('/Kasbon/bayar/?bln='.$bln.'&thn='.$thn);
        }else{
                session()->setFlashdata('error','Dibayarkan');
                return redirect()->to('/Kasbon/bayar/?bln='.$bln.'&thn='.$thn);
        }
        
    }
    public function addoptional()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Kasbonkaryawan_model;
        $m_pegawai = new Pegawai_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Pengajuan kasbon',
            'nav' => 'Kasbon/addoptional'
        );
        echo view('func');
        if(empty($this->request->getVar('id_ptk'))){
            $id_ptk = 0;
            $nm = "";
        }else{
            $id_ptk = $this->request->getVar('id_ptk');
            $nm = nmpegawai($id_ptk);
        }

        $data = array(
            'getKasbon' => $model->getKasbonkaryawan($id_ptk),
            'getPegawai' => $m_pegawai->getPegawai(),
            'Idptk' => $id_ptk,
            'Namapegawai' => $nm
        );
       
        echo view('index/sidebar');
        echo view('index/navbar',  $datanav);
        echo view('master/addoptionalkasbon', $data);
        echo view('index/footer');
    }
    public function addproseskasbon()
    {
        $model = new Kasbon_model;
        $m_kaskar = new Kasbonkaryawan_model;
        $id_ptk =$this->request->getPost('id_ptk');
        echo view('func');
        $nominal = preg_replace('/\D/', '', $this->request->getPost('nominal'));
        $bulanan = preg_replace('/\D/', '', $this->request->getPost('bulanan'));
        $data = array(
            'id_ptk' => $id_ptk,
            'tgl_kasbon' => $this->request->getPost('tgl'),
            'nominal' => $nominal,
            'usulan_tenor' => $this->request->getPost('tenor'),
            'bulanan' => $bulanan,
            'keterangan' => $this->request->getPost('keterangan'),
            'sts_kasbon' => 2,
            'sts_kasbon_line' => 2
        ); 
        //entri pengajuan kasbon karyawan
        $success = $model->saveKasbon($data);

        //cek ajuan kasbon terbaru berdsarkan karyawan
        $db = \Config\Database::connect();
        $query = $db->query("SELECT id_kasbon FROM kasbon where id_ptk='$id_ptk' order by id_kasbon DESC");
        $row = $query->getRow();
        $id_kasbon = $row->id_kasbon;

        $datakas = array(
            'id_ajuan_kasbon' => $id_kasbon,
            'id_ptk' => $id_ptk,
            'nominal_kasbon' => $nominal,
            'tenor' => $this->request->getPost('tenor'),
            'nominal_bulanan' => $bulanan
        );

       

        //entri kasbon karyawan
        $success1 = $m_kaskar->saveKasbonkaryawan($datakas);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kasbon/addoptional/?id_ptk='.$id_ptk);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kasbon/addoptional/?id_ptk='.$id_ptk);
        }
    }
    public function updateaddoptional()
    {
        $model = new Kasbon_model;
        $m_kaskar = new Kasbonkaryawan_model;
       
        $id = $this->request->getPost('id');
        $id_kasbon = $this->request->getPost('id_kasbon');
        $id_ptk = $this->request->getPost('id_ptk');

        $data = array( 
            'nominal' => $this->request->getPost('nominal'),
            'usulan_tenor' => $this->request->getPost('tenor'),
            'bulanan' => $this->request->getPost('bulanan'),
            'keterangan' => $this->request->getPost('keterangan')
        );
       
        $datakas = array(
            'nominal_kasbon' => $this->request->getPost('nominal'),
            'tenor' => $this->request->getPost('tenor'),
            'nominal_bulanan' => $this->request->getPost('bulanan')
        );

        //update data
        $success = $model->editKasbon($data, $id_kasbon);

        //entri kasbon karyawan
        $success1 = $m_kaskar->editKasbonkaryawan($datakas, $id);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kasbon/addoptional/?id_ptk='.$id_ptk);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kasbon/addoptional/?id_ptk='.$id_ptk);
        }
    }

    public function infobayar()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Bayar_model;
       
        if(empty($this->request->getPost('tgl1'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
        }
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Report Bayar Kasbon Karyawan',
            'nav' => 'Kasbon/infobayar'
        );
 
        $data = array(
            'getBayar' => $model->getBayarpertanggal($tgl1,$tgl2),
            'getTanggal1' => $tgl1,
            'getTanggal2' => $tgl2
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/infobayarkasbon', $data);
        echo view('index/footer');
    }
}
