<?php
include('inc_header.php');
include('../inc/config.php');

$sukses = "Data berhasil di hapus";
$update = "Data berhasil di update";
$perhalaman = 5; // Menentukan jumlah data per halaman

// Membuat query untuk pencarian

// $katakunci = $_GET['katakunci'] ?? "";
// $query = "SELECT * FROM tutors WHERE nama LIKE '%$katakunci%' OR isi LIKE '%$katakunci%' ORDER BY id DESC";
// $result = mysqli_query($conn, $query);
?>

<h1>Halaman Admin Partners</h1>
<p>
    <a href="partners_input.php">
        <input type="button" class="btn btn-primary" value="Buat Halaman Partners Baru"  name="new"/>
    </a>
</p>
<form class="row g-3" action="" method="get">
    <div class="col-auto">
        <input type="text" id="katakuncipartners" class="form-control" placeholder="Masukkan Kata Kunci"
            name="katakuncipartners" value="<?php echo htmlspecialchars($_GET['katakuncipartners'] ?? ''); ?>" />
    </div>
    <div class="col-auto">
        <button type="submit" id="tombol-cari" name="cari" class="btn btn-secondary"> Search</button>
    </div>

    <div class="containerpartners">
        <?php
        $katakunci = mysqli_real_escape_string($conn, $_GET['katakuncipartners'] ?? "");
        //ketika tonbol cari di tekan
        $query = "SELECT * FROM partners WHERE nama LIKE '%$katakunci%' OR isi LIKE '%$katakunci%'";


        // Pagination
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $mulai = ($page > 1) ? ($page * $perhalaman) - $perhalaman : 0;
        $sql1 = "$query ORDER BY id DESC LIMIT $mulai, $perhalaman";
        $result = mysqli_query($conn, $sql1);

        // Total data untuk pagination
        $q1 = mysqli_query($conn, "SELECT * FROM partners WHERE nama LIKE '%$katakunci%' OR isi LIKE '%$katakunci%'");
        $total = mysqli_num_rows($q1);
        $pages = ceil($total / $perhalaman);
        $nomor = $mulai + 1;
        ?>


        <?php if (isset($_GET['hapus'])): ?>
            <div class="alert alert-primary" role="alert">
                <?php echo $sukses ?>
            </div>
        <?php endif ?>

        <?php if (isset($_GET['update'])) : ?>
            <div class="alert alert-primary" role="alert">
                <?php echo $update ?>
            </div>
        <?php endif ?>

        <table class="table table-stripped">
            <thead>
                <tr>
                    <th class="col-1">No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th class="col-1,5">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r1 = mysqli_fetch_array($result)): ?>
                    <tr>
                        <td><?php echo $nomor++; ?></td>
                        <td><img src="../gambar/<?php echo partners_foto($r1['id']) ?>" alt="Partners Foto" style="max-height:100px;max-widht:100px"></td>
                        <td><?php echo $r1['nama']; ?></td>
                        <td>
                            <a href="updatepartners.php?id=<?php echo $r1['id'] ?>">
                                <span class="badge bg-warning text-dark">Edit</span>
                            </a>
                            <a href="hapuspartners.php?id=<?php echo $r1['id']; ?>"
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
                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link"
                            href="?page=<?php echo $i; ?>&katakuncipartners=<?php echo urlencode($katakunci); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>

        </div>
    </div>
    <?php include('inc_footer.php'); ?>