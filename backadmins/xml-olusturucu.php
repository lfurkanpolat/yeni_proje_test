<?php include("header.php"); ?>
<script>
    function onay() 
    {
      if (confirm("Kargo firmasını gerçekten silmek ister misiniz?"))
        return true;
      else 
        return false;
    }
</script>
<script>
function isValid(frm){
	var ad = frm.kargo_firma.value;
	var sorgu = frm.sorgu_url.value;
	if ( ad==null || ad=="" || ad.length < 2 ) { 
	alert("Lütfen geçerli bir kargo firması giriniz.");
	return false;
	}
	if ( sorgu==null || sorgu=="" || sorgu.length < 5 ) { 
	alert("Lütfen geçerli bir sorgu linki giriniz.");
	return false;
	}
	
	return true;
	}        
</script>
       <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">XML Yönetim Ekranı</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>

            
                
                        
                        <?php if ($geldigi_yer == @"$url/backadmins/xml-olusturucu.php") { ?>
						<div class="row">
						<div class="col-lg-12">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            XML Oluşturucu Ekranı
                        </div>
                        <!-- /.panel-heading -->
						<div class="panel-body">
                        <form role="form" method="GET" action="../pazaryeriExcel/trendyol/excel.php">
                        <div class="form-group">
                        <label>Dışa Aktarılacak Kategori</label>
                        <select name="kategori" class="form-control">
						<?php
						$kategori_query = $baglanti->query("select * from menu");
						while ($kategori_row = mysqli_fetch_array($kategori_query)) {
						echo "<option value='$kategori_row[id]'>$kategori_row[menu]</option>";
						}
						?>
						</select>
                        </div>
						
						<div class="form-group">
                        <label>Alt kategorilerideki ürünleri de dahil et</label>
                        <select name="bagli_kategori" class="form-control">
                        <option value="Evet">Evet</option>
						<option value="Hayır">Hayır</option>
						</select>
                        </div>
						
						<div class="form-group">
                        <label>Kar Oranı</label>
                        <select name="kar" class="form-control">
                        <option value="1">%0</option>
						<option value="1.10">%10</option>
						<option value="1.20">%20</option>
						<option value="1.30">%30</option>
						</select>
                        </div>
						
						<div class="form-group">
                        <label>Varyant</label>
                        <select name="varyant" class="form-control">
                        <option value="var">Var</option>
						<option value="yok">Yok</option>
						</select>
                        </div>
                        
                        <div class="form-group">
                        <label>Kategori</label>
                        <select name="n11_category" class="form-control">
						<?php
						$n11_kategori_query = $baglanti->query("select * from n11_category");
						while ($n11_kategori_row = mysqli_fetch_array($n11_kategori_query)) {
						echo "<option value='$n11_kategori_row[id]'>$n11_kategori_row[category_name]</option>";
						}
						?>
						</select>
                        </div>
                        
                        <div class="form-group">
                        <label>Kargo Ücreti</label>
                        <input type="text" name="kargo_ucreti" class="form-control" value="0.00">
                        </div>
						
						<div class="form-group">
                        <label>Marka</label>
                        <input type="text" name="marka" class="form-control" value="">
                        </div>
                      
                        <input type="submit" name="xml_olustur" value="XML Oluştur" class="btn btn-primary">
                        
                        </form>
            
                            </div>
                            <!-- /.table-responsive -->
							</div>
                        <!-- /.panel-body -->
                    </div>
					</div>
                    <!-- /.panel -->
                        <?php } ?>
						 <?php if ($geldigi_yer == @"$url/backadmins/xml-olusturucu.php?sub=category") { ?>
						 <div class="row">
						 <div class="col-lg-12">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            Pazaryeri Kategorisi Ekleyin
                        </div>
                        <!-- /.panel-heading -->
						<div class="panel-body">
                        <form role="form" method="POST" action="">
						<div class="form-group">
                        <label>Pazaryeri Kategori Kodu</label>
                        <input type="text" name="category_code" class="form-control">
                        </div>
						<div class="form-group">
                        <label>Pazaryeri Kategori Adı</label>
                        <input type="text" name="category_name" class="form-control">
                        </div>
                        <input type="submit" name="n11_category_add" value="Pazaryeri Kategorisi Ekle" class="btn btn-primary">
                        </form>
						<?php if(isset($_POST["n11_category_add"])) {
						$baglanti->query("insert into n11_category (category_code, category_name) values ('$_POST[category_code]', '$_POST[category_name]')");
						echo "<script type='text/javascript'> alert('Kategori başarıyla eklenmiştir.') </script>";
						}						
						?>
            
                            </div>
                            <!-- /.table-responsive -->
							</div>
                        <!-- /.panel-body -->
                    </div>
					</div>
					
					<div class="row">
					  <div class="col-lg-12">
						  <div class="panel panel-success">
							  <div class="panel-heading">
					Kategorileri Yönet
							  </div>
							  <!-- /.panel-heading -->
							  <div class="panel-body">
							  <div style="overflow: auto; width: 100%;">
					<div class="dataTable_wrapper">
						<table class="table table-striped table-bordered table-hover" id="dataTables-example">
					   
							<thead>
					<tr>
						<th>Kategori ID</th>
						<th>Kategori Kodu</th>
						<th>Kategori Adı</th>
						<th>İşlemler</th>

					</tr>
							</thead>
							<tbody>
						<?php 
							$cat_listele = $baglanti->query("select * from n11_category");
							while($cat_listele_row = mysqli_fetch_array($cat_listele)) { 
							?>
							
					<tr class="odd gradeX">
						<td><?php echo $cat_listele_row["id"]; ?></td>
						<td><?php echo $cat_listele_row["category_code"]; ?></td>
						<td><?php echo $cat_listele_row["category_name"]; ?></td>
						<td class="center"><a onclick="return onay();" href="delete.php?islem=n11category&id=<?php echo $cat_listele_row["id"]; ?>"><img border="0" src="images/delete-mini-icon.png" /></a></td>
						
					</tr>
					<?php } ?>
							</tbody>
						</table>
					</div>
					</div>
					<!-- /.table-responsive -->
							  
							  </div>
							  <!-- /.panel-body -->
						  </div>
						  <!-- /.panel -->
					  </div>
					  <!-- /.col-lg-12 -->
					</div>
                    <!-- /.panel -->
                        <?php } ?>

                        
             
				
				
				
				
            
<?php include("footer.php"); ?>