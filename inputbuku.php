<?php
include 'koneksi.php';
$KategoriID=$_POST['KategoriID'];
$Judul=$_POST['Judul'];
$Penulis=$_POST['Penulis'];
$Penerbit=$_POST['Penerbit'];
$TahunTerbit=$_POST['TahunTerbit'];
$persiapan_query = mysqli_prepare(
    $Koneksi,
    "INSERT INTO buku(KategoriID, Judul, Penulis, Penerbit, TahunTerbit)
    VALUES(?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($persiapan_query,"isssi", $KategoriID, $Judul,
$Penulis,
$Penerbit, $TahunTerbit);
$eksekusi_query = mysqli_stmt_execute($persiapan_query);

if($eksekusi_query == false){
?>
    <script language="javascript">
        alert("<?php echo mysqli_stmt_error($persiapan_query); ?>");
        history.go(-1)
    </script>
 <?php
    exit();
}
header('location:home_petugas.php?pg=buku');
?>