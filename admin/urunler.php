<?php 
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

// İndirim ekle/güncelle
if(isset($_POST['indirim_uygula'])){
    $id = $_POST['urun_id'];
    $indirim_orani = $_POST['indirim_orani'];
    
    if($indirim_orani > 0){
        $indirimli_fiyat = $_POST['fiyat'] * (1 - $indirim_orani / 100);
        $pdo->prepare("UPDATE urunler SET indirim_orani = ?, indirimli_fiyat = ? WHERE id = ?")->execute([$indirim_orani, $indirimli_fiyat, $id]);
    } else {
        $pdo->prepare("UPDATE urunler SET indirim_orani = 0, indirimli_fiyat = NULL WHERE id = ?")->execute([$id]);
    }
    header("Location: urunler.php");
    exit;
}

// Ürün silme işlemi
if(isset($_GET['sil']) && is_numeric($_GET['sil'])){
    $id = $_GET['sil'];
    
    $resimSorgu = $pdo->prepare("SELECT resim FROM urunler WHERE id = ?");
    $resimSorgu->execute([$id]);
    $resim = $resimSorgu->fetchColumn();
    
    if($resim && file_exists("../img/" . $resim)){
        unlink("../img/" . $resim);
    }
    
    $sorgu = $pdo->prepare("DELETE FROM urunler WHERE id = ?");
    $sorgu->execute([$id]);
    
    header("Location: urunler.php?silindi=1");
    exit;
}

// Arama ve filtreleme
$arama = $_GET['arama'] ?? '';
$kategori_filtre = $_GET['kategori'] ?? '';

$sql = "SELECT * FROM urunler WHERE 1=1";
if($arama){
    $sql .= " AND (urun_adi LIKE '%$arama%' OR marka LIKE '%$arama%')";
}
if($kategori_filtre){
    $sql .= " AND kategori = '$kategori_filtre'";
}
$sql .= " ORDER BY id DESC";

$urunler = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Yönetimi | Admin Panel</title>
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
            flex-wrap: wrap;
            gap: 15px;
        }
        .page-header h1 {
            font-size: 28px;
            font-weight: 600;
        }
        .btn-add {
            background: #d44c6f;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-add:hover {
            background: #b83a5a;
            transform: translateY(-2px);
        }
        .filters {
            background: white;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .filters input, .filters select {
            padding: 10px 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
        }
        .filters button {
            background: #1e1e1e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
        }
        .alert {
            background: #e8f8f0;
            color: #2e7d64;
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .product-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            width: 100%;
            border-collapse: collapse;
        }
        .product-table th {
            background: #f8f8f8;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        .product-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }
        .product-table tr:hover {
            background: #fafafa;
        }
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
        }
        .stock-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .stock-high {
            background: #e8f8f0;
            color: #2ecc71;
        }
        .stock-low {
            background: #fff3e0;
            color: #e67e22;
        }
        .stock-out {
            background: #fee;
            color: #e74c3c;
        }
        .discount-badge {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-edit, .btn-delete, .btn-discount {
            padding: 6px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background: #3498db;
            color: white;
        }
        .btn-edit:hover {
            background: #2980b9;
        }
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        .btn-delete:hover {
            background: #c0392b;
        }
        .btn-discount {
            background: #f39c12;
            color: white;
        }
        .btn-discount:hover {
            background: #e67e22;
        }
        .discount-form {
            display: inline-flex;
            gap: 5px;
            align-items: center;
        }
        .discount-form input {
            width: 60px;
            padding: 6px;
            border: 1px solid #ddd;
            border-radius: 6px;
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
            .product-table {
                font-size: 12px;
            }
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-sidebar">
        <h3>💄 Makyaj Admin</h3>
        <a href="index.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="urunler.php" class="active"><i class="fa-solid fa-box"></i> Ürünler</a>
        <a href="urun-ekle.php"><i class="fa-solid fa-plus"></i> Ürün Ekle</a>
        <a href="siparisler.php"><i class="fa-solid fa-truck"></i> Siparişler</a>
        <a href="kullanicilar.php"><i class="fa-solid fa-users"></i> Kullanıcılar</a>
        <a href="../cikis.php"><i class="fa-solid fa-sign-out-alt"></i> Çıkış</a>
    </div>
    
    <div class="admin-content">
        <div class="page-header">
            <h1><i class="fa-solid fa-box"></i> Ürün Yönetimi</h1>
            <a href="urun-ekle.php" class="btn-add"><i class="fa-solid fa-plus"></i> Yeni Ürün Ekle</a>
        </div>
        
        <?php if(isset($_GET['silindi'])): ?>
            <div class="alert">✅ Ürün başarıyla silindi!</div>
        <?php endif; ?>
        
        <form class="filters" method="GET">
            <input type="text" name="arama" placeholder="Ürün veya marka ara..." value="<?= htmlspecialchars($arama) ?>">
            <select name="kategori">
                <option value="">Tüm Kategoriler</option>
                <option value="Ruj" <?= $kategori_filtre == 'Ruj' ? 'selected' : '' ?>>Ruj</option>
                <option value="Fondöten" <?= $kategori_filtre == 'Fondöten' ? 'selected' : '' ?>>Fondöten</option>
                <option value="Göz Kalemi" <?= $kategori_filtre == 'Göz Kalemi' ? 'selected' : '' ?>>Göz Kalemi</option>
                <option value="Maskara" <?= $kategori_filtre == 'Maskara' ? 'selected' : '' ?>>Maskara</option>
                <option value="Allık" <?= $kategori_filtre == 'Allık' ? 'selected' : '' ?>>Allık</option>
                <option value="Far" <?= $kategori_filtre == 'Far' ? 'selected' : '' ?>>Far</option>
                <option value="Aydınlatıcı" <?= $kategori_filtre == 'Aydınlatıcı' ? 'selected' : '' ?>>Aydınlatıcı</option>
            </select>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filtrele</button>
            <?php if($arama || $kategori_filtre): ?>
                <a href="urunler.php" style="padding: 10px 16px; background: #eee; border-radius: 10px; text-decoration: none; color: #333;">Temizle</a>
            <?php endif; ?>
        </form>
        
        <table class="product-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Görsel</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Fiyat</th>
                    <th>İndirim</th>
                    <th>Stok</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($urunler) == 0): ?>
                    <tr class="empty-row">
                        <td colspan="8">📦 Henüz hiç ürün eklenmemiş. <a href="urun-ekle.php">Hemen ekle</a></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($urunler as $urun): ?>
                        <tr>
                            <td>#<?= $urun['id'] ?></td>
                            <td>
                                <?php if($urun['resim'] && file_exists("../img/".$urun['resim'])): ?>
                                    <img src="../img/<?= $urun['resim'] ?>" class="product-image">
                                <?php else: ?>
                                    <div style="width:60px;height:60px;background:#eee;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fa-regular fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($urun['urun_adi']) ?></strong></td>
                            <td><?= htmlspecialchars($urun['kategori']) ?></td>
                            <td>
                                <strong><?= number_format($urun['fiyat'], 0, ',', '.') ?> ₺</strong>
                                <?php if($urun['indirim_orani'] > 0): ?>
                                    <br><small style="color:#e74c3c;">↓ <?= number_format($urun['indirimli_fiyat'], 0, ',', '.') ?> ₺</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($urun['indirim_orani'] > 0): ?>
                                    <span class="discount-badge">-%<?= $urun['indirim_orani'] ?></span>
                                <?php else: ?>
                                    <span style="color:#999;">İndirim yok</span>
                                <?php endif; ?>
                                
                                <form method="POST" class="discount-form" style="margin-top: 5px;">
                                    <input type="hidden" name="urun_id" value="<?= $urun['id'] ?>">
                                    <input type="hidden" name="fiyat" value="<?= $urun['fiyat'] ?>">
                                    <input type="number" name="indirim_orani" placeholder="%" style="width: 60px;" value="<?= $urun['indirim_orani'] ?>">
                                    <button type="submit" name="indirim_uygula" class="btn-discount"><i class="fa-solid fa-tag"></i> Uygula</button>
                                </form>
                            </td>
                            <td>
                                <?php 
                                $stok_class = 'stock-high';
                                if($urun['stok'] == 0) $stok_class = 'stock-out';
                                elseif($urun['stok'] < 10) $stok_class = 'stock-low';
                                ?>
                                <span class="stock-badge <?= $stok_class ?>">
                                    <?= $urun['stok'] ?> adet
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="urun-duzenle.php?id=<?= $urun['id'] ?>" class="btn-edit">
                                        <i class="fa-solid fa-pen"></i> Düzenle
                                    </a>
                                    <a href="?sil=<?= $urun['id'] ?>" class="btn-delete" onclick="return confirm('<?= htmlspecialchars($urun['urun_adi']) ?> ürününü silmek istediğine emin misin?')">
                                        <i class="fa-solid fa-trash"></i> Sil
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>