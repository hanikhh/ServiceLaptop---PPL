<?php
session_start();
include '../controller/config/config.php';

// Buat CSRF Token jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $csrf_token = $_POST['csrf_token'];

    // Validasi CSRF Token
    if ($csrf_token !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Token tidak valid.";
        header('Location: login.php');
        exit();
    }

    // Cek username di database
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // Jika username ditemukan dan password cocok
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header('Location: pelanggan.php'); // Arahkan ke dashboard
        exit();
    } else {
        $_SESSION['error'] = "Username atau password salah.";
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="default-theme">

    <div class="wrapper">
        <section class="form-container">
            <form action="login.php" method="POST" class="login-form" novalidate>
                <h2 class="text-center">Login</h2>

                <!-- Pesan Error -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_SESSION['error']);
                        unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                <!-- Input Username -->
                <div class="mb-3 input-container">
                    <input type="text" class="form-control" name="username" required placeholder="Masukkan username" autocomplete="off">
                </div>

                <!-- Input Password -->
                <div class="mb-3 password-container">
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password" autocomplete="off">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <svg viewBox="0 0 24 24" class="eye-icon">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg viewBox="0 0 24 24" class="lock-icon" style="display:none">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </button>
                    </div>
                </div>


                <!-- Tombol Login -->
                <button type="submit" class="btn btn-primary w-100">Login</button>

                <!-- Link Registrasi -->
                <div class="link-container mt-3">
                    <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
                </div>
            </form>
        </section>
    </div>

    <!-- JavaScript -->
    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const toggleButton = input.nextElementSibling;
            const eyeIcon = toggleButton.querySelector('.eye-icon');
            const lockIcon = toggleButton.querySelector('.lock-icon');

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.style.display = "none";
                lockIcon.style.display = "block";
            } else {
                input.type = "password";
                eyeIcon.style.display = "block";
                lockIcon.style.display = "none";
            }
        }
    </script>
</body>

</html>