<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$this->section("halaman");

?>
<a href="<?php index(); ?>">
    <?php btn_kembali(' KEMBALI'); ?>
</a>

<br><br>

<div class="content-box">
    <div class="fs-5" style="height: 39px">Tambah Data
    </div>
    <form action="" enctype="multipart/form-data" method="post">
        <div class="content-box-content">
            <div id="postcustom">
                <table <?php tabel_in(100, '%', 0, 'center');  ?>>
                    <tbody>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>NIK Pasien <span class="highlight">*</span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input type="number" inputmode="numeric" id="id_pasien" class="form-control border-dark w-50" name="id_pasien" placeholder="Nomor Induk Kependudukan" required>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Nama Lengkap <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <textarea class='form-control border-dark w-50' name="nama_lengkap" id="nama_lengkap" placeholder="Nama Lengkap Pasien" required="required" value="<?= set_value('nama_lengkap') ?>"></textarea>
                                <?= show_error_message($validation ? $validation->getError("nama_lengkap") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Jenis Kelamin <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <select class='' type="text" name="jenis_kelamin" id="jenis_kelamin" placeholder="Jenis Kelamin" required="required" value="<?= set_value('jenis_kelamin') ?>">

                                    <option value="Laki - Laki">Laki - Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <?= show_error_message($validation ? $validation->getError("jenis_kelamin") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Petugas <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <select class='' name="id_petugas" id="id_petugas" required="required">
                                    <?php
                                    combo_database2("data_petugas", "id_petugas", "nama", null);
                                    ?>
                                </select>
                                <?= show_error_message($validation ? $validation->geterror("id_petugas") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Tanggal Masuk <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input class='' type="date" name="tanggal_masuk" id="tanggal_masuk" placeholder="Tanggal Masuk" required="required" value="<?= date('Y-m-d') ?>">
                                <?= show_error_message($validation ? $validation->getError("tanggal_masuk") : null); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="content-box-content">
                    <center>
                        <?php btn_simpan(' SIMPAN'); ?>
                    </center>
                </div>
            </div>
        </div>
    </form>
    <?php
    $this->endsection();
    ?>