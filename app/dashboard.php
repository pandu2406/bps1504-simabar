<?php

?>
<section class="content">
    <div class="container-fluid">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#pilih-waktu">
            Pilih Periode
        </button>
        <a class="btn btn-danger" href="index.php?page=dashboard">
            Hapus Filter Periode
        </a>
        <br></br>
        <!-- Small boxes (Stat box) -->
        <?php
        if (isset($_REQUEST['filter'])) {
            $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
            $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
        } else {
            $tahun = date('Y');
            $bulan = date('n');
        }
        $id_pegawai = $_SESSION['id_user'];
        $q_level = mysqli_query($koneksi, "SELECT * FROM tb_users where id_user='$id_pegawai'");
        $level = mysqli_fetch_array($q_level);
        $level_u = $level['level'];


        $q_pj = mysqli_query($koneksi, "SELECT * FROM tb_tim where pj_tim='$id_pegawai'");
        $pj = mysqli_fetch_array($q_pj);
        $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_tim where pj_tim='$id_pegawai'"));
        // echo $count;
        // echo $id_pegawai;
        // echo $level_u;
        if ($level_u == 'superadmin') {
            //menghitung jumlah kegiatan utama
            $count1 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan WHERE tahun = '$tahun' and bulan='$bulan' and jenis='UTAMA'"));

            //menghitung Progress Alokasi
            $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(target) FROM tb_kegiatan WHERE tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA'"));
            $alok = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA'"));


            ////menghitung Progress Realisasi
            $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(target) FROM tb_kegiatan WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA'"));
            $realisasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA'"));

            if (isset($target[0])) {
                $count2 = round(($alok[0] / $target[0] * 100), 2);
                $count3 = round(($realisasi[0] / $target[0] * 100), 2);
            } else {
                $count2 = '0';
                $count3 = '0';
            }
            ////menghitung tim aktif
            $count4 = mysqli_num_rows(mysqli_query($koneksi, "SELECT DISTINCT tim FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA'"));
        ?>
            <div class="row">
                <div class="col-12">
                    <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                    <h2 style="text-align:center">
                        <b>Kegiatan Utama <?php bulan($bulan);
                                            echo " " . $tahun; ?></b>
                        <br></br>
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo $count1; ?></h3>

                            <p>Jumlah Kegiatan Utama</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-briefcase"></i>
                        </div>
                        <a href="index.php?page=kegiatan&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?php echo $count2; ?><sup style="font-size: 20px">%</sup></h3>

                            <p>Progress Alokasi</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo $count3; ?><sup style="font-size: 20px">%</sup></h3>

                            <p>Progress Realisasi</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo $count4; ?></h3>

                            <p>Tim Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="index.php?page=kegiatan&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->

            </div>
            <!-- tabel -->
            <div class="row">
                <div class="col-12">

                    <!-- /.card -->

                    <div class="card">

                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead style="text-align:center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pegawai</th>
                                        <th>Kegiatan Utama</th>
                                        <th>Target</th>
                                        <th>Realisasi</th>
                                        <th>Progress Realisasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 0;
                                    $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' and status='aktif'");
                                    while ($kgt = mysqli_fetch_array($query)) {
                                        $id_peg = $kgt['id_user'];
                                        $keg_utama = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tahun = '$tahun' and bulan='$bulan' and jenis='UTAMA' and tb_alok.id_pegawai='$id_peg'"));
                                        $target_pegawai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_peg'"));
                                        $realisasi_pegawai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_peg'"));
                                        if (isset($target_pegawai[0], $realisasi_pegawai[0])) {
                                            $tg_peg = $target_pegawai[0];
                                            $rl_peg = $realisasi_pegawai[0];
                                            $persen = ($rl_peg / $tg_peg) * 100;
                                        } else {
                                            $tg_peg = '0';
                                            $rl_peg = '0';
                                            $persen = '0';
                                        }
                                        // $persen = ($rl_peg / $tg_peg) * 100;
                                        $no++
                                    ?>
                                        <tr>
                                            <td width='2%'><?php echo $no; ?></td>
                                            <td> <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter&&id=<?php echo $kgt['id_user']; ?>"><?php echo $kgt['nama']; ?></a></td>
                                            <td style="text-align:center"><?php echo $keg_utama ?></td>
                                            <td style="text-align:center"><?php
                                                                            echo  $tg_peg;
                                                                            ?>
                                            </td>
                                            <td style="text-align:center"><?php
                                                                            echo  $rl_peg;
                                                                            ?>
                                            </td>
                                            <td>
                                                <div class="progress progress-xs">
                                                    <div class="progress-bar progress-bar-danger" style="width:<?php echo $persen; ?>%"></div>

                                                </div>
                                                <div>
                                                    <?php
                                                    if ($persen != "0") {
                                                        echo '
                                                        <span class="badge bg-info">' . round($persen, 2);
                                                        echo " %";
                                                        '</span>';
                                                    }
                                                    ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <?php
        } else if ($level_u == 'admin') {
            if ($count > 1) {
                // echo "lebih dari satu";
                $tim = $pj['id_tim'];
                // echo $count . "-";
                // $pj_lebih = mysqli_query($koneksi, "SELECT id_tim FROM tb_tim where pj_tim='$id_pegawai'");
                // $row = array();
                // while ($rows[] = mysqli_fetch_array($pj_lebih));
                // print_r($rows[0][0]);
                // print_r($rows[1][0]);
                // print_r($rows[2][0]);

                //menghitung jumlah kegiatan utama
                $count1 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA' and tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));

                //menghitung jumlah kegiatan tambahan
                $count2 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='TAMBAHAN' and tb_kegiatan.status='APPROVED' and tb_kegiatan.tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));

                //menghitung Progress Alokasi
                $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_kegiatan.target) FROM tb_kegiatan WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));
                $alok = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));

                ////menghitung Progress Realisasi
                // $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_kegiatan.target) FROM tb_kegiatan WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim='$tim'"));
                $realisasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));
                // $count4 = round(($realisasi[0] / $target[0] * 100), 2);

                if (isset($target[0])) {
                    $count3 = round(($alok[0] / $target[0] * 100), 2);
                    $count4 = round(($realisasi[0] / $target[0] * 100), 2);
                } else {
                    $count3 = '0';
                    $count4 = '0';
                }
                ////menghitung tim aktif
                // $count4 = mysqli_num_rows(mysqli_query($koneksi, "SELECT DISTINCT tim FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA'"));
            ?>
                <div class="row">
                    <div class="col-12">
                        <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                        <h2 style="text-align:center">
                            <b>Kegiatan Utama <?php echo "Tim yang Diketuai Oleh " . $level['nama_singkat'] . " ";
                                                bulan($bulan);
                                                echo " " . $tahun; ?></b>
                            <br></br>
                        </h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?php echo $count1; ?></h3>

                                <p>Kegiatan Utama</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-briefcase"></i>
                            </div>
                            <a href="index.php?page=kegiatan&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?php echo $count2; ?></h3>

                                <p>Kegiatan Tambahan</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-plus-circled"></i>
                            </div>
                            <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?php echo $count3; ?><sup style="font-size: 20px">%</sup></h3>

                                <p>Progress Alokasi</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-person-stalker"></i>
                            </div>
                            <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?php echo $count4; ?><sup style="font-size: 20px">%</sup></h3>

                                <p>Progress Realisasi</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->

                </div>
                <div class="row">
                    <div class="col-12">

                        <!-- /.card -->

                        <div class="card">

                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr style="text-align:center">
                                            <th>No</th>
                                            <th>Nama Pegawai</th>
                                            <th>Kegiatan Utama</th>
                                            <th>Target</th>
                                            <th>Realisasi</th>
                                            <th>Progress Realisasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 0;
                                        $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' and status='aktif'");
                                        while ($kgt = mysqli_fetch_array($query)) {
                                            $id_peg = $kgt['id_user'];
                                            $keg_utama = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA' and tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai') and tb_alok.id_pegawai='$id_peg'"));
                                            $target_pegawai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_peg' and tb_kegiatan.tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));
                                            $realisasi_pegawai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_peg' and tb_kegiatan.tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')"));
                                            if (isset($target_pegawai[0], $realisasi_pegawai[0])) {
                                                $tg_peg = $target_pegawai[0];
                                                $rl_peg = $realisasi_pegawai[0];
                                                $persen = ($rl_peg / $tg_peg) * 100;
                                            } else {
                                                $tg_peg = '0';
                                                $rl_peg = '0';
                                                $persen = '0';
                                            }
                                            // $persen = ($rl_peg / $tg_peg) * 100;
                                            $no++
                                        ?>
                                            <tr>
                                                <td width='2%'><?php echo $no; ?></td>
                                                <td> <?php echo $kgt['nama']; ?></td>
                                                <td style="text-align:center"><?php
                                                                                echo  $keg_utama;
                                                                                ?>
                                                </td>
                                                <td style="text-align:center"><?php
                                                                                echo  $tg_peg;
                                                                                ?>
                                                </td>
                                                <td style="text-align:center"><?php
                                                                                echo  $rl_peg;
                                                                                ?>
                                                </td>
                                                <td>
                                                    <div class="progress progress-xs">
                                                        <div class="progress-bar progress-bar-danger" style="width:<?php echo $persen; ?>%"></div>

                                                    </div>
                                                    <div>
                                                        <?php
                                                        if ($persen != "0") {
                                                            echo '
                                                        <span class="badge bg-info">' . round($persen, 2);
                                                            echo " %";
                                                            '</span>';
                                                        }
                                                        ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
            <?php
            } else {

                $tim = $pj['id_tim'];
                //menghitung jumlah kegiatan utama
                $count1 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA' and tim='$tim'"));

                //menghitung jumlah kegiatan tambahan
                $count2 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='TAMBAHAN' and tb_kegiatan.status='APPROVED' and tb_alok.id_pegawai='$id_pegawai' and tb_kegiatan.tim='$tim'"));

                //menghitung Progress Alokasi
                $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_kegiatan.target) FROM tb_kegiatan WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim='$tim'"));
                $alok = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim='$tim'"));

                ////menghitung Progress Realisasi
                // $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_kegiatan.target) FROM tb_kegiatan WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim='$tim'"));
                $realisasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tim='$tim'"));
                // $count4 = round(($realisasi[0] / $target[0] * 100), 2);

                if (isset($target[0])) {
                    $count3 = round(($alok[0] / $target[0] * 100), 2);
                    $count4 = round(($realisasi[0] / $target[0] * 100), 2);
                } else {
                    $count3 = '0';
                    $count4 = '0';
                }
                ////menghitung tim aktif
                // $count4 = mysqli_num_rows(mysqli_query($koneksi, "SELECT DISTINCT tim FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA'"));
            ?>
                <div class="row">
                    <div class="col-12">
                        <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                        <h2 style="text-align:center">
                            <b>Kegiatan Utama <?php echo $pj['tim'] . " - ";
                                                bulan($bulan);
                                                echo " " . $tahun; ?></b>
                            <br></br>
                        </h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?php echo $count1; ?></h3>

                                <p>Kegiatan Utama</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-briefcase"></i>
                            </div>
                            <a href="index.php?page=kegiatan&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?php echo $count2; ?></h3>

                                <p>Kegiatan Tambahan</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-plus-circled"></i>
                            </div>
                            <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?php echo $count3; ?><sup style="font-size: 20px">%</sup></h3>

                                <p>Progress Alokasi</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-person-stalker"></i>
                            </div>
                            <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?php echo $count4; ?><sup style="font-size: 20px">%</sup></h3>

                                <p>Progress Realisasi</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                            <a href="index.php?page=data-alok&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->

                </div>
                <div class="row">
                    <div class="col-12">

                        <!-- /.card -->

                        <div class="card">

                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr style="text-align:center">
                                            <th>No</th>
                                            <th>Nama Pegawai</th>
                                            <th>Kegiatan Utama</th>
                                            <th>Target</th>
                                            <th>Realisasi</th>
                                            <th>Progress Realisasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 0;
                                        $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' and status='aktif'");
                                        while ($kgt = mysqli_fetch_array($query)) {
                                            $id_peg = $kgt['id_user'];
                                            $keg_utama = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tahun='$tahun' and bulan='$bulan' and jenis='UTAMA' and tim='$tim' and tb_alok.id_pegawai='$id_peg'"));
                                            $target_pegawai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_peg' and tb_kegiatan.tim='$tim'"));
                                            $realisasi_pegawai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_peg' and tb_kegiatan.tim='$tim'"));
                                            if (isset($target_pegawai[0], $realisasi_pegawai[0])) {
                                                $tg_peg = $target_pegawai[0];
                                                $rl_peg = $realisasi_pegawai[0];
                                                $persen = ($rl_peg / $tg_peg) * 100;
                                            } else {
                                                $tg_peg = '0';
                                                $rl_peg = '0';
                                                $persen = '0';
                                            }
                                            // $persen = ($rl_peg / $tg_peg) * 100;
                                            $no++
                                        ?>
                                            <tr>
                                                <td width='2%'><?php echo $no; ?></td>
                                                <td> <?php echo $kgt['nama']; ?></td>
                                                <td style="text-align:center"><?php
                                                                                echo  $keg_utama;
                                                                                ?>
                                                </td>
                                                <td style="text-align:center"><?php
                                                                                echo  $tg_peg;
                                                                                ?>
                                                </td>
                                                <td style="text-align:center"><?php
                                                                                echo  $rl_peg;
                                                                                ?>
                                                </td>
                                                <td>
                                                    <div class="progress progress-xs">
                                                        <div class="progress-bar progress-bar-danger" style="width:<?php echo $persen; ?>%"></div>

                                                    </div>
                                                    <div>
                                                        <?php
                                                        if ($persen != "0") {
                                                            echo '
                                                        <span class="badge bg-info">' . round($persen, 2);
                                                            echo " %";
                                                            '</span>';
                                                        }
                                                        ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
            <?php
            }
        } else {
            //menghitung jumlah kegiatan utama
            $count1 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_pegawai'"));

            //menghitung jumlah kegiatan tambahan
            $count2 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='TAMBAHAN' and tb_kegiatan.status='APPROVED' and tb_alok.id_pegawai='$id_pegawai'"));

            ////menghitung Progress Realisasi kegiatan utama
            $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_pegawai'"));
            $realisasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='UTAMA' and tb_alok.id_pegawai='$id_pegawai'"));
            if (isset($target[0])) {
                $count3 = round(($realisasi[0] / $target[0] * 100), 2);
            } else {
                $count3 = '0';
            }

            ////menghitung Progress Realisasi kegiatan tambahan
            $target_t = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='TAMBAHAN' and tb_kegiatan.status='APPROVED' and tb_alok.id_pegawai='$id_pegawai'"));
            $realisasi_t = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_kegiatan.jenis='TAMBAHAN' and tb_kegiatan.status='APPROVED' and tb_alok.id_pegawai='$id_pegawai'"));
            // $count4 = round(($realisasi_t[0] / $target_t[0] * 100), 2);
            if (isset($target_t[0])) {
                $count4 = round(($realisasi_t[0] / $target_t[0] * 100), 2);
            } else {
                $count4 = '0';
            }

            //menghitung jumlah kegiatan tambahan tertolak
            $count5 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='TAMBAHAN' and tb_kegiatan.status='$id_pegawai - TOLAK'"));

            //menghitung jumlah kegiatan tambahan proses approval
            $count6 = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_kegiatan WHERE tahun='$tahun' and bulan='$bulan' and jenis='TAMBAHAN' and tb_kegiatan.status='$id_pegawai'"));

            ?>
            <div class="row">
                <div class="col-12">
                    <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                    <h2 style="text-align:center">
                        <b>Kegiatan Utama <?php nm_singkat($id_pegawai, $koneksi);
                                            echo " - ";
                                            bulan($bulan);
                                            echo " " . $tahun; ?></b>
                        <br></br>
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo $count1; ?></h3>

                            <p>Kegiatan Utama</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-briefcase"></i>
                        </div>
                        <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?php echo $count2; ?></h3>

                            <p>Kegiatan Tambahan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-plus-circled"></i>
                        </div>
                        <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo $count3; ?><sup style="font-size: 20px">%</sup></h3>

                            <p>Realisasi Kegiatan Utama</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo $count4; ?><sup style="font-size: 20px">%</sup></h3>
                            </h3>

                            <p>Realisasi Kegiatan Tambahan</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->

            </div>
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-dark">
                        <div class="inner">
                            <h3><?php echo $count5; ?></h3>

                            <p>Tertolak</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-close-circled"></i>
                        </div>
                        <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3><?php echo $count6; ?></h3>

                            <p>Proses Approval</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-help-circled"></i>
                        </div>
                        <a href="index.php?page=beban-kerja&bulan=<?php echo $bulan ?>&tahun=<?php echo $tahun ?>&filter=Filter" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <!-- Tabel Kegiatan Menunggu Approval -->
            <!-- <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><b>Status Proses Pengajuan Kegiatan Tambahan</b></h3>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kegiatan</th>
                                <th>Tim</th>
                                <th>Tanggal</th>
                                <th>Target</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $id_pegawai = $_SESSION['id_user'];
                            $no = 0;
                            $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where status LIKE '%$id_pegawai%' AND jenis='TAMBAHAN'");
                            while ($kgt = mysqli_fetch_array($query)) {
                                $no++;
                            ?>
                                <tr>
                                    <td width='2%'><?php echo $no; ?></td>
                                    <td><?php nm_keg($kgt['id'], $koneksi) ?></td>
                                    <td><?php ubah_tim($kgt['tim'], $koneksi) ?></td>
                                    <td><?php echo tgl_indo($kgt['tgl_mulai']) . " s/d " . tgl_indo($kgt['tgl_selesai']); ?></td>
                                    <td><?php echo $kgt['target'] . " ";
                                        ubah_satuan($kgt['satuan'], $koneksi) ?></td>
                                    <td><?php
                                        $id_keg = $kgt['id'];
                                        $tambahan = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where id=$id_keg");
                                        $plus = mysqli_fetch_array($tambahan);
                                        $status = $plus['status'];
                                        if ($status == $id_pegawai) { ?>
                                            <button type="button" class="btn btn-xs btn-warning">
                                                Menunggu Approval
                                            </button>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-xs btn-danger">
                                                Ditolak
                                            </button><?php
                                                    }
                                                        ?>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div> -->
        <?php
        }
        ?>

        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>
<div class="modal fade" id="pilih-waktu">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pilih Waktu</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <!-- <form class="form-horizontal" method="post" action="index.php?page=dashboard&&filter">
                <div class="card-body"> -->
            <form class="form-horizontal" method="GET" action="">
                <div class="card-body">
                    <input type="text" class="btn btn-success" value="dashboard" name="page" id="page" hidden>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Bulan</label>
                        <div class="col-sm-10">
                            <!-- <select name="bulan">
                                <?php
                                $curmonth = date('F');
                                for ($i = 1; $i <= 12; $i++) {
                                    $allmonth = date("F", mktime(0, 0, 0, $i, 1, date("Y")))
                                ?>
                                    <option value="<?php
                                                    echo $i;
                                                    if ($curmonth == $allmonth) {
                                                        echo $curmonth;
                                                    }
                                                    ?>">
                                        <?php
                                        echo date("F", mktime(0, 0, 0, $i, 1, date("Y")));
                                        //Close tag inside loop
                                        ?>
                                    </option>
                                <?php
                                } ?>
                            </select> -->
                            <select class="form-control select2" style="width: 100%" name="bulan" required>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tahun</label>
                        <div class="col-sm-10">
                            <!-- <input type="text" class="form-control" name="tahun" value="<?php date_default_timezone_set('Asia/Jakarta');
                                                                                                echo date('Y');  ?>" required> -->
                            <select name="tahun" id="tahun">
                                <?php
                                //Heri Priady//
                                //28 - 01- 2018//
                                $tg_awal = date('Y') - 10;
                                $tgl_akhir = date('Y') + 3;
                                for ($i = $tgl_akhir; $i >= $tg_awal; $i--) {
                                    echo "
                                <option value='$i'";
                                    if (date('Y') == $i) {
                                        echo "selected";
                                    }
                                    echo ">$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <input type="submit" name="filter" class="btn btn-success" value="Filter">
                </div>
                <!-- /.card-footer -->
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<script type="text/javascript">
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2()

        //Initialize Select2 Elements
        $('select').select2({
            theme: 'bootstrap4',
        });
    })
</script>