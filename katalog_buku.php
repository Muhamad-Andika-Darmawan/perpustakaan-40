<?php
session_start();
include 'koneksi.php';

// Proteksi halaman
if ($_SESSION['level'] != "anggota") {
    header("location:login.php");
    exit;
}

/* =========================
    LOGIKA FILTER & SEARCH
========================= */
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';

$where = "WHERE 1=1";
if($search != '') {
    $where .= " AND (buku.judul LIKE '%$search%' OR buku.penulis LIKE '%$search%' OR buku.penerbit LIKE '%$search%')";
}
if($filter_kategori != '') {
    $where .= " AND buku.id_kategori = '$filter_kategori'";
}

/* =========================
   PAGINATION (15 buku per halaman)
========================= */
$limit = 15; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Hitung total data dengan filter
$total_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku $where");
$total_row = mysqli_fetch_assoc($total_q);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);

// Ambil data buku dengan JOIN dan Filter
$buku = mysqli_query($koneksi, "
    SELECT buku.*, kategori.nama_kategori
    FROM buku
    JOIN kategori ON buku.id_kategori = kategori.id_kategori
    $where
    ORDER BY buku.id_buku DESC
    LIMIT $start, $limit
");

// Kategori untuk dropdown filter
$kategori_options = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Buku - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f8fafc; font-size:14px; color: #334155;}
        .sidebar{background:#0b1b35; min-height:100vh; height:100vh; position:sticky; top:0; color:white; z-index: 1000;}
        .logo-box{width:40px; height:40px; background:#f59e0b; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:bold;}
        .sidebar-title{font-weight:600; font-size:16px;}
        .sidebar-sub{font-size:12px; color:#94a3b8;}
        
        .sidebar .nav-link{color:#cbd5e1; padding:10px 15px; border-radius:10px; margin:4px 0; display:flex; align-items:center; gap:10px; text-decoration:none;}
        .sidebar .nav-link:hover{background: rgba(255,255,255,0.1);}
        .sidebar .nav-link.active{background:#f59e0b; color:white;}
        .menu-section{font-size:11px; letter-spacing:1px; color:#94a3b8; margin-top:20px; margin-bottom:8px;}

        /* Card Style - Menyesuaikan Rasio 4:5 */
        .book-card {
            border: none; border-radius: 20px; background: white; transition: all 0.3s ease;
            height: 100%; display: flex; flex-direction: column; overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .book-card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        
        /* Menghitung tinggi berdasarkan lebar card untuk aspek rasio 4:5 */
        .cover-wrapper { position: relative; width: 100%; padding-top: 125%; /* Ini trik CSS untuk aspek rasio 4:5 */ overflow: hidden; }
        .book-cover { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-bottom: 1px solid #f1f5f9; }
        
        .badge-kategori { position: absolute; top: 15px; left: 15px; background: rgba(11, 27, 53, 0.85); backdrop-filter: blur(4px); color: white; border-radius: 8px; font-size: 11px; padding: 5px 12px; z-index: 5; }
        .stok-status { font-size: 12px; font-weight: 600; }
        
        .search-box { border-radius: 15px; border: 1px solid #e2e8f0; padding: 12px 20px; }
        .btn-filter { border-radius: 12px; padding: 10px 20px; }

        /* Ikon Detail di Pojok Cover */
        .btn-detail-icon { position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); color: #0b1b35; border-radius: 10px; display: flex; align-items: center; justify-content: center; border: none; z-index: 5; transition: 0.2s; }
        .btn-detail-icon:hover { background: #0b1b35; color: white; }
        .pagination{justify-content:center;margin-top:20px;display:flex;gap:5px;}
        .page-link{color:#6b7280;border-color:#d1d5db;}
        .page-item.active .page-link{background:#374151;color:white;border-color:#374151;}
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
            <a href="katalog_buku.php" class="nav-link active"><i class="bi bi-book"></i> Katalog Buku</a>
            <a href="daftar_anggota.php" class="nav-link"><i class="bi bi-people"></i> Daftar Anggota</a>
            <div class="menu-section">AKTIVITAS SAYA</div>
            <a href="riwayat_buku.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat & Pinjaman</a>
            <a href="tagihan_denda.php" class="nav-link"><i class="bi bi-cash-stack"></i> Tagihan Denda</a>
            <a href="buku_populer.php" class="nav-link"><i class="bi bi-fire"></i> Buku Terpopuler</a>

            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold m-0">Katalog Buku</h4>
                    <p class="text-muted small mb-0">Temukan buku favoritmu di Perpustakaan 40</p>
                </div>
            </div>

            <div class="card custom-card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis, atau penerbit..." value="<?= $search ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php foreach($kategori_options as $ko){ ?>
                                    <option value="<?= $ko['id_kategori']; ?>" <?= $filter_kategori == $ko['id_kategori'] ? 'selected' : '' ?>><?= $ko['nama_kategori']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Cari Buku</button>
                            <a href="katalog_buku.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row">
                <?php if(mysqli_num_rows($buku) > 0): ?>
                    <?php while($b = mysqli_fetch_assoc($buku)): ?>
                        <div class="col-md-3 mb-4">
                            <div class="book-card position-relative">
                                <span class="badge-kategori"><?= $b['nama_kategori']; ?></span>
                                <button class="btn-detail-icon shadow-sm" data-bs-toggle="modal" data-bs-target="#detailModal<?= $b['id_buku']; ?>"><i class="bi bi-eye"></i></button>

                                <div class="cover-wrapper">
                                    <img src="uploads/<?= $b['cover']; ?>" class="book-cover" alt="Cover">
                                </div>
                                <div class="p-3 flex-grow-1 d-flex flex-column">
                                    <h6 class="fw-bold mb-1 text-truncate" title="<?= $b['judul']; ?>"><?= $b['judul']; ?></h6>
                                    <p class="text-muted mb-2 text-truncate" style="font-size: 12px;"><?= $b['penulis']; ?> (<?= $b['tahun_terbit']; ?>)</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                                        <div class="stok-status <?= $b['stok'] > 0 ? 'text-success' : 'text-danger'; ?>">
                                            <i class="bi <?= $b['stok'] > 0 ? 'bi-check-circle' : 'bi-x-circle'; ?> me-1"></i>
                                            <?= $b['stok'] > 0 ? 'Tersedia: '.$b['stok'] : 'Stok Habis'; ?>
                                        </div>
                                    </div>

                                    <div class="mt-auto">
                                        <?php if($b['stok'] > 0): ?>
                                            <a href="proses_pinjam.php?id=<?= $b['id_buku']; ?>" class="btn btn-warning w-100 shadow-sm" style="border-radius: 12px; padding: 10px; font-weight: bold;">
                                                <i class="bi bi-cart-plus me-2"></i>PINJAM SEKARANG
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary w-100 disabled" style="border-radius: 12px; padding: 10px;">
                                                STOK HABIS
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="detailModal<?= $b['id_buku']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius: 20px; border: none;">
                                    <div class="modal-body p-4">
                                        <div class="row">
                                            <div class="col-5">
                                                <img src="uploads/<?= $b['cover']; ?>" class="img-fluid rounded-4 shadow-sm" style="aspect-ratio: 4/5; object-fit: cover;">
                                            </div>
                                            <div class="col-7">
                                                <h5 class="fw-bold"><?= $b['judul']; ?></h5>
                                                <table class="table table-borderless table-sm small mt-3">
                                                    <tr><td class="text-muted" width="80">Penulis</td><td>: <?= $b['penulis']; ?></td></tr>
                                                    <tr><td class="text-muted">Penerbit</td><td>: <?= $b['penerbit']; ?></td></tr>
                                                    <tr><td class="text-muted">Tahun</td><td>: <?= $b['tahun_terbit']; ?></td></tr>
                                                    <tr><td class="text-muted">Kategori</td><td>: <span class="badge bg-secondary"><?= $b['nama_kategori']; ?></span></td></tr>
                                                </table>
                                            </div>
                                        </div>
                                        <hr>
                                        <h6 class="fw-bold">Sinopsis / Deskripsi:</h6>
                                        <p class="text-muted small"><?= !empty($b['deskripsi']) ? $b['deskripsi'] : 'Tidak ada deskripsi untuk buku ini.'; ?></p>
                                        <div class="mt-4 row g-2">
                                            <div class="col-8">
                                                <?php if($b['stok'] > 0): ?>
                                                    <a href="proses_pinjam.php?id=<?= $b['id_buku']; ?>" class="btn btn-warning w-100 shadow-sm" style="border-radius:12px; font-weight: bold;">
                                                        PINJAM SEKARANG
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-4">
                                                <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal" style="border-radius:12px;">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-book-half display-1 text-muted opacity-25"></i>
                        <p class="mt-3 text-muted">Yah, buku yang kamu cari tidak ditemukan...</p>
                    </div>
                <?php endif; ?>
            </div>

            <nav>
                <ul class="pagination">
                    <li class="page-item <?= $page<=1?'disabled':''; ?>">
                        <a class="page-link" href="?page=<?= $page-1; ?>&search=<?= $search; ?>&kategori=<?= $filter_kategori; ?>">« Prev</a>
                    </li>
                    <?php for($i=1;$i<=$total_page;$i++){ ?>
                        <li class="page-item <?= $i==$page?'active':''; ?>">
                            <a class="page-link" href="?page=<?= $i; ?>&search=<?= $search; ?>&kategori=<?= $filter_kategori; ?>"><?= $i; ?></a>
                        </li>
                    <?php } ?>
                    <li class="page-item <?= $page>=$total_page?'disabled':''; ?>">
                        <a class="page-link" href="?page=<?= $page+1; ?>&search=<?= $search; ?>&kategori=<?= $filter_kategori; ?>">Next »</a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>