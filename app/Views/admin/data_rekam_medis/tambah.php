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
    <div class="content-box-header" style="height: 39px">Tambah
    </div>
    <form action="" enctype="multipart/form-data" method="post">
        <div class="content-box-content">
            <div id="postcustom">
                <table <?php tabel_in(100, '%', 0, 'center');  ?>>
                    <tbody>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>ID Rekam Medis <span class="highlight">*</span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input type="readonly" class="w-50" readonly
                                    value="<?php echo id_otomatis("data_rekam_medis", "id_rekam_medis", "10"); ?>"
                                    name="id_rekam_medis" placeholder="id_rekam_medis" id="id_rekam_medis"
                                    required="required">
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Nama Pasien <span class="highlight">[<?= isset($_GET['nama_lengkap']) ? htmlspecialchars($_GET['nama_lengkap']) : '' ?>]</span></label>
                            </td>
                            <td width="2%">:</td>
                            <!-- <td>
                                <select class='w-50' name="id_pasien" id="id_pasien" value="<?=$_GET['id_pasien']?>"
                                    required="required">
                                    <?php
                                    combo_database2("data_pasien", "id_pasien", "nama_lengkap", null);
                                    ?>
                                </select>
                                <?= show_error_message($validation ? $validation->geterror("id_pasien") : null); ?>
                            </td> -->
                            <td>
                                <input type="text" name="id_pasien" id="id_pasien" class="form-control w-50"
                                    value="<?= isset($_GET['id_pasien']) ? htmlspecialchars($_GET['id_pasien']) : '' ?>"
                                    readonly required>

                                <?= show_error_message($validation ? $validation->getError("id_pasien") : null); ?>
                            </td>

                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label for="id_rekam_medis">ID Anamnesis <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <select name="id_anamnesis" class="w-50 form-select" id="id_anamnesis" required>
                                    <option value="">-- Pilih Anamnesis --</option>
                                    <?= filter(dtbs('data_anamnesis', 'id_anamnesis', 'tanggal_dibuat', 'id_pasien', 'tanggal_dibuat')); ?>
                                </select>
                                <?= show_error_message($validation ? $validation->getError("id_anamnesis") : null); ?>
                            </td>


                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Obat <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <label class="mt-1 mb-2">Tahan tombol <span
                                        class="px-1 bg-secondary text-light rounded">Ctrl</span> untuk memilih banyak
                                    obat</label>
                                <select class="form-select w-50 border-dark" name="obat[]" id="obat" placeholder="Obat"
                                    multiple required>
                                    <?php 
                                    $list_obat = $obat->findAll();
                                    foreach($list_obat as $d_obat){
                                    ?>
                                    <option value="<?= $d_obat["nama_obat"]?>"><?= $d_obat["nama_obat"]?></option>
                                    <?php } ?>
                                </select>
                                <?= show_error_message($validation ? $validation->getError("obat") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Nama Petugas<span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <select class='w-50' name="id_petugas" id="id_petugas" required="required">
                                    <?php
                                    combo_database2("data_petugas", "id_petugas", "nama", null);
                                    ?>
                                </select>
                                <?= show_error_message($validation ? $validation->geterror("id_petugas") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Diagnosis Kejiwaan <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <textarea class='w-50' name="diagnosa_kejiwaan" id="diagnosa_kejiwaan"
                                    placeholder="Diagnosa Kejiwaan" required="required"
                                    value="<?= set_value('diagnosa_kejiwaan') ?>"></textarea>
                                <?= show_error_message($validation ? $validation->getError("diagnosa_kejiwaan") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Status <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <textarea class='w-50' name="status" id="status" placeholder="Status"
                                    required="required" value="<?= set_value('status') ?>"></textarea>
                                <?= show_error_message($validation ? $validation->getError("status") : null); ?>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Tanggal dibuat <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input class='' type="date" name="tanggal_masuk" id="tanggal_masuk"
                                    placeholder="Tanggal Masuk" required="required" value="<?= date('Y-m-d') ?>">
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