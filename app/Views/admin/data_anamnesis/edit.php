<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$this->section("halaman");

$list_catatan = explode("; ", $data["catatan_tambahan"]);
$list_jawaban = explode("; ", $data["jawaban_tambahan"]);

?>

<a href="<?php index(); ?>">
  <?php btn_kembali(' KEMBALI'); ?>
</a>

<br><br>

<div class="content-box">
  <div class="content-box-header" style="height: 39px">Edit<h3></h3>
  </div>
  <form action="" enctype="multipart/form-data" method="post">
    <div class="content-box-content">
      <div id="postcustom">
        <table <?php tabel_in(100, '%', 0, 'center'); ?>>
          <tbody>
            <?php
            if (!isset($_GET['proses'])) {
            ?>
            <script>
            alert("AKSES DITOLAK");
            location.href = "index.php";
            </script>
            <?php
            die();
            }
            ?>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Id Anamnesis <span class="highlight">*</span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="readonly" readonly value="<?= $data ['id_anamnesis'] ?>" name="id_anamnesis"
                  placeholder="id_anamnesis" id="id_anamnesis" required="required">
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label for="id_pasien">Pasien <span class="highlight">*</span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <select class='' name="id_pasien" id="id_pasien" required="required">
                  <option value="<?= $data['id_pasien'] ?>">
                    <?= $data['id_pasien'] ?>
                  </option>
                  <?php
                  combo_database2("data_pasien", "id_pasien", "nama_lengkap", null);
                  ?>
                </select>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Keadaan<span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <textarea class='' name="keadaan_baik" id="keadaan_baik" placeholder="Keadaan Baik"
                  required="required"><?= $data ['keadaan_baik'] ?></textarea>
                <?= show_error_message($validation ? $validation->getError("keadaan_baik") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Kesadaran <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <textarea class='' name="kesadaran" id="kesadaran" placeholder="Kesadaran"
                  required="required"><?= $data ['kesadaran'] ?></textarea>
                <?= show_error_message($validation ? $validation->getError("kesadaran") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Tekanan Darah <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='' type="text" name="tekanan_darah" id="tekanan_darah" placeholder="Tekanan Darah"
                  required="required" value="<?= $data ['tekanan_darah'] ?>">
                <?= show_error_message($validation ? $validation->getError("tekanan_darah") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Nadi <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='' type="text" name="nadi" id="nadi" placeholder="Nadi" required="required"
                  value="<?= $data ['nadi'] ?>">
                <?= show_error_message($validation ? $validation->getError("nadi") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Pernapasan <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='' type="text" name="pernapasan" id="pernapasan" placeholder="Pernapasan"
                  required="required" value="<?= $data ['pernapasan'] ?>">
                <?= show_error_message($validation ? $validation->getError("pernapasan") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Suhu <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='' type="text" name="suhu" id="suhu" placeholder="Suhu" required="required"
                  value="<?= $data ['suhu'] ?>">
                <?= show_error_message($validation ? $validation->getError("suhu") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Halusinasi <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="radio" value="ya" name="halusinasi" id="halusinasi1" <?= $data ['halusinasi'] == "ya" ? "checked" : "" ?> required>
                <label for="halusinasi1">Ya</label>
                <input type="radio" value="tidak" name="halusinasi" id="halusinasi2" <?= $data ['halusinasi'] == "tidak" ? "checked" : "" ?>  required>
                <label for="halusinasi2">Tidak</label>
                <?= show_error_message($validation ? $validation->getError("halusinasi") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Paranoid <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="radio" value="ya" name="paranoid" id="paranoid1" <?= $data ['paranoid'] == "ya" ? "checked" : "" ?> required>
                <label for="paranoid1">Ya</label>
                <input type="radio" value="tidak" name="paranoid" id="paranoid2" <?= $data ['paranoid'] == "tidak" ? "checked" : "" ?> required>
                <label for="paranoid2">Tidak</label>
                <?= show_error_message($validation ? $validation->getError("paranoid") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Emosi labil <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="radio" value="ya" name="emosi_labil" id="emosi_labil1" <?= $data ['emosi_labil'] == "ya" ? "checked" : "" ?> required>
                <label for="emosi_labil1">Ya</label>
                <input type="radio" value="tidak" name="emosi_labil" id="emosi_labil2" <?= $data ['emosi_labil'] == "tidak" ? "checked" : "" ?> required>
                <label for="emosi_labil2">Tidak</label>
                <?= show_error_message($validation ? $validation->getError("emosi_labil") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Introvert <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="radio" value="ya" name="introvert" id="introvert1" <?= $data ['introvert'] == "ya" ? "checked" : "" ?> required>
                <label for="introvert1">Ya</label>
                <input type="radio" value="tidak" name="introvert" id="introvert2" <?= $data ['introvert'] == "tidak" ? "checked" : "" ?> required>
                <label for="introvert2">Tidak</label>
                <?= show_error_message($validation ? $validation->getError("introvert") : null); ?>
              </td>
            </tr>

            <tr>
              <td width="25%" class="leftrowcms">
                <label>Catatan Tambahan <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <a class="btn btn-sm btn-outline-success" onclick="tambah()">Tambah Catatan <iclass="fa fa-plus ms-1"></iclass=></a><br />
                <!-- START: Auto isi data -->
                <?php
                  $counter = 0;
                  foreach($list_catatan as $catatan){
                      if(!empty($catatan)){
                ?>
                <div class="input-group mt-1 mb-0">
                  <span class="input-group-text bg-success-subtle border-secondary">?</span>
                  <input type="text" name="catatan[]" value="<?=$catatan?>"
                    class="form-control w-25 border-secondary" placeholder="Nama Biaya" required>
                </div>
                <div class="input-group mb-2 mt-1">
                  <span class="input-group-text bg-success-subtle border-secondary">=</span>
                  <input type="text" name="jawaban[]" value="<?=$list_jawaban[$counter]?>"
                    class="form-control border-secondary" required>
                </div>
                <?php $counter++; } } ?>
                <!-- END: Auto isi data -->
                <div id="container-catatan">
                </div>
              </td>
            </tr>

            <tr>
              <td width="25%" class="leftrowcms">
                <label>Tanggal dibuat<span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='' type="date" name="tanggal_dibuat" id="tanggal_dibuat" placeholder="Tanggal dibuat"
                  required="required" value="<?= $data ['tanggal_dibuat'] ?>">
                <?= show_error_message($validation ? $validation->getError("tanggal_dibuat") : null); ?>
              </td>
            </tr>

          </tbody>
        </table>
        <div class="content-box-content">
          <center>
            <?php btn_update(' UPDATE'); ?>
          </center>
        </div>
      </div>
    </div>
  </form>
<?php
$this->endsection();
?>

<?php $this->section("script"); ?>
  <script>
  function tambah() {
    let wadah = document.createElement("div");
    wadah.innerHTML = '' +
      '<div class="input-group w-100 mb-0 mt-2">' +
      '<span class="input-group-text bg-success-subtle border-secondary">?</span>' +
      '<input type="text" name="catatan[]" class="form-control border-secondary" placeholder="Pertanyaan">' +
      '</div>' +
      '<div class="input-group w-100 mt-1 mb-2">' +
      '<span class="input-group-text bg-success-subtle border-secondary">=</span>' +
      '<input type="text" name="jawaban[]" class="form-control border-secondary" placeholder="jawaban">' +
      '</div>';
    document.getElementById("container-catatan").appendChild(wadah);
  }
  </script>
  <?php $this->endsection(); ?>