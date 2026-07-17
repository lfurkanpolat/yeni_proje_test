<?php include("header.php"); ?>
<script>
    function onay() {
        return confirm("Hesap Numarasını gerçekten silmek ister misiniz?");
    }
</script>

<div class="main-content">
    <div class="container-fluid py-4">
        <!-- Yeni Hesap Numarası Ekle Formu -->
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Yeni Hesap Numarası Ekle</h5>
            </div>
            <div class="card-body">
                <?php if ($geldigi_yer == "$url/backadmins/hesap_yonetimi.php") { ?>
                    <form name="upload" method="post" action="hesap_yonetimi.php?sub=hesapekle" enctype="multipart/form-data" onSubmit="return isValid(this)">
                        <div class="mb-3">
                            <label class="form-label">Banka Adı</label>
                            <input name="banka" id="banka" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hesap Bilgileriniz</label>
                            <script src="js/ckeditor.js"></script>
                            <textarea name="hesap" id="hesap" class="form-control" rows="3"></textarea>
                        </div>
                        <script>CKEDITOR.replace('hesap');</script>
                        <input type="submit" name="hesap_ekle" value="Kaydet" class="btn btn-primary">
                    </form>
                <?php } ?>

                <?php 
				if(isset($_GET["id"])) {
				if ($geldigi_yer == "$url/backadmins/hesap_yonetimi.php?islem=bank&id=$_GET[id]") {
                    $hesap_guncelle = $baglanti->query("SELECT * FROM hesap_no WHERE id = '$_GET[id]'");
                    $hesap_row = mysqli_fetch_array($hesap_guncelle);
                ?>
                    <form name="FORMS" method="post" onSubmit="return isValid(this)">
                        <div class="mb-3">
                            <label class="form-label">Banka Adı</label>
                            <input name="banka" id="banka" class="form-control" value="<?php echo $hesap_row["banka"]; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hesap Bilgileriniz</label>
                            <script src="js/ckeditor.js"></script>
                            <textarea name="hesap" id="hesap" class="form-control" rows="3"><?php echo $hesap_row["hesap"]; ?></textarea>
                        </div>
                        <script>CKEDITOR.replace('hesap');</script>
                        <input type="submit" name="hesap_update" value="Kaydet" class="btn btn-primary">
                    </form>
                    <?php 
                    if (isset($_POST["hesap_update"])) {
                        $baglanti->query("UPDATE hesap_no SET banka='$_POST[banka]', hesap='$_POST[hesap]' WHERE id=$_GET[id]");
                        echo "<script type='text/javascript'> alert('Hesap Bilgileriniz başarıyla güncellenmiştir.') </script>";
                        echo "<script language='javascript'>location.href='hesap_yonetimi.php?islem=bank&id=$nereye';</script>";
                    }
                    ?>
				<?php } } ?>

                <?php if ($geldigi_yer == "$url/backadmins/hesap_yonetimi.php?sub=hesapekle") {
                    $baglanti->query("INSERT INTO hesap_no (banka, hesap, resim) VALUES('$_POST[banka]', '$_POST[hesap]', '')");
                    echo "<script type='text/javascript'> alert('Hesap Bilgileriniz başarıyla eklenmiştir.') </script>";
                    echo "<script language='javascript'>location.href='hesap_yonetimi.php';</script>";
                } ?>
            </div>
        </div>

        <!-- Hesap Numaralarını Listele -->
        <div class="card shadow-lg border-0 mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Hesap Numaralarını Yönet</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Hesap ID</th>
                                <th>Banka Adı</th>
                                <th>Hesap Bilgileri</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $bank_list = $baglanti->query("SELECT * FROM hesap_no");
                            while ($bank_list_row = mysqli_fetch_array($bank_list)) {
                            ?>
                                <tr>
                                    <td><?php echo $bank_list_row["id"]; ?></td>
                                    <td><?php echo $bank_list_row["banka"]; ?></td>
                                    <td><?php echo $bank_list_row["hesap"]; ?></td>
                                    <td>
                                        <a onclick="return onay();" href="delete.php?islem=bank&id=<?php echo $bank_list_row["id"]; ?>" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                        <a href="hesap_yonetimi.php?islem=bank&id=<?php echo $bank_list_row["id"]; ?>" class="btn btn-warning btn-sm">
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

    </div>
</div>

<?php include("footer.php"); ?>
