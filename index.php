<?php
include 'koneksi.php';
session_start();
if ($_SESSION['level'] != "admin") {
    header("location:login.php?pesan=belum_login");
}

// Ambil data statistik dari database
$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user WHERE level = 'anggota'"))['total'];
$total_dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman = 'dipinjam'"))['total'];

// Menghitung yang terlambat
$query_terlambat = "SELECT COUNT(*) as total FROM peminjaman 
                    WHERE status_peminjaman = 'dipinjam' 
                    AND tanggal_pengembalian < CURDATE()";
$terlambat = mysqli_fetch_assoc(mysqli_query($koneksi, $query_terlambat))['total'];

// Ambil 10 transaksi terbaru sesuai struktur Laporan Peminjaman
$query_terbaru = "SELECT peminjaman.*, user.username, buku.judul 
                  FROM peminjaman 
                  JOIN user ON peminjaman.id_user = user.id_user 
                  JOIN buku ON peminjaman.id_buku = buku.id_buku 
                  ORDER BY id_peminjaman DESC LIMIT 10";
$transaksi_terbaru = mysqli_query($koneksi, $query_terbaru);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* SIDEBAR TETAP - TIDAK DIUBAH */
        body{background:#f8fafc;font-size:14px; color: #334155;}
        .sidebar{background:#0b1b35;min-height:100vh;height:100vh;position:sticky;top:0;color:white; z-index: 1000;}
        .logo-box{width:40px;height:40px;background:#f59e0b;border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:bold;}
        .sidebar-title{font-weight:600;font-size:16px;}
        .sidebar-sub{font-size:12px;color:#94a3b8;}
        .sidebar .nav-link{color:#cbd5e1;padding:10px 15px;border-radius:10px;margin:4px 0;display:flex;align-items:center;gap:10px;text-decoration:none;}
        .sidebar .nav-link:hover{background: rgba(255,255,255,0.1);}
        .sidebar .nav-link.active{background:#f59e0b;color:white;}
        .menu-section{font-size:11px;letter-spacing:1px;color:#94a3b8;margin-top:20px;margin-bottom:8px;}
        
        /* UI DASHBOARD FINAL */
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
        }
        .custom-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        
        .stat-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px; }
        
        .btn-view-all { background: #fffbeb; color: #b45309; border: none; font-weight: 700; border-radius: 12px; padding: 8px 20px; text-decoration: none; font-size: 12px; transition: 0.2s; }
        .btn-view-all:hover { background: #fef3c7; }
        
        .badge-status { padding: 6px 16px; border-radius: 10px; font-weight: 600; font-size: 11px; text-transform: uppercase; }
        .bg-light-blue { background: #eff6ff; color: #3b82f6; }
        .bg-light-green { background: #f0fdf4; color: #22c55e; }
        
        .quick-item { border: 1px solid #f1f5f9; border-radius: 18px; padding: 15px; margin-bottom: 12px; transition: 0.2s; cursor: pointer; }
        .quick-item:hover { border-color: #f59e0b; background: #fffcf5; }
        
        /* PERBAIKAN TABEL: Garis Antar Kolom */
        .table thead th { border: none; color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; padding: 15px; border-right: 1px solid #f1f5f9; }
        .table thead th:last-child { border-right: none; }
        .table tbody td { padding: 15px; border-top: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9; vertical-align: middle; }
        .table tbody td:last-child { border-right: none; }
        .table { border-collapse: separate; border-spacing: 0; }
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
                    <div class="sidebar-sub">Admin Panel</div>
                </div>
            </div>
            <div class="menu-section">UTAMA</div>
            <a class="nav-link active" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link" href="katalog.php"><i class="bi bi-book"></i> Katalog Buku</a>
            <a class="nav-link" href="anggota.php"><i class="bi bi-people"></i> Data Anggota</a>
            <div class="menu-section">TRANSAKSI</div>
            <a class="nav-link" href="peminjaman.php"><i class="bi bi-arrow-left-right"></i> Peminjaman</a>
            <a class="nav-link" href="pengembalian.php"><i class="bi bi-arrow-return-left"></i> Pengembalian</a>
            <a class="nav-link" href="denda.php"><i class="bi bi-exclamation-triangle"></i> Denda</a>
            <div class="menu-section">LAPORAN</div>
            <a class="nav-link" href="laporan_peminjaman.php"><i class="bi bi-bar-chart"></i> Laporan Peminjaman</a>
            <a class="nav-link" href="buku_terpopuler.php"><i class="bi bi-graph-up"></i> Buku Terpopuler</a>
            <a class="nav-link text-danger mt-4" href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">Dashboard</h4>
                <div class="text-muted small"><i class="bi bi-calendar3 me-2"></i><?= date('l, d F Y'); ?></div>
            </div>

            <div class="welcome-box shadow-sm">
                <h2 class="fw-bold mb-2">Selamat Datang, <?= $_SESSION['username']; ?>! 👋</h2>
                <p class="mb-0 opacity-75">Berikut ringkasan aktivitas perpustakaan hari ini – <?= date('d F Y'); ?></p>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="custom-card">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-book"></i></div>
                        <h2 class="fw-bold mb-0"><?= number_format($total_buku); ?></h2>
                        <div class="text-muted small">Total Koleksi Buku</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="custom-card">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
                        <h2 class="fw-bold mb-0"><?= number_format($total_anggota); ?></h2>
                        <div class="text-muted small">Total Anggota Aktif</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="custom-card">
                        <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-arrow-left-right"></i></div>
                        <h2 class="fw-bold mb-0"><?= $total_dipinjam; ?></h2>
                        <div class="text-muted small">Buku Dipinjam (Aktif)</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="custom-card">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                        <h2 class="fw-bold mb-0"><?= $terlambat; ?></h2>
                        <div class="text-muted small">Terlambat Dikembalikan</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="custom-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold m-0">Peminjaman Terbaru</h5>
                                <small class="text-muted">Aktivitas transaksi terakhir</small>
                            </div>
                            <a href="laporan_peminjaman.php" class="btn-view-all">Lihat Semua</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Anggota</th>
                                        <th>Judul Buku</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Tgl Kembali</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($transaksi_terbaru)): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $row['username']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                      <td><?= !empty($row['tanggal_peminjaman']) ? date('d/m/Y', strtotime($row['tanggal_peminjaman'])) : '-'; ?></td>
                                      <td><?= !empty($row['tanggal_pengembalian']) ? date('d/m/Y', strtotime($row['tanggal_pengembalian'])) : '-'; ?></td>
                                        <td>
                                            <?php if($row['status_peminjaman'] == 'dipinjam'): ?>
                                                <span class="badge-status bg-light-blue">Dipinjam</span>
                                            <?php else: ?>
                                                <span class="badge-status bg-light-green">Berhasil Dikembalikan</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="custom-card">
                        <h5 class="fw-bold mb-4">Aksi Cepat</h5>
                        <a href="katalog.php" class="text-decoration-none text-dark">
                            <div class="quick-item d-flex align-items-center">
                                <div class="stat-icon bg-warning bg-opacity-10 text-warning mb-0 me-3" style="width:40px; height:40px;">
                                    <i class="bi bi-book-half"></i>
                                </div>
                                <span class="fw-bold">Tambah Buku Baru</span>
                                <i class="bi bi-chevron-right ms-auto text-muted"></i>
                            </div>
                        </a>
                        <a href="anggota.php" class="text-decoration-none text-dark">
                            <div class="quick-item d-flex align-items-center">
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary mb-0 me-3" style="width:40px; height:40px;">
                                    <i class="bi bi-person-plus"></i>
                                </div>
                                <span class="fw-bold">Daftarkan Anggota</span>
                                <i class="bi bi-chevron-right ms-auto text-muted"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>