<?php

$koneksi = mysqli_connect("localhost", "root", "", "zerowaste");

$query = mysqli_query($koneksi, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Users</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px 12px;
            text-align: center;
        }

        th {
            background: #386d2d;
            color: #fff;
        }
    </style>
</head>

<body>
    <h2 style="text-align:center;">Daftar Pengguna</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>No Telepon</th>
            <th>Alamat</th>
            <th>Username</th>
            <th>Password</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['nama_lengkap']; ?></td>
                <td><?= $row['jenis_kelamin']; ?></td>
                <td><?= $row['no_telepon']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['username']; ?></td>
                <td><?= $row['password']; ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $row['id']; ?>">Edit</a>
                    <a href="hapus_user.php?id=<?= $row['id']; ?>">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>