<?php
include('../../conf/config.php');
$id = $_GET['id'];
$kegiatan = $_GET['kegiatan'];
$tim = $_GET['tim'];
$periode = $_GET['periode'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
$target = $_GET['target'];
$satuan = $_GET['satuan'];
$query = mysqli_query($koneksi, "UPDATE tb_kegiatan SET kegiatan='$kegiatan', tim='$tim', periode='$periode', bulan='$bulan', tahun='$tahun', target='$target', satuan='$satuan' WHERE id='$id'");
// header("Location: ../index.php?page=beban-kerja");
header('Location: ' . $_SERVER['HTTP_REFERER']);
