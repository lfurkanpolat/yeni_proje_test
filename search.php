<?php include("header1.php"); if(isset($_GET["q"])) { $kelime = guvenliForm($_GET["q"]); } ?>
<title><?php echo $kelime." | ".$site_adi_baslik; ?></title>
<?php include("header2.php"); 
include("js/secenekler.php"); 
?>

<div class="ortagovde">
<?php if($kelime == "") { echo '<script language="javascript">location.href="404.html";</script>'; } ?>
<h1 class="ustbaslik" style="margin-left:15px;">Arama Sonuçları</h1>
<?php 
if (isset($kelime) && trim($kelime != "") ) {
	$basliklike=array();
	$parcala=explode(' ',trim($kelime));
	foreach($parcala as $x){
	$basliklike[]="urun_adi like '%$x%'";
	}
	$baslikk=implode(' AND ',$basliklike);

$arama_sorgu = $baglanti->query("select * from urunler where ($baslikk) order by urun_id DESC LIMIT 0,50");
while($urun_row = mysqli_fetch_array($arama_sorgu)) { 
$resimsorgu = $baglanti->query("select * from urun_resimleri where urun_id = '$urun_row[urun_id]' and resim_turu = '1'");
$resim_row = mysqli_fetch_array($resimsorgu);
$urun_seo_name = $urun_row['slug'];
if($urun_row['indirimli_fiyat'] > 0) {
	
	
$normal_fiyat = $urun_row['urun_fiyati'];
$indirimli_fiyat = $urun_row['indirimli_fiyat'];
if($para_birimi == "TL") { 
$normal_fiyatProduct = $urun_row['urun_fiyati'];
$indirimli_fiyatProduct = $urun_row['indirimli_fiyat'];
} else { 
$normal_fiyatProduct = round($urun_row['urun_fiyati'] * $dolarkur, 2);
$indirimli_fiyatProduct = round($urun_row['indirimli_fiyat'] * $dolarkur, 2);
}

$cikarma = $indirimli_fiyat - $normal_fiyat;
$bolme = $cikarma / $normal_fiyat;
$carpma =  $bolme * 100;
$indirim_yuzdesi = str_replace("-","",$carpma);
	

?>

<a class="index_text" href="<?php echo "$urun_seo_name"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<?php if($indirimli_fiyatProduct >= $ucretsiz_kargo_limit) { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Kargo Ücretsiz</div>
<div class="indirimorani" style="background:#<?php echo $hover_code; ?>"><i class="fa fa-truck fa-1x"></i> %<?php echo ceil($indirim_yuzdesi); ?> indirim</div>
<?php } else { ?>
<div class="bedava_kargo" style="background:#<?php echo $hover_code; ?>"><i class="fa fa-truck fa-1x"></i> %<?php echo ceil($indirim_yuzdesi); ?> indirim</div>
<?php } ?>
<div class="uresdiv">
<?php if($resim_row["resim_rul"] == "") { ?>
<img border="0" class="urunresim" src="<?php echo "$url/images/resimyok.png"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
<?php } else { ?>
<figure><img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" /></figure>
<?php } ?>
</div>
<div class="urunbilgi"><div class="urunbasliktext"><?php titlekisalt($urun_row["urun_adi"]); ?></div>
<?php
	$commentQuery = $baglanti->query("SELECT productID FROM comments WHERE productID = '$urun_row[urun_id]'");
	$commentRow = $commentQuery->fetch_assoc();
	if(isset($commentRow["productID"])) { ?>
	<div class="yildiz-container" style="margin-top:-10px;">
	<?php
	//Puanların ortalamasını bulup hesaplamamız lazım
	$puanOrtalamasiQ = $baglanti->query("select SUM(commentRating) FROM comments WHERE productID = '$urun_row[urun_id]'");
	$puanToplamiR = $puanOrtalamasiQ->fetch_assoc();
	$commentQ = $baglanti->query("SELECT commentID FROM comments WHERE productID = '$urun_row[urun_id]'");
	$commentR = $commentQ->num_rows;
	$puanOrtalamasi1 = $puanToplamiR["SUM(commentRating)"]/$commentR;
	$puanOrtalamasi = ceil($puanOrtalamasi1);
	//Puanların ortalamasını bulup hesaplamamız lazım
	for ($i = 1; $i <= 5; $i++) : ?>
        <?php if ($i <= $puanOrtalamasi) : //görünecek yıldız sayısı?>
            <span class="yildiz sari">&#9733;</span>
        <?php else : ?>
            <span class="yildiz">&#9733;</span>
        <?php endif; ?>
    <?php endfor; echo "<span class='urunbasliktext'>(".$commentR.")</span>"; ?>
	</div>
	<?php } ?>

<del class="indirimsizfiyat"><?php if($para_birimi == "TL") { $urun_fiyati = $urun_row["urun_fiyati"]; } else { $urun_fiyati = round($urun_row["urun_fiyati"] * $dolarkur, 2); } noktavirgul($urun_fiyati); ?>₺</del><strong class="fiyat"><?php if($para_birimi == "TL") { $indirimli_fiyat = $urun_row["indirimli_fiyat"]; } else { $indirimli_fiyat = round($urun_row["indirimli_fiyat"] * $dolarkur, 2); } noktavirgul($indirimli_fiyat); ?>₺</strong></div>
</div>
</a>
<?php } else { ?>
<a class="index_text" href="<?php echo "$urun_seo_name"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<?php if($normal_fiyatProduct >= $ucretsiz_kargo_limit) { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Kargo Ücretsiz</div>
<?php } else { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Hızlı Teslimat</div>
<?php } ?>
<div class="uresdiv">
<figure><img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" /><figcaption><?php echo $urun_row["urun_adi"]; ?></figcaption></figure>
</div>
<div class="urunbilgi"><div class="urunbasliktext"><?php titlekisalt($urun_row["urun_adi"]); ?></div>
<?php
	$commentQuery = $baglanti->query("SELECT productID FROM comments WHERE productID = '$urun_row[urun_id]'");
	$commentRow = $commentQuery->fetch_assoc();
	if(isset($commentRow["productID"])) { ?>
	<div class="yildiz-container" style="margin-top:-10px;">
	<?php
	//Puanların ortalamasını bulup hesaplamamız lazım
	$puanOrtalamasiQ = $baglanti->query("select SUM(commentRating) FROM comments WHERE productID = '$urun_row[urun_id]'");
	$puanToplamiR = $puanOrtalamasiQ->fetch_assoc();
	$commentQ = $baglanti->query("SELECT commentID FROM comments WHERE productID = '$urun_row[urun_id]'");
	$commentR = $commentQ->num_rows;
	$puanOrtalamasi1 = $puanToplamiR["SUM(commentRating)"]/$commentR;
	$puanOrtalamasi = ceil($puanOrtalamasi1);
	//Puanların ortalamasını bulup hesaplamamız lazım
	for ($i = 1; $i <= 5; $i++) : ?>
        <?php if ($i <= $puanOrtalamasi) : //görünecek yıldız sayısı?>
            <span class="yildiz sari">&#9733;</span>
        <?php else : ?>
            <span class="yildiz">&#9733;</span>
        <?php endif; ?>
    <?php endfor; echo "<span class='urunbasliktext'>(".$commentR.")</span>"; ?>
	</div>
	<?php } ?>
	<strong class="fiyat"><?php if($para_birimi == "TL") { $urun_fiyati = $urun_row["urun_fiyati"]; } else { $urun_fiyati = round($urun_row["urun_fiyati"] * $dolarkur, 2); } noktavirgul($urun_fiyati); ?>₺</strong></div>
</div>
</a>

<?php } } } ?>
<!--İndirimli Fiyat Varmı-->
<div class="temizle"></div>
</div>

<?php include("footer.php"); ?>