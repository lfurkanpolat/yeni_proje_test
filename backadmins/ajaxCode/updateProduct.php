//update.php
<?php
include('../../baglanti.php');
if(isset($_POST['field']) && isset($_POST['value']) && isset($_POST['id'])){
   $field = $_POST['field'];
   $value = $_POST['value'];
   $editid = $_POST['id'];
 
    $sql = "UPDATE urunler SET ".$field."='".$value."' WHERE urun_id = $editid"; 
    $update = $baglanti->query($sql); 
 
   echo 1;
}else{
   echo 0;
}
exit;
?>