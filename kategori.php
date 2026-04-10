<?php
include 'koneksi.php';
$pesan="";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    if (!empty($kategori)) {
        $sql = "INSERT INTO kategoribuku (NamaKategori) VALUES ('$kategori')";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "Kategori berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambahkan kategori.";
        }
    } else {
        $pesan = "Kategori tidak boleh kosong.";
    }
}

$data_kategori = mysqli_query($Koneksi, "SELECT * FROM kategoribuku
ORDER BY KategoriID ASC");
?>

<style>
    .form-kategori {
        max-width: 500px;
        margin: 20px auto;
        padding: 0;
    }

    .form-kategori h2 {
        color: #004080;
        margin-bottom: 15px;
        font-size: 20px;
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px; 
    }

    .form-kategori label {
        display: block;
        margin-bottom: 5px;
        color: #333;
    }

    .form-kategori input {
        width: 100%;
        padding: 8px;
        border: 1px solid #aaa;
        border-radius: 4px;
        margin-bottom: 10px;
    }

    .form-kategori button {
        background-color: #5c7b9d;
        color: white;
        border: none;
        padding: 8px 16px;
        font-size: 14px;
        border-radius: 4px;
        cursor: pointer;
    }

    .form-kategori button:hover {
        background-color: #bcd6e7;
    }

    .alert {
        background-color: #d9edf7;
        color: #5c7b9d;
        padding: 10px;
        margin-bottom: 15px;
        border-left: 4px solid #5c7b9d;
    }

    .tabel-kategori {
        max-width: 600px;
        margin: 30px auto;
    }

    .tabel-kategori h2 {
        color: 100%;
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
        background-color: #5c7b9d;
        color: white;
    }

    table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    table tr:hover {
        background-color: #eef5ff;
    }
    </style>

    <div class="form-kategori"> 
        <h2>Tambah Kategori Buku</h2>

    <?php if (!empty($pesan)) : ?>
        <div class="alert"><?php echo htmlspecialhars($pesan); ?></div>
    <?php endif; ?>

    <form action="inputkategori.php" method="post">
        <label for="kategori">Nama Kategori</label>
        <input type="text" name="kategori" id="kategori" required>
        <button type="submit">Simpan</button>
    </form>
</div>

<div class="tabel-kategori">
    <h2>Daftar Kategori Buku</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
             </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($data_kategori)) {
                ?>
                <tr>
                        <td><?=$no++?></td>
                        <td><?= htmlspecialchars ($row['NamaKategori'])?></td>
                        <td><a href="hapuskategori.php?id=<?= $row ['KategoriID'] ?>"
                onclick="return confirm ('Yakin mau hapus?')"
                style="color:army">Hapus</a>
             </td>  
             </tr>
             <?php
            }
            ?>
        </tbody>
    </table>
</div></body></html>