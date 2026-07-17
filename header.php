<?php
// ============================================
// HEADER - SESSION KONTROLLÜ
// ============================================

// ===== SESSION KONTROLLÜ BAŞLAT =====
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ===== VERİTABANI VE FONKSİYONLAR =====
require_once('functions.php');
require_once('baglanti.php');

// ===== SİTE AYARLARI =====
$ayar_row = fetch("SELECT * FROM ayarlar WHERE ayar_id = 1");
$url = $ayar_row['site_url'];
$port = $ayar_row['port'] ?? 'https';
$site_adi = $ayar_row['site_adi'];
$para_birimi = $ayar_row['para_birimi'] ?? 'TL';

// ===== RENK AYARLARI =====
$renk_kodu = $ayar_row['google'];
$renk_parcala = explode(',', $renk_kodu);
$background_code = $renk_parcala[0] ?? '2c3e50';
$hover_code = str_replace(' ', '', $renk_parcala[1] ?? 'e74c3c');

// ===== DÖVİZ KURU =====
$dolarkur = getDolarKuru();

// ===== KULLANICI OTURUMU =====
$user_name_row = null;
$is_logged_in = false;
if (isset($_SESSION['user_name'])) {
    $kuladi = $_SESSION['user_name'];
    $user_name_row = fetch("SELECT * FROM uyeler WHERE e_posta = ?", [$kuladi]);
    if($user_name_row){
        $is_logged_in = true;
    }
}

// ===== SAYFA URL =====
$geldigi_yer = $port . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// ===== MENÜ VE MANSET =====
$menu_kategorileri = fetchAll("SELECT * FROM menu WHERE ustid = 0 ORDER BY id LIMIT 7");
$alt_kategoriler = fetchAll("SELECT * FROM menu WHERE ustid != 0 ORDER BY id");
$manset_yazilari = array_map('trim', explode(',', $ayar_row['tema_tercihi'] ?? ''));

// ============================================
// DİNAMİK TITLE/META
// ============================================
$page_title = $title ?? $ayar_row['site_adi'];
$page_desc = $desc ?? $ayar_row['site_desc'] ?? 'E-Ticaret Sitemiz';
$page_keywords = $keywords ?? $ayar_row['site_keyword'] ?? 'e-ticaret, alışveriş';
$page_image = $image ?? $url . '/images/logo.png';
$page_url = $url ?? $geldigi_yer;

// ===== KULLANICI ID =====
$uye_id = $_SESSION['user_id'] ?? 0;

// ===== KARGO LİMİTİ =====
$ucretsiz_kargo_limit = $ucretsiz_kargo_limit ?? 500;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo htmlspecialchars($page_url); ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($page_url); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($page_image); ?>">
    <meta property="og:site_name" content="<?php echo $site_adi; ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_desc); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($page_image); ?>">
    
    <!-- Favicon -->
    <link rel="icon" href="images/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    
    <!-- Google Tag Manager -->
    <script>
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TKGVH54B');
    </script>
    
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-1016160785"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'AW-1016160785');
    </script>
    
    <style>
        :root {
            --primary-color: #<?php echo $background_code; ?>;
            --secondary-color: #<?php echo $hover_code; ?>;
            --primary-rgb: <?php echo hex2rgb($background_code); ?>;
            --secondary-rgb: <?php echo hex2rgb($hover_code); ?>;
        }
    </style>
</head>
<body>

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TKGVH54B" height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>

<!-- ===== MAIN HEADER ===== -->
<header class="main-header">
    <div class="container">
        <div class="header-flex">
            <div class="logo-area">
                <a href="<?php echo $url; ?>" title="<?php echo $site_adi; ?>">
                    <img src="<?php echo $url; ?>/images/logo.png" alt="<?php echo $site_adi; ?>" class="logo-img">
                </a>
            </div>
            
            <div class="search-area">
                <form action="arama" method="GET" class="search-form">
                    <input type="text" name="q" class="search-input" placeholder="Aradığınız ürünü yazın..." autocomplete="off">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            
            <div class="header-actions">
                <!-- HESABIM BUTONU -->
                <div class="header-action-btn" onclick="window.location.href='<?php echo $is_logged_in ? 'profilim.php' : 'girisyap.php'; ?>'">
                    <i class="fas fa-user"></i>
                    <span><?php echo $is_logged_in ? 'Hesabım' : 'Giriş Yap'; ?></span>
                </div>
                
                <!-- SEPET BUTONU -->
                <div class="header-action-btn" onclick="window.location.href='sepetim.php'">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Sepetim</span>
                    <span class="badge" id="cartCountHeader">0</span>
                </div>
                
                <!-- ÇIKIŞ YAP BUTONU (SADECE GİRİŞ YAPMIŞSA) -->
                <?php if($is_logged_in): ?>
                <div class="header-action-btn logout-btn" onclick="if(confirm('Çıkış yapmak istediğinize emin misiniz?')){ window.location.href='cikisyap.php'; }" title="Çıkış Yap">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- ===== NAVIGATION ===== -->
<nav class="main-nav">
    <div class="container">
        <div class="nav-wrapper">
            <ul class="nav-menu">
                <li class="active"><a href="<?php echo $url; ?>"><i class="fas fa-home"></i> Anasayfa</a></li>
                <?php 
                $icon_index = 0;
                $icons = ['fa-mobile-screen', 'fa-laptop', 'fa-headphones', 'fa-battery-full', 'fa-plug', 'fa-microchip', 'fa-tablet-screen', 'fa-watch'];
                foreach($menu_kategorileri as $menu): 
                    $icon = $icons[$icon_index % count($icons)];
                    $icon_index++;
                    $altlar = array_filter($alt_kategoriler, function($alt) use ($menu) {
                        return $alt['ustid'] == $menu['id'];
                    });
                ?>
                <li>
                    <a href="category/<?php echo seo($menu['menu']); ?>/<?php echo $menu['id']; ?>">
                        <i class="fas <?php echo $icon; ?>"></i> <?php echo $menu['menu']; ?>
                    </a>
                    <?php if(!empty($altlar)): ?>
                    <ul class="nav-dropdown">
                        <?php foreach($altlar as $alt): ?>
                            <li><a href="category/<?php echo seo($alt['menu']); ?>/<?php echo $alt['id']; ?>"><?php echo $alt['menu']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
            
            <button class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i> Menü
            </button>
        </div>
    </div>
</nav>

<!-- ===== MOBILE MENU ===== -->
<div class="mobile-menu-overlay" id="mobileOverlay"></div>
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <img src="<?php echo $url; ?>/images/logo.png" alt="<?php echo $site_adi; ?>">
        <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
    </div>
    <ul>
        <li><a href="<?php echo $url; ?>"><i class="fas fa-home"></i> Anasayfa</a></li>
        <?php 
        $icon_index = 0;
        foreach($menu_kategorileri as $menu): 
            $icon = $icons[$icon_index % count($icons)];
            $icon_index++;
            $altlar = array_filter($alt_kategoriler, function($alt) use ($menu) {
                return $alt['ustid'] == $menu['id'];
            });
        ?>
        <li>
            <a href="category/<?php echo seo($menu['menu']); ?>/<?php echo $menu['id']; ?>">
                <i class="fas <?php echo $icon; ?>"></i> <?php echo $menu['menu']; ?>
            </a>
            <?php if(!empty($altlar)): ?>
            <ul class="mobile-dropdown">
                <?php foreach($altlar as $alt): ?>
                    <li><a href="category/<?php echo seo($alt['menu']); ?>/<?php echo $alt['id']; ?>"><?php echo $alt['menu']; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
        <li><a href="<?php echo $is_logged_in ? 'profilim.php' : 'girisyap.php'; ?>">
            <i class="fas fa-user"></i> <?php echo $is_logged_in ? 'Hesabım' : 'Giriş Yap'; ?>
        </a></li>
        <li><a href="sepetim.php"><i class="fas fa-shopping-bag"></i> Sepetim</a></li>
        <li><a href="iletisim.php"><i class="fas fa-envelope"></i> İletişim</a></li>
        <?php if($is_logged_in): ?>
        <li><a href="cikisyap.php"><i class="fas fa-sign-out-alt"></i> Çıkış Yap</a></li>
        <?php endif; ?>
    </ul>
</div>

<!-- ===== ANNOUNCEMENT ===== -->
<div class="announcement">
    <div class="container">
        <i class="fas fa-bolt"></i> 
        <?php echo $manset_yazilari[0] ?? 'Yeni ürünler geldi! Hemen inceleyin.'; ?>
    </div>
</div>

<script>
(function() {
    var toggle = document.getElementById('navToggle');
    var menu = document.getElementById('mobileMenu');
    var overlay = document.getElementById('mobileOverlay');
    var close = document.getElementById('mobileClose');
    
    function openMenu() {
        menu.classList.add('open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenu() {
        menu.classList.remove('open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
    
    if (toggle) toggle.addEventListener('click', openMenu);
    if (close) close.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMenu();
    });
})();

function updateCartCount() {
    var cartCount = document.getElementById('cartCountHeader');
    if (!cartCount) return;
    
    fetch('ajax/get_cart_count.php')
        .then(function(response) { return response.json(); })
        .then(function(data) {
            cartCount.textContent = data.count || 0;
        })
        .catch(function() {});
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', updateCartCount);
} else {
    updateCartCount();
}
</script>