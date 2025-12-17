<?php
include('../../conf/config.php');
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
$view = mysqli_fetch_array($query);

$kegiatan = $view['kegiatan'];
$tim = $view['tim'];
$periode = $view['periode'];
$bulan = $view['bulan'];
$tahun = $view['tahun'];
// $tgl_mulai = $view['tgl_mulai'];
// $tgl_selesai = $view['tgl_selesai'];
$target = $view['target'];
$satuan = $view['satuan'];
$query = mysqli_query($koneksi, "INSERT INTO tb_kegiatan (id, kegiatan, tim, periode, bulan, tahun, target, satuan) VALUES ('', '$kegiatan','$tim', '$periode', '$bulan', '$tahun','$target', '$satuan')");
// header("Location: ../index.php?page=tim-khusus");
header('Location: ' . $_SERVER['HTTP_REFERER']);
