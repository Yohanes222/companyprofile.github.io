<?php 
include('inc_header.php'); 

$judul = "";
$kutipan = "";
$isi = "";
$error = "";
$sukses = "";


//trim digunakan untuk menghindari kolom isi berisi spasi saja
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $kutipan = trim($_POST['kutipan']);
    $isi = trim($_POST['isi']);

    // empty akan true jika kosong
    if (empty($judul) || empty($isi)) {
        $error = "Silahkan masukkan semua data, yaitu judul dan isi.";
    } else {
        // Gunakan Prepared Statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO halaman (judul, kutipan, isi) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul, $kutipan, $isi);

        if ($stmt->execute()) {
            $sukses = 'Berhasil memasukkan data';
            $judul = $kutipan = $isi = ""; //reset form
        } else {
            $error = 'Gagal memasukkan data: ' . $conn->error;
        }
        $stmt->close();
    }
}
?>

<h1>Halaman input</h1>

<!-- !empty  akan true jika tidak kosong  -->
<?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
<?php endif; ?>

<?php if (!empty($sukses)): ?>
    <div class="alert alert-success" role="alert"><?php echo $sukses; ?></div>
<?php endif; ?>

<form action="" method="post">
    <div class="mb-3 row">
        <label for="judul" class="col-sm-2 col-form-label">Judul</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="judul" value="<?php echo htmlspecialchars($judul); ?>" name="judul">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="kutipan" class="col-sm-2 col-form-label">Kutipan</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="kutipan" value="<?php echo htmlspecialchars($kutipan); ?>" name="kutipan">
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
            <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary"/>
            <a href="halaman.php" class="btn btn-danger">Cancel</a> 
        </div>
    </div>
</form>

<?php include('inc_footer.php'); ?>
