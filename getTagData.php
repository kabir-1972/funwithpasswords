<?php
$tagName=isset($_POST["tag"])?$_POST["tag"]:"";
if($tagName=="") return;
require "dbconnect.php";

$getTagDataSql="SELECT * FROM `tags_data` WHERE `tag_name`='$tagName'";
$tagResult=$conn->execute_query($getTagDataSql);

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

$watched=0;

if($securityCode==""||$extraSecurityCode=="") $watched=0;
else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) $watched=0;
    else{
        $username=$getUsernameResult->fetch_assoc()["username"];
        $getUserTagDataSql="SELECT * FROM `{$username}_tags` WHERE `tag`=?";
        $getTagDataResult=$conn->execute_query($getUserTagDataSql,[$tagName]);
        if($getTagDataResult->num_rows==0)$watched=0;
        else $watched=$getTagDataResult->fetch_assoc()["watched"];
    }
}

if($tagResult->num_rows==0) {echo ''; return;}
$tag=$tagResult->fetch_assoc();
echo "<div class='tagDivSquareCapsule'><div class='tagDivSquare'></div></div>
<div class=\"tagInfo\"><span><b><span id='number'>".$tag["tag_watchers"]."</span> watchers</b></span><span><span id='number'>".$tag["tag_usage"]."</span> puzzles</span></div>
<div class=\"tagDescription\">".$tag["description"]."</div>
<div class=\"tagButton\">
<button><i class=\"fa-solid fa-eye\"></i>".($watched==1?"Unwatch Tag":"Watch Tag")."</button>
<button><i class=\"fa-solid fa-ban\"></i>".($watched==-1?"Don't Ignore Tag":"Ignore Tag")."</button>
</div>";
?>