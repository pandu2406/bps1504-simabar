<?php
// include('../../conf/config.php');
// $id = $_GET['id'];
// $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
// $view = mysqli_fetch_array($query);

// $kegiatan = $view['kegiatan'];
// $tim = $view['tim'];
// $periode = $view['periode'];
// $tgl_mulai = $view['tgl_mulai'];
// $tgl_selesai = $view['tgl_selesai'];
// $target = $view['target'];
// $satuan = $view['satuan'];
// $jenis = $view['jenis'];
// $status = $view['status'];
// $query2 = mysqli_query($koneksi, "UPDATE tb_kegiatan SET target='$target', status='APPROVED' WHERE id='$id'");
// $query3 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok, realisasi) VALUES ('', '$id','$status','$target','')");
// header("Location: ../index.php?page=data-alok");

include('../../conf/config.php');
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
$view = mysqli_fetch_array($query);

// $kegiatan = $view['kegiatan'];
// $tim = $view['tim'];
// $periode = $view['periode'];
// $tgl_mulai = $view['tgl_mulai'];
// $tgl_selesai = $view['tgl_selesai'];
$target = $view['target'];
// $satuan = $view['satuan'];
$jenis = $view['jenis'];
$status = $view['status'];
$query2 = mysqli_query($koneksi, "UPDATE tb_kegiatan SET status='APPROVED' WHERE id='$id'");
$query3 = mysqli_query($koneksi, "INSERT INTO tb_alok (id_a, id_keg, id_pegawai, jmlh_alok, realisasi) VALUES ('', '$id','$status','$target','')");
// header("Location: ../index.php?page=data-alok");
header('Location: ' . $_SERVER['HTTP_REFERER']);
