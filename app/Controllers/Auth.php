<?php

namespace App\Controllers;

use App\Models\DataAnggotaKeluarga;

class Auth extends BaseController
{
  public function forgotPassword()
  {
    return view('auth/forgot_password');
  }

  public function sendResetLink()
  {
    $email = $this->request->getPost('email');
    $userModel = new DataAnggotaKeluarga();
    $user = $userModel->where('email', $email)->first();

    if (!$user) {
      return redirect()->back()->with('error', 'Email tidak ditemukan.');
    }

    // Generate token
    helper('text');
    $token = random_string('alnum', 64);

    // Simpan token ke database (buat kolom baru di tabel user: reset_token, reset_token_expire)
    $userModel->update($user['id_anggota_keluarga'], [
      'reset_token' => $token,
      'reset_token_expire' => date('Y-m-d H:i:s', strtotime('+1 hour'))
    ]);

    // Kirim email
    $emailService = \Config\Services::email();
    $emailService->setTo($email);
    $emailService->setSubject('Reset Password');

    $message = "Klik link berikut untuk reset password:\n";
    $message .= base_url('auth/reset-password/' . $token);

    $emailService->setMessage($message);

    if ($emailService->send()) {
      return redirect()->back()->with('success', 'Link reset password telah dikirim ke email Anda.');
    } else {
      return redirect()->back()->with('error', 'Gagal mengirim email.');
    }
  }

  public function resetPassword($token)
  {
    $userModel = new DataAnggotaKeluarga();
    $user = $userModel->where('reset_token', $token)
      ->where('reset_token_expire >=', date('Y-m-d H:i:s'))
      ->first();

    if (!$user) {
      return redirect()->to('/auth/forgotPassword')->with('error', 'Token tidak valid atau kadaluarsa.');
    }

    return view('auth/reset_password', ['token' => $token]);
  }

  public function updatePassword()
  {
    $token = $this->request->getPost('token');
    $password = $this->request->getPost('password');

    $userModel = new DataAnggotaKeluarga();
    $user = $userModel->where('reset_token', $token)
      ->where('reset_token_expire >=', date('Y-m-d H:i:s'))
      ->first();

    if (!$user) {
      return redirect()->to('/auth/forgotPassword')->with('error', 'Token tidak valid.');
    }

    $userModel->update($user['id_anggota_keluarga'], [
      'password' => md5($password),
      'reset_token' => null,
      'reset_token_expire' => null
    ]);

    return redirect()->to('/auth/login')->with('success', 'Password berhasil direset.');
  }
}
