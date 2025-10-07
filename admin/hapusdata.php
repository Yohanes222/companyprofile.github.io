<?php
include('../inc/config.php'); // Pastikan path config.php sudah benar

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Pastikan ID adalah angka untuk keamanan

    // Persiapkan query hapus
    $stmt = $conn->prepare("DELETE FROM halaman WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect kembali ke halaman utama setelah berhasil menghapus
        header("Location: halaman.php?hapus=true");
        exit();
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location.href='halaman.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='halaman.php';</script>";
}
?>
