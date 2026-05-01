<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if ($_SESSION['level'] != "anggota") {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username']; 
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'tunggu'; // Default ke tab tunggu

// Query yang sudah diperbaiki (tidak terpotong)
$query = "SELECT peminjaman.*, buku.judul, buku.penulis, buku.cover 
          FROM peminjaman 
          JOIN buku ON peminjaman.id_buku = buku.id_buku 
          JOIN user ON peminjaman.id_user = user.id_user
          WHERE user.username = '$username'
          ORDER BY peminjaman.id_peminjaman DESC";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Aduh, ada kolom yang gak pas nih. Pesan aslinya: " . mysqli_error($koneksi));
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat & Pinjaman - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body{background:#f4f6f9; font-size:14px;}
        .sidebar{background:#0b1b35; min-height:100vh; height:100vh; position:sticky; top:0; color:white; z-index: 1000;}
        .logo-box{width:40px; height:40px; background:#f59e0b; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:bold;}
        .sidebar .nav-link{color:#cbd5e1; padding:10px 15px; border-radius:10px; margin:4px 0; display:flex; align-items:center; gap:10px; text-decoration:none;}
        .sidebar .nav-link.active{background:#f59e0b; color:white;}
        .menu-section{font-size:11px; letter-spacing:1px; color:#94a3b8; margin-top:20px; margin-bottom:8px;}
        
        .custom-card{border:none; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.05); background: white; padding: 0; overflow: hidden;}
        
        /* Tab Style */
        .nav-pills .nav-link { color: #64748b; border-radius: 12px; padding: 10px 20px; font-weight: 500; }
        .nav-pills .nav-link.active { background: #0b1b35; color: white; }
        
        /* Table Style - Refined */
        .table-bordered-custom { border-collapse: collapse; width: 100%; }
        .table-bordered-custom th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
            padding: 15px;
            border: 1px solid #e2e8f0;
        }
        .table-bordered-custom td {
            padding: 15px;
            vertical-align: middle;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        .img-cover-res {
            width: 100px;      /* Lebar tetap */
            height: 125px;    /* Tinggi (80 * 1.25 agar rasio 4:5) */
            object-fit: cover; /* Agar gambar tidak gepeng/ketarik */
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }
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
            <a href="riwayat_buku.php" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat & Pinjaman</a>
            <a href="tagihan_denda.php" class="nav-link"><i class="bi bi-cash-stack"></i> Tagihan Denda</a>
            <a href="buku_populer.php" class="nav-link"><i class="bi bi-fire"></i> Buku Terpopuler</a>

            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="mb-4">
                <h4 class="fw-bold m-0">Aktivitas Pinjaman</h4>
                <p class="text-muted small">Pantau buku yang sedang kamu pinjam dan riwayat pengembalian.</p>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <ul class="nav nav-pills gap-2 mb-4">
    <li class="nav-item">
        <a class="nav-link <?= $tab == 'tunggu' ? 'active' : '' ?>" href="?tab=tunggu">Menunggu ACC</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab == 'pinjam' ? 'active' : '' ?>" href="?tab=pinjam">Sedang Dipinjam</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $tab == 'selesai' ? 'active' : '' ?>" href="?tab=selesai">Sudah Dikembalikan</a>
    </li>
</ul>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered-custom mb-0">
                <thead>
                    <tr class="text-center">
                        <th width="50">#</th>
                        <th width="150">Cover</th>
                        <th class="text-start">Detail Buku</th>
                        <?php if($tab == 'tunggu'): ?>
                            <th width="150">Status</th>
                            <th width="120">Aksi</th>
                        <?php elseif($tab == 'pinjam'): ?>
                            <th width="150">Tgl Pinjam</th>
                            <th width="150">Batas Kembali</th>
                            <th width="120">Aksi</th>
                        <?php else: ?> <th width="150">Tgl Kembali</th>
                            <th width="160">Status</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $ada_data = false;
                    mysqli_data_seek($result, 0); 
                    while($row = mysqli_fetch_assoc($result)){ 
                        $status = strtolower($row['status_peminjaman']);
                        
                        // Filter Logika Tab
                        if ($tab == 'tunggu' && $status != 'menunggu') continue;
                        if ($tab == 'pinjam' && $status != 'dipinjam') continue;
                        if ($tab == 'selesai' && !in_array($status, ['kembali', 'dikembalikan'])) continue;
                        
                        $ada_data = true;
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center">
                            <img src="uploads/<?= $row['cover'] ?>" class="img-cover-res" style="width: 100px; height: 125px; border-radius: 4px;">
                        </td>
                        <td>
                            <div class="fw-bold"><?= $row['judul']; ?></div>
                            <small class="text-muted"><?= $row['penulis']; ?></small>
                        </td>

                        <?php if($tab == 'tunggu'): ?>
                            <td class="text-center"><span class="badge bg-warning text-dark">Menunggu ACC</span></td>
                            <td class="text-center">
                                <a href="proses_kembali.php?id=<?= $row['id_peminjaman']; ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Batalkan pengajuan?')">BATAL</a>
                            </td>
                        <?php elseif($tab == 'pinjam'): ?>
                            <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_peminjaman'])); ?></td>
                            <td class="text-center text-danger fw-bold"><?= date('d/m/Y', strtotime($row['tanggal_pengembalian'])); ?></td>
                            <td class="text-center">
                                <a href="proses_kembali.php?id=<?= $row['id_peminjaman']; ?>" class="btn btn-sm btn-primary fw-bold">KEMBALIKAN</a>
                            </td>
                        <?php else: ?> <td class="text-center text-success fw-bold"><?= date('d/m/Y'); ?></td>
                            <td class="text-center"><span class="badge bg-success">Sudah Kembali</span></td>
                        <?php endif; ?>
                    </tr>
                    <?php } ?>

                    <?php if(!$ada_data): ?>
                        <tr><td colspan="100%" class="text-center py-4">Tidak ada data di tab ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>