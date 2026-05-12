<?php
require_once "../koneksi.php";

$sql = "SELECT * FROM kamar";

$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4903 607062500004 ALI GHIMAR BUDIANA</title>
    <link rel="stylesheet" type="text/css" href="../style.css">
    <script>
        function confirmationDelete(id) {
            if (confirm("Apakah anda yakin?")) {
                window.location.href = "hapus_kamar.php?id=" + id;
            }
        }
    </script>
</head>

<body>
    <h1>Data Tamu</h1>
    <center><a href="tambah_kamar.php" class="write-mahasiswa-button">Tambah Kamar</a> </center>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomor kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $nomor++;
            ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><?= $row['nomor_kamar'] ?></td>
                    <td><?= $row['tipe_kamar'] ?></td>
                    <td><?= $row['harga_per_malam'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><a href="edit_kamar.php?id=<?= $row['id'] ?>" class="action-button">Edit </a> <a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)" class="action-button"> Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
    <center><a href="../index.php" class="write-mahasiswa-button">Kembali</a></center>
</body>

</html>