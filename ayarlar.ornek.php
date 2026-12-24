<?php
$host = "localhost";
$dbname = "VERITABANI_ADI";
$kullanici = "KULLANICI_ADI";
$sifre = "SIFRE";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $kullanici, $sifre);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}