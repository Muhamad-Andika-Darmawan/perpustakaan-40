<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $kelas = $_POST['kelas'];
    $nomor_absen = $_POST['nomor_absen'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);

        // Jika dia anggota, cek dulu kelas dan absennya
        if ($data['level'] == 'anggota') {
            if (!empty($kelas) && !empty($nomor_absen)) {
                $_SESSION['username']    = $data['username'];
                $_SESSION['level']       = $data['level'];
                $_SESSION['id_user']     = $data['id_user']; // ID disimpan di sini
                $_SESSION['kelas']       = $kelas;
                $_SESSION['nomor_absen'] = $nomor_absen;
                
                header("location:dashboard_anggota.php");
                exit;
            } else {
                echo "<script>alert('Anggota wajib mengisi Kelas dan Nomor Absen!'); window.location='login.php';</script>";
                exit;
            }
        } 
        // Jika dia admin/petugas (level lain)
        else {
            $_SESSION['username'] = $data['username'];
            $_SESSION['level']    = $data['level'];
            $_SESSION['id_user']  = $data['id_user'];
            
            header("location:index.php"); // Sesuaikan dashboard admin kamu
            exit;
        }

    } else {
        echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
    }
}
?>