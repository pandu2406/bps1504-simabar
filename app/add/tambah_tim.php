<?php
include('../../conf/config.php');
$tim = $_GET['tim'];
$pj_tim = $_GET['pj_tim'];
$query = mysqli_query($koneksi, "INSERT INTO tb_tim (id_tim, tim, pj_tim) VALUES ('', '$tim', '$pj_tim')");
// $id_keg = $_GET['id'];
// $query1 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','', '')");
header("Location: ../index.php?page=tim");
