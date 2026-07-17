<?php 
$secenek_sorgu = $baglanti->query("select * from secenekler where id='1'");
$secenek_row = mysqli_fetch_array($secenek_sorgu);
$kategori_sayisi = $secenek_row["kategori_urun_sayisi"];
$index_sayisi = $secenek_row["anasayfa_urun_sayisi"];
$ucretsiz_kargo_limit = $secenek_row["ucretsiz_kargo_limit"];
$standart_kargo_fiyati = $secenek_row["standart_kargo_fiyati"];
$havale = $secenek_row["havale"];
$sozlesme_sayfasi = $secenek_row["sozlesme_sayfasi"];
$indirimli_urun_adet = "1";
$taksitKapaliKat = $secenek_row["taksit_kapali_kat"];

/*İyzico*/
$kredi_karti_odeme = $secenek_row["kredi_karti_odeme"];
$iyzico_api_1 = $secenek_row["iyzico_api_1"];
$iyzico_api_2 = $secenek_row["iyzico_api_2"];
$iyzico_mod = $secenek_row["iyzico_mod"];
/*İyzico*/




/*SMTP*/
$mail_host = $secenek_row["mail_host"];
$mail_kullanici_adi = $secenek_row["mail_kullanici_adi"];
$mail_sifre = $secenek_row["mail_sifre"];
$mail_port = $secenek_row["mail_port"];
/*SMTP*/

/*Netgsm*/
$netgsm_ap = $secenek_row["netgsm_ap"]; //Netgsm Aktif mi Pasif mi?
$otosmsuyelik = $secenek_row["otosmsuyelik"]; //Üye olurken otomatik mesaj gitsinmi?
$Netgsm_Username = $secenek_row["Netgsm_Username"]; //Api kullanıcı adımız
$Netgsm_pass = $secenek_row["Netgsm_pass"]; //Api kullanıcı şifremiz
$Netgsm_msg_uyelik = $secenek_row["Netgsm_msg_uyelik"]; //Üye olurken gidecek mesaj
$netgsm_baslik = $secenek_row["netgsm_baslik"]; //Mesaj Başlığı
$netgsm_kargo_msji = $secenek_row["netgsm_kargo_msji"]; //Kargo Mesajı gitsinmi
/*Netgsm*/
?>