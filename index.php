<?php
session_start();
include 'inc/baglanti.php';

// Popüler ürünleri çek
$urunler = $pdo->query("SELECT * FROM urunler ORDER BY id DESC LIMIT 8")->fetchAll();

// İndirimli ürünleri çek
$indirimli = $pdo->query("SELECT * FROM urunler WHERE indirim_orani > 0 LIMIT 4")->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makyaj Dükkanı | Profesyonel Makyaj Ürünleri</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'inc/header.php'; ?>

<!-- Hero Banner -->
<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">YAZ KOLEKSİYONU 2025</span>
        <h2>Güzelliğini <br> Öne Çıkar</h2>
        <p>Profesyonel makyaj ürünleri ile kendini özel hisset.</p>
        <a href="urunler.php" class="btn-primary">Alışverişe Başla →</a>
    </div>
</section>

<!-- Kategoriler -->
<section class="categories">
    <div class="container">
        <h3 class="section-title">Kategoriler</h3>
        <div class="category-grid">
            <div class="category-card">
                <i class="fa-solid fa-lipstick"></i>
                <h4>Ruj & Dudak</h4>
            </div>
            <div class="category-card">
                <i class="fa-regular fa-eye"></i>
                <h4>Göz Makyajı</h4>
            </div>
            <div class="category-card">
                <i class="fa-solid fa-brush"></i>
                <h4>Fondöten & Baz</h4>
            </div>
            <div class="category-card">
                <i class="fa-solid fa-face-smile"></i>
                <h4>Allık & Aydınlatıcı</h4>
            </div>
        </div>
    </div>
</section>

<!-- Popüler Ürünler -->
<section class="products">
    <div class="container">
        <h3 class="section-title">Popüler Ürünler</h3>
        <div class="product-grid">
            <?php foreach($urunler as $urun): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="img/<?= htmlspecialchars($urun['resim'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($urun['urun_adi']) ?>">
                    <?php if($urun['indirim_orani'] > 0): ?>
                        <span class="badge-sale">-%<?= $urun['indirim_orani'] ?></span>
                    <?php endif; ?>
                    <div class="product-actions">
                        <a href="sepete-ekle.php?id=<?= $urun['id'] ?>" class="action-btn"><i class="fa-solid fa-cart-plus"></i></a>
                    </div>
                </div>
                <div class="product-info">
                    <h4><?= htmlspecialchars($urun['urun_adi']) ?></h4>
                    <?php if($urun['indirim_orani'] > 0): ?>
                        <p class="old-price"><?= number_format($urun['fiyat'], 0, ',', '.') ?> ₺</p>
                        <p class="price"><?= number_format($urun['indirimli_fiyat'], 0, ',', '.') ?> ₺</p>
                    <?php else: ?>
                        <p class="price"><?= number_format($urun['fiyat'], 0, ',', '.') ?> ₺</p>
                    <?php endif; ?>
                    <button class="quick-add" onclick="window.location.href='sepete-ekle.php?id=<?= $urun['id'] ?>'">Hızlı Ekle</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- İndirimdekiler Banner -->
<section class="sale-banner">
    <div class="container">
        <div class="sale-content">
            <h3>🔥 Özel İndirim</h3>
            <p>Seçili ürünlerde %25'e varan indirim!</p>
            <a href="urunler.php?filter=indirim" class="btn-primary">İndirimdekileri Gör →</a>
        </div>
    </div>
</section>

<?php include 'inc/footer.php'; ?>
</body>
</html>