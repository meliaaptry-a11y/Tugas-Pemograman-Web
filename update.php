<?php
require_once 'config/koneksi.php';

// Ambil data dari form edit
$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$matakuliah = $_POST['matakuliah'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];
$kehadiran = $_POST['kehadiran'];
$tugas = $_POST['tugas'];

// Cek data kosong
if (
    empty($id) ||
    empty($nim) ||
    empty($nama) ||
    empty($jurusan) ||
    empty($matakuliah) ||
    $uts === '' ||
    $uas === '' ||
    $kehadiran === '' ||
    $tugas === ''
) {

    echo "<script>
            alert('Data tidak boleh kosong.');
            window.location.href = 'index.php';
          </script>";

    exit;
}


// =============================
// HITUNG NILAI AKHIR
// =============================

$nilai_akhir =
    ($uts * 0.20) +
    ($uas * 0.20) +
    ($kehadiran * 0.30) +
    ($tugas * 0.30);


// =============================
// TENTUKAN GRADE
// =============================

if ($nilai_akhir >= 80) {

    $grade = "A";

} elseif ($nilai_akhir >= 70) {

    $grade = "B";

} elseif ($nilai_akhir >= 60) {

    $grade = "C";

} elseif ($nilai_akhir >= 50) {

    $grade = "D";

} else {

    $grade = "E";
}


// =============================
// TENTUKAN KETERANGAN
// =============================

if (
    $grade == "A" ||
    $grade == "B" ||
    $grade == "C"
) {

    $keterangan = "LULUS";

} else {

    $keterangan = "TIDAK LULUS";
}


// =============================
// UPDATE DATA
// =============================

$update = $con->prepare("
    UPDATE www SET
        nim = :nim,
        nama = :nama,
        jurusan = :jurusan,
        matakuliah = :matakuliah,
        uts = :uts,
        uas = :uas,
        kehadiran = :kehadiran,
        tugas = :tugas,
        nilai_akhir = :nilai_akhir,
        grade = :grade,
        keterangan = :keterangan
    WHERE id = :id
");


// Binding
$update->bindParam(':id', $id);
$update->bindParam(':nim', $nim);
$update->bindParam(':nama', $nama);
$update->bindParam(':jurusan', $jurusan);
$update->bindParam(':matakuliah', $matakuliah);
$update->bindParam(':uts', $uts);
$update->bindParam(':uas', $uas);
$update->bindParam(':kehadiran', $kehadiran);
$update->bindParam(':tugas', $tugas);
$update->bindParam(':nilai_akhir', $nilai_akhir);
$update->bindParam(':grade', $grade);
$update->bindParam(':keterangan', $keterangan);


// Jalankan update
$update->execute();


// =============================
// PESAN BERHASIL
// =============================

echo "<script>
        alert('Data berhasil diperbarui.');
        window.location.href = 'nilai.php';
      </script>";
?>