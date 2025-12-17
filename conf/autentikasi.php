<?php
session_start();
include('config.php');
$username = $_POST['username'];
$password = $_POST['password'];
//$th_anggaran=$_POST['th_anggaran'];

$query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE username='$username' AND password= '$password' AND status='aktif'");
if (mysqli_num_rows($query) == 1) {
    header('Location:../app');
    $user = mysqli_fetch_array($query);
    $_SESSION['nama_singkat'] = $user['nama_singkat'];
    $_SESSION['level'] = $user['level'];
    $_SESSION['id_user'] = $user['id_user'];
    $status = $user['status'];
// } else if ($status == 'tidak aktif') {
//     header('Location:../index.php?error=3');
} else if ($username == '' || $password == '') {
    header('Location:../index.php?error=2');
} else {
    header('Location:../index.php?error=1');
}
