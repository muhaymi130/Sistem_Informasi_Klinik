<?php

namespace App\Controllers\keluarga;

use App\Controllers\BaseController;
use App\Models\DataAnggotaKeluarga;
use App\RCore\Setting_Keluarga;

class Login extends BaseController
{
    public function index()
    {
        if ($this->request->getPost() == null) {
            return view('tmp/superial_keluarga/login');
        }

        $username = $this->request->getPostGet('username');
        $password = $this->request->getPostGet('password');

        // Validasi input kosong
        if (empty($username) || empty($password)) {
            session()->setFlashdata('error', 'Username dan Password tidak boleh kosong.');
            return redirect()->to(route_to('keluarga.login'));
        }

        $session = session();
        $model = new DataAnggotaKeluarga();
        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            $verify_pass = $this->password_sama($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'id_keluarga' => $data['id_anggota_keluarga'],
                    'username' => $data['username'],
                    'role' => "keluarga",
                    'anggota_keluarga_logged_in' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to(route_to('admin.home'));
            } else {
                session()->setFlashdata('error', 'Password salah.');
                return redirect()->to(route_to('keluarga.login'));
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to(route_to('keluarga.login'));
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
        return redirect()->to(base_url(route_to('keluarga.login')));
    }
}
