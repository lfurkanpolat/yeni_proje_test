<?php include("header1.php"); ?>
<?php 
$kategori_guvenlik = $_GET['kategori'];
$cat_sorg = $baglanti->query("select * from menu where id = '$kategori_guvenlik'");
$cat_row = mysqli_fetch_array($cat_sorg);
?>
<?php if($cat_row["id"] == "") { echo '<script language="javascript">location.href="404.html";</script>'; } ?>
<?php if(isset($_GET["page"])) { $new_page_name = $_GET["page"]; ?>
<title><?php echo $cat_row["menu"]." - Sayfa ".$new_page_name." | ".$site_adi_baslik; ?></title>
<?php } else { ?>
<title><?php echo $cat_row["menu"]." | ".$site_adi_baslik; ?></title>
<?php } ?>
<?php 
//Category açıklamalası schema için
$catDesc = $cat_row["cat_aciklama"];
$CatDescTags = str_replace(["\r\n", "\n", "\r"], '', $catDesc);
$catDescNew = trim(strip_tags($CatDescTags));

// Entity’leri tam açmak için döngüyle decode et
do {
    $onceki = $catDescNew;
    $catDescNew = html_entity_decode($catDescNew, ENT_QUOTES | ENT_HTML5, 'UTF-8');
} while ($catDescNew !== $onceki);

// Sonrasında htmlspecialchars uygula (güvenlik için)
$catDescNew = htmlspecialchars($catDescNew, ENT_QUOTES | ENT_HTML5, 'UTF-8');
//Category açıklaması schema için bitişi

$catDescNewX = mb_substr($catDescNew, 0, 150, 'UTF-8');
?>
<meta name="description" content="<?php echo $catDescNewX; ?>" />
<meta name="keywords" content="<?php echo $cat_row["keyword"]; ?>" />
<meta property="og:title" content="<?php echo $cat_row["menu"]." | ".$site_adi_baslik; ?>" />
<meta property="og:description" content="<?php echo $catDescNew; ?>" />
<meta property="og:url" content="<?php echo $geldigi_yer; ?>/" />
<meta property="og:image" content="<?php echo $url; ?>/images/logo.png" />
<meta property="og:site_name" content="<?php echo $ayar_row["site_adi"]; ?>" />
<meta property="og:type" content="website" />
<meta name="twitter:card" content="summary">
<meta name="twitter:image" content="<?php echo $url; ?>/images/logo.png">
<meta name="twitter:url" content="<?php echo $geldigi_yer; ?>/">
<meta name="twitter:title" content="<?php echo $ayar_row["facebook"]; ?>">
<meta name="twitter:description" content="<?php echo $catDescNew; ?>">
<script src="js/jquery-1.8.0.min.js" type="text/javascript"></script>
<style>
.caticerik{ 
	height: 75px;
    overflow: hidden;
	}
	.devamyazi{
	cursor:pointer;
	}
	</style>
<?php include("header2.php"); include("js/secenekler.php"); ?>
<div class="ortagovde">

<?php 
$category = $baglanti->query("select * from menu where ustid = '$kategori_guvenlik'");
$toplamina_bak = mysqli_fetch_assoc($category);
$category_toplam = ceil($toplamina_bak["id"]);
if($category_toplam == "0") { ?>


<!--Alt Kategorisi yok ise global govde yap Başlangıcı-->

<h1 style="float:left;"><?php echo $cat_row["menu"]; ?> kategorisindeki ürünler gösteriliyor</h1>
<div class="selectdiv">
<form name="form" action="" method="POST">
Sırala : <select class="selectx" name="myfield" onchange="this.form.submit()">
<?php if(isset($_REQUEST["myfield"])) { ?>
<?php if($_REQUEST["myfield"] == "1") { ?>
<option value="1" selected="selected">Ucuzdan Pahalıya</option>
<option value="2">Pahalıdan Ucuza</option>
<?php } if($_REQUEST["myfield"] == "2") { ?>
<option value="1">Ucuzdan Pahalıya</option>
<option value="2" selected="selected">Pahalıdan Ucuza</option>
<?php } } else { ?>
<option>Akıllı Sıralama</option>
<option value="1">Ucuzdan Pahalıya</option>
<option value="2">Pahalıdan Ucuza</option>
<?php } ?>
</select>
<noscript><input type="submit" value="Submit"></noscript>
</form>
</div>
<div class="temizle"></div>
<div class="caticerik"><?php echo $cat_row["cat_aciklama"]; ?></div>
	<div class="devaminioku">
		<div class="devamyazi btn">Devamını Oku</div>
	</div>
		<script>
	jQuery(function($){
		//ANA SAYFA DEVAMINI OKU
		$('.devamyazi').on('click',function(){
			
			if($(this).hasClass('aktif')){
				$('.caticerik').css({'height':'75px'});
				$(this).removeClass('aktif');
			}else{
				$('.caticerik').css({'height':'auto'});
				$(this).addClass('aktif');
			}
			
		});
		//ANA SAYFA DEVAMINI OKU
	});
	</script>

<?php
$sorgu = $baglanti->query("SELECT COUNT(*) AS urun_id FROM urunler WHERE kategori = '$kategori_guvenlik'");
$sonuc = mysqli_fetch_assoc($sorgu);
$toplam_icerik = $sonuc['urun_id'];
$icerik_varmi = ceil($toplam_icerik);
if($icerik_varmi < 1) { echo "Bu kategoride henüz ürün eklenmemiştir."; } else {
$toplam_sayfa = ceil($toplam_icerik / $kategori_sayisi);
 
$sayfa = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if($sayfa < 1) $sayfa = 1; 
if($sayfa > $toplam_sayfa) $sayfa = $toplam_sayfa; 
$limit = ($sayfa - 1) * $kategori_sayisi;

$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' order by urun_id DESC LIMIT ' . $limit . ', ' . $kategori_sayisi);

if(isset($_REQUEST["myfield"])) {
if($_REQUEST["myfield"] == 1) {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' order by urun_fiyati ASC LIMIT ' . $limit . ', ' . $kategori_sayisi);
}
if($_REQUEST["myfield"] == 2) {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' order by urun_fiyati DESC LIMIT ' . $limit . ', ' . $kategori_sayisi);
}

}


while($urun_row = mysqli_fetch_array($sorgu)) { 
$resimsorgu = $baglanti->query("select * from urun_resimleri where urun_id = '$urun_row[urun_id]' and resim_turu = '1'");
$resim_row = mysqli_fetch_array($resimsorgu);
$urun_seo_name = seo($urun_row['urun_adi']);
if($urun_row['indirimli_fiyat'] > 0) {
	
	
$normal_fiyat = $urun_row['urun_fiyati'];
$indirimli_fiyat = $urun_row['indirimli_fiyat'];
$productSlug = $urun_row['slug'];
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
<a class="index_text" href="<?php echo "$productSlug"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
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
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
<?php } ?>
</div>
<div class="urunbilgi">
<div class="urunbasliktext"><?php titlekisalt($urun_row["urun_adi"]); ?></div>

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

<del class="indirimsizfiyat"><?php if($para_birimi == "TL") { $urun_fiyati = $urun_row["urun_fiyati"]; } else { $urun_fiyati = round($urun_row["urun_fiyati"] * $dolarkur, 2); } noktavirgul($urun_fiyati); ?>₺</del><strong class="fiyat"><?php if($para_birimi == "TL") { $indirimli_fiyat = $urun_row["indirimli_fiyat"]; } else { $indirimli_fiyat = round($urun_row["indirimli_fiyat"] * $dolarkur, 2); } noktavirgul($indirimli_fiyat); ?>₺</strong>
</div>

</div>
</a>
<?php } else { ?>
<a class="index_text" href="<?php echo "$productSlug"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<?php if($normal_fiyatProduct >= $ucretsiz_kargo_limit) { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Kargo Ücretsiz</div>
<?php } else { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Hızlı Teslimat</div>
<?php } ?>
<div class="uresdiv">
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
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

<?php } } ?>
<!--İndirimli Fiyat Varmı-->

<div class="temizle"></div>
<!--Sayfalama Başlangıcı-->
<div class="sayfalamasablon"> 
<?php
if(isset($_REQUEST["myfield"])) {
$link_olustur = "&myfield=".$_REQUEST["myfield"];
} else { $link_olustur = ""; }
$cat_name_bul = $baglanti->query("select * from menu where id = '$kategori_guvenlik'");
$cat_name_row = mysqli_fetch_array($cat_name_bul);
$cat_name_seo = seo($cat_name_row["menu"]);
$sayfa_goster = 3; // gösterilecek sayfa sayısı
$en_az_orta = ceil($sayfa_goster/2);
$en_fazla_orta = ($toplam_sayfa+1) - $en_az_orta;
$sayfa_orta = $sayfa;
if($sayfa_orta < $en_az_orta) $sayfa_orta = $en_az_orta;
if($sayfa_orta > $en_fazla_orta) $sayfa_orta = $en_fazla_orta;
$sol_sayfalar = round($sayfa_orta - (($sayfa_goster-1) / 2));
$sag_sayfalar = round((($sayfa_goster-1) / 2) + $sayfa_orta); 
if($sol_sayfalar < 1) $sol_sayfalar = 1;
if($sag_sayfalar > $toplam_sayfa) $sag_sayfalar = $toplam_sayfa;
if($sayfa != 1) echo '<div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page=1'.$link_olustur.'">İlk Sayfa</a></div> ';
if($sayfa != 1) echo ' <div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.($sayfa-1).$link_olustur.'">Önceki</a></div> ';
for($s = $sol_sayfalar; $s <= $sag_sayfalar; $s++) {
    if($sayfa == $s) {
        echo '<div class="secilisayfa">' . $s . '</div> ';
    } else {
        echo '<div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.$s.$link_olustur.'">'.$s.'</a></div> ';
    }
}
if($sayfa != $toplam_sayfa)
echo '<div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.($sayfa+1).$link_olustur.'">Sonraki</a></div>';
if($sayfa != $toplam_sayfa) echo ' <div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.$toplam_sayfa.$link_olustur.'">Son Sayfa</a></div>';
}
?>
</div>
<!--Sayfalama Bitişi-->
<div class="temizle"></div>

<!--Alt Kategorisi yok ise global govde yap bitişi-->
<?php } else { ?>







<!--Sağ Taraf Başla-->

<h1 style="float:left;"><?php echo $cat_row["menu"]; ?></h1>
<div class="selectdiv">
<form name="form" action="" method="POST">
Sırala : <select class="selectx" name="myfield" onchange="this.form.submit()">

<?php if(isset($_REQUEST["myfield"])) { ?>
<?php if($_REQUEST["myfield"] == "1") { ?>
<option value="1" selected="selected">Ucuzdan Pahalıya</option>
<option value="2">Pahalıdan Ucuza</option>
<?php } if($_REQUEST["myfield"] == "2") { ?>
<option value="1">Ucuzdan Pahalıya</option>
<option value="2" selected="selected">Pahalıdan Ucuza</option>
<?php } } else { ?>
<option>Akıllı Sıralama</option>
<option value="1">Ucuzdan Pahalıya</option>
<option value="2">Pahalıdan Ucuza</option>
<?php } ?>
</select>

<noscript><input type="submit" value="Submit"></noscript>
</form>
</div>

<div class="temizle"></div>
<?php
//GET ile gelen kategoriyi bulalım.
$kategori_turu_sorgu = $baglanti->query("select * from menu where id='$kategori_guvenlik'");
$kategori_turu_row = mysqli_fetch_array($kategori_turu_sorgu);

//Bulduğumuz kategorinin 'ustid' eğer 0 ise yani ana kategori ise altındaki kategorileri bulalım.
if($kategori_turu_row["ustid"] == "0") {
$ust_id = $kategori_turu_row["id"];

//Sorgumuzu yazıyoruz...
$yeni_sorgu = $baglanti->query("select * from menu where ustid = '$ust_id'");
while($yeni_row = mysqli_fetch_array($yeni_sorgu)) {

//Alt kategoriyi bulduk şimdi alt kategorinin ID'si ile başka alt kategori varmı bakalım.
$deneme = $yeni_row["id"];
$son_sorgu = $baglanti->query("select * from menu where ustid = '$deneme'");
while($son_row = mysqli_fetch_array($son_sorgu)) {

//Başka alt kategorileri de bulduk daha derine inemeyiz burada işimiz bitiyor.
$deneme_yeni = $son_row["id"];

//Şimdi sorgularımızı manuel olarak oluşturuyoruz...
$sorgu_olustur_new .= "kategori = $deneme_yeni or ";
}
@$sorgu_olustur .= "kategori = $deneme or ";
}

//Oluşturduğumuz sorgunun sonundaki 'OR' deyimini trim ile siliyoruz.
$trim = trim($sorgu_olustur, " or ");
@$trim_alt = trim($sorgu_olustur_new, " or ");

//En altteki aktegorinin sorgusu boş değilse trimleri sorguları yani değişkenleri birleştirip sorgu için son rütuşu atıyoruz.
if($trim_alt != "") {
$trim = $trim." or ".$trim_alt;
}
} 
//Ve nihayet sorgumuza geldik eğer sorgumuzun içi boş ise bu işlemleri boşa yaptık...
if($trim == "") {
$sorgu = $baglanti->query("SELECT COUNT(*) AS urun_id FROM urunler WHERE kategori = '$kategori_guvenlik'");
}
//Boş değilse işe yaradı demek, Alt kategori ve Onunda altındaki kategorideki ürünleri listelemeyi başardık.
else {
$sorgu = $baglanti->query("SELECT COUNT(*) AS urun_id FROM urunler WHERE kategori = '$kategori_guvenlik' or $trim");
}
//Şimdi ekrana çıktılarımızı basalım artık.
$sonuc = mysqli_fetch_assoc($sorgu);
$toplam_icerik = $sonuc['urun_id'];
$icerik_varmi = ceil($toplam_icerik);
if($icerik_varmi < 1) { echo "Bu kategoride henüz ürün eklenmemiştir."; } else {
$toplam_sayfa = ceil($toplam_icerik / $kategori_sayisi);
 
$sayfa = isset($_GET['page']) ? (int) $_GET['page'] : 1;
 
if($sayfa < 1) $sayfa = 1; 
if($sayfa > $toplam_sayfa) $sayfa = $toplam_sayfa; 
 
$limit = ($sayfa - 1) * $kategori_sayisi;

//AYNI SORGULAR BAŞLANGICI

//Ana Kategori İse ancak alt kategorisi yok ise.//
if($trim == "") {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' order by urun_id DESC LIMIT ' . $limit . ', ' . $kategori_sayisi);
//AKILLI SIRALAMA POST EDİLMİŞSE
if(isset($_REQUEST["myfield"])) {
if($_REQUEST["myfield"] == 1) {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' order by urun_fiyati ASC LIMIT ' . $limit . ', ' . $kategori_sayisi);
}if($_REQUEST["myfield"] == 2) {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' order by urun_fiyati DESC LIMIT ' . $limit . ', ' . $kategori_sayisi);
}
}
//AKILLI SIRALAMA POST EDİLMİŞSE
}


//Alt Kategori İse//
else {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' or '.$trim.' order by urun_id DESC LIMIT ' . $limit . ', ' . $kategori_sayisi);
//AKILLI SIRALAMA POST EDİLMİŞSE
if(isset($_REQUEST["myfield"])) {
if($_REQUEST["myfield"] == 1) {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' or '.$trim.' order by urun_fiyati ASC LIMIT ' . $limit . ', ' . $kategori_sayisi);
} if($_REQUEST["myfield"] == 2) {
$sorgu = $baglanti->query('SELECT * FROM urunler WHERE kategori='.$kategori_guvenlik.' or '.$trim.' order by urun_fiyati DESC LIMIT ' . $limit . ', ' . $kategori_sayisi);
}
}
//AKILLI SIRALAMA POST EDİLMİŞSE

}
while($urun_row = mysqli_fetch_array($sorgu)) { 
$resimsorgu = $baglanti->query("select * from urun_resimleri where urun_id = '$urun_row[urun_id]' and resim_turu = '1'");
$resim_row = mysqli_fetch_array($resimsorgu);
$productSlug = $urun_row['slug'];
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
<a class="index_text" href="<?php echo "$productSlug"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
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
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
<?php } ?>
</div>
<div class="urunbilgi">
<div class="urunbasliktext"><?php titlekisalt($urun_row["urun_adi"]); ?></div>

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

<del class="indirimsizfiyat"><?php if($para_birimi == "TL") { $urun_fiyati = $urun_row["urun_fiyati"]; } else { $urun_fiyati = round($urun_row["urun_fiyati"] * $dolarkur, 2); } noktavirgul($urun_fiyati); ?>₺</del><strong class="fiyat"><?php if($para_birimi == "TL") { $indirimli_fiyat = $urun_row["indirimli_fiyat"]; } else { $indirimli_fiyat = round($urun_row["indirimli_fiyat"] * $dolarkur, 2); } noktavirgul($indirimli_fiyat); ?>₺</strong>
</div>

</div>
</a>
<?php } else { ?>
<a class="index_text" href="<?php echo "$productSlug"; ?>" title="<?php echo "$urun_row[urun_adi]"; ?>">
<div class="urunkutusu" align="center">
<?php if($normal_fiyatProduct >= $ucretsiz_kargo_limit) { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Kargo Ücretsiz</div>
<?php } else { ?>
<div class="bedava_kargo"><i class="fa fa-truck fa-1x"></i> Hızlı Teslimat</div>
<?php } ?>
<div class="uresdiv">
<img border="0" class="urunresim" src="<?php echo "$url/resimler/$resim_row[resim_rul]"; ?>" alt="<?php echo $urun_row["urun_adi"]; ?>" />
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


<?php } } ?>


<div class="temizle"></div>
<!--Sayfalama Başlangıcı-->
<div class="sayfalamasablon"> 
<?php
if(isset($_REQUEST["myfield"])) {
$link_olustur = "&myfield=".$_REQUEST["myfield"];
} else { $link_olustur = ""; }
$cat_name_bul = $baglanti->query("select * from menu where id = '$kategori_guvenlik'");
$cat_name_row = mysqli_fetch_array($cat_name_bul);
$cat_name_seo = seo($cat_name_row["menu"]);
$sayfa_goster = 3; // gösterilecek sayfa sayısı
$en_az_orta = ceil($sayfa_goster/2);
$en_fazla_orta = ($toplam_sayfa+1) - $en_az_orta;
$sayfa_orta = $sayfa;
if($sayfa_orta < $en_az_orta) $sayfa_orta = $en_az_orta;
if($sayfa_orta > $en_fazla_orta) $sayfa_orta = $en_fazla_orta;
$sol_sayfalar = round($sayfa_orta - (($sayfa_goster-1) / 2));
$sag_sayfalar = round((($sayfa_goster-1) / 2) + $sayfa_orta); 
if($sol_sayfalar < 1) $sol_sayfalar = 1;
if($sag_sayfalar > $toplam_sayfa) $sag_sayfalar = $toplam_sayfa;
if($sayfa != 1) echo '<div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page=1'.$link_olustur.'">İlk Sayfa</a></div> ';
if($sayfa != 1) echo ' <div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.($sayfa-1).$link_olustur.'">Önceki</a></div> ';
for($s = $sol_sayfalar; $s <= $sag_sayfalar; $s++) {
    if($sayfa == $s) {
        echo '<div class="secilisayfa">' . $s . '</div> ';
    } else {
        echo '<div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.$s.$link_olustur.'">'.$s.'</a></div> ';
    }
}
if($sayfa != $toplam_sayfa)
echo '<div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.($sayfa+1).$link_olustur.'">Sonraki</a></div>';
if($sayfa != $toplam_sayfa) echo ' <div class="sayfalama"><a class="a" href="category/'.$cat_name_seo.'/'.$kategori_guvenlik.'?page='.$toplam_sayfa.$link_olustur.'">Son Sayfa</a></div>';
}
?>

</div>


<?php } ?>
</div>
<!--Sağ Taraf Bitişi-->
<!--orta gövde bitişi-->
<?php include("footer.php"); ?>