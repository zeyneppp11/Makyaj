<?php

/*
$host = 'sql108.infinityfree.com'; // MySQL Host Name buraya
$db = 'if0_42031363_makyaj_db';    // MySQL DB Name buraya
$user = 'if0_42031363';            // MySQL User Name buraya
$pass = 'nuogmIwPSK8OcJK';         // MySQL Password buraya

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Bağlantı hatası: " . $e->getMessage());
}
  */
$host = 'localhost';               // GoogieHost için localhost kalmalı
$db = 'rjwxlrsx_makyaj';           // Yeni Veritabanı Adı
$user = 'rjwxlrsx_makyaj';         // Yeni Kullanıcı Adı
$pass = 'vUy5BDwM0QTKFZ3dyUQM';    // Yeni Şifre

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Bağlantı hatası: " . $e->getMessage());
}
?>

