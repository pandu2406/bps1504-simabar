<?php
include('../../conf/config.php');
$id = $_GET['id'];
$kegiatan = $_GET['kegiatan'];
$tim = $_GET['tim'];
$periode = $_GET['periode'];
$tgl_mulai = $_GET['tgl_mulai'];
$tgl_selesai = $_GET['tgl_selesai'];
$target = $_GET['target'];
$satuan = $_GET['satuan'];
$query = mysqli_query($koneksi, "UPDATE tb_kegiatan SET kegiatan='$kegiatan', tim='$tim', periode='$periode', tgl_mulai='$tgl_mulai', tgl_selesai='$tgl_selesai', target='$target', satuan='$satuan' WHERE id='$id'");
header("Location: ../index.php?page=kegiatan");
