<?php 
include 'koneksi.php';

$pesan ="";

// Proses simpan data buku
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $KategoriID = $_POST['KategoriID'];
    $Judul = trim(mysqli_real_escape_string
    ($koneksi, $_POST['Judul']));
    $Penulis = trim(mysqli_real_escape_string
    ($koneksi, $_POST['Penulis']));
    $Penerbit = trim(mysqli_real_escape_string
    ($koneksi, $_POST['Penerbit']));
    $TahunTerbit = $_POST['TahunTerbit'];

    if ($KategoriID && $Judul && $penulis && $penerbit && $TahunTerbit) {
    $sql = "INSERT INTO buku (KategoriID, Judul, penulis,
    penerbit, TahunTerbit)
            VALUES ('$KategoriID', '$Judul', '$penulis',
            '$penerbit', '$TahunTerbit')";
        $pesan = mysqli_query($koneksi, $sql) ? "Buku berhasil disimpan."
        :"Gagal menyimpan buku.";
    } else {
        $pesan = "Semua field wajib diisi!";
    }
}

// Query 1: Untuk dropdown kategori
 $kategori_dropdown = mysqli_query($Koneksi, "SELECT * FROM kategoribuku
 ORDER BY NamaKategori ASC");

// Query 2: Untuk menampilkan daftar buku
$daftar_buku = mysqli_query($Koneksi,"
    SELECT buku.*, kategoribuku.NamaKategori
    FROM buku
    JOIN kategoribuku ON buku.KategoriID = kategoribuku.KategoriID 
    ORDER BY NamaKategori ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <title>Input Buku</title>
        <style>
            .form-buku {
                max-width: 700px;
                margin: 20px auto;
                padding: 10px 20px;
            }

            .form-row {
                display: flex;
                align-items: center; 
                margin-bottom: 12px;
            }

            .form-row label {
                width: 130px;
                font-weight: bold;
                color:rgb(95, 55, 9); 
                margin-right: 10px;
            }

            .form-row input,
            .form-row select {
                flex: 1;
                padding: 8px;
                border: 1px solid #bbb;
                border-radius: 4px;
                font-size: 14px;
            }

            .form-buku button {
                background-color: #5c7b9d;
                color: white;
                border: none;
                padding: 10px 20px;
                font-size: 14px;
                border-radius: 4px;
                cursor: pointer;
                margin-top: 10px;
            }

            .form-buku button:hover { 
                background-color: #bcd6e7;
            }

            .alert {
                background-color: #d9edf7;
                color: #31708f;
                padding: 10px;
                margin-bottom: 15px;
                border-left: 5px solid #31708f;
            }

            .tabel-kategori {
                max-width: 800px;
                margin: 30px auto;
            }

            .tabel-kategori h2 {
                color: #004080;
                margin-bottom: 10px;
                font-size: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }

            table th, table td {
                border: 1px solid #ccc;
                padding: 8px;
                text-align: left;
            }

            table th {
                background-color: #0275d8;
                color: white;
            }

            table tr:nth-child(even) { 
                background-color: #f9f9f9;
            }

            table tr:hover {
                background-color: #eef5ff;
            }
            </style>
        </head> 
        <body>
<div class="form-buku"> 
    <h2>Input Data Buku</h2>
   
    <?php if (!empty($pesan)) : ?> 
        <div class="alert"><?= $pesan ?></div> 
    <?php endif; ?>

    <form method="post" action="inputbuku.php">
        <div class="form-row">
            <label for="KategoriID">Kategori</label>
            <select name="KategoriID" id="KategoriID" required>
                <option value="">-- Pilih Kategori --</option> 
                <?php while ($row = mysqli_fetch_assoc ($kategori_dropdown)): ?> 
                    <option value="<?= $row['KategoriID']; ?>"> 
                        <?= htmlspecialchars($row['NamaKategori']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-row">
            <label for="Judul">Judul Buku</label>
            <input type="text" name="Judul" id="Judul" required>
        </div>

        <div class="form-row"> 
            <label for="Penulis">Penulis</label> 
            <input type="text" name="Penulis" id="Penulis" required>
        </div>

        <div class="form-row">
            <label for="Penerbit">Penerbit</label>
            <input type="text" name="Penerbit" id="Penerbit" required>
        </div>

        <div class="form-row">
            <label for="TahunTerbit">Tahun Terbit</label> 
            <input type="number" name="TahunTerbit" id="TahunTerbit" min="1900" 
            max="2099" required>
        </div>

        <button type="submit">SIMPAN</button> 
    </form>
</div>

<div class="tabel-kategori">
    <h2>Daftar Buku Tersedia</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
    while ($row = mysqli_fetch_assoc($daftar_buku)) {
        echo "<tr>
                    <td>{$no}</td>
                    <td>". htmlspecialchars ($row['NamaKategori']). "</td>
                    <td>". htmlspecialchars($row['Judul']). "</td>
                    <td>". htmlspecialchars($row['Penulis']). "</td>
                    <td>". htmlspecialchars ($row['Penerbit']). "</td>
                    <td>".htmlspecialchars($row['TahunTerbit']). "</td>
                </tr>";
        $no++;
    }
    ?>
    </tbody></table>
    </div></body></html>