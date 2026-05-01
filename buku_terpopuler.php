<?php
include 'koneksi.php';

// Menghitung buku paling banyak dipinjam
$query = "SELECT buku.judul, buku.penulis, buku.cover, COUNT(peminjaman.id_buku) AS total_dipinjam 
          FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          GROUP BY peminjaman.id_buku 
          ORDER BY total_dipinjam DESC 
          LIMIT 10";
$populer = mysqli_query($koneksi, $query);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Terpopuler - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f4f6f9;font-size:14px;}
        .sidebar{background:#0b1b35;min-height:100vh;height:100vh;position:sticky;top:0;color:white;}
        .logo-box{width:40px;height:40px;background:#f59e0b;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:bold;}
        .sidebar-title{font-weight:600;font-size:16px;}
        .sidebar-sub{font-size:12px;color:#94a3b8;}
        .sidebar .nav-link{color:#cbd5e1;padding:10px 15px;border-radius:10px;margin:4px 0;display:flex;align-items:center;gap:10px;text-decoration:none;}
        .sidebar .nav-link.active{background:#f59e0b;color:white;}
        .menu-section{font-size:11px;letter-spacing:1px;color:#94a3b8;margin-top:20px;margin-bottom:8px;}
        .custom-card{border:none;border-radius:20px;box-shadow:0 5px 15px rgba(0,0,0,0.05);padding:20px;}
        .rank-badge{width:30px;height:30px;background:#f59e0b;color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;}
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
            <a class="nav-link" href="pengembalian.php"><i class="bi bi-arrow-return-left"></i> Pengembalian</a>
            <a class="nav-link" href="denda.php"><i class="bi bi-exclamation-triangle"></i> Denda</a>
            <div class="menu-section">LAPORAN</div>
            <a class="nav-link" href="laporan_peminjaman.php"><i class="bi bi-bar-chart"></i> Laporan Peminjaman</a>
            <a class="nav-link active" href="buku_terpopuler.php"><i class="bi bi-graph-up"></i> Buku Terpopuler</a>
            <a class="nav-link text-danger mt-4" href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>

        <div class="col-md-10 p-4">
            <h4 class="mb-4">10 Buku Paling Sering Dipinjam</h4>

            <div class="row">
                <?php $rank=1; while($b = mysqli_fetch_assoc($populer)){ ?>
                <div class="col-md-6 mb-4">
                    <div class="card custom-card">
                        <div class="d-flex align-items-center gap-4">
                            <div class="rank-badge"><?= $rank++; ?></div>
                            <img src="uploads/<?= rawurlencode($b['cover']); ?>" style="width: 70px; height: 100px; object-fit: cover; border-radius: 8px;" alt="Cover">
                            <div>
                                <h6 class="mb-1 fw-bold"><?= $b['judul']; ?></h6>
                                <p class="text-muted small mb-2">Penulis: <?= $b['penulis']; ?></p>
                                <span class="badge bg-primary px-3"><i class="bi bi-fire"></i> Dipinjam <?= $b['total_dipinjam']; ?> Kali</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>