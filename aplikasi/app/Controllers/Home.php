<?php

namespace App\Controllers;
use App\Models\Point_model;
use App\Models\Absensi_model;
use App\Models\Totalpoint_model;
use CodeIgniter\Database\BaseBuilder;

use CodeIgniter\Controller;

class Home extends Controller
{ 
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Point_model;
        $m_absensi = new Absensi_model;
        $m_totalpoint = new Totalpoint_model;

        $bln = date('m');
        $thn = date('Y');
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Dashboard',
            'nav1' => 'Home'
        );
   
        $data = array(
            'getPointdosen' => $model->getPointdosen(),
            'getAbsensi' => $m_absensi->getAbsensi(date('Y-m-d')),
            'getPointkaryawan' => $model->getPointkaryawan(),
            'getTotalpoint' => $m_totalpoint->getTotalpoint($bln, $thn),
            'idPtk' => session()->get('id_user')
        );
    
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        if((session()->get('level'))==1 || (session()->get('level'))==6){
            echo view('home/home_admin', $data);
           
        }else{
            echo view('home/homeuser', $data);
            
        }
        echo view('index/footer');
         
    }
 
    public function calender()
    {
       
  
        echo view('index/calender');
        
    }
}
