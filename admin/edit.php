<?php

require_once "../config/database.php";


$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

/*
|--------------------------------------------------------------------------
| UPDATE DATA
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $mata_kuliah = $_POST['mata_kuliah'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $ruangan = $_POST['ruangan'];
    $dosen = $_POST['dosen'];

    $query = "UPDATE jadwal SET
        mata_kuliah = '$mata_kuliah',
        hari = '$hari',
        jam_mulai = '$jam_mulai',
        jam_selesai = '$jam_selesai',
        ruangan = '$ruangan',
        dosen = '$dosen'
        WHERE id = $id
    ";

    if (mysqli_query($koneksi, $query)) {

        header("Location: ../index.php?pesan=update");
        exit;

    } else {

        $error = "Gagal update: " . mysqli_error($koneksi);
    }
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA LAMA
|--------------------------------------------------------------------------
*/
$query = "SELECT * FROM jadwal WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$jadwal = mysqli_fetch_assoc($result);

if (!$jadwal) {
    die("Data tidak ditemukan!");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<nav>
    <a href="../index.php">Website</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="tambah.php">Tambah Jadwal</a>
</nav>

<main>

    <h1>Edit Jadwal Kuliah</h1>

    <?php if (isset($error)) : ?>
        <div style="background:#ef4444;color:white;padding:12px;border-radius:8px;margin-bottom:15px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Mata Kuliah</label>
        <input type="text" name="mata_kuliah"
               value="<?php echo $jadwal['mata_kuliah']; ?>"
               required>

        <label>Hari</label>
        <select name="hari" required>
            <option <?php if($jadwal['hari']=="Senin") echo "selected"; ?>>Senin</option>
            <option <?php if($jadwal['hari']=="Selasa") echo "selected"; ?>>Selasa</option>
            <option <?php if($jadwal['hari']=="Rabu") echo "selected"; ?>>Rabu</option>
            <option <?php if($jadwal['hari']=="Kamis") echo "selected"; ?>>Kamis</option>
            <option <?php if($jadwal['hari']=="Jumat") echo "selected"; ?>>Jumat</option>
        </select>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai"
               value="<?php echo $jadwal['jam_mulai']; ?>"
               required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai"
               value="<?php echo $jadwal['jam_selesai']; ?>"
               required>

        <label>Ruangan</label>
        <input type="text" name="ruangan"
               value="<?php echo $jadwal['ruangan']; ?>"
               required>

        <label>Dosen</label>
        <input type="text" name="dosen"
               value="<?php echo $jadwal['dosen']; ?>"
               required>

        <button type="submit">Update Jadwal</button>

    </form>


</main>

</body>
</html>