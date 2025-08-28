<?php

include dirname(__FILE__) . "/../../../RCore/BridgeAll.php";
include dirname(__FILE__) . "/../../../RCore/BridgeView.php";

if (isset($_GET['input'])) {

    $this->extend(\Config\Setting::instance()->tmp_views());

    $this->section("halaman");

    echo "<h3> Cetak Laporan ";
    $nama_halaman;
    echo "</h3>";
?>
    <link rel="stylesheet" type="text/css" href="../../../data/cssjs/cetak/style_new.css">
    <link rel="stylesheet" type="text/css" href="../../../data/cssjs/cetak/style_new2.css">
<?php
    action_cetak("data_anggota_keluarga");
    $this->endSection();
} else {

    function location()
    {
        return "cetak";
    }

    proses_action_cetak("data_anggota_keluarga");
?>
    <link rel="stylesheet" type="text/css" href="../../../data/cssjs/cetak/style_new.css">
    <link rel="stylesheet" type="text/css" href="../../../data/cssjs/cetak/style_new2.css">


    <!-- HEADER -->
    <table border="0" style="width: 100%">
        <?php
        if (isset($_GET['export'])) {
        } else {
        ?>
            <tr>
                <td class="auto-style1" rowspan="3" width="101">
                    <img alt="" height="100" src="<?= base_url("data/image/logo/logo.png"); ?>" width="100">
                </td>

                <td class="auto-style1">
                    <center>
                        <h2 class="auto-style1"><?php echo \App\RCore\Setting::instance()->judul; ?></h2>
                    </center>
                </td>

                <td class="auto-style1" rowspan="3" width="101">
                    <img alt="" height="100" src="<?= base_url("data/image/logo/logo.png"); ?>" width="100">
                </td>
            </tr>
        <?php } ?>

        <tr>
            <td class="auto-style2">
                <center>
                    <strong>LAPORAN

                        <?php
                        $tabelnya = "data_anggota_keluarga";
                        $tabelnya = str_replace("_", " ", $tabelnya);
                        $tabelnya = str_replace("data", "", $tabelnya);
                        $tabelnya = strtoupper($tabelnya);
                        echo $tabelnya;
                        ?>

                    </strong>
                </center>
            </td>
        </tr>

        <tr>
            <td class="auto-style2"><?php echo \App\RCore\Setting::instance()->alamat; ?></td>
        </tr>
    </table>
    <!-- HEADER -->
<?php if (count($datas) === 1): ?>
    <?php $data = $datas[0]; ?>
    <?php
        // Ambil data pasien dari repository
        $data_pasien = \App\Repo\admin\DataAnggotaKeluargaRepo::get_data_pasien($data['id_pasien']);
    ?>
    <div style="border: 1px solid #000; padding: 20px; max-width: 700px; margin: 0 auto;">
        <h4 class="text-center">Detail Anggota Keluarga</h4>
        <table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse;">
            <!-- <tr>
                <td><strong>Id Anggota Keluarga</strong></td>
                <td><?php echo $data['id_anggota_keluarga']; ?></td>
            </tr> -->
            <tr>
                <td><strong>Id Pasien</strong></td>
                <td><?php echo $data_pasien ? $data_pasien['id_pasien'] : '-'; ?></td>
            </tr>
            <tr>
                <td><strong>Nama</strong></td>
                <td><?php echo $data['nama']; ?></td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td><?php echo $data['alamat']; ?></td>
            </tr>
            <tr>
                <td><strong>No Telepon</strong></td>
                <td><?php echo $data['no_telepon']; ?></td>
            </tr>
            <tr>
                <td><strong>Username</strong></td>
                <td><?php echo $data['username']; ?></td>
            </tr>
            <tr>
                <td><strong>Password</strong></td>
                <td><?php echo $data['password']; ?></td>
            </tr>
        </table>
    </div>
<?php else: ?>
    <!-- BODY -->
    <table width="100%" class="tblcms2">
        <tr>
            <th class="th_border cell">No</th>
            <!-- <th align="center" class="th_border cell">Id Anggota Keluarga</th> -->
            <th align="center" class="th_border cell">Id Pasien</th>
            <th align="center" class="th_border cell">Nama</th>
            <th align="center" class="th_border cell">Alamat</th>
            <th align="center" class="th_border cell">No Telepon</th>
            <th align="center" class="th_border cell">Username</th>
            <th align="center" class="th_border cell">Password</th>

        </tr>

        <tbody>
            <?php
            $no = 0;
            foreach ($datas as $data) {
            ?>
                <tr class="event2">
                    <td align="center" width="50"><?php $no = $no + 1;
                                                    echo $no; ?></td>
                    <!-- <td align="center"><?php echo $data['id_anggota_keluarga']; ?></td> -->
                    <td align="center">
                        <?php
                        $data_pasien = \App\Repo\admin\DataAnggotaKeluargaRepo::get_data_pasien($data['id_pasien']);
                        if ($data_pasien) {
                            echo $data_pasien['id_pasien'];
                        }
                        ?>
                    </td>
                    <td align="center"><?php echo $data['nama']; ?></td>
                    <td align="center"><?php echo $data['alamat']; ?></td>
                    <td align="center"><?php echo $data['no_telepon']; ?></td>
                    <td align="center"><?php echo $data['username']; ?></td>
                    <td align="center"><?php echo $data['password']; ?></td>

                </tr>
            <?php }; ?>
        </tbody>
    </table>
    <!-- BODY -->
<?php endif; ?>

    <!-- FOOTER -->
    <p class="auto-style3"><?php echo \App\RCore\Setting::instance()->formatwaktu(); ?>
    </p>
    <p class="auto-style3"><?php echo \App\RCore\Setting::instance()->ttd; ?></p>
    <p class="auto-style3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </p>
    <p class="auto-style3"><?php echo \App\RCore\Setting::instance()->siapa; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;</p>
    <p class="auto-style3"></p>

<?php } ?>