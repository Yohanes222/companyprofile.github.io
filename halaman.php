<?php
include_once("inc/config.php");
include_once("inc/inc_fungsi.php");

// http://localhost/htdocs/projek%20pertama/halaman.php/43/apa-itu-anime

$id = ambil_id();
// var_dump($id);die;
// var_dump($_SERVER['PATH_INFO']);die;

$query = "SELECT * FROM halaman WHERE id='$id'";
$result = mysqli_query($conn, $query);
$n1 = mysqli_num_rows($result);
$r1 = mysqli_fetch_array($result);

$judul_halaman = $r1['judul'];
?>
<?php include_once('inc_header.php') ?>


<style>
    .konten {
        width: 500px;
        display: block;
        margin: auto;
        padding: 20px;
        text-align: center;
    }
</style>

<style>
    .gambar{
        width: auto ;
    }
</style>

<?php
if ($judul_halaman == ''): ?>
    <div class="konten">
        <p>Data yang anda tuju tidak di temukan</p>
    </div>";
<?php else: ?>
    <div class="">
        <div class="konten">
            <h2><?php echo $r1['judul'] ?></h2>
            <p class="deskripsi"> <?php echo $r1['kutipan'] ?></p>
        </div>
        <div class="gambar"><?php echo set_isi($r1['isi']) ?></div>
    </div>
<?php endif ?>

<?php include_once('inc_footer.php') ?>