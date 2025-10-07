<?php
include('../inc/config.php'); // Pastikan path config.php sudah benar

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Pastikan ID adalah angka untuk keamanan

    // Persiapkan query hapus
    $stmt = $conn->prepare("DELETE FROM info WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect kembali ke halaman utama setelah berhasil menghapus
        header("Location: info.php?hapus=true");
        exit();
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location.href='info.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('ID tidak ditemukan'); window.location.href='info.php';</script>";
}
?>
