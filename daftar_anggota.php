<?php
session_start();
include 'koneksi.php';

// Proteksi halaman - Hanya anggota yang bisa akses
if ($_SESSION['level'] != "anggota") {
    header("location:login.php");
    exit;
}

// Pagination setup
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* =========================
    LOGIKA FILTER & SEARCH
========================= */
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_jurusan = isset($_GET['jurusan']) ? mysqli_real_escape_string($koneksi, $_GET['jurusan']) : '';
$filter_tingkat = isset($_GET['tingkat']) ? mysqli_real_escape_string($koneksi, $_GET['tingkat']) : '';

$where = "WHERE level = 'anggota'"; 
if($search != '') {
    $where .= " AND (username LIKE '%$search%' OR password LIKE '%$search%')";
}
if($filter_jurusan != '') {
    $where .= " AND kelas LIKE '%$filter_jurusan%'";
}
if($filter_tingkat != '') {
    $where .= " AND kelas LIKE '$filter_tingkat'";
}

// Ambil total data untuk pagination
$total_q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user $where");
$total_row = mysqli_fetch_assoc($total_q);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);

// Ambil data anggota
$anggota = mysqli_query($koneksi, "SELECT * FROM user $where ORDER BY kelas ASC, nomor_absen ASC LIMIT $start, $limit");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body{background:#f4f6f9; font-size:14px;}
        .sidebar{background:#0b1b35; min-height:100vh; height:100vh; position:sticky; top:0; color:white; z-index: 1000;}
        .logo-box{width:40px; height:40px; background:#f59e0b; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:bold;}
        .sidebar-title{font-weight:600; font-size:16px;}
        .sidebar-sub{font-size:12px; color:#94a3b8;}
        
        .sidebar .nav-link{color:#cbd5e1; padding:10px 15px; border-radius:10px; margin:4px 0; display:flex; align-items:center; gap:10px; text-decoration:none;}
        .sidebar .nav-link:hover{background: rgba(255,255,255,0.1); color:white;}
        .sidebar .nav-link.active{background:#f59e0b; color:white;}
        .menu-section{font-size:11px; letter-spacing:1px; color:#94a3b8; margin-top:20px; margin-bottom:8px;}
        
        .custom-card{border:none; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.05); padding:20px; background: white;}

        /* TABEL STYLE - DISAMAKAN DENGAN ANGGOTA.PHP */
        .table thead{background:#f9fafb; border-bottom:2px solid #d1d5db;}
        .table th{font-weight:600; font-size:13px; color:#475569; padding:15px 10px;}
        .table td{border:1px solid #e5e7eb; vertical-align:middle; background:#f8fafc; padding:12px 10px;}
        .table tbody tr:nth-child(even) td{background:#f1f5f9;}

        /* PAGINATION */
        .pagination{justify-content:center; margin-top:20px; display:flex; gap:5px;}
        .page-link{color:#6b7280; border-color:#d1d5db;}
        .page-item.active .page-link{background:#374151; color:white; border-color:#374151;}
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-4">
            <div class="d-flex align-items-center mb-4">
                <img src="logo-smk.png" alt="Logo" class="me-3" style="width: 45px; height: auto;">
                <div>
                    <div class="sidebar-title">Perpustakaan 40</div>
                    <div class="sidebar-sub">Anggota Panel</div>
                </div>
            </div>
            <div class="menu-section">UTAMA</div>
            <a href="dashboard_anggota.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="katalog_buku.php" class="nav-link"><i class="bi bi-book"></i> Katalog Buku</a>
            <a href="daftar_anggota.php" class="nav-link active"><i class="bi bi-people"></i> Daftar Anggota</a>
            <div class="menu-section">AKTIVITAS SAYA</div>
            <a href="riwayat_buku.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat & Pinjaman</a>
            <a href="tagihan_denda.php" class="nav-link"><i class="bi bi-cash-stack"></i> Tagihan Denda</a>
            <a href="buku_populer.php" class="nav-link"><i class="bi bi-fire"></i> Buku Terpopuler</a>

            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="mb-4 text-between">
                <h4 class="fw-bold m-0">Daftar Anggota</h4>
                <p class="text-muted small">Mencari data teman atau sesama anggota perpustakaan.</p>
            </div>

            <div class="card custom-card mb-4">
                <div class="card-body p-0">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari Nama/NISN..." value="<?= $search ?>">
                        </div>
                        <div class="col-md-2">
                            <select name="tingkat" class="form-select">
                                <option value="">Semua Kelas</option>
                                <option value="X%" <?= $filter_tingkat == 'X%' ? 'selected' : '' ?>>Kelas X</option>
                                <option value="XI%" <?= $filter_tingkat == 'XI%' ? 'selected' : '' ?>>Kelas XI</option>
                                <option value="XII%" <?= $filter_tingkat == 'XII%' ? 'selected' : '' ?>>Kelas XII</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="jurusan" class="form-select">
                                <option value="">Semua Jurusan</option>
                                <option value="RPL" <?= $filter_jurusan == 'RPL' ? 'selected' : '' ?>>RPL (Rekayasa Perangkat Lunak)</option>
                                <option value="DKV 1" <?= $filter_jurusan == 'DKV 1' ? 'selected' : '' ?>>DKV 1 (Desain Komunikasi Visual 1)</option>
                                <option value="DKV 2" <?= $filter_jurusan == 'DKV 2' ? 'selected' : '' ?>>DKV 2 (Desain Komunikasi Visual 2)</option>
                                <option value="AK" <?= $filter_jurusan == 'AK' ? 'selected' : '' ?>>AK (Akuntansi)</option>
                                <option value="BR" <?= $filter_jurusan == 'BR' ? 'selected' : '' ?>>BR (Bisnis Retail)</option>
                                <option value="MP" <?= $filter_jurusan == 'MP' ? 'selected' : '' ?>>MP (Manajemen Perkantoran)</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Cari Data</button>
                            <a href="daftar_anggota.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" width="60">#</th>
                                    <th>Nama Lengkap</th>
                                    <th>NISN</th>
                                    <th>Kelas</th>
                                    <th class="text-center">No. Absen</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($anggota) > 0): ?>
                                    <?php $no=$start+1; while($a=mysqli_fetch_assoc($anggota)){ ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= $a['username']; ?></td>
                                        <td><?= $a['password']; ?></td>
                                        <td><?= $a['kelas']; ?></td>
                                        <td class="text-center"><?= $a['nomor_absen']; ?></td>
                                    </tr>
                                    <?php } ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">Data anggota tidak ditemukan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <nav>
                <ul class="pagination">
                    <li class="page-item <?= $page<=1?'disabled':''; ?>">
                        <a class="page-link" href="?page=<?= $page-1; ?>&search=<?= $search; ?>&tingkat=<?= $filter_tingkat; ?>&jurusan=<?= $filter_jurusan; ?>">« Prev</a>
                    </li>
                    <?php for($i=1;$i<=$total_page;$i++){ ?>
                        <li class="page-item <?= $i==$page?'active':''; ?>">
                            <a class="page-link" href="?page=<?= $i; ?>&search=<?= $search; ?>&tingkat=<?= $filter_tingkat; ?>&jurusan=<?= $filter_jurusan; ?>"><?= $i; ?></a>
                        </li>
                    <?php } ?>
                    <li class="page-item <?= $page>=$total_page?'disabled':''; ?>">
                        <a class="page-link" href="?page=<?= $page+1; ?>&search=<?= $search; ?>&tingkat=<?= $filter_tingkat; ?>&jurusan=<?= $filter_jurusan; ?>">Next »</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>