<?php
require "dbconnect.php";
require "checkCompletedAchievements.php";

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";


if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}

$tableName = "puzzle_{$puzzleId}_followers";
$lookForTableQuery = "SHOW TABLES LIKE '$tableName'";
$lookForTableResult = $conn->query($lookForTableQuery);

    if ($lookForTableResult && $lookForTableResult->num_rows==0) {
    $create_table_query = "CREATE TABLE $tableName (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(10) NOT NULL,
        followSince TIMESTAMP NOT NULL
    )";
    $newTableCreated=$conn->query($create_table_query);
    if (!$newTableCreated) {
        echo "0"; 
        return;
    }
    }

    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
    $username=$getUsernameResult->fetch_assoc()["username"];
    $lookForFollowPuzzle="SELECT `postState` FROM {$username}_posts WHERE `postId`=?";
    $lookForFollow=$conn->execute_query($lookForFollowPuzzle,[$puzzleId]);

    if($lookForFollow->num_rows==0){

    $getPuzzleDataSQL="SELECT * FROM questions WHERE `postId`=?";
    $getPuzzleData=$conn->execute_query($getPuzzleDataSQL,[$puzzleId]);
    
    if($getPuzzleData->num_rows==0) exit();
    $getPuzzleData=$getPuzzleData->fetch_assoc();    
    $insertFollowPuzzle="INSERT INTO {$username}_posts (`postId`,`postState`,`postDate`) VALUES (?,?,NOW())"; 
    $lookForFollow=$conn->execute_query($insertFollowPuzzle,[$puzzleId,-1]);

    $insertFollowersInPuzzleList="INSERT INTO `puzzle_{$puzzleId}_followers` (`username`,`followSince`) VALUES (?,NOW())";
    $insertFollowers=$conn->execute_query($insertFollowersInPuzzleList,[$username]);

    if($lookForFollow&&$insertFollowers) {
        echo 1;
        renowned();
    }
    else echo 0;
    return;
    }    
    else{
        $deleteFollowSQL="DELETE FROM {$username}_posts WHERE `postId`=? AND `postState`=-1";
        $lookForDelete=$conn->execute_query($deleteFollowSQL,[$puzzleId]);

        $deleteFollowers="DELETE FROM `puzzle_{$puzzleId}_followers` WHERE `username`=?";
        $deleteFollowersData=$conn->execute_query($deleteFollowers,[$username]);

        if($lookForDelete&&$deleteFollowersData) {echo -1;
        renowned();
        }
        else echo 0;    
    }

    }


?>