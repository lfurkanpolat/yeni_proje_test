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
                    <h1 class="page-header">Kargoları Yönetin</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            Mevcut Kargo Firmaları Listeleniyor <span style="float:right;"><a href="kargolar.php?islem=ekle"><button type="button" class="btn btn-primary btn-xs">Yeni Ekle</button></span></a>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                        <?php if ($geldigi_yer == @"$url/backadmins/kargolar.php") { ?>
                            <div class="dataTable_wrapper">
                                <div style="overflow: auto; width: 100%;">
								<table class="table table-striped table-bordered table-hover" id="dataTables-example">
                               
                                    <thead>
                                        <tr>
                                            <th>Kargo Adı</th>
                                            <th>Sorgulama URL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
									<?php 
                                    $kargo_query = $baglanti->query("select * from kargolar");
                                    while($kargo_row = mysqli_fetch_array($kargo_query)) { 
									$kargo_ad = $kargo_row["ad"];
									$link = $kargo_row["link"];
                                    ?>
                                    
                                        <tr class="odd gradeX">
                                            <td><?php echo $kargo_ad; ?></td>
                                            <td><?php echo $link; ?></td>
                                            <td class="center"><a onclick="return onay();" href="delete.php?islem=kargo&id=<?php echo $kargo_row["id"]; ?>"><img border="0" src="images/delete-mini-icon.png" /></a></td>
                                
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
								</div>
                            </div>
                            <!-- /.table-responsive -->
                        <?php } ?>
                        <?php if ($geldigi_yer == @"$url/backadmins/kargolar.php?islem=ekle") { ?>
                        <form role="form" method="post" action="" onSubmit="return isValid(this)">
                        <div class="form-group">
                        <label>Kargo Firması</label>
                        <input name="kargo_firma" id="kargo_firma" class="form-control">
                        </div>
						
						<div class="form-group">
                        <label>Sorgu URL</label>
                        <input name="sorgu_url" id="sorgu_url" class="form-control">
                        </div>
                      
                        <input type="submit" name="kargo_ekle" value="Kargo Ekle" class="btn btn-primary">
                        
                        </form>
                        <?php 
						if(isset($_POST["kargo_ekle"])) {
						$baglanti->query("insert into kargolar (ad,link) values('$_POST[kargo_firma]','$_POST[sorgu_url]')");
						echo "<script type='text/javascript'> alert('Kargo başarıyla tanımlanmıştır.') </script>";
						echo "<script language='javascript'>location.href='kargolar.php';</script>";						}
						} ?>
                        
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
<?php include("footer.php"); ?>