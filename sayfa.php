<?php include("header1.php"); ?>
<?php
$sayfa_id_guvenlik = $_GET['s_id'];
$sayfa_sorgu = $baglanti->query("select * from sayfalar where sayfa_id='$sayfa_id_guvenlik'");
$sayfa_row = mysqli_fetch_array($sayfa_sorgu);
$sayfa_aciklama_ilk = strip_tags($sayfa_row["sayfa_detay"]);
$sayfa_aciklama = substr($sayfa_aciklama_ilk,0,155);
?>
<?php if($sayfa_row["sayfa_id"] == "") { echo '<script language="javascript">location.href="404.html";</script>'; } ?>
<title><?php echo $sayfa_row["sayfa_baslik"]." | ".$site_adi_baslik; ?></title>
<meta name="description" content="<?php echo $sayfa_aciklama; ?>" />
<meta name="keywords" content="<?php echo $sayfa_row["sayfa_keyword"]; ?>" />
<?php include("header2.php"); ?>
<div class="temizle"></div>
<div class="globalgovde"  style="min-height:400px;">

<h1 class='ustbaslik'><img src='images/arrow.png' class='arrow' /><?php echo $sayfa_row["sayfa_baslik"]; ?></h1>
<p><?php echo $sayfa_row["sayfa_detay"]; ?></p>

</div>
</div>
<?php include("footer.php"); ?>