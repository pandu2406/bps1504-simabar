<?php
$id_pegawai = $_SESSION['id_user'];
$levl = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai'");
$level = mysqli_fetch_array($levl);
$levell = $level['level'];
if ($levell == 'superadmin') {
  $id_pegawai = $_GET['id'];
  // echo $id_pegawai;
} else {
  $id_pegawai = $_SESSION['id_user'];
}
?>
<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">

        <!-- /.card -->
        <!-- Tabel Kegiatan Utama dan tambahan -->
        <div class="card">
          <!-- <div class="card-header">
            <h3 class="card-title">DataTable with default features</h3>
          </div> -->
          <!-- /.card-header -->
          <div class="card-body">
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#tambahan">
              Kegiatan Tambahan
            </button>
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#pilih-waktu">
              Pilih Periode
            </button>
            <a class="btn btn-danger" href="index.php?page=beban-kerja">
              Hapus Filter Periode
            </a>
            <?php
            if (isset($_REQUEST['filter'])) {
              $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
              $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
            } else {
              $tahun = date('Y');
              $bulan = date('n');
            } ?>
            <br></br>
            <div class="row">
              <div class="col-12">
                <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                <h2 style="text-align:center">
                  <b>Beban Kerja <?php nm_singkat($id_pegawai, $koneksi);
                                  echo " - ";
                                  bulan($bulan);
                                  echo " " . $tahun; ?></b>
                  <br></br>
                </h2>
              </div>
            </div>
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr style="text-align:center">
                  <th>No</th>
                  <th>Jenis</th>
                  <!-- <th>Nama</th> -->
                  <th>Kegiatan</th>
                  <th>Tim</th>
                  <!-- <th>Periode Kegiatan</th> -->
                  <th>Target</th>
                  <th>Progress Realisasi</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan' and tb_alok.id_pegawai='$id_pegawai'");
                while ($kgt = mysqli_fetch_array($query)) {
                  $no++;
                  $persen = $kgt['realisasi'] / $kgt['jmlh_alok'] * 100;
                ?>
                  <tr>
                    <td width='2%'><?php echo $no; ?></td>
                    <td style="text-align:center"><?php jenis($kgt['id_keg'], $koneksi) ?></td>
                    <!-- <td><?php nm_pegawai($kgt['id_pegawai'], $koneksi) ?></td> -->
                    <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td>
                    <td><?php ubah_tim(tim($kgt['id_keg'], $koneksi), $koneksi) ?></td>
                    <!-- <td style="text-align:center"><?php bulan($bulan);
                                                        echo " " . $tahun; ?></td> -->
                    <!-- <td style="text-align:center"><?php tgl($kgt['id_keg'], $koneksi) ?></td> -->
                    <td style="text-align:center"><?php echo $kgt['jmlh_alok'] . " ";
                                                  satuan($kgt['id_keg'], $koneksi) ?></td>
                    <!-- <td><?php target($kgt['id_keg'], $koneksi) ?></td> -->
                    <!-- <td><?php echo tgl_indo($kgt['tgl_mulai']) . " - " . tgl_indo($kgt['tgl_selesai']); ?></td>
                    <td><?php echo $kgt['target'] . " ";
                        ubah_satuan($kgt['satuan'], $koneksi) ?></td>-->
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
                      <!-- <?php echo $persen; ?> -->
                    </td>
                    <td>
                      <?php
                      // $jenis_keg = jenis($kgt['id_keg'], $koneksi);
                      if (jenis1($kgt['id_keg'], $koneksi) == "UTAMA") { ?>
                        <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#realisasi<?php echo $kgt['id_a']; ?>">
                          Realisasi
                        </button>
                      <?php
                      } else {
                      ?>
                        <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#realisasi<?php echo $kgt['id_a']; ?>">
                          Realisasi
                        </button>
                        <a onclick="hapus_data(<?php echo $kgt['id_keg']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                      <?php
                      }
                      ?>
                    </td>
                    <!-- Realisasi -->
                    <div class=" modal fade" id="realisasi<?php echo $kgt['id_a']; ?>">
                      <div class=" modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title">Realisasi Kegiatan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <?php
                          // $id_a = $_GET['id_a'];
                          $id_a = $kgt['id_a'];
                          $query2 = mysqli_query($koneksi, "SELECT * FROM tb_alok WHERE id_a='$id_a'");
                          $view2 = mysqli_fetch_array($query2);
                          // echo $id_a;
                          // echo $view2['jmlh_alok'];
                          ?>
                          <form class="form-horizontal" method="get" action="update/update_realisasi.php">
                            <div class="card-body">
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Nama Kegiatan</label>
                                <div class="col-sm-9">
                                  <input type="text" class="form-control" name="kegiatan_periode" value="<?php nm_keg($kgt['id_keg'], $koneksi); ?>" disabled>
                                  <input type="text" class="form-control" name='id_keg' value="<?php echo $kgt['id_keg']; ?>" hidden>
                                  <input type="text" class="form-control" name='id_a' value="<?php echo $kgt['id_a']; ?>" hidden>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Tim</label>
                                <div class="col-sm-9">
                                  <input type="text" class="form-control" name="tim" value="<?php ubah_tim(tim($kgt['id_keg'], $koneksi), $koneksi) ?>" disabled>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Periode Kegiatan</label>
                                <div class="col-sm-9">
                                  <input type="text" class="form-control" name="bulan_tahun" value="<?php bulan($bulan);
                                                                                                    echo " " . $tahun; ?>" disabled>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Pegawai</label>
                                <div class="col-sm-9">
                                  <input type="text" class="form-control" name="nama_pegawai" value="<?php nm_pegawai($view2['id_pegawai'], $koneksi) ?>" disabled>
                                  <!-- Klo mau diaktifin, pake ini -->
                                  <!-- <select class="form-control select2" style="width: 100%" name="id_peg" required>
                                    <?php
                                    $id_pegawai = $view2['id_pegawai'];
                                    $sql1 = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai' and status='aktif'");
                                    $data1 = mysqli_fetch_array($sql1);
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user!='$id_pegawai' and status='aktif'");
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
                                <label class="col-sm-3 col-form-label">Target Pegawai</label>
                                <div class="col-sm-9">
                                  <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                  <input type="number" class="form-control" name="target_peg" id="target_peg" value="<?php echo $view2['jmlh_alok']; ?>" disabled>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Tanggal Realisasi</label>
                                <div class="col-sm-9">
                                  <input type="date" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" value="<?php echo $view2['tgl_realisasi']; ?>" max="<?php
                                                                                                                                                                                                      $d = mktime(0, 0, 0, $bulan, 1, $tahun);
                                                                                                                                                                                                      $akhir = date("Y-m-t", $d);
                                                                                                                                                                                                      echo $akhir; ?>" min="<?php $d = mktime(0, 0, 0, $bulan, 1, $tahun);
                                                                                                                                                                                                                            $awal = date("Y-m-01", $d);
                                                                                                                                                                                                                            echo $awal; ?>" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Jumlah Realisasi</label>
                                <div class="col-sm-9">
                                  <input type="number" class="form-control" placeholder="<?php echo $view2['realisasi']; ?>" name="realisasi" id="realisasi" max="<?php echo $view2['jmlh_alok']; ?>" onchange='handleMyInput(event)' required>
                                </div>
                              </div>
                              <!-- <div class="form-group row" id="message" style="color:red"></div> -->
                              <!-- <div class="form-group row" id="message4" style="color:red"></div> -->
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                              <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                              <button type="submit" name="submit" id="submit" class="btn btn-primary">Simpan</button>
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
          <!-- /.card-body -->
        </div>
        <!-- Tabel Kegiatan Menunggu Approval -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><b>Status Proses Pengajuan Kegiatan Tambahan</b></h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <!-- <button type="button" class="btn btn-info" data-toggle="modal" data-target="#tambahan">
              Kegiatan Tambahan
            </button>
            <br></br> -->
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr style="text-align:center">
                  <th>No</th>
                  <!-- <th>Jenis</th> -->
                  <!-- <th>Nama</th> -->
                  <th>Kegiatan</th>
                  <th>Tim</th>
                  <th>Periode Waktu</th>
                  <th>Target</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                // $id_pegawai = $_SESSION['id_user'];
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where status LIKE '%$id_pegawai%' AND jenis='TAMBAHAN'");
                while ($kgt = mysqli_fetch_array($query)) {
                  $no++;
                  // $persen = $tampil['realisasi'] / $tampil['jmlh_alok'] * 100;
                ?>
                  <tr>
                    <td width='2%'><?php echo $no; ?></td>
                    <!-- <td><?php echo $kgt['jenis'] ?></td> -->
                    <!-- <td><?php nm_pegawai($kgt['status'], $koneksi) ?></td> -->
                    <td><?php nm_keg($kgt['id'], $koneksi) ?></td>
                    <td><?php ubah_tim($kgt['tim'], $koneksi) ?></td>
                    <td style="text-align:center"><?php bulan($kgt['bulan']);
                                                  echo " " . $kgt['tahun']; ?></td>
                    <!-- <td><?php echo tgl_indo($kgt['tgl_mulai']) . " s/d " . tgl_indo($kgt['tgl_selesai']); ?></td> -->
                    <td style="text-align:center"><?php echo $kgt['target'] . " ";
                                                  ubah_satuan($kgt['satuan'], $koneksi) ?></td>
                    <td style="text-align:center"><?php
                                                  $id_keg = $kgt['id'];
                                                  $tambahan = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where id=$id_keg");
                                                  $plus = mysqli_fetch_array($tambahan);
                                                  $status = $plus['status'];
                                                  // echo $status;
                                                  // echo $id_pegawai;
                                                  if ($status == $id_pegawai) { ?>
                        <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#edit-kgt-tambahan<?php echo $kgt['id']; ?>">
                          Menunggu Approval
                        </button>
                      <?php } else { ?>
                        <button type="button" class="btn btn-xs btn-danger">
                          Ditolak
                        </button><?php
                                                  }
                                  ?>
                    </td>

                    <!-- Edit Kegiatan Tambahan -->
                    <div class=" modal fade" id="edit-kgt-tambahan<?php echo $kgt['id']; ?>">
                      <div class=" modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title">Edit Kegiatan Tambahan</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <?php
                          // $id_a = $_GET['id_a'];
                          $id = $kgt['id'];
                          $query2 = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
                          $view2 = mysqli_fetch_array($query2);
                          // echo $id_a;
                          // echo $view2['jmlh_alok'];
                          ?>
                          <form class="form-horizontal" method="get" action="update/update_kegiatantambahan.php">
                            <div class="card-body">
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" placeholder="Nama Kegiatan" name="kegiatan" value="<?php echo $view2['kegiatan'] ?>" required>
                                  <input type="text" class="form-control" name="id" value="<?php echo $view2['id'] ?>" hidden>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Periode</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" placeholder="Contoh : Semester 1 2024, Triwulan III 2024, Desember 2024" name="periode" value="<?php echo $view2['periode'] ?>" required>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Tim</label>
                                <div class="col-sm-10">
                                  <!-- <input type="text" class="form-control" placeholder="Pilih Tim Kerja Penanggungjawab Kegiatan" name="tim" required> -->
                                  <select class="form-control select2" style="width: 100%" name="tim" required>

                                    <option value="<?php echo $view2['tim'] ?>" selected><?php ubah_tim($view2['tim'], $koneksi) ?></option>
                                    <?php
                                    $id_tim = $view2['tim'];
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_tim where id_tim!='$id_tim'");
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>
                                      <option value="<?= $data['id_tim'] ?>"><?= $data['tim'] ?></option>
                                    <?php
                                    }
                                    ?>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Bulan</label>
                                <div class="col-sm-10">
                                  <!-- <input type="number" class="form-control" placeholder="Bulan Kegiatan" name="bulan" id="bulan" required> -->
                                  <select class="form-control select2" style="width: 100%" name="bulan" required>
                                    <?php
                                    for ($i = 1; $i <= 12; $i++) {
                                      echo "
                                <option value='$i'";
                                      if ($view2['bulan'] == $i) {
                                        echo "selected";
                                      }
                                      echo ">";
                                      bulan($i);
                                      echo "</option>";
                                    }
                                    ?>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Tahun</label>
                                <div class="col-sm-10">
                                  <!-- <select class="form-control select2" name="tahun" id="tahun" required> -->
                                  <select class="form-control select2" style="width: 100%" name="tahun" required>
                                    <?php
                                    //Heri Priady//
                                    //28 - 01- 2018//
                                    $tg_awal = date('Y') - 10;
                                    $tgl_akhir = date('Y') + 3;
                                    for ($i = $tgl_akhir; $i >= $tg_awal; $i--) {
                                      echo "
                                <option value='$i'";
                                      if ($view2['tahun'] == $i) {
                                        echo "selected";
                                      }
                                      echo ">$i</option>";
                                    }
                                    ?>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Pegawai</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="nama_peg" value="<?php nm_singkat($id_pegawai, $koneksi) ?>" disabled>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Satuan</label>
                                <div class="col-sm-10">
                                  <!-- <input type="text" class="form-control" placeholder="Pilih Satuan" name="satuan" required> -->
                                  <select class="form-control select2" style="width: 100%" name="satuan" required>
                                    <option value="<?php echo $view2['satuan'] ?>" selected><?php ubah_satuan($view2['satuan'], $koneksi) ?></option>
                                    <?php
                                    $id_satuan = $view2['satuan'];
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_satuan where id_satuan!='$id_satuan'");
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>
                                      <option value="<?= $data['id_satuan'] ?>"><?= $data['satuan'] ?></option>
                                    <?php
                                    }
                                    ?>
                                  </select>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Jumlah Target</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" placeholder="Masukkan Jumlah Target" value="<?php echo $view2['target'] ?>" name="target" required>
                                </div>
                              </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                              <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
                              <button type="submit" name="submit" id="submit" class="btn btn-primary">Simpan</button>
                              <a onclick="hapus_data(<?php echo $view2['id']; ?>)" class="btn btn-danger">Hapus</a>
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
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</section>
<!-- KEGIATAN TAMBAHAN -->
<div class="modal fade" id="tambahan">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Kegiatan Tambahan</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" method="get" action="add/tambahan.php">
        <div class="card-body">
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Nama Kegiatan" name="kegiatan" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Periode</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Contoh : Semester 1 2024, Triwulan III 2024, Desember 2024" name="periode" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Tim</label>
            <div class="col-sm-10">
              <!-- <input type="text" class="form-control" placeholder="Pilih Tim Kerja Penanggungjawab Kegiatan" name="tim" required> -->
              <select class="form-control select2" style="width: 100%" name="tim" required>
                <?php
                $sql = mysqli_query($koneksi, "SELECT * FROM tb_tim");
                while ($data = mysqli_fetch_array($sql)) {
                ?>
                  <option value="<?= $data['id_tim'] ?>"><?= $data['tim'] ?></option>
                <?php
                }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Bulan</label>
            <div class="col-sm-10">
              <!-- <input type="number" class="form-control" placeholder="Bulan Kegiatan" name="bulan" id="bulan" required> -->
              <select class="form-control select2" style="width: 100%" name="bulan" id="bulan" required>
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
              <select class="form-control select2" style="width: 100%" name="tahun" required>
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
          <!-- <div class="form-group row">
            <label class="col-sm-2 col-form-label">Tanggal Mulai</label>
            <div class="col-sm-10">
              <input type="date" class="form-control" placeholder="Tanggal Mulai" name="tgl_mulai" id="tgl_mulai" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Tanggal Selesai</label>
            <div class="col-sm-10">
              <input type="date" class="form-control" placeholder="Tanggal Selesai" name="tgl_selesai" id="tgl_selesai" required>
            </div>
          </div>
          <div class="form-group row" id="message" style="color:red;font-weight: bold;font-size: smaller;"></div> -->
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Pegawai</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" name="nama_peg" value="<?php nm_singkat($id_pegawai, $koneksi) ?>" disabled>
              <input type="text" class="form-control" name="id_peg" value="<?php echo $id_pegawai ?>" hidden>

              <!-- <select class="form-control select2" style="width: 100%" name="id_peg" required>
                <?php
                $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' and status='aktif'");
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
            <label class="col-sm-2 col-form-label">Satuan</label>
            <div class="col-sm-10">
              <!-- <input type="text" class="form-control" placeholder="Pilih Satuan" name="satuan" required> -->
              <select class="form-control select2" style="width: 100%" name="satuan" required>
                <?php
                $sql = mysqli_query($koneksi, "SELECT * FROM tb_satuan");
                while ($data = mysqli_fetch_array($sql)) {
                ?>
                  <option value="<?= $data['id_satuan'] ?>"><?= $data['satuan'] ?></option>
                <?php
                }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Jumlah Target</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Masukkan Jumlah Target" name="target" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label"></label>
            <div class="col-sm-10">
              <small><b>*Jumlah Target harus disesuaikan dengan jumlah pegawai yang dialokasikan</b></small>
            </div>
          </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
          <button type="submit" name="submit" id="submit" class="btn btn-primary">Simpan</button>
        </div>
        <!-- /.card-footer -->
      </form>
    </div>
    <!-- </form> -->
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- FILTER WAKTU -->
<div class="modal fade" id="pilih-waktu">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Pilih Waktu</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- <form class="form-horizontal" method="post" action="index.php?page=beban-kerja&&filter">
        <div class="card-body"> -->
      <form class="form-horizontal" method="GET" action="">
        <div class="card-body">
          <input type="text" class="btn btn-success" value="beban-kerja" name="page" id="page" hidden>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Bulan</label>
            <div class="col-sm-10">
              <!-- <select name="bulan" required>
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
              <select name="tahun" id="tahun" required>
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
<script>
  $(function() {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('select').select2({
      theme: 'bootstrap4',
    });
  })
</script>
<script type="text/javascript">
  function handleMyInput(event) {
    const {
      value,
      max
    } = event.target
    if (Number(value) > Number(max)) {
      alert('Target pegawai tidak boleh lebih dari Target Total')
    };
    // } else if (Number(value) < Number(max)) {
    //   alert('Berhasil');
    // } else {
    //   alert('Berhasil');
    // };
  };
</script>
<script type="text/javascript">
  let startInput = document.getElementById('tgl_mulai');
  let endInput = document.getElementById('tgl_selesai');
  let messageDiv = document.getElementById('message');
  let submitButton = document.getElementById('submit');

  let compare = () => {
    let startValue = (new Date(startInput.value)).getTime();
    let endValue = (new Date(endInput.value)).getTime();

    if (endValue < startValue) {
      messageDiv.innerHTML = '!! Tanggal Mulai tidak boleh lebih dari Tanggal Selesai !!';
      // alert("Tanggal Mulai tidak boleh lebih dari Tanggal Selesai");
      submitButton.disabled = true;
    } else {
      messageDiv.innerHTML = '';
      // alert("");
      submitButton.disabled = false;
    }
  };

  startInput.addEventListener('change', compare);
  endInput.addEventListener('change', compare);
</script>
<script>
  function hapus_data(data_id) {
    // alert('ok');
    //window.location = ("delete/hapus_data.php?id=" + data_id);
    Swal.fire({
      title: "Apakah datanya akan dihapus?",
      //showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Hapus Data",
      confirmButtonColor: '#CD5C5C',
      //denyButtonText: `Don't save`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("delete/hapus_keg.php?id=" + data_id);
      }
    });
  }
</script>