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
// CEK DATA
// =====================================================

if (!isset($_POST['simpan'])) {

    header("Location: user.php");
    exit;

}


// =====================================================
// AMBIL DATA
// =====================================================

$nama = trim($_POST['nama']);

$email = trim($_POST['email']);

$password = $_POST['password'];

$role = $_POST['role'];


// ID hanya ada saat EDIT

$id = isset($_POST['id'])
    ? intval($_POST['id'])
    : 0;


// =====================================================
// VALIDASI
// =====================================================

if (
    $nama == "" ||
    $email == "" ||
    $role == ""
) {

    echo "<script>

        alert('Data nama, email dan role wajib diisi!');

        window.location='user.php';

    </script>";

    exit;

}


// =====================================================
// CEK EMAIL
// =====================================================

if ($id > 0) {

    // Saat edit, email user lain tidak boleh sama

    $cek = $con->prepare(
        "SELECT id FROM user
         WHERE email = ?
         AND id != ?"
    );

    $cek->execute([
        $email,
        $id
    ]);

} else {

    // Saat tambah

    $cek = $con->prepare(
        "SELECT id FROM user
         WHERE email = ?"
    );

    $cek->execute([
        $email
    ]);

}


if ($cek->fetch()) {

    echo "<script>

        alert('Email sudah digunakan!');

        window.location='user.php';

    </script>";

    exit;

}


// =====================================================
// TAMBAH DATA
// =====================================================

if ($id == 0) {


    // Password wajib untuk user baru

    if ($password == "") {

        echo "<script>

            alert('Password wajib diisi!');

            window.location='user.php';

        </script>";

        exit;

    }


    // Hash password

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    // Simpan

    $sql = $con->prepare(
        "INSERT INTO user
        (nama, email, password, role)
        VALUES (?, ?, ?, ?)"
    );


    $sql->execute([
        $nama,
        $email,
        $passwordHash,
        $role
    ]);


}


// =====================================================
// EDIT DATA
// =====================================================

else {


    // Jika password diisi,
    // password ikut diubah

    if ($password != "") {


        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        $sql = $con->prepare(
            "UPDATE user
             SET nama = ?,
                 email = ?,
                 password = ?,
                 role = ?
             WHERE id = ?"
        );


        $sql->execute([
            $nama,
            $email,
            $passwordHash,
            $role,
            $id
        ]);


    }


    // Jika password kosong,
    // password lama tetap digunakan

    else {


        $sql = $con->prepare(
            "UPDATE user
             SET nama = ?,
                 email = ?,
                 role = ?
             WHERE id = ?"
        );


        $sql->execute([
            $nama,
            $email,
            $role,
            $id
        ]);

    }

}


// =====================================================
// KEMBALI KE USER
// =====================================================

header("Location: user.php");

exit;

?>