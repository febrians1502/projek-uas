<?php

require_once '../config/database.php';

if (!isset($_GET['id'])) {

    die("ID tidak ditemukan");
}

$id = intval($_GET['id']);

$query = "DELETE FROM jadwal WHERE id = $id";

if (mysqli_query($koneksi, $query)) {

    header("Location: ../index.php?pesan=hapus");
    exit;

} else {

    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>