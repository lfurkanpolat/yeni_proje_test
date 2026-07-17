<?php use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception; 
include("header1.php"); ?>
<title>Ödeme Sayfası</title>
<?php date_default_timezone_set('Europe/Istanbul');?>
<?php include("header2.php"); 
/** NetGSM Sms Modülü APİ Bilgileri **/
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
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

  
	$urlX="http://api.netgsm.com.tr/bulkhttppost.asp?usercode=$username&password=$pass&gsmno=$telno&message=$msg&msgheader=$header&startdate=$startdate&stopdate=$stopdate";
	//echo $url;
	
    $ch = curl_init(); 
    curl_setopt($ch,CURLOPT_URL,$urlX);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
//  curl_setopt($ch,CURLOPT_HEADER, false);
    $output=curl_exec($ch);
    curl_close($ch);
    return $output;
	
}
?>
<!-- Event snippet for Satın alma işlemi (2) conversion page -->


<div class="temizle"></div>

<!--Sağ Taraf Başlangıcı-->

<div class="globalgovde" style="min-height:400px;">

<?php
require_once('config.php');

$request = new \Iyzipay\Request\RetrieveCheckoutFormRequest();
$request->setLocale(\Iyzipay\Model\Locale::TR);
$request->setConversationId(time());
$request->setToken($_POST['token']);

$checkoutForm = \Iyzipay\Model\CheckoutForm::retrieve($request, Config::options());

if($checkoutForm->getPaymentStatus() === "SUCCESS"){
	
	/**Benim Sorgularım**/
		$sorgu = $baglanti->query("select*from sepet where user = '$uye_id'");
		$kayitno = $baglanti->query("select * from siparisler order by siparis_no desc limit 0, 1");
		$kayitrow = mysqli_fetch_array($kayitno);
		if($kayitrow["siparis_no"] == "") { $siparis_no = "1"; } else { $siparis_no = $kayitrow["siparis_no"]+1; }
		while ($dongu = mysqli_fetch_array($sorgu)) {
		for($i=0;$i<1;$i++){
		$urun_ids = $dongu["urun_id"];
		$urun_kodu = $dongu["stok_kodu"];
		$ad = $dongu["urun_adi"];
		$adet = $dongu["adet"];
		$bfiyat = $dongu["b_fiyat"];
		$tfiyat = $dongu["s_fiyat"];
		$date=date('Y-m-d H:i:s');
		$aciklama_ozellik = $dongu["aciklama"];
		$baglanti->query("insert into siparisler (urun_kodu, urun_adi, birim_fiyat, satis_fiyat, satis_tarih, adet, user, odeme_turu, siparis_no, durum, urun_id, hesap_bilgisi, aciklama) values('$urun_kodu','$ad','$bfiyat','$tfiyat','$date','$adet','$uye_id','1','$siparis_no','1','$urun_ids','','$aciklama_ozellik')"); 
		$baglanti->query("delete from sepet where user ='$uye_id'");
		}
		} /**Benim Sorgularım**/ 
		?>
		
		<div id="myModal" class="modal">
					  <div class="modal-content">
						<div class="modal-body">
						<p><span class="close">&times;</span></p><br>
						  <p><i style="color:#8cc974;" class="fa fa-check fa-3x"></i></p>
						  <p>Tebrikler! Siparişiniz başarılı bir şekilde alınmıştır, Siparişinizle ilgili e-posta ve sms bilgilendirmeleri yapıldı, Kargolandığında size tekrar SMS ile bilgilendirme gönderiyor olacağız.</p>
						  <br><p><a class="menu_profilProduct" style="background:#8cc974;" href="profilim.html"><i class="fa fa-list fa-1x"></i> Siparişlerim</a></p>
						</div>
					  </div>
					</div>
			<script>
			  gtag('event', 'conversion', {
				  'send_to': 'AW-1016160785/7WxaCICi_rUbEJHExeQD',
				  'value': 1.0,
				  'currency': 'TRY',
				  'transaction_id': ''
			  });
			</script>
		<?php 
		include("secenekler.php");
		$uyeTlfQuery = $baglanti->query("select * from uyeler WHERE uye_id = '$uye_id'");
		$uyeTlfRow = mysqli_fetch_array($uyeTlfQuery);
		$uye_adSoyad = $uyeTlfRow["uye_ad"]." ".$uyeTlfRow["uye_soyad"];
		$uye_eposta = $uyeTlfRow["e_posta"];
		$uye_tel = $uyeTlfRow["cep_telefon"];
		/** SMS Gönderimi İçin **/
		if($netgsm_ap == 1) {
		
		$mesaj="Sayın, $uye_adSoyad $site_adi_baslik üzerinden vermiş olduğunuz sipariş başarıyla onaylandı, ürününüzü kargoladığımızda sizleri tekrar bilgilendireceğiz.";
		$tel = "90".$uye_tel;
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
			$mail->Subject = "$uye_adSoyad, siparişinizi aldık";											// Email konusu
			$mail->Body    = "<p>$site_adi_baslik üzerinden verdiğin siparişi aldık, Kargolayınca sizi tekrar bilgilendireceğiz. Bizi tercih ettiğiniz için teşekkür eder keyifli alışverişler dileriz.</p><p>$url/profilim.php?sub=siparis adresinden siparişlerini görebilirsin.</p><p><img src='$url/images/logoORJ.png'></p>";				// Mailin içeriği
			$mail->CharSet = 'utf-8';
			$mail->send();
		}
		
		
		
		} else { ?>
<div id="myModal" class="modal">
					  <div class="modal-content">
						<div class="modal-body">
						<p><span class="close">&times;</span></p><br>
						  <p><i style="color:<?php echo "#".$hover_code; ?>;" class="fa fa-exclamation-triangle fa-3x"></i></p>
						  <p>Siparişinizde bir hata oluştu, Ödemeniz alınamadı tekrar deneyiniz.</p>
						</div>
					  </div>
					</div>
<?php } ?>
</div>
</div>
<?php include("footer.php"); ?>