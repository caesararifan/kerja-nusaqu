<?php

namespace App\Controllers;
use App\Models\Pegawai_model;
use App\Models\Jenisketenagaan_model;
use App\Models\Divisi_model;
use App\Models\CabangModel;

use CodeIgniter\Controller;

class Pegawai extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        $m_divisi = new Divisi_model;
        $model_cabang = new CabangModel();
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Pegawai',
            'nav' => 'Pegawai'
        );

        $filterCabang = $this->request->getVar('cabang') ?? '';

        $filterStatus = $this->request->getVar('sts_ptk');
        if (empty($filterStatus)) {
            $filterStatus = 1; // Default ke aktif jika kosong
        }

        $db = \Config\Database::connect();
        $getKandidat = $db->table('t_ptk')->where('status_ptk', 0)->get()->getResultArray();

        $data = array(
            'getPegawai' => $model->getPegawaicabang($filterCabang, $filterStatus), 
            
            'getKandidat' => $getKandidat,
            'getJenis' => $m_jenis->getJenis(),
            'getDivisi' => $m_divisi->getDivisi(),
            'getCabang'   => $model_cabang->getActiveCabang(),
            'filterCabang'=> $filterCabang,
            'filterStatus'=> $filterStatus // Lempar ke view untuk logic button
        );

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/pegawai', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        
        $model = new Pegawai_model;

        

        $cabang = $this->request->getPost('cabang');

        $file = $this->request->getFile('file');
        $fileName = $file->getRandomName();
        $file->move('image/pegawai/', $fileName);
        $data = array(
            'nip' => $this->request->getPost('nip'),
            'nik' => $this->request->getPost('nik'),
            'nama_ptk' => $this->request->getPost('nama'),
            'nama_panggilan' => $this->request->getPost('nm_panggilan'),
            'id_divisi' => $this->request->getPost('divisi'),
            'id_jenis_ptk' => $this->request->getPost('jenis'),
            'no_hp' => $this->request->getPost('hp'),
            'no_emergency' => $this->request->getPost('no_emergency'),
            'ket_emergency' => $this->request->getPost('ket_emergency'),
            'status_ptk' => $this->request->getPost('sts'),
            'sts_lokasi' => $this->request->getPost('sts_lokasi'),
            'kd_jenis_kelamin' => $this->request->getPost('jk'),
            'alamat' => $this->request->getPost('alamat'),
            'alamat_domisili' => $this->request->getPost('alamat_domisili'),
            'password' => password_hash(($this->request->getPost('password')),PASSWORD_DEFAULT),
            'status_absensi' => 1,
            'tempat_lahir' => $this->request->getPost('tempat_lahir'),
            'tgl_lahir' => $this->request->getPost('tgl_lahir'),
            'tgl_join' => $this->request->getPost('tgl_join'),
            'batas_cuti' => $this->request->getPost('maks_cuti'),
            'no_bpjs_ketenagakerjaan' => $this->request->getPost('bpjs_ketenagakerjaan'),
            'no_bpjs_kesehatan' => $this->request->getPost('bpjs_kesehatan'),
            'gol_darah' => $this->request->getPost('gol_darah'),
            'photo' => $fileName,
            'id_cabang' => $cabang
        );

        $success = $model->savePegawai($data);
        if($success){
                session()->setFlashdata('success','Ditambahkan');
                return redirect()->to('/Pegawai/?cabang='.$cabang);
        }else{
                session()->setFlashdata('error','Ditambahkan');
                return redirect()->to('/Pegawai/?cabang='.$cabang);
        }
        
    }
    public function update()
    {
        $model = new Pegawai_model;
        $cabang = $this->request->getPost('cabang');
        $id = $this->request->getPost('id');
        if($this->request->getFile('file')->isValid()){
            $file = $this->request->getFile('file');
            $fileName = $file->getRandomName();
            $file->move('image/pegawai/', $fileName);
            $data = array(
                'nip' => $this->request->getPost('nip'),
                'nik' => $this->request->getPost('nik'),
                'nama_ptk' => $this->request->getPost('nama'),
                'nama_panggilan' => $this->request->getPost('nm_panggilan'),
                'id_divisi' => $this->request->getPost('divisi'),
                'id_jenis_ptk' => $this->request->getPost('jenis'),
                'no_hp' => $this->request->getPost('hp'),
                'no_emergency' => $this->request->getPost('no_emergency'),
                'ket_emergency' => $this->request->getPost('ket_emergency'),
                'status_ptk' => $this->request->getPost('sts'),
                'sts_lokasi' => $this->request->getPost('sts_lokasi'),
                'kd_jenis_kelamin' => $this->request->getPost('jk'),
                'alamat' => $this->request->getPost('alamat'),
                'alamat_domisili' => $this->request->getPost('alamat_domisili'),
                'status_absensi' => 1,
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'tgl_join' => $this->request->getPost('tgl_join'),
                'batas_cuti' => $this->request->getPost('maks_cuti'),
                'no_bpjs_ketenagakerjaan' => $this->request->getPost('bpjs_ketenagakerjaan'),
                'no_bpjs_kesehatan' => $this->request->getPost('bpjs_kesehatan'),
                'gol_darah' => $this->request->getPost('gol_darah'),
                'photo' => $fileName
            );
            
        }else{
            $data = array(
                'nip' => $this->request->getPost('nip'),
                'nik' => $this->request->getPost('nik'),
                'nama_ptk' => $this->request->getPost('nama'),
                'nama_panggilan' => $this->request->getPost('nm_panggilan'),
                'id_divisi' => $this->request->getPost('divisi'),
                'id_jenis_ptk' => $this->request->getPost('jenis'),
                'no_hp' => $this->request->getPost('hp'),
                'no_emergency' => $this->request->getPost('no_emergency'),
                'ket_emergency' => $this->request->getPost('ket_emergency'),
                'status_ptk' => $this->request->getPost('sts'),
                'sts_lokasi' => $this->request->getPost('sts_lokasi'),
                'kd_jenis_kelamin' => $this->request->getPost('jk'),
                'alamat' => $this->request->getPost('alamat'),
                'alamat_domisili' => $this->request->getPost('alamat_domisili'),
                'status_absensi' => 1,
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'tgl_join' => $this->request->getPost('tgl_join'),
                'batas_cuti' => $this->request->getPost('maks_cuti'),
                'no_bpjs_ketenagakerjaan' => $this->request->getPost('bpjs_ketenagakerjaan'),
                'no_bpjs_kesehatan' => $this->request->getPost('bpjs_kesehatan'),
                'gol_darah' => $this->request->getPost('gol_darah')
            );
        }
        
       
        //update data
        $success = $model->editPegawai($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Pegawai/?cabang='.$cabang);
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Pegawai/?cabang='.$cabang);
        }
    }
    public function updatepassword()
    {
        $model = new Pegawai_model;
        $id = $this->request->getPost('id');
        $pass1=$this->request->getPost('password1');
        $pass2=$this->request->getPost('password2');
        $cabang = $this->request->getPost('cabang');
        if($pass1==$pass2)
        {
            $data = array(
                'password' => password_hash($pass1,PASSWORD_DEFAULT)
            );

            //update data
            $success = $model->editPegawai($data, $id);
            if($success){
                session()->setFlashdata('success','Diupdate');
                return redirect()->to('/Pegawai/?cabang='.$cabang);
            }else{
                session()->setFlashdata('error','Diupdate');
                return redirect()->to('/Pegawai/?cabang='.$cabang);
            }
        }else
        {
            session()->setFlashdata('error','Diupadete, terdeteksi password tidak sama');
            return redirect()->to('/Pegawai/?cabang='.$cabang);
        }
    }
    public function hapus()
    {
        $model = new Pegawai_model;
        $id = $this->request->getPost('id');
        $cabang = $this->request->getPost('cabang');
        if (isset($id)) {
            //hapus data
            $success = $model->hapusPegawai($id);
            if($success){
                session()->setFlashdata('success','Dihapus');
                return redirect()->to('/Pegawai/?cabang='.$cabang);
            }else{
                session()->setFlashdata('error','Dihapus');
                return redirect()->to('/Pegawai/?cabang='.$cabang);
            }
        } else {

            session()->setFlashdata('error','Dihapus, id data tidak di temukan');
            return redirect()->to('/Pegawai/?cabang='.$cabang);
        }
    }


    public function gantiCabang()
    {
        $model = new Pegawai_model; // Memanggil model tanpa tanda () agar konsisten
        
        // Tangkap kedua nilai via POST
        $id_ptk = $this->request->getPost('id_ptk');
        $id_cabang = $this->request->getPost('id_cabang');

        if($id_ptk && $id_cabang){
            // Gunakan fungsi editPegawai yang sudah ada di modelmu
            $data = ['id_cabang' => $id_cabang];
            $success = $model->editPegawai($data, $id_ptk);
            
            if($success){
                session()->setFlashdata('success', 'Cabang pegawai berhasil diubah.');
            } else {
                session()->setFlashdata('error', 'Gagal merubah cabang pegawai.');
            }
        } else {
            session()->setFlashdata('error', 'Pilih cabang terlebih dahulu atau data tidak lengkap.');
        }

        return redirect()->back();
    }
    
    // =======================================================
    // [ FITUR BARU: APPROVAL GATE ]
    // =======================================================

    // 1. Fungsi Tolak Kandidat
    public function tolak_kandidat($id)
    {
        $model = new Pegawai_model;
        $success = $model->hapusPegawai($id); // Memanfaatkan fungsi model milikmu

        if($success){
            session()->setFlashdata('success', 'Data kandidat berhasil ditolak dan dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data kandidat.');
        }
        return redirect()->back(); // Kembali ke halaman sebelumnya
    }

    // 2. Fungsi Approve Kandidat
    public function approve_kandidat()
    {
        $model = new Pegawai_model;
        
        $id_ptk = $this->request->getPost('id_ptk');
        // $nik = $this->request->getPost('nik');
        
        $defaultPassword = password_hash('12345', PASSWORD_DEFAULT);

        // Kumpulkan data yang diisi HR untuk melengkapi profil
        $data = [
            'nip' => $this->request->getPost('nip'),
            'id_divisi' => $this->request->getPost('divisi'),
            'id_jenis_ptk' => $this->request->getPost('jenis'),
            'tgl_join' => $this->request->getPost('tgl_join'),
            'batas_cuti' => $this->request->getPost('maks_cuti'),
            'sts_lokasi' => $this->request->getPost('sts_lokasi'),
            'id_cabang' => $this->request->getPost('id_cabang'), // HR menetapkan cabang
            
            'status_ptk' => 1,
            'password' => $defaultPassword
        ];

        $success = $model->editPegawai($data, $id_ptk);
        
        if($success){
            session()->setFlashdata('success', 'Kandidat Berhasil Di-Approve dan resmi menjadi Pegawai Aktif!');
        } else {
            session()->setFlashdata('error', 'Gagal meng-approve kandidat.');
        }
        
        return redirect()->back();
    }
    
    // Fungsi untuk mengeluarkan pegawai (Resign)
    public function resign()
    {
        $model = new Pegawai_model;
        $id = $this->request->getPost('id');
        $cabang = $this->request->getPost('cabang');

        if (isset($id)) {
            // Ubah status_ptk menjadi 2 (Resign)
            $data = ['status_ptk' => 2]; 
            $success = $model->editPegawai($data, $id);
            
            if($success){
                session()->setFlashdata('success','Pegawai berhasil dikeluarkan (Resign)');
            }else{
                session()->setFlashdata('error','Gagal mengeluarkan pegawai');
            }
            return redirect()->to('/Pegawai/?cabang='.$cabang.'&sts_ptk=1');
        } else {
            session()->setFlashdata('error','ID Pegawai tidak ditemukan');
            return redirect()->to('/Pegawai/?cabang='.$cabang.'&sts_ptk=1');
        }
    }
    
    // Fungsi untuk mengaktifkan kembali pegawai (Kembali Aktif)
    public function reactivate()
    {
        $model = new Pegawai_model;
        $id = $this->request->getPost('id');
        $cabang = $this->request->getPost('cabang');

        if (isset($id)) {
            $data = ['status_ptk' => 1]; 
            $success = $model->editPegawai($data, $id);
            
            if($success){
                session()->setFlashdata('success','Pegawai berhasil diaktifkan kembali!');
            }else{
                session()->setFlashdata('error','Gagal mengaktifkan kembali pegawai.');
            }
            return redirect()->to('/Pegawai/?cabang='.$cabang.'&sts_ptk=2');
        } else {
            session()->setFlashdata('error','ID Pegawai tidak ditemukan.');
            return redirect()->to('/Pegawai/?cabang='.$cabang.'&sts_ptk=2');
        }
    }
}
