<?php include("inc_header.php"); ?>
<?php 
if (isset($_SESSION['users_email']) != ''){
    header("Location: index.php");
    exit();
}

?>


<style>
    table td {
        padding: 5px;
    }

    td.label {
        width: 40%;
    }

    .input {
        border: 1px solid #CCCCCC;
        background-color: #dfdfdf;
        border-radius: 5px;
        padding: 10px;
        width: 100%;
    }

    input.tbl-biru {
        border: none;
        background-color: #3f72af;
        border-radius: 20px;
        margin-top: 20px;
        padding: 15px 20px 15px 20px;
        color: #FFFFFF;
        cursor: pointer;
        font-weight: bold;
    }

    input.tbl-biru:hover {
        background-color: #fc5185;
        text-decoration: none;
    }

    .error {
        padding: 20px;
        background-color: #f44336;
        color: #FFFFFF;
        margin-bottom: 15px;
    }

    .sukses {
        padding: 20px;
        background-color: #2196F3;
        color: #FFFFFF;
        margin-bottom: 15px;
    }

    .error ul {
        margin-left: 10px;
    }
</style>

<h3>Ganti Password</h3>

<?php
$email = "";
$nama_lengkap = "";
$error = "";
$sukses = "";

if (isset($_POST['simpan'])) {
    $email = $_POST['email'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $password = $_POST['password'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (empty($email) || empty($nama_lengkap) || empty($password) || empty($password_baru) || empty($konfirmasi_password)){
        $error .= "<li>Semua Form Wajib di isi.</li>";
    }
    //cek di bagian db, apakah email sudah ada atau blm
    if ($email != "") {
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        $n1 = mysqli_num_rows($result);
        if ($n1 > 0) {
            $error .= "<li>Email yang kamu masukan sudah Terdaftar.</li>";
        }
        //validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error .= "<li>Email yang anda masukan tidak valid.</li>";
        }
    }
    //cek kesesuaian password
    if ($password){
        $query = "SELECT * FROM users WHERE password = '$password'";
        $result = mysqli_query($conn,$query);
        $r1 = mysqli_fetch_array($result);
        $n1 = mysqli_num_rows($result);
        if ($n1 > 0){
            if (password_verify($password,$r1['password'])){
                true;
            }if(password_verify($password,$r1['password']) != $password){
                $error .= "";
            }
        }
    }
    if (strlen($password) < 8) {
        $error .= "<li>Password minimal 8 Karakter.</li>";
    }
    if (empty($error)) {
        $status = md5(rand(0, 1000));
        $judul_email = "Halaman Konfirmasi Pendaftaran";
        $isi_email = "Akun yang anda miliki siap digunakan. <br>";
        $isi_email .= "Sebelumnya silahkan melakukan aktivasi email di link di bawah ini:<br>";
        $isi_email .= url_dasar() . "/verifikasi.php?email=$email&kode=$status";

        kirim_email($email, $nama_lengkap, $judul_email, $isi_email);

        $password_encrypt = password_hash($password, PASSWORD_DEFAULT);
        $query = $conn->prepare("INSERT INTO users (email,nama_lengkap,password,status) VALUES (?,?,?,?)");
        $query->bind_param("ssss", $email, $nama_lengkap, $password_encrypt, $status);
        if ($query->execute()) {
            $sukses = "Pendaftaran Berhasil.";
        }
        $query->close();
    }
}
?>

<?php if ($error) {
    echo "<div class='error'> <ul>$error</ul></div>";
} ?>
<?php if ($sukses) {
    echo "<div class='sukses'> $sukses </div>";
} ?>


<form action="" method="post">
    <table>
        <tr>
            <td class="label">Email:</td>
            <td>
                <input type="text" name="email" class="input" value="<?php echo $email ?>">
            </td>
        </tr>
        <tr>
            <td class="label">Nama Lengkap:</td>
            <td>
                <input type="text" name="nama_lengkap" class="input" value="<?php echo $nama_lengkap ?>">
            </td>
        </tr>
        <tr>
            <td class="label">Password Lama:</td>
            <td>
                <input type="password" name="password" class="input">
            </td>
        </tr>
        <tr>
            <td class="label">Password Baru:</td>
            <td>
                <input type="password" name="password_baru" class="input">
            </td>
        </tr>
        <tr>
            <td class="label">Konfirmasi Password:</td>
            <td>
                <input type="password" name="konfirmasi_password" class="input">
                <br>
                Sudah Punya Akun? Silahkan <a href="login.php">Login</a>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="simpan" value="Simpan" class="tbl-biru" />
            </td>
        </tr>
    </table>
</form>

<?php include("inc_footer.php"); ?>