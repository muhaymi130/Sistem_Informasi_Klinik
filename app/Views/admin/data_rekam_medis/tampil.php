<?= $this->extend(\Config\Setting::instance()->tmp_views()) ?>
<?php
include dirname(__FILE__) . '/index.php';

$this->section('halaman')

?>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 99;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: #fefefe;
    margin: 10% auto;
    padding: 20px;
    border: 1px solid #ccc;
    width: 400px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    border-radius: 5px;
}

.close {
    float: right;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
}
</style>


<div>
    <!-- <a href="<?=index();?>/tambah"><?php btn_tambah('Tambah'); ?></a> -->
     
    <button class='btn btn-primary rounded-0 overflow-hidden' onclick="openModal()"><i
            class='fa fa-plus-square'></i>Tambah</button>

    <!-- Modal Pilih Pasien -->
    <!-- Modal Pilih Pasien -->
    <div id="modalPilihPasien" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <form method="get" action="<?= index(); ?>/tambah">
                <label for="id_pasien_modal">Pilih ID Pasien:</label><br>

                <!-- Input dengan datalist -->
                <input list="list_id_pasien" name="id_pasien" id="id_pasien_modal" class="form-control"
                    oninput="isiNamaPasien()" required>

                <!-- Input hidden untuk nama lengkap -->
                <input type="hidden" name="nama_lengkap" id="nama_lengkap_modal">

                <!-- Datalist -->
                <datalist id="list_id_pasien">
                    <?php combo_pasien_id_nama(); ?>
                </datalist>

                <br><br>
                <button type="submit">Lanjutkan</button>
            </form>

        </div>
    </div>


    <?php /*
    <a target="blank" href="cetak.php?berdasarkan=data_rekam_medis&jenis=xls&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
    <?php btn_export('Export Excel'); ?>
    </a>

    <a target="blank"
        href="cetak.php?berdasarkan=data_rekam_medis&jenis=print&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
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
                <th>Id Rekam Medis</th>
                <th>Nama Pasien</th>
                <th>Id Anamnesis</th>
                <th class="th_border cell">Obat</th>
                <th class="th_border cell">Nama Petugas</th>
                <th class="th_border cell">Diagnosa Kejiwaan</th>
                <th class="th_border cell">Status</th>
                <th>Tanggal dibuat</th>
            </tr>

            <tbody>
                <?php
                $no = ($pager->getCurrentPage() - 1) * $pager->getPerPage();

                foreach ($data_rekam_medis as $data) { ?>
                <tr class="event2">
                    <td class="th_border cell" width="200">
                        <table border="0">
                            <tr>
                                <td>
                                    <a href="<?php index(); ?>/detail?proses=<?= encrypt($data['id_rekam_medis']); ?>">
                                        <?php btn_detail('Detail'); ?></a>
                                </td>
                                <td>
                                    <a href="<?php index(); ?>/edit?proses=<?= encrypt($data['id_rekam_medis']); ?>">
                                        <?php btn_edit('Edit'); ?></a>
                                </td>
                                <td>
                                    <a onclick="hapus_data('<?= encrypt($data['id_rekam_medis']); ?>')">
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
                    <td><?php echo $data['id_rekam_medis']; ?></td>
                    <td>
                        <?php
                            $data_pasien = \App\Repo\admin\DataRekamMedisRepo::get_data_pasien($data['id_pasien']);
                            if ($data_pasien) {
                                echo $data_pasien['nama_lengkap'];
                            }
                            ?>
                    </td>
                    <td><?php echo $data['id_anamnesis']; ?></td>
                    <td><?php echo $data['obat']; ?></td>
                    <td>
                        <?php
                            $data_petugas = \App\Repo\admin\DataRekamMedisRepo::get_data_petugas($data['id_petugas']);
                            if ($data_petugas) {
                                echo $data_petugas['nama'];
                            }
                            ?>
                    </td>
                    <td><?php echo $data['diagnosa_kejiwaan']; ?></td>
                    <td><?php echo $data['status']; ?></td>
                    <!-- ### Menambahkan kolom tanggal -->
                    <td><?php echo tanggal_indo($data['tanggal_dibuat']); ?></td>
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
            text: 'Anda yakin ingin menghapus data ini?',
            showDenyButton: false,
            showCancelButton: true,
            confirmButtonText: 'Ya',
            denyButtonText: `Tidak`,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = `data_rekam_medis/hapus/${id}`;
            }
        })
    }
    </script>

    <script>
    function openModal() {
        document.getElementById('modalPilihPasien').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('modalPilihPasien').style.display = 'none';
    }

    // Tutup modal saat klik di luar modal
    window.onclick = function(event) {
        const modal = document.getElementById('modalPilihPasien');
        if (event.target == modal) {
            closeModal();
        }
    }

    function isiNamaPasien() {
        const input = document.getElementById('id_pasien_modal');
        const datalist = document.getElementById('list_id_pasien');
        const namaInput = document.getElementById('nama_lengkap_modal');

        const value = input.value;
        const option = [...datalist.options].find(opt => opt.value === value);

        if (option) {
            namaInput.value = option.dataset.nama;
        } else {
            namaInput.value = '';
        }
    }
    </script>


    <?php
$this->endSection();
?>