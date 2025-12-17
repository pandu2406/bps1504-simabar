<?php
$id_pegawai = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE id_user='$id_pegawai'");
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
                <form class="form-horizontal" method="get">
                    <div class="card-body">
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#ubah-profil">
                            Ubah Data
                        </button>
                        <br></br>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nama Lengkap</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Nama Lengkap" name="nama" value="<?php echo $view['nama']; ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Gelar</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Gelar" name="gelar" value="<?php echo $view['gelar']; ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nama Panggilan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Nama Panggilan" name="nama_singkat" value="<?php echo $view['nama_singkat']; ?>" disabled>
                                <input type="text" class="form-control" name='id_user' value="<?php echo $view['id_user']; ?>" hidden>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NIP</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="NIP" name="nip" value="<?php echo $view['nip']; ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Jabatan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Jabatan" name="jabatan" value="<?php echo $view['jabatan']; ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" placeholder="Username" name="username" value="<?php echo $view['username']; ?>" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-10">
                                <input type="password" class="form-control" placeholder="Password" name="password" value="<?php echo $view['password']; ?>" id="inputPassword" disabled>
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
                    <!-- <div class="card-footer">
                        <a href="./index.php?page=kegiatan" class="btn btn-sm btn-danger">Batal</a>
                        <button type="submit" class="btn btn-sm btn-info">Simpan</button>
                    </div> -->
                    <!-- /.card-footer -->
                </form>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
</section>
<!-- Ubah Data Profil -->
<div class="modal fade" id="ubah-profil">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Kegiatan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="form-horizontal" method="get" action="update/update_profile.php">
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Lengkap</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Nama Lengkap" name="nama" value="<?php echo $view['nama']; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Gelar</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Gelar" name="gelar" value="<?php echo $view['gelar']; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Panggilan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Nama Panggilan" name="nama_singkat" value="<?php echo $view['nama_singkat']; ?>">
                            <input type="text" class="form-control" name='id_user' value="<?php echo $view['id_user']; ?>" hidden>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">NIP</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="NIP" name="nip" value="<?php echo $view['nip']; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Jabatan</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Jabatan" name="jabatan" value="<?php echo $view['jabatan']; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" placeholder="Username" name="username" value="<?php echo $view['username']; ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                            <input type="password" class="form-control" placeholder="Password" name="password" value="<?php echo $view['password']; ?>" id="pw">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"></label>
                        <div class="col-sm-10">
                            <input type="checkbox" onclick="myFunction1()">&nbsp;Tampilkan Password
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
        </div>
        </form>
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
<script>
    function myFunction() {
        var x = document.getElementById("inputPassword");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>
<script>
    function myFunction1() {
        var x = document.getElementById("pw");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>