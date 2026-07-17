<?php
// ============================================
// LOAD PRODUCTS - AJAX INFINITE SCROLL
// TAMAMEN CLASS TABANLI - INLINE STYLE YOK
// ============================================

session_start();
header('Content-Type: text/html');

require_once('../baglanti.php');
require_once('../functions.php');

// Site ayarlarını çek
$ayar_row = fetch("SELECT * FROM ayarlar WHERE ayar_id = 1");
$para_birimi = $ayar_row['para_birimi'] ?? 'TL';
$dolarkur = getDolarKuru();
$ucretsiz_kargo_limit = $ayar_row['ucretsiz_kargo_limit'] ?? 500;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;
$limit = 100;

// Ürünleri çek
$urunler = fetchAll("SELECT * FROM urunler ORDER BY urun_id DESC LIMIT $limit");
$show_products = array_slice($urunler, $offset, $per_page);

if (empty($show_products)) {
    exit;
}

foreach($show_products as $urun):
    // Ürün resmi
    try {
        $resim = fetch("SELECT * FROM urun_resimleri WHERE urun_id = ? AND resim_turu = 1", [$urun['urun_id']]);
        $resim_url = $resim['resim_rul'] ?? '';
    } catch (Exception $e) {
        $resim_url = '';
    }
    $resim_yok = empty($resim_url);
    
    // Fiyat
    $normal_fiyat = $urun['urun_fiyati'];
    $indirimli_fiyat = $urun['indirimli_fiyat'];
    $indirim_var = $indirimli_fiyat > 0;
    $indirim_yuzde = $indirim_var ? indirimYuzdesi($normal_fiyat, $indirimli_fiyat) : 0;
    
    if($para_birimi != 'TL') {
        $normal_fiyat = round($normal_fiyat * $dolarkur, 2);
        $indirimli_fiyat = $indirim_var ? round($indirimli_fiyat * $dolarkur, 2) : 0;
    }
    
    $gosterim_fiyat = $indirim_var ? $indirimli_fiyat : $normal_fiyat;
    $gosterim_eski = $indirim_var ? $normal_fiyat : 0;
    
    $urun_slug = $urun['slug'] ?? seo($urun['urun_adi']) . '-' . $urun['urun_id'] . '-urunu';
    $urun_url = $urun['slug'] ?? $urun_slug;
    
    $stok_durumu = isset($urun['stok']) ? (int)$urun['stok'] > 0 : true;
    
    // Puan
    try {
        $puan_data = fetch("SELECT AVG(commentRating) as ortalama, COUNT(commentID) as sayi FROM comments WHERE productID = ?", [$urun['urun_id']]);
        $puan = round($puan_data['ortalama'] ?? 0);
        $yorum_sayisi = $puan_data['sayi'] ?? 0;
    } catch (Exception $e) {
        $puan = 0;
        $yorum_sayisi = 0;
    }
    
    $kargo_ucretsiz = ($gosterim_fiyat >= ($ucretsiz_kargo_limit ?? 500));
?>
<div class="product-card">
    <div class="product-badges">
        <?php if($indirim_var && $indirim_yuzde > 0): ?>
            <span class="badge badge-discount">-%<?php echo $indirim_yuzde; ?></span>
        <?php endif; ?>
        <?php if($kargo_ucretsiz): ?>
            <span class="badge badge-free">Kargo Ücretsiz</span>
        <?php endif; ?>
    </div>
    
    <?php if(!$stok_durumu): ?>
        <span class="badge-stock out">Stokta Yok</span>
    <?php endif; ?>
    
    <a href="<?php echo $urun_url; ?>" class="product-image-wrap">
        <?php if($resim_yok): ?>
            <img src="images/resimyok.png" alt="<?php echo $urun['urun_adi']; ?>" loading="lazy">
        <?php else: ?>
            <img src="resimler/<?php echo $resim_url; ?>" alt="<?php echo $urun['urun_adi']; ?>" loading="lazy">
        <?php endif; ?>
    </a>
    
    <div class="product-info">
        <a href="<?php echo $urun_url; ?>" class="product-name">
            <?php echo titleKisalt($urun['urun_adi']); ?>
        </a>
        
        <?php if($yorum_sayisi > 0): ?>
        <div class="product-rating">
            <?php 
            $tam = floor($puan);
            for($i = 1; $i <= 5; $i++):
                if($i <= $tam): ?>
                    <span class="star filled">★</span>
                <?php else: ?>
                    <span class="star">★</span>
                <?php endif; 
            endfor; ?>
            <span class="rating-count">(<?php echo $yorum_sayisi; ?>)</span>
        </div>
        <?php endif; ?>
        
        <div class="product-price">
            <?php if($indirim_var): ?>
                <span class="price-old"><?php echo fiyatFormat($gosterim_eski); ?></span>
            <?php endif; ?>
            <span class="price-current"><?php echo fiyatFormat($gosterim_fiyat); ?></span>
        </div>
        
        <!-- TAMAMEN CLASS TABANLI - INLINE STYLE YOK -->
        <button class="btn-cart" onclick="addToCart(<?php echo $urun['urun_id']; ?>, this)" 
                <?php echo !$stok_durumu ? 'disabled' : ''; ?>>
            <i class="fas fa-shopping-bag"></i> 
            <?php echo $stok_durumu ? 'Sepete Ekle' : 'Stokta Yok'; ?>
        </button>
    </div>
</div>
<?php endforeach; ?>