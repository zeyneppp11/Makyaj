<?php 
session_start();
if(!isset($_SESSION['kullanici_id']) || $_SESSION['yetki'] != 'admin'){
    header("Location: ../giris.php");
    exit;
}
include '../inc/baglanti.php';

$hata = '';
$basari = '';

if($_POST){
    $urun_adi = trim($_POST['urun_adi']);
    $kategori = $_POST['kategori'];
    $fiyat = $_POST['fiyat'];
    $stok = $_POST['stok'];
    $aciklama = trim($_POST['aciklama']);
    $marka = $_POST['marka'] ?? '';
    
    if(empty($urun_adi)){
        $hata = 'Ürün adı gerekli!';
    } elseif(empty($fiyat) || $fiyat <= 0){
        $hata = 'Geçerli bir fiyat girin!';
    } elseif(empty($stok) || $stok < 0){
        $hata = 'Geçerli bir stok adedi girin!';
    } else {
        $resim_adi = '';
        if($_FILES['resim']['name']){
            $izinli = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $uzanti = strtolower(pathinfo($_FILES['resim']['name'], PATHINFO_EXTENSION));
            $dosya_boyutu = $_FILES['resim']['size'];
            
            if(!in_array($uzanti, $izinli)){
                $hata = 'Sadece JPG, PNG, WEBP veya GIF formatında resim yükleyebilirsiniz!';
            } elseif($dosya_boyutu > 2 * 1024 * 1024){
                $hata = 'Resim boyutu 2MB\'dan küçük olmalı!';
            } else {
                $resim_adi = time() . '_' . uniqid() . '.' . $uzanti;
                $hedef = "../img/" . $resim_adi;
                
                if(move_uploaded_file($_FILES['resim']['tmp_name'], $hedef)){
                } else {
                    $hata = 'Resim yüklenirken bir hata oluştu!';
                }
            }
        }
        
        if(!$hata){
            $sorgu = $pdo->prepare("INSERT INTO urunler (urun_adi, kategori, marka, fiyat, stok, aciklama, resim) VALUES (?,?,?,?,?,?,?)");
            $sonuc = $sorgu->execute([$urun_adi, $kategori, $marka, $fiyat, $stok, $aciklama, $resim_adi]);
            
            if($sonuc){
                $basari = 'Ürün başarıyla eklendi! <a href="index.php">Listeye dön →</a>';
                $_POST = [];
            } else {
                $hata = 'Ürün eklenirken bir hata oluştu!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Ekle - Admin Panel</title>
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
        .admin-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #1e1e2a 0%, #2a2a3a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-header i {
            font-size: 48px;
            color: #d44c6f;
            margin-bottom: 10px;
        }
        .form-header h1 {
            font-size: 28px;
        }
        .form-body {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e5e5e5;
            border-radius: 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #d44c6f;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .image-preview {
            margin-top: 15px;
            display: none;
        }
        .image-preview img {
            max-width: 150px;
            border-radius: 12px;
            border: 2px solid #e5e5e5;
            padding: 5px;
        }
        .alert {
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 24px;
        }
        .alert.success {
            background: #e8f8f0;
            color: #2e7d64;
            border-left: 4px solid #2ecc71;
        }
        .alert.error {
            background: #fee;
            color: #c0392b;
            border-left: 4px solid #e74c3c;
        }
        .btn-submit {
            width: 100%;
            background: #d44c6f;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-submit:hover {
            background: #b83a5a;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #666;
            text-decoration: none;
        }
        .required {
            color: #e74c3c;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="form-header">
        <i class="fa-solid fa-plus-circle"></i>
        <h1>Yeni Ürün Ekle</h1>
        <p>Makyaj koleksiyonuna yeni bir ürün ekle</p>
    </div>
    
    <div class="form-body">
        <?php if($basari): ?>
            <div class="alert success"><?= $basari ?></div>
        <?php endif; ?>
        
        <?php if($hata): ?>
            <div class="alert error"><?= $hata ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" id="urunForm">
            <div class="form-group">
                <label>Ürün Adı <span class="required">*</span></label>
                <input type="text" name="urun_adi" value="<?= htmlspecialchars($_POST['urun_adi'] ?? '') ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Kategori <span class="required">*</span></label>
                    <select name="kategori" required>
                        <option value="">Seçiniz</option>
                        <option value="Ruj">💄 Ruj</option>
                        <option value="Fondöten">✨ Fondöten</option>
                        <option value="Maskara">👁️ Maskara</option>
                        <option value="Göz Kalemi">✏️ Göz Kalemi</option>
                        <option value="Allık">🌸 Allık</option>
                        <option value="Far">🎨 Far</option>
                        <option value="Aydınlatıcı">✨ Aydınlatıcı</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Marka</label>
                    <input type="text" name="marka" value="<?= htmlspecialchars($_POST['marka'] ?? '') ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Fiyat (₺) <span class="required">*</span></label>
                    <input type="number" step="0.01" name="fiyat" value="<?= $_POST['fiyat'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok Adedi <span class="required">*</span></label>
                    <input type="number" name="stok" value="<?= $_POST['stok'] ?? '' ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Ürün Görseli</label>
                <input type="file" name="resim" id="resimInput" accept="image/jpeg,image/png,image/webp,image/gif">
                <small style="color: #888; display: block; margin-top: 5px;">Önerilen boyut: 500x500px (max 2MB)</small>
                <div class="image-preview" id="imagePreview">
                    <img id="previewImg" src="#" alt="Önizleme">
                </div>
            </div>
            
            <div class="form-group">
                <label>Ürün Açıklaması</label>
                <textarea name="aciklama" rows="5" placeholder="Ürün özellikleri, kullanım talimatı..."><?= htmlspecialchars($_POST['aciklama'] ?? '') ?></textarea>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-check"></i> Ürünü Kaydet
            </button>
        </form>
        
        <div class="back-link">
            <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Admin Paneline Dön</a>
        </div>
    </div>
</div>

<script>
    // Resim önizleme
    document.getElementById('resimInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const img = document.getElementById('previewImg');
        const file = e.target.files[0];
        
        if(file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                img.src = event.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
</script>

</body>
</html>