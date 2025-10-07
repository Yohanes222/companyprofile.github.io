<?php 
include('../inc/config.php');

$sukses = "Berhasil Hapus data";
$error = "Gagal Hapus data";


$id = $_GET['id'] ?? "";

    $query= "SELECT foto FROM partners WHERE id = '$id'";
    $result = mysqli_query($conn,$query);
    $r1 = mysqli_fetch_array($result);
    @unlink("../gambar/".$r1['foto']);

    $query = $conn->prepare("DELETE FROM partners WHERE id = ?");
    $query->bind_param("i",$id);
    if($query->execute()){
        echo $sukses;
        header("Location:partners.php?hapus=". strtolower(urlencode($sukses)));
        exit();
    }else {
            echo "<script>alert('Gagal menghapus data'); window.location.href='partners.php';</script>";
    }$query->close();

?>

