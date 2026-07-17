<?php session_start();

// Eğer kullanıcı oturum açmamışsa, 404 sayfasına yönlendiriliyor
if (!isset($_SESSION['firkurum'])) {
    header("Location: ../404.php");
    exit;
}

// Kullanıcı adı oturumdan alınıyor
$kuladi = $_SESSION['firkurum'];
include ("../baglanti.php"); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Varkod Yönetim Paneli</title>
  <!-- jQuery & CKEditor -->
  <script src="https://adminlte.io/themes/AdminLTE/bower_components/jquery/dist/jquery.min.js"></script>
  <!-- ✅ Tek CSS dosyası -->
  <script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
  <link href="css/custom-admin.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <?php
  error_reporting(E_ALL);
  
  $ayar_sorgu = $baglanti->query("SELECT * FROM ayarlar WHERE ayar_id ='1'");
  $ayar_row = mysqli_fetch_array($ayar_sorgu);
  $url = $ayar_row["site_url"];
  $site_basligi = $ayar_row["site_adi"];
  $port_turu = $ayar_row["port"];
  $paraBirimi = $ayar_row["para_birimi"];
  $geldigi_yerx = $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
  $geldigi_yer = $port_turu . "://" . $geldigi_yerx;
  if (isset($_GET["logout"])) {
      session_destroy();
      echo '<script>location.href="login.php";</script>';
  }
  ?>
  
  <style>
  /* === GENEL YAPI === */
* {
  box-sizing: border-box;
}

body {
  margin: 0;
  padding: 0;
  font-family: "Segoe UI", Roboto, Arial, sans-serif;
  background-color: #f4f6f9;
  color: #333;
}
  /* Switch Stili */
    .switch {
        position: relative;
        display: inline-block;
        width: 48px;
        height: 22px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 15px;
        width: 15px;
        border-radius: 50%;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
    }

    input:checked + .slider {
        background-color: #4CAF50;
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }

    /* Ekstra animasyon */
    .slider:active:before {
        width: 30px;
    }
	
	
/* Stat-panel düzeni */
.stat-panels {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;  /* Ortada hizalar */
    margin: 0 auto;
    padding: 20px;
}

/* Panel kutuları */
.stat-panel {
    background-color: #4e73df; /* Ana panel rengi (daha modern mavi) */
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Daha yumuşak gölge */
    width: calc(25% - 20px); /* 4 kutu yanyana ve arasında 20px boşluk */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 20px;
    text-align: center;
    color: white;
    overflow: hidden;
}

/* Panel hover efekti */
.stat-panel:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2); /* Hoverda daha belirgin gölge */
}

/* Panel başlığı */
.stat-panel-header {
    padding: 20px;
    font-size: 3rem; /* İkon boyutunu büyütüyoruz */
    background-color: #2e59d9; /* Başlık arka plan rengi daha koyu mavi */
    border-top-left-radius: 12px; 
    border-top-right-radius: 12px;
}

/* Panel içerik */
.stat-panel-body {
    padding: 15px;
}

.stat-value {
    font-size: 2.5rem; /* Daha büyük sayılar */
    font-weight: 600;
    margin-bottom: 10px;
}

.stat-title {
    font-size: 1.1rem;
    color: #f0f0f0; /* Başlık yazısını daha açık yapalım */
}

/* Panel footer */
.stat-footer {
    background-color: #f1f3f5; /* Daha açık gri renk */
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #007bff;
    text-decoration: none;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
}

.stat-footer:hover {
    background-color: #e9ecef;
}

.stat-footer i {
    font-size: 1.5rem; /* Daha büyük ikon */
}

/* Responsive Design */
@media (max-width: 1200px) {
    .stat-panel {
        width: calc(33.33% - 20px); /* 3 kutu yanyana (büyük ekranlarda) */
    }
}

@media (max-width: 992px) {
    .stat-panel {
        width: calc(50% - 20px); /* 2 kutu yanyana (orta ekranlarda) */
    }
}

@media (max-width: 768px) {
    .stat-panel {
        width: calc(100% - 20px); /* 1 kutu tam genişlik (küçük ekranlarda) */
    }
}

/* === TABLOLAR === */

/* Genel Tablo Stili */
table {
    width: 100%; /* Tabloyu tam genişlikte yapar */
    margin: 20px 0; /* Üst ve alt boşluk ekler */
    border-collapse: collapse; /* Kenarlıkları birleştirir */
    font-family: Arial, sans-serif; /* Yazı tipi */
}

/* Tablo Başlığı */
th {
    background-color: #007bff; /* Başlık arka plan rengi */
    color: white; /* Başlık metin rengi */
    text-align: left; /* Metni sola hizalar */
    padding: 10px; /* Başlık hücresine iç padding ekler */
}

/* Tablo Hücreleri */
td {
    padding: 10px; /* Hücre içi boşluk */
    border: 1px solid #ddd; /* Hücrelerin etrafında gri kenarlık */
    text-align: left; /* Metni sola hizalar */
}

/* Alternatif Satırlar İçin Striped Etkisi */
tr:nth-child(even) {
    background-color: #f2f2f2; /* Çift satırlara açık gri arka plan */
}

/* Tabloyu Hover İle Etkileşimli Yapmak İçin */
tr:hover {
    background-color: #e0e0e0; /* Satır üzerine gelindiğinde arka plan rengi değişir */
}

/* Satır Hover Efekti */
td, th {
    transition: background-color 0.3s ease; /* Hover efekti daha yumuşak görünmesi için geçiş ekler */
}

/* === MASAÜSTÜ / GENEL SIDEBAR AÇ-KAPAT === */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 230px;
  height: 100%;
  background: #1c1c1c;
  overflow-y: auto;
  transition: all 0.3s ease;
  z-index: 999;
}

.sidebar-header {
  padding: 20px;
  background: #111;
  color: #fff;
  font-weight: bold;
  font-size: 18px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.sidebar-header .navbar-brand {
  color: #fff;
  text-decoration: none;
}

.sidebar-header .navbar-brand:hover {
  color: #5dbd3b;
}

.menu-toggle {
  background: #5dbd3b;
  border: none;
  color: #fff;
  padding: 8px 16px;
  cursor: pointer;
  font-size: 18px;
  border-radius: 5px;
  margin-left: 10px;
  position: fixed;
  left: 160px; /* Menü açıkken hemen yanında */
 
}



.menu-toggle:hover {
  background: #4a9d3d;
}

.sidebar.closed {
  left: -230px;
}

/* === RESPONSIVE === */
@media (max-width: 992px) {
  .sidebar {
	

  }
  .sidebar.open {
    left: 0;
  }
  .container, .main-content {
    margin-left: 0;
  }

}








.main-content {
  margin-top: 0;
  margin-left: 230px;  /* Menü açıkken içerik alanı 230px'den başlasın */
  padding: 20px;
  transition: all 0.3s ease;
}

.main-content.full {
  margin-left: 0;  /* Menü kapalıyken içerik sola kaysın */
}

.side-nav {
  list-style: none;
  margin: 0;
  padding: 0;
}

.side-nav li {
  border-bottom: 1px solid #2a2a2a;
}

.side-nav li a {
  display: block;
  padding: 12px 20px;
  color: #ccc;
  text-decoration: none;
  font-size: 14px;
  transition: all 0.2s;
}

.side-nav li a:hover,
.side-nav li.active > a {
  background: #2d2d2d;
  color: #fff;
  border-left: 4px solid #5dbd3b;
}

.side-nav ul {
  list-style: none;
  padding-left: 20px;
  display: none;
  background: #222;
}

.side-nav li.open > ul {
  display: block;
}

.side-nav li ul li a {
  font-size: 13px;
  color: #aaa;
  padding: 10px 25px;
}

.side-nav li ul li a:hover {
  color: #fff;
}

.container, .main-content {
  margin-left: 230px;
  padding: 10px 20px;
  transition: all 0.3s;
}


 #editor {
        height: 400px;         /* Yükseklik ayarı */
    }
	/* Panel Başlıkları */
</style>
</head>

<body>

  <!-- ✅ Sol Sidebar -->
  <aside id="sidebar" class="sidebar">
  <div class="sidebar-header">
    <a class="navbar-brand" href="index.php">VarkodShop</a>
    <button class="menu-toggle btn btn-dark btn-sm">☰</button> <!-- Menü ikonunu burada ekledik -->
  </div>
  <ul class="side-nav">
    <li><a href="index.php"><i class="fa fa-tachometer-alt"></i> Yönetim Paneli</a></li>
    <li>
      <a href="#" class="collapse-toggle"><i class="fa fa-cogs"></i> Katalog</a>
      <ul>
        <li><a href="kategori.php"><i class="fa fa-th-list"></i> Kategoriler</a></li>
		<li><a href="brands.php"><i class="fa fa-building"></i> Markalar</a></li>
        <li><a href="productAll.php"><i class="fa fa-box"></i> Ürünler</a></li>
        <li><a href="productAdd.php"><i class="fa fa-plus"></i> Yeni Ürün Ekle</a></li>
        <li><a href="sayfalar.php"><i class="fa fa-file"></i> Sayfalar</a></li>
        <li><a href="firsatlar.php"><i class="fa fa-tags"></i> Fırsatlar</a></li>
        <li><a href="ozellik.php"><i class="fa fa-sliders-h"></i> Özellik Yönetimi</a></li>
        <li><a href="comments.php"><i class="fa fa-comments"></i> Yorum Yönetimi</a></li>
      </ul>
    </li>
    <li>
      <a href="#" class="collapse-toggle"><i class="fa fa-chart-line"></i> Satışlar</a>
      <ul>
        <li><a href="siparisler.php"><i class="fa fa-shopping-cart"></i> Siparişler</a></li>
        <li><a href="musteriler.php"><i class="fa fa-users"></i> Müşteriler</a></li>
        <li><a href="#"><i class="fa fa-chart-pie"></i> Raporlar</a></li>
      </ul>
    </li>
    <li>
      <a href="#" class="collapse-toggle"><i class="fa fa-credit-card"></i> Ödeme ve Hesap</a>
      <ul>
        <li><a href="hesap_yonetimi.php"><i class="fa fa-university"></i> Hesap Bilgileri</a></li>
      </ul>
    </li>
    <li>
      <a href="#" class="collapse-toggle"><i class="fa fa-image"></i> Görseller</a>
      <ul>
        <li><a href="slayt_yonetimi.php"><i class="fa fa-photo-video"></i> Slayt Yönetimi</a></li>
      </ul>
    </li>
    <li>
      <a href="#" class="collapse-toggle"><i class="fa fa-mobile-alt"></i> Merchant / Instagram</a>
      <ul>
        <li><a href="merchant.php"><i class="fa fa-cogs"></i> Ürün Yönetimi</a></li>
        <li><a href="merchant.php?sub=kategori"><i class="fa fa-list-alt"></i> Kategori Yönetimi</a></li>
      </ul>
    </li>
    <li>
      <a href="#" class="collapse-toggle"><i class="fa fa-cogs"></i> Sistem</a>
      <ul>
        <li><a href="ayarlar.php"><i class="fa fa-cogs"></i> Genel Ayarlar</a></li>
        <li><a href="ayarlar.php?sub=password"><i class="fa fa-key"></i> Şifre Ayarları</a></li>
        <li><a href="#"><i class="fa fa-comment-alt"></i> Mesajlar</a></li>
        <li><a href="ayarlar.php?sub=secenekler"><i class="fa fa-sliders-h"></i> Seçenekler</a></li>
        <li><a href="kargolar.php"><i class="fa fa-truck"></i> Kargo Tanımlama</a></li>
        <li><a href="xml-olusturucu.php"><i class="fa fa-code"></i> XML Oluştur</a></li>
      </ul>
    </li>
	<li><a target="_blank" href="<?php echo $url; ?>"><i class="fa fa-link"></i> Siteyi Görüntüle</a></li>
    <li><a href="?logout=exit"><i class="fa fa-sign-out-alt"></i> Çıkış</a></li>
  </ul>
</aside>




  <!-- ✅ Menü Aç/Kapat ve Alt Menü Script -->
  <script>
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.querySelector(".menu-toggle");
  const sidebar = document.getElementById("sidebar");
  const mainContent = document.querySelector(".main-content");

 // --- Mobilde menü varsayılan olarak kapalı olsun ---
  if (window.innerWidth <= 992) {
    sidebar.classList.add("closed");   // Kapalı hale getir
    if (toggleBtn) toggleBtn.style.left = "10px"; // Butonu sola al
	mainContent.classList.toggle("full");
  }
  // Menü aç/kapa işlevi
    toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("closed");
    mainContent.classList.toggle("full");

    // Buton konumunu değiştir
    if (sidebar.classList.contains("closed")) {
      toggleBtn.style.left = "10px"; // Menü kapalıyken sola çek
    } else {
      toggleBtn.style.left = "160px"; // Menü açıkken eski konuma getir
    }
  });

  // Alt menüler için tıklama işlemi
  const collapseToggles = document.querySelectorAll(".collapse-toggle");
  collapseToggles.forEach((toggle) => {
    toggle.addEventListener("click", function (e) {
      e.preventDefault(); // Linkin normal işlevini engelle
      const parentLi = this.parentElement;
      parentLi.classList.toggle("open"); // Alt menüyü aç/kapa
    });
  });
});

// Slug oluşturma fonksiyonu
function generateSlug() {
    const urunAdi = document.getElementById('urun_adi').value;

    const slug = urunAdi
        .toLowerCase()
        // Türkçe karakterleri dönüştür
        .replace(/ğ/g, 'g')
        .replace(/ü/g, 'u')
        .replace(/ş/g, 's')
        .replace(/ı/g, 'i')
        .replace(/ö/g, 'o')
        .replace(/ç/g, 'c')
        .replace(/İ/g, 'i')
        // Özel karakterleri temizle
        .replace(/[^\w\s-]/g, '')
        // Boşlukları tire ile değiştir
        .replace(/\s+/g, '-')
        // Birden fazla tireyi tek tireye indir
        .replace(/--+/g, '-')
        // Baş ve sondaki tireleri temizle
        .replace(/^-+|-+$/g, '');

    document.getElementById('slug').value = slug;
}


  </script>
