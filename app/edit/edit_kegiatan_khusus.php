<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_kegiatan WHERE id='$id'");
$view = mysqli_fetch_array($query);
?>
<section class="content">
    <div class="container-fluid">

        <div class="card card-warning">
            <!-- <div class="card-header">
                <h3 class="card-title">Edit Data Kegiatan</h3>
            </div> -->
            <!-- /.card-header -->
            <div class="card-body">
                <form class="form-horizontal" method="get" action="update/update_kegiatan_khusus.php">
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nama Kegiatan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Nama Kegiatan" name="kegiatan" value="<?php echo $view['kegiatan']; ?>" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Periode</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Contoh : Semester 1 2024, Triwulan III 2024, Desember 2024" name="periode" value="<?php echo $view['periode']; ?>" required>
                                <input type="text" class="form-control" name='id' value="<?php echo $view['id']; ?>" hidden>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tim</label>
                            <div class="col-sm-10">
                                <!-- <input type="text" class="form-control" placeholder="Pilih Tim Kerja Penanggungjawab Kegiatan" name="tim" value="<?php echo $view['tim']; ?>"> -->
                                <select class="form-control select2" style="width: 100%" name="tim" required>
                                    <option value="<?php echo $view['tim']; ?>" selected><?php ubah_tim($view['tim'], $koneksi); ?></option>
                                    <?php
                                    $id_tim = $view['tim'];
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_tim WHERE id_tim!='$id_tim'");
                                    while ($data = mysqli_fetch_array($sql)) {
                                    ?>
                                        <option value="<?= $data['id_tim'] ?>"><?= $data['tim'] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tanggal Mulai</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" placeholder="Tanggal Mulai" name="tgl_mulai" id="tgl_mulai" value="<?php echo $view['tgl_mulai']; ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tanggal Selesai</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" placeholder="Tanggal Selesai" name="tgl_selesai" id="tgl_selesai" value="<?php echo $view['tgl_selesai']; ?>">
                            </div>
                        </div>
                        <div class="form-group row" id="message" style="color:red;font-weight: bold"></div> -->
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Bulan</label>
                            <div class="col-sm-10">
                                <!-- <input type="number" class="form-control" placeholder="Bulan Kegiatan" name="bulan" id="bulan" required> -->
                                <select class="form-control select2" style="width: 100%" name="bulan" required>
                                    <?php
                                    for ($i = 1; $i <= 12; $i++) {
                                        echo "
                                <option value='$i'";
                                        if ($view['bulan'] == $i) {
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
                                <select class="form-control select2" name="tahun" id="tahun" required>
                                    <?php
                                    //Heri Priady//
                                    //28 - 01- 2018//
                                    $tg_awal = date('Y') - 10;
                                    $tgl_akhir = date('Y') + 3;
                                    for ($i = $tgl_akhir; $i >= $tg_awal; $i--) {
                                        echo "
                                <option value='$i'";
                                        if ($view['tahun'] == $i) {
                                            echo "selected";
                                        }
                                        echo ">$i</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Satuan</label>
                            <div class="col-sm-10">
                                <!-- <input type="text" class="form-control" placeholder="Pilih Satuan" name="satuan" value="<?php echo $view['satuan']; ?>"> -->
                                <select class="form-control select2" style="width: 100%" name="satuan" required>
                                    <option value="<?php echo $view['satuan']; ?>" selected><?php ubah_satuan($view['satuan'], $koneksi); ?></option>
                                    <?php
                                    $id_satuan = $view['satuan'];
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_satuan WHERE id_satuan!='$id_satuan'");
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
                                <input type="text" class="form-control" placeholder="Masukkan Jumlah Target" name="target" value="<?php echo $view['target']; ?>" required>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <a onclick="history.back();" class="btn btn-sm btn-danger">Batal</a>
                        <button type="submit" class="btn btn-sm btn-info">Simpan</button>
                    </div>
                    <!-- /.card-footer -->
                </form>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
</section>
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
</script>