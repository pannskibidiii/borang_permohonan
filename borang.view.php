
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Akses Makmal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow p-4">

                <div class="d-flex justify-content-end gap-2 mb-3">

                    <button type="submit" form="borang" name="papar"
                        value="session" formnovalidate class="btn btn-primary">
                        Session
                    </button>

                    <button type="submit" form="borang" name="papar"
                        value="cookies" formnovalidate class="btn btn-primary">
                        Cookies
                    </button>

                    <button type="submit" form="borang" name="papar"
                        value="mysql" formnovalidate class="btn btn-primary">
                        MySQL
                    </button>

                </div>

                <h2 class="text-center mb-4">
                    Borang Permohonan Akses Makmal
                </h2>

                <?php if ($message != "") { ?>

                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>

                <?php } ?>

                <form id="borang" action="proses.php" method="POST">

                    <!-- Nama -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Pelajar <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="nama" class="form-control"
                            placeholder="Masukkan nama pelajar"
                            value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>">

                        <?php if (isset($errors['nama'])) { ?>
                            <div class="text-danger small">
                                <?php echo $errors['nama']; ?>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Nombor Matriks -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nombor Matriks <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="nombor_matriks" class="form-control"
                            placeholder="Contoh: 18DDT23F1001"
                            value="<?php echo htmlspecialchars($nombor_matriks, ENT_QUOTES, 'UTF-8'); ?>">

                        <?php if (isset($errors['nombor_matriks'])) { ?>
                            <div class="text-danger small">
                                <?php echo $errors['nombor_matriks']; ?>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Email -->
                    <div class="mb-3">

                        <label class="form-label">
                            Email Pelajar <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="email" class="form-control"
                            placeholder="Masukkan email pelajar"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

                        <?php if (isset($errors['email'])) { ?>
                            <div class="text-danger small">
                                <?php echo $errors['email']; ?>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Pilihan Makmal -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nama Makmal <span class="text-danger">*</span>
                        </label>

                        <select name="makmal" class="form-select">

                            <option value="">-- Pilih Makmal --</option>

                            <option value="Makmal Komputer 1"
                                <?php if ($makmal == "Makmal Komputer 1") echo "selected"; ?>>
                                Makmal Komputer 1
                            </option>

                            <option value="Makmal Komputer 2"
                                <?php if ($makmal == "Makmal Komputer 2") echo "selected"; ?>>
                                Makmal Komputer 2
                            </option>

                        </select>

                        <?php if (isset($errors['makmal'])) { ?>
                            <div class="text-danger small">
                                <?php echo $errors['makmal']; ?>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Kelas -->
                    <div class="mb-3">

                        <label class="form-label">
                            Kelas <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="kelas" class="form-control"
                            placeholder="Contoh: DDT5A"
                            value="<?php echo htmlspecialchars($kelas, ENT_QUOTES, 'UTF-8'); ?>">

                        <?php if (isset($errors['kelas'])) { ?>
                            <div class="text-danger small">
                                <?php echo $errors['kelas']; ?>
                            </div>
                        <?php } ?>

                    </div>

                    <!-- Tempoh -->
                    <div class="mb-3">

                        <label class="form-label">
                            Tempoh Penggunaan Makmal <span class="text-danger">*</span>
                        </label>

                        <select name="tempoh" class="form-select">

                            <option value="">-- Pilih Tempoh --</option>

                            <?php
                            $pilihan_tempoh = ["1 Jam", "2 Jam", "3 Jam", "4 Jam"];

                            foreach ($pilihan_tempoh as $pilihan) {
                            ?>

                                <option value="<?php echo $pilihan; ?>"
                                    <?php if ($tempoh == $pilihan) echo "selected"; ?>>
                                    <?php echo $pilihan; ?>
                                </option>

                            <?php } ?>

                        </select>

                        <?php if (isset($errors['tempoh'])) { ?>
                            <div class="text-danger small">
                                <?php echo $errors['tempoh']; ?>
                            </div>
                        <?php } ?>

                    </div>

                    <button type="submit" name="submit" class="btn btn-primary w-100">
                        Hantar Permohonan
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>