<?php 
require 'koneksi.php';

$id = $_GET['id'];
$query_select = "SELECT * FROM tamu WHERE id = $id";
$result_select = $koneksi->query($query_select);
$data = mysqli_fetch_assoc($result_select);

if (!$data) {
    header("Location: index.php");
    exit;
}
?>

<form method="POST" action="proses.php?id=<?= $id ?>">
    <div class="container">
        <h3 class="mt-3">Edit Buku Tamu</h3>
        <input type="hidden" name="id" value="<?= $data['id']; ?>">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" id="nama" value="<?= ($data['nama']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= ($data['email']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Komentar</label>
            <textarea class="form-control" id="komentar" name="komentar"><?= ($data['komentar']); ?></textarea>
            <td>&nbsp;</td>
        </div>
        
        <button type="submit" class="btn btn-success" value="update" name="update">Ubah Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </div>
</form>