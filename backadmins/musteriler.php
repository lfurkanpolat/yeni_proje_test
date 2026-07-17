<?php 
    include("header.php"); 
    include("../secenekler.php");

    function sendsms($msg, $telno, $header, $username, $pass) {
        $startdate = date('d.m.Y H:i');
        $startdate = str_replace('.', '', $startdate);
        $startdate = str_replace(':', '', $startdate);
        $startdate = str_replace(' ', '', $startdate);

        $stopdate = date('d.m.Y H:i', strtotime('+1 day'));
        $stopdate = str_replace('.', '', $stopdate);
        $stopdate = str_replace(':', '', $stopdate);
        $stopdate = str_replace(' ', '', $stopdate);

        $url = "http://api.netgsm.com.tr/bulkhttppost.asp?usercode=$username&password=$pass&gsmno=$telno&message=$msg&msgheader=$header&startdate=$startdate&stopdate=$stopdate";
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }
?>
<script>
    function onay() {
        if (confirm("Müşteriyi ve Siparişlerini gerçekten silmek ister misiniz?"))
            return true;
        else 
            return false;
    }
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">

            <!-- Müşterileri Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tüm Müşteriler Gösteriliyor</h5>
                </div>
                <div class="card-body">

                    <?php 
					if(isset($_GET["smsgonder"])) {
					if ($geldigi_yer == "$url/backadmins/musteriler.php?smsgonder=$_GET[smsgonder]") { 
                        $numara = $_GET["smsgonder"];
                        if ($netgsm_kargo_msji == 1) {
                            $mesaj = "Depocep.com sepetinizdeki ürünler sizi bekliyor, Tükenmeden alın https://www.depocep.com/sepetim.html siparişinize devam edin.";
                            $tel = "90" . $numara; 
                            $baslik = $netgsm_baslik;
                            $mesaj = html_entity_decode($mesaj, ENT_COMPAT, "UTF-8"); 
                            $mesaj = rawurlencode($mesaj); 
                            $baslik = html_entity_decode($baslik, ENT_COMPAT, "UTF-8"); 
                            $baslik = rawurlencode($baslik); 
                            sendsms($mesaj, $tel, $baslik, $Netgsm_Username, $Netgsm_pass);
                            echo "<script type='text/javascript'> alert('SMS başarıyla gönderildi.') </script>";
                            echo "<script language='javascript'>location.href='musteriler.php';</script>";
                        }
                    } 
					}?>

                    <?php 
					if(isset($_GET["update"])) {
					if ($geldigi_yer == "$url/backadmins/musteriler.php?update=$_GET[update]") { 
                        if (isset($_POST["musteri_update"])) {
                            if ($_POST["musteri_sifre"] == "") {
                                $baglanti->query("UPDATE uyeler SET e_posta='$_POST[musteri_eposta]', cep_telefon='$_POST[musteri_tlf]' WHERE uye_id=$_GET[update]");
                            } else {
                                $parola = sha1(base64_encode(md5(base64_encode($_POST["musteri_sifre"]))));
                                $baglanti->query("UPDATE uyeler SET e_posta='$_POST[musteri_eposta]', cep_telefon='$_POST[musteri_tlf]', sifre='$parola' WHERE uye_id=$_GET[update]");
                            }
                            echo "<script type='text/javascript'> alert('Müşteri bilgileri başarıyla güncellenmiştir.') </script>";
                            echo "<script language='javascript'>location.href='musteriler.php';</script>";
                        }
                        $musteri_id = $_GET["update"];
                        $query_mus = $baglanti->query("SELECT * FROM uyeler WHERE uye_id = '$musteri_id'");
                        $query_row = mysqli_fetch_array($query_mus);
                        $sepetQuery = $baglanti->query("SELECT * FROM sepet WHERE user = '$musteri_id'");
                        $sepetRowS = mysqli_num_rows($sepetQuery);
                        if ($sepetRowS > 0) {
                            echo "<label class='form-label'>Müşteri sepetinde bulunan ürünler</label><br>";
                            while ($sepetRow = mysqli_fetch_array($sepetQuery)) {
                                echo $sepetRow["urun_adi"] . " - " . $sepetRow["stok_kodu"] . " - " . $sepetRow["adet"] . " Adet<br>";
                            }
                        }
					
                    ?>

                    <br><a href="musteriler.php?smsgonder=<?php echo $query_row["cep_telefon"]; ?>"><button type="text" class="btn btn-primary">SMS Gönder</button></a><br><br>
                    <form name="musteri_gunc" action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Müşteri Adı</label>
                            <input name="musteri_ad" id="musteri_ad" class="form-control" value="<?php echo $query_row["uye_ad"] . " " . $query_row["uye_soyad"]; ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Müşteri E-Posta</label>
                            <input name="musteri_eposta" id="musteri_eposta" class="form-control" value="<?php echo $query_row["e_posta"]; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Müşteri Telefon</label>
                            <input name="musteri_tlf" id="musteri_tlf" class="form-control" value="<?php echo $query_row["cep_telefon"]; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Müşteri Şifresi</label>
                            <input name="musteri_sifre" id="musteri_sifre" class="form-control" placeholder="Şifreyi güncellemek istemiyorsanız boş bırakın.">
                        </div>
                        <div class="mb-3">
                            <input type="submit" name="musteri_update" value="Bilgileri Güncelle" class="btn btn-primary">
                        </div>
                    </form>
                    <?php } } else { ?>

                    <!-- Müşteriler Listeleme -->
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Müşteri No</th>
                                    <th>Müşteri Adı</th>
                                    <th>İl</th>
                                    <th>Telefon</th>
                                    <th>E-Posta</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>    
                            <?php
                            $uyeler_sorgu = $baglanti->query("SELECT * FROM uyeler ORDER BY uye_ad DESC");
                            while ($uyeler_row = mysqli_fetch_array($uyeler_sorgu)) {                                                
                            ?>
                            <tr>
                                <td><?php echo $uyeler_row["uye_id"]; ?></td>
                                <td><?php echo $uyeler_row["uye_ad"] . " " . $uyeler_row["uye_soyad"]; ?></td>
                                <td><?php echo $uyeler_row["il"]; ?></td>
                                <td><?php echo $uyeler_row["cep_telefon"]; ?></td>
                                <td><?php echo $uyeler_row["e_posta"]; ?></td>
                                <td>
                                    <a href="musteriler.php?update=<?php echo $uyeler_row["uye_id"]; ?>" class="btn btn-info btn-sm">Detaylar</a>
                                    <a onclick="return onay();" href="delete.php?islem=uyesil&id=<?php echo $uyeler_row["uye_id"]; ?>" class="btn btn-danger btn-sm">Sil</a>
                                </td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include("footer.php"); ?>

