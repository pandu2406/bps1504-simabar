<?php
include('../../conf/config.php');
$id_keg = $_GET['id_keg'];
$id_peg = $_GET['id_peg'];
$target_peg = $_GET['target_peg'];
$query = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','$id_peg', '$target_peg')");
// $id_keg = $_GET['id'];
// $query1 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','', '')");
header("Location: ../index.php?page=alokasi&&id=" . $id_keg);
