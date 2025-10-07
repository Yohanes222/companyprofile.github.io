<?php include("inc_header.php"); ?>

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

<h3>Login Akun</h3>

<?php
$email = "";
$password = "";
$error = "";
$sukses = "";


if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    if (empty($email) || empty($password)) {
        $error .= "<li>Email dan Password Wajib di isi</li>";
    } else {
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        $r1 = mysqli_fetch_array($result);
        $n1 = mysqli_num_rows($result);
        if ($n1 == 0 || !password_verify($password, $r1['password'])) {
            $error .= "<li>Email atau Password yang kamu masukkan Salah.</li>";
        }
        if (empty($error)) {
            $_SESSION['users_email'] = $email;
            $_SESSION['users_nama_lengkap'] = $r1['nama_lengkap'];
            $sukses = "Berhasil Login";
            header("Location: index.php?berhasil=" . strtolower(urlencode($sukses)));
            exit();
        }
    }
}

?>
<?php if ($error) {
    echo "<div class='error'><ul class='pesan'>$error </ul></div>";
} ?>

<form action="" method="post">
    <table>
        <tr>
            <td class="label">Email</td>
            <td>
                <input type="text" name="email" class="input" value="<?php echo $email ?>">
            </td>
        </tr>
        <td class="label">Password</td>
        <td>
            <input type="password" name="password" class="input" />
        </td>
        </tr>
        <tr>
            <td></td>
            <td>
            <a href="index.php">
                    <input type="submit" name="login" value="Login" class="tbl-biru" />
            </a>
            <a href="update_password.php">
                <input type="button" name="uppw" value="Forgot password" class="tbl-biru">
            </a>
            </td>
        </tr>
    </table>
</form>

<?php include("inc_footer.php"); ?>