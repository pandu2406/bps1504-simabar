<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
$view = mysqli_fetch_array($query);
$query1 = mysqli_query($koneksi, "SELECT sum(jmlh_alok) FROM tb_alok WHERE id_keg='$id'");
$row = mysqli_fetch_row($query1);
?>
<section class="content">
    <div class="container-fluid">

        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Detail Kegiatan</h3>
            </div>
            <!-- /.card-header -->

            <div class="card-body">
                <form class="form-horizontal">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="kegiatan_periode" value="<?php echo $view['kegiatan'] . " - " . $view['periode']; ?>" disabled>
                                <input type="text" class="form-control" name='id' value="<?php echo $view['id']; ?>" hidden>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tim</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view['tim'], $koneksi); ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Periode Kegiatan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="bulan_tahun" value="<?php bulan($view['bulan'], $koneksi);
                                                                                                    echo " " . $view['tahun']; ?>" disabled>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tanggal</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="tgl" value="<?php echo tgl_indo($view['tgl_mulai']) . " sampai " . tgl_indo($view['tgl_selesai']); ?>" disabled>
                            </div>
                        </div> -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Target</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="target_satuan" value="<?php echo $view['target'] . " ";
                                                                                                    ubah_satuan($view['satuan'], $koneksi); ?>" disabled>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <a onclick="history.back();" class="btn btn-danger">Kembali</a>
                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-lg">
                            Tambah Pegawai
                        </button>
                        <br></br>
                </form>
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr style="text-align:center">
                            <th>No</th>
                            <!-- <th>Nama Kegiatan</th>
                            <th>Tim</th>
                            <th>Tanggal</th> -->
                            <th>Pegawai</th>
                            <th>Jumlah Target</th>
                            <th>Tanggal Realisasi</th>
                            <th>Realisasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 0;
                        $query = mysqli_query($koneksi, "SELECT * FROM tb_alok WHERE id_keg='$id'");
                        while ($kgt = mysqli_fetch_array($query)) {
                            $no++
                        ?>
                            <tr>
                                <td width='2%'><?php echo $no; ?></td>
                                <!-- nama dan periode -->
                                <!-- <td><?php nm_keg($kgt['id_keg'], $koneksi); ?></td> -->
                                <!-- tim -->
                                <!-- <td><?php ubah_tim(tim($kgt['id_keg'], $koneksi), $koneksi); ?></td> -->
                                <!-- tgl -->
                                <!-- <td><?php tgl($kgt['id_keg'], $koneksi); ?></td> -->
                                <!-- nama pegawai -->
                                <td><?php nm_pegawai($kgt['id_pegawai'], $koneksi); ?></td>
                                <!-- jumlah dan satuan -->
                                <td style="text-align:center"><?php echo $kgt['jmlh_alok'] . " ";
                                                                ubah_satuan($view['satuan'], $koneksi); ?></td>
                                <td style="text-align:center"><?php echo tgl_indo($kgt['tgl_realisasi']); ?></td>
                                <td style="text-align:center"><?php echo $kgt['realisasi'] . " ";
                                                                ubah_satuan($view['satuan'], $koneksi); ?></td>
                                <td width='11.5%' style="text-align:center">
                                    <a onclick="hapus_data(<?php echo $kgt['id_a']; ?>, <?php echo $kgt['id_keg']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                                    <!-- <a onclick="<?php echo $kgt['id_a']; ?>" class="btn btn-xs btn-success" data-toggle="modal" data-target="#modal-lg1 <?php echo $kgt['id_a']; ?>">Edit</a> -->
                                    <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#modal-lg1<?php echo $kgt['id_a']; ?>">
                                        Edit
                                    </button>
                                    <?php
                                    if ($kgt['app_real'] == 'SETUJU') { ?>
                                        <button type="button" class="btn btn-xs btn-dark">
                                            setuju
                                        </button>
                                    <?php
                                    } else { ?>
                                        <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#approve<?php echo $kgt['id_a'] ?>">
                                            Approval
                                        </button>
                                    <?php
                                    }
                                    ?>


                                </td>
                                <!-- FORM EDIT ALOKASI -->
                                <div class=" modal fade" id="modal-lg1<?php echo $kgt['id_a']; ?>">
                                    <div class=" modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Edit Alokasi Pegawai</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <?php
                                            // $id_a = $_GET['id_a'];
                                            $id_a = $kgt['id_a'];
                                            $query2 = mysqli_query($koneksi, "SELECT * FROM tb_alok WHERE id_a='$id_a'");
                                            $view2 = mysqli_fetch_array($query2);
                                            ?>
                                            <form class="form-horizontal" method="get" action="update/update_data_alok.php">
                                                <div class="card-body">
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="kegiatan_periode" value="<?php echo $view['kegiatan'] . " - " . $view['periode']; ?>" disabled>
                                                            <input type="text" class="form-control" name='id_keg' value="<?php echo $view['id']; ?>" hidden>
                                                            <input type="text" class="form-control" name='id_a' value="<?php echo $view2['id_a']; ?>" hidden>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Tim</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view['tim'], $koneksi); ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Periode Waktu</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="bulan_tahun" value="<?php bulan($view['bulan'], $koneksi);
                                                                                                                                echo " " . $view['tahun']; ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Target</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="target_satuan" value="<?php echo $view['target'] . " ";
                                                                                                                                ubah_satuan($view['satuan'], $koneksi); ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Pegawai</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="nama_pegawai" value="<?php nm_pegawai($view2['id_pegawai'], $koneksi) ?>" disabled>
                                                            <!-- Klo mau diaktifin, pake ini -->
                                                            <!-- <select class="form-control select2" style="width: 100%" name="id_peg" required>
                                                                        <?php
                                                                        $id_pegawai = $view2['id_pegawai'];
                                                                        $sql1 = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai' AND status='aktif'");
                                                                        $data1 = mysqli_fetch_array($sql1);
                                                                        $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user!='$id_pegawai' AND status='aktif'");
                                                                        ?>
                                                                        <option value="<?= $data1['id_user'] ?>" selected><?= $data1['nama'] ?></option>
                                                                        <?php
                                                                        while ($data = mysqli_fetch_array($sql)) {
                                                                        ?>
                                                                            <option value="<?= $data['id_user'] ?>"><?= $data['nama'] ?></option>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select> -->
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Target Pegawai</label>
                                                        <div class="col-sm-10">
                                                            <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                                            <input type="number" class="form-control" name="target_peg" id="target_peg1" value="<?php echo $view2['jmlh_alok'] ?>" max="<?php $target_total = $view['target'];
                                                                                                                                                                                        $alokasi_total = $row[0] - $view2['jmlh_alok'];
                                                                                                                                                                                        echo intval($target_total - $alokasi_total); ?>" onchange="handleMyInput(event)" required>
                                                            <input type="text" class="form-control" name="target_peg2" id="target_peg2" value="<?php echo $view2['jmlh_alok'] ?>" hidden>
                                                            <input type="text" class="form-control" name='total_target_alok' id="total_target_alok1" value="<?php echo $row[0]; ?>" hidden>
                                                            <input type="text" class="form-control" name='target' id="target1" value="<?php echo $view['target']; ?>" hidden>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Realisasi</label>
                                                        <div class="col-sm-10">
                                                            <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                                            <input type="number" class="form-control" name="real_peg" id="real_peg" value="<?php echo $view2['realisasi'] ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Tanggal Realisasi</label>
                                                        <div class="col-sm-10">
                                                            <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                                            <!-- <input type="date" class="form-control" name="tgl_realisasi" id="tgl_realisasi" value="<?php echo $view2['tgl_realisasi'] ?>" required> -->
                                                            <input type="date" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" value="<?php echo $view2['tgl_realisasi']; ?>" max="<?php
                                                                                                                                                                                                                                $bulan = $view['bulan'];
                                                                                                                                                                                                                                $tahun = $view['tahun'];
                                                                                                                                                                                                                                $d = mktime(0, 0, 0, $bulan, 1, $tahun);
                                                                                                                                                                                                                                $akhir = date("Y-m-t", $d);
                                                                                                                                                                                                                                echo $akhir; ?>" min="<?php $d = mktime(0, 0, 0, $bulan, 1, $tahun);
                                                                                                                                                                                                                                                        $awal = date("Y-m-01", $d);
                                                                                                                                                                                                                                                        echo $awal; ?>">
                                                        </div>
                                                    </div>
                                                    <!-- <div class="form-group row" id="message3" style="color:red"></div>
                                                        <div class="form-group row" id="message4" style="color:red"></div> -->
                                                </div>
                                                <!-- /.card-body -->
                                                <div class="card-footer">
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                                                    <button type="submit" name="submit" id="submit1" class="btn btn-primary">Simpan</button>
                                                </div>
                                                <!-- /.card-footer -->
                                            </form>
                                        </div>
                                        <!-- /.modal-content -->
                                    </div>
                                    <!-- /.modal-dialog -->
                                </div>

                                <!-- Approve -->
                                <div class=" modal fade" id="approve<?php echo $kgt['id_a']; ?>">
                                    <div class=" modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Approve Realisasi</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <?php
                                            // $id_a = $_GET['id_a'];
                                            $id_a = $kgt['id_a'];
                                            $query2 = mysqli_query($koneksi, "SELECT * FROM tb_alok WHERE id_a='$id_a'");
                                            $view2 = mysqli_fetch_array($query2);
                                            ?>
                                            <form class="form-horizontal" method="get" action="update/update_app_real.php">
                                                <div class="card-body">
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="kegiatan_periode" value="<?php echo $view['kegiatan'] . " - " . $view['periode']; ?>" disabled>
                                                            <input type="text" class="form-control" name='id_keg' value="<?php echo $view['id']; ?>" hidden>
                                                            <input type="text" class="form-control" name='id_a' value="<?php echo $view2['id_a']; ?>" hidden>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Tim</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view['tim'], $koneksi); ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Periode Waktu</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="bulan_tahun" value="<?php bulan($view['bulan'], $koneksi);
                                                                                                                                echo " " . $view['tahun']; ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Target</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="target_satuan" value="<?php echo $view['target'] . " ";
                                                                                                                                ubah_satuan($view['satuan'], $koneksi); ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Pegawai</label>
                                                        <div class="col-sm-10">
                                                            <input type="text" class="form-control" name="nama_pegawai" value="<?php nm_pegawai($view2['id_pegawai'], $koneksi) ?>" disabled>
                                                            <!-- Klo mau diaktifin, pake ini -->
                                                            <!-- <select class="form-control select2" style="width: 100%" name="id_peg" required>
                                                                        <?php
                                                                        $id_pegawai = $view2['id_pegawai'];
                                                                        $sql1 = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai' AND status='aktif'");
                                                                        $data1 = mysqli_fetch_array($sql1);
                                                                        $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user!='$id_pegawai' AND status='aktif'");
                                                                        ?>
                                                                        <option value="<?= $data1['id_user'] ?>" selected><?= $data1['nama'] ?></option>
                                                                        <?php
                                                                        while ($data = mysqli_fetch_array($sql)) {
                                                                        ?>
                                                                            <option value="<?= $data['id_user'] ?>"><?= $data['nama'] ?></option>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </select> -->
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Target Pegawai</label>
                                                        <div class="col-sm-10">
                                                            <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                                            <input type="number" class="form-control" name="target_peg" id="target_peg1" value="<?php echo $view2['jmlh_alok'] ?>" max="<?php $target_total = $view['target'];
                                                                                                                                                                                        $alokasi_total = $row[0] - $view2['jmlh_alok'];
                                                                                                                                                                                        echo intval($target_total - $alokasi_total); ?>" onchange="handleMyInput(event)" disabled>
                                                            <input type="text" class="form-control" name="target_peg2" id="target_peg2" value="<?php echo $view2['jmlh_alok'] ?>" hidden>
                                                            <input type="text" class="form-control" name='total_target_alok' id="total_target_alok1" value="<?php echo $row[0]; ?>" hidden>
                                                            <input type="text" class="form-control" name='target' id="target1" value="<?php echo $view['target']; ?>" hidden>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Realisasi</label>
                                                        <div class="col-sm-10">
                                                            <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                                            <input type="number" class="form-control" name="real_peg" id="real_peg" value="<?php echo $view2['realisasi'] ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Tanggal Realisasi</label>
                                                        <div class="col-sm-10">
                                                            <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                                            <!-- <input type="date" class="form-control" name="tgl_realisasi" id="tgl_realisasi" value="<?php echo $view2['tgl_realisasi'] ?>" required> -->
                                                            <input type="date" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" value="<?php echo $view2['tgl_realisasi']; ?>" max="<?php
                                                                                                                                                                                                                                $bulan = $view['bulan'];
                                                                                                                                                                                                                                $tahun = $view['tahun'];
                                                                                                                                                                                                                                $d = mktime(0, 0, 0, $bulan, 1, $tahun);
                                                                                                                                                                                                                                $akhir = date("Y-m-t", $d);
                                                                                                                                                                                                                                echo $akhir; ?>" min="<?php $d = mktime(0, 0, 0, $bulan, 1, $tahun);
                                                                                                                                                                                                                                                        $awal = date("Y-m-01", $d);
                                                                                                                                                                                                                                                        echo $awal; ?>" disabled>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="form-group row" id="message3" style="color:red"></div>
                                                        <div class="form-group row" id="message4" style="color:red"></div> -->
                                                </div>
                                                <!-- /.card-body -->
                                                <div class="card-footer">
                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                                                    <button type="submit" name="submit" id="submit2" class="btn btn-primary">Approve</button>
                                                </div>
                                                <!-- /.card-footer -->
                                            </form>
                                        </div>
                                        <!-- /.modal-content -->
                                    </div>
                                    <!-- /.modal-dialog -->
                                </div>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <!-- /.card-footer -->
            </form>
        </div>
        <!-- /.card-body -->
    </div>
    </div>
</section>
<!-- FORM TAMBAH PEGAWAI -->
<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Alokasi Kegiatan ke Pegawai</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="form-horizontal" method="get" action="add/tambah_data_alok.php">
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="kegiatan_periode" value="<?php echo $view['kegiatan'] . " - " . $view['periode']; ?>" disabled>
                            <input type="text" class="form-control" name='target' id='target' value="<?php echo $view['target']; ?>" hidden>
                            <input type="text" class="form-control" name='id_keg' value="<?php echo $view['id']; ?>" hidden>
                            <input type="text" class="form-control" name='total_target_alok' id='total_target_alok' value="<?php echo $row[0]; ?>" hidden>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tim</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view['tim'], $koneksi); ?>" disabled>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tanggal Mulai</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="tgl" value="<?php echo tgl_indo($view['tgl_mulai']) . " sampai " . tgl_indo($view['tgl_selesai']); ?>" disabled>
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Periode Waktu</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="bulan_tahun" value="<?php bulan($view['bulan'], $koneksi);
                                                                                                echo " " . $view['tahun']; ?>" disabled>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Target</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="target_satuan" value="<?php echo $view['target'] . " ";
                                                                                                ubah_satuan($view['satuan'], $koneksi); ?>" disabled>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Pegawai</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" style="width: 100%" name="id_peg" required>
                                <?php
                                $id_keg = $view['id'];
                                $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' AND status='aktif' AND id_user NOT IN (SELECT id_pegawai FROM tb_alok WHERE id_keg='$id_keg')");
                                while ($data = mysqli_fetch_array($sql)) {
                                ?>
                                    <option value="<?= $data['id_user'] ?>"><?= $data['nama'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Target Pegawai</label>
                        <div class="col-sm-10">
                            <input type="number" class="form-control" name="target_peg" id="target_peg" max="<?php $target_total = $view['target'];
                                                                                                                $alokasi_total = $row[0];
                                                                                                                echo intval($target_total - $alokasi_total); ?>" placeholder="<?php $target_total = $view['target'];
                                                                                                                                                                                $alokasi_total = $row[0];
                                                                                                                                                                                if (intval($target_total - $alokasi_total) == 0) {
                                                                                                                                                                                    echo "Target telah habis dialokasikan";
                                                                                                                                                                                } else {
                                                                                                                                                                                    echo "Maksimal " . intval($target_total - $alokasi_total);
                                                                                                                                                                                } ?>
                                                                                                                                                            " onchange="handleMyInput1(event1)" required>
                        </div>
                    </div>
                    <!-- <div class="form-group row" id="message" style="color:red"></div>
                    <div class="form-group row" id="message2" style="color:red"></div> -->

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    <button type="submit" name="submit" id="submit" class="btn btn-primary">Simpan</button>
                </div>
                <!-- /.card-footer -->
            </form>
        </div>
        </form>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2()

        //Initialize Select2 Elements
        $('select').select2({
            theme: 'bootstrap4',
        });
    })

    function hapus_data(id_a, id_keg) {
        // alert('ok');
        //window.location = ("delete/hapus_data.php?id=" + data_id);
        Swal.fire({
            title: "Apakah Datanya akan Dihapus?",
            //showDenyButton: false,
            showCancelButton: true,
            confirmButtonText: "Hapus Data",
            confirmButtonColor: '#CD5C5C',
            //denyButtonText: `Don't save`
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                window.location = ("delete/hapus_data_alok.php?id=" + id_keg + "&&id_a=" + id_a);
            }
        });
    }

    // function storeVar(v) {
    //     let amount = v;
    //     console.log(amount);
    // }
</script>
<!-- <script type="text/javascript">
    let jmlh_target = document.getElementById('target');
    let target_pegawai = document.getElementById('target_peg');
    let total_alok = document.getElementById('total_target_alok');
    let messageDiv = document.getElementById('message');
    let message2Div = document.getElementById('message2');
    let submitButton = document.getElementById('submit');

    let compare = () => {
        let a = parseInt(jmlh_target.value);
        let b = parseInt(target_pegawai.value);
        let c = parseInt(total_alok.value);
        let d = b + c;
        let e = a + b;

        if (a < b) {
            messageDiv.innerHTML = "Saat ini target kegiatan telah dialokasikan sebanyak <b>&nbsp" + c + "</b>";
            message2Div.innerHTML = "Target alokasi pegawai <b>&nbsptidak boleh lebih dari </b>&nbsp total target kegiatan ditambah target yang telah dialokasikan <b>&nbsp(" + e + ")</b>";
            submitButton.disabled = true;
        } else if (a == c) {
            messageDiv.innerHTML = 'Saat ini target telah dialokasikan semua';
            message2Div.innerHTML = "";
            submitButton.disabled = true;
        } else if (d > a) {
            messageDiv.innerHTML = "Saat ini target kegiatan telah dialokasikan sebanyak <b>&nbsp" + c + "</b>";
            message2Div.innerHTML = "Target alokasi pegawai <b>&nbsptidak boleh lebih dari </b>&nbsp total target kegiatan ditambah target yang telah dialokasikan <b>&nbsp(" + e + ")</b>";
            submitButton.disabled = true;
        } else {
            messageDiv.innerHTML = '';
            message2Div.innerHTML = '';
            submitButton.disabled = false;
        }
    };

    jmlh_target.addEventListener('change', compare);
    target_pegawai.addEventListener('change', compare);
</script> -->
<!-- <script type="text/javascript">
    function validation() {
        let jmlh_target1 = document.getElementById('target1');
        let target_pegawai1 = document.getElementById('target_peg1');
        let target_pegawai2 = document.getElementById('target_peg2');
        let total_alok1 = document.getElementById('total_target_alok1');
        // let messageDiv1 = document.getElementById('message3');
        // let message2Div1 = document.getElementById('message4');
        // let submitButton1 = document.getElementById('submit1');
        // messageDiv1.innerHTML = parseInt(total_alok1.value);
        // message2Div1.innerHTML = parseInt(target_pegawai1.value);
        // return false;
        // total target
        let aa = parseInt(jmlh_target1.value);
        // target pegawai input (live)
        let ba = parseInt(target_pegawai1.value);
        // total alokasi
        let ca = parseInt(total_alok1.value);
        // target pegawai lama
        let fa = parseInt(target_pegawai2.value);
        // total alokasi tanpa alokasi peg
        let ga = ca - fa;
        // total alokasi baru
        let ea = ba;
        let da = ga + ea;
        if (aa < da) {
            // alert("ini jumlah target:" + aa + " target pegawai input:" + ea + " total alokasi lama:" + ca + " target pegawai lama" + fa + "total alokasi tanpa alokasi peg" + ga + "total alokasi baru:" + da);
            alert("Alokasi baru melebihi target");
            return false;
            // } else if (ba = 0) {
            //     // messageDiv1.innerHTML = "Saat ini target kegiatan telah dialokasikan sebanyak <b>&nbsp" + ca + "</b>";
            //     // message2Div1.innerHTML = "Target alokasi pegawai <b>&nbsptidak boleh lebih dari </b>&nbsp total target kegiatan ditambah target yang telah dialokasikan <b>&nbsp(" + ea + ")</b>";
            //     alert("jumlah target:" + aa + " target pegawai input:" + ea + " total alokasi lama:" + ca + " target pegawai lama" + fa + "total alokasi tanpa alokasi peg" + ga + "total alokasi baru:" + da);
            //     return false;
        } else {
            alert("berhasil" + aa + ba + ca + da + ea + fa);
            return true;
        }
    };
</script> -->
<script type="text/javascript">
    function handleMyInput(event) {
        const {
            value,
            max
        } = event.target
        if (Number(value) > Number(max)) {
            alert('Target pegawai tidak boleh lebih dari Target Total');
            // } else if (Number(value) < Number(max)) {
            //     alert('Berhasil');
        } else {};
    };
</script>
<script type="text/javascript">
    function handleMyInput1(event1) {
        const {
            value,
            max
        } = event1.target
        if (Number(value) > Number(max)) {
            alert('Target pegawai tidak boleh lebih dari Target Total');
            // } else if (Number(value) == Number(max)) {
            //     alert('Target Kegiatan telah habis dialokasikan');
        } else {};
    };
</script>
<script type="text/javascript">
    // function handleMyInput2(event2) {
    //     const {
    //         value,
    //         max = document.getElementById("target_peg1").value
    //     } = event2.target
    //     if (Number(value) > Number(max)) {
    //         alert('Target pegawai tidak boleh lebih dari Target Total');
    //         // } else if (Number(value) < Number(max)) {
    //         //     alert('Berhasil');
    //     } else {};
    // };
    // const real_peg = document.getElementById("real_peg");
    // const target_peg1 = document.getElementById("target_peg1");
    // const submitButton = document.getElementById('submit');
    // real_peg.addEventListener("change", function() {
    //     if (real_peg.value > target_peg1.value) {
    //         alert("Realisasi pegawai tidak boleh lebih dari Target Pegawai");
    //         return false;
    //     }
    // })

    let real_peg = document.getElementById("real_peg");
    let target_peg1 = document.getElementById("target_peg1");
    let submitButton = document.getElementById('submit1');

    let compare = () => {
        if (real_peg.value > target_peg1.value) {
            alert("Realisasi pegawai tidak boleh lebih dari Target Pegawai");
            submitButton.disabled = true;
        } else {
            submitButton.disabled = false;
        }
    };

    real_peg.addEventListener('change', compare);
    target_peg1.addEventListener('change', compare);
</script>