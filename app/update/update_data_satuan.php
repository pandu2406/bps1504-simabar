<?php
include('../../conf/config.php');
$id_satuan = $_GET['id_satuan'];
$satuan = $_GET['satuan'];
$query = mysqli_query($koneksi, "UPDATE tb_satuan SET satuan='$satuan' WHERE id_satuan='$id_satuan'");
header("Location: ../index.php?page=satuan");
