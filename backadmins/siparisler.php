<?php include("header.php"); ?>
<script>
    function onay() {
        if (confirm("Siparişi gerçekten silmek ister misiniz?"))
            return true;
        else 
            return false;
    }
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

            <!-- Siparişleri Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tüm Siparişler Gösteriliyor</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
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
                                $siparisler_sorgu = $baglanti->query("SELECT siparis_no, user, durum, satis_tarih, SUM(satis_fiyat) AS toplam_tutar FROM siparisler GROUP BY siparis_no");
                                while ($siparisler_row = mysqli_fetch_array($siparisler_sorgu)) {
                                    $user_sorgu = $baglanti->query("SELECT * FROM uyeler WHERE uye_id = '$siparisler_row[user]'");
                                    $user_row = mysqli_fetch_array($user_sorgu);

                                    // Tarih formatını düzeltme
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
                                            if ($siparisler_row["durum"] == "0") { echo "Beklemede"; }
                                            if ($siparisler_row["durum"] == "1") { echo "Ödeme Onaylandı"; }
                                            if ($siparisler_row["durum"] == "2") { echo "Onaylandı"; }
                                            if ($siparisler_row["durum"] == "3") { echo "Kargolandı"; }
                                            if ($siparisler_row["durum"] == "4") { echo "İptal Edildi"; }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="siparisdetay.php?s_id=<?php echo $siparisler_row["siparis_no"]; ?>" class="btn btn-info btn-sm" title="Sipariş Detayları">
                                                Detaylar
                                            </a>
                                            <a onclick="return onay();" href="delete.php?islem=siparis&id=<?php echo $siparisler_row["siparis_no"]; ?>" class="btn btn-danger btn-sm" title="Siparişi Sil">
                                                Sil
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include("footer.php"); ?>