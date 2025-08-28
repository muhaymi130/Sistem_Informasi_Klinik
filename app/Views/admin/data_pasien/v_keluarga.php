<?=$this->extend(\Config\Setting::instance()->tmp_views())?>
<?php
include dirname(__FILE__) . '/index.php';

$this->section('halaman');

$no = 0;

?>

<div>
    <a href="<?php index();?>">
        <?php btn_refresh('Refresh');?>
    </a>

    <br><br>
    <table class="table table-borderless table-success">
        <tr>
            <th>NIK Pasien</th>
            <td>:</td>
            <td class="w-75"><?=$data_pasien["id_pasien"]?></td>
        </tr>
        <tr>
            <th>Nama Pasien</th>
            <td>:</td>
            <td><?=$data_pasien["nama_lengkap"]?></td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td>:</td>
            <td><?=$data_pasien["jenis_kelamin"]?></td>
        </tr>
    </table>
    <br>

    <div style="overflow-x:auto;">
        <table <?php tabel(100, '%', 1, 'left');?>>
            <tr>
                <th>Action</th>
                <th class="th_border cell">Nama Data</th>
                <th class="th_border cell">Tanggal</th>
            </tr>

            <tbody>
                <!-- Kolom Anamnesis -->
                <?php if (!empty($data_anamnesis) ) { ?>
                <?php foreach ($data_anamnesis as $anamnesis) { ?>
                <tr class="event2">
                    <td class="th_border cell">
                        <table>
                            <tr>
                                <td>
                                    <a
                                        href="<?= base_url("admin/data_anamnesis"); ?>/detail?proses=<?= encrypt($anamnesis['id_anamnesis']); ?>">
                                        <?php btn_detail('Detail'); ?>
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td>Hasil Anamnesis</td>
                    <td><?=$anamnesis['tanggal_dibuat']?></td>

                </tr>
                <?php } ?>
                <?php } ?>

                <!-- Kolom Rekam Medis -->
                <?php if(!empty($data_rekam_medis)){ ?>
                <?php foreach ($data_rekam_medis as $rekammedis) { ?>
                <tr class="event2">
                    <td class="th_border cell">
                        <table>
                            <tr>
                                <td>
                                    <a
                                        href="<?=base_url("admin/data_rekam_medis");?>/detail?proses=<?=encrypt($rekammedis['id_rekam_medis']);?>">
                                        <?php btn_detail('Detail');?>
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td>Rekam Medis</td>
                    <td><?=$rekammedis['tanggal_dibuat']??$data_b_in['tanggal_dibuat']??$data_b_out['tanggal_dibuat']?>
                    </td>
                </tr>
                <?php }} ?>


                <!-- Kolom Berita Acara Masuk -->
                <?php if(!empty($data_b_in)){ ?>
                <?php foreach ($data_b_in as $beritaacara) { ?>
                <tr class="event2">
                    <td class="th_border cell">
                        <table>
                            <tr>
                                <td>
                                    <a
                                        href="<?=base_url("admin/data_berita_acara");?>/detail?proses=<?=encrypt($beritaacara['id_berita_acara']);?>">
                                        <?php btn_detail('Detail');?>
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td>Berita Acara (Datang)</td>
                </tr>
                <?php }} ?>

                <!-- Kolom Berita Acara Keluar -->
                <?php if(!empty($data_b_out)){ ?>
                <?php foreach ($data_b_out as $beritaacarapulang) { ?>
                <tr class="event2">
                    <td class="th_border cell">
                        <table>
                            <tr>
                                <td>
                                    <a
                                        href="<?=base_url("admin/data_berita_acara_pengiriman_penderita_pulang");?>/detail?proses=<?=encrypt($beritaacarapulang['id_berita_acara_penderita_pulang']);?>">
                                        <?php btn_detail('Detail');?>
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td>Berita Acara (Pulang)</td>
                </tr>
                <?php }} ?>
            </tbody>
        </table>

    </div>

    </body>

    <?=$this->endSection()?>

    <?php
$this->section("script");
?>

    <script>
    function hapus_data(id) {
        Swal.fire({
            icon: 'question',
            text: 'Anda yakin ingin menghapus data ini ?',
            showDenyButton: false,
            showCancelButton: true,
            confirmButtonText: 'Ya',
            denyButtonText: `Tidak`,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = `hapus/${id}`;
            }
        })
    }
    </script>

    <?php
$this->endSection();
?>