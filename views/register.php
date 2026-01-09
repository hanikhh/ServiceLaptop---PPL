<?php
session_start();
include '../controller/config/config.php';

// Buat CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $csrf_token = $_POST['csrf_token'];

    // Validasi CSRF Token
    if ($csrf_token !== $_SESSION['csrf_token']) {
        $_SESSION['error'] = "Token tidak valid.";
        header('Location: register.php');
        exit();
    }

    // Validasi password
    $password_requirements = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[a-zA-Z0-9]{8,16}$/";
    if (!preg_match($password_requirements, $password)) {
        $_SESSION['error'] = "Format password tidak valid.";
        header('Location: register.php');
        exit();
    }

    // Cek username sudah ada
    $check_user = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $check_user);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['error'] = "Username sudah terdaftar.";
        header('Location: register.php');
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Password tidak cocok.";
        header('Location: register.php');
        exit();
    }

    // Simpan password dengan hash
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Registrasi berhasil. Silakan login.";
        header('Location: login.php');
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan.";
        header('Location: register.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/registrasi.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="default-theme">

    <div class="wrapper">
        <section class="form-container">
            <form action="register.php" method="POST" class="register-form" novalidate>
                <h2 class="text-center">Daftar Akun</h2>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['error'];
                                                    unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="group">
                        <input type="text" id="username" name="username" class="form-control" required placeholder="Masukkan username" autocomplete="username">
                    </div>


                    <label for="password">Password
                        <span class="password-hint" data-tooltip="Petunjuk Password">❓</span>
                    </label>

                    <div class="password-wrapper">
                        <div class="group">
                            <input type="password" id="password" name="password" class="form-control" required placeholder="Masukkan password" minlength="8" autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁</button>
                        </div>
                    </div>
                </div>

                <div class="password-strength-hint" id="password-strength-hint">
                    <h4>Kriteria Password Kuat:</h4>
                    <ul>
                        <li class="length">Minimal 8 karakter</li>
                        <li class="uppercase">Mengandung huruf besar</li>
                        <li class="lowercase">Mengandung huruf kecil</li>
                        <li class="number">Mengandung angka</li>
                        <li class="special">Mengandung karakter spesial</li>
                    </ul>
                </div>

                <div class="input-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <div class="group">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Ulangi password" minlength="8" autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">👁</button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">Daftar</button>

                <div class="link-container mt-3">
                    <p class="text-center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                </div>
            </form>
        </section>
    </div>

    <script>
        function togglePassword(id) {
            let input = document.getElementById(id);
            input.type = input.type === "password" ? "text" : "password";
        }

        document.addEventListener("DOMContentLoaded", function() {
            const themeToggle = document.getElementById("theme-toggle");
            const body = document.body;
            let theme = localStorage.getItem("theme") || document.cookie.split("; ").find(row => row.startsWith("theme="))?.split("=")[1];

            function updateTheme() {
                if (theme === "light") {
                    body.classList.add("light-mode");
                    body.classList.remove("dark-mode");
                    themeToggle.textContent = "☀ Mode Terang";
                } else {
                    body.classList.add("dark-mode");
                    body.classList.remove("light-mode");
                    themeToggle.textContent = "🌙 Mode Gelap";
                }
            }
            updateTheme();

            themeToggle.addEventListener("click", function() {
                theme = body.classList.contains("dark-mode") ? "light" : "dark";
                localStorage.setItem("theme", theme);
                document.cookie = "theme=" + theme + "; path=/";
                updateTheme();
            });
        });
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const hint = document.getElementById('password-strength-hint');
            hint.style.display = 'block';

            const lengthCheck = password.length >= 8;
            const uppercaseCheck = /[A-Z]/.test(password);
            const lowercaseCheck = /[a-z]/.test(password);
            const numberCheck = /[0-9]/.test(password);
            const specialCheck = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

            document.querySelector('.length').classList.toggle('valid', lengthCheck);
            document.querySelector('.uppercase').classList.toggle('valid', uppercaseCheck);
            document.querySelector('.lowercase').classList.toggle('valid', lowercaseCheck);
            document.querySelector('.number').classList.toggle('valid', numberCheck);
            document.querySelector('.special').classList.toggle('valid', specialCheck);
        });

        // Optional: Sembunyikan hint jika input kosong
        document.getElementById('password').addEventListener('blur', function() {
            if (this.value === '') {
                document.getElementById('password-strength-hint').style.display = 'none';
            }
        });
    </script>
</body>

</html>