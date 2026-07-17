<?php
// ============================================
// SEPET GÜNCELLE - TEST EDİLMİŞ VERSİYON
// ============================================

session_start();
header('Content-Type: application/json; charset=utf-8');

// Hata raporlamayı KAPAT
error_reporting(0);

// Veritabanı bağlantısı
include("baglanti.php");

// ===== KULLANICI KONTROLÜ =====
$uye_id = 0;
if(isset($_SESSION['user_name'])){
    $kuladi = $_SESSION['user_name'];
    $stmt = $baglanti->prepare("SELECT uye_id FROM uyeler WHERE e_posta = ?");
    $stmt->bind_param("s", $kuladi);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if($user){
        $uye_id = $user["uye_id"];
    }
}

$command = isset($_POST['command']) ? $_POST['command'] : '';

// =============================================
// UPDATE - ADET GÜNCELLEME
// =============================================
if($command == 'update'){
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $adet = isset($_POST['adet']) ? max(1, intval($_POST['adet'])) : 1;
    
    // SESSION SEPETİ
    if(isset($_SESSION['cart']) && isset($_SESSION['cart'][$id])){
        
        // Ürün bilgilerini çek
        $urun = null;
        $stmt = $baglanti->prepare("SELECT stok_adet, urun_fiyati, indirimli_fiyat FROM urunler WHERE urun_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $urun = $result->fetch_assoc();
        
        if($urun){
            $stok = intval($urun['stok_adet']);
            
            if($adet > $stok){
                echo json_encode(['success' => false, 'message' => "Stokta yalnızca $stok adet var"]);
                exit;
            }
            
            $fiyat = ($urun['indirimli_fiyat'] > 0) ? $urun['indirimli_fiyat'] : $urun['urun_fiyati'];
            
            $_SESSION['cart'][$id]['quantity'] = $adet;
            $_SESSION['cart'][$id]['price'] = $fiyat;
            
            $toplam = 0;
            foreach($_SESSION['cart'] as $item){
                $toplam += $item['price'] * $item['quantity'];
            }
            
            echo json_encode([
                'success' => true,
                'urun_fiyat' => $fiyat * $adet,
                'toplam' => $toplam
            ]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Ürün bulunamadı']);
            exit;
        }
    }
    
    // VERİTABANI SEPETİ
    if($uye_id > 0){
        $stmt = $baglanti->prepare("SELECT * FROM sepet WHERE sepet_id=? AND user=?");
        $stmt->bind_param("ii", $id, $uye_id);
        $stmt->execute();
        $sepet = $stmt->get_result()->fetch_assoc();
        
        if($sepet){
            $urun_id = $sepet['urun_id'];
            $birim_fiyat = floatval($sepet['b_fiyat']);
            
            $stmt = $baglanti->prepare("SELECT stok_adet FROM urunler WHERE urun_id=?");
            $stmt->bind_param("i", $urun_id);
            $stmt->execute();
            $urun = $stmt->get_result()->fetch_assoc();
            $stok = intval($urun['stok_adet']);
            
            if($adet > $stok){
                echo json_encode(['success' => false, 'message' => "Stokta yalnızca $stok adet var"]);
                exit;
            }
            
            $tfiyat = $birim_fiyat * $adet;
            
            $stmt = $baglanti->prepare("UPDATE sepet SET adet=?, s_fiyat=? WHERE sepet_id=? AND user=?");
            $stmt->bind_param("idii", $adet, $tfiyat, $id, $uye_id);
            $stmt->execute();
            
            $stmt = $baglanti->prepare("SELECT SUM(s_fiyat) as toplam FROM sepet WHERE user=?");
            $stmt->bind_param("i", $uye_id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            
            echo json_encode([
                'success' => true,
                'urun_fiyat' => $tfiyat,
                'toplam' => floatval($row['toplam'] ?? 0)
            ]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Sepet ürünü bulunamadı']);
            exit;
        }
    }
    
    echo json_encode(['success' => false, 'message' => 'Kullanıcı veya sepet bulunamadı']);
    exit;
}

// =============================================
// DELETE - ÜRÜN SİL
// =============================================
if($command == 'delete'){
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if(isset($_SESSION['cart']) && isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
        
        $toplam = 0;
        foreach($_SESSION['cart'] as $item){
            $toplam += $item['price'] * $item['quantity'];
        }
        
        if(empty($_SESSION['cart'])){
            unset($_SESSION['cart']);
        }
        
        echo json_encode([
            'success' => true,
            'toplam' => $toplam
        ]);
        exit;
    }
    
    if($uye_id > 0){
        $stmt = $baglanti->prepare("DELETE FROM sepet WHERE sepet_id=? AND user=?");
        $stmt->bind_param("ii", $id, $uye_id);
        $stmt->execute();
        
        $stmt = $baglanti->prepare("SELECT SUM(s_fiyat) as toplam FROM sepet WHERE user=?");
        $stmt->bind_param("i", $uye_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'toplam' => floatval($row['toplam'] ?? 0)
        ]);
        exit;
    }
    
    echo json_encode(['success' => false, 'message' => 'Silinemedi']);
    exit;
}

// =============================================
// CLEAR - SEPETİ TEMİZLE
// =============================================
if($command == 'clear'){
    
    if(isset($_SESSION['cart'])){
        unset($_SESSION['cart']);
        echo json_encode(['success' => true, 'toplam' => 0]);
        exit;
    }
    
    if($uye_id > 0){
        $stmt = $baglanti->prepare("DELETE FROM sepet WHERE user=?");
        $stmt->bind_param("i", $uye_id);
        $stmt->execute();
        echo json_encode(['success' => true, 'toplam' => 0]);
        exit;
    }
    
    echo json_encode(['success' => false, 'message' => 'Temizlenemedi']);
    exit;
}

// Hiçbir komut gelmediyse
echo json_encode(['success' => false, 'message' => 'Geçersiz komut']);
?>