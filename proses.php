<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_telefon = trim($_POST['no_telefon'] ?? '');

    if ($nama === '' || $no_matrik === '' || $email === '' || $no_telefon === '') {
        die("Sila lengkapkan semua maklumat.");
    }

    // SESSION
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'no_matrik' => $no_matrik,
        'email' => $email,
        'no_telefon' => $no_telefon
    ];

    // COOKIES (5 minit = 300 saat)
    $masaCookie = time() + 300;
    setcookie('nama', $nama, $masaCookie, '/');
    setcookie('no_matrik', $no_matrik, $masaCookie, '/');
    setcookie('email', $email, $masaCookie, '/');
    setcookie('no_telefon', $no_telefon, $masaCookie, '/');

    // MYSQL (sentiasa INSERT rekod baharu)
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $sql = "INSERT INTO permohonan
            (nama, no_matrik, email, no_telefon, tarikh_permohonan)
            VALUES (?, ?, ?, ?, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nama,
            $no_matrik,
            $email,
            $no_telefon
        ]);

        header("Location: index.php?papar=session");
        exit;
    } catch (PDOException $e) {
        die("Ralat database: " . htmlspecialchars($e->getMessage()));
    }
}