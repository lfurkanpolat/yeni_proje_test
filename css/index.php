<?php 
include ("../baglanti.php");
$sql="select*from ayarlar where ayar_id=1";
$sonuc=mysql_query($sql,$baglanti);
$ayar=mysql_fetch_array($sonuc);
$site = $ayar["site_url"];
echo "<script language='javascript'>location.href='$site/404.html';</script>";
?>