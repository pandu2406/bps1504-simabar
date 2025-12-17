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
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#tambah-satuan">
              Tambah Satuan
            </button>
            <br></br>
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr style="text-align:center">
                  <!-- <th>No</th> -->
                  <th>ID</th>
                  <th>Satuan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM tb_satuan");
                while ($kgt = mysqli_fetch_array($query)) {
                  $no++
                ?>
                  <tr>
                    <td width='2%'><?php echo $no; ?></td>
                    <td><?php echo $kgt['satuan']; ?></td>
                    <td width='11.5%' style="text-align:center">
                      <a onclick="hapus_satuan(<?php echo $kgt['id_satuan']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                      <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#edit<?php echo $kgt['id_satuan']; ?>">
                        Edit
                      </button>
                    </td>
                    <!-- FORM EDIT SATUAN : id_satuan, satuan-->
                    <div class=" modal fade" id="edit<?php echo $kgt['id_satuan']; ?>">
                      <div class=" modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title">Edit Satuan Target</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <?php
                          $id_satuan = $kgt['id_satuan'];
                          $query2 = mysqli_query($koneksi, "SELECT * FROM tb_satuan WHERE id_satuan='$id_satuan'");
                          $view2 = mysqli_fetch_array($query2);
                          // echo $id_satuan;
                          // echo $view2['satuan'];
                          ?>
                          <form class="form-horizontal" method="get" action="update/update_data_satuan.php">
                            <div class="card-body">
                              <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Satuan</label>
                                <div class="col-sm-10">
                                  <input type="text" class="form-control" name="satuan" value="<?php echo $view2['satuan']; ?>" required>
                                  <input type="text" class="form-control" name='id_satuan' value="<?php echo $id_satuan; ?>" hidden>
                                </div>
                              </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                              <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                              <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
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
<!-- TAMBAH  SATUAN : satuan-->
<div class="modal fade" id="tambah-satuan">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data Satuan</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" method="get" action="add/tambah_satuan.php">
        <div class="card-body">
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Satuan</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Tulis nama satuan target" name="satuan" required>
            </div>
          </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
          <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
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
  function hapus_satuan(data_id) {
    // alert('ok');
    //window.location = ("delete/hapus_data.php?id=" + data_id);
    Swal.fire({
      title: "Apakah data satuan akan dihapus?",
      //showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Hapus",
      confirmButtonColor: '#CD5C5C',
      //denyButtonText: `Don't save`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("delete/hapus_data_satuan.php?id=" + data_id);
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