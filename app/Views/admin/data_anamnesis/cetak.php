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
    action_cetak("data_anamnesis");
    $this->endSection();
} else {

    function location()
    {
        return "cetak";
    }

    proses_action_cetak("data_anamnesis");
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
                        $tabelnya = "data_anamnesis";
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
<?php 
    $byk = count($datas);
    // echo "<h3 class='text-center'>Jumlah Data : " . $byk . "</h3>";

    if ($byk === 1) {
        // TAMPILAN NOTA
        $data = $datas[0];
?>
<div style="border: 1px solid #000; padding: 20px; max-width: 700px; margin: 0 auto;"> 
    <h4 class="text-center">Detail Anamnesis</h4>
    <table width="100%" cellpadding="8" cellspacing="0" border="1" style="border-collapse: collapse;">
        <tr>
            <td><strong>Id Anamnesis</strong></td>
            <td><?php echo $data['id_anamnesis']; ?></td>
        </tr>
        <tr>
            <td><strong>Id Pasien</strong></td>
            <td><?php echo $data['id_pasien']; ?></td>
        </tr>
        <tr>
            <td><strong>Keadaan</strong></td>
            <td><?php echo $data['keadaan_baik']; ?></td>
        </tr>
        <tr>
            <td><strong>Kesadaran</strong></td>
            <td><?php echo $data['kesadaran']; ?></td>
        </tr>
        <tr>
            <td><strong>Tekanan Darah</strong></td>
            <td><?php echo $data['tekanan_darah']; ?></td>
        </tr>
        <tr>
            <td><strong>Nadi</strong></td>
            <td><?php echo $data['nadi']; ?></td>
        </tr>
        <tr>
            <td><strong>Pernapasan</strong></td>
            <td><?php echo $data['pernapasan']; ?></td>
        </tr>
        <tr>
            <td><strong>Suhu</strong></td>
            <td><?php echo $data['suhu']; ?></td>
        </tr>
        <tr>
            <td><strong>Halusinasi</strong></td>
            <td><?php echo $data['halusinasi']; ?></td>
        </tr>
        <tr>
            <td><strong>Paranoid</strong></td>
            <td><?php echo $data['paranoid']; ?></td>
        </tr>
        <tr>
            <td><strong>Emosi Labil</strong></td>
            <td><?php echo $data['emosi_labil']; ?></td>
        </tr>
        <tr>
            <td><strong>Introvert</strong></td>
            <td><?php echo $data['introvert']; ?></td>
        </tr>
        <tr>
            <td><strong>Catatan Tambahan</strong></td>
            <td>
                <?php
                    if (!empty($data['catatan_tambahan'])) {
                        $array_catatan = explode("; ", $data['catatan_tambahan']);
                        $array_jawaban = explode("; ", $data['jawaban_tambahan']);
                        echo "<ul style='margin: 0; padding-left: 20px;'>";
                        for ($i = 0; $i < count($array_catatan); $i++) {
                            echo "<li><em>{$array_catatan[$i]}</em>: {$array_jawaban[$i]}</li>";
                        }
                        echo "</ul>";
                    } else {
                        echo "-";
                    }
                ?>
            </td>
        </tr>
    </table>
</div>

<?php 
    }else {
      
        // TAMPILAN TABEL
?>

    <!-- BODY -->
    <table width="100%" class="tblcms2">
        <tr>
            <th class="th_border cell">No</th>
            <th align="center" class="th_border cell">Id Anamnesis</th>
            <th align="center" class="th_border cell">Id Pasien</th>
            <th align="center" class="th_border cell">Keadaan </th>
            <th align="center" class="th_border cell">Kesadaran</th>
            <th align="center" class="th_border cell">Tekanan Darah</th>
            <th align="center" class="th_border cell">Nadi</th>
            <th align="center" class="th_border cell">Pernapasan</th>
            <th align="center" class="th_border cell">Suhu</th>
            <th align="center" class="th_border cell">Halusinasi</th>
            <th align="center" class="th_border cell">Paranoid</th>
            <th align="center" class="th_border cell">Emosi Labil</th>
            <th align="center" class="th_border cell">Introvert</th>
            <th align="center" class="th_border cell">Catatan Tambahan</th>
            
        </tr>

        <tbody>
            <?php
            $no = 0;
            foreach ($datas as $data) {
            ?>
                <tr class="event2">
                    <td align="center" width="50"><?php $no = $no + 1;
                                                    echo $no; ?></td>
                    <td align="center"><?php echo $data['id_anamnesis']; ?></td>
                    <td align="center"><?php echo $data['id_pasien']; ?></td>
                    <td align="center"><?php echo $data['keadaan_baik']; ?></td>
                    <td align="center"><?php echo $data['kesadaran']; ?></td>
                    <td align="center"><?php echo $data['tekanan_darah']; ?></td>
                    <td align="center"><?php echo $data['nadi']; ?></td>
                    <td align="center"><?php echo $data['pernapasan']; ?></td>
                    <td align="center"><?php echo $data['suhu']; ?></td>
                    <td align="center"><?php echo $data['halusinasi']; ?></td>
                    <td align="center"><?php echo $data['paranoid']; ?></td>
                    <td align="center"><?php echo $data['emosi_labil']; ?></td>
                    <td align="center"><?php echo $data['introvert']; ?></td>
                    <td colspan="2" style="max-height: 100px">
    <div style="width: max-content;">
    <?php
     $array_catatan = explode("; ",$data['catatan_tambahan']);
     $array_jawaban = explode("; ", $data["jawaban_tambahan"]);

    $counter = 0;
    foreach($array_catatan as $catatan){
        if(empty($data['catatan_tambahan'])){
            echo "-" ;
        }
        if(!empty($catatan)){
    ?>
    <div class="d-inline-block text-capitalize me-2"><?php echo $catatan ?>?<br/><?php echo $array_jawaban[$counter] ?></div>
    <?php $counter++; } } ?>
    </div>
</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <!-- BODY -->
<?php
    }
} 
?>


    <!-- FOOTER -->
    <p class="auto-style3"><?php echo \App\RCore\Setting::instance()->formatwaktu(); ?>
    </p>
    <p class="auto-style3"><?php echo \App\RCore\Setting::instance()->ttd; ?></p>
    <p class="auto-style3">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    </p>
    <p class="auto-style3"><?php echo \App\RCore\Setting::instance()->siapa; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        &nbsp;</p>
    <p class="auto-style3"></p>

