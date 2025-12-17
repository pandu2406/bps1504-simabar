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
            <?php
            $id_pegawai = $_SESSION['id_user'];
            $levl = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai'");
            $level = mysqli_fetch_array($levl);
            $levell = $level['level'];
            // echo $levell;
            if ($levell == "superadmin") {
            ?>
              <button type="button" class="btn btn-info" data-toggle="modal" data-target="#tambah-pegawai">
                Tambah Pegawai
              </button>
              <br></br>
            <?php
            } else { ?>
              <br></br>
            <?php
            }
            ?>
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr style="text-align:center">
                  <!-- <th>No</th> -->
                  <th>ID</th>
                  <th>Nama</th>
                  <th>NIP</th>
                  <th>Jabatan</th>
                  <th>Username</th>
                  <th>Level</th>
                  <?php
                  if ($levell == "superadmin") {
                  ?>
                    <th>Aksi</th>
                  <?php
                  } else {
                  }
                  ?>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE status='aktif'");
                while ($kgt = mysqli_fetch_array($query)) {
                  $no++
                ?>
                  <tr>
                     <td width='2%'><?php echo $no; ?></td> 
                    <!--<td><?php echo $kgt['id_user']; ?></td>-->
                    <td><?php echo $kgt['nama_gelar']; ?></td>
                    <td><?php echo $kgt['nip']; ?></td>
                    <td><?php echo $kgt['jabatan']; ?></td>
                    <td style="text-align:center"><?php echo $kgt['username']; ?></td>
                    <td style="text-align:center"><?php echo $kgt['level']; ?></td>
                    <?php
                    if ($levell == "superadmin") {
                    ?>
                      <td width='11.5%' style="text-align:center">
                        <a onclick="hapus_pegawai(<?php echo $kgt['id_user']; ?>)" class="btn btn-xs btn-danger">Hapus</a>
                        <button type="button" class="btn btn-xs btn-success" data-toggle="modal" data-target="#edit<?php echo $kgt['id_user']; ?>">
                          Edit
                        </button>
                      <?php
                    } else {
                    }
                      ?>
                      </td>
                      <!-- FORM EDIT DATA PEGAWAI nama, nama_singkat, nama_gelar, gelar, nip, jabatan, username, password, level-->
                      <div class=" modal fade" id="edit<?php echo $kgt['id_user']; ?>">
                        <div class=" modal-dialog modal-lg">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit Pegawai</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <?php
                            $id_user = $kgt['id_user'];
                            $query2 = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_user'");
                            $view2 = mysqli_fetch_array($query2);
                            // echo $view2['nama_singkat'];
                            ?>
                            <form class="form-horizontal" method="get" action="update/update_data_pegawai.php">
                              <div class="card-body">
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Nama Lengkap</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" names="nama" value="<?php echo $view2['nama']; ?>" disabled>
                                    <input type="text" class="form-control" name="id_user" value="<?php echo $view2['id_user']; ?>" hidden>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Gelar</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" name="gelar" placeholder="Tuliskan gelar" value="<?php echo $view2['gelar']; ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Nama Panggilan</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" name="nama_singkat" value="<?php echo $view2['nama_singkat']; ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">NIP</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" name="nip" placeholder="Tuliskan NIP" value="<?php echo $view2['nip']; ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Jabatan</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" name="jabatan" placeholder="Tuliskan Jabatan" value="<?php echo $view2['jabatan']; ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Level</label>
                                  <div class="col-sm-10">
                                    <select name="level">
                                      <option value="superadmin" <?php if ($view2['level'] == "superadmin") {
                                                                    echo "SELECTED";
                                                                  } ?>>Superadmin</option>
                                      <option value="admin" <?php if ($view2['level'] == "admin") {
                                                              echo "SELECTED";
                                                            } ?>>Admin</option>
                                      <option value="operator" <?php if ($view2['level'] == "operator") {
                                                                  echo "SELECTED";
                                                                } ?>>Operator</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Username</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" name="username" value="<?php echo $view2['username']; ?>" disabled>
                                  </div>
                                </div>
                                <div class="form-group row">
                                  <label class="col-sm-2 col-form-label">Password</label>
                                  <div class="col-sm-10">
                                    <input type="text" class="form-control" name="password" value="<?php echo $view2['password']; ?>" id="pw1" disabled>
                                  </div>
                                </div>
                                <!--<div class="form-group row">
                                <label class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                      <input type="checkbox" onclick="myFunction1()">&nbsp;Tampilkan Password
                                    </div>
                                </div>-->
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
<!-- TAMBAH  PEGAWAI nama, nama_singkat, nama_gelar, gelar, nip, jabatan, username, password, level-->
<div class="modal fade" id="tambah-pegawai">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data PEGAWAI</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="form-horizontal" method="get" action="add/tambah_pegawai.php">
        <div class="card-body">
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Nama</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Nama Lengkap" name="nama" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Nama Panggilan</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Nama Panggilan" name="nama_singkat" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Gelar</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Gelar" name="gelar">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">NIP</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="NIP dengan spasi" name="nip" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Jabatan</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Jabatan Fungsional" name="jabatan" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Level</label>
            <div class="col-sm-10">
              <!-- <input type="text" class="form-control" placeholder="Level Pengguna" name="level" required> -->
              <select name="level">
                <option value="superadmin">Superadmin</option>
                <option value="admin">Admin</option>
                <option value="operator">Operator</option>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Username</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" placeholder="Username" name="username" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
              <input type="password" class="form-control" placeholder="password" name="password" id="pw" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-2 col-form-label"></label>
            <div class="col-sm-10">
              <input type="checkbox" onclick="myFunction()">&nbsp;Tampilkan Password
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
  function hapus_pegawai(data_id) {
    // alert('ok');
    //window.location = ("delete/hapus_data.php?id=" + data_id);
    Swal.fire({
      title: "Apakah data pegawai akan dihapus?",
      //showDenyButton: false,
      showCancelButton: true,
      confirmButtonText: "Hapus",
      confirmButtonColor: '#CD5C5C',
      //denyButtonText: `Don't save`
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location = ("delete/hapus_data_pegawai.php?id=" + data_id);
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

<script>
  function myFunction() {
    var x = document.getElementById("pw");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  }
</script>
<script>
  function myFunction1() {
    var x = document.getElementById("pw1");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  }
</script>