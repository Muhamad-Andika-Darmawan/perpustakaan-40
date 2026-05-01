<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perpustakaan 40</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { border: none; border-radius: 24px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 400px; padding: 40px; background: white; }
        .btn-login { background: #f59e0b; color: white; border: none; border-radius: 12px; padding: 12px; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-login:hover { background: #d97706; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <img src="logo-smk.png" alt="Logo" class="me-3" style="width: 64px; height: auto;">
        <h3 class="fw-bold m-0">Login</h3>
        <p class="text-muted small">Perpustakaan Digital SMKN 40 Jakarta</p>
    </div>

    <form action="proses_login.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        
        <hr class="my-4 text-muted">
        <p class="text-center small text-muted">Khusus Anggota wajib isi dibawah ini:</p>
        
        <div class="mb-3">
            <label class="form-label small fw-bold">Kelas</label>
            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XI-RPL">
        </div>
        <div class="mb-4">
            <label class="form-label small fw-bold">Nomor Absen</label>
            <input type="number" name="nomor_absen" class="form-control" placeholder="Contoh: 15">
        </div>

        <button type="submit" name="login" class="btn-login">LOGIN</button>
    </form>
</div>

</body>
</html>