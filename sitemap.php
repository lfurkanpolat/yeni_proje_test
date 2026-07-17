<?php
header("Content-type: text/xml\n\n");
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

include("baglanti.php");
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
$ayar_sorgu = $baglanti->query("select * from ayarlar where ayar_id ='1'");
$ayar_row = mysqli_fetch_array($ayar_sorgu);
$url = $ayar_row["site_url"];
$site_adi = $ayar_row["site_adi"];
echo 
"
<url>
<loc>$url</loc>
<priority>1</priority>
</url>
";
/*Kategorileri Listele*/
$cat_sorgu = $baglanti->query("select * from menu");
 if (mysqli_num_rows($cat_sorgu)!=0) {
	while($cat_row=mysqli_fetch_array($cat_sorgu)) {
	$cat_seo_name = seo($cat_row['menu']);
echo 
"
<url>
<loc>$url/category/$cat_seo_name/$cat_row[id]</loc>
<priority>0.6</priority>
</url>
";
}}
/*Kategorileri Listele*/

/*Sayfaları Listele*/
$sayfa_sorgu = $baglanti->query("select * from sayfalar");
 if (mysqli_num_rows($sayfa_sorgu)!=0) {
	while($sayfa_row=mysqli_fetch_array($sayfa_sorgu)) {
	$sayfa_seo_name = seo($sayfa_row['sayfa_baslik']);
echo 
"
<url>
<loc>$url/sayfa/$sayfa_seo_name/$sayfa_row[sayfa_id]</loc>
<priority>0.4</priority>
</url>
";
}}
/*Sayfaları Listele*/

/*Ürünleri Listele*/
$urun_sorgu = $baglanti->query("select * from urunler");
 if (mysqli_num_rows($urun_sorgu)!=0) {
	while($urun_row=mysqli_fetch_array($urun_sorgu)) {
	$urun_seo_name = $urun_row['slug'];
	$updateDate = date('c', strtotime($urun_row['updateDate']));
echo 
"
<url>
<loc>$url/$urun_seo_name</loc>
<lastmod>$updateDate</lastmod>
<priority>0.8</priority>
</url>
";
}}
/*Ürünleri Listele*/


/*Etiketleri Listele
$tags_sorgu = $baglanti->query("select * from tags");
 if (mysqli_num_rows($tags_sorgu)!=0) {
	while($tags_row=mysqli_fetch_array($tags_sorgu)) {
	$tags_seo_name = seo($tags_row['meta']);
echo 
"
<url>
<loc>$url/tags/$tags_seo_name/$tags_row[tag_id]</loc>
<changefreq>monthly</changefreq>
<priority>0.4</priority>
</url>
";
}}
Etiketleri Listele*/

?>



<url>
<loc><?php echo "$url"; ?>/girisyap.html</loc>
<changefreq>monthly</changefreq>
<priority>0.4</priority>
</url>

<url>
<loc><?php echo "$url"; ?>/uye_ol.html</loc>
<changefreq>monthly</changefreq>
<priority>0.2</priority>
</url>

</urlset>