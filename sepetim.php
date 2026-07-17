<?php
// ============================================
// SEPETİM - SESSION İLE UYUMLU
// ============================================

// ===== HATA AYIKLAMA =====
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== OTURUM BAŞLAT =====
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ===== KULLANICI KONTROLÜ =====
$uye_id = $_SESSION['uye_id'] ?? 0;

// ===== SAYFA BAŞLIĞI =====
$title = "Sepetim | Depocep.com";
$desc = "Alışveriş sepetiniz";
$keywords = "sepet, alışveriş, ürünler";

// ===== HEADER =====
require_once('header.php');
require_once('js/secenekler.php');

// ===== DÖVİZ KURU =====
$dolar_kur_js = ($para_birimi == "USD") ? $dolarkur : 1;

// ============================================
// SEPETİ SESSION'DAN OKU
// ============================================
$sepet_urunler = [];
$toplamUSD = 0;

if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $urun_id => $item){
        $urun_sorgu = $baglanti->prepare("SELECT * FROM urunler WHERE urun_id = ?");
        $urun_sorgu->execute([$urun_id]);
        $urun_row = $urun_sorgu->fetch(PDO::FETCH_ASSOC);
        
        if($urun_row){
            $resim_sorgu = $baglanti->prepare("SELECT * FROM urun_resimleri WHERE urun_id = ? AND resim_turu = ? LIMIT 1");
            $resim_sorgu->execute([$urun_id, '1']);
            $resim_row = $resim_sorgu->fetch(PDO::FETCH_ASSOC);
            
            $fiyat = $urun_row['indirimli_fiyat'] > 0 ? $urun_row['indirimli_fiyat'] : $urun_row['urun_fiyati'];
            $fiyatTL = ($para_birimi == "USD") ? $fiyat * $dolarkur : $fiyat;
            
            $sepet_urunler[] = [
                'sepet_id' => 'session_' . $urun_id,
                'urun_id' => $urun_id,
                'urun_adi' => $urun_row['urun_adi'],
                'adet' => $item['quantity'],
                's_fiyat' => $fiyat,
                'resim' => $resim_row['resim_rul'] ?? '',
                'slug' => $urun_row['slug'] ?? seo($urun_row['urun_adi']) . '-' . $urun_id,
                'stok' => $urun_row['stok_adet'] ?? 0
            ];
            
            $toplamUSD += $fiyat * $item['quantity'];
        }
    }
}

// Toplam TL
if($para_birimi == "USD"){
    $toplamTL = $toplamUSD * $dolarkur;
} else {
    $toplamTL = $toplamUSD;
}
?>

<!-- ============================================ -->
<!-- SAYFA İÇERİĞİ -->
<!-- ============================================ -->
<main class="main-content">
    <div class="container">
        
        <?php if(!empty($sepet_urunler)): ?>
        
        <!-- ===== SEPET HEADER ===== -->
        <div class="section-header">
            <h1 class="section-title">
                <i class="fas fa-shopping-bag"></i> Sepetim
                <?php if($uye_id == 0): ?>
                    <span style="font-size:13px; color:var(--gray); font-weight:400; margin-left:10px;">
                        <i class="fas fa-info-circle"></i> Misafir sepeti
                    </span>
                <?php endif; ?>
            </h1>
            <div class="cart-total-badge">
                <i class="fas fa-credit-card"></i> Toplam: 
                <strong><?php echo number_format($toplamTL, 2) . " ₺"; ?></strong>
            </div>
        </div>
        
        <!-- ===== GİRİŞ UYARISI (MİSAFİR İÇİN) ===== -->
        <?php if($uye_id == 0): ?>
        <div class="guest-warning">
            <i class="fas fa-exclamation-circle"></i>
            <span>Misafir olarak alışveriş yapıyorsunuz. 
                <a href="girisyap.php">Giriş yap</a> veya 
                <a href="uyelik_devam.php">kayıt ol</a> ile siparişlerinizi takip edebilirsiniz.
            </span>
        </div>
        <?php endif; ?>
        
        <!-- ===== SEPET TABLOSU ===== -->
        <div class="cart-table-wrapper">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Ürün</th>
                        <th>Ürün Adı</th>
                        <th>Adet</th>
                        <th>Tutar</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($sepet_urunler as $item):
                        $urun_id = $item['urun_id'];
                        $urun_adi = $item['urun_adi'];
                        $adet = $item['adet'];
                        $fiyat = $item['s_fiyat'];
                        $resim_rul = $item['resim'];
                        $slug = $item['slug'];
                        $stok = $item['stok'];
                        
                        if($para_birimi == "USD"){
                            $fiyatTL = $fiyat * $dolarkur;
                        } else {
                            $fiyatTL = $fiyat;
                        }
                    ?>
                    <tr data-id="<?php echo $urun_id; ?>">
                        <td>
                            <a href="<?php echo $slug; ?>" class="cart-product-image">
                                <?php if(!empty($resim_rul)): ?>
                                    <img src="resimler/<?php echo $resim_rul; ?>" alt="<?php echo $urun_adi; ?>">
                                <?php else: ?>
                                    <img src="images/resimyok.png" alt="Resim yok">
                                <?php endif; ?>
                            </a>
                        </td>
                        
                        <td>
                            <a href="<?php echo $slug; ?>" class="cart-product-name">
                                <?php echo $urun_adi; ?>
                            </a>
                        </td>
                        
                        <td>
                            <div class="qty-container">
                                <button class="qty-btn qty-minus" data-id="<?php echo $urun_id; ?>">
                                    <i class="fas fa-minus"></i>
                                </button>
                                
                                <input type="number" 
                                       min="1" 
                                       max="<?php echo $stok; ?>"
                                       class="qty-input" 
                                       data-id="<?php echo $urun_id; ?>"
                                       value="<?php echo $adet; ?>" 
                                       readonly />
                                
                                <button class="qty-btn qty-plus" 
                                        data-id="<?php echo $urun_id; ?>"
                                        data-stok="<?php echo $stok; ?>">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <?php if($stok < 5 && $stok > 0): ?>
                                <span class="stock-warning">Son <?php echo $stok; ?> ürün!</span>
                            <?php endif; ?>
                            <?php if($stok <= 0): ?>
                                <span class="stock-warning danger">Stokta yok!</span>
                            <?php endif; ?>
                        </td>
                        
                        <td class="cart-item-total">
                            <?php echo number_format($fiyatTL, 2); ?> ₺
                        </td>
                        
                        <td>
                            <button class="cart-delete-btn" data-id="<?php echo $urun_id; ?>">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- ===== SEPET İŞLEMLERİ ===== -->
        <div class="cart-actions">
            <button id="clear-cart" class="cart-action-btn danger">
                <i class="fas fa-trash"></i> Sepeti Temizle
            </button>
            <button id="checkout" class="cart-action-btn primary">
                <i class="fas fa-credit-card"></i> Alışverişi Tamamla
            </button>
        </div>
        
        <?php else: ?>
        
        <!-- ===== BOŞ SEPET ===== -->
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h2>Sepetiniz boş</h2>
            <p>Alışverişe başlamak için ürünlerimizi inceleyin.</p>
            <a href="index.php" class="btn-shop-now">
                <i class="fas fa-arrow-right"></i> Alışverişe Başla
            </a>
        </div>
        
        <?php endif; ?>
        
    </div>
</main>

<!-- ============================================ -->
<!-- CSS -->
<!-- ============================================ -->
<style>
.cart-table-wrapper {
    overflow-x: auto;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 4px;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    min-width: 600px;
}

.cart-table thead {
    background: var(--light-gray);
    border-bottom: 2px solid #e0e0e0;
}

.cart-table thead th {
    padding: 14px 18px;
    text-align: left;
    font-weight: 600;
    color: var(--dark);
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.cart-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: var(--transition);
}

.cart-table tbody tr:hover {
    background: var(--light-gray);
}

.cart-table tbody td {
    padding: 14px 18px;
    vertical-align: middle;
}

.cart-product-image {
    display: block;
    width: 70px;
    height: 70px;
    border-radius: var(--radius-sm);
    overflow: hidden;
    background: var(--light-gray);
    flex-shrink: 0;
}

.cart-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: var(--transition);
}

.cart-product-image:hover img {
    transform: scale(1.05);
}

.cart-product-name {
    color: var(--dark);
    font-weight: 500;
    transition: var(--transition);
    display: block;
    max-width: 250px;
}

.cart-product-name:hover {
    color: var(--secondary);
}

.qty-container {
    display: flex;
    align-items: center;
    gap: 6px;
}

.qty-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 50%;
    background: var(--secondary);
    color: var(--white);
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

.qty-btn:hover {
    background: var(--secondary-hover);
    transform: scale(1.05);
}

.qty-btn:active {
    transform: scale(0.95);
}

.qty-input {
    width: 44px;
    padding: 6px 4px;
    text-align: center;
    border: 2px solid #e0e0e0;
    border-radius: var(--radius-sm);
    font-size: 14px;
    font-weight: 600;
    background: var(--white);
    color: var(--dark);
    -moz-appearance: textfield;
}

.qty-input::-webkit-outer-spin-button,
.qty-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.stock-warning {
    display: block;
    font-size: 11px;
    color: var(--warning);
    margin-top: 4px;
    font-weight: 500;
}

.stock-warning.danger {
    color: var(--danger);
}

.cart-item-total {
    font-weight: 600;
    font-size: 15px;
    color: var(--dark);
}

.cart-total-badge {
    background: var(--secondary);
    color: var(--white);
    padding: 10px 24px;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 500;
    box-shadow: var(--shadow-orange-light);
}

.cart-total-badge strong {
    font-size: 20px;
}

.guest-warning {
    background: var(--secondary-bg);
    border: 1px solid var(--secondary-light);
    border-radius: var(--radius-sm);
    padding: 14px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--secondary-dark);
    font-size: 14px;
}

.guest-warning i {
    font-size: 18px;
}

.guest-warning a {
    color: var(--secondary);
    font-weight: 600;
    text-decoration: underline;
}

.guest-warning a:hover {
    color: var(--secondary-hover);
}

.cart-delete-btn {
    width: 36px;
    height: 36px;
    border: none;
    border-radius: 50%;
    background: transparent;
    color: var(--gray);
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.cart-delete-btn:hover {
    background: var(--danger);
    color: var(--white);
    transform: scale(1.1);
}

.cart-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 24px;
    gap: 16px;
    flex-wrap: wrap;
}

.cart-action-btn {
    padding: 14px 32px;
    border: none;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: inherit;
}

.cart-action-btn.primary {
    background: var(--secondary);
    color: var(--white);
    box-shadow: var(--shadow-orange-light);
}

.cart-action-btn.primary:hover {
    background: var(--secondary-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}

.cart-action-btn.danger {
    background: transparent;
    color: var(--gray);
    border: 2px solid #e0e0e0;
}

.cart-action-btn.danger:hover {
    background: var(--danger);
    color: var(--white);
    border-color: var(--danger);
    transform: translateY(-2px);
}

.empty-cart {
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.empty-cart-icon {
    font-size: 64px;
    color: var(--secondary);
    margin-bottom: 16px;
}

.empty-cart h2 {
    font-size: 24px;
    color: var(--dark);
    margin-bottom: 8px;
}

.empty-cart p {
    color: var(--gray);
    margin-bottom: 24px;
}

.btn-shop-now {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 40px;
    background: var(--secondary);
    color: var(--white);
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
}

.btn-shop-now:hover {
    background: var(--secondary-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}

.btn-shop-now i {
    transition: var(--transition);
}

.btn-shop-now:hover i {
    transform: translateX(4px);
}

@media (max-width: 768px) {
    .cart-table tbody td {
        padding: 10px 12px;
    }
    .cart-product-image {
        width: 50px;
        height: 50px;
    }
    .cart-product-name {
        max-width: 120px;
        font-size: 13px;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        font-size: 11px;
    }
    .qty-input {
        width: 36px;
        padding: 4px 2px;
        font-size: 12px;
    }
    .cart-total-badge {
        font-size: 13px;
        padding: 8px 16px;
    }
    .cart-total-badge strong {
        font-size: 16px;
    }
    .cart-actions {
        flex-direction: column;
        width: 100%;
    }
    .cart-action-btn {
        width: 100%;
        justify-content: center;
    }
    .guest-warning {
        font-size: 13px;
        padding: 12px 16px;
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    .cart-table-wrapper {
        padding: 2px;
    }
    .cart-table {
        font-size: 12px;
        min-width: 480px;
    }
    .cart-table thead th {
        padding: 10px 10px;
        font-size: 11px;
    }
    .cart-table tbody td {
        padding: 8px 10px;
    }
    .cart-product-image {
        width: 40px;
        height: 40px;
    }
    .cart-product-name {
        max-width: 80px;
        font-size: 12px;
    }
}
</style>

<!-- ============================================ -->
<!-- JAVASCRIPT -->
<!-- ============================================ -->
<script>
// Döviz kuru
window.dolarKur = <?php echo $dolar_kur_js; ?>;

// ===== TOPLAM GÜNCELLEME =====
function updateTotal(total) {
    var badge = document.querySelector('.cart-total-badge strong');
    if (badge) {
        badge.textContent = parseFloat(total).toFixed(2) + ' ₺';
    }
}

// ===== SEPET GÜNCELLEME =====
function updateCartItem(id, adet) {
    console.log('Güncelleniyor: ID=' + id + ', Adet=' + adet);
    
    var formData = new FormData();
    formData.append('command', 'update');
    formData.append('id', id);
    formData.append('adet', adet);
    formData.append('session', '1');
    
    fetch('sepet_guncelle.php', {
        method: 'POST',
        body: formData
    })
    .then(function(response) {
        return response.text();
    })
    .then(function(text) {
        console.log('Raw response:', text);
        if (!text || text.trim() === '') {
            alert('Sunucu hatası! Lütfen sayfayı yenileyin.');
            return;
        }
        try {
            var data = JSON.parse(text);
            if (data.success === false) {
                alert(data.message);
                var input = document.querySelector('.qty-input[data-id="' + id + '"]');
                if (input) {
                    input.value = parseInt(input.dataset.oldValue) || 1;
                }
                return;
            }
            if (data.success) {
                if (data.urun_fiyat !== undefined) {
                    var fiyatTL = parseFloat(data.urun_fiyat) * window.dolarKur;
                    var totalEl = document.querySelector('tr[data-id="' + id + '"] .cart-item-total');
                    if (totalEl) {
                        totalEl.textContent = fiyatTL.toFixed(2) + ' ₺';
                    }
                }
                if (data.toplam !== undefined) {
                    var toplamTL = parseFloat(data.toplam) * window.dolarKur;
                    updateTotal(toplamTL);
                }
            }
        } catch(e) {
            console.error('JSON parse hatası:', e);
            alert('Sunucu hatası! Lütfen sayfayı yenileyin.');
        }
    })
    .catch(function(error) {
        console.error('Fetch hatası:', error);
        alert('Bağlantı hatası!');
    });
}

// ===== ADET ARTTIR/AZALT =====
document.addEventListener('DOMContentLoaded', function() {
    
    var btns = document.querySelectorAll('.qty-btn');
    btns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var id = this.dataset.id;
            var input = document.querySelector('.qty-input[data-id="' + id + '"]');
            if (!input) return;
            var val = parseInt(input.value) || 1;
            var stok = parseInt(this.dataset.stok) || 9999;
            input.dataset.oldValue = val;
            if (this.classList.contains('qty-plus')) {
                if (val >= stok) {
                    alert('Stok sınırına ulaştınız! Maksimum ' + stok + ' adet.');
                    return;
                }
                val++;
            } else {
                if (val > 1) {
                    val--;
                } else {
                    return;
                }
            }
            input.value = val;
            updateCartItem(id, val);
        });
    });
    
    // ===== SEPETTEN SİL =====
    document.querySelectorAll('.cart-delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if (!confirm('Bu ürünü sepetten silmek istediğinize emin misiniz?')) return;
            var id = this.dataset.id;
            var row = document.querySelector('tr[data-id="' + id + '"]');
            var formData = new FormData();
            formData.append('command', 'delete');
            formData.append('id', id);
            formData.append('session', '1');
            fetch('sepet_guncelle.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    if (row) row.remove();
                    if (data.toplam !== undefined) {
                        var toplamTL = parseFloat(data.toplam) * window.dolarKur;
                        updateTotal(toplamTL);
                    }
                    if (data.toplam === 0 || data.toplam === '0') {
                        location.reload();
                    }
                }
            })
            .catch(function() {
                alert('Silme işlemi başarısız!');
            });
        });
    });
    
    // ===== TÜM ÜRÜNLERİ SİL =====
    document.getElementById('clear-cart')?.addEventListener('click', function(e) {
        e.preventDefault();
        if (!confirm('Tüm ürünler silinecek. Emin misiniz?')) return;
        var formData = new FormData();
        formData.append('command', 'clear');
        formData.append('session', '1');
        fetch('sepet_guncelle.php', {
            method: 'POST',
            body: formData
        })
        .then(function() {
            location.reload();
        })
        .catch(function() {
            location.reload();
        });
    });
    
    // ===== ALIŞVERİŞİ TAMAMLA =====
    document.getElementById('checkout')?.addEventListener('click', function(e) {
        e.preventDefault();
        <?php if($uye_id == 0): ?>
            if (confirm('Alışverişi tamamlamak için giriş yapmanız gerekiyor.')) {
                window.location = 'girisyap.php?redirect=sepetim.php';
            }
        <?php else: ?>
            window.location = 'siparis_tamamla.php';
        <?php endif; ?>
    });
});
</script>

<?php require_once('footer.php'); ?>