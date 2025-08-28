<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$this->section("halaman");

?>

<a href="javascript:history.back()">
    <?php btn_kembali(' KEMBALI'); ?>
</a>

<br><br>
<div class="content-box">
    <div class="content-box-header" style="height: 39px">Detail
        <h3 style="cursor: s-resize;"></h3>
    </div>

    <div class="content-box-content">
        <table <?php tabel_in(100, '%', 0, 'center');  ?>>
            <tbody>
                <tr class="event3">
                    <td class="clleft" colspan="3">
                        Detail data&nbsp;admin
                    </td>
                </tr>
                <?php

                if (!isset($_GET['proses'])) { ?>
                    <script>
                        alert("AKSES DITOLAK");
                        location.href = "index.php";
                    </script>
                <?php
                    die();
                }
                ?>
                <tr>
                    <td class="clleft" width="25%">ID Berita Acara Penderita Pulang</td>
                    <td class="clleft" width="2%">:</td>
                    <td class="clleft"><?php echo $data['id_berita_acara_penderita_pulang']; ?></td>
                </tr>
                <tr>
                    <td class="clleft" width="25%">NIK Pasien</td>
                    <td class="clleft" width="2%">:</td>
                    <td class="clleft">
                        <?php echo $data['id_pasien']; ?>
                    </td>
                </tr>
                <tr>
                    <td class="clleft" width="25%">File</td>
                    <td class="clleft" width="2%">:</td>
                    <td class="clleft"><a href="<?php echo base_url("uploads/$data[file]"); ?>">File Berita Acara Penderita Pulang</a></td>
                </tr>

               
                <tr>
                    <td class="clleft" width="25%">Tanggal dibuat</td>
                    <td class="clleft" width="2%">:</td>
                    <td class="clleft"><?php echo $data['tanggal_dibuat']; ?></td>
                </tr>

            </tbody>
        </table>
    </div>
</div>
<?php
$this->endSection();
?>