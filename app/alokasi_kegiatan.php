<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">

        <!-- /.card -->

        <div class="card">
          <!-- <div class="card-header">
            <h3 class="card-title">DataTable with default features</h3>
          </div> -->
          <!-- /.card-header -->
          <div class="card-body">
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#pilih-waktu">
              Pilih Periode
            </button>
            <a class="btn btn-danger" href="index.php?page=data-alok">
              Hapus Filter Periode
            </a>
            <?php
            if (isset($_REQUEST['filter'])) {
              $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
              $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
            } else {
              $tahun = date('Y');
              $bulan = date('n');
            }

            $id_pegawai = $_SESSION['id_user'];
            $levl = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai'");
            $level = mysqli_fetch_array($levl);
            $levell = $level['level'];
            $q_pj = mysqli_query($koneksi, "SELECT * FROM tb_tim where pj_tim='$id_pegawai'");
            $pj = mysqli_fetch_array($q_pj);
            $tim = $pj['id_tim'];
            $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_tim where pj_tim='$id_pegawai'"));
            if ($levell == 'admin') {
              if ($count > 1) { ?>
                <br></br>
                <div class="row">
                  <div class="col-12">
                    <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                    <h2 style="text-align:center">
                      <b>Alokasi Kegiatan <?php echo "Tim yang Diketuai Oleh " . $level['nama_singkat'] . " ";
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
                      <th>Nama Kegiatan</th>
                      <th>Tim</th>
                      <th>Target</th>
                      <th>Status Alokasi</th>
                      <th>Realisasi</th>
                      <th>Approval</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $no = 0;
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE tahun = '$tahun' and bulan = '$bulan'  and tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')");
                    while ($kgt = mysqli_fetch_array($query)) {
                      $no++
                    ?>
                      <tr>
                        <td width='2%'><?php echo $no; ?></td>
                        <td><?php echo $kgt['jenis']; ?></td>
                        <td><?php echo $kgt['kegiatan'] . " - " . $kgt['periode']; ?></td>
                        <!-- <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td> -->
                        <td><?php ubah_tim($kgt['tim'], $koneksi) ?></td>
                        <!-- <td><?php target($kgt['id_keg'], $koneksi) ?> -->
                        </td>
                        <td style="text-align:center"><?php echo $kgt['target'] . " ";
                                                      ubah_satuan($kgt['satuan'], $koneksi); ?></td>
                        <td style="text-align:center">
                          <?php
                          $id_keg = $kgt['id'];
                          $query2 = mysqli_query($koneksi, "SELECT sum(jmlh_alok) FROM tb_alok WHERE id_keg='$id_keg'");
                          $row = mysqli_fetch_row($query2);
                          $status = $kgt['status'];
                          if ($kgt['status'] == "APPROVED") {
                            if ($row[0] == "") {
                              // echo 'belum dialokasikan';
                              // echo $row[0];
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-danger">belum dialokasikan</a>';
                            } else if ($row[0] < $kgt['target']) {
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-warning">alokasi belum lengkap</a>';
                            } else if ($row[0] > $kgt['target']) {
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-danger">alokasi tidak sesuai</a>';
                            } else {
                              // echo 'sudah dialokasikan';
                              // echo $row[0];
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-success">sudah dialokasikan</a>';
                            }
                          } else if (strpos($kgt['status'], "TOLAK") !== false) {
                            echo '
                          <button type="button" class="btn btn-xs btn-danger">
                                          Ditolak
                                      </button>';
                          } else {
                            echo '
                          <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modal-lg1' . $id_keg . '">
                                          Perlu Approval
                                      </button>';
                          }
                          ?>
                          <!-- FORM APPROVAL DATA -->
                          <div class=" modal fade" id="modal-lg1<?php echo $id_keg; ?>">
                            <div class=" modal-dialog modal-lg">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h4 class="modal-title">Approval Data</h4>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <?php
                                // $id_a = $_GET['id_a'];
                                $query2 = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id_keg'");
                                $view2 = mysqli_fetch_array($query2);
                                ?>
                                <!-- <form class="form-horizontal" method="get" action="update/konfirmasi.php?id=<?php echo $id_keg; ?>"> -->
                                <form class="form-horizontal" method="get" action="update/konfirmasi.php?">
                                  <div class="card-body">
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="kegiatan" value="<?php nm_keg($id_keg, $koneksi) ?>" disabled>
                                        <input type="text" class="form-control" name="id" value="<?php echo $id_keg; ?>" hidden>
                                        <input type="text" class="form-control" name="jenis" value="<?php echo $view2['jenis']; ?>" hidden>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tim</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view2['tim'], $koneksi) ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Bulan</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="bulan" value="<?php bulan($view2['bulan']); ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tahun</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="tahun" value="<?php echo $view2['tahun']; ?>" disabled>
                                      </div>
                                    </div>
                                    <!-- <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tanggal Mulai</label>
                                      <div class="col-sm-10">
                                        <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $view2['tgl_mulai']; ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tanggal Selesai</label>
                                      <div class="col-sm-10">
                                        <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $view2['tgl_selesai']; ?>" disabled>
                                      </div>
                                    </div> -->
                                    <!-- <div class="form-group row" id="message" style="color:red;font-weight: bold;font-size: smaller;"></div> -->
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Pegawai</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="pegawai" value="<?php nm_pegawai($view2['status'], $koneksi) ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Satuan</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="satuan" value="<?php ubah_satuan($view2['satuan'], $koneksi) ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Jumlah Target</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="target" value="<?php echo $view2['target']; ?>" disabled>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="card-footer">
                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Kembali</button>
                                    <button type="submit" name="submit" class="btn btn-success">Approve</button>
                                    <a onclick="tolak_data(<?php echo $id_keg; ?>)" class="btn btn-danger">Tolak</a>
                                  </div>
                                  <!-- /.card-footer -->
                                </form>
                              </div>
                              <!-- /.modal-content -->
                            </div>
                            <!-- /.modal-dialog -->
                          </div>
                        </td>
                        <td>
                          <?php
                          $id_keg = $kgt['id'];
                          $query2 = mysqli_query($koneksi, "SELECT sum(realisasi) FROM tb_alok WHERE id_keg='$id_keg'");
                          $row = mysqli_fetch_row($query2);
                          $persen = ($row[0] / $kgt['target']) * 100;
                          ?>
                          <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-danger" style="width:<?php echo $persen; ?>%"></div>

                          </div>
                          <div>
                            <?php
                            if ($persen != "0") {
                              echo '<span><a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="badge bg-info">' . round($persen, 2);
                              echo " %</a></span>";
                            }
                            ?>
                          </div>
                        </td>
                        <td>
                          <?php
                          $id_keg = $kgt['id'];
                          $query3 = mysqli_query($koneksi, "SELECT COUNT(app_real) FROM tb_alok WHERE id_keg='$id_keg' AND app_real='SETUJU'");
                          $query4 = mysqli_query($koneksi, "SELECT COUNT(app_real) FROM tb_alok WHERE id_keg='$id_keg'");
                          $row3 = mysqli_fetch_row($query3);
                          $row4 = mysqli_fetch_row($query4);
                          if ($row4[0] == "0") {
                            $app_real = 0;
                          } else {
                            $app_real = ($row3[0] / $row4[0]) * 100;
                          }
                          ?>
                          <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-danger" style="width:<?php echo $app_real; ?>%"></div>

                          </div>
                          <div>
                            <?php
                            if ($app_real != "0") {
                              echo '<span><a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="badge bg-info">' . round($app_real, 2);
                              echo " %</a></span>";
                            }
                            ?>
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                  <!-- <tfoot>
                  <tr>
                    <th>Rendering engine</th>
                    <th>Browser</th>
                    <th>Platform(s)</th>
                    <th>Engine version</th>
                    <th>CSS grade</th>
                  </tr>
                </tfoot> -->
                </table>
              <?php
              } else { ?>
                <br></br>
                <div class="row">
                  <div class="col-12">
                    <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                    <h2 style="text-align:center">
                      <b>Alokasi Kegiatan <?php echo "Tim " . $pj['tim'] . " - ";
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
                      <th>Nama Kegiatan</th>
                      <!-- <th>Tim</th> -->
                      <th>Target</th>
                      <th>Status Alokasi</th>
                      <th>Realisasi</th>
                      <th>Approval</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                    $no = 0;
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE tahun = '$tahun' and bulan = '$bulan'  and tim='$tim'");
                    while ($kgt = mysqli_fetch_array($query)) {
                      $no++
                    ?>
                      <tr>
                        <td width='2%'><?php echo $no; ?></td>
                        <td><?php echo $kgt['jenis']; ?></td>
                        <td><?php echo $kgt['kegiatan'] . " - " . $kgt['periode']; ?></td>
                        <!-- <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td> -->
                        <!-- <td><?php ubah_tim($kgt['tim'], $koneksi) ?></td> -->
                        <!-- <td><?php target($kgt['id_keg'], $koneksi) ?> -->
                        </td>
                        <td style="text-align:center"><?php echo $kgt['target'] . " ";
                                                      ubah_satuan($kgt['satuan'], $koneksi); ?></td>
                        <td style="text-align:center">
                          <?php
                          $id_keg = $kgt['id'];
                          $query2 = mysqli_query($koneksi, "SELECT sum(jmlh_alok) FROM tb_alok WHERE id_keg='$id_keg'");
                          $row = mysqli_fetch_row($query2);
                          $status = $kgt['status'];
                          if ($kgt['status'] == "APPROVED") {
                            if ($row[0] == "") {
                              // echo 'belum dialokasikan';
                              // echo $row[0];
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-danger">belum dialokasikan</a>';
                            } else if ($row[0] < $kgt['target']) {
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-warning">alokasi belum lengkap</a>';
                            } else if ($row[0] > $kgt['target']) {
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-danger">alokasi tidak sesuai</a>';
                            } else {
                              // echo 'sudah dialokasikan';
                              // echo $row[0];
                              echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="btn btn-xs btn-success">sudah dialokasikan</a>';
                            }
                          } else if (strpos($kgt['status'], "TOLAK") !== false)  {
                            echo '
                          <button type="button" class="btn btn-xs btn-danger">
                                          Ditolak
                                      </button>';
                          } else {
                            echo '
                          <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modal-lg1' . $id_keg . '">
                                          Perlu Approval
                                      </button>';
                          }
                          ?>
                          <!-- FORM APPROVAL DATA -->
                          <div class=" modal fade" id="modal-lg1<?php echo $id_keg; ?>">
                            <div class=" modal-dialog modal-lg">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h4 class="modal-title">Approval Data</h4>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <?php
                                // $id_a = $_GET['id_a'];
                                $query2 = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id_keg'");
                                $view2 = mysqli_fetch_array($query2);
                                ?>
                                <!-- <form class="form-horizontal" method="get" action="update/konfirmasi.php?id=<?php echo $id_keg; ?>"> -->
                                <form class="form-horizontal" method="get" action="update/konfirmasi.php?">
                                  <div class="card-body">
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="kegiatan" value="<?php nm_keg($id_keg, $koneksi) ?>" disabled>
                                        <input type="text" class="form-control" name="id" value="<?php echo $id_keg; ?>" hidden>
                                        <input type="text" class="form-control" name="jenis" value="<?php echo $view2['jenis']; ?>" hidden>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tim</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view2['tim'], $koneksi) ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Bulan</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="bulan" value="<?php bulan($view2['bulan']); ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tahun</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="tahun" value="<?php echo $view2['tahun']; ?>" disabled>
                                      </div>
                                    </div>
                                    <!-- <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tanggal Mulai</label>
                                      <div class="col-sm-10">
                                        <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $view2['tgl_mulai']; ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Tanggal Selesai</label>
                                      <div class="col-sm-10">
                                        <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $view2['tgl_selesai']; ?>" disabled>
                                      </div>
                                    </div> -->
                                    <!-- <div class="form-group row" id="message" style="color:red;font-weight: bold;font-size: smaller;"></div> -->
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Pegawai</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="pegawai" value="<?php nm_pegawai($view2['status'], $koneksi) ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Satuan</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="satuan" value="<?php ubah_satuan($view2['satuan'], $koneksi) ?>" disabled>
                                      </div>
                                    </div>
                                    <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Jumlah Target</label>
                                      <div class="col-sm-10">
                                        <input type="text" class="form-control" name="target" value="<?php echo $view2['target']; ?>">
                                      </div>
                                    </div>
                                  </div>
                                  <div class="card-footer">
                                    <button type="button" class="btn btn-warning" data-dismiss="modal">Kembali</button>
                                    <button type="submit" name="submit" class="btn btn-success">Approve</button>
                                    <a onclick="tolak_data(<?php echo $id_keg; ?>)" class="btn btn-danger">Tolak</a>
                                  </div>
                                  <!-- /.card-footer -->
                                </form>
                              </div>
                              <!-- /.modal-content -->
                            </div>
                            <!-- /.modal-dialog -->
                          </div>
                        </td>
                        <td>
                          <?php
                          $id_keg = $kgt['id'];
                          $query2 = mysqli_query($koneksi, "SELECT sum(realisasi) FROM tb_alok WHERE id_keg='$id_keg'");
                          $row = mysqli_fetch_row($query2);
                          $persen = ($row[0] / $kgt['target']) * 100;
                          ?>
                          <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-danger" style="width:<?php echo $persen; ?>%"></div>
                          </div>
                          <div>
                            <?php
                            if ($persen != "0") {
                              echo '<span><a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="badge bg-info">' . round($persen, 2);
                              echo " %</a></span>";
                            }
                            ?>
                          </div>
                        </td>
                        <td>
                          <?php
                          $id_keg = $kgt['id'];
                          $query3 = mysqli_query($koneksi, "SELECT COUNT(app_real) FROM tb_alok WHERE id_keg='$id_keg' AND app_real='SETUJU'");
                          $query4 = mysqli_query($koneksi, "SELECT COUNT(app_real) FROM tb_alok WHERE id_keg='$id_keg'");
                          $row3 = mysqli_fetch_row($query3);
                          $row4 = mysqli_fetch_row($query4);
                          if ($row4[0] == "0") {
                            $app_real = 0;
                          } else {
                            $app_real = ($row3[0] / $row4[0]) * 100;
                          }
                          ?>
                          <div class="progress progress-xs">
                            <div class="progress-bar progress-bar-danger" style="width:<?php echo $app_real; ?>%"></div>

                          </div>
                          <div>
                            <?php
                            if ($app_real != "0") {
                              echo '<span><a href="index.php?page=alokasi&&id=' . $id_keg .
                                '" class="badge bg-info">' . round($app_real, 2);
                              echo " %</a></span>";
                            }
                            ?>
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                  <!-- <tfoot>
                  <tr>
                    <th>Rendering engine</th>
                    <th>Browser</th>
                    <th>Platform(s)</th>
                    <th>Engine version</th>
                    <th>CSS grade</th>
                  </tr>
                </tfoot> -->
                </table>
              <?php
              }

              ?>
            <?php
            } else if ($levell == 'superadmin') {
            ?>

              <br></br>
              <div class="row">
                <div class="col-12">
                  <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                  <h2 style="text-align:center">
                    <b>Alokasi Kegiatan <?php bulan($bulan);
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
                    <th>Nama Kegiatan</th>
                    <th>Tim</th>
                    <th>Target</th>
                    <th>Status Alokasi</th>
                    <th>Realisasi</th>
                    <th>Approval</th>
                  </tr>
                </thead>
                <tbody>
                  <?php

                  $no = 0;
                  $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE tahun = '$tahun' and bulan = '$bulan'");
                  while ($kgt = mysqli_fetch_array($query)) {
                    $no++
                  ?>
                    <tr>
                      <td width='2%'><?php echo $no; ?></td>
                      <td><?php echo $kgt['jenis']; ?></td>
                      <td><?php echo $kgt['kegiatan'] . " - " . $kgt['periode']; ?></td>
                      <!-- <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td> -->
                      <td><?php ubah_tim($kgt['tim'], $koneksi) ?></td>
                      <!-- <td><?php target($kgt['id_keg'], $koneksi) ?> -->
                      </td>
                      <td style="text-align:center"><?php echo $kgt['target'] . " ";
                                                    ubah_satuan($kgt['satuan'], $koneksi); ?></td>
                      <td style="text-align:center">
                        <?php
                        $id_keg = $kgt['id'];
                        $query2 = mysqli_query($koneksi, "SELECT sum(jmlh_alok) FROM tb_alok WHERE id_keg='$id_keg'");
                        $row = mysqli_fetch_row($query2);
                        $status = $kgt['status'];
                        if ($kgt['status'] == "APPROVED") {
                          if ($row[0] == "") {
                            // echo 'belum dialokasikan';
                            // echo $row[0];
                            echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                              '" class="btn btn-xs btn-danger">belum dialokasikan</a>';
                          } else if ($row[0] < $kgt['target']) {
                            echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                              '" class="btn btn-xs btn-warning">alokasi belum lengkap</a>';
                          } else if ($row[0] > $kgt['target']) {
                            echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                              '" class="btn btn-xs btn-danger">alokasi tidak sesuai</a>';
                          } else {
                            // echo 'sudah dialokasikan';
                            // echo $row[0];
                            echo '<a href="index.php?page=alokasi&&id=' . $id_keg .
                              '" class="btn btn-xs btn-success">sudah dialokasikan</a>';
                          }
                        } else if (strpos($kgt['status'], "TOLAK") !== false)  {
                          echo '
                        <button type="button" class="btn btn-xs btn-danger">
                                        Ditolak
                                    </button>';
                        } else {
                          echo '
                        <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modal-lg1' . $id_keg . '">
                                        Perlu Approval
                                    </button>';
                        }
                        ?>
                        <!-- FORM APPROVAL DATA -->
                        <div class=" modal fade" id="modal-lg1<?php echo $id_keg; ?>">
                          <div class=" modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Approval Data</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <?php
                              // $id_a = $_GET['id_a'];
                              $query2 = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id_keg'");
                              $view2 = mysqli_fetch_array($query2);
                              ?>
                              <!-- <form class="form-horizontal" method="get" action="update/konfirmasi.php?id=<?php echo $id_keg; ?>"> -->
                              <form class="form-horizontal" method="get" action="update/konfirmasi.php?">
                                <div class="card-body">
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="kegiatan" value="<?php nm_keg($id_keg, $koneksi) ?>" disabled>
                                      <input type="text" class="form-control" name="id" value="<?php echo $id_keg; ?>" hidden>
                                      <input type="text" class="form-control" name="jenis" value="<?php echo $view2['jenis']; ?>" hidden>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Tim</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="tim" value="<?php ubah_tim($view2['tim'], $koneksi) ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Bulan</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="bulan" value="<?php bulan($view2['bulan']); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Tahun</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="tahun" value="<?php echo $view2['tahun']; ?>" disabled>
                                    </div>
                                  </div>
                                  <!-- <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Tanggal Mulai</label>
                                    <div class="col-sm-10">
                                      <input type="date" class="form-control" name="tgl_mulai" value="<?php echo $view2['tgl_mulai']; ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Tanggal Selesai</label>
                                    <div class="col-sm-10">
                                      <input type="date" class="form-control" name="tgl_selesai" value="<?php echo $view2['tgl_selesai']; ?>" disabled>
                                    </div>
                                  </div> -->
                                  <!-- <div class="form-group row" id="message" style="color:red;font-weight: bold;font-size: smaller;"></div> -->
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Pegawai</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="pegawai" value="<?php nm_pegawai($view2['status'], $koneksi) ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Satuan</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="satuan" value="<?php ubah_satuan($view2['satuan'], $koneksi) ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Jumlah Target</label>
                                    <div class="col-sm-10">
                                      <input type="text" class="form-control" name="target" value="<?php echo $view2['target']; ?>" disabled>
                                    </div>
                                  </div>
                                </div>
                                <div class="card-footer">
                                  <button type="button" class="btn btn-warning" data-dismiss="modal">Kembali</button>
                                  <button type="submit" name="submit" class="btn btn-success">Approve</button>
                                  <a onclick="tolak_data(<?php echo $id_keg; ?>)" class="btn btn-danger">Tolak</a>
                                </div>
                                <!-- /.card-footer -->
                              </form>
                            </div>
                            <!-- /.modal-content -->
                          </div>
                          <!-- /.modal-dialog -->
                        </div>
                      </td>
                      <td>
                        <?php
                        $id_keg = $kgt['id'];
                        $query2 = mysqli_query($koneksi, "SELECT sum(realisasi) FROM tb_alok WHERE id_keg='$id_keg'");
                        $row = mysqli_fetch_row($query2);
                        $persen = ($row[0] / $kgt['target']) * 100;
                        ?>
                        <div class="progress progress-xs">
                          <div class="progress-bar progress-bar-danger" style="width:<?php echo $persen; ?>%"></div>
                        </div>
                        <div>
                          <?php
                          if ($persen != "0") {
                            echo '<span><a href="index.php?page=alokasi&&id=' . $id_keg .
                              '" class="badge bg-info">' . round($persen, 2);
                            echo " %</a></span>";
                          }
                          ?>
                        </div>
                      </td>
                      <td>
                        <?php
                        $id_keg = $kgt['id'];
                        $query3 = mysqli_query($koneksi, "SELECT COUNT(app_real) FROM tb_alok WHERE id_keg='$id_keg' AND app_real='SETUJU'");
                        $query4 = mysqli_query($koneksi, "SELECT COUNT(app_real) FROM tb_alok WHERE id_keg='$id_keg'");
                        $row3 = mysqli_fetch_row($query3);
                        $row4 = mysqli_fetch_row($query4);
                        if ($row4[0] == "0") {
                          $app_real = 0;
                        } else {
                          $app_real = ($row3[0] / $row4[0]) * 100;
                        }
                        ?>
                        <div class="progress progress-xs">
                          <div class="progress-bar progress-bar-danger" style="width:<?php echo $app_real; ?>%"></div>

                        </div>
                        <div>
                          <?php
                          if ($app_real != "0") {
                            echo '<span><a href="index.php?page=alokasi&&id=' . $id_keg .
                              '" class="badge bg-info">' . round($app_real, 2);
                            echo " %</a></span>";
                          }
                          ?>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
                <!-- <tfoot>
                <tr>
                  <th>Rendering engine</th>
                  <th>Browser</th>
                  <th>Platform(s)</th>
                  <th>Engine version</th>
                  <th>CSS grade</th>
                </tr>
              </tfoot> -->
              </table>
            <?php
            }
            ?>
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
      <!-- <form class="form-horizontal" method="post" action="index.php?page=data-alok&&filter">
        <div class="card-body"> -->
      <form class="form-horizontal" method="GET" action="">
        <div class="card-body">
          <input type="text" class="btn btn-success" value="data-alok" name="page" id="page" hidden>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Bulan</label>
            <div class="col-sm-10">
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
  function alokasi(id_a, id_keg) {
    Swal.fire({
      title: "Apakah akan mengalokasikan kegiatan ini?",
      //showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Alokasikan",
      confirmButtonColor: '#17a2b8',
      //denyButtonText: `Don't save`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("index.php?page=alokasi&&id_a=" + id_a + "&&id_keg=" + id_keg);
      }
    });
  }
</script>
<script>
  function tolak_data(data_id) {
    Swal.fire({
      title: "Apakah akan menolak kegiatan ini?",
      showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Tolak",
      confirmButtonColor: '#dc3545',
      // denyButtonText: 'Tolak'
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("update/tolak.php?id=" + data_id);
      }
    });
  }
</script>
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

<!-- <script type="text/javascript">
  let startInput = document.getElementById('tgl_mulai');
  let endInput = document.getElementById('tgl_selesai');
  let messageDiv = document.getElementById('message');
  let submitButton = document.getElementById('submit');

  let compare = () => {
    let startValue = (new Date(startInput.value)).getTime();
    let endValue = (new Date(endInput.value)).getTime();

    if (endValue < startValue) {
      messageDiv.innerHTML = '!! Tanggal Mulai tidak boleh lebih dari Tanggal Selesai !!';
      submitButton.disabled = true;
    } else {
      messageDiv.innerHTML = '';
      submitButton.disabled = false;
    }
  };

  startInput.addEventListener('change', compare);
  endInput.addEventListener('change', compare);
</script> -->