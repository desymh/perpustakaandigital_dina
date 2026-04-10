<?php
include 'koneksi.php';
session_start();

// pastikan user login
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit;
}
$userid = $_SESSION['UserID'];
$pesan = "";

// --- PROSES SIMPAN/EDIT ULASAN ---
if ($_SERVER["REQUEST_METHOD"] == "POST" 
&& isset($_POST['simpan'])) {
    $ulasanid = $_POST['UlasanID'];
    $bukuid   = $_POST['BukuID'];
    $ulasan   = trim($_POST['Ulasan']);
    $rating   = intval($_POST['Rating']);

    // validasi sederhana
    if ($bukuid == "" || $ulasan == "" || $rating < 1 
    || $rating > 5) {
        $pesan = "Data tidak boleh kosong atau rating 
        tidak valid.";
    } else {
        if ($ulasanid == "") {
            $sql = "INSERT INTO ulasanbuku (UserID, BukuID, 
            Ulasan, Rating) 
                    VALUES ('$userid', '$bukuid', '$ulasan', 
                    '$rating')";
        } else {
            $sql = "UPDATE ulasanbuku 
                    SET BukuID='$bukuid', Ulasan='$ulasan', 
                    Rating='$rating' 
                    WHERE UlasanID='$ulasanid' 
                    AND UserID='$userid'";
        }
        if (mysqli_query($Koneksi, $sql)) {
            $pesan = "Ulasan berhasil disimpan.";
        } else {
            $pesan = "Terjadi kesalahan: " . mysqli_error($Koneksi);
        }
    }
}

// --- PROSES DELETE ---
if (isset($_GET['hapus'])) {
    $hapusid = $_GET['hapus'];
    $sql = "DELETE FROM ulasanbuku WHERE ulasanid='$hapusid' 
    AND UserID='$userid'";
    if (mysqli_query($Koneksi, $sql)) {
        $pesan = "Ulasan berhasil dihapus.";
    } else {
        $pesan = "Gagal menghapus: " . mysqli_error($Koneksi);
    }
}

// --- AMBIL DATA ULASAN (PAGING) ---
$batas   = 5;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$mulai   = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;

$sqlUlasan = "SELECT u.UlasanID, b.Judul, u.Ulasan, u.Rating 
              FROM ulasanbuku u 
              JOIN buku b ON u.BukuID = b.BukuID 
              WHERE u.UserID='$userid'
              LIMIT $mulai, $batas";
$dataUlasan = mysqli_query($Koneksi, $sqlUlasan);

$totalData = mysqli_num_rows(mysqli_query($Koneksi, 
              "SELECT * FROM ulasanbuku WHERE UserID='$userid'"));
$totalHal  = ceil($totalData / $batas);

// --- FORM EDIT ULASAN ---
$editid = "";
$editBukuid = "";
$editUlasan = "";
$editRating = 0;

if (isset($_GET['edit'])) {
    $editid = $_GET['edit'];
    $res = mysqli_query($Koneksi, 
           "SELECT * FROM ulasanbuku WHERE UlasanID='$editid' 
           AND UserID='$userid'");
    if ($row = mysqli_fetch_assoc($res)) {
        $editid     = $row['UlasanID'];
        $editBukuid = $row['BukuID'];
        $editUlasan = $row['Ulasan'];
        $editRating = $row['Rating'];
    }
}

// --- LIST BUKU UNIK YANG PERNAH DIPINJAM ---
$listBuku = mysqli_query($Koneksi,
            "SELECT DISTINCT b.BukuID, b.Judul
             FROM peminjaman p 
             JOIN buku b ON p.BukuID = b.BukuID 
             WHERE p.UserID='$userid'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Ulasan Buku</title>
    <style>
        body { font-family: Arial, sans-serif;
                background: #f4f4f4; padding: 20px; }
        h2 { color: #333; }
        form { background: #fff; padding: 15px;
                border-radius: 5px; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], textarea, select { width: 100%;
                padding: 8px; margin-top: 5px; } 
        .rating {display: flex; gap: 5px; margin-top: 5px; }
        .rating input { display: none; }
        .rating label { font-size: 24px; color: #ccc;
                cursor: pointer; }
        .rating input:checked ~ label,
        .rating label:hover,
        .rating label:hover ~ label { color: gold; }
        table { width: 100%; border-collapse: collapse;
                margin-top: 15px; background: #fff; } 
        th, td { border: 1px solid #ccc; padding: 8px;
                text-align: left; }
        th { background: #eee; }
        .message { margin-bottom: 15px; color: green; }
        .pagination a { padding: 5px 10px; margin: 2px; 
                border: 1px solid #999; background: #fff;
                text-decoration: none; }
        .pagination a.active { background: #ddd; }
        .btn { padding: 6px 12px; margin-top: 10px; 
                cursor: pointer; }
        .btn-danger { background: red; color: #fff;
                border: none; }
        .btn-edit { background: orange; color: #fff;
                border: none; }
        .btn-home { background: #555; color: #fff;
                text-decoration: none; padding: 6px 12px;
                border-radius: 3px; }  
    </style>
</head>
<body>
    <h2>Input / Edit Ulasan Buku</h2>
    <?php if ($pesan != "") echo "<div class='message'>
    $pesan</div>"; ?>
    <form method="POST">
        <input type="hidden" name="UlasanID" 
        value="<?php echo $editid; ?>">
        <label>Pilih Buku:</label>
        <select name="BukuID" required>
            <option value="">-- Pilih Buku --</option>
            <?php while($b = mysqli_fetch_assoc($listBuku)) 
            { ?>
                <option value="<?php echo $b['BukuID']; ?>" 
                    <?php if ($b['BukuID'] == $editBukuid) 
                    echo "selected"; ?>>
                    <?php echo $b['Judul']; ?>
                </option>
            <?php } ?>
        </select>
        <label>Ulasan:</label>
        <textarea name="Ulasan" rows="3" required>
            <?php echo $editUlasan; ?></textarea>
        <label>Rating:</label>
        <div class="rating">
            <?php for ($i=5; $i>=1; $i--): ?>
                <input type="radio" id="star<?php echo $i; ?>" 
                name="Rating" value="<?php echo $i; ?>" 
                    <?php if ($editRating == $i) echo "checked"; 
                    ?> required>
                <label for="star<?php echo $i; ?>">&#9733;</label>
            <?php endfor; ?>
        </div>
        <button type="submit" name="simpan" class="btn">
            Simpan</button>
        <a href="home_peminjam.php" class="btn-home">
            Kembali ke Home</a>
    </form>

    <h2>Daftar Ulasan Saya</h2>
    <table>
        <tr>
            <th>Judul Buku</th>
            <th>Ulasan</th>
            <th>Rating</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($dataUlasan)) 
        { ?>
        <tr>
            <td><?php echo $row['Judul']; ?></td>
            <td><?php echo $row['Ulasan']; ?></td>
            <td>
                <?php for ($i=1; $i<=5; $i++): ?>
                <?php echo ($i <= $row['Rating']) ? "&#9733;" : "&#9734;"; ?>
                <?php endfor; ?>
            </td>
            <td>
                <a href="?edit=<?php echo $row['UlasanID']; ?>" 
                class="btn-edit">Edit</a>
                <a href="?hapus=<?php echo $row['UlasanID']; ?>" 
                class="btn-danger" onclick="return 
                confirm('Hapus ulasan ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <div class="pagination">
        <?php for ($i=1; $i<=$totalHal; $i++) { ?>
            <a href="?halaman=<?php echo $i; ?>" 
            class="<?php if($halaman==$i) echo 'active'; ?>">
            <?php echo $i; ?></a>
        <?php } ?>
    </div>
</body>
</html>
