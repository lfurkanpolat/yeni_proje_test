<?php
// ============================================
// VERİTABANI BAĞLANTI DOSYASI (GÜVENLİ)
// ============================================

// Hata raporlamasını kapat (canlıda)
error_reporting(0);
ini_set('display_errors', 0);

// Veritabanı bilgileri
define('DB_HOST', 'localhost');
define('DB_USER', 'aaa');
define('DB_PASS', 'aaa');
define('DB_NAME', 'aaa');

// Veritabanı bağlantısı (PDO ile daha güvenli)
try {
    $baglanti = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    // Hata mesajını gizle, logla
    error_log("Veritabanı bağlantı hatası: " . $e->getMessage());
    die("Sistem bakımda, lütfen daha sonra tekrar deneyin.");
}

// Eski mysqli tarzı sorgular için yardımcı fonksiyon (geri uyumluluk)
function query($sql, $params = []) {
    global $baglanti;
    $stmt = $baglanti->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Tek satır çekmek için
function fetch($sql, $params = []) {
    return query($sql, $params)->fetch();
}

// Tüm satırları çekmek için
function fetchAll($sql, $params = []) {
    return query($sql, $params)->fetchAll();
}

// Son eklenen ID'yi almak için
function lastInsertId() {
    global $baglanti;
    return $baglanti->lastInsertId();
}
?>