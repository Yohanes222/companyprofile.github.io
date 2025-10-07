<?php
include('../inc/config.php'); // Pastikan path config benar

$sukses = "Data berhasil di hapus";
$katakunci = $_GET['katakunci'] ?? "";

$perhalaman = 3; // Menentukan jumlah data per halaman

// Membuat query untuk pencarian
$query = "SELECT * FROM halaman WHERE judul LIKE '%$katakunci%' OR kutipan LIKE '%$katakunci%' ORDER BY id DESC";

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$mulai = ($page > 1) ? ($page * $perhalaman) - $perhalaman : 0;
$sql1 = "SELECT * FROM halaman WHERE judul LIKE '%$katakunci%' OR kutipan LIKE '%$katakunci%' ORDER BY id DESC LIMIT $mulai, $perhalaman";
$result = mysqli_query($conn, $sql1);

// Total data untuk pagination
$q1 = mysqli_query($conn, "SELECT * FROM halaman WHERE judul LIKE '%$katakunci%' OR kutipan LIKE '%$katakunci%'");
$total = mysqli_num_rows($q1);
$pages = ceil($total / $perhalaman);
$nomor = $mulai + 1;
?>

<?php if (isset($_GET['hapus'])) : ?>
<div class="alert alert-primary" role="alert">
    <?php echo $sukses ?>
</div>
<?php endif ?>
    
<table class="table table-stripped">
    <thead>
        <tr>
            <th class="col-1">No</th>
            <th class="col-2">Judul</th>
            <th>Kutipan</th>
            <th class="col-1,5">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($r1 = mysqli_fetch_array($result)): ?>
            <tr>
                <td><?php echo $nomor++; ?></td>
                <td><?php echo $r1['judul']; ?></td>
                <td><?php echo $r1['kutipan']; ?></td>
                <td>
                    <a href="updatedata.php?id=<?php echo $r1['id']?>">
                    <span class="badge bg-warning text-dark">Edit</span>
                    </a>
                    <a href="hapusdata.php?id=<?php echo $r1['id']; ?>"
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
