<?php
require_once __DIR__ . '/../model/User.php';
 
if (!empty($_SESSION['id_user'])) {
    header('Location: index.php?page=dashboard');
    exit;
}
 
$errorMessage = null;
 
// ==== Proses submit form login ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
 
    if ($username === '' || $password === '') {
        $errorMessage = 'Username dan password wajib diisi.';
    } else {
        $userModel = new User();
        $user = $userModel->getByUsername($username);
 
        if ($user && $userModel->verifyPassword($password, $user['password'])) {

            if (strpos($user['password'], 'examplehash') !== false) {
                $userModel->updatePassword((int)$user['id_user'], $password);
            }

            // Login berhasil -> simpan data penting ke session
            $_SESSION['id_user']      = $user['id_user'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role']         = $user['role'];
 
            header('Location: index.php?page=dashboard');
            exit;
        } else {
            $errorMessage = 'Username atau password salah.';
        }
    }
}
 
// ==== Tampilkan form login ====
require __DIR__ . '/../views/auth/login.php';
 