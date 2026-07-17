<?php include("header.php"); ?>
<script>
    function onay() {
        if (confirm("Sayfayı gerçekten silmek ister misiniz?"))
            return true;
        else
            return false;
    }
</script>
<script>
function isValid(frm) {
    var ad = frm.sayfa_baslik.value;                
    var telefon = frm.sayfa_icerik.value;
    if (ad == null || ad == "" || ad.length < 4) {
        alert("Sayfa Adı 4 Karekterden küçük olamaz.");
        return false;
    }   
    if (telefon == null || telefon == "") {
        alert("Sayfa içeriği girmeniz zorunludur.");
        return false;
    }
    return true; 
}
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

			<?php if ($geldigi_yer == "$url/backadmins/sayfalar.php?islem=ekle") { ?>
            <!-- Yeni Sayfa Ekle -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Yeni Sayfa Ekle</h5>
                </div>
                <div class="card-body">
                    <?php 
                    if(isset($_POST["sayfa_ekle"])) {
                        $sayfa_baslik = str_replace("'", " ", $_POST['sayfa_baslik']);
                        $sayfa_detay = str_replace("'", " ", $_POST['sayfa_icerik']);
                        $baglanti->query("INSERT INTO sayfalar (sayfa_baslik, sayfa_keyword, sayfa_detay) VALUES('$sayfa_baslik', '$_POST[keywords]', '$sayfa_detay')");
                        echo "<script type='text/javascript'> alert('Sayfa başarıyla eklenmiştir.') </script>";
                        echo "<script language='javascript'>location.href='sayfalar.php';</script>";
                    }
                    ?>
                    <form role="form" method="post" onSubmit="return isValid(this)">
                        <div class="mb-3">
                            <label class="form-label">Sayfa Başlığı</label>
                            <input name="sayfa_baslik" id="sayfa_baslik" class="form-control">
                            <p class="help-block">Lütfen eklemek istediğiniz sayfanın başlığını girin.</p>
                        </div>
                        <div class="mb-3">
                            <script src="js/ckeditor.js"></script>    
                            <label class="form-label">Sayfa İçeriği</label>
                            <textarea id="editor" name="sayfa_icerik"></textarea>
                        </div>                                         
                        <script>
                            ClassicEditor
                                .create(document.querySelector('#editor'))
                                .then(editor => {
                                    window.editor = editor;
                                })
                                .catch(err => {
                                    console.error(err.stack);
                                });
                        </script>
                        <div class="mb-3">
                            <label class="form-label">Anahtar Kelimeler</label>
                            <input name="keywords" class="form-control">
                        </div>
                        <input type="submit" name="sayfa_ekle" value="Sayfa Ekle" class="btn btn-primary">
                    </form>
                </div>
            </div>
            <!-- Yeni Sayfa Ekle Bitiş -->
			<?php } ?> 
			
			
			<!-- Sayfa gümcelle -->
			<?php 
			if(isset($_GET["guncelle"])) {
			$guncelID = $_GET["guncelle"];
			if ($geldigi_yer == "$url/backadmins/sayfalar.php?guncelle=$guncelID") { ?>
			<!-- Sayfa Güncelle -->
			<div class="card shadow-lg border-0">
				<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
					<h5 class="mb-0">Sayfa Güncelle</h5>
				</div>
				<div class="card-body">
					<?php 
						$sayfa_sorgu = $baglanti->query("SELECT * FROM sayfalar WHERE sayfa_id='$guncelID'");
						$sayfa = $sayfa_sorgu->fetch_assoc();
					

					// Form gönderildiyse
					if (isset($_POST["sayfa_guncelle"])) {
						$sayfa_baslik = str_replace("'", " ", $_POST['sayfa_baslik']);
						$sayfa_detay = str_replace("'", " ", $_POST['sayfa_icerik']);
						$keywords = $_POST['keywords'];

						$baglanti->query("UPDATE sayfalar 
										  SET sayfa_baslik='$sayfa_baslik', 
											  sayfa_keyword='$keywords', 
											  sayfa_detay='$sayfa_detay' 
										  WHERE sayfa_id='$guncelID'");

						echo "<script type='text/javascript'>alert('Sayfa başarıyla güncellendi.');</script>";
						echo "<script language='javascript'>location.href='sayfalar.php';</script>";
					}
					?>

					<?php if (isset($sayfa)) { ?>
					<form role="form" method="post">
						<div class="mb-3">
							<label class="form-label">Sayfa Başlığı</label>
							<input name="sayfa_baslik" id="sayfa_baslik" class="form-control" 
								   value="<?php echo htmlspecialchars($sayfa['sayfa_baslik']); ?>">
						</div>

						<div class="mb-3">
							<script src="js/ckeditor.js"></script>    
							<label class="form-label">Sayfa İçeriği</label>
							<textarea id="editor" name="sayfa_icerik"><?php echo htmlspecialchars($sayfa['sayfa_detay']); ?></textarea>
						</div>

						<script>
							ClassicEditor
								.create(document.querySelector('#editor'))
								.then(editor => {
									window.editor = editor;
								})
								.catch(err => {
									console.error(err.stack);
								});
						</script>

						<div class="mb-3">
							<label class="form-label">Anahtar Kelimeler</label>
							<input name="keywords" class="form-control" 
								   value="<?php echo htmlspecialchars($sayfa['sayfa_keyword']); ?>">
						</div>

						<input type="submit" name="sayfa_guncelle" value="Sayfayı Güncelle" class="btn btn-success">
					</form>
					<?php } else { ?>
						<div class="alert alert-warning">Geçersiz sayfa ID'si!</div>
					<?php } ?>
				</div>
			</div>
			<!-- Sayfa Güncelle Bitiş -->

			
			<?php } } ?> 
			
			
			
			
			<?php if ($geldigi_yer == "$url/backadmins/sayfalar.php") { ?>
            <!-- Sayfa Listesi Başlangıç -->
            <div class="card shadow-lg border-0 mt-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Sayfaları Yönet</h5>
					<a href="sayfalar.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <div style="overflow: auto; width: 100%;">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Sayfa ID</th>
                                    <th>Sayfa Başlığı</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sayfa_listele = $baglanti->query("SELECT * FROM sayfalar");
                                while($sayfa_listele_row = mysqli_fetch_array($sayfa_listele)) { 
                                ?>
                                    <tr class="odd gradeX">
                                        <td><?php echo $sayfa_listele_row["sayfa_id"]; ?></td>
                                        <td><?php echo $sayfa_listele_row["sayfa_baslik"]; ?></td>
                                        <td class="center">
                                            <!-- Silme ve Güncelleme işlemleri için Font Awesome ikonları -->
                                            <a title="Sayfayı Sil" onclick="return onay();" href="delete.php?islem=sayfa&id=<?php echo $sayfa_listele_row["sayfa_id"]; ?>">
                                                <i class="fa fa-trash text-danger"></i>
                                            </a> 
                                            <a title="Güncelle" href="sayfalar.php?guncelle=<?php echo $sayfa_listele_row["sayfa_id"]; ?>">
                                                <i class="fa fa-pencil-alt text-primary"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Sayfa Listesi Bitiş -->
			<?php } ?>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
