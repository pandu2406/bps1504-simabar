<?php
include('../../conf/config.php');
$id_a = $_GET['id_a'];
$id_keg = $_GET['id_keg'];
// $id_pegawai = $_GET['id_pegawai'];
$jmlh_alok = $_GET['target_peg'];
$real_peg = $_GET['real_peg'];
$tgl_realisasi = $_GET["tgl_realisasi"];
$query = mysqli_query($koneksi, "UPDATE tb_alok SET tgl_realisasi='$tgl_realisasi', realisasi='$real_peg', jmlh_alok='$jmlh_alok' WHERE id_a='$id_a'");
header("Location: ../index.php?page=alokasi&&id=" . $id_keg);
