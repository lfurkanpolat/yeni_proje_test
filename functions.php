<?php
// ============================================
// FONKSİYON DOSYASI (header1.php'den ayrıldı)
// ============================================

// SEO Uyumlu URL
function seo($s) {
    $tr = array('ş','Ş','ı','I','İ','ğ','Ğ','ü','Ü','ö','Ö','Ç','ç','(',')','/',':',',','+','*','&','%','#','!','?','=');
    $eng = array('s','s','i','i','i','g','g','u','u','o','o','c','c','','','-','-','','','x','ve','','','','','');
    $s = str_replace($tr, $eng, $s);
    $s = strtolower($s);
    $s = preg_replace('/\s+/', '-', $s);
    $s = preg_replace('/-+/', '-', $s);
    $s = trim($s, '-');
    return $s;
}

// Fiyat formatı (TL)
function fiyatFormat($tutar) {
    return number_format($tutar, 2, ',', '.') . ' ₺';
}

// Metin kısaltma
function titleKisalt($metin, $uzunluk = 49) {
    if (mb_strlen($metin, 'UTF-8') > $uzunluk) {
        return mb_substr($metin, 0, $uzunluk, 'UTF-8') . '...';
    }
    return $metin;
}

// Açıklama kısaltma
function descKisalt($metin, $uzunluk = 172) {
    $temiz = strip_tags($metin);
    if (mb_strlen($temiz, 'UTF-8') > $uzunluk) {
        return mb_substr($temiz, 0, $uzunluk, 'UTF-8') . '...';
    }
    return $temiz;
}

// Döviz kuru çek (TCMB)
function getDolarKuru() {
    try {
        $url = 'https://www.tcmb.gov.tr/kurlar/today.xml';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $xml = curl_exec($ch);
        curl_close($ch);
        
        if ($xml) {
            $xmlObj = simplexml_load_string($xml);
            foreach ($xmlObj->Currency as $kur) {
                if ($kur['CurrencyCode'] == 'USD') {
                    return round((float)$kur->ForexSelling * 1.10, 2);
                }
            }
        }
    } catch(Exception $e) {
        error_log("Döviz kuru çekilemedi: " . $e->getMessage());
    }
    return 35.00; // Varsayılan kur
}

// Güvenli input temizleme
function guvenliInput($veri) {
    if (is_array($veri)) {
        return array_map('guvenliInput', $veri);
    }
    $veri = trim($veri);
    $veri = strip_tags($veri);
    $veri = htmlspecialchars($veri, ENT_QUOTES, 'UTF-8');
    return $veri;
}

// Mobil kontrol
function isMobile() {
    return preg_match('/mobile|android|iphone|ipad|ipod|blackberry|windows phone/i', $_SERVER['HTTP_USER_AGENT']);
}

// Renk hex'den rgb'ye
function hex2rgb($hex) {
    $hex = str_replace('#', '', $hex);
    if (strlen($hex) == 3) {
        $r = hexdec(substr($hex,0,1).substr($hex,0,1));
        $g = hexdec(substr($hex,1,1).substr($hex,1,1));
        $b = hexdec(substr($hex,2,1).substr($hex,2,1));
    } else {
        $r = hexdec(substr($hex,0,2));
        $g = hexdec(substr($hex,2,2));
        $b = hexdec(substr($hex,4,2));
    }
    return "$r, $g, $b";
}

// Ürün indirim yüzdesi hesapla
function indirimYuzdesi($normal, $indirimli) {
    if ($normal <= 0 || $indirimli <= 0) return 0;
    $fark = $normal - $indirimli;
    return ceil(($fark / $normal) * 100);
}

// Sepete ekle butonu render
function sepeteEkleButon($urun_id, $stok = true) {
    if (!$stok) {
        return '<button class="btn-stok-yok" disabled><i class="fas fa-times"></i> Stokta Yok</button>';
    }
    return '<button class="btn-sepete-ekle" onclick="sepeteEkle(' . $urun_id . ')">
                <i class="fas fa-shopping-cart"></i> Sepete Ekle
            </button>';
}

// Yıldız puan render
function yildizGoster($puan, $yorumSayisi = 0) {
    $html = '<div class="yildiz-container">';
    $tamYildiz = floor($puan);
    $yarimYildiz = ($puan - $tamYildiz) >= 0.5 ? 1 : 0;
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $tamYildiz) {
            $html .= '<span class="yildiz yildiz-dolu">★</span>';
        } elseif ($i == $tamYildiz + 1 && $yarimYildiz) {
            $html .= '<span class="yildiz yildiz-yarim">★</span>';
        } else {
            $html .= '<span class="yildiz yildiz-bos">★</span>';
        }
    }
    
    if ($yorumSayisi > 0) {
        $html .= '<span class="yorum-sayisi">(' . $yorumSayisi . ')</span>';
    }
    $html .= '</div>';
    return $html;
}
?>