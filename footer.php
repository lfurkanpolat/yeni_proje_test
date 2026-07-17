<?php
// ============================================
// FOOTER - YENİ NESİL TASARIM
// ============================================

global $baglanti, $ayar_row, $site_adi, $url;

$footer_sayfalar = fetchAll("SELECT * FROM sayfalar ORDER BY sayfa_id LIMIT 5");
$footer_kategoriler = fetchAll("SELECT * FROM menu WHERE ustid = 0 ORDER BY id LIMIT 10");

$magaza_adresi = $ayar_row['magaza_adresi'] ?? 'Adres bilgisi bulunmuyor.';
$magaza_tlf = $ayar_row['magaza_tlf'] ?? '';
$fb_url = $ayar_row['fb'] ?? '';
$ins_url = $ayar_row['ins'] ?? '';
?>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand -->
            <div class="footer-brand">
                <img src="<?php echo $url; ?>/images/logo.png" alt="<?php echo $site_adi; ?>" class="footer-logo">
                <p><i class="fas fa-map-marker-alt"></i> <?php echo $magaza_adresi; ?></p>
                <p><i class="fas fa-phone"></i> <a href="tel:+90<?php echo $magaza_tlf; ?>" style="color:rgba(255,255,255,0.6);"><?php echo $magaza_tlf; ?></a></p>
                <p><i class="fas fa-envelope"></i> <a href="mailto:info@<?php echo $_SERVER['HTTP_HOST']; ?>" style="color:rgba(255,255,255,0.6);">info@<?php echo $_SERVER['HTTP_HOST']; ?></a></p>
                <div class="footer-social">
                    <?php if(!empty($fb_url)): ?>
                        <a href="<?php echo $fb_url; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($ins_url)): ?>
                        <a href="<?php echo $ins_url; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <!-- Kurumsal -->
            <div>
                <h4 class="footer-title">Kurumsal</h4>
                <ul class="footer-links">
                    <li><a href="iletisim.html">İletişim</a></li>
                    <li><a href="hakkimizda.html">Hakkımızda</a></li>
                    <?php foreach($footer_sayfalar as $sayfa): ?>
                        <li>
                            <a href="sayfa/<?php echo seo($sayfa['sayfa_baslik']); ?>/<?php echo $sayfa['sayfa_id']; ?>">
                                <?php echo $sayfa['sayfa_baslik']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Kategoriler -->
            <div>
                <h4 class="footer-title">Kategoriler</h4>
                <ul class="footer-links">
                    <?php foreach($footer_kategoriler as $kat): ?>
                        <li>
                            <a href="category/<?php echo seo($kat['menu']); ?>/<?php echo $kat['id']; ?>">
                                <?php echo $kat['menu']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Popüler -->
            <div>
                <h4 class="footer-title">Popüler Aramalar</h4>
                <div class="footer-tags">
                    <a href="arama?q=usb+bellek" class="footer-tag">USB Bellek</a>
                    <a href="arama?q=ekran+koruyucu" class="footer-tag">Ekran Koruyucu</a>
                    <a href="arama?q=iphone+k%C4%B1l%C4%B1f" class="footer-tag">iPhone Kılıf</a>
                    <a href="arama?q=telefon+ekran" class="footer-tag">Telefon Ekran</a>
                    <a href="arama?q=batarya" class="footer-tag">Batarya</a>
                    <a href="arama?q=sarj+aleti" class="footer-tag">Şarj Aleti</a>
                    <a href="arama?q=kulaklik" class="footer-tag">Kulaklık</a>
                    <a href="arama?q=powerbank" class="footer-tag">Powerbank</a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> <?php echo $site_adi; ?> - Tüm hakları saklıdır.
            <span>|</span>
            <span>Toptan telefon yedek parça, ekran, batarya, iç aksam, hoparlör</span>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>