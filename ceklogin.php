<?php
session_start();
require_once 'config/koneksi.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Mengecek data tidak boleh kosong
if (empty($email) || empty($password)) {
    echo "<script>
            alert('Email dan password tidak boleh kosong.');
            window.location.href = 'login.php';
          </script>";
    exit;
}

// Cek email
$stmt = $con->prepare("SELECT * FROM user WHERE email = :email");
$stmt->execute(['email' => $email]);

// Jika email tidak ditemukan
if ($stmt->rowCount() == 0) {
    echo "<script>
            alert('Email tidak terdaftar.');
            window.location.href = 'login.php';
          </script>";
    exit;
}

// Email ditemukan
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Cek password
if (password_verify($password, $data['password'])) {

    // Password benar, buat session
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['email'] = $data['email'];
    $_SESSION['role'] = $data['role'];

    echo "<script>
            alert('Login berhasil.');
            window.location.href = 'index.php';
          </script>";

} else {

    // Password salah
    echo "<script>
            alert('Email / password salah.');
            window.location.href = 'login.php';
          </script>";
    exit;
}
?>