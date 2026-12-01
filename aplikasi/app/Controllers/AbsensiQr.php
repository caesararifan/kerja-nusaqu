<?php

namespace App\Controllers;

use App\Models\Absensi_model;
use App\Models\CabangModel;
use CodeIgniter\Controller;
use DateTimeImmutable;
use DateTimeZone;
use DomainException;
use RuntimeException;
use Throwable;

class AbsensiQr extends Controller
{
    private const QR_TTL = 5;

    public function layar()
{
    if ($denied = $this->cekAksesLayar()) {
        return $denied;
    }

    $superAdmin = $this->isSuperAdmin();
    $pilihan = $superAdmin ? $this->request->getGet('cabang') : null;
    $cabang = $this->cabangLayar($pilihan);

    // Permintaan ringan dari layar kantor untuk memperbarui daftar absensi.
    if ($this->request->getGet('bagian') === 'aktivitas') {
        if (!$cabang) {
            return $this->result(422, [
                'message' => 'Cabang belum dipilih atau tidak ditemukan.',
            ]);
        }

        try {
            return $this->response
                ->setHeader('Cache-Control', 'no-store')
                ->setJSON([
                    'aktivitas' => $this->aktivitasCabangHariIni($cabang),
                ]);
        } catch (\Throwable $e) {
            log_message('error', 'Aktivitas layar QR: {pesan}', [
                'pesan' => $e->getMessage(),
            ]);

            return $this->response
                ->setStatusCode(503)
                ->setHeader('Cache-Control', 'no-store')
                ->setJSON([
                    'message' => 'Aktivitas cabang belum dapat dimuat.',
                ]);
        }
    }

    $pesanCabang = $pilihan === null
        ? 'Masukkan ID cabang untuk membuka layar absensi.'
        : 'ID cabang tidak valid atau tidak ditemukan.';

    return $this->response
        ->setHeader('Cache-Control', 'no-store')
        ->setBody(view('absensi_qr/layar', [
            'superAdmin' => $superAdmin,
            'cabang'     => $cabang,
            'pesanCabang' => $pesanCabang,
        ]));
}

private function aktivitasCabangHariIni(int $idCabang): array
{
    $db = db_connect();

    /*
     * Asumsi struktur: cabang penempatan pegawai ada di t_ptk.id_cabang.
     * Jika nama kolom di database berbeda, ubah nilai di bawah ini.
     */
    $kolomCabangPegawai = 'id_cabang';

    $hariIni = (new \DateTimeImmutable(
        'now',
        new \DateTimeZone('Asia/Jakarta')
    ))->format('Y-m-d');

    $rows = $db->table('tweb_pegawai_hadir h')
        ->select('p.nama_ptk, h.JAM, h.STATUS')
        ->join('t_ptk p', 'p.id_ptk = h.ID_PEGAWAI')
        ->where('p.' . $kolomCabangPegawai, $idCabang)
        ->where('h.TANGGAL', $hariIni)
        ->whereIn('h.STATUS', [0, 1])
        ->orderBy('h.JAM', 'DESC')
        ->orderBy('h.ID_PEGAWAI', 'ASC')
        ->orderBy('h.STATUS', 'DESC')
        ->limit(5)
        ->get()
        ->getResultArray();

    $aktivitas = [];

    foreach ($rows as $row) {
        // Monitor kantor cukup menampilkan nama depan pegawai.
        $nama = trim((string) $row['nama_ptk']);
        $bagianNama = preg_split('/\s+/u', $nama, 2);

        $aktivitas[] = [
            'nama'   => $nama !== '' ? $bagianNama[0] : 'Pegawai',
            'jam'    => substr((string) $row['JAM'], 0, 5),
            'status' => (int) $row['STATUS'] === 0 ? 'Masuk' : 'Pulang',
        ];
    }

    return $aktivitas;
}

    // public function token()
    // {
    //     if ($denied = $this->cekAksesLayar()) {
    //         return $denied;
    //     }
    //     $cabang = $this->cabangLayar($this->request->getPost('cabang'));
    //     if (!$cabang) {
    //         return $this->result(422, ['message' => 'Pilih ID cabang yang terdaftar.']);
    //     }

    //     $db = db_connect();

    //     return $this->transaction($db, function () use ($db, $cabang) {
    //         $db->query(
    //             'INSERT INTO absensi_qr_cabang (id_cabang) VALUES (?)
    //              ON DUPLICATE KEY UPDATE id_cabang = id_cabang',
    //             [$cabang]
    //         );
    //         $row = $this->lockQr($db, $cabang);
    //         $now = time();

    //         if (empty($row['token']) || (int) $row['expires_at'] <= $now) {
    //             $row['token'] = bin2hex(random_bytes(32));
    //             $row['expires_at'] = $now + self::QR_TTL;
    //             $db->table('absensi_qr_cabang')->where('id_cabang', $cabang)->update([
    //                 'token' => $row['token'],
    //                 'expires_at' => $row['expires_at'],
    //             ]);
    //         }

    //         return ['token' => $row['token'], 'seconds' => (int) $row['expires_at'] - $now];
    //     });
    // }
    
    /**
 * Layar TV publik untuk cabang Pusat.
 * ID cabang diambil dari konfigurasi pilot di server.
 */
public function tv()
{
    $idCabang = (int) env('absensi.qrPilotCabang', 0);

    if ($idCabang < 1 || !(new \App\Models\CabangModel())->find($idCabang)) {
        return $this->response
            ->setStatusCode(503)
            ->setHeader('Cache-Control', 'no-store')
            ->setBody('Cabang Pusat untuk layar TV belum dikonfigurasi.');
    }

    // Daftar aktivitas menggunakan URL TV yang sama.
    if ($this->request->getGet('bagian') === 'aktivitas') {
        try {
            $rows = $this->aktivitasCabangHariIni($idCabang);
            $aktivitas = [];

            foreach (array_slice($rows, 0, 5) as $row) {
                $nama = trim((string) ($row['nama'] ?? ''));
                $bagianNama = preg_split('/\s+/u', $nama, 2);

                $aktivitas[] = [
                    'nama'   => $nama !== '' ? $bagianNama[0] : 'Pegawai',
                    'status' => (string) ($row['status'] ?? ''),
                    'jam'    => substr((string) ($row['jam'] ?? ''), 0, 5),
                ];
            }

            return $this->response
                ->setHeader('Cache-Control', 'no-store')
                ->setJSON(['aktivitas' => $aktivitas]);

        } catch (\Throwable $e) {
            log_message('error', 'Aktivitas TV absensi: {pesan}', [
                'pesan' => $e->getMessage(),
            ]);

            return $this->response
                ->setStatusCode(503)
                ->setHeader('Cache-Control', 'no-store')
                ->setJSON(['message' => 'Aktivitas cabang belum dapat dimuat.']);
        }
    }

    return $this->response
        ->setHeader('Cache-Control', 'no-store')
        ->setBody(view('absensi_qr/tv_ipad', [
            'idCabang' => $idCabang,
        ]));
}

/**
 * Token untuk layar TV publik.
 * Cabang selalu mengikuti konfigurasi Pusat.
 */
public function tokenTv()
{
    $idCabang = (int) env('absensi.qrPilotCabang', 0);

    if ($idCabang < 1 || !(new CabangModel())->find($idCabang)) {
        return $this->result(503, [
            'message' => 'Layar QR Pusat belum dikonfigurasi.',
        ]);
    }

    return $this->terbitkanTokenCabang($idCabang);
}

/**
 * Token untuk layar admin yang sudah ada.
 */
public function token()
{
    if ($denied = $this->cekAksesLayar()) {
        return $denied;
    }

    $idCabang = $this->cabangLayar($this->request->getPost('cabang'));

    if (!$idCabang) {
        return $this->result(422, [
            'message' => 'Pilih ID cabang yang terdaftar.',
        ]);
    }

    return $this->terbitkanTokenCabang($idCabang);
}

/**
 * Layar TV dan layar admin membaca QR aktif yang sama per cabang.
 * Refresh salah satu layar tidak membatalkan QR di layar lainnya.
 */
private function terbitkanTokenCabang(int $idCabang)
{
    $db = db_connect();

    return $this->transaction($db, function () use ($db, $idCabang) {
        $db->query(
            'INSERT INTO absensi_qr_cabang (id_cabang)
             VALUES (?)
             ON DUPLICATE KEY UPDATE id_cabang = id_cabang',
            [$idCabang]
        );

        $row = $this->lockQr($db, $idCabang);
        $sekarang = time();

        if (!$row) {
            throw new \RuntimeException('Data QR cabang gagal dibaca.');
        }

        $token = (string) ($row['token'] ?? '');
        $kedaluwarsa = (int) $row['expires_at'];

        if ($token === '' || $kedaluwarsa <= $sekarang) {
            $token = bin2hex(random_bytes(32));
            $kedaluwarsa = $sekarang + self::QR_TTL;

            $tersimpan = $db->table('absensi_qr_cabang')
                ->where('id_cabang', $idCabang)
                ->update([
                    'token'      => $token,
                    'expires_at' => $kedaluwarsa,
                ]);

            if (!$tersimpan) {
                throw new \RuntimeException('Gagal menyimpan QR cabang.');
            }
        }

        return [
            'token'   => $token,
            'seconds' => $kedaluwarsa - $sekarang,
        ];
    });
}

    public function catat()
{
    $session = session();

    $idPegawai = (int) $session->get('id_user');
    $idCabang  = (int) $session->get('id_cabang');

    // 1. Pastikan pegawai login dan memiliki cabang.
    if (!$session->get('logged_in') || $idPegawai < 1 || $idCabang < 1) {
        return $this->result(401, [
            'message' => 'Sesi login tidak valid. Silakan login kembali.',
        ]);
    }

    // 2. Selama pilot, QR hanya tersedia untuk cabang Pusat.
    $idCabangPilot = (int) env('absensi.qrPilotCabang', 0);

    if ($idCabangPilot <= 0 || $idCabang !== $idCabangPilot) {
        return $this->result(403, [
            'message' => 'Scan QR sedang diuji di kantor Pusat. Silakan gunakan Foto Wajah.',
        ]);
    }

    // 3. Periksa data yang dikirim scanner.
    $token  = $this->request->getPost('token');
    $intent = $this->request->getPost('intent');

    if (
        !is_string($token)
        || !preg_match('/\A[a-f0-9]{64}\z/', $token)
        || !in_array($intent, ['0', '1'], true)
    ) {
        return $this->result(422, [
            'message' => 'Data pemindaian tidak valid.',
        ]);
    }

    $db = db_connect();

    return $this->transaction(
        $db,
        function () use ($db, $idPegawai, $idCabang, $token, $intent) {
            // 4. Proses satu permintaan QR per pegawai pada satu waktu.
            $pegawai = $db->query(
                'SELECT nip, sts_lokasi
                 FROM t_ptk
                 WHERE id_ptk = ?
                 FOR UPDATE',
                [$idPegawai]
            )->getRowArray();

            if (
                !$pegawai
                || !in_array((string) $pegawai['sts_lokasi'], ['0', '1'], true)
            ) {
                throw new \DomainException(
                    'Data pegawai atau pengaturan lokasi belum valid.'
                );
            }

            // 5. Periksa QR milik cabang pegawai.
            $qr = $this->lockQr($db, $idCabang);

            if (
                !$qr
                || (int) $qr['expires_at'] <= time()
                || !hash_equals((string) $qr['token'], $token)
            ) {
                // Pesan ini juga dikenali scanner untuk menunggu QR berikutnya.
                throw new \DomainException(
                    'QR sudah dipakai atau kedaluwarsa. Pindai QR terbaru.'
                );
            }

            // 6. Validasi GPS sesuai pengaturan pegawai.
            [$lat, $lng] = $this->checkLocation(
                $db,
                $idCabang,
                (int) $pegawai['sts_lokasi']
            );

            $sekarang = new \DateTimeImmutable(
                'now',
                new \DateTimeZone('Asia/Jakarta')
            );

            // 7. Status masuk/pulang ditentukan kembali oleh server.
            $status = $this->status($db, $idPegawai, $sekarang);

            if ($status === 2) {
                throw new \DomainException(
                    'Absen untuk jadwal ini sudah lengkap.'
                );
            }

            if ($status !== (int) $intent) {
                throw new \DomainException(
                    'Status absen berubah. Muat ulang dashboard.'
                );
            }

            // 8. Simpan melalui model absensi yang sudah digunakan aplikasi.
            $model = new \App\Models\Absensi_model($db);

            $tersimpan = $model->saveAbsensi([
                'NO_INDUK'   => $pegawai['nip'],
                'ID_PEGAWAI' => $idPegawai,
                'TANGGAL'    => $sekarang->format('Y-m-d'),
                'JAM'        => $sekarang->format('H:i:s'),
                'STATUS'     => $status,
                'LAT'        => $lat,
                'LON'        => $lng,
                'longtitude' => $lat === null
                    ? null
                    : $lat . ',' . $lng,
            ]);

            if (!$tersimpan) {
                throw new \RuntimeException('Penyimpanan absensi QR gagal.');
            }

            // 9. Habiskan QR dalam transaksi yang sama dengan pencatatan.
            $qrTerpakai = $db->table('absensi_qr_cabang')
                ->where('id_cabang', $idCabang)
                ->where('token', $token)
                ->update([
                    'token'      => null,
                    'expires_at' => 0,
                ]);

            if (!$qrTerpakai || $db->affectedRows() !== 1) {
                throw new \RuntimeException('QR gagal ditandai sudah dipakai.');
            }

            $jenisAbsen = $status === 0 ? 'Absen masuk' : 'Absen pulang';

            return [
                'message' => $jenisAbsen
                    . ' berhasil pada '
                    . $sekarang->format('H:i:s')
                    . '.',
            ];
        }
    );
}
    private function status($db, int $id, DateTimeImmutable $now): int
    {
        if (!function_exists('jammasuk')) {
            view('func');
        }
        foreach (['jammasuk', 'jampulang', 'jenisshiftptk', 'stsshiftkhusus'] as $fungsi) {
            if (!function_exists($fungsi)) {
                throw new RuntimeException('Fungsi absensi belum dimuat: ' . $fungsi);
            }
        }

        $today = $now->format('Y-m-d');
        $jenis = (int) jenisshiftptk($id, $today);
        $shift = null;
        if ($jenis === 1) {
            $shift = $db->table('t_anggota_shift')->select('id_shift')->where('id_ptk', $id)
                ->get()->getRowArray();
        }
        if ($jenis === 2) {
            $shift = $db->table('jadwal_absen')->select('id_shift')->where('id_ptk', $id)
                ->where('tgl_jadwal', $today)->get()->getRowArray();
        }
        if (in_array($jenis, [1, 2], true) && empty($shift['id_shift'])) {
            throw new DomainException('Jadwal shift hari ini belum tersedia.');
        }

        $masuk = jammasuk($id, $today);
        $pulang = jampulang($id, $today);
        $lintasHari = $shift && (int) stsshiftkhusus($shift['id_shift']) === 1;

        if ($lintasHari && !$masuk) {
            $masuk = jammasuk($id, $now->modify('-1 day')->format('Y-m-d'));
        } elseif ($lintasHari && $masuk) {
            // Pulang yang lebih awal pada hari yang sama dapat berasal dari shift sebelumnya.
            $pulang = $db->table('tweb_pegawai_hadir')->where('ID_PEGAWAI', $id)
                ->where('TANGGAL', $today)->where('STATUS', 1)->where('JAM >=', $masuk)
                ->countAllResults() > 0;
        }

        if (!$masuk) {
            return 0;
        }

        return $pulang ? 2 : 1;
    }

    private function checkLocation($db, int $cabang, int $required): array
    {
        $lat = filter_var($this->request->getPost('lat'), FILTER_VALIDATE_FLOAT);
        $lng = filter_var($this->request->getPost('lng'), FILTER_VALIDATE_FLOAT);

        if ($lat === false || $lng === false || abs($lat) > 90 || abs($lng) > 180) {
            if ($required === 0) {
                return [null, null];
            }
            throw new DomainException('Aktifkan izin lokasi dan coba lagi.');
        }

        if ($required === 0) {
            return [$lat, $lng];
        }

        $kantor = (new CabangModel($db))->find($cabang);
        $setting = $db->table('t_setting_aplikasi')->select('radius')->get(1)->getRowArray();
        $latKantor = filter_var($kantor['lat'] ?? '', FILTER_VALIDATE_FLOAT);
        $lngKantor = filter_var($kantor['lng'] ?? '', FILTER_VALIDATE_FLOAT);
        $radius = filter_var($setting['radius'] ?? '', FILTER_VALIDATE_FLOAT);
        if ($latKantor === false || $lngKantor === false || abs($latKantor) > 90
            || abs($lngKantor) > 180 || $radius === false || $radius <= 0) {
            throw new DomainException('Koordinat cabang atau radius belum dikonfigurasi.');
        }

        $a = sin(deg2rad($latKantor - $lat) / 2) ** 2
            + cos(deg2rad($lat)) * cos(deg2rad($latKantor))
            * sin(deg2rad($lngKantor - $lng) / 2) ** 2;
        $jarak = 6371000 * 2 * asin(sqrt(max(0, min(1, $a))));
        if ($jarak > $radius * 1000) {
            throw new DomainException('Anda berada di luar radius kantor.');
        }

        return [$lat, $lng];
    }

    private function lockQr($db, int $cabang): ?array
    {
        return $db->query(
            'SELECT token, expires_at FROM absensi_qr_cabang WHERE id_cabang = ? FOR UPDATE',
            [$cabang]
        )->getRowArray();
    }

    private function cekAksesLayar()
    {
        if (!session()->get('logged_in')) {
            return $this->result(401, ['message' => 'Sesi login belum terbaca. Silakan login kembali.']);
        }
        if (!in_array((int) session()->get('level'), [1, 6], true)) {
            return $this->result(403, ['message' => 'Level akun ini tidak memiliki akses layar QR.']);
        }
        if (!$this->isSuperAdmin() && (int) session()->get('id_cabang') < 1) {
            return $this->result(403, ['message' => 'Cabang Admin Absensi belum tersedia di sesi login.']);
        }

        return null;
    }

    private function isSuperAdmin(): bool
    {
        return (int) session()->get('level') === 1;
    }

    private function cabangLayar($pilihan): ?int
    {
        $id = $this->isSuperAdmin() && $pilihan !== null ? $pilihan : session()->get('id_cabang');
        $cabang = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $cabang !== false && (new CabangModel())->find($cabang) ? $cabang : null;
    }

    private function transaction($db, callable $work)
    {
        try {
            if (!$db->transBegin()) {
                throw new RuntimeException('Transaksi absensi tidak dapat dimulai.');
            }
            $response = $work();
            if (!$db->transStatus() || !$db->transCommit()) {
                throw new RuntimeException('Transaksi absensi gagal.');
            }
            return $this->result(200, $response);
        } catch (DomainException $error) {
            $db->transRollback();
            return $this->result(422, ['message' => $error->getMessage()]);
        } catch (Throwable $error) {
            $db->transRollback();
            log_message('error', 'Absensi QR: {message}', ['message' => $error->getMessage()]);
            return $this->result(500, ['message' => 'Absensi belum dapat diproses. Silakan coba lagi.']);
        }
    }

    private function result(int $status, array $data)
    {
        return $this->response->setHeader('Cache-Control', 'no-store')
            ->setStatusCode($status)->setJSON($data + ['csrf' => csrf_hash()]);
    }
}
