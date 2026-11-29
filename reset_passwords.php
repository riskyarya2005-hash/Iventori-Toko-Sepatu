<?php
//Dapat diakses oleh sistem.
//Reset password user.

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/model/User.php';

try {
    $conn = Database::getConnection();

    $users = [
        'owner1'  => 'owner123',
        'kasir1'  => 'kasir123',
        'gudang1' => 'gudang123'
    ];

    foreach ($users as $username => $plainPassword) {
        $hashed = password_hash($plainPassword, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password = :password WHERE username = :username");
        $stmt->execute([
            'password' => $hashed,
            'username' => $username
        ]);
        echo "Password untuk user '{$username}' berhasil diupdate ke '{$plainPassword}'.\n";
    }

    echo "Selesai!\n";
} catch (Exception $e) {
    echo "Gagal: " . $e->getMessage() . "\n";
}
