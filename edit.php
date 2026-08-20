<?php
require_once 'config/koneksi.php';

/*
    Ambil ID dari URL
    Contoh:
    edit.php?id=5
*/
$id = $_GET['id'];

/*
    Cari data berdasarkan ID
*/
$cari = $con->prepare("SELECT * FROM www WHERE id = ?");
$cari->execute([$id]);

/*
    Jika data tidak ditemukan
*/
if ($cari->rowCount() == 0) {

    echo "<script>
            alert('Data tidak ditemukan.');
            window.location.href = 'index.php';
          </script>";

    exit;
}

/*
    Jika data ditemukan
*/
$data = $cari->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Edit Data Nilai</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body>

    <?php require_once 'config/menu.php'; ?>

    <div class="container mt-4">

        <div class="row">

            <div class="col-md-6 mx-auto">

                <div class="card">

                    <!-- Header -->
                    <div class="card-header bg-dark text-white">

                        <h5 class="mb-0">
                            <i class="bi bi-pencil-square"></i>
                            Form Edit Nilai
                        </h5>

                    </div>


                    <!-- Body -->
                    <div class="card-body">

                        <form action="update.php"
                            method="POST">


                            <!-- ID -->
                            <input type="hidden"
                                name="id"
                                value="<?= $data['id']; ?>">


                            <!-- NIM -->
                            <div class="mb-3">

                                <label class="form-label">
                                    NIM
                                </label>

                                <input type="number"
                                    name="nim"
                                    value="<?= htmlspecialchars($data['nim']); ?>"
                                    class="form-control"
                                    readonly>

                            </div>


                            <!-- Nama -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Nama
                                </label>

                                <input type="text"
                                    name="nama"
                                    value="<?= htmlspecialchars($data['nama']); ?>"
                                    class="form-control"
                                    required>

                            </div>


                            <!-- Jurusan -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Jurusan
                                </label>

                                <select name="jurusan"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        -- Pilih Jurusan --
                                    </option>

                                    <option value="Sistem Informasi"
                                        <?= $data['jurusan'] == 'Sistem Informasi' ? 'selected' : ''; ?>>
                                        Sistem Informasi
                                    </option>

                                    <option value="Informatika"
                                        <?= $data['jurusan'] == 'Informatika' ? 'selected' : ''; ?>>
                                        Informatika
                                    </option>

                                    <option value="Manajemen Informatika"
                                        <?= $data['jurusan'] == 'Manajemen Informatika' ? 'selected' : ''; ?>>
                                        Manajemen Informatika
                                    </option>

                                </select>

                            </div>


                            <!-- Mata Kuliah -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Mata Kuliah
                                </label>

                                <select name="matakuliah"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        -- Pilih Mata Kuliah --
                                    </option>

                                    <option value="Basis Data"
                                        <?= $data['matakuliah'] == 'Basis Data' ? 'selected' : ''; ?>>
                                        Basis Data
                                    </option>

                                    <option value="Pemrograman Web"
                                        <?= $data['matakuliah'] == 'Pemrograman Web' ? 'selected' : ''; ?>>
                                        Pemrograman Web
                                    </option>

                                    <option value="Sistem Informasi"
                                        <?= $data['matakuliah'] == 'Sistem Informasi' ? 'selected' : ''; ?>>
                                        Sistem Informasi
                                    </option>

                                    <option value="Pemrograman Berorientasi Objek"
                                        <?= $data['matakuliah'] == 'Pemrograman Berorientasi Objek' ? 'selected' : ''; ?>>
                                        Pemrograman Berorientasi Objek
                                    </option>

                                    <option value="Analisis dan Perancangan Sistem"
                                        <?= $data['matakuliah'] == 'Analisis dan Perancangan Sistem' ? 'selected' : ''; ?>>
                                        Analisis dan Perancangan Sistem
                                    </option>

                                </select>

                            </div>


                            <!-- UTS -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Nilai UTS
                                </label>

                                <input type="number"
                                    name="uts"
                                    value="<?= $data['uts']; ?>"
                                    class="form-control"
                                    min="0"
                                    max="100"
                                    required>

                            </div>


                            <!-- UAS -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Nilai UAS
                                </label>

                                <input type="number"
                                    name="uas"
                                    value="<?= $data['uas']; ?>"
                                    class="form-control"
                                    min="0"
                                    max="100"
                                    required>

                            </div>


                            <!-- Kehadiran -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Nilai Kehadiran
                                </label>

                                <input type="number"
                                    name="kehadiran"
                                    value="<?= $data['kehadiran']; ?>"
                                    class="form-control"
                                    min="0"
                                    max="100"
                                    required>

                            </div>


                            <!-- Tugas -->
                            <div class="mb-3">

                                <label class="form-label">
                                    Nilai Tugas
                                </label>

                                <input type="number"
                                    name="tugas"
                                    value="<?= $data['tugas']; ?>"
                                    class="form-control"
                                    min="0"
                                    max="100"
                                    required>

                            </div>


                            <!-- Tombol -->
                            <div class="d-grid gap-2">

                                <button name="update"
                                    type="submit"
                                    class="btn btn-dark">

                                    <i class="bi bi-save-fill"></i>
                                    Update

                                </button>

                                <a href="index.php"
                                    class="btn btn-secondary">

                                    <i class="bi bi-arrow-left"></i>
                                    Kembali

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>