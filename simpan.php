<?php
require_once 'config/koneksi.php';

// Ambil data dari form
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$matakuliah = $_POST['matakuliah'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];
$kehadiran = $_POST['kehadiran'];
$tugas = $_POST['tugas'];


// =====================================
// CEK DATA KOSONG
// =====================================

if (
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
            window.location.href = 'nilai.php';
          </script>";

    exit;
}


// =====================================
// CEK NIM SUDAH ADA ATAU BELUM
// =====================================

$cek = $con->prepare(
    "SELECT * FROM www WHERE nim = ?"
);

$cek->execute([$nim]);


// =====================================
// JIKA NIM BELUM ADA
// =====================================

if ($cek->rowCount() == 0) {


    // =================================
    // HITUNG NILAI AKHIR
    // =================================

    $nilai_akhir =
        ($uts * 0.20) +
        ($uas * 0.20) +
        ($kehadiran * 0.30) +
        ($tugas * 0.30);


    // =================================
    // TENTUKAN GRADE
    // =================================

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


    // =================================
    // TENTUKAN KETERANGAN
    // =================================

    if (
        $grade == "A" ||
        $grade == "B" ||
        $grade == "C"
    ) {

        $keterangan = "LULUS";

    } else {

        $keterangan = "TIDAK LULUS";
    }


    // =================================
    // INSERT DATA
    // =================================

    $insert = $con->prepare("
        INSERT INTO www
        (
            nama,
            nim,
            jurusan,
            matakuliah,
            uts,
            uas,
            kehadiran,
            tugas,
            nilai_akhir,
            grade,
            keterangan
        )
        VALUES
        (
            :nama,
            :nim,
            :jurusan,
            :matakuliah,
            :uts,
            :uas,
            :kehadiran,
            :tugas,
            :nilai_akhir,
            :grade,
            :keterangan
        )
    ");


    // Binding
    $insert->bindParam(':nama', $nama);
    $insert->bindParam(':nim', $nim);
    $insert->bindParam(':jurusan', $jurusan);
    $insert->bindParam(':matakuliah', $matakuliah);
    $insert->bindParam(':uts', $uts);
    $insert->bindParam(':uas', $uas);
    $insert->bindParam(':kehadiran', $kehadiran);
    $insert->bindParam(':tugas', $tugas);
    $insert->bindParam(':nilai_akhir', $nilai_akhir);
    $insert->bindParam(':grade', $grade);
    $insert->bindParam(':keterangan', $keterangan);


    // Execute
    $insert->execute();


    // =================================
    // PESAN BERHASIL
    // =================================

    echo "<script>
            alert('Data berhasil disimpan.');
            window.location.href = 'nilai.php';
          </script>";

} else {

    // =================================
    // JIKA NIM SUDAH ADA
    // =================================

    echo "<script>
            alert('NIM sudah ada.');
            window.location.href = 'nilai.php';
          </script>";
}
?>