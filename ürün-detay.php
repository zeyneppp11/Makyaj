<?php
session_start();
include 'inc/baglanti.php';

$id = $_GET['id'] ?? 0;
$sorgu = $pdo->prepare("SELECT * FROM urunler WHERE id = ?");
$sorgu->execute([$id]);
$urun = $sorgu->fetch();

if(!$urun){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($urun['urun_adi']) ?> | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'inc/header.php'; ?>

<section class="product-detail">
    <div class="container">
        <div class="detail-grid">
            <div class="detail-image">
                <img src="img/<?= htmlspecialchars($urun['resim'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($urun['urun_adi']) ?>">
            </div>
            <div class="detail-info">
                <span class="product-category"><?= htmlspecialchars($urun['kategori']) ?></span>
                <h1><?= htmlspecialchars($urun['urun_adi']) ?></h1>
                <div class="product-price"><?= number_format($urun['fiyat'], 0, ',', '.') ?> ₺</div>
                <div class="product-stock <?= $urun['stok'] > 0 ? 'in-stock' : 'out-stock' ?>">
                    <?= $urun['stok'] > 0 ? '✓ Stokta var' : '✗ Stokta yok' ?>
                </div>
                <p class="product-description"><?= nl2br(htmlspecialchars($urun['aciklama'])) ?></p>
                
                <?php if($urun['stok'] > 0): ?>
                <form action="sepete-ekle.php" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="urun_id" value="<?= $urun['id'] ?>">
                    <div class="quantity-selector">
                        <button type="button" onclick="decrease()">-</button>
                        <input type="number" name="adet" id="adet" value="1" min="1" max="<?= $urun['stok'] ?>">
                        <button type="button" onclick="increase(<?= $urun['stok'] ?>)">+</button>
                    </div>
                    <button type="submit" class="btn-primary btn-large">
                        <i class="fa-solid fa-bag-shopping"></i> Sepete Ekle
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
function decrease() {
    let adet = document.getElementById('adet');
    if(adet.value > 1) adet.value = parseInt(adet.value) - 1;
}
function increase(max) {
    let adet = document.getElementById('adet');
    if(adet.value < max) adet.value = parseInt(adet.value) + 1;
}
</script>

<?php include 'inc/footer.php'; ?>
</body>
</html>