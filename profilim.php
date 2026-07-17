<?php
// ============================================
// PROFİLİM SAYFASI
// ============================================

// Hata ayıklama
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== OTURUM KONTROLLÜ =====
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ===== SAYFA BAŞLIĞI =====
$title = "Profilim | " . ($ayar_row['site_adi'] ?? 'Depocep.com');
$desc = "Hesabınıza ait tüm bilgileri yönetin.";
$keywords = "profil, hesap, siparişler, adres";

// ===== VERİTABANI =====
require_once('baglanti.php');
require_once('functions.php');

// ===== KULLANICI KONTROLÜ =====
$uye_id = $_SESSION['uye_id'] ?? 0;

if(empty($uye_id)) {
    echo '<script>location.href="girisyap.php";</script>';
    exit;
}

// ===== KULLANICI BİLGİLERİ =====
$user_stmt = $baglanti->prepare("SELECT * FROM uyeler WHERE uye_id = ?");
$user_stmt->execute([$uye_id]);
$user_row = $user_stmt->fetch(PDO::FETCH_ASSOC);

if(!$user_row){
    echo '<script>location.href="girisyap.php";</script>';
    exit;
}

// ===== İSİM GİZLEME =====
function gizleIsim($isim) {
    $isim = trim($isim);
    if(empty($isim)) return '*****';
    $ilk_harf = mb_substr($isim, 0, 1, 'UTF-8');
    $uzunluk = mb_strlen($isim, 'UTF-8');
    if($uzunluk <= 1) return $isim;
    return $ilk_harf . str_repeat('*', $uzunluk - 1);
}

$gizlenmisIsim = gizleIsim($user_row['uye_ad']);
$ad = $user_row['uye_ad'] ?? '';
$soyad = $user_row['uye_soyad'] ?? '';
$eposta = $user_row['e_posta'] ?? '';
$telefon = $user_row['cep_telefon'] ?? '';
$il = $user_row['il'] ?? '';
$adres = $user_row['adres'] ?? '';

// ===== HEADER =====
require_once('header.php');
require_once('js/secenekler.php');
?>

<!-- ============================================ -->
<!-- SAYFA İÇERİĞİ -->
<!-- ============================================ -->
<main class="main-content">
    <div class="container">
        
        <!-- ===== YORUM YAPMA MODAL ===== -->
        <?php if(isset($_GET['yorumYap'])):
            $yorum_urun_id = (int)$_GET['yorumYap'];
            $urun_stmt = $baglanti->prepare("SELECT * FROM urunler WHERE urun_id = ?");
            $urun_stmt->execute([$yorum_urun_id]);
            $urun_row = $urun_stmt->fetch(PDO::FETCH_ASSOC);
        ?>
        <div class="modal-overlay" id="yorumModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3><i class="fas fa-star"></i> Yorum Yap</h3>
                    <button class="modal-close" onclick="closeYorumModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <?php if($urun_row): ?>
                    <div class="product-info-box">
                        <strong>Ürün:</strong> <?php echo htmlspecialchars($urun_row['urun_adi'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" id="yorumForm">
                        <div class="form-group">
                            <label>Puan Seçin</label>
                            <div class="star-rating" id="starsContainer">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <span class="star" data-value="<?php echo $i; ?>">☆</span>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" id="rating" name="rating" value="0">
                        </div>
                        
                        <div class="form-group">
                            <label>Yorumunuz</label>
                            <textarea class="form-textarea" name="userComment" rows="4" placeholder="Ürün hakkındaki düşüncelerinizi yazın..." required></textarea>
                        </div>
                        
                        <button type="submit" name="yorumGonder" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Yorumu Gönder
                        </button>
                    </form>
                    
                    <?php 
                    if(isset($_POST['yorumGonder'])):
                        $rating = (int)$_POST['rating'];
                        $comment = trim($_POST['userComment']);
                        
                        if($rating < 1 || $rating > 5 || empty($comment)){
                            echo '<div class="alert alert-danger">Lütfen puan ve yorum giriniz.</div>';
                        } else {
                            $date = date('Y-m-d');
                            $insert = $baglanti->prepare("INSERT INTO comments (userID, productID, commentUserName, commentRating, commentText, date) VALUES (?, ?, ?, ?, ?, ?)");
                            $insert->execute([$uye_id, $yorum_urun_id, $gizlenmisIsim, $rating, $comment, $date]);
                            echo '<script>alert("Yorumunuz başarıyla kaydedildi."); location.href="profilim.php";</script>';
                        }
                    endif;
                    ?>
                </div>
            </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('#starsContainer .star');
            const ratingInput = document.getElementById('rating');
            
            stars.forEach(function(star) {
                star.addEventListener('click', function() {
                    const value = parseInt(this.dataset.value);
                    ratingInput.value = value;
                    stars.forEach(function(s) {
                        s.textContent = parseInt(s.dataset.value) <= value ? '★' : '☆';
                        s.style.color = parseInt(s.dataset.value) <= value ? '#f39c12' : '#ddd';
                    });
                });
            });
        });
        
        function closeYorumModal() {
            document.getElementById('yorumModal').style.display = 'none';
            window.location.href = 'profilim.php';
        }
        </script>
        <?php endif; ?>
        
        <!-- ===== PROFİL MENÜ ===== -->
        <div class="profile-menu">
            <a href="profilim.php?sub=siparis" class="profile-menu-item">
                <i class="fas fa-box"></i> Siparişlerim
            </a>
            <a href="profilim.php?sub=adres" class="profile-menu-item">
                <i class="fas fa-address-card"></i> Adres Bilgilerim
            </a>
            <a href="profilim.php?sub=settings" class="profile-menu-item">
                <i class="fas fa-cog"></i> Hesap Ayarlarım
            </a>
            <a href="profilim.php?sub=iade" class="profile-menu-item">
                <i class="fas fa-undo"></i> İade Taleplerim
            </a>
            <a href="profilim.php?sub=message" class="profile-menu-item">
                <i class="fas fa-envelope"></i> Mesajlarım
            </a>
        </div>
        
        <!-- ===== ANA SAYFA ===== -->
        <?php if(!isset($_GET['sub']) && !isset($_GET['siparis_detay']) && !isset($_GET['yorumYap'])): ?>
        <div class="profile-welcome">
            <h2>Merhaba, <?php echo htmlspecialchars($ad, ENT_QUOTES, 'UTF-8'); ?>!</h2>
            <p>Siparişlerinizi, iade taleplerinizi, arıza ve değişim taleplerinizi ve Hesabınıza ait bütün detayları görebilir ve aynı zamanda yönetebilirsiniz.</p>
            <p>Ayrıca hesabınızla ilgili ana kriterleri güncelleyebilirsiniz örneğin şifre değişikliği veya kişisel bilgilerinizde değişiklik yapabilirsiniz.</p>
            
            <h3>Size nasıl yardımcı olmamızı istersiniz?</h3>
            <ul class="profile-help-links">
                <li><a href="profilim.php?sub=siparis"><i class="fas fa-arrow-right"></i> Siparişlerimi ve sipariş geçmişimi görmek istiyorum.</a></li>
                <li><a href="profilim.php?sub=settings"><i class="fas fa-arrow-right"></i> Kişisel bilgilerimi güncellemek istiyorum.</a></li>
                <li><a href="profilim.php?sub=message"><i class="fas fa-arrow-right"></i> Bana gelen mesajları kontrol etmek istiyorum.</a></li>
            </ul>
        </div>
        <?php endif; ?>
        
        <!-- ===== HESAP AYARLARI ===== -->
        <?php if(isset($_GET['sub']) && $_GET['sub'] == 'settings'): ?>
        <div class="profile-section">
            <h2><i class="fas fa-cog"></i> Kişisel Bilgilerim</h2>
            
            <form method="POST" action="" class="profile-form">
                <div class="form-group">
                    <label>Adınız, Soyadınız</label>
                    <input class="form-input" type="text" value="<?php echo htmlspecialchars($ad . ' ' . $soyad, ENT_QUOTES, 'UTF-8'); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label>E-Posta</label>
                    <input class="form-input" type="text" value="<?php echo htmlspecialchars($eposta, ENT_QUOTES, 'UTF-8'); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label>Yeni Şifre (Değiştirmek istemiyorsanız boş bırakın)</label>
                    <input class="form-input" type="password" name="sifre" placeholder="••••••••">
                </div>
                
                <div class="form-group">
                    <label>Telefon Numaranız</label>
                    <input class="form-input" type="text" name="cep_telefon" value="<?php echo htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <button type="submit" name="profil_guncelle" class="btn-submit">
                    <i class="fas fa-save"></i> Bilgileri Güncelle
                </button>
            </form>
            
            <?php if(isset($_POST['profil_guncelle'])):
                $yeni_sifre = trim($_POST['sifre'] ?? '');
                $yeni_telefon = trim($_POST['cep_telefon'] ?? '');
                
                if(empty($yeni_sifre)){
                    $update = $baglanti->prepare("UPDATE uyeler SET cep_telefon = ? WHERE uye_id = ?");
                    $update->execute([$yeni_telefon, $uye_id]);
                } else {
                    $parola = sha1(base64_encode(md5(base64_encode($yeni_sifre))));
                    $update = $baglanti->prepare("UPDATE uyeler SET cep_telefon = ?, sifre = ? WHERE uye_id = ?");
                    $update->execute([$yeni_telefon, $parola, $uye_id]);
                    session_destroy();
                    echo '<script>alert("Bilgileriniz güncellendi. Lütfen tekrar giriş yapın."); location.href="girisyap.php";</script>';
                    exit;
                }
                echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Bilgileriniz başarıyla güncellendi.</div>';
            endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- ===== ADRES BİLGİLERİ ===== -->
        <?php if(isset($_GET['sub']) && $_GET['sub'] == 'adres'): ?>
        <div class="profile-section">
            <h2><i class="fas fa-address-card"></i> Adres Bilgilerim</h2>
            
            <form method="POST" action="" class="profile-form">
                <div class="form-group">
                    <label>İl</label>
                    <input class="form-input" type="text" name="adres_il" value="<?php echo htmlspecialchars($il, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <div class="form-group">
                    <label>Adres</label>
                    <textarea class="form-textarea" name="adres" rows="4"><?php echo htmlspecialchars($adres, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                
                <button type="submit" name="guncelle" class="btn-submit">
                    <i class="fas fa-save"></i> Adresi Güncelle
                </button>
            </form>
            
            <?php if(isset($_POST['guncelle'])):
                $yeni_il = trim($_POST['adres_il'] ?? '');
                $yeni_adres = trim($_POST['adres'] ?? '');
                $update = $baglanti->prepare("UPDATE uyeler SET il = ?, adres = ? WHERE uye_id = ?");
                $update->execute([$yeni_il, $yeni_adres, $uye_id]);
                echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Adresiniz başarıyla güncellendi.</div>';
            endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- ===== SİPARİŞLER ===== -->
        <?php if(isset($_GET['sub']) && $_GET['sub'] == 'siparis'): ?>
        <div class="profile-section">
            <h2><i class="fas fa-box"></i> Siparişlerim</h2>
            
            <?php
            $siparis_stmt = $baglanti->prepare("SELECT siparis_no, user, durum, satis_tarih, odeme_turu, SUM(satis_fiyat) as toplam_tutar FROM siparisler WHERE user = ? GROUP BY siparis_no ORDER BY siparis_id DESC");
            $siparis_stmt->execute([$uye_id]);
            $siparisler = $siparis_stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if(!empty($siparisler)):
            ?>
            <div class="table-responsive">
                <table class="profile-table">
                    <thead>
                        <tr>
                            <th>Sipariş Tarihi</th>
                            <th>Tutar</th>
                            <th>Ödeme Şekli</th>
                            <th>Durum</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($siparisler as $siparis):
                            $tarih = date('d.m.Y', strtotime($siparis['satis_tarih']));
                            
                            // match yerine switch kullan
                            switch($siparis['durum']) {
                                case 0:
                                    $durum_text = 'Beklemede';
                                    break;
                                case 1:
                                    $durum_text = 'Ödeme Onaylandı';
                                    break;
                                case 2:
                                    $durum_text = 'Hazırlanıyor';
                                    break;
                                case 3:
                                    $durum_text = 'Kargolandı';
                                    break;
                                case 4:
                                    $durum_text = 'İptal Edildi';
                                    break;
                                default:
                                    $durum_text = 'Bilinmiyor';
                            }
                            
                            $odeme_text = $siparis['odeme_turu'] == 1 ? 'Kredi Kartı' : 'Nakit';
                        ?>
                        <tr>
                            <td><?php echo $tarih; ?></td>
                            <td><?php echo number_format($siparis['toplam_tutar'], 2); ?> ₺</td>
                            <td><?php echo $odeme_text; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $siparis['durum']; ?>">
                                    <?php echo $durum_text; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($siparis['durum'] == 3): ?>
                                    <a href="profilim.php?siparis_detay=<?php echo $siparis['siparis_no']; ?>" class="btn-detail">
                                        Detaylar
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="empty-message">Herhangi bir siparişiniz bulunmamaktadır.</p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- ===== SİPARİŞ DETAY ===== -->
        <?php if(isset($_GET['siparis_detay'])):
            $siparis_no = (int)$_GET['siparis_detay'];
            $detay_stmt = $baglanti->prepare("SELECT * FROM siparisler WHERE siparis_no = ? AND user = ?");
            $detay_stmt->execute([$siparis_no, $uye_id]);
            $detaylar = $detay_stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if(!empty($detaylar)):
                $toplam = 0;
        ?>
        <div class="profile-section">
            <h2><i class="fas fa-file-invoice"></i> Sipariş Detayları #<?php echo $siparis_no; ?></h2>
            
            <div class="table-responsive">
                <table class="profile-table">
                    <thead>
                        <tr>
                            <th>Ürün Kodu</th>
                            <th>Ürün Adı</th>
                            <th>Tutar</th>
                            <th>Sipariş Tarihi</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($detaylar as $detay):
                            $toplam += $detay['satis_fiyat'];
                            $tarih = date('d.m.Y', strtotime($detay['satis_tarih']));
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detay['urun_kodu'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($detay['urun_adi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo number_format($detay['satis_fiyat'], 2); ?> ₺</td>
                            <td><?php echo $tarih; ?></td>
                            <td>
                                <a href="profilim.php?yorumYap=<?php echo $detay['urun_id']; ?>" class="btn-review">
                                    <i class="fas fa-star"></i> Yorum Yap
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:right; font-weight:700; font-size:16px;">
                                Toplam Ödenen: <?php echo number_format($toplam, 2); ?> ₺
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <?php endif; endif; ?>
        
        <!-- ===== İADE TALEPLERİ ===== -->
        <?php if(isset($_GET['sub']) && $_GET['sub'] == 'iade'): ?>
        <div class="profile-section">
            <h2><i class="fas fa-undo"></i> İade Taleplerim</h2>
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p>Sistemde geçici bir aksaklık nedeniyle iade taleplerinizi müşteri hizmetlerimizi arayarak yapabilirsiniz.</p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===== MESAJLAR ===== -->
        <?php if(isset($_GET['sub']) && $_GET['sub'] == 'message'): ?>
        <div class="profile-section">
            <h2><i class="fas fa-envelope"></i> Mesajlarım</h2>
            <div class="info-box">
                <i class="fas fa-inbox"></i>
                <p>Gelen yeni bir mesajınız bulunmamaktadır.</p>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
</main>

<!-- ============================================ -->
<!-- CSS - PROFİL ÖZEL STİLLERİ -->
<!-- ============================================ -->
<style>
.profile-menu {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 30px;
    background: var(--white);
    padding: 20px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

.profile-menu-item {
    padding: 10px 20px;
    background: var(--light-gray);
    color: var(--dark);
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.profile-menu-item:hover {
    background: var(--secondary);
    color: var(--white);
    transform: translateY(-2px);
}

.profile-menu-item i {
    color: var(--secondary);
}

.profile-menu-item:hover i {
    color: var(--white);
}

.profile-section {
    background: var(--white);
    border-radius: var(--radius);
    padding: 30px;
    box-shadow: var(--shadow);
    margin-bottom: 30px;
}

.profile-section h2 {
    font-size: 22px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 25px;
}

.profile-section h2 i {
    color: var(--secondary);
    margin-right: 10px;
}

.profile-welcome {
    background: var(--white);
    border-radius: var(--radius);
    padding: 30px;
    box-shadow: var(--shadow);
}

.profile-welcome h2 {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 15px;
}

.profile-welcome h3 {
    font-size: 18px;
    font-weight: 600;
    color: var(--dark);
    margin: 25px 0 15px;
}

.profile-help-links {
    list-style: none;
    padding: 0;
}

.profile-help-links li {
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
}

.profile-help-links li:last-child {
    border-bottom: none;
}

.profile-help-links a {
    color: var(--dark);
    text-decoration: none;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 10px;
}

.profile-help-links a:hover {
    color: var(--secondary);
    padding-left: 5px;
}

.profile-help-links a i {
    color: var(--secondary);
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-weight: 500;
    font-size: 14px;
    color: var(--dark);
    margin-bottom: 6px;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: var(--radius-sm);
    font-size: 15px;
    transition: var(--transition);
    font-family: inherit;
    background: var(--white);
}

.form-input:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
    outline: none;
}

.form-input:disabled {
    background: var(--light-gray);
    cursor: not-allowed;
}

.form-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: var(--radius-sm);
    font-size: 15px;
    transition: var(--transition);
    font-family: inherit;
    resize: vertical;
    min-height: 100px;
}

.form-textarea:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
    outline: none;
}

.btn-submit {
    padding: 12px 32px;
    background: var(--secondary);
    color: var(--white);
    border: none;
    border-radius: var(--radius-sm);
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: inherit;
}

.btn-submit:hover {
    background: var(--secondary-hover);
    transform: translateY(-2px);
    box-shadow: var(--shadow-orange);
}

.table-responsive {
    overflow-x: auto;
}

.profile-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.profile-table thead {
    background: var(--light-gray);
    border-bottom: 2px solid #e0e0e0;
}

.profile-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    color: var(--dark);
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.profile-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: var(--transition);
}

.profile-table tbody tr:hover {
    background: var(--light-gray);
}

.profile-table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
}

.profile-table tfoot td {
    padding: 16px;
    border-top: 2px solid #e0e0e0;
}

.status-badge {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

.status-0 { background: #fef3c7; color: #d97706; }
.status-1 { background: #dbeafe; color: #2563eb; }
.status-2 { background: #e0e7ff; color: #4f46e5; }
.status-3 { background: #d1fae5; color: #059669; }
.status-4 { background: #fee2e2; color: #dc2626; }

.btn-detail {
    padding: 4px 14px;
    background: var(--secondary);
    color: var(--white);
    border-radius: 30px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: var(--transition);
}

.btn-detail:hover {
    background: var(--secondary-hover);
}

.btn-review {
    padding: 4px 14px;
    background: #f39c12;
    color: var(--white);
    border-radius: 30px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: var(--transition);
}

.btn-review:hover {
    background: #d68910;
}

.alert {
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    font-size: 14px;
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #f0fdf4;
    color: #22c55e;
    border: 1px solid #bbf7d0;
}

.alert-danger {
    background: #fef2f2;
    color: #e74c3c;
    border: 1px solid #fecaca;
}

.info-box {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--light-gray);
    border-radius: var(--radius-sm);
}

.info-box i {
    font-size: 28px;
    color: var(--secondary);
}

.info-box p {
    font-size: 14px;
    color: var(--gray);
    margin: 0;
}

.empty-message {
    color: var(--gray);
    font-size: 15px;
    padding: 20px 0;
}

.text-muted {
    color: var(--gray);
}

.star-rating {
    display: flex;
    gap: 5px;
    font-size: 28px;
    cursor: pointer;
}

.star-rating .star {
    color: #ddd;
    transition: var(--transition);
}

.star-rating .star:hover,
.star-rating .star.active {
    color: #f39c12;
}

.modal-overlay {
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

.modal-content {
    background: var(--white);
    border-radius: var(--radius);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-hover);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #f0f0f0;
}

.modal-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--dark);
}

.modal-header h3 i {
    color: var(--secondary);
    margin-right: 10px;
}

.modal-close {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: var(--gray);
    transition: var(--transition);
}

.modal-close:hover {
    color: var(--dark);
    transform: rotate(90deg);
}

.modal-body {
    padding: 24px;
}

.product-info-box {
    background: var(--light-gray);
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    margin-bottom: 15px;
}

@media (max-width: 768px) {
    .profile-menu {
        flex-direction: column;
        padding: 15px;
    }
    .profile-menu-item {
        justify-content: center;
    }
    .profile-section {
        padding: 20px;
    }
    .profile-welcome {
        padding: 20px;
    }
    .profile-table {
        font-size: 13px;
    }
    .profile-table thead th,
    .profile-table tbody td {
        padding: 8px 10px;
    }
}

@media (max-width: 480px) {
    .profile-section h2 {
        font-size: 18px;
    }
    .profile-welcome h2 {
        font-size: 20px;
    }
    .modal-content {
        width: 95%;
    }
}
</style>

<?php require_once('footer.php'); ?>