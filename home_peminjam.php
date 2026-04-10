<?php
session_start();

// Cek login
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit;
}

// Ambil nama user
$username = $_SESSION['Username'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Beranda Peminjam</title>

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
    gap: 20px;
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

/* CONTAINER */
.container {
    padding: 30px;
}

.container h2 {
    margin-bottom: 20px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
    text-decoration: none;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    color: #4f7fa8;
    margin-bottom: 10px;
}

.card p {
    color: #666;
    font-size: 14px;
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
    <p>Selamat Datang, <?= htmlspecialchars($username); ?> </p>
</div>

<!-- NAVBAR -->
<div class="navbar">
    <a href="home_peminjam.php">Dashboard</a>
    <a href="viewbukutersedia.php">Buku</a>
    <a href="viewulasan.php">Ulasan</a>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="container">

<h2> Peminjam</h2>

<div class="grid">

    <a class="card" href="viewbukutersedia.php">
        <h3>Buku Tersedia</h3>
        <p>Jelajahi buku yang tersedia untuk dipinjam</p>
    </a>

    <a class="card" href="viewulasan.php">
        <h3> Ulasan Buku</h3>
        <p>Baca dan buat ulasan buku favoritmu</p>
    </a>

</div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2025 Perpustakaan Digital. Semua Hak Dilindungi.
</div>

</body>
</html>