<?php
// ============================================
// SEPETE EKLE - AJAX
// ============================================

session_start();
header('Content-Type: application/json');

require_once('../baglanti.php');
require_once('../functions.php');

// JSON verisini al
$input = json_decode(file_get_contents('php://input'), true);
$product_id = $input['product_id'] ?? 0;

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz ürün']);
    exit;
}

// Ürünü kontrol et
$urun = fetch("SELECT * FROM urunler WHERE urun_id = ?", [$product_id]);
if (!$urun) {
    echo json_encode(['success' => false, 'message' => 'Ürün bulunamadı']);
    exit;
}

// Kullanıcı kontrolü
$uye_id = $_SESSION['user_id'] ?? 0;

// Sepet session'ı oluştur (misafir için)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Sepete ekle veya miktarı artır
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['quantity']++;
} else {
    $_SESSION['cart'][$product_id] = [
        'id' => $urun['urun_id'],
        'name' => $urun['urun_adi'],
        'price' => $urun['indirimli_fiyat'] > 0 ? $urun['indirimli_fiyat'] : $urun['urun_fiyati'],
        'image' => '',
        'quantity' => 1
    ];
}

// Sepet toplamı
$cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));

echo json_encode([
    'success' => true,
    'message' => 'Ürün sepete eklendi',
    'cart_count' => $cart_count
]);
?>