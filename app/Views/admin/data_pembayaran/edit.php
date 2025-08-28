<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$this->section("halaman");

$list_biaya = explode("; ", $data["nama_biaya"]);
$list_harga = explode("; ", $data["harga"]);
$list_kuantitas = explode("; ", $data["kuantitas"]);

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
                <label>ID Pembayaran <span class="highlight">*</span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <input type="readonly" class='w-50 form-control bg-success-subtle' value="<?= $data['id_pembayaran'] ?>"
                  name="id_pembayaran" placeholder="id_pembayaran" id="id_pembayaran" required readonly>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>ID Rekam Medis <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <select class='w-50 form-control bg-success-subtle' name="id_rekam_medis" id="id_rekam_medis" required readonly>
                  <option value="<?= $data['id_rekam_medis'] ?>">
                    - <?= $data['id_rekam_medis'] ?> (
                    <?php
                    $data_rekam_medis = \app\repo\admin\DataPembayaranrepo::get_data_rekam_medis($data['id_rekam_medis']);
                    if ($data_rekam_medis) {
                        echo $data_rekam_medis['id_pasien'];
                    }
                    ?>
                    ) -
                  </option>
                  <?php
                combo_database2("data_rekam_medis", "id_rekam_medis", "id_pasien", null);
                ?>
                </select>
                <?= show_error_message($validation ? $validation->geterror("id_rekam_medis") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Nama Biaya <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <a class="btn btn-sm btn-outline-success" onclick="tambah()">Tambah Biaya <i class="fa fa-plus ms-1"></i></a><br />
                <div id="container-biaya">
                  <!-- START: Auto isi data obat -->
                  <?php
                    $counter = 0;
                    foreach($list_biaya as $nama_biaya){
                        if(!empty($nama_biaya)){
                  ?>
                  <div class="input-group my-2">
                    <input type="text" name="nama_biaya[]" value="<?=$nama_biaya?>"
                      class="form-control w-25 border-secondary" placeholder="Nama Biaya" required>
                    <span class="input-group-text bg-success-subtle border-secondary">Rp.</span>
                    <input type="text" name="harga[]" value="<?=$list_harga[$counter]?>" oninput="jumlahkan()"
                      class="form-control format-harga border-secondary" placeholder="0" required>
                    <span class="input-group-text bg-success-subtle border-secondary">x</span>
                    <input type="number" name="kuantitas[]" value="<?=$list_kuantitas[$counter]?>" oninput="jumlahkan()"
                      class="form-control border-secondary" placeholder="Kuantitas" required>
                  </div>
                  <?php $counter++; } } ?>
                  <!-- END: Auto isi data obat -->
                </div>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Total <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
                <div class="input-group my-2">
                  <span class="input-group-text bg-success-subtle border-success">Rp</span>
                  <span id="label-harga" class="input-group-text border-success"><?= $data['total'] ?></span>
                </div>
                <input class='d-none' type="text" name="total" id="total" placeholder="Total" required
                  value="<?= $data['total'] ?>">
                <?= show_error_message($validation ? $validation->getError("total") : null); ?>
              </td>
            </tr>
            <tr>
              <td width="25%" class="leftrowcms">
                <label>Tanggal <span class="highlight"></span></label>
              </td>
              <td width="2%">:</td>
              <td>
              <input type="date" value="<?= $data['tanggal'] ?>" class='w-50 form-control border-secondary' name="tanggal" id="tanggal">
                <?= show_error_message($validation ? $validation->getError("tanggal") : null); ?>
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
</div>
<script>
// Append to another element:
function tambah() {
  let wadah = document.createElement("div");
  wadah.innerHTML = '' +
    '<div class="input-group my-2">' +
    '<input type="text" name="nama_biaya[]" class="form-control w-25 border-secondary" placeholder="Nama Biaya" required>' +
    '<span class="input-group-text bg-success-subtle border-secondary">Rp.</span>' +
    '<input type="text" name="harga[]" value="0" oninput="jumlahkan()" class="form-control border-secondary format-harga" placeholder="0" required>' +
    '<span class="input-group-text bg-success-subtle border-secondary">x</span>' +
    '<input type="number" name="kuantitas[]" value="1" oninput="jumlahkan()" class="form-control border-secondary" placeholder="Kuantitas" required>' +
    '</div>';
  document.getElementById("container-biaya").appendChild(wadah);
  AutoNumeric.multiple('.format-harga', {
    allowDecimalPadding: false
  });
}

function jumlahkan() {
  let total = 0;
  let harga = document.getElementsByName('harga[]');
  let kuantitas = document.getElementsByName('kuantitas[]');

  for (let i = 0; i < harga.length; i++) {
    let a = harga[i];
    let b = kuantitas[i];
    // Menjumlah total, menghilang kan koma dan menjadikan string to integer
    total = total + parseInt(a.value.replace(",", "")) * parseInt(b.value.replace(",", ""));
    document.getElementById('label-harga').innerHTML = Intl.NumberFormat().format(total);
    document.getElementById('total').value = total;
    console.log(a.value + " x " + b.value);
    console.log(total);
  }
}
jumlahkan();
</script>
<?php $this->endsection(); ?>
<?php $this->section("script"); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/autonumeric/4.10.5/autoNumeric.min.js"
  integrity="sha512-EGJ6YGRXzV3b1ouNsqiw4bI8wxwd+/ZBN+cjxbm6q1vh3i3H19AJtHVaICXry109EVn4pLBGAwaVJLQhcazS2w=="
  crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
let AutoNumVar = new AutoNumeric.multiple('.format-harga', {
  allowDecimalPadding: false
});
</script>
<?php $this->endsection(); ?>