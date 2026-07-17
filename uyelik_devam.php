<?php
// ============================================
// HATA AYIKLAMA - BAŞA EKLE
// ============================================
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/error_log.txt');

// ============================================
// ÜYE OL SAYFASI
// ============================================

// Oturum başlat
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ============================================
// KAYIT İŞLEMİ
// ============================================
if(isset($_POST['girisyap'])){
    
    try {
        require_once('baglanti.php');
        require_once('functions.php');
        
        // Form verilerini al
        $uye_ad = isset($_POST['uye_ad']) ? trim($_POST['uye_ad']) : '';
        $uye_soyad = isset($_POST['uye_soyad']) ? trim($_POST['uye_soyad']) : '';
        $e_posta = isset($_POST['e_posta']) ? trim($_POST['e_posta']) : '';
        $sifre = isset($_POST['sifre']) ? $_POST['sifre'] : '';
        $cep_tlf = isset($_POST['cep_tlf']) ? trim($_POST['cep_tlf']) : '';
        
        // Validasyon
        $errors = [];
        
        if(empty($uye_ad) || strlen($uye_ad) < 2){
            $errors[] = 'Adınızı eksiksiz giriniz.';
        }
        if(empty($uye_soyad) || strlen($uye_soyad) < 2){
            $errors[] = 'Soyadınızı eksiksiz giriniz.';
        }
        if(empty($e_posta) || !filter_var($e_posta, FILTER_VALIDATE_EMAIL)){
            $errors[] = 'Geçerli bir E-Posta adresi giriniz.';
        }
        if(empty($sifre) || strlen($sifre) < 6){
            $errors[] = 'Şifre en az 6 karakter olmalıdır.';
        }
        if(empty($cep_tlf) || strlen($cep_tlf) < 10 || !is_numeric($cep_tlf)){
            $errors[] = 'Geçerli bir telefon numarası giriniz (Başında 0 olmadan 10 hane).';
        }
        
        if(!empty($errors)){
            $_SESSION['register_errors'] = $errors;
            echo '<script>location.href="uyelik_devam.php";</script>';
            exit;
        }
        
        // E-Posta kontrolü (PDO)
        $check = $baglanti->prepare("SELECT * FROM uyeler WHERE e_posta = ?");
        $check->execute([$e_posta]);
        
        if($check->rowCount() > 0){
            $_SESSION['register_errors'] = ['Bu E-Posta adresiyle daha önce kayıt olunmuş.'];
            echo '<script>location.href="uyelik_devam.php";</script>';
            exit;
        }
        
        // Şifreyi hash'le
        $parola = sha1(base64_encode(md5(base64_encode($sifre))));
        $tarih = date('Y-m-d');
        
        // Kullanıcıyı ekle (PDO)
        $insert = $baglanti->prepare("INSERT INTO uyeler (uye_ad, uye_soyad, e_posta, sifre, cep_telefon, d_tarih) VALUES (?, ?, ?, ?, ?, ?)");
        $insert->execute([
            htmlspecialchars($uye_ad, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($uye_soyad, ENT_QUOTES, 'UTF-8'),
            $e_posta,
            $parola,
            $cep_tlf,
            $tarih
        ]);
        
        if($insert->rowCount() > 0){
            // Otomatik giriş yap
            $_SESSION['user_name'] = $e_posta;
            $_SESSION['user_id'] = $baglanti->lastInsertId();
            $_SESSION['uye_id'] = $baglanti->lastInsertId();
            
            // ===== MİSAFİR SEPETİNİ AKTAR =====
            if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
                $user_id = $baglanti->lastInsertId();
                foreach($_SESSION['cart'] as $urun_id => $item){
                    $urun_bilgi = $baglanti->prepare("SELECT * FROM urunler WHERE urun_id = ?");
                    $urun_bilgi->execute([$urun_id]);
                    $urun_row = $urun_bilgi->fetch(PDO::FETCH_ASSOC);
                    
                    if($urun_row){
                        $fiyat = $urun_row['indirimli_fiyat'] > 0 ? $urun_row['indirimli_fiyat'] : $urun_row['urun_fiyati'];
                        $insert_sepet = $baglanti->prepare("INSERT INTO sepet (stok_kodu, urun_adi, adet, b_fiyat, s_fiyat, user, urun_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $insert_sepet->execute([
                            $urun_row['stok_kodu'],
                            $urun_row['urun_adi'],
                            $item['quantity'],
                            $fiyat,
                            $fiyat * $item['quantity'],
                            $user_id,
                            $urun_id
                        ]);
                    }
                }
                unset($_SESSION['cart']);
            }
            
            // Eski misafir sepeti
            if(isset($_SESSION['urun_id'])){
                $user_id = $baglanti->lastInsertId();
                $urun_id = $_SESSION['urun_id'];
                $urun_adet = $_SESSION['urun_adet'];
                $urun_aciklama_secenek = $_SESSION['aciklama'] ?? '';
                
                $urun_bul = $baglanti->prepare("SELECT * FROM urunler WHERE urun_id = ?");
                $urun_bul->execute([$urun_id]);
                $urun_row = $urun_bul->fetch(PDO::FETCH_ASSOC);
                
                if($urun_row){
                    $fiyat = $urun_row['indirimli_fiyat'] > 0 ? $urun_row['indirimli_fiyat'] : $urun_row['urun_fiyati'];
                    $insert_sepet = $baglanti->prepare("INSERT INTO sepet (stok_kodu, urun_adi, adet, b_fiyat, s_fiyat, user, urun_id, aciklama) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $insert_sepet->execute([
                        $urun_row['stok_kodu'],
                        $urun_row['urun_adi'],
                        $urun_adet,
                        $fiyat,
                        $fiyat * $urun_adet,
                        $user_id,
                        $urun_id,
                        $urun_aciklama_secenek
                    ]);
                }
                unset($_SESSION['urun_id']);
                unset($_SESSION['urun_adet']);
                unset($_SESSION['aciklama']);
            }
            
            echo '<script>location.href="sepetim.php";</script>';
            exit;
        } else {
            $_SESSION['register_errors'] = ['Kayıt işlemi başarısız oldu. Lütfen tekrar deneyin.'];
            echo '<script>location.href="uyelik_devam.php";</script>';
            exit;
        }
        
    } catch (Exception $e) {
        // Hata yakalandı - ekrana yaz
        echo '<div style="background:#f8d7da; color:#721c24; padding:20px; margin:20px; border-radius:8px; border:1px solid #f5c6cb;">';
        echo '<h3>Hata Oluştu!</h3>';
        echo '<p><strong>Mesaj:</strong> ' . $e->getMessage() . '</p>';
        echo '<p><strong>Dosya:</strong> ' . $e->getFile() . '</p>';
        echo '<p><strong>Satır:</strong> ' . $e->getLine() . '</p>';
        echo '</div>';
        exit;
    }
}

// ============================================
// SAYFA BAŞLIĞI
// ============================================
$title = "Üye Ol | " . ($ayar_row['site_adi'] ?? 'Depocep.com');
$desc = "DEPOCEP'e ücretsiz üye olun kampanyalardan faydalanın.";
$keywords = "üye ol, kayıt ol, hesap oluştur";

require_once('header.php');
require_once('js/secenekler.php');

$register_errors = isset($_SESSION['register_errors']) ? $_SESSION['register_errors'] : [];
unset($_SESSION['register_errors']);
?>

<!-- ============================================ -->
<!-- SAYFA İÇERİĞİ -->
<!-- ============================================ -->
<main class="main-content">
    <div class="container">
        
        <div class="register-wrapper">
            
            <div class="register-box">
                <h2 class="register-title"><i class="fas fa-user-plus"></i> Üye Ol</h2>
                <p class="register-desc">Lütfen bilgilerinizi doğru ve eksiksiz bir şekilde giriniz.</p>
                
                <?php if(!empty($register_errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul style="margin:0; padding-left:16px;">
                            <?php foreach($register_errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Adınız <span class="required">*</span></label>
                        <input class="form-input" type="text" name="uye_ad" placeholder="Adınız" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Soyadınız <span class="required">*</span></label>
                        <input class="form-input" type="text" name="uye_soyad" placeholder="Soyadınız" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> E-Posta <span class="required">*</span></label>
                        <input class="form-input" type="email" name="e_posta" placeholder="ornek@mail.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Şifre <span class="required">*</span></label>
                        <input class="form-input" type="password" name="sifre" placeholder="En az 6 karakter" minlength="6" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Cep Telefonu <span class="required">*</span></label>
                        <input class="form-input" type="number" name="cep_tlf" placeholder="5XXXXXXXXX (10 Hane)" minlength="10" required>
                    </div>
                    
                    <button type="submit" name="girisyap" class="btn-register-submit">
                        <i class="fas fa-user-plus"></i> Üyeliğimi Oluştur
                    </button>
                </form>
            </div>
            
            <div class="register-box login-box-right">
                <h2 class="register-title"><i class="fas fa-sign-in-alt"></i> Zaten Hesabım Var</h2>
                <p>Eğer sitemize mevcut bir üyeliğiniz varsa lütfen giriş yap butonuna basarak, giriş bilgilerinizi girin ve alışverişe başlayın.</p>
                
                <a href="girisyap.php" class="btn-login-redirect">
                    <i class="fas fa-arrow-right"></i> Giriş Yap
                </a>
                
                <div class="register-benefits-mini">
                    <h4>Üye Olmanın Avantajları</h4>
                    <ul>
                        <li><i class="fas fa-check"></i> %40'a varan indirimler</li>
                        <li><i class="fas fa-check"></i> Ücretsiz kargo fırsatları</li>
                        <li><i class="fas fa-check"></i> Özel kampanyalar</li>
                        <li><i class="fas fa-check"></i> Bayi fiyatları</li>
                    </ul>
                </div>
            </div>
            
        </div>
        
    </div>
</main>

<style>
.register-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    background: var(--white);
    border-radius: var(--radius);
    padding: 40px;
    box-shadow: var(--shadow);
    margin: 30px 0;
}

.register-box { padding: 10px; }

.register-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 20px;
}

.register-title i {
    color: var(--secondary);
    margin-right: 10px;
}

.register-desc {
    color: var(--gray);
    font-size: 14px;
    margin-bottom: 20px;
}

.form-group { margin-bottom: 16px; }
.form-group label {
    display: block;
    font-weight: 500;
    font-size: 14px;
    color: var(--dark);
    margin-bottom: 4px;
}
.form-group label i {
    color: var(--secondary);
    margin-right: 6px;
}
.required { color: var(--danger); }

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: var(--radius-sm);
    font-size: 15px;
    transition: var(--transition);
    font-family: inherit;
}
.form-input:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
    outline: none;
}

.btn-register-submit {
    width: 100%;
    padding: 14px;
    background: var(--secondary);
    color: var(--white);
    border: none;
    border-radius: var(--radius-sm);
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-family: inherit;
    margin-top: 10px;
}
.btn-register-submit:hover {
    background: var(--secondary-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}

.btn-login-redirect {
    display: inline-block;
    padding: 14px 40px;
    background: transparent;
    color: var(--secondary);
    border: 2px solid var(--secondary);
    border-radius: var(--radius-sm);
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    margin-top: 15px;
}
.btn-login-redirect:hover {
    background: var(--secondary);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}

.login-box-right {
    background: var(--light-gray);
    border-radius: var(--radius);
    padding: 30px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
.login-box-right p {
    color: var(--gray);
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 10px;
}

.register-benefits-mini {
    margin-top: 20px;
    width: 100%;
}
.register-benefits-mini h4 {
    font-size: 16px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 12px;
}
.register-benefits-mini ul {
    list-style: none;
    padding: 0;
}
.register-benefits-mini ul li {
    padding: 6px 0;
    font-size: 14px;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 10px;
}
.register-benefits-mini ul li i {
    color: var(--secondary);
}

.alert {
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    font-size: 14px;
    margin-bottom: 15px;
}
.alert-danger {
    background: #fef2f2;
    color: #e74c3c;
    border: 1px solid #fecaca;
}
.alert-danger ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

@media (max-width: 768px) {
    .register-wrapper {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 20px;
    }
    .register-title { font-size: 20px; }
    .login-box-right { padding: 20px; }
    .btn-login-redirect { width: 100%; text-align: center; }
}

@media (max-width: 480px) {
    .register-wrapper { padding: 15px; }
    .register-title { font-size: 18px; }
    .btn-register-submit { font-size: 14px; padding: 12px; }
    .form-input { font-size: 14px; padding: 10px 14px; }
}
</style>

<?php require_once('footer.php'); ?>