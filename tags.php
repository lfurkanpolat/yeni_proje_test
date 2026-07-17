<?php include("header1.php"); ?>
<?php
$tags_id_guvenlik = $_GET['id'];
$tag_sorgu = $baglanti->query("select * from tags where tag_id='$tags_id_guvenlik'");
$tag_row = mysqli_fetch_array($tag_sorgu);
$baslik = $tag_row["meta"];
?>
<?php if($tag_row["tag_id"] == "") { echo '<script language="javascript">location.href="404.html";</script>'; } ?>
<title><?php echo $baslik." | ".$site_adi_baslik; ?></title>
<meta name="description" content="<?php echo $tag_row["meta"]." ürünü en uygun fiyatlarla sitemiz üzerinden satın alabilirsiniz."; ?>" />
<?php include("header2.php"); ?>
<div class="temizle"></div>
<div class="globalgovde"  style="min-height:400px;">

<h1 class='ustbaslik'><img src='images/arrow.png' class='arrow' /><?php echo $baslik; ?></h1>
<?php
$urunsorgu = $baglanti->query("select * from urunler where urun_id ='$tag_row[post_id]'");
$urun_row = mysqli_fetch_array($urunsorgu);
$resimsorgu = $baglanti->query("select * from urun_resimleri where urun_id = '$urun_row[urun_id]'");
$resim_row = mysqli_fetch_array($resimsorgu);
$urun_seo_name = seo($urun_row['urun_adi']);
if($urun_row['indirimli_fiyat'] > 0) {

?>
<a class="index_text" href="<?php echo "$urun_seo_name-$urun_row[urun_id]-urunu"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<div class="uresdiv">
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
</div>
<br>
<p class="urunbilgi"><a class="index_text" href="<?php echo "$urun_seo_name-$urun_row[urun_id]-urunu"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>"><?php titlekisalt($urun_row["urun_adi"]); ?></a><br><del class="indirimsizfiyat"><?php $urun_fiyati = $urun_row["urun_fiyati"]; noktavirgul($urun_fiyati); ?> ₺</del><strong class="fiyat"><?php $indirimli_fiyat = $urun_row["indirimli_fiyat"]; noktavirgul($indirimli_fiyat); ?> ₺</strong></p>
</div>
</a>
<?php } else { ?>
<a class="index_text" href="<?php echo "$urun_seo_name-$urun_row[urun_id]-urunu"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<div class="uresdiv">
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
</div>
<br>
<p class="urunbilgi"><a class="index_text" href="<?php echo "$urun_seo_name-$urun_row[urun_id]-urunu"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>"><?php titlekisalt($urun_row["urun_adi"]); ?></a><br /><strong class="fiyat"><?php $urun_fiyati = $urun_row["urun_fiyati"]; noktavirgul($urun_fiyati); ?> ₺</strong></p>
</div>
</a>
<?php } ?>

<?php

$tags_search = $baglanti->query("select * from tags where meta = '$baslik' and tag_id != '$tags_id_guvenlik'");
while($tags_row = mysqli_fetch_array($tags_search)) { 
if(isset($tags_row["meta"])) { 
$product_id = $tags_row["post_id"];

$product_query = $baglanti->query("select * from urunler where urun_id = '$product_id'");
$product_row = mysqli_fetch_array($product_query);

$resimsorgu = $baglanti->query("select * from urun_resimleri where urun_id = '$product_row[urun_id]'");
$resim_row = mysqli_fetch_array($resimsorgu);

$urun_seo_name = seo($product_row['urun_adi']);
if($product_row['indirimli_fiyat'] > 0) {
?>
<a class="index_text" href="<?php echo "$urun_seo_name-$product_row[urun_id]-urunu"; ?>" title="<?php echo "$product_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<div class="uresdiv">
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $product_row["urun_adi"]; ?>" />
</div>
<p class="urunbilgi"><?php titlekisalt($product_row["urun_adi"]); ?><br><del class="indirimsizfiyat"><?php $urun_fiyati = $product_row["urun_fiyati"]; noktavirgul($urun_fiyati); ?> ₺</del><strong class="fiyat"><?php $indirimli_fiyat = $product_row["indirimli_fiyat"]; noktavirgul($indirimli_fiyat); ?> ₺</strong></p>
</div>
</a>
<?php } else { ?>
<a class="index_text" href="<?php echo "$urun_seo_name-$product_row[urun_id]-urunu"; ?>" title="<?php echo "$product_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<div class="uresdiv">
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $product_row["urun_adi"]; ?>" />
</div>
<p class="urunbilgi"><?php titlekisalt($product_row["urun_adi"]); ?><br /><strong class="fiyat"><?php $urun_fiyati = $product_row["urun_fiyati"]; noktavirgul($urun_fiyati); ?> ₺</strong></p>
</div>
</a>
<?php } } } ?>
</div>
</div>
<?php include("footer.php"); ?>