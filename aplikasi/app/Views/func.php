<?php
function level($kode)
{
    switch ($kode) {
        case 1: return "Super Admin";
        case 2: return "Dosen";
        case 3: return "Karyawan";
        case 4: return "Manajer";
        case 5: return "Admin";
        case 6: return "Admin Absensi";
        default: return "Unknown";
    }
}
 
function jnsshift($kode){
    if($kode==1){
        echo "Umum";
    }elseif($kode==2){
        echo "Khusus";
    }else{
        echo "Belum Disetting";
    }
}
function stscuti($kode){
    if($kode==1){
        echo "Normal";
    }elseif($kode==2){
        echo "Potong Tahunan";
    }
}
function bahasa($kode){
    if($kode==1){
        echo "Indonesia";
    }elseif($kode==2){
        echo "English";
    }else{
        echo "Belum Disetting";
    }
}
function goldarah($kode){
    if($kode==1){
        echo "A";
    }elseif($kode==2){
        echo "B";
    }elseif($kode==3){
        echo "AB";
    }else{
        echo "O";
    }
}
function stspublish($kode){
    if($kode==1){
        echo "Publish";
    }elseif($kode==0){
        echo "Draft";
    }else{
        echo "Reject";
    }
}
function stslb($kode){
    if($kode==1){
        echo "Potong Cuti Tahunan";
    }else{
        echo "Tanpa Potong Cuti";
    }
}
function stsspv($kode){
    if($kode==1){
        echo "Yes";
    }else{
        echo "No";
    }
}
function jnskerja($id_ptk){
    $db = \Config\Database::connect();
    $builder = $db->table('t_ptk');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT nama_jenis_ptk FROM t_ptk JOIN r_jenis_ptk ON r_jenis_ptk.id_jenis_ptk = t_ptk.id_jenis_ptk where id_ptk='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->nama_jenis_ptk;
    }else{
        $sts="";
    }
    
    return $sts;
}
function jnskontrak($kode){
    if($kode==1){
        echo "Tetap";
    }elseif($kode==2){
        echo "Kontrak";
    }
}
function sts_approve($kode){
    if($kode==1){
        echo "Proses Approve";
    }else{
        echo "Approve";
    }
}
function sts_cuti($kode){
    if($kode==1){
        echo "Proses Approve";
    }elseif($kode==2){
        echo "Approve";
    }else{
        echo "Reject";
    }
}
function waktu($kode){
    if($kode==1){
        echo "Puasa";
    }else{
        echo "2 jam setelah makan";
    }
}
function sts_barang($kode){
    if($kode==1){
        echo "Ready";
    }elseif($kode==2){
        echo "Dipinjam";
    }elseif($kode==3){
        echo "Dikembalikan";
    }elseif($kode==4){
        echo "Dihapus";
    }
}
function stsptk($kode){
    if($kode==1){
        echo "Aktif";
    }elseif($kode==2){
        echo "Resign";
    }elseif($kode==3){
        echo "PHK";
    }
}
function stsajuan($kode){
    if($kode==1){
        echo "Menunggu Persetujuan";
    }elseif($kode==2){
        echo "Disetujui";
    }else{
        echo "Ditolak";
    }
}

function sts_hari($kode){
    if($kode==1){
        echo "Masuk";
    }elseif($kode==2){
        echo "Libur";
    }
}

function jk($kode){
    if($kode==1){
        echo "Laki-laki";
    }else{
        echo "Perempuan";
    }
}

function stsabsen($kode){
    if($kode==0){
        echo "Masuk";
    }else{
        echo "Pulang";
    }
}
function stsizin($kode){
    if($kode==2){
        echo "Sakit";
    }elseif($kode==3){
        echo "Izin";
    }elseif($kode==4){
        echo "Alpha";
    }elseif($kode==5){
        echo "Dinas";
    }elseif($kode==6){
        echo "Libur";
    }elseif($kode==7){
        echo "Ganti Libur";
    }
}

function ststransaksi($kode){
    if($kode==1){
        echo "Debit";
    }else{
        echo "Kredit";
    }
}



function formatTanggal($date){
    // pisahkan tanda - dan jadikan array
    $pecah = explode('-', $date);
    return $pecah[2].'-'.$pecah[1].'-'.$pecah[0];
}

  function rupiah($angka){
	
	$hasil_rupiah = "Rp " . number_format($angka,2,',','.');
	return $hasil_rupiah;
}

function  hide_mobile ( $mobile )  {
    return  substr ( $mobile ,  0 ,  - 4 )  .  "****" ;
}

function  hide_hp ( $str )  {
    $str_panjang  =  strlen ( $str );
    return  substr ( $str ,  0 ,  3 ). str_repeat ( '*' ,  $str_panjang  -  2 ). substr ( $str ,  $str_panjang  -  1 ,  1 );    
}

function kode_acak($panjang) {
    $tipe = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $kode_acak = '';
    for ($i = 0; $i<=$panjang; $i++) { 
        $random = rand(0, strlen($tipe) - 1); 
        $kode_acak .= $tipe[$random];
    }
    return $kode_acak;
}

//fungsi untuk mengkonversi csv ke array asosiatif
function csvToArray($file, $delimiter) { 
    if (($handle = fopen($file, 'r')) !== FALSE) { 
      $i = 0; 
      while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) { 
        for ($j = 0; $j < count($lineArray); $j++) { 
          $arr[$i][$j] = $lineArray[$j]; 
        } 
        $i++; 
      } 
      fclose($handle); 
    } 
    return $arr; 
  } 

  function bulan($bulan)
  {
  Switch ($bulan){
      case 1 : $bulan="Januari";
          Break;
      case 2 : $bulan="Februari";
          Break;
      case 3 : $bulan="Maret";
          Break;
      case 4 : $bulan="April";
          Break;
      case 5 : $bulan="Mei";
          Break;
      case 6 : $bulan="Juni";
          Break;
      case 7 : $bulan="Juli";
          Break;
      case 8 : $bulan="Agustus";
          Break;
      case 9 : $bulan="September";
          Break;
      case 10 : $bulan="Oktober";
          Break;
      case 11 : $bulan="November";
          Break;
      case 12 : $bulan="Desember";
          Break;
      }
  return $bulan;
  }

  function hari_ini(){
	$hari = date ("D");
 
	switch($hari){
		case 'Sun':
			$hari_ini = "Minggu";
		break;
 
		case 'Mon':			
			$hari_ini = "Senin";
		break;
 
		case 'Tue':
			$hari_ini = "Selasa";
		break;
 
		case 'Wed':
			$hari_ini = "Rabu";
		break;
 
		case 'Thu':
			$hari_ini = "Kamis";
		break;
 
		case 'Fri':
			$hari_ini = "Jumat";
		break;
 
		case 'Sat':
			$hari_ini = "Sabtu";
		break;
		
		default:
			$hari_ini = "Tidak di ketahui";		
		break;
	}
 
	return $hari_ini;
 
}
function hari($kode){
    if($kode=="Sunday"){
        echo "Mingg";
    }elseif($kode=="Monday"){
        echo "Senin";
    }elseif($kode=="Tuesday"){
        echo "Selasa";
    }elseif($kode=="Wednesday"){
        echo "Rabu";
    }elseif($kode=="Thursday"){
        echo "Kamis";
    }elseif($kode=="Friday"){
        echo "Jumat";
    }elseif($kode=="Saturday"){
        echo "Sabtu";
    }

}

function hari_indonesia($tgl){
    $hari = date("D", strtotime($tgl));
    switch($hari){
        case 'Sun': return "Minggu";
        case 'Mon': return "Senin";
        case 'Tue': return "Selasa";
        case 'Wed': return "Rabu";
        case 'Thu': return "Kamis";
        case 'Fri': return "Jumat";
        case 'Sat': return "Sabtu";
        default: return "Tidak di ketahui";
    }
}


function hariindo($namahari){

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
    return $hari;
}

function sts_absen($id_ptk,$tgl) {
    //cek hari libur
    $namahari = date('l', strtotime($tgl));
    $tglpil = strtotime($tgl);
    $tglnow = strtotime(date('Y-m-d'));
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

    if($tglpil>$tglnow){
        $sts="-";
    }else{

        //cek apakah ada jadwal libur hari besar
        $db = \Config\Database::connect();
        $builder_lbrbesar = $db->table('libur_besar');
        $builder_lbrbesar->where('tgl_libur', $tgl);
        $liburbesar =  $builder_lbrbesar->countAllResults();
        if($liburbesar>0){
            $sts="Libur HB";
        }else{
            //cek apakah ada cuti
            $builder_cuti = $db->table('cuti');
            $builder_cuti->where('id_ptk', $id_ptk);
            $builder_cuti->where('sts_approve', 2);
          
            $builder_cuti->where('tgl_cuti <=', $tgl);
            $builder_cuti->where('tgl_akhircuti >=', $tgl);
            $stscuti =  $builder_cuti->countAllResults();
            if($stscuti>0){
                 $sts="Cuti";
            }else{
                //cek apakah ada jadwal libur perindividu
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
                        //cek apakah ada absen masuk dengan validasi non libur
                        $builder_nonlibur = $db->table('tweb_pegawai_hadir');
                        $builder_nonlibur->where('ID_PEGAWAI', $id_ptk);
                        $builder_nonlibur->where('TANGGAL', $tgl);
                        $builder_nonlibur->where('sts_nonlibur', 1);
                        $all_nonlibur =  $builder_nonlibur->countAllResults();
                        if($all_nonlibur>0){
                            $sts="Masuk";
                        }else{
                            $sts="Libur";
                        }

                    }else{
                        //cek apakah ada absen
                        $builder = $db->table('tweb_pegawai_hadir');
                        $builder->where('ID_PEGAWAI', $id_ptk);
                        $builder->where('TANGGAL', $tgl);
                        $all =  $builder->countAllResults();
                        if($all>0){
                            //ambil jam absen masuk
                            $query = $db->query("SELECT JAM,STATUS,sts_validasi FROM tweb_pegawai_hadir 
                            where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl'");
                            $row = $query->getRow();

                            //ambil jam masuk
                            $queryhari = $db->query("SELECT jammasuk FROM r_hari where nm_hari='$hari'");
                            $rowhari = $queryhari->getRow();
                            
                            $jam = $row->JAM;
                            $sts = $row->STATUS;
                            $sts_validasi = $row->sts_validasi;
                            $jam_masuk = $rowhari->jammasuk;
                            if($sts==0){
                                if($jam>$jam_masuk){
                                    if($sts_validasi==1){
                                        $sts="Masuk";
                                    }else{
                                        $sts="Terlambat";
                                    }
                                }else{
                                    $sts="Masuk";
                                }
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
                                }elseif($status==5){
                                    $sts="Dinas";
                                }elseif($status==6){
                                    $sts="Lbur";
                                }elseif($status==7){
                                    $sts="Ganti Libur";
                                }else{
                                    $sts="Alpha";
                                }
                            }else{
                                $sts="Alpha";
                            }
                        }
                    }
                }else{
                    //cek apakah ada jadwal shift pertanggal hari ini
                    $builder_shifttgl = $db->table('jadwal_absen');
                    $builder_shifttgl->where('id_ptk', $id_ptk);
                    $builder_shifttgl->where('tgl_jadwal', $tgl);
                    $all_shifttgl =  $builder_shifttgl->countAllResults(false);
                    
                    if($all_shifttgl>0){
                        //kita cek apakah libur
                        $builder_shifttgl_libur = $db->table('jadwal_absen');
                        $builder_shifttgl_libur->where('id_ptk', $id_ptk);
                        $builder_shifttgl_libur->where('tgl_jadwal', $tgl);
                        $builder_shifttgl_libur->where('id_shift', 99);
                        $all_shifttgl_libur =  $builder_shifttgl_libur->countAllResults(false);
                        if($all_shifttgl_libur>0){
                            $sts="Libur";
                        }else{
                            //cek apakah 0 shiftnya
                            $builder_shifttgl_nol = $db->table('jadwal_absen');
                            $builder_shifttgl_nol->where('id_ptk', $id_ptk);
                            $builder_shifttgl_nol->where('tgl_jadwal', $tgl);
                            $builder_shifttgl_nol->where('id_shift', 0);
                            $all_shifttgl_nol =  $builder_shifttgl_nol->countAllResults(false);
                            if( $all_shifttgl_nol>0){
                                $sts="Belum ada shift";
                            }else{
                                //cek apakah ada absen
                                $builder = $db->table('tweb_pegawai_hadir');
                                $builder->where('ID_PEGAWAI', $id_ptk);
                                $builder->where('TANGGAL', $tgl);
                                $all =  $builder->countAllResults(false);
                                if($all>0){
                                    //ambil jam absen masuk
                                    $query = $db->query("SELECT JAM,STATUS,sts_validasi FROM tweb_pegawai_hadir 
                                    where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl'");
                                    $row = $query->getRow();

                                    //ambil jam masuk
                                    $query_absen = $db->query("SELECT jam_masuk FROM jadwal_absen join r_shift on r_shift.id_shift = jadwal_absen.id_shift where id_ptk='$id_ptk' and tgl_jadwal='$tgl'");
                                    $row_absen = $query_absen->getRow();
                                    
                                    $jam = $row->JAM;
                                    $sts = $row->STATUS;
                                    $sts_validasi = $row->sts_validasi;
                                    $jam_masuk = $row_absen->jam_masuk;
                                    if($sts==0){
                                        if($jam>$jam_masuk){
                                            if($sts_validasi==1){
                                                $sts="Masuk";
                                            }else{
                                                $sts="Terlambat";
                                            }
                                        }else{
                                            $sts="Masuk";
                                        }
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
                                        }elseif($status==5){
                                            $sts="Dinas";
                                        }elseif($status==6){
                                            $sts="Lbur";
                                        }elseif($status==7){
                                            $sts="Ganti Libur";
                                        }else{
                                            $sts="Alpha";
                                        }
                                    }else{
                                        $sts="Alpha";
                                    }
                                }
                            }
                        }
                    }else{
                        //cek apakah ada jadwal anggota shift
                        $builder_shiftanggota = $db->table('t_anggota_shift');
                        $builder_shiftanggota->where('id_ptk', $id_ptk);
                        $all_shiftanggota =  $builder_shiftanggota->countAllResults(false);
                        if($all_shiftanggota>0){
                            //cek apakah ada absen
                            $builder = $db->table('tweb_pegawai_hadir');
                            $builder->where('ID_PEGAWAI', $id_ptk);
                            $builder->where('TANGGAL', $tgl);
                            $all =  $builder->countAllResults(false);
                            if($all>0){
                                //ambil jam absen masuk
                                $query = $db->query("SELECT JAM,STATUS,sts_validasi FROM tweb_pegawai_hadir 
                                where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl'");
                                $row = $query->getRow();

                                //ambil jam masuk
                                $query_absen = $db->query("SELECT jam_masuk FROM t_anggota_shift join r_shift on r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$id_ptk'");
                                $row_absen = $query_absen->getRow();
                                
                                $jam = $row->JAM;
                                $sts = $row->STATUS;
                                $sts_validasi = $row->sts_validasi;
                                $jam_masuk = $row_absen->jam_masuk;
                                if($sts==0){
                                    if($jam>$jam_masuk){
                                        if($sts_validasi==1){
                                            $sts="Masuk";
                                        }else{
                                            $sts="Terlambat";
                                        }
                                    }else{
                                        $sts="Masuk";
                                    }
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
                                    }elseif($status==5){
                                        $sts="Dinas";
                                    }elseif($status==6){
                                        $sts="Lbur";
                                    }elseif($status==7){
                                        $sts="Ganti Libur";
                                    }else{
                                        $sts="Alpha";
                                    }
                                }else{
                                    $sts="Alpha";
                                }
                            }
                        }else{
                            $query = $db->query("SELECT sts_hari FROM r_hari where nm_hari='$hari'");
                            $row = $query->getRow();
                            $sts = $row->sts_hari;
                            if($sts==2){
                                //cek apakah ada absen masuk dengan validasi non libur
                                $builder_nonlibur = $db->table('tweb_pegawai_hadir');
                                $builder_nonlibur->where('ID_PEGAWAI', $id_ptk);
                                $builder_nonlibur->where('TANGGAL', $tgl);
                                $builder_nonlibur->where('sts_nonlibur', 1);
                                $all_nonlibur =  $builder_nonlibur->countAllResults();
                                if($all_nonlibur>0){
                                    $sts="Masuk";
                                }else{
                                    $sts="Libur";
                                }
                                
                            }else{
                                //cek apakah ada absen
                                $builder = $db->table('tweb_pegawai_hadir');
                                $builder->where('ID_PEGAWAI', $id_ptk);
                                $builder->where('TANGGAL', $tgl);
                                $all =  $builder->countAllResults();
                                if($all>0){
                                    //ambil jam absen masuk
                                    $query = $db->query("SELECT JAM,STATUS,sts_validasi FROM tweb_pegawai_hadir 
                                    where ID_PEGAWAI='$id_ptk' and TANGGAL='$tgl'");
                                    $row = $query->getRow();

                                    //ambil jam masuk
                                    $queryhari = $db->query("SELECT jammasuk FROM r_hari where nm_hari='$hari'");
                                    $rowhari = $queryhari->getRow();
                                    
                                    $jam = $row->JAM;
                                    $sts = $row->STATUS;
                                    $sts_validasi = $row->sts_validasi;
                                    $jam_masuk = $rowhari->jammasuk;
                                    if($sts==0){
                                        if($jam>$jam_masuk){
                                            if($sts_validasi==1){
                                                $sts="Masuk";
                                            }else{
                                                $sts="Terlambat";
                                            }
                                        }else{
                                            $sts="Masuk";
                                        }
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
                                        }elseif($status==5){
                                            $sts="Dinas";
                                        }elseif($status==6){
                                            $sts="Lbur";
                                        }elseif($status==7){
                                            $sts="Ganti Libur";
                                        }else{
                                            $sts="Alpha";
                                        }
                                    }else{
                                        $sts="Alpha";
                                    }
                                }
                            }
                        }

                        
                    }  
                    
                }

             }
            
          
        }

    }
    

    return $sts;
}
 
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
    //cek sts shift
    $stsshift = statusshift($id_ptk,$tgl);
    if($stsshift==2){
        $tglpulang = date('Y-m-d', strtotime('+1 days', strtotime($tgl)));
        //cek apakah ada absen masuk
        $db = \Config\Database::connect();
        $builder = $db->table('tweb_pegawai_hadir');
        $builder->where('ID_PEGAWAI', $id_ptk);
        $builder->where('STATUS', 1);
        $builder->where('TANGGAL', $tglpulang);
        $all =  $builder->countAllResults();
        if($all>0){
            //ambil jam masuk
            $query = $db->query("SELECT JAM FROM tweb_pegawai_hadir where ID_PEGAWAI='$id_ptk' and TANGGAL='$tglpulang' and STATUS=1");
            $row = $query->getRow();
            $sts=$row->JAM;  
        }else{
            $sts="";
        }
    }else{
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
    }
    
    return $sts;
}

function ketabsen($id_ptk,$tgl) {
    //cek apakah ada absen masuk
    $db = \Config\Database::connect();
	$builder = $db->table('tweb_pegawai_absen');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('TANGGAL_ABSEN', $tgl);
    $all =  $builder->countAllResults();
    if($all>0){
        //ambil jam masuk
        $query = $db->query("SELECT KETERANGAN FROM tweb_pegawai_absen where ID_PEGAWAI='$id_ptk' and TANGGAL_ABSEN='$tgl'");
        $row = $query->getRow();
        $sts=$row->KETERANGAN;  
    }else{
        $sts="";
    }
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
        //ambil jam masuk
        $query = $db->query("SELECT TANGGAL FROM tweb_pegawai_hadir 
        where ID_PEGAWAI='$id_ptk' and MONTH(TANGGAL)='$bln' and STATUS=0");
        foreach ($query->getResult() as $row) {
            $stsabs = sts_absen($id_ptk,$row->TANGGAL);
            if($stsabs=='Masuk' || $stsabs=='Terlambat'){
                $jml[]=1;
            }else{
                $jml[]=0;
            }
        }
        $sts = array_sum($jml);
    }else{
        $sts=0;
    }
    return $sts;
}
function jummasukblnthn($id_ptk,$bln,$thn) {
    //cek apakah ada absen masuk
    $db = \Config\Database::connect();
	$builder = $db->table('tweb_pegawai_hadir');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $builder->where('YEAR(TANGGAL)', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //ambil jam masuk
        $query = $db->query("SELECT TANGGAL FROM tweb_pegawai_hadir 
        where ID_PEGAWAI='$id_ptk' and MONTH(TANGGAL)='$bln' and YEAR(TANGGAL)='$thn' and STATUS=0");
        foreach ($query->getResult() as $row) {
            $stsabs = sts_absen($id_ptk,$row->TANGGAL);
            if($stsabs=='Masuk' || $stsabs=='Terlambat'){
                $jml[]=1;
            }else{
                $jml[]=0;
            }
        }
        $sts = array_sum($jml);
    }else{
        $sts=0;
    }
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
function jummasukblnadmin($bln) {
    //cek apakah ada absen masuk
    $db = \Config\Database::connect();
	$builder = $db->table('tweb_pegawai_hadir');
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

function jumsakitblnthn($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();
    $builder = $db->table('tweb_pegawai_absen');

    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 2); // 2 = sakit
    $builder->where('MONTH(TANGGAL_ABSEN)', $bln);
    $builder->where('YEAR(TANGGAL_ABSEN)', $thn);

    $all = $builder->countAllResults();

    return ($all > 0) ? $all : 0;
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
function jumsakitblnadmin($bln) {
    //cek apakah ada absen sakit
    $db = \Config\Database::connect();
	$builder = $db->table('tweb_pegawai_absen');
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

function jumizinblnthn($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();
    $builder = $db->table('tweb_pegawai_absen');

    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 3); // 3 = izin
    $builder->where('MONTH(TANGGAL_ABSEN)', $bln);
    $builder->where('YEAR(TANGGAL_ABSEN)', $thn);

    $all = $builder->countAllResults();

    return ($all > 0) ? $all : 0;
}


function jumcutibln($id_ptk,$bln) {
    //cek apakah ada absen izin
    $db = \Config\Database::connect();
	$builder = $db->table('cuti');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('sts_approve', 2);
    $builder->where('MONTH(tgl_cuti)', $bln);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah cuti
       $query = $db->query("SELECT sum(jml_cuti) as total FROM cuti where id_ptk='$id_ptk' and MONTH(tgl_cuti)='$bln' and sts_approve=2");
       $row = $query->getRow();
       $sts = $row->total;
    }else{
        $sts=0;
    }
    return $sts;
}

function jumcutiblnthn($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();
    $builder = $db->table('cuti');

    $builder->where('id_ptk', $id_ptk);
    $builder->where('sts_approve', 2);
    $builder->where('MONTH(tgl_cuti)', $bln);
    $builder->where('YEAR(tgl_cuti)', $thn);

    $all = $builder->countAllResults();

    if ($all > 0) {
        // jumlah total hari cuti di bulan + tahun tersebut
        $query = $db->query("
            SELECT SUM(jml_cuti) AS total 
            FROM cuti 
            WHERE id_ptk='$id_ptk' 
              AND MONTH(tgl_cuti)='$bln'
              AND YEAR(tgl_cuti)='$thn'
              AND sts_approve=2
        ");
        $row = $query->getRow();
        $sts = $row->total ?? 0;
    } else {
        $sts = 0;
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

function jumizinblnadmin($bln) {
    //cek apakah ada absen izin
    $db = \Config\Database::connect();
	$builder = $db->table('tweb_pegawai_absen');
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
function jumalphatgl($id_ptk) {
    $jumHari=date('d');
    $sum = 0;

    for($i=1;$i<=$jumHari;$i++){
        $tanggal = date('Y').'-'.date('m').'-'.$i;
        $namahari = date('l', strtotime($tanggal));
        if(harilibur($namahari)==2){
            $sum++;
        }
    }
    $harilibur = $sum;
    $harimasuk = $jumHari-$harilibur;

    $db = \Config\Database::connect();
    $tgl = date('Y-m-d');
    $bln = date('m');

    //cek absen masuk
	$builder = $db->table('tweb_pegawai_hadir');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('TANGGAL <=', $tgl);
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
    $builder1->where('TANGGAL_ABSEN <=', $tgl);
    $builder1->where('MONTH(TANGGAL_ABSEN)', $bln);
    $all1 =  $builder1->countAllResults();
    if($all1>0){
       $ijinsakit = $all1;
    }else{
        $ijinsakit=0;
    }

    $sts     = $harimasuk-$masuk-$ijinsakit;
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

    for($i=1;$i<=$jumHari;$i++){
        $tanggal = date('Y').'-'.$bln.'-'.$i;
        $stsabs = sts_absen($id_ptk,$tanggal);
        if($stsabs=='Alpha'){
            $jml[]=1;
        }else{
            $jml[]=0;
        }
    }
    $sts = array_sum($jml);

    
    return $sts;
}

function jumalphablnthn($id_ptk, $bln, $thn)
{
    $sum = 0;
    $jml = [];

    // Jika bulan & tahun = bulan & tahun sekarang → hanya sampai hari ini
    if ($bln == date('m') && $thn == date('Y')) {
        $jumHari = date('d');
    } else {
        $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
    }

    for ($i = 1; $i <= $jumHari; $i++) {
        $tanggal = $thn . '-' . str_pad($bln, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

        $stsabs = sts_absen($id_ptk, $tanggal);

        if ($stsabs == 'Alpha') {
            $jml[] = 1;
        } else {
            $jml[] = 0;
        }
    }

    $sum = array_sum($jml);
    return $sum;
}


//Saldo Libur
//Saldo Libur
function sisaLiburPeriode($id_ptk, $blnAwal, $thnAwal, $blnAkhir, $thnAkhir)
{
    $db = \Config\Database::connect();

    // pegawai harus sudah punya jadwal libur individu supaya bisa dihitung
    $jadwal = $db->table('libur')->where('id_ptk', $id_ptk)->get()->getRow();
    if (!$jadwal) {
        return '-'; // belum di-assign jadwal libur -> tidak bisa dihitung
    }

    // hari (versi Inggris, untuk DAYNAME()) yang jadi jatah libur mingguan pegawai ini
    $hariIndoKeEn = [
        'Senin'  => 'Monday',
        'Selasa' => 'Tuesday',
        'Rabu'   => 'Wednesday',
        'Kamis'  => 'Thursday',
        'Jumat'  => 'Friday',
        'Sabtu'  => 'Saturday',
        'Minggu' => 'Sunday',
    ];
    $hariLiburEn = [];
    foreach ($hariIndoKeEn as $indo => $en) {
        if ($jadwal->$indo == 1) {
            $hariLiburEn[] = $en;
        }
    }

    // ======================
    // Tentukan range: ikut filter, dibatasi hari ini
    // ======================
    $filterAwal  = $thnAwal . '-' . str_pad($blnAwal, 2, '0', STR_PAD_LEFT) . '-01';
    $filterAkhir = $thnAkhir . '-' . str_pad($blnAkhir, 2, '0', STR_PAD_LEFT) . '-'
                 . cal_days_in_month(CAL_GREGORIAN, $blnAkhir, $thnAkhir);
    if (strtotime($filterAkhir) > strtotime(date('Y-m-d'))) {
        $filterAkhir = date('Y-m-d'); // jangan hitung tanggal masa depan
    }

    // ======================
    // Aturan hangus 3 bulan: hak yang lebih tua dari 3 bulan sebelum
    // tanggal akhir filter dianggap sudah hangus, jadi tidak ikut dihitung.
    // Window efektif = yang LEBIH SEMPIT antara filter dan batas hangus.
    // ======================
    $batasHangus = date('Y-m-d', strtotime('-3 months +1 day', strtotime($filterAkhir)));
    $tglAwal  = ($batasHangus > $filterAwal) ? $batasHangus : $filterAwal;
    $tglAkhir = $filterAkhir;

    if (strtotime($tglAwal) > strtotime($tglAkhir)) {
        return 0; // range efektif tidak valid (misal filter akhir di masa lalu jauh)
    }

    // ======================
    // 1) ACCRUED: masuk kerja (ada JAM, STATUS=0) pada:
    //    - hari yang jadi jatah libur mingguannya, ATAU
    //    - tanggal yang tercatat di 'libur_besar' (libur hari besar)
    //    Dicek dari data absen MENTAH, bukan lewat sts_absen(), supaya
    //    tidak tergantung validasi manual sts_nonlibur.
    // ======================
    $kondisiHari = "0"; // default: tidak match apapun kalau tidak ada jadwal mingguan
    $params = [$id_ptk, $tglAwal, $tglAkhir];

    if (!empty($hariLiburEn)) {
        $placeholders = implode(',', array_fill(0, count($hariLiburEn), '?'));
        $kondisiHari = "DAYNAME(h.TANGGAL) IN ($placeholders)";
        $params = array_merge($params, $hariLiburEn);
    }

    $sqlAccrued = "
        SELECT COUNT(*) AS total
        FROM tweb_pegawai_hadir h
        WHERE h.ID_PEGAWAI = ?
          AND h.STATUS = 0
          AND h.TANGGAL >= ?
          AND h.TANGGAL <= ?
          AND (
                $kondisiHari
                OR EXISTS (
                    SELECT 1 FROM libur_besar lb WHERE lb.tgl_libur = h.TANGGAL
                )
          )
    ";
    $accrued = (int) ($db->query($sqlAccrued, $params)->getRow()->total ?? 0);

    // ======================
    // 2) REDEEMED: hak yang sudah benar-benar dipakai (Ganti Libur, STATUS=7)
    //    dalam window efektif yang sama.
    // ======================
    $redeemed = (int) $db->table('tweb_pegawai_absen')
        ->where('ID_PEGAWAI', $id_ptk)
        ->where('STATUS', 7) // 7 = Ganti Libur
        ->where('TANGGAL_ABSEN >=', $tglAwal)
        ->where('TANGGAL_ABSEN <=', $tglAkhir)
        ->countAllResults();

    return max(0, $accrued - $redeemed);
}

function jumliburblnthn($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();

    // 1) Hari yang memang tercatat "Libur" / "Libur HB" pada tanggalnya
    $jml = [];
    if ($bln == date('m') && $thn == date('Y')) {
        $jumHari = date('d');
    } else {
        $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
    }
    for ($i = 1; $i <= $jumHari; $i++) {
        $tanggal = $thn . '-' . str_pad($bln, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
        $stsabs = sts_absen($id_ptk, $tanggal);
        $jml[] = ($stsabs == 'Libur' || $stsabs == 'Libur HB') ? 1 : 0;
    }
    $liburAktual = array_sum($jml);

    // 2) Hak libur yang "pindah" karena dia masuk di hari libur jadwalnya
    //    (tercatat di tabel libur_pengganti saat action nonlibur() dijalankan)
    $row = $db->table('libur_pengganti')
        ->selectSum('jml_hari')
        ->where('id_ptk', $id_ptk)
        ->where('MONTH(tgl_pengganti)', $bln)
        ->where('YEAR(tgl_pengganti)', $thn)
        ->get()
        ->getRow();

    $liburPindah = $row->jml_hari ?? 0;

    return $liburAktual + $liburPindah;
}

function jumalphapertanggal($id_ptk, $tgl1, $tgl2)
{
    $jml = [];
    $tg1 = $tgl1;

    while (strtotime($tg1) <= strtotime($tgl2)) {
        $stsabs = sts_absen($id_ptk, $tg1);
        $jml[] = ($stsabs == 'Alpha') ? 1 : 0;
        $tg1 = date('Y-m-d', strtotime('+1 day', strtotime($tg1)));
    }

    return array_sum($jml);
}

// function jumalphapertanggal($id_ptk,$tgl1,$tgl2) {
//     $tg1 = $tgl1;
//     $tg2 = $tgl2;
    
//     $sum = 0;
//     $jml = 0;

//     //cek apakah ada jadwal libur perindividu
//     $db = \Config\Database::connect();
//     $builder_lbr = $db->table('libur');
//     $builder_lbr->where('id_ptk', $id_ptk);
//     $libur =  $builder_lbr->countAllResults();

//     while (strtotime($tg1) <= strtotime($tg2)) {
//         $jml++;
//         $tanggal = $tg1;
//         $tg1 = date ("Y-m-d", strtotime("+1 day", strtotime($tg1)));//looping tambah 1 date
//         $namahari = date('l', strtotime($tanggal));

//         if($libur>0){
//             if(hariliburindividu($namahari, $id_ptk)==1){
//                 $sum++;
//             }
//         }else{
//             if(harilibur($namahari)==2){
//                 $sum++;
//             }
//         }
//     }
//     $jumHari = $jml;
//     $harilibur = $sum;
//     $harimasuk = $jumHari-$harilibur;

//     $db = \Config\Database::connect();
// 	$builder = $db->table('tweb_pegawai_hadir');
//     $builder->where('ID_PEGAWAI', $id_ptk);
//     $builder->where('STATUS', 0);
//     $builder->where('TANGGAL >=', $tgl1);
//     $builder->where('TANGGAL <=', $tgl2);
//     $all =  $builder->countAllResults();
//     if($all>0){
//       $masuk = $all;
//     }else{
//         $masuk=0;
//     }

//     //cek sakit /izin
// 	$builder1 = $db->table('tweb_pegawai_absen');
//     $builder1->where('ID_PEGAWAI', $id_ptk);
//     $builder1->where('TANGGAL_ABSEN >=', $tgl1);
//     $builder1->where('TANGGAL_ABSEN <=', $tgl2);
//     $all1 =  $builder1->countAllResults();
//     if($all1>0){
//       $ijinsakit = $all1;
//     }else{
//         $ijinsakit=0;
//     }

//     //cek libur hari besar
// 	$builder_hb = $db->table('libur_besar');
//     $builder_hb->where('tgl_libur >=', $tgl1);
//     $builder_hb->where('tgl_libur <=', $tgl2);
//     $all_hb =  $builder_hb->countAllResults();

//     $sts     = $harimasuk-$masuk-$ijinsakit-$all_hb;
//     return $sts;
// }


function jumalphablnadmin($bln) {
    $bulan = date('m');
    if($bln>$bulan){
        $sts = 0;
    }else{
        $db = \Config\Database::connect();
        //ambil data karyawan
        $query = $db->query("SELECT id_ptk FROM t_ptk where status_ptk=1");
        foreach ($query->getResult() as $row) {
            $id_ptk = $row->id_ptk;
            $jml_alpha[] = jumalphabln($id_ptk,$bln);
        }

        if(count($jml_alpha) != 0) {
            $sts = array_sum($jml_alpha);
        }else{
            $sts = 0;
        }
    }
   
    return $sts;
}
function jumterlambatbln($id_ptk,$bln) {
    $db = \Config\Database::connect();
	$builder = $db->table('tweb_pegawai_hadir');
    $builder->select('TANGGAL');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $all =  $builder->countAllResults(false);
    if($all>0){
        $query = $builder->get();
        foreach ($query->getResult() as $row) {
            $stsabs = sts_absen($id_ptk,$row->TANGGAL);
            if($stsabs=='Terlambat'){
                $jml[]=1;
            }else{
                $jml[]=0;
            }
        }
        $sts = array_sum($jml);
    }else{
        $sts = 0;
    }

    return $sts;
}

function jumterlambatblnthn($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();
    $builder = $db->table('tweb_pegawai_hadir');

    $builder->select('TANGGAL');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $builder->where('YEAR(TANGGAL)', $thn);

    $all = $builder->countAllResults(false);

    if ($all > 0) {
        $query = $builder->get();
        $jml = [];

        foreach ($query->getResult() as $row) {
            $stsabs = sts_absen($id_ptk, $row->TANGGAL);

            if ($stsabs == 'Terlambat') {
                $jml[] = 1;
            } else {
                $jml[] = 0;
            }
        }

        $sts = array_sum($jml);
    } else {
        $sts = 0;
    }

    return $sts;
}

function jumterlambatpertanggal($id_ptk, $tgl1, $tgl2)
{
    $jml = [];
    $tg1 = $tgl1;

    while (strtotime($tg1) <= strtotime($tgl2)) {
        $stsabs = sts_absen($id_ptk, $tg1);
        $jml[] = ($stsabs == 'Terlambat') ? 1 : 0;
        $tg1 = date('Y-m-d', strtotime('+1 day', strtotime($tg1)));
    }

    return array_sum($jml);
}

// function jumterlambatpertanggal($id_ptk,$tgl1,$tgl2) {
//     $db = \Config\Database::connect();
// 	$builder = $db->table('tweb_pegawai_hadir');
//     $builder->where('ID_PEGAWAI', $id_ptk);
//     $builder->where('STATUS', 0);
//     $builder->where('TANGGAL >=', $tgl1);
//     $builder->where('TANGGAL <=', $tgl2);
//     $all =  $builder->countAllResults();
//     if($all>0){
//         //ambil jam masuk
//         $query = $db->query("SELECT JAM,t_anggota_shift.id_shift as id_shift,jam_masuk FROM tweb_pegawai_hadir 
//         JOIN t_anggota_shift ON t_anggota_shift.id_ptk = tweb_pegawai_hadir.ID_PEGAWAI
//         JOIN r_shift ON t_anggota_shift.id_shift = r_shift.id_shift
//         where ID_PEGAWAI='$id_ptk' and TANGGAL >='$tgl1' and TANGGAL <='$tgl2' and STATUS=0");
        
//         $row_terlambat  = $query->getResult();
//         $jml_terlambat = count($row_terlambat);
//         if($jml_terlambat>0){
//             foreach ($query->getResult() as $row) {
//                 $jam = $row->JAM;
//                 $jam_masuk = $row->jam_masuk;
//                 if($jam>$jam_masuk){
//                     $jml[]=1;
//                 }else{
//                     $jml[]=0;
//                 }
//             }
//             $sts = array_sum($jml);
//         }else{
//             $sts = 0;
//         }
       
//     }else{
//         $sts = 0;
//     }

//     return $sts;
// }
function jumterlambatblnadmin($bln) {
    $db = \Config\Database::connect();
    $thn = date('Y');
	$builder = $db->table('tweb_pegawai_hadir');
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $builder->where('YEAR(TANGGAL)', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //ambil jam masuk
        $query = $db->query("SELECT JAM,t_anggota_shift.id_shift as id_shift,jam_masuk FROM tweb_pegawai_hadir 
        JOIN t_anggota_shift ON t_anggota_shift.id_ptk = tweb_pegawai_hadir.ID_PEGAWAI
        JOIN r_shift ON t_anggota_shift.id_shift = r_shift.id_shift
        where MONTH(TANGGAL)='$bln' and YEAR(TANGGAL)='$thn' and STATUS=0");
        /*
        $row_terlambat  = $query->getResult();
        $jml_terlambat = count($row_terlambat);
        */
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

    return $sts;
}
function jmlpoint($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_point');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('MONTH(tgl_point)', $bln);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT sum(nilai) as point FROM t_point where id_ptk='$id_ptk' and MONTH(tgl_point)='$bln'");
        $row = $query->getRow();
        $sts = $row->point;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function jmlpointtgl($id_ptk,$tgl) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_point');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('tgl_point', $tgl);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT nilai FROM t_point where id_ptk='$id_ptk' and tgl_point='$tgl'");
        $row = $query->getRow();
        $sts = $row->nilai;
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


function hitungGaji($id_ptk, $bulan, $tahun)
{
    // ==========================
    // MASTER GAJI
    // ==========================
    $gajipokok   = mastergajipokok($id_ptk, $tahun);
    $gajijabatan = mastergajijabatan($id_ptk, $tahun);
    $gajikinerja = mastergajikinerja($id_ptk, $tahun);
    $transport   = mastergajitransport($id_ptk, $tahun);
    $komunikasi  = mastergajikomunikasi($id_ptk, $tahun);

    // ==========================
    // HITUNG TRANSPORT
    // ==========================
    $jmlMasuk = jummasukbln($id_ptk, $bulan);

    $totTransportAwal = $jmlMasuk * $transport;

    $potBulan = potonganumbln($id_ptk, $bulan);

    $um = $totTransportAwal - $potBulan;

    if ($um < 0) {
        $um = 0; // pengaman supaya tidak minus
    }

    // ==========================
    // TOTAL GAJI UTAMA
    // ==========================
    $totalGajiUtama =
        $gajipokok +
        $gajijabatan +
        $gajikinerja +
        $um +
        $komunikasi;

    // ==========================
    // DEBIT & KREDIT
    // ==========================
    $debit  = totgajidebit($id_ptk, $bulan, $tahun) + $totalGajiUtama;
    $kredit = totgajikredit($id_ptk, $bulan, $tahun);

    // ==========================
    // TOTAL GAJI AKHIR
    // ==========================
    $totalGaji = $debit - $kredit;

    // ==========================
    // RETURN DETAIL (BIAR FLEXIBLE)
    // ==========================
    return [
        'gaji_pokok'       => $gajipokok,
        'gaji_jabatan'     => $gajijabatan,
        'gaji_kinerja'     => $gajikinerja,
        'transport'        => $transport,
        'komunikasi'       => $komunikasi,
        'jml_masuk'        => $jmlMasuk,
        'uang_makan'       => $um,
        'gaji_utama'       => $totalGajiUtama,
        'debit'            => $debit,
        'kredit'           => $kredit,
        'total_gaji'       => $totalGaji,
    ];
}

function gajidetail($id_ptk,$bln,$thn,$kat) {
    $db = \Config\Database::connect();
    $builder = $db->table('gaji');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $builder->where('id_kat_gaji', $kat);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT nominal FROM gaji where id_ptk='$id_ptk' and bln='$bln' and thn='$thn' and id_kat_gaji='$kat'");
        $row = $query->getRow();
        $sts = $row->nominal;
    }else{
        $sts=0;
    }
    
    return $sts;
} 
function approvegaji($id_ptk,$bln,$thn) {
    $db = \Config\Database::connect();
    $builder = $db->table('gaji_approve');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $all =  $builder->countAllResults();
    
    return $all;
} 

function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " ". $huruf[$nilai];
    } else if ($nilai <20) {
        $temp = penyebut($nilai - 10). " belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
        $temp = penyebut($nilai/1000000000) . " milyar" . penyebut(fmod($nilai,1000000000));
    } else if ($nilai < 1000000000000000) {
        $temp = penyebut($nilai/1000000000000) . " trilyun" . penyebut(fmod($nilai,1000000000000));
    }     
    return $temp;
}

function terbilang($nilai) {
    if($nilai<0) {
        $hasil = "minus ". trim(penyebut($nilai));
    } else {
        $hasil = trim(penyebut($nilai));
    }     		
    return $hasil;
}

function jmlbarang($id_barang) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_barang');
    $builder->where('id_barang', $id_barang);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT jumlah FROM t_barang where id_barang='$id_barang'");
        $row = $query->getRow();
        $sts = $row->jumlah;
    }else{
        $sts=0;
    }
    
    return $sts;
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
function jmlapprovepinjam() {
    $db = \Config\Database::connect();
    $builder = $db->table('t_transaksi');
    $builder->where('sts_transaksi', 2);
    $builder->where('approve_pinjam', 1);
    $all =  $builder->countAllResults();
   
    return $all;
} 
function jmlapprovepermintaan() {
    $db = \Config\Database::connect();
    $builder = $db->table('permintaan_asset');
    $builder->where('sts_permintaan', 1);
    $all =  $builder->countAllResults();
   
    return $all;
} 
function foto($id_ptk) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_ptk');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT photo FROM t_ptk where id_ptk='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->photo;
    }else{
        $sts=0;
    }
    
    return $sts;
} 
function fotoadmin($id_ptk) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_user');
    $builder->where('id_user', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT foto FROM t_user where id_user='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->foto;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function jmlbarangpinjam($id_transaksi) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_transaksi');
    $builder->where('id_transaksi', $id_transaksi);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT jml_pinjam FROM t_transaksi where id_transaksi='$id_transaksi'");
        $row = $query->getRow();
        $sts = $row->jml_pinjam;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function nmpegawai($id_ptk){
    $db = \Config\Database::connect();
    $builder = $db->table('t_ptk');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT nama_ptk FROM t_ptk where id_ptk='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->nama_ptk;
    }else{
        $sts="";
    }
    
    return $sts;
}
function approvecutibln($bln, $thn){
    $db = \Config\Database::connect();
    $builder = $db->table('cuti');
    $builder->where('MONTH(tgl_entri)', $bln);
    $builder->where('YEAR(tgl_entri)', $thn);
    $builder->where('sts_approve', 2);
    $all =  $builder->countAllResults();
    
    return $all;
}
function waitingcutibln($bln, $thn){
    $db = \Config\Database::connect();
    $builder = $db->table('cuti');
    $builder->where('MONTH(tgl_entri)', $bln);
    $builder->where('YEAR(tgl_entri)', $thn);
    $builder->where('sts_approve', 1);
    $all =  $builder->countAllResults();
   
    return $all;
}
function rejectcutibln($bln, $thn){
    $db = \Config\Database::connect();
    $builder = $db->table('cuti');
    $builder->where('MONTH(tgl_entri)', $bln);
    $builder->where('YEAR(tgl_entri)', $thn);
    $builder->where('sts_approve', 3);
    $all =  $builder->countAllResults();
   
    return $all;
}
function idmanajer($id_ptk){
    $db = \Config\Database::connect();
    $builder = $db->table('manajer');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT id_manajer FROM manajer where id_ptk='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->id_manajer;
    }else{
        $sts="";
    }
    
    return $sts;
}
function idptktoshift($id_ptk){
    $db = \Config\Database::connect();
    $builder = $db->table('t_anggota_shift');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //jumlah point
        $query = $db->query("SELECT nm_shift FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->nm_shift;
    }else{
        $sts="";
    }
    
    return $sts;
}

function distance($lat1, $lon1, $lat2, $lon2, $unit) {
 
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $unit = strtoupper($unit);
   
    if ($unit == "K") {
        return ($miles * 1.609344);
    } else if ($unit == "N") {
        return ($miles * 0.8684);
    } else {
        return $miles;
    }
  }

  function distance1($lat1, $lon1, $lat2, $lon2) { 
    $pi80 = M_PI / 180; 
    $lat1 *= $pi80; 
    $lon1 *= $pi80; 
    $lat2 *= $pi80; 
    $lon2 *= $pi80; 
    $r = 6372.797; // radius of Earth in km 6371
    $dlat = $lat2 - $lat1; 
    $dlon = $lon2 - $lon1; 
    $a = sin($dlat / 2) * sin($dlat / 2) + cos($lat1) * cos($lat2) * sin($dlon / 2) * sin($dlon / 2); 
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a)); 
    $km = $r * $c; 
    return $km; 
}

function sisacuti($id_ptk,$thn) {
    $db = \Config\Database::connect();
    //jumlah maksimal cuti general
    $query = $db->query("SELECT jml_cuti FROM t_setting_aplikasi");
    $row = $query->getRow();
    $jml = $row->jml_cuti;

    //total cuti
    $query1 = $db->query("SELECT sum(jml_cuti) as jml_cuti FROM cuti where id_ptk='$id_ptk' and YEAR(tgl_cuti)='$thn' and sts_approve=2");
    $row1 = $query1->getRow();
    $jml_total = $row1->jml_cuti;

    if($jml>0){
        $sisa = $jml-$jml_total;
    }else{
        //jumlah maksimal cuti per karyawan
        $query_kary = $db->query("SELECT batas_cuti FROM t_ptk where id_ptk='$id_ptk'");
        $row_kary = $query_kary->getRow();
        $batas = $row_kary->batas_cuti;
        if(is_null($batas)==1){
            $sisa = 100;
        }elseif($batas==0){
            $sisa = 99;
        }else{
            $sisa = $batas-$jml_total;
        }
        
    }

    return $sisa;
} 
function sisalibur($id_ptk,$thn) {
    $db = \Config\Database::connect();
    $builder = $db->table('libur_pengganti');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('YEAR(tgl_pengganti)', $thn);
    $all =  $builder->countAllResults();

    if($all>0){
        //jumlah maksimal libur yang didapat karyawan
        $query_kary = $db->query("SELECT sum(jml_hari) as jml_hari FROM libur_pengganti where id_ptk='$id_ptk' and YEAR(tgl_pengganti)='$thn'");
        $row_kary = $query_kary->getRow();
        $batas = $row_kary->jml_hari;

        //total libur pengganti yang diajukan
        $query1 = $db->query("SELECT sum(jml_libur) as jml_libur FROM ajuan_libur_pengganti where id_ptk='$id_ptk' and YEAR(tgl_libur)='$thn' and sts_approve=2");
        $row1 = $query1->getRow();
        $jml_total = $row1->jml_libur;

        $sisa = $batas-$jml_total;
    }else{
        $sisa=0;
    }
    
    return $sisa;
} 
function totalcuti($id_ptk) {
    $db = \Config\Database::connect();
    $builder = $db->table('cuti');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('sts_approve', 2);
    $all =  $builder->countAllResults();
    if($all>0){
        //total cuti
        $query1 = $db->query("SELECT sum(jml_cuti) as jml_cuti FROM cuti where id_ptk='$id_ptk' and sts_approve=2");
        $row1 = $query1->getRow();
        $jml_total = $row1->jml_cuti;
    }else{
        $jml_total = 0;
    }
    return $jml_total;
}
function totallibur($id_ptk, $thn) {
    $db = \Config\Database::connect();
    $builder = $db->table('ajuan_libur_pengganti');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('sts_approve', 2);
    $builder->where('year(tgl_libur)', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //total libur
        $query1 = $db->query("SELECT sum(jml_libur) as jml_libur FROM ajuan_libur_pengganti where id_ptk='$id_ptk' and sts_approve=2 and year(tgl_libur)='$thn'");
        $row1 = $query1->getRow();
        $jml_total = $row1->jml_libur;
    }else{
        $jml_total = 0;
    }
    return $jml_total;
}
function stslemburtgl($id_ptk,$tgl) {
    $db = \Config\Database::connect();
    $builder = $db->table('ajuan_lembur');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('tgl_pengajuan', $tgl);
    $builder->where('sts_ajuan', 2);
    $all =  $builder->countAllResults();
    if($all>0){
        $sts=1;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function stsshift($id_ptk) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_anggota_shift');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
        $queryshift = $db->query("SELECT jenis_shift FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$id_ptk'");
        $rowshift = $queryshift->getRow();
        $jns = $rowshift->jenis_shift;
        if($jns==1){
            $sts=1;
        }else{
            $sts=4;
        }
        
    }else{
        $builder_pertanggal = $db->table('jadwal_absen');
        $builder_pertanggal->where('id_ptk', $id_ptk);
        $builder_pertanggal->where('tgl_jadwal', date('Y-m-d'));
        $all_pertanggal =  $builder_pertanggal->countAllResults();
        if($all_pertanggal>0){
            $sts=2;
        }else{
            $sts=0;
        }
       
    }
    
    return $sts;
}

function jenisshiftptk($id_ptk,$tgl) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_anggota_shift');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults(false);
    if($all>0){
        $sts=1;
    }else{
        $builder_pertanggal = $db->table('jadwal_absen');
        $builder_pertanggal->where('id_ptk', $id_ptk);
        $builder_pertanggal->where('tgl_jadwal', $tgl);
        $all_pertanggal =  $builder_pertanggal->countAllResults(false);
        if($all_pertanggal>0){
            $sts=2;
        }else{
            $sts=0;
        }
       
    }
    
    return $sts;
}
function statusshift($id_ptk,$tgl) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_anggota_shift');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
        //cek apakah shift khusus
        $buildershift = $db->table('t_anggota_shift');
        $buildershift->join('r_shift', 'r_shift.id_shift = t_anggota_shift.id_shift');
        $buildershift->where('id_ptk', $id_ptk);
        $buildershift->where('jenis_shift', 2);
        $allshift =  $buildershift->countAllResults();
        if($allshift>0){
            $sts=2;
        }else{
            $sts=1;
        }

    }else{
        //cek jadwal pertanggal
        $builder_tgl = $db->table('jadwal_absen');
        $builder_tgl->where('id_ptk', $id_ptk);
        $all_tgl =  $builder_tgl->countAllResults();
        if($all_tgl>0){
            //cek apakah shift khusus
            $buildershift = $db->table('jadwal_absen');
            $buildershift->join('r_shift', 'r_shift.id_shift = jadwal_absen.id_shift');
            $buildershift->where('id_ptk', $id_ptk);
            $buildershift->where('tgl_jadwal', $tgl);
            $buildershift->where('jenis_shift', 2);
            $allshift =  $buildershift->countAllResults();
            if($allshift>0){
                $sts=2;
            }else{
                $sts=1;
            }
        }else{
            $sts=0;
        }
        
    }
    
    return $sts;
}
function stsshiftkhusus($id_shift) {
    $db = \Config\Database::connect();
    $builder = $db->table('r_shift');
    $builder->where('id_shift', $id_shift);
    $builder->where('jenis_shift', 2);
    $all =  $builder->countAllResults();
    if($all>0){
        $sts=1;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function idptktoidshift($id_ptk) {
    $db = \Config\Database::connect();
    $query = $db->query("SELECT id_shift FROM t_anggota_shift
    where id_ptk='$id_ptk'");
    $row = $query->getRow();
    $sts = $row->id_shift;
    
    return $sts;
}

function jammasukshift($id_ptk) {
    $db = \Config\Database::connect();
    
    //jam masuk
    $query = $db->query("SELECT jam_masuk FROM t_anggota_shift
    JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift  
    where id_ptk='$id_ptk'");
    $row = $query->getRow();
    $sts = $row->jam_masuk;
  
    return $sts;
}
function jampulangshift($id_ptk) {
    $db = \Config\Database::connect();
    
    //jam masuk
    $query = $db->query("SELECT jam_pulang FROM t_anggota_shift
    JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift  
    where id_ptk='$id_ptk'");
    $row = $query->getRow();
    $sts = $row->jam_pulang;
  
    return $sts;
}
function jammasuknonshift($hari) {
    $db = \Config\Database::connect();
    
    // jam masuk
    $query = $db->query("SELECT jammasuk FROM r_hari
    where nm_hari='$hari'");
    $row = $query->getRow();
    $sts = $row->jammasuk;
  
    return $sts;
}
function jampulangnonshift($hari) {
    $db = \Config\Database::connect();
    
    // jam masuk
    $query = $db->query("SELECT jampulang FROM r_hari
    where nm_hari='$hari'");
    $row = $query->getRow();
    $sts = $row->jampulang;
  
    return $sts;
}
function totlemburhb1($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $builder = $db->table('tweb_pegawai_hadir');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $all =  $builder->countAllResults();
    if($all>0){
        $thn = date('Y');
        $bulan = date('m');
    
        if($bulan==$bln){
            $jumHari = date('d');
        }else{
            $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
        }

        if($bln>$bulan){
            $jml_total = 0;
        }else{
            for($i=1;$i<=$jumHari;$i++){
                $tanggal = date('Y').'-'.$bln.'-'.$i;
                $namahari = date('l', strtotime($tanggal));
                $namahariindo = hariindo($namahari);
                //apakah tgl tersebut hari minggu atau sabtu
                if($namahari=='Sunday' || $namahari=="Saturday"){
                    $jam[]    = 0;
                }else{
                    $sts = sts_absen($id_ptk,$tanggal);
                    //cek aapakah dia statusnya masuk atau terlmbat di tgl tersebut
                    if($sts=='Masuk' || $sts=='Terlambat'){
                        $jam_masuk = strtotime(jammasuk($id_ptk,$tanggal));
                        $jam_pulang = strtotime(jampulang($id_ptk,$tanggal));
                        
                        //cek dia status shift atau non shift
                        if(stsshift($id_ptk)==1){
                            $jampulang = strtotime(jampulangshift($id_ptk));
                            $jammasuk = strtotime(jammasukshift($id_ptk));
                        }else{
                            $jampulang = strtotime(jampulangnonshift($namahariindo));
                            $jammasuk = strtotime(jammasuknonshift($namahariindo));
                        }

                        //cek apakah jam pulang kosong
                        if(empty($jam_pulang)){
                            $selisih = $jampulang - $jam_masuk;  
                        }else{
                            //cek apakah jam masuk lebih kecil dari jam masuk jadwal
                            if($jam_masuk<$jammasuk){
                                $jm = $jammasuk;
                            }else{
                                $jm = $jam_masuk;
                            }

                            //cek apakah jam pulang lebih besar dari jam pulang jadwal
                            if($jam_pulang>$jampulang){
                                $jp = $jampulang;
                            }else{
                                $jp = $jam_pulang;
                            }

                            $selisih = $jp - $jm;
                           
                        }
                        $jam[]    =floor($selisih / (60 * 60));
                     
                        
                    }else{
                        $jam[]    = 0;
                    }
                }
                
            }
            $jml_total = array_sum($jam);
           
        }
    }else{
        $jml_total = 0;
    }
    return $jml_total;
}

function totlemburhb2($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $thn = date('Y');
    $bulan = date('m');
    
    if($bulan==$bln){
        $jumHari = date('d');
    }else{
        $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
    }

    if($bln>$bulan){
        $jml_total = 0;
    }else{
        for($i=1;$i<=$jumHari;$i++){
            $tanggal = date('Y').'-'.$bln.'-'.$i;
            $sts = stslemburtgl($id_ptk,$tanggal);
            if($sts==1){
                //cek jumlah jam lembur
                $query1 = $db->query("SELECT jam1,jam2 FROM ajuan_lembur where id_ptk='$id_ptk' and sts_ajuan=2 and tgl_pengajuan='$tanggal'");
                $row1 = $query1->getRow();
                $jam1 = strtotime($row1->jam1);
                $jam2 = strtotime($row1->jam2);
                $selisih = $jam2 - $jam1;
                $jam[]    =floor($selisih / (60 * 60));

            }else{
                $jam[] = 0;
            }
        }
        $jml_total = array_sum($jam);

    }

    return $jml_total;
}

function totjamefektif($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $thn = date('Y');
    $bulan = date('m');
    
    if($bulan==$bln){
        $jumHari = date('d');
    }else{
        $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
    }

    if($bln>$bulan){
        $jml_total = 0;
    }else{
        for($i=1;$i<=$jumHari;$i++){
            $tanggal = date('Y').'-'.$bln.'-'.$i;
            $sts = sts_absen($id_ptk,$tanggal);
            
            //cek aapakah dia statusnya masuk atau terlmbat di tgl tersebut
            if($sts=='Masuk' || $sts=='Terlambat'){
                $namahari = date('l', strtotime($tanggal));
                $namahariindo = hariindo($namahari);
                if($namahariindo=='Senin' || $namahariindo=='Selasa' || $namahariindo=='Rabu' || $namahariindo=='Kamis' || $namahariindo=='Jumat'){
                    $jml[] = 7;
                }elseif($namahariindo=='Sabtu'){
                    $jml[] = 5;
                }else{
                    $jml[] = 0;
                }
            }else{
                $jml[] = 0;
            }
        }
        $jml_total = array_sum($jml);

    }

    return $jml_total;
}
function totlemburhl1($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $builder = $db->table('tweb_pegawai_hadir');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $all =  $builder->countAllResults();
    if($all>0){
        $thn = date('Y');
        $bulan = date('m');
    
        if($bulan==$bln){
            $jumHari = date('d');
        }else{
            $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
        }

        if($bln>$bulan){
            $jml_total = 0;
        }else{
            for($i=1;$i<=$jumHari;$i++){
                $tanggal = date('Y').'-'.$bln.'-'.$i;
                $namahari = date('l', strtotime($tanggal));
                $namahariindo = hariindo($namahari);
                $sts = sts_absen($id_ptk,$tanggal);
                //cek apakah hari minggu dan Lur besar
                if($namahari=='Sunday' || $sts=='Libur HB'){
                    if($namahari=='Sunday' || $namahari=='Monday' || $namahari=='Tuesday' || $namahari=='Wednesday' || $namahari=='Thursday'){
                        $jam_masuk = strtotime(jammasuk($id_ptk,$tanggal));
                        $jam_pulang = strtotime(jampulang($id_ptk,$tanggal));

                        //cek dia status shift atau non shift
                        if(stsshift($id_ptk)==1){
                            $jampulang = strtotime(jampulangshift($id_ptk));
                            $jammasuk = strtotime(jammasukshift($id_ptk));
                        }else{
                            $jampulang = strtotime(jampulangnonshift($namahariindo));
                            $jammasuk = strtotime(jammasuknonshift($namahariindo));
                        }
                        
                        if($sts=='Masuk' || $sts=='Terlambat'){
                            //cek apakah jam pulang kosong
                            if(empty($jam_pulang)){
                                $selisih = $jampulang - $jam_masuk;  
                            }else{
                                //cek apakah jam masuk lebih kecil dari jam masuk jadwal
                                if($jam_masuk<$jammasuk){
                                    $jm = $jammasuk;
                                }else{
                                    $jm = $jam_masuk;
                                }

                                //cek apakah jam pulang lebih besar dari jam pulang jadwal
                                if($jam_pulang>$jampulang){
                                    $jp = $jampulang;
                                }else{
                                    $jp = $jam_pulang;
                                }

                                $selisih = $jp - $jm;
                                $jam[]    =floor($selisih / (60 * 60));
                            }
                        }else{
                            $jam[]    = 0;
                        }
                    }else{
                        $jam[]    = 0;
                    }
                        
                        
                        
                    
                }else{
                    $jam[]    = 0;
                }
               
            }
            $jml_total = array_sum($jam);
           
        }
    }else{
        $jml_total = 0;
    }
    return $jml_total;
}
function totlemburhl2($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $thn = date('Y');
    $bulan = date('m');
    
    if($bulan==$bln){
        $jumHari = date('d');
    }else{
        $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
    }

    if($bln>$bulan){
        $jml_total = 0;
    }else{
        for($i=1;$i<=$jumHari;$i++){
            $tanggal = date('Y').'-'.$bln.'-'.$i;
            $namahari = date('l', strtotime($tanggal));
            $sts = stslemburtgl($id_ptk,$tanggal);
            if($namahari=='Sunday' || $sts=='Libur HB'){
                if($namahari=='Sunday' || $namahari=='Monday' || $namahari=='Tuesday' || $namahari=='Wednesday' || $namahari=='Thursday'){
                    if($sts==1){
                        //cek jumlah jam lembur
                        $query1 = $db->query("SELECT jam1,jam2 FROM ajuan_lembur where id_ptk='$id_ptk' and sts_ajuan=2 and tgl_pengajuan='$tanggal'");
                        $row1 = $query1->getRow();
                        $jam1 = strtotime($row1->jam1);
                        $jam2 = strtotime($row1->jam2);
                        $selisih = $jam2 - $jam1;
                        $jam[]    =floor($selisih / (60 * 60));
        
                    }else{
                        $jam[] = 0;
                    }
                }else{
                    $jam[] = 0;
                }
                
                
            }else{
                $jam[] = 0;
            }
            
        }
        $jml_total = array_sum($jam);

    }

    return $jml_total;
}
function totlemburlibjumsab1($id_ptk,$bln) {
    $db = \Config\Database::connect();
    $builder = $db->table('tweb_pegawai_hadir');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $all =  $builder->countAllResults();
    if($all>0){
        $thn = date('Y');
        $bulan = date('m');
    
        if($bulan==$bln){
            $jumHari = date('d');
        }else{
            $jumHari = cal_days_in_month(CAL_GREGORIAN, $bln, $thn);
        }

        if($bln>$bulan){
            $jml_total = 0;
        }else{
            for($i=1;$i<=$jumHari;$i++){
                $tanggal = date('Y').'-'.$bln.'-'.$i;
                $namahari = date('l', strtotime($tanggal));
                $namahariindo = hariindo($namahari);
                $sts = sts_absen($id_ptk,$tanggal);
                //cek apakah hari minggu dan Lur besar
                if($sts=='Libur HB'){
                    if($namahari=='Friday' || $namahari=='Saturday'){
                        $jam_masuk = strtotime(jammasuk($id_ptk,$tanggal));
                        $jam_pulang = strtotime(jampulang($id_ptk,$tanggal));

                        //cek dia status shift atau non shift
                        if(stsshift($id_ptk)==1){
                            $jampulang = strtotime(jampulangshift($id_ptk));
                            $jammasuk = strtotime(jammasukshift($id_ptk));
                        }else{
                            $jampulang = strtotime(jampulangnonshift($namahariindo));
                            $jammasuk = strtotime(jammasuknonshift($namahariindo));
                        }
                        
                      
                            //cek apakah jam pulang kosong
                            if(empty($jam_pulang)){
                                $selisih = $jampulang - $jam_masuk;  
                            }else{
                                //cek apakah jam masuk lebih kecil dari jam masuk jadwal
                                if($jam_masuk<$jammasuk){
                                    $jm = $jammasuk;
                                }else{
                                    $jm = $jam_masuk;
                                }

                                //cek apakah jam pulang lebih besar dari jam pulang jadwal
                                if($jam_pulang>$jampulang){
                                    $jp = $jampulang;
                                }else{
                                    $jp = $jam_pulang;
                                }

                                $selisih = $jp - $jm;
                                $jam[]    =floor($selisih / (60 * 60));
                            }
                       
                    }else{
                        $jam[]    = 0;
                    }

                }else{
                    $jam[]    = 0;
                }
               
            }
            $jml_total = array_sum($jam);
           
        }
    }else{
        $jml_total = 0;
    }
    return $jml_total;
}
function gajipokok($id_ptk,$bln,$thn) {
    $db = \Config\Database::connect();
    $builder = $db->table('gaji');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $builder->where('id_kat_gaji', 2);
    $all =  $builder->countAllResults();
    if($all>0){
        //total cuti
        $query1 = $db->query("SELECT nominal FROM gaji where id_ptk='$id_ptk' and id_kat_gaji=2 and bln='$bln' and thn='$thn'");
        $row1 = $query1->getRow();
        $jml_total = $row1->nominal;
    }else{
        $jml_total = 0;
    }
    return $jml_total;
}
function jumterlambattgl($tgl) {
    $sumterlambat = 0;
    $db = \Config\Database::connect();
    //ambil data karyawan
    $query = $db->query("SELECT id_ptk FROM t_ptk where status_ptk=1");
    foreach ($query->getResult() as $row) {
        $id_ptk = $row->id_ptk;
        $sts = sts_absen($id_ptk,$tgl);
        if($sts=='Terlambat'){
            $sumterlambat++;
        }
    }
     $terlambat = $sumterlambat;

     return $terlambat;
} 
function hitung_umur($tanggal_lahir){
	$birthDate = new DateTime($tanggal_lahir);
	$today = new DateTime("today");
	if ($birthDate > $today) { 
	    exit("0 tahun 0 bulan 0 hari");
	}
	$y = $today->diff($birthDate)->y;
	$m = $today->diff($birthDate)->m;
	$d = $today->diff($birthDate)->d;
	return $y." tahun ".$m." bulan ".$d." hari";
}
function umur($tanggal_lahir){
	$birthDate = new DateTime($tanggal_lahir);
	$today = new DateTime("today");
	if ($birthDate > $today) { 
	    exit("0 tahun 0 bulan 0 hari");
	}
	$y = $today->diff($birthDate)->y;

	return $y;
}
function asamurat($nilai,$jk) {
    if($jk==1){
        if($nilai>=3.5 AND $nilai<=7){
            $hasil = 'Normal';
        }else{
            $hasil = 'Tidak Normal';
        }
    }else{
        if($nilai>=2.6 AND $nilai<=6){
            $hasil = 'Normal';
        }else{
            $hasil = 'Tidak Normal';
        }
    }
    return $hasil;
}
function tensi($sistolik,$diastolik) {
    if($sistolik<90 AND $diastolik<60){
        $hasil ='Hipotensi';
    }elseif($sistolik>=90 AND $sistolik<=120 AND $diastolik>=60 AND $diastolik<=80){
        $hasil ='Normal';
    }elseif($sistolik>=120 AND $sistolik<=140 AND $diastolik>=80 AND $diastolik<=90){
        $hasil ='Pre Hipertensi';
    }elseif($sistolik>=140 AND $sistolik<=160 AND $diastolik>=90 AND $diastolik<=100){
        $hasil ='Hipertensi Stadium 1';
    }elseif($sistolik>160 AND $diastolik>100){
        $hasil ='Hipertensi Stadium 2';
    }else{
        $hasil ='Tidak Terdeteksi';
    }

    return $hasil;
}
function jantung($nilai,$jk,$umur) {
    if($jk==1){
       if($umur>=20 AND $umur<=29){
            if($nilai<60){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=60 AND $nilai<=69){
                $hasil = 'Baik';
            }elseif($nilai>=70 AND $nilai<=75){
                $hasil = 'Cukup';
            }elseif($nilai>85){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
       }elseif($umur>=30 AND $umur<=39){
            if($nilai<64){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=65 AND $nilai<=71){
                $hasil = 'Baik';
            }elseif($nilai>=72 AND $nilai<=87){
                $hasil = 'Cukup';
            }elseif($nilai>87){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
       }elseif($umur>=40 AND $umur<=49){
            if($nilai<66){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=66 AND $nilai<=73){
                $hasil = 'Baik';
            }elseif($nilai>=74 AND $nilai<=89){
                $hasil = 'Cukup';
            }elseif($nilai>89){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
        }elseif($umur>50){
            if($nilai<68){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=68 AND $nilai<=75){
                $hasil = 'Baik';
            }elseif($nilai>=79 AND $nilai<=91){
                $hasil = 'Cukup';
            }elseif($nilai>91){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
       }else{
            $hasil ='Tidak Terdeteksi';
       }
    }else{
        if($umur>=20 AND $umur<=29){
            if($nilai<70){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=70 AND $nilai<=77){
                $hasil = 'Baik';
            }elseif($nilai>=78 AND $nilai<=94){
                $hasil = 'Cukup';
            }elseif($nilai>94){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
       }elseif($umur>=30 AND $umur<=39){
            if($nilai<72){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=72 AND $nilai<=79){
                $hasil = 'Baik';
            }elseif($nilai>=80 AND $nilai<=96){
                $hasil = 'Cukup';
            }elseif($nilai>96){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
       }elseif($umur>=40 AND $umur<=49){
            if($nilai<74){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=74 AND $nilai<=81){
                $hasil = 'Baik';
            }elseif($nilai>=82 AND $nilai<=98){
                $hasil = 'Cukup';
            }elseif($nilai>98){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
        }elseif($umur>50){
            if($nilai<76){
                $hasil = 'Sangat Baik';
            }elseif($nilai>=76 AND $nilai<=83){
                $hasil = 'Baik';
            }elseif($nilai>=84 AND $nilai<=100){
                $hasil = 'Cukup';
            }elseif($nilai>100){
                $hasil = 'Kurang';
            }else{
                $hasil ='Tidak Terdeteksi';
            }
       }else{
            $hasil ='Tidak Terdeteksi';
       }
    }
    return $hasil;
}
function bodyfat($nilai,$jk) {
    if($jk==1){
        if($nilai>=5 AND $nilai<=9.9){
            $hasil = 'Low';
        }elseif($nilai>=10 AND $nilai<=19.9){
            $hasil = 'Normal';
        }elseif($nilai>=20 AND $nilai<=24.9){
            $hasil = 'Hight';
        }elseif($nilai>=25 AND $nilai<=50){
            $hasil = 'Very Hight';
        }else{
            $hasil = 'Tidak Terdeteksi';
        }
    }else{
        if($nilai>=5 AND $nilai<=19.9){
            $hasil = 'Low';
        }elseif($nilai>=20 AND $nilai<=29.9){
            $hasil = 'Normal';
        }elseif($nilai>=30 AND $nilai<=34.9){
            $hasil = 'Hight';
        }elseif($nilai>=35 AND $nilai<=50){
            $hasil = 'Very Hight';
        }else{
            $hasil = 'Tidak Terdeteksi';
        }
    }
    return $hasil;
}
function visceralfat($nilai) {
    if($nilai>=1 AND $nilai<=9){
        $hasil = 'Normal';
    }elseif($nilai>=10 AND $nilai<=19){
        $hasil = 'Hight';
    }else{
        $hasil = 'Very Hight';
    }
    return $hasil;
}
function bmi($nilai) {
    if($nilai<=18.5){
        $hasil = 'Underweight';
    }elseif($nilai>18.5 AND $nilai<=25){
        $hasil = 'Normal';
    }elseif($nilai>25 AND $nilai<=30){
        $hasil = 'Overweight';
    }else{
        $hasil = 'Obese';
    }
    return $hasil;
}
function kolesterol($nilai) {
    if($nilai<200){
        $hasil = 'Yang diharapkan';
    }elseif($nilai>=200 AND $nilai<=239){
        $hasil = 'Batas tinggi';
    }else{
        $hasil = 'Tinggi';
    }
    return $hasil;
}
function glukosa($nilai,$waktu) {
    if($waktu==1){
        if($nilai<110){
            $hasil = 'Normal';
        }elseif($nilai>=126){
            $hasil = 'Diabetes';
        }elseif($nilai<126){
            $hasil = 'IGT';
        }elseif($nilai>=110 AND $nilai<126){
            $hasil = 'IFG';
        }else{
            $hasil = 'Tidak Terdeteksi';
        }
    }else{
        if($nilai<140){
            $hasil = 'Normal';
        }elseif($nilai>=200){
            $hasil = 'Diabetes';
        }elseif($nilai>=140 AND $nilai<140){
            $hasil = 'IGT';
        }elseif($nilai<200){
            $hasil = 'IFG';
        }
        else{
            $hasil = 'Tidak Terdeteksi';
        }
    }
    return $hasil;
}
function tensibulan($bulan,$ket) {
    $sum = 0;
    $thn = date('Y');
    $db = \Config\Database::connect();
    //ambil data karyawan
    $query = $db->query("SELECT id_ptk FROM t_ptk where status_ptk=1");
    foreach ($query->getResult() as $row) {
        $id_ptk = $row->id_ptk;
        //cek pemeriksaan HSE terakhir ada tidak
        $builder = $db->table('hse');
        $builder->where('id_ptk', $id_ptk);
        $builder->where('MONTH(tgl_periksa)', $bulan);
        $builder->where('YEAR(tgl_periksa)', $thn);
        $all =  $builder->countAllResults();
        if($all>0){
            //ambil data hse
            $query1 = $db->query("SELECT tensi,diastolik FROM hse where id_ptk='$id_ptk' and MONTH(tgl_periksa)=$bulan and YEAR(tgl_periksa)='$thn'");
            $row1 = $query1->getRow();
            $tensi = $row1->tensi;
            $diastolik = $row1->diastolik;
            $hasil = tensi($tensi,$diastolik);
            if($hasil==$ket){
                $sum++;
            }
        }

    }
    $hasil = $sum;

    return $hasil;
}
function kolesterolbulan($bulan,$ket) {
    $sum = 0;
    $thn = date('Y');
    $db = \Config\Database::connect();
    //ambil data karyawan
    $query = $db->query("SELECT id_ptk FROM t_ptk where status_ptk=1");
    foreach ($query->getResult() as $row) {
        $id_ptk = $row->id_ptk;
        //cek pemeriksaan HSE terakhir ada tidak
        $builder = $db->table('hse');
        $builder->where('id_ptk', $id_ptk);
        $builder->where('MONTH(tgl_periksa)', $bulan);
        $builder->where('YEAR(tgl_periksa)', $thn);
        $all =  $builder->countAllResults();
        if($all>0){
            //ambil data hse
            $query1 = $db->query("SELECT kolesterol FROM hse where id_ptk='$id_ptk' and MONTH(tgl_periksa)=$bulan and YEAR(tgl_periksa)='$thn'");
            $row1 = $query1->getRow();
            $kolesterol = $row1->kolesterol;
            $hasil = kolesterol($kolesterol);
            if($hasil==$ket){
                $sum++;
            }
        }

    }
    $hasil = $sum;

    return $hasil;
}
function asamuratbulan($bulan,$ket) {
    $sum = 0;
    $thn = date('Y');
    $db = \Config\Database::connect();
    //ambil data karyawan
    $query = $db->query("SELECT id_ptk,kd_jenis_kelamin FROM t_ptk where status_ptk=1");
    foreach ($query->getResult() as $row) {
        $id_ptk = $row->id_ptk;
        $jk = $row->kd_jenis_kelamin;
        //cek pemeriksaan HSE terakhir ada tidak
        $builder = $db->table('hse');
        $builder->where('id_ptk', $id_ptk);
        $builder->where('MONTH(tgl_periksa)', $bulan);
        $builder->where('YEAR(tgl_periksa)', $thn);
        $all =  $builder->countAllResults();
        if($all>0){
            //ambil data hse
            $query1 = $db->query("SELECT asamurat FROM hse where id_ptk='$id_ptk' and MONTH(tgl_periksa)=$bulan and YEAR(tgl_periksa)='$thn'");
            $row1 = $query1->getRow();
            $asamurat = $row1->asamurat;
            $hasil = asamurat($asamurat,$jk);
            if($hasil==$ket){
                $sum++;
            }
        }

    }
    $hasil = $sum;

    return $hasil;
}
function glukosabulan($bulan,$ket) {
    $sum = 0;
    $thn = date('Y');
    $db = \Config\Database::connect();
    //ambil data karyawan
    $query = $db->query("SELECT id_ptk,kd_jenis_kelamin FROM t_ptk where status_ptk=1");
    foreach ($query->getResult() as $row) {
        $id_ptk = $row->id_ptk;
        $jk = $row->kd_jenis_kelamin;
        //cek pemeriksaan HSE terakhir ada tidak
        $builder = $db->table('hse');
        $builder->where('id_ptk', $id_ptk);
        $builder->where('MONTH(tgl_periksa)', $bulan);
        $builder->where('YEAR(tgl_periksa)', $thn);
        $all =  $builder->countAllResults();
        if($all>0){
            //ambil data hse
            $query1 = $db->query("SELECT gula,waktu FROM hse where id_ptk='$id_ptk' and MONTH(tgl_periksa)=$bulan and YEAR(tgl_periksa)='$thn'");
            $row1 = $query1->getRow();
            $gula = $row1->gula;
            $waktu = $row1->waktu;
            $hasil = glukosa($gula,$waktu);
            if($hasil==$ket){
                $sum++;
            }
        }

    }
    $hasil = $sum;

    return $hasil;
}
function nmdivisi($id) {
    $db = \Config\Database::connect();
    
    if($id>0){
    // nama divisi
    $query = $db->query("SELECT nm_divisi FROM r_divisi
    where id_divisi='$id'");
    $row = $query->getRow();
    $sts = $row->nm_divisi;
    }else{
        $sts = "";
    }
  
    return $sts;
}
function stsdivisispv($id_ptk) {
    $db = \Config\Database::connect();
    $builder = $db->table('t_ptk');
    $builder->join('r_divisi', 'r_divisi.id_divisi = t_ptk.id_divisi');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('sts_spv', 1);
    $all =  $builder->countAllResults();
    if($all>0){
        $sts=1;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function nmspv($id_divisi){
    $db = \Config\Database::connect();
    $builder = $db->table('spv');
    $builder->where('id_divisi', $id_divisi);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama ptk
        $query = $db->query("SELECT nama_ptk FROM spv JOIN t_ptk ON t_ptk.id_ptk = spv.id_ptk where spv.id_divisi='$id_divisi'");
        $row = $query->getRow();
        $sts = $row->nama_ptk;
    }else{
        $sts="";
    }
    
    return $sts;
}
function idptktoiddivisi($id_ptk){
    $db = \Config\Database::connect();
    $builder = $db->table('t_ptk');
    $builder->where('id_ptk', $id_ptk);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama ptk
        $query = $db->query("SELECT id_divisi FROM t_ptk where id_ptk='$id_ptk'");
        $row = $query->getRow();
        $sts = $row->id_divisi;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function cekdokumenfinal($id){
    $db = \Config\Database::connect();
    $query = $db->query("SELECT file FROM arsip where id_arsip='$id'");
    $row = $query->getRow();
    $file= $row->file;
    if(empty($file)){
        $sts = 0;
    }else{
        $sts = 1;
    }
   
    return $sts;
}
function cekdokumenregulasi($id){
    $db = \Config\Database::connect();
    $query = $db->query("SELECT file FROM regulasi where id_regulasi='$id'");
    $row = $query->getRow();
    $file= $row->file;
    if(empty($file)){
        $sts = 0;
    }else{
        $sts = 1;
    }
   
    return $sts;
}
function cekliteratur($id){
    $db = \Config\Database::connect();
    $query = $db->query("SELECT file FROM literatur where id_literatur='$id'");
    $row = $query->getRow();
    $file= $row->file;
    if(empty($file)){
        $sts = 0;
    }else{
        $sts = 1;
    }
   
    return $sts;
}
function jmlkunjungan($id,$jenis){
    $db = \Config\Database::connect();
    $builder = $db->table('kunjungan_arsip');
    $builder->where('id_jenis', $jenis);
    $builder->where('id_arsip', $id);
    $all =  $builder->countAllResults();
    
    return $all;
}
function jmlkunjunganbln($id,$jenis,$bln){
    $db = \Config\Database::connect();
    $builder = $db->table('kunjungan_arsip');
    $builder->where('id_jenis', $jenis);
    $builder->where('id_arsip', $id);
    $builder->where('MONTH(tgl)', $bln);
    $builder->where('YEAR(tgl)', date('Y'));
    $all =  $builder->countAllResults();
    
    return $all;
}
function jmlkunjunganptkbln($id,$jenis,$bln){
    $db = \Config\Database::connect();
    $builder = $db->table('kunjungan_arsip');
    $builder->where('id_jenis', $jenis);
    $builder->where('id_ptk', $id);
    $builder->where('MONTH(tgl)', $bln);
    $builder->where('YEAR(tgl)', date('Y'));
    $all =  $builder->countAllResults();
    
    return $all;
}
function tglterakhirakses($id){
    $db = \Config\Database::connect();
    $query = $db->query("SELECT tgl FROM kunjungan_arsip where id_ptk='$id' order by id_kunjungan Desc");
    $row = $query->getRow();
    $tgl= $row->tgl;
    
    return $tgl;
}
function cekhariliburbersama($tgl){
    $db = \Config\Database::connect();
    $builder = $db->table('libur_besar');
    $builder->where('tgl_libur', $tgl);
    $all =  $builder->countAllResults();
    
    return $all;
}
function shiftjadwal($id_ptk,$tgl) {
    $db = \Config\Database::connect();
    $builder = $db->table('jadwal_absen');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('tgl_jadwal', $tgl);
    $builder->where('id_shift !=', 0);
    $all =  $builder->countAllResults();
    if($all>0){
    //jumlah point
    $query = $db->query("SELECT nm_shift,jadwal_absen.id_shift as id_shift FROM jadwal_absen LEFT JOIN r_shift ON r_shift.id_shift = jadwal_absen.id_shift where id_ptk='$id_ptk' and tgl_jadwal='$tgl'");
    $row = $query->getRow();
    if(($row->id_shift)==99){
        $sts = 99;
    }else{
        $sts = $row->nm_shift;
    }
    
    }else{
        $sts=0;
    }
    return $sts;
}
function shiftjadwalid($id_ptk,$tgl) {
    $db = \Config\Database::connect();
    $builder = $db->table('jadwal_absen');
    $builder->where('id_ptk', $id_ptk);
    $builder->where('tgl_jadwal', $tgl);
    $builder->where('id_shift !=', 0);
    $all =  $builder->countAllResults();
    if($all>0){
    //jumlah point
    $query = $db->query("SELECT id_shift FROM jadwal_absen where id_ptk='$id_ptk' and tgl_jadwal='$tgl'");
    $row = $query->getRow();
    $sts = $row->id_shift;
    }else{
        $sts=0;
    }
    return $sts;
}
function jmlbayarkasbon($id){
    $db = \Config\Database::connect();
    $builder = $db->table('bayar_kasbon');
    $builder->where('id_kasbon_karyawan', $id);
    $all =  $builder->countAllResults();
    
    return $all;
}
function totbayarkasbon($id){
    $db = \Config\Database::connect();
    $builder = $db->table('bayar_kasbon');
    $builder->where('id_kasbon_karyawan', $id);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT sum(nominal_bayar) as total FROM bayar_kasbon where id_kasbon_karyawan='$id'");
        $row = $query->getRow();
        $sts = $row->total;
    }else{
        $sts=0;
    }
    
    return $sts;
}

function cekbayar($id,$bln,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('bayar_kasbon');
    $builder->where('id_kasbon_karyawan', $id);
    $builder->where('MONTH(tgl_bayar)', $bln);
    $builder->where('YEAR(tgl_bayar)', $thn);
    $all =  $builder->countAllResults();
    
    return $all;
}
function nominalbayarkasbon($id,$bln,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('bayar_kasbon');
    $builder->join('kasbon_karyawan', 'kasbon_karyawan.id_kasbon_karyawan = bayar_kasbon.id_kasbon_karyawan');
    $builder->where('kasbon_karyawan.id_ptk', $id);
    $builder->where('MONTH(tgl_bayar)', $bln);
    $builder->where('YEAR(tgl_bayar)', $thn);
    $all =  $builder->countAllResults();
    
    if($all>0){
        //bayar kasbon
         $query = $db->query("SELECT nominal_bayar FROM bayar_kasbon 
         join kasbon_karyawan ON kasbon_karyawan.id_kasbon_karyawan = bayar_kasbon.id_kasbon_karyawan
         where id_ptk='$id' and YEAR(tgl_bayar)='$thn' and MONTH(tgl_bayar)='$bln'");
         $row = $query->getRow();
         $sts = $row->nominal_bayar;
     }else{
         $sts=0;
     }
    return $sts;
}
function totalkasbon($id){
    $db = \Config\Database::connect();
    $builder = $db->table('kasbon_karyawan');
    $builder->where('id_ptk', $id);
    $builder->where('sts_bayarkasbon', NULL);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT nominal_kasbon FROM kasbon_karyawan where id_ptk='$id' and sts_bayarkasbon !=1");
        $row = $query->getRow();
        $sts = $row->nominal_kasbon;
       
    }else{
        $sts=0;
    }
    
    return $sts;
}
function sisakasbon($id){
    $db = \Config\Database::connect();
    $builder = $db->table('kasbon_karyawan');
    $builder->where('id_ptk', $id);
    $builder->where('sts_bayarkasbon', NULL);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT nominal_kasbon,id_kasbon_karyawan FROM kasbon_karyawan where id_ptk='$id' and sts_bayarkasbon is NULL");
        $row = $query->getRow();
        $kasbon = $row->nominal_kasbon;
        $totbayar = totbayarkasbon($row->id_kasbon_karyawan);
        $sts = $kasbon-$totbayar;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function nmkpi($id){
    $db = \Config\Database::connect();
    $builder = $db->table('kpi_kuantitatif');
    $builder->where('id_kpi', $id);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT nm_kpi FROM kpi_kuantitatif where id_kpi='$id'");
        $row = $query->getRow();
        $sts = $row->nm_kpi;
    }else{
        $sts="";
    }
    
    return $sts;
}

function hasilkpikuantitatif($id,$bln){
    $db = \Config\Database::connect();
    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $all =  $builder->countAllResults();
    
    return $all;
}

function stskpikuantitatif($id,$bln){
    $db = \Config\Database::connect();
    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $builder->where('sts', 1);
    $all =  $builder->countAllResults();
    
    return $all;
}

function nilaihasilkpikuantitatif($id,$bln,$idkpi){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('id_kpi', $idkpi);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $all =  $builder->countAllResults(false);

    if($all>0){
        //nama pegawai
         $query = $db->query("SELECT isian FROM  hasil_kpi_kuantitatif where id_kpi='$idkpi' and bln='$bln' and thn='$thn' and id_ptk ='$id'");
         $row = $query->getRow();
         $nilai = $row->isian;
     }else{
         $nilai="";
     }
    
    return $nilai;
}

function nilaihasilkpikuantitatifthn($id, $bln, $thn, $idkpi)
{
    $db = \Config\Database::connect();

    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('id_kpi', $idkpi);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);

    $all = $builder->countAllResults(false);

    if ($all > 0) {
        $query = $db->query("
            SELECT isian 
            FROM hasil_kpi_kuantitatif 
            WHERE id_ptk = '$id'
              AND id_kpi = '$idkpi'
              AND bln = '$bln'
              AND thn = '$thn'
            LIMIT 1
        ");
        $row = $query->getRow();
        $nilai = $row ? $row->isian : "";
    } else {
        $nilai = "";
    }

    return $nilai;
}


function nilaikpikehdairan($id){
    $db = \Config\Database::connect();
    $builder = $db->table('kpi_kehadiran');
    $builder->where('id_kpi', $id);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT nilai FROM kpi_kehadiran where id_kpi='$id'");
        $row = $query->getRow();
        $sts = $row->nilai;
    }else{
        $sts=0;
    }
    
    return $sts;
}

function ambilnilaikuantitatif($id,$isian){
    $db = \Config\Database::connect();
    $builder = $db->table('skala');
    $builder->where('id_kpi', $id);
    $all =  $builder->countAllResults(false);
    $query = $builder->get();
    if($all>0){
        foreach ($query->getResult() as $row) {
            $range1 = $row->range1;
            $range2 = $row->range2;
            $nilai = $row->nilai;
            if($isian>=$range1 AND $isian<=$range2){
                $hasil[] = $nilai;
            }else{
                $hasil[] = 0;
            }
        }
        $sts = array_sum($hasil);
    }else{
        $sts=0;
    }
    
    return $sts;
}

function jmlmasterkpikuantitatif($id){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('kpi_kuantitatif');
    $builder->where('id_divisi', $id);
    $all =  $builder->countAllResults(false);
    
    return $all;
}

function jmlmasterkpikuantitatifthn($id_divisi, $thn)
{
    $db = \Config\Database::connect();

    $builder = $db->table('kpi_kuantitatif');
    $builder->where('id_divisi', $id_divisi);

    // kalau tabel punya kolom tahun
    if ($db->fieldExists('thn', 'kpi_kuantitatif')) {
        $builder->where('thn', $thn);
    }

    return $builder->countAllResults();
}


function jmlkpikuantitatif($id,$bln){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $all =  $builder->countAllResults(false);
    
    return $all;
}

function jmlkpikuantitatifthn($id, $bln, $thn)
{
    $db = \Config\Database::connect();

    return $db->table('hasil_kpi_kuantitatif')
        ->select('COUNT(DISTINCT id_kpi) AS total')
        ->where('id_ptk', $id)
        ->where('bln', $bln)
        ->where('thn', $thn)
        ->get()
        ->getRow()
        ->total ?? 0;
}


function nilaikpikuantitatif($id,$bln){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $all =  $builder->countAllResults(false);
    $query = $builder->get();
    if($all>0){
        foreach ($query->getResult() as $row) {
            $isian = $row->isian;
            $id_kpi = $row->id_kpi;
            $hasil[] = ambilnilaikuantitatif($id_kpi,$isian);
           
        }
        $sts = array_sum($hasil);
    }else{
        $sts=0;
    }
    
    return $sts;
}

function nilaikpikuantitatifthn($id, $bln, $thn)
{
    $db = \Config\Database::connect();

    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);

    $all = $builder->countAllResults(false);
    $query = $builder->get();

    if ($all > 0) {
        $hasil = [];

        foreach ($query->getResult() as $row) {
            $isian  = $row->isian;
            $id_kpi = $row->id_kpi;

            // ambil nilai KPI dari master
            $hasil[] = ambilnilaikuantitatif($id_kpi, $isian);
        }

        $sts = array_sum($hasil);
    } else {
        $sts = 0;
    }

    return $sts;
}

function tglentrikpikuantitatif($id, $bln){
    $db = \Config\Database::connect();
    $thn = date('Y');

    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $builder->orderBy('tgl_entri', 'DESC');
    $builder->limit(1);
    $query = $builder->get();

    if ($query->getNumRows() > 0) {
        $tgl = $query->getRow()->tgl_entri;
        if ($tgl && $tgl != '0000-00-00') {
            return date('d-m-Y', strtotime($tgl));
        } else {
            return "-";
        }
    } else {
        return "-";
    }
}

function tglentrikpikuantitatifthn($id, $bln, $thn)
{
    $db = \Config\Database::connect();

    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $builder->orderBy('tgl_entri', 'DESC');
    $builder->limit(1);

    $query = $builder->get();

    if ($query->getNumRows() > 0) {
        $tgl = $query->getRow()->tgl_entri;

        if ($tgl && $tgl != '0000-00-00') {
            return date('d-m-Y', strtotime($tgl));
        } else {
            return "-";
        }
    } else {
        return "-";
    }
}


function tglnilaikpikuantitatif($id, $bln){
    $db = \Config\Database::connect();
    $thn = date('Y');

    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $builder->orderBy('tgl_nilai', 'DESC');
    $builder->limit(1);
    $query = $builder->get();

    if ($query->getNumRows() > 0) {
        $tgl = $query->getRow()->tgl_nilai;
        if ($tgl && $tgl != '0000-00-00') {
            return date('d-m-Y', strtotime($tgl));
        } else {
            return "-";
        }
    } else {
        return "-";
    }
}

function tglnilaikpikuantitatifthn($id, $bln, $thn)
{
    $db = \Config\Database::connect();

    $builder = $db->table('hasil_kpi_kuantitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $builder->orderBy('tgl_nilai', 'DESC');
    $builder->limit(1);

    $query = $builder->get();

    if ($query->getNumRows() > 0) {
        $tgl = $query->getRow()->tgl_nilai;

        if ($tgl && $tgl != '0000-00-00') {
            return date('d-m-Y', strtotime($tgl));
        } else {
            return "-";
        }
    } else {
        return "-";
    }
}


function nilaikpikualitatif($id,$bln,$id_kpi){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('hasil_kpi_kualitatif');
    $builder->where('id_kpi', $id_kpi);
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT nilai FROM hasil_kpi_kualitatif where id_kpi='$id_kpi' and id_ptk='$id' and bln='$bln' and thn='$thn'");
        $row = $query->getRow();
        $sts = $row->nilai;
    }else{
        $sts=0;
    }
    
    return $sts;
}

function nilaikpikualitatifthn($id, $bln, $thn, $id_kpi)
{
    $db = \Config\Database::connect();

    $builder = $db->table('hasil_kpi_kualitatif');
    $builder->where('id_kpi', $id_kpi);
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', $thn);

    $all = $builder->countAllResults();

    if ($all > 0) {
        $query = $db->query("
            SELECT nilai 
            FROM hasil_kpi_kualitatif 
            WHERE id_kpi='$id_kpi' 
              AND id_ptk='$id' 
              AND bln='$bln' 
              AND thn='$thn'
            LIMIT 1
        ");
        $row = $query->getRow();
        $sts = $row->nilai ?? 0;
    } else {
        $sts = 0;
    }

    return $sts;
}


function jmlmasterkpikualitatif(){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('kpi_kualitatif');
  
    $all =  $builder->countAllResults(false);
    
    return $all;
}

function jmlmasterkpikualitatifthn($thn)
{
    $db = \Config\Database::connect();

    // Jika tabel kpi_kualitatif punya kolom thn
    if ($db->fieldExists('thn', 'kpi_kualitatif')) {
        $row = $db->table('kpi_kualitatif')
            ->select('COUNT(DISTINCT id_kpi) AS total')
            ->where('thn', $thn)
            ->get()
            ->getRow();
    } else {
        // Kalau tidak ada kolom tahun, hitung semua KPI unik
        $row = $db->table('kpi_kualitatif')
            ->select('COUNT(DISTINCT id_kpi) AS total')
            ->get()
            ->getRow();
    }

    return $row ? $row->total : 0;
}


function jmlmasterkpikehadiran(){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('kpi_kehadiran');
  
    $all =  $builder->countAllResults(false);
    
    return $all;
}

function jmlkpikualitatif($id,$bln){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('hasil_kpi_kualitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $all =  $builder->countAllResults(false);
    
    return $all;
}

function jmlkpikualitatifthn($id, $bln, $thn)
{
    $db = \Config\Database::connect();

    return $db->table('hasil_kpi_kualitatif')
        ->select('COUNT(DISTINCT id_kpi) AS total')
        ->where('id_ptk', $id)
        ->where('bln', $bln)
        ->where('thn', $thn)
        ->get()
        ->getRow()
        ->total ?? 0;
}


function totnilaikpikualitatif($id,$bln){
    $db = \Config\Database::connect();
    $thn = date('Y');
    $builder = $db->table('hasil_kpi_kualitatif');
    $builder->where('id_ptk', $id);
    $builder->where('bln', $bln);
    $builder->where('thn', date('Y'));
    $all =  $builder->countAllResults(false);
   
    if($all>0){
       //cek nilai
       $query = $db->query("SELECT sum(nilai) as nilai FROM hasil_kpi_kualitatif where id_ptk='$id' and bln='$bln' and thn='$thn'");
       $row = $query->getRow();
       $sts = $row->nilai;
    }else{
        $sts=0;
    }
    
    return $sts;
}

function totnilaikpikualitatifthn($id, $bln, $thn)
{
    $db = \Config\Database::connect();

    $query = $db->query("
        SELECT SUM(x.nilai) AS total
        FROM (
            SELECT id_kpi, MAX(nilai) AS nilai
            FROM hasil_kpi_kualitatif
            WHERE id_ptk = '$id'
              AND bln = '$bln'
              AND thn = '$thn'
            GROUP BY id_kpi
        ) x
    ");

    $row = $query->getRow();
    return $row ? $row->total : 0;
}


function nominaljenisbonus($id) {
    $db = \Config\Database::connect();
    
    // jam masuk
    $query = $db->query("SELECT nominal_jenis_bonus FROM r_bonus
    where id_jenis_bonus='$id'");
    $row = $query->getRow();
    $sts = $row->nominal_jenis_bonus;
  
    return $sts;
}

function mastergajitransport($id,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('master_gaji');
    $builder->where('id_ptk', $id);
    $builder->where('tahun', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT transport FROM master_gaji where id_ptk='$id' and tahun='$thn'");
        $row = $query->getRow();
        $sts = $row->transport;
    }else{
        $sts=0;
    }
    
    return $sts;
}


function cekmastergaji($id,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('master_gaji');
    $builder->where('id_ptk', $id);
    $builder->where('tahun', $thn);
    
    $all =  $builder->countAllResults();
    
    return $all;
}
function mastergajipokok($id,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('master_gaji');
    $builder->where('id_ptk', $id);
    $builder->where('tahun', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT gaji_pokok FROM master_gaji where id_ptk='$id' and tahun='$thn'");
        $row = $query->getRow();
        $sts = $row->gaji_pokok;
       
    }else{
        $sts=0;
    }
    
    return $sts;
}
function mastergajijabatan($id,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('master_gaji');
    $builder->where('id_ptk', $id);
    $builder->where('tahun', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT jabatan FROM master_gaji where id_ptk='$id' and tahun='$thn'");
        $row = $query->getRow();
        $sts = $row->jabatan;
    }else{
        $sts=0;
    }
    
    return $sts;
}
function mastergajikinerja($id,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('master_gaji');
    $builder->where('id_ptk', $id);
    $builder->where('tahun', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT kinerja FROM master_gaji where id_ptk='$id' and tahun='$thn'");
        $row = $query->getRow();
        $sts = $row->kinerja;
    }else{
        $sts=0;
    }
    
    return $sts;
}

function mastergajikomunikasi($id,$thn){
    $db = \Config\Database::connect();
    $builder = $db->table('master_gaji');
    $builder->where('id_ptk', $id);
    $builder->where('tahun', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //nama kasbon
        $query = $db->query("SELECT komunikasi FROM master_gaji where id_ptk='$id' and tahun='$thn'");
        $row = $query->getRow();
        $sts = $row->komunikasi;
    }else{
        $sts=0;
    }
    
    return $sts;
}

function totgajidebit($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();

    // ambil gaji pokok
    $gajiPokok = mastergajipokok($id_ptk, date('Y'));

    // ambil semua kategori debit
    $builder = $db->table('r_kat_gaji');
    $builder->where('jns_gaji', 1);
    $kategori = $builder->get()->getResult();

    $total = 0;

    foreach ($kategori as $kat) {

        // ==========================
        // STS NORMAL = 1 (MANUAL)
        // ==========================
        if ($kat->sts_normal == 1) {

            $q = $db->table('gaji')
                ->selectSum('nominal')
                ->where([
                    'id_ptk'      => $id_ptk,
                    'bln'         => $bln,
                    'thn'         => $thn,
                    'id_kat_gaji' => $kat->id_kat_gaji
                ])
                ->get()
                ->getRow();

            $total += ($q->nominal ?? 0);
        }

        // ==========================
        // STS NORMAL = 2 (OTOMATIS)
        // ==========================
        elseif ($kat->sts_normal == 2) {

            $total += ($gajiPokok * $kat->prosentase) / 100;
        }
    }

    return $total;
}

function totgajikredit($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();

    // ambil gaji pokok sesuai tahun gaji
    $gajiPokok = mastergajipokok($id_ptk, $thn);

    // ambil semua kategori kredit (pengurangan)
    $builder = $db->table('r_kat_gaji');
    $builder->where('jns_gaji', 2);
    $kategori = $builder->get()->getResult();

    $total = 0;

    foreach ($kategori as $kat) {

        // ==========================
        // STS NORMAL = 1 (MANUAL)
        // ==========================
        if ($kat->sts_normal == 1) {

            $q = $db->table('gaji')
                ->selectSum('nominal')
                ->where([
                    'id_ptk'      => $id_ptk,
                    'bln'         => $bln,
                    'thn'         => $thn,
                    'id_kat_gaji' => $kat->id_kat_gaji
                ])
                ->get()
                ->getRow();

            $total += ($q->nominal ?? 0);
        }

        // ==========================
        // STS NORMAL = 2 (OTOMATIS)
        // ==========================
        elseif ($kat->sts_normal == 2) {

            $total += ($gajiPokok * $kat->prosentase) / 100;
        }
    }

    return $total;
}
function potonganumharian($jam_masuk){
    $db = \Config\Database::connect();
    //ambil data potongan
    $query = $db->query("SELECT * FROM potong_uangmakan");
    foreach ($query->getResult() as $row) {
        $jam1 = $row->jam1;
        $jam2 = $row->jam2;
        $nominal = $row->nominal;
        if($jam_masuk>$jam1 AND $jam_masuk<$jam2){
            $jum_pot[] = $nominal;
        }else{
            $jum_pot[] = 0;
        }
     
    }
    $tot_um = array_sum($jum_pot);
    return $tot_um;
}
function potonganumbln($id_ptk,$bln) {
    //cek apakah ada absen masuk
    $db = \Config\Database::connect();
    $thn = date('Y');
	$builder = $db->table('tweb_pegawai_hadir');
    $builder->where('ID_PEGAWAI', $id_ptk);
    $builder->where('STATUS', 0);
    $builder->where('MONTH(TANGGAL)', $bln);
    $builder->where('YEAR(TANGGAL)', $thn);
    $all =  $builder->countAllResults();
    if($all>0){
        //ambil jam masuk
        $query = $db->query("SELECT JAM FROM tweb_pegawai_hadir 
        where ID_PEGAWAI='$id_ptk' and MONTH(TANGGAL)='$bln' and YEAR(TANGGAL)='$thn' and STATUS=0");
        foreach ($query->getResult() as $row) {
            $jam_masuk = $row->JAM;
            //ambil data potongan
            $query_pot = $db->query("SELECT * FROM potong_uangmakan");
            foreach ($query_pot->getResult() as $row_pot) {
                $jam1 = $row_pot->jam1;
                $jam2 = $row_pot->jam2;
                $nominal = $row_pot->nominal;
                if($jam_masuk>$jam1 AND $jam_masuk<$jam2){
                    $jum_pot[] = $nominal;
                }else{
                    $jum_pot[] = 0;
                }
            
            }
        }
        $tot_um = array_sum($jum_pot);
    }else{
        $tot_um = 0;
    }
    return $tot_um;
}
function nmlapangan($id){
    $db = \Config\Database::connect();
    $builder = $db->table('lapangan');
    $builder->where('id_lapangan', $id);
    $all =  $builder->countAllResults();
    if($all>0){
       //nama pegawai
        $query = $db->query("SELECT nm_lapangan FROM lapangan where id_lapangan='$id'");
        $row = $query->getRow();
        $sts = $row->nm_lapangan;
    }else{
        $sts="";
    }
    
    return $sts;
}

function sts_normal($kode){
    if($kode==1){
        echo "Manual";
    }elseif($kode==2){
        echo "Otomatis";
    }
}

function rupiah2($angka){
	
	$hasil_rupiah = "" . number_format($angka,2,',','.');
	return $hasil_rupiah;
}


function totalMenitTerlambat($id_ptk, $bulan)
{
    $db = \Config\Database::connect();
    $total_menit = 0;
    $thn=date('Y');

    $absensi = $db->table('tweb_pegawai_hadir')
                  ->select('TANGGAL, JAM')
                  ->where('ID_PEGAWAI', $id_ptk)
                  ->where('STATUS', 0)
                  ->like('TANGGAL', $bulan, $thn)
                  ->get()->getResultArray();

    foreach ($absensi as $row) {
        $tgl = $row['TANGGAL'];

        $id_shift = stsshift($id_ptk);
        if($id_shift == 1){
            $query = $db->query("SELECT jam_masuk FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift WHERE id_ptk='$id_ptk'");
            $shift = $query->getRow();
            $jam_masuk_seharusnya = $shift->jam_masuk ?? '00:00:00';
        } else {
            $hari = hari_indonesia($tgl);
            $query = $db->query("SELECT jammasuk FROM r_hari WHERE nm_hari='$hari'");
            $hari_data = $query->getRow();
            $jam_masuk_seharusnya = $hari_data->jammasuk ?? '00:00:00';
        }

        if(strtotime($row['JAM']) > strtotime($jam_masuk_seharusnya)){
            $diff = strtotime($row['JAM']) - strtotime($jam_masuk_seharusnya);
            $menit_telat = floor($diff / 60);
            $total_menit += $menit_telat;
        }
    }

    return $total_menit;
}

function totalMenitTerlambatBlThn($id_ptk, $bulan, $tahun)
{
    $db = \Config\Database::connect();
    $total_menit = 0;

    $absensi = $db->table('tweb_pegawai_hadir')
        ->select('TANGGAL, JAM')
        ->where('ID_PEGAWAI', $id_ptk)
        ->where('STATUS', 0)
        ->where('MONTH(TANGGAL)', $bulan)
        ->where('YEAR(TANGGAL)', $tahun)
        ->get()
        ->getResultArray();

    foreach ($absensi as $row) {
        $tgl = $row['TANGGAL'];

        // Ambil jam masuk sesuai shift / hari
        $id_shift = stsshift($id_ptk);
        if ($id_shift == 1) {
            $query = $db->query("
                SELECT jam_masuk 
                FROM t_anggota_shift 
                JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift 
                WHERE id_ptk='$id_ptk'
            ");
            $shift = $query->getRow();
            $jam_masuk_seharusnya = $shift->jam_masuk ?? '00:00:00';
        } else {
            $hari = hari_indonesia($tgl);
            $query = $db->query("SELECT jammasuk FROM r_hari WHERE nm_hari='$hari'");
            $hari_data = $query->getRow();
            $jam_masuk_seharusnya = $hari_data->jammasuk ?? '00:00:00';
        }

        // Hitung menit keterlambatan
        if (strtotime($row['JAM']) > strtotime($jam_masuk_seharusnya)) {
            $diff = strtotime($row['JAM']) - strtotime($jam_masuk_seharusnya);
            $menit_telat = floor($diff / 60);
            $total_menit += $menit_telat;
        }
    }

    return $total_menit;
}

function totalMenitTerlambatPertanggal($id_ptk, $start_date = null, $end_date = null)
{
    $db = \Config\Database::connect();
    $total_menit = 0;

    $builder = $db->table('tweb_pegawai_hadir')
                  ->select('TANGGAL, JAM')
                  ->where('ID_PEGAWAI', $id_ptk)
                  ->where('STATUS', 0);

    // filter jika ada tanggal
    if ($start_date && $end_date) {
        $builder->where("TANGGAL BETWEEN '$start_date' AND '$end_date'");
    }

    $absensi = $builder->get()->getResultArray();

    foreach ($absensi as $row) {
        $tgl = $row['TANGGAL'];

        $id_shift = stsshift($id_ptk);
        if ($id_shift == 1) {
            $query = $db->query("SELECT jam_masuk 
                                 FROM t_anggota_shift 
                                 JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift 
                                 WHERE id_ptk='$id_ptk'");
            $shift = $query->getRow();
            $jam_masuk_seharusnya = $shift->jam_masuk ?? '00:00:00';
        } else {
            $hari = hari_indonesia($tgl);
            $query = $db->query("SELECT jammasuk 
                                 FROM r_hari 
                                 WHERE nm_hari='$hari'");
            $hari_data = $query->getRow();
            $jam_masuk_seharusnya = $hari_data->jammasuk ?? '00:00:00';
        }

        if (strtotime($row['JAM']) > strtotime($jam_masuk_seharusnya)) {
            $diff = strtotime($row['JAM']) - strtotime($jam_masuk_seharusnya);
            $menit_telat = floor($diff / 60);
            $total_menit += $menit_telat;
        }
    }

    return $total_menit;
}


function nmcabang($id_ptk)
{
    $db = \Config\Database::connect();

    $builder = $db->table('t_ptk');
    $builder->where('id_ptk', $id_ptk);
    $all = $builder->countAllResults();

    if ($all > 0) {

        $query = $db->query("
            SELECT c.nama_cabang
            FROM t_ptk p
            LEFT JOIN cabang c ON c.id = p.id_cabang
            WHERE p.id_ptk = '$id_ptk'
        ");

        $row = $query->getRow();
        $sts = $row->nama_cabang ?? '';

    } else {
        $sts = '';
    }

    return $sts;
}

function nilaikpikuantitatif_berbobot($id_ptk, $bln)
{
    $db  = \Config\Database::connect();
    $thn = date('Y');

    $builder = $db->table('hasil_kpi_kuantitatif h');
    $builder->select('h.id_kpi, h.isian, k.bobot');
    $builder->join('kpi_kuantitatif k', 'k.id_kpi = h.id_kpi', 'left');
    $builder->where('h.id_ptk', $id_ptk);
    $builder->where('h.bln', $bln);
    $builder->where('h.thn', $thn);

    $query = $builder->get();

    if ($query->getNumRows() == 0) {
        return 0;
    }

    $total = 0;

    foreach ($query->getResult() as $row) {

        // nilai mentah KPI
        $nilai = ambilnilaikuantitatif($row->id_kpi, $row->isian);

        // bobot persen → desimal
        $bobot = ($row->bobot ?? 0) / 100;

        // nilai berbobot
        $total += $nilai * $bobot;
    }

    return round($total, 2); // biar rapi
}

function nilaikpikuantitatif_berbobotthn($id_ptk, $bln, $thn)
{
    $db = \Config\Database::connect();

    $builder = $db->table('hasil_kpi_kuantitatif h');
    $builder->select('h.id_kpi, h.isian, k.bobot');
    $builder->join('kpi_kuantitatif k', 'k.id_kpi = h.id_kpi', 'left');
    $builder->where('h.id_ptk', $id_ptk);
    $builder->where('h.bln', $bln);
    $builder->where('h.thn', $thn);

    $query = $builder->get();

    if ($query->getNumRows() == 0) {
        return 0;
    }

    $total = 0;

    foreach ($query->getResult() as $row) {
        // nilai mentah KPI
        $nilai = ambilnilaikuantitatif($row->id_kpi, $row->isian);

        // bobot persen → desimal
        $bobot = ($row->bobot ?? 0) / 100;

        // nilai berbobot
        $total += $nilai * $bobot;
    }

    return round($total, 2);
}

function hitungKonsumsibulan($id, $totalhadir, $tahun) {
    $db = \Config\Database::connect();

    // Ambil nilai konsumsi/transport dasar
    $konsumsi = mastergajitransport($id, $tahun);

    // Hitung konsumsi
    $totalKonsumsi = $totalhadir * $konsumsi;

    return round($totalKonsumsi);
}

function hitungTransportasibulan($id, $totalhadir,$tahun) {
    $db = \Config\Database::connect();

    // Ambil nilai transportasi/komunikasi dasar
    $transportasi = mastergajikomunikasi($id, $tahun);

   

    // Hitung transportasi
    $totalTransportasi = $totalhadir * $transportasi;

    return round($totalTransportasi);
}
