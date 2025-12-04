<?php
require 'koneksi.php';

//create
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $query = "INSERT INTO tamu (nama, email, komentar)
              VALUES ('$nama', '$email', '$komentar')";

    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php?=success");
        exit;
    } else {
        header("Location: create.php?=error");
        exit;
    }
}

//edit
if (isset($_POST['update'])) {
    // ID diambil dari input hidden di form edit.php
    $id = $_POST['id']; 
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $query_update = "UPDATE tamu SET nama='$nama', email='$email', komentar='$komentar' WHERE id=$id";
    $sql = $koneksi->query($query_update);

    if ($sql) {
        header("Location: index.php?=success");
        exit;
    } else {
        header("Location: edit.php?=error");
        exit;
    }
}

//delete
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM tamu WHERE id = $id";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php?=success");
        exit();
    } else {
        header("Location: index.php?=error"); 
        exit();
    }
}

header("Location: index.php");
exit;
?>