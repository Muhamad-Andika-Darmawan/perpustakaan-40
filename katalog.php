<?php
include 'koneksi.php';

/* =========================
    LOGIKA FILTER & SEARCH
========================= */
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$where = "WHERE 1=1";
if($search != '') {
    $where .= " AND (buku.judul LIKE '%$search%' OR buku.penulis LIKE '%$search%' OR buku.penerbit LIKE '%$search%')";
}
if($filter_kategori != '') {
    $where .= " AND buku.id_kategori = '$filter_kategori'";
}

/* =========================
   PAGINATION
========================= */
$limit = 15; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_q = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku $where");
$total_row = mysqli_fetch_assoc($total_q);
$total_data = $total_row['total'];
$total_page = ceil($total_data / $limit);

$buku = mysqli_query($koneksi, "
    SELECT buku.*, kategori.nama_kategori
    FROM buku
    JOIN kategori ON buku.id_kategori = kategori.id_kategori
    $where
    ORDER BY buku.id_buku DESC
    LIMIT $start, $limit
");

$kategori_query = mysqli_query($koneksi, "SELECT * FROM kategori");
$kategori_options = [];
while($row = mysqli_fetch_assoc($kategori_query)) {
    $kategori_options[] = $row;
}

/* =========================
    TAMBAH BUKU (DIPERBAIKI)
========================= */
if(isset($_POST['tambah'])){
    $judul=$_POST['judul'];
    $penulis=$_POST['penulis'];
    $tahun=$_POST['tahun'];
    $deskripsi=$_POST['deskripsi'];
    $penerbit=$_POST['penerbit'];
    $stok=$_POST['stok'];
    $id_kategori=$_POST['id_kategori'];

    $cover=$_FILES['cover']['name'];
    $tmp=$_FILES['cover']['tmp_name'];

    if($cover!=""){
        move_uploaded_file($tmp,"uploads/".$cover);
        mysqli_query($koneksi,"INSERT INTO buku (judul, penulis, tahun_terbit, deskripsi, penerbit, stok, id_kategori, cover) VALUES ('$judul','$penulis','$tahun','$deskripsi','$penerbit','$stok','$id_kategori','$cover')");
    } else {
        mysqli_query($koneksi,"INSERT INTO buku (judul, penulis, tahun_terbit, deskripsi, penerbit, stok, id_kategori) VALUES ('$judul','$penulis','$tahun','$deskripsi','$penerbit','$stok','$id_kategori')");
    }

    header("Location:katalog.php");
    exit;
}

/* =========================
    HAPUS BUKU
========================= */
if(isset($_GET['hapus'])){
    $id=$_GET['hapus'];
    mysqli_query($koneksi,"DELETE FROM buku WHERE id_buku='$id'");
    header("Location:katalog.php");
    exit;
}

/* =========================
    EDIT BUKU (DIPERBAIKI)
========================= */
if(isset($_POST['edit'])){
    $id=$_POST['id_buku'];
    $judul=$_POST['judul'];
    $penulis=$_POST['penulis'];
    $tahun=$_POST['tahun'];
    $deskripsi=$_POST['deskripsi'];
    $penerbit=$_POST['penerbit'];
    $stok=$_POST['stok'];
    $id_kategori=$_POST['id_kategori'];

    $cover=$_FILES['cover']['name'];
    $tmp=$_FILES['cover']['tmp_name'];

    if($cover!=""){
        move_uploaded_file($tmp,"uploads/".$cover);
        mysqli_query($koneksi,"UPDATE buku SET judul='$judul', penulis='$penulis', tahun_terbit='$tahun', deskripsi='$deskripsi', penerbit='$penerbit', stok='$stok', id_kategori='$id_kategori', cover='$cover' WHERE id_buku='$id'");
    }else{
        mysqli_query($koneksi,"UPDATE buku SET judul='$judul', penulis='$penulis', tahun_terbit='$tahun', deskripsi='$deskripsi', penerbit='$penerbit', stok='$stok', id_kategori='$id_kategori' WHERE id_buku='$id'");
    }

    header("Location:katalog.php");
    exit;
}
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
        .table{table-layout:fixed;width:100%;}
        .col-no{width:50px;text-align:center;}
        .col-cover{width:170px;text-align:center;}
        .col-judul{width:150px;text-align:center;}
        .col-deskripsi{width:220px;text-align:center;}
        .col-kategori{width:150px;text-align:center;}
        .col-penulis{width:170px;text-align:center;}
        .col-penerbit{width:170px;text-align:center;}
        .col-tahun{width:90px;text-align:center;}
        .col-stok{width:70px;text-align:center;}
        .col-aksi{width:120px;text-align:center;}
        .table thead{background:#f9fafb;border-bottom:2px solid #d1d5db;}
        .table th{font-weight:600;font-size:13px;color:#475569;border-bottom:2px solid #d1d5db;}
        .table tbody tr td{border:1px solid #e5e7eb;vertical-align:top;background:#f8fafc;word-wrap:break-word;}
        .table tbody tr:nth-child(even) td{background:#f1f5f9;}
        .cover-preview{width:160px;border-radius:10px;margin-top:10px;}
        .cover-preview-table{width:150px;border-radius:10px;display:block;margin:auto;}
        .btn-action{width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:8px;font-size:16px;border:none;}
        .btn-edit{background:#f59e0b;color:white;}
        .btn-delete{background:#e63946;color:white;}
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
                    <div class="sidebar-sub">Admin Panel</div>
                </div>
            </div>
            <div class="menu-section">UTAMA</div>
            <a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link active" href="katalog.php"><i class="bi bi-book"></i> Katalog Buku</a>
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

        <div class="col-md-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Katalog Buku</h4>
    <button type="button" class="btn btn-warning px-3" data-bs-toggle="modal" data-bs-target="#modalKelolaKategori">
    <i class="bi bi-tags-fill me-1"></i> Kelola Kategori
</button>
</div>

            <div class="card custom-card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Tambah Buku</h5>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3"><input type="text" name="judul" class="form-control" placeholder="Judul Buku" required></div>
                            <div class="col-md-6 mb-3">
                                <select name="id_kategori" class="form-control" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach($kategori_options as $ko){ ?>
                                        <option value="<?= $ko['id_kategori']; ?>"><?= $ko['nama_kategori']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3"><input type="text" name="penulis" class="form-control" placeholder="Penulis" required></div>
                            <div class="col-md-6 mb-3"><input type="number" name="tahun" class="form-control" placeholder="Tahun Terbit" required></div>
                            <div class="col-md-6 mb-3"><input type="text" name="penerbit" class="form-control" placeholder="Penerbit" required></div>
                            <div class="col-md-6 mb-3"><input type="number" name="stok" class="form-control" placeholder="Stok" required></div>
                            <div class="col-md-12 mb-3"><textarea name="deskripsi" class="form-control" placeholder="Deskripsi"></textarea></div>
                            <div class="col-md-12 mb-3">
                                <label>Cover Buku</label>
                                <input type="file" id="coverInput" name="cover" class="form-control">
                                <img id="coverPreview" class="cover-preview d-none">
                            </div>
                            <div class="col-md-12">
                                <button type="button" id="hapusCoverBtn" class="btn btn-secondary">Hapus Cover</button>
                                <button type="submit" name="tambah" class="btn btn-warning">Simpan Buku</button>
                            </div>
                        </div>
                    </form>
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
                            <a href="katalog.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card custom-card">
                <div class="card-body p-0">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="col-no px-4 py-3">#</th>
                                <th class="col-cover py-3">Cover</th>
                                <th class="col-judul py-3">Judul</th>
                                <th class="col-deskripsi py-3">Deskripsi</th>
                                <th class="col-kategori py-3">Kategori</th>
                                <th class="col-penulis py-3">Penulis</th>
                                <th class="col-penerbit py-3">Penerbit</th>
                                <th class="col-tahun py-3">Tahun</th>
                                <th class="col-stok py-3">Stok</th>
                                <th class="col-aksi py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=$start+1; while($b=mysqli_fetch_assoc($buku)){ ?>
                            <tr>
                                <td class="col-no px-4"><?= $no++; ?></td>
                                <td class="col-cover"><img src="uploads/<?= $b['cover']; ?>" class="cover-preview-table" onerror="this.src='https://via.placeholder.com/90x120?text=No+Cover'"></td>
                                <td class="col-judul"><?= $b['judul']; ?></td>
                                <td class="col-deskripsi"><?= $b['deskripsi']; ?></td>
                                <td class="col-kategori"><?= $b['nama_kategori']; ?></td>
                                <td class="col-penulis"><?= $b['penulis']; ?></td>
                                <td class="col-penerbit"><?= $b['penerbit']; ?></td>
                                <td class="col-tahun"><?= $b['tahun_terbit']; ?></td>
                                <td class="col-stok"><?= $b['stok']; ?></td>
                                <td class="col-aksi">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editModal<?= $b['id_buku']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="katalog.php?hapus=<?= $b['id_buku']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal<?= $b['id_buku']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="modal-header"><h5 class="modal-title">Edit Buku</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id_buku" value="<?= $b['id_buku']; ?>">
                                                <div class="mb-2"><label>Judul</label><input type="text" name="judul" class="form-control" value="<?= $b['judul']; ?>" required></div>
                                                <div class="mb-2"><label>Kategori</label>
                                                    <select name="id_kategori" class="form-select">
                                                        <?php foreach($kategori_options as $ko){ ?>
                                                            <option value="<?= $ko['id_kategori']; ?>" <?= $b['id_kategori']==$ko['id_kategori']?'selected':'' ?>><?= $ko['nama_kategori']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="mb-2"><label>Penulis</label><input type="text" name="penulis" class="form-control" value="<?= $b['penulis']; ?>" required></div>
                                                <div class="mb-2"><label>Penerbit</label><input type="text" name="penerbit" class="form-control" value="<?= $b['penerbit']; ?>" required></div>
                                                <div class="mb-2"><label>Tahun</label><input type="number" name="tahun" class="form-control" value="<?= $b['tahun_terbit']; ?>" required></div>
                                                <div class="mb-2"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?= $b['stok']; ?>" required></div>
                                                <div class="mb-2"><label>Deskripsi</label><textarea name="deskripsi" class="form-control"><?= $b['deskripsi']; ?></textarea></div>
                                                <div class="mb-2"><label>Ganti Cover</label><input type="file" name="cover" class="form-control"></div>
                                            </div>
                                            <div class="modal-footer"><button type="submit" name="edit" class="btn btn-warning">Update</button></div>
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

<div class="modal fade" id="modalKelolaKategori" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Kelola Kategori Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="proses_kategori.php" method="POST" class="d-flex gap-2 mb-4">
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori baru..." required>
                    <button type="submit" name="tambah" class="btn btn-warning px-4">Tambah</button>
                </form>

                <label class="fw-bold mb-2">Daftar Kategori Saat Ini:</label>
                <div class="list-group">
                    <?php 
                    // Kita ambil lagi data kategori terbaru
                    $list_kat = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                    while($lk = mysqli_fetch_assoc($list_kat)){ 
                    ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-start-0 border-end-0 px-0">
                        <span><?= $lk['nama_kategori']; ?></span>
                        <a href="proses_kategori.php?hapus=<?= $lk['id_kategori']; ?>" 
                        class="btn-action btn-delete" 
                        style="text-decoration: none;"
                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                        <i class="bi bi-trash"></i>
                        </a>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /* PREVIEW COVER */
    const coverInput=document.getElementById("coverInput");
    const preview=document.getElementById("coverPreview");
    coverInput.addEventListener("change",function(){
        const file=this.files[0];
        if(file){
            const reader=new FileReader();
            reader.onload=function(e){ preview.src=e.target.result; preview.classList.remove("d-none"); }
            reader.readAsDataURL(file);
        }
    });
    /* HAPUS COVER */
    document.getElementById("hapusCoverBtn").onclick=function(){
        coverInput.value=""; preview.src=""; preview.classList.add("d-none");
    }
</script>
</body>
</html>