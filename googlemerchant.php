<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-type: text/xml; charset=UTF-8");

// UTF-8 temizleme fonksiyonu
function cleanInvalidUTF8($text) {
    if (!is_string($text)) return '';
    $text = mb_convert_encoding($text, 'UTF-8', 'auto');
    $text = preg_replace('/[^\x{0009}\x{000A}\x{000D}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', ' ', $text);
    return $text;
}

// Açıklama düzenleme fonksiyonu
function formatDescription($kelime, $detayHtml) {
    // 1. Geçersiz karakterleri temizle
    $detay = cleanInvalidUTF8($detayHtml);
    
    // 2. HTML entity'leri decode et (&nbsp; → boşluk, &amp; → & vb.)
    $detay = html_entity_decode($detay, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    // 3. HTML etiketlerini temizle
    $detay = strip_tags($detay);
    
    // 4. Kalan entity'leri temizle
    $detay = html_entity_decode($detay, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    // 5. Noktalama sonrası boşluk ekle (bitişik cümleleri ayır) - BU GÜVENLİ
    $detay = preg_replace('/([.!?;:])([A-Za-z0-9ÜĞİŞÖÇüğışöç])/u', '$1 $2', $detay);
    
    // 7. Fazla boşlukları temizle
    $detay = preg_replace('/\s+/', ' ', $detay);
    $detay = trim($detay);
    
    // 8. Anahtar kelimeyi temizle
    $kelime = cleanInvalidUTF8($kelime);
    $kelime = html_entity_decode($kelime, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $kelime = trim($kelime);
    $kelime = mb_convert_case($kelime, MB_CASE_TITLE, 'UTF-8');
    
    // 9. Son açıklamayı oluştur
    $final = $kelime . " Ürünü toptan fiyatıyla depocep.com'da. " . $detay;
    
    // 10. Fazla boşlukları temizle
    $final = preg_replace('/\s+/', ' ', $final);
    $final = trim($final);
    
    // 11. CDATA güvenliği için ]]> karakterini kaçır
    $final = str_replace(']]>', ']]]]><![CDATA[>', $final);
    
    return $final;
}

include("baglanti.php");

$ayar_sorgu = $baglanti->query("SELECT * FROM ayarlar WHERE ayar_id='1'");
$ayar_row = mysqli_fetch_array($ayar_sorgu);

$url = $ayar_row["site_url"];

// DOLAR KURU
$urlKur = 'https://www.tcmb.gov.tr/kurlar/today.xml';
	$ch = curl_init();
	curl_setopt( $ch, CURLOPT_URL, $urlKur );
	curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
	$xml = curl_exec( $ch );
	curl_close( $ch );

	$xmlObj = simplexml_load_string( $xml );
	//xml to json
	$json = json_decode( json_encode( $xmlObj ), true );

	$dolarKuruSatis = false;
	$dolarKuruAlis = false;

	if( $json && isset( $json['Currency'] ) ){
		foreach($json['Currency'] as $kur){
			if( $kur['@attributes']['CurrencyCode'] == 'USD' ){
				$dolarKuruSatis = $kur['ForexSelling'];
				$dolarKuruAlis = $kur['ForexBuying'];
				break;
			}
		}
	}
	$dolarkurX = substr($dolarKuruSatis,0,5);
	$dolarkur = round($dolarkurX, 2);

echo '<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">';
echo '<channel>';
$site_adi = preg_replace('/\.(com|net|org|tr)$/', '', $ayar_row["site_adi"]);
echo '<title><![CDATA[' . $site_adi . ']]></title>';
echo '<link>' . $url . '</link>';
echo '<description><![CDATA[ Firma Adı : ' . $ayar_row["magaza_adi"] . ' - Adres : ' . $ayar_row["magaza_adresi"] . ' - Telefon : ' . $ayar_row["magaza_tlf"] . ' - E-Posta : ' . strip_tags($ayar_row["magaza_email"]) . ']]></description>';// ÜRÜNLER
$urun_sorgu = $baglanti->query("SELECT * FROM merchant");

while($urun_row = mysqli_fetch_array($urun_sorgu)) {

    $stok = $urun_row['urun_id'];

    $query = $baglanti->query("SELECT * FROM urunler WHERE stok_kodu='$stok'");
    $query_row = mysqli_fetch_array($query);

    if(!$query_row || $query_row["stok_adet"] <= 0) continue;

    $brandID = $query_row['brandId'];

    $brandQuery = $baglanti->query("SELECT * FROM brand WHERE id='$brandID'");
    $brandRow = mysqli_fetch_array($brandQuery);

    $newIDDD = $query_row['urun_id'];

    // TAG (anahtar kelime)
    $kelime = '';
    $stmt = $baglanti->prepare("SELECT meta FROM tags WHERE post_id=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $newIDDD);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $kelime = $row['meta'] ?? '';
        $stmt->close();
    }

    // AÇIKLAMA - formatDescription fonksiyonu ile düzenleniyor
    $aciklama = formatDescription(ucfirst($kelime), $query_row["urunDetayKisa"] ?? '');

    echo '<item>';

    echo '<g:id>' . htmlspecialchars($query_row["stok_kodu"], ENT_XML1, 'UTF-8') . '</g:id>';
    echo '<g:title><![CDATA[' . $query_row["urun_adi"] . ']]></g:title>';
	echo '<g:description><![CDATA[' . $aciklama . ']]></g:description>';
	echo '<g:link><![CDATA[' . $url . '/' . $query_row['slug'] . ']]></g:link>';
	
    // RESİMLER
    $resim_query = $baglanti->query("SELECT * FROM urun_resimleri WHERE urun_id='{$query_row['urun_id']}' AND resim_turu = '0'");

    $first = true;
    while($resim = mysqli_fetch_array($resim_query)) {
        $img = $url . '/resimler/' . $resim['resim_rul'];

        if($first) {
            echo '<g:image_link><![CDATA[' . $img . ']]></g:image_link>';
            $first = false;
        } else {
            echo '<g:additional_image_link><![CDATA[' . $img . ']]></g:additional_image_link>';
        }
    }
	echo '<g:condition>new</g:condition>';
    echo '<g:availability>in_stock</g:availability>';
	if($query_row['gtin'] == "") {
		echo '<g:identifier_exists>no</g:identifier_exists>';
	} else {
		echo '<g:identifier_exists>yes</g:identifier_exists>';
	}
	 // FİYAT
    if($ayar_row["para_birimi"] == "TL") {
        $fiyat = $query_row['indirimli_fiyat'] > 0 ? $query_row['indirimli_fiyat'] : $query_row['urun_fiyati'];
    } else {
        $fiyat = $query_row['indirimli_fiyat'] > 0
            ? round($query_row['indirimli_fiyat'] * $dolarkur, 2)
            : round($query_row['urun_fiyati'] * $dolarkur, 2);
    }
	echo '<g:price>
	<![CDATA[' . number_format($fiyat, 2, '.', '') . ' TRY]]>
	</g:price>';
    echo '<g:brand>
	<![CDATA[' . ($brandRow['name'] ?? '') . ']]>
	</g:brand>';
	echo '<g:google_product_category>
	<![CDATA[' . $urun_row['gproductcategory'] . ']]>
	</g:google_product_category>';
	if($query_row['mpn'] !="") {
    echo '<g:mpn><![CDATA[' . $query_row['mpn'] . ']]></g:mpn>';
	}
	if($query_row['meteryal'] !="") {
	echo '  <g:material><![CDATA[' . $query_row['meteryal'] . ']]></g:material>';
	}
	if($query_row['gtin'] !="") {
	echo '  <g:gtin>'.$query_row['gtin'].'</g:gtin>';
	}
    echo '</item>';
}

echo '</channel>';
echo '</rss>';
?>