<?php

namespace App\Repo\admin;

use App\Models\DataObat as ModelsDataObat;

class DataObatRepo
{
    private static $model = ModelsDataObat::class;

    /**
     * @param $berdasarkan
     * @param $isi
     * @return ModelsDataObat
     */
    public static function tampil_berdasarkan($berdasarkan, $isi)
    {
        $model = new self::$model();
        $model->like($berdasarkan, $isi, 'both');
        return $model;
    }

    /**
     * @return mixed
     */
    public static function desc_tabel()
    {
        $db = db_connect();
        return $db->query("desc data_obat")->getResultArray();
    }

    /**
     * @return ModelsDataObat
     */
    public static function tampil()
    {
        $model = new self::$model();
        return $model;
    }

    /**
     * @param array $data
     * @return mixed
     */
    public static function simpan(array $data)
    {
        $model = new self::$model();
        return $model->insert($data);
    }

    public static function ubah(array $where, array $data)
    {
        $model = new self::$model();
        return $model->update($where, $data);
    }

    public static function detail($proses)
    {
        $model = new self::$model();
        $model->where("id_obat", $proses);
        return $model->first();
    }

    public static function cetak_berdasarkan($berdasarkan, $isi)
    {
        $model = new self::$model();
        $model->like($berdasarkan, $isi, 'both');
        return $model->findAll();
    }

    public static function cetak_semua()
    {
        $model = new self::$model();
        return $model->findAll();
    }

    public static function hapus($proses)
    {
        $model = new self::$model();
        return $model->delete($proses);
    }

    public static function cetak_berdasarkan_tanggal($berdasarkan, $tanggal1, $tanggal2)
    {
        $model = new self::$model;
        $model->where("$berdasarkan BETWEEN '$tanggal1' AND '$tanggal2'");
        return $model->findAll();
    }

    public static function get_harga_by_name($name)
    {
        $model = new self::$model;
        $hasil = $model->query("SELECT harga FROM data_obat WHERE nama_obat = '$name' ORDER BY id_obat DESC LIMIT 1")->getResultArray();
        return $hasil[0]['harga'];
    }

    public static function get_last_id()
    {
        $model = new self::$model;
        $hasil = $model->query("SELECT id_obat FROM data_obat ORDER BY id_obat DESC LIMIT 1")->getResultArray();
        $number = str_replace("OBT_","",$hasil[0]["id_obat"]);
        $number = ((int)$number) + 1;
        // Return +1 number with 000 Format
        return str_pad( $number, 3, "0", STR_PAD_LEFT );
    }

}
