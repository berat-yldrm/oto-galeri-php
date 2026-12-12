<?php
session_start();
ob_start();

require_once __DIR__ . '/ayarlar.php';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Bağlantı Hatası: " . $e->getMessage();
    exit();
}
