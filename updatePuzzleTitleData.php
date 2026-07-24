<?php
$title=isset($_POST["title"])?$_POST["title"]:"";
$description=isset($_POST["description"])?$_POST["description"]:"";
$tags=isset($_POST["tags"])?$_POST["tags"]:"";
$attribution=isset($_POST["attribution"])?$_POST["attribution"]:"";

if($title==""||$description==""||$tags=="") {
    echo "-2";
    return;
}
$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo "-1"; return;}

require "dbconnect.php";

$getUsername="SELECT `username` FROM securityCodes WHERE `securityCode`=? AND `extraSecurityCode`=?";
$usernameResult=$conn->execute_query($getUsername,[$securityCode,$extraSecurityCode]);
if($usernameResult->num_rows==0) {echo "-1"; return;}
$username=$usernameResult->fetch_assoc()["username"];

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$oldLink="";

$getPuzzleAuthorNameSQL="SELECT `userid`, `link` FROM `questions` WHERE `postId`=?";
$getPuzzleAuthor=$conn->execute_query($getPuzzleAuthorNameSQL,[$puzzleId]);
if($getPuzzleAuthor->num_rows==0) {echo "-1"; return;}
else {
    $puzzleAuthorRow=$getPuzzleAuthor->fetch_assoc();
    $puzzleAuthor=$puzzleAuthorRow["userid"];
    $oldLink=$puzzleAuthorRow["link"];
    if($puzzleAuthor!=$username){echo "-2"; return;}
}

$link = strtolower($title);
$link = str_replace(' ', '-', $link);
$link = str_replace('.', '-', $link);
$link = substr($link, 0, 25);
$link = urlencode($link);

$updateQuestionData="UPDATE `questions` SET `tags`=?, `title`=?, `description`=?, `editDate`=NOW(), `link`=?, `attribution`=? WHERE `postId`=?";
$updateQuestionDataResult=$conn->execute_query($updateQuestionData,[$tags,$title,$description,$link,$attribution,$puzzleId]);

if($updateQuestionDataResult){
    countTags($tags);
    require "checkCompletedAchievements.php";
    lookForTagsPuzzleForPuzzleCreation($tags);
}
else echo "0";

function countTags($tags){
    global $conn;
    global $link;
    global $oldLink;
    global $puzzleId;

    $tagList=explode(',',$tags);
    for($i=0;$i<count($tagList);$i++){
    $tagName=$tagList[$i];
    $selectTagRow="UPDATE tags_data SET tag_usage=tag_usage+1 WHERE tag_name=?";
    $updateTagResult=$conn->execute_query($selectTagRow,[$tagName]);
    if(!$updateTagResult) {
        echo "0"; return;
    }    
}

if($oldLink!=$link) {
    $filePath=__DIR__."/puzzles/$puzzleId/";
    $editFilePath=__DIR__."/puzzles/edit/$puzzleId/";
    $oldFile=$filePath.$oldLink.'.php';
    $newFile=$filePath.$link.'.php';
    rename($oldFile,$newFile);

    $oldFile=$editFilePath.$oldLink.'.php';
    $newFile=$editFilePath.$link.'.php';
    rename($oldFile,$newFile);

}
echo "1|$puzzleId/$link";
}
?>