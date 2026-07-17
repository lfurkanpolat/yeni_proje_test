<?php include("header.php"); ?>
<script>
    function onay() 
    {
      if (confirm("Siparişi gerçekten silmek ister misiniz?"))
        return true;
      else 
        return false;
    }
</script>
        
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Silme İşlemi</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>

<div class="row">
<div class="col-lg-12">
<div class="panel panel-info">
<div class="panel-heading">Silme İşlemi Mesajı</div>
<div class="panel-body">
<?php
include("../baglanti.php");
$islem_tipi = $_GET["islem"];
$id = $_GET["id"];
if($islem_tipi == "menu") {
$baglanti->query("delete from menu where id = '$_GET[id]'");
echo "Kategori Başarıyla Silindi."; 
echo "<br><a style='color:#777777' href='kategori.php'>Geri Dön</a>";
}

if($islem_tipi == "brands") {
$baglanti->query("delete from brand where id = '$_GET[id]'");
echo "Marka Başarıyla Silindi."; 
echo "<br><a style='color:#777777' href='brands.php'>Geri Dön</a>";
}
if($islem_tipi == "comment") {
$baglanti->query("delete from comments where commentID = '$_GET[id]'");
echo "Yorum başarıyla silindi."; 
echo "<br><a style='color:#777777' href='comments.php'>Geri Dön</a>";
}
if($islem_tipi == "n11category") {
$baglanti->query("delete from n11_category where id = '$_GET[id]'");
echo "Kategori Başarıyla Silindi."; 
echo "<br><a style='color:#777777' href='xml-olusturucu.php?sub=category'>Geri Dön</a>";
}
if($islem_tipi == "urun") {
$resim_bul = $baglanti->query("select * from urun_resimleri where urun_id=$_GET[id]");
while ($resim_row = mysqli_fetch_array($resim_bul)) { 
$resim_adresi = $resim_row["resim_rul"];
unlink("../resimler/$resim_adresi"); 
}
$merchant_query = $baglanti->query("select * from urunler where urun_id=$_GET[id]");
$merchant_row = mysqli_fetch_array($merchant_query);
$urun_stok_kodu = $merchant_row["stok_kodu"];
$baglanti->query("delete from urunler where urun_id = '$_GET[id]'");
$baglanti->query("delete from urun_resimleri where urun_id = '$_GET[id]'");
$baglanti->query("delete from tags where post_id = '$_GET[id]'");
$baglanti->query("delete from merchant where urun_id = '$urun_stok_kodu'");
$baglanti->query("delete from ozellik where urun = '$_GET[id]'");
echo "Ürün ve Ürüne ait veriler başarıyla silindi."; 
echo "<br><a style='color:#777777' href='urunyonet.php'>Geri Dön</a>";
}
if($islem_tipi == "uyesil") {
$baglanti->query("delete from uyeler where uye_id = '$_GET[id]'");
$baglanti->query("delete from siparisler where user = '$_GET[id]'");
echo "Seçtiğiniz üye ve Üyeye ait siparişler başarıyla silindi."; 
echo "<br><a href='musteriler.php'>Geri Dön</a>";
}
if($islem_tipi == "siparis") {
$baglanti->query("delete from siparisler where siparis_no = '$_GET[id]'");
$baglanti->query("delete from takip_no where siparis_id = '$_GET[id]'");
echo "Seçtiğiniz üyeye ait siparişler başarıyla silindi.";
echo "<br><a href='siparisler.php'>Geri Dön</a>"; 
}
if($islem_tipi == "bank") {
$baglanti->query("delete from hesap_no where id = '$_GET[id]'");
echo "Seçtiğiniz banka bilgisi silinmiştir.";
echo "<br><a href='hesap_yonetimi.php'>Geri Dön</a>"; 
}
if($islem_tipi == "slayt") {
$resim_bul = $baglanti->query("select * from slaytlar where id=$_GET[id]");
$resim_row = mysqli_fetch_array($resim_bul);
$resim_adresi = "../resimler/".$resim_row["slayt_resim"];
unlink("$resim_adresi");
$baglanti->query("delete from slaytlar where id = '$_GET[id]'");
echo "Seçtiğiniz slayt başarıyla silindi.";
echo "<br><a style='color:#777777' href='slayt_yonetimi.php'>Geri Dön</a>"; 
}
if($islem_tipi == "sayfa") {
$baglanti->query("delete from sayfalar where sayfa_id = '$_GET[id]'");
echo "Seçtiğiniz sayfa sistemden silinmiştir."; 
echo "<br><a style='color:#777777' href='sayfalar.php'>Geri Dön</a>";
}
if($islem_tipi == "merchant") {
$baglanti->query("delete from merchant where id = '$_GET[id]'");
echo "Seçtiğiniz feed sistemden silinmiştir."; 
echo "<br><a style='color:#777777' href='merchant.php'>Geri Dön</a>";
}
if($islem_tipi == "merchantcategory") {
$baglanti->query("delete from merchant_category where category_id = '$_GET[id]'");
echo "Seçtiğiniz merchant kategorisi sistemden silinmiştir."; 
echo "<br><a style='color:#777777' href='merchant.php?sub=kategori'>Geri Dön</a>";
}
if($islem_tipi == "firsat") {
$baglanti->query("delete from firsat_urunleri where firsat_id = '$_GET[id]'");
echo "Seçtiğiniz fırsat sistemden silinmiştir."; 
echo "<br><a style='color:#777777' href='firsatlar.php'>Geri Dön</a>";
}
if($islem_tipi == "ozellik") {
$resim_bul = $baglanti->query("select * from urun_resimleri where resim_etiketi=$_GET[id]");
$resim_row = mysqli_fetch_array($resim_bul);
$resim_adresi = "../resimler/".$resim_row["resim_rul"];
unlink("$resim_adresi");
$baglanti->query("delete from ozellik where id = '$_GET[id]'");
$baglanti->query("delete from urun_resimleri where resim_etiketi = '$_GET[id]'");
echo "Seçtiğiniz özellik sistemden silinmiştir."; 
echo "<br><a style='color:#777777' href='ozellik.php'>Geri Dön</a>";
}
if($islem_tipi == "kargo") {
$baglanti->query("delete from kargolar where id = '$_GET[id]'");
echo "Seçtiğiniz kargo firması sistemden silinmiştir."; 
echo "<br><a style='color:#777777' href='kargolar.php'>Geri Dön</a>";
}
?>
</div>
</div>
</div>
</div>
<?php include("footer.php"); ?>