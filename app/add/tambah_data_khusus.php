<?php
include('../../conf/config.php');
$kegiatan = $_GET['kegiatan'];
$tim = $_GET['tim'];
$periode = $_GET['periode'];
// $tgl_mulai = $_GET['tgl_mulai'];
// $tgl_selesai = $_GET['tgl_selesai'];
$target = $_GET['target'];
$satuan = $_GET['satuan'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
$query = mysqli_query($koneksi, "INSERT INTO tb_kegiatan (id, kegiatan, tim, periode, bulan, tahun, target, satuan) VALUES ('', '$kegiatan','$tim', '$periode', '$bulan','$tahun','$target', '$satuan')");
// $id_keg = $_GET['id'];
// $query1 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','', '')");
header("Location: ../index.php?page=tim-khusus");
