<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("location: lihat_pesanan.php");
    exit;
}

$pesanan_id = $_GET['id'];

$sql_pesanan = "SELECT p.*, u.nama_lengkap, u.email, u.no_hp FROM pesanan p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
$stmt_pesanan = $conn->prepare($sql_pesanan);
$stmt_pesanan->bind_param("i", $pesanan_id);
$stmt_pesanan->execute();
$result_pesanan = $stmt_pesanan->get_result();
$pesanan = $result_pesanan->fetch_assoc();

$sql_detail = "SELECT dp.*, pr.nama_produk, pr.gambar FROM detail_pesanan dp JOIN produk pr ON dp.produk_id = pr.id WHERE dp.pesanan_id = ?";
$stmt_detail = $conn->prepare($sql_detail);
$stmt_detail->bind_param("i", $pesanan_id);
$stmt_detail->execute();
$result_detail = $stmt_detail->get_result();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Moomelo Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Detail Pesanan #<?php echo $pesanan['id']; ?></h3>
                        <a href="lihat_pesanan.php" class="btn btn-secondary">Kembali</a>
                    </div>
                    <div class="card-body">
                        <?php if ($pesanan): ?>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5>Informasi Pelanggan</h5>
                                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($pesanan['email']); ?></p>
                                    <p><strong>No. HP:</strong> <?php echo htmlspecialchars($pesanan['no_hp']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h5>Informasi Pesanan</h5>
                                    <p><strong>Tanggal:</strong> <?php echo date("d M Y, H:i", strtotime($pesanan['tanggal_pesanan'])); ?></p>
                                    <p><strong>Total:</strong> Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></p>
                                    <p><strong>Status:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($pesanan['status_pesanan']); ?></span></p>
                                    <p><strong>Alamat:</strong> <?php echo htmlspecialchars($pesanan['alamat_pengiriman']); ?></p>
                                </div>
                            </div>

                            <h5>Item Pesanan</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Gambar</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($item = $result_detail->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                                            <td><img src="aset/img/<?php echo htmlspecialchars($item['gambar']); ?>" width="50"></td>
                                            <td>Rp <?php echo number_format($item['harga_saat_pesan'], 0, ',', '.'); ?></td>
                                            <td><?php echo $item['jumlah']; ?></td>
                                            <td>Rp <?php echo number_format($item['harga_saat_pesan'] * $item['jumlah'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center">Pesanan tidak ditemukan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
