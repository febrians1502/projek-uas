<?php

require_once "../config/database.php";



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $mata_kuliah = $_POST['mata_kuliah'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruangan = $_POST['ruangan'];
    $dosen = $_POST['dosen'];

    $query = "INSERT INTO jadwal
    (
        mata_kuliah,
        hari,
        jam_mulai,
        jam_selesai,
        ruangan,
        dosen
    )

    VALUES

    (
        '$mata_kuliah',
        '$hari',
        '$jam_mulai',
        '$jam_selesai',
        '$ruangan',
        '$dosen'
    )";

    if (mysqli_query($koneksi, $query)) {

        header("Location: ../index.php?pesan=sukses");
        exit;

    } else {

        $error = "Gagal menyimpan data!";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Jadwal Kuliah</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<nav>

    <a href="../index.php">
        LIHAT WEBSITE
    </a>

    <a href="tambah.php">
        TAMBAH JADWAL
    </a>

</nav>

<main>

    <h1>Tambah Jadwal Kuliah</h1>

    <?php if (isset($error)) : ?>

        <div style="
            background:#ef4444;
            color:white;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
        ">

            <?php echo $error; ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <label>Mata Kuliah:</label>

        <input
            type="text"
            name="mata_kuliah"
            placeholder="Contoh: Basis Data"
            required
        >

        <label>Hari:</label>

        <select name="hari" required>

            <option value="">
                -- Pilih Hari --
            </option>

            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>

        </select>

        <label>Jam Mulai:</label>

        <input
            type="time"
            name="jam_mulai"
            required
        >

        <label>Jam Selesai:</label>

        <input
            type="time"
            name="jam_selesai"
            required
        >

        <label>Ruangan:</label>

        <input
            type="text"
            name="ruangan"
            placeholder="Contoh: Lab Komputer 1"
            required
        >

        <label>Dosen:</label>

        <input
            type="text"
            name="dosen"
            placeholder="Nama Dosen"
            required
        >

        <button type="submit">
            Simpan Jadwal
        </button>

    </form>
    
</main>

</body>
</html>