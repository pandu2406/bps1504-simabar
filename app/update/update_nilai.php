<?php
include('../../conf/config.php');
$id_a = $_GET['id_a'];
// $id_pegawai = $_GET['id_pegawai'];
$nilai = $_GET['nilai'];
// $tgl_realisasi = $_GET['tgl_realisasi'];
$query = mysqli_query($koneksi, "UPDATE tb_alok SET nilai='$nilai' WHERE id_a='$id_a'");
// $query2 = mysqli_query($koneksi, "INSERT INTO tb_realisasi (id_realisasi, id_alok, tgl, realisasi) VALUES ('', '$id_a','$tgl_realisasi', '$realisasi')");
// header("Location: ../index.php?page=nilai");
header('Location: ' . $_SERVER['HTTP_REFERER']);
