<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "checkCompletedAchievements.php";

$title=isset($_POST["title"])?$_POST["title"]:"";
$description=isset($_POST["description"])?$_POST["description"]:"";
$tags=isset($_POST["tags"])?$_POST["tags"]:"";
$attribution=isset($_POST["attribution"])?$_POST["attribution"]:"";

$condition=0;


if($title==""||$description==""||$tags=="") {
    $condition=-2;
    return;
}
$condition=$title;

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {$condition=-1; return;}

$getUsername="SELECT `username` FROM securitycodes WHERE `securityCode`=? AND `extraSecurityCode`=?";
$usernameResult=$conn->execute_query($getUsername,[$securityCode,$extraSecurityCode]);
if($usernameResult->num_rows==0) {$condition=-1; return;}
$username=$usernameResult->fetch_assoc()["username"];

$getIdSQL="SELECT MAX(`id`) AS last_id FROM questions";
$getIdResult=$conn->execute_query($getIdSQL);
if($getIdResult) $puzzleId=($getIdResult->fetch_assoc()['last_id'])+1;
else $puzzleId=1;

$fileData="$puzzleId\t$currentDateTime";
file_put_contents("puzzle-creation-dates.txt", $fileData, FILE_APPEND);

$link = strtolower($title);
$link = str_replace(' ', '-', $link);
$link = str_replace('.', '-', $link);
$link = substr($link, 0, 25);
$nameOfFile=$link;
$link = urlencode($link);


$insertQuestionData="INSERT INTO `questions` (`postId`, `tags`, `title`, `description`, `postDate`, `userid`, `link`, `attribution`) VALUES (?,?,?,?,?,?,?,?)";
$insertResult=$conn->execute_query($insertQuestionData,[$puzzleId,$tags,$title,$description,$currentDateTime,$username,$link,$attribution]);

$insertQuestionDataForAuthor="INSERT INTO `{$username}_posts` (`postId`, `postDate`, `postState`) VALUES (?,'$currentDateTime',?)";
$insertResultAuthor=$conn->execute_query($insertQuestionDataForAuthor,[$puzzleId,1]);

//Update User Activity
$checkForRow="SELECT * FROM user_activity WHERE `username`=?";
$checkForRowResult=$conn->execute_query($checkForRow,[$username]);

if($checkForRowResult->num_rows==0){
    $insertRow="INSERT INTO user_activity (username, puzzlesSolved, puzzlesCreated) VALUES (?,?,?)";
    $insertRowResult=$conn->execute_query($insertRow,[$username,1,0]);
}
else{
    $updateRow="UPDATE user_activity SET `puzzlesCreated`=`puzzlesCreated`+1 WHERE `username`=?";
    $updateRowResult=$conn->execute_query($updateRow,[$username]);
}

if($insertResult&&$insertResultAuthor){
    $createPuzzleTable = "CREATE TABLE IF NOT EXISTS `puzzle_{$puzzleId}` (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        conditionTitle VARCHAR(35),
        conditionQuery TEXT
    )";
    $createResult=$conn->execute_query($createPuzzleTable);

    $createPuzzleTable = "CREATE TABLE IF NOT EXISTS `puzzle_{$puzzleId}_views` (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        viewIP VARCHAR(50)
    )";
    $createViewResult=$conn->execute_query($createPuzzleTable);

    $createPuzzleTable = "CREATE TABLE IF NOT EXISTS `puzzle_{$puzzleId}_attempts` (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(10),
        attemptTime TIMESTAMP,
        status INT,
        attemptEnd INT,
        attemptPassword TEXT
    )";
    $createViewResult=$conn->execute_query($createPuzzleTable);
    countTags($tags);
    lookForTagsPuzzleForPuzzleCreation($tags);
}
else echo "0";

function countTags($tags){
    global $conn;
    $tagList=explode(',',$tags);
    for($i=0;$i<count($tagList);$i++){
    $tagName=$tagList[$i];
    $selectTagRow="UPDATE tags_data SET tag_usage=tag_usage+1 WHERE tag_name=?";
    $updateTagResult=$conn->execute_query($selectTagRow,[$tagName]);
    if(!$updateTagResult) {
        echo "0"; break;
    }    
}
}
?>