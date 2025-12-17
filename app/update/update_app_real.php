<?php
include('../../conf/config.php');
$id_a = $_GET['id_a'];
$id_keg = $_GET['id_keg'];
$query = mysqli_query($koneksi, "UPDATE tb_alok SET app_real='SETUJU' WHERE id_a='$id_a'");
header("Location: ../index.php?page=alokasi&&id=" . $id_keg);
