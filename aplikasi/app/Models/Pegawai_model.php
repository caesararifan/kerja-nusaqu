<?php

namespace App\Models;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Model;

class Pegawai_model extends Model
{
    protected $table = 't_ptk';
    protected $primaryKey = 'id_ptk';

    protected $allowedFields = [
        'nip',
        'nik',
        'nuptk',
        'nama_ptk',
        'nama_panggilan',
        'id_jenis_ptk',
        'id_divisi',
        'no_hp',
        'email',
        'status_ptk',
        'kode_tahun_ajaran',
        'kd_jenis_kelamin',
        'alamat',
        'alamat_domisili',
        'nomor_rfid',
        'nomor_absensi',
        'token_chat',
        'urut',
        'nominal',
        'photo',
        'password',
        'KETERANGAN_ABSEN',
        'status_absensi',
        'tempat_lahir',
        'tgl_lahir',
        'tgl_join',
        'batas_cuti',
        'no_bpjs_ketenagakerjaan',
        'no_bpjs_kesehatan',
        'no_emergency',
        'ket_emergency',
        'gol_darah',
        'id_cabang',
        'sts_lokasi'
    ];

    public function getPegawai()
    {
        return $this->db->table($this->table)
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->orderBy('nip', 'ASC')
        ->get()->getResultArray();
    }
    
    public function getPegawaicabang($id, $status = 1)
    {
        return $this->db->table($this->table)
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->where('t_ptk.id_cabang', $id) // Perjelas nama tabel
        ->where('t_ptk.status_ptk', (int)$status) // Paksa menjadi format Angka (Integer)
        ->orderBy('t_ptk.nip', 'ASC')
        ->get()->getResultArray();
    }
    
    public function getPegawaikontrak()
    {
        return $this->db->table($this->table)
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('kontrak');
        })
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->orderBy('nip', 'ASC')
        ->get()->getResultArray();
    }
 
    public function getPegawaifiltergaji()
    { 
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nama_ptk,nomor_absensi,nip,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','left')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
      
        ->where('status_ptk', 1)
        ->get()->getResultArray();
    }
    public function getPegawaikary()
    {
        return $this->db->table($this->table)
        ->select('id_ptk,nama_ptk')
        ->where('id_jenis_ptk',2)
        ->orderBy('nip', 'ASC')
        ->get()->getResultArray();
    }
    public function getPegawaidetail($id)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,t_ptk.id_ptk as id_ptk,nip,nik,nama_ptk,nama_jenis_ptk,no_hp,nomor_absensi,alamat,tempat_lahir,tgl_lahir,nm_divisi,photo')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('t_ptk.id_ptk',$id)
        ->where('t_ptk.status_ptk',1)
        ->get()->getResultArray();
    }
   
   
    public function getPegawaidosen()
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,t_ptk.id_ptk as id_ptk,nip,nama_ptk,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 't_anggota_shift.id_ptk = t_ptk.id_ptk')
        ->where('t_ptk.id_jenis_ptk',1)
        ->get()->getResultArray();
    }
    public function getPegawaipil($jenis)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_jenis_ptk as id_jenis_ptk,t_ptk.id_ptk as id_ptk,nip,nama_ptk,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 't_anggota_shift.id_ptk = t_ptk.id_ptk')
        ->where('t_ptk.id_jenis_ptk',$jenis)
        ->get()->getResultArray();
    }
    public function getPegawaiall()
    { 
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nama_ptk,nomor_absensi,nip,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('status_ptk', 1)
        ->get()->getResultArray();
    }
    public function getPegshift($shift)
    { 
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nama_ptk,nomor_absensi,nip,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 't_anggota_shift.id_ptk = t_ptk.id_ptk')
        ->where('status_ptk', 1)
        ->where('id_shift', $shift)
        ->get()->getResultArray();
    }
    public function getPegawaijenis($id)
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nama_ptk,nomor_absensi,nip,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->where('t_ptk.id_jenis_ptk', $id)
        ->where('status_ptk', 1)
        ->get()->getResultArray();
    }
    public function getPegfilter($jenis,$shift)
    { 
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nama_ptk,nomor_absensi,nip,nama_jenis_ptk,nm_divisi')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('t_anggota_shift', 't_anggota_shift.id_ptk = t_ptk.id_ptk')
        ->where('status_ptk', 1)
        ->where('id_shift', $shift)
        ->where('t_ptk.id_jenis_ptk', $jenis)
        ->get()->getResultArray();
    }
    public function getPegawaishift()
    {
        return $this->db->table($this->table)
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('t_anggota_shift');
        })
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->get()->getResultArray();
    }
    public function getPegawailine()
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nik,nip,nama_ptk,nama_jenis_ptk,nm_divisi')
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('manajer_line');
        })
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('manajer');
        })
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->get()->getResultArray();
    }
    public function getPegawaispvline()
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nik,nip,nama_ptk,nama_jenis_ptk,nm_divisi')
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('spv_line');
        })
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('spv');
        })
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->get()->getResultArray();
    }
    public function getPegawaidirekturline()
    {
        return $this->db->table($this->table)
        ->select('t_ptk.id_ptk as id_ptk,nik,nip,nama_ptk,nama_jenis_ptk,nm_divisi')
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('direktur_line');
        })
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('direktur');
        })
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->get()->getResultArray();
    }
    public function getPegawaimanajer()
    {
        return $this->db->table($this->table)
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('manajer');
        })
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->get()->getResultArray();
    }
    public function getPegawainonsihft()
    {
        return $this->db->table($this->table)
        ->WhereNotIn('id_ptk', static function (BaseBuilder $builder) {
            $builder->select('id_ptk')->from('t_anggota_shift');
        })
        ->join('r_jenis_ptk', 'r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk')
        ->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi','LEFT')
        ->orderBy('nip', 'DESC')
        ->get()->getResultArray();
    }

    public function getDivisiByPtk($id_ptk)
    {
        return $this->select('id_divisi')
                    ->where('id_ptk', $id_ptk)
                    ->first();
    }
    
    public function savePegawai($data)
    {
        $builder = $this->db->table($this->table);
        return $builder->insert($data);
    }

    public function editPegawai($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('id_ptk', $id);
        return $builder->update($data);
    }
    public function editPegawainip($data, $id)
    {
        $builder = $this->db->table($this->table);
        $builder->where('nip', $id);
        return $builder->update($data);
    }
    public function hapusPegawai($id)
    {
        $builder = $this->db->table($this->table);
        return $builder->delete(['id_ptk' => $id]);
    }
}
