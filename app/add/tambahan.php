<?php
include('../../conf/config.php');
$kegiatan = $_GET['kegiatan'];
$tim = $_GET['tim'];
$periode = $_GET['periode'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
$target = $_GET['target'];
$satuan = $_GET['satuan'];
$id_peg = $_GET['id_peg'];
$query = mysqli_query($koneksi, "INSERT INTO tb_kegiatan (id, kegiatan, tim, periode, bulan, tahun, target, satuan, jenis, status) VALUES ('', '$kegiatan','$tim', '$periode', '$bulan', '$tahun','$target', '$satuan', 'TAMBAHAN', '$id_peg')");
// $id_keg = $_GET['id'];
// $query1 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','', '')");
// header("Location: ../index.php?page=beban-kerja");
header('Location: ' . $_SERVER['HTTP_REFERER']);
