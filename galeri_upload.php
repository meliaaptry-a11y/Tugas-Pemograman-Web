<?php

session_start();

require_once 'config/koneksi.php';


// =====================================================
// CEK APAKAH FORM DIKIRIM
// =====================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: galeri.php");
    exit;

}


// =====================================================
// CEK FILE GAMBAR
// =====================================================

if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {

    echo "<script>

        alert('Gambar belum dipilih atau terjadi kesalahan saat upload.');

        window.location='galeri.php';

    </script>";

    exit;

}


// =====================================================
// AMBIL DATA
// =====================================================

$caption = trim($_POST['caption'] ?? '');

$file = $_FILES['gambar'];


// =====================================================
// VALIDASI CAPTION
// =====================================================

if ($caption == '') {

    echo "<script>

        alert('Caption wajib diisi.');

        window.location='galeri.php';

    </script>";

    exit;

}


// =====================================================
// VALIDASI UKURAN FILE
// Maksimal 5 MB
// =====================================================

$maxSize = 5 * 1024 * 1024;

if ($file['size'] > $maxSize) {

    echo "<script>

        alert('Ukuran gambar maksimal 5 MB.');

        window.location='galeri.php';

    </script>";

    exit;

}


// =====================================================
// VALIDASI TIPE GAMBAR
// =====================================================

$allowedTypes = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp'
];


$finfo = finfo_open(FILEINFO_MIME_TYPE);

$fileType = finfo_file(
    $finfo,
    $file['tmp_name']
);

finfo_close($finfo);


if (!in_array($fileType, $allowedTypes)) {

    echo "<script>

        alert('File harus berupa JPG, PNG, GIF, atau WEBP.');

        window.location='galeri.php';

    </script>";

    exit;

}


// =====================================================
// TENTUKAN EKSTENSI FILE
// =====================================================

$extensions = [

    'image/jpeg' => 'jpg',

    'image/png'  => 'png',

    'image/gif'  => 'gif',

    'image/webp' => 'webp'

];


$extension = $extensions[$fileType];


// =====================================================
// BUAT NAMA FILE BARU
// =====================================================

$namaFile = uniqid('galeri_', true) . '.' . $extension;


// =====================================================
// LOKASI FOLDER
// =====================================================

$folder = __DIR__ . '/img/';


// =====================================================
// BUAT FOLDER JIKA BELUM ADA
// =====================================================

if (!is_dir($folder)) {

    mkdir($folder, 0777, true);

}


// =====================================================
// LOKASI FILE
// =====================================================

$lokasiFile = $folder . $namaFile;


// =====================================================
// PINDAHKAN FILE
// =====================================================

if (!move_uploaded_file(
    $file['tmp_name'],
    $lokasiFile
)) {

    echo "<script>

        alert('Gagal mengupload gambar.');

        window.location='galeri.php';

    </script>";

    exit;

}


// =====================================================
// SIMPAN KE DATABASE
// =====================================================

$sql = $con->prepare(
    "INSERT INTO galeri (gambar, caption)
     VALUES (?, ?)"
);


$berhasil = $sql->execute([
    $namaFile,
    $caption
]);


// =====================================================
// JIKA DATABASE GAGAL
// =====================================================

if (!$berhasil) {

    // Hapus file jika database gagal menyimpan

    if (file_exists($lokasiFile)) {

        unlink($lokasiFile);

    }


    echo "<script>

        alert('Gagal menyimpan data ke database.');

        window.location='galeri.php';

    </script>";

    exit;

}


// =====================================================
// BERHASIL
// =====================================================

echo "<script>

    alert('Data galeri berhasil ditambahkan.');

    window.location='galeri.php';

</script>";

exit;

?>