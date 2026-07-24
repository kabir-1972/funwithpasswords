<?php
$watch=isset($_POST['button'])?$_POST['button']:"";
$tagName=isset($_POST['tagName'])?$_POST['tagName']:"";

if($watch==''||$tagName=='') return;

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

require "dbconnect.php";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}
else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
        $username=$getUsernameResult->fetch_assoc()["username"];
        if($watch==0){
            //Watch tag or unwatch tag
            $getWatchDataSQL="SELECT * FROM `{$username}_tags` WHERE `tag`=?";
            $getWatchData=$conn->execute_query($getWatchDataSQL,[$tagName]);
            if($getWatchData->num_rows==0){
                //First time watching a tag
                $insertWatchDataSQL="INSERT INTO `{$username}_tags` (tag, watched, used, solved) VALUES (?,1,0,0)";
                $insertWatchData=$conn->execute_query($insertWatchDataSQL,[$tagName]);
                $updateTagWatchersDataSQL="UPDATE `tags_data` SET `tag_watchers`=`tag_watchers`+1 WHERE `tag_name`=?";
                $conn->execute_query($updateTagWatchersDataSQL,[$tagName]);
                echo 1;
            }
            else{
                $previousSet=(int)($getWatchData->fetch_assoc()['watched']);
                if($previousSet==1)
                $updateWatchDataSQL="UPDATE `{$username}_tags` SET `watched`=0 WHERE `tag`=?";
                else $updateWatchDataSQL="UPDATE `{$username}_tags` SET `watched`=1 WHERE `tag`=?";
                $updateWatchData=$conn->execute_query($updateWatchDataSQL,[$tagName]);

                //If tag was watched previously, it is no more watched now, so remove it from global tags_data
                if($previousSet!=1){
                $updateTagWatchersDataSQL="UPDATE `tags_data` SET `tag_watchers`=`tag_watchers`+1 WHERE `tag_name`=?";
                $conn->execute_query($updateTagWatchersDataSQL,[$tagName]);
                echo 1;
                }
                else{
                $updateTagWatchersDataSQL="UPDATE `tags_data` SET `tag_watchers`=`tag_watchers`-1 WHERE `tag_name`=?";
                $conn->execute_query($updateTagWatchersDataSQL,[$tagName]);
                echo 1;
                }
            }
        }
        else{
            //Ignore or unignore tag
            $getWatchDataSQL="SELECT * FROM `{$username}_tags` WHERE `tag`=?";
            $getWatchData=$conn->execute_query($getWatchDataSQL,[$tagName]);
            if($getWatchData->num_rows==0){
                //First time watching a tag
                $insertWatchDataSQL="INSERT INTO `{$username}_tags` (tag, watched, used, solved) VALUES (?,-1,0,0)";
                $insertWatchData=$conn->execute_query($insertWatchDataSQL,[$tagName]);
                $updateTagWatchersDataSQL="UPDATE `tags_data` SET `tag_ignorers`=`tag_ignorers`+1 WHERE `tag`=?";
                $conn->execute_query($updateTagWatchersDataSQL,[$tagName]);
                echo 1;
            }
            else{
                $previousSet=(int)($getWatchData->fetch_assoc()['watched']);
                if($previousSet==-1)
                $updateWatchDataSQL="UPDATE `{$username}_tags` SET `watched`=0 WHERE `tag`=?";
                else $updateWatchDataSQL="UPDATE `{$username}_tags` SET `watched`=-1 WHERE `tag`=?";
                $updateWatchData=$conn->execute_query($updateWatchDataSQL,[$tagName]);
               
                //If tag was ignored previously, it is no more ignored now, so remove it from global tags_data
                if($previousSet!=-1){
                $updateTagWatchersDataSQL="UPDATE `tags_data` SET `tag_ignorers`=`tag_ignorers`+1 WHERE `tag_name`=?";
                $conn->execute_query($updateTagWatchersDataSQL,[$tagName]);
                echo 1;
                }
                else{
                $updateTagWatchersDataSQL="UPDATE `tags_data` SET `tag_ignorers`=`tag_ignorers`-1 WHERE `tag_name`=?";
                $conn->execute_query($updateTagWatchersDataSQL,[$tagName]);
                echo 1;
                }
            }
        }
    
    }
}

?>