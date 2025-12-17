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
            <!-- <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modal-lg">
              Tambah Kegiatan
            </button> -->
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#pilih-waktu">
              Pilih Periode
            </button>
            <a class="btn btn-danger" href="index.php?page=rekap-nilai">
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
            ?>
            <br></br>
            <div class="row">
              <div class="col-12">
                <!-- <h4 style="text-align:right"><b>CKP-T</b></h4> -->
                <h2 style="text-align:center">
                  <b>Nilai <?php bulan($bulan);
                            echo " " . $tahun; ?></b>
                  <br></br>
                </h2>
              </div>
            </div>
            <table id="example1" class="table table-bordered table-striped">
              <thead style="text-align:center">
                <tr>
                  <th rowspan="2">No</th>
                  <th rowspan="2">Nama Pegawai</th>
                  <!-- <th>Periode</th> -->
                  <!-- <th>Bulan</th> -->
                  <th colspan="2">Jumlah Kegiatan</th>
                  <th rowspan="2">Progress Realisasi</th>
                  <th rowspan="2">Nilai</th>
                  <th rowspan="2">Nilai CKP-R</th>
                </tr>
                <tr>
                  <th>Utama</th>
                  <th>Tambahan</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM tb_users where level!='superadmin' and status='aktif'");
                while ($kgt = mysqli_fetch_array($query)) {
                  $id_peg = $kgt['id_user'];
                  $no++;
                ?>
                  <tr>
                    <td width='2%' style="text-align:center"><?php echo $no; ?></td>
                    <td><?php echo $kgt['nama']; ?></td>
                    <!-- <td><a href="index.php?page=beban-kerja&&id=<?php echo $kgt['id_user']; ?>"><?php echo $kgt['nama']; ?></a></td> -->
                    <td style="text-align:center">
                      <?php
                      $count1 = mysqli_num_rows(mysqli_query($koneksi, "SELECT tb_kegiatan.* FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_peg' and tb_kegiatan.jenis='UTAMA'"));
                      echo $count1;
                      ?>
                    </td>
                    <td style="text-align:center">
                      <?php
                      $count2 = mysqli_num_rows(mysqli_query($koneksi, "SELECT tb_kegiatan.* FROM tb_kegiatan INNER JOIN tb_alok ON tb_kegiatan.id=tb_alok.id_keg WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_peg' and tb_kegiatan.jenis='TAMBAHAN'"));
                      echo $count2;
                      ?>
                    </td>
                    <td style="text-align:center">
                      <?php
                      $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.jmlh_alok) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_peg'"));
                      $realisasi = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.realisasi) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_peg'"));
                      if (isset($target[0])) {
                        $count3 = round(($realisasi[0] / $target[0] * 100), 2);
                        if ($realisasi[0] != '0') {
                          echo '
                        <span class="badge bg-success">' . $count3;
                          echo " %";
                          '</span>';
                        } else {
                          echo '
                          <span class="badge bg-secondary">' . $count3;
                          echo " %";
                          '</span>';
                        }
                        // echo $count3 . "%";
                      } else {
                        $count3 = '0';
                        if ($realisasi[0] != '0') {
                          echo '
                        <span class="badge bg-secondary">' . $count3;
                          echo " %";
                          '</span>';
                        } else {
                          echo '
                          <span class="badge bg-secondary">' . $count3;
                          echo " %";
                          '</span>';
                        }
                      }
                      ?>
                    </td>
                    <td style="text-align:center">
                      <?php
                      $target = mysqli_fetch_row(mysqli_query($koneksi, "SELECT sum(tb_alok.nilai) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_peg'"));
                      // $jumlah_kegiatan = mysqli_num_rows(mysqli_query($koneksi, "SELECT tb_alok.nilai FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE tb_kegiatan.tahun='$tahun' and tb_kegiatan.bulan='$bulan' and tb_alok.id_pegawai='$id_peg'"));
                      $jumlah_kegiatan = $count1 + $count2;
                      if (isset($target[0])) {
                        $count4 = round(($target[0] / $jumlah_kegiatan), 2);
                        if ($realisasi[0] != '0') {
                          echo '
                        <span class="badge bg-success">' . $count4;
                          '</span>';
                        } else {
                          echo '
                          <span class="badge bg-secondary">' . $count4;
                          '</span>';
                        }
                      } else {
                        $count4 = '0';
                        if ($realisasi[0] != '0') {
                          echo '
                        <span class="badge bg-secondary">' . $count4;
                          '</span>';
                        } else {
                          echo '
                          <span class="badge bg-secondary">' . $count4;
                          '</span>';
                        }
                      }
                      ?>
                    </td>
                    <td style="text-align:center">
                      <?php
                      if (isset($target[0])) {
                        $count5 = round((($count3 + $count4) / 2), 2);
                        if ($realisasi[0] != '0') {
                          echo '
                        <span class="badge bg-success">' . $count5;
                          '</span>';
                        } else {
                          echo '
                          <span class="badge bg-secondary">' . $count5;
                          '</span>';
                        }
                      } else {
                        $count4 = '0';
                        if ($realisasi[0] != '0') {
                          echo '
                        <span class="badge bg-secondary">' . $count5;
                          '</span>';
                        } else {
                          echo '
                          <span class="badge bg-secondary">' . $count5;
                          '</span>';
                        }
                      }
                      ?>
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
      <form class="form-horizontal" method="post" action="index.php?page=rekap-nilai&&filter">
        <div class="card-body">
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