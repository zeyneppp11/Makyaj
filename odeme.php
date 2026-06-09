<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'inc/baglanti.php';

if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php?mesaj=lutfen_giris_yapin");
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];

// Sepet ürünlerini al
$sorgu = $pdo->prepare("
    SELECT s.adet, u.* FROM sepet s 
    JOIN urunler u ON s.urun_id = u.id 
    WHERE s.kullanici_id = ?
");
$sorgu->execute([$kullanici_id]);
$urunler = $sorgu->fetchAll();

if(count($urunler) == 0){
    header("Location: sepet.php");
    exit;
}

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

$kullanici_bilgi = $pdo->prepare("SELECT * FROM kullanicilar WHERE id = ?");
$kullanici_bilgi->execute([$kullanici_id]);
$kullanici = $kullanici_bilgi->fetch();

$hata = '';

// Siparişi tamamla
if(isset($_POST['siparis_ver'])){
    $adres = trim($_POST['adres']);
    $telefon = trim($_POST['telefon']);
    $kart_no = str_replace(' ', '', $_POST['kart_no']);
    $son_tarih = $_POST['son_tarih'];
    $cvv = $_POST['cvv'];
    
    // Validasyonlar
    if(empty($adres)){
        $hata = 'Lütfen adres bilgilerinizi girin!';
    } elseif(empty($telefon)){
        $hata = 'Lütfen telefon numaranızı girin!';
    } elseif(strlen($telefon) < 10){
        $hata = 'Geçerli bir telefon numarası girin! (10 haneli)';
    } elseif(empty($kart_no)){
        $hata = 'Lütfen kart numaranızı girin!';
    } elseif(strlen($kart_no) != 16){
        $hata = 'Kart numarası 16 haneli olmalıdır!';
    } elseif(!is_numeric($kart_no)){
        $hata = 'Kart numarası sadece rakamlardan oluşmalıdır!';
    } elseif(empty($son_tarih)){
        $hata = 'Lütfen son kullanma tarihini girin!';
    } else {
        // Tarih kontrolü (AA/YY formatında)
        $tarih_parca = explode('/', $son_tarih);
        if(count($tarih_parca) != 2){
            $hata = 'Tarih formatı AA/YY olmalıdır!';
        } else {
            $ay = $tarih_parca[0];
            $yil = $tarih_parca[1];
            if(!is_numeric($ay) || !is_numeric($yil) || $ay < 1 || $ay > 12){
                $hata = 'Geçerli bir ay girin! (01-12)';
            } else {
                $current_year = date('y');
                $current_month = date('m');
                if($yil < $current_year || ($yil == $current_year && $ay < $current_month)){
                    $hata = 'Kartınızın süresi dolmuş!';
                }
            }
        }
    }
    
    if(empty($cvv)){
        $hata = 'Lütfen CVV kodunuzu girin!';
    } elseif(strlen($cvv) != 3){
        $hata = 'CVV kodu 3 haneli olmalıdır!';
    } elseif(!is_numeric($cvv)){
        $hata = 'CVV kodu sadece rakamlardan oluşmalıdır!';
    }
    
    if(empty($hata)){
        try {
            $siparis = $pdo->prepare("INSERT INTO siparisler (kullanici_id, toplam_tutar, adres, telefon, durum) VALUES (?, ?, ?, ?, 'hazırlanıyor')");
            $sonuc = $siparis->execute([$kullanici_id, $genel_toplam, $adres, $telefon]);
            
            if($sonuc){
                $pdo->prepare("DELETE FROM sepet WHERE kullanici_id = ?")->execute([$kullanici_id]);
                header("Location: siparis-tamam.php");
                exit;
            } else {
                $hata = 'Sipariş oluşturulurken bir hata oluştu!';
            }
        } catch(PDOException $e) {
            $hata = 'Veritabanı hatası: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ödeme | Makyaj Dükkanı</title>
    <link rel="stylesheet" href="CSS/style.css">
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
            background: linear-gradient(135deg, #f5f5f7 0%, #fdf2f8 100%);
            min-height: 100vh;
        }
        .checkout-container {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .checkout-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .checkout-header h1 {
            font-size: 36px;
            color: #1e1e1e;
            margin-bottom: 10px;
        }
        .checkout-header p {
            color: #666;
        }
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 450px;
            gap: 40px;
        }
        .checkout-form {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .form-section h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #1e1e1e;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-section h3 i {
            color: #d44c6f;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #666;
        }
        .form-group label span {
            color: #e74c3c;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e5e5e5;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: 0.2s;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #d44c6f;
            box-shadow: 0 0 0 3px rgba(212,76,111,0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .card-icons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .card-icons i {
            font-size: 32px;
            color: #bbb;
        }
        .order-summary {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        .order-summary h3 {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .summary-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        .summary-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        .summary-item-image {
            width: 50px;
            height: 50px;
            background: #f5f5f5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .summary-item-image img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
        }
        .summary-item-info {
            flex: 1;
        }
        .summary-item-info h4 {
            font-size: 14px;
            margin-bottom: 4px;
        }
        .summary-item-info p {
            font-size: 12px;
            color: #999;
        }
        .summary-item-price {
            font-weight: 600;
            color: #d44c6f;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #666;
        }
        .summary-row.total {
            border-top: 2px solid #f0f0f0;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 700;
            color: #1e1e1e;
        }
        .summary-row.grand-total {
            border-top: 2px solid #d44c6f;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 22px;
            font-weight: 700;
            color: #d44c6f;
        }
        .btn-pay {
            width: 100%;
            background: #d44c6f;
            color: white;
            border: none;
            padding: 16px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 20px;
        }
        .btn-pay:hover {
            background: #b83a5a;
            transform: translateY(-2px);
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .alert.error {
            background: #fee;
            color: #c0392b;
            border-left: 4px solid #e74c3c;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #999;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link a:hover {
            color: #d44c6f;
        }
        .input-error {
            border-color: #e74c3c !important;
        }
        .error-text {
            color: #e74c3c;
            font-size: 11px;
            margin-top: 5px;
            display: block;
        }
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include 'inc/header.php'; ?>

<div class="checkout-container">
    <div class="checkout-header">
        <h1><i class="fa-regular fa-credit-card"></i> Ödeme</h1>
        <p>Siparişini tamamlamak için bilgilerini gir</p>
    </div>

    <div class="checkout-grid">
        <div class="checkout-form">
            <?php if($hata): ?>
                <div class="alert error">❌ <?= $hata ?></div>
            <?php endif; ?>
            
            <form method="POST" id="odemeFormu">
                <div class="form-section">
                    <h3><i class="fa-regular fa-user"></i> Teslimat Bilgileri</h3>
                    <div class="form-group">
                        <label>Ad Soyad</label>
                        <input type="text" value="<?= htmlspecialchars($kullanici['ad_soyad']) ?>" readonly style="background:#f5f5f7;">
                    </div>
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" value="<?= htmlspecialchars($kullanici['email']) ?>" readonly style="background:#f5f5f7;">
                    </div>
                    <div class="form-group">
                        <label>Adres <span>*</span></label>
                        <textarea name="adres" rows="3" placeholder="Mahalle, Sokak, Bina No, Daire No, İlçe, İl" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Telefon <span>*</span></label>
                        <input type="tel" name="telefon" id="telefon" placeholder="05XX XXX XX XX" required maxlength="10">
                        <small class="error-text" id="telefonHata" style="display:none;">Telefon 10 haneli olmalı!</small>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fa-regular fa-credit-card"></i> Kart Bilgileri</h3>
                    <div class="card-icons">
                        <i class="fa-brands fa-cc-visa"></i>
                        <i class="fa-brands fa-cc-mastercard"></i>
                        <i class="fa-brands fa-cc-amex"></i>
                        <i class="fa-regular fa-credit-card"></i>
                    </div>
                    <div class="form-group">
                        <label>Kart Numarası <span>*</span></label>
                        <input type="text" name="kart_no" id="kartNo" placeholder="1234 5678 9012 3456" maxlength="19" required>
                        <small class="error-text" id="kartHata" style="display:none;">Kart numarası 16 haneli olmalı!</small>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Son Kullanma Tarihi <span>*</span></label>
                            <input type="text" name="son_tarih" id="sonTarih" placeholder="AA/YY" maxlength="5" required>
                            <small class="error-text" id="tarihHata" style="display:none;">Format: AA/YY (Örn: 12/25)</small>
                        </div>
                        <div class="form-group">
                            <label>CVV <span>*</span></label>
                            <input type="password" name="cvv" id="cvv" placeholder="123" maxlength="3" required>
                            <small class="error-text" id="cvvHata" style="display:none;">CVV 3 haneli olmalı!</small>
                        </div>
                    </div>
                </div>

                <button type="submit" name="siparis_ver" class="btn-pay" id="odemeButon">
                    <i class="fa-solid fa-lock"></i> Ödemeyi Tamamla (<?= number_format($genel_toplam, 0, ',', '.') ?> ₺)
                </button>
            </form>
            
            <div class="back-link">
                <a href="sepet.php"><i class="fa-solid fa-arrow-left"></i> Sepete Geri Dön</a>
            </div>
        </div>

        <div class="order-summary">
            <h3><i class="fa-solid fa-bag-shopping"></i> Sipariş Özeti</h3>
            <div class="summary-items">
                <?php foreach($urunler as $urun): ?>
                <div class="summary-item">
                    <div class="summary-item-image">
                        <?php if($urun['resim'] && file_exists("img/".$urun['resim'])): ?>
                            <img src="img/<?= $urun['resim'] ?>" style="width:50px;height:50px;object-fit:cover;">
                        <?php else: ?>
                            <i class="fa-regular fa-image" style="font-size: 20px; color: #ccc;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="summary-item-info">
                        <h4><?= htmlspecialchars($urun['urun_adi']) ?></h4>
                        <p>Adet: <?= $urun['adet'] ?></p>
                    </div>
                    <div class="summary-item-price">
                        <?php 
                        if($urun['indirim_orani'] > 0){
                            echo number_format($urun['indirimli_fiyat'] * $urun['adet'], 0, ',', '.') . ' ₺';
                        } else {
                            echo number_format($urun['fiyat'] * $urun['adet'], 0, ',', '.') . ' ₺';
                        }
                        ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-row">
                <span>Ara Toplam</span>
                <span><?= number_format($toplam, 0, ',', '.') ?> ₺</span>
            </div>
            <div class="summary-row">
                <span>KDV (%20)</span>
                <span><?= number_format($kdv, 0, ',', '.') ?> ₺</span>
            </div>
            <div class="summary-row total">
                <span>Toplam</span>
                <span><?= number_format($genel_toplam, 0, ',', '.') ?> ₺</span>
            </div>
            <div class="summary-row grand-total">
                <span><strong>Ödenecek Tutar</strong></span>
                <span><strong><?= number_format($genel_toplam, 0, ',', '.') ?> ₺</strong></span>
            </div>
        </div>
    </div>
</div>

<script>
// Kart numarası formatlama (otomatik boşluk)
document.getElementById('kartNo').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/g, '');
    if (value.length > 16) value = value.slice(0, 16);
    let formatted = '';
    for (let i = 0; i < value.length; i++) {
        if (i > 0 && i % 4 === 0) formatted += ' ';
        formatted += value[i];
    }
    e.target.value = formatted;
    
    // Validasyon
    if(value.length === 16){
        document.getElementById('kartHata').style.display = 'none';
        e.target.classList.remove('input-error');
    } else if(value.length > 0){
        document.getElementById('kartHata').style.display = 'block';
        e.target.classList.add('input-error');
    } else {
        document.getElementById('kartHata').style.display = 'none';
        e.target.classList.remove('input-error');
    }
});

// Tarih formatlama (otomatik / ekleme)
document.getElementById('sonTarih').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');
    if (value.length > 4) value = value.slice(0, 4);
    
    let formatted = '';
    if (value.length > 2) {
        formatted = value.slice(0, 2) + '/' + value.slice(2);
    } else {
        formatted = value;
    }
    e.target.value = formatted;
    
    // Validasyon
    if(value.length === 4){
        let ay = value.slice(0, 2);
        let yil = value.slice(2);
        if(parseInt(ay) >= 1 && parseInt(ay) <= 12){
            document.getElementById('tarihHata').style.display = 'none';
            e.target.classList.remove('input-error');
        } else {
            document.getElementById('tarihHata').style.display = 'block';
            e.target.classList.add('input-error');
        }
    } else if(value.length > 0){
        document.getElementById('tarihHata').style.display = 'block';
        e.target.classList.add('input-error');
    } else {
        document.getElementById('tarihHata').style.display = 'none';
        e.target.classList.remove('input-error');
    }
});

// CVV kontrolü
document.getElementById('cvv').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');
    if (value.length > 3) value = value.slice(0, 3);
    e.target.value = value;
    
    if(value.length === 3){
        document.getElementById('cvvHata').style.display = 'none';
        e.target.classList.remove('input-error');
    } else if(value.length > 0){
        document.getElementById('cvvHata').style.display = 'block';
        e.target.classList.add('input-error');
    } else {
        document.getElementById('cvvHata').style.display = 'none';
        e.target.classList.remove('input-error');
    }
});

// Telefon kontrolü
document.getElementById('telefon').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');
    if (value.length > 10) value = value.slice(0, 10);
    e.target.value = value;
    
    if(value.length === 10){
        document.getElementById('telefonHata').style.display = 'none';
        e.target.classList.remove('input-error');
    } else if(value.length > 0){
        document.getElementById('telefonHata').style.display = 'block';
        e.target.classList.add('input-error');
    } else {
        document.getElementById('telefonHata').style.display = 'none';
        e.target.classList.remove('input-error');
    }
});

// Form gönderiminde validasyon
document.getElementById('odemeFormu').addEventListener('submit', function(e) {
    let kartNo = document.getElementById('kartNo').value.replace(/\s/g, '');
    let sonTarih = document.getElementById('sonTarih').value;
    let cvv = document.getElementById('cvv').value;
    let telefon = document.getElementById('telefon').value;
    let adres = document.querySelector('textarea[name="adres"]').value;
    
    if(!adres){
        alert('Lütfen adresinizi girin!');
        e.preventDefault();
        return false;
    }
    
    if(telefon.length !== 10){
        alert('Telefon numarası 10 haneli olmalıdır!');
        e.preventDefault();
        return false;
    }
    
    if(kartNo.length !== 16){
        alert('Kart numarası 16 haneli olmalıdır!');
        e.preventDefault();
        return false;
    }
    
    if(sonTarih.length !== 5){
        alert('Son kullanma tarihini AA/YY formatında girin!');
        e.preventDefault();
        return false;
    }
    
    if(cvv.length !== 3){
        alert('CVV kodu 3 haneli olmalıdır!');
        e.preventDefault();
        return false;
    }
});
</script>

<?php include 'inc/footer.php'; ?>
</body>
</html>