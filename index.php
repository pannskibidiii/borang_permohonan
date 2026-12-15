
<?php

session_start();

$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['message'], $_SESSION['errors']);

$nama = $_SESSION['paparan_nama'] ?? '';
$nombor_matriks = $_SESSION['paparan_nombor_matriks'] ?? '';
$email = $_SESSION['paparan_email'] ?? '';
$makmal = $_SESSION['paparan_makmal'] ?? '';
$kelas = $_SESSION['paparan_kelas'] ?? '';
$tempoh = $_SESSION['paparan_tempoh'] ?? '';

unset(
    $_SESSION['paparan_nama'],
    $_SESSION['paparan_nombor_matriks'],
    $_SESSION['paparan_email'],
    $_SESSION['paparan_makmal'],
    $_SESSION['paparan_kelas'],
    $_SESSION['paparan_tempoh']
);

require 'borang.view.php';

?>