<?php

namespace App\Controllers;
use App\Models\Kpikuantitatif_model;
use App\Models\Kpikualitatif_model;
use App\Models\Kpikehadiran_model;
use App\Models\Hasilkualitatif_model;
use App\Models\Hasilkuantitatif_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Pegawai_model;
use App\Models\Divisi_model;
use App\Models\Skala_model;
use CodeIgniter\Controller;

class Kpi extends Controller
{
    public function index()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kpikuantitatif_model;
        $m_divisi = new Divisi_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'KPI Kuantitatif',
            'nav' => 'Kpi'
        );

        // ambil divisi
        $divisi = $m_divisi->findAll();

        // ambil id_divisi dari GET (jika ada)
        $id_divisi = $this->request->getGet('divisi');

        $data = array(
            'getKpi'   => $model->getKpidivisi($id_divisi),
            'divisi'   => $divisi,
            'id_divisi'=> $id_divisi
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/kpi', $data);
        echo view('index/footer');
    } 

    public function skala()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Skala_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Skala Nilai KPI Kuantitatif',
            'nav' => 'Kpi/skala'
        );
        $id = $this->request->getVar('id');

        $data = array(
            'getSkala' => $model->getSkala($id),
            'idKpi' => $id
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/skala', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kpikuantitatif_model;
        $id_divisi = $this->request->getVar('divisi');
        $data = array(
            'nm_kpi' => $this->request->getPost('nama'),
            'bobot' => $this->request->getPost('bobot'),
            'id_divisi' => $id_divisi
        );

        $success = $model->saveKpi($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Kpi/?divisi='.$id_divisi);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Kpi/?divisi='.$id_divisi);
        }
        
    }
    public function update()
    {
        $model = new Kpikuantitatif_model;
        $id = $this->request->getPost('id');
        $id_divisi = $this->request->getVar('divisi');
        $data = array(
            'nm_kpi' => $this->request->getPost('nama'),
            'bobot' => $this->request->getPost('bobot')
        );

        //update data
        $success = $model->editKpi($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kpi/?divisi='.$id_divisi);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kpi/?divisi='.$id_divisi);
        }
    }
    public function hapus()
    {
        $model = new Kpikuantitatif_model;
        $id = $this->request->getPost('id');
        $id_divisi = $this->request->getVar('divisi');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusKpi($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Kpi/?divisi='.$id_divisi);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Kpi/?divisi='.$id_divisi);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Kpi/?divisi='.$id_divisi);
        }
    }
    public function skalaadd()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Skala_model;
        $id = $this->request->getPost('id_kpi');
        $data = array(
            'id_kpi' => $id,
            'range1' => $this->request->getPost('range1'),
            'range2' => $this->request->getPost('range2'),
            'nilai' => $this->request->getPost('nilai')
        );

        $success = $model->saveSkala($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Kpi/skala/?id='.$id);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Kpi/skala/?id='.$id);
        }
        
    }
    public function skalaupdate()
    {
        $model = new Skala_model;
        $id = $this->request->getPost('id');
        $id_kpi = $this->request->getPost('id_kpi');
        $data = array(
            'range1' => $this->request->getPost('range1'),
            'range2' => $this->request->getPost('range2'),
            'nilai' => $this->request->getPost('nilai')
        );

        //update data
        $success = $model->editSkala($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kpi/skala/?id='.$id_kpi);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kpi/skala/?id='.$id_kpi);
        }
    }
    public function skalahapus()
    {
        $model = new Skala_model;
        $id = $this->request->getPost('id');
        $id_kpi = $this->request->getPost('id_kpi');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusSkala($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Kpi/skala/?id='.$id_kpi);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Kpi/skala/?id='.$id_kpi);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Kpi/skala/?id='.$id_kpi);
        }
    } 
    public function kualitatif()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kpikualitatif_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'KPI Kualitatif',
            'nav' => 'Kpi/kualitatif'
        );

        $data = array(
            'getKpi' => $model->getKpi()
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/kpi_kualitatif', $data);
        echo view('index/footer');
    }
    public function addkualitatif()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kpikualitatif_model;
        $data = array(
            'nm_kpi' => $this->request->getPost('nama')
        );

        //validasi input
        if(!$this->validate([
            "nama" => 'required|is_unique[kpi_kualitatif.nm_kpi]'
        ])){
            session()->setFlashdata('error','Ditambahkan, Nama Indikator tidak boleh sama');
            return redirect()->to('/Kpi');
        }

        $success = $model->saveKpi($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Kpi/kualitatif');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Kpi/kualitatif');
        }
        
    }
    public function updatekualitatif()
    {
        $model = new Kpikualitatif_model;
        $id = $this->request->getPost('id');
        $data = array(
            'nm_kpi' => $this->request->getPost('nama')
        );

        //update data
        $success = $model->editKpi($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kpi/kualitatif');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kpi/kualitatif');
        }
    }
    public function hapuskualitatif()
    {
        $model = new Kpikualitatif_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusKpi($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Kpi/kualitatif');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Kpi/kualitatif');
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Kpi/kualitatif');
        }
    }

    public function kehadiran()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kpikehadiran_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'KPI Kehadiran',
            'nav' => 'Kpi/kehadiran'
        );

        $data = array(
            'getKpi' => $model->getKpi()
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/kpi_kehadiran', $data);
        echo view('index/footer');
    }
    public function addkehadiran()
    {
        if(session()->get('level')!=1) {
            return redirect()->to('Cpanel');
        }
        $model = new Kpikehadiran_model;
        $data = array(
            'nm_kpi' => $this->request->getPost('nama'),
            'nilai' => $this->request->getPost('nilai')
        );

        //validasi input
        if(!$this->validate([
            "nama" => 'required|is_unique[kpi_kehadiran.nm_kpi]'
        ])){
            session()->setFlashdata('error','Ditambahkan, Nama Indikator tidak boleh sama');
            return redirect()->to('/Kpi/kehadiran');
        }

        $success = $model->saveKpi($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Kpi/kehadiran');
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Kpi/kehadiran');
        }
        
    }
    public function updatekehadiran()
    {
        $model = new Kpikehadiran_model;
        $id = $this->request->getPost('id');
        $data = array(
            'nm_kpi' => $this->request->getPost('nama'),
            'nilai' => $this->request->getPost('nilai')
        );

        //update data
        $success = $model->editKpi($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Kpi/kehadiran');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Kpi/kehadiran');
        }
    }
    public function hapuskehadiran()
    {
        $model = new Kpikehadiran_model;
        $id = $this->request->getPost('id');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusKpi($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Kpi/kehadiran');
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Kpi/kehadiran');
            }
        } else {
 
            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Kpi/kehadiran');
        }
    }

    public function infokehadiran()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $m_jenis   = new Jenisketenagaan_model;
    $m_pegawai = new Pegawai_model;

    // =========================
    // Ambil filter
    // =========================
    $bln   = $this->request->getPost('bln') ?? date('m');
    $thn   = $this->request->getPost('tahun') ?? date('Y');
    $jenis = $this->request->getPost('jenis') ?? 'All';

    $datanav = array(
        'nama'  => session()->get('nama'),
        'title' => 'Info Kehadiran',
        'nav'   => 'Kpi/infokehadiran'
    );

    if ($jenis == "All") {
        $pegawai = $m_pegawai->getPegawaiall();
    } else {
        $pegawai = $m_pegawai->getPegawaipil($jenis);
    }

    $data = array(
        'getJenis'   => $m_jenis->getJenis(),
        'getPegawai' => $pegawai,
        'getBulan'   => $bln,
        'getTahun'   => $thn,
        'Jenis'      => $jenis
    );

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('report/kpikehadiran', $data);
    echo view('index/footer');
}

 
    public function infokuantitatif()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $m_jenis   = new Jenisketenagaan_model;
    $m_pegawai = new Pegawai_model;

    // =========================
    // Ambil filter
    // =========================
    $bln   = $this->request->getVar('bln') ?? date('m');
    $thn   = $this->request->getVar('tahun') ?? date('Y');
    $jenis = $this->request->getVar('jenis') ?? 'All';

    $datanav = array(
        'nama'  => session()->get('nama'),
        'title' => 'Info Kehadiran',
        'nav'   => 'Kpi/infokuantitatif'
    );

    if ($jenis == "All") {
        $pegawai = $m_pegawai->getPegawaiall();
    } else {
        $pegawai = $m_pegawai->getPegawaipil($jenis);
    }

    $data = array(
        'getJenis'   => $m_jenis->getJenis(),
        'getPegawai' => $pegawai,
        'getBulan'   => $bln,
        'getTahun'   => $thn,
        'Jenis'      => $jenis
    );

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('report/kpikuantitatif', $data);
    echo view('index/footer');
}
 
 
public function infokualitatif()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $model     = new Kpikualitatif_model();
    $m_pegawai = new Pegawai_model;

    $id_ptk = $this->request->getVar('id_ptk');

    // =========================
    // Ambil filter
    // =========================
    $bln = $this->request->getVar('bln') ?? date('m');
    $thn = $this->request->getVar('tahun') ?? date('Y');

    $datanav = array(
        'nama'  => session()->get('nama'),
        'title' => 'Info Kehadiran',
        'nav'   => 'Kpi/infokualitatif'
    );

    $data = array(
        'getPegawai' => $m_pegawai->getPegawaiall(),
        'getKpi'     => $model->getKpi(),
        'getBulan'   => $bln,
        'getTahun'   => $thn,
        'getPtk'     => $id_ptk
    );

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('report/kpikualitatif', $data);
    echo view('index/footer');
} 


public function addinfokualitatif()
{
    $model = new Hasilkualitatif_model;

    $bln    = $this->request->getPost('bln');
    $thn    = $this->request->getPost('tahun');   // 🔥 ambil dari form
    $nilai  = $this->request->getPost('nilai');
    $id_kpi = $this->request->getPost('id_kpi');
    $id_ptk = $this->request->getPost('id_ptk');

    $jml_data = count($id_kpi);

    for ($i = 0; $i < $jml_data; $i++) {

        $data = [[
            'id_kpi'   => $id_kpi[$i],
            'nilai'    => $nilai[$i],
            'tgl_entri'=> date('Y-m-d'),
            'thn'      => $thn,
            'bln'      => $bln,
            'id_ptk'   => $id_ptk
        ]];

        $db = \Config\Database::connect();
        $builder = $db->table('hasil_kpi_kualitatif');
        $builder->where('id_ptk', $id_ptk);
        $builder->where('bln', $bln);
        $builder->where('thn', $thn);
        $builder->where('id_kpi', $id_kpi[$i]);
        $all = $builder->countAllResults();

        if ($all > 0) {
            $model->editKpihasilall($data);
        } else {
            $model->saveKpihasilall($data);
        }
    }

    session()->setFlashdata('success','Data berhasil disimpan');

    // 🔥 bawa kembali filter lengkap
    return redirect()->to(
        base_url('Kpi/infokualitatif?bln='.$bln.'&tahun='.$thn.'&id_ptk='.$id_ptk)
    );
}


    public function nilaikualitatif()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $m_jenis   = new Jenisketenagaan_model;
    $m_pegawai = new Pegawai_model;

    // =========================
    // Ambil filter
    // =========================
    $bln   = $this->request->getPost('bln') ?? date('m');
    $thn   = $this->request->getPost('tahun') ?? date('Y');
    $jenis = $this->request->getPost('jenis') ?? 'All';

    $datanav = array(
        'nama'  => session()->get('nama'),
        'title' => 'Info Kualitatif',
        'nav'   => 'Kpi/datakualitatif'
    );

    if ($jenis == "All") {
        $pegawai = $m_pegawai->getPegawaiall();
    } else {
        $pegawai = $m_pegawai->getPegawaipil($jenis);
    }

    $data = array(
        'getJenis'   => $m_jenis->getJenis(),
        'getPegawai' => $pegawai,
        'getBulan'   => $bln,
        'getTahun'   => $thn,
        'Jenis'      => $jenis
    );

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('report/datakualitatif', $data);
    echo view('index/footer');
}


public function nilaiakhir()
{
    if (empty(session()->get('logged_in'))) {
        return redirect()->to('Cpanel');
    }

    $m_jenis   = new Jenisketenagaan_model;
    $m_pegawai = new Pegawai_model;

    // =========================
    // Ambil filter
    // =========================
    $bln   = $this->request->getPost('bln') ?? date('m');
    $thn   = $this->request->getPost('tahun') ?? date('Y');
    $jenis = $this->request->getPost('jenis') ?? 'All';

    $datanav = array(
        'nama'  => session()->get('nama'),
        'title' => 'Info Nilai Akhir',
        'nav'   => 'Kpi/nilaiakhir'
    );

    if ($jenis == "All") {
        $pegawai = $m_pegawai->getPegawaiall();
    } else {
        $pegawai = $m_pegawai->getPegawaipil($jenis);
    }

    $data = array(
        'getJenis'   => $m_jenis->getJenis(),
        'getPegawai' => $pegawai,
        'getBulan'   => $bln,
        'getTahun'   => $thn,
        'Jenis'      => $jenis
    );

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('report/nilaiakhir', $data);
    echo view('index/footer');
}

 
public function edit($id_ptk, $bln)
{
    if (session()->get('level') != 1) {
        return redirect()->to('Cpanel');
    }

    $jenis = $this->request->getGet('jenis');
    $tahun = $this->request->getGet('tahun');   // 🔥 ambil tahun

    $m_kpi = new Kpikuantitatif_model;

    $datanav = [
        'nama'  => session()->get('nama'),
        'title' => 'Info Nilai KPI',
        'nav'   => 'Kpi/infokuantitatif'
    ];
   
    $data = [
        'title'    => 'Edit KPI Kuantitatif Pegawai',
        'id_ptk'   => $id_ptk,
        'idBulan'  => $bln,
        'Tahun'    => $tahun, 
        'Jenis'    => $jenis,
        'getKpi'   => $m_kpi->getKpidivisiByPtk($id_ptk)
    ]; 

    echo view('index/sidebar');
    echo view('func');
    echo view('index/navbar', $datanav);
    echo view('admin/kpi_edit', $data);
    echo view('index/footer');
}

public function updatenilai()
{
    $model = new Hasilkuantitatif_model;

    $id_kpi = $this->request->getPost('id_kpi');
    $nilai  = $this->request->getPost('nilai');
    $bln    = $this->request->getPost('bln');
    $thn    = $this->request->getPost('tahun');  
    $id_ptk = $this->request->getPost('id_ptk');
    $jenis  = $this->request->getPost('jenis');

    $jml_data = count($id_kpi);

    for ($i = 0; $i < $jml_data; $i++) {
        if ($nilai[$i] !== "" && $nilai[$i] !== null) {

            $data = [
                'id_kpi'    => $id_kpi[$i],
                'isian'     => $nilai[$i],
                'bln'       => $bln,
                'thn'       => $thn,   
                'id_ptk'    => $id_ptk,
                'tgl_nilai' => date('Y-m-d')
            ];

            $model->editKpihasilall([$data]);
        }
    }

    session()->setFlashdata('success', 'Data KPI berhasil diperbarui');

    // 🔥 kembali ke edit di tahun yang sama
    return redirect()->to(
        base_url('Kpi/edit/'.$id_ptk.'/'.$bln.'?tahun='.$thn.'&jenis='.$jenis)
    );
}


}
