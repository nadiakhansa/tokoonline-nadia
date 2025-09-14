<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

$error = '';
$success = '';
$product = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM produk WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $product = $result->fetch_assoc();
        } else {
            $error = "Produk tidak ditemukan.";
        }
        $stmt->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = trim($_POST['harga']);
    $kategori_id = trim($_POST['kategori_id']);
    $gambar = $product['gambar'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "aset/img/";
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    $sql = "UPDATE produk SET nama_produk = ?, deskripsi = ?, harga = ?, kategori_id = ?, gambar = ? WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssdisi", $nama_produk, $deskripsi, $harga, $kategori_id, $gambar, $id);
        if ($stmt->execute()) {
            $success = "Produk berhasil diperbarui.";
            // Refresh product data
            $sql = "SELECT * FROM produk WHERE id = ?";
            if ($stmt_refresh = $conn->prepare($sql)) {
                $stmt_refresh->bind_param("i", $id);
                $stmt_refresh->execute();
                $result = $stmt_refresh->get_result();
                $product = $result->fetch_assoc();
                $stmt_refresh->close();
            }
        } else {
            $error = "Terjadi kesalahan. Silakan coba lagi.";
        }
        $stmt->close();
    }
}

$sql_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result_kategori = $conn->query($sql_kategori);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Moomelo Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Produk</h3>
                    </div>
                    <div class="card-body">
                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if(!empty($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <?php if($product): ?>
                        <form action="edit_produk.php?id=<?php echo $product['id']; ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($product['nama_produk']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo htmlspecialchars($product['deskripsi']); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $product['harga']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="kategori_id" class="form-label">Kategori</label>
                                <select class="form-control" id="kategori_id" name="kategori_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php while($row = $result_kategori->fetch_assoc()): ?>
                                    <option value="<?php echo $row['id']; ?>" <?php echo ($product['kategori_id'] == $row['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($row['nama_kategori']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input type="file" class="form-control" id="gambar" name="gambar">
                                <?php if($product['gambar']): ?>
                                <p class="mt-2">Gambar saat ini: <img src="aset/img/<?php echo htmlspecialchars($product['gambar']); ?>" width="100"></p>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="admin.php" class="btn btn-secondary">Kembali</a>
                        </form>
                        <?php else: ?>
                            <div class="alert alert-warning">Silakan pilih produk yang ingin Anda edit dari <a href="admin.php">halaman admin</a>.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
