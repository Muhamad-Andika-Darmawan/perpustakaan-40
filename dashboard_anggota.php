<?php
session_start();
include 'koneksi.php';

// Proteksi: Jika bukan anggota, lempar ke login
if ($_SESSION['level'] != "anggota") {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];

// 1. Hitung Buku Sedang Dipinjam
$query_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman 
                 JOIN user ON peminjaman.id_user = user.id_user 
                 WHERE user.username = '$username' AND status_peminjaman = 'dipinjam'");
$total_pinjam = mysqli_fetch_assoc($query_pinjam)['total'];

// 2. Hitung Total Denda Kamu
$query_denda = mysqli_query($koneksi, "SELECT SUM(denda) as total_denda FROM peminjaman 
                JOIN user ON peminjaman.id_user = user.id_user 
                WHERE user.username = '$username' AND status_denda = 'Belum Bayar'");
$total_denda = mysqli_fetch_assoc($query_denda)['total_denda'] ?? 0;

// 3. Hitung Buku yang Telah Dibaca
// 3. Hitung Buku yang Telah Dibaca (Status: kembali ATAU dikembalikan)
$query_dibaca = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman 
                 JOIN user ON peminjaman.id_user = user.id_user 
                 WHERE user.username = '$username' 
                 AND (status_peminjaman = 'kembali' OR status_peminjaman = 'dikembalikan')");
$total_dibaca = mysqli_fetch_assoc($query_dibaca)['total'];
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Anggota - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* STYLE MENGIKUTI INDEX.PHP ADMIN */
        body{background:#f8fafc; font-size:14px; color: #334155;}
        .sidebar{background:#0b1b35; min-height:100vh; height:100vh; position:sticky; top:0; color:white; z-index: 1000;}
        .logo-box{width:40px; height:40px; background:#f59e0b; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:bold;}
        .sidebar-title{font-weight:600; font-size:16px;}
        .sidebar-sub{font-size:12px; color:#94a3b8;}
        
        .sidebar .nav-link{color:#cbd5e1; padding:10px 15px; border-radius:10px; margin:4px 0; display:flex; align-items:center; gap:10px; text-decoration:none;}
        .sidebar .nav-link:hover{background: rgba(255,255,255,0.1);}
        .sidebar .nav-link.active{background:#f59e0b; color:white;}
        .menu-section{font-size:11px; letter-spacing:1px; color:#94a3b8; margin-top:20px; margin-bottom:8px;}

        /* UI DASHBOARD FINAL (STYLE ADMIN) */
        .welcome-box { 
            background: linear-gradient(135deg, #0b1b35 0%, #1e293b 100%); 
            color: white; border-radius: 24px; padding: 40px; margin-bottom: 30px; position: relative; overflow: hidden; 
        }
        .welcome-box::after {
            content: "📚"; position: absolute; right: 40px; top: 50%; transform: translateY(-50%); font-size: 80px; opacity: 0.1;
        }

        .custom-card {
            border: none; border-radius: 24px; background: white; padding: 25px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 20px; height: auto;
        }
        .custom-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        
        .stat-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px; }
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
            <a href="dashboard_anggota.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="katalog_buku.php" class="nav-link"><i class="bi bi-book"></i> Katalog Buku</a>
            <a href="daftar_anggota.php" class="nav-link"><i class="bi bi-people"></i> Daftar Anggota</a>

            <div class="menu-section">AKTIVITAS SAYA</div>
            <a href="riwayat_buku.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat & Pinjaman</a>
            <a href="tagihan_denda.php" class="nav-link"><i class="bi bi-cash-stack"></i> Tagihan Denda</a>
            <a href="buku_populer.php" class="nav-link"><i class="bi bi-fire"></i> Buku Terpopuler</a>

            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">Dashboard</h4>
                <div class="text-muted small"><i class="bi bi-calendar3 me-2"></i><?= date('l, d F Y'); ?></div>
            </div>

            <div class="welcome-box shadow-sm">
                <h2 class="fw-bold mb-2">Halo, <?= $_SESSION['username']; ?>! 👋</h2>
                <p class="mb-0 opacity-75">Kelas <?= $_SESSION['kelas']; ?> | Absen <?= $_SESSION['nomor_absen']; ?></p>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="custom-card">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-book"></i></div>
                        <h2 class="fw-bold mb-0"><?= $total_pinjam; ?></h2>
                        <div class="text-muted small">Buku Sedang Dipinjam</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="custom-card">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                        <h2 class="fw-bold mb-0 <?= $total_denda > 0 ? 'text-danger' : 'text-success'; ?>">
                            Rp <?= number_format($total_denda, 0, ',', '.'); ?>
                        </h2>
                        <div class="text-muted small">Total Denda Kamu</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="custom-card">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-check-circle"></i></div>
                        <h2 class="fw-bold mb-0"><?= number_format($total_dibaca); ?></h2>
                        <div class="text-muted small">Buku Telah Dibaca</div>
                    </div>
                </div>
            </div>

            <div class="custom-card">
                <h5 class="fw-bold mb-3">Informasi Penting</h5>
                <?php if($total_denda > 0): ?>
                    <div class="alert alert-danger border-0 mb-0" style="border-radius:15px; padding: 20px;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Kamu memiliki tunggakan denda sebesar <strong>Rp <?= number_format($total_denda, 0, ',', '.'); ?></strong>. Mohon segera selesaikan di bagian administrasi.
                    </div>
                <?php else: ?>
                    <div class="alert alert-success border-0 mb-0" style="border-radius:15px; padding: 20px;">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Akun kamu bersih! Tidak ada denda yang perlu dibayar. Teruslah membaca tepat waktu ya!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>