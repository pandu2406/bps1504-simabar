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
                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#tambahan">
                            Kegiatan Tambahan
                        </button>
                        <br></br>
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jenis</th>
                                    <th>Nama</th>
                                    <th>Kegiatan</th>
                                    <th>Tim</th>
                                    <th>Progress Realisasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $id_pegawai = $_SESSION['id_user'];
                                $no = 0;
                                $query = mysqli_query($koneksi, "SELECT * FROM tb_alok where id_pegawai='$id_pegawai'");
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
                                        <!-- <td><?php target($kgt['id_keg'], $koneksi) ?> -->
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
                                            <!-- <?php echo $persen; ?> -->
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#realisasi<?php echo $kgt['id_a']; ?>">
                                                Realisasi
                                            </button>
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
                                                                <label class="col-sm-3 col-form-label">Pegawai</label>
                                                                <div class="col-sm-9">
                                                                    <input type="text" class="form-control" name="nama_pegawai" value="<?php nm_pegawai($view2['id_pegawai'], $koneksi) ?>" disabled>
                                                                    <!-- Klo mau diaktifin, pake ini -->
                                                                    <!-- <select class="form-control select2" style="width: 100%" name="id_peg" required>
                                    <?php
                                    $id_pegawai = $view2['id_pegawai'];
                                    $sql1 = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai' and status='aktif'");
                                    $data1 = mysqli_fetch_array($sql1);
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user!='$id_pegawai' and status='aktif");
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
                                                                    <input type="date" class="form-control" placeholder="Tanggal Realisasi" name="tgl_realisasi" id="tgl_realisasi" required>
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
                    <div class="form-group row" id="message" style="color:red;font-weight: bold;font-size: smaller;"></div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Pegawai</label>
                        <div class="col-sm-10">
                            <select class="form-control select2" style="width: 100%" name="id_peg" required>
                                <?php
                                $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE level!='superadmin' and status='aktif");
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
        <!-- </form> -->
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
        } else if (Number(value) < Number(max)) {
            alert('Berhasil');
        } else {
            alert('Berhasil');
        };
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