<?= $this->extend(\Config\Setting::instance()->tmp_views()) ?>
<?php
include dirname(__FILE__) . '/index.php';
$this->section('halaman');
?>
<h5>
  Selamat datang, <?= $_SESSION["username"]?>
</h5>
<hr />
Data Statistik<br /><br />
<div class="row row-cols-1 row-cols-sm-3 g-4">
  <div class="col">
    <div class="card border-success mb-3" style="max-width: 18rem;">
      <div class="card-header">Data Pasien</div>
      <div class="card-body text-success">
        <h5 class="card-title"><?=count($pasien)?></h5>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border-success mb-3" style="max-width: 18rem;">
      <div class="card-header">Data Petugas</div>
      <div class="card-body text-success">
        <h5 class="card-title"><?=count($petugas)?></h5>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border-success mb-3" style="max-width: 18rem;">
      <div class="card-header">Data Keluarga</div>
      <div class="card-body text-success">
        <h5 class="card-title"><?=count($keluarga)?></h5>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card border-dark mb-3" style="max-width: 18rem;">
    <div>
   <?php
   date_default_timezone_set('Asia/Jakarta');
   echo ' Bandar Lampung, ' . date('d F Y');
   ?>
</div>
      <div class="card-body text-dark">
        <h5 class="card-title" id="jam"></h5>
      </div>
    </div>
  </div>
</div>
<script>
  var span = document.getElementById('jam');

function time() {
  var d = new Date();
  var s = d.getSeconds();
  var m = d.getMinutes();
  var h = d.getHours();
  span.textContent = 
    ("0" + h).substr(-2) + ":" + ("0" + m).substr(-2) + ":" + ("0" + s).substr(-2);
}

setInterval(time, 1000);
</script>
<?php
$this->endSection();
?>