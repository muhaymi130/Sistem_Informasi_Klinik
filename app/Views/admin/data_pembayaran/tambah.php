<?php

$this->extend(\Config\Setting::instance()->tmp_views());
include dirname(__FILE__) . '/index.php';

$this->section("halaman");
$array_obat = explode("; ",$data_r_medis['obat']);

?>
<a href="<?php index();?>">
    <?php btn_kembali(' KEMBALI');?>
</a>

<br><br>

<div class="content-box">
    <div class="content-box-header" style="height: 39px">
        Tambah
    </div>
    <form action="" enctype="multipart/form-data" method="post">
        <div class="content-box-content">
            <div id="postcustom">
                <table <?php tabel_in(100, '%', 0, 'center');?>>
                    <tbody>
                        <tr>
                            <td width="20%" class="leftrowcms">
                                <label>ID Pembayaran <span class="highlight">*</span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input type="readonly" readonly
                                    class="w-50 form-control bg-success-subtle border-secondary"
                                    value="<?php echo id_otomatis("data_pembayaran", "id_pembayaran", "10"); ?>"
                                    name="id_pembayaran" placeholder="id_pembayaran" id="id_pembayaran"
                                    required="required">
                            </td>
                        </tr>
                        <tr>
                            <td width="20%" class="leftrowcms">
                                <label for="id_rekam_medis">ID Rekam Medis <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input type="text" name="id_rekam_medis" id="id_rekam_medis"
                                    value="<?= $data_r_medis['id_rekam_medis'] ?>"
                                    class="w-50 form-control bg-success-subtle border-secondary"
                                    list="datalist_id_rekam_medis" required readonly>
                                <datalist id="datalist_id_rekam_medis">
                                    <?php
                  combo_database2("data_rekam_medis", "id_rekam_medis", "id_pasien", null);
                  ?>
                                </datalist>
                                <?=show_error_message($validation ? $validation->getError("id_rekam_medis") : null);?>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%" class="leftrowcms">
                                <label>Biaya <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <a class="btn btn-sm btn-outline-success" onclick="tambah()">Tambah Biaya <i
                                        class="fa fa-plus ms-1"></i></a><br />
                                <div id="container-biaya">
                                    <!-- Kolom Biaya Administrasi dengan nilai bawaan -->
                                    <div class="input-group my-2">
                                        <input type="text" name="nama_biaya[]"
                                            class="form-control w-25 border-secondary bg-success-subtle"
                                            placeholder="Nama Biaya" value="Biaya Administrasi" readonly required>
                                        <span class="input-group-text bg-success-subtle border-secondary">Rp.</span>
                                        <input type="text" name="harga[]" oninput="jumlahkan()"
                                            class="form-control format-harga border-secondary" placeholder="0"
                                            value="50000" required>
                                        <span class="input-group-text bg-success-subtle border-secondary">x</span>
                                        <input type="number" name="kuantitas[]" oninput="jumlahkan()"
                                            class="form-control border-secondary" placeholder="Kuantitas" value="1"
                                            required>
                                    </div>
                                    <!-- START: Auto isi data obat -->
                                    <?php
                    foreach($array_obat as $nama_obat){
                        if(!empty($nama_obat)) {
                            $harga_obat = \App\Repo\admin\DataObatRepo::get_harga_by_name($nama_obat);
                    ?>
                                    <div class="input-group my-2">
                                        <input type="text" name="nama_biaya[]" value="[Obat] <?=$nama_obat?>"
                                            class="form-control w-25 border-secondary" placeholder="Nama Biaya"
                                            required>
                                        <span class="input-group-text bg-success-subtle border-secondary">Rp.</span>
                                        <input type="text" name="harga[]" value="<?=$harga_obat?>" oninput="jumlahkan()"
                                            class="form-control format-harga border-secondary" placeholder="0" required>
                                        <span class="input-group-text bg-success-subtle border-secondary">x</span>
                                        <input type="number" name="kuantitas[]" value="1" oninput="jumlahkan()"
                                            class="form-control border-secondary" placeholder="Kuantitas" required>
                                    </div>
                                    <?php } } ?>
                                    <!-- END: Auto isi data obat -->
                                </div>
                                <?=show_error_message($validation ? $validation->getError("nama_biaya") : null);?>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%" class="leftrowcms">
                                <label>Total Biaya<span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <div class="input-group my-2">
                                    <span class="input-group-text bg-success-subtle border-success">Rp</span>
                                    <span id="label-harga" class="input-group-text border-success"></span>
                                </div>
                                <input class='d-none' type="text" name="total" id="total" value="" required>
                                <?=show_error_message($validation ? $validation->getError("total") : null);?>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%" class="leftrowcms">
                                <label>Tunai<span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <div class="input-group my-2 text-start">
                                    <span class="input-group-text bg-success-subtle border-success">Rp</span>
                                    <input oninput="kembalianf()" type="text" name="tunai" id="tunai"
                                        class='border-success format-harga form-control' autocomplete="off"
                                        placeholder="Jumlah tunai" required>
                                    <span class="input-group-text bg-success-subtle border-success">Kembalian</span>
                                    <input id="kembalian" class="form-control border-success" placeholder="Belum dihitung"  required >
                                    <?=show_error_message($validation ? $validation->getError("total") : null);?>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%" class="leftrowcms">
                                <label>Tanggal Pembayaran <span class="highlight"></span></label>
                            </td>
                            <td width="2%">:</td>
                            <td>
                                <input type="date" value="<?=date('Y-m-d')?>" class='w-50 form-control border-secondary'
                                    name="tanggal" id="tanggal">

                                <?=show_error_message($validation ? $validation->geterror("tanggal") : null);?>
                            </td>
                        </tr>

                    </tbody>
                </table>
                <div class="content-box-content">
                    <center>
                        <?php btn_simpan(' SIMPAN');?>
                    </center>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
// Append to another element:
<?php $penambah = 1 ?>
var penambah = 1;

function tambah() {
    let wadah = document.createElement("div");
    wadah.innerHTML = '' +
        '<div class="input-group my-2">' +
        '<input type="text" name="nama_biaya[]" class="form-control w-25 border-secondary" placeholder="Nama Biaya" required>' +
        '<span class="input-group-text bg-success-subtle border-secondary">Rp.</span>' +
        '<input type="text" name="harga[]" id="tambahan-' + penambah +
        '" value="0" oninput="jumlahkan()" class="form-control border-secondary format-harga" placeholder="0" required>' +
        '<span class="input-group-text bg-success-subtle border-secondary">x</span>' +
        '<input type="number" name="kuantitas[]" value="1" oninput="jumlahkan()" class="form-control border-secondary" placeholder="Kuantitas" required>' +
        '</div>';
    document.getElementById("container-biaya").appendChild(wadah);
    new AutoNumeric('#tambahan-' + penambah, {
        allowDecimalPadding: false
    });
    penambah++;
}

function jumlahkan() {
    var vTotal = 0;
    let harga = document.getElementsByName('harga[]');
    let kuantitas = document.getElementsByName('kuantitas[]');

    for (let i = 0; i < harga.length; i++) {
        let a = harga[i];
        let b = kuantitas[i];
        console.log(a.value);
        console.log(parseInt(a.value.replaceAll(",", "")));
        // Menjumlah vTotal, menghilang kan koma dan menjadikan string to integer
        vTotal = vTotal + parseInt(a.value.replaceAll(",", "")) * parseInt(b.value.replaceAll(",", ""));
    }
    document.getElementById('label-harga').innerHTML = Intl.NumberFormat("en-US").format(vTotal);
    document.getElementById('total').value = vTotal;
    console.log(vTotal);
    kembalian();
}
jumlahkan();

function kembalianf() {
    let kembalian = 0;
    let vTotal = document.getElementById('total').value;
    let vTunai = document.getElementById('tunai').value;
    kembaliant = parseInt(vTunai.replaceAll(",", "")) - vTotal;

    if (kembaliant < 0) {
        document.getElementById('kembalian').value = '';

    } else {
        kembaliant = "Rp " + Intl.NumberFormat("en-US").format(kembaliant);
        document.getElementById('kembalian').value = kembaliant;

    }

    console.log("Kembalian: " + kembaliant);
}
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