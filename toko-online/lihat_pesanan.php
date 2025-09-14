<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $status = $_POST['status'];

    $sql_update = "UPDATE pesanan SET status_pesanan = ? WHERE id = ?";
    if ($stmt_update = $conn->prepare($sql_update)) {
        $stmt_update->bind_param("si", $status, $pesanan_id);
        $stmt_update->execute();
        $stmt_update->close();
    }
    header("location: lihat_pesanan.php");
    exit;
}

$sql = "SELECT p.id, u.nama_lengkap, p.total_harga, p.status_pesanan, p.tanggal_pesanan 
        FROM pesanan p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.tanggal_pesanan DESC";
$result = $conn->query($sql);

$statuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Pesanan - Moomelo Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Daftar Pesanan</h3>
                        <a href="admin.php" class="btn btn-secondary">Kembali ke Admin</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID Pesanan</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                            <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                            <td>
                                                <form action="lihat_pesanan.php" method="POST" class="d-flex">
                                                    <input type="hidden" name="pesanan_id" value="<?php echo $row['id']; ?>">
                                                    <select name="status" class="form-select form-select-sm me-2">
                                                        <?php foreach ($statuses as $status): ?>
                                                            <option value="<?php echo $status; ?>" <?php echo ($row['status_pesanan'] == $status) ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                                                </form>
                                            </td>
                                            <td><?php echo date("d M Y, H:i", strtotime($row['tanggal_pesanan'])); ?></td>
                                            <td>
                                                <a href="detail_pesanan.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada pesanan.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
