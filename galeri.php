<?php

session_start();

require_once 'config/koneksi.php';


// =====================================================
// PROSES HAPUS GAMBAR
// =====================================================

if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);


    // Ambil nama gambar terlebih dahulu

    $sql = $con->prepare(
        "SELECT gambar FROM galeri WHERE id = ?"
    );

    $sql->execute([$id]);

    $data = $sql->fetch(PDO::FETCH_ASSOC);


    if ($data) {

        $namaGambar = $data['gambar'];

        $lokasiGambar = "img/" . $namaGambar;


        // Hapus file gambar

        if (file_exists($lokasiGambar)) {

            unlink($lokasiGambar);

        }


        // Hapus data dari database

        $hapus = $con->prepare(
            "DELETE FROM galeri WHERE id = ?"
        );

        $hapus->execute([$id]);

    }


    header("Location: galeri.php");

    exit;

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
        Galeri - SI4B
    </title>


    <!-- Bootstrap -->

    <link
        rel="stylesheet"
        href="css/bootstrap.min.css">


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>


<body>


<!-- ===================================================== -->
<!-- MENU -->
<!-- ===================================================== -->

<?php require_once 'config/menu.php'; ?>


<!-- ===================================================== -->
<!-- KONTEN -->
<!-- ===================================================== -->

<div class="container">


    <div class="row">

        <div class="col-md-12">


            <div class="card shadow-sm">


                <!-- ================================================= -->
                <!-- HEADER -->
                <!-- ================================================= -->

                <div class="card-header bg-danger text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-images"></i>

                        Galeri

                    </h5>

                </div>


                <!-- ================================================= -->
                <!-- BODY -->
                <!-- ================================================= -->

                <div class="card-body">


                    <!-- ================================================= -->
                    <!-- TOMBOL TAMBAH -->
                    <!-- ================================================= -->

                    <div class="text-end mb-3">


                        <button
                            type="button"
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#tambahData">


                            <i class="bi bi-plus-circle"></i>

                            Tambah Data


                        </button>


                    </div>


                    <!-- ================================================= -->
                    <!-- DATA GALERI -->
                    <!-- ================================================= -->

                    <div class="row">


                        <?php


                        $sql = $con->query(
                            "SELECT * FROM galeri ORDER BY id DESC"
                        );


                        while (
                            $row =
                            $sql->fetch(PDO::FETCH_ASSOC)
                        ):

                        ?>


                            <!-- ================================================= -->
                            <!-- CARD GAMBAR -->
                            <!-- ================================================= -->

                            <div class="col-md-4 mb-4">


                                <div
                                    class="card h-100 shadow-sm">


                                    <!-- GAMBAR -->

                                    <img
                                        src="img/<?= htmlspecialchars($row['gambar']); ?>"
                                        class="card-img-top"
                                        alt="<?= htmlspecialchars($row['caption']); ?>"
                                        style="
                                            height:250px;
                                            object-fit:cover;
                                            cursor:pointer;
                                        "
                                        data-bs-toggle="modal"
                                        data-bs-target="#foto<?= $row['id']; ?>">


                                    <!-- BODY CARD -->

                                    <div
                                        class="card-body">


                                        <p
                                            class="card-text">

                                            <?= htmlspecialchars(
                                                $row['caption']
                                            ); ?>

                                        </p>


                                    </div>


                                    <!-- FOOTER CARD -->

                                    <div
                                        class="card-footer bg-white">


                                        <!-- LIHAT -->

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#foto<?= $row['id']; ?>">


                                            <i class="bi bi-eye"></i>

                                            Lihat


                                        </button>


                                        <!-- HAPUS -->

                                        <a
                                            href="galeri.php?hapus=<?= $row['id']; ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="
                                                return confirm(
                                                    'Yakin ingin menghapus foto ini?'
                                                );
                                            ">


                                            <i class="bi bi-trash"></i>

                                            Hapus


                                        </a>


                                    </div>


                                </div>


                            </div>


                            <!-- ================================================= -->
                            <!-- MODAL LIHAT FOTO -->
                            <!-- ================================================= -->

                            <div
                                class="modal fade"
                                id="foto<?= $row['id']; ?>"
                                tabindex="-1"
                                aria-hidden="true">


                                <div
                                    class="modal-dialog modal-lg modal-dialog-centered">


                                    <div
                                        class="modal-content">


                                        <!-- HEADER -->

                                        <div
                                            class="modal-header bg-danger text-white">


                                            <h5
                                                class="modal-title">

                                                <i
                                                    class="bi bi-images">
                                                </i>

                                                Galeri


                                            </h5>


                                            <button
                                                type="button"
                                                class="btn-close btn-close-white"
                                                data-bs-dismiss="modal">
                                            </button>


                                        </div>


                                        <!-- FOTO -->

                                        <div
                                            class="modal-body text-center">


                                            <img
                                                src="img/<?= htmlspecialchars($row['gambar']); ?>"
                                                class="img-fluid rounded"
                                                alt="<?= htmlspecialchars($row['caption']); ?>"
                                                style="
                                                    max-height:70vh;
                                                    object-fit:contain;
                                                ">


                                            <p
                                                class="mt-3 mb-0">

                                                <?= htmlspecialchars(
                                                    $row['caption']
                                                ); ?>


                                            </p>


                                        </div>


                                        <!-- FOOTER -->

                                        <div
                                            class="modal-footer">


                                            <button
                                                type="button"
                                                class="btn btn-secondary"
                                                data-bs-dismiss="modal">


                                                <i
                                                    class="bi bi-arrow-left">
                                                </i>

                                                Kembali


                                            </button>


                                        </div>


                                    </div>


                                </div>


                            </div>


                        <?php endwhile; ?>


                    </div>


                </div>


            </div>


        </div>

    </div>

</div>


<!-- ===================================================== -->
<!-- MODAL TAMBAH DATA -->
<!-- ===================================================== -->

<div
    class="modal fade"
    id="tambahData"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    tabindex="-1"
    aria-hidden="true">


    <div class="modal-dialog">


        <div class="modal-content">


            <!-- HEADER -->

            <div
                class="modal-header bg-danger text-white">


                <h5
                    class="modal-title">


                    <i
                        class="bi bi-plus-circle">
                    </i>

                    Tambah Data Galeri


                </h5>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>


            </div>


            <!-- FORM -->

            <form
                action="galeri_upload.php"
                method="POST"
                enctype="multipart/form-data">


                <div class="modal-body">


                    <!-- GAMBAR -->

                    <div class="mb-3">


                        <label
                            class="form-label">

                            Gambar

                        </label>


                        <input
                            id="gambar"
                            name="gambar"
                            class="form-control"
                            type="file"
                            accept="image/*"
                            required>


                    </div>


                    <!-- CAPTION -->

                    <div class="mb-3">


                        <label
                            class="form-label">

                            Caption

                        </label>


                        <input
                            id="caption"
                            name="caption"
                            class="form-control"
                            type="text"
                            placeholder="Masukkan caption"
                            required>


                    </div>


                </div>


                <!-- FOOTER -->

                <div
                    class="modal-footer">


                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">


                        <i
                            class="bi bi-x-circle">
                        </i>

                        Batal


                    </button>


                    <button
                        name="cetak"
                        type="submit"
                        class="btn btn-danger">


                        <i
                            class="bi bi-save-fill">
                        </i>

                        Simpan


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
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>