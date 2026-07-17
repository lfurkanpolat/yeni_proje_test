<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include("header.php");
include("../secenekler.php");
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
$ayar_sorgu = $baglanti->query("select * from ayarlar where ayar_id ='1'");
$ayar_row = mysqli_fetch_array($ayar_sorgu);
$site_adi_baslik = $ayar_row["site_adi"];
$siteURL = $ayar_row["site_url"];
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
?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

            <!-- Siparişleri Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sipariş Detayları</h5>
                </div>
                <div class="card-body">
					<p>İpucu : Siparişi <b>Hazırlanıyor</b> durumuna getirdiğiniz anda siparişte bulunan ürünlerin stok adedi güncellenir.</p>
                
                <!-- /.col-lg-12 -->
            
<div class="row">
<div class="col-lg-6">
<div class="panel panel-default">
<div class="panel-heading">
Kullanıcı Detayları
</div>
<div class="panel-body">
<?php
$siparis_sorgux = $baglanti->query("select * from siparisler where siparis_no=$_GET[s_id]");
$siparis_tekil_row = mysqli_fetch_array($siparis_sorgux);

/**Tarihi Düzeltmek gerek**/
$database_tarih = $siparis_tekil_row["satis_tarih"];
$detay = substr($database_tarih,0,10) . "";
$detaysaat = substr($database_tarih,10,9) . "";
$veriler = explode("-","$detay");
$yil = $veriler[0]; 
$ay = $veriler[1]; 
$gun =  $veriler[2]; 
$tarih_ureticisi = "$gun.$ay.$yil";
$tarih_bitir_artik = "$tarih_ureticisi / $detaysaat";
/**Tarihi Düzeltmek gerek**/

$uye_detaylari = $baglanti->query("select * from uyeler where uye_id = $siparis_tekil_row[user]");
$uye_row = mysqli_fetch_array($uye_detaylari);

?>
<p>Adı Soyadı : <?php echo "$uye_row[uye_ad]"." $uye_row[uye_soyad]"; ?></p>
<p>E-Posta : <?php echo "$uye_row[e_posta]"; ?></p>	
<p>Telefon : <?php echo "$uye_row[cep_telefon]"; ?></p>	
<p>Adres : <?php echo "$uye_row[adres]"; ?></p>
<p>İl : <?php echo "$uye_row[il]"; ?></p>
</div>
</div>
</div>


<div class="col-lg-6">
<div class="panel panel-default">
<div class="panel-heading">
Kargo Detayları
</div>
<div class="panel-body">
<?php
$kargo_sorgu = $baglanti->query("select * from takip_no where siparis_id='$_GET[s_id]'");
$kargo_row = mysqli_fetch_array($kargo_sorgu);
if(isset($kargo_row["siparis_id"])) { ?>

	<?php 
	if(isset($_POST["kargo_guncelle"])) { 
	$baglanti->query("update takip_no set takip_no='$_POST[takip_no]', kargo_firma='$_POST[kargo_firma]', sorgulama_linki='$_POST[sorgulama_linki]' where siparis_id=$_GET[s_id]");
	echo "<script type='text/javascript'> alert('Kargo bilgileri güncellendi.') </script>";
	echo "<script language='javascript'>location.href='siparisdetay.php?s_id=$_GET[s_id]';</script>";
	} 
	if(isset($_POST["kargo_sil"])) { 
	$baglanti->query("delete from takip_no where siparis_id=$_GET[s_id]");
	echo "<script type='text/javascript'> alert('Kargo bilgileri silindi.') </script>";
    echo "<script language='javascript'>location.href='siparisdetay.php?s_id=$_GET[s_id]';</script>";					
	} 
	?>
	<form method="POST" action="">
	<div class="form-group">
	<label>Kargo Takip No : </label>
	<input name="takip_no" id="takip_no" value="<?php echo $kargo_row["takip_no"]; ?>" class="form-control">
	</div>
	<div class="form-group">
	<label>Kargo Firması</label>
	<input name="kargo_firma" id="kargo_firma" value="<?php echo $kargo_row["kargo_firma"]; ?>" class="form-control">
	</div>	

	<div class="form-group">
	<label>Sorgulama Linki</label>
	<input name="sorgulama_linki" id="sorgulama_linki" value="<?php echo $kargo_row["sorgulama_linki"]; ?>" class="form-control">
	</div>
	<input type="submit" name="kargo_guncelle" value="Güncelle" class="btn btn-primary">
	<input type="submit" name="kargo_sil" value="Sil" class="btn btn-primary">

	</form>

<?php } else { ?>
<form method="POST" action="">
<div class="form-group">
<label>Takip Numarası</label>
<input name="takip_no" id="takip_no" value="" class="form-control">
</div>

<div class="form-group">
<label>Kargo Firması</label>
<select class="form-control" name="kargo_firma">
<?php
$kargo_firmalari_query = $baglanti->query("select * from kargolar");
while ($kargo_row = mysqli_fetch_array($kargo_firmalari_query)) { ?>
<option><?php echo $kargo_row["ad"]; ?></option>
<?php } ?>
</select>
</div>

<input type="submit" name="kargo_kaydet" value="Sisteme Kaydet" class="btn btn-primary">
</form>
<?php 

if(isset($_POST["kargo_kaydet"])) {
	$gelen_kargo = $_POST["kargo_firma"];
	$kargo_firmalari_query = $baglanti->query("select * from kargolar where ad = '$gelen_kargo'");
	$kargo_row_yeni = mysqli_fetch_array($kargo_firmalari_query);
	
	$takip_no_uret = $kargo_row_yeni["link"].$_POST["takip_no"];
	
	$kargo_kaydet="insert into takip_no (musteri_id, siparis_id, takip_no, kargo_firma, sorgulama_linki) values('$uye_row[uye_id]','$_GET[s_id]','$_POST[takip_no]','$_POST[kargo_firma]','$takip_no_uret')";
	$sonuc=$baglanti->query($kargo_kaydet);
	$baglanti->query("update siparisler set durum='3' where siparis_no=$_GET[s_id]");
	echo "<script type='text/javascript'> alert('Kargo Bilgileri Sisteme Kaydedildi.') </script>";
	echo '<script language="javascript">location.href="siparisdetay.php?s_id='.$_GET['s_id'].'";</script>';

	
$uye_eposta = $uye_row["e_posta"];
$uye_adi = $uye_row["uye_ad"];
$uye_soyad = $uye_row["uye_soyad"];
$cep_telefon = $uye_row["cep_telefon"];

/** SMS Gönderimi İçin **/
if($netgsm_kargo_msji == 1) {
$cep_tlf = $cep_telefon;
$mesaj="Depocep ürününüz $_POST[kargo_firma] kargo firmasına $_POST[takip_no] takip numarası ile teslim edilmiştir. Takip Linki : $takip_no_uret";
$tel = "90".$cep_tlf; 
$baslik=$netgsm_baslik;
$mesaj = html_entity_decode($mesaj, ENT_COMPAT, "UTF-8"); 
$mesaj = rawurlencode($mesaj); 
$baslik = html_entity_decode($baslik, ENT_COMPAT, "UTF-8"); 
$baslik = rawurlencode($baslik); 
sendsms($mesaj,$tel,$baslik,$Netgsm_Username,$Netgsm_pass);
}
/** SMS Bitişi **/
if($mail_host != "") {

$mail = new PHPMailer(true);								// Passing `true` enables exceptions

    //Server settings
    $mail->SMTPDebug = 0;									// SMTP hata ayıklama // 0 = mesaj göstermez (testler bittikten sonra kullanılmalıdır) // 1 = sadece mesaj gösterir // 2 = hata ve mesaj gösterir
    $mail->isSMTP();										
    $mail->SMTPAuth = true;									// SMTP doğrulamayı etkinleştirir
    $mail->Username = "$mail_kullanici_adi";				// SMTP kullanıcı adı (gönderici adresi)
    $mail->Password = "$mail_sifre";								// SMTP şifre
    $mail->Host = "$mail_host";						// Mail sunucusunun adresi
	$mail->Port = "$mail_port";										// Normal bağlantı için 587, güvenli bağlantı için 465 yazın
	$mail->SMTPSecure = 'tls';								// Enable TLS encryption, '' , 'ssl' , 'tls'
    $mail->SMTPOptions = array(
		'ssl' => [
			'verify_peer' => false,
			'verify_peer_name' => false,
			'allow_self_signed' => true,
		],
	);
	$mail->SetLanguage('tr', 'PHPMailer/language/');
    //Recipients
    $mail->setFrom("$mail_kullanici_adi", "$site_adi_baslik");		// Mail atıldığında gorulecek isim ve email
    $mail->addAddress("$uye_eposta");							// Mailin gönderileceği alıcı adresi

    //Content
    $mail->isHTML(true);                                  
    $mail->Subject = "$uye_adi $uye_soyad, Siparişin kargolandı.";											// Email konusu
    $mail->Body    = "<p>$site_adi_baslik üzerinden aldığınız ürün, $_POST[kargo_firma] kargo firmasına $_POST[takip_no] takip numarası ile teslim edilmiştir. Takip Linki : $takip_no_uret</p><p><img src='$siteURL/images/logoORJ.png'></p>";				// Mailin içeriği
	$mail->CharSet = 'utf-8';
    $mail->send();


}
	
}
?>

<?php } ?>
</div>
</div>
</div>










<div class="col-lg-6">
<div class="panel panel-default">
<div class="panel-heading">
Sipariş Detayları
</div>
<div class="panel-body">

<div class="table-responsive">
<div style="overflow: auto; width: 100%;">
<table class="table table-striped table-bordered table-hover">
<thead>
<tr> 
<th>Kodu</th>
<th>Ürün Adı</th>
<th>Adet</th>
<th>Fiyat</th>
</tr>
</thead>
<tbody>
<?php
$siparis_sorgu = $baglanti->query("select * from siparisler where siparis_no=$_GET[s_id]");
while ($siparis_row = mysqli_fetch_array($siparis_sorgu)) {
?>
<tr>
<td><?php echo $siparis_row["urun_kodu"]; ?></td>
<?php if($siparis_row["aciklama"] == "") { ?>
<td><?php echo $siparis_row["urun_adi"]; ?></td>
<?php } else { ?>
<td><?php echo $siparis_row["urun_adi"]." ".$siparis_row["aciklama"]; ?></td>
<?php } ?>
<td><?php echo $siparis_row["adet"]; ?></td>
<td><?php echo $siparis_row["satis_fiyat"]; ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>


<?php
$ozet_sorgu = $baglanti->query("SELECT SUM(satis_fiyat) FROM siparisler where user=$uye_row[uye_id] AND siparis_no=$_GET[s_id]");
$ozet_row = mysqli_fetch_array($ozet_sorgu);
$toplam_urun 	= mysqli_num_rows($ozet_sorgu);
echo "<p class='icbaslik'>Kdv Dahil : ".$ozet_row['SUM(satis_fiyat)']." TL</p>";
?>
<p>Sipariş Tarihi : <?php echo $tarih_bitir_artik; ?></p>
<p>Ödeme Türü : 
<?php if($siparis_tekil_row["odeme_turu"] == "1") { echo "<b>Kredi Kartı</b>"; } ?>
<?php if($siparis_tekil_row["odeme_turu"] == "2") { echo "<b>Havale / $siparis_tekil_row[hesap_bilgisi]</b>"; } ?>
</p>
<div class="form-group">
<form method="POST" action="">
<select class="form-control" name="durums">
<?php if($siparis_tekil_row["durum"] == "0") { ?>
<option value="0" selected="selected">Beklemede</option>
<option value="1">Ödeme Onaylandı</option>
<option value="2">Hazırlanıyor</option>
<option value="3">Kargolandı</option>
<option value="4">İptal Edildi</option>
<?php } ?>

<?php if($siparis_tekil_row["durum"] == "1") { ?> 
<option value="0">Beklemede</option>
<option value="1" selected="selected">Ödeme Onaylandı</option>
<option value="2">Hazırlanıyor</option>
<option value="3">Kargolandı</option>
<option value="4">İptal Edildi</option>
<?php } ?>

<?php if($siparis_tekil_row["durum"] == "2") { ?> 
<option value="0">Beklemede</option>
<option value="1">Ödeme Onaylandı</option>
<option value="2" selected="selected">Hazırlanıyor</option>
<option value="3">Kargolandı</option>
<option value="4">İptal Edildi</option> 
<?php } ?>


<?php if($siparis_tekil_row["durum"] == "3") { ?>
<option value="0">Beklemede</option>
<option value="1">Ödeme Onaylandı</option>
<option value="2">Hazırlanıyor</option>
<option value="3" selected="selected">Kargolandı</option>
<option value="4">İptal Edildi</option> 
<?php } ?>


<?php if($siparis_tekil_row["durum"] == "4") { ?> 
<option value="0">Beklemede</option>
<option value="1">Ödeme Onaylandı</option>
<option value="2">Hazırlanıyor</option>
<option value="3">Kargolandı</option>
<option value="4" selected="selected">İptal Edildi</option> 
<?php } ?>
</select><br>
<input type="submit" name="kaydet" value="Seçenekleri Güncelle" class="btn btn-primary">
</form>
</div>

<?php if(isset($_POST["kaydet"])) {
	$query_sip = $baglanti->query("select * from siparisler where siparis_no=$_GET[s_id]");

		if($_POST["durums"] == "2") {
		if($mail_host != "") {
		$uye_eposta = $uye_row["e_posta"];
		$uye_adi = $uye_row["uye_ad"];
		$uye_soyad = $uye_row["uye_soyad"];
		$cep_telefon = $uye_row["cep_telefon"];
		$mail = new PHPMailer(true);								// Passing `true` enables exceptions

			//Server settings
			$mail->SMTPDebug = 0;									// SMTP hata ayıklama // 0 = mesaj göstermez (testler bittikten sonra kullanılmalıdır) // 1 = sadece mesaj gösterir // 2 = hata ve mesaj gösterir
			$mail->isSMTP();										
			$mail->SMTPAuth = true;									// SMTP doğrulamayı etkinleştirir
			$mail->Username = "$mail_kullanici_adi";				// SMTP kullanıcı adı (gönderici adresi)
			$mail->Password = "$mail_sifre";								// SMTP şifre
			$mail->Host = "$mail_host";						// Mail sunucusunun adresi
			$mail->Port = "$mail_port";										// Normal bağlantı için 587, güvenli bağlantı için 465 yazın
			$mail->SMTPSecure = 'tls';								// Enable TLS encryption, '' , 'ssl' , 'tls'
			$mail->SMTPOptions = array(
				'ssl' => [
					'verify_peer' => false,
					'verify_peer_name' => false,
					'allow_self_signed' => true,
				],
			);
			$mail->SetLanguage('tr', 'PHPMailer/language/');
			//Recipients
			$mail->setFrom("$mail_kullanici_adi", "$site_adi_baslik");		// Mail atıldığında gorulecek isim ve email
			$mail->addAddress("$uye_eposta");							// Mailin gönderileceği alıcı adresi

			//Content
			$mail->isHTML(true);                                  
			$mail->Subject = "$uye_adi $uye_soyad, Siparişin onaylandı, Hazırlıyoruz";											// Email konusu
			$mail->Body    = "<p>$site_adi_baslik üzerinden aldığınız ürün için Yaptığınız ödeme onaylandı, Siparişini hazırlıyoruz kargoya verdiğimizde takip numarası ile sizleri bilgilendireceğiz.</p><p><img src='$siteURL/images/logoORJ.png'></p>";				// Mailin içeriği
			$mail->CharSet = 'utf-8';
			$mail->send();
		}
			
			
			
			
		/** Sipariş onaylandığında Saattığımız ürünü stoktan düşelim**/
		$siparis_sorgu = $baglanti->query("select * from siparisler where siparis_no=$_GET[s_id]");
		while ($siparis_row = mysqli_fetch_array($siparis_sorgu)) {
		$urun_kodu = $siparis_row["urun_kodu"];
		$hakkimizda=$baglanti->query("Select * from urunler where stok_kodu='$urun_kodu'");
		$sonuc=mysqli_fetch_row($hakkimizda);
		$adet = $siparis_row["adet"];
		$cikar = $sonuc[4] - $adet;
		if($sonuc[4] < 1) { $cikars = "0"; } if($cikar < 1) { $cikars = "0"; } else { $cikars= $sonuc[4] - $adet; }
		$baglanti->query("UPDATE urunler SET stok_adet = $cikars WHERE stok_kodu = '$urun_kodu'");
		//Eğer ürünümüz özellikli bir ürün ise.
		if($siparis_row["aciklama"] != "") {
		$aciklama = $siparis_row["aciklama"];
		$filtrele = str_replace(", "," : ",$aciklama);
		$aciklama_bol = explode(" : ", $filtrele);
		$baslik = $aciklama_bol[0];
		$ozellik = $aciklama_bol[1];
		$urun_id = $sonuc[0];
		//Ürünün birden fazla özelliği varsa.
		if($aciklama_bol[3] != "" ) { 
		$ozellik2 = $aciklama_bol[3];
		$ozellik_query2 = $baglanti->query("select * from ozellik where urun = '$urun_id' && ozellik = '$ozellik2'");
		$ozellik_row2 = mysqli_fetch_array($ozellik_query2);
		$ozelligin_adedi2 = $ozellik_row2["adet"];
		if($ozelligin_adedi2 < 1) { $cikars = "0"; } if($cikar < 1) { $cikars = "0"; } else { $cikars = $ozelligin_adedi2 - $adet; }
		$baglanti->query("UPDATE ozellik SET adet = $cikars WHERE urun = '$urun_id' && ozellik = '$ozellik2'");
		}
		
		$ozellik_query = $baglanti->query("select * from ozellik where urun = '$urun_id' && ozellik = '$ozellik'");
		$ozellik_row = mysqli_fetch_array($ozellik_query);
		$ozelligin_adedi = $ozellik_row["adet"];
		if($ozelligin_adedi < 1) { $cikars = "0"; } if($cikar < 1) { $cikars = "0"; } else { $cikars = $ozelligin_adedi - $adet; }
		$baglanti->query("UPDATE ozellik SET adet = $cikars WHERE urun = '$urun_id' && ozellik = '$ozellik'");
		} //Eğer ürünümüz özellikli bir ürün bitiş.
		} //Sipariş While bitiş.
		}//Durum 2 ise bitiş.
		
		while($row_sip = mysqli_fetch_array($query_sip)) { //Durum Güncellemesi.
		$baglanti->query("update siparisler set durum='$_POST[durums]' where siparis_no=$_GET[s_id]");
		echo "<script type='text/javascript'> alert('Sipariş Durumu Güncellendi.') </script>";	
		echo '<script language="javascript">location.href="siparisdetay.php?s_id='.$_GET[s_id].'";</script>';
		}//Durum Güncellemesi bitti.
		
		
}
?>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<?php include("footer.php"); ?>