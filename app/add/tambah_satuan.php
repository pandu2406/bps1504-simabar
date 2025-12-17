<?php
include('../../conf/config.php');
$satuan = $_GET['satuan'];
$query = mysqli_query($koneksi, "INSERT INTO tb_satuan (id_satuan, satuan) VALUES ('', '$satuan')");
// $id_keg = $_GET['id'];
// $query1 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','', '')");
header("Location: ../index.php?page=satuan");
