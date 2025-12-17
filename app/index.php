<!DOCTYPE html>
<html lang="en">
<?php
session_start();
if (!$_SESSION['nama_singkat']) {
    header('Location:../index.php?session=expired');
}
// include('header.php'); 
if (isset($_GET['page'])) {
    if ($_GET['page'] == 'dashboard') {
        include('header/header_dashboard.php');
    } else if ($_GET['page'] == 'kegiatan') {
        include('header/header_kegiatan.php');
    } else if ($_GET['page'] == 'tim-khusus') {
        include('header/header_timkhusus.php');
    } else if ($_GET['page'] == 'edit-kegiatan') {
        include('header/header_ek.php');
    } else if ($_GET['page'] == 'edit-kegiatan-khusus') {
        include('header/header_ekk.php');
    } else if ($_GET['page'] == 'data-alok') {
        include('header/header_alok.php');
    } else if ($_GET['page'] == 'alokasi') {
        include('header/header_alokasi.php');
    } else if ($_GET['page'] == 'alokasi-kh') {
        include('header/header_alokkh.php');
    } else if ($_GET['page'] == 'beban-kerja') {
        include('header/header_bk.php');
    } else if ($_GET['page'] == 'ckp-r') {
        include('header/header_ckpr.php');
    } else if ($_GET['page'] == 'ckp-t') {
        include('header/header_ckpt.php');
    } else if ($_GET['page'] == 'pegawai') {
        include('header/header_pegawai.php');
    } else if ($_GET['page'] == 'tim') {
        include('header/header_tim.php');
    } else if ($_GET['page'] == 'satuan') {
        include('header/header_satuan.php');
    } else if ($_GET['page'] == 'profil') {
        include('header/header_profil.php');
    } else if ($_GET['page'] == 'nilai') {
        include('header/header_nilai.php');
    } else if ($_GET['page'] == 'rekap-nilai') {
        include('header/header_rekapnilai.php');
    } else {
        include('not_found.php');
    }
} else {
    include('header/header_dashboard.php');
}
?>
<?php
include('../conf/config.php');
include('../conf/funct.php');
?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <!-- <?php include('preloader.php'); ?> -->

        <!-- Navbar -->
        <?php include('navbar.php'); ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <?php include('logo.php'); ?>

            <!-- Sidebar -->
            <?php include('sidebar.php'); ?>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <?php
            if (isset($_GET['page'])) {
                if ($_GET['page'] == 'dashboard') {
                    include('ch/ch_dashboard.php');
                } else if ($_GET['page'] == 'kegiatan') {
                    include('ch/ch_kegiatan.php');
                } else if ($_GET['page'] == 'tim-khusus') {
                    include('ch/ch_timkhusus.php');
                } else if ($_GET['page'] == 'edit-kegiatan') {
                    include('ch/ch_ek.php');
                } else if ($_GET['page'] == 'edit-kegiatan-khusus') {
                    include('ch/ch_ekk.php');
                } else if ($_GET['page'] == 'data-alok') {
                    include('ch/ch_alok.php');
                } else if ($_GET['page'] == 'alokasi') {
                    include('ch/ch_alokasi.php');
                } else if ($_GET['page'] == 'alokasi-kh') {
                    include('ch/ch_alokkh.php');
                } else if ($_GET['page'] == 'beban-kerja') {
                    include('ch/ch_bk.php');
                } else if ($_GET['page'] == 'ckp-r') {
                    include('ch/ch_ckpr.php');
                } else if ($_GET['page'] == 'ckp-t') {
                    include('ch/ch_ckpt.php');
                } else if ($_GET['page'] == 'pegawai') {
                    include('ch/ch_pegawai.php');
                } else if ($_GET['page'] == 'tim') {
                    include('ch/ch_tim.php');
                } else if ($_GET['page'] == 'satuan') {
                    include('ch/ch_satuan.php');
                } else if ($_GET['page'] == 'profil') {
                    include('ch/ch_profil.php');
                } else if ($_GET['page'] == 'nilai') {
                    include('ch/ch_nilai.php');
                } else if ($_GET['page'] == 'rekap-nilai') {
                    include('ch/ch_rekapnilai.php');
                } else {
                    include('not_found.php');
                }
            } else {
                include('ch/ch_dashboard.php');
            }
            ?>
            <!-- /.content-header -->

            <!-- Main content -->
            <?php
            if (isset($_GET['page'])) {
                if ($_GET['page'] == 'dashboard') {
                    include('dashboard.php');
                } else if ($_GET['page'] == 'kegiatan') {
                    include('kegiatan.php');
                } else if ($_GET['page'] == 'tim-khusus') {
                    include('tim_khusus.php');
                } else if ($_GET['page'] == 'edit-kegiatan') {
                    include('edit/edit_kegiatan.php');
                } else if ($_GET['page'] == 'edit-kegiatan-khusus') {
                    include('edit/edit_kegiatan_khusus.php');
                } else if ($_GET['page'] == 'data-alok') {
                    include('alokasi_kegiatan.php');
                } else if ($_GET['page'] == 'alokasi') {
                    include('edit/alokasi.php');
                } else if ($_GET['page'] == 'alokasi-kh') {
                    include('alokasikh.php');
                } else if ($_GET['page'] == 'beban-kerja') {
                    include('beban_kerja.php');
                } else if ($_GET['page'] == 'ckp-r') {
                    include('ckpr.php');
                } else if ($_GET['page'] == 'ckp-t') {
                    include('ckpt.php');
                } else if ($_GET['page'] == 'pegawai') {
                    include('m_pegawai.php');
                } else if ($_GET['page'] == 'tim') {
                    include('m_tim.php');
                } else if ($_GET['page'] == 'satuan') {
                    include('m_satuan.php');
                } else if ($_GET['page'] == 'profil') {
                    include('profil.php');
                } else if ($_GET['page'] == 'nilai') {
                    include('nilai.php');
                } else if ($_GET['page'] == 'rekap-nilai') {
                    include('rekap_nilai.php');
                } else {
                    include('not_found.php');
                }
            } else {
                include('dashboard.php');
            }
            ?>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <?php include('footer.php'); ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

</body>

</html>