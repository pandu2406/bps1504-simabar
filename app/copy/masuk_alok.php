<?php
include('../../conf/config.php');
$id = $_GET['id'];
// $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
// $view = mysqli_fetch_array($query);

// $kegiatan = $view['kegiatan'];
// $tim = $view['tim'];
// $periode = $view['periode'];
// $tgl_mulai = $view['tgl_mulai'];
// $tgl_selesai = $view['tgl_selesai'];
// $target = $view['target'];
// $satuan = $view['satuan'];
$query = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok) VALUES ('', '$id','kosong', 'kosong')");
header("Location: ../index.php?page=kegiatan");
