<?php
require_once "koneksi.php";

$result   = mysqli_query($koneksi, "SELECT * FROM matakuliah ORDER BY semester, kode_mk");
$total    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(sks) AS total FROM matakuliah"));
$totalSks = $total['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #3a13eb; color: white; }
    </style>
</head>
<body>

    <h2>Data Mata Kuliah</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Jenis</th>
            <th>Dosen Pengampu</th>
        </tr>
        <?php $no = 1; foreach ($result as $row) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['kode_mk'] ?></td>
            <td><?= $row['nama_mk'] ?></td>
            <td><?= $row['sks'] ?></td>
            <td><?= $row['semester'] ?></td>
            <td><?= $row['jenis'] ?></td>
            <td><?= $row['dosen_pengampu'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <p><b>Total SKS: <?= $totalSks ?></b></p>

</body>
</html>