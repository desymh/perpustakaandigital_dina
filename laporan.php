<?php
include 'koneksi.php';

$laporan = [];
$bulanDipilih = "";
$tahunDipilih = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $bulanDipilih = $bulan;
    $tahunDipilih = $tahun;

$query = "
    SELECT p.*, b.Judul, u.Username
    FROM peminjaman p
    JOIN buku b ON p.BukuID = b.BukuID
    JOIN user u ON p.UserID = u.UserID
    WHERE MONTH(p.TanggalPeminjaman) = '$bulan'
    AND YEAR(p.TanggalPeminjaman) = '$tahun'
    ORDER BY p.TanggalPeminjaman ASC
    ";
    $result = mysqli_query($Koneksi, $query);
    while ($row = mysqli_fetch_assoc($result)) {
    $laporan[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Bulanan</title>
<style>
    body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    padding: 20px;
}
h2 {
    text-align: center;
}
form {
    margin-bottom: 20px;
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}
table, th, td {
    border: 1px solid #ccc;
}
th, td {
    padding: 8px;
    text-align: center;
}
.btn {
    background: #5c7b9d;
    color: #fff;
    padding: 6px 12px;
    border: none;
    cursor: pointer;
    border-radius: 4px;
}
.btn:hover {
    background: #bcd6e7;
}
.print-btn {
    background: #5c7b9d;
    margin-top: 10px;
}

/* === AREA CETAK === */
@media print {
    body * {
        visibility: hidden;
        /* sembunyikan semua */
    }
    #printArea, #printArea * {
        visibility: visible;
        /* tampilkan hanya area tabel */
    }
    #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
    </style>
</head>
<body>
<h2>Laporan Peminjaman Bulanan</h2>

<form method="POST">
    <label for="bulan">Bulan: </label>
    <select name="bulan" id="bulan" required>
        <?php for ($i=1; $i <= 12; $i++): ?>
            <option value="<?= $i ?>"
            <?= ($i==$bulanDipilih?"selected":"") ?>>
                <?= date("F", mktime(0,0,0,$i,1)) ?>
            </option>
        <?php endfor; ?>
        </select>
        <label for="tahun">Tahun: </label>
        <select name="tahun" id="tahun" required>
         <?php for ($i=date("Y"); $i >= 2000; $i--): ?>
             <option value="<?= $i ?>"
            <?= ($i==$tahunDipilih?"selected":"") ?>>
            <?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit" class="btn">Tampilkan</button>
</form>
<?php if (!empty($laporan)): ?>
    <!-- AREA CETAK -->
    <div id="printArea">
        <h3 style="text-align:center;">
            Laporan Peminjaman Bulan
            <?= date("F", mktime(0,0,0, $bulanDipilih,1)) ?>
            <?= $tahunDipilih ?>
        </h3>
        <table>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>User</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
            <?php foreach ($laporan as $index => $row): ?>
            <tr>
                <td><?= $index+1 ?></td>
                <td><?= $row['Judul'] ?></td>
                <td><?= $row['Username'] ?></td>
                <td><?= $row['TanggalPeminjaman'] ?></td>
                <td><?= $row['TanggalPengembalian'] ?></td>
                <td><?= $row['StatusPeminjaman'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    </div>
    <div style="text-align:center; margin-top:15px;">
        <button class="btn print-btn"
        onclick="window.print()">Cetak Laporan</button>
    </div>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p style="text-align:center;">
        Tidak ada data untuk periode ini.</p>
    <?php endif; ?>
</body>
</html>