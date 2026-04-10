<?php
session_start();
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda Petugas</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #eef4f9;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #6ea8d7, #4f7fa8);
    color: white;
    padding: 30px 20px;
    text-align: center;
}

.header h1 {
    margin: 0;
}

.header p {
    margin-top: 5px;
}

/* NAVBAR */
.navbar {
    background: white;
    padding: 12px 20px;
    display: flex;
    justify-content: flex-end;
    gap: 25px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.navbar a {
    text-decoration: none;
    color: #4f7fa8;
    font-weight: 500;
}

.navbar a:hover {
    color: #2c5d87;
}

/* ACTIVE MENU */
.active {
    border-bottom: 2px solid #4f7fa8;
    font-weight: bold;
}

/* CONTAINER */
.container {
    padding: 30px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 6px 12px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    color: #4f7fa8;
}

.card p {
    color: #666;
}

.card a {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 14px;
    background: #6ea8d7;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 15px;
    background: #4f7fa8;
    color: white;
    margin-top: 40px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h1> Perpustakaan Digital</h1>
    <p>Selamat datang, <?= $_SESSION['Username'] ?? 'Petugas'; ?></p>
</div>

<!-- NAVBAR -->
<div class="navbar">
    <a href="home_petugas.php" class="<?= !isset($_GET['pg']) ? 'active' : '' ?>">Dashboard</a>

    <a href="?pg=kategori" class="<?= ($_GET['pg'] ?? '')=='kategori' ? 'active' : '' ?>">Kategori</a>

    <a href="?pg=buku" class="<?= ($_GET['pg'] ?? '')=='buku' ? 'active' : '' ?>">Buku</a>

    <a href="?pg=laporan" class="<?= ($_GET['pg'] ?? '')=='laporan' ? 'active' : '' ?>">Laporan</a>

    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="container">

<?php
// ================= ROUTING =================
if (isset($_GET['pg'])) {
    switch ($_GET['pg']) {

        case 'kategori':
            include "kategori.php";
            break;

        case 'buku':
            include "buku.php";
            break;

        case 'laporan':
            include "laporan.php";
            break;

        default:
            echo "<h3>Halaman tidak ditemukan</h3>";
            break;
    }
} else {
?>

<!-- DASHBOARD -->
<h2>Petugas</h2>

<div class="grid">

    <div class="card">
        <h3> Kelola Kategori</h3>
        <p>Tambah, edit, dan hapus kategori buku</p>
        <a href="?pg=kategori">Masuk</a>
    </div>

    <div class="card">
        <h3> Kelola Buku</h3>
        <p>Manajemen data buku dan cover</p>
        <a href="?pg=buku">Masuk</a>
    </div>

    <div class="card">
        <h3> Laporan</h3>
        <p>Lihat data peminjaman dan pengembalian</p>
        <a href="?pg=laporan">Masuk</a>
    </div>

</div>

<?php } ?>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2025 Perpustakaan Digital. Semua Hak Dilindungi.
</div>

</body>
</html>