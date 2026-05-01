<?php
include 'koneksi.php';

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* =========================
    LOGIKA FILTER & SEARCH
========================= */
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';
$filter_tingkat = isset($_GET['tingkat']) ? $_GET['tingkat'] : '';

$where = "WHERE peminjaman.status_denda IN ('Belum Bayar', 'Lunas')";

// 2. Tambahan filter jika ada pencarian
if($search != '') {
    $where .= " AND (user.username LIKE '%$search%' OR user.password LIKE '%$search%' OR buku.judul LIKE '%$search%')";
}
if($filter_jurusan != '') {
    $where .= " AND user.kelas LIKE '%$filter_jurusan%'";
}
if($filter_tingkat != '') {
    $where .= " AND user.kelas LIKE '$filter_tingkat'";
}

// 3. Query Ambil Data (Simpan ke variabel $data_denda agar sesuai dengan yang di bawah)
$sql = "SELECT peminjaman.*, user.username, user.kelas, user.password as nisn, buku.judul 
        FROM peminjaman 
        JOIN user ON peminjaman.id_user = user.id_user 
        JOIN buku ON peminjaman.id_buku = buku.id_buku 
        $where 
        ORDER BY peminjaman.id_peminjaman DESC LIMIT $start, $limit";
$data_denda = mysqli_query($koneksi, $sql);

// 4. Hitung Total untuk Pagination
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman JOIN user ON peminjaman.id_user = user.id_user JOIN buku ON peminjaman.id_buku = buku.id_buku $where");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_page = ceil($total_data / $limit);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Denda - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Style tetap disamakan dengan anggota.php */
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
            <a class="nav-link active" href="denda.php"><i class="bi bi-exclamation-triangle"></i> Denda</a>
            <div class="menu-section">LAPORAN</div>
            <a class="nav-link" href="laporan_peminjaman.php"><i class="bi bi-bar-chart"></i> Laporan Peminjaman</a>
            <a class="nav-link" href="buku_terpopuler.php"><i class="bi bi-graph-up"></i> Buku Terpopuler</a>
            <a class="nav-link text-danger mt-4" href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>

        <div class="col-md-10 p-4">
            <h4 class="mb-4">Data Denda Anggota</h4>

            <div class="card custom-card mb-4">
                <div class="card-body">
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
                                <option value="DKV" <?= $filter_jurusan == 'DKV 1' ? 'selected' : '' ?>>DKV 1 (Desain Komunikasi Visual 1)</option>
                                <option value="DKV" <?= $filter_jurusan == 'DKV 2' ? 'selected' : '' ?>>DKV 2 (Desain Komunikasi Visual 2)</option>
                                <option value="AK" <?= $filter_jurusan == 'AK' ? 'selected' : '' ?>>AK (Akuntansi)</option>
                                <option value="BR" <?= $filter_jurusan == 'BR' ? 'selected' : '' ?>>BR (Bisnis Retail)</option>
                                <option value="MP" <?= $filter_jurusan == 'MP' ? 'selected' : '' ?>>MP (Manajemen Perkantoran)</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                            <a href="denda.php" class="btn btn-secondary w-100">Reset</a>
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
                            <th>Nama Anggota (NISN)</th>
                            <th>Kelas</th>
                            <th>Buku Terkait</th>
                            <th class="text-center">Total Denda</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th> </tr>
                    </thead>
                        <tbody>
    <?php $no=$start+1; while($d = mysqli_fetch_assoc($data_denda)){ ?>
    <tr>
        <td class="text-center"><?= $no++; ?></td>
        <td><strong><?= $d['username']; ?></strong><br><small class="text-muted"><?= $d['nisn']; ?></small></td>
        <td><?= $d['kelas']; ?></td>
        <td><?= $d['judul']; ?></td>
        <td class="text-center fw-bold text-danger">
    <?php 
        if($d['denda'] > 0) {
            // Jika sudah ada angka denda tetap di database
            echo "Rp " . number_format($d['denda'], 0, ',', '.');
        } else {
            // HITUNG OTOMATIS: Ambil tgl kembali dan bandingkan dengan tgl SEKARANG
            $tgl_kembali = new DateTime($d['tanggal_pengembalian']);
            $tgl_skrg = new DateTime(); // Hari ini
            
            if ($tgl_skrg > $tgl_kembali) {
                $diff = $tgl_skrg->diff($tgl_kembali);
                $hari = $diff->days;
                $total_denda = $hari * 1000; // Denda 1.000 per hari
                echo "Rp " . number_format($total_denda, 0, ',', '.');
            } else {
                echo "Rp 0";
            }
        }
    ?>
</td>
        <td class="text-center">
    <?php if($d['status_denda'] == 'Lunas' || $d['status_denda'] == 'Sudah Bayar'): ?>
        <span class="badge bg-success">Lunas</span>
    <?php elseif($d['status_peminjaman'] == 'dipinjam'): ?>
        <span class="badge bg-danger">Terlambat (Belum Kembali)</span>
    <?php else: ?>
        <span class="badge bg-warning text-dark">Denda Tercatat</span>
    <?php endif; ?>
</td>
        <td class="text-center">
    <?php if($d['status_denda'] == 'Belum Bayar'): ?>
        <a href="proses_bayar.php?id=<?= $d['id_peminjaman']; ?>" 
           class="btn btn-sm btn-success fw-bold" 
           onclick="return confirm('Apakah denda sudah dibayar lunas?')">
           <i class="bi bi-check-circle me-1"></i> Bayar Lunas
        </a>
    <?php else: ?>
        - <?php endif; ?>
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