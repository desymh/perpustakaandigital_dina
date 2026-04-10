<?php
include 'koneksi.php';

// Ambil input & rapikan
$kategori = trim($_POST['kategori']);

// Validasi kosong
if ($kategori === '') {
?>
    <script>
        alert("Kategori tidak boleh kosong!");
        history.go(-1);
    </script>
<?php
    exit();
}

// ================= CEK DUPLIKAT =================
$cek = mysqli_prepare(
    $Koneksi,
    "SELECT * FROM kategoribuku WHERE LOWER(NamaKategori) = LOWER(?)"
);

mysqli_stmt_bind_param($cek, "s", $kategori);
mysqli_stmt_execute($cek);
$hasil = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($hasil) > 0) {
?>
    <script>
        alert("Kategori sudah ada!");
        history.go(-1);
    </script>
<?php
    exit();
}

// ================= INSERT DATA =================
$persiapan_query = mysqli_prepare(
    $Koneksi,
    "INSERT INTO kategoribuku(NamaKategori) VALUES(?)"
);

mysqli_stmt_bind_param($persiapan_query, "s", $kategori);
$eksekusi_query = mysqli_stmt_execute($persiapan_query);


if ($eksekusi_query == false) {
?>
    <script>
        alert("<?php echo mysqli_stmt_error($persiapan_query); ?>");
        history.go(-1);
    </script>
<?php
    exit();
}

// ================= REDIRECT =================
header('location:home_petugas.php?pg=kategori');
exit();
?>