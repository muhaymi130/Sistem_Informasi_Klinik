<?php
$this->extend(\Config\Setting::instance()->tmp_views());

$this->section("halaman");

?>

<a href="javascript:history.back()">
  <?php btn_kembali(' KEMBALI'); ?>
</a>

<br><br>

<div class="content-box">
  <div class="content-box-header" style="height: 39px">Detail
  </div>
  <div class="content-box-content">
    <table <?php tabel_in(100, '%', 0, 'center');  ?>>
      <tbody>
        <tr class="event3">
          <td class="clleft" colspan="3">
            Detail data obat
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
          <td class="clleft" width="25%">ID Obat</td>
          <td class="clleft" width="2%">:</td>
          <td class="clleft"><?php echo $data['id_obat']; ?></td>
        </tr>
        <tr>
          <td class="clleft" width="25%">Nama Obat</td>
          <td class="clleft" width="2%">:</td>
          <td class="clleft"><?php echo $data['nama_obat']; ?></td>
        </tr>
        <tr>
          <td class="clleft" width="25%">Harga</td>
          <td class="clleft" width="2%">:</td>
          <td class="clleft"><?php echo format_rupiah($data['harga']); ?> / <?php echo $data['satuan']; ?></td>
        </tr>

      </tbody>
    </table>
  </div>
</div>
<?php 
$this->endSection();
?>