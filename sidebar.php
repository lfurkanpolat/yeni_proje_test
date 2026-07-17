<script src="js/loopedslider.js" type="text/javascript" charset="utf-8"></script>
<br />
<div id="loopedSlider2">
<a href="#" class="previous green-prev">previous</a>
<a href="#" class="next green-next">next</a>	
<div id="wrap2"><div class="firsat_baslik" align="center">Fırsat Ürünleri</div>
<div class="container2">
<div class="slides2">

<?php
$kampanya_sor = $baglanti->query("select * from firsat_urunleri order by firsat_id DESC");
while($kampanya_row=mysqli_fetch_array($kampanya_sor)) {
$k_id = $kampanya_row["urun_id"];
$k_urun_bul = $baglanti->query("select * from urunler where urun_id = '$k_id'");
$k_urun_row = mysqli_fetch_array($k_urun_bul);

$k_resim_bul = $baglanti->query("select * from urun_resimleri where urun_id = '$k_id'");
$k_resim_row = mysqli_fetch_array($k_resim_bul);
$urun_seo_name = seo($k_urun_row['urun_adi']);
?>
<?php if($k_urun_row['indirimli_fiyat'] > 0) { ?>
<div align="center">
<a class="urun_bilgix" href="<?php echo "$urun_seo_name-$k_urun_row[urun_id]-urunu"; ?>"><img border="0" class="urunresim" src="resimler/<?php echo $k_resim_row["resim_rul"]; ?>" width="190" height="160" alt="<?php echo $k_urun_row["urun_adi"]; ?>" /><p><?php echo $k_urun_row["urun_adi"]; ?><br><del class="indirimsizfiyat"><?php echo $k_urun_row["urun_fiyati"]; ?></del><strong class="fiyat"><?php echo $k_urun_row["indirimli_fiyat"]; ?> ₺</strong></p></a>
</div>
<?php } else { ?>

<div align="center">
<a class="urun_bilgix" href="<?php echo "$urun_seo_name-$k_urun_row[urun_id]-urunu"; ?>"><img border="0" class="urunresim" src="resimler/<?php echo $k_resim_row["resim_rul"]; ?>" width="200" height="160" alt="<?php echo $k_urun_row["urun_adi"]; ?>" /><p><?php echo $k_urun_row["urun_adi"]; ?><br><strong class="fiyat"><?php echo $k_urun_row["urun_fiyati"]; ?> ₺</strong></p></a>
</div>

<?php } } ?>

			</div>
		</div>
	</div>

<div class="temizle"></div>
</div>

<script type="text/javascript" charset="utf-8">
	$(function(){
		// Option set as a global variable
		$.fn.loopedSlider.defaults.addPagination = false;
		$('#loopedSlider').loopedSlider();
		$('#loopedSlider2').loopedSlider();
		$('#loopedSlider3').loopedSlider();
	});
</script>
