<?php 
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

// Sipariş durumu güncelleme
if(isset($_POST['durum_guncelle'])){
    $siparis_id = $_POST['siparis_id'];
    $durum = $_POST['durum'];
    
    $pdo->prepare("UPDATE siparisler SET durum = ? WHERE id = ?")->execute([$durum, $siparis_id]);
    header("Location: siparisler.php?guncellendi=1");
    exit;
}

// Sipariş silme
if(isset($_GET['sil']) && is_numeric($_GET['sil'])){
    $id = $_GET['sil'];
    $pdo->prepare("DELETE FROM siparisler WHERE id = ?")->execute([$id]);
    header("Location: siparisler.php?silindi=1");
    exit;
}

// Tüm siparişleri çek (kullanıcı bilgileriyle birlikte)
$siparisler = $pdo->query("
    SELECT s.*, k.ad_soyad, k.email 
    FROM siparisler s 
    JOIN kullanicilar k ON s.kullanici_id = k.id 
    ORDER BY s.id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Yönetimi | Admin Panel</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f7;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #1e1e2a;
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar h3 {
            margin-bottom: 30px;
            font-size: 20px;
        }
        .admin-sidebar a {
            display: block;
            color: #ccc;
            padding: 12px;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: 0.2s;
        }
        .admin-sidebar a:hover, .admin-sidebar a.active {
            background: #d44c6f;
            color: white;
        }
        .admin-sidebar a i {
            margin-right: 10px;
            width: 20px;
        }
        .admin-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h1 {
            font-size: 28px;
        }
        .alert {
            background: #e8f8f0;
            color: #2e7d64;
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .order-table {
            background: white;
            border-radius: 20px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            width: 100%;
        }
        .order-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .order-table th {
            background: #f8f8f8;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        .order-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        .order-table tr:hover {
            background: #fafafa;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-hazirlaniyor {
            background: #ffeaa7;
            color: #e67e22;
        }
        .status-kargoda {
            background: #3498db;
            color: white;
        }
        .status-teslim {
            background: #2ecc71;
            color: white;
        }
        .status-iptal {
            background: #e74c3c;
            color: white;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background: #f39c12;
            color: white;
        }
        .btn-edit:hover {
            background: #e67e22;
        }
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        .btn-delete:hover {
            background: #c0392b;
        }
        .status-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        .status-form select {
            padding: 6px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .status-form button {
            background: #3498db;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 8px;
            cursor: pointer;
        }
        .empty-row td {
            text-align: center;
            padding: 50px;
            color: #999;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 200px;
            }
            .admin-content {
                margin-left: 200px;
            }
            .order-table {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-sidebar">
        <h3>💄 Makyaj Admin</h3>
        <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="urunler.php"><i class="fa-solid fa-box"></i> Ürünler</a>
        <a href="urun-ekle.php"><i class="fa-solid fa-plus"></i> Ürün Ekle</a>
        <a href="siparisler.php" class="active"><i class="fa-solid fa-truck"></i> Siparişler</a>
        <a href="iletisim.php"><i class="fa-solid fa-envelope"></i> İletişim</a>
        <a href="kullanicilar.php"><i class="fa-solid fa-users"></i> Kullanıcılar</a>
        <a href="../cikis.php"><i class="fa-solid fa-sign-out-alt"></i> Çıkış</a>
    </div>
    
    <div class="admin-content">
        <div class="page-header">
            <h1><i class="fa-solid fa-truck"></i> Sipariş Yönetimi</h1>
            <span><?= count($siparisler) ?> sipariş</span>
        </div>
        
        <?php if(isset($_GET['guncellendi'])): ?>
            <div class="alert">✅ Sipariş durumu güncellendi!</div>
        <?php endif; ?>
        
        <?php if(isset($_GET['silindi'])): ?>
            <div class="alert">✅ Sipariş silindi!</div>
        <?php endif; ?>
        
        <div class="order-table">
            <table>
                <thead>
                    <tr>
                        <th>Sipariş No</th>
                        <th>Müşteri</th>
                        <th>E-posta</th>
                        <th>Tutar</th>
                        <th>Adres</th>
                        <th>Telefon</th>
                        <th>Tarih</th>
                        <th>Durum</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($siparisler) == 0): ?>
                        <tr class="empty-row">
                            <td colspan="9">📦 Henüz hiç sipariş yok.</span></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($siparisler as $s): ?>
                            <tr>
                                <td><strong>#<?= $s['id'] ?></strong></span></td>
                                <td><?= htmlspecialchars($s['ad_soyad']) ?></span></td>
                                <td><?= htmlspecialchars($s['email']) ?></span></td>
                                <td><strong><?= number_format($s['toplam_tutar'], 0, ',', '.') ?> ₺</strong></span></td>
                                <td><small><?= htmlspecialchars(substr($s['adres'], 0, 50)) ?>...</small></td>
                                <td><?= htmlspecialchars($s['telefon'] ?? '-') ?></span></td>
                                <td><small><?= date('d.m.Y H:i', strtotime($s['siparis_tarihi'])) ?></small></td>
                                <td>
                                    <?php
                                    $durum_class = '';
                                    $durum_text = '';
                                    if($s['durum'] == 'hazırlanıyor'){
                                        $durum_class = 'status-hazirlaniyor';
                                        $durum_text = '⏳ Hazırlanıyor';
                                    } elseif($s['durum'] == 'kargoda'){
                                        $durum_class = 'status-kargoda';
                                        $durum_text = '🚚 Kargoda';
                                    } elseif($s['durum'] == 'teslim edildi'){
                                        $durum_class = 'status-teslim';
                                        $durum_text = '✅ Teslim Edildi';
                                    } elseif($s['durum'] == 'iptal edildi'){
                                        $durum_class = 'status-iptal';
                                        $durum_text = '❌ İptal Edildi';
                                    }
                                    ?>
                                    <span class="status-badge <?= $durum_class ?>"><?= $durum_text ?></span>
                                 </span>
                                <td>
                                    <div class="action-buttons">
                                        <form method="POST" class="status-form">
                                            <input type="hidden" name="siparis_id" value="<?= $s['id'] ?>">
                                            <select name="durum">
                                                <option value="hazırlanıyor" <?= $s['durum'] == 'hazırlanıyor' ? 'selected' : '' ?>>⏳ Hazırlanıyor</option>
                                                <option value="kargoda" <?= $s['durum'] == 'kargoda' ? 'selected' : '' ?>>🚚 Kargoda</option>
                                                <option value="teslim edildi" <?= $s['durum'] == 'teslim edildi' ? 'selected' : '' ?>>✅ Teslim Edildi</option>
                                                <option value="iptal edildi" <?= $s['durum'] == 'iptal edildi' ? 'selected' : '' ?>>❌ İptal Edildi</option>
                                            </select>
                                            <button type="submit" name="durum_guncelle" class="btn-edit">
                                                <i class="fa-solid fa-save"></i> Güncelle
                                            </button>
                                        </form>
                                        <a href="?sil=<?= $s['id'] ?>" class="btn-delete" onclick="return confirm('Bu siparişi silmek istediğine emin misin?')">
                                            <i class="fa-solid fa-trash"></i> Sil
                                        </a>
                                    </div>
                                 </span>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>