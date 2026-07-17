<?php include("header1.php"); ?>
<title>Siparişinizi Oluşturun.</title>
<?php include("header2.php"); 
if(empty($uye_id)) { 
echo '<script language="javascript">location.href="404.html";</script>';
die();
} 
include("js/secenekler.php"); ?>



<!--Sağ Taraf Başlangıcı-->

<div class="ortagovde">
<p><a class="navigation_ust" href="index.php">Anasayfa > </a><a class="navigation_ust" href="sepetim.php">Alışveriş Sepetim >> </a><a class="navigation_ust" href="">Kasaya Git</a></p>
<h1 class='ustbaslik'>Siparişinizi Tamamlayın.</h2>
<?php
/*Adres ve Fatura Kontrolü*/
$adres_sorgu = $baglanti->query("select * from uyeler where uye_id = '$uye_id'");
$adres_row = mysqli_fetch_array($adres_sorgu);
if($adres_row["adres"] == "") {  ?>

<blockquote id="success">Adresiniz güncel değil, ürünleri kargoya verebilmemiz için lütfen geçerli bir adres giriniz.</blockquote>
<div class="adresgizle">
<form name="adres_guncelle" action="" method="post">
<p>İl : </p><p><select class="loginN" name="adres_il" required>
    <option>Şehir Seçiniz
    <option>Adana</option>
    <option>Adıyaman</option>
    <option>Afyon</option>
    <option>Ağrı</option>
    <option>Amasya</option>
    <option>Ankara</option>
    <option>Antalya</option>
    <option>Artvin</option>
    <option>Aydın</option>
    <option>Balıkesir</option>
    <option>Bilecik</option>
    <option>Bingöl</option>
    <option>Bitlis</option>
    <option>Bolu</option>
    <option>Burdur</option>
    <option>Bursa</option>
    <option>Çanakkale</option>
    <option>Çankırı</option>
    <option>Çorum</option>
    <option>Denizli</option>
    <option>Diyarbakır</option>
    <option>Edirne</option>
    <option>Elazığ</option>
    <option>Erzincan</option>
    <option>Erzurum</option>
    <option>Eskişehir</option>
    <option>Gaziantep</option>
    <option>Giresun</option>
    <option>Gümüşhane</option>
    <option>Hakkari</option>
    <option>Hatay</option>
    <option>Isparta</option>
    <option>Mersin</option>
    <option>İstanbul</option>
    <option>İzmir</option>
    <option>Kars</option>
    <option>Kastamonu</option>
    <option>Kayseri</option>
    <option>Kırklareli</option>
    <option>Kırşehir</option>
    <option>Kocaeli</option>
    <option>Konya</option>
    <option>Kütahya</option>
    <option>Malatya</option>
    <option>Manisa</option>
    <option>K.maraş</option>
    <option>Mardin</option>
    <option>Muğla</option>
    <option>Muş</option>
    <option>Nevşehir</option>
    <option>Niğde</option>
    <option>Ordu</option>
    <option>Rize</option>
    <option>Sakarya</option>
    <option>Samsun</option>
    <option>Siirt</option>
    <option>Sinop</option>
    <option>Sivas</option>
    <option>Tekirdağ</option>
    <option>Tokat</option>
    <option>Trabzon</option>
    <option>Tunceli</option>
    <option>Şanlıurfa</option>
    <option>Uşak</option>
    <option>Van</option>
    <option>Yozgat</option>
    <option>Zonguldak</option>
    <option>Aksaray</option>
    <option>Bayburt</option>
    <option>Karaman</option>
    <option>Kırıkkale</option>
    <option>Batman</option>
    <option>Şırnak</option>
    <option>Bartın</option>
    <option>Ardahan</option>
    <option>Iğdır</option>
    <option>Yalova</option>
    <option>Karabük</option>
    <option>Kilis</option>
    <option>Osmaniye</option>
    <option>Düzce</option>
   </select>
</p>
<p>Kargo Adresiniz :<p><p><textarea class="textarea" name="adres" required></textarea></p>
<input type="submit" name="guncelle" class="girisyap" value="Devam Et">
</form>
</div>
<?php if(isset($_POST["guncelle"])) {
	
	$baglanti->query("update uyeler set il='$_POST[adres_il]', adres='$_POST[adres]' where uye_id='$uye_id'"); ?>
	<div id="myModal" class="modal">
					  <div class="modal-content">
						<div class="modal-body">
						<p><span class="close">&times;</span></p><br>
						  <p><i style="color:#8cc974;" class="fa fa-check fa-3x"></i></p>
						  <p>Üyelik bilgileriniz başarıyla güncellendi, devam edebilirsiniz.</p>
						  <p><a class="girisyap" style="text-decoration:none;" href="siparis_tamamla.html">Devam Et</a></p>
						  <br>
						</div>
					  </div>
					</div>
	<?php } ?>

<?php } else { ?>
<form name="tamamla" action="odeme_yap.html" method="POST">
	<div class='singlesol'>
	<h3>Sipariş Özeti</h3>
	<?php 
	$ozet_sorgu = $baglanti->query("SELECT SUM(s_fiyat) FROM sepet where user='$uye_id'");
	$ozet_row = mysqli_fetch_array($ozet_sorgu);
	$toplam_urun_sorgu = $baglanti->query("SELECT * FROM sepet where user='$uye_id'");
	$toplam_urun 	= mysqli_num_rows($toplam_urun_sorgu);
	$toplam_urun_sorguX = $baglanti->query("SELECT * FROM sepet where user='$uye_id'");
	if($para_birimi == "TL") { 
	$toplamm = $ozet_row['SUM(s_fiyat)'];
	} else {
	$toplamm = round($ozet_row['SUM(s_fiyat)'] * $dolarkur, 2);
	}
	echo "<div class='sip_ozet'><center><p>$toplam_urun Çeşit Ürün</p>";
	echo "<h3>".$toplamm." TL</h3></center></div>"; 
	?>
	<h3>Teslimat Adresi :</h3>
	<p><?php echo "$adres_row[adres]"; ?></p>


	
	</div>
	<div class='singlesag'>
	<h3>Ödeme Seçeneklerine göz atın.</h3>
        
		<?php if($kredi_karti_odeme=="1") { ?>
        <p><input id="kart" checked="checked" type="radio" name="odeme_tipi" value="1" value="kart" />
        <label for="kart">Kredi Kartıyla Ödeme</label></p>
        <?php } ?>
		<h3>Kargo Seçenekleri</h3>
		<?php if($toplamm >= $ucretsiz_kargo_limit) { ?>
        <p><input checked="checked" type="radio" name="kargo_tipi" value="1" data-validation="radiocheck" />
        <label>Ücretsiz Kargo</label></p>
		<?php } else { 
		$kalan = $ucretsiz_kargo_limit - $toplamm; 
		?>
		<p><input checked="checked" type="radio" name="kargo_tipi" value="0" data-validation="radiocheck" />
        <label>Standart Kargo Ücreti <?php echo $standart_kargo_fiyati ; ?> TL</label></p>
		<p><div style="font-size:13px;">(<?php echo $ucretsiz_kargo_limit; ?> TL ve Üzeri alışverişlerde kargo ücretsiz, <?php echo $kalan; ?> TL ürün daha sepetinize eklemeniz durumunda kargo ücretsiz.)</div></p>
		<?php } ?>
		
		<input type="submit" name="odeme_yap" class="girisyap" style="float:left" value="Ödeme Yap">
	</div>
</form>
<?php } ?>

<div class="temizle"></div>
</div>


<?php include("footer.php"); ?>