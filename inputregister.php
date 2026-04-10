<?php
include 'koneksi.php';
$Username=$_POST['Username'];
$Password=$_POST['password'];
$Email=$_POST['email'];
$NamaLengkap=$_POST['namalengkap'];
$Alamat=$_POST['alamat'];
$Tipe=$_POST['tipe'];


$persiapan_query = mysqli_prepare(
    $Koneksi,
    "INSERT INTO user(Username,password,email,namalengkap,alamat,tipe)
    VALUE(?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($persiapan_query,"ssssss",$Username,$Password,
$Email,$NamaLengkap,$Alamat,$Tipe);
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
header('location:index.php');
