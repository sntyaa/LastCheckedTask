<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card shadow">

<div class="card-header bg-primary text-white">
    <h4 class="mb-0">📚 Data Siswa</h4>
</div>

<div class="card-body">

<a href="tambah.php" class="btn btn-success mb-3">+ Tambah Siswa</a>

<table class="table table-bordered table-striped">

<tr class="table-dark text-center">
    <th width="50">No</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Alamat</th>
    <th>No Telp</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1; // counter mulai dari 1
$data = mysqli_query($koneksi, "SELECT * FROM siswa");

while ($s = mysqli_fetch_array($data)) {
?>

<tr>
    <td class="text-center"><?= $no++; ?></td>

    <td><?= $s['nis']; ?></td>
    <td><?= $s['nama']; ?></td>
    <td><?= $s['kelas']; ?></td>
    <td><?= $s['alamat']; ?></td>
    <td><?= $s['no_telp']; ?></td>

    <td class="text-center">
        <a href="edit.php?nis=<?= $s['nis']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?nis=<?= $s['nis']; ?>" class="btn btn-danger btn-sm">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

</div>
</div>
</div>

</body>
</html>