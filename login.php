<?php
session_start();
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ef1d1d, #c33470);
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .login-header {
            text-align: center;
            padding: 30px 20px 10px;
        }

        .login-icon {
            width: 75px;
            height: 75px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #010a17;
            color: white;
            font-size: 35px;
        }

        .login-header h3 {
            margin-top: 15px;
            font-weight: bold;
        }

        .login-header p {
            color: #b72121;
        }

        .login-body {
            padding: 20px 35px 35px;
        }

        .form-control {
            height: 48px;
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: #f61c2b;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .btn-login {
            height: 48px;
            border-radius: 10px;
            font-weight: bold;
            background: #f61c2b;
            border: none;
        }

        .btn-login:hover {
            background: #f61c2b;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-header">

            <div class="login-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <h3>Selamat Datang</h3>
            <p>Silakan login untuk melanjutkan</p>

        </div>

        <div class="login-body">

            <form action="ceklogin.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-envelope"></i> Email
                    </label>

                    <input
                        id="email"
                        name="email"
                        class="form-control"
                        type="email"
                        placeholder="Masukkan email"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-lock"></i> Password
                    </label>

                    <input
                        id="password"
                        name="password"
                        class="form-control"
                        type="password"
                        placeholder="Masukkan password"
                        required>
                </div>

                <div class="d-grid">
                    <button
                        name="cetak"
                        type="submit"
                        class="btn btn-danger btn-login">

                        <i class="bi bi-box-arrow-in-right"></i>
                        Login

                    </button>
                </div>

            </form>

        </div>

    </div>

    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>
