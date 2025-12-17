<section class="content">
    <div class="container-fluid">

        <!-- /.card-header -->
        <div class="row">

            <div class="col-12">
                <!-- Main content -->
                <div class="invoice p-3 mb-3">
                    <div class="row">
                        <div class="col-12">
                            <div class="card-body">
                                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#pilih-waktu">
                                    Pilih Periode
                                </button>
                                <a class="btn btn-danger" href="index.php?page=ckp-r">
                                    Hapus Filter Periode
                                </a>
                            </div>
                            <div class="col-12">
                                <?php
                                if (isset($_REQUEST['filter'])) {
                                    $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
                                    $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
                                    // $tgl_periode = mysqli_real_escape_string($koneksi, $_REQUEST['tgl_periode']);
                                    $d = mktime(0, 0, 0, $bulan + 1, 1, $tahun);
                                    $tgl_periode = date("Y-m-01", $d);
                                    $id_peg = $_SESSION['id_user'];
                                    $sudah = mysqli_num_rows(mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id where tb_alok.id_pegawai='$id_peg' and tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan' and tb_alok.app_real='SETUJU' and tb_alok.nilai>0"));
                                    $belum = mysqli_num_rows(mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id where tb_alok.id_pegawai='$id_peg' and tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan'"));
                                    // echo $tahun . " - " . $bulan . " - " . tgl_indo2($tgl_periode);
                                    // echo $sudah;
                                    // echo $belum;
                                    if ($sudah == $belum) {
                                ?>
                                        <h5 style="text-align:left">
                                            Menampilkan CKP-R Bulan <b><?php bulan($bulan);
                                                                        echo " " . $tahun; ?></b>
                                        </h5>

                                    <?php
                                    } else {
                                    ?>
                                        <h5 style="text-align:left">
                                            Hanya Menampilkan CKP-R Bulan <b><?php bulan($bulan);
                                                                                echo " " . $tahun . " yang Sudah Dinilai "; ?></b>
                                            <strong style="color:red"> <?php echo "(Terdapat kegiatan dalam proses penilaian)"; ?></strong>
                                        </h5>

                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main content -->
        <div class="invoice p-3 mb-3" id='area'>
            <?php
            if (isset($_REQUEST['filter'])) {
                $tahun = mysqli_real_escape_string($koneksi, $_REQUEST['tahun']);
                $bulan = mysqli_real_escape_string($koneksi, $_REQUEST['bulan']);
                $d = mktime(0, 0, 0, $bulan + 1, 1, $tahun);
                $ini = mktime(0, 0, 0, $bulan, 1, $tahun);
                $tgl_periode = date("Y-m-01", $d);
                $tgl_awal = date("Y-m-01", $ini);
                $tgl_akhir = date("Y-m-t", $ini);
                // echo $tgl_awal . " " . $tgl_akhir;
                // $tgl_periode = mysqli_real_escape_string($koneksi, $_REQUEST['tgl_periode']);
                // echo $tahun . " - " . $bulan . " - " . tgl_indo2($tgl_periode);
            ?>
                <!-- title row -->
                <div class="row">
                    <div class="col-12">
                        <h4 style="text-align:right"><b>CKP-R</b></h4>
                        <h4 style="text-align:center">
                            <b>CAPAIAN KINERJA PEGAWAI TAHUN <?php echo $tahun; ?></b>
                            <br></br>
                        </h4>
                    </div>
                </div>
                <table>
                    <tbody>
                        <tr>
                            <td colspan="2" width='30%'><b>Satuan Organisasi</b></td>
                            <td>: BPS Kabupaten Batang Hari</td>
                        </tr>
                        <tr>
                            <td colspan="2" width='30%'><b>Nama</b></td>
                            <td>: <?php nm_gelar($_SESSION['id_user'], $koneksi) ?></td>
                        </tr>
                        <tr>
                            <td colspan="2" width='30%'><b>Jabatan</b></td>
                            <td>: <?php jabatan($_SESSION['id_user'], $koneksi) ?></td>
                        </tr>
                        <tr>
                            <td colspan="2" width='30%'><b>Periode</b></td>
                            <td>: <?php echo hari($tgl_awal) . " - " . tgl_indo2($tgl_akhir); ?></td>
                        </tr>
                    </tbody>
                </table>
                <!-- <div class="row">
                        <div class="col-2">
                            <div><b>Satuan Organisasi</b></div>
                            <div><b>Nama</b></div>
                            <div><b>Jabatan</b></div>
                            <div><b>Periode</b></div>
                        </div>
                        <div class="col-10">
                            <div>: BPS Kabupaten Batang Hari</div>
                            <div>: <?php nm_pegawai($_SESSION['id_user'], $koneksi) ?></div>
                            <div>: Pranata Komputer Ahli Pertama</div>
                            <div>: 2 Februari 2024</div>
                        </div>
                    </div> -->
                <br></br>

                <!-- /.col -->
                <!-- info row -->
                <!-- /.row -->

                <!-- Table row -->

                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-bordered table-striped" id="divData" border="1">

                            <thead style="text-align:center">
                                <tr>
                                    <th rowspan="2">No</th>
                                    <th rowspan="2" colspan="2">Uraian Kegiatan</th>
                                    <th rowspan="2">Satuan</th>
                                    <th colspan="3">Kuantitas</th>
                                    <th rowspan="2">Tingkat <br>Kualitas (%)</th>
                                    <th rowspan="2">Kode <br>Butir <br> Kegiatan</th>
                                    <th rowspan="2">Angka <br>Kredit</th>
                                    <th rowspan="2">Keterangan</th>
                                </tr>
                                <tr>
                                    <th>Target</th>
                                    <th>Realisasi</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr height="20px" style="text-align:center">
                                    <td><sup>(1)</sup></td>
                                    <td colspan="2"><sup>(2)</sup></td>
                                    <td><sup>(3)</sup></td>
                                    <td><sup>(4)</sup></td>
                                    <td><sup>(5)</sup></td>
                                    <td><sup>(6)</sup></td>
                                    <td><sup>(7)</sup></td>
                                    <td><sup>(8)</sup></td>
                                    <td><sup>(9)</sup></td>
                                    <td><sup>(10)</sup></td>
                                </tr>
                                <tr>
                                    <td colspan="11"> <b>UTAMA</b>
                                    </td>
                                </tr>
                                <?php
                                $no = 0;
                                $id_peg = $_SESSION['id_user'];
                                $query = mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id where tb_alok.id_pegawai='$id_peg' and tb_kegiatan.jenis='UTAMA' and tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan' and tb_alok.app_real='SETUJU' and tb_alok.nilai>0");
                                while ($kgt = mysqli_fetch_array($query)) {
                                    $no++
                                ?>
                                    <tr>

                                        <td style="text-align:center"><?php echo $no; ?></td>
                                        <td colspan="2"><?php nm_kegiatan($kgt['id_keg'], $koneksi); ?></td>
                                        <td style="text-align:center"><?php satuan($kgt['id_keg'], $koneksi); ?></td>
                                        <td style="text-align:center"><?php echo $kgt['jmlh_alok']; ?></td>
                                        <td style="text-align:center"><?php echo $kgt['realisasi']; ?></td>
                                        <td style="text-align:center"><?php echo round($kgt['realisasi'] / $kgt['jmlh_alok'] * 100, 2) ?></td>
                                        <td style="text-align:center"><?php echo round($kgt['nilai'], 2) ?></td>
                                        <td style="text-align:center"></td>
                                        <td style="text-align:center"></td>
                                        <td style="text-align:center"></td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <tr>
                                    <td colspan="11"> <b>TAMBAHAN</b>
                                    </td>
                                </tr>
                                <?php
                                $no = 0;
                                $id_peg = $_SESSION['id_user'];
                                $persen = mysqli_fetch_row(mysqli_query($koneksi, "SELECT AVG(realisasi/jmlh_alok*100) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE id_pegawai='$id_peg' and tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan' and tb_alok.app_real='SETUJU' and tb_alok.nilai>0;"));
                                $count1 = round($persen[0], 2);
                                $nilai = mysqli_fetch_row(mysqli_query($koneksi, "SELECT AVG(nilai) FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id WHERE id_pegawai='$id_peg' and tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan' and tb_alok.app_real='SETUJU' and tb_alok.nilai>0;"));
                                $count2 = round($nilai[0], 2);
                                $rata2 = round(($count1 + $count2) / 2, 2);
                                $query = mysqli_query($koneksi, "SELECT tb_alok.* FROM tb_alok INNER JOIN tb_kegiatan ON tb_alok.id_keg=tb_kegiatan.id where tb_alok.id_pegawai='$id_peg' and tb_kegiatan.jenis='TAMBAHAN' and tb_kegiatan.tahun = '$tahun' and tb_kegiatan.bulan = '$bulan' and tb_alok.app_real='SETUJU' and tb_alok.nilai>0");
                                while ($kgt = mysqli_fetch_array($query)) {
                                    $no++
                                ?>
                                    <tr>

                                        <td style="text-align:center"><?php echo $no; ?></td>
                                        <td colspan="2"><?php nm_kegiatan($kgt['id_keg'], $koneksi); ?></td>
                                        <td style="text-align:center"><?php satuan($kgt['id_keg'], $koneksi); ?></td>
                                        <td style="text-align:center"><?php echo $kgt['jmlh_alok']; ?></td>
                                        <td style="text-align:center"><?php echo $kgt['realisasi']; ?></td>
                                        <td style="text-align:center"><?php echo round($kgt['realisasi'] / $kgt['jmlh_alok'] * 100, 2) ?></td>
                                        <td style="text-align:center"><?php echo round($kgt['nilai'], 2) ?></td>
                                        <td style="text-align:center"></td>
                                        <td style="text-align:center"></td>
                                        <td style="text-align:center"></td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <tr style="text-align:center">
                                    <td colspan="8"> <b>Jumlah</b>
                                    </td>
                                    <td colspan="3" rowspan="3" style="background-color: lightgrey;"></td>
                                </tr>
                                <tr style="text-align:center">
                                    <td colspan="6"> <b>Rata-rata</b>
                                    </td>
                                    <!-- Rata-rata realisasi -->
                                    <td>
                                        <?php
                                        echo $count1;
                                        ?>
                                    </td>
                                    <!-- Rata-rata Kualitas -->
                                    <td>
                                        <?php
                                        echo $count2;
                                        ?>
                                    </td>
                                </tr>
                                <tr style="text-align:center">
                                    <td colspan="6"> <b>CAPAIAN KINERJA PEGAWAI (CKP)</b>
                                    </td>
                                    <!-- Rata-rata realisasi dan Kualitas-->
                                    <td colspan="2">
                                        <?php
                                        echo $rata2;
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row --><br>
                <!-- <div class="row"> -->
                <!-- accepted payments column -->
                <table class="col-12">
                    <thead>
                        <tr style="text-align:left">
                            <td colspan="3"><b>Penilaian Kinerja</b></td>
                        </tr>
                        <tr style="text-align:left">
                            <td colspan="3">Tanggal : <?php echo tgl_indo2($tgl_periode); ?></td>
                        </tr>
                        <tr>
                            <td><br></td>
                        </tr>
                        <tr style="text-align:center">
                            <td colspan="3"><b>Pegawai yang dinilai,</b></td>
                            <td colspan="4"></td>
                            <td colspan="3"><b>Pejabat Penilai,</b></td>
                        </tr>
                        <tr style="text-align:center">
                            <td colspan="3"><br></br></td>
                            <td colspan="4"><br></br></td>
                            <td colspan="3"><br></br></td>
                        </tr>
                        <tr style="text-align:center">
                            <td colspan="3"><u><b><?php nm_gelar($_SESSION['id_user'], $koneksi) ?></b></u></td>
                            <td colspan="4"></td>
                            <td colspan="3"><u><b>Hartono, S.Si.,M.E.</b></u></td>
                        </tr>
                        <tr style="text-align:center">
                            <td colspan="3"><b><?php echo "NIP. ";
                                                nip($_SESSION['id_user'], $koneksi) ?></b></td>
                            <td colspan="4"></td>
                            <td colspan="3"><b>NIP. 19741028 199712 1 001</b></td>
                        </tr>
                    </thead>
                </table>
                <!-- <div class="col-6">
                            <p class="label"><b>Penilaian Kinerja</b><br>Tanggal : 2 Februari 2024</p>
                            <p style="text-align:center">
                                Pegawai yang dinilai, <br></br><br></br>
                                <?php nm_pegawai($_SESSION['id_user'], $koneksi) ?><br>
                                NIP. 19990219 202201 2 001

                            </p>
                        </div> -->
                <!-- /.col -->
                <!-- <div class="col-6"> -->
                <!-- <p class="label"><b>Penilaian Kinerja</b><br>Tanggal : 2 Februari 2024</p> -->
                <!-- <p style="text-align:center"><br></br><br>
                                Pejabat Penilai, <br></br><br></br>
                                Hartono, S.Si.,M.E.<br>
                                NIP. 19741028 199712 1 001

                            </p>
                        </div> -->
                <!-- /.col -->
                <!-- </div> -->
                <!-- /.row -->

                <!-- this row will not appear when printing -->

            <?php
            }
            ?>
        </div>
        <div class="row">
            <div class="col-12">
                <!-- Main content -->
                <div class="invoice p-3 mb-3">
                    <div class="row">
                        <div class="col-12">
                            <!-- <a onclick="return printArea('area')" class="btn btn-primary"><i class="fas fa-print"></i> Print</a> -->
                            <a onclick="exportToExcel()" class="btn btn-success"><i class=" fas fa-table"></i> Download to Excel</a>
                            <a onclick="return printArea('area')" class="btn btn-primary"><i class="fas fa-print"></i> Print</a>
                            <!-- <button type="button" class="btn btn-success float-right"><i class="far fa-credit-card"></i> Submit
                                Payment
                            </button> -->
                            <!-- <button type="button" class="btn btn-primary float-right" style="margin-right: 5px;">
                                <i class="fas fa-download"></i> Generate PDF
                            </button> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.invoice -->
    </div><!-- /.col -->
</section>
<!-- <form method="post" action="ckpr.php">
            <ul>
                <li>
                    <select name="tahun">
                        <?php
                        $mulai = date('Y') - 10;
                        for ($i = $mulai; $i < $mulai + 20; $i++) {
                            $sel = $i == date('Y') ? ' selected="selected"' : '';
                            echo '<option value="' . $i . '"' . $sel . '>' . $i . '</option>';
                        }
                        ?>
                    </select>
                </li>
                <li>
                    <input type="submit" name="filter" class="button" value="Filter" style="border-radius:0.5rem;background-color:#f5f5f5; height:50px;color:#263238;font-family: 'Roboto', sans-serif;">
                </li>
            </ul>
        </form> -->
<!-- FILTER WAKTU -->
<div class="modal fade" id="pilih-waktu">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pilih Waktu CKP-R</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="form-horizontal" method="post" action="index.php?page=ckp-r&&filter">
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Bulan</label>
                        <div class="col-sm-10">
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
                    <!-- <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tanggal Periode</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_periode" required>

                        </div>
                    </div> -->
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
                    <button type="submit" name="submit" id="submit" class="btn btn-primary">Simpan</button> -->
                    <input type="submit" name="filter" class="btn btn-success" value="Filter">
                </div>
                <!-- /.card-footer -->
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.content -->
<script type="text/javascript">
    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2()

        //Initialize Select2 Elements
        $('select').select2({
            theme: 'bootstrap4',
        });
    })

    function printArea(area) {
        var printPage = document.getElementById(area).innerHTML;
        var oriPage = document.body.innerHTML;
        document.body.innerHTML = printPage;
        window.print();
        document.body.innerHTML = oriPage;
    }
</script>
<script type="text/javascript">
    function exportToExcel() {
        var downloadurl;
        var dataFileType = 'application/vnd.ms-excel';
        var tableSelect = document.getElementById('area');
        var tableHTMLData = tableSelect.outerHTML.replace(/ /g, '%20');
        // Specify file name  
        filename = 'ckp-r.xls';
        // Create download link element  
        downloadurl = document.createElement("a");
        document.body.appendChild(downloadurl);
        if (navigator.msSaveOrOpenBlob) {
            var blob = new Blob(['\ufeff', tableHTMLData], {
                type: dataFileType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            // Create a link to the file  
            downloadurl.href = 'data:' + dataFileType + ', ' + tableHTMLData;
            // Setting the file name  
            downloadurl.download = filename;
            //triggering the function  
            downloadurl.click();
        }
    }
</script>
<!-- <script type="text/javascript">
    function exportTableToExcel(tableID, filename = '') {
        var downloadLink;
        var dataType = 'application/vnd.ms-excel';
        var tableSelect = document.getElementById(tableID);
        var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

        // Specify file name
        filename = filename ? filename + '.xlsx' : 'excel_data.xlsx';

        // Create download link element
        downloadLink = document.createElement("a");

        document.body.appendChild(downloadLink);

        if (navigator.msSaveOrOpenBlob) {
            var blob = new Blob(['\ufeff', tableHTML], {
                type: dataType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            // Create a link to the file
            downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

            // Setting the file name
            downloadLink.download = filename;

            //triggering the function
            downloadLink.click();
        }
    }
</script> -->