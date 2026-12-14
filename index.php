<?php
session_start();

$papar = $_GET['papar'] ?? '';
$cookie_nama = $_COOKIE['nama'] ?? '';
$paparanData = [];
$dbError = '';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// SESSION
if ($papar === 'session' && isset($_SESSION['permohonan'])) {
    $paparanData[] = $_SESSION['permohonan'];
}

// COOKIES
elseif ($papar === 'cookies') {
    if (isset($_COOKIE['nama'])) {
        $paparanData[] = [
            'nama' => $_COOKIE['nama'],
            'no_matrik' => $_COOKIE['no_matrik'] ?? '',
            'email' => $_COOKIE['email'] ?? '',
            'no_telefon' => $_COOKIE['no_telefon'] ?? '',
            'tarikh_permohonan' => '-'
        ];
    }
}

// MYSQL
elseif ($papar === 'mysql') {
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->query("SELECT * FROM permohonan ORDER BY id DESC");
        $paparanData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $dbError = "Database error.";
    }
}

require 'borang.view.php';