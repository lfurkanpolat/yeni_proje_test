<?php

    include("header.php");

    /*Resim durumları 0 ana resim, 1 thumbnail, 2 ekstra resim, bir de varyantlı resim olacak*/

    // Formdan gelen verileri işleme
    if (isset($_POST['urun_adi'])) {
        // Güvenli veritabanı işlemleri için Prepared Statements
        $urun_name = mysqli_real_escape_string($baglanti, str_replace("'", " ", $_POST['urun_adi']));
        $urun_detays = mysqli_real_escape_string($baglanti, str_replace("'", " ", $_POST['urun_detay']));
		$urunDetayKisa = mysqli_real_escape_string($baglanti, str_replace("'", " ", $_POST['urunDetayKisa']));
        $slug = mysqli_real_escape_string($baglanti, $_POST["slug"]);
        $stok_kodu = mysqli_real_escape_string($baglanti, $_POST['stok_kodu']);
        $adet = (int)$_POST['adet'];
        $maliyet_fiyat = (float)$_POST['maliyet_fiyat'];
        $urun_fiyati = (float)$_POST['urun_fiyati'];
        $indirim = (float)$_POST['indirim'];
        $urun_cat = (int)$_POST['urun_cat'];
        $brand_id = (int)$_POST['brand_id'];
        $etiket = mysqli_real_escape_string($baglanti, $_POST['etiket']);
        $gtin = mysqli_real_escape_string($baglanti, $_POST['gtin']);
		$mpn = mysqli_real_escape_string($baglanti, $_POST['mpn']);
		$meteryal = mysqli_real_escape_string($baglanti, $_POST['meteryal']);
        // Ürün ekleme sorgusu
        $query = "INSERT INTO urunler (stok_kodu, urun_adi, urun_detay, urunDetayKisa, stok_adet, kdv_orani, maliyet, urun_fiyati, indirimli_fiyat, kategori, slug, crateDate, updateDate, brandId, gtin, mpn, meteryal)
          VALUES ('$stok_kodu', '$urun_name', '$urun_detays', '$urunDetayKisa', $adet, 0, $maliyet_fiyat, $urun_fiyati, $indirim, $urun_cat, '$slug', NOW(), NOW(), '$brand_id', '$gtin', '$mpn', '$meteryal')";
        $baglanti->query($query);
        $post_id = $baglanti->insert_id;

        // Etiketleri işleme
		if (isset($_POST["etiket"])) {
			$ayir = explode(',', $etiket);
			foreach ($ayir as $etiketim) {
				$etiketim = trim($etiketim);
				$etiket_query = "INSERT INTO tags (meta, post_id) VALUES (?, ?)";
				$stmt = $baglanti->prepare($etiket_query);
				$stmt->bind_param('si', $etiketim, $post_id);
				$stmt->execute();
			}
		}

        // Merchant işlemi
        if (isset($_POST["nr_2"])) {
            $merchant_query = "INSERT INTO merchant (urun_id, gproductcategory) VALUES (?, ?)";
            $stmt = $baglanti->prepare($merchant_query);
            $stmt->bind_param('ss', $stok_kodu, $_POST['merchant_category']);
            $stmt->execute();
        }

        // Resim Yükleme İşlemleri
		if (isset($_FILES['resim']['name']) && is_array($_FILES['resim']['name'])) {
			$upload_dir = "../resimler/";

			foreach ($_FILES['resim']['name'] as $key => $resim_adi) {
				if ($_FILES['resim']['error'][$key] == 0) {

					$file_name = basename($_FILES['resim']['name'][$key]);
					$file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
					$new_file_name = $slug . '-' . time() . '-' . $key . '.' . $file_ext;
					$file_path = $upload_dir . $new_file_name;

					$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
					$file_type = $_FILES['resim']['type'][$key];

					if (in_array($file_type, $allowed_types)) {
						if (move_uploaded_file($_FILES['resim']['tmp_name'][$key], $file_path)) {

							list($width, $height) = getimagesize($file_path);
							$target_width  = 500;
							$target_height = 650;

							// 🔹 Kaynak resmi oluştur
							switch ($file_ext) {
								case 'jpg':
								case 'jpeg':
									$source = imagecreatefromjpeg($file_path);
									break;
								case 'png':
									$source = imagecreatefrompng($file_path);
									break;
								case 'gif':
									$source = imagecreatefromgif($file_path);
									break;
								default:
									continue 2;
							}

							// Ana resim kırpma veya boyutlandırma
							list($width, $height) = getimagesize($file_path);

							$main = imagecreatetruecolor($target_width, $target_height);
							$white = imagecolorallocate($main, 255, 255, 255);
							imagefilledrectangle($main, 0, 0, $target_width, $target_height, $white);

							// Sadece boyutlandır (kırpma yok)
							imagecopyresampled(
								$main, $source,
								0, 0, 0, 0,
								$target_width, $target_height,
								$width, $height
							);
							imagejpeg($main, $file_path, 100);
							$stmt = $baglanti->prepare("INSERT INTO urun_resimleri 
								(urun_id, resim_rul, resim_turu, resim_etiketi) 
								VALUES (?, ?, 0, 0)");
							$stmt->bind_param('is', $post_id, $new_file_name);
							$stmt->execute();

							// 🔹 SADECE İLK RESİM → thumbnail oluştur
							if ($key == 0) {
								$thumb_width = 280;
								$thumb_height = 370;
								$thumb_path = $upload_dir . "thumbnail-" . $new_file_name;

								// 🔹 Kaynak resmi oluştur
								$source_thumb = imagecreatefromjpeg($file_path);
								list($width, $height) = getimagesize($file_path);

								// 🔹 Oranları hesapla
								$src_ratio = $width / $height;
								$target_ratio = $thumb_width / $thumb_height;

								if ($src_ratio > $target_ratio) {
									// Görsel daha geniş → yüksekliği sabit tut, genişliği orana göre ayarla
									$new_height = $thumb_height;
									$new_width  = intval($thumb_height * $src_ratio);
								} else {
									// Görsel daha dar veya dik → genişliği sabit tut, yüksekliği orana göre ayarla
									$new_width  = $thumb_width;
									$new_height = intval($thumb_width / $src_ratio);
								}

								// 🔹 Görseli ortalamak için koordinatlar
								$dst_x = intval(($thumb_width - $new_width) / 2);
								$dst_y = intval(($thumb_height - $new_height) / 2);

								// 🔹 Yeni beyaz zeminli tuval
								$thumb = imagecreatetruecolor($thumb_width, $thumb_height);
								$white = imagecolorallocate($thumb, 255, 255, 255);
								imagefilledrectangle($thumb, 0, 0, $thumb_width, $thumb_height, $white);

								// 🔹 Kaynağı beyaz zemin üzerine yerleştir (orantılı)
								imagecopyresampled(
									$thumb, $source_thumb,
									$dst_x, $dst_y,
									0, 0,
									$new_width, $new_height,
									$width, $height
								);

								// 🔹 Kaydet
								imagejpeg($thumb, $thumb_path, 100);

								// 🔹 Veritabanına kaydet
								$thumbnail_name = "thumbnail-" . $new_file_name;
								$stmt = $baglanti->prepare("INSERT INTO urun_resimleri 
									(urun_id, resim_rul, resim_turu, resim_etiketi) 
									VALUES (?, ?, 1, 1)");
								$stmt->bind_param('is', $post_id, $thumbnail_name);
								$stmt->execute();

								// 🔹 Belleği temizle
								imagedestroy($thumb);
								imagedestroy($source_thumb);
							}
							// 🔹 Bellek temizliği
							imagedestroy($source);
							imagedestroy($main);
						}
					}
				}
			}
		} 
    }

?>
<script>
    function addUploadField() {
        // Yeni bir input alanı oluştur
        var newField = document.createElement('div');
        newField.classList.add('input-group'); // Gruplama sınıfı ekle

        // Yeni dosya input elemanını oluştur
        var fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.name = 'resim[]';
        fileInput.accept = 'image/*';
        fileInput.classList.add('form-control');
        
        // Yeni silme butonu oluştur
        var removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.classList.add('btn', 'btn-danger');
        removeButton.textContent = '-'; // Buton üzerinde "-"

        // Silme butonuna tıklanınca input alanını sil
        removeButton.onclick = function() {
            newField.remove(); // Yükleme alanını kaldır
        };

        // Yeni input alanını ve silme butonunu gruba ekle
        newField.appendChild(fileInput);
        newField.appendChild(removeButton);

        // Yükleme alanlarını tutan div'e ekle
        var uploadFieldsDiv = document.getElementById('uploadFields');
        uploadFieldsDiv.appendChild(newField);
    }
	 function generateCode() {
        // A ile başlayacak 4 haneli rastgele bir sayı
        var part1 = 'A' + Math.floor(Math.random() * 10000);  // 0-9999 arasında rastgele sayı
        
        // C ile başlayacak 4 haneli rastgele bir sayı
        var part2 = 'C' + Math.floor(Math.random() * 10000);  // 0-9999 arasında rastgele sayı

        // Tam stok kodu oluştur
        var stokKodu = part1 + part2;

        // Stok kodunu input alanına yaz
        document.getElementById('stok_kodu').value = stokKodu;
    }
</script>

<!-- Form Kısmı -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Yeni Ürün Ekle</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="productAdd.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Ürün Adı</label>
                            <input type="text" name="urun_adi" id="urun_adi" class="form-control" required minlength="4" oninput="generateSlug()">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" required readonly>
                        </div>

						<div class="mb-3">
						  <label class="form-label">Ürün Detayları</label>
						  <!-- textarea CKEditor ile değiştirilecek -->
						  <textarea id="editor" name="urun_detay"></textarea>
						</div>

						<div class="mb-3">
						  <label class="form-label">Ürün Detay SEO (Önerilen 160 Karekter) <small id="charCount" class="form-text text-muted">0 Karekter</small></label>
						  <input type="text" name="urunDetayKisa" id="urunDetayKisa" class="form-control" required minlength="4" oninput="updateCharacterCount()">
						</div>

						<script>
						  let myEditorInstance = null;

						  // CKEditor'u sadece bir kez oluşturuyoruz
						  ClassicEditor.create(document.querySelector('#editor'))
							.then(editor => {
							  myEditorInstance = editor;

							  // İlk sefer yüklenince doluysa SEO alanına yaz
							  updateSeoFromEditor();

							  // Editor değiştiğinde SEO alanını güncelle
							  editor.model.document.on('change:data', () => {
								updateSeoFromEditor();
							  });
							})
							.catch(error => {
							  console.error('CKEditor create error:', error);
							});

						  // HTML içinden düz metin çıkarma ve ilk 160 karakteri alıp input'a yazma
						  function updateSeoFromEditor() {
							if (!myEditorInstance) return;

							// CKEditor'dan HTML al
							const html = myEditorInstance.getData() || '';

							// HTML etiketlerini çıkar (basit regex ile)
							const text = html.replace(/<[^>]*>/g, '')   // HTML tag'larını sil
											 .replace(/\s+/g, ' ')      // Çoklu boşlukları tek boşluğa çevir
											 .trim();

							// İlk 160 karakteri al
							const seo = text.slice(0, 160);

							// Input'a yaz
							const input = document.getElementById('urunDetayKisa');
							if (input) input.value = seo;
						  }

							// Karakter sayısını güncelleme fonksiyonu
							function updateCharacterCount() {
								const input = document.getElementById('urunDetayKisa');
								const charCount = document.getElementById('charCount');
								
								if (input && charCount) {
									const count = input.value.length;  // Input'taki karakter sayısını al
									charCount.textContent = `${count} Karekter`;  // Karakter sayısını etikette göster
								}
							}
							window.onload = function() {
								updateCharacterCount(); // Sayfa yüklendiğinde karakter sayısını güncelle
							};
						</script>

						<div class="mb-3">
                            <label class="form-label">Marka</label>
                            <select name="brand_id" id="brand_id" class="form-select" required>
                                <?php 
                                    $brand_query = $baglanti->query("SELECT * FROM brand");
                                    while ($brand_row = mysqli_fetch_assoc($brand_query)) {
                                        echo "<option value='{$brand_row['id']}'>{$brand_row['name']}</option>"; 
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok Kodu</label>
                            <div class="d-flex">
                                <input type="text" id="stok_kodu" name="stok_kodu" class="form-control me-2" required>
                                <button type="button" class="btn btn-success" onclick="generateCode()">Kod Üret</button>
                            </div>
                        </div>

						<div class="mb-3">
                            <label class="form-label">GTIN (Barkod)</label>
                            <div class="d-flex">
                                <input type="text" id="gtin" name="gtin" class="form-control me-2" >
                            </div>
                        </div>
						
						<div class="mb-3">
                            <label class="form-label">MPN Model Numarası</label>
                            <div class="d-flex">
                                <input type="text" id="mpn" name="mpn" class="form-control me-2" >
                            </div>
                        </div>
						
						<div class="mb-3">
                            <label class="form-label">Meteryal</label>
                            <div class="d-flex">
                                <input type="text" id="meteryal" name="meteryal" class="form-control me-2" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Adedi</label>
                                <input type="number" name="adet" id="adet" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Maliyet (₺)</label>
                                <input type="number" step="0.01" name="maliyet_fiyat" id="maliyet_fiyat" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ürün Fiyatı (₺)</label>
                                <input type="number" step="0.01" name="urun_fiyati" id="urun_fiyati" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">İndirimli Fiyat (₺)</label>
                                <input type="number" step="0.01" name="indirim" id="indirim" value="0.00" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Etiketler</label>
                            <input type="text" name="etiket" id="etiket" class="form-control" placeholder="Örn: Dizüstü Bilgisayar, Laptop, Notebook">
                        </div>

                        <div class="mb-3">
    <label class="form-label">Ürün Resmi</label>
    <div id="uploadFields">
        <input type="file" name="resim[]" accept="image/*" class="form-control" required>
    </div>
    <button type="button" class="btn btn-primary mt-2" onclick="addUploadField()">+</button>
</div>

                        <div class="mb-3">
                            <label class="form-label">Ürün Kategorisi</label>
                            <select name="urun_cat" id="urun_cat" class="form-select">
                                <?php 
                                    $cat_sorgu = $baglanti->query("SELECT * FROM menu"); 
                                    while ($cat_row = mysqli_fetch_assoc($cat_sorgu)) {
                                        echo "<option value='{$cat_row['id']}'>{$cat_row['menu']}</option>"; 
                                    }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
							<label class="form-label me-2">Google Merchant'a Ekle?</label>
							<label class="switch">
								<input type="checkbox" id="merchantCheck" name="nr_2">
								<span class="slider"></span>
							</label>
						</div>

                        <div class="mb-3 merchant-category d-none">
                            <label class="form-label">Merchant Kategorisi</label>
                            <select name="merchant_category" id="merchant_category" class="form-select">
                                <?php 
                                    $merchant_cat_query = $baglanti->query("SELECT * FROM merchant_category"); 
                                    while ($merchant_cat_row = mysqli_fetch_assoc($merchant_cat_query)) {
                                        echo "<option value='{$merchant_cat_row['merchant_id']}'>{$merchant_cat_row['merchant_new_name']}</option>"; 
                                    }
                                ?>
                            </select>
                        </div>

                        <script>
                            const check = document.getElementById('merchantCheck');
                            const section = document.querySelector('.merchant-category');
                            check.addEventListener('change', () => {
                                section.classList.toggle('d-none', !check.checked);
                            });
                        </script>

                        <div class="text-end mt-4">
                            <button type="submit" name="urun_ekle" class="btn btn-success px-4">Ürünü Ekle</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
