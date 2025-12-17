<?php
function tgl_indo($tanggal)
{
    $bulan = array(
        1 =>   'Jan',
        'Feb',
        'Mar',
        'Apr',
        'Mei',
        'Jun',
        'Jul',
        'Agt',
        'Sep',
        'Okt',
        'Nov',
        'Des'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
function tgl_indo2($tanggal)
{
    $bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

function hari($tanggal)
{
    $bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $pecahkan[2];
}

function bulan($bulan)
{
    $nama_bulan = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    echo $nama_bulan[(int)$bulan];
}

function ubah_tim($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_tim WHERE id_tim='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['tim'];
}

function ubah_satuan($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_satuan WHERE id_satuan='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['satuan'];
}

function nm_keg($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['kegiatan'] . " - " . $view['periode'];
}
function nm_kegiatan($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['kegiatan'];
}

function tim($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    return $view['tim'];
}
function jenis($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['jenis'];
}
function jenis1($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    return $view['jenis'];
}

function target($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['target'] . " ";
    ubah_satuan($view['satuan'], $koneksi);
}
function satuan($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    ubah_satuan($view['satuan'], $koneksi);
}
function nilai_target($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['target'];
}
function bulan_keg($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    bulan($view['bulan']);
}
function tahun_keg($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['tahun'];
}
function tgl($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$x'");
    $view = mysqli_fetch_array($query);
    echo tgl_indo($view['tgl_mulai']) . " s/d " . tgl_indo($view['tgl_selesai']);
}
function nm_pegawai($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['nama'];
}
function nm_gelar($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['nama_gelar'];
}
function nip($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['nip'];
}
function jabatan($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['jabatan'];
}
function nm_singkat($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['nama_singkat'];
}
function level($x, $koneksi)
{
    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$x'");
    $view = mysqli_fetch_array($query);
    echo $view['level'];
}
