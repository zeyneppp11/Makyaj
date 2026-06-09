<?php
session_start();
include 'inc/baglanti.php';

// Filtreleme
$filter = $_GET['filter'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$siralama = $_GET['siralama'] ?? 'yeni';

$sql = "SELECT * FROM urunler WHERE 1=1";

// İNDİRİM FİLTRESİ
if($filter == 'indirim'){
    $baslik = "🔥 İndirimdekiler";
    $sql .= " AND indirim_orani > 0";
    $sql .= " ORDER BY RAND()";
} 
// YENİ GELENLER FİLTRESİ
elseif($filter == 'yeni'){
    $baslik = "🆕 Yeni Gelenler";
    $sql .= " AND yeni_urun = 1";
    $sql .= " ORDER BY id DESC";
}
// NORMAL LİSTE
else {
    $baslik = "Tüm Ürünler";
    if($kategori){
        $sql .= " AND kategori = '$kategori'";
    }
    if($siralama == 'fiyat_art') $sql .= " ORDER BY fiyat ASC";
    else if($siralama == 'fiyat_az') $sql .= " ORDER BY fiyat DESC";
    else $sql .= " ORDER BY id DESC";
}

$urunler = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <title><?= $baslik ?> | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'inc/header.php'; ?>

<section class="products-page">
    <div class="container">
        <div class="products-header">
            <h1 class="section-title"><?= $baslik ?></h1>
            <?php if($filter == ''): // Filtre yoksa sadece göster ?>
            <div class="filters">
                <select onchange="location.href='?kategori='+this.value">
                    <option value="">Tüm Kategoriler</option>
                    <option value="Ruj" <?= $kategori=='Ruj'?'selected':'' ?>>Ruj</option>
                    <option value="Fondöten" <?= $kategori=='Fondöten'?'selected':'' ?>>Fondöten</option>
                    <option value="Göz Kalemi" <?= $kategori=='Göz Kalemi'?'selected':'' ?>>Göz Kalemi</option>
                    <option value="Maskara" <?= $kategori=='Maskara'?'selected':'' ?>>Maskara</option>
                    <option value="Allık" <?= $kategori=='Allık'?'selected':'' ?>>Allık</option>
                </select>
                <select onchange="location.href='?siralama='+this.value+'&kategori=<?= $kategori ?>'">
                    <option value="yeni" <?= $siralama=='yeni'?'selected':'' ?>>Yeni Eklenenler</option>
                    <option value="fiyat_art" <?= $siralama=='fiyat_art'?'selected':'' ?>>Fiyat (Artış)</option>
                    <option value="fiyat_az" <?= $siralama=='fiyat_az'?'selected':'' ?>>Fiyat (Azalış)</option>
                </select>
            </div>
            <?php endif; ?>
        </div>

        <div class="product-grid">
            <?php if(count($urunler) == 0): ?>
                <div class="empty-products">
                    <p>😢 Bu kategoride henüz ürün bulunmuyor.</p>
                </div>
            <?php else: ?>
                <?php foreach($urunler as $urun): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/<?= htmlspecialchars($urun['resim'] ?? 'placeholder.jpg') ?>">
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
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'inc/footer.php'; ?>
</body>
</html>