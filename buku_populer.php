<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if ($_SESSION['level'] != "anggota") {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];

// Menghitung buku paling banyak dipinjam secara global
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
        body{background:#f4f6f9; font-size:14px;}
        .sidebar{background:#0b1b35; min-height:100vh; height:100vh; position:sticky; top:0; color:white; z-index: 1000;}
        .logo-box{width:40px; height:40px; background:#f59e0b; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:bold;}
        .sidebar .nav-link{color:#cbd5e1; padding:10px 15px; border-radius:10px; margin:4px 0; display:flex; align-items:center; gap:10px; text-decoration:none;}
        .sidebar .nav-link.active{background:#f59e0b; color:white;}
        .menu-section{font-size:11px; letter-spacing:1px; color:#94a3b8; margin-top:20px; margin-bottom:8px;}
        
        .custom-card{border:none; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.05); background: white; transition: 0.3s; padding:20px;}
        .custom-card:hover{transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1);}
        
        .rank-number {
            font-size: 2rem;
            font-weight: 800;
            color: #e2e8f0;
            line-height: 1;
        }
        .top-1 { border-left: 5px solid #f59e0b; } /* Spesial buat juara 1 */
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-4">
            <div class="d-flex align-items-center mb-4">
                <img src="logo-smk.png" alt="Logo" class="me-3" style="width: 45px; height: auto;">
                <div>
                    <div class="sidebar-title fw-bold">Perpustakaan 40</div>
                    <div class="sidebar-sub" style="font-size: 12px; color: #94a3b8;">Anggota Panel</div>
                </div>
            </div>
            <div class="menu-section">UTAMA</div>
            <a href="dashboard_anggota.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="katalog_buku.php" class="nav-link"><i class="bi bi-book"></i> Katalog Buku</a>
            <a href="daftar_anggota.php" class="nav-link"><i class="bi bi-people"></i> Daftar Anggota</a>
            <div class="menu-section">AKTIVITAS SAYA</div>
            <a href="riwayat_buku.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat & Pinjaman</a>
            <a href="tagihan_denda.php" class="nav-link"><i class="bi bi-cash-stack"></i> Tagihan Denda</a>
            <a href="buku_terpopuler.php" class="nav-link active"><i class="bi bi-graph-up"></i> Buku Terpopuler</a>
            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="mb-4">
                <h4 class="fw-bold m-0">Buku Terpopuler</h4>
                <p class="text-muted small">Cek buku apa saja yang paling banyak dicari dan dipinjam minggu ini.</p>
            </div>

            <div class="row">
                <?php 
                $rank = 1; 
                while($b = mysqli_fetch_assoc($populer)){ 
                ?>
                <div class="col-md-6 mb-4">
                    <div class="card custom-card <?= ($rank == 1) ? 'top-1' : ''; ?>">
                        <div class="d-flex align-items-center position-relative">
                            <div class="rank-number position-absolute top-0 end-0">#<?= $rank; ?></div>
                            
                            <img src="uploads/<?= rawurlencode($b['cover']); ?>" 
                                 style="width: 85px; height: 120px; object-fit: cover; border-radius: 12px;" 
                                 class="me-4 shadow-sm" alt="Cover">
                            
                            <div style="z-index: 1;">
                                <h5 class="fw-bold mb-1 text-dark"><?= $b['judul']; ?></h5>
                                <p class="text-muted mb-3"><i class="bi bi-person me-1"></i> <?= $b['penulis']; ?></p>
                                
                                <div class="d-flex align-items-center">
                                    <div class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill" style="background: #e0e7ff;">
                                        <i class="bi bi-lightning-fill me-1"></i> <?= $b['total_dipinjam']; ?>x Dipinjam
                                    </div>
                                    <?php if($rank <= 3): ?>
                                        <span class="ms-2 text-warning"><i class="bi bi-star-fill"></i> Trending</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $rank++; } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>