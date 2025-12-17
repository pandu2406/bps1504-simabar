<?php

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan-excel.xls");

?>

<div class="invoice p-3 mb-3">
    <!-- title row -->
    <div class="row">
        <div class="col-12">
            <h4 class="float-right"><b>CKP-R</b></h4>
            <h4 style="text-align:center">
                <b>CAPAIAN KINERJA PEGAWAI TAHUN 2023</b>
                <br></br>
            </h4>
        </div>
        <!-- /.col -->
    </div>
    <!-- info row -->
    <div class="row invoice-info">
        <label class="col-sm-2">Satuan Organisasi</label>
        <div class="col-sm-10">: BPS Kabupaten Batang Hari Provinsi Jambi</div>
        <label class="col-sm-2">Nama</label>
        <div class="col-sm-10">: <?php nm_pegawai($_SESSION['id_user'], $koneksi) ?></div>
        <label class="col-sm-2">Jabatan</label>
        <div class="col-sm-10">: Pranata Komputer Ahli Pertama</div>
        <label class="col-sm-2">Periode</label>
        <div class="col-sm-10">: 2 Februari 2024</div>
        <br></br>
    </div>
    <!-- /.row -->

    <!-- Table row -->
    <div class="row">
        <div class="col-12 table-responsive">
            <table class="table table-striped">
                <thead style="text-align:center">
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Uraian Kegiatan</th>
                        <th rowspan="2">Satuan</th>
                        <th colspan="3">Kuantitas</th>
                        <th rowspan="2">Tingkat Kualitas (%)</th>
                        <th rowspan="2">Kode Butir Kegiatan</th>
                        <th rowspan="2">Angka Kredit</th>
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
                        <td><sup>(2)</sup></td>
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
                        <td colspan="5"> <b>UTAMA</b>
                        </td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Membuat Rekap Pemanfaatan Aplikasi Adobe</td>
                        <td>Laporan</td>
                        <td>1</td>
                        <td>1</td>
                        <td>100</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <div class="row">
        <!-- accepted payments column -->
        <div class="col-6">
            <p class="label"><b>Penilaian Kinerja</b><br>Tanggal : 2 Februari 2024</p>
            <p>
                Pegawai yang dinilai, <br></br><br></br>
                <?php nm_pegawai($_SESSION['id_user'], $koneksi) ?><br>
                NIP. 19990219 202201 2 001

            </p>
        </div>
        <!-- /.col -->
        <div class="col-6">
            <!-- <p class="label"><b>Penilaian Kinerja</b><br>Tanggal : 2 Februari 2024</p> -->
            <p><br></br><br>
                Pejabat Penilai, <br></br><br></br>
                Hartono, S.Si.,M.E.<br>
                NIP. 19741028 199712 1 001

            </p>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- this row will not appear when printing -->
    <div class="row no-print">
        <div class="col-12">
            <a href="invoice-print.html" rel="noopener" target="_blank" class="btn btn-default"><i class="fas fa-print"></i> Print</a>
            <!-- <button type="button" class="btn btn-success float-right"><i class="far fa-credit-card"></i> Submit
                                Payment
                            </button> -->
            <button type="button" class="btn btn-primary float-right" style="margin-right: 5px;">
                <i class="fas fa-download"></i> Generate PDF
            </button>
        </div>
    </div>
</div>