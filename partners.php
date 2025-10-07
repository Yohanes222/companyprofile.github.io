<?php
include_once("inc/config.php");
include_once("inc/inc_fungsi.php");

// http://localhost/htdocs/projek%20pertama/halaman.php/43/apa-itu-anime
//ambil_id() ini di hasilkan dari id yg ada pada url 
//jadi id adalah tergantung id yg tertera pada url 
$id = ambil_id();


// var_dump($_SERVER);die;

$query = "SELECT * FROM partners WHERE id='$id'";
$result = mysqli_query($conn, $query);
$n1 = mysqli_num_rows($result);
$r1 = mysqli_fetch_array($result);

$nama_halaman = $r1['nama'];
?>
<?php include_once('inc_header.php') ?>

<style>
    .lokasi_foto {
        float: left;
        width: 20%;
        margin-top: 20px;
    }

    .lokasi_foto img{
        width: 100%;
        border-radius: 50%;
    }

    .lokasi_deskripsi {
        margin-top: 20px;
        float: right;
        width: 75%;
    }
</style>


<?php
if ($nama_halaman == ''): ?>
    <p>Data yang anda tuju tidak di temukan</p>
<?php else: ?>
    <div class="lokasi_foto">
    <img src="<?php echo url_dasar()."/gambar/".partners_foto($r1['id']) ?>" alt="Partners Foto">
    </div>
    <div class="lokasi_deskripsi">
        <h2><?php echo $r1['nama'] ?></h2>
        <?php echo set_isi($r1['isi']) ?>
    </div>
    <br style="clear: both"/>
<?php endif ?>

<?php include_once('inc_footer.php') ?>