<?php
include 'koneksi.php';

// Pagination setup - Disamakan dengan gaya katalog.php
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

/* =========================
    LOGIKA FILTER & SEARCH
========================= */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';
$filter_tingkat = isset($_GET['tingkat']) ? $_GET['tingkat'] : '';

$where = "WHERE 1=1";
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
$total = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user $where");
$total_row = mysqli_fetch_assoc($total);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);

// Ambil data anggota dengan filter
$anggota = mysqli_query($koneksi, "SELECT * FROM user $where ORDER BY level ASC, kelas ASC, nomor_absen ASC LIMIT $start, $limit");

/* =========================
    OPERASI CRUD
========================= */

// Tambah Anggota
if(isset($_POST['tambah'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];
    $kelas = ($level == 'Admin') ? '-' : $_POST['kelas'];
    $nomor_absen = ($level == 'Admin') ? '0' : $_POST['nomor_absen'];

    mysqli_query($koneksi, "INSERT INTO user (username, password, level, kelas, nomor_absen) 
                VALUES ('$username', '$password', '$level', '$kelas', '$nomor_absen')");
    header("Location: anggota.php?page=$page");
    exit;
}

// Edit Anggota
if(isset($_POST['edit'])) {
    $id_user = $_POST['id_user'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];
    $kelas = ($level == 'Admin') ? '-' : $_POST['kelas'];
    $nomor_absen = ($level == 'Admin') ? '0' : $_POST['nomor_absen'];

    mysqli_query($koneksi, "UPDATE user SET 
                username='$username', password='$password', level='$level', 
                kelas='$kelas', nomor_absen='$nomor_absen' 
                WHERE id_user='$id_user'");
    header("Location: anggota.php?page=$page");
    exit;
}

// Hapus Anggota
if(isset($_GET['hapus'])) {
    $id_user = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM user WHERE id_user='$id_user'");
    header("Location: anggota.php?page=$page");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Anggota - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* CSS DISAMAKAN DENGAN KATALOG.PHP */
        body{background:#f4f6f9;font-size:14px;}
        .sidebar{
            background:#0b1b35;
            min-height:100vh;
            height:100vh;
            position:sticky;
            top:0;
            color:white;
        }
        .logo-box{
            width:40px;height:40px;background:#f59e0b;border-radius:10px;
            display:flex;align-items:center;justify-content:center;font-weight:bold;
        }
        .sidebar-title{font-weight:600;font-size:16px;}
        .sidebar-sub{font-size:12px;color:#94a3b8;}
        .sidebar .nav-link{
            color:#cbd5e1;padding:10px 15px;border-radius:10px;
            margin:4px 0;display:flex;align-items:center;gap:10px;text-decoration:none;
        }
        .sidebar .nav-link:hover{background:#132a52;color:white;}
        .sidebar .nav-link.active{background:#f59e0b;color:white;}
        .menu-section{font-size:11px;letter-spacing:1px;color:#94a3b8;margin-top:20px;margin-bottom:8px;}
        
        .custom-card{
            border:none;border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);padding:20px;
        }

        /* TABEL STYLE */
        .table thead{background:#f9fafb;border-bottom:2px solid #d1d5db;}
        .table th{font-weight:600;font-size:13px;color:#475569;padding:15px 10px;}
        .table td{border:1px solid #e5e7eb;vertical-align:middle;background:#f8fafc;padding:12px 10px;}
        .table tbody tr:nth-child(even) td{background:#f1f5f9;}

        .btn-action{
            width:36px;height:36px;display:flex;align-items:center;
            justify-content:center;border-radius:8px;font-size:16px;border:none;
        }
        .btn-edit{background:#f59e0b;color:white;}
        .btn-delete{background:#e63946;color:white;}

        /* PAGINATION DISAMAKAN */
        .pagination{justify-content:center;margin-top:20px;display:flex;gap:5px;}
        .page-link{color:#6b7280;border-color:#d1d5db;}
        .page-item.active .page-link{background:#374151;color:white;border-color:#374151;}
        .page-link:hover{color:#9ca3af;}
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
            <a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link" href="katalog.php"><i class="bi bi-book"></i> Katalog Buku</a>
            <a class="nav-link active" href="anggota.php"><i class="bi bi-people"></i> Data Anggota</a>
            <div class="menu-section">TRANSAKSI</div>
            <a class="nav-link" href="peminjaman.php"><i class="bi bi-arrow-left-right"></i> Peminjaman</a>
            <a class="nav-link" href="pengembalian.php"><i class="bi bi-arrow-return-left"></i> Pengembalian</a>
            <a class="nav-link" href="denda.php"><i class="bi bi-exclamation-triangle"></i> Denda</a>
            <div class="menu-section">LAPORAN</div>
            <a class="nav-link" href="laporan_peminjaman.php"><i class="bi bi-bar-chart"></i> Laporan Peminjaman</a>
            <a class="nav-link" href="buku_terpopuler.php"><i class="bi bi-graph-up"></i>Buku Terpopuler</a>
            <a class="nav-link text-danger mt-4" href="logout.php"><i class="bi bi-box-arrow-right"></i> Log Out</a>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Data Anggota</h4>
                <button class="btn btn-warning shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="bi bi-plus-lg"></i> Tambah Anggota
                </button>
            </div>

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
                                <option value="DKV 1" <?= $filter_jurusan == 'DKV 1' ? 'selected' : '' ?>>DKV 1 (Desain Komunikasi Visual 1)</option>
                                <option value="DKV 2" <?= $filter_jurusan == 'DKV 2' ? 'selected' : '' ?>>DKV 2 (Desain Komunikasi Visual 2)</option>
                                <option value="AK" <?= $filter_jurusan == 'AK' ? 'selected' : '' ?>>AK (Akuntansi)</option>
                                <option value="BR" <?= $filter_jurusan == 'BR' ? 'selected' : '' ?>>BR (Bisnis Retail)</option>
                                <option value="MP" <?= $filter_jurusan == 'MP' ? 'selected' : '' ?>>MP (Manajemen Perkantoran)</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                            <a href="anggota.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">#</th>
                                <th>Username</th>
                                <th>Password (NISN)</th>
                                <th>Level</th>
                                <th>Kelas</th>
                                <th>No. Absen</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=$start+1; while($a=mysqli_fetch_assoc($anggota)){ ?>
                            <tr>
                                <td class="px-4"><?= $no++; ?></td>
                                <td><?= $a['username']; ?></td>
                                <td><?= $a['password']; ?></td>
                                <td>
                                    <span class="badge <?= trim($a['level']) == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                      <?= $a['level']; ?>
                                    </span>
                                </td>
                                <td><?= $a['kelas']; ?></td>
                                <td><?= $a['nomor_absen']; ?></td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?= $a['id_user']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="?hapus=<?= $a['id_user']; ?>&page=<?= $page; ?>" class="btn-action btn-delete" onclick="return confirm('Hapus?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $a['id_user']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST">
                                            <input type="hidden" name="id_user" value="<?= $a['id_user']; ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Anggota</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?= $a['username']; ?>" required></div>
                                                <div class="mb-3"><label class="form-label">Password (NISN)</label><input type="text" name="password" class="form-control" value="<?= $a['password']; ?>" required></div>
                                                <div class="mb-3">
                                                    <label class="form-label">Level</label>
                                                    <select name="level" class="form-select selectLevelEdit" data-id="<?= $a['id_user']; ?>">
                                                        <option value="Admin" <?= $a['level']=='Admin'?'selected':''; ?>>Admin</option>
                                                        <option value="Anggota" <?= $a['level']=='Anggota'?'selected':''; ?>>Anggota</option>
                                                    </select>
                                                </div>
                                                <div id="fieldsEdit<?= $a['id_user']; ?>" style="display: <?= $a['level']=='Admin'?'none':'block'; ?>;">
                                                    <div class="mb-3"><label class="form-label">Kelas</label><input type="text" name="kelas" class="form-control" value="<?= $a['kelas']; ?>"></div>
                                                    <div class="mb-3"><label class="form-label">Nomor Absen</label><input type="number" name="nomor_absen" class="form-control" value="<?= $a['nomor_absen']; ?>"></div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="edit" class="btn btn-warning">Update Data</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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

<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Nama Lengkap" required></div>
                    <div class="mb-3"><input type="text" name="password" class="form-control" placeholder="Password / NISN" required></div>
                    <div class="mb-3">
                        <select name="level" id="levelTambah" class="form-select" required>
                            <option value="">-- Pilih Level --</option>
                            <option value="Admin">Admin</option>
                            <option value="Anggota">Anggota</option>
                        </select>
                    </div>
                    <div id="fieldsTambah" style="display: none;">
                        <div class="mb-3"><input type="text" id="kelasTambah" name="kelas" class="form-control" placeholder="Kelas (Contoh: XI-RPL)"></div>
                        <div class="mb-3"><input type="number" id="absenTambah" name="nomor_absen" class="form-control" placeholder="Nomor Absen"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-warning">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // JS DISAMAKAN LOGIKANYA
    document.getElementById('levelTambah').addEventListener('change', function() {
        const fields = document.getElementById('fieldsTambah');
        const kls = document.getElementById('kelasTambah');
        const abs = document.getElementById('absenTambah');
        if(this.value === 'Admin') {
            fields.style.display = 'none';
            kls.required = false; abs.required = false;
        } else {
            fields.style.display = 'block';
            kls.required = true; abs.required = true;
        }
    });

    document.querySelectorAll('.selectLevelEdit').forEach(select => {
        select.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const fields = document.getElementById('fieldsEdit' + id);
            fields.style.display = (this.value === 'Admin') ? 'none' : 'block';
        });
    });
</script>
</body>
</html>