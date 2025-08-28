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
    action_cetak("data_berita_acara_pengiriman_penderita_pulang");
    $this->endSection();
} else {

    function location()
    {
        return "cetak";
    }

    proses_action_cetak("data_berita_acara_pengiriman_penderita_pulang");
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
                        $tabelnya = "data_berita_acara_pengiriman_penderita_pulang";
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
    <div style="border: 1px solid #000; padding: 20px; max-width: 700px; margin: 0 auto;">
        <h4 class="text-center">Detail Berita Acara Penderita Pulang</h4>
        <table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse;">
            <!-- <tr>
                <td><em>Id Berita Acara Penderita Pulang</em></td>
                <td><?php echo $data['id_berita_acara_penderita_pulang']; ?></td>
            </tr> -->
            <tr>
                <td><em>NIK Pasien</em></td>
                <td><?php echo $data['id_pasien']; ?></td>
            </tr>
            <tr>
                <td><em>File</em></td>
                <td>
                    <a href="<?php echo base_url("uploads/{$data['file']}"); ?>">File Berita Acara Penderita Pulang</a>
                </td>
            </tr>
        </table>
    </div>
<?php else: ?>
    <!-- BODY -->
    <table width="100%" class="tblcms2">
        <tr>
            <th class="th_border cell">No</th>
            <!-- <th align="center" class="th_border cell">Id Berita Acara Penderita Pulang</th> -->
            <th align="center" class="th_border cell">NIK Pasien</th>
            <th align="center" class="th_border cell">File</th>

        </tr>

        <tbody>
            <?php
            $no = 0;
            foreach ($datas as $data) {
            ?>
                <tr class="event2">
                    <td align="center" width="50"><?php $no = $no + 1;
                                                    echo $no; ?></td>
                    <!-- <td align="center"><?php echo $data['id_berita_acara_penderita_pulang']; ?></td> -->
                    <td align="center">
                        <?php echo $data['id_pasien']; ?>
                    </td>
                    <td class="clleft"><a href="<?php echo base_url("uploads/$data[file]"); ?>">File Berita Acara Penderita Pulang</a></td>

                </tr>
            <?php } ?>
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