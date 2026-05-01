<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_peminjaman = $_POST['id_peminjaman'];
    $nominal_denda = $_POST['nominal_denda'];

    // Tentukan status denda berdasarkan nominal
    // Jika diisi 0, maka statusnya 'Tidak Ada', jika > 0 maka 'Belum Bayar'
    if ($nominal_denda > 0) {
        $status_denda = 'Belum Bayar';
    } else {
        $status_denda = 'Tidak Ada';
    }

    // Update database
    $query = "UPDATE peminjaman SET 
              denda = '$nominal_denda', 
              status_denda = '$status_denda' 
              WHERE id_peminjaman = '$id_peminjaman'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Denda berhasil diperbarui!'); window.location='pengembalian.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui denda.'); window.location='pengembalian.php';</script>";
    }
}
?>