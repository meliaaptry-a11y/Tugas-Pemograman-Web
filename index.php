<?php
session_start();
require_once 'config/koneksi.php';

if (empty($_SESSION['nama'])) {
    echo "<script>
            window.location.href = 'login.php';
        </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <?php require_once 'config/menu.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h1>Selamat Datang <?= $_SESSION['nama']; ?></h1>
                        <i><?= $_SESSION['email']; ?> | <?= $_SESSION['role']; ?></i>
                        <br>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- js -->
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>