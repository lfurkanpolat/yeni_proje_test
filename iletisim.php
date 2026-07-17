<?php include("header1.php"); ?>
<title>İletişim | <?php echo "$site_adi_baslik"; ?></title>
<?php include("header2.php"); ?>
<div class="temizle"></div>
<div class="globalgovde"  style="min-height:400px;">

<h1 class='ustbaslik'><img src='images/arrow.png' class='arrow' />İletişim</h1>
<p><b>Firma Ünvanı :</b> <?php echo $ayar_row["magaza_adi"]; ?></p>
<p><b>Adres :</b> <?php echo $ayar_row["magaza_adresi"]; ?></p>
<p><b>Telefon :</b> <?php echo $ayar_row["magaza_tlf"]; ?></p>
<p><b>E-Mail :</b> <?php echo $ayar_row["magaza_email"]; ?></p><br>
</div>
</div>
<?php include("footer.php"); ?>