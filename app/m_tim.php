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
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#tambah-tim">
              Tambah Tim
            </button>
            <br></br>
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr style="text-align:center">
                  <!-- <th>No</th> -->
                  <th>ID</th>
                  <th>Tim</th>
                  <th>Penanggungjawab Tim</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM tb_tim");
                while ($kgt = mysqli_fetch_array($query)) {
                  $no++
                ?>
                  <tr>
                    <td width='2%'><?php echo $no; ?></td>
                    <td><?php echo $kgt['tim']; ?></td>
                    <td><?php nm_pegawai($kgt['pj_tim'], $koneksi); ?></td>
                    <td width='11.5%' style="text-align:center">
                      <a onclick="hapus_tim(<?php echo $kgt['id_tim']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                      <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#edit<?php echo $kgt['id_tim']; ?>">
                        Edit
                      </button>
                    </td>
                    <!-- FORM EDIT SATUAN : id_satuan, satuan-->
                    <div class=" modal fade" id="edit<?php echo $kgt['id_tim']; ?>">
                      <div class=" modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title">Edit Tim</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <?php
                          $id_tim = $kgt['id_tim'];
                          $query2 = mysqli_query($koneksi, "SELECT * FROM tb_tim WHERE id_tim='$id_tim'");
                          $view2 = mysqli_fetch_array($query2);
                          // echo $id_satuan;
                          // echo $view2['satuan'];
                          ?>
                          <form class="form-horizontal" method="get" action="update/update_data_tim.php">
                            <div class="card-body">
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"> Nama Tim</label>
                                <div class="col-sm-9">
                                  <input type="text" class="form-control" name="tim" value="<?php echo $view2['tim']; ?>" required>
                                  <input type="text" class="form-control" name='id_tim' value="<?php echo $id_tim; ?>" hidden>
                                </div>
                              </div>
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Penanggungjawab Tim</label>
                                <div class="col-sm-9">
                                  <select class="form-control select2" style="width: 100%" name="pj_tim" required>
                                    <?php
                                    $pj_tim = $view2['pj_tim'];
                                    $sql1 = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$pj_tim' and status='aktif' and username!='admin'");
                                    $data1 = mysqli_fetch_array($sql1);
                                    $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user!='$pj_tim' and status='aktif' and username!='admin'");
                                    ?>
                                    <option value="<?= $data1['id_user'] ?>" selected><?= $data1['nama'] ?></option>
                                    <?php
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
<div class="modal fade" id="tambah-tim">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data Tim</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" method="get" action="add/tambah_tim.php">
        <div class="card-body">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Tim</label>
            <div class="col-sm-9">
              <input type="text" class="form-control" placeholder="Tulis nama Tim" name="tim" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Penanggungjawab Tim</label>
            <div class="col-sm-9">
              <select class="form-control select2" style="width: 100%" name="pj_tim" required>
                <?php
                $sql = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE status='aktif' AND username!='admin'");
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
  function hapus_tim(data_id) {
    // alert('ok');
    //window.location = ("delete/hapus_data.php?id=" + data_id);
    Swal.fire({
      title: "Apakah data Tim akan dihapus?",
      //showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Hapus",
      confirmButtonColor: '#CD5C5C',
      //denyButtonText: `Don't save`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("delete/hapus_data_tim.php?id=" + data_id);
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