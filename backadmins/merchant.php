<?php include("header.php"); ?>

<script>
    // Ürün doğrulama fonksiyonu
    function isValid(frm) {
        var ad = frm.urun_kodu.value;
        if (ad == null || ad == "") {
            alert("Ürün Kodu boş geçilemez.");
            return false;
        }
        return true;
    }

    // Silme işlemi için onay fonksiyonu
    function onay() {
        return confirm("Feedi gerçekten silmek ister misiniz?");
    }
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

            <!-- Merchant Tekil Ürün Güncelleme -->
            <?php 
			if(isset($_GET["update"])) {
			if ($geldigi_yer == "$url/backadmins/merchant.php?update=$_GET[update]") { 
                $merchantQuery = $baglanti->query("select * from merchant where id='$_GET[update]'");
                $merchantRow = mysqli_fetch_array($merchantQuery);
                $merchantCategoryID = $merchantRow["gproductcategory"];
                $merchant_cat_query = $baglanti->query("select * from merchant_category where merchant_id = '$merchantCategoryID'"); 
                $merchant_cat_queryRow = mysqli_fetch_array($merchant_cat_query);
            ?>
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Google Merchant Bilgilerini Güncelle</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data" onSubmit="return isValid(this)">
                            <input type="hidden" name="gizli_id" value="<?php echo $_GET["update"]; ?>">
                            <div class="mb-3">
                                <label class="form-label">Ürün Kodu</label>
                                <input name="urun_kodu" id="urun_kodu" class="form-control" value="<?php echo $merchantRow["urun_id"]; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Merchant Kategorisi Seçin</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="<?php echo $merchant_cat_queryRow["merchant_id"]; ?>" selected><?php echo $merchant_cat_queryRow["merchant_new_name"]; ?></option>
                                    <?php 
                                    $merchant_cat_query = $baglanti->query("select * from merchant_category"); 
                                    while ($merchant_cat_row = mysqli_fetch_array($merchant_cat_query)) {
                                        echo "<option value='$merchant_cat_row[merchant_id]'>$merchant_cat_row[merchant_new_name]</option>"; 
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Adwords Reklamda Yayınla</label>
                                <select name="reklam" id="reklam" class="form-control">
                                    <option value='0'>Hayır</option>
                                    <option value='1'>Evet</option>
                                </select>
                            </div>
                            <input type="submit" name="updateMerchant" value="Bilgileri Güncelle" class="btn btn-primary">
                        </form>
                    </div>
                </div>
            <?php 
            if (isset($_POST["updateMerchant"])) {
                $baglanti->query("update merchant set urun_id='$_POST[urun_kodu]', gproductcategory='$_POST[category_id]', reklam='$_POST[reklam]' where id=$_POST[gizli_id]");
                echo "<script>alert('İlgili ürün bilgileri güncellendi.')</script>";
                echo "<script>location.href='merchant.php';</script>";
            }
            } } ?>

            <!-- Merchant Ürün Ekleme -->
            <?php if ($geldigi_yer == "$url/backadmins/merchant.php?islem=ekle") { ?>
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Google Merchant Ürün Ekle</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="merchant.php?islem=ekle" enctype="multipart/form-data" onSubmit="return isValid(this)">
                            <div class="mb-3">
                                <label class="form-label">Ürün Kodu</label>
                                <input name="urun_kodu" id="urun_kodu" class="form-control">
                                <p class="help-block">Lütfen eklemek istediğiniz ürünün kodunu giriniz.</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Merchant Kategorisi Seçin</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <?php 
                                    $merchant_cat_query = $baglanti->query("select * from merchant_category"); 
                                    while ($merchant_cat_row = mysqli_fetch_array($merchant_cat_query)) {
                                        echo "<option value='$merchant_cat_row[merchant_id]'>$merchant_cat_row[merchant_new_name]</option>"; 
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Adwords Reklamda Yayınla</label>
                                <select name="reklam" id="reklam" class="form-control">
                                    <option value='0'>Hayır</option>
                                    <option value='1'>Evet</option>
                                </select>
                            </div>
                            <input type="submit" name="urun_ekle" value="Ürün Ekle" class="btn btn-primary">
                        </form>

                        <?php 
                        if (isset($_POST["urun_ekle"])) {
                            $onceden_varmi = $baglanti->query("select * from merchant where urun_id = '$_POST[urun_kodu]'");
                            $onceden_varmi_row = mysqli_fetch_array($onceden_varmi);
                            if ($onceden_varmi_row["urun_id"] == "") {
                                $sql = "insert into merchant (urun_id, gproductcategory, reklam) values('$_POST[urun_kodu]', '$_POST[category_id]', '$_POST[reklam]')";
                                $sonuc = $baglanti->query($sql);
                                echo "<script>alert('Ürün feedi başarıyla eklendi.')</script>";
                                echo "<script>location.href='merchant.php';</script>";
                            } else {
                                echo "<script>alert('Bu ürün sistemde zaten mevcut.')</script>";
                                echo "<script>location.href='merchant.php';</script>";
                            }
                        }
                        ?>
                    </div>
                </div>
            <?php } ?>
			<?php if ($geldigi_yer == "$url/backadmins/merchant.php") { ?>
            <!-- Merchant Ürün Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Google Merchant Feed Mevcut Ürünler Listeleniyor</h5>
					<a href="merchant.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ürün Kodu</th>
                                    <th>Ürün Adı</th>
                                    <th>Yayınlanma</th>
                                    <th>Ads</th>
                                    <th>G Kategori</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $merc_listele = $baglanti->query("select * from merchant");
                                while ($merc_listele_row = mysqli_fetch_array($merc_listele)) { 
                                    $urun_kodu = $merc_listele_row["urun_id"];
                                ?>    
                                    <tr class="odd gradeX">
                                        <td><?php echo $merc_listele_row["id"] ?></td>
                                        <td><?php echo $urun_kodu; ?></td>
                                        <td><?php 
                                            $query = $baglanti->query("select * from urunler where stok_kodu = '$urun_kodu'");
                                            $query_row = mysqli_fetch_array($query);
                                            echo $query_row["urun_adi"];
                                        ?></td>
                                        <td><?php echo ($query_row["stok_adet"] > 0) ? "Yayında" : "Hayır-Stok"; ?></td>
                                        <td><?php echo ($merc_listele_row["reklam"] == "0") ? "Hayır" : "Evet"; ?></td>
                                        <td><?php echo $merc_listele_row["gproductcategory"]; ?></td>
                                        <td>
										<a onclick="return onay();" href="delete.php?islem=merchant&id=<?php echo $merc_listele_row["id"]; ?>" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                        <a href="merchant.php?update=<?php echo $merc_listele_row["id"]; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Düzenle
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
            <!-- Merchant Kategorileri Yönetme -->
            <?php if ($geldigi_yer == "$url/backadmins/merchant.php?sub=kategoriAdd") { ?>
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Google Merchant Kategori Ekle</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="merchant.php?sub=kategoriAdd" enctype="multipart/form-data" onSubmit="return isValid(this)">
                            <div class="mb-3">
                                <label class="form-label">Kategori ID</label>
                                <input name="category_id" id="category_id" class="form-control">
                                <p class="help-block">Google kategori listesi için <a href="merchantListCategory.txt" target="_blank" style="color:#000;">tıklayın.</a></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori Adı</label>
                                <input name="category_name" id="category_name" class="form-control">
                            </div>
                            <input type="submit" name="category_add" value="Kategori Ekle" class="btn btn-primary">
                        </form>

                        <?php 
                        if (isset($_POST["category_add"])) {
                            $onceden_varmi = $baglanti->query("select * from merchant_category where merchant_id = '$_POST[category_id]'");
                            $onceden_varmi_row = mysqli_fetch_array($onceden_varmi);
                            if ($onceden_varmi_row["category_id"] == "") {
                                $sql = "insert into merchant_category (merchant_id, merchant_new_name) values('$_POST[category_id]', '$_POST[category_name]')";
                                $sonuc = $baglanti->query($sql);
                                echo "<script>alert('Merchant kategorisi başarıyla eklendi')</script>";
                                echo "<script>location.href='merchant.php?sub=kategori';</script>";
                            } else {
                                echo "<script>alert('Bu kategori sistemde zaten mevcut.')</script>";
                                echo "<script>location.href='merchant.php?sub=kategori';</script>";
                            }
                        }
                        ?>
                    </div>
                </div>
				<?php } ?>
				<?php if ($geldigi_yer == "$url/backadmins/merchant.php?sub=kategori") { ?>
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Google Merchant Mevcut Kategoriler Listeleniyor</h5>
						<a href="merchant.php?sub=kategoriAdd" class="btn btn-light btn-sm">Yeni Ekle</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kategori ID</th>
                                        <th>Kategori Adı</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $merc_listele = $baglanti->query("select * from merchant_category");
                                    while ($merc_listele_row = mysqli_fetch_array($merc_listele)) { 
                                    ?>   
                                        <tr class="odd gradeX">
                                            <td><?php echo $merc_listele_row["merchant_id"]; ?></td>
                                            <td><?php echo $merc_listele_row["merchant_new_name"]; ?></td>
                                            <td class="center">
                                                <a onclick="return onay();" href="delete.php?islem=merchantcategory&id=<?php echo $merc_listele_row["category_id"]; ?>">
                                                    <img border="0" src="images/delete-mini-icon.png" />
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

        </div>
    </div>
</div>

<?php include("footer.php"); ?>