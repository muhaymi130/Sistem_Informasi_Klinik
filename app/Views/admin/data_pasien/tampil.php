<?= $this->extend(\Config\Setting::instance()->tmp_views()) ?>
<?php
include dirname(__FILE__) . '/index.php';

$this->section('halaman')

?>

<div>
    <a href="<?=index();?>/tambah"><?php btn_tambah('Tambah'); ?></a>

    <?php /*
    <a target="blank" href="cetak.php?berdasarkan=data_pasien&jenis=xls&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
    <?php btn_export('Export Excel'); ?>
    </a>

    <a target="blank"
        href="cetak.php?berdasarkan=data_pasien&jenis=print&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
        <?php btn_cetak('Cetak'); ?>
    </a>
    */
    ?>
    <a href="<?php index(); ?>">
        <?php btn_refresh('Refresh'); ?>
    </a>

    <br><br>

    <form name="formcari" id="formcari" action="" method="get">
        <fieldset>
            <table>
                <tbody>
                    <tr>
                        <td>Berdasarkan</td>
                        <td>:</td>
                        <td>
                            <!-- <input value="" name="Berdasarkan" id="Berdasarkan" > --> <select
                                class="form-control selectpicker" data-live-search="true" name="Berdasarkan"
                                id="Berdasarkan">
                                <?php
                foreach ($desc_tabel as $row) {
                    echo "<option name='berdasarkan' value=$row[Field]>$row[Field]</option>";
                }
                ?>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td>Pencarian</td>
                        <td>:</td>
                        <td>
                            <!--<input class="form-control" type="text" name="isi" value="" >--> <input type="text"
                                name="isi" value="">
                            <?php btn_cari('Cari'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </fieldset>
    </form>

    <div style="overflow-x:auto;">
        <table <?php tabel(100, '%', 1, 'left'); ?>>
            <tr>
                <th>Action</th>
                <th>No</th>
                <th>NIK Pasien</th>
                <th class="th_border cell">Nama Lengkap</th>
                <th class="th_border cell">Jenis Kelamin</th>
                <th class="th_border cell">Tanggal Masuk</th>
                <th>Petugas</th>
                <th>Riwayat Anamnesis</th>
                <th>Riwayat Rekam Medis</th>
            </tr>

            <tbody>
                <?php
        $no = ($pager->getCurrentPage() - 1) * $pager->getPerPage();
        foreach ($data_pasien as $data) { 
        ?>
                <tr class="event2">
                    <td class="th_border cell" width="200">
                        <table border="0">
                            <tr>
                                <td>
                                    <a href="<?php index(); ?>/detail?proses=<?= encrypt($data['id_pasien']); ?>">
                                        <?php btn_detail('Detail'); ?></a>
                                </td>
                                <td>
                                    <a href="<?php index(); ?>/edit?proses=<?= encrypt($data['id_pasien']); ?>">
                                        <?php btn_edit('Edit'); ?></a>
                                </td>
                                <td>
                                    <a onclick="hapus_data('<?= encrypt($data['id_pasien']); ?>')">
                                        <?php btn_hapus('Hapus'); ?></a>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="50">
                        <?php
            $no = (($no + 1));
            echo $no;
            ?>
                    </td>
                    <td><?php echo $data['id_pasien']; ?></td>
                    <td><?php echo $data['nama_lengkap']; ?></td>
                    <td><?php echo $data['jenis_kelamin']; ?></td>
                    <td><?php echo tanggal_indo($data['tanggal_masuk']); ?></td>
                    <td>
                        <?php
                    $data_petugas = \App\Repo\admin\DataPasienRepo::get_data_petugas($data['id_petugas']);
                    if ($data_petugas) {
                        echo $data_petugas['nama'];
                    }
                    ?>
                    </td>
                    <td style="text-align: center;">
                        <a
                            href="<?php base_url(); ?>/admin/data_anamnesis?Berdasarkan=id_pasien&isi=<?=$data['id_pasien']; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#f987e1"
                                class="bi bi-arrow-right-square-fill" viewBox="0 0 16 16">
                                <path
                                    d="M0 14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2zm4.5-6.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5a.5.5 0 0 1 0-1" />
                            </svg>
                    </td>
                    <td style="text-align: center;">
                        <a
                            href="<?php base_url(); ?>/admin/data_rekam_medis?Berdasarkan=id_pasien&isi=<?=$data['id_pasien']; ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="#f77b9a"
                                class="bi bi-arrow-right-square-fill" viewBox="0 0 16 16">
                                <path
                                    d="M0 14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2zm4.5-6.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5a.5.5 0 0 1 0-1" />
                            </svg>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    Jumlah <?= $pager->getTotal() ?> data, Halaman <?= $pager->getCurrentPage() ?> Dari <?= $pager->getLastPage() ?>
    Halaman
    <?php
    echo $pager->links();
    ?>

    </body>

    <?= $this->endSection() ?>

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
                window.location = `data_pasien/hapus/${id}`;
            }
        })
    }
    </script>

    <?php
$this->endSection();
?>