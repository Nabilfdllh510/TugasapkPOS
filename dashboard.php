<?php
session_start();
require 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}

// Ambil info user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user']]);
$user = $stmt->fetch();

// Statistik produk
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalStock = $pdo->query("SELECT SUM(stock) FROM products")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Dragweb POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
}

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 250px;
    background: linear-gradient(180deg,#4e73df,#20c997);
    color: white;
    position: fixed;
    padding-top: 20px;
    transition: 0.3s;
}

.sidebar h2 {
    text-align: center;
    font-weight: 700;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 15px 20px;
    margin: 5px 10px;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Main content */
.main {
    margin-left: 270px;
    padding: 30px;
}

/* Stat cards */
.stat-card {
    border-radius: 15px;
    padding: 25px;
    color: white;
    transition: 0.3s;
}

.stat-card h5 {
    font-weight: 500;
    font-size: 1rem;
}

.stat-card h2 {
    font-weight: 700;
    font-size: 2rem;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Gradient cards */
.bg-gradient-blue { background: linear-gradient(135deg,#4e73df,#1cc88a); }
.bg-gradient-green { background: linear-gradient(135deg,#20c997,#17a2b8); }
.bg-gradient-purple { background: linear-gradient(135deg,#6f42c1,#e83e8c); }

</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Dragweb POS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Produk</a>
    <a href="profile.php">Profil</a>
    <a href="auth/logout.php">Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h3 class="mb-4">Selamat Datang, <?= htmlspecialchars($user['name']) ?></h3>

    <div class="row g-4">
        <!-- Total Produk -->
        <div class="col-md-4">
            <div class="stat-card bg-gradient-blue">
                <h5>Total Produk</h5>
                <h2><?= $totalProducts ?></h2>
            </div>
        </div>
        <!-- Total Stok -->
        <div class="col-md-4">
            <div class="stat-card bg-gradient-green">
                <h5>Total Stok</h5>
                <h2><?= $totalStock ?></h2>
            </div>
        </div>
        <!-- Placeholder future stats -->
        <div class="col-md-4">
            <div class="stat-card bg-gradient-purple">
                <h5>Fitur Lain</h5>
                <h2>—</h2>
            </div>
        </div>
    </div>

    <!-- Recent Produk Table -->
    <div class="card mt-5 p-3 shadow">
        <h5>Produk Terbaru</h5>
        <table class="table table-hover mt-3">
            <thead class="table-light">
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $products = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5")->fetchAll();
                foreach($products as $p):
                ?>
                <tr>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
                    <td><?= $p['stock'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="products.php" class="btn btn-outline-primary btn-sm">Lihat Semua Produk</a>
    </div>
</div>

</body>
</html>