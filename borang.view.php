<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <!-- TAJUK DAN BUTTON -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <h2>Borang Permohonan</h2>

            <div class="btn-group">
                <a href="?papar=session" class="btn btn-primary">Session</a>
                <a href="?papar=cookies" class="btn btn-success">Cookies</a>
                <a href="?papar=mysql" class="btn btn-dark">MySQL</a>
            </div>

        </div>

        <hr>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($dbError) ?>
            </div>
        <?php endif; ?>

        <!-- PAPARAN DATA ATAU BORANG -->
        <?php if ($papar !== ''): ?>

            <h4 class="mb-3">
                Data <?= htmlspecialchars(ucfirst($papar)) ?>
            </h4>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>No Matrik</th>
                            <th>Email</th>
                            <th>No Telefon</th>
                            <th>Tarikh Permohonan</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($paparanData)): ?>

                        <?php foreach ($paparanData as $row): ?>

                            <tr>
                                <td><?= htmlspecialchars((string)($row['id'] ?? '-')) ?></td>

                                <td><?= htmlspecialchars($row['nama'] ?? $row['Nama'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['no_matrik'] ?? $row['No Matrik'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['email'] ?? $row['Email'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['no_telefon'] ?? $row['No Telefon'] ?? '-') ?></td>

                                <td><?= htmlspecialchars($row['tarikh_permohonan'] ?? '-') ?></td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Tiada data dijumpai.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <!-- BORANG PERMOHONAN -->

            <form action="proses.php" method="POST" novalidate>

                <?php
                $valNama = $old['nama'] ?? $cookie_nama;
                $valMatrik = $old['no_matrik'] ?? '';
                $valEmail = $old['email'] ?? '';
                $valTelefon = $old['no_telefon'] ?? '';
                ?>

                <div class="mb-3">
                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="nama"
                        class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($valNama) ?>">
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback d-block">
                            <?= htmlspecialchars($errors['nama']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Matrik <span class="text-danger">*</span></label>
                    <input type="text" name="no_matrik"
                        class="form-control <?= isset($errors['no_matrik']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($valMatrik) ?>">
                    <?php if (isset($errors['no_matrik'])): ?>
                        <div class="invalid-feedback d-block">
                            <?= htmlspecialchars($errors['no_matrik']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($valEmail) ?>">
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback d-block">
                            <?= htmlspecialchars($errors['email']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No Telefon <span class="text-danger">*</span></label>
                    <input type="text" name="no_telefon"
                        class="form-control <?= isset($errors['no_telefon']) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($valTelefon) ?>">
                    <?php if (isset($errors['no_telefon'])): ?>
                        <div class="invalid-feedback d-block">
                            <?= htmlspecialchars($errors['no_telefon']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Hantar Permohonan
                </button>

            </form>

        <?php endif; ?>

        <hr>

        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            Kembali ke Borang
        </a>

    </div>

</div>

</body>
</html>