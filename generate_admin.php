<?php
// File: generate_users.php
// Jalankan sekali saja via browser atau CLI untuk membuat user dengan password yang benar

include('config/database.php');

$users = [
    [
        'name' => 'Administrator',
        'email' => 'admin@buku.com',
        'password' => 'admin123',
        'role' => 'admin'
    ],
    [
        'name' => 'User Demo', 
        'email' => 'user@buku.com',
        'password' => 'user123',
        'role' => 'user'
    ]
];

foreach ($users as $user) {
    $hashed_password = password_hash($user['password'], PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    
    try {
        $stmt->execute([$user['name'], $user['email'], $hashed_password, $user['role']]);
        echo "User {$user['name']} berhasil dibuat dengan password: {$user['password']}<br>";
        echo "Hash: {$hashed_password}<br><br>";
    } catch (PDOException $e) {
        echo "Error creating {$user['name']}: " . $e->getMessage() . "<br>";
    }
}

echo "Selesai!";
?>