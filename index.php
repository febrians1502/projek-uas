<?php

require_once 'config/database.php';

$keyword = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($keyword) {

    $query = "SELECT * FROM jadwal
              WHERE mata_kuliah LIKE '%$keyword%'
              OR hari LIKE '%$keyword%'
              OR ruangan LIKE '%$keyword%'
              OR dosen LIKE '%$keyword%'
              ORDER BY tanggal DESC";

} else {

    $query = "SELECT * FROM jadwal
              ORDER BY tanggal DESC";
}

$result = mysqli_query($koneksi, $query);

$total = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Jadwal Kuliah</title>
    
    <style>
     body{
            font-family: Arial;
            background: #0f172a;
            color: white;
            margin: 0;
            padding: 20px;
        }

        .container{
            max-width: 1000px;
            margin: auto;
        }

        h1{
            text-align: center;
            margin-bottom: 20px;
        }

        form{
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input{
            padding: 10px;
            border-radius: 8px;
            border: none;
            flex: 1;
        }

        button{
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background: #22c55e;
            color: white;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: #1e293b;
        }

        table th,
        table td{
            border: 1px solid #334155;
            padding: 12px;
            text-align: center;
        }

        table th{
            background: #334155;
        }

        .edit{
            background: orange;
            padding: 6px 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .hapus{
            background: red;
            padding: 6px 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

</style>
</head>

<body>

<div class="container">

    <h1>Jadwal Kuliah</h1>

    <form method="GET">

        <input 
            type="text"
            name="cari"
            placeholder="Cari jadwal..."
            value="<?php echo $keyword; ?>"
        >

        <button type="submit">
            Cari
        </button>

    </form>

    <?php if($keyword) : ?>

        <p>
            Hasil pencarian:
            <strong><?php echo $total; ?></strong>
            data ditemukan
        </p>

    <?php endif; ?>

    <a href="admin/tambah.php">
        <button>
            Tambah Jadwal
        </button>
    </a>

    <br><br>

    <table>

        <thead>

        <tr>
            <th>No</th>
            <th>Mata Kuliah</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Ruangan</th>
            <th>Dosen</th>
            <th>Aksi</th>
        </tr>

        </thead>

        <tbody>

        <?php $no = 1; ?>

        <?php while($jadwal = mysqli_fetch_assoc($result)) : ?>

        <tr>

            <td><?php echo $no++; ?></td>

            <td>
                <?php echo $jadwal['mata_kuliah']; ?>
            </td>

            <td>
                <?php echo $jadwal['hari']; ?>
            </td>

            <td>
                <?php echo $jadwal['jam_mulai']; ?>
                -
                <?php echo $jadwal['jam_selesai']; ?>
            </td>

            <td>
                <?php echo $jadwal['ruangan']; ?>
            </td>

            <td>
                <?php echo $jadwal['dosen']; ?>
            </td>

            <td>

                <a
                    class="edit"
                    href="admin/edit.php?id=<?php echo $jadwal['id']; ?>">
                    Edit
                </a>

                <a
                    class="hapus"
                    href="admin/hapus.php?id=<?php echo $jadwal['id']; ?>"
                    onclick="return confirm('Yakin hapus data?')">
                    Hapus
                </a>

            </td>

        </tr>
        <?php endwhile; ?>

        </tbody>

    </table>

</div>

</body>
</html>