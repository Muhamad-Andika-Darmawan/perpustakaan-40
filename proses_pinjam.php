<?php
session_start();
include 'koneksi.php';

$id_buku = $_GET['id'];
$id_user = $_SESSION['id_user'];

// Di file proses_pinjam.php, ubah query INSERT-nya jadi:
$tgl_sekarang = date('Y-m-d');
$q = "INSERT INTO peminjaman (id_user, id_buku, tanggal_peminjaman, tanggal_pengembalian, status_peminjaman, denda, status_denda) 
      VALUES ('$id_user', '$id_buku', NULL, NULL, 'menunggu', 0, 'Tidak Ada')";
// Catatan: Jika kamu punya kolom 'tgl_pengajuan', masukkan $tgl_sekarang ke situ.
if (mysqli_query($koneksi, $q)) {
    header("location:riwayat_buku.php?pesan=berhasil_pinjam");
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>