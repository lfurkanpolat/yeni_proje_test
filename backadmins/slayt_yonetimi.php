<?php include("header.php"); ?>

<script>
    // Silme işlemi için onay fonksiyonu
    function onay() {
        return confirm("Slaytı gerçekten silmek ister misiniz?");
    }

    // Form doğrulama fonksiyonu
    function isValid(frm) {
        const aciklama = frm.aciklama.value;
        const slayt_url = frm.url.value;    

        if (aciklama.length < 3) { 
            alert("Slayt Açıklaması 3 karekterden küçük olamaz.");
            return false;
        }
        if (slayt_url.length < 3) { 
            alert("Lütfen geçerli bir slayt URL'si giriniz.");
            return false;
        }
        return true;
    }
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">
            <?php if ($geldigi_yer == "$url/backadmins/slayt_yonetimi.php") { ?>
            <!-- Mevcut Slaytlar -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mevcut Slaytlar Listeleniyor</h5>
                    <a href="slayt_yonetimi.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="300">Slayt</th>
                                    <th>Slayt Yolu</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $slayt_listele = $baglanti->query("SELECT * FROM slaytlar");
                                while ($slayt_listele_row = mysqli_fetch_array($slayt_listele)) { 
                                ?>
                                    <tr class="odd gradeX">
                                        <td><img width="300" height="90" src="<?php echo $url . "/resimler/" . $slayt_listele_row["slayt_resim"]; ?>" /></td>
                                        <td><?php echo $slayt_listele_row["slayt_url"]; ?></td>
                                        <td>
										<a onclick="return onay();" href="delete.php?islem=slayt&id=<?php echo $slayt_listele_row["id"]; ?>" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Sil
                                        </a>
                                        <a href="#" class="btn btn-warning btn-sm">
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
            <!-- Yeni Slayt Ekleme -->
            <?php if ($geldigi_yer == "$url/backadmins/slayt_yonetimi.php?islem=ekle") { ?>
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Yeni Slayt Ekle</h5>
                </div>
                <div class="card-body">
                    <form enctype="multipart/form-data" action="../resimler/slide/slaytkaydet.php" method="POST" onSubmit="return isValid(this)">
                        <div class="mb-3">
                            <label class="form-label">Kısa Açıklama</label>
                            <input name="aciklama" id="aciklama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Slayt URL</label>
                            <input name="url" id="url" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Resim</label> 
                            <input type="file" name="datafile" id="datafile" class="form-control-file" required>
                        </div>
                        <input type="submit" name="submit" value="Slayt Ekle" class="btn btn-danger">
                    </form>
                </div>
            </div>
            <?php } ?>  

        </div>
    </div>
</div>

<?php include("footer.php"); ?>