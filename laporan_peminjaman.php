<?php
include 'koneksi.php';

$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-01');
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-t');
$total_denda_semua = 0;
$query_total = "SELECT SUM(denda) as total FROM peminjaman 
                WHERE tanggal_peminjaman BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
$res_total = mysqli_query($koneksi, $query_total);
$data_total = mysqli_fetch_assoc($res_total);
$total_denda_semua = $data_total['total'] ?? 0;

$query = "SELECT peminjaman.*, user.username, user.password as nisn, user.kelas, buku.judul 
          FROM peminjaman 
          JOIN user ON peminjaman.id_user = user.id_user 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          WHERE peminjaman.tanggal_peminjaman BETWEEN '$tgl_mulai' AND '$tgl_selesai'
          ORDER BY peminjaman.tanggal_peminjaman DESC";
$laporan = mysqli_query($koneksi, $query);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Peminjaman - Perpustakaan 40</title>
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
            <a class="nav-link active" href="laporan_peminjaman.php"><i class="bi bi-bar-chart"></i> Laporan Peminjaman</a>
            <a class="nav-link" href="buku_terpopuler.php"><i class="bi bi-graph-up"></i> Buku Terpopuler</a>
            <a class="nav-link text-danger mt-4" href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Laporan Rekap Peminjaman</h4>
                <button onclick="window.print()" class="btn btn-dark shadow-sm">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>
            </div>

            <div class="card custom-card mb-4 no-print">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">Filter Laporan</button>
                            <a href="laporan_peminjaman.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-body p-0">
                    <table class="table mb-0">
    <thead>
        <tr class="table-light">
            <th class="text-center">#</th>
            <th class="text-start">Nama Peminjam</th>
            <th class="text-start">Buku</th>
            <th class="text-center">Tgl Pinjam</th>
            <th class="text-center">Status Buku</th>
            <th class="text-center">Status Denda</th>
            <th class="text-end">Denda</th> </tr>
    </thead>
    <tbody>
        <?php $no=1; while($l = mysqli_fetch_assoc($laporan)){ ?>
        <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td class="text-start">
                <strong><?= $l['username']; ?></strong><br>
                <small class="text-muted"><?= $l['nisn']; ?></small>
            </td>
            <td class="text-start"><?= $l['judul']; ?></td>
            <td class="text-center"><?= date('d/m/Y', strtotime($l['tanggal_peminjaman'])); ?></td>
            <td class="text-center">
                <?php if($l['status_peminjaman'] == 'kembali') : ?>
                    <span class="badge bg-success">Berhasil Dikembalikan</span>
                <?php else : ?>
                    <span class="badge bg-info text-white">Dipinjam</span>
                <?php endif; ?>
            </td>
            <td class="text-center">
                <?php if($l['status_denda'] == 'Lunas' || $l['status_denda'] == 'Sudah Bayar') : ?>
                    <span class="badge bg-success">Lunas</span>
                <?php elseif($l['denda'] > 0) : ?>
                    <span class="badge bg-danger">Belum Bayar</span>
                <?php else : ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td class="text-end fw-bold text-danger">
                Rp <?= number_format($l['denda'], 0, ',', '.'); ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
    <tfoot class="table-light">
    <tr>
        <td colspan="6" class="text-end fw-bold">Total Denda Terkumpul:</td>
        <td class="text-end fw-bold text-danger">Rp <?= number_format($total_denda_semua, 0, ',', '.'); ?></td>
    </tr>
</tfoot>
</table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .sidebar, .no-print, .btn-dark { display: none !important; }
        .col-md-10 { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .custom-card { box-shadow: none !important; border: 1px solid #000 !important; }
    }
</style>
</body>
</html>