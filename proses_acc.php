<?php
include 'koneksi.php';
$id = $_GET['id'];
$tgl_pinjam = date('Y-m-d');
$tgl_deadline = date('Y-m-d', strtotime('+7 days'));

// Ambil ID Buku untuk kurangi stok
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_buku FROM peminjaman WHERE id_peminjaman = '$id'"));
$id_buku = $data['id_buku'];

// 1. Kurangi Stok
mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
// 2. Update Tanggal & Status
mysqli_query($koneksi, "UPDATE peminjaman SET 
    tanggal_peminjaman = '$tgl_pinjam', 
    tanggal_pengembalian = '$tgl_deadline', 
    status_peminjaman = 'dipinjam' 
    WHERE id_peminjaman = '$id'");

header("location:peminjaman.php?pesan=berhasil_acc");
?>