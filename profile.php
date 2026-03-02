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

// Update profil
if(isset($_POST['update'])){
    $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_SESSION['user']]);
    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil - Dragweb POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#4e73df,#20c997);
    min-height: 100vh;
    display: flex;
    animation: fadeInBody 1s ease forwards;
}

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
.sidebar a:hover { background: rgba(255,255,255,0.2); transform: translateX(5px); }

/* Main content */
.main {
    margin-left: 270px;
    padding: 30px;
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

/* Profile Card */
.profile-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 50px;
    width: 100%;
    max-width: 500px;
    color: #fff;
    box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    text-align: center;
    animation: slideUp 1s ease forwards;
}

/* Avatar */
.avatar-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg,#1cc88a,#4e73df);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: 700;
    margin: 0 auto 25px;
    transition: transform 0.5s, box-shadow 0.5s;
}
.avatar-circle:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}

/* Form */
.form-control {
    border-radius: 12px;
    border: none;
    padding: 14px;
    margin-bottom: 20px;
    background: rgba(255,255,255,0.2);
    color: #fff;
    transition: 0.3s;
}
.form-control:focus {
    box-shadow: 0 0 0 3px rgba(255,255,255,0.5);
    background: rgba(255,255,255,0.25);
}

/* Buttons */
.btn-custom {
    border-radius: 50px;
    padding: 12px 25px;
    font-weight: 500;
    transition: 0.3s;
}
.btn-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Animations */
@keyframes fadeInBody {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); opacity:1; }
}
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
    <div class="profile-card">
        <div class="avatar-circle"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <h3><?= htmlspecialchars($user['name']) ?></h3>
        <p><?= htmlspecialchars($user['email']) ?></p>

        <hr style="background: rgba(255,255,255,0.3);">

        <form method="POST">
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            <button type="submit" name="update" class="btn btn-light btn-custom w-100">Simpan Perubahan</button>
        </form>
    </div>
</div>

</body>
</html>