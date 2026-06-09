<header class="navbar">
    <div class="container">
        <div class="logo">
            <a href="index.php" style="text-decoration: none; color: inherit;">
                <h1>💄 <span>Makyaj</span> Dükkanı</h1>
            </a>
        </div>
        <nav class="nav-links">
            <a href="index.php">Ana Sayfa</a>
            <a href="urunler.php">Tüm Ürünler</a>
            <a href="urunler.php?filter=yeni">🆕 Yeni Gelenler</a>
            <a href="urunler.php?filter=indirim">🔥 İndirimdekiler</a>
            <a href="iletisim.php">📞 İletişim</a>
        </nav>
        <div class="nav-icons">
            <a href="sepet.php" class="cart-icon">
                <i class="fa-solid fa-bag-shopping"></i>
                <?php
                // Sepetteki ürün sayısını göster
                if(isset($_SESSION['kullanici_id'])){
                    global $pdo;
                    $say = $pdo->prepare("SELECT SUM(adet) FROM sepet WHERE kullanici_id = ?");
                    $say->execute([$_SESSION['kullanici_id']]);
                    $toplam_adet = $say->fetchColumn();
                    if($toplam_adet > 0){
                        echo '<span class="cart-count">'.$toplam_adet.'</span>';
                    }
                }
                ?>
            </a>
            
            <?php if(isset($_SESSION['kullanici_id'])): ?>
                <div class="user-menu">
                    <a href="profil.php"><i class="fa-regular fa-user"></i> <?= $_SESSION['kullanici_ad'] ?></a>
                    <a href="cikis.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Çıkış</a>
                </div>
            <?php else: ?>
                <a href="giris.php" class="login-btn-nav"><i class="fa-regular fa-user"></i> Giriş Yap</a>
                <a href="kayit.php" class="register-btn-nav">Kayıt Ol</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<style>
    .user-menu {
        display: flex;
        gap: 15px;
        align-items: center;
    }
    .login-btn-nav, .register-btn-nav {
        padding: 8px 16px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
    }
    .login-btn-nav {
        color: #1e1e1e;
        border: 1px solid #ddd;
    }
    .login-btn-nav:hover {
        border-color: #d44c6f;
        color: #d44c6f;
    }
    .register-btn-nav {
        background: #d44c6f;
        color: white;
    }
    .register-btn-nav:hover {
        background: #b83a5a;
        color: white;
    }
    .cart-icon {
        position: relative;
    }
    .cart-count {
        position: absolute;
        top: -8px;
        right: -12px;
        background: #d44c6f;
        color: white;
        font-size: 11px;
        font-weight: bold;
        padding: 2px 6px;
        border-radius: 20px;
    }
</style>