<?php
include('inc_header.php');
include('../inc/config.php'); // Pastikan path config benar

$sukses = "Data berhasil di hapus";
$katakunci = $_GET['katakunci'] ?? "";

$perinfo = 5; // Menentukan jumlah data per info

// Membuat query untuk pencarian
$query = "SELECT * FROM users WHERE email LIKE '%$katakunci%' OR nama_lengkap LIKE '%$katakunci%' ORDER BY id DESC";

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$mulai = ($page > 1) ? ($page * $perinfo) - $perinfo : 0;
$sql1 = "SELECT * FROM users WHERE email LIKE '%$katakunci%' OR nama_lengkap LIKE '%$katakunci%' ORDER BY id DESC LIMIT $mulai, $perinfo";
$result = mysqli_query($conn, $sql1);

// Total data untuk pagination
$q1 = mysqli_query($conn, "SELECT * FROM users WHERE email LIKE '%$katakunci%' OR nama_lengkap LIKE '%$katakunci%' ORDER BY id DESC");
$total = mysqli_num_rows($q1);
$pages = ceil($total / $perinfo);
$nomor = $mulai + 1;
?>

<h1>Users</h1>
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
<?php if (isset($_GET['hapus'])): ?>
    <div class="alert alert-primary" role="alert">
        <?php echo $sukses ?>
    </div>
<?php endif ?>

<table class="table table-stripped">
    <thead>
        <tr>
            <th class="col-1">No</th>
            <th>Email</th>
            <th class="col-2">Nama Lengkap</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($r1 = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo $nomor++; ?></td>
                <td><?php echo $r1['email']; ?></td>
                <td><?php echo $r1['nama_lengkap']; ?></td>
                <td>
                    <a href="hapususers.php?id=<?php echo $r1['id']; ?>"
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