<?php

namespace App\Controllers;

class Kandidat extends BaseController
{
    public function isi_data()
    {
        $token = $this->request->getGet('token');
        $cabang = $this->request->getGet('cabang');

        if (empty($token)) {
            return "<h1>Akses Ditolak.</h1><p>Link tidak valid.</p>";
        }

        // --- DECODE TOKEN & CEK EXPIRED (3 HARI) ---
        // Token formatnya: base64(randomstring_timestamp)
        $decodedToken = base64_decode($token);
        $parts = explode('_', $decodedToken);
        
        if(count($parts) == 2) {
            $generateTime = (int)$parts[1]; // Ambil timestamp
            $currentTime = time();
            $threeDaysInSeconds = 3 * 24 * 60 * 60; // 3 Hari
            
            // Jika waktu sekarang - waktu generate > 3 hari
            if(($currentTime - $generateTime) > $threeDaysInSeconds) {
                return "<h1>Link Kadaluarsa!</h1><p>Link ini sudah melewati batas.</p>";
            }
        } else {
             return "<h1>Akses Ditolak.</h1><p>Format token tidak dikenali.</p>";
        }
        // --------------------------------------------

        $data = [
            'title'  => 'Form Registrasi Data Karyawan',
            'token'  => $token,
            'cabang' => $cabang
        ];

        return view('master/formdatadiri', $data);
    }

    public function save_data()
    {
        $db = \Config\Database::connect();
        
        $nik = $this->request->getPost('nik');
        
        // --- VALIDASI ANTI-SPAM (CEK NIK) ---
        $cek_nik = $db->table('t_ptk')->where('nik', $nik)->countAllResults();
        if($cek_nik > 0) {
            // Berarti NIK sudah ada di database (entah masih pending atau sudah aktif)
            // Redirect kembali ke form dengan pesan error
            return redirect()->back()->withInput()->with('error', 'Pendaftaran Gagal: NIK ini sudah terdaftar di sistem. Silakan hubungi HRD.');
        }
        // ------------------------------------

        $nama = $this->request->getPost('nama');
        $nm_panggilan = $this->request->getPost('nm_panggilan');
        $jk = $this->request->getPost('jk');
        $alamat = $this->request->getPost('alamat');
        $alamat_domisili = $this->request->getPost('alamat_domisili');
        $tempat_lahir = $this->request->getPost('tempat_lahir');
        $tgl_lahir = $this->request->getPost('tgl_lahir');
        $hp = $this->request->getPost('hp');
        $gol_darah = $this->request->getPost('gol_darah');
        $bpjs_ketenagakerjaan = $this->request->getPost('bpjs_ketenagakerjaan');
        $bpjs_kesehatan = $this->request->getPost('bpjs_kesehatan');
        $id_cabang = $this->request->getPost('id_cabang'); 

        $fileFoto = $this->request->getFile('file');
        $namaFoto = 'noimage.png';

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = 'KANDIDAT_' . $nik . '_' . $fileFoto->getRandomName();
            $fileFoto->move('image/pegawai', $namaFoto); 
        }

        $dataInsert = [
            'nik' => $nik,
            'nama_ptk' => $nama, 
            'nama_panggilan' => $nm_panggilan,
            'kd_jenis_kelamin' => $jk,
            'alamat' => $alamat,
            'alamat_domisili' => $alamat_domisili,
            'tempat_lahir' => $tempat_lahir,
            'tgl_lahir' => $tgl_lahir,
            'no_hp' => $hp,
            'gol_darah' => $gol_darah,
            'no_bpjs_ketenagakerjaan' => $bpjs_ketenagakerjaan,
            'no_bpjs_kesehatan' => $bpjs_kesehatan,
            'photo' => $namaFoto,
            'id_cabang' => empty($id_cabang) ? null : $id_cabang, 
            
            // Kolom Status PENDING
            'status_ptk' => 0, 
            'nip' => null, 
            'id_divisi' => null, 
            'id_jenis_ptk' => null, 
            'tgl_join' => null, 
            'batas_cuti' => 0, 
            'sts_lokasi' => 1, 
            'password' => null 
        ];

        $db->table('t_ptk')->insert($dataInsert); 

        return redirect()->to(base_url('Kandidat/sukses'));
    }

    public function sukses()
    {
        return "<h1>Data Berhasil Dikirim!</h1><p>Terima kasih, data Anda sedang divalidasi oleh tim HR.</p>";
    }
}