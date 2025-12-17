<?php
include('../../conf/config.php');
$id_a = $_GET['id_a'];
$query1 = mysqli_query($koneksi, "SELECT * FROM tb_alok WHERE id_a='$id_a'");
$view = mysqli_fetch_array($query1);
$id_keg = $view['id_keg'];
$query = mysqli_query($koneksi, "DELETE FROM tb_alok WHERE id_a='$id_a'");
header("Location: ../index.php?page=alokasi&&id=" . $id_keg);
