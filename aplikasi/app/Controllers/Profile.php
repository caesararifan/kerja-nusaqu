<?php

namespace App\Controllers;
use App\Models\Pegawai_model;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;
use CodeIgniter\Controller;
 
class Profile extends Controller
{
    public function index()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $writer = new PngWriter();
        $id = session()->get('id_user');
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Profile',
            'nav1' => 'Profile'
        );
       
        $data = array(
            'getPegawai' => $model->getPegawaidetail($id)
        );
        
        echo view('index/sidebar');
        echo view('func');
        echo view('index/navbar',  $datanav);
        echo view('master/profile', $data);
        echo view('index/footer');
    }
    public function update()
    {
        $model = new Pegawai_model;
        $id = $this->request->getPost('id');
        if($this->request->getFile('file')->isValid()){
            $file = $this->request->getFile('file');
            $fileName = $file->getRandomName();
            $data = array(
                'nip' => $this->request->getPost('nip'),
                'nik' => $this->request->getPost('nik'),
                'nama_ptk' => $this->request->getPost('nama'),
                'no_hp' => $this->request->getPost('hp'),
                'alamat' => $this->request->getPost('alamat'),
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir'),
                'photo' => $fileName
            );
            $file->move('image/', $fileName);
        }else{
            $data = array(
                'nip' => $this->request->getPost('nip'),
                'nik' => $this->request->getPost('nik'),
                'nama_ptk' => $this->request->getPost('nama'),
                'no_hp' => $this->request->getPost('hp'),
                'alamat' => $this->request->getPost('alamat'),
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tgl_lahir' => $this->request->getPost('tgl_lahir')
            );
        }
        
       
        //update data
        $success = $model->editPegawai($data, $id);
        if($success){
            session()->setFlashdata('success','Diupdate');
            return redirect()->to('/Profile');
        }else{
            session()->setFlashdata('error','Diupdate');
            return redirect()->to('/Profile');
        }
    }
    public function updatepassword()
    {
        $model = new Pegawai_model;
        $id = $this->request->getPost('id');
        $pass1=$this->request->getPost('password1');
        $pass2=$this->request->getPost('password2');

        if($pass1==$pass2)
        {
            $data = array(
                'password' => password_hash($pass1,PASSWORD_DEFAULT)
            );

            //update data
            $success = $model->editPegawai($data, $id);
            if($success){
                session()->setFlashdata('successpass','Diupdate');
                return redirect()->to('/Profile');
            }else{
                session()->setFlashdata('errorpass','Diupdate');
                return redirect()->to('/Profile');
            }
        }else
        {
            session()->setFlashdata('errorpass','Diupadete, terdeteksi password tidak sama');
            return redirect()->to('/Profile');
        }
    }
    public function printidcard()
    {
        if(empty(session()->get('logged_in'))) {
            return redirect()->to('Cpanel');
        }
        $model = new Pegawai_model;
        $writer = new PngWriter();
        $id = session()->get('id_user');
        
        $datanav = array(
            'nama' => session()->get('nama'),
            'title' => 'Data Profile',
            'nav1' => 'Profile'
        );
        //cek data karyawan
        $db = \Config\Database::connect();
        $query = $db->query("SELECT nomor_absensi FROM t_ptk where id_ptk='$id'");
        $row = $query->getRow();
        $noabs = $row->nomor_absensi;

        // Create QR code
        $qrCode = QrCode::create($noabs)
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(new ErrorCorrectionLevelLow())
            ->setSize(100)
            ->setMargin(10)
            ->setRoundBlockSizeMode(new RoundBlockSizeModeMargin())
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));

        // Create generic logo
        $logo = Logo::create( FCPATH .'logo.png')
            ->setResizeToWidth(0);

        // Create generic label
        $label = Label::create('')
            ->setTextColor(new Color(255, 0, 0));

        $result = $writer->write($qrCode, $logo, $label);
        
        $dataUri = $result->getDataUri();
  
        $data = array(
            'getPegawai' => $model->getPegawaidetail($id),
            'getUri' => $dataUri
        );
        
       
        echo view('func');
        echo view('print/idcard', $data);
    }
}
