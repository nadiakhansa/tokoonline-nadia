<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Moomelo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="aset/style.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: row;
        }
        .sidebar {
            width: 280px;
            min-height: 100vh;
        }
        .content {
            flex: 1;
            padding: 2rem;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar p-3 d-flex flex-column">
        <h3 class="navbar-brand text-center">Moomelo Admin</h3>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="admin.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="tambah_produk.php" class="nav-link"><i class="fas fa-box-open"></i> Tambah Produk</a>
            </li>
            <li class="nav-item mb-2">
                <a href="edit_produk.php" class="nav-link"><i class="fas fa-edit"></i> Edit Produk</a>
            </li>
            <li class="nav-item mb-2">
                <a href="hapus_produk.php" class="nav-link"><i class="fas fa-trash-alt"></i> Hapus Produk</a>
            </li>
            <li class="nav-item mb-2">
                <a href="lihat_pesanan.php" class="nav-link"><i class="fas fa-receipt"></i> Lihat Pesanan</a>
            </li>
        </ul>
        <hr>
        <div class="mt-auto">
             <a href="index.php" class="nav-link mb-2"><i class="fas fa-globe"></i> Lihat Situs</a>
            <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h1 class="section-title">Dashboard</h1>
        <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>!</p>

        <div class="card product-card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-box-open"></i> Kelola Produk</h5>
                <a href="tambah_produk.php" class="btn btn-primary btn-sm"><i class="fas fa-plus-circle"></i> Tambah Produk</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Gambar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM produk ORDER BY id ASC";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><img src="aset/img/<?php echo htmlspecialchars($row['gambar']); ?>" width="50" class="rounded"></td>
                                <td>
                                    <a href="edit_produk.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="hapus_produk.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>Tidak ada data produk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
