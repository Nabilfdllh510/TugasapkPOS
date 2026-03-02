<?php
session_start();
require 'config/database.php';

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit;
}

// Ambil user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$_SESSION['user']]);
$user = $stmt->fetch();

// Tambah produk
if(isset($_POST['add'])){
    $stmt = $pdo->prepare("INSERT INTO products(name,price,stock) VALUES(?,?,?)");
    $stmt->execute([$_POST['name'],$_POST['price'],$_POST['stock']]);
    header("Location: products.php");
    exit;
}

// Edit produk
if(isset($_POST['edit'])){
    $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, stock=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['price'], $_POST['stock'], $_POST['id']]);
    header("Location: products.php");
    exit;
}

// Hapus produk
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: products.php");
    exit;
}

// Ambil semua produk
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk - Dragweb POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">

<style>
body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }

/* Sidebar */
.sidebar {
    height: 100vh;
    width: 250px;
    background: linear-gradient(180deg,#4e73df,#20c997);
    color: white;
    position: fixed;
    padding-top: 20px;
}
.sidebar h2 { text-align:center; font-weight:700; margin-bottom:30px; }
.sidebar a { display:block; color:white; padding:15px 20px; margin:5px 10px; border-radius:10px; text-decoration:none; transition:0.3s; }
.sidebar a:hover { background: rgba(255,255,255,0.2); }

/* Main */
.main { margin-left:270px; padding:30px; }

/* Table */
.table-custom thead { background: linear-gradient(90deg,#4e73df,#1cc88a); color:white; }
.table-custom tbody tr:hover { background: #e2f0f9; transition:0.3s; }

/* Buttons */
.btn-custom { border-radius:50px; transition:0.3s; }
.btn-custom:hover { transform:translateY(-2px); box-shadow:0 6px 15px rgba(0,0,0,0.2); }

/* Modal */
.modal-header { background: linear-gradient(90deg,#4e73df,#1cc88a); color:white; }

/* Cards */
.card-custom { border-radius:15px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,0.08); }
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

<!-- Main -->
<div class="main">
    <h3 class="mb-4">Kelola Produk</h3>

    <!-- Tambah Produk Button -->
    <button class="btn btn-success btn-custom mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Produk</button>

    <!-- Produk Table -->
    <div class="card card-custom p-3">
        <table class="table table-hover table-custom">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td>Rp <?= number_format($p['price'],0,',','.') ?></td>
                    <td><?= $p['stock'] ?></td>
                    <td>
                        <!-- Edit Button trigger modal -->
                        <button class="btn btn-warning btn-sm btn-custom" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id'] ?>">Edit</button>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm btn-custom" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $p['id'] ?>" tabindex="-1">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <form method="POST">
                      <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $p['id'] ?>">
                          <div class="mb-3">
                              <label>Nama Produk</label>
                              <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($p['name']) ?>" required>
                          </div>
                          <div class="mb-3">
                              <label>Harga</label>
                              <input type="number" name="price" class="form-control" value="<?= $p['price'] ?>" required>
                          </div>
                          <div class="mb-3">
                              <label>Stok</label>
                              <input type="number" name="stock" class="form-control" value="<?= $p['stock'] ?>" required>
                          </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" name="edit" class="btn btn-success btn-custom">Simpan</button>
                        <button type="button" class="btn btn-secondary btn-custom" data-bs-dismiss="modal">Batal</button>
                      </div>
                      </form>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST">
      <div class="modal-body">
          <div class="mb-3">
              <label>Nama Produk</label>
              <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Harga</label>
              <input type="number" name="price" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Stok</label>
              <input type="number" name="stock" class="form-control" required>
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add" class="btn btn-success btn-custom">Tambah</button>
        <button type="button" class="btn btn-secondary btn-custom" data-bs-dismiss="modal">Batal</button>
      </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>