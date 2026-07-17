<?php include("header.php"); ?>   
<script>
    function onay() {
        if (confirm("Yorumu gerçekten silmek ister misiniz?"))
            return true;
        else 
            return false;
    }
</script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid py-4">
            <?php if ($geldigi_yer == @"$url/backadmins/comments.php?islem=ekle") { ?>
            <!-- Yorum Ekleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Bot Yorum Ekle</h5>
                </div>
                <div class="card-body">
                    <form name="commentsAdd" action="" method="post">
                        <div class="mb-3">
                            <label class="form-label">Müşteri Ad Soyad</label>
                            <input name="commentUserName" id="commentUserName" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Yıldız Sayısı</label>
                            <select class="form-control" name="commentRating">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>

                        <div class="mb-3">											 
                            <script src="js/ckeditor.js"></script>
                            <label class="form-label">Yorum</label>
                            <textarea id="editor" name="commentText"></textarea>
                        </div>										

                        <script>
                            ClassicEditor
                                .create( document.querySelector( '#editor' ) )
                                .then( editor => {
                                    window.editor = editor;
                                })
                                .catch( err => {
                                    console.error( err.stack );
                                });
                        </script>

                        <div class="mb-3">    
                            <label class="form-label">Ürün ID</label>    
                            <input name="productID" id="productID" class="form-control">
                        </div>

                        <div class="mb-3">    
                            <label class="form-label">Tarih</label>    
                            <input name="date" id="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <input type="submit" name="commentAdd" value="Yorum Ekle" class="btn btn-primary">
                    </form>

                    <?php
                    if(isset($_POST["commentAdd"])){
                        $insertStatus = $baglanti->query("insert into comments (productID, commentUserName, commentRating, commentText, date) 
                            values('$_POST[productID]', '$_POST[commentUserName]', '$_POST[commentRating]', '$_POST[commentText]', '$_POST[date]')");
                        if($insertStatus) {
                            echo "<script type='text/javascript'> alert('Yorum başarıyla eklendi.') </script>";
                            echo "<script language='javascript'>location.href='comments.php';</script>";
                        } else { 
                            echo "<script type='text/javascript'> alert('Bir hata oluştu.') </script>"; 
                        }
                    }
                    ?>
                </div>
            </div>
			<?php } ?>
			
			
			
			
			<?php if ($geldigi_yer == @"$url/backadmins/comments.php") { ?>
            <!-- Yorumları Listeleme -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Yorumları Yönet</h5>
					<a href="firsatlar.php?islem=ekle" class="btn btn-light btn-sm">Yeni Ekle</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Yorum ID</th>
                                    <th>Ürün ID</th>
                                    <th>Ad Soyad</th>
                                    <th>Puan</th>
                                    <th>Tarih</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $commentListQ = $baglanti->query("SELECT * FROM comments");
                                while($commentList = $commentListQ->fetch_assoc()) { 
                                ?>
                                    <tr>
                                        <td><?php echo $commentList["commentID"]; ?></td>
                                        <td><?php echo $commentList["productID"]; ?></td>
                                        <td><?php echo $commentList["commentUserName"]; ?></td>
                                        <td><?php echo $commentList["commentRating"]; ?></td>
                                        <td><?php echo $commentList["date"]; ?></td>
                                        <td>
                                            <a onclick="return onay();" href="delete.php?islem=comment&id=<?php echo $commentList["commentID"]; ?>">
                                                <i class="fa fa-trash text-danger" title="Sil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
			<?php } ?>
            
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
