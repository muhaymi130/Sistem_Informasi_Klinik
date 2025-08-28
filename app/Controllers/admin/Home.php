<?php

namespace App\Controllers\admin;
use App\Repo\admin\DataPasienRepo;
use App\Repo\admin\DataPetugasRepo;
use App\Repo\admin\DataAnggotaKeluargaRepo;

class Home extends \App\Controllers\BaseController
{
    public function index()
    {
        $data_keluarga = DataAnggotaKeluargaRepo::tampil()->findAll();
        $data_pasien = DataPasienRepo::tampil()->findAll();
        $data_petugas = DataPetugasRepo::tampil()->findAll();

        $data['pasien'] = $data_keluarga;
        $data['keluarga'] = $data_pasien;
        $data['petugas'] = $data_petugas;
        return view("admin/home/home", $data);
    }
}