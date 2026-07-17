<?php
// ============================================
// AJAX - SEPET SAYISI
// ============================================

session_start();
header('Content-Type: application/json');

// Hata raporlamayı kapat
error_reporting(0);

$cart_count = 0;

if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        if(isset($item['quantity'])){
            $cart_count += intval($item['quantity']);
        } else {
            $cart_count += 1;
        }
    }
}

echo json_encode([
    'count' => $cart_count,
    'success' => true
]);
?>