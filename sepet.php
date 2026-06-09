<?php
session_start();
include 'inc/baglanti.php';

if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php?mesaj=lutfen_giris_yapin");
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];

// AJAX ile adet güncelleme
if(isset($_POST['ajax_update'])){
    $id = $_POST['id'];
    $adet = $_POST['adet'];
    if($adet <= 0){
        $pdo->prepare("DELETE FROM sepet WHERE id = ? AND kullanici_id = ?")->execute([$id, $kullanici_id]);
    } else {
        $pdo->prepare("UPDATE sepet SET adet = ? WHERE id = ? AND kullanici_id = ?")->execute([$adet, $id, $kullanici_id]);
    }
    
    $sorgu = $pdo->prepare("
        SELECT s.adet, u.* FROM sepet s 
        JOIN urunler u ON s.urun_id = u.id 
        WHERE s.kullanici_id = ?
    ");
    $sorgu->execute([$kullanici_id]);
    $urunler = $sorgu->fetchAll();
    
    $toplam = 0;
    foreach($urunler as $urun){
        if($urun['indirim_orani'] > 0){
            $toplam += $urun['indirimli_fiyat'] * $urun['adet'];
        } else {
            $toplam += $urun['fiyat'] * $urun['adet'];
        }
    }
    $kdv = $toplam * 0.20;
    $genel_toplam = $toplam + $kdv;
    
    echo json_encode(['toplam' => $toplam, 'kdv' => $kdv, 'genel' => $genel_toplam]);
    exit;
}

// Sepeti boşalt
if(isset($_GET['bosalt'])){
    $pdo->prepare("DELETE FROM sepet WHERE kullanici_id = ?")->execute([$kullanici_id]);
    header("Location: sepet.php");
    exit;
}

// Tek ürün sil
if(isset($_GET['sil'])){
    $pdo->prepare("DELETE FROM sepet WHERE id = ? AND kullanici_id = ?")->execute([$_GET['sil'], $kullanici_id]);
    header("Location: sepet.php");
    exit;
}

// Sepet ürünlerini çek
$sorgu = $pdo->prepare("
    SELECT s.id as sepet_id, s.adet, u.* 
    FROM sepet s 
    JOIN urunler u ON s.urun_id = u.id 
    WHERE s.kullanici_id = ?
");
$sorgu->execute([$kullanici_id]);
$urunler = $sorgu->fetchAll();

$toplam = 0;
foreach($urunler as $urun){
    if($urun['indirim_orani'] > 0){
        $toplam += $urun['indirimli_fiyat'] * $urun['adet'];
    } else {
        $toplam += $urun['fiyat'] * $urun['adet'];
    }
}

$kdv = $toplam * 0.20;
$genel_toplam = $toplam + $kdv;
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .cart-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .cart-header h1 {
            font-size: 36px;
            font-weight: 600;
            color: #1e1e1e;
        }
        .cart-header p {
            color: #666;
            margin-top: 10px;
        }
        .cart-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 40px;
        }
        .cart-items {
            background: white;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto 40px;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .cart-item:hover {
            background: #fafafa;
        }
        .cart-item-image {
            width: 80px;
            height: 80px;
            background: #f5f5f5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .cart-item-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        .cart-item-info h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .cart-item-info .item-category {
            font-size: 12px;
            color: #d44c6f;
        }
        .cart-item-price {
            font-weight: 600;
            color: #1e1e1e;
        }
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cart-item-quantity button {
            width: 32px;
            height: 32px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: 0.2s;
        }
        .cart-item-quantity button:hover {
            background: #d44c6f;
            color: white;
            border-color: #d44c6f;
        }
        .cart-item-quantity input {
            width: 55px;
            padding: 6px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-align: center;
        }
        .cart-item-total {
            font-weight: 700;
            color: #d44c6f;
            font-size: 18px;
        }
        .cart-item-remove a {
            color: #ccc;
            transition: 0.2s;
        }
        .cart-item-remove a:hover {
            color: #e74c3c;
        }
        .cart-summary {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        .cart-summary h3 {
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #666;
        }
        .summary-row.total {
            font-size: 20px;
            font-weight: 700;
            color: #1e1e1e;
            border-top: 2px solid #f0f0f0;
            padding-top: 15px;
            margin-top: 15px;
        }
        .summary-row.grand-total {
            font-size: 24px;
            color: #d44c6f;
            border-top: 2px solid #f0f0f0;
            padding-top: 15px;
            margin-top: 15px;
        }
        .btn-checkout {
            width: 100%;
            background: linear-gradient(135deg, #d44c6f, #e883a0);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.2s;
        }
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(212,76,111,0.3);
        }
        .cart-actions {
            padding: 20px;
            background: white;
            border-top: 1px solid #f0f0f0;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }
        .btn-update {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52,152,219,0.3);
        }
        .btn-clear {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-clear:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231,76,60,0.3);
        }
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 24px;
        }
        .empty-cart i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .cart-grid {
                grid-template-columns: 1fr;
            }
            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 15px;
            }
            .cart-item-price, .cart-item-quantity, .cart-item-total, .cart-item-remove {
                grid-column: 2;
            }
        }
    </style>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="cart-container">
    <div class="cart-header">
        <h1><i class="fa-solid fa-bag-shopping"></i> Sepetim</h1>
        <p>Alışverişini gözden geçir ve ödemeye geç</p>
    </div>

    <?php if(count($urunler) == 0): ?>
        <div class="empty-cart">
            <i class="fa-regular fa-basket-shopping"></i>
            <h3>Sepetiniz boş 😢</h3>
            <p>Alışverişe başlamak için ürünleri inceleyebilirsin.</p>
            <a href="urunler.php" class="btn-primary" style="display: inline-block; margin-top: 20px;">Alışverişe Başla</a>
        </div>
    <?php else: ?>
        <div class="cart-grid">
            <div class="cart-items">
                <?php foreach($urunler as $urun): ?>
                <div class="cart-item" id="cart-item-<?= $urun['sepet_id'] ?>">
                    <div class="cart-item-image">
                        <?php if($urun['resim'] && file_exists("img/".$urun['resim'])): ?>
                            <img src="img/<?= $urun['resim'] ?>" alt="<?= htmlspecialchars($urun['urun_adi']) ?>">
                        <?php else: ?>
                            <i class="fa-regular fa-image" style="font-size: 30px; color: #ccc;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="cart-item-info">
                        <h3><?= htmlspecialchars($urun['urun_adi']) ?></h3>
                        <span class="item-category"><?= htmlspecialchars($urun['kategori']) ?></span>
                    </div>
                    <div class="cart-item-price">
                        <?= number_format($urun['fiyat'], 0, ',', '.') ?> ₺
                    </div>
                    <div class="cart-item-quantity">
                        <button class="qty-btn" data-id="<?= $urun['sepet_id'] ?>" data-change="-1" data-max="<?= $urun['stok'] ?>">-</button>
                        <input type="number" class="qty-input" id="qty_<?= $urun['sepet_id'] ?>" value="<?= $urun['adet'] ?>" data-id="<?= $urun['sepet_id'] ?>" data-max="<?= $urun['stok'] ?>">
                        <button class="qty-btn" data-id="<?= $urun['sepet_id'] ?>" data-change="1" data-max="<?= $urun['stok'] ?>">+</button>
                    </div>
                    <div class="cart-item-total" id="total_<?= $urun['sepet_id'] ?>">
                        <?php 
                        $urun_fiyat = ($urun['indirim_orani'] > 0) ? $urun['indirimli_fiyat'] : $urun['fiyat'];
                        echo number_format($urun_fiyat * $urun['adet'], 0, ',', '.') . ' ₺';
                        ?>
                    </div>
                    <div class="cart-item-remove">
                        <a href="?sil=<?= $urun['sepet_id'] ?>" onclick="return confirm('Ürünü sepetten kaldırmak istediğine emin misin?')">
                            <i class="fa-regular fa-trash-can"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="cart-actions">
                    <button type="button" class="btn-update" onclick="updateCart()">
                        <i class="fa-solid fa-rotate"></i> Sepeti Güncelle
                    </button>
                    <button type="button" class="btn-clear" onclick="confirmClearCart()">
                        <i class="fa-regular fa-trash-can"></i> Sepeti Boşalt
                    </button>
                </div>
            </div>
            
            <div class="cart-summary" id="cart-summary">
                <h3>Sipariş Özeti</h3>
                <div class="summary-row">
                    <span>Ara Toplam</span>
                    <span id="ara_toplam"><?= number_format($toplam, 0, ',', '.') ?> ₺</span>
                </div>
                <div class="summary-row">
                    <span>KDV (%20)</span>
                    <span id="kdv_tutari"><?= number_format($kdv, 0, ',', '.') ?> ₺</span>
                </div>
                <div class="summary-row total">
                    <span>Toplam</span>
                    <span id="genel_toplam"><?= number_format($genel_toplam, 0, ',', '.') ?> ₺</span>
                </div>
                <div class="summary-row grand-total">
                    <span><strong>Ödenecek Tutar</strong></span>
                    <span><strong id="odenecek_tutar"><?= number_format($genel_toplam, 0, ',', '.') ?> ₺</strong></span>
                </div>
                <a href="odeme.php" class="btn-checkout">
                    <i class="fa-solid fa-credit-card"></i> Ödemeye Geç
                </a>
                <a href="urunler.php" style="display: block; text-align: center; margin-top: 15px; color: #666; font-size: 14px;">
                    <i class="fa-solid fa-arrow-left"></i> Alışverişe Devam Et
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// + ve - butonları
document.querySelectorAll('.qty-btn').forEach(button => {
    button.addEventListener('click', function() {
        let id = this.dataset.id;
        let change = parseInt(this.dataset.change);
        let max = parseInt(this.dataset.max);
        let input = document.getElementById('qty_' + id);
        let currentVal = parseInt(input.value);
        let newVal = currentVal + change;
        
        if(newVal >= 0 && newVal <= max) {
            input.value = newVal;
            
            fetch('sepet.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'ajax_update=1&id=' + id + '&adet=' + newVal
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('ara_toplam').innerHTML = formatPrice(data.toplam) + ' ₺';
                document.getElementById('kdv_tutari').innerHTML = formatPrice(data.kdv) + ' ₺';
                document.getElementById('genel_toplam').innerHTML = formatPrice(data.genel) + ' ₺';
                document.getElementById('odenecek_tutar').innerHTML = formatPrice(data.genel) + ' ₺';
                location.reload();
            });
        }
    });
});

// Sepeti Güncelle butonu
function updateCart() {
    let inputs = document.querySelectorAll('.qty-input');
    let updates = [];
    inputs.forEach(input => {
        let id = input.dataset.id;
        let adet = parseInt(input.value);
        updates.push({id: id, adet: adet});
    });
    
    updates.forEach(update => {
        fetch('sepet.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'ajax_update=1&id=' + update.id + '&adet=' + update.adet
        });
    });
    location.reload();
}

// Sepeti Boşalt butonu
function confirmClearCart() {
    if(confirm('⚠️ Sepetinizdeki tüm ürünler silinecek!\n\nDevam etmek istediğinize emin misiniz?')) {
        window.location.href = '?bosalt=1';
    }
}

function formatPrice(price) {
    return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>

<?php include 'inc/footer.php'; ?>
</body>
</html>