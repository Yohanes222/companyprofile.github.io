<?php
session_start();
if (isset($_SESSION['admin_username']) != ''){
    header("Location:index.php");
    exit();
}
include("../inc/config.php");


$username = "";
$password = "";
$error = "";
$sukses = "";


if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Silahkan Masukkan Username dan Password";
    } else {
        $query = "SELECT * FROM admin WHERE username = '$username'";
        $result = mysqli_query($conn, $query);
        $r1 = mysqli_fetch_array($result);
        $n1 = mysqli_num_rows($result);

        if ($n1 == 0) {
            $error = "Username Tidak Ditemukan";
        } elseif (!password_verify($password, $r1['password'])) {
            $error = "Password yang anda Masukkan salah";
        } else {
            $_SESSION['admin_username'] = $username;
            header("Location:index.php");
            exit();
        }

    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Login Admin</title>
</head>

<body style="width:100%;max-width:330px;margin:auto;padding:15px">
    <form action="" method="post">
        <h1>Login Admin</h1>
        <?php if ($error) {
            ?>
            <div class="alert alert-danger" >
                <?php echo $error ?>
            </div>
            <?php
        } ?>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username Anda"
                value="<?php echo $username ?>" />
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" />
        </div>
        <button type="submit" class="btn btn-primary" name="login">Login</button>
    </form>
</body>

</html>