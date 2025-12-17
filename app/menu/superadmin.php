<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
        <li class="nav-item">
            <a href="./index.php?page=dashboard" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                    Dashboard
                    <!-- <span class="right badge badge-danger">New</span> -->
                </p>
            </a>
        </li>
        <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
                <i class="nav-icon fas fa-users"></i>
                <p>
                    Beban Kerja
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="./index.php?page=kegiatan" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Kegiatan Utama</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=tim-khusus" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Kegiatan Tim Khusus</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=alokasi-kh" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Alokasi Tim Khusus</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=data-alok" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Alokasi Kegiatan</p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="./index.php?page=beban-kerja" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Beban Kerja Pegawai</p>
                    </a>
                </li> -->
            </ul>
        </li>
        <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
                <i class="nav-icon fas fa-users"></i>
                <p>
                    Penilaian Pegawai
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="./index.php?page=nilai" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Nilai Realisasi Kegiatan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=rekap-nilai" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Rekap Nilai Pegawai</p>
                    </a>
                </li>
            </ul>
        </li>
        <!-- <li class="nav-item">
            <a href="#" class="nav-link active">
                <i class="nav-icon fas  fa-print"></i>
                <p>
                    Cetak CKP
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="./index.php?page=ckp-r" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>CKP-R</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=ckp-t" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>CKP-T</p>
                    </a>
                </li>
            </ul>
        </li> -->
        <li class="nav-item">
            <a href="#" class="nav-link active">
                <i class="nav-icon fas  fa-list"></i>
                <p>
                    Master
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="./index.php?page=pegawai" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Master Pegawai</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=tim" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Master Tim</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="./index.php?page=satuan" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Master Satuan Target</p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="logout.php" class="nav-link text-red">
                <i class="nav-icon fas fa-power-off"></i>
                <p>
                    Logout
                </p>
            </a>
        </li>
    </ul>
</nav>