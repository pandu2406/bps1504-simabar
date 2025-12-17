<form method="get" action='update/update_kegiatan.php'>
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <label>Nama Kegiatan</label>
                <input type="text" class="form-control" placeholder="Nama Kegiatan" name='kegiatan' value="<?php echo $view['kegiatan']; ?>">
            </div>
        </div>
        <div class="col-sm-6">
            <!-- text input -->
            <div class="form-group">
                <label>Periode</label>
                <input type="text" class="form-control" placeholder="Periode" name='periode' value="<?php echo $view['periode']; ?>">
                <input type="text" class="form-control" name='id' value="<?php echo $view['id']; ?>" hidden>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label>Tim</label>
                <input type="text" class="form-control" placeholder="Tim" name='tim' value="<?php echo $view['tim']; ?>">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="text" class="form-control" placeholder="Tanggal Mulai" name='tgl_mulai' value="<?php echo $view['tgl_mulai']; ?>">
            </div>
        </div>
        <div class="col-sm-6">
            <!-- text input -->
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="text" class="form-control" placeholder="Tanggal Selesai" name='tgl_selesai' value="<?php echo $view['tgl_selesai']; ?>">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label>Satuan</label>
                <input type="text" class="form-control" placeholder="Satuan" name='satuan' value="<?php echo $view['satuan']; ?>">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label>Jumlah Target</label>
                <input type="text" class="form-control" placeholder="Jumlah Target" name='target' value="<?php echo $view['target']; ?>">
            </div>
        </div>
    </div>
    <div>
        <button href="./index.php?page=kegiatan" class="btn btn-sm btn-danger">Batal</button>
        <button type='submit' class="btn btn-sm btn-info">Simpan</button>
    </div>
    <!-- <div class=" row">
                        <div class="col-sm-6"> -->
    <!-- textarea -->
    <!-- <div class="form-group">
                        <label>Jumlah Target</label>
                        <input type="text" class="form-control" placeholder="Jumlah Target" name='target' value="<?php echo $view['target']; ?>"> -->
    <!-- <select class="custom-select" id="inputGroupSelect01" name="realisasi">
                                    <option value="<?php echo $view['realisasi']; ?>" selected><?php echo $view['realisasi']; ?></option>
                                    <option value="Sudah Terealisasi">Sudah Terealisasi</option>
                                    <option value="Belum Terealisasi">Belum Terealisasi</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="999">lainnya</option>
                                </select> 
                            </div>
                        </div>
                    </div>-->
</form>