<?php
include 'koneksi.php'; 
session_start();

if (!isset($_SESSION['UserID'])) { 
    header("Location: login.php"); 
    exit;
}

$UserID = $_SESSION['UserID']; 
$pesan = "";

//--------------- PROSES PINJAM ----------------
if ($_SERVER ["REQUEST_METHOD"] == "POST" && isset ($_POST['pinjam'])) { 
    $BukuID = $_POST['BukuID']; 
    $TanggalPeminjaman = date('Y-m-d');
    $TanggalPengembalian = date('Y-m-d', strtotime('+7 days')); 
    $StatusPeminjaman = 'dipinjam';

    // Cek apakah buku ini sudah dipinjam dan belum dikembalikan 
    $cek = mysqli_query ($Koneksi, "SELECT * FROM peminjaman
    WHERE UserID = '$UserID' AND BukuID = '$BukuID'
    AND StatusPeminjaman = 'dipinjam'");

    if (mysqli_num_rows ($cek) == 0) { 
        $insert = mysqli_query($Koneksi, "INSERT INTO 
        peminjaman (UserID, BukuID, TanggalPeminjaman, 
        TanggalPengembalian, StatusPeminjaman) 
        VALUES ('$UserID', '$BukuID', '$TanggalPeminjaman',
        '$TanggalPengembalian', '$StatusPeminjaman')");
        $pesan = $insert ? "Peminjaman berhasil!":
        "Peminjaman gagal!";
    }  else {
        $pesan = "Buku ini sudah Anda pinjam dan belum dikembalikan!";
    }
}

//--------------- PROSES KEMBALIKAN ---------------
if ($_SERVER ["REQUEST_METHOD"] == "POST" &&
isset($_POST['kembalikan'])) {
    $PeminjamID = $_POST['PeminjamID'];
    $update = mysqli_query ($Koneksi, "UPDATE peminjaman
    SET StatusPeminjaman = 'dikembalikan' WHERE
    PeminjamID = '$PeminjamID'");
    $pesan = $update ? "Pengembalian berhasil!":
    "'Pengembalian gagal!";
}
       
//--------------- PAGING SETUP ---------------
$limit = 5;
$page = isset($_GET['page']) ? (int) $_GET['page']: 1;
$start = ($page - 1) * $limit;

// Ambil total data buku 
$total = mysqli_query ($Koneksi, "SELECT COUNT(*) as total FROM buku"); 
$total_rows = mysqli_fetch_assoc($total) ['total'];
$total_pages = ceil($total_rows / $limit);

// Ambil data buku dengan kategori 
$buku = mysqli_query ($Koneksi, "SELECT buku.*, KategoriBuku.NamaKategori
FROM buku INNER JOIN KategoriBuku ON 
buku.KategoriID = KategoriBuku.KategoriID
LIMIT $start, $limit");

// Ambil buku yang sedang dipinjam user
$peminjaman = mysqli_query ($Koneksi, "SELECT peminjaman.*, buku.judul 
FROM peminjaman JOIN buku ON peminjaman.BukuID = buku.BukuID
WHERE peminjaman.UserID = '$UserID' AND 
peminjaman.StatusPeminjaman = 'dipinjam'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
        <title>Halaman Peminjaman Buku</title>
        <style>
            body {
                font-family: Arial, sans-serif; 
                margin: 20px;
            }
            table{
                border-collapse: collapse; 
                width: 100%; 
                margin-bottom: 15px;
            }
            th, td { 
                border: 1px solid #aaa; 
                padding: 8px; 
                text-align: left;
            }
            th {
                background-color: #749dc2;
            }
            .alert {
                padding: 10px; 
                background-color: #edf5fc; 
                border: 1px solid #ccc; 
                margin-bottom: 20px; 
                color: #333;
            }
            .pagination a {
                padding: 6px 12px; 
                margin: 0 3px; 
                text-decoration: none;
                background-color: #eee; 
                color: #333; 
                border: 1px solid #ccc;
            }
            .pagination a.active { 
                background-color: #333; 
                color: white;
            }
            .btn-home {
                display: inline-block; 
                margin-bottom: 15px; 
                padding: 8px 14px;
                background-color: #5c7b9d;
                color: white;
                text-decoration: none;
                border-radius: 4px;
            }
        </style>
</head> 
<body>

<a href="home_peminjam.php" class="btn-home"> Kembali ke Home</a>

<?php if (!empty($pesan)): ?>
    <div class="alert"><?= $pesan ?></div> 
<?php endif; ?>

<h2>Daftar Buku Tersedia</h2> 
<table>
    <tr>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc ($buku)): ?>
        <tr>
            <td><?= htmlspecialchars($row['Judul']) ?></td> 
            <td><?= htmlspecialchars($row['Penulis']) ?></td> 
            <td><?= htmlspecialchars($row['Penerbit']) ?></td> 
            <td><?= htmlspecialchars($row['TahunTerbit']) ?></td> 
            <td><?= htmlspecialchars($row['NamaKategori']) ?></td> 
            <td>
                <form method="POST">
                    <input type="hidden" name="BukuID" 
                    value="<?= $row['BukuID'] ?>"> 
                    <button type="submit" 
                    name="pinjam">Pinjam</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?> 
</table>

<div class="pagination">
    <?php for ($i = 1; $i <= $total_pages; $i++): ?> 
        <a href="?page=<?= $i ?>"
        class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>

<h2>Buku yang Sedang Dipinjam</h2>
<table>
    <tr>
        <th>Judul</th>
        <th>Tanggal Pinjam</th> 
        <th>Tanggal Kembali</th> 
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($peminjaman)): ?> 
        <tr>
            <td><?= htmlspecialchars($row['judul']) ?></td> 
            <td><?= date('d-m-Y', strtotime($row['TanggalPeminjaman'])) ?></td>
            <td> <?= date('d-m-Y', strtotime($row['TanggalPengembalian'])) ?></td> 
            <td>
                <form method="POST">
                    <input type="hidden" name="PeminjamID" 
                    value="<?= $row['PeminjamID'] ?>"> 
                    <button type="submit" name="kembalikan"> 
                        Kembalikan</button>
                </form>
            </td>
        </tr> 
    <?php endwhile; ?>
</table>
</body></html>