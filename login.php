<?php
// filepath: c:\xampp\htdocs\project\login.php
session_start();
require_once 'db.php'; // koneksi ke database (file: db.php')

$error = '';
$reg_error = '';
$reg_success = false;
$prefill_user = $_GET['user'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Registrasi
    if (isset($_POST['register'])) {
        $r_user = trim($_POST['reg_username'] ?? '');
        $r_pass = $_POST['reg_password'] ?? '';
        if ($r_user === '' || $r_pass === '') {
            $reg_error = "Masukkan username dan password untuk membuat akun.";
        } else {
            // cek apakah username sudah ada
            $chk = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $chk->bind_param('s', $r_user);
            $chk->execute();
            $chk->store_result();
            if ($chk->num_rows > 0) {
                $reg_error = "Username sudah digunakan.";
            } else {
                $hash = password_hash($r_pass, PASSWORD_DEFAULT);
                $ins = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
                $ins->bind_param('ss', $r_user, $hash);
                if ($ins->execute()) {
                    // sukses, redirect kembali ke login dengan prefill username
                    $ins->close();
                    header("Location: login.php?registered=1&user=" . urlencode($r_user));
                    exit;
                } else {
                    $reg_error = "Gagal membuat akun.";
                }
            }
            $chk->close();
        }
    } else {
    // Login
        $user = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';

        if ($user !== '' && $pass !== '') {
            $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
            $stmt->bind_param('s', $user);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id, $username, $hash, $role);
                $stmt->fetch();
                if (password_verify($pass, $hash)) {
                    // login sukses
                    $_SESSION['login'] = true;
                    $_SESSION['user_id'] = $id;
                    $_SESSION['username'] = $username;
                    $_SESSION['role'] = $role;
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Username atau password salah!";
                }
            } else {
                $error = "Username atau password salah!";
            }
            $stmt->close();
        } else {
            $error = "Masukkan username dan password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Buku Tamu Digital</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php include 'loader.php'; ?>
<body class="login-bg">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-left" style="background: url('./img/beranda.jpeg') center center/cover no-repeat;">
                <div class="login-img-overlay">
                    <div class="login-img-title">
                        <b>BUKU TAMU DIGITAL</b><br>
                    </div>
                </div>
            </div>
            <div class="login-right">
                <h2 class="login-title">Halaman Login<br>Buku Tamu Digital </h2>
                <div class="login-subtitle"></div>

                <!-- pesan setelah registrasi -->
                <?php if(isset($_GET['registered'])): ?>
                    <div class="alert alert-success py-2">Akun berhasil dibuat. Silakan login.</div>
                <?php endif; ?>

                <!-- error login -->
                <?php if($error): ?>
                    <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <!-- tampilkan form login kecuali apabila user ingin registrasi (lihat link) -->
                <?php if(!isset($_GET['show']) || $_GET['show'] !== 'register'): ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control login-input" placeholder="Enter Email Address..." required autofocus value="<?= htmlspecialchars($prefill_user) ?>">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control login-input" placeholder="Password" required>
                    </div>
                    <button class="btn login-btn w-100 mb-3" type="submit">Login</button>
                    <hr>
                    <div class="text-center">
                        <a href="?show=register" class="login-link">Create an Account!</a>
                    </div>
                </form>

                <!-- form registrasi -->
                <?php else: ?>
                <?php if($reg_error): ?>
                    <div class="alert alert-danger py-2"><?= htmlspecialchars($reg_error) ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <input type="text" name="reg_username" class="form-control login-input" placeholder="Username" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="reg_password" class="form-control login-input" placeholder="Password" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn login-btn w-100" type="submit" name="register">Create Account</button>
                        <a href="login.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>

                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>