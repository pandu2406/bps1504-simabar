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
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#filter">
              Filter
            </button>
            <a class="btn btn-danger" href="index.php?page=nilai">
              Hapus Filter
            </a>
            <?php
            if (isset($_REQUEST['filter'])) {
              $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
              $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
              $id_pegawai = mysqli_real_escape_string($koneksi, $_REQUEST['id_pegawai']);
              if ($id_pegawai != "0") {
                // $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_pegawai'");
            ?>
                <br></br>
                <div class="row">
                  <div class="col-12">
                    <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                    <h2 style="text-align:center">
                      <b>Kegiatan <?php nm_singkat($id_pegawai, $koneksi);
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
                      <!-- <th>Periode Waktu</th> -->
                      <th>Target</th>
                      <th>Progress Realisasi</th>
                      <th>Status</th>
                      <th>Nilai</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 0;
                    $query = mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_pegawai'");
                    while ($kgt = mysqli_fetch_array($query)) {
                      $no++;
                      $persen = $kgt['realisasi'] / $kgt['jmlh_alok'] * 100;
                    ?>
                      <tr>
                        <td width='2%'><?php echo $no; ?></td>
                        <td><?php jenis($kgt['id_keg'], $koneksi) ?></td>
                        <!-- <td><?php nm_pegawai($kgt['id_pegawai'], $koneksi) ?></td> -->
                        <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td>
                        <td><?php ubah_tim(tim($kgt['id_keg'], $koneksi), $koneksi) ?></td>
                        <!-- <td style="text-align:center"><?php bulan_keg($kgt['id_keg'], $koneksi);
                                                            echo " ";
                                                            tahun_keg($kgt['id_keg'], $koneksi); ?></td> -->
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
                        <td style="text-align:center">
                          <?php
                          if ($kgt['app_real'] == "SETUJU") {
                            echo "Setuju";
                          } else {
                            echo "Proses";
                          }
                          ?>
                        </td>
                        <td>
                          <?php if ($kgt['app_real'] == "SETUJU") {
                            if ($kgt['nilai'] == 0) {
                          ?>
                              <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#nilai<?php echo $kgt['id_a']; ?>">
                                Nilai
                              </button>
                            <?php
                            } else {
                            ?>
                              <button type="button" class="btn btn-xs btn-info" data-toggle="modal" data-target="#nilai<?php echo $kgt['id_a']; ?>">
                                Nilai: <?php echo $kgt['nilai']; ?>
                              </button>
                              <!-- <span class="badge bg-info"><?php echo $kgt['nilai']; ?></span> -->
                            <?php
                            }
                          } else { ?>
                            <button type="button" class="btn btn-xs btn-secondary">
                              Nilai
                            </button>
                          <?php
                          }
                          ?>
                        </td>
                        <!-- nilai -->
                        <div class=" modal fade" id="nilai<?php echo $kgt['id_a']; ?>">
                          <div class=" modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Nilai Kegiatan</h4>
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
                              <form class="form-horizontal" method="get" action="update/update_nilai.php">
                                <div class="card-body">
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
                                    <label class="col-sm-3 col-form-label">Jenis</label>
                                    <div class="col-sm-9">
                                      <input type="text" class="form-control" name="jenis" value="<?php jenis($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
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
                                    <label class="col-sm-3 col-form-label">Periode Waktu</label>
                                    <div class="col-sm-9">
                                      <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                      <input type="text" class="form-control" name="bulan_tahun" id="bulan_tahun" value="<?php bulan_keg($kgt['id_keg'], $koneksi);
                                                                                                                          echo " ";
                                                                                                                          tahun_keg($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Target Pegawai</label>
                                    <div class="col-sm-9">
                                      <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                      <input type="text" class="form-control" name="target_peg" id="target_peg" value="<?php echo $view2['jmlh_alok'] . " ";
                                                                                                                        satuan($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Realisasi Pegawai</label>
                                    <div class="col-sm-9">
                                      <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                      <input type="text" class="form-control" name="realisasi_peg" id="realisasi_peg" value="<?php echo $view2['realisasi'] . " ";
                                                                                                                              satuan($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Tanggal Realisasi</label>
                                    <div class="col-sm-9">
                                      <input type="text" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" value="<?php if (isset($view2['tgl_realisasi'])) {
                                                                                                                                                                echo tgl_indo($view2['tgl_realisasi']);
                                                                                                                                                              } else {
                                                                                                                                                                echo "belum terealisasi";
                                                                                                                                                              } ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Nilai</label>
                                    <div class="col-sm-9">
                                      <input type="number" class="form-control" value="<?php echo $view2['nilai']; ?>" name="nilai" id="nilai" max="100" min="0" required>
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
              <?php
              } else {
              ?>
                <br></br>
                <div class="row">
                  <div class="col-12">
                    <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                    <h2 style="text-align:center">
                      <b>Kegiatan <?php bulan($bulan);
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
                      <th>Nama</th>
                      <th>Kegiatan</th>
                      <th>Tim</th>
                      <!-- <th>Periode Waktu</th> -->
                      <th>Target</th>
                      <th>Progress Realisasi</th>
                      <th>Status</th>
                      <th>Nilai</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 0;
                    $query = mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan'");
                    while ($kgt = mysqli_fetch_array($query)) {
                      $no++;
                      $persen = $kgt['realisasi'] / $kgt['jmlh_alok'] * 100;
                    ?>
                      <tr>
                        <td width='2%'><?php echo $no; ?></td>
                        <td><?php jenis($kgt['id_keg'], $koneksi) ?></td>
                        <td><?php nm_pegawai($kgt['id_pegawai'], $koneksi) ?></td>
                        <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td>
                        <td><?php ubah_tim(tim($kgt['id_keg'], $koneksi), $koneksi) ?></td>
                        <!-- <td style="text-align:center"><?php bulan_keg($kgt['id_keg'], $koneksi);
                                                            echo " ";
                                                            tahun_keg($kgt['id_keg'], $koneksi); ?></td> -->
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
                        <td style="text-align:center">
                          <?php
                          if ($kgt['app_real'] == "SETUJU") {
                            echo "Setuju";
                          } else {
                            echo "Proses";
                          }
                          ?>
                        </td>
                        <td>
                          <?php if ($kgt['app_real'] == "SETUJU") {
                            if ($kgt['nilai'] == 0) {
                          ?>
                              <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#nilai<?php echo $kgt['id_a']; ?>">
                                Nilai
                              </button>
                            <?php
                            } else {
                            ?>
                              <button type="button" class="btn btn-xs btn-info" data-toggle="modal" data-target="#nilai<?php echo $kgt['id_a']; ?>">
                                Nilai: <?php echo $kgt['nilai']; ?>
                              </button>
                              <!-- <span class="badge bg-info"><?php echo $kgt['nilai']; ?></span> -->
                            <?php
                            }
                          } else { ?>
                            <button type="button" class="btn btn-xs btn-secondary">
                              Nilai
                            </button>
                          <?php
                          }
                          ?>
                        </td>
                        <!-- nilai -->
                        <div class=" modal fade" id="nilai<?php echo $kgt['id_a']; ?>">
                          <div class=" modal-dialog modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h4 class="modal-title">Nilai Kegiatan</h4>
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
                              <form class="form-horizontal" method="get" action="update/update_nilai.php">
                                <div class="card-body">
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
                                    <label class="col-sm-3 col-form-label">Jenis</label>
                                    <div class="col-sm-9">
                                      <input type="text" class="form-control" name="jenis" value="<?php jenis($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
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
                                    <label class="col-sm-3 col-form-label">Periode Waktu</label>
                                    <div class="col-sm-9">
                                      <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                      <input type="text" class="form-control" name="bulan_tahun" id="bulan_tahun" value="<?php bulan_keg($kgt['id_keg'], $koneksi);
                                                                                                                          echo " ";
                                                                                                                          tahun_keg($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Target Pegawai</label>
                                    <div class="col-sm-9">
                                      <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                      <input type="text" class="form-control" name="target_peg" id="target_peg" value="<?php echo $view2['jmlh_alok'] . " ";
                                                                                                                        satuan($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Realisasi Pegawai</label>
                                    <div class="col-sm-9">
                                      <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                      <input type="text" class="form-control" name="realisasi_peg" id="realisasi_peg" value="<?php echo $view2['realisasi'] . " ";
                                                                                                                              satuan($kgt['id_keg'], $koneksi); ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Tanggal Realisasi</label>
                                    <div class="col-sm-9">
                                      <input type="text" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" value="<?php if (isset($view2['tgl_realisasi'])) {
                                                                                                                                                                echo tgl_indo($view2['tgl_realisasi']);
                                                                                                                                                              } else {
                                                                                                                                                                echo "belum terealisasi";
                                                                                                                                                              } ?>" disabled>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Nilai</label>
                                    <div class="col-sm-9">
                                      <input type="number" class="form-control" value="<?php echo $view2['nilai']; ?>" name="nilai" id="nilai" max="100" min="0" required>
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
              <?php
              }
            } else {
              $tahun = date('Y');
              $bulan = date('n');
              // $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan'");
              ?>
              <br></br>
              <div class="row">
                <div class="col-12">
                  <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                  <h2 style="text-align:center">
                    <b>Kegiatan <?php bulan($bulan);
                                echo " " . $tahun; ?></b>
                    <br></br>
                  </h2>
                </div>
              </div>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr style="text-align:center">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <!-- <th>Nama</th> -->
                    <th>Kegiatan</th>
                    <th>Tim</th>
                    <!-- <th>Periode Waktu</th> -->
                    <th>Target</th>
                    <th>Progress Realisasi</th>
                    <th>Status</th>
                    <th>Nilai</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 0;
                  $query = mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan'");
                  while ($kgt = mysqli_fetch_array($query)) {
                    $no++;
                    $persen = $kgt['realisasi'] / $kgt['jmlh_alok'] * 100;
                  ?>
                    <tr>
                      <td width='2%'><?php echo $no; ?></td>
                      <td><?php nm_singkat($kgt['id_pegawai'], $koneksi) ?></td>
                      <td><?php jenis($kgt['id_keg'], $koneksi) ?></td>
                      <td><?php nm_keg($kgt['id_keg'], $koneksi) ?></td>
                      <td><?php ubah_tim(tim($kgt['id_keg'], $koneksi), $koneksi) ?></td>
                      <!-- <td style="text-align:center"><?php bulan_keg($kgt['id_keg'], $koneksi);
                                                          echo " ";
                                                          tahun_keg($kgt['id_keg'], $koneksi); ?></td> -->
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
                      <td style="text-align:center">
                        <?php
                        if ($kgt['app_real'] == "SETUJU") {
                          echo "Setuju";
                        } else {
                          echo "Proses";
                        }
                        ?>
                      </td>
                      <td>
                        <?php if ($kgt['app_real'] == "SETUJU") {
                          if ($kgt['nilai'] == 0) {
                        ?>
                            <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#nilai<?php echo $kgt['id_a']; ?>">
                              Nilai
                            </button>
                          <?php
                          } else {
                          ?>
                            <button type="button" class="btn btn-xs btn-info" data-toggle="modal" data-target="#nilai<?php echo $kgt['id_a']; ?>">
                              Nilai: <?php echo $kgt['nilai']; ?>
                            </button>
                            <!-- <span class="badge bg-info"><?php echo $kgt['nilai']; ?></span> -->
                          <?php
                          }
                        } else { ?>
                          <button type="button" class="btn btn-xs btn-secondary">
                            Nilai
                          </button>
                        <?php
                        }
                        ?>
                      </td>
                      <!-- nilai -->
                      <div class=" modal fade" id="nilai<?php echo $kgt['id_a']; ?>">
                        <div class=" modal-dialog modal-lg">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Nilai Kegiatan</h4>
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
                            <form class="form-horizontal" method="get" action="update/update_nilai.php">
                              <div class="card-body">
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
                                  <label class="col-sm-3 col-form-label">Jenis</label>
                                  <div class="col-sm-9">
                                    <input type="text" class="form-control" name="jenis" value="<?php jenis($kgt['id_keg'], $koneksi); ?>" disabled>
                                  </div>
                                </div>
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
                                  <label class="col-sm-3 col-form-label">Periode Waktu</label>
                                  <div class="col-sm-9">
                                    <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                    <input type="text" class="form-control" name="bulan_tahun" id="bulan_tahun" value="<?php bulan_keg($kgt['id_keg'], $koneksi);
                                                                                                                        echo " ";
                                                                                                                        tahun_keg($kgt['id_keg'], $koneksi); ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-3 col-form-label">Target Pegawai</label>
                                  <div class="col-sm-9">
                                    <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                    <input type="text" class="form-control" name="target_peg" id="target_peg" value="<?php echo $view2['jmlh_alok'] . " ";
                                                                                                                      satuan($kgt['id_keg'], $koneksi); ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-3 col-form-label">Realisasi Pegawai</label>
                                  <div class="col-sm-9">
                                    <!-- <input type="text" class="form-control" placeholder="Masukkan Jumlah Target Pegawai" name="target_peg" id="target_peg" required> -->
                                    <input type="text" class="form-control" name="realisasi_peg" id="realisasi_peg" value="<?php echo $view2['realisasi'] . " ";
                                                                                                                            satuan($kgt['id_keg'], $koneksi); ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-3 col-form-label">Tanggal Realisasi</label>
                                  <div class="col-sm-9">
                                    <input type="text" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" value="<?php if (isset($view2['tgl_realisasi'])) {
                                                                                                                                                              echo tgl_indo($view2['tgl_realisasi']);
                                                                                                                                                            } else {
                                                                                                                                                              echo "belum terealisasi";
                                                                                                                                                            } ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-3 col-form-label">Nilai</label>
                                  <div class="col-sm-9">
                                    <input type="number" class="form-control" value="<?php echo $view2['nilai']; ?>" name="nilai" id="nilai" max="100" min="0" required>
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
<!-- FILTER -->
<div class="modal fade" id="filter">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Filter</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- <form class="form-horizontal" method="post" action="index.php?page=nilai&&filter">
        <div class="card-body"> -->
      <form class="form-horizontal" method="GET" action="">
        <div class="card-body">
          <input type="text" class="btn btn-success" value="nilai" name="page" id="page" hidden>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Bulan</label>
            <div class="col-sm-10">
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
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Pegawai</label>
            <div class="col-sm-10">
              <select class="form-control select2" style="width: 100%" name="id_pegawai" required>
                <option value="0">Semua Pegawai</option>
                <?php
                $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' and status='aktif'");
                while ($data = mysqli_fetch_array($sql)) {
                ?>
                  <option value="<?= $data['id_user'] ?>"><?= $data['nama'] ?></option>
                <?php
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
<!-- <script>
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
</script> -->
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