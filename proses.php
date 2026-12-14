<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_telefon = trim($_POST['no_telefon'] ?? '');

    $errors = [];

    if ($nama === '') {
        $errors['nama'] = "Nama wajib diisi.";
    }

    if ($no_matrik === '') {
        $errors['no_matrik'] = "No matrik wajib diisi.";
    }

    if ($email === '') {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak sah.";
    }

    if ($no_telefon === '') {
        $errors['no_telefon'] = "No telefon wajib diisi.";
    } elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $no_telefon)) {
        $errors['no_telefon'] = "Format no telefon tidak sah.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = [
            'nama' => $nama,
            'no_matrik' => $no_matrik,
            'email' => $email,
            'no_telefon' => $no_telefon
        ];
        header("Location: index.php");
        exit;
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

    // MYSQL (UPDATE jika no_matrik sudah wujud, jika belum baru INSERT)
    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $checkStmt = $pdo->prepare("SELECT id FROM permohonan WHERE no_matrik = ? LIMIT 1");
        $checkStmt->execute([$no_matrik]);
        $existingId = $checkStmt->fetchColumn();

        if ($existingId !== false) {
            $updateSql = "UPDATE permohonan
                SET nama = ?, email = ?, no_telefon = ?, tarikh_permohonan = NOW()
                WHERE id = ?";
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([
                $nama,
                $email,
                $no_telefon,
                $existingId
            ]);
        } else {
            $insertSql = "INSERT INTO permohonan
                (nama, no_matrik, email, no_telefon, tarikh_permohonan)
                VALUES (?, ?, ?, ?, NOW())";
            $insertStmt = $pdo->prepare($insertSql);
            $insertStmt->execute([
                $nama,
                $no_matrik,
                $email,
                $no_telefon
            ]);
        }

        header("Location: index.php?papar=session");
        exit;
    } catch (PDOException $e) {
        die("Ralat database: " . htmlspecialchars($e->getMessage()));
    }
}