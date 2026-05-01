<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$tgl_kembali_asli = date('Y-m-d');

// 1. Ambil data peminjaman untuk cek stok buku
$cek = mysqli_query($koneksi, "SELECT id_buku, status_peminjaman FROM peminjaman WHERE id_peminjaman = '$id'");
$data = mysqli_fetch_assoc($cek);
$id_buku = $data['id_buku'];
$status_lama = $data['status_peminjaman'];

// 2. Jika statusnya masih 'dipinjam', maka kembalikan stok buku ke perpustakaan
if ($status_lama == 'dipinjam') {
    mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");
}

// 3. Update status peminjaman jadi 'kembali' dan biarkan denda 0 (Manual)
// Kita tidak pakai rumus matematika lagi di sini
$query_update = "UPDATE peminjaman SET 
                status_peminjaman = 'kembali', 
                tanggal_pengembalian = '$tgl_kembali_asli',
                denda = '0', 
                status_denda = 'Tidak Ada' 
                WHERE id_peminjaman = '$id'";

if (mysqli_query($koneksi, $query_update)) {
    echo "<script>alert('Buku berhasil dikembalikan! Silakan set denda jika ada keterlambatan/kerusakan.'); window.location='riwayat_buku.php';</script>";
} else {
    echo "<script>alert('Gagal memproses pengembalian.'); window.location='riwayat_pinjam.php';</script>";
}
?>