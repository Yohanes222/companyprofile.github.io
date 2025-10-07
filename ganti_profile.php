<?php include("inc_header.php"); ?>
<?php
if (isset($_SESSION['users_email']) == '') {
    header("Location: login.php");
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

<h3>Ganti Profile</h3>

<?php
$email = "";
$nama_lengkap = "";
$error = "";
$sukses = "";

if (isset($_POST['simpan'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $password_lama = $_POST['password_lama'];
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (empty($nama_lengkap)) {
        $error .= "<li>Silahkan masukkan nama lengkap</li>";
    }
    if ($password != ''){
        $query = "SELECT * FROM users WHERE email ='".$_SESSION['users_email']."'";
        $result = mysqli_query($conn,$query);   
        $r1 = mysqli_fetch_array($result);
        if (!password_verify($password,$r1['password']) != $r1['password']){
            $error .= "<li>Password yang anda masukkan tidak sesuai dengan password sebelumnya</li>";
        }
        
        if (empty($password_lama || empty($password) || empty($konfirmasi_password))){
            $error .= "<li>Semua Form wajib di isi</li>";
        }
        if ($password != $konfirmasi_password){
            $error .= "<li>Silahkan masukkan password dan konfirmasi password dengan sama</li>";
        }
        if (strlen($password) < 8){
            $error .= "<li>Maksimal 8 karakter</li>";
        }
    }
    if (empty($error)){
        $query = "UPDATE users SET nama_lengkap ='".$nama_lengkap."' WHERE email= '".$_SESSION['users_email']."'";
        mysqli_query($conn,$query);
        $_SESSION['users_nama_lengkap'] = $nama_lengkap;

        if ($password){
            $passwordhash = password_hash($password,PASSWORD_DEFAULT);
            $query1 = "UPDATE users SET password = '$passwordhash' WHERE email = '".$_SESSION['users_email']."' ";
            mysqli_query($conn,$query1);
        }
        
        $sukses = "Data berhasil diubah";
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
                <?php echo $_SESSION['users_email'] ?>
            </td>
        </tr>
        <tr>
            <td class="label">Nama Lengkap:</td>
            <td>
                <input type="text" name="nama_lengkap" class="input"
                    value="<?php echo $_SESSION['users_nama_lengkap'] ?>">
            </td>
        </tr>
        <tr>
            <td class="label">Password Lama</td>
            <td>
                <input type="password" name="password_lama" class="input">
            </td>
        </tr>
        <tr>
            <td class="label">Password Baru</td>
            <td>
                <input type="password" name="password" class="input">
            </td>
        </tr>
        <tr>
            <td class="label">Konfirmasi Password:</td>
            <td>
                <input type="password" name="konfirmasi_password" class="input">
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