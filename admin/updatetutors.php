<?php
include('inc_header.php');

$nama = $foto = $isi = $sukses = $error = $foto_baru = "";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;



// Ambil data yang akan diedit
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM tutors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $nama = $data['nama'];
        $foto = $data['foto'];
        $isi = $data['isi'];
    } else {
        $error = "Data tidak ditemukan";
        header("Location: tutors.php?error=" . urlencode($error));
        exit();
    }
    $stmt->close();
}


//proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $isi = trim($_POST['isi']);
    $foto_baru = $foto;

    if ($_FILES['foto']['name']) {
        $foto_name_asli = $_FILES['foto']['name'];
        $foto_file = $_FILES['foto']['tmp_name'];
        $detail_file = pathinfo($foto_name_asli);
        $foto_ekstensi = strtolower($detail_file['extension']);
        $type_yg_diperbolehkan = array('jpg', 'jpeg', 'png', 'gif');

        if (!in_array($foto_ekstensi, $type_yg_diperbolehkan)) {
            $error = "File harus berupa jpg, jpeg, png, gif";
        } else {
            $foto_name = "tutors_" . time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $foto_name_asli);
            $direktori = "../gambar";

            if (!empty($foto)) {
                @unlink($direktori . "/" . $foto);
            }
            if (move_uploaded_file($foto_file, $direktori . "/" . $foto_name)) {
                $foto_baru = $foto_name;
            } else {
                $error = "Gagal upload foto";
            }
        }
    }

    if (empty($nama) || clean($_POST['isi'])) {
        $error = "Smua Form Harus diisi";
    }
    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE tutors SET nama=?, foto=?, isi=?, tgl_isi=NOW() WHERE id=?");
        $stmt->bind_param("sssi", $nama, $foto_baru, $isi, $id);

        if ($stmt->execute()) {
            $sukses = "Data berhasil diupdate";
            header("Location: tutors.php?update=" . urlencode($sukses));
            exit();
        } else {
            $error = "Gagal update data: " . $conn->error;
        }
        $stmt->close();
    }
}
?>



<?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
<?php endif; ?>

<h1>Halaman Edit Data</h1>

<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-3 row">
        <label for="judul" class="col-sm-2 col-form-label">Nama:</label>
        <div class="col-sm-10">
            <input type="text" name="nama" class="form-control" id="nama" value="<?= htmlspecialchars($nama) ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="foto" class="col-sm-2 col-form-label">Foto:</label>
        <div class="col-sm-10">
            <?php
            if ($foto): ?>
                <img src='../gambar/<?php echo htmlspecialchars($foto) ?>' style=' max-height:100px;max-width:100px'
                    alt='tutors foto' />
            <?php endif ?>
            <input type="file" class="form-control" id="foto" name="foto" value="<?php echo $foto_name ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="isi" class="col-sm-2 col-form-label">Isi:</label>
        <div class="col-sm-10">
            <textarea name="isi" class="form-control" id="summernote" required><?= htmlspecialchars($isi); ?></textarea>
        </div>
    </div>

    <div class="mb-3 row">
        <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <input type="submit" name="update" class="btn btn-primary" value="Update" />
            <a href="tutors.php" class="btn btn-danger">Cancel</a>
        </div>
    </div>
</form>

<!-- // live priview image
<img id="preview-img" src="../gambar/"
        style="max-height:100px; max-width:100px; margin-top:10px;" alt="Preview Foto">
    <script>
        document.getElementById('foto').addEventListener('change', function (e) {
            const [file] = e.target.files;
            if (file) {
                document.getElementById('preview-img').src = URL.createObjectURL(file);
            }
        });
    </script> -->


<?php include('inc_footer.php'); ?>