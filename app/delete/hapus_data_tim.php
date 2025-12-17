<?php
include('../../conf/config.php');
$id_tim = $_GET['id'];
$query3 = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where tim='$id_tim'");
while ($kgt = mysqli_fetch_array($query3)) {
    $id_keg = $kgt['id_keg'];
    $query1 = mysqli_query($koneksi, "UPDATE tb_kegiatan SET tim ='0' WHERE id='$id_keg'");
}
$query2 = mysqli_query($koneksi, "DELETE FROM tb_tim WHERE id_tim='$id_tim'");
header("Location: ../index.php?page=tim");
