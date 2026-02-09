<?php
// panggil model (pakai absolute path biar aman)
include_once __DIR__ . '/../models/m_users.php';

// buat objek user
$userModel = new user();

try {
    // jika ada aksi
    if (isset($_GET['aksi'])) {

        // HAPUS DATA
        if ($_GET['aksi'] == 'hapus') {
            $id = $_POST['id_user'];
            $userModel->hapus_user($id);
        }

        // UPDATE DATA
        if ($_GET['aksi'] == 'update') {
            $userModel->ubah_user(
                $_POST['id_user'],
                $_POST['nama_lengkap'],
                $_POST['username'],
                $_POST['password'],
                $_POST['role'],
                $_POST['status_aktif']
            );
        }

    } else {
        // tampilkan semua data
        $user = $userModel->tampil_data();
    }

} catch (Exception $e) {
    echo "Terjadi kesalahan: " . $e->getMessage();
}
