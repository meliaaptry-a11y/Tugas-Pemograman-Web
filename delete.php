<?php
require_once 'config/koneksi.php';

$id = $_GET['id'] ?? '';

if (empty($id)) {
    echo "<script>
            alert('ID data tidak ditemukan.');
            window.location.href = 'nilai.php';
          </script>";
    exit;
}

try {
    $stmt = $con->prepare("DELETE FROM www WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo "<script>
                alert('Data berhasil dihapus.');
                window.location.href = 'nilai.php';
              </script>";
    } else {
        echo "<script>
                alert('Data tidak ditemukan.');
                window.location.href = 'nilai.php';
              </script>";
    }
} catch (PDOException $e) {
    echo "Gagal menghapus data: " . $e->getMessage();
}
?>