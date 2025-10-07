<?php
include('../inc/config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM users WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    if ($result) {
        $sukses = "Data berhasil dihapus";
        header('Location:daftaruser.php?hapus=' . strtolower(urlencode($sukses)));
        exit();
    } else {
        $error = "Gagal hapus data";
        echo $error;
    }

}

?>