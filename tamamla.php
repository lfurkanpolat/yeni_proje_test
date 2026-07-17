<?php include("header1.php"); ?>
<title>Ödeme Sayfası</title>
<?php date_default_timezone_set('Europe/Istanbul');?>
<style>
.kartOdeme {
font-size:14px; text-align:center; min-height:450px;
}
.mobil_uyari { display:none; }
@media only screen and (min-width: 480px) and (max-width: 767px) {
.mobil_uyari { display:none; }
}
@media only screen and (max-width: 479px) {
.mobil_uyari { display:block; font-size:13px; }
.girisyap_sol { margin-top:-15px; min-height:100px; }
.kartOdeme {

}
}

</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(function() {
        var btn = document.getElementById("iyzi-proceed-to-co");
        if (btn) {
            btn.click();
        }
    }, 1000); // 1 saniye gecikme
});
</script>
<?php  
include("header2.php");
/** NetGSM Sms Modülü APİ Bilgileri **/
include("secenekler.php");
function sendsms($msg, $telno, $header, $username, $pass)
{
  $startdate=date('d.m.Y H:i');
  $startdate=str_replace('.', '',$startdate );
  $startdate=str_replace(':', '',$startdate);
  $startdate=str_replace(' ', '',$startdate);
  
  $stopdate=date('d.m.Y H:i', strtotime('+1 day'));
  $stopdate=str_replace('.', '',$stopdate );
  $stopdate=str_replace(':', '',$stopdate);
  $stopdate=str_replace(' ', '',$stopdate);

  
	$url="http://api.netgsm.com.tr/bulkhttppost.asp?usercode=$username&password=$pass&gsmno=$telno&message=$msg&msgheader=$header&startdate=$startdate&stopdate=$stopdate";
	//echo $url;
	
    $ch = curl_init(); 
    curl_setopt($ch,CURLOPT_URL,$url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
//  curl_setopt($ch,CURLOPT_HEADER, false);
    $output=curl_exec($ch);
    curl_close($ch);
    return $output;
	
}
if(empty($uye_id)) { 
echo '<script language="javascript">location.href="404.html";</script>';
die();
} 

include("js/secenekler.php");
/**Elimizdeki mevcut veriler*/

	$ozet_sorgu = $baglanti->query("SELECT SUM(s_fiyat) FROM sepet where user='$uye_id'");
	$ozet_row = mysqli_fetch_array($ozet_sorgu);
	$toplam_urun_sorgu = $baglanti->query("SELECT * FROM sepet where user='$uye_id'");
	$toplam_urun = mysqli_num_rows($toplam_urun_sorgu);
	if($para_birimi == "TL") { 
	$toplam_tutarx = $ozet_row["SUM(s_fiyat)"];
	} else {
	$toplam_tutarx = round($ozet_row['SUM(s_fiyat)'] * $dolarkur, 2);
	}
	$toplam_tutar = str_replace(".", ",", $toplam_tutarx);
	$kargo_ucretiS = "0";
	if(isset($_POST["kargo_tipi"])) { if($_POST["kargo_tipi"] =="0") { $kargo_ucretiS = $standart_kargo_fiyati; $toplam_tutarm = $toplam_tutarx + $standart_kargo_fiyati; $toplam_tutar = str_replace(".", ",", $toplam_tutarm); } }
	/**Müşteri Bul**/
	$musteri_query = $baglanti->query("select * from uyeler where uye_id='$uye_id'");
	$musteri_row = mysqli_fetch_array($musteri_query);
	$musteri_ad = $musteri_row["uye_ad"];
	$musteri_soyad = $musteri_row["uye_soyad"];
	$musteri_adres = $musteri_row["adres"];
	$musteri_tlf = $musteri_row["cep_telefon"];
	$musteri_il = $musteri_row["il"];
	$musteri_eposta = $musteri_row["e_posta"];
	$musteri_ip = $_SERVER['REMOTE_ADDR'];
	/**Üretilecek Veriler**/
	$islem_saati =  date('Y-m-d H:i:s');
	$kayitno = $baglanti->query("select * from siparisler order by siparis_no DESC limit 0, 1");
	$kayitrow = mysqli_fetch_array($kayitno);
	if(isset($kayitrow["siparis_no"])) { $iyz_sipno = $kayitrow["siparis_no"]; }
	$toplam_tutarnokta = str_replace(",", ".", $toplam_tutar);
	if(isset($_POST["siparis_no"])) { if($kayitrow["siparis_no"] == "") { $siparis_no = "11998"; } else { $siparis_no = $kayitrow["siparis_no"]+1; } }
?>


<!--Sağ Taraf Başlangıcı-->

<div class="ortagovde">
<?php if(@$_POST["odeme_tipi"] == "1") { ?>

<?php
	$urun_kk_query = $baglanti->query("SELECT * FROM sepet where user='$uye_id'");
	while($urun_kk_row = mysqli_fetch_array($urun_kk_query)) {
	$urun_id_kk = $urun_kk_row["urun_id"];
	$urun_ad_kk = $urun_kk_row["urun_adi"];
	$urunTaksitRow = $baglanti->query("SELECT * FROM urunler where urun_id = '$urun_id_kk'");
	$urunTaksitQuery = mysqli_fetch_array($urunTaksitRow);
	$urunKategorisi = $urunTaksitQuery["kategori"];
	}
require_once('config.php');

# create request class
$request = new \Iyzipay\Request\CreateCheckoutFormInitializeRequest();
$request->setLocale(\Iyzipay\Model\Locale::TR);
$request->setConversationId("123456789");
$request->setPrice("1");
$request->setPaidPrice("$toplam_tutarnokta");
$request->setCurrency(\Iyzipay\Model\Currency::TL);
$request->setBasketId("$iyz_sipno");
$request->setPaymentGroup(\Iyzipay\Model\PaymentGroup::PRODUCT);
$request->setCallbackUrl("$urlx/siparis_sonuc.html");
if($urunKategorisi == $taksitKapaliKat) { 
$request->setEnabledInstallments(array(1));
} else {
	$request->setEnabledInstallments(array(2, 3, 6, 9));
}

$buyer = new \Iyzipay\Model\Buyer();
$buyer->setId("$uye_id");
$buyer->setName("$musteri_ad");
$buyer->setSurname("$musteri_soyad");
$buyer->setGsmNumber("$musteri_tlf");
$buyer->setEmail("$musteri_eposta");
$buyer->setIdentityNumber("00000000000");
$buyer->setLastLoginDate("$islem_saati");
$buyer->setRegistrationDate("$islem_saati");
$buyer->setRegistrationAddress("$musteri_adres");
$buyer->setIp("$musteri_ip");
$buyer->setCity("$musteri_il");
$buyer->setCountry("Turkey");
$buyer->setZipCode("00000");
$request->setBuyer($buyer);

$shippingAddress = new \Iyzipay\Model\Address();
$shippingAddress->setContactName("$musteri_ad $musteri_soyad");
$shippingAddress->setCity("$musteri_il");
$shippingAddress->setCountry("Turkey");
$shippingAddress->setAddress("$musteri_adres");
$shippingAddress->setZipCode("00000");
$request->setShippingAddress($shippingAddress);

$billingAddress = new \Iyzipay\Model\Address();
$billingAddress->setContactName("$musteri_ad $musteri_soyad");
$billingAddress->setCity("$musteri_il");
$billingAddress->setCountry("Turkey");
$billingAddress->setAddress("$musteri_adres");
$billingAddress->setZipCode("00000");
$request->setBillingAddress($billingAddress);


$basketItems = array();
$firstBasketItem = new \Iyzipay\Model\BasketItem();
$firstBasketItem->setId("$urun_id_kk");
$firstBasketItem->setName("$urun_ad_kk");
$firstBasketItem->setCategory1("Genel");
$firstBasketItem->setCategory2("Genel");
$firstBasketItem->setItemType(\Iyzipay\Model\BasketItemType::PHYSICAL);
$firstBasketItem->setPrice("1.0");
$basketItems[0] = $firstBasketItem;
$request->setBasketItems($basketItems);

# make request
$checkoutFormInitialize = \Iyzipay\Model\CheckoutFormInitialize::create($request, Config::options());

# print result
echo "<div style='display:none;'>";
print_r($checkoutFormInitialize);
echo "</div>";
?>

<div class="kartOdeme">
<p><b>Sipariş Özetiniz :</b> <?php echo $toplam_urun; ?> Çeşit Ürün, Toplam <?php echo $toplam_tutarx; ?> ₺, Kargo Ücreti : <?php echo $kargo_ucretiS; ?> ₺, Toplam tutar : <?php echo $toplam_tutar; ?> ₺</p>
<div id="iyzipay-checkout-form" class="responsive"></div>
</div>




<?php
} else { if ($geldigi_yer == "$urlx/odeme_yap.html") { ?>
<style>
/* Radio Button CSS*/
label {
    display: inline;
}
.radio-1 {
    width: 193px;
}
.button-holder {
    float: left;
    margin-left: 6px;
    margin-top: 16px;
}
.regular-radio {
    display: none;
}
.regular-radio + label {
    background-color: #fafafa;
    border: 2px solid #cacece;
    border-radius: 50px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05), 0 -15px 10px -12px rgba(0, 0, 0, 0.05) inset;
    display: inline-block;
    padding: 11px;
    position: relative;

}
.regular-radio:checked + label:after {
    background: none repeat scroll 0 0 #94E325;
    border-radius: 50px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3) inset;
    content: " ";
    font-size: 36px;
    height: 8px;
    left: 7px;
    position: absolute;
    top: 7px;
    width: 8px;
}
.regular-radio:checked + label {
    background-color: #e9ecee;
    border: 2px solid #adb8c0;
    color: #99a1a7;
    padding: 11px;
}
.regular-radio + label:active, .regular-radio:checked + label:active {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1) inset;
}
</style>
<h1 class='ustbaslik'><img src='images/arrow.png' class='arrow' />Havale ile ödeme sayfası.</h1>

<table cellpadding="5px" cellspacing="10px" width="100%" >
  <tr>
  <td width="30"></td>
  <td></td>
  <td></td>
  </tr>
<div class="button-holder">
<form method="post" action="tamamla.php?sub=havale">
<?php
$hesap_query = $baglanti->query("select * from hesap_no");
while($hesap_row = mysqli_fetch_array($hesap_query)) { ?>
<tr>
<td><input type="radio" checked="" name="banka" id="banka" value="<?php echo $hesap_row["banka"]; ?>" /></td>
<td><?php echo $hesap_row["banka"]; ?></td>
<td><?php echo $hesap_row["hesap"]; ?></td>
</tr>
<?php } ?>
</div>
</table>
<p align="right">
<b>Sipariş Özeti</b>
<br /><?php echo $toplam_urun; ?> Çeşit Ürün
<br />Sipariş Tutarı : <?php echo $toplam_tutarx; ?> TL
<?php if($_POST["kargo_tipi"] =="0") { echo "<br />Kargo Ücreti : $standart_kargo_fiyati TL"; } ?></p>
<h2 align="right">Toplam Tutar : <?php echo $toplam_tutar; ?> TL</h2>
<input type="hidden" name="tutarson" value="<?php echo $toplam_tutar; ?>" />
<input type="submit" class="girisyap" name="havale_bitir" value="Siparişi Bitir" />
</form>
<div class="temizle"></div>
<p>Siparişinizin daha hızlı onaylanması için Havale/EFT İşleminizi yaparken, Açıklama bölümüne "Sipariş Numaranızı" girebililirsiniz.</p>
<p>Ödeme onayınız ortalama 30 dakikada gerçekleşecektir, Dilerseniz bizleri "İletişim" sayfamızdaki telefon numaralarımızdan arayabilirsiniz.</p>


<?php } if ($geldigi_yer == "$urlx/tamamla.php?sub=havale") { 
/**Benim Sorgularım**/
		$banka_gelen = $_POST["banka"];
		$tutar_gelen = $_POST["tutarson"];
		$sorgu = $baglanti->query("select*from sepet where user = '$uye_id'");
		$kayitno = $baglanti->query("select * from siparisler order by siparis_no desc limit 0, 1");
		$kayitrow = mysqli_fetch_array($kayitno);
		if($kayitrow["siparis_no"] == "") { $siparis_no = "11998"; } else { $siparis_no = $kayitrow["siparis_no"]+1; }
		while ($dongu = mysqli_fetch_array($sorgu)) {
		$max = count($dongu["sepet_id"]);
		for($i=0;$i<$max;$i++){
		$urun_ids = $dongu["urun_id"];
		$urun_kodu = $dongu["stok_kodu"];
		$ad = $dongu["urun_adi"];
		$adet = $dongu["adet"];
		$bfiyat = $dongu["b_fiyat"];
		$tfiyat = $dongu["s_fiyat"];
		$date=date('Y-m-d H:i:s');
		$aciklama_ozellik = $dongu["aciklama"];
		
		$baglanti->query("insert into siparisler values('','$urun_kodu','$ad','$bfiyat','$tfiyat','$date','$adet','$uye_id','2','$siparis_no','0','$urun_ids','$banka_gelen','$aciklama_ozellik')"); 
		$baglanti->query("delete from sepet where user ='$uye_id'");
		
		
		/** SMS Gönderimi İçin **/
		if($otosmsuyelik == 1) {
		$mesaj="Depocep.com siparişiniz başarıyla oluşturuldu, Kargolandığında sizleri tekrar bilgilendiriyor olacağız.";
		$tel = "90".$musteri_tlf; 
		$baslik=$netgsm_baslik;
		$mesaj = html_entity_decode($mesaj, ENT_COMPAT, "UTF-8"); 
		$mesaj = rawurlencode($mesaj); 
		$baslik = html_entity_decode($baslik, ENT_COMPAT, "UTF-8"); 
		$baslik = rawurlencode($baslik); 
		sendsms($mesaj,$tel,$baslik,$Netgsm_Username,$Netgsm_pass);
		}
		/** SMS Bitişi **/

		}
		} ?>
<blockquote id="success">
<span>Tebrikler!</span> <?php echo "$siparis_no"; ?> Numaralı siparişiniz başarılı bir şekilde alınmıştır, <a href='profilim.html'>Profilim</a> sayfanızdan siparişinizin durumunu kontrol edebilirsiniz. Ürünleriniz kargoya verildiğinde size takip numarasını içeren bir Eposta göndereceğiz, Bizi tercih ettiğiniz için teşekkürler.
</blockquote>
<?php 
$hesap_sorgula = $baglanti->query("select * from hesap_no where banka = '$banka_gelen'"); 
$hesap_row = mysqli_fetch_array($hesap_sorgula); 
?>
<center>
<p>Hesap Bilgileri :</p>
<?php echo $hesap_row["hesap"]; ?>
<p>Havale/EFT Yapacağınız Toplam Tutar : KDV Dahil <b><?php echo $tutar_gelen; ?></b> Türk Lirasıdır.</p>
<hr />
<p>Siparişinizin daha hızlı onaylanması için Havale/EFT İşleminizi yaparken, Açıklama bölümüne "Sipariş Numaranızı" girebililirsiniz.</p>
<p>Ödeme onayınız ortalama 30 dakikada gerçekleşecektir, Dilerseniz bizleri "İletişim" sayfamızdaki telefon numaralarımızdan arayabilirsiniz.</p>
</center>
		<?php } } ?>

<div class="temizle"></div>
</div>


<?php include("footer.php"); ?>