<?php

?>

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
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg">
              Tambah Kegiatan
            </button>
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#pilih-waktu">
              Pilih Periode
            </button>
            <a class="btn btn-danger" href="index.php?page=kegiatan">
              Hapus Filter Periode
            </a>
            <?php
            if (isset($_REQUEST['filter'])) {
              $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
              $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
              // $tahun = $_POST('tahun');
              // $bulan = $_POST('bulan');
            } else {
              $tahun = date('Y');
              $bulan = date('n');
            }
            // echo $bulan;
            // echo $tahun;
            $id_pegawai = $_SESSION['id_user'];
            $levl = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai'");
            $level = mysqli_fetch_array($levl);
            $levell = $level['level'];
            $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_tim where pj_tim='$id_pegawai'"));
            $q_pj = mysqli_query($koneksi, "SELECT * FROM tb_tim where pj_tim='$id_pegawai'");
            $pj = mysqli_fetch_array($q_pj);
            $tim = $pj['id_tim'];
            if ($levell == 'admin') {
              if ($count > 1) {
            ?>
                <br></br>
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
                <table id="example1" class="table table-bordered table-striped">
                  <thead style="text-align:center">
                    <tr>
                      <th>No</th>
                      <th>Nama Kegiatan</th>
                      <th>Tim</th>
                      <!-- <th>Periode</th> -->
                      <!-- <th>Bulan</th> -->
                      <!-- <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th> -->
                      <th>Satuan</th>
                      <th>Jumlah<br>Target</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 0;
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where jenis='UTAMA' and tahun = '$tahun' and bulan ='$bulan' and tim in (SELECT id_tim FROM tb_tim WHERE pj_tim='$id_pegawai')");
                    while ($kgt = mysqli_fetch_array($query)) {
                      $no++
                    ?>
                      <tr>
                        <td width='2%' style="text-align:center"><?php echo $no; ?></td>
                        <td><?php echo $kgt['kegiatan'] . " - " . $kgt['periode']; ?></td>
                        <td><?php ubah_tim($kgt['tim'], $koneksi) ?></td>
                        <!-- <td><?php echo $kgt['periode']; ?></td> -->
                        <!-- <td>
                            <?php
                            bulan($bulan);
                            ?>
                          </td> -->
                        <!-- <td><?php echo tgl_indo($kgt['tgl_mulai']); ?></td>
                          <td><?php echo tgl_indo($kgt['tgl_selesai']); ?></td> -->
                        <td style="text-align:center">
                          <?php
                          ubah_satuan($kgt['satuan'], $koneksi);
                          ?>
                        </td>
                        <td style="text-align:center"><?php echo $kgt['target']; ?></td>
                        <td width='11.5%' style="text-align:center">
                          <a onclick="hapus_data(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                          <a href="index.php?page=edit-kegiatan&&id=<?php echo $kgt['id']; ?>" class="btn btn-xs btn-success">Edit</a>
                          <a onclick="copy_data(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-info">Copy</a>
                          <a href="index.php?page=alokasi&&id=<?php echo $kgt['id']; ?>" class="btn btn-xs btn-warning">Alokasikan</a>
                          <!-- <a onclick="alokasi(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-warning">Alokasikan</a> -->
                        </td>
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
                      <b>Kegiatan Utama <?php echo "Tim " . $pj['tim'] . " - ";
                                        bulan($bulan);
                                        echo " " . $tahun; ?></b>
                      <br></br>
                    </h2>
                  </div>
                </div>
                <table id="example1" class="table table-bordered table-striped">
                  <thead style="text-align:center">
                    <tr>
                      <th>No</th>
                      <th>Nama Kegiatan</th>
                      <!-- <th>Periode</th> -->
                      <!-- <th>Bulan</th> -->
                      <!-- <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th> -->
                      <th>Satuan</th>
                      <th>Jumlah<br>Target</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $no = 0;
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where jenis='UTAMA' and tahun = '$tahun' and bulan ='$bulan' and tim='$tim'");
                    while ($kgt = mysqli_fetch_array($query)) {
                      $no++
                    ?>
                      <tr>
                        <td width='2%' style="text-align:center"><?php echo $no; ?></td>
                        <td><?php echo $kgt['kegiatan'] . " - " . $kgt['periode']; ?></td>
                        <!-- <td><?php echo $kgt['periode']; ?></td> -->
                        <!-- <td>
                        <?php
                        bulan($bulan);
                        ?>
                      </td> -->
                        <!-- <td><?php echo tgl_indo($kgt['tgl_mulai']); ?></td>
                      <td><?php echo tgl_indo($kgt['tgl_selesai']); ?></td> -->
                        <td style="text-align:center">
                          <?php
                          ubah_satuan($kgt['satuan'], $koneksi);
                          ?>
                        </td>
                        <td style="text-align:center"><?php echo $kgt['target']; ?></td>
                        <td width='11.5%' style="text-align:center">
                          <a onclick="hapus_data(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                          <a href="index.php?page=edit-kegiatan&&id=<?php echo $kgt['id']; ?>" class="btn btn-xs btn-success">Edit</a>
                          <a onclick="copy_data(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-info">Copy</a>
                          <a href="index.php?page=alokasi&&id=<?php echo $kgt['id']; ?>" class="btn btn-xs btn-warning">Alokasikan</a>
                          <!-- <a onclick="alokasi(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-warning">Alokasikan</a> -->
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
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
                    <b>Kegiatan Utama <?php bulan($bulan);
                                      echo " " . $tahun; ?></b>
                    <br></br>
                  </h2>
                </div>
              </div>
              <table id="example1" class="table table-bordered table-striped">
                <thead style="text-align:center">
                  <tr>
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <!-- <th>Periode</th> -->
                    <!-- <th>Bulan</th> -->
                    <th>Tim</th>
                    <!-- <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th> -->
                    <th>Satuan</th>
                    <th>Jumlah<br>Target</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 0;
                  $query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan where jenis='UTAMA' and tahun = '$tahun' and bulan = '$bulan'");
                  while ($kgt = mysqli_fetch_array($query)) {
                    $no++
                  ?>
                    <tr>
                      <td width='2%' style="text-align:center"><?php echo $no; ?></td>
                      <td><?php echo $kgt['kegiatan'] . " - " . $kgt['periode']; ?></td>
                      <!-- <td><?php echo $kgt['periode']; ?></td> -->
                      <td style="text-align:center">
                        <?php
                        ubah_tim($kgt['tim'], $koneksi);
                        ?>
                      </td>
                      <!-- <td><?php echo tgl_indo($kgt['tgl_mulai']); ?></td>
                      <td><?php echo tgl_indo($kgt['tgl_selesai']); ?></td> -->
                      <td style="text-align:center">
                        <?php
                        ubah_satuan($kgt['satuan'], $koneksi);
                        ?>
                      </td>
                      <td style="text-align:center"><?php echo $kgt['target']; ?></td>
                      <td width='11.5%' style="text-align:center">
                        <a onclick="hapus_data(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                        <a href="index.php?page=edit-kegiatan&&id=<?php echo $kgt['id']; ?>" class="btn btn-xs btn-success">Edit</a>
                        <a onclick="copy_data(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-info">Copy</a>
                        <a href="index.php?page=alokasi&&id=<?php echo $kgt['id']; ?>" class="btn btn-xs btn-warning">Alokasikan</a>
                        <!-- <a onclick="alokasi(<?php echo $kgt['id']; ?>)" class="btn btn-xs btn-warning">Alokasikan</a> -->
                      </td>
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
<!-- TAMBAH KEGIATAN -->
<div class="modal fade" id="modal-lg">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data Kegiatan</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" method="get" action="add/tambah_data.php">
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

              <?php
              $id_pegawai = $_SESSION['id_user'];
              $levl = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai' and status='aktif'");
              $level = mysqli_fetch_array($levl);
              $levell = $level['level'];
              if ($levell == 'admin') {
              ?>
                <select class="form-control select2" style="width: 100%" name="tim" required>
                  <?php
                  $sql = mysqli_query($koneksi, "SELECT * FROM tb_tim WHERE  pj_tim='$id_pegawai'");
                  while ($data = mysqli_fetch_array($sql)) {
                  ?>
                    <option value="<?= $data['id_tim'] ?>"><?= $data['tim'] ?></option>
                  <?php
                  }
                  ?>
                </select>
              <?php
              } else {
              ?>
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
              <?php
              }
              ?>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Bulan</label>
            <div class="col-sm-10">
              <!-- <input type="number" class="form-control" placeholder="Bulan Kegiatan" name="bulan" id="bulan" required> -->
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
      <!-- <form method="get" action="add/tambah_data.php">
        <div class="modal-body">
          <div class="form-row">
            <div class="col">
              <input type="text" class="form-control" placeholder="Tim" name="tim" required>
            </div>
            <div class="col">
              <input type="text" class="form-control" placeholder="Pekerjaan" name="pekerjaan" required>
            </div>
            <div class="col">
              <input type="text" class="form-control" placeholder="Satuan" name="satuan" required>
            </div>
            <div class="col">
              <input type="text" class="form-control" placeholder="Jumlah" name="jumlah" required> -->
      <!-- <select class="custom-select" id="inputGroupSelect01" name="realisasi">
                <option selected>Jumlah...</option>
                <option value="Sudah Terealisasi">Sudah Terealisasi</option>
                <option value="Belum Terealisasi">Belum Terealisasi</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="999">lainnya</option>
              </select> -->
      <!-- </div>
          </div> 

        </div>-->
      <!-- <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div> -->
    </div>
    </form>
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
      <!-- <form class="form-horizontal" method="post" action="index.php?page=kegiatan&&filter"> -->
      <form class="form-horizontal" method="GET" action="">
        <div class="card-body">
          <input type="text" class="btn btn-success" value="kegiatan" name="page" id="page" hidden>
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
        window.location = ("delete/hapus_data.php?id=" + data_id);
      }
    });
  }
</script>
<script>
  function copy_data(data_id) {
    Swal.fire({
      title: "Apakah datanya akan di-copy?",
      //showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Copy Data",
      confirmButtonColor: '#17a2b8',
      //denyButtonText: `Don't save`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("copy/copy_data.php?id=" + data_id);
      }
    });
  }

  // function alokasi(data_id) {
  //   Swal.fire({
  //     title: "Apakah Datanya akan di-copy ke 'TABEL ALOKASI'?",
  //     //showDenyButton: false,
  //     showCancelButton: true,
  //     confirmButtonText: "Ya",
  //     confirmButtonColor: '#17a2b8',
  //     //denyButtonText: `Don't save`
  //   }).then((result) => {
  //     /* Read more about isConfirmed, isDenied below */
  //     if (result.isConfirmed) {
  //       window.location = ("copy/masuk_alok.php?id=" + data_id);
  //     }
  //   });
  // }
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
<!-- <script language="javascript" type="text/javascript">
  function filter() {
    var form = document.getElementById('filter_form')
    var bulan = document.getElementById('bulan').value
    var tahun = document.getElementById('tahun').value
    var action_src = "index.php?page=kegiatan?bulan=" + bulan + "?tahun" + tahun

    form.action = action_src;
  }
</script> -->