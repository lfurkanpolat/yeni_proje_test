<?php
header("Content-type: text/xml\n\n");
?>
<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">
<channel>
<?php
include("baglanti.php");
$ayar_sorgu = $baglanti->query("select * from ayarlar where ayar_id ='1'");
$ayar_row = mysqli_fetch_array($ayar_sorgu);
$url = $ayar_row["site_url"];
?>
<?php 
function seo($s) {
 $tr = array('ş','Ş','ı','I','İ','ğ','Ğ','ü','Ü','ö','Ö','Ç','ç','(',')','/',':',',','+','*');
 $eng = array('s','s','i','i','i','g','g','u','u','o','o','c','c','','','-','-','','','x');
 $s = str_replace($tr,$eng,$s);
 $s = strtolower($s);
 $s = preg_replace('/&amp;amp;amp;amp;amp;amp;amp;amp;amp;.+?;/', '', $s);
 $s = preg_replace('/\s+/', '-', $s);
 $s = preg_replace('|-+|', '-', $s);
 $s = preg_replace('/#/', '', $s);
 $s = str_replace('.', '', $s);
 $s = trim($s, '-');
 return $s;
}

/*Ürünleri Listele*/
$urun_sorgu = $baglanti->query("select * from merchant");
 if (mysqli_num_rows($urun_sorgu)!=0) {
	while($urun_row=mysqli_fetch_array($urun_sorgu)) {
	$urun_stok_kodu = $urun_row['urun_id'];
	$query = $baglanti->query("select * from urunler where stok_kodu = '$urun_stok_kodu'");
	$query_row = mysqli_fetch_array($query);
	$urun_seo_name = seo($query_row['urun_adi']);
?>
<item>
<id><?php echo $query_row["stok_kodu"]; ?></id>
<title><![CDATA[ <?php echo $query_row["urun_adi"]; ?> ]]></title>
<availability>in stock</availability>
<brand>Deppo</brand>
<quantity_to_sell_on_facebook><?php echo $query_row["stok_adet"]; ?></quantity_to_sell_on_facebook>
<description><![CDATA[ <?php echo $query_row["urun_adi"]; ?> ]]></description>
<google_product_category><?php echo $urun_row['gproductcategory']; ?></google_product_category>
<condition>new</condition>
<?php
$resim_query = $baglanti->query("select * from urun_resimleri where urun_id='$query_row[urun_id]'");
$resim_row = mysqli_fetch_array($resim_query); 
?>
<image_link><![CDATA[ <?php echo "$url/resimler/$resim_row[resim_rul]"; ?> ]]></image_link>
<link><![CDATA[ <?php echo "$url/$urun_seo_name-$query_row[urun_id]-urunu"; ?> ]]></link>
<price><![CDATA[ <?php if($query_row["indirimli_fiyat"] > 0) { echo $query_row["indirimli_fiyat"]; } else { echo $query_row["urun_fiyati"]; } ?> TRY ]]></price>
<item_group_id><?php echo $query_row["stok_kodu"]; ?></item_group_id>
</item>
<?php } } ?>
</channel>
</rss>