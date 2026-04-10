<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION["Tipe"])) {

    header("location:login.php");
    exit();
}

if ($_SESSION["Tipe"] == "petugas") {
    header('location:home_petugas.php');
    exit();
} else if ($_SESSION["Tipe"] === "peminjam") {
    header('location:home_peminjam.php');
    exit();
} else {

    session_destroy();
    header("location:login.php");
    exit();
}
?>