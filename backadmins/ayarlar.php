<?php
    include("header.php");
    $ayar_sorgu = $baglanti->query("SELECT * FROM ayarlar WHERE ayar_id ='1'");
    $ayar_row = mysqli_fetch_array($ayar_sorgu);
?>

<script>
    function isValid(frm) {
        var ad = frm.cat_adi.value;
        if (ad == null || ad == "" || ad.length < 3) {
            alert("Kategori Adı 3 karakterden küçük olamaz.");
            return false;
        }
        return true;
    }

    function onay() {
        if (confirm("Kategoriyi gerçekten silmek ister misiniz?"))
            return true;
        else 
            return false;
    }
</script>
<style>
/* Form alanlarını gizlemek için */
.hidden {
  display: none;
}
</style>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">
			
			
			<?php if ($geldigi_yer == "$url/backadmins/ayarlar.php") { //Ayarlar başlangıç?>
            <!-- Site Yönetimi -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Site Yönetimi</h5>
                </div>
                <div class="card-body">
                        <form method="post" action="ayarlar.php">
                            <h3>SEO / İçerik Bilgileri</h3>
                            <div class="mb-3">
                                <label class="form-label">Site Başlığı</label>
                                <input name="site_adi" id="site_adi" value="<?php echo $ayar_row["site_adi"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mağaza Adı</label>
                                <input name="magaza_adi" id="magaza_adi" value="<?php echo $ayar_row["magaza_adi"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Anahtar Kelimeler</label>
                                <input name="site_keyword" id="site_keyword" value="<?php echo $ayar_row["site_keyword"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Site SEO Açıklaması</label>
                                <input name="site_desc" id="site_desc" value="<?php echo $ayar_row["site_desc"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Site URL</label>
                                <input name="site_url" id="site_url" value="<?php echo $ayar_row["site_url"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Anasayfa Başlığı (Title)</label>
                                <input name="facebook" id="facebook" value="<?php echo $ayar_row["facebook"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Menü Altı Yazı</label>
								<input name="headeryazi" id="headeryazi" value="<?php echo $ayar_row["tema_tercihi"]; ?>" class="form-control">
                            </div>

                            <h3>İletişim Ayarları</h3>
                            <div class="mb-3">
                                <label class="form-label">Mağazanızın Adresi</label>
                                <input name="magaza_adresi" id="magaza_adresi" value="<?php echo $ayar_row["magaza_adresi"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mağazanızın Telefon</label>
                                <input name="magaza_tlf" id="magaza_tlf" value="<?php echo $ayar_row["magaza_tlf"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">E-Mail</label>
                                <textarea style="height:250px;" name="magaza_email" class="form-control"><?php echo $ayar_row["magaza_email"]; ?></textarea>
                            </div>

                            <h3>Gelişmiş Ayarlar</h3>
							<?php
							// Değerleri parçalayalım
							list($bg_color, $hover_color) = explode(',', $ayar_row['google']);

							// # ekleyelim çünkü veritabanında # yoksa color inputlar tanımaz
							$bg_color = '#' . trim($bg_color);
							$hover_color = '#' . trim($hover_color);
							?>

							<!-- 🎨 Renk seçim inputları -->
							<div class="mb-3">
							  <label class="form-label">Site Arkaplan Rengi</label>
							  <input type="color" value="<?php echo $bg_color; ?>" name="bgcolor" id="bgcolor" class="form-control form-control-color">
							</div>

							<div class="mb-3">
							  <label class="form-label">Site Hover Rengi</label>
							  <input type="color" value="<?php echo $hover_color; ?>" name="hover_color" id="hover_color" class="form-control form-control-color">
							</div>

							<script>
							// 🎨 Renk değiştiğinde, input value'yu (# olmadan) düzenle
							document.getElementById('bgcolor').addEventListener('input', function() {
							  this.value = this.value.toUpperCase();
							});
							document.getElementById('hover_color').addEventListener('input', function() {
							  this.value = this.value.toUpperCase();
							});
							</script>

                            <div class="mb-3">
                                <label class="form-label">Bağlantı Türü</label>
                                <select name="port" class="form-control">
                                    <option value="http" <?php if($ayar_row["port"] == "http") echo "selected"; ?>>HTTP</option>
                                    <option value="https" <?php if($ayar_row["port"] == "https") echo "selected"; ?>>HTTPS</option>
                                </select>
                            </div>

                            <h3>Sosyal Medya Ayarları</h3>
                            <div class="mb-3">
                                <label class="form-label">Facebook Linkiniz</label>
                                <input name="fb" id="fb" value="<?php echo $ayar_row["fb"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">İnstagram Linkiniz</label>
                                <input name="ins" id="ins" value="<?php echo $ayar_row["ins"]; ?>" class="form-control">
                            </div>

                            <h3>Para Birimi Ayarları</h3>
                            <select name="paraBirimi" class="form-control">
                                <option value="TL" <?php if($ayar_row["para_birimi"] == "TL") echo "selected"; ?>>TRY</option>
                                <option value="USD" <?php if($ayar_row["para_birimi"] == "USD") echo "selected"; ?>>USD</option>
                            </select>

                            <input type="submit" name="ayar_guncelle" value="Ayarları Güncelle" class="btn btn-primary">
                        </form>
                </div>
            </div>
			
			<?php
			// Form gönderildiyse:
			if (isset($_POST['ayar_guncelle'])) {

				// Form verilerini al
				$site_adi       = $_POST['site_adi'];
				$magaza_adi     = $_POST['magaza_adi'];
				$site_keyword   = $_POST['site_keyword'];
				$site_desc      = $_POST['site_desc'];
				$site_url       = $_POST['site_url'];
				$facebook       = $_POST['facebook'];
				$headeryazi     = $_POST['headeryazi'];
				$magaza_adresi  = $_POST['magaza_adresi'];
				$magaza_tlf     = $_POST['magaza_tlf'];
				$magaza_email   = $_POST['magaza_email'];
				$port           = $_POST['port'];
				$fb             = $_POST['fb'];
				$ins            = $_POST['ins'];
				$paraBirimi     = $_POST['paraBirimi'];

				// 🎨 Renk değerlerini # işaretsiz ve virgülle birleştir
				$bgcolor     = ltrim($_POST['bgcolor'], '#');
				$hover_color = ltrim($_POST['hover_color'], '#');
				$google      = $bgcolor . ',' . $hover_color;

				// Güncellenecek ID (tek satır varsa genelde 1 olur)
				$ayar_id = 1;

				// Veritabanını güvenli şekilde güncelle
				$sql = "UPDATE ayarlar SET
							site_adi = ?,
							magaza_adi = ?,
							site_keyword = ?,
							site_desc = ?,
							site_url = ?,
							facebook = ?,
							tema_tercihi = ?,
							magaza_adresi = ?,
							magaza_tlf = ?,
							magaza_email = ?,
							google = ?,
							port = ?,
							fb = ?,
							ins = ?,
							para_birimi = ?
						WHERE ayar_id = ?";

				$stmt = $baglanti->prepare($sql);
				$stmt->bind_param(
					"sssssssssssssssi",
					$site_adi,
					$magaza_adi,
					$site_keyword,
					$site_desc,
					$site_url,
					$facebook,
					$headeryazi,
					$magaza_adresi,
					$magaza_tlf,
					$magaza_email,
					$google,
					$port,
					$fb,
					$ins,
					$paraBirimi,
					$ayar_id
				);

				if ($stmt->execute()) {
					echo "<script type='text/javascript'>alert('Ayarlarınız başarıyla değiştirildi.');</script>";
					echo "<script>location.href='ayarlar.php';</script>";
				} else {
					echo "<script type='text/javascript'>alert('Güncelleme hatası : " . addslashes($stmt->error) . "');</script>";
				}

				$stmt->close();
			}
			?>

			<?php } //Ayarlar Bitiş ?>
			
			
			
			
			
			<?php if ($geldigi_yer == "$url/backadmins/ayarlar.php?sub=password") { ?>
            <!-- Şifre Ayarları -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Şifre Ayarları</h5>
                </div>
                <div class="card-body">
                        <form method="post" action="">
                            <div class="mb-3">
                                <label class="form-label">Kullanıcı Adı</label>
                                <input name="yetkil_user_name" id="yetkil_user_name" value="<?php echo $ayar_row["yetkil_user_name"]; ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Şifre</label>
                                <input name="yetkili_password" id="yetkili_password" type="password" class="form-control">
                            </div>
                            <input type="submit" name="sifre_guncelle" value="Ayarları Güncelle" class="btn btn-primary">
                        </form>
                    
                </div>
            </div>
			<?php 
				if (isset($_POST['sifre_guncelle'])) {
				$yetkil_user_name = trim($_POST['yetkil_user_name']);
				$yetkili_password = trim($_POST['yetkili_password']);

				// Şifre boş değilse hashle (güvenlik için)
				if (!empty($yetkili_password)) {
					$hashed_password = password_hash($yetkili_password, PASSWORD_BCRYPT);
				} else {
					// Boş bırakıldıysa mevcut şifreyi koru
					$query = $baglanti->query("SELECT yetkili_password FROM ayarlar LIMIT 1");
					$row = $query->fetch_assoc();
					$hashed_password = $row['yetkili_password'];
				}

				$stmt = $baglanti->prepare("UPDATE ayarlar SET yetkil_user_name = ?, yetkili_password = ? WHERE ayar_id = 1");
				$stmt->bind_param("ss", $yetkil_user_name, $hashed_password);

				if ($stmt->execute()) {
					echo "<script type='text/javascript'>alert('Şifre ayarları başarıyla güncellendi.');</script>";
					echo "<script>location.href='ayarlar.php?sub=password';</script>";
				} else {
					echo "<script type='text/javascript'>alert('Güncelleme başarısız: " . addslashes($stmt->error) . "');</script>";
				}

				$stmt->close();
			}
			
			} ?>
			
			<?php if ($geldigi_yer == "$url/backadmins/ayarlar.php?sub=secenekler") { 
			$secenekQuery = $baglanti->query("SELECT * FROM secenekler WHERE id ='1'");
			$secenekRow = mysqli_fetch_array($secenekQuery);
			?>
            <!-- Seçenekler -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Seçenekler</h5>
                </div>
                <div class="card-body">
                    
                        <form method="post" action="ayarlar.php?sub=secenekler">
                            <h3>Genel Ayarlar</h3>
							
							<div class="mb-3">
                                <label class="form-label">Kategorilerde Görünecek Ürün Sayısı</label>
                                <input name="kategori_urun_sayisi" id="kategori_urun_sayisi" value="<?php echo $secenekRow["kategori_urun_sayisi"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Anasayfada Görünecek Ürün Sayısı</label>
                                <input name="anasayfa_urun_sayisi" id="anasayfa_urun_sayisi" value="<?php echo $secenekRow["anasayfa_urun_sayisi"]; ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ücretsiz Kargo Limiti</label>
                                <input name="ucretsiz_kargo_limit" id="ucretsiz_kargo_limit" value="<?php echo $secenekRow["ucretsiz_kargo_limit"]; ?>" class="form-control">
                            </div>
							
							<div class="mb-3">
                                <label class="form-label">Standart Kargo Ücreti</label>
                                <input name="standart_kargo" id="standart_kargo" value="<?php echo $secenekRow["standart_kargo_fiyati"]; ?>" class="form-control">
                            </div>
							
							<div class="mb-3">
                                <label class="form-label">Havale ile Ödeme</label>
							<select class="form-control" name="havaleOdeme">
							<?php if($secenekRow["havale"] == 1) { ?>
							<option value="1">Aktif</option>
							<option value="0">Pasif</option>
							<?php } else { ?>
							<option value="0">Pasif</option>
							<option value="1">Aktif</option>
							<?php } ?>
							</select>
                            </div>
							
							
							<div class="mb-3">
							  <label class="form-label me-2">Kredi Kartı ile Ödeme</label>
							  <label class="switch">
								<input type="checkbox" id="kkartiOdeme" name="kkartiOdeme"
								  <?php echo ($secenekRow["kredi_karti_odeme"] == 1) ? 'checked' : ''; ?>>
								<span class="slider"></span>
							  </label>
							</div>
							
							
							<!-- Bu kısım sadece checkbox aktifken görünecek -->
							<div id="kkartiFormlar" class="hidden">
							  <div class="mb-3">
								<label class="form-label">İyzico Api Key</label>
								<input type="text" class="form-control" value="<?php echo $secenekRow["iyzico_api_1"]; ?>" name="iyzicoApiKey">
							  </div>
							  <div class="mb-3">
								<label class="form-label">İyzico Api Password</label>
								<input type="text" class="form-control" value="<?php echo $secenekRow["iyzico_api_2"]; ?>" name="iyzicoApiPassword">
							  </div>
							  <div class="mb-3">
								<label class="form-label">İyzico Mod</label>
								<select name="iyzicoMod" class="form-control">
								<?php if($secenekRow["iyzico_mod"] == "live") { ?>
								<option value="live">Canlı</option>
								<option value="test">Test</option>
								<?php } else { ?>
								<option value="test">Test</option>
								<option value="live">Canlı</option>
								<?php } ?>
								</select>
							  </div>
							</div>
							
							<script>
							const checkbox = document.getElementById('kkartiOdeme');
							const formlar = document.getElementById('kkartiFormlar');

							// 🔹 Sayfa yüklendiğinde ilk durumu kontrol et
							window.addEventListener('DOMContentLoaded', () => {
							  if (checkbox.checked) {
								formlar.classList.remove('hidden');
							  } else {
								formlar.classList.add('hidden');
							  }
							});

							// 🔹 Değişiklikte görünür/gizli yap
							checkbox.addEventListener('change', function() {
							  if (this.checked) {
								formlar.classList.remove('hidden');
							  } else {
								formlar.classList.add('hidden');
							  }
							});
							</script>
						
							<div class="mb-3">
                                <label class="form-label">Mail Host</label>
                                <input name="mail_host" id="mail_host" value="<?php echo $secenekRow["mail_host"]; ?>" class="form-control">
                            </div>
							
							<div class="mb-3">
                                <label class="form-label">Mail Kullanıcı Adı</label>
                                <input name="mail_kullanici_adi" id="mail_kullanici_adi" value="<?php echo $secenekRow["mail_kullanici_adi"]; ?>" class="form-control">
                            </div>
							
							<div class="mb-3">
                                <label class="form-label">Mail Şifre</label>
                                <input name="mail_sifre" id="mail_sifre" value="<?php echo $secenekRow["mail_sifre"]; ?>" class="form-control">
                            </div>
							
							<div class="mb-3">
                                <label class="form-label">Mail Port</label>
                                <input name="mail_port" id="mail_port" value="<?php echo $secenekRow["mail_port"]; ?>" class="form-control">
                            </div>
							
                            <input type="submit" name="secenek_guncelle" value="Seçenekleri Güncelle" class="btn btn-primary">
                        </form>
                    
                </div>
            </div>
			<?php 
				if (isset($_POST["secenek_guncelle"])) {
					// Form verilerini alalım
					$kategori_urun_sayisi = $_POST["kategori_urun_sayisi"];
					$anasayfa_urun_sayisi = $_POST["anasayfa_urun_sayisi"];
					$ucretsiz_kargo_limit = $_POST["ucretsiz_kargo_limit"];
					$standart_kargo = $_POST["standart_kargo"];
					$havaleOdeme = $_POST["havaleOdeme"];
					$kkartiOdeme = isset($_POST["kkartiOdeme"]) ? 1 : 0;
					$iyzicoApiKey = $_POST["iyzicoApiKey"];
					$iyzicoApiPassword = $_POST["iyzicoApiPassword"];
					$iyzicoMod = $_POST["iyzicoMod"];
					$mail_host = $_POST["mail_host"];
					$mail_kullanici_adi = $_POST["mail_kullanici_adi"];
					$mail_sifre = $_POST["mail_sifre"];
					$mail_port = $_POST["mail_port"];

					// Güncelleme sorgusu
					$stmt = $baglanti->prepare("
						UPDATE secenekler SET
							kategori_urun_sayisi = ?,
							anasayfa_urun_sayisi = ?,
							ucretsiz_kargo_limit = ?,
							standart_kargo_fiyati = ?,
							havale = ?,
							kredi_karti_odeme = ?,
							iyzico_api_1 = ?,
							iyzico_api_2 = ?,
							iyzico_mod = ?,
							mail_host = ?,
							mail_kullanici_adi = ?,
							mail_sifre = ?,
							mail_port = ?
						WHERE id = 1
					");

					$stmt->bind_param(
						"iiidisssssssi",
						$kategori_urun_sayisi,
						$anasayfa_urun_sayisi,
						$ucretsiz_kargo_limit,
						$standart_kargo,
						$havaleOdeme,
						$kkartiOdeme,
						$iyzicoApiKey,
						$iyzicoApiPassword,
						$iyzicoMod,
						$mail_host,
						$mail_kullanici_adi,
						$mail_sifre,
						$mail_port
					);

					if ($stmt->execute()) {
						echo "<script type='text/javascript'>alert('Seçenekler başarıyla güncellendi.');</script>";
						echo "<script>location.href='ayarlar.php?sub=secenekler';</script>";
					} else {
						echo "<script type='text/javascript'>alert('Güncelleme başarısız: " . addslashes($stmt->error) . "');</script>";
					}

					$stmt->close();
				}
			
			} ?>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
