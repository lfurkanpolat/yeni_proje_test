<?php include("header.php"); ?>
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

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

					
<?php if ($geldigi_yer == "$url/backadmins/brands.php?islem=ekle") { 

if(isset($_POST["markaEkle"])) {
							$markaAdi = addslashes($_POST["markaAdi"]);
							$markaSlug = str_replace("'", " ", $_POST['markaSlug']);   
							$markaAdiSon = mysqli_real_escape_string($baglanti, $markaAdi);
							$markaSlugSon = mysqli_real_escape_string($baglanti, $markaSlug);
							$baglanti->query("INSERT INTO brand (name, slug) VALUES ('$markaAdiSon', '$markaSlugSon')");
							echo "<script>alert('Marka başarıyla eklenmiştir.')</script>";
							echo "<script>location.href='brands.php';</script>";
						}
?>
            <!-- Yeni Kategori Ekleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Yeni Marka Ekle</h5>
                </div>
                <div class="card-body">
                        <form name="markaEkle" method="post" action="">
                            <div class="mb-3">
                                <label class="form-label">Marka Adı</label>
                                <input name="markaAdi" id="markaAdi" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Marka Slug</label>
                                <input name="markaSlug" id="markaSlug" class="form-control">
                            </div>
                            <input type="submit" name="markaEkle" value="Marka Ekle" class="btn btn-primary">
                        </form>
                 </div>
				 </div>
<?php } ?>
<?php 
if(isset($_GET["update"])) {
$updateBrands = $_GET["update"];
if ($geldigi_yer == "$url/backadmins/brands.php?update=$updateBrands") { 
?>
			<!-- Kategori Güncelleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Marka Bilgilerini Güncelle</h5>
                </div>
                <div class="card-body">

                    
                    <?php 
					$brandQuery = $baglanti->query("SELECT * FROM brand WHERE id='$updateBrands'"); 
                    $brandRow = mysqli_fetch_array($brandQuery);
					
                        if (isset($_POST["brandUpdate"])) {
                            $aciklama = addslashes($_POST["cat_aciklama"]);
                            $baglanti->query("UPDATE brand SET name='" . mysqli_real_escape_string($baglanti, $_POST['markaAdi']) . "', slug='" . mysqli_real_escape_string($baglanti, $_POST['markaSlug']) . "' WHERE id=" . $_GET['update']);
                            echo "<script>alert('Marka bilgileri başarıyla güncellenmiştir.')</script>";
                            echo "<script>location.href='brands.php';</script>";
                        }
					
                    ?>
                        <form name="brandUpdate" method="post" action="">
                            <div class="mb-3">
                                <label class="form-label">Marka Adı</label>
                                <input name="markaAdi" id="markaAdi" class="form-control" value="<?php echo isset($brandRow["name"]) ? htmlspecialchars($brandRow["name"], ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Marka Slug</label>
                                <input name="markaSlug" id="markaSlug" class="form-control" value="<?php echo isset($brandRow["slug"]) ? htmlspecialchars($brandRow["slug"], ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                            </div>
                            
                            <input type="submit" name="brandUpdate" value="Marka Güncelle" class="btn btn-primary">
                        </form>
                </div>
            </div>
<?php } }  ?>
<?php if ($geldigi_yer == "$url/backadmins/brands.php") { ?>
            <!-- Kategorileri Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Markaları Yönet</h5>
					<a href="brands.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Marka ID</th>
                                <th>Marka Adı</th>
                                <th>Slug</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $brandsList = $baglanti->query("SELECT * FROM brand");
                            while ($brandsRow = mysqli_fetch_array($brandsList)) { 
                            ?>
                                <tr class="odd gradeX">
                                    <td><?php echo htmlspecialchars($brandsRow["id"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($brandsRow["name"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($brandsRow["slug"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
										<a onclick="return onay();" href="delete.php?islem=brands&id=<?php echo htmlspecialchars($brandsRow["id"], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                        <a href="brands.php?update=<?php echo htmlspecialchars($brandsRow["id"], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Düzenle
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
<?php } ?>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
