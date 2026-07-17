<?php
// ============================================
// ANA SAYFA (INDEX)
// ============================================

// Sayfa değişkenlerini tanımla - header.php otomatik alır
$title = $ayar_row['site_adi'];
$desc = $ayar_row['site_desc'] ?? 'E-Ticaret Sitemiz';
$keywords = $ayar_row['site_keyword'] ?? 'e-ticaret, alışveriş';
$image = $url . '/images/logo.png';
$url_page = $url;

require_once('header.php');
require_once('js/secenekler.php');

$per_page = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;
$limit = 100;

try {
    $urunler = fetchAll("SELECT * FROM urunler ORDER BY urun_id DESC LIMIT $limit");
} catch (Exception $e) {
    $urunler = [];
}

$total_products = count($urunler);
$show_products = array_slice($urunler, $offset, $per_page);
$has_more = ($offset + $per_page) < $total_products;
?>

<!-- ===== MAIN CONTENT ===== -->
<main>
    <div class="container">
        
        <!-- ===== SLIDER ===== -->
        <?php
        try {
            $slaytlar = fetchAll("SELECT * FROM slaytlar ORDER BY id DESC LIMIT 5");
        } catch (Exception $e) {
            $slaytlar = [];
        }
        if(!empty($slaytlar)):
        ?>
        <div class="hero-slider">
            <div class="slider-wrapper">
                <?php foreach($slaytlar as $index => $slide): ?>
                    <div class="slide-item <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                        <a href="<?php echo $slide['slayt_url']; ?>" title="<?php echo $slide['slayt_aciklama']; ?>">
                            <img src="resimler/<?php echo $slide['slayt_resim']; ?>" alt="<?php echo $slide['slayt_aciklama']; ?>" loading="lazy">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="slider-btn slider-btn-prev" id="sliderPrev"><i class="fas fa-chevron-left"></i></button>
            <button class="slider-btn slider-btn-next" id="sliderNext"><i class="fas fa-chevron-right"></i></button>
            <div class="slider-dots">
                <?php for($i = 0; $i < count($slaytlar); $i++): ?>
                    <button class="slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" data-index="<?php echo $i; ?>"></button>
                <?php endfor; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===== PRODUCTS ===== -->
        <section class="section">
            <div class="section-header">
                <h2 class="section-title"><i class="fas fa-star"></i> Yeni Ürünler</h2>
                <a href="tum-urunler.html" class="section-link">
                    Tümünü Gör <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="products-grid" id="productsGrid">
                <?php if(!empty($show_products)): ?>
                <?php foreach($show_products as $urun): 
                    try {
                        $resim = fetch("SELECT * FROM urun_resimleri WHERE urun_id = ? AND resim_turu = 1", [$urun['urun_id']]);
                        $resim_url = $resim['resim_rul'] ?? '';
                    } catch (Exception $e) {
                        $resim_url = '';
                    }
                    $resim_yok = empty($resim_url);
                    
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
                        
                        <button class="btn-cart" onclick="addToCart(<?php echo $urun['urun_id']; ?>, this)" 
                                <?php echo !$stok_durumu ? 'disabled' : ''; ?>>
                            <i class="fas fa-shopping-bag"></i> 
                            <?php echo $stok_durumu ? 'Sepete Ekle' : 'Stokta Yok'; ?>
                        </button>
                    </div>
                </div>
                
                <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column:1/-1; text-align:center; padding:60px 0; color:var(--gray);">
                        <i class="fas fa-box-open" style="font-size:48px; display:block; margin-bottom:16px;"></i>
                        <p>Henüz ürün eklenmemiş.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if($has_more): ?>
            <div class="load-more-wrap">
                <button class="btn-load-more" id="loadMoreBtn" data-page="<?php echo $page + 1; ?>">
                    <i class="fas fa-chevron-down"></i> Daha Fazla Yükle
                </button>
            </div>
            <?php endif; ?>
            
            <div class="loader-spinner" id="loaderSpinner">
                <div class="spinner"></div>
                <p style="margin-top:12px; color:var(--gray); font-size:14px;">Ürünler yükleniyor...</p>
            </div>
        </section>
        
    </div>
</main>

<!-- ============================================ -->
<!-- JAVASCRIPT -->
<!-- ============================================ -->
<script>
// ===== SLIDER =====
(function() {
    const slides = document.querySelectorAll('.slide-item');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.getElementById('sliderPrev');
    const nextBtn = document.getElementById('sliderNext');
    let current = 0;
    let interval = null;
    
    if (slides.length > 1) {
        function goTo(index) {
            slides.forEach((s, i) => s.classList.toggle('active', i === index));
            dots.forEach((d, i) => d.classList.toggle('active', i === index));
            current = index;
        }
        
        function next() { goTo((current + 1) % slides.length); }
        
        function start() {
            clearInterval(interval);
            interval = setInterval(next, 5000);
        }
        
        dots.forEach((dot) => {
            dot.addEventListener('click', function() {
                clearInterval(interval);
                goTo(parseInt(this.dataset.index));
                start();
            });
        });
        
        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                clearInterval(interval);
                goTo((current - 1 + slides.length) % slides.length);
                start();
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                clearInterval(interval);
                next();
                start();
            });
        }
        
        const slider = document.querySelector('.hero-slider');
        if (slider) {
            slider.addEventListener('mouseenter', function() { clearInterval(interval); });
            slider.addEventListener('mouseleave', start);
        }
        
        start();
    }
})();

// ===== LOAD MORE =====
(function() {
    const loadBtn = document.getElementById('loadMoreBtn');
    const spinner = document.getElementById('loaderSpinner');
    const grid = document.getElementById('productsGrid');
    let loading = false;
    let page = loadBtn ? parseInt(loadBtn.dataset.page) : 1;
    
    function loadMore() {
        if (loading) return;
        loading = true;
        if (loadBtn) loadBtn.style.display = 'none';
        if (spinner) spinner.classList.add('active');
        
        fetch('ajax/load_products.php?page=' + page)
            .then(function(response) { return response.text(); })
            .then(function(html) {
                if (html.trim() === '') {
                    if (loadBtn) {
                        loadBtn.textContent = 'Tüm ürünler yüklendi';
                        loadBtn.style.display = 'block';
                        loadBtn.disabled = true;
                    }
                    if (spinner) spinner.classList.remove('active');
                    loading = false;
                    return;
                }
                
                grid.insertAdjacentHTML('beforeend', html);
                page++;
                if (loadBtn) {
                    loadBtn.dataset.page = page;
                    loadBtn.style.display = 'block';
                }
                if (spinner) spinner.classList.remove('active');
                loading = false;
            })
            .catch(function() {
                if (loadBtn) loadBtn.style.display = 'block';
                if (spinner) spinner.classList.remove('active');
                loading = false;
            });
    }
    
    if (loadBtn) {
        loadBtn.addEventListener('click', loadMore);
    }
    
    // Infinite scroll
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(function() {
            const scrollY = window.scrollY;
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight;
            
            if (scrollY + windowHeight >= documentHeight - 300) {
                if (loadBtn && loadBtn.style.display !== 'none' && !loadBtn.disabled) {
                    loadMore();
                }
            }
        }, 200);
    });
})();

// ===== ADD TO CART =====
function addToCart(productId, button) {
    if (button.disabled) return;
    
    const original = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ekleniyor...';
    
    fetch('ajax/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId })
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            button.innerHTML = '<i class="fas fa-check"></i> Eklendi!';
            button.style.background = '#2ecc71';
            
            const cartCount = document.getElementById('cartCount');
            if (cartCount) cartCount.textContent = data.cart_count || 0;
            
            showNotification('Ürün sepete eklendi!');
        } else {
            button.innerHTML = original;
            button.disabled = false;
            showNotification(data.message || 'Bir hata oluştu!', true);
        }
    })
    .catch(function() {
        button.innerHTML = original;
        button.disabled = false;
        showNotification('Bağlantı hatası!', true);
    });
    
    setTimeout(function() {
        if (button.innerHTML.includes('Eklendi!')) {
            button.innerHTML = '<i class="fas fa-shopping-bag"></i> Sepete Ekle';
            button.disabled = false;
            button.style.background = '';
        }
    }, 3000);
}

// ===== NOTIFICATION =====
function showNotification(message, isError) {
    const old = document.querySelector('.notification-toast');
    if (old) old.remove();
    
    const toast = document.createElement('div');
    toast.className = 'notification-toast';
    toast.innerHTML = '<i class="fas ' + (isError ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i> ' + message;
    toast.style.cssText = `
        position:fixed; bottom:30px; right:30px; z-index:99999;
        padding:14px 24px; border-radius:10px; color:#fff;
        font-weight:500; box-shadow:0 10px 40px rgba(0,0,0,0.15);
        background:${isError ? '#e74c3c' : '#2ecc71'};
        transform:translateY(100px); opacity:0;
        transition:all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        max-width:400px; width:100%; display:flex; align-items:center; gap:12px;
        font-family: 'Inter', sans-serif;
    `;
    
    document.body.appendChild(toast);
    
    requestAnimationFrame(function() {
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
    });
    
    setTimeout(function() {
        toast.style.transform = 'translateY(100px)';
        toast.style.opacity = '0';
        setTimeout(function() { if (toast.parentNode) toast.remove(); }, 400);
    }, 3000);
}
</script>

<?php require_once('footer.php'); ?>