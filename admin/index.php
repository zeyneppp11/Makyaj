<?php 
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

// İstatistikler
$toplam_urun = $pdo->query("SELECT COUNT(*) FROM urunler")->fetchColumn();
$toplam_kullanici = $pdo->query("SELECT COUNT(*) FROM kullanicilar WHERE yetki='kullanici'")->fetchColumn();
$toplam_siparis = $pdo->query("SELECT COUNT(*) FROM siparisler")->fetchColumn();
$toplam_ciro = $pdo->query("SELECT SUM(toplam_tutar) FROM siparisler")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #1e1e2a;
            color: white;
            padding: 30px 20px;
        }
        .admin-sidebar h3 {
            margin-bottom: 30px;
        }
        .admin-sidebar a {
            display: block;
            color: #ccc;
            padding: 12px;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .admin-sidebar a:hover, .admin-sidebar a.active {
            background: #d44c6f;
            color: white;
        }
        .admin-content {
            flex: 1;
            padding: 30px;
            background: #f5f5f7;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .stat-card i {
            font-size: 40px;
            color: #d44c6f;
        }
        .admin-table {
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .admin-table th, .admin-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <div class="admin-sidebar">
        <h3>💄 Makyaj Admin</h3>
        <a href="index.php" class="active"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="urunler.php"><i class="fa-solid fa-box"></i> Ürünler</a>
        <a href="urun-ekle.php"><i class="fa-solid fa-plus"></i> Ürün Ekle</a>
        <a href="siparisler.php"><i class="fa-solid fa-truck"></i> Siparişler</a>
        <a href="kullanicilar.php"><i class="fa-solid fa-users"></i> Kullanıcılar</a>
        <a href="../cikis.php"><i class="fa-solid fa-sign-out-alt"></i> Çıkış</a>
    </div>
    <div class="admin-content">
        <h1>Hoş geldin, <?= $_SESSION['kullanici_ad'] ?> 👋</h1>
        
        <div class="stats">
            <div class="stat-card"><i class="fa-solid fa-box"></i><h2><?= $toplam_urun ?></h2><p>Ürün</p></div>
            <div class="stat-card"><i class="fa-solid fa-user"></i><h2><?= $toplam_kullanici ?></h2><p>Kullanıcı</p></div>
            <div class="stat-card"><i class="fa-solid fa-cart-shopping"></i><h2><?= $toplam_siparis ?></h2><p>Sipariş</p></div>
            <div class="stat-card"><i class="fa-solid fa-turkish-lira-sign"></i><h2><?= number_format($toplam_ciro ?? 0, 0, ',', '.') ?> ₺</h2><p>Ciro</p></div>
        </div>

        <h3>Son Siparişler</h3>
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Tarih</th><th>Tutar</th><th>Durum</th></tr></thead>
            <tbody>
                <?php
                $siparisler = $pdo->query("SELECT * FROM siparisler ORDER BY id DESC LIMIT 5")->fetchAll();
                foreach($siparisler as $s):
                ?>
                <tr><td>#<?= $s['id'] ?></td><td><?= $s['siparis_tarihi'] ?></td><td><?= number_format($s['toplam_tutar'], 0, ',', '.') ?> ₺</td><td><?= $s['durum'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>