<?php
include('inc_header.php');
if(!isset($_SESSION['users_nama_lengkap'])){
    header("Location:login.php");
    exit();
}

// var_dump($_SERVER);die; 

?>
<h3>Selamat datang di website kami <?php echo $_SESSION['users_nama_lengkap'] ?></h3>

<img src="<?php echo gambar(43) ?>" width="500px" style="display: block; margin:auto;" />

<div class="wrapper">
    <!-- untuk home -->
    <section id="home">
        <div class="kolom">
            <p class="deskripsi"><?php echo kutipan(43) ?> </p>
            <h2><?php echo judul(43) ?></h2>
            <?php echo maximum_kata(isi(43), 33) ?>
            <p><a href="<?php echo link_halaman(43) ?>" class="tbl-pink">Pelajari Lebih Lanjut</a></p>
        </div>
    </section>

    <!-- untuk courses -->
    <section id="courses">
        <div class="kolom">
            <p class="deskripsi"><?php echo kutipan(46) ?></p>
            <h2><?php echo judul(46) ?></h2>
            <?php echo isi(46) ?>
            <p><a href="<?php echo link_halaman(46) ?>" class="tbl-biru">Pelajari Lebih Lanjut</a></p>
        </div>
        <img src="<?php echo gambar(46) ?>" alt="Haikyuu" width="700px">
    </section>

    <!-- untuk tutors -->
    <section id="tutors">
        <div class="tengah">
            <div class="kolom">
                <p class="deskripsi">Our Top Tutors</p>
                <h2>Tutors</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad, optio!</p>
            </div>

            <div class="tutor-list">
                <?php
                $query = "SELECT * FROM tutors ORDER BY id DESC";
                $result = mysqli_query($conn, $query);
                while ($r1 = mysqli_fetch_array($result)) {
                    ?>
                    <a href="<?php echo link_tutors($r1['id']) ?>">
                        <div class="kartu-tutor">
                            <img src="<?php echo url_dasar() . "/gambar/" . tutors_foto($r1['id']) ?>" alt="Tutors Foto">
                            <p><?php echo $r1['nama'] ?></p>
                    </a>
                </div>
                <?php
                }
                ?>
        </div>
</div>
</section>

<!-- untuk partners -->
<section id="partners">
    <div class="tengah">
        <div class="kolom">
            <p class="deskripsi">Our Top Partners</p>
            <h2>Partners</h2>
            <p>Web ini bekerja sama dengan beberapa perusahaan
            </p>
        </div>
        
        <div class="partner-list">
            <?php
            $query = "SELECT * FROM partners ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            while ($r1 = mysqli_fetch_array($result)) {
                ?>
                <div class="kartu-partner">
                    <a href="<?php echo link_partners($r1['id']) ?>">
                    <img src="<?php echo url_dasar()."/gambar/".partners_foto($r1['id']) ?>" alt="Partners Foto">
                    </a>
                </div>
                <?php
            }

            ?>
        </div>
    </div>
</section>
<?php
include_once('inc_footer.php');

?>