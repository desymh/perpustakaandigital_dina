<?php
include 'koneksi.php';

if(isset($_GET['id'])) {

    $id = intval ($_GET['id']);
    $sql = "DELETE FROM kategoribuku WHERE KategoriID=$id";
    
    if(mysqli_query($Koneksi,$sql)) {
        echo "<script>
             alert('Data berhasil dihapus');
             window.location='home_petugas.php?pg=kategori';
             </script>";
        }else{
            echo "<script>
            alert('Gagal menghapus data');
            window.location='home_petugas.php?pg=kategori';
            </script>";
        }
}else{
    header('location:home_petugas.php?pg=kategori');
}
?>
                                                                                                                                                                                                                    