<?php

namespace App\Controllers\petugas;

use App\Controllers\BaseController;
use App\Models\DataPetugas;
use App\RCore\Setting;

class Login extends BaseController
{
    public function index()
    {
        if ($this->request->getPost() == null) {
            return view("tmp/superial_petugas/login");
        }

        $username = $this->request->getPostGet('username');
        $password = $this->request->getPostGet('password');

        // Validasi jika username atau password kosong
        if (empty($username) || empty($password)) {
            session()->setFlashdata('error', 'Username dan Password tidak boleh kosong');
            return redirect()->to(route_to('petugas.login'));
        }

        $session = session();
        $model = new DataPetugas();
        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            $verify_pass = $this->password_sama($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'id_petugas' => $data['id_petugas'],
                    'username' => $data['username'],
                    'role' => 'petugas',
                    'petugas_logged_in' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to(route_to('admin.home'));
            } else {
                session()->setFlashdata('error', 'Password salah');
                return redirect()->to(route_to('petugas.login'));
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to(route_to('petugas.login'));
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
        return redirect()->to(base_url(route_to('petugas.login')));
    }
}
