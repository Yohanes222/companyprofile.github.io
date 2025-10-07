<?php
include('inc_header.php');
include('../inc/config.php'); // Pastikan path config benar

$berhasil = "Data berhasil di Update";
$sukses = "Data berhasil di hapus";
$katakunci = $_GET['katakunci'] ?? "";

$perinfo = 3; // Menentukan jumlah data per info

// Membuat query untuk pencarian
$query = "SELECT * FROM info WHERE judul LIKE '%$katakunci%' ORDER BY id DESC";

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$mulai = ($page > 1) ? ($page * $perinfo) - $perinfo : 0;
$sql1 = "SELECT * FROM info WHERE judul LIKE '%$katakunci%' ORDER BY id DESC LIMIT $mulai, $perinfo";
$result = mysqli_query($conn, $sql1);

// Total data untuk pagination
$q1 = mysqli_query($conn, "SELECT * FROM info WHERE judul LIKE '%$katakunci%'");
$total = mysqli_num_rows($q1);
$pages = ceil($total / $perinfo);
$nomor = $mulai + 1;
?>

<h1>Info Admin</h1>
<p>
    <a href="info_input.php">
        <input type="button" class="btn btn-primary" value="Buat Halaman Baru" />
    </a>
</p>
<form class="row g-3" action="" method="get">
    <div class="col-auto">
        <input type="text" id="katakunci" class="form-control" placeholder="Masukkan Kata Kunci" name="katakunci"
            value="<?php echo htmlspecialchars($_GET['katakunci'] ?? ''); ?>" />
    </div>
    <div class="col-auto">
        <button type="submit" id="tombol-cari" name="cari" class="btn btn-secondary"> Search</button>
    </div>
</form>
<br>

<?php if (isset($_GET['berhasil'])): ?>
    <div class="alert alert-primary" role="alert">
        <?php echo $berhasil ?>
    </div>
<?php endif ?>

<?php if (isset($_GET['hapus'])): ?>
    <div class="alert alert-primary" role="alert">
        <?php echo $sukses ?>
    </div>
<?php endif ?>

<table class="table table-stripped">
    <thead>
        <tr>
            <th class="col-1">No</th>
            <th>Judul</th>
            <th class="col-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($r1 = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo $nomor++; ?></td>
                <td><?php echo $r1['judul']; ?></td>
                <td>
                    <a href="updateinfo.php?id=<?php echo $r1['id'] ?>">
                        <span class="badge bg-warning text-dark">Edit</span>
                    </a>
                    <a href="hapusinfo.php?id=<?php echo $r1['id']; ?>"
                        onclick="return confirm('Apakah yakin ingin hapus data?');">
                        <span class="badge bg-danger">Hapus</span>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>


<!-- Menampilkan Pagination -->
<div>
    <ul class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
        <?php endfor; ?>
    </ul>
</div>

<?php include('inc_footer.php') ?>