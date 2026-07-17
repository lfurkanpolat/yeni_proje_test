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

<!-- Kategori Ekleme İşlemi -->
                    <?php if ($geldigi_yer == "$url/backadmins/kategori.php?sub=addimage") {
                        $kategori_aciklama = addslashes($_POST["cat_aciklama"]);
                        $kategori_keyword = str_replace("'", " ", $_POST['cat_keyword']);   
                        $kategori_adi = str_replace("'", " ", $_POST['cat_adi']); 
                        $kategori_keyword = mysqli_real_escape_string($baglanti, $kategori_keyword);
                        $kategori_adi = mysqli_real_escape_string($baglanti, $kategori_adi);
                        $baglanti->query("INSERT INTO menu (keyword, menu, ustid, cat_aciklama, cat_resim) VALUES ('$kategori_keyword', '$kategori_adi', '" . mysqli_real_escape_string($baglanti, $_POST['cat_type']) . "', '$kategori_aciklama', '')");
                        echo "<script>alert('Kategori başarıyla eklenmiştir.')</script>";
                        echo "<script>location.href='kategori.php';</script>";
                    }
                    ?>
					
<?php if ($geldigi_yer == "$url/backadmins/kategori.php?islem=ekle") { ?>
            <!-- Yeni Kategori Ekleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Yeni Kategori Ekle</h5>
                </div>
                <div class="card-body">
                        <form name="upload" method="post" action="kategori.php?sub=addimage" enctype="multipart/form-data" onSubmit="return isValid(this)">
                            <div class="mb-3">
                                <label class="form-label">Kategori Adı</label>
                                <input name="cat_adi" id="cat_adi" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <script src="js/ckeditor.js"></script>
                                <label class="form-label">Kategori Açıklaması</label>
                                <textarea id="editor" name="cat_aciklama"></textarea>
                            </div>
                            <script>
                                ClassicEditor.create(document.querySelector('#editor'))
                                    .then(editor => {
                                        window.editor = editor;
                                    })
                                    .catch(err => {
                                        console.error(err.stack);
                                    });
                            </script>
                            <div class="mb-3">
                                <label class="form-label">Kategori Keyword</label>
                                <input name="cat_keyword" id="cat_keyword" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Üst Kategori Belirleyin</label>
                                <select name="cat_type" class="form-control">
                                    <option value="0">Ana Kategori</option>
                                    <?php 
                                    $cat_sorgu = $baglanti->query("SELECT * FROM menu WHERE ustid='0'"); 
                                    while ($cat_row = mysqli_fetch_array($cat_sorgu)) {
                                        echo "<option value='" . htmlspecialchars($cat_row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($cat_row['menu'], ENT_QUOTES, 'UTF-8') . "</option>"; 
                                    }
                                    ?>
                                </select>
                            </div>
                            <input type="submit" name="cat_ekle" value="Kategori Ekle" class="btn btn-primary">
                        </form>
                 </div>
				 </div>
<?php } ?>
<?php 
if(isset($_GET["update"])) {
$updateCategoryID = $_GET["update"];
if ($geldigi_yer == "$url/backadmins/kategori.php?update=$updateCategoryID") { 
?>
			<!-- Kategori Güncelleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kategori Bilgilerini Güncelle</h5>
                </div>
                <div class="card-body">

                    
                    <?php 
                    $update_value = isset($_GET['update']) ? $_GET['update'] : '';
                    if ($geldigi_yer == "$url/backadmins/kategori.php?update=$update_value") { 
                        $kategori_query = $baglanti->query("SELECT * FROM menu WHERE id='" . mysqli_real_escape_string($baglanti, $_GET['update']) . "'");
                        if ($kategori_query && mysqli_num_rows($kategori_query) > 0) {
                            $kategori_row = mysqli_fetch_array($kategori_query);
                        } else {
                            echo "<script>alert('Kategori bulunamadı!');</script>";
                            echo "<script>location.href='kategori.php';</script>";
                            exit;
                        }

                        if (isset($_POST["cat_update"])) {
                            $aciklama = addslashes($_POST["cat_aciklama"]);
                            $baglanti->query("UPDATE menu SET menu='" . mysqli_real_escape_string($baglanti, $_POST['cat_adi']) . "', cat_aciklama='$aciklama', keyword='" . mysqli_real_escape_string($baglanti, $_POST['cat_keyword']) . "', ustid='" . mysqli_real_escape_string($baglanti, $_POST['cat_type']) . "' WHERE id=" . $_GET['update']);
                            echo "<script>alert('Kategori başarıyla güncellenmiştir.')</script>";
                            echo "<script>location.href='kategori.php?update=$_GET[update]';</script>";
                        }
                    ?>
                        <form name="kategori_update" method="post" action="">
                            <div class="mb-3">
                                <label class="form-label">Kategori Adı</label>
                                <input name="cat_adi" id="cat_adi" class="form-control" value="<?php echo isset($kategori_row["menu"]) ? htmlspecialchars($kategori_row["menu"], ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori Açıklaması</label>
                                <textarea id="editor" name="cat_aciklama"><?php echo isset($kategori_row["cat_aciklama"]) ? htmlspecialchars($kategori_row["cat_aciklama"], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                            </div>
                            <script>
                                ClassicEditor.create(document.querySelector('#editor'))
                                    .then(editor => {
                                        window.editor = editor;
                                    })
                                    .catch(err => {
                                        console.error(err.stack);
                                    });
                            </script>
                            <div class="mb-3">
                                <label class="form-label">Kategori Keyword</label>
                                <input name="cat_keyword" id="cat_keyword" class="form-control" value="<?php echo isset($kategori_row["keyword"]) ? htmlspecialchars($kategori_row["keyword"], ENT_QUOTES, 'UTF-8') : ''; ?>">
                            </div>
                            <div class="mb-3">
                               <label class="form-label">Seçili Üst Kategori</label>
                               <select name="cat_type" class="form-control">
								<?php 
								$ust_kategori_query = $baglanti->query("SELECT * FROM menu WHERE id = '" . mysqli_real_escape_string($baglanti, $kategori_row['ustid']) . "'");
								$ust_kategori_row = mysqli_fetch_array($ust_kategori_query); 

								if ($ust_kategori_row) {  // $ust_kategori_row null değilse
									if ($kategori_row["ustid"] == 0) { ?>
										<option value="0" selected>Ana Kategori</option>
										<?php 
										$cat_sorgu = $baglanti->query("SELECT * FROM menu WHERE ustid = '0' AND id != '" . mysqli_real_escape_string($baglanti, $ust_kategori_row['id']) . "'");
										while ($cat_row = mysqli_fetch_array($cat_sorgu)) {
											echo "<option value='" . htmlspecialchars($cat_row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($cat_row['menu'], ENT_QUOTES, 'UTF-8') . "</option>"; 
										}
										?>
									<?php } else { ?>
										<option value="0">Ana Kategori</option>
										<option value="<?php echo htmlspecialchars($ust_kategori_row["id"], ENT_QUOTES, 'UTF-8'); ?>" selected><?php echo htmlspecialchars($ust_kategori_row["menu"], ENT_QUOTES, 'UTF-8'); ?></option>
										<?php 
										$cat_sorgu = $baglanti->query("SELECT * FROM menu WHERE ustid = '0' AND id != '" . mysqli_real_escape_string($baglanti, $ust_kategori_row['id']) . "'");
										while ($cat_row = mysqli_fetch_array($cat_sorgu)) {
											echo "<option value='" . htmlspecialchars($cat_row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($cat_row['menu'], ENT_QUOTES, 'UTF-8') . "</option>"; 
										}
									}
								} else {  // Eğer $ust_kategori_row null ise
									echo "<option value='0'>Ana Kategori</option>";
								}
								?>
							</select>

                            </div>
                            <input type="submit" name="cat_update" value="Kategori Güncelle" class="btn btn-primary">
                        </form>
                </div>
            </div>
<?php } } } ?>
<?php if ($geldigi_yer == "$url/backadmins/kategori.php") { ?>
            <!-- Kategorileri Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Kategorileri Yönet</h5>
					<a href="kategori.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Kategori ID</th>
                                <th>Kategori Adı</th>
                                <th>Kategori Türü</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $cat_listele = $baglanti->query("SELECT * FROM menu");
                            while ($cat_listele_row = mysqli_fetch_array($cat_listele)) { 
                            ?>
                                <tr class="odd gradeX">
                                    <td><?php echo htmlspecialchars($cat_listele_row["id"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($cat_listele_row["menu"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo $cat_listele_row["ustid"] == 0 ? "Ana Kategori" : "Alt Kategori"; ?></td>
                                    <td>
										<a onclick="return onay();" href="delete.php?islem=menu&id=<?php echo htmlspecialchars($cat_listele_row["id"], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                        <a href="kategori.php?update=<?php echo htmlspecialchars($cat_listele_row["id"], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-warning btn-sm">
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
