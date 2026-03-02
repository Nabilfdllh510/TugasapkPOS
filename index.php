<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dragweb POS - Elegant Web POS</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Custom CSS -->
<link rel="stylesheet" href="assets/style.css">

<style>
/* Hero Section */
.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #4e73df, #20c997);
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
    animation: fadeInDown 1s ease forwards;
}

.hero p {
    font-size: 1.2rem;
    margin-bottom: 30px;
    animation: fadeInUp 1s ease forwards;
    animation-delay: 0.3s;
}

.hero .btn-hero {
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 500;
    margin: 0 10px;
    transition: 0.3s;
    animation: fadeInUp 1s ease forwards;
    animation-delay: 0.6s;
}

.hero .btn-hero:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

/* Animations */
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Background Circles */
.circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.15;
    animation: float 10s infinite alternate;
}

.circle1 { width: 300px; height: 300px; background: #fff; top: -50px; left: -50px; }
.circle2 { width: 200px; height: 200px; background: #fff; bottom: 50px; right: -50px; }
.circle3 { width: 150px; height: 150px; background: #fff; top: 150px; right: 100px; }

@keyframes float {
    0% { transform: translateY(0px); }
    100% { transform: translateY(20px); }
}

/* Footer */
.footer {
    position: absolute;
    bottom: 20px;
    width: 100%;
    color: rgba(255,255,255,0.7);
    font-size: 0.9rem;
}
</style>
</head>
<body>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Dragweb POS</h1>
        <p>Aplikasi Point of Sale sederhana berbasis web yang elegan dan profesional.</p>

        <?php if(isset($_SESSION['user'])): ?>
            <a href="dashboard.php" class="btn btn-light btn-hero">Dashboard</a>
            <a href="auth/logout.php" class="btn btn-outline-light btn-hero">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="btn btn-light btn-hero">Login</a>
            <a href="auth/register.php" class="btn btn-outline-light btn-hero">Register</a>
        <?php endif; ?>
    </div>

    <!-- Background Circles -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>
    <div class="circle circle3"></div>

    <!-- Footer -->
    <div class="footer">
        &copy; <?= date('Y') ?> Dragweb POS | All Rights Reserved
    </div>
</section>

</body>
</html>