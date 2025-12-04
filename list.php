<h1 class="mt-3">List Buku Tamu</h1>
<a href="index.php?page=create" class="btn btn-primary mb-3" role="button">Isi Data</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Komentar</th>
            <th>Waktu</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
            require 'koneksi.php';
            $tampil = $koneksi->query("SELECT * FROM tamu");
            $no = 1;
            while($data = mysqli_fetch_assoc($tampil)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['nama']; ?></td>
            <td><?= $data['email']; ?></td>
            <td><?= $data['komentar']; ?></td>
            <td><?= $data['date_created']; ?></td>
            <td class="text-center">
                <a class="btn btn-warning btn-sm" href="index.php?id=<?= $data['id']; ?> &page=edit">Edit</a>
                <a class="btn btn-danger btn-sm" href="proses.php?id=<?= $data['id']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>