<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'login'
        ];
        return view('login_page', $data);
    }

    function auth()
    {
        $d_email = 'user@example.com';
        $d_password = '123';
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if($d_email == $email && $d_password == $password){
            $datauser = [
                'user_id' => 1,
                'email' => $email,
                'isloged_in' => true
            ];
            session()->set($datauser);
            return redirect()->to('/');
        } else {
            echo "User Not Found";
        }
    }

    function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
