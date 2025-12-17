<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_pekerjaan WHERE id='$id'");
$view = mysqli_fetch_array($query);
?>
<section class="content">
    <div class="container-fluid">

        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Data Pekerjaan</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form method="get" action='update/update_data.php'>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Tim</label>
                                <input type="text" class="form-control" placeholder="Tim" name='tim' value="<?php echo $view['tim']; ?>">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <!-- text input -->
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" class="form-control" placeholder="Pekerjaan" name='pekerjaan' value="<?php echo $view['pekerjaan']; ?>">
                                <input type="text" class="form-control" name='id' value="<?php echo $view['id']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Status</label>
                                <input type="text" class="form-control" placeholder="Status" name='status' value="<?php echo $view['status']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class=" row">
                        <div class="col-sm-6">
                            <!-- textarea -->
                            <div class="form-group">
                                <label>Realisasi</label>
                                <select class="custom-select" id="inputGroupSelect01" name="realisasi">
                                    <option value="<?php echo $view['realisasi']; ?>" selected><?php echo $view['realisasi']; ?></option>
                                    <option value="Sudah Terealisasi">Sudah Terealisasi</option>
                                    <option value="Belum Terealisasi">Belum Terealisasi</option>
                                    <!-- <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="999">lainnya</option> -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type='submit' class="btn btn-sm btn-info">Simpan</button>
                </form>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
</section>