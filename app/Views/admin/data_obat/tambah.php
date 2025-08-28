<?php
$this->extend(\Config\Setting::instance()->tmp_views());

$this->section("halaman");
?>
<a href="javascript:history.back()">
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
                <label>Id Obat <span class="highlight">*</span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <?php
                $data_obat = \App\Repo\admin\DataObatRepo::get_last_id();
                ?>
                <input type="readonly" readonly value="<?= "OBT_".$data_obat; ?>"
                  name="id_obat" class="form-control w-25 bg-success-subtle" placeholder="id_obat" id="id_obat" required readonly>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Nama Obat <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input class='form-control border-dark w-50' type="text" name="nama_obat" id="nama_obat" placeholder="nama obat"
                  required="required">
                <?= show_error_message($validation ? $validation->getError("nama_obat") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Harga <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <div class="input-group w-50">
                  <span class="input-group-text border-dark" id="basic-addon1">Rp</span>
                  <input type="text" class="form-control border-dark fnumeric" inputmode="numeric" name="harga" id="harga" placeholder="00" autocomplete="off" required>
                  <?= show_error_message($validation ? $validation->getError("harga") : null); ?>
                </div>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Bantuk Satuan <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <select class='form-select w-50' name="satuan" id="satuan" required>
                  <option value="pcs">Pcs / Pieces</option>
                  <option value="botol">Botol</option>
                  <option value="unit">Unit</option>
                </select>
                <?= show_error_message($validation ? $validation->getError("satuan") : null); ?>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/autonumeric/4.10.5/autoNumeric.min.js" integrity="sha512-EGJ6YGRXzV3b1ouNsqiw4bI8wxwd+/ZBN+cjxbm6q1vh3i3H19AJtHVaICXry109EVn4pLBGAwaVJLQhcazS2w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  anElement = new AutoNumeric('#harga', { 
    allowDecimalPadding: false
  });
</script>
<?php $this->endsection(); ?>