<?php
include('../../conf/config.php');
$nama = $_GET['nama'];
$gelar = $_GET['gelar'];
$nama_gelar = $nama . ", " . $gelar;
$nama_singkat = $_GET['nama_singkat'];
$nip = $_GET['nip'];
$username = $_GET['username'];
$password = $_GET['password'];
$level = $_GET['level'];
$jabatan = $_GET['jabatan'];
$query = mysqli_query($koneksi, "INSERT INTO tb_users (id_user, nama, nama_singkat, nama_gelar, gelar, nip, jabatan, username, password, level, status) VALUES ('', '$nama','$nama_singkat', '$nama_gelar', '$gelar', '$nip','$jabatan', '$username','$password', '$level', 'aktif')");
// $id_keg = $_GET['id'];
// $query1 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id_keg','', '')");
header("Location: ../index.php?page=pegawai");
