<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "checkCompletedAchievements.php";
require "dbconnect.php";

$getThePuzzleIds="SELECT `postId`,`userid` FROM `questions` WHERE `deleted`=0";
$thePuzzleIdsSQL=$conn->execute_query($getThePuzzleIds);

$present=Date("Y-m-d H:i:s");
$oneWeekBefore = new DateTime();
$oneWeekBefore->modify('-1 week');
$oneWeekBefore = $oneWeekBefore->format('Y-m-d H:i:s');
    
while($row=$thePuzzleIdsSQL->fetch_assoc()){
    $puzzleId=$row["postId"];
    $username=$row["userid"];
    
    
    $checkTheTablesSQL="SHOW TABLES LIKE 'puzzle_{$puzzleId}_hardness'";
    $theTable=$conn->execute_query($checkTheTablesSQL);

    if($theTable->num_rows>0){
    //Check is the condition for hardnut has been filled or not
    
    $getTheHardnessDataSQL="SELECT * FROM puzzle_{$puzzleId}_hardness WHERE `date`>='$oneWeekBefore' AND `date`<'$present'";
    $hardnessData=$conn->execute_query($getTheHardnessDataSQL);
    if($hardnessData->num_rows==0) continue;
    $hardness=$hardnessData->fetch_assoc()["hardness"];

    if($hardness<0.4) continue;

    //Achievement is Completed. Celebrate
    $fillTheAchievementQuery="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Hard Nut'";
    $conn->execute_query($fillTheAchievementQuery);
    
    
    $fillTheAchievementQuery="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Hard Nut 2.0'";
    $conn->execute_query($fillTheAchievementQuery);
    
    hardnut($username);
    
    if($hardness>=0.7){
    
    $fillTheAchievementQuery="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Walnut'";
    $conn->execute_query($fillTheAchievementQuery);

    $fillTheAchievementQuery="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Walnut 2.0'";
    $conn->execute_query($fillTheAchievementQuery);
    }
    
    walnut($username);}
}


checkForHardPuzzles();
checkForBounty();
    
updateQueryOnTable();

function updateQueryOnTable(){
    global $conn;
    global $currentDateTime;
    $insertSQL="INSERT INTO `cronJobs` (time) VALUES (?)";
    $conn->execute_query($insertSQL,[$currentDateTime]);
}

function hardnut($username){
    global $conn;
    global $currentDateTime;


    $getTheFillData="SELECT `fill` FROM {$username}_achievements WHERE `achievementName`='Hard Nut'";
    $getTheFill=$conn->execute_query($getTheFillData);
    $hardNutPuzzles=$getTheFill->fetch_assoc()["fill"];

    if($hardNutPuzzles>40){
          
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Hard Nut'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$hardNutPuzzles>=40&&$hardNutPuzzles<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Hard Nut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "Hard Nut. Just received the Bronze Tag for Creating 40 Hard-Nut Puzzles");
        updateBadges($username,"Hard Nut",1);
    }

    if($data["silverBadge"]=="0"&&$hardNutPuzzles>=60&&$hardNutPuzzles<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Hard Nut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "Hard Nut. Just received the Silver Tag for Creating 60 Hard-Nut Puzzles");
        updateBadges($username,"Hard Nut",2);
    }

    if($data["goldBadge"]=="0"&&$hardNutPuzzles>=80&&$hardNutPuzzles<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Hard Nut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "Hard Nut. Just received the Gold Tag for Creating 80 Hard-Nut Puzzles");
        updateBadges($username,"Hard Nut",3);
    }
    else hardnut2($hardNutPuzzles, $username);
    }

}

function hardnut2($hardNutPuzzles,$username){
    global $conn;
    global $currentDateTime;
    
    if($hardNutPuzzles>=120){
        $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Hard Nut 2.0'";
        $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
        if(!$getWittySolverData) echo "0";
    
        $data=$getWittySolverData->fetch_assoc();
    
        if($data["bronzeBadge"]=="0"&&$hardNutPuzzles>=120&&$hardNutPuzzles<180){
            $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Hard Nut 2.0'";
            $updateAchievement=$conn->execute_query($updateAchievementSQL);    
            if(!$updateAchievement) echo "0";
            sendNotification($username, "Hard Nut 2.0. Just received the Bronze Tag for Creating 120 Hard-Nut Puzzles");
            updateBadges($username,"Hard Nut 2.0",1);
        }
    
        if($data["silverBadge"]=="0"&&$hardNutPuzzles>=180&&$hardNutPuzzles<240){
            $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Hard Nut 2.0'";
            $updateAchievement=$conn->execute_query($updateAchievementSQL);    
            if(!$updateAchievement) echo "0";
            sendNotification($username, "Hard Nut 2.0. Just received the Silver Tag for Creating 180 Hard-Nut Puzzles");
            updateBadges($username,"Hard Nut 2.0",2);
        }
    
        if($data["goldBadge"]=="0"&&$hardNutPuzzles>=240){
            $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Hard Nut 2.0'";
            $updateAchievement=$conn->execute_query($updateAchievementSQL);    
            if(!$updateAchievement) echo "0";
            sendNotification($username, "Hard Nut 2.0. Just received the Gold Tag for Creating 240 Hard-Nut Puzzles");
            updateBadges($username,"Hard Nut 2.0",3);
        }
    }
}

function walnut($username){
    global $conn;
    global $currentDateTime;

    $getTheFillData="SELECT `fill` FROM {$username}_achievements WHERE `achievementName`='Walnut'";
    $getTheFill=$conn->execute_query($getTheFillData);
    $hardNutPuzzles=$getTheFill->fetch_assoc()["fill"];

    if($hardNutPuzzles>40){
          
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Walnut'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$hardNutPuzzles>=40&&$hardNutPuzzles<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Walnut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "Walnut. Just received the Bronze Tag for Creating 40 Hard-Nut Puzzles");
        updateBadges($username,"Walnut",1);
    }

    if($data["silverBadge"]=="0"&&$hardNutPuzzles>=60&&$hardNutPuzzles<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Walnut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "Walnut. Just received the Silver Tag for Creating 60 Hard-Nut Puzzles");
        updateBadges($username,"Walnut",2);
    }

    if($data["goldBadge"]=="0"&&$hardNutPuzzles>=80&&$hardNutPuzzles<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Walnut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "Walnut. Just received the Gold Tag for Creating 80 Hard-Nut Puzzles");
        updateBadges($username,"Walnut",3);
    }
    else walnut2($hardNutPuzzles, $username);
    }

}

function walnut2($hardNutPuzzles,$username){
    global $conn;
    global $currentDateTime;

    if($hardNutPuzzles>=120){
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Walnut 2.0'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$hardNutPuzzles>=120&&$hardNutPuzzles<180){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Walnut 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Walnut 2.0. Just received the Bronze Tag for Creating 40 Walnut Puzzles");
        updateBadges($username,"Walnut 2.0",1);
    }

    if($data["silverBadge"]=="0"&&$hardNutPuzzles>=180&&$hardNutPuzzles<240){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Walnut 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Walnut 2.0. Just received the Silver Tag for Creating 60 Walnut Puzzles");
        updateBadges($username,"Walnut 2.0",2);
    }

    if($data["goldBadge"]=="0"&&$hardNutPuzzles>=240){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Walnut 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Walnut 2.0. Just received the Gold Tag for Creating 80 Walnut Puzzles");
        updateBadges($username,"Walnut 2.0",3);
    }
    }

}

function checkForHardPuzzles(){
    global $conn;
    global $currentDateTime;
    
    $getAllPuzzlesIdSQL="SELECT `postId`, `postDate`, `userId` FROM `questions` WHERE `puzzleSpeciality`=0 AND `solves`=0";
    $getAllPuzzlesId=$conn->execute_query($getAllPuzzlesIdSQL);
    if(!$getAllPuzzlesId) return;
    while($row=$getAllPuzzlesId->fetch_assoc()){
        $puzzleId=$row["postId"];
        $creationDate=$row["postDate"];
        $puzzleAuthor=$row["userId"];

        $present=new DateTime();
        $creationDate=new DateTime($creationDate);
        $interval = $creationDate->diff($present);
        $intervalDays=$interval->days;

        if($intervalDays>=3&&$intervalDays<5){
            
            $updatePuzzleSpeciality="UPDATE `questions` SET `puzzleSpeciality`=1 WHERE `postId`=?";
            $conn->execute_query($updatePuzzleSpeciality,[$puzzleId]);

            $updateFillForAchievementSQL="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Tumbleweed'";
            $conn->execute_query($updateFillForAchievementSQL);
            $updateFillForAchievementSQL="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Flammable'";
            $conn->execute_query($updateFillForAchievementSQL);
            tumbleweed($puzzleAuthor);
        }
    }

        $getAllPuzzlesIdSQL="SELECT `postId`, `postDate`, `userId` FROM `questions` WHERE `puzzleSpeciality`=1 AND `solves`=0";
        $getAllPuzzlesId=$conn->execute_query($getAllPuzzlesIdSQL);
        if(!$getAllPuzzlesId) return;
        
        while($row=$getAllPuzzlesId->fetch_assoc()){

        $puzzleId=$row["postId"];
        $creationDate=$row["postDate"];
        $puzzleAuthor=$row["userId"];

        $present=new DateTime();
        $creationDate=new DateTime($creationDate);
        $interval = $creationDate->diff($present);
        $intervalDays=$interval->days;

        if($intervalDays>=5){

        $updatePuzzleSpeciality="UPDATE `questions` SET `puzzleSpeciality`=2 WHERE `postId`=?";
        $conn->execute_query($updatePuzzleSpeciality,[$puzzleId]);

        $updateFillForAchievementSQL="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Firefly'";
        $conn->execute_query($updateFillForAchievementSQL);
        $updateFillForAchievementSQL="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Ingenious'";
        $conn->execute_query($updateFillForAchievementSQL);
        firefly($puzzleAuthor);
        }
    }
}

function checkForBounty(){
    global $conn;
    global $currentDateTime;
    
    $getTheBountiedPuzzles="SELECT `postId`, `userid` FROM `questions` WHERE `bountied`=1";
    $puzzles=$conn->execute_query($getTheBountiedPuzzles);
    if($puzzles->num_rows!=0){
        while($puzzle=$puzzles->fetch_assoc())
        $puzzleId=$puzzle["puzzleId"];
        $username=$puzzle["userid"];
        $listOfPuzzlesSQL="SELECT `bountyEnd`, `id`, `totalXp`, `xpAwarded` FROM `puzzle_{$puzzleId}_bounties`";
        $list=$conn->execute_query($listOfPuzzlesSQL);
        $listData=$list->fetch_assoc();
        $bountyEnd=$listData["bountyEnd"];
        $id=$listData["id"];
        $timestamp = strtotime($bountyEnd);
        $currentTime = time();
        if($timestamp>=$currentTime){
            //Times up for the bounty
            $updateBountyData="UPDATE `questions` SET `bountied`=0 WHERE `puzzleId`=?";
            $conn->execute_query($updateBountyData);
            $updateBountyData="UPDATE `puzzle_{$puzzleId}_bounties` SET `active`=0 WHERE `id`=?";
            $conn->execute_query($updateBountyData,[$id]);

            $refundableXp=$listData["totalXp"]-$list["xpAwarded"];
            
            $updateXP="UPDATE `user_additionaldata` SET `xp`=`xp`+$refundableXp WHERE `username`='$username'";
            $conn->execute_query($updateXP);

            $addXPtoUserTable="INSERT INTO `{$username}_xp` (`xp`, `xpDate`, `postId`) VALUES (?,'$currentDateTime',?)";
            $conn->execute_query($addXPtoUserTable,[$refundableXp,$puzzleId]);

            sendNotificationForBountyOnCronJobs($username,"Experience Points has been locked for the bounty on the puzzle has been refunded to you",$refundableXp,2, $puzzleId);
            experienced($username);
        }

    }
}
?>