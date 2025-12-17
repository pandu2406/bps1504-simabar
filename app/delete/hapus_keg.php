<?php
include('../../conf/config.php');
$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM tb_kegiatan WHERE id='$id'");
$query1 = mysqli_query($koneksi, "DELETE FROM tb_alok WHERE id_keg='$id'");
// header("Location: ../index.php?page=beban-kerja");
header('Location: ' . $_SERVER['HTTP_REFERER']);
