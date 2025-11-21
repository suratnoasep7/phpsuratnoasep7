<?php
$jml = $_GET['jml'] ?? 5; // default jika tidak ada parameter
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Tabel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .table-wrapper {
            max-width: 600px;
            margin: 40px auto;
        }

        table td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-light">

<div class="table-wrapper">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
            <h5 class="mb-0">Hasil Perhitungan</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tbody>
                    <?php
                    for ($a = $jml; $a > 0; $a--) {

                        // Hitung total baris
                        $total = 0;
                        for ($temp = $a; $temp > 0; $temp--) {
                            $total += $temp;
                        }
                        ?>

                        <!-- Row Total -->
                        <tr class="table-primary">
                            <td colspan="<?= $a ?>"><strong>Total: <?= $total ?></strong></td>
                        </tr>

                        <!-- Row Data -->
                        <tr>
                            <?php
                            for ($b = $a; $b > 0; $b--) {
                                echo "<td>$b</td>";
                            }
                            ?>
                        </tr>

                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
