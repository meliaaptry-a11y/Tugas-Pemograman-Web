<?php

session_start();
require_once 'config/koneksi.php';


// =====================================================
// CEK ADMIN
// =====================================================

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {

    header("Location: index.php");
    exit;

}


// =====================================================
// PROSES HAPUS USER
// =====================================================

if (isset($_GET['hapus'])) {

    $id = intval($_GET['hapus']);

    // Jangan hapus akun yang sedang login
    if (isset($_SESSION['id']) && $_SESSION['id'] == $id) {

        echo "<script>
                alert('Akun yang sedang digunakan tidak boleh dihapus!');
                window.location='user.php';
              </script>";

        exit;
    }

    $sql = $con->prepare(
        "DELETE FROM user WHERE id = ?"
    );

    $sql->execute([$id]);

    header("Location: user.php");
    exit;
}


// =====================================================
// AMBIL DATA UNTUK EDIT
// =====================================================

$dataEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = intval($_GET['edit']);

    $sqlEdit = $con->prepare(
        "SELECT * FROM user WHERE id = ?"
    );

    $sqlEdit->execute([$idEdit]);

    $dataEdit = $sqlEdit->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Data User - SI4B</title>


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


<!-- MENU -->

<?php require_once 'config/menu.php'; ?>


<!-- ===================================================== -->
<!-- KONTEN -->
<!-- ===================================================== -->

<div class="container mt-4">

    <div class="row">

        <div class="col-md-12">


            <div class="card shadow-sm">


                <!-- HEADER -->

                <div class="card-header bg-danger text-white">

                    <h5 class="mb-0">

                        <i class="bi bi-people"></i>

                        Data User

                    </h5>

                </div>


                <!-- BODY -->

                <div class="card-body">


                    <!-- TOMBOL TAMBAH -->

                    <div class="text-end mb-3">

                        <button
                            type="button"
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#tambahData">

                            <i class="bi bi-person-plus"></i>

                            Tambah Data

                        </button>

                    </div>


                    <!-- ================================================= -->
                    <!-- TABEL -->
                    <!-- ================================================= -->

                    <div class="table-responsive">

                        <table
                            class="table table-bordered table-striped table-hover">


                            <thead class="table-danger">

                                <tr>

                                    <th>No</th>

                                    <th>Nama</th>

                                    <th>Email</th>

                                    <th>Role</th>

                                    <th>Aksi</th>

                                </tr>

                            </thead>


                            <tbody>


                                <?php

                                $no = 1;

                                $sql = $con->query(
                                    "SELECT * FROM user ORDER BY id DESC"
                                );


                                while (
                                    $row =
                                    $sql->fetch(PDO::FETCH_ASSOC)
                                ):

                                ?>


                                    <tr>


                                        <td>

                                            <?= $no++; ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $row['nama']
                                            ); ?>

                                        </td>


                                        <td>

                                            <?= htmlspecialchars(
                                                $row['email']
                                            ); ?>

                                        </td>


                                        <td>


                                            <?php if (
                                                $row['role'] == 'Admin'
                                            ): ?>

                                                <span class="badge bg-danger">

                                                    Admin

                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-secondary">

                                                    User

                                                </span>

                                            <?php endif; ?>


                                        </td>


                                        <td>


                                            <!-- ================= -->
                                            <!-- EDIT -->
                                            <!-- ================= -->

                                            <a
                                                href="user.php?edit=<?= $row['id']; ?>"
                                                class="btn btn-sm btn-warning">

                                                <i class="bi bi-pencil-square"></i>

                                                Edit

                                            </a>


                                            <!-- ================= -->
                                            <!-- HAPUS -->
                                            <!-- ================= -->

                                            <a
                                                href="user.php?hapus=<?= $row['id']; ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus user ini?');">

                                                <i class="bi bi-trash"></i>

                                                Hapus

                                            </a>


                                        </td>


                                    </tr>


                                <?php endwhile; ?>


                            </tbody>


                        </table>

                    </div>


                </div>

            </div>


        </div>

    </div>

</div>


<!-- ===================================================== -->
<!-- MODAL TAMBAH / EDIT -->
<!-- ===================================================== -->

<div
    class="modal fade"
    id="tambahData"
    tabindex="-1"
    aria-hidden="true">


    <div class="modal-dialog">


        <div class="modal-content">


            <!-- HEADER -->

            <div class="modal-header bg-danger text-white">


                <h5 class="modal-title">

                    <?php if ($dataEdit): ?>

                        <i class="bi bi-pencil-square"></i>

                        Edit Data User

                    <?php else: ?>

                        <i class="bi bi-person-plus"></i>

                        Tambah Data User

                    <?php endif; ?>

                </h5>


                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>


            </div>


            <!-- FORM -->

            <form
                action="user_simpan.php"
                method="POST">


                <div class="modal-body">


                    <!-- ID UNTUK EDIT -->

                    <?php if ($dataEdit): ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $dataEdit['id']; ?>">

                    <?php endif; ?>


                    <!-- NAMA -->

                    <div class="mb-3">

                        <label class="form-label">

                            Nama

                        </label>


                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama"
                            value="<?= $dataEdit ? htmlspecialchars($dataEdit['nama']) : ''; ?>"
                            required>

                    </div>


                    <!-- EMAIL -->

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>


                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            value="<?= $dataEdit ? htmlspecialchars($dataEdit['email']) : ''; ?>"
                            required>

                    </div>


                    <!-- PASSWORD -->

                    <div class="mb-3">

                        <label class="form-label">

                            Password

                        </label>


                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="<?= $dataEdit ? 'Kosongkan jika tidak ingin mengubah password' : 'Masukkan password'; ?>"
                            <?= $dataEdit ? '' : 'required'; ?>>


                        <?php if ($dataEdit): ?>

                            <small class="text-muted">

                                Kosongkan jika password tidak ingin diubah.

                            </small>

                        <?php endif; ?>


                    </div>


                    <!-- ROLE -->

                    <div class="mb-3">

                        <label class="form-label">

                            Role

                        </label>


                        <select
                            name="role"
                            class="form-select"
                            required>


                            <option value="">

                                -- Pilih Role --

                            </option>


                            <option
                                value="Admin"
                                <?= ($dataEdit && $dataEdit['role'] == 'Admin') ? 'selected' : ''; ?>>

                                Admin

                            </option>


                            <option
                                value="User"
                                <?= ($dataEdit && $dataEdit['role'] == 'User') ? 'selected' : ''; ?>>

                                User

                            </option>


                        </select>

                    </div>


                </div>


                <!-- FOOTER -->

                <div class="modal-footer">


                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        <i class="bi bi-x-circle"></i>

                        Batal

                    </button>


                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-danger">

                        <i class="bi bi-save"></i>

                        <?= $dataEdit ? 'Simpan Perubahan' : 'Simpan'; ?>

                    </button>


                </div>


            </form>


        </div>

    </div>

</div>


<!-- Bootstrap JS -->

<script
    src="js/bootstrap.bundle.min.js">
</script>


<!-- ===================================================== -->
<!-- BUKA MODAL OTOMATIS SAAT EDIT -->
<!-- ===================================================== -->

<?php if ($dataEdit): ?>

<script>

    document.addEventListener("DOMContentLoaded", function () {

        var modal = new bootstrap.Modal(
            document.getElementById('tambahData')
        );

        modal.show();

    });

</script>

<?php endif; ?>


</body>

</html>