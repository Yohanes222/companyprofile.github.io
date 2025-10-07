<?php
include('inc_header.php');

$nama = "";
$isi = "";
$error = "";
$sukses = "";
$foto_name = "";
$foto = "";
$new = "";


//trim digunakan untuk menghindari kolom isi berisi spasi saja
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // $foto = $_POST['foto'];
    
    if ($_FILES['foto']['name']) {
        $foto_name = $_FILES['foto']['name'];
        $foto_file = $_FILES['foto']['tmp_name'];

        $detail_file = pathinfo($foto_name);
        $foto_ekstensi = strtolower($detail_file['extension']);
        $type_yg_diperbolehkan = array('jpg', 'jpeg', 'png', 'gif');

        if (!in_array($foto_ekstensi, $type_yg_diperbolehkan)) {
            $error = "File harus berupa jpg, jpeg, png, gif";
        } else {
            $direktori = "../gambar";
            if (!empty($foto)) {
                // hapus file lama jika ada
                @unlink($direktori . "/" . $foto);
                $foto =$foto_name;
            }

            $foto_name = "partners" . time() . "_" . $foto_name;

            if (!move_uploaded_file($foto_file, $direktori . "/" . $foto_name)) {
                $error = "Gagal mengupload file";
            }
        }
    } else {
        // Tidak upload foto baru, gunakan foto lama
        $foto_name = $foto;
    }

}

//ketika tombol simpan di tekan
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $isi = trim($_POST['isi']);
    // empty akan true jika kosong
    if (empty($nama) || empty($isi) || empty($foto_name)) {
        $error = "Semua Form Wajib di isi.";
    }
    if (empty($error)) {
        // Gunakan Prepared Statement untuk keamanan
        // Menambahkan data ke database
        $stmt = $conn->prepare("INSERT INTO partners (nama, foto, isi) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $foto_name, $isi);

        if ($stmt->execute()) {
            $sukses = 'Berhasil memasukkan data';
            $nama = $foto_name = $isi = ""; // Reset form
        } else {
            $error = 'Gagal memasukkan data: ' . $conn->error;
        }
        $stmt->close();
    }
}
?>



<h1>Halaman input Partners</h1>

<!-- !empty  akan true jika tidak kosong  -->
<?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
<?php endif; ?>
<?php if (!empty($sukses)): ?>
    <div class="alert alert-success" role="alert"><?php echo $sukses; ?></div>
<?php endif; ?>

<form action="" method="post" enctype="multipart/form-data">
    <div class="mb-3 row">
        <label for="nama" class="col-sm-2 col-form-label">Nama</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="nama" value="<?php echo htmlspecialchars($nama); ?>"
                name="nama">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="foto" class="col-sm-2 col-form-label">Foto</label>
        <div class="col-sm-10">
            <?php 
                if ($foto){
                    echo "<img src='../gambar/'$foto' style='max-height:100px;max-widht:100px' />";
                }
            ?>
            <input type="file" class="form-control" id="foto" name="foto" value="<?php echo $foto_name ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="isi" class="col-sm-2 col-form-label">Isi</label>
        <div class="col-sm-10">
            <textarea name="isi" class="form-control" id="summernote"><?php echo htmlspecialchars($isi); ?></textarea>
        </div>
    </div>

    <div class="mb-3 row">
        <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary" />
            <a href="partners.php" class="btn btn-danger">Cancel</a>
        </div>
    </div>
</form>

<?php include('inc_footer.php'); ?>