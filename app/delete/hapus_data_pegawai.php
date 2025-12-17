<?php
include('../../conf/config.php');
$id_user = $_GET['id'];

// GAK USAH HAPUS KEGIATANNYA
// $query3 = mysqli_query($koneksi, "SELECT * FROM tb_alok where id_pegawai='$id_user'");
// while ($kgt = mysqli_fetch_array($query3)) {
//     $id_keg = $kgt['id_keg'];
//     $query1 = mysqli_query($koneksi, "DELETE FROM tb_kegiatan WHERE id='$id_keg' and jenis='TAMBAHAN'");
// }
// $query1 = mysqli_query($koneksi, "DELETE FROM tb_alok WHERE id_pegawai='$id_user'");
//$query2 = mysqli_query($koneksi, "DELETE FROM tb_users WHERE id_user='$id_user'");

$query2 = mysqli_query($koneksi, "UPDATE tb_users SET status ='tidak aktif' WHERE id_user='$id_user'");
header("Location: ../index.php?page=pegawai");
