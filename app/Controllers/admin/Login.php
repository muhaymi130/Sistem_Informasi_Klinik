<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\DataAdmin;
use App\RCore\Setting;

class Login extends BaseController
{
    public function index()
    {
        if ($this->request->getPost() == null) {
            return view('tmp/superial/login');
        }

        $username = $this->request->getPostGet('username');
        $password = $this->request->getPostGet('password');

        // Validasi input kosong
        if (empty($username) || empty($password)) {
            session()->setFlashdata('error', 'Username dan password tidak boleh kosong.');
            return redirect()->to(route_to('admin.login'))->withInput();
        }

        $session = session();
        $model = new DataAdmin();
        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            $verify_pass = $this->password_sama($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'admin_id' => $data['id_admin'],
                    'username' => $data['username'],
                    'role' => 'admin',
                    'admin_logged_in' => true,
                ];
                $session->set($ses_data);
                return redirect()->to(route_to('admin.home'));
            } else {
                session()->setFlashdata('error', 'Password salah');
                return redirect()->to(route_to('admin.login'))->withInput();
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to(route_to('admin.login'))->withInput();
        }
    }

    public function password_sama($password, $pass)
    {
        return md5($password) == $pass;
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url(route_to('admin.login')));
    }
}
