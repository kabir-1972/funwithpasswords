<?php
$eachBounty=isset($_POST["eachBounty"])?$_POST["eachBounty"]:"";
$totalPeople=isset($_POST["totalPeople"])?$_POST["totalPeople"]:"";
$bountyIndex=isset($_POST["index"])?$_POST["index"]:"";


if($eachBounty==""||$totalPeople==""||$bountyIndex=="") return;

$username="";
require "dbconnect.php";
require "checkCompletedAchievements.php";

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";



$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$checkAccessSQL="SELECT `userid` FROM `questions` WHERE `postId`= ?";
$checkAccessResult=$conn->execute_query($checkAccessSQL,[$puzzleId]);
$puzzleCreator=$checkAccessResult->fetch_assoc()['userid'];

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}
else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
        $username=$getUsernameResult->fetch_assoc()["username"];
        if($username!=$puzzleCreator) {echo -2; return;}
        
        $lookForBanData="SELECT * FROM `suspended_users` WHERE `userid`=?";
        $lookForBan=$conn->execute_query($lookForBanData,[$username]);
        if($lookForBan->num_rows==0) return 0;
        else{
            $banData=$lookForBan->fetch_assoc();
            $banEnd=$banData["suspensionEnd"];
            $banEndTime=strtotime($banEnd);
            $currentTime=time();
            if($banEndTime>$currentTime) {echo 0; return 1;}
            else return 0;
        }
        $getXpData="SELECT `xp` FROM `user_additionaldata` WHERE `username`=?";
        $getXp=$conn->execute_query($getXpData,[$username]);
        if($getXp->num_rows==0) {echo -2; return;} 
        $xp=$getXp->fetch_assoc()['xp'];
        
        $bountyXp=0;  
        //Count total bountyXp For three tiers of Puzzle Bounties
        if($bountyIndex==0)
            $bountyXp=$totalPeople*$eachBounty;

        else if($bountyIndex==1){
            $splitBounties=explode('`',$eachBounty);
            $bountyXp=($splitBounties[0]+$splitBounties[1]+$splitBounties[2])+(int)($splitBounties[3])*($totalPeople-3);
        }
        else{
            $splitBounties=explode('`',$eachBounty);
            $bountyXp=($splitBounties[0]+$splitBounties[1]+$splitBounties[2])+$splitBounties[3]+$splitBounties[4]+(int)($splitBounties[5])*($totalPeople-5); 
        }
        if($bountyXp>$xp) {echo '-4'; return;}
        $tableName = "puzzle_{$puzzleId}_bounties";
        $tableSearchresult = $conn->query("SHOW TABLES LIKE '$tableName'");

        if ($tableSearchresult->num_rows == 0) {
            $sql = "CREATE TABLE $tableName (
                id INT(11) AUTO_INCREMENT PRIMARY KEY,
                bountyData VARCHAR(255) NOT NULL,
                bountyType VARCHAR(1) NOT NULL,
                bountyStart TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                totalXp INT(7),
                totalPeople INT (7),
                xpAwarded INT(7) DEFAULT 0,
                peopleAwarded INT(7) DEFAULT 0,
                bountyEnd TIMESTAMP,
                active INT DEFAULT 1,
                winnerList TEXT
            )";

            if ($conn->query($sql) === FALSE) {
                echo '0'; return;
            }
        }
        $bountyEnd=getExpiredTime(date('Y-m-d'));
        $enterBountyData="INSERT INTO `puzzle_{$puzzleId}_bounties` (bountyData, bountyType, totalXp, totalPeople, bountyEnd) VALUES (?,?,?,?,?)";
        $enterBountyDataResult=$conn->execute_query($enterBountyData,[$eachBounty,$bountyIndex,$bountyXp,$totalPeople,$bountyEnd]);
        if($enterBountyDataResult){
            $updateTheQuestionForBeingBountied="UPDATE `questions` SET `bountied`=1 WHERE `postId`=$puzzleId";
            $conn->execute_query($updateTheQuestionForBeingBountied);
            $updateBountyDataForAuthor="INSERT INTO `{$username}_bounties` (postId, xp, bountyEnd, bountyStart, `limit`) VALUES (?,?,?,$currentDateTime,?)";
            $conn->execute_query($updateBountyDataForAuthor,[$puzzleId,$bountyXp,$bountyEnd,$totalPeople]);

            $lockXpForBounty="UPDATE user_additionaldata SET `xp`=`xp`-$bountyXp WHERE `username`=?";
            $conn->execute_query($lockXpForBounty,[$username]);

            $insertIntoxpData="INSERT INTO `{$username}_xp` (`xp`, `xpDate`, `postId`) VALUES (?,$currentDateTime,?)";
            $conn->execute_quey($insertIntoxpData,[$bountyXp,$puzzleId]);

            $updateFillDataForAuthorAchievement="UPDATE `{$username}_achievements` SET `fill`+=1 WHERE `achievementName`=?";
            $conn->execute_query($updateFillDataForAuthorAchievement,['Pochhammer']);

            pochhammer($puzzleCreator);
            sendNotificationForBounty($username,"Experience Points have been locked for Bounty",$bountyXp,-3);
            echo "Bounty Set Successfully.";
        }    
}
}

function getExpiredTime($date){
        $date = new DateTime($date);
        $date->modify("+8 days");
        $date->setTime(0, 0, 0);
        return $date->format('Y-m-d H:i:s');
}
?>