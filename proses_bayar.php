<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // LOGIKA BARU: Denda TIDAK di-nol-kan agar tetap muncul di laporan
    // Status diganti jadi 'Sudah Bayar' (sesuai ENUM database kamu)
    $query = "UPDATE peminjaman SET 
              status_denda = 'Lunas', 
              status_peminjaman = 'kembali' 
              WHERE id_peminjaman = '$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Pembayaran denda berhasil dilunasi!');
                window.location.href='denda.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("location:denda.php");
}
?>