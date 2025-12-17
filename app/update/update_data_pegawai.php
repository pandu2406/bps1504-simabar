<?php
include('../../conf/config.php');
$id_user = $_GET['id_user'];
$nama = $_GET['nama'];
$gelar = $_GET['gelar'];
$nama_gelar = $nama . ", " . $gelar;
$nama_singkat = $_GET['nama_singkat'];
$nip = $_GET['nip'];
$username = $_GET['username'];
$password = $_GET['password'];
$level = $_GET['level'];
$jabatan = $_GET['jabatan'];
// $query = mysqli_query($koneksi, "UPDATE tb_users SET nama='$nama',  nama_singkat='$nama_singkat', nama_gelar='$nama_gelar', gelar='$gelar',nip='$nip',jabatan='$jabatan', username='$username', password='$username', level='$level' WHERE id_user='$id_user'");
$query = mysqli_query($koneksi, "UPDATE tb_users SET level='$level' WHERE id_user='$id_user'");
header("Location: ../index.php?page=pegawai");
