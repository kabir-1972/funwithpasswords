<?php
$name=isset($_POST["name"])?$_POST["name"]:"";
$location=isset($_POST["location"])?$_POST["location"]:"";
$about=isset($_POST["about"])?$_POST["about"]:"";
$site=isset($_POST["site"])?$_POST["site"]:"";
$link=isset($_POST["link"])?$_POST["link"]:"";
$aboutLinks=isset($_POST["aboutLinks"])?$_POST["aboutLinks"]:"";
$aboutLinksText=isset($_POST["aboutLinksText"])?$_POST["aboutLinksText"]:"";

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-1];
$username='user'.$refer;

$userid=$refer;

if($name==""||$username=="")exit();
$pageName= strtolower(str_replace(' ', '-', $name));
$pageName= strtolower(str_replace('.', '-', $pageName));
$mentionName=str_replace(' ', '', $name);

$parent=dirname(getcwd());
require $parent.'/dbconnect.php';

$previousPageNameQuery="SELECT pageName FROM user_additionaldata WHERE `username`=?";
$pageResult=$conn->execute_query($previousPageNameQuery,[$username]);

if($pageResult->num_rows==0) {echo "-1"; return;}
else $previousPageName=$pageResult->fetch_assoc()["pageName"];

$updateData="UPDATE user_additionaldata SET `about`=?, `link`=?, `website`=?, `aboutLinks`=?, `pageName`=?, `mentionName`=?, `aboutLinksText`=? WHERE `username`=?";
$result=$conn->execute_query($updateData,[$about,$link,$site,$aboutLinks,$pageName,$mentionName,$aboutLinksText,$username]);

$updateDataAgain="UPDATE user_primarydata SET `name`=?, `location`=? WHERE `username`=?";
$result2=$conn->execute_query($updateDataAgain,[$name,$location,$username]);

$targetDir=getcwd()."/$userid/";
$targetPath=$targetDir.$previousPageName.".php";
$newFile=$targetDir.$pageName.".php";

if($result&&$result2&&rename($targetPath,$newFile)) echo 1;
else echo 0;
?>