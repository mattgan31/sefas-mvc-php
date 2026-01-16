<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karyawan</title>
</head>

<body>
    <h1>List Karyawan</h1>
    <a href="?action=create">Tambah karyawan baru</a>
    <table>
        <thead>
            <th>Id</th>
            <th>Nama Karyawan</th>
            <th>Tanggal Lahir</th>
            <th>Jabatan</th>
            <th>Kota Asal</th>
            <th>Action</th>
        </thead>
        <tbody>
            <?php foreach ($karyawan as $k): ?>
                <tr>
                    <td><?= $k['id_karyawan'] ?></td>
                    <td><?= $k['nama_karyawan'] ?></td>
                    <td><?= $k['tanggal_lahir'] ?></td>
                    <td><?= $k['nama_jabatan'] ?></td>
                    <td><?= $k['nama_kota'] ?></td>
                    <td><a href="?action=edit&id=<?= $k['id_karyawan'] ?>">Edit</a> | <a href="?action=delete&id=<?= $k['id_karyawan'] ?>">Delete</a></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>
