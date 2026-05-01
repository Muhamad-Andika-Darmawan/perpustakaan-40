<?php
session_start();
include 'koneksi.php';

if ($_SESSION['level'] != "anggota") {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];
$denda_per_hari = 1000; 

// QUERY: Ambil semua yang belum Lunas
$sql = "SELECT peminjaman.*, buku.judul 
        FROM peminjaman 
        JOIN user ON peminjaman.id_user = user.id_user 
        JOIN buku ON peminjaman.id_buku = buku.id_buku 
        WHERE user.username = '$username' 
        AND peminjaman.status_denda != 'Lunas'"; 

$result = mysqli_query($koneksi, $sql);

// Inisialisasi variabel untuk pengecekan di bawah
$ada_denda_aktif = false; 
$grand_total = 0;
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tagihan Denda - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{background:#f4f6f9; font-size:14px;}
        .sidebar{background:#0b1b35; min-height:100vh; height:100vh; position:sticky; top:0; color:white; z-index: 1000;}
        .logo-box{width:40px; height:40px; background:#f59e0b; border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:bold;}
        .sidebar .nav-link{color:#cbd5e1; padding:10px 15px; border-radius:10px; margin:4px 0; display:flex; align-items:center; gap:10px; text-decoration:none;}
        .sidebar .nav-link.active{background:#f59e0b; color:white;}
        .menu-section{font-size:11px; letter-spacing:1px; color:#94a3b8; margin-top:20px; margin-bottom:8px;}
        .custom-card{border:none; border-radius:20px; box-shadow:0 5px 15px rgba(0,0,0,0.05); background: white; overflow: hidden;}
        .table-bordered-custom th { background: #f8fafc; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 11px; padding: 15px; border: 1px solid #e2e8f0; }
        .table-bordered-custom td { padding: 15px; vertical-align: middle; border: 1px solid #e2e8f0; }
        .alert-denda { border-radius: 15px; border: none; background: #fee2e2; color: #991b1b; }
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
            <a href="tagihan_denda.php" class="nav-link active"><i class="bi bi-cash-stack"></i> Tagihan Denda</a>
            <a href="buku_populer.php" class="nav-link"><i class="bi bi-fire"></i> Buku Terpopuler</a>
            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-5">
            <div class="mb-4">
                <h4 class="fw-bold m-0">Tagihan Denda</h4>
                <p class="text-muted small">Informasi denda keterlambatan pengembalian buku kamu.</p>
            </div>

            <div class="card custom-card">
                <div class="table-responsive">
<table class="table table-bordered-custom mb-0">
    <thead>
        <tr class="text-center">
            <th width="50">#</th>
            <th>Judul Buku</th>
            <th>Batas Kembali</th>
            <th>Tgl Kembali</th> <th>Status</th>
            <th>Total Denda</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $grand_total = 0;
        $ada_denda_aktif = false; 

        // Reset pointer result (opsional jika sudah dipanggil di atas)
        mysqli_data_seek($result, 0);

        while($row = mysqli_fetch_assoc($result)){ 
            $tgl_pinjam = $row['tanggal_peminjaman'];
            // Batas kembali (7 hari dari pinjam)
            $batas_kembali = date('Y-m-d', strtotime($tgl_pinjam . ' +7 days'));
            
            // Cek apakah sudah dikembalikan atau belum
            $sudah_balik = (!empty($row['tanggal_pengembalian']) && $row['tanggal_pengembalian'] != '0000-00-00');
            
            // Tanggal untuk hitung selisih
            $tgl_akhir = $sudah_balik ? $row['tanggal_pengembalian'] : date('Y-m-d');

            // Tampilkan baris HANYA jika denda di DB > 0 ATAU hari telat > 0
            if($row['denda'] > 0):
            $ada_denda_aktif = true; 
    
            // Logika Denda: Utamakan denda yang sudah tercatat di DB (dari Admin)
            // Jika di DB masih 0 tapi telat, baru hitung manual
            $total_denda = $row['denda'];
                
            $grand_total += $total_denda;
        ?>
        <tr>
            <td class="text-center text-muted"><?= $no++; ?></td>
            <td class="fw-bold"><?= $row['judul']; ?></td>
            <td class="text-center"><?= date('d M Y', strtotime($batas_kembali)); ?></td>
            <td class="text-center">
                <?php 
                    if($sudah_balik) {
                        echo date('d M Y', strtotime($row['tanggal_pengembalian']));
                    } else {
                        echo '<span class="text-muted small italic">Belum Kembali</span>';
                    }
                ?>
            </td>
            <td class="text-center">
                <?php if(!$sudah_balik): ?>
                    <span class="badge bg-danger">Masih Dipinjam</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Sudah Kembali</span>
                <?php endif; ?>
            </td>
            <td class="text-end fw-bold text-primary">
                Rp <?= number_format($total_denda, 0, ',', '.'); ?>
            </td>
        </tr>
        <?php 
            endif;
        } 
        ?>

        <?php if(!$ada_denda_aktif): ?>
        <tr>
            <td colspan="6" class="text-center py-5">
                <i class="bi bi-check-circle text-success opacity-25" style="font-size: 3rem;"></i>
                <p class="text-muted mt-2 mb-0">Yeay! Kamu tidak memiliki tagihan denda aktif.</p>
            </td>
        </tr>
        <?php endif; ?>
    </tbody>

    <?php if($ada_denda_aktif): ?>
    <tfoot class="table-light">
        <tr>
            <td colspan="5" class="text-end fw-bold py-3">TOTAL YANG HARUS DIBAYAR :</td>
            <td class="text-end fw-bold text-danger py-3" style="font-size: 16px;">
                Rp <?= number_format($grand_total, 0, ',', '.'); ?>
            </td>
        </tr>
    </tfoot>
    <?php endif; ?>
</table>
                </div>
            </div>

<?php if($ada_denda_aktif): ?> <div class="alert alert-denda mt-4 d-flex align-items-center p-3 shadow-sm">
    <i class="bi bi-info-circle-fill fs-4 me-3"></i>
    <div>
        <strong>Perhatian!</strong> Silakan lakukan pembayaran denda ke petugas perpustakaan.
    </div>
</div>
<?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>