<?php
include('../../conf/config.php');
$id_tim = $_GET['id_tim'];
$tim = $_GET['tim'];
$pj_tim = $_GET['pj_tim'];
$query = mysqli_query($koneksi, "UPDATE tb_tim SET pj_tim='$pj_tim', tim='$tim' WHERE id_tim='$id_tim'");
header("Location: ../index.php?page=tim");
