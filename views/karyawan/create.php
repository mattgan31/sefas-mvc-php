<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Karyawan</title>
</head>

<body>
    <h1>List Karyawan</h1>
    <form action="?action=store" method="POST">
        <input type="text" name="nama_karyawan" placeholder="Masukkan nama karyawan" required /> <br />
        <input type="date" name="tanggal_lahir" placeholder="Masukkan tanggal lahir" required /> <br />
        <select name="id_jabatan" required>
            <option value="">
                -- Pilih Jabatan --
            </option>
            <?php foreach ($jabatan as $j): ?>
                <option value="<?= $j['id_jabatan'] ?>">
                    <?= $j['nama_jabatan'] ?>
                </option>
            <?php endforeach ?>
        </select><br />
        <select name="id_kota" required>
            <option value="">
                -- Pilih Kota --
            </option>
            <?php foreach ($kota as $k): ?>
                <option value="<?= $k['id_kota'] ?>">
                    <?= $k['nama_kota'] ?>
                </option>
            <?php endforeach ?>
        </select><br />
        <button type="submit">Submit</button>
    </form>
</body>

</html>
