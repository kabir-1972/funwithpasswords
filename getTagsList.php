<?php
$tagName=isset($_POST["tagName"])?$_POST["tagName"]:"";
if($tagName=="") exit();

require "dbconnect.php";
$sql = "SELECT tag_name FROM tags_data";
$result = $conn->query($sql);
$tagsName="";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) 
        $tagsName.=$row["tag_name"].'|';
    
} 
else exit();
$conn->close();

$tagsName=substr($tagsName, 0, -1);
$tagsName=explode('|',$tagsName);
sort($tagsName);
$index = array_search($tagName, $tagsName);

if ($index !== false) 
    echo (intval($index/20)+1);
else echo 1;
?>
