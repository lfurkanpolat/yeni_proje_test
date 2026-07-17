<?php
    include("header.php");

    if (isset($_GET['productId'])) {
        $urun_id = (int)$_GET['productId'];
        $urun_sorgu = $baglanti->query("SELECT * FROM urunler WHERE urun_id = $urun_id");

        // Hata kontrolü
        if (!$urun_sorgu) {
            // Hata mesajını yazdır
            die('Sorgu hatası: ' . $baglanti->error);
        }

        $urun_data = mysqli_fetch_assoc($urun_sorgu);
        if (!$urun_data) {
            // Eğer ürün bulunamazsa
            die('Ürün bulunamadı.');
        }

        // Etiketler alanı
        $etiket_sorgu = $baglanti->query("SELECT meta FROM tags WHERE post_id = $urun_id");
        $etiketler = [];
        while ($etiket_row = mysqli_fetch_assoc($etiket_sorgu)) {
            $etiketler[] = $etiket_row['meta'];
        }
        $etiket_str = !empty($etiketler) ? implode(', ', $etiketler) : ''; // Etiketleri virgülle ayırarak birleştiriyoruz, yoksa boş string
    }

    // Formdan gelen verileri işleme

    if (isset($_POST['urun_adi'])) { 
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
	$gtin = mysqli_real_escape_string($baglanti, $_POST['gtin']);
	$mpn = mysqli_real_escape_string($baglanti, $_POST['mpn']);
	$meteryal = mysqli_real_escape_string($baglanti, $_POST['meteryal']);

    // Ürün güncelleme sorgusu
    $query = "UPDATE urunler SET 
        stok_kodu = '$stok_kodu',
        urun_adi = '$urun_name',
        urun_detay = '$urun_detays',
		urunDetayKisa = '$urunDetayKisa',
        stok_adet = $adet,
        maliyet = $maliyet_fiyat,
        urun_fiyati = $urun_fiyati,
        indirimli_fiyat = $indirim,
        kategori = $urun_cat,
        slug = '$slug',
        updateDate = NOW(),
        brandId = $brand_id,
		gtin = '$gtin',
		mpn = '$mpn',
		meteryal = '$meteryal'
        WHERE urun_id = $urun_id";
    
		if ($baglanti->query($query)) {
        // Eğer update başarılı ise etiketleri işle
			if (isset($_POST['etiket'])) {
				// Kullanıcının girdiği etiketler
				$etiket_input = $_POST['etiket'];

				// Etiketleri virgülle ayır
				$etiket_array = explode(',', $etiket_input);
				$etiket_array = array_map('trim', $etiket_array); // Boşlukları temizle

				// Veritabanına kaydetme
				// Önceki etiketleri sil
				$delete_query = "DELETE FROM tags WHERE post_id = ?";
				$stmt = $baglanti->prepare($delete_query);
				$stmt->bind_param('i', $urun_id);
				$stmt->execute();

				// Yeni etiketleri ekle
				foreach ($etiket_array as $etiket) {
					$insert_query = "INSERT INTO tags (meta, post_id) VALUES (?, ?)";
					$stmt = $baglanti->prepare($insert_query);
					$stmt->bind_param('si', $etiket, $urun_id);
					$stmt->execute();
				}
			}
		// Başarılı işlem sonrası yönlendirme
        echo "<script type='text/javascript'> alert('Ürün başarıyla güncellendi.') </script>";
        echo "<script language='javascript'>location.href='productAll.php';</script>";
		}
		else {
			echo "<script type='text/javascript'> alert('Güncellerken bir sorunla karşılaşıldı.') </script>";
		}
    }
?>



<!-- Form Kısmı -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Ürün Düzenle</h5>
					<a target="_blank" href="<?php echo $url."/".$urun_data['slug']; ?>" class="btn btn-light btn-sm"><i class="fa fa-link"></i> Görüntüle</a>
                </div>
                <div class="card-body">
                    <form method="post" action="productEdit.php?productId=<?php echo $urun_id; ?>" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Ürün Adı</label>
                            <input type="text" name="urun_adi" id="urun_adi" class="form-control" value="<?php echo htmlspecialchars($urun_data['urun_adi']); ?>" required minlength="4" oninput="generateSlug()">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="<?php echo htmlspecialchars($urun_data['slug']); ?>" required>
                        </div>
						<div class="mb-3">
							<label class="form-label">Ürün Kategorisi</label>
							<select name="urun_cat" id="urun_cat" class="form-select" required>
								<?php 
								$cat_sorgu = $baglanti->query("SELECT * FROM menu"); 
								while ($cat_row = mysqli_fetch_assoc($cat_sorgu)) {
									$selected = $cat_row['id'] == $urun_data['kategori'] ? 'selected' : '';
									echo "<option value='{$cat_row['id']}' {$selected}>{$cat_row['menu']}</option>"; 
								}
								?>
							</select>
						</div>
                        <div class="mb-3">
                            <label class="form-label">Marka</label>
                            <select name="brand_id" id="brand_id" class="form-select" >
                                <?php 
                                $brand_query = $baglanti->query("SELECT * FROM brand");
                                echo "<option value=''>Marka Seçin</option>"; 

                                while ($brand_row = mysqli_fetch_assoc($brand_query)) {
                                    $selected = ($brand_row['id'] == $urun_data['brandId'] && !empty($urun_data['brandId'])) ? 'selected' : '';
                                    echo "<option value='{$brand_row['id']}' {$selected}>{$brand_row['name']}</option>"; 
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ürün Detayları</label>
                            <textarea id="editor" name="urun_detay"><?php echo htmlspecialchars($urun_data['urun_detay']); ?></textarea>
                        </div>
						
						<div class="mb-3">
						  <label class="form-label">Ürün Detay SEO (Önerilen 160 Karekter) <small id="charCount" class="form-text text-muted">0 Karekter</small></label>
                            <input type="text" name="urunDetayKisa" id="urunDetayKisa" class="form-control" value="<?php echo htmlspecialchars($urun_data['urunDetayKisa']); ?>" minlength="4" oninput="updateCharacterCount()">
                        </div>

                        <script>
                            ClassicEditor.create(document.querySelector('#editor')).catch(console.error);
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
                            <label class="form-label">Stok Kodu</label>
                            <input type="text" name="stok_kodu" class="form-control" value="<?php echo htmlspecialchars($urun_data['stok_kodu']); ?>" required>
                        </div>
						
						<div class="mb-3">
                            <label class="form-label">GTIN (Barkod)</label>
                            <input type="text" name="gtin" class="form-control" value="<?php echo htmlspecialchars($urun_data['gtin']); ?>" >
                        </div>
						
						<div class="mb-3">
                            <label class="form-label">MPN Model Numarası</label>
                            <input type="text" name="mpn" class="form-control" value="<?php echo htmlspecialchars($urun_data['mpn']); ?>" >
                        </div>
						
						<div class="mb-3">
                            <label class="form-label">Meteryal</label>
                            <input type="text" name="meteryal" class="form-control" value="<?php echo htmlspecialchars($urun_data['meteryal']); ?>" >
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Adedi</label>
                                <input type="number" name="adet" class="form-control" value="<?php echo htmlspecialchars($urun_data['stok_adet']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Maliyet (₺)</label>
                                <input type="number" step="0.01" name="maliyet_fiyat" class="form-control" value="<?php echo htmlspecialchars($urun_data['maliyet']); ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ürün Fiyatı (₺)</label>
                                <input type="number" step="0.01" name="urun_fiyati" class="form-control" value="<?php echo htmlspecialchars($urun_data['urun_fiyati']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">İndirimli Fiyat (₺)</label>
                                <input type="number" step="0.01" name="indirim" class="form-control" value="<?php echo htmlspecialchars($urun_data['indirimli_fiyat']); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Etiketler</label>
                            <input type="text" name="etiket" id="etiket" class="form-control" value="<?php echo htmlspecialchars($etiket_str); ?>" placeholder="Örn: Dizüstü Bilgisayar, Laptop, Notebook">
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" name="urun_duzenle" class="btn btn-success px-4">Ürünü Güncelle</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
