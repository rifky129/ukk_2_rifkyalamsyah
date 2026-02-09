<?php
include_once __DIR__ . '/m_koneksi.php';

class user
{
    // TAMPIL DATA
    function tampil_data()
    {
        $conn = new koneksi();
        $sql = "SELECT * FROM tb_user";
        $query = mysqli_query($conn->koneksi, $sql);

        if ($query && $query->num_rows > 0) {
            while ($data = mysqli_fetch_object($query)) {
                $hasil[] = $data;
            }
            return $hasil;
        }

        return [];
    }

    // UPDATE USER
    function ubah_user($id, $nama_lengkap, $username, $password, $role, $status_aktif)
    {
        $conn = new koneksi();
        $sql = "UPDATE tb_user SET
                    nama_lengkap = '$nama_lengkap',
                    username = '$username',
                    password = '$password',
                    role = '$role',
                    status_aktif = '$status_aktif'
                WHERE id_user = '$id'";

        $query = mysqli_query($conn->koneksi, $sql);

        if ($query) {
            echo "<script>
                    alert('Data berhasil diubah');
                    window.location='../views/admin/users.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Data gagal diubah');
                    history.back();
                  </script>";
        }
    }

    // HAPUS USER
    function hapus_user($id)
    {
        $conn = new koneksi();
        $sql = "DELETE FROM tb_user WHERE id_user = '$id'";
        mysqli_query($conn->koneksi, $sql);

        header("Location: ../views/admin/users.php");
    }
}
