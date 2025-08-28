<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Repo\admin\DataObatRepo;

class DataObat extends BaseController
{

    public function __construct()
    {
        $this->data['nama_halaman'] = 'Data Obat';
    }

    public function index()
    {
        $berdasarkan = $this->request->getPostGet("Berdasarkan");
        $isi = $this->request->getPostGet("isi");
        if ($berdasarkan && $isi) {
            $data_obat = DataObatRepo::tampil_berdasarkan($berdasarkan, $isi);
        } else {
            $data_obat = DataObatRepo::tampil();
        }
        $this->data['data_obat'] = $data_obat->paginate(15);
        $this->data['pager'] = $data_obat->pager;
        $this->data['desc_tabel'] = DataObatRepo::desc_tabel();
        return view("admin/data_obat/tampil", $this->data);
    }

    public function tambah()
    {
        if ($this->request->getPost()) {
            if (!$this->validate($this->validate_simpan())) {
                $this->data['validation'] = $this->validator;
            } else {
                DataObatRepo::simpan([
                    "id_obat" => $this->request->getPost("id_obat"),
                    "nama_obat" => $this->request->getPost("nama_obat"),
                    "harga" => str_replace(",","",$this->request->getPost("harga")),
                    "satuan" => $this->request->getPost("satuan"),
                ]);
                \SweetAlert::alert_berhasil("Data berhasil disimpan");
                return $this->response->redirect(base_url(route_to("admin.data_obat")));
            }
        }
        return view("admin/data_obat/tambah", $this->data);
    }

    public function edit()
    {
        $proses = $this->request->getPostGet("proses");
        if ($this->request->getPost()) {
            if (!$this->validate($this->validate_edit())) {
                $this->data['validation'] = $this->validator;
            } else {
                $where = [
                    "id_obat" => $this->request->getPost("id_obat")
                ];
                $forms = [
                    "nama_obat" => $this->request->getPost("nama_obat"),
                    "harga" => str_replace(",","",$this->request->getPost("harga")),
                    "satuan" => $this->request->getPost("satuan"),
                ];

                DataObatRepo::ubah(
                    $where,
                    $forms
                );
                \SweetAlert::alert_berhasil("Data berhasil diubah");
                return $this->response->redirect(base_url(route_to("admin.data_obat")));
            }
        }
        $this->data["data"] = DataObatRepo::detail($proses);
        return view("admin/data_obat/edit", $this->data);
    }


    public function cetak()
    {
        $berdasarkan = $this->request->getPostGet("Berdasarkan");
        $isi = $this->request->getPostGet("isi");
        $tanggal1 = $this->request->getPostGet("tanggal1");
        $tanggal2 = $this->request->getPostGet("tanggal2");
        if ($berdasarkan) {
            if ($tanggal1) {
                $this->data['datas'] = DataObatRepo::cetak_berdasarkan_tanggal($berdasarkan, $tanggal1, $tanggal2);
            } else {
                $this->data['datas'] = DataObatRepo::cetak_berdasarkan($berdasarkan, $isi);
            }
        } else {
            $this->data['datas'] = DataObatRepo::cetak_semua();
        }
        return view("admin/data_obat/cetak", $this->data);
    }

    private function validate_edit()
    {
        $rule = [
            'id_obat' => 'required', 'nama_obat' => 'required', 'harga' => 'required'
        ];
        return $rule;
    }

    private function validate_simpan()
    {
        $rule = [
            'id_obat' => 'required', 'nama_obat' => 'required', 'harga' => 'required'
        ];
        return $rule;
    }

    public function hapus($proses)
    {
        DataObatRepo::hapus($proses);
        $this->session->setFlashData("pesan", "Data berhasil dihapus");
        return $this->response->redirect(base_url(route_to("admin.data_obat")));
    }

    public function detail()
    {
        $proses = $this->request->getPostGet("proses");
        $this->data['data'] = DataObatRepo::detail($proses);
        return view("admin/data_obat/detail", $this->data);
    }


    private function upload(string $key)
    {
        $file = $this->request->getFile($key);
        if (!$file->isValid()) {
            return null;
        }
        $fileName = $file->getRandomName();
        $file->move(PUBLIC_PATH . 'uploads/', $fileName);
        return $fileName;
    }
}
