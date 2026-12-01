<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Cpanel extends Controller
{
    public function index()
    {
        //ambil logo
        $db = \Config\Database::connect();
        $query = $db->query("SELECT logo FROM t_setting_aplikasi");
        $row = $query->getRow();

       $data = array(
           'getLogo' => $row->logo
       );

        echo view('index/sidebar_login');
        echo view('index/navbar_login', $data);
        echo view('index/footer_login');
    }
    
    public function process()
    {
        
        $db = \Config\Database::connect();
       
        $email = $this->request->getVar('email');
        $pass = $this->request->getVar('password');

        $builder = $db->table('t_user');
        $builder -> where('username', $email);
        $query =  $builder->get();
        $user = $query->getRow();
        if($user){
            if (password_verify($pass, $user->password)) {
                session()->set([
                    'username' => $user->username,
                    'id_user' => $user->id_user,
                    'nama' => $user->nama,
                    'level' => $user->level,
                    'id_cabang'  => 0,
                    'logged_in' => true
                    
                ]);
                return redirect()->to(base_url('Home'));
                
            } else {
                session()->setFlashdata('errorpass', 'Password Salah');
                return redirect()->back();
            }
        }else{
            $builder_ptk = $db->table('t_ptk');
            $builder_ptk -> where('nip', $email);
            $query_ptk =  $builder_ptk->get();
            $user_ptk = $query_ptk->getRow();
            
            if($user_ptk){
                $id_ptk = $user_ptk->id_ptk;

                if (password_verify($pass, $user_ptk->password)) {
                    session()->set([
                        'username' => $user_ptk->nip,
                        'id_user' => $user_ptk->id_ptk,
                        'id_jenis' => $user_ptk->id_jenis_ptk,
                        'nama' => $user_ptk->nama_ptk,
                        'level' => 2, 
                        'id_cabang'  => $user_ptk->id_cabang,
                        'logged_in' => true
                        
                    ]);

                    return redirect()->to(base_url('Home'));
                } else {
                    session()->setFlashdata('errorpass', 'Password Salah');
                    return redirect()->back();
                }
            }else{
                session()->setFlashdata('error', 'Username Tidak Terdaftar');
                return redirect()->back();
            }
            
        }
        
    }
    
    function logout()
    {
        session()->destroy();
        return redirect()->to('Cpanel');
    }
    
}
