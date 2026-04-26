<?php
require_once 'includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | D'beauty House</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        body { background: var(--cream); padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; background: var(--brown-dark); color: var(--gold); padding: 20px; border-radius: 12px; margin-bottom: 30px; }
        .header h2 { font-size: 24px; }
        .logout-btn { background: var(--gold); color: var(--brown-dark); padding: 8px 18px; text-decoration: none; border-radius: 6px; font-weight: 600; transition: 0.3s; }
        .logout-btn:hover { background: var(--brown-medium); color: var(--gold-light); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .card { background: var(--white); padding: 25px; border-radius: 12px; border-left: 5px solid var(--gold); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .card h3 { color: var(--brown-dark); margin-bottom: 8px; }
        .card p { color: var(--brown-medium); font-size: 14px; }
        .card .icon { font-size: 28px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>📊 Dashboard Admin</h2>
            <p>Selamat datang, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
        </div>
        <a href="logout.php" class="logout-btn">Keluar</a>
    </div>

    <h3 style="color: var(--brown-dark); margin-bottom: 20px;">📦 Modul Sistem</h3>
<div class="grid">
    <!-- Data Platform -->
    <a href="platform.php" style="text-decoration: none;">
        <div class="card" style="cursor: pointer;">
            <div class="icon">📱</div>
            <h3>Data Platform</h3>
            <p>Kelola Instagram, TikTok, Facebook, dll.</p>
        </div>
    </a>

    <!-- Penjadwalan Konten -->
    <a href="schedules.php" style="text-decoration: none;">
    <div class="card" style="cursor: pointer;">
        <div class="icon">📅</div>
        <h3>Penjadwalan Konten</h3>
        <p>Buat & atur timeline posting otomatis.</p>
    </div>
</a>

    <!-- Monitoring Konten -->
    <div class="card">
        <div class="icon">📈</div>
        <h3>Monitoring Konten</h3>
        <p>Pantau likes, shares, views & engagement.</p>
    </div>

    <!-- Laporan & Analytics -->
    <div class="card">
        <div class="icon">🎯</div>
        <h3>Laporan & Analytics</h3>
        <p>Export performa konten per periode.</p>
    </div>
</div>
</a>
</body>
</html>