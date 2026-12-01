<?php

namespace App\Controllers;
use App\Models\Pegawai_model;
use App\Models\Jenisketenagaan_model;

use CodeIgniter\Controller;

class Import extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $m_jenis = new Jenisketenagaan_model;
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Import Data Pegawai',
            'nav' => 'Import'
        );

        $data = array(
            'getJenis' => $m_jenis->getJenis()
        );

        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/import', $data);
        echo view('index/footer');
    }
   
    public function add()
    {
        
        $model = new Pegawai_model;

        $file_excel = $this->request->getFile('file');
		$ext = $file_excel->getClientExtension();
		if($ext == 'xls') {
			$render = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
		} else {
			$render = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
		}
		$spreadsheet = $render->load($file_excel);
	
		$data = $spreadsheet->getActiveSheet()->toArray();
		foreach($data as $x => $row) {
			if ($x == 0) {
				continue;
			}
				
				$nip = $row[0];
	
				$db = \Config\Database::connect();
				$ceknip = $db->table('t_ptk')->getWhere(['nip'=>$nip])->getResult();

                $simpandata = [
					'nip' => $row[0],
                    'nik' => $row[1],
                    'nama_ptk'=> $row[2],
                    'nama_panggilan'=> $row[3],
                    'kd_jenis_kelamin'=> $row[4],
                    'id_jenis_ptk'=> $row[5],
                    'id_divisi'=> $row[6],
                    'alamat'=> $row[7],
                    'alamat_domisili'=> $row[8],
                    'no_bpjs_ketenagakerjaan'=> $row[9],
                    'no_bpjs_kesehatan'=> $row[10],
                    'gol_darah'=> $row[11],
                    'no_hp'=> $row[12],
                    'tempat_lahir'=> $row[13],
                    'tgl_lahir'=> $row[14],
                    'tgl_join'=> $row[15],
                    'batas_cuti'=> $row[16],
                    'status_ptk'=> 1,
                    'password'=> password_hash(123,PASSWORD_DEFAULT)
				];

				if(count($ceknip) > 0) {
					$success = $model->editPegawainip($simpandata, $nip);
				} else {
				    $success = $model->savePegawai($simpandata);
			    }
		}
        if($success){
            session()->setFlashdata('success','Import');
            return redirect()->to('/Import');
        }else{
                session()->setFlashdata('error','Import');
                return redirect()->to('/Import');
        }
		
    }
    
}
