<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$list_biaya = explode("; ",$data['nama_biaya']);
$list_harga = explode("; ",$data['harga']);
$list_kuantitas = explode("; ",$data['kuantitas']);
$data_pasien = \App\Repo\admin\DataPembayaranRepo::get_data_pasien_by_medis($data['id_rekam_medis']);
?>

<?=$this->section("style");?>
<style>
.kop-surat{
  display: none;
}
@media print {
  @page {
     /* Keyword values for absolute size */
    size: statement;
    margin: 5px;
  }
  /* All your print styles go here */
  body{
    visibility: hidden;
  }
  #print-section{
    width:100vw;
    visibility: visible;
    position: fixed;
    left: 0;
    top: 0;
  }
  .kop-surat{
    display: block;
  }
}
</style>
<?=$this->endSection();?>

<?=$this->section("halaman");?>
<a href="<?php index(); ?>" class="me-3"> <?php btn_kembali(' KEMBALI'); ?></a>
<a class="btn btn-success rounded-0 pe-4 float-end" onclick="document.title='Detail Pembayaran'; window.print()"><i class="fa fa-print"></i>Cetak</a>

<br><br>

<div id="print-section">
  <div class="kop-surat mb-3">
    <div class="text-center mt-4" style="margin-bottom: -5px">Klinik Kesehatan mental</div>
    <div class="text-center text-decoration-underline fs-3">Yayasan Auli Rahma</div>
    <div class="text-center">Sumber Rejo, Kec. Kemiling, Lampung 35153</div>
  </div>
  <div class="text-center fs-5 mb-3">Detail Pembayaran</div>
  <div class="content-box-content">
    <table class="table table-sm table-borderless">
      <tbody>
        <tr>
          <td width="25%">ID Pembayaran</td>
          <td width="2%">:</td>
          <td><?php echo $data['id_pembayaran']; ?></td>
        </tr>
        <tr>
          <td width="25%">ID Rekam Medis</td>
          <td width="2%">:</td>
          <td>
            <?php echo $data['id_rekam_medis']; ?>
          </td>
        </tr>
        <tr>
          <td width="25%">Nama Pasien</td>
          <td width="2%">:</td>
          <td>
            <?php 
                echo $data_pasien['nama_lengkap'];
            ?>
          </td>
        </tr>
        <tr>
          <td width="25%">Tanggal Masuk</td>
          <td width="2%">:</td>
          <td>
            <?php 
                echo $data_pasien['tanggal_masuk'];
            ?>
          </td>
        </tr>
      </tbody>
    </table>
    <table class="table table-borderless">
      <thead style="border-bottom: 1px solid black">
        <tr>
          <td>Deskripsi</td>
          <td>Qty</td>
          <td>Harga</td>
          <td>Total</td>
        </tr>
      </thead>
      <tbody>
        <?php
        $counter = 0;
        foreach ($list_biaya as $nama_biaya) {
            if($nama_biaya != ""){
                $total = $list_kuantitas[$counter]*$list_harga[$counter];
        ?>
        <tr>
          <td><?=$nama_biaya?></td>
          <td><?=$list_kuantitas[$counter]?></td>
          <td><?=format_rupiah($list_harga[$counter])?></td>
          <td><?=format_rupiah($total)?></td>
        </tr>
        <?php $counter++; }} ?>
      </tbody>
      <tfoot  style="border-top: 1px solid black">
        <tr>
            <td class="fw-bold" colspan="3">Total</td>
            <td class="fs-6 fw-bold"><?=format_rupiah($data['total'])?></td>
        </tr>
        <tr>
            <td colspan="3">Tunai</td>
            <td class="fs-6 "><?=format_rupiah($data['tunai'])?></td>
        </tr>
        <tr><td colspan="4"><hr class="m-0 p-0"/></td></tr>
        <tr>
            <td colspan="3">Kembalian</td>
            <?php $kembalian = $data["tunai"] - $data["total"]; ?>
            <td class="fs-6 border-dark"><?=format_rupiah($kembalian)?></td>
        </tr>
      </tfoot>
    </table>
    <div class="text-center fs-5">Tanggal Pembayaran</div>
    <div class="text-center fs-4 mb-4"><?=$data['tanggal']?></div>
  </div>
</div>
<?php
$this->endSection();
?>