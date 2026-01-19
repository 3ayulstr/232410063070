<?php
// Mulai sesi PHP
session_start();

// Cek jika pengguna sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: pages/dashboard.php");
    exit;
}

// Sertakan file koneksi database
require_once 'includes/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ffffffff, #ffffffff, #f1f1f1ff);
            /* Warna latar belakang ringan */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="card shadow-lg border-0">
            <div class="card-header" class="btn w-100" style="background-image: linear-gradient(to right,  #fa66daff, #e67eddff, #fc6fbcff 100%); color: #d65d96ff; border: none;">
                <h4 class="mb-0">APLIKASI KASIR</h4>
                <small>Silahkan masukkan Username dan Password Anda</small>
            </div>

            <div class="card-body">
                <?php
                // Menampilkan pesan error dari proses login
                if (isset($_SESSION['login_error'])) {
                    echo '<div class="alert alert-danger" role="alert">' . $_SESSION['login_error'] . '</div>';
                    unset($_SESSION['login_error']); // Hapus pesan error setelah ditampilkan
                }
                ?>

                <form action="actions/login_process.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn w-100" style="background-image: linear-gradient(to right, #ff79c7ff, #f880bcff, #f75fb2ff 100%); color: #ec93c4ff; border: none;">LOGIN</button>
                </form>
            </div>

            <div class="card-footer text-center text-muted">
                &copy; 2025 Kasir App
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>