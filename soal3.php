<?php
$conn = new mysqli("localhost", "root", "", "testdb");

// Default
$keyword = "";

// Jika tombol SEARCH ditekan
if (isset($_GET['search']) && !empty($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    // Query dengan prepared statement
    $sql = "
        SELECT p.id, p.nama, p.alamat, 
               GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobi
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id
        WHERE p.nama LIKE CONCAT('%', ?, '%') 
           OR p.alamat LIKE CONCAT('%', ?, '%')
           OR h.hobi LIKE CONCAT('%', ?, '%')
        GROUP BY p.id
        ORDER BY p.id ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();
    $data = $stmt->get_result();

} else {

    // Query tanpa filter
    $sql = "
        SELECT p.id, p.nama, p.alamat, 
               GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobi
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id
        GROUP BY p.id
        ORDER BY p.id ASC
    ";
    $data = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>List Person + Hobi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">List Person + Hobi</h4>
        </div>

        <div class="card-body">

            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-10">
                    <input 
                        type="text" 
                        name="keyword" 
                        class="form-control" 
                        placeholder="nama / alamat / hobi" 
                        value="<?= htmlspecialchars($keyword) ?>"
                    >
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary" name="search">SEARCH</button>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Hobi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($data->num_rows > 0): ?>
                        <?php while ($row = $data->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td><?= htmlspecialchars($row['hobi'] ?? '-') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">Tidak ada data ditemukan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>
