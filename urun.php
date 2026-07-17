<?php
// ============================================
// ÜRÜN DETAY SAYFASI - FİYAT DÖNÜŞÜMÜ EKLENDİ
// ============================================

// ===== OTURUM BAŞLAT =====
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ===== URL'DEN SLUG'U AL =====
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if(empty($slug)){
    echo '<script>location.href="404.html";</script>';
    exit;
}

// ===== VERİTABANI BAĞLANTISI =====
require_once('baglanti.php');

// ===== ÜRÜN BİLGİLERİNİ ÇEK =====
$stmt = $baglanti->prepare("SELECT * FROM urunler WHERE slug = ?");
$stmt->execute([$slug]);
$urun = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$urun){
    echo '<script>location.href="404.html";</script>';
    exit;
}

// ============================================
// FİYAT DÖNÜŞÜMÜ (INDEX.PHP İLE AYNI)
// ============================================
$para_birimi = $ayar_row['para_birimi'] ?? 'TL';

if($para_birimi == "TL"){
    $normal_fiyat = (float)$urun['urun_fiyati'];
    $indirimli_fiyat = (float)$urun['indirimli_fiyat'];
} else {
    $normal_fiyat = round((float)$urun['urun_fiyati'] * $dolarkur, 2);
    $indirimli_fiyat = round((float)$urun['indirimli_fiyat'] * $dolarkur, 2);
}

$indirim_var = $indirimli_fiyat > 0;
$gosterim_fiyat = $indirim_var ? $indirimli_fiyat : $normal_fiyat;
$indirim_yuzde = $indirim_var ? ceil((($normal_fiyat - $indirimli_fiyat) / $normal_fiyat) * 100) : 0;

// ============================================
// SEPETE EKLEME İŞLEMİ
// ============================================
if(isset($_POST['gonder'])){
    
    $adet = isset($_POST['adet']) ? (int)$_POST['adet'] : 1;
    $renk = isset($_POST['renk']) ? $_POST['renk'] : '';
    
    $uye_id = $_SESSION['uye_id'] ?? 0;
    
    // Sepete kaydedilecek fiyat (DOLAR cinsinden - veritabanındaki orijinal)
    $urun_fiyat_dolar = $urun['indirimli_fiyat'] > 0 ? (float)$urun['indirimli_fiyat'] : (float)$urun['urun_fiyati'];
    
    if($uye_id > 0){
        // ===== GİRİŞ YAPMIŞ KULLANICI =====
        try {
            $check = $baglanti->prepare("SELECT * FROM sepet WHERE user = ? AND urun_id = ?");
            $check->execute([$uye_id, $urun['urun_id']]);
            $mevcut = $check->fetch(PDO::FETCH_ASSOC);
            
            if($mevcut){
                $yeni_adet = $mevcut['adet'] + $adet;
                $yeni_fiyat = $urun_fiyat_dolar * $yeni_adet;
                $update = $baglanti->prepare("UPDATE sepet SET adet = ?, s_fiyat = ? WHERE user = ? AND urun_id = ?");
                $update->execute([$yeni_adet, $yeni_fiyat, $uye_id, $urun['urun_id']]);
            } else {
                $insert = $baglanti->prepare("INSERT INTO sepet (stok_kodu, urun_adi, adet, b_fiyat, s_fiyat, user, urun_id, aciklama) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $insert->execute([
                    $urun['stok_kodu'],
                    $urun['urun_adi'],
                    $adet,
                    $urun_fiyat_dolar,
                    $urun_fiyat_dolar * $adet,
                    $uye_id,
                    $urun['urun_id'],
                    $renk
                ]);
            }
            echo '<script>location.href="sepetim.php";</script>';
            exit;
            
        } catch (Exception $e) {
            if(!isset($_SESSION['cart'])){
                $_SESSION['cart'] = [];
            }
            $_SESSION['cart'][$urun['urun_id']] = [
                'quantity' => $adet,
                'price' => $urun_fiyat_dolar,
                'name' => $urun['urun_adi']
            ];
            echo '<script>location.href="sepetim.php";</script>';
            exit;
        }
    } else {
        // ===== GİRİŞ YAPMAMIŞ KULLANICI =====
        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }
        
        if(isset($_SESSION['cart'][$urun['urun_id']])){
            $_SESSION['cart'][$urun['urun_id']]['quantity'] += $adet;
        } else {
            $_SESSION['cart'][$urun['urun_id']] = [
                'quantity' => $adet,
                'price' => $urun_fiyat_dolar,
                'name' => $urun['urun_adi']
            ];
        }
        
        echo '<script>location.href="sepetim.php";</script>';
        exit;
    }
}

// ============================================
// ÜRÜN RESMİ
// ============================================
$resim_stmt = $baglanti->prepare("SELECT resim_rul FROM urun_resimleri WHERE urun_id = ? AND resim_turu = '0' LIMIT 1");
$resim_stmt->execute([$urun['urun_id']]);
$resim = $resim_stmt->fetch(PDO::FETCH_ASSOC);

// ============================================
// KATEGORİ BİLGİSİ
// ============================================
$kategori_stmt = $baglanti->prepare("SELECT * FROM menu WHERE id = ?");
$kategori_stmt->execute([$urun['kategori']]);
$kategori = $kategori_stmt->fetch(PDO::FETCH_ASSOC);

// ============================================
// MARKA BİLGİSİ
// ============================================
$brand_stmt = $baglanti->prepare("SELECT * FROM brand WHERE id = ?");
$brand_stmt->execute([$urun['brandId']]);
$brand = $brand_stmt->fetch(PDO::FETCH_ASSOC);

// ============================================
// BENZER ÜRÜNLER
// ============================================
$benzer_stmt = $baglanti->prepare("SELECT * FROM urunler WHERE kategori = ? AND urun_id != ? ORDER BY urun_id DESC LIMIT 6");
$benzer_stmt->execute([$urun['kategori'], $urun['urun_id']]);
$benzer_urunler = $benzer_stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================
// ÜRÜN ÖZELLİKLERİ
// ============================================
$ozellik_stmt = $baglanti->prepare("SELECT * FROM ozellik WHERE urun = ? AND ust_id = '0' AND adet > 0");
$ozellik_stmt->execute([$urun['urun_id']]);
$ozellikler = $ozellik_stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================
// SAYFA BAŞLIĞI VE META
// ============================================
$title = $urun['urun_adi'] . ' | ' . ($ayar_row['site_adi'] ?? 'Depocep.com');
$desc = strip_tags(mb_substr($urun['urun_detay'] ?? '', 0, 160, 'UTF-8'));
$keywords = $urun['urun_adi'] . ', ürün, alışveriş';
$image = $resim ? $url . '/resimler/' . $resim['resim_rul'] : $url . '/images/logo.png';
$url_page = $geldigi_yer;

// ===== HEADER =====
require_once('header.php');
require_once('js/secenekler.php');
?>

<!-- ============================================ -->
<!-- SAYFA İÇERİĞİ -->
<!-- ============================================ -->
<main class="main-content">
    <div class="container">
        
        <div class="breadcrumb">
            <a href="<?php echo $url; ?>"><i class="fas fa-home"></i> Anasayfa</a>
            <i class="fas fa-chevron-right"></i>
            <?php if($kategori): ?>
                <a href="category/<?php echo seo($kategori['menu']); ?>/<?php echo $kategori['id']; ?>"><?php echo $kategori['menu']; ?></a>
                <i class="fas fa-chevron-right"></i>
            <?php endif; ?>
            <span><?php echo htmlspecialchars($urun['urun_adi'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        
        <div class="product-detail-grid">
            
            <div class="product-detail-image">
                <?php if($resim && !empty($resim['resim_rul'])): ?>
                    <img src="resimler/<?php echo $resim['resim_rul']; ?>" alt="<?php echo htmlspecialchars($urun['urun_adi'], ENT_QUOTES, 'UTF-8'); ?>" class="product-main-img">
                <?php else: ?>
                    <img src="images/resimyok.png" alt="Resim yok" class="product-main-img">
                <?php endif; ?>
            </div>
            
            <div class="product-detail-info">
                <h1 class="product-title"><?php echo htmlspecialchars($urun['urun_adi'], ENT_QUOTES, 'UTF-8'); ?></h1>
                
                <?php if($brand): ?>
                <div class="product-brand">
                    <span>Marka:</span> <?php echo htmlspecialchars($brand['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <?php endif; ?>
                
                <!-- ===== FİYAT GÖSTERİMİ (DÖNÜŞÜMLÜ) ===== -->
                <div class="product-price-box">
                    <?php if($indirim_var): ?>
                        <span class="price-old"><?php echo number_format($normal_fiyat, 2); ?> TL</span>
                        <span class="price-discount">-%<?php echo $indirim_yuzde; ?></span>
                        <div class="price-current"><?php echo number_format($gosterim_fiyat, 2); ?> TL</div>
                    <?php else: ?>
                        <div class="price-current"><?php echo number_format($gosterim_fiyat, 2); ?> TL</div>
                    <?php endif; ?>
                    
                    <?php if($gosterim_fiyat >= ($ucretsiz_kargo_limit ?? 500)): ?>
                        <span style="display:inline-block; background:#2ecc71; color:#fff; padding:4px 14px; border-radius:30px; font-size:12px; font-weight:600; margin-top:5px;">
                            <i class="fas fa-truck"></i> Kargo Ücretsiz
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="product-stock <?php echo ($urun['stok_adet'] ?? 0) > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                    <i class="fas fa-circle"></i> <?php echo ($urun['stok_adet'] ?? 0) > 0 ? 'Stokta var' : 'Stokta yok'; ?>
                </div>
                
                <?php if(!empty($urun['stok_kodu'])): ?>
                <div class="product-sku">Stok Kodu: <?php echo htmlspecialchars($urun['stok_kodu'], ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" class="add-to-cart-form">
                    <div class="qty-selector">
                        <button type="button" onclick="changeQty(-1)">-</button>
                        <input type="number" name="adet" id="qtyInput" value="1" min="1" max="99" readonly>
                        <button type="button" onclick="changeQty(1)">+</button>
                    </div>
                    
                    <?php if(!empty($ozellikler)): ?>
                    <div class="form-group">
                        <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">Seçenek:</label>
                        <select name="renk" class="form-input">
                            <?php foreach($ozellikler as $ozellik): ?>
                                <option value="<?php echo htmlspecialchars($ozellik['ozellik'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($ozellik['ozellik'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <button type="submit" name="gonder" value="1" class="btn-add-to-cart" <?php echo ($urun['stok_adet'] ?? 0) < 1 ? 'disabled' : ''; ?>>
                        <i class="fas fa-shopping-bag"></i> <?php echo ($urun['stok_adet'] ?? 0) > 0 ? 'Sepete Ekle' : 'Stokta Yok'; ?>
                    </button>
                </form>
            </div>
        </div>
        
        <?php if(!empty($urun['urun_detay'])): ?>
        <div class="product-description-box">
            <h3>Ürün Açıklaması</h3>
            <div class="product-description-content">
                <?php echo nl2br(htmlspecialchars($urun['urun_detay'], ENT_QUOTES, 'UTF-8')); ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if(!empty($benzer_urunler)): ?>
        <div class="similar-products">
            <h3>Benzer Ürünler</h3>
            <div class="similar-products-grid">
                <?php foreach($benzer_urunler as $benzer):
                    $benzer_resim_stmt = $baglanti->prepare("SELECT resim_rul FROM urun_resimleri WHERE urun_id = ? AND resim_turu = '0' LIMIT 1");
                    $benzer_resim_stmt->execute([$benzer['urun_id']]);
                    $benzer_resim = $benzer_resim_stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Benzer ürün fiyatı da dönüştürülmeli
                    if($para_birimi == "TL"){
                        $benzer_fiyat = (float)$benzer['urun_fiyati'];
                    } else {
                        $benzer_fiyat = round((float)$benzer['urun_fiyati'] * $dolarkur, 2);
                    }
                ?>
                <a href="<?php echo $benzer['slug']; ?>" class="similar-product-card">
                    <div class="similar-image">
                        <?php if($benzer_resim && !empty($benzer_resim['resim_rul'])): ?>
                            <img src="resimler/<?php echo $benzer_resim['resim_rul']; ?>" alt="<?php echo htmlspecialchars($benzer['urun_adi'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php else: ?>
                            <img src="images/resimyok.png" alt="Resim yok">
                        <?php endif; ?>
                    </div>
                    <div class="similar-info">
                        <h4><?php echo htmlspecialchars($benzer['urun_adi'], ENT_QUOTES, 'UTF-8'); ?></h4>
                        <div class="similar-price"><?php echo number_format($benzer_fiyat, 2); ?> TL</div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
</main>

<style>
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 0;
    font-size: 13px;
    color: #888;
    flex-wrap: wrap;
}
.breadcrumb a { color: #888; text-decoration: none; transition: all 0.3s; }
.breadcrumb a:hover { color: #f97316; }
.breadcrumb i { font-size: 10px; }
.breadcrumb span { color: #333; font-weight: 500; }

.product-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}
.product-detail-image {
    background: #f5f5f5;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 400px;
}
.product-main-img { max-width: 100%; max-height: 400px; object-fit: contain; }
.product-detail-info { display: flex; flex-direction: column; gap: 15px; }
.product-title { font-size: 24px; font-weight: 700; color: #1a1a1a; }
.product-brand { font-size: 14px; color: #888; }
.product-brand span { color: #333; font-weight: 500; }
.product-price-box { background: #f5f5f5; padding: 15px 20px; border-radius: 8px; }
.price-old { font-size: 16px; color: #888; text-decoration: line-through; margin-right: 10px; }
.price-discount { background: #e74c3c; color: #fff; padding: 2px 10px; border-radius: 30px; font-size: 13px; font-weight: 700; }
.price-current { font-size: 28px; font-weight: 700; color: #1a1a1a; margin-top: 5px; }
.product-stock { font-size: 14px; font-weight: 500; }
.product-stock.in-stock { color: #2ecc71; }
.product-stock.out-of-stock { color: #e74c3c; }
.product-stock i { font-size: 10px; margin-right: 6px; }
.product-sku { font-size: 13px; color: #888; }

.qty-selector { display: flex; align-items: center; gap: 10px; margin: 10px 0; }
.qty-selector button { width: 40px; height: 40px; border: 2px solid #e0e0e0; border-radius: 50%; background: #fff; font-size: 18px; cursor: pointer; transition: all 0.3s; }
.qty-selector button:hover { border-color: #f97316; color: #f97316; }
.qty-selector input { width: 60px; text-align: center; border: 2px solid #e0e0e0; border-radius: 8px; padding: 10px; font-size: 16px; font-weight: 600; }

.form-group { margin-bottom: 15px; }
.form-input { width: 100%; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px; transition: all 0.3s; font-family: inherit; background: #fff; }
.form-input:focus { border-color: #f97316; box-shadow: 0 0 0 4px rgba(249,115,22,0.1); outline: none; }

.btn-add-to-cart { width: 100%; padding: 14px; background: #f97316; color: #fff; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-top: 10px; }
.btn-add-to-cart:hover:not(:disabled) { background: #ea580c; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(249,115,22,0.3); }
.btn-add-to-cart:disabled { background: #e0e0e0; color: #999; cursor: not-allowed; }

.product-description-box { background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
.product-description-box h3 { font-size: 18px; font-weight: 700; margin-bottom: 15px; }
.product-description-content { line-height: 1.8; color: #333; }

.similar-products h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; }
.similar-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
.similar-product-card { background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #f0f0f0; transition: all 0.3s; text-decoration: none; color: inherit; }
.similar-product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
.similar-image { height: 160px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; padding: 15px; }
.similar-image img { max-width: 100%; max-height: 100%; object-fit: contain; }
.similar-info { padding: 12px 15px; }
.similar-info h4 { font-size: 13px; font-weight: 500; color: #333; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 38px; }
.similar-price { font-size: 15px; font-weight: 700; color: #f97316; margin-top: 4px; }

@media (max-width: 768px) {
    .product-detail-grid { grid-template-columns: 1fr; gap: 20px; padding: 20px; }
    .product-title { font-size: 20px; }
    .price-current { font-size: 22px; }
    .similar-products-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>

<script>
function changeQty(delta) {
    var input = document.getElementById('qtyInput');
    var current = parseInt(input.value) || 1;
    var newVal = current + delta;
    if (newVal < 1) newVal = 1;
    if (newVal > 99) newVal = 99;
    input.value = newVal;
}
</script>

<?php require_once('footer.php'); ?>