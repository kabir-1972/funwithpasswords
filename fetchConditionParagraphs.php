<?php
$id=isset($_POST['id'])?$_POST["id"]:"";
echo file_exists('documents/'.$id.".txt")?file_get_contents('documents/'.$id.".txt"):"";
?>