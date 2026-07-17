<?php
// ============================================
// GİRİŞ YAP SAYFASI - YÖNLENDİRME DÜZELTİLDİ
// ============================================

// ===== OTURUM BAŞLAT =====
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ============================================
// FORM GÖNDERİLDİYSE İŞLE
// ============================================
if(isset($_POST['girisyap'])){
    
    // Veritabanı bağlantısı
    require_once('baglanti.php');
    
    $username = isset($_POST['e_posta']) ? trim($_POST['e_posta']) : '';
    $password = isset($_POST['sifre']) ? $_POST['sifre'] : '';
    
    if(empty($username) || empty($password)){
        $_SESSION['login_error'] = 'Lütfen kullanıcı adı ve şifrenizi giriniz.';
        echo '<script>location.href="girisyap.php";</script>';
        exit;
    }
    
    $parola = sha1(base64_encode(md5(base64_encode($password))));
    
    $query = $baglanti->prepare("SELECT * FROM uyeler WHERE e_posta = ? AND sifre = ?");
    $query->execute([$username, $parola]);
    $user = $query->fetch(PDO::FETCH_ASSOC);
    
    if(!$user){
        $_SESSION['login_error'] = 'Kullanıcı adı veya Şifrenizi hatalı girdiniz.';
        echo '<script>location.href="girisyap.php";</script>';
        exit;
    }
    
    // ===== GİRİŞ BAŞARILI =====
    $_SESSION['user_name'] = $username;
    $_SESSION['user_id'] = $user['uye_id'];
    $_SESSION['uye_id'] = $user['uye_id'];
    
    // ===== SEPETE YÖNLENDİR (JAVASCRIPT İLE) =====
    echo '<script>location.href="sepetim.php";</script>';
    exit;
}

// ============================================
// ŞİFRE UNUTMA İŞLEMİ
// ============================================
if(isset($_POST['pwdupdate'])){
    
    require_once('baglanti.php');
    
    $eposta = isset($_POST['postahatirlat']) ? trim($_POST['postahatirlat']) : '';
    $tlf = isset($_POST['tlf']) ? trim($_POST['tlf']) : '';
    
    if(empty($eposta) || empty($tlf) || strlen($tlf) < 10){
        $_SESSION['pwd_error'] = 'Geçerli bir E-Posta veya Telefon giriniz.';
        echo '<script>location.href="girisyap.php?pwd=update";</script>';
        exit;
    }
    
    $userSearchQuery = $baglanti->prepare("SELECT * FROM uyeler WHERE e_posta = ? AND cep_telefon = ?");
    $userSearchQuery->execute([$eposta, $tlf]);
    
    if($userSearchQuery->rowCount() < 1){
        $_SESSION['pwd_error'] = 'Bu bilgilere ait kayıt bulunamadı.';
        echo '<script>location.href="girisyap.php?pwd=update";</script>';
        exit;
    }
    
    $harfler = "AbCdFgJkSlROmNfTx123456789";
    $yeni_sifre = '';
    for ($i = 1; $i <= 7; $i++) {
        $yeni_sifre .= mb_substr($harfler, mt_rand(0, mb_strlen($harfler)-1), 1);
    }
    $parola = sha1(base64_encode(md5(base64_encode($yeni_sifre))));
    
    $updatePassword = $baglanti->prepare("UPDATE uyeler SET sifre = ? WHERE e_posta = ? AND cep_telefon = ?");
    $updatePassword->execute([$parola, $eposta, $tlf]);
    
    if($updatePassword->rowCount() > 0){
        $_SESSION['pwd_success'] = 'Yeni şifreniz oluşturuldu. Lütfen e-posta adresinizi kontrol edin.';
    } else {
        $_SESSION['pwd_error'] = 'Şifre güncellenemedi. Lütfen tekrar deneyin.';
    }
    
    echo '<script>location.href="girisyap.php?pwd=update";</script>';
    exit;
}

// ============================================
// SAYFA BAŞLIĞI
// ============================================
$title = "Giriş Yap | Depocep.com";
$desc = "Sitemize üye olduysanız giriş yapabilirsiniz.";
$keywords = "giriş, üye girişi, hesap";

// ===== HEADER =====
require_once('header.php');
require_once('js/secenekler.php');

// Hata mesajları
$login_error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
$pwd_error = isset($_SESSION['pwd_error']) ? $_SESSION['pwd_error'] : '';
$pwd_success = isset($_SESSION['pwd_success']) ? $_SESSION['pwd_success'] : '';

unset($_SESSION['login_error']);
unset($_SESSION['pwd_error']);
unset($_SESSION['pwd_success']);
?>

<!-- ============================================ -->
<!-- SAYFA İÇERİĞİ -->
<!-- ============================================ -->
<main class="main-content">
    <div class="container">
        
        <!-- ===== ŞİFRE UNUTMA MODAL ===== -->
        <?php if (isset($_GET['pwd']) && $_GET['pwd'] == 'update'): ?>
        <div class="login-modal" id="pwdModal" style="display:flex;">
            <div class="login-modal-content">
                <div class="login-modal-header">
                    <h3><i class="fas fa-key"></i> Şifre Sıfırlama</h3>
                    <a href="girisyap.php" class="login-modal-close">&times;</a>
                </div>
                <div class="login-modal-body">
                    
                    <?php if($pwd_error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $pwd_error; ?></div>
                    <?php endif; ?>
                    
                    <?php if($pwd_success): ?>
                        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $pwd_success; ?></div>
                    <?php endif; ?>
                    
                    <p style="font-size:13px; color:#888; margin-bottom:15px;">
                        Bilgilerinizi girdikten sonra yaklaşık 1 dakika kadar sürebilir.
                    </p>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>E-Posta Adresi</label>
                            <input class="form-input" type="email" name="postahatirlat" required placeholder="ornek@mail.com">
                        </div>
                        <div class="form-group">
                            <label>Telefon Numarası</label>
                            <input class="form-input" type="text" name="tlf" placeholder="5XXXXXXXXX" minlength="10" required>
                        </div>
                        <button type="submit" name="pwdupdate" class="btn-login btn-primary">
                            <i class="fas fa-paper-plane"></i> Yeni Şifre Gönder
                        </button>
                        <a href="girisyap.php" class="btn-login" style="margin-top:10px; background:#e0e0e0; color:#333; text-decoration:none; text-align:center;">
                            Geri Dön
                        </a>
                    </form>
                    
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===== GİRİŞ FORMU ===== -->
        <div class="login-wrapper">
            
            <!-- Sol: Giriş Formu -->
            <div class="login-box">
                <h2 class="login-title"><i class="fas fa-sign-in-alt"></i> Üye Girişi</h2>
                
                <?php if($login_error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $login_error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> E-Posta Adresi</label>
                        <input class="form-input" type="email" name="e_posta" placeholder="ornek@mail.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Şifre</label>
                        <input class="form-input" type="password" name="sifre" placeholder="••••••••" minlength="6" required>
                    </div>
                    
                    <div class="login-links">
                        <a href="girisyap.php?pwd=update" class="forgot-password">
                            <i class="fas fa-key"></i> Şifremi Unuttum
                        </a>
                    </div>
                    
                    <button type="submit" name="girisyap" class="btn-login btn-primary">
                        <i class="fas fa-arrow-right"></i> Giriş Yap
                    </button>
                </form>
            </div>
            
            <!-- Sağ: Kayıt Ol -->
            <div class="login-box register-box">
                <h2 class="login-title"><i class="fas fa-user-plus"></i> Kayıt Ol</h2>
                <p class="register-desc">Sizde sitemize kayıt olun ayrıcalıklardan faydalanın.</p>
                
                <ul class="register-benefits">
                    <li><i class="fas fa-check"></i> %40'a varan indirimler</li>
                    <li><i class="fas fa-check"></i> Ücretsiz kargo fırsatları</li>
                    <li><i class="fas fa-check"></i> Özel kampanyalar</li>
                </ul>
                
                <a href="uyelik_devam.php" class="btn-login btn-register">
                    <i class="fas fa-user-plus"></i> Hemen Kayıt Ol
                </a>
            </div>
            
        </div>
        
    </div>
</main>

<!-- ============================================ -->
<!-- CSS -->
<!-- ============================================ -->
<style>
.login-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    background: var(--white);
    border-radius: var(--radius);
    padding: 40px;
    box-shadow: var(--shadow);
    margin: 30px 0;
}
.login-box { padding: 10px; }
.login-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 25px;
}
.login-title i { color: var(--secondary); margin-right: 10px; }

.form-group { margin-bottom: 18px; }
.form-group label {
    display: block;
    font-weight: 500;
    font-size: 14px;
    color: var(--dark);
    margin-bottom: 6px;
}
.form-group label i { color: var(--secondary); margin-right: 6px; }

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

.btn-login {
    width: 100%;
    padding: 14px;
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
    text-decoration: none;
}
.btn-primary {
    background: var(--secondary);
    color: var(--white);
    box-shadow: var(--shadow-orange-light);
}
.btn-primary:hover {
    background: var(--secondary-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}
.btn-register {
    background: transparent;
    color: var(--secondary);
    border: 2px solid var(--secondary);
}
.btn-register:hover {
    background: var(--secondary);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}

.login-links { text-align: right; margin-bottom: 20px; }
.forgot-password {
    color: var(--gray);
    font-size: 13px;
    transition: var(--transition);
}
.forgot-password:hover { color: var(--secondary); }

.register-box {
    background: var(--light-gray);
    border-radius: var(--radius);
    padding: 30px;
}
.register-desc {
    color: var(--gray);
    font-size: 15px;
    margin-bottom: 20px;
}
.register-benefits {
    list-style: none;
    padding: 0;
    margin: 0 0 25px 0;
}
.register-benefits li {
    padding: 8px 0;
    font-size: 14px;
    color: var(--dark);
    display: flex;
    align-items: flex-start;
    gap: 12px;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.register-benefits li:last-child { border-bottom: none; }
.register-benefits li i {
    color: var(--secondary);
    font-size: 16px;
    margin-top: 2px;
}

.alert {
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    font-size: 14px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-danger {
    background: #fef2f2;
    color: #e74c3c;
    border: 1px solid #fecaca;
}
.alert-success {
    background: #f0fdf4;
    color: #22c55e;
    border: 1px solid #bbf7d0;
}

.login-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}
.login-modal-content {
    background: var(--white);
    border-radius: var(--radius);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-hover);
}
.login-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #f0f0f0;
}
.login-modal-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
}
.login-modal-header h3 i {
    color: var(--secondary);
    margin-right: 10px;
}
.login-modal-close {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: var(--gray);
    transition: var(--transition);
    text-decoration: none;
}
.login-modal-close:hover {
    color: var(--dark);
    transform: rotate(90deg);
}
.login-modal-body { padding: 24px; }

@media (max-width: 768px) {
    .login-wrapper {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 20px;
    }
    .login-title { font-size: 20px; }
    .register-box { padding: 20px; }
}
@media (max-width: 480px) {
    .login-wrapper { padding: 15px; }
    .login-title { font-size: 18px; }
    .btn-login { font-size: 14px; padding: 12px; }
}
</style>

<?php require_once('footer.php'); ?>