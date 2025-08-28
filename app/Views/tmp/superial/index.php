<!-- INDUK File untuk Admin modul -->
<?php

use App\RCore\Setting;
use App\RCore\Bridge;

$url = Setting::instance()->get_lokasi_tmp();

function home()
{
    return base_url("admin/home");
}

$avatar = Setting::instance()->get_avatar();
$siapa = Setting::instance()->siapa;
$copyright = Setting::instance()->copyright;
$judul = Setting::instance()->judul();

?>
<!DOCTYPE html>

<head>
  <title><?php if(empty($nama_halaman)){echo "Yayasan Aulia Rahma";}else{echo $nama_halaman;} ?></title>
  <!-- <link href="<?php echo $url; ?>css/bootstrap.min.css" rel="stylesheet"> -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css"
    integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="<?php echo $url; ?>css/font-awesome.min.css" rel="stylesheet">
  <link href="<?php echo $url; ?>lib/metisMenu/metisMenu.min.css" rel="stylesheet">
  <!-- Admin CSS + Old Bootstrap -->
  <link href="<?php echo $url; ?>css/scss/style.min.css" rel="stylesheet">
  <link href="<?php echo $url; ?>lib/expandingSearchBar/component.css" rel="stylesheet">
  <link href="<?php echo $url; ?>lib/customScrollbar/jquery.mCustomScrollbar.min.css" rel="stylesheet">
  <link href="<?php echo $url; ?>lib/hover/hover.css" rel="stylesheet">
  <link href="<?php echo $url; ?>lib/waves/waves.css" rel="stylesheet">
  <link href="<?php echo $url; ?>lib/dataTable/css/jquery.dataTables.css" rel="stylesheet">
  <style>
  .headerLogo {
    font-size: 1em;
  }

  body+a {
    text-decoration: none;
  }
  </style>
  <?= $this->renderSection('style') ?>
</head>

<body>
  <!-- Preloader -->
  <!-- <div class="preloader">
    <div class="la-ball-pulse la-2x">
    </div>
  </div> -->

  <header>
    <div id="headerMain">
      <div id="header">
        <div class="bg-success headerWrapper clearfix" style="height:60px">
          <div class="nawbarMainLeft" style="padding-top:7px">
            <!-- Logo di Judul-->
            <div class="mainLogo">
            </div>
            <div class="nawbarMainButtonWrapper">
              <button id="menuIcon" class="hamburger">
                <span></span>
              </button>
            </div>
            <div class="headerLogo">
              <a href="index.php"> <?php echo ucwords($judul); ?></a>
            </div>
            <!--headerLogo-->
          </div>
          <!--nawbarMainLeft-->
          <div class="nawbarMainRight" style="padding-top:7px">
            <ul class="nawbarMainMenu">
              <li><a id="toggle-link2" class="latestActivityIcon hvr-rectangle-out"><i class="fa fa-user"></i></a></li>
            </ul>
          </div>

          <div class="latestActivity">
            <div class="latestActivityHeader bg-success text-light">
              <div class="antBoxHeaderText">
                <span class="mainIcon"><i class="fa fa-user"></i></span><span class="mainContent"> Login
                  <?php echo ucwords($siapa); ?></span>
              </div>
              <!--mantBoxHeaderTexText-->
              <div class="antBoxHeaderIcon">
                <a class="text-light pull-right" href="#"><i class="fa fa-times"></i></a>
              </div>
              <!--antBoxHeaderIcon-->
            </div>
            <!--latestActivityHeader-->
            <!--latestActivityContent-->
            <div class="px-2 pb-2">
              <a href="<?=base_url().'/'.$_SESSION['role'].'/logout'?>" type="button"
                class="btn btn-outline-danger rounded-0">Logout</a>
            </div>

          </div>


        </div>
        <!--nawbarMain-->
      </div>
      <!--header-->
    </div>
    <!--headerMain -->
  </header>

  <div class="mainWrapper">
    <div id="sideBarWrapper">
      <div id="sideBarContent">
        <div id="bar" class="sideBar sideBarDark">
          <!-- start sitebar-->
          <div class="bg-secondary bg-opacity-25">
            <div class="sideBarUserConteiner" style="padding-top:30px">
              <div class="sideBarUserConteinerImg pe-1">
                <i class="fa fa-address-card text-light"></i>
              </div>
              <!--sideBarUserConteinerImg-->
              <div class="sideBarUserConteinerText" style="margin-left: -25px;margin-top: -8px;">
                <span class="userInfo">
                  <span class="text-capitalize fs-6"><?= $_SESSION['username'] ?></span>
                  <hr class="py-0 my-1" style="margin-top: 0.35rem !important" />
                  <span><?= $_SESSION['role'] ?></span>
                </span>
              </div>
              <!--sideBarUserConteinerText-->
            </div>
            <!--sideBarUserConteiner-->
          </div>
          <div id="menuContent" class="bg-success bg-opacity-100">
            <div id="menuSize">
              <aside class="sidebar">
                <nav class="sidebar-nav">
                  <ul class="metismenu" id="menu">
                    <!-- MENU -->
                    <!-- SINGLE -->
                    <li class="treeview">
                      <a href="<?php echo base_url('admin')?>">
                        <i class="<?php echo ""; ?>"></i>
                        <span>Beranda</span>
                      </a>
                    </li>
                    <!-- SINGLE -->
                    <?php if($_SESSION['role']=='keluarga'){ ?>
                    <li class="treeview">
                      <a href="<?php echo base_url('admin/data_pasien/keluarga')?>">
                        <i class="<?php echo ""; ?>"></i>
                        <span>Data Pasien</span>
                      </a>
                    </li>
                    <?php } ?>
                    <!-- Data Pengguna -->
                    <?php if($_SESSION['role']=='admin'){ ?>
                    <li class="treeview">
                      <a href="#">
                        <i class="<?php echo ""; ?>"></i>
                        <span>Akun dan Obat</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                      </a>
                      <ul class="treeview-menu">
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_admin'); ?>'">
                            Data Admin
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_petugas'); ?>'">
                            Data Petugas
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_anggota_keluarga'); ?>'">
                            Data Anggota Keluarga
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_obat'); ?>'">
                            Data Obat
                          </a>
                        </li>
                      </ul>
                    </li>
                    <?php } ?>
                    <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas'){ ?>
                    <!-- DATA MEDIS -->
                    <li class="treeview">
                      <a href="#">
                        <i class="<?php echo ""; ?>"></i>
                        <span>Data Medis</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                      </a>
                      <ul class="treeview-menu">
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_pasien'); ?>'">
                            Data Pasien
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_anamnesis'); ?>'">
                            Data Anamnesis
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_rekam_medis'); ?>'">
                            Data Rekam Medis
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_berita_acara'); ?>'">
                            Data Berita Acara
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_berita_acara_pengiriman_penderita_pulang'); ?>'">
                            Data Berita Acara Pengiriman Penderita Pulang
                          </a>
                        </li>
                      </ul>
                    </li>
                    <!-- PEMBAYARAN -->
                    <?php if($_SESSION['role']!='keluarga'){ ?>
                    <li>
                      <a class="item" type="button"
                        onclick="window.location = '<?php echo base_url('admin/data_pembayaran'); ?>'">
                        Data Pembayaran
                      </a>
                    </li>
                    <?php } ?>
                    <!-- LAPORAN / CETAK DATA-->
                    <li class="treeview">
                      <a href="#">
                        <i class="<?php echo ""; ?>"></i>
                        <span>Laporan</span>
                        <span class="pull-right-container">
                          <i class="fa fa-angle-left pull-right"></i>
                        </span>
                      </a>
                      <ul class="treeview-menu">
                        <?php if($_SESSION['role']=='admin'){ ?>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_admin/cetak?input=cetak'); ?>'">
                            Data Admin
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_petugas/cetak?input=cetak'); ?>'">
                            Data Petugas
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_anggota_keluarga/cetak?input=cetak'); ?>'">
                            Data Anggota Keluarga
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_obat/cetak?input=cetak'); ?>'">
                            Data Obat
                          </a>
                        </li>
                        <?php } ?>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_pasien/cetak?input=cetak'); ?>'">
                            Data Pasien
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_anamnesis/cetak?input=cetak'); ?>'">
                            Data Anamnesis
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_rekam_medis/cetak?input=cetak'); ?>'">
                            Data Rekam Medis
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_pembayaran/cetak?input=cetak'); ?>'">
                            Data Pembayaran
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_berita_acara/cetak?input=cetak'); ?>'">
                            Data Berita Acara
                          </a>
                        </li>
                        <li>
                          <a class="item" type="button"
                            onclick="window.location = '<?php echo base_url('admin/data_berita_acara_pengiriman_penderita_pulang/cetak?input=cetak'); ?>'">
                            Data Berita Acara Pengiriman Penderita Pulang
                          </a>
                        </li>
                      </ul>
                    </li>
                    <?php } ?>
                  </ul>
                </nav>
              </aside>
            </div>
            <!--menuSize-->
          </div>
          <!--	menuContent-->

          <div class="timeWrapper colorTheme">
            <div class="menuTime2">
              <span class="current-time2"></span>
            </div>
            <div class="menuTime">
              <span class="current-time"></span>
            </div>
          </div>
        </div>
        <!--menuSize-->
      </div>
      <!--sideBar-->
    </div>
    <!--sideBarContent-->
  </div>
  <!--sideBarWrapper-->
  <div id="mainWrapper" class="mainConteiner column">
    <!--start nainconteiner-->
    <div class="mainConteinerConten">
      <div class="container-fluid footerfix">
        <div class="row firstRow">
          <!--row firstRow-->
          <div class="col-lg-9  col-md-8  col-sm-7">
            <div class="firstRowHeader">
              <h5><?php if(!empty($nama_halaman)){echo $nama_halaman;}else{echo "Beranda";} ?></h5>
            </div>

            <!-- Breadcrumb beranda > menu -->
            <nav aria-label="breadcrumb" class="pb-2">
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?=base_url('admin')?>">Beranda</a></li>
                <?php if(!empty($nama_halaman)){
                    echo '<li class="breadcrumb-item"><a>';
                    echo $nama_halaman;
                    echo '</a></li>';
                } ?>
                <?php 
                if (\Config\Services::request()->uri->getSegment(3)) {
                    echo '<li class="breadcrumb-item"><a>';
                    echo Config\Services::request()->uri->getSegment(3);
                    echo '</a></li>';
                }
              ?>
              </ul>
            </nav>
          </div>
        </div>

        <!--	MAIN CONTENT  -->
        <div class="row">
          <div class="col-lg-12 ">
            <div class="panel panel-default">
              <!-- Body of Content -->
              <div class="panel-body p-3">
                <div class="dataTableWrapper">

                  <?= $this->renderSection('halaman') ?>

                </div>
              </div>
            </div>
          </div>
        </div>
        <!--row-->


      </div>
    </div>
    <div class="fotterWrapper">
      <?php echo $copyright; ?>
    </div>
  </div>

  <!-- Load Javascript Library -->
  <script type="text/javascript" src="<?php echo $url; ?>js/jquery-1.11.3.min.js"></script>
  <!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> -->
  <!-- <script src="<?php echo $url; ?>js/bootstrap.min.js"></script> -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/sparklineChart/sparkline.min.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/sparklineChart/sparklineant.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/expandingSearchBar/uisearch.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/expandingSearchBar/classie.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/slimscroll/jquery.slimscroll.min.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/customScrollbar/jquery.mCustomScrollbar.concat.min.js">
  </script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/metisMenu/metisMenu.min.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/momentjs/moment.min.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/waves/waves.min.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>lib/dataTable/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>js/dataTableFunctions.js"></script>
  <script type="text/javascript" src="<?php echo $url; ?>js/functions.js"></script>

  <!-- Load SweetAlert from online CDN -->
  <?php SweetAlert::load(); ?>
  <!-- Render Individual -->
  <?= $this->renderSection('script') ?>

</body>

</html>