<?php

namespace App\Controllers;
use App\Models\Absensi_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Pegawai_model;
use App\Models\Shift_model;
use App\Models\Point_model;
use App\Models\Totalpoint_model;
use App\Models\Liburpengganti_model;

use CodeIgniter\Controller;

class Absensi extends Controller
{
    public function index()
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
            'title' => 'Info Absensi',
            'nav' => 'Absensi'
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
            }elseif($jenis=="All" || $jenis == 21){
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
        echo view('report/harian', $data);
        echo view('index/footer');
    }
    public function pertanggal()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Absensi',
            'nav' => 'Absensi/pertanggal'
        );

        if(empty($this->request->getPost('jenis'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
            $data = array(
                'getPegawai' => $model->getPegawai(),
                'getJenis' => $m_jenis->getJenis(),
                'getShift' => $m_shift->getShift(),
                'getTanggal1' => $tgl1,
                'getTanggal2' => $tgl2,
                'Jenis' => 0,
                'Shift' => 0
            );
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
            $jenis = $this->request->getPost('jenis');
            $shift = $this->request->getPost('shift');
            if($jenis=="All" AND $shift=="All"){
                $data = array(
                    'getPegawai' => $model->getPegawai(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => 0,
                    'Shift' => 0
                );
            }elseif($jenis=="All"){
                $data = array(
                    'getPegawai' => $model->getPegshift($shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => 0,
                    'Shift' => $shift
                );
            }elseif($shift=="All"){
                $data = array(
                    'getPegawai' => $model->getPegawaijenis($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => $jenis,
                    'Shift' => 0
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegfilter($jenis,$shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }
        }
        

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/pertanggal', $data);
        echo view('index/footer');
    }
    
    public function bulanan()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        
        echo view('func');
    
        $model   = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
    
        $datanav = array(
            'nama'  => session()->get('nama'),
            'title' => 'Info Absensi',
            'nav'   => 'Absensi/bulanan'
        );
    
        // ======================
        // Ambil filter periode
        // ======================
        $blnAwal  = $this->request->getPost('bln_awal') ?? date('m');
        $thnAwal  = $this->request->getPost('thn_awal') ?? date('Y');
        $blnAkhir = $this->request->getPost('bln_akhir') ?? $blnAwal;
        $thnAkhir = $this->request->getPost('thn_akhir') ?? $thnAwal;
        $jenis    = $this->request->getPost('jenis') ?? 'All';
        $shift    = $this->request->getPost('shift') ?? 'All';
    
        // ======================
        // Filter pegawai
        // ======================
        if ($jenis == "All" && $shift == "All") {
            $pegawai = $model->getPegawai();
            $jenisF  = 0;
            $shiftF  = 0;
        } elseif ($jenis == "All" || $jenis == 21) {
            $pegawai = $model->getPegshift($shift);
            $jenisF  = 0;
            $shiftF  = $shift;
        } elseif ($shift == "All") {
            $pegawai = $model->getPegawaijenis($jenis);
            $jenisF  = $jenis;
            $shiftF  = 0;
        } else {
            $pegawai = $model->getPegfilter($jenis, $shift);
            $jenisF  = $jenis;
            $shiftF  = $shift;
        }
    
        // ======================
        // Bangun daftar bulan-tahun dalam periode
        // ======================
        $periode = [];
        $b = (int) $blnAwal;
        $t = (int) $thnAwal;
        $bAkhir = (int) $blnAkhir;
        $tAkhir = (int) $thnAkhir;
    
        while (($t < $tAkhir) || ($t == $tAkhir && $b <= $bAkhir)) {
            $periode[] = ['bln' => $b, 'thn' => $t];
            $b++;
            if ($b > 12) {
                $b = 1;
                $t++;
            }
        }
        $jumlahBulan = count($periode) ?: 1;
    
        // ======================
        // Rekap akumulasi per pegawai selama periode
        // ======================
        $rekap = [];
        foreach ($pegawai as $p) {
            $id = $p['id_ptk'];
    
            $sakit = $izin = $alpha = $masuk = $terlambat = $cuti = $libur = 0;
            $totMenitTerlambat = 0;

            foreach ($periode as $bt) {
                $sakit             += jumsakitblnthn($id, $bt['bln'], $bt['thn']);
                $izin              += jumizinblnthn($id, $bt['bln'], $bt['thn']);
                $alpha             += jumalphablnthn($id, $bt['bln'], $bt['thn']);
                $masuk             += jummasukblnthn($id, $bt['bln'], $bt['thn']);
                $terlambat         += jumterlambatblnthn($id, $bt['bln'], $bt['thn']);
                $cuti              += jumcutiblnthn($id, $bt['bln'], $bt['thn']);
                $totMenitTerlambat += totalMenitTerlambatBlThn($id, $bt['bln'], $bt['thn']);
            }
    
            $prosTerlambat = 3 * ($totMenitTerlambat / (480 * $jumlahBulan));
            $prosPotSia    = ($sakit + $izin + $alpha) * 3;
            $totalPotongan = $prosTerlambat + $prosPotSia;
    
            $masterkinerja = mastergajikinerja($id, $tAkhir);
            $potKinerja    = ($masterkinerja * $totalPotongan) / 100;
    
            $rekap[$id] = [
                'masuk'          => $masuk,
                'terlambat'      => $terlambat,
                'sakit'          => $sakit,
                'izin'           => $izin,
                'alpha'          => $alpha,
                'cuti'           => $cuti,
                'tot_menit'      => $totMenitTerlambat,
                'pros_terlambat' => round($prosTerlambat, 2),
            ];
        }
    
        $data = array(
            'getPegawai'  => $pegawai,
            'getJenis'    => $m_jenis->getJenis(),
            'getShift'    => $m_shift->getShift(),
            'getBlnAwal'  => (int) $blnAwal,
            'getThnAwal'  => $thnAwal,
            'getBlnAkhir' => (int) $blnAkhir,
            'getThnAkhir' => $thnAkhir,
            'getRekap'    => $rekap,
            'Jenis'       => $jenisF,
            'Shift'       => $shiftF
        );
    
        echo view('index/sidebar');
        
        echo view('index/navbar', $datanav);
        echo view('report/bulanan', $data);
        echo view('index/footer');
    }


    public function cetakharian()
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
            'title' => 'Info Absensi',
            'nav' => 'Absensi'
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

        echo view('func');
        echo view('print/harian', $data);

    }
    public function cetakpertanggal()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
       
       
            $tgl1 = $this->request->getVar('tgl1');
            $tgl2 = $this->request->getVar('tgl2');
            $jenis = $this->request->getVar('jen');
            $shift = $this->request->getVar('sh');
            if($jenis==0 AND $shift==0){
                $data = array(
                    'getPegawai' => $model->getPegawai(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => 0,
                    'Shift' => 0
                );
            }elseif($jenis==0){
                $data = array(
                    'getPegawai' => $model->getPegshift($shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => 0,
                    'Shift' => $shift
                );
            }elseif($shift==0){
                $data = array(
                    'getPegawai' => $model->getPegawaijenis($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => $jenis,
                    'Shift' => 0
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegfilter($jenis,$shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getTanggal1' => $tgl1,
                    'getTanggal2' => $tgl2,
                    'Jenis' => $jenis,
                    'Shift' => $shift
                );
            }

        echo view('func');
        echo view('print/pertanggal', $data);

    }
    public function cetakbulanan()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_shift = new Shift_model;
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Absensi',
            'nav' => 'Absensi'
        );

        
            $bln = $this->request->getVar('bln');
            $jenis = $this->request->getVar('jen');
            $shift = $this->request->getVar('sh');
            if($jenis==0 AND $shift==0){
                $data = array(
                    'getPegawai' => $model->getPegawai(),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln
                );
            }elseif($jenis==0){
                $data = array(
                    'getPegawai' => $model->getPegshift($shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln
                );
            }elseif($shift==0){
                $data = array(
                    'getPegawai' => $model->getPegawaijenis($jenis),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln
                );
            }else{
                $data = array(
                    'getPegawai' => $model->getPegfilter($jenis,$shift),
                    'getJenis' => $m_jenis->getJenis(),
                    'getShift' => $m_shift->getShift(),
                    'getBulan' => $bln
                );
            }

        echo view('func');
        echo view('print/bulanan', $data);
    }
    public function pegawai()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $id = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Absensi',
            'nav' => 'Absensi/pegawai'
        );
 
        $bln = $this->request->getPost('bln') ?? date('m');
        $thn = $this->request->getPost('thn') ?? date('Y');

        $data = array(
            'getBulan' => $bln,
            'getTahun' => $thn, 
            'getId'    => $id
        );


        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/absenpegawai', $data);
        echo view('index/footer');
    }
    
    public function perpegawai()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $db = \Config\Database::connect();
    $model = new Absensi_model;
    $m_pegawai = new Pegawai_model;

    $tahun = $this->request->getPost('tahun') ?? date('Y');
    $bulan = $this->request->getPost('bln') ?? date('m');
    $id_ptk = $this->request->getPost('id_ptk');

    $datanav = array(
        'nama' => session()->get('nama'),
        'title' => 'Info Absensi Perpegawai',
        'nav' => 'Absensi/perpegawai'
    );

    if (empty($id_ptk)) {
        $data = array(
            'getPegawai' => $m_pegawai->getPegawaiall(),
            'getNama' => "",
            'getJenisptk' => "",
            'getId' => "",
            'getBulan' => $bulan,
            'getTahun' => $tahun
        );
    } else {

        // Ambil data pegawai
        $row = $db->query("
            SELECT nama_ptk,nama_jenis_ptk 
            FROM t_ptk 
            JOIN r_jenis_ptk ON r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk 
            WHERE id_ptk='$id_ptk'
        ")->getRow();

        $data = array(
            'getPegawai' => $m_pegawai->getPegawaiall(),
            'getNama' => $row->nama_ptk,
            'getJenisptk' => $row->nama_jenis_ptk,
            'getId' => $id_ptk,
            'getBulan' => $bulan,
            'getTahun' => $tahun
        );
    }

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('report/perpegawai', $data);
    echo view('index/footer');
}

    public function koreksi()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $m_pegawai = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $jenis = $this->request->getVar('jenis');
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Koreksi Data Absensi',
            'nav' => 'Absensi/koreksi'
        );
 
        if(empty($jenis)){
            $tgl = date('Y-m-d');
            $data = array(
                'getPegawai' => $m_pegawai->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'getTanggal' => $tgl,
                'Jenis' => ""
            );
        }elseif($jenis=="All" || $jenis == 21){
            $tgl = $this->request->getVar('tgl');
            $data = array(
                'getPegawai' => $m_pegawai->getPegawaiall(),
                'getJenis' => $m_jenis->getJenis(),
                'getTanggal' => $tgl,
                'Jenis' => $jenis
            );
        }else{
            $tgl = $this->request->getVar('tgl');
            $data = array(
                'getPegawai' => $m_pegawai->getPegawaijenis($jenis),
                'getJenis' => $m_jenis->getJenis(),
                'getTanggal' => $tgl,
                'Jenis' => $jenis
            );
        }
        
         
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/koreksi', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        
        $model = new Jenisketenagaan_model;
        $data = array(
            'nama_jenis_ptk' => $this->request->getPost('nama')
        );

        //validasi input
        if(!$this->validate([
            "nama" => 'required|is_unique[r_jenis_ptk.nama_jenis_ptk]'
        ])){
            session()->setFlashdata('error','Ditambahkan, Nama Jenis Kerja tidak boleh sama');
            return redirect()->to('/Jeniskerja');
        }

        $success = $model->saveJenis($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Jeniskerja');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Jeniskerja');
        }
        
    }
    
    public function updatemasuk()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $jenis = $this->request->getPost('jenis');
        $tgl = $this->request->getPost('tgl');
        
        if(empty($this->request->getPost('sts'))){
            $data = array(
                'JAM' => $this->request->getPost('jam')
            );
        }else{
            $data = array(
                'NO_INDUK' => $this->request->getPost('nomor_absensi'),
                'ID_PEGAWAI' => $this->request->getPost('id'),
                'TANGGAL' => $this->request->getPost('tgl'),
                'JAM' => $this->request->getPost('jam'),
                'STATUS' => $this->request->getPost('status')
            );
            //insert data
            $success = $model->saveAbsensi($data);
        }

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }
    }
    public function updatetidakmasuk()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $jenis = $this->request->getPost('jenis');
        $tgl = $this->request->getPost('tgl');

        if(($this->request->getPost('status'))=="Alpha"){
            $data = array(
                'NO_INDUK' => $this->request->getPost('nomor_absensi'),
                'ID_PEGAWAI' => $this->request->getPost('id'),
                'TANGGAL_ABSEN' => $this->request->getPost('tgl'),
                'STATUS' => $this->request->getPost('sts'),
                'KETERANGAN' => $this->request->getPost('keterangan'),
                'TANGGAL_AKSES' => date('Y-m-d H:i:s')
            );
            //insert data
            $success = $model->saveAbsensinon($data);
        }else{
            $id = $this->request->getPost('id');
            
            //cek apakah dia ingin merubah ke alpha
            if(($this->request->getPost('sts'))==4){
                $success = $model->hapusAbsensinon($id, $tgl);
            }else{
                $data = array(
                    'STATUS' => $this->request->getPost('sts'),
                    'KETERANGAN' => $this->request->getPost('keterangan'),
                );
                //insert data
                $success = $model->editAbsensinon($data, $id, $tgl);
            }
        }

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }
    }
    public function hapus()
    {
        $model = new Jenisketenagaan_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusJenis($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Jeniskerja');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Jeniskerja');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Jeniskerja');
        }
    }
    public function chart()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Point_model;
        $m_totalpoint = new Totalpoint_model;
        $bln = date('m');
        $thn = date('Y');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Chart Absensi',
            'nav1' => 'Home'
        );
 
        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/chart');
        echo view('index/footer');
        echo view('home/chart'); 
    }
    public function updatejam()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $tgl = $this->request->getPost('tgl');
        $sts = $this->request->getPost('status');
        $jenis = $this->request->getPost('jenis');
        $id = $this->request->getPost('id');
        
        $data = array(
            'JAM' => $this->request->getPost('jam')
        );
        //update data
        $success = $model->editAbsensijam($data, $id, $sts, $tgl);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }
    }
    public function validasi()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $tgl = $this->request->getPost('tgl');
        $jenis = $this->request->getPost('jenis');
        $id = $this->request->getPost('id');
        
        $data = array(
            'sts_validasi' => 1
        );
        //update data
        $success = $model->editAbsensivalidasi($data, $id, $tgl);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }
    }
    public function nonlibur()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Absensi_model;
        $m_pengganti = new Liburpengganti_model;
        $tgl = $this->request->getPost('tgl');
        $jenis = $this->request->getPost('jenis');
        $id = $this->request->getPost('id');
        
        $data = array(
            'sts_nonlibur' => 1
        );

        $datapengganti = array(
            'id_ptk' => $id,
            'jml_hari' => 1,
            'tgl_pengganti' => $tgl
        );

        //update data
        $success = $model->editAbsensivalidasi($data, $id, $tgl);

        //insert data
        $success1 = $m_pengganti->saveLiburpengganti($datapengganti);

        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Absensi/koreksi/?tgl='.$tgl.'&jenis='.$jenis);
        }
    }
    public function map()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
       
        echo view('index/sidebar');
        echo view('report/map');

    }
    public function pertanggaluser()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_absensi = new Absensi_model;

        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Absensi',
            'nav' => 'Absensi/pertanggaluser'
        );

        if(empty($this->request->getPost('id_ptk'))){
            $tgl1 = date('Y-m-d');
            $tgl2 = date('Y-m-d');
            $data = array(
                'getPegawai' => $model->getPegawai(),
                'getTanggal1' => $tgl1,
                'getTanggal2' => $tgl2,
                'idPtk' => 0,
                'nama' => ""
            );
        }else{
            $tgl1 = $this->request->getPost('tgl1');
            $tgl2 = $this->request->getPost('tgl2');
            $id_ptk = $this->request->getPost('id_ptk');

            //ambil nama pegawai
            $db = \Config\Database::connect();
            $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk='$id_ptk'");
            $row = $query->getRow();
            $nm = $row->nama_ptk;

            $data = array(
                'getPegawai' => $model->getPegawai(),
                'getTanggal1' => $tgl1,
                'getTanggal2' => $tgl2,
                'getAbsensi' => $m_absensi->getAbsensitgluser($id_ptk, $tgl1, $tgl2),
                'idPtk' => $id_ptk,
                'nama' => $nm
            );
          
        }

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/pertanggaluser', $data);
        echo view('index/footer');
    }
    
    public function importKoreksi()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
    
        $file = $this->request->getFile('file_excel');
        
        if (!$file->isValid()) {
            session()->setFlashdata('error', 'File tidak valid');
            return redirect()->back();
        }
    
        $ext = $file->getExtension();
        if ($ext == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }
    
        $spreadsheet = $reader->load($file);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();
    
        $db = \Config\Database::connect();
        $model = new Absensi_model();
        
        $successCount = 0;
    $errorCount = 0;

    foreach ($sheetData as $key => $row) {
        if ($key == 0) continue; 

        $nip     = $row[0]; // Kolom A: NIP
        $rawTgl  = $row[1]; // Kolom B: Tanggal
        $rawJam  = $row[2]; // Kolom C: Jam

        if (empty($nip) || empty($rawTgl)) continue;

        if (!is_numeric($rawTgl) && strpos($rawTgl, '/') !== false) {
            $pecah = explode('/', $rawTgl);
            if (count($pecah) == 3) {
                $tanggal = $pecah[2] . '-' . $pecah[1] . '-' . $pecah[0]; // Jadikan YYYY-MM-DD
            } else {
                $tanggal = date('Y-m-d', strtotime(str_replace('/', '-', $rawTgl)));
            }
        } elseif (is_numeric($rawTgl)) {
            $tanggal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawTgl)->format('Y-m-d');
        } else {
            $tanggal = date('Y-m-d', strtotime($rawTgl));
        }

        if (is_numeric($rawJam)) {
            $jamBaru = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawJam)->format('H:i:s');
        } else {
            $jamBaru = date('H:i:s', strtotime($rawJam));
        }

        $pegawai = $db->table('t_ptk')->where('nip', $nip)->get()->getRow();

        if ($pegawai) {
            $id_ptk = $pegawai->id_ptk;

            $dataUpdate = ['JAM' => $jamBaru];

            $update = $model->editAbsensi($dataUpdate, $id_ptk, $tanggal);
            
            if ($update && $db->affectedRows() > 0) {
                $successCount++;
            } else {
                $errorCount++;
            }
        } else {
            $errorCount++;
        }
    }

    session()->setFlashdata('success', "$successCount data sukses dikoreksi. (Gagal cari data / Tidak ada perubahan: $errorCount)");
    return redirect()->back();
    }
    
}
