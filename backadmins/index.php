<?php 
// Oturum başlatılıyor


// Header dosyasını dahil ediyoruz
include("header.php");

// Veritabanı sorguları
$toplam_musteri = $baglanti->query("SELECT COUNT(*) FROM uyeler");
$t_musteri_row = mysqli_fetch_array($toplam_musteri);

$toplam_siparis = $baglanti->query("SELECT COUNT(DISTINCT siparis_no) FROM siparisler WHERE durum < '2'");
$t_siparis_row = mysqli_fetch_array($toplam_siparis);

$toplam_urun = $baglanti->query("SELECT COUNT(*) FROM urunler");
$t_urun_row = mysqli_fetch_array($toplam_urun);

$kargolanan_siparisler = $baglanti->query("SELECT COUNT(DISTINCT siparis_no) FROM siparisler WHERE durum = '3'");
$kargolanan_siparisler_row = mysqli_fetch_array($kargolanan_siparisler);
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">
		
            <!-- İstatistikler Kartı başlangıcı -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">İstatistikler</h5>
                </div>
                <div class="card-body">
                    <div class="stat-panels">
                        <!-- Toplam Ürün Kutusu -->
                        <div class="stat-panel">
                            <div class="stat-panel-header">
                                <i class="fa fa-cogs"></i>
                            </div>
                            <div class="stat-panel-body">
                                <div class="stat-value"><?php echo $t_urun_row[0]; ?></div>
                                <div class="stat-title">Toplam Ürün</div>
                            </div>
                            <a href="urunyonet.php" class="stat-footer">
                                <span>Detayları Göster</span>
                                <i class="fa fa-arrow-circle-right"></i>
                            </a>
                        </div>

                        <!-- Toplam Müşteri Kutusu -->
                        <div class="stat-panel">
                            <div class="stat-panel-header">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="stat-panel-body">
                                <div class="stat-value"><?php echo $t_musteri_row[0]; ?></div>
                                <div class="stat-title">Toplam Müşteri</div>
                            </div>
                            <a href="musteriler.php" class="stat-footer">
                                <span>Detayları Göster</span>
                                <i class="fa fa-arrow-circle-right"></i>
                            </a>
                        </div>

                        <!-- Bekleyen Sipariş Kutusu -->
                        <div class="stat-panel">
                            <div class="stat-panel-header">
                                <i class="fa fa-cart-plus"></i>
                            </div>
                            <div class="stat-panel-body">
                                <div class="stat-value"><?php echo $t_siparis_row[0]; ?></div>
                                <div class="stat-title">Bekleyen Sipariş</div>
                            </div>
                            <a href="siparisler.php" class="stat-footer">
                                <span>Detayları Göster</span>
                                <i class="fa fa-arrow-circle-right"></i>
                            </a>
                        </div>

                        <!-- Kargolanan Sipariş Kutusu -->
                        <div class="stat-panel">
                            <div class="stat-panel-header">
                                <i class="fa fa-truck"></i>
                            </div>
                            <div class="stat-panel-body">
                                <div class="stat-value"><?php echo $kargolanan_siparisler_row[0]; ?></div>
                                <div class="stat-title">Kargolanan Sipariş</div>
                            </div>
                            <a href="siparisler.php" class="stat-footer">
                                <span>Detayları Göster</span>
                                <i class="fa fa-arrow-circle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
			<!-- İstatistikler bitiş -->
			

            <!-- Bekleyen Siparişler Tablosu -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Bekleyen Siparişler</h5>
                </div>
                <div class="card-body">
					<?php 
					// Sipariş verisi sorgusu
					$siparisler_sorgu = $baglanti->query("SELECT siparis_no, user, durum, satis_tarih, SUM(satis_fiyat) AS toplam_tutar FROM siparisler WHERE durum='0' OR durum='1' GROUP BY siparis_no");
					
					// Eğer veri varsa, tabloyu göster
					if (mysqli_num_rows($siparisler_sorgu) > 0) { 
					?>
						<table class="table table-striped">
							<thead>
								<tr>
									<th>Sipariş No</th>
									<th>Müşteri Adı</th>
									<th>Toplam Tutar</th>
									<th>Tarih/Saat</th>
									<th>Durum</th>
									<th>İşlemler</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								while ($siparisler_row = mysqli_fetch_array($siparisler_sorgu)) {
									$user_sorgu = $baglanti->query("SELECT * FROM uyeler WHERE uye_id='$siparisler_row[user]'");
									$user_row = mysqli_fetch_array($user_sorgu);

									/** Tarih formatını düzeltme **/
									$database_tarih = $siparisler_row["satis_tarih"];
									$detay = substr($database_tarih, 0, 10);
									$detaysaat = substr($database_tarih, 10, 9);
									$veriler = explode("-", "$detay");
									$yil = $veriler[0]; 
									$ay = $veriler[1]; 
									$gun = $veriler[2]; 
									$tarih_ureticisi = "$gun.$ay.$yil";
									$tarih_bitir_artik = "$tarih_ureticisi / $detaysaat";
								?>
								<tr>
									<td><?php echo $siparisler_row["siparis_no"]; ?></td>
									<td><?php echo $user_row["uye_ad"] . " " . $user_row["uye_soyad"]; ?></td>
									<td><?php echo $siparisler_row["toplam_tutar"]; ?> TL</td>
									<td><?php echo $tarih_bitir_artik; ?></td>
									<td>
										<?php 
										// Durum bilgisini yazdırma
										$durumlar = ["Beklemede", "Ödeme Onaylandı", "Onaylandı", "Kargolandı", "İptal Edildi"];
										echo $durumlar[$siparisler_row["durum"]];
										?>
									</td>
									<td><a href="siparisdetay.php?s_id=<?php echo $siparisler_row["siparis_no"]; ?>">Detaylar</a></td>
								</tr>
								<?php } ?>
							</tbody>
						</table>
					<?php 
					// Eğer sipariş yoksa, uyarı mesajı göster
					} else { 
					?>
						<p class="text-center">Bekleyen sipariş bulunmamaktadır.</p>
					<?php } ?>
				</div>
            </div>
			<!-- Bekleyen Siparişler Tablosu Bitti -->
			
			
			
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
