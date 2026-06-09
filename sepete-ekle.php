<?php
session_start();
include 'inc/baglanti.php';

// Eğer kullanıcı giriş yapmamışsa, giriş sayfasına yönlendir
if(!isset($_SESSION['kullanici_id'])){
    header("Location: giris.php?mesaj=lutfen_giris_yapin");
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];
$urun_id = $_GET['id'] ?? $_POST['urun_id'] ?? 0;
$adet = $_POST['adet'] ?? 1;

// Silme işlemi
if(isset($_GET['sil'])){
    $pdo->prepare("DELETE FROM sepet WHERE id = ? AND kullanici_id = ?")->execute([$_GET['sil'], $kullanici_id]);
    header("Location: sepet.php");
    exit;
}

// Ürün zaten sepette mi kontrol et
$sorgu = $pdo->prepare("SELECT * FROM sepet WHERE kullanici_id = ? AND urun_id = ?");
$sorgu->execute([$kullanici_id, $urun_id]);
$var = $sorgu->fetch();

if($var){
    $pdo->prepare("UPDATE sepet SET adet = adet + ? WHERE id = ?")->execute([$adet, $var['id']]);
} else {
    $pdo->prepare("INSERT INTO sepet (kullanici_id, urun_id, adet) VALUES (?,?,?)")->execute([$kullanici_id, $urun_id, $adet]);
}

// Sepete eklendi mesajıyla sepete yönlendir
header("Location: sepet.php?eklendi=1");
exit;
?>