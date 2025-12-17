<?php
include('../../conf/config.php');
$id_a = $_GET['id_a'];
// $id_pegawai = $_GET['id_pegawai'];
$realisasi = $_GET['realisasi'];
$tgl_realisasi = $_GET['tgl_realisasi'];
$query = mysqli_query($koneksi, "UPDATE tb_alok SET realisasi='$realisasi', tgl_realisasi='$tgl_realisasi' WHERE id_a='$id_a'");
// $query2 = mysqli_query($koneksi, "INSERT INTO tb_realisasi (id_realisasi, id_alok, tgl, realisasi) VALUES ('', '$id_a','$tgl_realisasi', '$realisasi')");
// header("Location: ../index.php?page=beban-kerja");
header('Location: ' . $_SERVER['HTTP_REFERER']);
// header("location:javascript://history.go(-1)");
