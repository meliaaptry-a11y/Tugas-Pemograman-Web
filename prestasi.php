<?php

// =====================================================
// SESSION
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// =====================================================
// FOLDER UPLOAD
// =====================================================

$folder = "uploads/prestasi/";


// Membuat folder jika belum ada
if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}


// =====================================================
// PROSES HAPUS FOTO
// =====================================================

if (isset($_POST['hapus'])) {

    $fileHapus = basename($_POST['file']);

    $pathFile = $folder . $fileHapus;

    if (file_exists($pathFile)) {

        unlink($pathFile);

    }

    header("Location: prestasi.php");
    exit;
}


// =====================================================
// PROSES UPLOAD FOTO
// =====================================================

if (isset($_POST['upload'])) {

    $nama = trim($_POST['nama']);

    $file = $_FILES['foto'];

    $namaFile = $file['name'];
    $tmpFile = $file['tmp_name'];
    $error = $file['error'];
    $ukuran = $file['size'];


    // Mengambil ekstensi
    $ekstensi = strtolower(
        pathinfo($namaFile, PATHINFO_EXTENSION)
    );


    // Format yang diperbolehkan
    $format = [
        'jpg',
        'jpeg',
        'png',
        'webp'
    ];


    // Maksimal 5 MB
    $maksimal = 5 * 1024 * 1024;


    // Validasi
    if ($nama == "") {

        $pesan = "Nama prestasi harus diisi.";

    } elseif ($error !== 0) {

        $pesan = "Terjadi kesalahan saat mengupload foto.";

    } elseif (!in_array($ekstensi, $format)) {

        $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP.";

    } elseif ($ukuran > $maksimal) {

        $pesan = "Ukuran foto maksimal 5 MB.";

    } else {


        // Membuat nama file baru
        $namaBaru =
            time() .
            "_" .
            uniqid() .
            "." .
            $ekstensi;


        // Lokasi file
        $lokasi = $folder . $namaBaru;


        // Upload
        if (
            move_uploaded_file(
                $tmpFile,
                $lokasi
            )
        ) {

            header("Location: prestasi.php");
            exit;

        } else {

            $pesan = "Foto gagal diupload.";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Prestasi - SI4B
    </title>


    <!-- ================================================= -->
    <!-- BOOTSTRAP CSS -->
    <!-- ================================================= -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- ================================================= -->
    <!-- BOOTSTRAP ICONS -->
    <!-- ================================================= -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


</head>


<body>


<!-- ===================================================== -->
<!-- NAVBAR -->
<!-- ===================================================== -->

<div class="container-fluid mb-3">

    <div class="row">

        <div class="col-12 p-0">

            <nav
                class="navbar navbar-expand-lg navbar-dark bg-danger">

                <div class="container">


                    <!-- LOGO -->

                    <a
                        class="navbar-brand"
                        href="index.php">

                        SI4B

                    </a>


                    <!-- TOMBOL MOBILE -->

                    <button
                        class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarNavAltMarkup"
                        aria-controls="navbarNavAltMarkup"
                        aria-expanded="false"
                        aria-label="Toggle navigation">

                        <span class="navbar-toggler-icon"></span>

                    </button>


                    <!-- MENU -->

                    <div
                        class="collapse navbar-collapse"
                        id="navbarNavAltMarkup">

                        <div class="navbar-nav mx-auto">


                            <!-- HOME -->

                            <a
                                class="nav-link px-3"
                                href="index.php">

                                <i class="bi bi-house-door"></i>

                                Home

                            </a>


                            <!-- NILAI -->

                            <a
                                class="nav-link px-3"
                                href="nilai.php">

                                <i class="bi bi-journal-text"></i>

                                Nilai

                            </a>


                            <!-- GALERI -->

                            <a
                                class="nav-link px-3"
                                href="galeri.php">

                                <i class="bi bi-images"></i>

                                Galeri

                            </a>


                            <!-- PRESTASI -->

                            <a
                                class="nav-link active px-3"
                                aria-current="page"
                                href="prestasi.php">

                                <i class="bi bi-trophy"></i>

                                Prestasi

                            </a>


                            <!-- USER UNTUK ADMIN -->

                            <?php

                            if (
                                isset($_SESSION['role']) &&
                                $_SESSION['role'] == "Admin"
                            ):

                            ?>

                                <a
                                    class="nav-link px-3"
                                    href="user.php">

                                    <i class="bi bi-people"></i>

                                    User

                                </a>

                            <?php endif; ?>


                        </div>

                    </div>

                </div>

            </nav>

        </div>

    </div>

</div>


<!-- ===================================================== -->
<!-- KONTEN -->
<!-- ===================================================== -->

<div class="container">


    <!-- ================================================= -->
    <!-- JUDUL -->
    <!-- ================================================= -->

    <div class="text-center mb-4">

        <h2>

            <i class="bi bi-trophy"></i>

            Prestasi

        </h2>


        <p class="text-muted">

            Daftar Prestasi Mahasiswa

        </p>

    </div>


    <!-- ================================================= -->
    <!-- PESAN ERROR -->
    <!-- ================================================= -->

    <?php if (isset($pesan)): ?>

        <div
            class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-triangle"></i>

            <?php
            echo htmlspecialchars($pesan);
            ?>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    <?php endif; ?>


    <!-- ================================================= -->
    <!-- TOMBOL UPLOAD -->
    <!-- ================================================= -->

    <div class="d-flex justify-content-end mb-4">

        <button
            type="button"
            class="btn btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#modalUpload">

            <i class="bi bi-cloud-upload"></i>

            Upload Prestasi

        </button>

    </div>


    <!-- ================================================= -->
    <!-- DAFTAR PRESTASI -->
    <!-- ================================================= -->

    <div class="row">


        <?php

        // Mengambil semua foto
        $files = glob(
            $folder . "*.{jpg,jpeg,png,webp}",
            GLOB_BRACE
        );


        // Jika tidak ada file
        if ($files === false) {

            $files = [];

        }


        // Foto terbaru ditampilkan lebih dulu
        usort(
            $files,
            function ($a, $b) {

                return filemtime($b) - filemtime($a);

            }
        );

        ?>


        <?php if (count($files) > 0): ?>


            <?php foreach ($files as $index => $file): ?>


                <!-- ================================================= -->
                <!-- CARD PRESTASI -->
                <!-- ================================================= -->

                <div class="col-md-4 col-lg-4 mb-4">

                    <div
                        class="card h-100 shadow-sm">


                        <!-- FOTO -->

                        <img
                            src="<?php
                                echo htmlspecialchars($file);
                            ?>"
                            class="card-img-top"
                            alt="Foto Prestasi"
                            style="
                                height:250px;
                                object-fit:cover;
                            ">


                        <!-- ISI CARD -->

                        <div
                            class="card-body text-center">


                            <div class="mb-2">

                                <i
                                    class="bi bi-trophy-fill text-warning"
                                    style="font-size:40px;">
                                </i>

                            </div>


                            <h5 class="card-title">

                                Prestasi Mahasiswa

                            </h5>


                            <p class="card-text text-muted">

                                Dokumentasi prestasi mahasiswa.

                            </p>


                            <!-- ================================================= -->
                            <!-- TOMBOL LIHAT -->
                            <!-- ================================================= -->

                            <button
                                type="button"
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#modalFoto<?php echo $index; ?>">

                                <i class="bi bi-eye"></i>

                                Lihat

                            </button>


                            <!-- ================================================= -->
                            <!-- TOMBOL HAPUS ADMIN -->
                            <!-- ================================================= -->

                            <?php

                            if (
                                isset($_SESSION['role']) &&
                                $_SESSION['role'] == "Admin"
                            ):

                            ?>


                                <form
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="
                                        return confirm(
                                            'Yakin ingin menghapus foto prestasi ini?'
                                        );
                                    ">


                                    <input
                                        type="hidden"
                                        name="file"
                                        value="<?php
                                            echo htmlspecialchars(
                                                basename($file)
                                            );
                                        ?>">


                                    <button
                                        type="submit"
                                        name="hapus"
                                        class="btn btn-outline-danger">

                                        <i class="bi bi-trash"></i>

                                        Hapus

                                    </button>


                                </form>


                            <?php endif; ?>


                        </div>

                    </div>

                </div>


                <!-- ================================================= -->
                <!-- MODAL LIHAT FOTO -->
                <!-- ================================================= -->

                <div
                    class="modal fade"
                    id="modalFoto<?php echo $index; ?>"
                    tabindex="-1"
                    aria-hidden="true">


                    <div
                        class="modal-dialog modal-lg modal-dialog-centered">


                        <div class="modal-content">


                            <!-- HEADER MODAL -->

                            <div
                                class="modal-header bg-danger text-white">


                                <h5 class="modal-title">

                                    <i class="bi bi-trophy"></i>

                                    Foto Prestasi

                                </h5>


                                <button
                                    type="button"
                                    class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"
                                    aria-label="Close">
                                </button>


                            </div>


                            <!-- FOTO -->

                            <div
                                class="modal-body text-center p-3">


                                <img
                                    src="<?php
                                        echo htmlspecialchars($file);
                                    ?>"
                                    class="img-fluid rounded"
                                    alt="Foto Prestasi"
                                    style="
                                        max-height:70vh;
                                        object-fit:contain;
                                    ">


                            </div>


                            <!-- FOOTER -->

                            <div
                                class="modal-footer">


                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">

                                    <i class="bi bi-arrow-left"></i>

                                    Kembali

                                </button>


                            </div>


                        </div>

                    </div>

                </div>


            <?php endforeach; ?>


        <?php else: ?>


            <!-- ================================================= -->
            <!-- BELUM ADA FOTO -->
            <!-- ================================================= -->

            <div class="col-12">

                <div
                    class="alert alert-info text-center">

                    <i class="bi bi-info-circle"></i>

                    Belum ada foto prestasi yang diupload.

                </div>

            </div>


        <?php endif; ?>


    </div>

</div>


<!-- ===================================================== -->
<!-- MODAL UPLOAD PRESTASI -->
<!-- ===================================================== -->

<div
    class="modal fade"
    id="modalUpload"
    tabindex="-1"
    aria-hidden="true">


    <div class="modal-dialog">


        <div class="modal-content">


            <!-- HEADER -->

            <div
                class="modal-header bg-danger text-white">


                <h5 class="modal-title">

                    <i class="bi bi-cloud-upload"></i>

                    Upload Prestasi

                </h5>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>


            </div>


            <!-- FORM -->

            <form
                method="POST"
                enctype="multipart/form-data">


                <div class="modal-body">


                    <!-- NAMA PRESTASI -->

                    <div class="mb-3">


                        <label class="form-label">

                            Nama Prestasi

                        </label>


                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Contoh: Juara 1 Lomba Web Design"
                            required>


                    </div>


                    <!-- FOTO -->

                    <div class="mb-3">


                        <label class="form-label">

                            Foto Prestasi

                        </label>


                        <input
                            type="file"
                            name="foto"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            required>


                        <div
                            class="form-text">

                            Format:
                            JPG, JPEG, PNG, WEBP.

                            Maksimal 5 MB.

                        </div>


                    </div>


                </div>


                <!-- FOOTER MODAL -->

                <div
                    class="modal-footer">


                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        <i class="bi bi-x-circle"></i>

                        Batal

                    </button>


                    <button
                        type="submit"
                        name="upload"
                        class="btn btn-danger">

                        <i class="bi bi-cloud-upload"></i>

                        Upload

                    </button>


                </div>


            </form>


        </div>

    </div>

</div>


<!-- ===================================================== -->
<!-- BOOTSTRAP JS -->
<!-- ===================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>