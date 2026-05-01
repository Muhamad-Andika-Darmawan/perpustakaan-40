<?php
include 'koneksi.php';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* =========================
    LOGIKA FILTER & SEARCH
========================= */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';
$filter_tingkat = isset($_GET['tingkat']) ? $_GET['tingkat'] : '';

$where = "WHERE (peminjaman.status_peminjaman = 'dikembalikan' OR peminjaman.status_peminjaman = 'kembali')";
if($search != '') {
    $where .= " AND (user.username LIKE '%$search%' OR buku.judul LIKE '%$search%')";
}
if($filter_jurusan != '') {
    $where .= " AND user.kelas LIKE '%$filter_jurusan%'";
}
if($filter_tingkat != '') {
    $where .= " AND user.kelas LIKE '$filter_tingkat'";
}

// 1. Query Total
$total_sql = "SELECT COUNT(*) AS total FROM peminjaman 
              JOIN user ON peminjaman.id_user = user.id_user 
              JOIN buku ON peminjaman.id_buku = buku.id_buku $where";
$total_res = mysqli_query($koneksi, $total_sql);
$total_data = mysqli_fetch_assoc($total_res)['total'];
$total_page = ceil($total_data / $limit);

// 2. Query Utama (Ambil username, nisn, kelas, dan judul)
$query = "SELECT peminjaman.*, user.username, user.password, user.kelas, buku.judul, buku.cover 
          FROM peminjaman 
          JOIN user ON peminjaman.id_user = user.id_user 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          $where ORDER BY peminjaman.id_peminjaman DESC LIMIT $start, $limit";
$result = mysqli_query($koneksi, $query); // Ini Baris 41
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengembalian - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f4f6f9;font-size:14px;}
        .sidebar{background:#0b1b35;min-height:100vh;height:100vh;position:sticky;top:0;color:white;}
        .logo-box{width:40px;height:40px;background:#f59e0b;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:bold;}
        .sidebar-title{font-weight:600;font-size:16px;}
        .sidebar-sub{font-size:12px;color:#94a3b8;}
        .sidebar .nav-link{color:#cbd5e1;padding:10px 15px;border-radius:10px;margin:4px 0;display:flex;align-items:center;gap:10px;text-decoration:none;}
        .sidebar .nav-link:hover{background:#132a52;color:white;}
        .sidebar .nav-link.active{background:#f59e0b;color:white;}
        .menu-section{font-size:11px;letter-spacing:1px;color:#94a3b8;margin-top:20px;margin-bottom:8px;}
        .custom-card{border:none;border-radius:20px;box-shadow:0 5px 15px rgba(0,0,0,0.05);padding:20px;}
        .table thead{background:#f9fafb;border-bottom:2px solid #d1d5db;}
        .table th{font-weight:600;font-size:13px;color:#475569;padding:15px 10px;}
        .table td{border:1px solid #e5e7eb;vertical-align:middle;background:#f8fafc;padding:12px 10px;}
        .table tbody tr:nth-child(even) td{background:#f1f5f9;}
        .pagination{justify-content:center;margin-top:20px;display:flex;gap:5px;}
        .page-link{color:#6b7280;border-color:#d1d5db;}
        .page-item.active .page-link{background:#374151;color:white;border-color:#374151;}
        .input-denda {width: 100px;display: inline-block;}
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-4">
            <div class="d-flex align-items-center mb-4">
                <img src="logo-smk.png" alt="Logo" class="me-3" style="width: 45px; height: auto;">
                <div><div class="sidebar-title">Perpustakaan 40</div><div class="sidebar-sub">Admin Panel</div></div>
            </div>
            <div class="menu-section">UTAMA</div>
            <a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link" href="katalog.php"><i class="bi bi-book"></i> Katalog Buku</a>
            <a class="nav-link" href="anggota.php"><i class="bi bi-people"></i> Data Anggota</a>
            <div class="menu-section">TRANSAKSI</div>
            <a class="nav-link" href="peminjaman.php"><i class="bi bi-arrow-left-right"></i> Peminjaman</a>
            <a class="nav-link active" href="pengembalian.php"><i class="bi bi-arrow-return-left"></i> Pengembalian</a>
            <a class="nav-link" href="denda.php"><i class="bi bi-exclamation-triangle"></i> Denda</a>
            <div class="menu-section">LAPORAN</div>
            <a class="nav-link" href="laporan_peminjaman.php"><i class="bi bi-bar-chart"></i> Laporan Peminjaman</a>
            <a class="nav-link" href="buku_terpopouler.php"><i class="bi bi-graph-up"></i> Buku Terpopuler</a>
            <a class="nav-link text-danger mt-4" href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>

        <div class="col-md-10 p-4">
            <h4 class="mb-4">Riwayat Pengembalian Buku</h4>

            <div class="card custom-card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari Nama/NISN/Buku..." value="<?= $search ?>">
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
                                <option value="DKV" <?= $filter_jurusan == 'DKV' ? 'selected' : '' ?>>DKV 1 (Desain Komunikasi Visual 1)</option>
                                <option value="DKV" <?= $filter_jurusan == 'DKV' ? 'selected' : '' ?>>DKV 2 (Desain Komunikasi Visual 2)</option>
                                <option value="AK" <?= $filter_jurusan == 'AK' ? 'selected' : '' ?>>AK (Akuntansi)</option>
                                <option value="BR" <?= $filter_jurusan == 'BR' ? 'selected' : '' ?>>BR (Bisnis Retail)</option>
                                <option value="MP" <?= $filter_jurusan == 'MP' ? 'selected' : '' ?>>MP (Manajemen Perkantoran)</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                            <a href="pengembalian.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Anggota (NISN)</th>
                                <th>Kelas</th>
                                <th>Judul Buku</th>
                                <th class="text-center">Tgl Pinjam</th>
                                <th class="text-center">Tgl Kembali</th>
                                <th class="text-center">Aksi & Set Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=$start+1; while($p = mysqli_fetch_assoc($result)){ ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><strong><?= $p['username']; ?></strong><br><small class="text-muted"><?= $p['password']; ?></small></td>
                                <td><?= $p['kelas']; ?></td>
                                <td><?= $p['judul']; ?></td>
                                <td class="text-center"><?= ($p['tanggal_peminjaman']) ? date('d/m/Y', strtotime($p['tanggal_peminjaman'])) : '-'; ?></td>
                                <td class="text-center fw-bold text-success"><?= ($p['tanggal_pengembalian']) ? date('d/m/Y', strtotime($p['tanggal_pengembalian'])) : '-'; ?></td>
<td class="text-center">
    <?php if($p['status_denda'] == 'Lunas') : ?>
        <div class="d-flex align-items-center justify-content-center gap-2">
            <div class="input-group input-group-sm" style="width: 140px;">
                <span class="input-group-text bg-light">Rp</span>
                <input type="text" class="form-control bg-light" value="<?= number_format($p['denda'], 0, ',', '.'); ?>" disabled>
            </div>
            <div style="width: 90px;">
                <span class="badge bg-success w-100 py-2"><i class="bi bi-check-circle"></i> LUNAS</span>
            </div>
        </div>
    <?php else : ?>
        <form action="proses_set_denda.php" method="POST" class="d-flex align-items-center justify-content-center gap-2">
            <input type="hidden" name="id_peminjaman" value="<?= $p['id_peminjaman']; ?>">
            
            <div class="input-group input-group-sm" style="width: 140px;">
                <span class="input-group-text">Rp</span>
                <input type="number" name="nominal_denda" class="form-control" 
                       placeholder="0" value="<?= $p['denda']; ?>" required>
            </div>

            <div style="width: 90px;"> 
                <?php if($p['status_denda'] == 'Tidak Ada' || $p['denda'] == 0) : ?>
                    <button type="submit" class="btn btn-sm btn-primary w-100">Set Denda</button>
                <?php else : ?>
                    <button type="submit" class="btn btn-sm btn-warning w-100">Update</button>
                <?php endif; ?>
            </div>
        </form>
    <?php endif; ?>
</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <nav>
                <ul class="pagination">
                    <li class="page-item <?= $page<=1?'disabled':''; ?>">
                        <a class="page-link" href="?page=<?= $page-1; ?>&search=<?= $search; ?>&tingkat=<?= $filter_tingkat; ?>&jurusan=<?= $filter_jurusan; ?>">
                            « Prev
                        </a>
                    </li>
                    <?php for($i=1;$i<=$total_page;$i++){ ?>
                        <li class="page-item <?= $i==$page?'active':''; ?>">
                            <a class="page-link" href="?page=<?= $i; ?>&search=<?= $search; ?>&tingkat=<?= $filter_tingkat; ?>&jurusan=<?= $filter_jurusan; ?>">
                                <?= $i; ?>
                            </a>
                        </li>
                    <?php } ?>
                    <li class="page-item <?= $page>=$total_page?'disabled':''; ?>">
                        <a class="page-link" href="?page=<?= $page+1; ?>&search=<?= $search; ?>&tingkat=<?= $filter_tingkat; ?>&jurusan=<?= $filter_jurusan; ?>">
                            Next »
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
</body>
</html>