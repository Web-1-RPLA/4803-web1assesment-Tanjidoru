<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM kamar, tamu";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en"> 

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="../style_absensi.css">
</head>

<body>
    <div class="container">
        <h2>Tambah Resevasi Baru</h2>
        <form action="proses_tambah_reservasi.php" method="post">
            <label for="nama">Pilih Nama :</label>
            <select name="nama">
                <?php
            while ($opsi = mysqli_fetch_assoc($result)) {
                ?>
                <option value="<?= htmlspecialchars($opsi['id']) ?>"><?= htmlspecialchars($opsi['nama']) ?></option>
                <?php } ?>
            </select>
            <label for="nama">Pilih Kamar :</label>
            <select name="nomor_kamar">
                <?php
            while ($opsi = mysqli_fetch_assoc($result)) {
                ?>
                <option value="<?= htmlspecialchars($opsi['id']) ?>"><?= htmlspecialchars($opsi['nomor_kamar']) ?></option>
                <?php } ?>
            </select>
            <label for="tanggal_checkin">Tanggal Checkin : </label>
            <input type="datetime-local" name="tanggal_checkin" id="">
            <br>
            <label for="tanggal_checkout">Tanggal Checkout : </label>
            <input type="datetime-local" name="tanggal_checkout" id="">

            <input type="submit" value="Simpan">
        </form>
    </div>
    </body>
    
    </html>