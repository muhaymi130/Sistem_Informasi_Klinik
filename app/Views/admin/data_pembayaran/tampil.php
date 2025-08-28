<?= $this->extend(\Config\Setting::instance()->tmp_views()) ?>
<?php
include dirname(__FILE__) . '/index.php';

$this->section('halaman');
// $diag_data = \app\repo\admin\DataPembayaranrepo::match_tanggal(date("Y-m"));
// $stringV = -5;
// for($count=1; $count<=6; $count++){
//   $total_per_bulan = 0;
//   $getData = \app\repo\admin\DataPembayaranrepo::match_tanggal(date('Y-m', strtotime(date('Y-m')." {$stringV} month")));
//   foreach($getData as $perbulan){
//     $total_per_bulan += $perbulan['total'];
//   }
//   echo $total_per_bulan." - ";
//   $stringV++;
// }
// die;
?>

<div>
  <a data-bs-toggle="modal" data-bs-target="#TambahModal"><?php btn_tambah('Tambah'); ?></a>
  <?php /*
    <a target="blank" href="cetak.php?berdasarkan=data_pembayaran&jenis=xls&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
  <?php btn_export('Export Excel'); ?>
  </a>

  <a target="blank"
    href="cetak.php?berdasarkan=data_pembayaran&jenis=print&pakaiperperiode=<?php echo $status_pakaiperperiode; ?>">
    <?php btn_cetak('Cetak'); ?>
  </a>
  */
  ?>
  <a href="<?php index(); ?>">
    <?php btn_refresh('Refresh'); ?>
  </a>

  <br><br>
  <div id="chart" class="mb-4"></div>

  <form name="formcari" id="formcari" action="" method="get">
    <fieldset>
      <table>
        <tbody>
          <tr>
            <td>Berdasarkan</td>
            <td>:</td>
            <td>
              <!-- <input value="" name="Berdasarkan" id="Berdasarkan" > -->
              <select class="form-select selectpicker" data-live-search="true" name="Berdasarkan" id="Berdasarkan">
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
        <th>ID Pembayaran</th>
        <th>ID Rekam Medis</th>
        <th class="th_border cell">Tanggal</th>
      </tr>

      <tbody>
        <?php
                $no = ($pager->getCurrentPage() - 1) * $pager->getPerPage();

                foreach ($data_pembayaran as $data) { ?>
        <tr class="event2">
          <td class="th_border cell" width="200">
            <table border="0">
              <tr>
                <td>
                  <a href="<?php index(); ?>/detail?proses=<?= encrypt($data['id_pembayaran']); ?>">
                    <?php btn_detail('Detail'); ?></a>
                </td>
                <td>
                  <a onclick="hapus_data('<?= encrypt($data['id_pembayaran']); ?>')">
                    <?php btn_hapus(''); ?></a>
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
          <td><?php echo $data['id_pembayaran']; ?></td>
          <td>
            <?php echo $data['id_rekam_medis']; ?>
          </td>
          <td><?php echo $data['tanggal']; ?></td>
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
</div>

<!-- Modal -->
<div class="modal fade" id="TambahModal" tabindex="-1" aria-labelledby="TambahModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="TambahModalLabel">Tambah Data Pembayaran</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?=current_url()?>/tambah" method="POST">
        <div class="modal-body">
            <div class="mb-2">Berdasarkan ID Rekam Medis:</div>
            
                <select class="form-select" name="id_rekam_medis" required>
                    <option value="">- Pilih Rekam Medis -</option>
                    <?php foreach($data_rekam_medis as $data_rm){ ?>
                        <option value="<?=$data_rm['id_rekam_medis']?>">
                            <?=$data_rm['id_rekam_medis']?> 
                            (<?php
                                $data_pasien = \App\Repo\admin\DataRekamMedisRepo::get_data_pasien($data_rm['id_pasien']);
                                if ($data_pasien) {
                                    echo $data_pasien['nama_lengkap'];
                                }
                            ?>)
                        </option>
                    <?php } ?>
                    
                </select>
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Lanjutkan</button>
      </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?php
$this->section("script");
?>
<script src="<?=base_url()?>/data/cssjs/apexcharts/dist/apexcharts.js"></script>

<script>
var options = {
  chart: {
    type: 'line',
    height: '30%' 
  },
  title: {
    text: "Pembayaran Bulanan Pasien (6 Bulan Terakhir)",
    align: 'left',
    margin: 10,
    offsetX: 0,
    offsetY: 0,
    floating: false,
    style: {
      fontSize:  '14px',
      fontWeight:  'bold',
      fontFamily:  undefined,
      color:  '#263238'
    },
  },
  series: [{
    name: 'Total Bulanan',
    data: [
      <?php
      $diag_data = \app\repo\admin\DataPembayaranrepo::match_tanggal(date("Y-m"));
      $stringV = -5;
      for($count=1; $count<=6; $count++){
        $total_per_bulan = 0;
        $getData = \app\repo\admin\DataPembayaranrepo::match_tanggal(date('Y-m', strtotime(date('Y-m')." {$stringV} month")));
        foreach($getData as $perbulan){
          $total_per_bulan += $perbulan['total'];
        }
        echo $total_per_bulan.", ";
        $stringV++;
      }
      ?>
    ]
  }],
  xaxis: {
    categories: [
      <?php 
      $stringV = -5;
      for($count=1; $count<=6; $count++){
        echo "'".date('m-y', strtotime(date('Y-m')." {$stringV} month"));
        echo "', ";
        $stringV++;
      }
      ?>
    ]
  }
}

var chart = new ApexCharts(document.querySelector("#chart"), options);

chart.render();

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
      window.location = `<?=base_url()?>/admin/data_pembayaran/hapus/${id}`;
    }
  })
}

function tambah() {
  Swal.fire({
    title: "Do you want to save the changes?",
    showDenyButton: true,
    showCancelButton: true,
    confirmButtonText: "Save",
    denyButtonText: `Don't save`
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      Swal.fire("Saved!", "", "success");
    } else if (result.isDenied) {
      Swal.fire("Changes are not saved", "", "info");
    }
  })
};
</script>

<?php
$this->endSection();
?>