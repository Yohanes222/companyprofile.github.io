<?php include('inc_header.php') ?>
<?php


//debug
// if (isset($_GET['katakunci'])) {
//     echo "<p>🔍 Kata Kunci: " . htmlspecialchars($_GET['katakunci']) . "</p>";
// }


//  $_GET['katakunci'] ?? "" sama dengan isset ($_GET ['katakunci']) ? $_GET['katakunci'] :"";
$katakunci = $_GET['katakunci'] ?? "";
$query = "SELECT * FROM halaman WHERE judul LIKE '%$katakunci%' OR kutipan LIKE '%$katakunci%' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<h1>Halaman Admin</h1>
<p>
    <a href="halaman_input.php">
        <input type="button" class="btn btn-primary" value="Buat Halaman Baru" />
    </a>
</p>
<form class="row g-3" action="" method="get">
    <div class="col-auto">
        <input type="text" id="katakunci" class="form-control" placeholder="Masukkan Kata Kunci" name="katakunci"
            value="<?php echo htmlspecialchars($_GET['katakunci'] ?? '' );?>" />
    </div>
    <div class="col-auto">
        <button type="submit" id="tombol-cari" name="cari" class="btn btn-secondary"> Search</button>
    </div>

<!-- Hasil pencarian akan dimuat di sini oleh AJAX -->
<div id="container">
    <?php include '../ajax/halaman.php'; ?>
</div>

    </tbody>
</table>
</div>
<?php include('inc_footer.php') ?>  