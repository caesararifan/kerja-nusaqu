<?php

namespace App\Controllers;
use App\Models\Absensi_model;
use App\Models\Pegawai_model;
use CodeIgniter\HTTP\RequestInterface;

use CodeIgniter\Controller;
date_default_timezone_set('Asia/Jakarta');
class Absenselfi extends Controller
{
    public function index()
{
    $session = session();
    $id_ptk = $session->get('id_user');
    $idCabang = $session->get('id_cabang');
    // Query data PTK
    $ptkModel = new Pegawai_model();
    $ptk = $ptkModel->where('id_ptk', $id_ptk)->first();
    if (!$ptk) {
        session()->setFlashdata('error', 'Data PTK tidak ditemukan');
        return redirect()->to('/home');
    }

    // Data dari request
    $fotoBase64 = $this->request->getPost('foto');   // base64 dari kamera
    $latlong    = $this->request->getPost('latlong');
    $status     = $this->request->getPost('stsabsen'); // 0 = masuk, 1 = pulang

    $fileName = null;

    if ($fotoBase64) {
        // hapus prefix base64
        $fotoBase64 = preg_replace('#^data:image/\w+;base64,#i', '', $fotoBase64);
        $fotoData = base64_decode($fotoBase64);
    
        // folder tujuan
        $uploadDir = FCPATH . 'image/selfi/';
    
        // buat folder jika belum ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
    
        // nama file unik
        $fileName = 'selfie_' . $id_ptk . '_' . date('Ymd_His') . '.png';
        $filePath = $uploadDir . $fileName;
    
        // simpan file persis dari canvas (tanpa resize)
        file_put_contents($filePath, $fotoData);
    }    
    

    // Pecah latlong
    $lat = $long = null;
    if ($latlong && strpos($latlong, ',') !== false) {
        [$lat, $long] = explode(',', $latlong);
    }

    // Ambil koordinat pusat
    $db = \Config\Database::connect();
    $query_jam = $db->query("SELECT radius FROM t_setting_aplikasi");
    $row_jam   = $query_jam->getRow();
    // Asumsikan $row_jam->radius dalam kilometer
    $radiusMeter = $row_jam->radius * 1000;

    $radius = $radiusMeter; // gunakan ini untuk perhitungan jarak

    // ================================
    // CEK STATUS LOKASI PEGAWAI
    // ================================
    $stsLokasi = (int) $ptk['sts_lokasi']; // 1 = ON, 0 = OFF


    // ================================
    // CEK RADIUS KANTOR (JIKA LOKASI ON)
    // ================================
    if ($stsLokasi === 1) {

        $cabangModel = new \App\Models\CabangModel();
        $cabang = $cabangModel->find($idCabang);

        if ($cabang) {
            $latCabang = (float)$cabang['lat'];
            $lngCabang = (float)$cabang['lng'];

            if ($lat && $long) {
                $jarak = $this->haversineDistance(
                    $lat,
                    $long,
                    $latCabang,
                    $lngCabang
                );

                if ($jarak > $radius) {
                    $session->setFlashdata(
                        'error',
                        'Absen gagal. Anda berada di luar area cabang (jarak: ' . round($jarak, 1) . ' m).'
                    );
                    return redirect()->back();
                }
            } else {
                $session->setFlashdata('error', 'Lokasi tidak terdeteksi.');
                return redirect()->back();
            }
        }

    }
    // === JIKA sts_lokasi = 0 → LEWATI SEMUA CEK LOKASI ===


    
    // Waktu sekarang
    $tanggal = date('Y-m-d');
    $jam     = date('H:i:s');

    // Simpan ke tabel absensi
    $absenModel = new Absensi_model(); 
    $absenModel->insert([
        'NO_INDUK'    => $ptk['nip'],
        'ID_PEGAWAI'  => $id_ptk,
        'TANGGAL'     => $tanggal,
        'JAM'         => $jam,
        'STATUS'      => $status,
        'FILENAME'    => $fileName, // simpan nama file
        'STATUS'      => $status,
        'foto'        => $fileName, // simpan nama file
        'LAT'         => $lat,
        'LON'         => $long,
        'longtitude'  => $latlong
    ]);

    // Respon sukses
    $pesan = $status == 0 ? 'Absensi masuk berhasil' : 'Absensi pulang berhasil';
    session()->setFlashdata('success', $pesan . ' pada ' . $jam);

    return redirect()->to('/home');
}

   
    /**
 * Hitung jarak antara 2 titik koordinat (dalam meter)
 */
private function distanceMeter($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371000; // meter
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) * sin($dLon / 2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = $earthRadius * $c;

    return $distance;
}

   
    public function report()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $m_absen = new Absensi_model;
        $id_dosen = session()->get('id_user');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Info Absen Mengajar',
            'nav' => 'Absenmengajar/report'
        );
        if(empty($this->request->getVar('bln'))){
            $bln = date('m');
            $data = array(
                'getAbsenmengajar' => $m_absen->getAbsenmengajardosen($bln,$id_dosen),
                'getBulan' => ""
            );
        }else{
            $bln = $this->request->getVar('bln');
            $data = array(
                'getAbsenmengajar' => $m_absen->getAbsenmengajardosen($bln,$id_dosen),
                'getBulan' => $bln
            );
        }

        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('report/absenmengajar', $data);
        echo view('index/footer');
    }
   
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }
}
