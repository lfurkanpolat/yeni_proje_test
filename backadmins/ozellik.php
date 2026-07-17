<?php include("header.php"); ?>
<script>
    function onay() {
        if (confirm("Seçili özelliği gerçekten silmek ister misiniz?"))
            return true;
        else 
            return false;
    }
</script>
<script>
function isValid(frm){
    var ad = frm.baslik.value;
    var ozellik = frm.ozellik.value;
    var adet = frm.adet.value;
    if (ad == null || ad == ""){ 
        alert("Lütfen geçerli bir başlık giriniz.");
        return false;
    }
    if (ozellik == null || ozellik == ""){ 
        alert("Lütfen geçerli bir özellik giriniz.");
        return false;
    }
    if (adet == null || adet == ""){ 
        alert("Lütfen geçerli adet giriniz.");
        return false;
    }
    return true;
}        
</script>
<style>
.varyant-list {
    display: flex;
    flex-wrap: wrap; /* Ekran boyutuna göre satır başına sığmadığında yeni satıra geçer */
    gap: 5px; /* Kutucuklar arasındaki boşluk */
    justify-content: flex-start; /* Kutucukları sola hizalar */
    list-style-type: none; /* Madde işaretlerini kaldırır */
    padding: 0; /* Liste etrafındaki varsayılan boşluğu kaldırır */
    margin-buttom: 50px; /* Liste etrafındaki varsayılan boşluğu kaldırır */
}

.varyant-list li {
    background-color: #f8f9fa; /* Kutucuk rengi */
    border: 1px solid #ddd; /* Kutucuk kenarlık */
    border-radius: 8px; /* Kenarları yuvarlatma */
    padding: 15px; /* İç boşluk */
    width: 150px; /* Her bir kutunun genişliği */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Hafif gölge efekti */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Hover efektleri için geçiş */
    text-align: center; /* Metin ve ikonları ortalar */
    position: relative; /* İkonların pozisyonunu kontrol etmek için */
    overflow: hidden; /* İçeriğin taşmasını engeller */
}

.varyant-list li:hover {
    transform: translateY(-5px); /* Hover sırasında kutunun biraz yukarı kayması */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /* Hover sırasında daha belirgin gölge */
}

.varyant-list li p {
    margin: 5px 0; /* Metin arasına boşluk ekler */
    font-size: 14px; /* Metin boyutu */
}

.varyant-list li .baslik {
    font-weight: bold; /* Başlıkları kalın yap */
    color: #007bff; /* Başlık rengini mavi yap */
}



</style>

<div class="main-content">
    <div class="container-fluid py-4">
        <!-- Mevcut Ürün Varyantları -->
		<?php if ($geldigi_yer == @"$url/backadmins/ozellik.php") { ?>
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Mevcut Ürün Varyantları</h5>
            </div>
            <div class="card-body">
                    <div style="overflow: auto;">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Ürün ID</th>
                                    <th>Ürün Adı</th>
                                    <th>Özellik Başlığı</th>
                                    <th>Özellik</th>
                                    <th>Adet</th>
                                    <th>Ürün Kodu</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $ozellik_query = $baglanti->query("select * from ozellik");
                                while($ozellik_row = mysqli_fetch_array($ozellik_query)) { 
                                    $urun_id = $ozellik_row["urun"];
                                    $new_query = $baglanti->query("select * from urunler where urun_id = '$urun_id'");
                                    $new_row = mysqli_fetch_array($new_query);
                                ?>
                                    <tr>
                                        <td><?php echo $new_row["urun_id"]; ?></td>
                                        <td><?php echo $new_row["urun_adi"]; ?></td>
                                        <td><?php echo $ozellik_row["baslik"]; ?></td>
                                        <td><?php echo $ozellik_row["ozellik"]; ?></td>
                                        <td><?php echo $ozellik_row["adet"]; ?></td>
                                        <td><?php echo $new_row["stok_kodu"]; ?></td>
                                        <td>
                                            <a onclick="return onay();" href="delete.php?islem=ozellik&id=<?php echo $ozellik_row["id"]; ?>" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i> Sil
                                            </a>
                                            <a href="ozellik.php?urun_id=<?php echo $new_row["urun_id"]; ?>" class="btn btn-warning btn-sm">
                                                <i class="fa fa-pencil"></i> Düzenle
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>
		<?php } ?>

        <!-- Özellik Ekleme -->
        <?php if ($geldigi_yer == @"$url/backadmins/ozellik.php?urun_id=$_GET[urun_id]") { ?>
		<?php
			$urun_id = $_GET["urun_id"];
            $new_query = $baglanti->query("select * from urunler where urun_id = '$urun_id'");
            $new_row = mysqli_fetch_array($new_query);
		?>
            <div class="card shadow-lg border-0 mt-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Özellik Tanımla</h5>
					<a target="_blank" href="<?php echo $url."/".$new_row['slug']; ?>" class="btn btn-light btn-sm"><i class="fa fa-link"></i> Görüntüle</a>

                </div>
                <div class="card-body">
				<?php //Mevcut varyantlar varsa
				$query = $baglanti->query("SELECT * FROM ozellik WHERE urun = '$urun_id'");
				$variant_count = mysqli_num_rows($query);  // Varyant sayısını al
				
				if ($variant_count > 0) { ?>
					<ul class="varyant-list">
						<?php
						while ($row = mysqli_fetch_array($query)) {
							$id = $row["id"];
							echo '<li>';
							echo '';  // buraya resim gelebilir ileride
							echo '<div class="varyant-content">';
							echo '<p>Başlık: ' . $row["baslik"] . '</p>';
							echo '<p class="baslik">Özellik: ' . $row["ozellik"] . '</p>';
							echo '<p>Adet: ' . $row["adet"] . '</p>';
							?>
							<div class="varyant-icon"><a onclick="return onay();" href="delete.php?islem=ozellik&id=<?php echo $id; ?>"><i class="fa fa-trash-alt text-primary"></i></a> 
							<?php //Varyantın resmi varmı kontrol edelim varsa icon ekleyelim.
							$imgQuery = $baglanti->query("SELECT * FROM urun_resimleri WHERE urun_id = '$urun_id' && resim_etiketi = '$id'");
							$imgRow = mysqli_fetch_array($imgQuery);
							if ($imgRow) {
							?>
							<a target="_blank" href="<?php echo $url."/resimler/".$imgRow["resim_rul"]; ?>"><i class="fa fa-image text-primary"></i></a></div>
							<?php } ?>
							</div>
							</li>
							<?php } ?>
				</ul>
			<?php } else {
				// Eğer varyant yoksa, mesaj göster
				echo "<p>Kayıtlı varyant yok.</p>";
			}
			//Mevcut varyant bitiş
			?>
                    <form method="post" action="" onSubmit="return isValid(this)" enctype="multipart/form-data">
                        <input type="hidden" name="gizli_id" value="<?php echo $_GET["urun_id"]; ?>">
                        <div class="mb-3">
                            <label class="form-label">Ürün Adı</label>
                            <p class="text-danger"><?php echo $new_row["urun_adi"]." - "."Mevcut Stok : ".$new_row["stok_adet"]; ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Özellik Başlığı</label>
                            <input 
							<?php if ($variant_count > 0) { 
							$query = $baglanti->query("SELECT * FROM ozellik WHERE urun = '$urun_id'");
							$rowSingle = mysqli_fetch_array($query);
							?>
							value="<?php echo $rowSingle["baslik"]; ?>"
							<?php } ?>
							id="baslik" 
							name="baslik" 
							class="form-control" 
							required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Özellik</label>
                            <input name="ozellik" id="ozellik" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adet</label>
                            <input name="adet" id="adet" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Varyant Resmini Seçin</label>
                            <input type="file" size="60" name="resim" id="resim" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" name="ozellik_ekle" class="btn btn-primary">
                            Özellik Tanımla
                        </button>
                    </form>
                    <?php
if (isset($_POST["ozellik_ekle"])) {
    $urun_bul = $_POST["gizli_id"];
    $baslik   = $_POST["baslik"];
    $ozellik  = $_POST["ozellik"];
    $adet     = $_POST["adet"];

    // 🔹 Önce varyant bilgisini kaydet
    $baglanti->query("INSERT INTO ozellik (baslik, ozellik, urun, adet) 
                      VALUES ('$baslik', '$ozellik', '$urun_bul', '$adet')");
	$ozellik_id = $baglanti->insert_id;
    // 🔹 Resim yükleme işlemi
    if (!empty($_FILES['resim']['name'])) {
        $upload_dir = "../resimler/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_tmp  = $_FILES['resim']['tmp_name'];
        $file_name = basename($_FILES['resim']['name']);
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // 🔹 Benzersiz dosya adı oluştur
        $new_file_name = uniqid("varyant_") . "." . $ext;
        $file_path     = $upload_dir . $new_file_name;

        // 🔹 Dosya uzantısını kontrol et
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {

            // 🔹 Resmi yükle
            if (move_uploaded_file($file_tmp, $file_path)) {

                // 🔹 Resim boyutlandırma (gerekirse)
                list($width, $height) = getimagesize($file_path);
                $max_width  = 800;
                $max_height = 800;

                if ($width > $max_width || $height > $max_height) {
                    $ratio = min($max_width / $width, $max_height / $height);
                    $new_width  = $width * $ratio;
                    $new_height = $height * $ratio;

                    // Yeni tuval oluştur
                    $dst = imagecreatetruecolor($new_width, $new_height);
                    $src = null;
                    if ($ext == 'jpg' || $ext == 'jpeg') {
                        $src = imagecreatefromjpeg($file_path);
                    } elseif ($ext == 'png') {
                        $src = imagecreatefrompng($file_path);
                    } elseif ($ext == 'webp') {
                        $src = imagecreatefromwebp($file_path);
                    }

                    // Arka plan beyaz olsun
                    $white = imagecolorallocate($dst, 255, 255, 255);
                    imagefilledrectangle($dst, 0, 0, $new_width, $new_height, $white);

                    imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

                    // Güncellenmiş resmi kaydet
                    imagejpeg($dst, $file_path, 95);

                    imagedestroy($dst);
                    imagedestroy($src);
                }

                // 🔹 Resmi veritabanına kaydet
                $stmt = $baglanti->prepare("INSERT INTO urun_resimleri (urun_id, resim_rul, resim_turu, resim_etiketi,resim_gallery)
                                            VALUES (?, ?, 0, ?, 0)");
                $stmt->bind_param('isi', $urun_bul, $new_file_name,$ozellik_id);
                $stmt->execute();
            }
        }
    }

    echo "<script type='text/javascript'>alert('Özellik ve resim başarıyla eklendi.');</script>";
    echo "<script>location.href='ozellik.php?urun_id=" . $_GET['urun_id'] . "';</script>";
}
?>

                </div>
            </div>
        <?php } ?>
        
    </div>
</div>

<?php include("footer.php"); ?>