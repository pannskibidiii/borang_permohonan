
<?php

session_start();

// Sambungan database
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

if (!$conn) {
    die("Sambungan database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");


// Papar data Session, Cookies atau MySQL
if (isset($_POST['papar'])) {

    $pilihan = $_POST['papar'];

    $fields = [
        'nama',
        'nombor_matriks',
        'email',
        'makmal',
        'kelas',
        'tempoh'
    ];

    $data = [];

    if ($pilihan == 'session') {

        foreach ($fields as $field) {
            $data[$field] = $_SESSION[$field] ?? '';
        }

        $_SESSION['message'] = "Data berjaya dipaparkan daripada Session.";

    } elseif ($pilihan == 'cookies') {

        foreach ($fields as $field) {
            $data[$field] = $_COOKIE[$field] ?? '';
        }

        $_SESSION['message'] = "Data berjaya dipaparkan daripada Cookies.";

    } elseif ($pilihan == 'mysql') {

        $result = mysqli_query(
            $conn,
            "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
        );

        if ($row = mysqli_fetch_assoc($result)) {

            foreach ($fields as $field) {
                $data[$field] = $row[$field];
            }

            $_SESSION['message'] = "Data berjaya dipaparkan daripada MySQL.";

        } else {

            $_SESSION['message'] = "Tiada rekod dijumpai dalam MySQL.";
        }

    } else {

        $_SESSION['message'] = "Pilihan tidak sah.";
    }

    foreach ($fields as $field) {
        $_SESSION['paparan_' . $field] = $data[$field] ?? '';
    }

    mysqli_close($conn);

    header("Location: index.php");
    exit();
}


// Proses Submit
if (isset($_POST['submit'])) {

    $nama = trim($_POST['nama'] ?? '');
    $nombor_matriks = trim($_POST['nombor_matriks'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $makmal = trim($_POST['makmal'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $tempoh = trim($_POST['tempoh'] ?? '');

    $errors = [];

    // Validasi nama
    if ($nama == '') {
        $errors['nama'] = "Nama pelajar wajib diisi.";
    }

    // Validasi nombor matriks
    if ($nombor_matriks == '') {
        $errors['nombor_matriks'] = "Nombor matriks wajib diisi.";
    }

    // Validasi email
    if ($email == '') {
        $errors['email'] = "Email pelajar wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak sah.";
    }

    // Validasi makmal
    if (!in_array($makmal, ['Makmal Komputer 1', 'Makmal Komputer 2'])) {
        $errors['makmal'] = "Sila pilih nama makmal.";
    }

    // Validasi kelas
    if ($kelas == '') {
        $errors['kelas'] = "Kelas wajib diisi.";
    }

    // Validasi tempoh
    if (!in_array($tempoh, ['1 Jam', '2 Jam', '3 Jam', '4 Jam'])) {
        $errors['tempoh'] = "Sila pilih tempoh penggunaan makmal.";
    }


    // Jika terdapat kesalahan
    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;
        $_SESSION['message'] = "Sila lengkapkan semua maklumat.";

        $_SESSION['paparan_nama'] = $nama;
        $_SESSION['paparan_nombor_matriks'] = $nombor_matriks;
        $_SESSION['paparan_email'] = $email;
        $_SESSION['paparan_makmal'] = $makmal;
        $_SESSION['paparan_kelas'] = $kelas;
        $_SESSION['paparan_tempoh'] = $tempoh;

        mysqli_close($conn);

        header("Location: index.php");
        exit();
    }


    // Semak rekod sedia ada
    $check = mysqli_query(
        $conn,
        "SELECT id FROM permohonan ORDER BY id DESC LIMIT 1"
    );

    $row = mysqli_fetch_assoc($check);

    if ($row) {

        // Update rekod sedia ada
        $id = $row['id'];

        $sql = "UPDATE permohonan SET
                nama=?,
                nombor_matriks=?,
                email=?,
                makmal=?,
                kelas=?,
                tempoh=?
                WHERE id=?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $nama,
            $nombor_matriks,
            $email,
            $makmal,
            $kelas,
            $tempoh,
            $id
        );

    } else {

        // Insert rekod pertama
        $sql = "INSERT INTO permohonan
                (nama, nombor_matriks, email, makmal, kelas, tempoh)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $nama,
            $nombor_matriks,
            $email,
            $makmal,
            $kelas,
            $tempoh
        );
    }


    // Simpan data
    if (mysqli_stmt_execute($stmt)) {

        // Simpan dalam Session
        $_SESSION['nama'] = $nama;
        $_SESSION['nombor_matriks'] = $nombor_matriks;
        $_SESSION['email'] = $email;
        $_SESSION['makmal'] = $makmal;
        $_SESSION['kelas'] = $kelas;
        $_SESSION['tempoh'] = $tempoh;

        // Simpan dalam Cookies selama 5 minit
        setcookie("nama", $nama, time() + 300, "/");
        setcookie("nombor_matriks", $nombor_matriks, time() + 300, "/");
        setcookie("email", $email, time() + 300, "/");
        setcookie("makmal", $makmal, time() + 300, "/");
        setcookie("kelas", $kelas, time() + 300, "/");
        setcookie("tempoh", $tempoh, time() + 300, "/");

        // Paparkan semula maklumat
        $_SESSION['paparan_nama'] = $nama;
        $_SESSION['paparan_nombor_matriks'] = $nombor_matriks;
        $_SESSION['paparan_email'] = $email;
        $_SESSION['paparan_makmal'] = $makmal;
        $_SESSION['paparan_kelas'] = $kelas;
        $_SESSION['paparan_tempoh'] = $tempoh;

        $_SESSION['message'] = "Permohonan akses makmal berjaya disimpan!";

    } else {

        $_SESSION['message'] = "Ralat: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: index.php");
    exit();
}

mysqli_close($conn);

?>