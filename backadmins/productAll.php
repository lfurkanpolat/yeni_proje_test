<?php include("header.php"); ?>
<script>
    function onay() {
        if (confirm("Ürünü gerçekten silmek ister misiniz?"))
            return true;
        else
            return false;
    }
</script>
<style>
    .txtedit {
        display: none;
        padding: 5px;
        width: 100%;
    }
</style>
<script type='text/javascript'>
$(document).ready(function() {
    // Show Input element
    $('.edit').click(function() {
        $('.txtedit').hide();
        $(this).next('.txtedit').show().focus();
        $(this).hide();
    });

    // Save data
    $(".txtedit").focusout(function() {
        // Get edit id, field name, and value
        var id = this.id;
        var split_id = id.split("-");
        var field_name = split_id[0];
        var edit_id = split_id[1];
        var value = $(this).val();

        // Hide Input element
        $(this).hide();

        // Hide and Change Text of the container with input element
        $(this).prev('.edit').show();
        $(this).prev('.edit').text(value);

        $.ajax({
            url: 'ajaxCode/updateProduct.php',
            type: 'post',
            data: { field: field_name, value: value, id: edit_id },
            success: function(response) {
                if (response == 1) {
                    console.log('Save successfully');
                } else {
                    console.log("Not saved.");
                }
            }
        });

    });

});
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

            <!-- Ürün Listesi Başlangıç -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mevcut Ürünler Listeleniyor</h5>
                    <a href="productAdd.php" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <div style="overflow: auto; width: 100%;">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Resim</th>
                                    <th>Ürün Adı</th>
                                    <th>Miktar</th>
                                    <th>Maliyet</th>
                                    <th>Fiyat</th>
                                    <th>İndirimli</th>
                                    <th>Kodu</th>
                                    <th>Kategori</th>
                                    <th>Varyant</th>
                                    <th>Ads</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $urun_listele = $baglanti->query("SELECT * FROM urunler ORDER BY urun_id DESC");
                                while ($urun_listele_row = mysqli_fetch_array($urun_listele)) {
                                    $id = $urun_listele_row["urun_id"];
                                ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            <?php
                                            $productIDI = $urun_listele_row["urun_id"];
                                            $imgQuery = $baglanti->query("SELECT * FROM urun_resimleri WHERE urun_id='$productIDI' AND resim_turu = '1'");
                                            $imgRow = $imgQuery->fetch_assoc();
                                            $imgUrl = $url . "/resimler/" . $imgRow["resim_rul"];
                                            echo "<a href='urun_ekle.php?guncelle=" . $urun_listele_row["urun_id"] . "'><img src='" . $imgUrl . "' width='60' height='90'/></a>";
                                            ?>
                                        </td>
                                        <td>
                                            <div class='edit'><?php echo $urun_listele_row["urun_adi"]; ?></div>
                                            <input type='text' class='txtedit' value='<?php echo $urun_listele_row["urun_adi"]; ?>' id='urun_adi-<?php echo $id; ?>'>
                                        </td>
                                        <td>
                                            <div class='edit'><?php echo $urun_listele_row["stok_adet"]; ?></div>
                                            <input type='text' class='txtedit' value='<?php echo $urun_listele_row["stok_adet"]; ?>' id='stok_adet-<?php echo $id; ?>'>
                                        </td>
                                        <td>
                                            <div class='edit'><?php echo $urun_listele_row["maliyet"]; ?></div>
                                            <input type='text' class='txtedit' value='<?php echo $urun_listele_row["maliyet"]; ?>' id='maliyet-<?php echo $id; ?>'>
                                        </td>
                                        <td>
                                            <div class='edit'><?php echo $urun_listele_row["urun_fiyati"]; ?></div>
                                            <input type='text' class='txtedit' value='<?php echo $urun_listele_row["urun_fiyati"]; ?>' id='urun_fiyati-<?php echo $id; ?>'>
                                        </td>
                                        <td>
                                            <div class='edit'><?php echo $urun_listele_row["indirimli_fiyat"]; ?></div>
                                            <input type='text' class='txtedit' value='<?php echo $urun_listele_row["indirimli_fiyat"]; ?>' id='indirimli_fiyat-<?php echo $id; ?>'>
                                        </td>
                                        <td><?php echo $urun_listele_row["stok_kodu"]; ?></td>
                                        <td>
                                            <?php
                                            $catID = $urun_listele_row["kategori"];
                                            $catQuery = $baglanti->query("SELECT menu FROM menu WHERE id='$catID'");
                                            $catRow = mysqli_fetch_array($catQuery);
                                            if ($catRow["menu"] != "") {
                                                echo $catRow["menu"];
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $productID = $urun_listele_row["urun_id"];
                                            $varriantQuery = $baglanti->query("SELECT id FROM ozellik WHERE urun='$productID'");
                                            $varriantRow = mysqli_num_rows($varriantQuery);
                                            if ($varriantRow > 0) {
                                                echo "Varyantlı";
                                            } else {
                                                echo "Varyantsız";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $productCode = $urun_listele_row["stok_kodu"];
                                            $merchantQuery = $baglanti->query("SELECT id FROM merchant WHERE urun_id='$productCode'");
                                            $merchantRow = mysqli_num_rows($merchantQuery);
                                            if ($merchantRow > 0) {
                                                echo "Evet";
                                            } else {
                                                echo "Hayır";
                                            }
                                            ?>
                                        </td>
                                        <td class="center">
                                            <!-- Silme ve Güncelleme işlemleri için Font Awesome ikonları -->
                                            <a onclick="return onay();" href="delete.php?islem=urun&id=<?php echo $urun_listele_row["urun_id"]; ?>">
                                                <i class="fa fa-trash text-danger" title="Sil"></i>
                                            </a>
                                            <a href="productEdit.php?productId=<?php echo $urun_listele_row["urun_id"]; ?>">
                                                <i class="fa fa-pencil-alt text-primary" title="Güncelle"></i>
                                            </a>
                                            <a href="urundevam.php?resimekle=<?php echo $urun_listele_row["urun_id"]; ?>">
                                                <i class="fa fa-image text-warning" title="Resimleri Yönet"></i>
                                            </a>
                                            <a href="ozellik.php?urun_id=<?php echo $urun_listele_row["urun_id"]; ?>">
                                                <i class="fa fa-tasks text-info" title="Varyantları Yönet"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Ürün Listesi Bitiş -->

        </div>
    </div>
</div>

<?php include("footer.php"); ?>
