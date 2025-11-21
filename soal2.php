<?php
session_start();

// Inisialisasi step
if (!isset($_SESSION['step'])) {
    $_SESSION['step'] = 1;
}

// Proses submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Step 1
    if (isset($_POST['nama']) && $_SESSION['step'] == 1) {
        $_SESSION['nama'] = htmlspecialchars(trim($_POST['nama']));
        $_SESSION['step'] = 2;
    }

    // Step 2
    elseif (isset($_POST['umur']) && $_SESSION['step'] == 2) {
        if (is_numeric($_POST['umur'])) {
            $_SESSION['umur'] = htmlspecialchars(trim($_POST['umur']));
            $_SESSION['step'] = 3;
        } else {
            $error = "Umur harus berupa angka!";
        }
    }

    // Step 3
    elseif (isset($_POST['hobi']) && $_SESSION['step'] == 3) {
        $_SESSION['hobi'] = htmlspecialchars(trim($_POST['hobi']));
        $_SESSION['step'] = 4;
    }
}

// Reset
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$step = $_SESSION['step'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Multi-Step Bootstrap</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .step-indicator .step {
            width: 25%;
            text-align: center;
            font-weight: bold;
            padding: 10px 0;
            border-bottom: 3px solid #dee2e6;
            color: #6c757d;
        }
        .step-indicator .active {
            border-bottom: 3px solid #0d6efd;
            color: #0d6efd;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-header text-center bg-primary text-white">
            <h4 class="mb-0">Form Multi Step</h4>
        </div>

        <!-- Step Indicator -->
        <div class="step-indicator d-flex">
            <div class="step <?= $step == 1 ? 'active' : '' ?>">Nama</div>
            <div class="step <?= $step == 2 ? 'active' : '' ?>">Umur</div>
            <div class="step <?= $step == 3 ? 'active' : '' ?>">Hobi</div>
            <div class="step <?= $step == 4 ? 'active' : '' ?>">Hasil</div>
        </div>

        <div class="card-body">

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($step == 1): ?>
                <!-- STEP 1: NAMA -->
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Anda</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Lanjut</button>
                </form>

            <?php elseif ($step == 2): ?>
                <!-- STEP 2: UMUR -->
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Umur Anda</label>
                        <input type="text" name="umur" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Lanjut</button>
                </form>

            <?php elseif ($step == 3): ?>
                <!-- STEP 3: HOBI -->
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Hobi Anda</label>
                        <input type="text" name="hobi" class="form-control" required>
                    </div>
                    <button class="btn btn-success w-100">Selesai</button>
                </form>

            <?php elseif ($step == 4): ?>
                <!-- STEP 4: HASIL -->
                <div class="alert alert-success text-center">
                    <h5 class="mb-3">Data Anda</h5>

                    <p><strong>Nama:</strong> <?= $_SESSION['nama'] ?></p>
                    <p><strong>Umur:</strong> <?= $_SESSION['umur'] ?></p>
                    <p><strong>Hobi:</strong> <?= $_SESSION['hobi'] ?></p>
                </div>

                <a href="?reset=1" class="btn btn-danger w-100">Mulai Lagi</a>
            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
