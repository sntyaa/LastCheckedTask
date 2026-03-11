<?php
include "../config/koneksi.php";

$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$_GET[nis]'");
$s = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4 class="mb-0">✏️ Edit Data Siswa</h4>
        </div>

        <div class="card-body">

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" 
                           class="form-control"
                           value="<?= $s['nis']; ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" 
                           class="form-control"
                           value="<?= $s['nama']; ?>"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" required><?= $s['alamat']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" 
                           name="no_telp"
                           class="form-control"
                           value="<?= $s['no_telp']; ?>"
                           required>
                </div>

                <button type="submit" name="update" class="btn btn-warning">
                    Update
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

<?php
if (isset($_POST['update'])) {

    mysqli_query($koneksi, "UPDATE siswa SET
        alamat='$_POST[alamat]',
        no_telp='$_POST[no_telp]'
        WHERE nis='$_GET[nis]'
    ");

    echo "<script>
            alert('Data berhasil diupdate');
            window.location='index.php';
          </script>";
}
?>

</body>
</html>