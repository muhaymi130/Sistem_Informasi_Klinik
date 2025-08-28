<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';
$this->section("style");?>
<?= $this->endSection(); ?>
<?= $this->section("halaman"); ?>
<a href="<?php index(); ?>">
  <?php btn_kembali(' KEMBALI'); ?>
</a>

<br><br>

<div class="content-box">
  <div class="content-box-header" style="height: 39px">Tambah<h3></h3>
  </div>
  <form action="" enctype="multipart/form-data" method="post">
    <div class="content-box-content">
      <div id="postcustom">
        <table <?php tabel_in(100, '%', 0, 'center');  ?>>
          <tbody>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Id Anamnesis <span class="highlight">*</span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="readonly" class='w-50' readonly
                  value="<?php echo id_otomatis("data_anamnesis", "id_anamnesis", "10"); ?>" name="id_anamnesis"
                  placeholder="id_anamnesis" id="id_anamnesis" required="required">
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Pasien <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <select class='w-50' name="id_pasien" id="id_pasien" required="required">
                  <?php
                                    combo_database2("data_pasien", "id_pasien", "nama_lengkap", null);
                                    ?>
                </select>
                <?= show_error_message($validation ? $validation->geterror("id_pasien") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Keadaan <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <textarea class='w-50' name="keadaan_baik" id="keadaan_baik" placeholder="Keadaan Baik"
                  required="required" value="<?= set_value('keadaan_baik') ?>"></textarea>
                <?= show_error_message($validation ? $validation->getError("keadaan_baik") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Kesadaran <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <textarea class='w-50' name="kesadaran" id="kesadaran" placeholder="Kesadaran" required="required"
                  value="<?= set_value('kesadaran') ?>"></textarea>
                <?= show_error_message($validation ? $validation->getError("kesadaran") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Tekanan Darah <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='w-50' type="text" name="tekanan_darah" id="tekanan_darah" placeholder="Tekanan Darah"
                  required="required" value="<?= set_value('tekanan_darah') ?>">
                <?= show_error_message($validation ? $validation->getError("tekanan_darah") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Nadi <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='w-50' type="text" name="nadi" id="nadi" placeholder="Nadi" required="required"
                  value="<?= set_value('nadi') ?>">
                <?= show_error_message($validation ? $validation->getError("nadi") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Pernapasan <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='w-50' type="text" name="pernapasan" id="pernapasan" placeholder="Pernapasan"
                  required="required" value="<?= set_value('pernapasan') ?>">
                <?= show_error_message($validation ? $validation->getError("pernapasan") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Suhu <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='w-50' type="text" name="suhu" id="suhu" placeholder="Suhu" required="required"
                  value="<?= set_value('suhu') ?>">
                <?= show_error_message($validation ? $validation->getError("suhu") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Halusinasi <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="radio" value="ya" name="halusinasi" id="halusinasi1" required>
                <label for="halusinasi1">Ya</label>
                <input type="radio" value="tidak" name="halusinasi" id="halusinasi2" required>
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
                <input type="radio" value="ya" name="paranoid" id="paranoid1" required>
                <label for="paranoid1">Ya</label>
                <input type="radio" value="tidak" name="paranoid" id="paranoid2" required>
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
                <input type="radio" value="ya" name="emosi_labil" id="emosi_labil1" required>
                <label for="emosi_labil1">Ya</label>
                <input type="radio" value="tidak" name="emosi_labil" id="emosi_labil2" required>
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
                <input type="radio" value="ya" name="introvert" id="introvert1" required>
                <label for="introvert1">Ya</label>
                <input type="radio" value="tidak" name="introvert" id="introvert2" required>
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
                <a class="btn btn-sm btn-outline-success" onclick="tambah()">Tambah Catatan <i
                    class="fa fa-plus ms-1"></i></a><br />
                <div id="container-catatan">
                </div>
              </td>
              <tr>
                            <td width="25%" class="leftrowcms">
                                <label>Tanggal dibuat <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input class='' type="date" name="tanggal_masuk" id="tanggal_masuk" placeholder="Tanggal Masuk" required="required" value="<?= date('Y-m-d') ?>">
                                <?= show_error_message($validation ? $validation->getError("tanggal_masuk") : null); ?>
                            </td>
                        </tr>

          </tbody>
        </table>
        <div class="content-box-content">
          <center>
            <?php btn_simpan(' SIMPAN'); ?>
          </center>
        </div>
      </div>
    </div>
  </form>
  <?php $this->endsection(); ?>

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