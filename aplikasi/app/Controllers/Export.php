<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Pegawai_model;
use App\Models\Absensi_model;
use App\Models\Lembur_model;
use App\Models\Ajuanlembur_model;
use App\Models\Reportasset_model;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Export extends BaseController
{
    public function harian()
    {
        $model = new Absensi_model;
        $tgl = $this->request->getPost('tgl');
        $jenis = $this->request->getPost('jenis');
        $shift = $this->request->getPost('shift');
        $users = $model->getAbsensi($tgl);
       
        $spreadsheet = new Spreadsheet();
        
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Nomor Finger')
            ->setCellValue('C1', 'NIP')
            ->setCellValue('D1', 'Nama Pegawai')
            ->setCellValue('E1', 'Jenis Kerja')
            ->setCellValue('F1', 'Jam Masuk')
            ->setCellValue('G1', 'Status')
            ->setCellValue('H1', 'jam Pulang');
        
            function jammasuk($id_ptk,$tgl) {
                //cek apakah ada absen masuk
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('TANGGAL', $tgl);
                $all =  $builder->countAllResults();
                if($all>0){
                    //ambil jam masuk
                    $query = $db->query("SELECT JAM FROM tweb_pegawai_hadir where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl' and STATUS=0");
                    $row = $query->getRow();
                    $sts=$row->JAM;  
                }else{
                    $sts="";
                }
                return $sts;
            }
            function jampulang($id_ptk,$tgl) {
                //cek apakah ada absen masuk
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 1);
                $builder->where('TANGGAL', $tgl);
                $all =  $builder->countAllResults();
                if($all>0){
                    //ambil jam masuk
                    $query = $db->query("SELECT JAM FROM tweb_pegawai_hadir where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl' and STATUS=1");
                    $row = $query->getRow();
                    $sts=$row->JAM;  
                }else{
                    $sts="";
                }
                return $sts;
            }  
            function sts_absen($id_ptk,$tgl) {
                //cek hari libur
                $namahari = date('l', strtotime($tgl));
                if($namahari=="Sunday"){
                    $hari= "Minggu";
                }elseif($namahari=="Monday"){
                    $hari= "Senin";
                }elseif($namahari=="Tuesday"){
                    $hari= "Selasa";
                }elseif($namahari=="Wednesday"){
                    $hari= "Rabu";
                }elseif($namahari=="Thursday"){
                    $hari= "Kamis";
                }elseif($namahari=="Friday"){
                    $hari= "Jumat";
                }elseif($namahari=="Saturday"){
                    $hari= "Sabtu";
                }
            
                //cek apakah ada jadwal libur perindividu
                $db = \Config\Database::connect();
                $builder_lbr = $db->table('libur');
                $builder_lbr->where('id_ptk', $id_ptk);
                $libur =  $builder_lbr->countAllResults();
                if($libur>0){
                    //cek apakah hari sekarang dia libur
                    $builder_stslbr = $db->table('libur');
                    $builder_stslbr->where('id_ptk', $id_ptk);
                    $builder_stslbr->where($hari, 1);
                    $stslibur =  $builder_stslbr->countAllResults();
                    if($stslibur>0){
                        $sts="Libur";
                    }else{
                        //cek apakah ada absen masuk
                        $builder = $db->table('tweb_pegawai_hadir');
                        $builder->where('ID_PEGAWAI', $id_ptk);
                        $builder->where('STATUS', 0);
                        $builder->where('TANGGAL', $tgl);
                        $all =  $builder->countAllResults();
                        if($all>0){
                            //ambil jam masuk
                            $query = $db->query("SELECT JAM,t_anggota_shift.id_shift as id_shift,jam_masuk FROM tweb_pegawai_hadir 
                            JOIN t_anggota_shift ON t_anggota_shift.id_ptk = tweb_pegawai_hadir.ID_PEGAWAI
                            JOIN r_shift ON t_anggota_shift.id_shift = r_shift.id_shift
                            where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl' and STATUS=0");
                            $row = $query->getRow();
                            $jam = $row->JAM;
                            $jam_masuk = $row->jam_masuk;
                            if($jam>$jam_masuk){
                                $sts="Terlambat";
                            }else{
                                $sts="Masuk";
                            }
                            
                        }else{
                            //cek data di tweb_pegawai_absen
                            $builder_abs = $db->table('tweb_pegawai_absen');
                            $builder_abs->where('ID_PEGAWAI', $id_ptk);
                            $builder_abs->where('TANGGAL_ABSEN', $tgl);
                            $all_abs =  $builder_abs->countAllResults();
                            if($all_abs>0){
                                //cari nama relawan
                                $query = $db->query("SELECT STATUS FROM tweb_pegawai_absen where ID_PEGAWAI='$id_ptk' and TANGGAL_ABSEN='$tgl'");
                                $row = $query->getRow();
                                $status = $row->STATUS;
                                if($status==2){
                                    $sts="Sakit";
                                }elseif($status==3){
                                    $sts="Izin";
                                }else{
                                    $sts="Alpha";
                                }
                            }else{
                                $sts="Alpha";
                            }
                        }
                    }
                }else{
                    $query = $db->query("SELECT sts_hari FROM r_hari where nm_hari='$hari'");
                    $row = $query->getRow();
                    $sts = $row->sts_hari;
                    if($sts==2){
                        $sts="Libur";
                    }else{
                        //cek apakah ada absen masuk
                        $builder = $db->table('tweb_pegawai_hadir');
                        $builder->where('ID_PEGAWAI', $id_ptk);
                        $builder->where('STATUS', 0);
                        $builder->where('TANGGAL', $tgl);
                        $all =  $builder->countAllResults();
                        if($all>0){
                            //ambil jam masuk
                            $query = $db->query("SELECT JAM,t_anggota_shift.id_shift as id_shift,jam_masuk FROM tweb_pegawai_hadir 
                            JOIN t_anggota_shift ON t_anggota_shift.id_ptk = tweb_pegawai_hadir.ID_PEGAWAI
                            JOIN r_shift ON t_anggota_shift.id_shift = r_shift.id_shift
                            where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl' and STATUS=0");
                            $row = $query->getRow();
                            $jam = $row->JAM;
                            $jam_masuk = $row->jam_masuk;
                            if($jam>$jam_masuk){
                                $sts="Terlambat";
                            }else{
                                $sts="Masuk";
                            }
                            
                        }else{
                            //cek data di tweb_pegawai_absen
                            $builder_abs = $db->table('tweb_pegawai_absen');
                            $builder_abs->where('ID_PEGAWAI', $id_ptk);
                            $builder_abs->where('TANGGAL_ABSEN', $tgl);
                            $all_abs =  $builder_abs->countAllResults();
                            if($all_abs>0){
                                //cari nama relawan
                                $query = $db->query("SELECT STATUS FROM tweb_pegawai_absen where ID_PEGAWAI='$id_ptk' and TANGGAL_ABSEN='$tgl'");
                                $row = $query->getRow();
                                $status = $row->STATUS;
                                if($status==2){
                                    $sts="Sakit";
                                }elseif($status==3){
                                    $sts="Izin";
                                }else{
                                    $sts="Alpha";
                                }
                            }else{
                                $sts="Alpha";
                            }
                        }
                    }
                }
                
                return $sts;
            }  
            
        $column = 2;
        $no=0;
        foreach ($users as $data) {
            $no++;
            $id =$data['id_ptk'];
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no)
                ->setCellValue('B' . $column, $data['nomor_absensi'])
                ->setCellValue('C' . $column, $data['nip'])
                ->setCellValue('D' . $column, $data['nama_ptk'])
                ->setCellValue('E' . $column, $data['nama_jenis_ptk'])
                ->setCellValue('F' . $column, jammasuk($id,$tgl))
                ->setCellValue('G' . $column, sts_absen($id,$tgl))
                ->setCellValue('H' . $column, jampulang($id,$tgl));

            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Data-Absensi';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function bulanan()
    {
        $model = new Pegawai_model;
        $getBulan = $this->request->getPost('bln');
        $users = $model->getPegawai();
       
        $spreadsheet = new Spreadsheet();
        
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Nomor Finger')
            ->setCellValue('C1', 'NIP')
            ->setCellValue('D1', 'Nama Pegawai')
            ->setCellValue('E1', 'Jenis Kerja')
            ->setCellValue('F1', 'Masuk')
            ->setCellValue('G1', 'Terlambat')
            ->setCellValue('H1', 'Sakit')
            ->setCellValue('I1', 'Izin')
            ->setCellValue('J1', 'Alpha')
            ->setCellValue('K1', 'Cuti');
        
            function hariliburindividu($kode, $id_ptk) {
                if($kode=="Sunday"){
                    $hari= "Minggu";
                }elseif($kode=="Monday"){
                    $hari= "Senin";
                }elseif($kode=="Tuesday"){
                    $hari= "Selasa";
                }elseif($kode=="Wednesday"){
                    $hari= "Rabu";
                }elseif($kode=="Thursday"){
                    $hari= "Kamis";
                }elseif($kode=="Friday"){
                    $hari= "Jumat";
                }elseif($kode=="Saturday"){
                    $hari= "Sabtu";
                }
                $db = \Config\Database::connect();
                $builder = $db->table('libur');
                $builder->where('id_ptk', $id_ptk);
                $builder->where($hari, 1);
                $all =  $builder->countAllResults();
                if($all>0){
                    $sts=1;
                }else{
                    $sts=0;
                }
               
                return $sts;
            }
            function harilibur($kode) {
                if($kode=="Sunday"){
                    $hari= "Minggu";
                }elseif($kode=="Monday"){
                    $hari= "Senin";
                }elseif($kode=="Tuesday"){
                    $hari= "Selasa";
                }elseif($kode=="Wednesday"){
                    $hari= "Rabu";
                }elseif($kode=="Thursday"){
                    $hari= "Kamis";
                }elseif($kode=="Friday"){
                    $hari= "Jumat";
                }elseif($kode=="Saturday"){
                    $hari= "Sabtu";
                }
                $db = \Config\Database::connect();
                $query = $db->query("SELECT sts_hari FROM r_hari where nm_hari='$hari'");
                $row = $query->getRow();
                $sts = $row->sts_hari;
               
                return $sts;
            }
            function jummasukbln($id_ptk,$bln) {
                //cek apakah ada absen masuk
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('MONTH(TANGGAL)', $bln);
                $all =  $builder->countAllResults();
                if($all>0){
                   $sts = $all;
                }else{
                    $sts=0;
                }
                return $sts;
            }

            function jumsakitbln($id_ptk,$bln) {
                //cek apakah ada absen sakit
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_absen');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 2);
                $builder->where('MONTH(TANGGAL_ABSEN)', $bln);
                $all =  $builder->countAllResults();
                if($all>0){
                   $sts = $all;
                }else{
                    $sts=0;
                }
                return $sts;
            }

            function jumizinbln($id_ptk,$bln) {
                //cek apakah ada absen izin
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_absen');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 3);
                $builder->where('MONTH(TANGGAL_ABSEN)', $bln);
                $all =  $builder->countAllResults();
                if($all>0){
                   $sts = $all;
                }else{
                    $sts=0;
                }
                return $sts;
            }
            function jumalphabln($id_ptk,$bln) {
                $thn = date('Y');
                $bulan = date('m');
                $sum = 0;
                
                if($bulan==$bln){
                    $jumHari = date('d');
                }else{
                    $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
                }
            
                //cek apakah ada jadwal libur perindividu
                $db = \Config\Database::connect();
                $builder_lbr = $db->table('libur');
                $builder_lbr->where('id_ptk', $id_ptk);
                $libur =  $builder_lbr->countAllResults();
                if($libur>0){
                    //jumlah hari libur di bulan terpilih
                    for($i=1;$i<=$jumHari;$i++){
                        $tanggal = date('Y').'-'.$bln.'-'.$i;
                        $namahari = date('l', strtotime($tanggal));
                        if(hariliburindividu($namahari, $id_ptk)==1){
                            $sum++;
                        }
                    }
                    
                }else{
                    //jumlah hari libur di bulan terpilih
                    for($i=1;$i<=$jumHari;$i++){
                        $tanggal = date('Y').'-'.date('m').'-'.$i;
                        $namahari = date('l', strtotime($tanggal));
                        if(harilibur($namahari)==2){
                            $sum++;
                        }
                    }
                }
            
                //cek apakah ada absen cuti
                $builder_cuti = $db->table('cuti');
                $builder_cuti->where('id_ptk', $id_ptk);
                $builder_cuti->where('sts_approve', 2);
                $builder_cuti->where('sts_approve_manajer', 2);
                $builder_cuti->where('MONTH(tgl_cuti)', $bln);
                $all_cuti =  $builder_cuti->countAllResults();
                if($all_cuti>0){
                   //jumlah cuti
                   $query_cuti = $db->query("SELECT sum(jml_cuti) as total FROM cuti where id_ptk='$id_ptk' and MONTH(tgl_cuti)='$bln'");
                   $row_cuti = $query_cuti->getRow();
                   $jml_cuti = $row_cuti->total;
                }else{
                    $jml_cuti=0;
                }
                
                $harilibur = $sum;
                $harimasuk = $jumHari-$harilibur;
            
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('MONTH(TANGGAL)', $bln);
                $all =  $builder->countAllResults();
                if($all>0){
                   $masuk = $all;
                }else{
                    $masuk=0;
                }
            
                //cek sakit /izin
                $builder1 = $db->table('tweb_pegawai_absen');
                $builder1->where('ID_PEGAWAI', $id_ptk);
                $builder1->where('MONTH(TANGGAL_ABSEN)', $bln);
                $all1 =  $builder1->countAllResults();
                if($all1>0){
                   $ijinsakit = $all1;
                }else{
                    $ijinsakit=0;
                }
            
                $sts     = $harimasuk-$masuk-$ijinsakit-$jml_cuti;
                return $sts;
            }
            function jumterlambatbln($id_ptk,$bln) {
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('MONTH(TANGGAL)', $bln);
                $all =  $builder->countAllResults();
                if($all>0){
                    //ambil jam masuk
                    $query = $db->query("SELECT JAM,t_anggota_shift.id_shift as id_shift,jam_masuk FROM tweb_pegawai_hadir 
                    JOIN t_anggota_shift ON t_anggota_shift.id_ptk = tweb_pegawai_hadir.ID_PEGAWAI
                    JOIN r_shift ON t_anggota_shift.id_shift = r_shift.id_shift
                    where ID_PEGAWAI='$id_ptk' and MONTH(TANGGAL)='$bln' and STATUS=0");
                    
                    $row_terlambat  = $query->getResult();
                    $jml_terlambat = count($row_terlambat);
                    if($jml_terlambat>0){
                        foreach ($query->getResult() as $row) {
                            $jam = $row->JAM;
                            $jam_masuk = $row->jam_masuk;
                            if($jam>$jam_masuk){
                                $jml[]=1;
                            }else{
                                $jml[]=0;
                            }
                        }
                        $sts = array_sum($jml);
                    }else{
                        $sts = 0;
                    } 
                   
                }else{
                    $sts = 0;
                }
            
                return $sts;
            }
            function jumcutibln($id_ptk,$bln) {
                //cek apakah ada absen izin
                $db = \Config\Database::connect();
                $builder = $db->table('cuti');
                $builder->where('id_ptk', $id_ptk);
                $builder->where('sts_approve', 2);
                $builder->where('sts_approve_manajer', 2);
                $builder->where('MONTH(tgl_cuti)', $bln);
                $all =  $builder->countAllResults();
                if($all>0){
                   //jumlah cuti
                   $query = $db->query("SELECT sum(jml_cuti) as total FROM cuti where id_ptk='$id_ptk' and MONTH(tgl_cuti)='$bln'");
                   $row = $query->getRow();
                   $sts = $row->total;
                }else{
                    $sts=0;
                }
                return $sts;
            }
            
        $column = 2;
        $no=0;
        foreach ($users as $data) {
            $no++;
            $id =$data['id_ptk'];
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no)
                ->setCellValue('B' . $column, $data['nomor_absensi'])
                ->setCellValue('C' . $column, $data['nip'])
                ->setCellValue('D' . $column, $data['nama_ptk'])
                ->setCellValue('E' . $column, $data['nama_jenis_ptk'])
                ->setCellValue('F' . $column, jummasukbln($id,$getBulan))
                ->setCellValue('G' . $column, jumterlambatbln($id,$getBulan))
                ->setCellValue('H' . $column, jumsakitbln($id,$getBulan))
                ->setCellValue('I' . $column, jumizinbln($id,$getBulan))
                ->setCellValue('J' . $column, jumalphabln($id,$getBulan))
                ->setCellValue('K' . $column, jumcutibln($id,$getBulan));

            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Data-Absensi';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
    public function pertanggal()
    {
        $model = new Pegawai_model;
        $tgl1 = $this->request->getPost('tgl1');
        $tgl2 = $this->request->getPost('tgl2');
        $users = $model->getPegawai();
       
        $spreadsheet = new Spreadsheet();
        
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Nomor Finger')
            ->setCellValue('C1', 'NIP')
            ->setCellValue('D1', 'Nama Pegawai')
            ->setCellValue('E1', 'Jenis Kerja')
            ->setCellValue('F1', 'Masuk')
            ->setCellValue('G1', 'Terlambat')
            ->setCellValue('H1', 'Sakit')
            ->setCellValue('I1', 'Izin')
            ->setCellValue('J1', 'Alpha');
        
            function harilibur($kode) {
                if($kode=="Sunday"){
                    $hari= "Minggu";
                }elseif($kode=="Monday"){
                    $hari= "Senin";
                }elseif($kode=="Tuesday"){
                    $hari= "Selasa";
                }elseif($kode=="Wednesday"){
                    $hari= "Rabu";
                }elseif($kode=="Thursday"){
                    $hari= "Kamis";
                }elseif($kode=="Friday"){
                    $hari= "Jumat";
                }elseif($kode=="Saturday"){
                    $hari= "Sabtu";
                }
                $db = \Config\Database::connect();
                $query = $db->query("SELECT sts_hari FROM r_hari where nm_hari='$hari'");
                $row = $query->getRow();
                $sts = $row->sts_hari;
               
                return $sts;
            }
            function jummasukpertanggal($id_ptk,$tgl1,$tgl2) {
                //cek apakah ada absen masuk
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('TANGGAL >=', $tgl1);
                $builder->where('TANGGAL <=', $tgl2);
                $all =  $builder->countAllResults();
                if($all>0){
                   $sts = $all;
                }else{
                    $sts=0;
                }
                return $sts;
            }

            function jumsakitpertanggal($id_ptk,$tgl1,$tgl2) {
                //cek apakah ada absen sakit
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_absen');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 2);
                $builder->where('TANGGAL_ABSEN >=', $tgl1);
                $builder->where('TANGGAL_ABSEN <=', $tgl2);
                $all =  $builder->countAllResults();
                if($all>0){
                   $sts = $all;
                }else{
                    $sts=0;
                }
                return $sts;
            }

            function jumizinpertanggal($id_ptk,$tgl1,$tgl2) {
                //cek apakah ada absen izin
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_absen');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 3);
                $builder->where('TANGGAL_ABSEN >=', $tgl1);
                $builder->where('TANGGAL_ABSEN <=', $tgl2);
                $all =  $builder->countAllResults();
                if($all>0){
                   $sts = $all;
                }else{
                    $sts=0;
                }
                return $sts;
            }
            function jumalphapertanggal($id_ptk,$tgl1,$tgl2) {
                $tg1 = $tgl1;
                $tg2 = $tgl2;
                
                $sum = 0;
                $jml = 0;
                while (strtotime($tg1) <= strtotime($tg2)) {
                    $jml++;
                    $tanggal = $tg1;
                    $tg1 = date ("Y-m-d", strtotime("+1 day", strtotime($tg1)));//looping tambah 1 date
                    $namahari = date('l', strtotime($tanggal));
                    if(harilibur($namahari)==2){
                        $sum++;
                    }
            
                }
                $jumHari = $jml;
                $harilibur = $sum;
                $harimasuk = $jumHari-$harilibur;
            
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('TANGGAL >=', $tgl1);
                $builder->where('TANGGAL <=', $tgl2);
                $all =  $builder->countAllResults();
                if($all>0){
                   $masuk = $all;
                }else{
                    $masuk=0;
                }
            
                //cek sakit /izin
                $builder1 = $db->table('tweb_pegawai_absen');
                $builder1->where('ID_PEGAWAI', $id_ptk);
                $builder1->where('TANGGAL_ABSEN >=', $tgl1);
                $builder1->where('TANGGAL_ABSEN <=', $tgl2);
                $all1 =  $builder1->countAllResults();
                if($all1>0){
                   $ijinsakit = $all1;
                }else{
                    $ijinsakit=0;
                }
            
                $sts     = $harimasuk-$masuk-$ijinsakit;
                return $sts;
            }
            function jumterlambatpertanggal($id_ptk,$tgl1,$tgl2) {
                $db = \Config\Database::connect();
                $builder = $db->table('tweb_pegawai_hadir');
                $builder->where('ID_PEGAWAI', $id_ptk);
                $builder->where('STATUS', 0);
                $builder->where('TANGGAL >=', $tgl1);
                $builder->where('TANGGAL <=', $tgl2);
                $all =  $builder->countAllResults();
                if($all>0){
                    //ambil jam masuk
                    $query = $db->query("SELECT JAM,t_anggota_shift.id_shift as id_shift,jam_masuk FROM tweb_pegawai_hadir 
                    JOIN t_anggota_shift ON t_anggota_shift.id_ptk = tweb_pegawai_hadir.ID_PEGAWAI
                    JOIN r_shift ON t_anggota_shift.id_shift = r_shift.id_shift
                    where ID_PEGAWAI='$id_ptk' and TANGGAL >='$tgl1' and TANGGAL <='$tgl2' and STATUS=0");
                    
                    $row_terlambat  = $query->getResult();
                    $jml_terlambat = count($row_terlambat);
                    if($jml_terlambat>0){
                        foreach ($query->getResult() as $row) {
                            $jam = $row->JAM;
                            $jam_masuk = $row->jam_masuk;
                            if($jam>$jam_masuk){
                                $jml[]=1;
                            }else{
                                $jml[]=0;
                            }
                        }
                        $sts = array_sum($jml);
                    }else{
                        $sts = 0;
                    }
                   
                }else{
                    $sts = 0;
                }
            
                return $sts;
            }
            
        $column = 2;
        $no=0;
        foreach ($users as $data) {
            $no++;
            $id =$data['id_ptk'];
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no)
                ->setCellValue('B' . $column, $data['nomor_absensi'])
                ->setCellValue('C' . $column, $data['nip'])
                ->setCellValue('D' . $column, $data['nama_ptk'])
                ->setCellValue('E' . $column, $data['nama_jenis_ptk'])
                ->setCellValue('F' . $column, jummasukpertanggal($id,$tgl1,$tgl2))
                ->setCellValue('G' . $column, jumterlambatpertanggal($id,$tgl1,$tgl2))
                ->setCellValue('H' . $column, jumsakitpertanggal($id,$tgl1,$tgl2))
                ->setCellValue('I' . $column, jumizinpertanggal($id,$tgl1,$tgl2))
                ->setCellValue('J' . $column, jumalphapertanggal($id,$tgl1,$tgl2));

            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Data-Absensi';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function lembur()
    {
        $model = new Ajuanlembur_model;
        $tgl1 = $this->request->getPost('tgl1');
        $tgl2 = $this->request->getPost('tgl2');
        $users = $model->getAjuanlemburtgl($tgl1,$tgl2);

        $spreadsheet = new Spreadsheet();
        
        function formatTanggal($date){
            // pisahkan tanda - dan jadikan array
            $pecah = explode('-', $date);
            return $pecah[2].'-'.$pecah[1].'-'.$pecah[0];
        }
        
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Nama Pegawai')
            ->setCellValue('C1', 'Tanggal Lembur')
            ->setCellValue('D1', 'Tanggal Approve')
            ->setCellValue('E1', 'Jam')
            ->setCellValue('F1', 'Total Jam')
            ->setCellValue('G1', 'Alasan');
        
             
        $column = 2;
        $no=0;
        
        foreach ($users as $data) {
            $no++;
           
            if($data['tgl_approve']=='0000-00-00'){
              $tgl_approve = "";
            }else{
              $tgl_approve = formatTanggal($data['tgl_approve']);
            }

            $jam1 = strtotime($data['jam1']);
            $jam2 = strtotime($data['jam2']);
            $selisih = $jam2 - $jam1;
            $jam    =floor($selisih / (60 * 60));
                                                               
            $totjam = $jam;
                                                               
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no)
                ->setCellValue('B' . $column, $data['nama_ptk'])
                ->setCellValue('C' . $column, formatTanggal($data['tgl_pengajuan']))
                ->setCellValue('D' . $column, $tgl_approve)
                ->setCellValue('E' . $column, $data['jam1'].'-'.$data['jam2'])
                ->setCellValue('F' . $column, $totjam)
                ->setCellValue('G' . $column, $data['alasan']);

            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Data-Lembur';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
    public function gajiall()
    {
        $model = new Pegawai_model;
        $bln = $this->request->getPost('bln');
        $thn = $this->request->getPost('thn');
        $users = $model->getPegawaiall();

        $spreadsheet = new Spreadsheet();
        
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Nip')
            ->setCellValue('C1', 'Nama Pegawai')
            ->setCellValue('D1', 'Jenis Kerja')
            ->setCellValue('E1', 'Jumlah Gaji');
            function gaji($id_ptk,$bln,$thn) {
                $db = \Config\Database::connect();
                $builder = $db->table('gaji');
                $builder->where('id_ptk', $id_ptk);
                $builder->where('bln', $bln);
                $builder->where('thn', $thn);
                $all =  $builder->countAllResults();
                if($all>0){
                   //jumlah point
                    $query = $db->query("SELECT sum(nominal) as nominal FROM gaji where id_ptk='$id_ptk' and bln='$bln' and thn='$thn'");
                    $row = $query->getRow();
                    $sts = $row->nominal;
                }else{
                    $sts=0;
                }
                
                return $sts;
            }
            
        $column = 2;
        $no=0;
        foreach ($users as $data) {
            $no++;
            $id =$data['id_ptk'];
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no)
                ->setCellValue('B' . $column, $data['nip'])
                ->setCellValue('C' . $column, $data['nama_ptk'])
                ->setCellValue('D' . $column, $data['nama_jenis_ptk'])
                ->setCellValue('E' . $column, gaji($id,$bln,$thn));

            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Data-Gaji';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
    public function asset()
    {
        $model = new Reportasset_model;

        $users = $model->getReportasset();

        $spreadsheet = new Spreadsheet();
        
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue('A1', 'No')
            ->setCellValue('B1', 'Kode Asset')
            ->setCellValue('C1', 'Nama Asset')
            ->setCellValue('D1', 'Jenis')
            ->setCellValue('E1', 'Lokasi')
            ->setCellValue('F1', 'Kondisi')
            ->setCellValue('G1', 'Jumlah')
            ->setCellValue('H1', 'Tanggal Masuk');
        
            function sts_barang($kode){
                if($kode==1){
                    echo "Ready";
                }elseif($kode==2){
                    echo "Dipinjam";
                }elseif($kode==3){
                    echo "Dikembalikan";
                }elseif($kode==4){
                    echo "Dihapus";
                }else{
                    echo "";
                }
            }

            function jmlasset($id_barang) {
                $db = \Config\Database::connect();
                $builder = $db->table('t_barang');
                $builder->where('id_barang', $id_barang);
                $builder->where('sts_barang', 1);
                $all =  $builder->countAllResults();
                if($all>0){
                   //jumlah asset
                    $query = $db->query("SELECT jumlah FROM t_barang where id_barang='$id_barang'");
                    $row = $query->getRow();
                    $jml = $row->jumlah;
            
                    $builder_pinjam = $db->table('t_transaksi');
                    $builder_pinjam->where('id_barang', $id_barang);
                    $builder_pinjam->where('sts_transaksi', 2);
                    $builder_pinjam->where('approve_pinjam', 2);
                    $all_pinjam =  $builder_pinjam->countAllResults();
            
                    //jumlah pinjam
                    $query_pinjam = $db->query("SELECT sum(jml_pinjam) as jml_pinjam FROM t_transaksi where id_barang='$id_barang' and sts_transaksi=2 and approve_pinjam=2 and id_pengembalian=1");
                    $row_pinjam = $query_pinjam->getRow();
            
                    if($all_pinjam>0){
                        $jml_pinjam = $row_pinjam->jml_pinjam;
                    }else{
                        $jml_pinjam = 0 ;
                    }
                    $total = $jml-$jml_pinjam;
                }else{
                    $total=0;
                }
                
                return $total;
            }

            function formatTanggal($date){
                // pisahkan tanda - dan jadikan array
                $pecah = explode('-', $date);
                return $pecah[2].'-'.$pecah[1].'-'.$pecah[0];
            }

        $column = 2;
        $no=0;
        foreach ($users as $data) {
            $no++;
            $id= $data['id_barang'];
            $databarang = $data['sts_barang'];
            $spreadsheet->setActiveSheetIndex(0)
                ->setCellValue('A' . $column, $no)
                ->setCellValue('B' . $column, $data['kode_barang'])
                ->setCellValue('C' . $column, $data['nm_barang'])
                ->setCellValue('D' . $column, $data['nm_jenis'])
                ->setCellValue('E' . $column, $data['nm_lokasi'])
                ->setCellValue('F' . $column, $data['nm_kondisi'])
                ->setCellValue('G' . $column, jmlasset($id))
                ->setCellValue('H' . $column, formatTanggal($data['tgl_barang']));

            $column++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = date('Y-m-d-His'). '-Data-Asset';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename . '.xlsx');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
    
}
