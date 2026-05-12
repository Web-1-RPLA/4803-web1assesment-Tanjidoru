<?php
require_once "../koneksi.php";

$sql = "SELECT t.nama, k.nomor_kamar, k.tipe_kamar, r.tanggal_checkin, r.tanggal_checkout FROM reservasi r INNER JOIN tamu t, kamar k";
// ON t.id=id.tamu, k.id=id_kamar";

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
                window.location.href = "hapus_reservasi.php?id=" + id;
            }
        }
    </script>
</head>

<body>
    <h1>Data Reservasi</h1>
    <center><a href="tambah_reservasi.php" class="write-mahasiswa-button">Tambah Reservasi Baru</a> </center>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Tipe</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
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
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nomor_kamar'] ?></td>
                    <td><?= $row['tipe_kamar'] ?></td>
                    <td><?= $row['tanggal_checkin'] ?></td>
                    <td><?= $row['tanggal_checkout'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><a href="edit_kamar.php?id=<?= $row['id'] ?>" class="action-button">Edit </a> <a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)" class="action-button"> Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
    </table>
    <center><a href="../index.php" class="write-mahasiswa-button">Kembali</a></center>
</body>

</html>