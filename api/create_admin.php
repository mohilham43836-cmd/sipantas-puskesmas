<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {
    http_response_code(500);
    exit('Koneksi database ($pdo) tidak tersedia.');
}

$nama     = 'Administrator';
$username = 'admin';
$email    = 'admin@sipantas.local';
$role     = 'admin';

// Ambil password dari environment variable jika tersedia, atau gunakan nilai khusus saat seeding lokal
$plainPassword = getenv('SIPANTAS_ADMIN_PASS') ?: 'AdminSipantas#2026!';

try {
    // Periksa apakah akun admin sudah terdaftar
    $check = $pdo->prepare(
        'SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1'
    );
    $check->execute([
        ':username' => $username,
        ':email'    => $email,
    ]);

    $existingUser = $check->fetch(PDO::FETCH_ASSOC);
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    if ($existingUser) {
        // Jika akun sudah ada, perbarui password ke hash yang aman
        $update = $pdo->prepare(
            'UPDATE users SET nama = :nama, password = :password, role = :role WHERE id = :id'
        );
        $update->execute([
            ':nama'     => $nama,
            ':password' => $hashedPassword,
            ':role'     => $role,
            ':id'       => $existingUser['id'],
        ]);

        echo "Akun admin sudah ada; password berhasil diperbarui menjadi hash aman.\n";
    } else {
        // Buat akun admin baru
        $insert = $pdo->prepare(
            'INSERT INTO users (nama, username, email, password, role)
             VALUES (:nama, :username, :email, :password, :role)'
        );
        $insert->execute([
            ':nama'     => $nama,
            ':username' => $username,
            ':email'    => $email,
            ':password' => $hashedPassword,
            ':role'     => $role,
        ]);

        echo "Akun admin berhasil dibuat.\n";
    }
} catch (Throwable $e) {
    http_response_code(500);
    error_log('create_admin error: ' . $e->getMessage());
    exit('Terjadi kesalahan saat memproses akun admin.');
}