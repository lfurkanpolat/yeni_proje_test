<?php include("header.php"); ?>
<script>
    function onay() {
        if (confirm("Fırsatı gerçekten silmek ister misiniz?"))
            return true;
        else 
            return false;
    }
</script>
<script>
function isValid(frm){
    var ad = frm.urun_id.value;
    if (ad == null || ad == "" || ad.length < 2) { 
        alert("Lütfen geçerli bir ürün numarası giriniz.");
        return false;
    }
    return true;
}        
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

			<?php if ($geldigi_yer == @"$url/backadmins/firsatlar.php") { ?>
            <!-- Fırsat Listesi Başlangıç -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mevcut Fırsatlar</h5>
                    <a href="firsatlar.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                        <div style="overflow: auto; width: 100%;">
						<?php
						$firsat_query = $baglanti->query("SELECT * FROM firsat_urunleri");
						$firsat_row = mysqli_fetch_assoc($firsat_query);
						if (isset($firsat_row)) { 
						?>
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Ürün Adı</th>
                                        <th>Stok Adedi</th>
                                        <th>Ürün Fiyatı</th>
                                        <th>Ürün Kodu</th>
                                        <th>İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $firsat_query = $baglanti->query("select * from firsat_urunleri");
                                    while($firsat_row = mysqli_fetch_array($firsat_query)) { 
                                        $urun_id = $firsat_row["urun_id"];
                                        $new_query = $baglanti->query("select * from urunler where urun_id = '$urun_id'");
                                        $new_row = mysqli_fetch_array($new_query);
                                    ?>
                                        <tr>
                                            <td><?php echo $new_row["urun_adi"]; ?></td>
                                            <td><?php echo $new_row["stok_adet"]; ?></td>
                                            <td><?php echo $new_row["urun_fiyati"] . " $paraBirimi"; ?></td>
                                            <td><?php echo $new_row["stok_kodu"]; ?></td>
                                            <td class="center">
                                                <a onclick="return onay();" href="delete.php?islem=firsat&id=<?php echo $firsat_row["firsat_id"]; ?>">
                                                    <i class="fa fa-trash text-danger" title="Fırsatı Sil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
						<?php }  else { ?>
						<p class="text-center">Mevcutta eklenmiş fırsat ürünü bulunmamaktadır.</p>
						<?php } ?>
                        </div>
                </div>
            </div>
			<?php } ?>
            <!-- Fırsat Listesi Bitiş -->

            <!-- Yeni Fırsat Ekle Başlangıç -->
            <?php if ($geldigi_yer == @"$url/backadmins/firsatlar.php?islem=ekle") { ?>
            <div class="card shadow-lg border-0 mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Yeni Fırsat Ekle</h5>
                </div>
                <div class="card-body">
                    <form role="form" method="post" action="" onSubmit="return isValid(this)">
                        <div class="mb-3">
                            <label class="form-label">Ürün Numarası</label>
                            <input name="urun_id" id="urun_id" class="form-control">
                            <p class="help-block">Lütfen fırsatlara eklemek istediğiniz ürünün numarasını giriniz.</p>
                        </div>
                        <input type="submit" name="firsat_ekle" value="Fırsat Ekle" class="btn btn-primary">
                    </form>
                    <?php 
                    if (isset($_POST["firsat_ekle"])) {
                        $urun_bul = $_POST["urun_id"];
                        $baglanti->query("insert into firsat_urunleri (urun_id) values('$urun_bul')");
                        echo "<script type='text/javascript'> alert('Fırsat başarıyla eklenmiştir.') </script>";
                        echo "<script language='javascript'>location.href='firsatlar.php';</script>";
                    }
                    ?>
                </div>
            </div>
            <?php } ?>
            <!-- Yeni Fırsat Ekle Bitiş -->

        </div>
    </div>
</div>

<?php include("footer.php"); ?>