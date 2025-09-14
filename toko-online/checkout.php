<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'checkout.php';
    header("location: login.php");
    exit;
}

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM produk WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $product = $result->fetch_assoc();
            // Add to cart or update quantity
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                $_SESSION['cart'][$id] = [
                    'name' => $product['nama_produk'],
                    'price' => $product['harga'],
                    'quantity' => 1,
                    'image' => $product['gambar']
                ];
            }
        }
        $stmt->close();
    }
    // Redirect to checkout page without id parameter
    header("location: checkout.php");
    exit;
}

// Remove item from cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("location: checkout.php");
    exit;
}

// Calculate total price
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// Handle order confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alamat_pengiriman = trim($_POST['alamat_pengiriman']);
    $metode_pembayaran = trim($_POST['metode_pembayaran']);

    // Insert into pesanan table
    $sql_pesanan = "INSERT INTO pesanan (user_id, total_harga, alamat_pengiriman, metode_pembayaran) VALUES (?, ?, ?, ?)";
    if ($stmt_pesanan = $conn->prepare($sql_pesanan)) {
        $stmt_pesanan->bind_param("idss", $_SESSION['user_id'], $total_price, $alamat_pengiriman, $metode_pembayaran);
        if ($stmt_pesanan->execute()) {
            $pesanan_id = $stmt_pesanan->insert_id;

            // Insert into detail_pesanan table
            $sql_detail = "INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_saat_pesan) VALUES (?, ?, ?, ?)";
            if ($stmt_detail = $conn->prepare($sql_detail)) {
                foreach ($_SESSION['cart'] as $id => $item) {
                    $stmt_detail->bind_param("iiid", $pesanan_id, $id, $item['quantity'], $item['price']);
                    $stmt_detail->execute();
                }
                $stmt_detail->close();
            }

            // Clear the cart
            $_SESSION['cart'] = [];
            $success = "Pesanan berhasil dibuat!";
        } else {
            $error = "Terjadi kesalahan saat membuat pesanan.";
        }
        $stmt_pesanan->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Moomelo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">Moomelo</a>
            <div class="ms-auto">
                <a class="nav-link" href="index.php"><i class="fas fa-arrow-left"></i> Lanjut Belanja</a>
            </div>
        </div>
    </nav>

    <!-- Checkout -->
    <div class="container my-5">
        <h1 class="section-title text-center">Checkout</h1>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="row">
            <!-- Cart Summary -->
            <div class="col-lg-7">
                <div class="card product-card mb-4">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Ringkasan Keranjang</h4>
                        <?php if (empty($_SESSION['cart'])): ?>
                            <p>Keranjang Anda kosong.</p>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <tbody>
                                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                                    <tr>
                                        <td><img src="aset/img/<?php echo $item['image']; ?>" class="rounded" width="80"></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                            <br>
                                            <small class="text-muted">Jumlah: <?php echo $item['quantity']; ?></small>
                                        </td>
                                        <td class="text-end">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                        <td><a href="checkout.php?remove=<?php echo $id; ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total Harga:</strong></td>
                                        <td class="text-end"><strong>Rp <?php echo number_format($total_price, 0, ',', '.'); ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Shipping Details -->
            <div class="col-lg-5">
                <div class="card product-card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Detail Pengiriman</h4>
                        <form action="checkout.php" method="post">
                            <div class="mb-3">
                                <label for="alamat_pengiriman" class="form-label">Alamat Pengiriman</label>
                                <textarea class="form-control" id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                                <select class="form-select form-control" id="metode_pembayaran" name="metode_pembayaran" required>
                                    <option value="">Pilih metode...</option>
                                    <option value="cod">COD (Bayar di Tempat)</option>
                                    <option value="transfer">Transfer Bank</option>
                                </select>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" <?php echo empty($_SESSION['cart']) ? 'disabled' : ''; ?>><i class="fas fa-check-circle"></i> Konfirmasi Pesanan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>