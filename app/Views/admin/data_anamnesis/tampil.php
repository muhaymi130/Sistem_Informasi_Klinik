<?= $this->extend(\Config\Setting::instance()->tmp_views()) ?>
<?php
include dirname(__FILE__) . '/index.php';

$this->section('halaman')

?>

<div>
  <a href="<?=index();?>/tambah"><?php btn_tambah('Tambah'); ?></a>
  <?php /*
    <a target="blank" href="cetak.php?berdasarkan=data_anamnesis&jenis=xls&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
  <?php btn_export('Export Excel'); ?>
  </a>

  <a target="blank"
    href="cetak.php?berdasarkan=data_anamnesis&jenis=print&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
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
              <!-- <input value="" name="Berdasarkan" id="Berdasarkan" > --> <select class="form-control selectpicker"
                data-live-search="true" name="Berdasarkan" id="Berdasarkan">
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
              <!--<input class="form-control" type="text" name="isi" value="" >--> <input type="text" name="isi"
                value="">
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
        <th>Id Anamnesis</th>
        <th>Pasien</th>
        <th class="th_border cell">Keadaan</th>
        <th class="th_border cell">Kesadaran</th>
        <th class="th_border cell">Tekanan Darah</th>
        <th class="th_border cell">Nadi</th>
        <th class="th_border cell">Pernapasan</th>
        <th class="th_border cell">Suhu</th>
        <th class="th_border cell">Halusinasi</th>
        <th class="th_border cell">Paranoid</th>
        <th class="th_border cell">Emosi Labil</th>
        <th class="th_border cell">Introvert</th>
        <th colspan="2">Catatan Tambahan</th>
        <th>Tanggal dibuat</th>
      </tr>

      <tbody>
        <?php
        $no = ($pager->getCurrentPage() - 1) * $pager->getPerPage();

        foreach ($data_anamnesis as $data) { 
            $array_catatan = explode("; ",$data['catatan_tambahan']);
            $array_jawaban = explode("; ", $data["jawaban_tambahan"]);
        ?>
        <tr class="event2">
          <td class="th_border cell" align="center" width="200">
            <table border="0">
              <tr>
                <td>
                  <a href="<?php index(); ?>/detail?proses=<?= encrypt($data['id_anamnesis']); ?>">
                    <?php btn_detail('Detail'); ?></a>
                </td>
                <td>
                  <a href="<?php index(); ?>/edit?proses=<?= encrypt($data['id_anamnesis']); ?>">
                    <?php btn_edit('Edit'); ?></a>
                </td>
                <td>
                  <a onclick="hapus_data('<?= encrypt($data['id_anamnesis']); ?>')">
                    <?php btn_hapus('Hapus'); ?></a>
                </td>
              </tr>
            </table>
          </td>
          <td align="center" width="50">
            <?php
            $no = (($no + 1));
            echo $no;
            ?>
          </td>
          <td><?php echo $data['id_anamnesis']; ?></td>
          <td>
        <?php
            $data_pasien = \App\Repo\admin\DataAnggotaKeluargaRepo::get_data_pasien($data['id_pasien']);
            if ($data_pasien) {
                echo $data_pasien['nama_lengkap'];
            }
        ?>
          </td>
          <td><?php echo $data['keadaan_baik']; ?></td>
          <td><?php echo $data['kesadaran']; ?></td>
          <td><?php echo $data['tekanan_darah']; ?></td>
          <td><?php echo $data['nadi']; ?></td>
          <td><?php echo $data['pernapasan']; ?></td>
          <td><?php echo $data['suhu']; ?></td>
          <td><?php echo $data['halusinasi']; ?></td>
          <td><?php echo $data['paranoid']; ?></td>
          <td><?php echo $data['emosi_labil']; ?></td>
          <td><?php echo $data['introvert']; ?></td>
          <td colspan="2" style="max-height: 100px">
            <div style="width: max-content;">
              <?php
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
             <!-- ### Menambahkan kolom tanggal -->
             <td><?php echo tanggal_indo($data['tanggal_dibuat']); ?></td>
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
        window.location = `data_anamnesis/hapus/${id}`;
      }
    })
  }
  </script>

  <?php
$this->endSection();
?>