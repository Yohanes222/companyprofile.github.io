<?php
include('inc_header.php');
include('../inc/config.php');
$judul = $kutipan = $isi = $sukses = $error = "";
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data yang akan diedit
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM halaman WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $judul = $data['judul'];
        $kutipan = $data['kutipan'];
        $isi = $data['isi'];
    } else {
        $error = "Data tidak ditemukan";
        header("Location: halaman.php?error=" . urlencode($error));
        exit();
    }
    $stmt->close();
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $judul = trim($_POST['judul']);
    $kutipan = trim($_POST['kutipan']);
    $isi = trim($_POST['isi']);

    if (empty($judul) || clean($_POST['isi'])) {
        $error = "Judul dan Isi harus diisi";
    } else {
        $stmt = $conn->prepare("UPDATE halaman SET judul=?, kutipan=?, isi=?, tgl_isi=NOW() WHERE id=?");
        $stmt->bind_param("sssi", $judul, $kutipan, $isi, $id);

        if ($stmt->execute()) {
            $sukses = "Data berhasil diupdate";
            header("Location: halaman.php?berhasil=" . urlencode($sukses));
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

<form action="" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-3 row">
        <label for="judul" class="col-sm-2 col-form-label">Judul:</label>
        <div class="col-sm-10">
            <input type="text" name="judul" class="form-control" id="judul" value="<?= htmlspecialchars($judul) ?>"
                required>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="kutipan" class="col-sm-2 col-form-label">Kutipan:</label>
        <div class="col-sm-10">
            <input type="text" name="kutipan" class="form-control" id="kutipan"
                value="<?= htmlspecialchars($kutipan) ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="kutipan" class="col-sm-2 col-form-label">Isi:</label>
        <div class="col-sm-10">
            <textarea name="isi" class="form-control" id="summernote" required><?= htmlspecialchars($isi) ?></textarea>
        </div>
    </div>

    <div class="mb-3 row">
        <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="halaman.php" class="btn btn-danger">Cancel</a> 
        </div>
    </div>
</form>

<?php include('inc_footer.php'); ?>