<?php
include('../../conf/config.php');
$id_satuan = $_GET['id'];
$query3 = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where satuan='$id_satuan'");
while ($kgt = mysqli_fetch_array($query3)) {
    $id_keg = $kgt['id_keg'];
    $query1 = mysqli_query($koneksi, "UPDATE tb_kegiatan SET satuan ='(tidak ada satuan)' WHERE id='$id_keg'");
}
$query2 = mysqli_query($koneksi, "DELETE FROM tb_satuan WHERE id_satuan='$id_satuan'");
header("Location: ../index.php?page=satuan");
