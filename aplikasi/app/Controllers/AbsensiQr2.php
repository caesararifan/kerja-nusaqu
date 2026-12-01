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
    private const QR_TTL = 30;

    public function layar()
    {
        if (!$this->bolehKelolaLayar()) {
            return $this->result(403, ['message' => 'Akses layar QR ditolak.']);
        }

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setBody(view('absensi_qr/layar'));
    }

    public function token()
    {
        if (!$this->bolehKelolaLayar()) {
            return $this->result(403, ['message' => 'Akses layar QR ditolak.']);
        }

        $cabang = (int) session()->get('id_cabang');
        $db = db_connect();

        return $this->transaction($db, function () use ($db, $cabang) {
            $db->query(
                'INSERT INTO absensi_qr_cabang (id_cabang) VALUES (?)
                 ON DUPLICATE KEY UPDATE id_cabang = id_cabang',
                [$cabang]
            );
            $row = $this->lockQr($db, $cabang);
            $now = time();

            if (empty($row['token']) || (int) $row['expires_at'] <= $now) {
                $row['token'] = bin2hex(random_bytes(32));
                $row['expires_at'] = $now + self::QR_TTL;
                $db->table('absensi_qr_cabang')->where('id_cabang', $cabang)->update([
                    'token' => $row['token'],
                    'expires_at' => $row['expires_at'],
                ]);
            }

            return ['token' => $row['token'], 'seconds' => (int) $row['expires_at'] - $now];
        });
    }

    public function catat()
    {
        $id = (int) session()->get('id_user');
        $cabang = (int) session()->get('id_cabang');
        if (!session()->get('logged_in') || $id < 1 || $cabang < 1) {
            return $this->result(401, ['message' => 'Silakan login kembali.']);
        }

        $token = $this->request->getPost('token');
        $intent = $this->request->getPost('intent');
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)
            || !in_array($intent, ['0', '1'], true)) {
            return $this->result(422, ['message' => 'Data pemindaian tidak valid.']);
        }

        $db = db_connect();

        return $this->transaction($db, function () use ($db, $id, $cabang, $token, $intent) {
            $ptk = $db->query(
                'SELECT nip, sts_lokasi FROM t_ptk WHERE id_ptk = ? FOR UPDATE',
                [$id]
            )->getRowArray();
            if (!$ptk || !in_array((string) $ptk['sts_lokasi'], ['0', '1'], true)) {
                throw new DomainException('Data pegawai atau pengaturan lokasi belum valid.');
            }

            $row = $this->lockQr($db, $cabang);
            if (!$row || (int) $row['expires_at'] <= time()
                || !hash_equals((string) $row['token'], $token)) {
                throw new DomainException('QR sudah dipakai atau kedaluwarsa. Pindai QR terbaru.');
            }

            [$lat, $lng] = $this->checkLocation($db, $cabang, (int) $ptk['sts_lokasi']);
            $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
            $status = $this->status($db, $id, $now);

            if ($status === 2) {
                throw new DomainException('Absen untuk jadwal ini sudah lengkap.');
            }
            if ($status !== (int) $intent) {
                throw new DomainException('Status absen berubah. Muat ulang dashboard.');
            }

            $model = new Absensi_model($db);
            $saved = $model->saveAbsensi([
                'NO_INDUK' => $ptk['nip'],
                'ID_PEGAWAI' => $id,
                'TANGGAL' => $now->format('Y-m-d'),
                'JAM' => $now->format('H:i:s'),
                'STATUS' => $status,
                'LAT' => $lat,
                'LON' => $lng,
                'longtitude' => $lat === null ? null : $lat . ',' . $lng,
            ]);

            if (!$saved || !$db->table('absensi_qr_cabang')->where('id_cabang', $cabang)
                ->update(['token' => null, 'expires_at' => 0])) {
                throw new RuntimeException('Penyimpanan absensi QR gagal.');
            }

            return ['message' => ($status === 0 ? 'Absen masuk' : 'Absen pulang')
                . ' berhasil pada ' . $now->format('H:i:s') . '.'];
        });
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

    private function bolehKelolaLayar(): bool
    {
        return session()->get('logged_in') && (int) session()->get('id_cabang') > 0
            && in_array((int) session()->get('level'), [1, 6], true);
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
