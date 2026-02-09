<?php
// panggil controller
include_once '../../controllers/c_users.php';

// hasil data dari controller
$dataUser = $user ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Users</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        th {
            background: #f2f2f2;
        }
        a {
            text-decoration: none;
            color: blue;
        }
        button {
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Data User</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($dataUser)) : ?>
            <?php $no = 1; foreach ($dataUser as $row) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->nama_lengkap ?></td>
                    <td><?= $row->username ?></td>
                    <td><?= $row->role ?></td>
                    <td><?= $row->status_aktif ?></td>
                    <td>
                        <a href="form-edit-user.php?id=<?= $row->id_user ?>">Edit</a> |

                        <form action="../../controllers/c_users.php?aksi=hapus"
                              method="post"
                              style="display:inline;"
                              onsubmit="return confirm('Yakin ingin hapus?')">
                            <input type="hidden" name="id_user" value="<?= $row->id_user ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="6" align="center">Data user tidak ditemukan</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
