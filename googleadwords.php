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
$urlKur = 'https://www.tcmb.gov.tr/kurlar/today.xml';
	$ch = curl_init();
	curl_setopt( $ch, CURLOPT_URL, $urlKur );
	curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
	$xml = curl_exec( $ch );
	curl_close( $ch );

	$xmlObj = simplexml_load_string( $xml );
	//xml to json
	$json = json_decode( json_encode( $xmlObj ), true );

	$dolarKuruSatis = false;
	$dolarKuruAlis = false;

	if( $json && isset( $json['Currency'] ) ){
		foreach($json['Currency'] as $kur){
			if( $kur['@attributes']['CurrencyCode'] == 'USD' ){
				$dolarKuruSatis = $kur['ForexSelling'];
				$dolarKuruAlis = $kur['ForexBuying'];
				break;
			}
		}
	}
	$dolarkurX = substr($dolarKuruSatis,0,5);
	$dolarkur = round($dolarkurX, 2);
	
?>
<title><?php echo $ayar_row["site_adi"]; ?></title>
<link><?php echo $url; ?></link>
<description>Toptan fiyatına cep telefonu aksesuar, yedek parça, slikon kılıf, şarj aleti, kırılmaz cam, kulaklıklar, samsung şarj aletler</description>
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
$urun_sorgu = $baglanti->query("select * from merchant where reklam='1'");
 if (mysqli_num_rows($urun_sorgu)!=0) {
	while($urun_row=mysqli_fetch_array($urun_sorgu)) {
	$urun_stok_kodu = $urun_row['urun_id'];
	$query = $baglanti->query("select * from urunler where stok_kodu = '$urun_stok_kodu'");
	$query_row = mysqli_fetch_array($query);
	$urun_seo_name = $query_row['slug'];
	$brandID = $query_row['brandId'];
	$stok_kodu = $query_row['stok_kodu'];
	if($query_row["stok_adet"] > 0) {
?>
<item>
<g:id><?php echo $query_row["stok_kodu"]; ?></g:id>
<g:title><![CDATA[<?php echo $query_row["urun_adi"]; ?>]]></g:title>
<g:availability>in_stock</g:availability>
<g:brand><?php 
$brandQuery = $baglanti->query("select * from brand where id = '$brandID'");
$brandRow = mysqli_fetch_array($brandQuery);
echo $brandRow['name']; 
?></g:brand>
<g:adult>false</g:adult>
<g:description><![CDATA[<?php echo html_entity_decode(strip_tags($query_row["urun_detay"]), ENT_QUOTES, 'UTF-8'); ?>]]></g:description>
<g:google_product_category><?php echo $urun_row['gproductcategory']; ?></g:google_product_category>
<g:condition>new</g:condition>


<?php
// Ürüne ait tüm resimleri çek
$resim_query = $baglanti->query("SELECT * FROM urun_resimleri WHERE urun_id='$query_row[urun_id]' AND resim_turu != 1");

// İlk resmi <g:image_link> olarak ekle
if($resim_row = mysqli_fetch_array($resim_query)) {
    echo '<g:image_link><![CDATA[' . $url . '/resimler/' . $resim_row['resim_rul'] . ']]></g:image_link>';
}

// Kalan resimleri <g:additional_image_link> olarak ekle
while($resim_row = mysqli_fetch_array($resim_query)) {
    echo '<g:additional_image_link><![CDATA[' . $url . '/resimler/' . $resim_row['resim_rul'] . ']]></g:additional_image_link>';
}
?>





<g:link><![CDATA[<?php echo "$url/$urun_seo_name"; ?>]]></g:link>
<g:price><![CDATA[
<?php 
if($ayar_row["para_birimi"] == "TL") { 
$normalFiyat = $query_row['urun_fiyati'];
$indirimliFiyat = $query_row['indirimli_fiyat'];
} else { 
$normalFiyat = round($query_row['urun_fiyati'] * $dolarkur, 2);
$indirimliFiyat = round($query_row['indirimli_fiyat'] * $dolarkur, 2);
}

if($indirimliFiyat > 0) {
echo $indirimliFiyat; 
} else { 
echo $normalFiyat; 
} ?> TRY]]></g:price>
<?php $secenek_sorgu = $baglanti->query("select * from secenekler where id ='1'");
$secenek_row = mysqli_fetch_array($secenek_sorgu); ?>
<g:mpn><?php echo $stok_kodu."-12"; ?></g:mpn>
<g:shipping>
  <g:country>TR</g:country>
  <g:service>Standard</g:service>
  <g:price><?php echo $secenek_row["standart_kargo_fiyati"]; ?> TRY</g:price>
</g:shipping>
</item>
	<?php } } } ?>
</channel>
</rss>