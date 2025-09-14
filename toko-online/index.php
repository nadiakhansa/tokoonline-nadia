<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moomelo - Toko Online Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="aset/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">Moomelo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-box"></i> Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="checkout.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Banner -->
    <header class="banner text-center">
        <div class="container">
            <h1>Selamat Datang di Moomelo</h1>
            <p class="lead">Temukan produk favoritmu dengan penawaran terbaik!</p>
        </div>
    </header>

    <!-- Categories -->
    <section class="container mt-5">
        <h2 class="section-title text-center">Kategori Produk</h2>
        <div class="row text-center">
            <?php
            $sql_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
            $result_kategori = $conn->query($sql_kategori);
            if ($result_kategori->num_rows > 0) {
                while($row_kategori = $result_kategori->fetch_assoc()) {
            ?>
            <div class="col-md-4 mb-3">
                <a href="#" class="btn btn-primary w-100 p-3 category-btn"><?php echo htmlspecialchars($row_kategori['nama_kategori']); ?></a>
            </div>
            <?php
                }
            }
            ?>
        </div>
    </section>

    <!-- Product Grid -->
    <main class="container mt-5">
        <h2 class="section-title text-center">Produk Populer</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php
            $sql = "SELECT * FROM produk ORDER BY id DESC LIMIT 8";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
            <div class="col">
                <div class="card product-card h-100">
                    <img src="aset/img/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['nama_produk']); ?></h5>
                        <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                        <div class="rating mb-2">
                            <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="far fa-star"></i>
                        </div>
                        <h6 class="card-subtitle mb-2">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></h6>
                        <a href="checkout.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100 mt-auto">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>Tidak ada produk tersedia.</p>";
            }
            ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Moomelo</h5>
                    <p>Toko online modern dengan produk berkualitas dan harga terjangkau.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <li>Email: moomelo.id@gmail.com</li>
                        <li>Telepon: 0812-3456-7890</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Media Sosial</h5>
                    <a href="#" class="me-2"><i class="fab fa-facebook fa-2x"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-instagram fa-2x"></i></a>
                    <a href="#" class="me-2"><i class="fab fa-twitter fa-2x"></i></a>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; <?php echo date("Y"); ?> Moomelo. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
