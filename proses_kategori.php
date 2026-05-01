<?php
include 'koneksi.php';

// PROSES TAMBAH
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    $query = mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    
    if ($query) {
        header("Location: katalog.php");
    } else {
        echo "<script>alert('Gagal menambah kategori!'); window.location.href='katalog.php';</script>";
    }
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // VALIDASI: Cek apakah kategori ini sedang dipakai oleh buku?
    $cek_buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_kategori = '$id'");
    
    if (mysqli_num_rows($cek_buku) > 0) {
        // Jika dipakai, jangan hapus (agar tidak error databasenya)
        echo "<script>
                alert('Kategori tidak bisa dihapus karena masih ada buku yang menggunakan kategori ini!');
                window.location.href='katalog.php';
              </script>";
    } else {
        // Jika tidak dipakai, hapus
        mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori = '$id'");
        header("Location: katalog.php");
    }
}
?>