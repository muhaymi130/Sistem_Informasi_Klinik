<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$this->section("halaman");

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
                <label>NIK Keluarga Pasien<span class="highlight">*</span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="number" readonly value="<?= $data ['id_anggota_keluarga'] ?>" name="id_anggota_keluarga"
                  placeholder="id_anggota_keluarga" id="id_anggota_keluarga" required="required">
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Pasien <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <select class='w-50' name="id_pasien" id="id_pasien" required="required">
                  <option value="<?= $data['id_pasien'] ?>">
                    - <?= $data['id_pasien'] ?> (
                    <?php
                                    $data_pasien = \app\repo\admin\DataAnggotaKeluargarepo::get_data_pasien($data['id_pasien']);
                                    if ($data_pasien) {
                                        echo $data_pasien['nama_lengkap'];
                                    }
                                    ?>
                    ) -
                  </option>
                  <?php
                                combo_database2("data_pasien", "id_pasien", "id_petugas", null);
                                ?>
                </select>
                <?= show_error_message($validation ? $validation->geterror("id_pasien") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Nama <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <textarea class='w-50' name="nama" id="nama" placeholder="Nama"
                  required="required"><?= $data ['nama'] ?></textarea>
                <?= show_error_message($validation ? $validation->getError("nama") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Alamat <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <textarea class='w-50' name="alamat" id="alamat" placeholder="Alamat"
                  required="required"><?= $data ['alamat'] ?></textarea>
                <?= show_error_message($validation ? $validation->getError("alamat") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>No Telepon <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='w-50' type="text" name="no_telepon" id="no_telepon" placeholder="No Telepon"
                  required="required" value="<?= $data ['no_telepon'] ?>">
                <?= show_error_message($validation ? $validation->getError("no_telepon") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Username <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='w-50' type="text" name="username" id="username" placeholder="Username" required="required"
                  value="<?= $data ['username'] ?>">
                <?= show_error_message($validation ? $validation->getError("username") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Password <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
              <input type="text" id="inputText" placeholder="Buat Password Baru di Sini" />
              <a href="#" onclick="generateMD5()" class="button">Generate MsD5</a>
    <div id="result" class="margin-top: 20px; font-weight: bold;"></div>

                <input class='w-50' type="text" name="password" id="password" placeholder="Password" required="required"
                  value="<?= $data['password'] ?>">
                <?= show_error_message($validation ? $validation->getError("password") : null); ?>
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
  <script>
        function generateMD5() {
            const inputText = document.getElementById('inputText').value;
            const md5Hash = md5(inputText);
            document.getElementById('password').value = md5Hash;
        }
        // Fungsi MD5 sederhana
        function md5(string) {
            // Menggunakan CryptoJS untuk menghitung MD5
            return CryptoJS.MD5(string).toString();
        }
    </script>
<!-- Tambahkan library CryptoJS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.js"></script>
  <?php
    $this->endsection();
    ?>