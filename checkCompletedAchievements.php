<?php
$currentDateTime = date("Y-m-d H:i:s");

require "checkForCompletedTagCreationAchievements.php";
require "checkForCompletedTagSolvingAchievements.php";

function saveAndSafe(){
    global $username;
    global $conn;

    $savePuzzleSQL="SELECT * FROM {$username}_posts WHERE `postState`=-2";
    $savePuzzleData=$conn->execute_query($savePuzzleSQL);
    if($savePuzzleData->num_rows==0)return;
    $savedPuzzle=$savePuzzleData->num_rows;


    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Save and Safe'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$savedPuzzle>=100&&$savedPuzzle<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Save and Safe'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Save and Safe. Just received the Bronze Tag for Saving 100 Puzzles");
        updateBadges($username,"Save and Safe",1);
    }

    if($data["silverBadge"]=="0"&&$savedPuzzle>=400&&$savedPuzzle<800){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Save and Safe'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Save and Safe. Just received the Silver Tag for Saving 400 Puzzles");
        updateBadges($username,"Save and Safe",2);
        awardXPForAchievementCompletion($username,200,'Save and Safe');
    }

    if($data["goldBadge"]=="0"&&$savedPuzzle>=800){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Save and Safe'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Save and Safe. Just received the Gold Tag for Saving 800 Puzzles");
        updateBadges($username,"Save and Safe",3);
        awardXPForAchievementCompletion($username,300,'Save and Safe');
    }
}

function renowned(){
    global $username;
    global $conn;

    $totalFollowers=0;    
    $getAllThePostsSQL="SELECT `postId` FROM `questions` WHERE `userid`=$username";
    $getAllThePosts=$conn->execute_query($getAllThePostsSQL);
    if(!$getAllThePosts||$getAllThePosts->num_rows==0) return;
    
    while($row=$getAllThePosts->fetch_assoc()){
        $puzzleId=$row["postId"];
        $getPuzzleData="SELECT * FROM `puzzle_{$puzzleId}_followers`";
        $puzzleData=$conn->execute_query($getPuzzleData);
        $totalFollowers+=$puzzleData->num_rows;
    }

    if($totalFollowers>100){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Renowned'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalFollowers>=100&&$totalFollowers<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Renowned'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Renowned. Just received the Bronze Tag for a Total of 100 Followers on Your Puzzles");
        updateBadges($username,"Renowned",1);
    }

    if($data["silverBadge"]=="0"&&$totalFollowers>=250&&$totalFollowers<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Renowned'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Renowned. Just received the Silver Tag for a Total of 250 Followers on Your Puzzles");
        updateBadges($username,"Renowned",2);
        awardXPForAchievementCompletion($username,100,'Renowned');
    }

    if($data["goldBadge"]=="0"&&$totalFollowers>=500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Renowned'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Renowned. Just received the Gold Tag for a Total of 500 Followers on Your Puzzles");
        updateBadges($username,"Renowned",3);
        awardXPForAchievementCompletion($username,300,'Renowned');
    }
    }

}

function notableVisitor(){
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Notable Visitor'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $totalConsecutiveVisits=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$totalConsecutiveVisits>=30&&$totalConsecutiveVisits<50){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Notable Visitor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Notable Visitor. Just received the Bronze Tag for 30 Days Consecutive Visits");
        updateBadges($username,"Notable Visitor",1);
    }

    if($data["silverBadge"]=="0"&&$totalConsecutiveVisits>=50&&$totalConsecutiveVisits<100){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Notable Visitor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Notable Visitor. Just received the Silver Tag for 50 Days Consecutive Visits");
        updateBadges($username,"Notable Visitor",2);
        awardXPForAchievementCompletion($username,100,'Notable Visitor');
    }

    if($data["goldBadge"]=="0"&&$totalConsecutiveVisits>=100){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Notable Visitor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Notable Visitor. Just received the Gold Tag for 100 Days Consecutive Visits");
        updateBadges($username,"Notable Visitor",3);
        awardXPForAchievementCompletion($username,200,'Notable Visitor');
    }
}

function frequentVisitor(){
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Frequent Visitor'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $totalVisits=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$totalVisits>=60&&$totalVisits<90){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Frequent Visitor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Frequent Visitor. Just received the Bronze Tag for 30 Days Visits");
        updateBadges($username,"Frequent Visitor",1);
    }

    if($data["silverBadge"]=="0"&&$totalVisits>=90&&$totalVisits<150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Frequent Visitor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Frequent Visitor. Just received the Silver Tag for 50 Days Visits");
        updateBadges($username,"Frequent Visitor",2);
        awardXPForAchievementCompletion($username,100,'Frequent Visitor');
    }

    if($data["goldBadge"]=="0"&&$totalVisits>=150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Frequent Visitor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Frequent Visitor. Just received the Gold Tag for 100 Days Visits");
        updateBadges($username,"Frequent Visitor",3);
        awardXPForAchievementCompletion($username,200,'Frequent Visitor');
    } 
}

function honestUpvoter(){
    global $totalUpvotes;
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Honest Upvoter'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalUpvotes>=200&&$totalUpvotes<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Honest Upvoter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Honest Upvoter. Just received the Bronze Tag for Upvoting 200 Puzzles");
        updateBadges($username,"Honest Upvoter",1);
    }

    if($data["silverBadge"]=="0"&&$totalUpvotes>=400&&$totalUpvotes<600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Honest Upvoter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Honest Upvoter. Just received the Silver Tag for Upvoting 400 Puzzles");
        updateBadges($username,"Honest Upvoter",2);
    }

    if($data["goldBadge"]=="0"&&$totalUpvotes>=600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Honest Upvoter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Honest Upvoter. Just received the Gold Tag for Upvoting 600 Puzzles");
        updateBadges($username,"Honest Upvoter",3);
        awardXPForAchievementCompletion($username,200,'Honest Upvoter');
    } 
}

function beingNoticed(){

    global $totalFlags;
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Being Noticed'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalFlags>=200&&$totalFlags<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Being Noticed'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Being Noticed. Just received the Bronze Tag for Flagging 200 Puzzles");
        updateBadges($username,"Being Noticed",1);
    }

    if($data["silverBadge"]=="0"&&$totalFlags>=400&&$totalFlags<600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Being Noticed'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Being Noticed. Just received the Silver Tag for Flagging 400 Puzzles");
        updateBadges($username,"Being Noticed",2);
    }

    if($data["goldBadge"]=="0"&&$totalFlags>=600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Being Noticed'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Being Noticed. Just received the Gold Tag for Flagging 600 Puzzles");
        updateBadges($username,"Being Noticed",3);
        awardXPForAchievementCompletion($username,200,'Being Noticed');
    }
}

function singleRiddler(){
    
    global $createdPuzzle;
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Single Riddler'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$createdPuzzle>=100&&$createdPuzzle<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Single Riddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Single Riddler. Just received the Bronze Tag for Creating 100 Puzzles");
        updateBadges($username,"Single Riddler",1);
        awardXPForAchievementCompletion($username,100,'Single Riddler');
    }

    if($data["silverBadge"]=="0"&&$createdPuzzle>=500&&$createdPuzzle<1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Single Riddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Single Riddler. Just received the Silver Tag for Creating 500 Puzzles");
        updateBadges($username,"Single Riddler",2);
        awardXPForAchievementCompletion($username,500,'Single Riddler');
    }

    if($data["goldBadge"]=="0"&&$createdPuzzle>=1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Single Riddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Single Riddler. Just received the Gold Tag for Creating 100 Puzzles");
        updateBadges($username,"Single Riddler",3);
        awardXPForAchievementCompletion($username,1000,'Single Riddler');
    }
}

function creatorAchievements(){
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Creator Achievements'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $completedCreatingPuzzleAchievements=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$completedCreatingPuzzleAchievements>=50&&$completedCreatingPuzzleAchievements<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Creator Achievements'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Creator Achievements. Just received the Bronze Tag for Completing 50 Puzzle-Creating Achievements");
        updateBadges($username,"Creator Achievements",1);
        awardXPForAchievementCompletion($username,400,'Creator Achievements');
    }

    if($data["silverBadge"]=="0"&&$completedCreatingPuzzleAchievements>=80&&$completedCreatingPuzzleAchievements<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Creator Achievements'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Creator Achievements. Just received the Silver Tag for Completing 80 Puzzle-Creating Achievements");
        updateBadges($username,"Creator Achievements",2);
        awardXPForAchievementCompletion($username,800,'Creator Achievements');
    }

    if($data["goldBadge"]=="0"&&$completedCreatingPuzzleAchievements>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Creator Achievements'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Creator Achievements. Just received the Gold Tag for Completing 120 Puzzle-Creating Achievements");
        updateBadges($username,"Creator Achievements",3);
        awardXPForAchievementCompletion($username,1200,'Creator Achievements');
    }
}

function achievementsCompletion(){
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Achievements Completion'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $completedSolvingPuzzleAchievements=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$completedSolvingPuzzleAchievements>=30&&$completedSolvingPuzzleAchievements<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Achievements Completion'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Achievements Completion. Just received the Bronze Tag for Completing 30 Puzzle-Solving Achievements");
        updateBadges($username,"Achievements Completion",1);
        awardXPForAchievementCompletion($username,400,'Achievements Completion');
    }

    if($data["silverBadge"]=="0"&&$completedSolvingPuzzleAchievements>=60&&$completedSolvingPuzzleAchievements<90){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Achievements Completion'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Achievements Completion. Just received the Silver Tag for Completing 60 Puzzle-Solving Achievements");
        updateBadges($username,"Achievements Completion",2);
        awardXPForAchievementCompletion($username,700,'Achievements Completion');
    }

    if($data["goldBadge"]=="0"&&$completedSolvingPuzzleAchievements>=90){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Achievements Completion'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Achievements Completion. Just received the Gold Tag for Completing 90 Puzzle-Solving Achievements");
        updateBadges($username,"Achievements Completion",3);
        awardXPForAchievementCompletion($username,1000,'Achievements Completion');
    }
}

function beTagged(){
    global $totalTagsUsed;
    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Be Tagged'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalTagsUsed>=50&&$totalTagsUsed<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Be Tagged'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be Tagged. Just received the Bronze Tag for Using 50 Tags of Our site in your Puzzles");
        updateBadges($username,"Be Tagged",1);
        awardXPForAchievementCompletion($username,400,'Be Tagged');
    }

    if($data["silverBadge"]=="0"&&$totalTagsUsed>=80&&$totalTagsUsed<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Be Tagged'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be Tagged. Just received the Silver Tag for Using 80 Tags of Our site in your Puzzles");
        updateBadges($username,"Be Tagged",2);
        awardXPForAchievementCompletion($username,800,'Be Tagged');
    }

    if($data["goldBadge"]=="0"&&$totalTagsUsed>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Be Tagged'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be Tagged. Just received the Gold Tag for Using 120 Tags of Our site in your Puzzles");
        updateBadges($username,"Be Tagged",3);
        awardXPForAchievementCompletion($username,1200,'Be Tagged');
    }
}

function experienced($username){
    //Takes the $username parameter since it is one of the functions that is called for both the author and the solver
    global $conn;

    $getXpPointSQL="SELECT `xp` FROM `user_additionaldata` WHERE `username`=?";
    $getXpPointResult=$conn->execute_query($getXpPointSQL,[$username]);
    if(!$getXpPointResult) return;
    $xpPoints=$getXpPointResult->fetch_assoc()["xp"];

    $updateTheFill="UPDATE {$username}_achievements SET `fill`=? WHERE `achievementName`=?";
    $conn->execute_query($updateTheFill,[$xpPoints,'Experienced']);
    $conn->execute_query($updateTheFill,[$xpPoints,'PathFinder']);
    $conn->execute_query($updateTheFill,[$xpPoints,'Enlightened']);
    $conn->execute_query($updateTheFill,[$xpPoints,'GrandMaster']);

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Experienced'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$xpPoints>=300&&$xpPoints<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Experienced'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Experienced. Just received the Bronze Tag for Gathering 300 Experience Points");
        updateBadges($username,"Experienced",1);
        awardXPForAchievementCompletion($username,300,'Experienced');
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=500&&$xpPoints<=1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Experienced'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Experienced Just received the Silver Tag for Gathering 500 Experience Points");
        updateBadges($username,"Experienced",2);
        awardXPForAchievementCompletion($username,600,'Experienced');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=1000&&$xpPoints<1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Experienced'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Experienced. Just received the Gold Tag for Gathering 1000 Experience Points");
        updateBadges($username,"Experienced",3);
        awardXPForAchievementCompletion($username,1200,'Experienced');
    }

    else pathFinder($username,$xpPoints);
}

function pathFinder($username, $xpPoints){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='PathFinder'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$xpPoints>=1200&&$xpPoints<1500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='PathFinder'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"PathFinder. Just received the Bronze Tag for Gathering 1200 Experience Points");
        updateBadges($username,"PathFinder",1);
        awardXPForAchievementCompletion($username,300,'PathFinder');
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=1500&&$xpPoints<2000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='PathFinder'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"PathFinder Just received the Silver Tag for Gathering 1500 Experience Points");
        updateBadges($username,"PathFinder",2);
        awardXPForAchievementCompletion($username,600,'PathFinder');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=2000&&$xpPoints<3000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='PathFinder'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"PathFinder. Just received the Gold Tag for Gathering 2000 Experience Points");
        updateBadges($username,"PathFinder",3);
        awardXPForAchievementCompletion($username,1200,'PathFinder');
    }

    else enlightened($username, $xpPoints);
}

function enlightened($username, $xpPoints){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Enlightened'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$xpPoints>=3000&&$xpPoints<4500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Enlightened'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Enlightened. Just received the Bronze Tag for Gathering 3000 Experience Points");
        updateBadges($username,"Enlightened",1);
        awardXPForAchievementCompletion($username,300,'Enlightened');
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=4500&&$xpPoints<6000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Enlightened'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Enlightened Just received the Silver Tag for Gathering 4500 Experience Points");
        updateBadges($username,"Enlightened",2);
        awardXPForAchievementCompletion($username,600,'Enlightened');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=6000&&$xpPoints<6500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Enlightened'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Enlightened. Just received the Gold Tag for Gathering 6000 Experience Points");
        updateBadges($username,"Enlightened",3);
        awardXPForAchievementCompletion($username,1200,'Enlightened');
    }

    else grandMaster($username, $xpPoints);
}

function grandMaster($username, $xpPoints){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='GrandMaster'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$xpPoints>=6500&&$xpPoints<7500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='GrandMaster'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"GrandMaster. Just received the Bronze Tag for Gathering 6500 Experience Points");
        updateBadges($username,"GrandMaster",1);
        awardXPForAchievementCompletion($username,300,'GrandMaster');
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=7500&&$xpPoints<10000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='GrandMaster'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"GrandMaster Just received the Silver Tag for Gathering 7500 Experience Points");
        updateBadges($username,"GrandMaster",2);
        awardXPForAchievementCompletion($username,600,'GrandMaster');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=10000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='GrandMaster'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username, "GrandMaster. Just received the Gold Tag for Gathering 10000 Experience Points");
        updateBadges($username,"GrandMaster",3);
        awardXPForAchievementCompletion($username,1200,'GrandMaster');
    }
}

function bountyHunter($username){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Bounty Hunter'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $xpPoints=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$xpPoints>=500&&$xpPoints<1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Bounty Hunter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Bounty Hunter. Just received the Bronze Tag for Gathering 500 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Bounty Hunter",1);
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=1200&&$xpPoints<=2000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Bounty Hunter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Bounty Hunter Just received the Silver Tag for Gathering 1200 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Bounty Hunter",2);
        awardXPForAchievementCompletion($username,400,'Bounty Hunter');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=2000&&$xpPoints<2500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Bounty Hunter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Bounty Hunter. Just received the Gold Tag for Gathering 2000 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Bounty Hunter",3);
        awardXPForAchievementCompletion($username,1200,'Bounty Hunter');
    }

    else solveAndWin($username,$xpPoints);

}
function solveAndWin($username,$xpPoints){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Solve and Win'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$xpPoints>=2500&&$xpPoints<3500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Solve and Win'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Solve and Win. Just received the Bronze Tag for Gathering 2500 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Solve and Win",1);
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=3500&&$xpPoints<=5000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Solve and Win'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Solve and Win Just received the Silver Tag for Gathering 3500 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Solve and Win",2);
        awardXPForAchievementCompletion($username,400,'Solve and Win');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=5000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Solve and Win'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Solve and Win. Just received the Gold Tag for Gathering 5000 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Solve and Win",3);
        awardXPForAchievementCompletion($username,1200,'Solve and Win');
    }
}

function philanthropist($username){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Philanthropist'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $xpPoints=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$xpPoints>=500&&$xpPoints<1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Philanthropist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Philanthropist. Just received the Bronze Tag for Awarding 500 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Philanthropist",1);
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=1200&&$xpPoints<=2000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Philanthropist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Philanthropist Just received the Silver Tag for Awarding 1200 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Philanthropist",2);
        awardXPForAchievementCompletion($username,400,'Philanthropist');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=2000&&$xpPoints<2500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Philanthropist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Philanthropist. Just received the Gold Tag for Awarding 2000 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Philanthropist",3);
        awardXPForAchievementCompletion($username,1200,'Philanthropist');
    }

    else donor($username,$xpPoints);
}
function donor($username,$xpPoints){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Donor'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$xpPoints>=2500&&$xpPoints<3500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Donor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Donor. Just received the Bronze Tag for Awarding 2500 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Donor",1);
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=3500&&$xpPoints<=5000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Donor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Donor Just received the Silver Tag for Awarding 3500 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Donor",2);
        awardXPForAchievementCompletion($username,400,'Donor');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=5000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Donor'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Donor. Just received the Gold Tag for Awarding 5000 Experience Points by solving puzzles from bounty");
        updateBadges($username,"Donor",3);
        awardXPForAchievementCompletion($username,1200,'Donor');
    }
}

function contributor(){}

function pochhammer($username){
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Pochhammer'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $xpPoints=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$xpPoints>=500&&$xpPoints<1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Pochhammer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Pochhammer. Just received the Bronze Tag for Creating 50 Puzzles with bounty");
        updateBadges($username,"Pochhammer",1);
        awardXPForAchievementCompletion($username,400,'Pochhammer');
    }

    if($data["silverBadge"]=="0"&&$xpPoints>=1200&&$xpPoints<=2000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Pochhammer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Pochhammer Just received the Silver Tag for Creating 120 Puzzles with bounty");
        updateBadges($username,"Pochhammer",2);
        awardXPForAchievementCompletion($username,600,'Pochhammer');
    }

    if($data["goldBadge"]=="0"&&$xpPoints>=2000&&$xpPoints<2500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Pochhammer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Pochhammer. Just received the Gold Tag for Awarding 250 Puzzles with bounty");
        updateBadges($username,"Pochhammer",3);
        awardXPForAchievementCompletion($username,1000,'Pochhammer');
    }
}



function sendNotification($username, $notify){
    global $conn;
    global $puzzleId;

    /*Notifications that would be sent without any puzzle references. */
    if(str_starts_with($notify,"GrandMaster")||str_starts_with($notify,"Enlightened")||str_starts_with($notify,"PathFinder")||str_starts_with($notify,"Experienced"))
    $puzzleId="--";

    $sendNotificationSQL="INSERT INTO {$username}_notifications (`date`, `notificationString`, `type`, `postId`, `changeInAchievements`) VALUES ('$currentDateTime', ?, 1, '$puzzleId', 1)";
    $sendNotification=$conn->execute_query($sendNotificationSQL,[$notify]);
    if(!$sendNotification) echo "0";
    checkForPrivileges($username);
}

function sendNotificationForBounty($username,$notificationString,$xpChange, $notificationType){
    //notificationType is -3 or 2 for notifing someone that bounty is locked, or someone to say bounty is won
    global $conn;
    global $puzzleId;
    $sendNotificationSQL="INSERT INTO {$username}_notifications (`date`, `notificationString`, `type`, `postId`, `changeInAchievements`, `xpChange`) VALUES ('$currentDateTime', ?, ?, '$puzzleId', -1,?)";
    $conn->execute_query($sendNotificationSQL,[$notificationString,$notificationType,$xpChange]);   
}

function sendNotificationForBountyOnCronJobs($username,$notificationString,$xpChange, $notificationType, $puzzleId){
     //notificationType is -3 or 2 for notifing someone that bounty is locked, or someone to say bounty is won
     global $conn;
     $sendNotificationSQL="INSERT INTO {$username}_notifications (`date`, `notificationString`, `type`, `postId`, `changeInAchievements`, `xpChange`) VALUES ('$currentDateTime', ?, ?, '$puzzleId', -1,?)";
     $conn->execute_query($sendNotificationSQL,[$notificationString,$notificationType,$xpChange]);   
 }
 

function updateBadges($username, $name, $badgeRank){
    global $conn;
    switch($badgeRank){
    case 1: $badgeName="bronzeBadge"; break;
    case 2: $badgeName="silverBadge"; break;
    case 3: $badgeName="goldBadge"; break;
}

    $badgeUpdateSQL="INSERT INTO {$username}_badges (`badge`, `achievementName`, `badgeDate`) VALUES ('$badgeRank', '$name', '$currentDateTime')";
    $badgeUpdate=$conn->execute_query($badgeUpdateSQL);
    if(!$badgeUpdate) echo "0";

    $updatePersonalBadgeSQL="UPDATE user_primarydata SET {$badgeName}={$badgeName}+1 WHERE `username`=?";
    $updatePersonalBadge=$conn->execute_query($updatePersonalBadgeSQL,[$username]);
    if(!$updatePersonalBadge) echo "0";
}

function awardXPForAchievementCompletion($username, $reward, $achievementName){
    global $conn;

    $updateXP="UPDATE `user_additionaldata` SET `xp`=`xp`+$reward WHERE `username`='$username'";
    $updateXPResult=$conn->execute_query($updateXP);

    $addXPtoUserTable="INSERT INTO `{$username}_xp` (`xp`, `xpDate`, `postId`) VALUES (?,'$currentDateTime',?)";
    $addXPtoUserTableResult=$conn->execute_query($addXPtoUserTable,[$reward,'--']);

    if(!$updateXPResult||!$addXPtoUserTableResult) {echo "0"; return;}
    experienced($username);
    sendNotificationForXPChange($username, $reward, $achievementName);
    checkForPrivileges($username);
}

function sendNotificationForXPChange($username, $reward, $achievementName){
    global $conn;

    $notify="Experience Points Awarded For Completing Achievement <b>$achievementName</b>";
    $sendNotificationSQL="INSERT INTO {$username}_notifications (`date`, `notificationString`, `type`, `postId`, `xpChange`) VALUES ('$currentDateTime', ?, 2,?, ?)";
    $sendNotification=$conn->execute_query($sendNotificationSQL,[$notify,'--',$reward]);
    if(!$sendNotification) echo "0";

    //Increment totalBadges by 1 in user_additionalData
    $updateTotalBadgesSQL="UPDATE `user_additionaldata` SET `totalBadges`=`totalBadges`+1 WHERE `username`=?";
    $conn->execute_query($updateTotalBadgesSQL,[$username]);
    
}


function checkForPrivileges($username){
    global $conn;
    global $currentDateTime;
    
    $getXpData="SELECT `xp` FROM `user_additionaldata` WHERE `username`=? LIMIT 1";
    $getXP=$conn->execute_query($getXpData,[$username]);

    if($getXP->num_rows>0){
        $xp=$getXP->fetch_assoc()["xp"];
        
        if($xp>=25){
            $getPrivilegeData="SELECT * FROM {$username}_privileges ORDER BY `privilegeXP` DESC";
            $privilegeSQL=$conn->execute_query($getPrivilegeData);
            var_dump($privilegeSQL);
            if($privilegeSQL->num_rows==0){
                $insertPrivlegeData="INSERT INTO {$username}_privileges (`privilegeXP`, `awarded`) VALUES (?,?)";
                $conn->execute_query($insertPrivlegeData,[25,$currentDateTime]);
                sendNotificationForPrivileges($username,"Include Mathematics in Your Puzzles");
            }
            else{
                $lastPrivilegeXP=$privilegeSQL->fetch_assoc()["privilegeXP"];
                $insertPrivlegeData="INSERT INTO {$username}_privileges (`privilegeXP`, `awarded`) VALUES (?,?)";
                
                if($lastPrivilegeXP==1500) return;

                if($lastPrivilegeXP<$xp){
                    switch($lastPrivilegeXP){
                        case 25:{
                            if($xp>=50) $conn->execute_query($insertPrivlegeData,[50,$currentDateTime]);
                            sendNotificationForPrivileges($username,"Comment on Other People's Post");
                        } break;
                        case 50:{
                            if($xp>=75) $conn->execute_query($insertPrivlegeData,[75,$currentDateTime]);
                            sendNotificationForPrivileges($username,"Include Image-Slide in Puzzles for your Posts");    
                        } break;
                        case 75:{
                            if($xp>=100) $conn->execute_query($insertPrivlegeData,[100],$currentDateTime);
                            sendNotificationForPrivileges($username,"Include up to 18 Conditions in your Puzzles");  
                        } break;
                        case 100:{
                            if($xp>=125) $conn->execute_query($insertPrivlegeData,[125],$currentDateTime); 
                            sendNotificationForPrivileges($username,"Include Wordle for your Puzzles"); 
                        } break;
                        case 125:{
                            if($xp>=300) $conn->execute_query($insertPrivlegeData,[300],$currentDateTime);  
                            sendNotificationForPrivileges($username,"Include up to 15 Images in your Puzzles");   
                        } break;
                        case 300:{
                            if($xp>=500) $conn->execute_query($insertPrivlegeData,[500],$currentDateTime);  
                            sendNotificationForPrivileges($username,"Include up to 20 Conditions in your Puzzles");   
                        } break;
                        case 500:{
                            if($xp>=750) $conn->execute_query($insertPrivlegeData,[750],$currentDateTime);    
                            sendNotificationForPrivileges($username,"Include up to 18 Images in your Puzzles"); 
                        } break;
                        case 750:{
                            if($xp>=1000) $conn->execute_query($insertPrivlegeData,[1000],$currentDateTime);   
                            sendNotificationForPrivileges($username,"Create Extra Tags For Puzzles");  
                        } break;
                        case 1000:{
                            if($xp>=1250) $conn->execute_query($insertPrivlegeData,[1250],$currentDateTime);  
                            sendNotificationForPrivileges($username,"Include up to 25 Conditions in your Puzzles");   
                        } break;
                        case 1250:{
                            if($xp>=1500) $conn->execute_query($insertPrivlegeData,[1500],$currentDateTime);  
                            sendNotificationForPrivileges($username,"Include up to 20 Images in your Puzzles");   
                        } break;
                    }
                }
            }    
        }
    }
}

function sendNotificationForPrivileges($username,$privilegeName){
    global $conn;

    $notify=" $privilegeName";
    $sendNotificationSQL="INSERT INTO {$username}_notifications (`date`, `notificationString`, `type`, `postId`) VALUES (NOW(), ?, 3,?)";
    $sendNotification=$conn->execute_query($sendNotificationSQL,[$notify,'--']);
    if(!$sendNotification) echo "0";
}
?>