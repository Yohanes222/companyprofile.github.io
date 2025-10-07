<?php

use LDAP\Result;

function url_dasar()
{
    // $_SERVER['SERVER_NAME']. = alamat website, misalkan websitemu.com
    // $_SERVER['SCRIPT_NAME'] = directory website, websitemu.com/blog/ $_SERVER['SCRIPT_NAME']
    $url_dasar = "http://" . $_SERVER['SERVER_NAME'] . dirname($_SERVER['SCRIPT_NAME']);
    return $url_dasar;
}

function gambar($id)
{
    global $conn;
    $query = "SELECT * FROM halaman WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $r1 = mysqli_fetch_array($result);
    $text = $r1['isi'];

    preg_match('/< *img[^>]*src *= *["\']?([^"\']*)/i', $text, $img);
    $gambar = $img[1];
    $gambar = str_replace("../gambar/", url_dasar() . "/gambar/", $gambar);
    return $gambar;

}


function kutipan($id)
{
    global $conn;
    $query = "SELECT * FROM halaman WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    $r1 = mysqli_fetch_array($result);
    $kutipan = $r1['kutipan'];

    return $kutipan;
}

function judul($id)
{
    global $conn;
    $query = "SELECT * FROM halaman WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    $r1 = mysqli_fetch_array($result);
    $judul = $r1['judul'];

    return $judul;
}


function isi($id)
{
    global $conn;
    $query = "SELECT * FROM halaman WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $r1 = mysqli_fetch_array($result);
        $isi = strip_tags($r1['isi']);
        return $isi;
    } else {
        echo "Data tidak ditemukan";
    }
}

function bersihkan_judul($judul)
{
    $judul_baru = strtolower($judul);
    $judul_baru = preg_replace("/[^a-zA-Z0-9\s]/", "", $judul_baru);
    $judul_baru = str_replace(" ", "-", $judul_baru);
    return $judul_baru;
}

function link_halaman($id)
{
    global $conn;
    $query = "SELECT * FROM halaman WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result)) {
        $r1 = mysqli_fetch_array($result);
        $judul = bersihkan_judul($r1['judul']);
        return url_dasar() . "/halaman.php/$id/$judul";
    } else {
        echo "Data tidak ditemukan";
    }
}

function ambil_id()
{
    $id = "";
    //$_SERVER ['PATH_INFO'] adalah '/123'
    if (isset($_SERVER['PATH_INFO'])) {
        //dirname untuk mengambil path awal contoh /data/123 jadinya /data
        $id = dirname($_SERVER['PATH_INFO']);
        // Hapus semua karakter selain angka
        $id = preg_replace("/[^0-9]/", "", $id);
    }
    return $id;
}
// var_dump(ambil_id());die;

function set_isi($isi)
{
    $isi = str_replace("../gambar/", url_dasar() . "/gambar/", $isi);
    return $isi;
}

function maximum_kata($isi, $maximum)
{
    $array_isi = explode(" ", $isi);
    $array_isi = array_slice($array_isi, 0, $maximum);
    $isi = implode(" ", $array_isi);

    return $isi;
}

function tutors_foto($id){
    global $conn;
    $query = "SELECT * FROM tutors WHERE id = '$id'";
    $result = mysqli_query($conn,$query);
    $r1 = mysqli_fetch_array($result);
    $foto = $r1['foto'];

    if($foto){
        return $foto;
    }else{
        return 'tutors_default_picture.png';
    }
}

function clean($isi) {
    $clean = trim(strip_tags($isi));
    $clean = preg_replace('/&nbsp;|&#160;|\s+/', '', $clean); // bersihin whitespace dan &nbsp;
    return strlen($clean) === 0;
}

function link_tutors($id)
{
    global $conn;
    $query = "SELECT * FROM tutors WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result)) {
        $r1 = mysqli_fetch_array($result);
        $nama = bersihkan_judul($r1['nama']);
        return url_dasar() . "/tutors.php/$id/$nama";
    } else {
        echo "Data tidak ditemukan";
    }
}

function partners_foto($id){
    global $conn;
    $query = "SELECT * FROM partners WHERE id = '$id'";
    $result = mysqli_query($conn,$query);
    $r1 = mysqli_fetch_array($result);
    $foto = $r1['foto'];

    if($foto){
        return $foto;
    }else{
        return 'tutors_default_picture.png';
    }
}

function link_partners($id)
{
    global $conn;
    $query = "SELECT * FROM partners WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result)) {
        $r1 = mysqli_fetch_array($result);
        $nama = bersihkan_judul($r1['nama']);
        return url_dasar() . "/partners.php/$id/$nama";
    } else {
        echo "Data tidak ditemukan";
    }
}

function isi_info($id,$kolom){
    global $conn;
    $query = "SELECT $kolom FROM info WHERE id = '$id'";
    $result = mysqli_query($conn,$query);
    $r1 = mysqli_fetch_array($result);
    return $r1[$kolom];
}

    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
function kirim_email($email_penerima,$nama_penerima,$judul_email,$isi_email){

    $email_pengirim = "yohanesrafael80@gmail.com";
    $nama_pengirim = "noreply";
    //Load Composer's autoloader (created by composer, not included with PHPMailer)
    require getcwd().'/vendor/autoload.php';

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = $email_pengirim;                     //SMTP username
        $mail->Password   = 'secret';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom($email_pengirim, $nama_pengirim);
        $mail->addAddress($email_penerima, $nama_penerima);     //Add a recipient

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $judul_email;
        $mail->Body    = $isi_email;

        $mail->send();
        return 'sukses';
    } catch (Exception $e) {
        return "gagal: {$mail->ErrorInfo}";
    }
}

?>