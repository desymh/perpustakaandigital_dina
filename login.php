<?php
include 'koneksi.php';
$u = trim($_POST['Username']);
$p = trim($_POST['password']);

if ($u === '' || $p === '') {
    echo "<script>
        alert('Username dan Password tidak boleh kosong!');
        history.go(-1);
    </script>";
    exit();
}

if (ctype_space($u) || ctype_space($p)) { 
    echo "<script>
        alert('Username dan Password tidak boleh hanya berisi spasi!')
        history.go(-1);
    </script>";
    exit();
}

$allowed_chars = '/^[a-zA-Z0-9@._\-]+$/';
if (!preg_match($allowed_chars, $u) || !preg_match($allowed_chars, $p)) {
    echo "<script>
        alert('Username atau Password mengandung karakter tidak valid!');
        history.go(-1);
    </script>";
    exit();
}


$persiapan_query = mysqli_prepare(
    $Koneksi,
    "SELECT * FROM user WHERE Username=? AND password=?"
);

mysqli_stmt_bind_param($persiapan_query,"ss",$u,$p);

$eksekusi_query = mysqli_stmt_execute($persiapan_query);

if (!$eksekusi_query) {
    echo "<script>
        alert('terjadi kesalahan saat login: " . 
        mysqli_stmt_error($persiapan_query) . "');
        history.go(-1);
    </script>";
    exit();
}

$hasil = mysqli_stmt_get_result($persiapan_query);
$cekdata = mysqli_fetch_array($hasil, MYSQLI_ASSOC);
$periksa = mysqli_num_rows($hasil);

session_start();
if ($periksa != 0) {
    $_SESSION["UserID"] = $cekdata["UserID"];
    $_SESSION["Username"] = $cekdata["Username"];
    $_SESSION["Tipe"] = $cekdata["Tipe"];
    header('location:ceklogin.php');
    exit();
} else {
    echo "<script>
        alert('USERNAME atau PASSWORD Anda salah. Silahkan coba lagi!');
        history.go(-1);
    </script>";
    exit();
}
?>