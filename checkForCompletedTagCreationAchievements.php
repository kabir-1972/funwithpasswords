<?php
//Here $username is always the puzzleAuthor
function lookForTagsPuzzleForPuzzleCreation($tags){
    //Update The tag data in the user profile first
    global $username;
    global $conn;

    $listOfTags=explode(',',$tags);
    for($i=0;$i<count($listOfTags);$i++){
        $tagName=$listOfTags[$i];
    $updateTagDataForUserSQL="SELECT * FROM {$username}_tags WHERE `tag`='$tagName'";
    $updateTagDataForUser=$conn->execute_query($updateTagDataForUserSQL);
    if(!$updateTagDataForUser) return;
    if($updateTagDataForUser->num_rows==0){
        //Tag has been never used before
    $insertTagUsageDataSQL="INSERT INTO {$username}_tags (`tag`, `used`) VALUES (?,1)";
    $insertTagUsageData=$conn->execute_query($insertTagUsageDataSQL,[$tagName]);
    if(!$insertTagUsageData) return;
    }
    else{

        $updateTagUsageDataSQL="UPDATE {$username}_tags SET `used`=`used`+1 WHERE `tag`=?";
        $updateTagUsageData=$conn->execute_query($updateTagUsageDataSQL,[$tagName]);
        if(!$updateTagUsageData) return;    
    }
    
    /**
     * Checks Which Tag has been used how many times to Create Puzzles and look for any achievement completion
    **/
       switch($tagName){
            case "english-grammar": grammarian();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Grammarian');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Grammarian 2.0'); 
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Grammarian 3.0'); 
            break;
            case "riddle": riddler(); 
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Riddler');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Puzzler');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Riddle Geek');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Riddle Dealer');
            break;
            case "mathematics": mathematician();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Mathematician');
            break;
            case "wordle":
            case "wordplay":
            case "wordladder": 
            case "word": wordler();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Wordler');
            break;
            case "physics": physicist();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Physicist');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Schrodinger');
            break;
            case "chemistry": chemist();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Chemist');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Mendeleev');
            break;
            case "science": scienceFantasy();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Science Fantasy');
            break;
            case "tours-and-travels": tourist();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Tourist');
            break;
            case "geography": sightSeeing();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Sight-Seeing');
            break;
            case "history": historian();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('History');            
            break;
            case "psychology":
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Freud');    
            freud();
            break;
            case "wordle":
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Fan Favorite');    
            fanFavorite();
            break;
            case "twisty-puzzle":
            case "enigmatic-puzzle":
            case "meta-puzzle":        
            steganographer();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Steganographer');
            break;
       }
        
    }
}
function grammarian(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='english-grammar'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Grammarian'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian. Just received the Silver Tag for Creating 80 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian",2);
        awardXPForAchievementCompletion($username,100,'Grammarian');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120&&$tagUsage<180){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian. Just received the Gold Tag for Creating 120 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian",3);
        awardXPForAchievementCompletion($username,200,'Grammarian');
    }
    else grammarian2();    
}

function grammarian2(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='english-grammar'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Grammarian 2.0'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=180&&$tagUsage<300){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian 2.0. Just received the Bronze Tag for Creating 180 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian 2.0",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=300&&$tagUsage<450){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian 2.0. Just received the Silver Tag for Creating 300 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian 2.0",2);
        awardXPForAchievementCompletion($username,300,'Grammarian 2.0');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=450&&$tagUsage<600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian 2.0. Just received the Gold Tag for Creating 450 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian 2.0",3);
        awardXPForAchievementCompletion($username,400,'Grammarian 2.0');
    }
}

function grammarian3(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='english-grammar'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Grammarian 3.0'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=600&&$tagUsage<700){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian 3.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian 3.0. Just received the Bronze Tag for Creating 600 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian 3.0",1);
        awardXPForAchievementCompletion($username,800,'Grammarian 3.0');
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=700&&$tagUsage<800){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian 3.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian 3.0. Just received the Silver Tag for Creating 700 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian 3.0",2);
        awardXPForAchievementCompletion($username,1000,'Grammarian 3.0');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=800){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Grammarian 3.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammarian 3.0. Just received the Gold Tag for Creating 800 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammarian 3.0",3);
        awardXPForAchievementCompletion($username,200,'Grammarian 3.0');
    }
}

function riddler(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='Riddler'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Riddler'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Riddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddler. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>riddler</span>");
        updateBadges($username,"Riddler",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Riddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddler. Just received the Silver Tag for Creating 80 Puzzles tagged <span class='tag'>riddler</span>");
        updateBadges($username,"Riddler",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120&&$tagUsage<150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Riddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddler. Just received the Gold Tag for Creating 120 Puzzles tagged <span class='tag'>riddler</span>");
        updateBadges($username,"Riddler",3);
        awardXPForAchievementCompletion($username,200,'Riddler');
    }
}

function puzzler(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='Puzzler'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Puzzler'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=150&&$tagUsage<300){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Puzzler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Puzzler. Just received the Bronze Tag for Creating 150 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Puzzler",1);
        awardXPForAchievementCompletion($username,200,'Puzzler');
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=300&&$tagUsage<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Puzzler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Puzzler. Just received the Silver Tag for Creating 300 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Puzzler",2);
        awardXPForAchievementCompletion($username,300,'Puzzler');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=400&&$tagUsage<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Puzzler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Puzzler. Just received the Gold Tag for Creating 400 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Puzzler",3);
        awardXPForAchievementCompletion($username,400,'Puzzler');
    }
}

function riddleGeek(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='Riddle Geek'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Riddle Geek'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=500&&$tagUsage<750){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Geek'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Geek. Just received the Bronze Tag for Creating 500 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Geek",1);
        awardXPForAchievementCompletion($username,600,'Riddle Geek');
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=750&&$tagUsage<900){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Geek'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Geek. Just received the Silver Tag for Creating 750 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Geek",2);
        awardXPForAchievementCompletion($username,800,'Riddle Geek');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=900&&$tagUsage<1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Geek'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Geek. Just received the Gold Tag for Creating 900 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Geek",3);
        awardXPForAchievementCompletion($username,1000,'Riddle Geek');
    }
}

function riddleDealer(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='Riddle Dealer'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Riddle Dealer'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=500&&$tagUsage<750){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Dealer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Dealer. Just received the Bronze Tag for Creating 1000 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Dealer",1);
        awardXPForAchievementCompletion($username,2000,'Riddle Dealer');
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=750&&$tagUsage<900){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Dealer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Dealer. Just received the Silver Tag for Creating 1200 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Dealer",2);
        awardXPForAchievementCompletion($username,3000,'Riddle Dealer');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=900&&$tagUsage<1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Dealer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Dealer. Just received the Gold Tag for Creating 1500 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Dealer",3);
        awardXPForAchievementCompletion($username,4000,'Riddle Dealer');
    }
}

function mathematician(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='mathematics'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Mathematician'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Mathematician'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mathematician. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>mathematics</span>");
        updateBadges($username,"Mathematician",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Mathematician'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mathematician. Just received the Silver Tag for Creating 80 Puzzles tagged <span class='tag'>mathematics</span>");
        updateBadges($username,"Mathematician",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Mathematician'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mathematician. Just received the Gold Tag for Creating 120 Puzzles tagged <span class='tag'>mathematics</span>");
        updateBadges($username,"Mathematician",3);
    }
}

function wordler(){
    
    global $username;
    global $conn;
    
    $tagUsage=0;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='wordle' OR `tag`='word-ladder' OR `tag`='word' OR `tag`='wordplay'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    while($row=$getNumberOfPuzzlesCreatedData->fetch_assoc())
     $tagUsage+=$row["used"];

    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Wordler'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=100&&$tagUsage<200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Wordler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Wordler. Just received the Bronze Tag for Creating 100 Puzzles tagged <span class='tag'>wordle</span>, <span class='tag'>word-ladder</span>, <span class='tag'>word</span> and <span class='tag'>wordplay</span>");
        updateBadges($username,"Wordler",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=200&&$tagUsage<350){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Wordler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Wordler. Just received the Silver Tag for Creating 200 Puzzles tagged <span class='tag'>wordle</span>, <span class='tag'>word-ladder</span>, <span class='tag'>word</span> and <span class='tag'>wordplay</span>");
        updateBadges($username,"Wordler",2);
        awardXPForAchievementCompletion($username,200,'Wordler');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=350){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Wordler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Wordler. Just received the Gold Tag for Creating 350 Puzzles tagged <span class='tag'>wordle</span>, <span class='tag'>word-ladder</span>, <span class='tag'>word</span> and <span class='tag'>wordplay</span>");
        updateBadges($username,"Wordler",3);
        awardXPForAchievementCompletion($username,500,'Wordler');
    }
}

function physicist(){
    
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='physics'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Physicist'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Physicist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Physicist. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Physicist",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Physicist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Physicist. Just received the Silver Tag for Creating 80 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Physicist",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120&&$tagUsage<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Physicist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Physicist. Just received the Gold Tag for Creating 120 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Physicist",3);
        awardXPForAchievementCompletion($username,200,'Physicist');
    }
    else schrodinger($tagUsage);
}

function schrodinger($tagUsage){

    global $username;
    global $conn;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Schrodinger'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=250&&$tagUsage<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Schrodinger'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Schrodinger. Just received the Bronze Tag for Creating 250 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Schrodinger",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=400&&$tagUsage<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Schrodinger'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Schrodinger. Just received the Silver Tag for Creating 400 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Schrodinger",2);
        awardXPForAchievementCompletion($username,300,'Schrodinger');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Schrodinger'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Schrodinger. Just received the Gold Tag for Creating 500 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Schrodinger",3);
        awardXPForAchievementCompletion($username,600,'Schrodinger');
    }
}

function chemist(){

    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='chemistry'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Chemist'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Chemist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Chemist. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Chemist",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Chemist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Chemist. Just received the Silver Tag for Creating 80 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Chemist",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120&&$tagUsage<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Chemist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Chemist. Just received the Gold Tag for Creating 120 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Chemist",3);
        awardXPForAchievementCompletion($username,200,'Chemist');
    }
    else mendeleev($tagUsage);
}

function mendeleev($tagUsage){

    global $username;
    global $conn;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Mendeleev'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=250&&$tagUsage<300){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Mendeleev'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mendeleev. Just received the Bronze Tag for Creating 250 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Mendeleev",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=300&&$tagUsage<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Mendeleev'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mendeleev. Just received the Silver Tag for Creating 300 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Mendeleev",2);
        awardXPForAchievementCompletion($username,200,'Mendeleev');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Mendeleev'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mendeleev. Just received the Gold Tag for Creating 500 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Mendeleev",3);
        awardXPForAchievementCompletion($username,500,'Mendeleev');
}
}

function scienceFantasy(){

    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='science'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Science Fantasy'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=150&&$tagUsage<300){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Science Fantasy'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Science Fantasy. Just received the Bronze Tag for Creating 150 Puzzles tagged <span class='tag'>science</span>");
        updateBadges($username,"Science Fantasy",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=300&&$tagUsage<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Science Fantasy'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Science Fantasy. Just received the Silver Tag for Creating 300 Puzzles tagged <span class='tag'>science</span>");
        updateBadges($username,"Science Fantasy",2);
        awardXPForAchievementCompletion($username,300,'Science Fantasy');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Science Fantasy'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Science Fantasy. Just received the Gold Tag for Creating 400 Puzzles tagged <span class='tag'>science</span>");
        updateBadges($username,"Science Fantasy",3);
        awardXPForAchievementCompletion($username,500,'Science Fantasy');
}
}
function imagePrint(){

    global $username;
    global $conn;

    $imageDataSQL="SELECT `imagesUsed` FROM `questions` WHERE `userid`=? AND `imagesUsed`>0";
    $imageDataResult=$conn->execute_query($imageDataSQL,[$username]);

    if(!$imageDataResult) return;
    $puzzlesWithImages=(int)($imageDataResult->num_rows);

    $updateFillData="UPDATE {$username}_achievements SET `fill`=$puzzlesWithImages WHERE `achievementName`='Image Print'";
    $conn->execute_query($updateFillData);

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Image Print'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$puzzlesWithImages>=50&&$puzzlesWithImages<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Image Print'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Image Print. Just received the Bronze Tag for Creating 50 Puzzles with Images");
        updateBadges($username,"Image Print",1);
    }

    if($data["silverBadge"]=="0"&&$puzzlesWithImages>=80&&$puzzlesWithImages<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Image Print'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Image Print. Just received the Silver Tag for Creating 80 Puzzles with Images");
        updateBadges($username,"Image Print",2);
        awardXPForAchievementCompletion($username,120,'Image Print');
    }

    if($data["goldBadge"]=="0"&&$puzzlesWithImages>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Image Print'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Image Print. Just received the Gold Tag for Creating 120 Puzzles with Images");
        updateBadges($username,"Image Print",3);
        awardXPForAchievementCompletion($username,200,'Image Print');
    }
    else artist();
}

function artist(){

    global $username;
    global $conn;

    $imageDataSQL="SELECT `imagesUsed` FROM `questions` WHERE `userid`=?";
    $imageDataResult=$conn->execute_query($imageDataSQL,[$username]);

    if(!$imageDataResult) return;
    $puzzlesWithImages=0;

    while($row=$imageDataResult->fetch_assoc())
        $puzzlesWithImages+=$row["imagesUsed"];

    $updateFillData="UPDATE {$username}_achievements SET `fill`='$puzzlesWithImages' WHERE `achievementName`='Artist'";
    $conn->execute_query($updateFillData);
    $updateFillData="UPDATE {$username}_achievements SET `fill`='$puzzlesWithImages' WHERE `achievementName`='Calligrapher'";
    $conn->execute_query($updateFillData);
    $updateFillData="UPDATE {$username}_achievements SET `fill`='$puzzlesWithImages' WHERE `achievementName`='PhotoStar'";
    $conn->execute_query($updateFillData);

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Artist'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$puzzlesWithImages>=30&&$puzzlesWithImages<50){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Artist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Artist. Just received the Bronze Tag for Using 30 Images in Your Puzzles");
        updateBadges($username,"Artist",1);
    }

    if($data["silverBadge"]=="0"&&$puzzlesWithImages>=50&&$puzzlesWithImages<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Artist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Artist. Just received the Silver Tag for Using 50 Images in Your Puzzles");
        updateBadges($username,"Artist",2);
    }

    if($data["goldBadge"]=="0"&&$puzzlesWithImages>=80&&$puzzlesWithImages<90){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Artist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Artist. Just received the Gold Tag for Using 80 Images in Your Puzzles");
        updateBadges($username,"Artist",3);
        awardXPForAchievementCompletion($username,100,'Artist');
    }
    else calligrapher($puzzlesWithImages);    
}

function calligrapher($puzzlesWithImages){

    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Calligrapher'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$puzzlesWithImages>=90&&$puzzlesWithImages<150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Calligrapher'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Calligrapher. Just received the Bronze Tag for Using 90 Images in Your Puzzles");
        updateBadges($username,"Calligrapher",1);
    }

    if($data["silverBadge"]=="0"&&$puzzlesWithImages>=150&&$puzzlesWithImages<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Calligrapher'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Calligrapher. Just received the Silver Tag for Using 150 Images in Your Puzzles");
        updateBadges($username,"Calligrapher",2);
        awardXPForAchievementCompletion($username,400,'Calligrapher');
    }

    if($data["goldBadge"]=="0"&&$puzzlesWithImages>=250&&$puzzlesWithImages<350){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Calligrapher'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Calligrapher. Just received the Gold Tag for Using 250 Images in Your Puzzles");
        updateBadges($username,"Calligrapher",3);
        awardXPForAchievementCompletion($username,600,'Calligrapher');
    }
    else photostar($puzzlesWithImages);    
}

function photostar($puzzlesWithImages){

    global $username;
    global $conn;

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='PhotoStar'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$puzzlesWithImages>=350&&$puzzlesWithImages<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='PhotoStar'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"PhotoStar. Just received the Bronze Tag for Using 350 Images in Your Puzzles");
        updateBadges($username,"PhotoStar",1);
        awardXPForAchievementCompletion($username,800,'PhotoStar');
    }

    if($data["silverBadge"]=="0"&&$puzzlesWithImages>=500&&$puzzlesWithImages<700){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='PhotoStar'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"PhotoStar. Just received the Silver Tag for Using 500 Images in Your Puzzles");
        updateBadges($username,"PhotoStar",2);
        awardXPForAchievementCompletion($username,1000,'PhotoStar');
    }

    if($data["goldBadge"]=="0"&&$puzzlesWithImages>=700){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='PhotoStar'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"PhotoStar. Just received the Gold Tag for Using 700 Images in Your Puzzles");
        updateBadges($username,"PhotoStar",3);
        awardXPForAchievementCompletion($username,2000,'PhotoStar');
    }
}

function tourist(){

    global $username;
    global $conn;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='tours-and-travels'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Tourist'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Tourist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Tourist. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>tours-and-travels</span>");
        updateBadges($username,"Tourist",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Tourist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Tourist. Just received the Silver Tag for Using 80 Puzzles tagged <span class='tag'>tours-and-travels</span>");
        updateBadges($username,"Tourist",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Tourist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Tourist. Just received the Gold Tag for Using 120 Puzzles tagged <span class='tag'>tours-and-travels</span>");
        updateBadges($username,"Tourist",3);
        awardXPForAchievementCompletion($username,200,'Tourist');
    }
}

function sightSeeing(){

    global $username;
    global $conn;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='geography'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Sight-Seeing'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Sight-Seeing'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Sight-Seeing. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>geography</span>");
        updateBadges($username,"Sight-Seeing",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Sight-Seeing'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Sight-Seeing. Just received the Silver Tag for Using 80 Puzzles tagged <span class='tag'>geography</span>");
        updateBadges($username,"Sight-Seeing",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Sight-Seeing'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Sight-Seeing. Just received the Gold Tag for Using 120 Puzzles tagged <span class='tag'>geography</span>");
        updateBadges($username,"Sight-Seeing",3);
        awardXPForAchievementCompletion($username,200,'Sight-Seeing');
    }

}

function historian(){

    global $username;
    global $conn;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='history'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Historian'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Historian'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Historian. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>history</span>");
        updateBadges($username,"Historian",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Historian'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Historian. Just received the Silver Tag for Using 80 Puzzles tagged <span class='tag'>history</span>");
        updateBadges($username,"Historian",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Historian'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Historian. Just received the Gold Tag for Using 120 Puzzles tagged <span class='tag'>history</span>");
        updateBadges($username,"Historian",3);
        awardXPForAchievementCompletion($username,200,'Historian');
    }
}

function freud(){
    
    global $username;
    global $conn;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='psychology'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Freud'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Freud'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Freud. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>psychology</span>");
        updateBadges($username,"Freud",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Freud'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Freud. Just received the Silver Tag for Using 80 Puzzles tagged <span class='tag'>psychology</span>");
        updateBadges($username,"Freud",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Freud'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Freud. Just received the Gold Tag for Using 120 Puzzles tagged <span class='tag'>psychology</span>");
        updateBadges($username,"Freud",3);
        awardXPForAchievementCompletion($username,200,'Freud');
    }

}

function fanFavorite(){

    global $username;
    global $conn;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='wordle'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Fan Favorite'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Fan Favorite'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Fan Favorite. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>wordle</span>");
        updateBadges($username,"Fan Favorite",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Fan Favorite'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Fan Favorite. Just received the Silver Tag for Using 80 Puzzles tagged <span class='tag'>wordle</span>");
        updateBadges($username,"Fan Favorite",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Fan Favorite'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Fan Favorite. Just received the Gold Tag for Using 120 Puzzles tagged <span class='tag'>wordle</span>");
        updateBadges($username,"Fan Favorite",3);
    }
}

function steganographer(){
    
    global $username;
    global $conn;

    $tagUsage=0;

    $getNumberOfPuzzlesCreatedSQL="SELECT `used` FROM {$username}_tags WHERE `tag`='twisty-puzzle' OR `tag`='engimatic-puzzle' OR `tag`='meta-puzzle'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    while($row=$getNumberOfPuzzlesCreatedData->fetch_assoc())
    $tagUsage+=$row["used"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Steganographer'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Steganographer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Steganographer. Just received the Bronze Tag for Creating 50 Puzzles tagged <span class='tag'>twisty-puzzle</span>, <span class='tag'>enigmatic-puzzle</span> and <span class='tag'>meta-puzzle</span>");
        updateBadges($username,"Steganographer",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Steganographer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Steganographer. Just received the Silver Tag for Using 80 Puzzles tagged <span class='tag'>twisty-puzzle</span>, <span class='tag'>enigmatic-puzzle</span> and <span class='tag'>meta-puzzle</span>");
        updateBadges($username,"Steganographer",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Steganographer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Steganographer. Just received the Gold Tag for Using 120 Puzzles tagged <span class='tag'>twisty-puzzle</span>, <span class='tag'>enigmatic-puzzle</span> and <span class='tag'>meta-puzzle</span>");
        updateBadges($username,"Steganographer",3);
        awardXPForAchievementCompletion($username,200,'Steganographer');
    }
}

function bePositive(){
    global $username;
    global $conn;

    $upvotes=0;

    $getNumberOfUpvotesSQL="SELECT `upvotes` FROM `questions` WHERE `userid`=?";
    $getNumberOfUpvotes=$conn->execute_query($getNumberOfUpvotesSQL,[$username]);
    if(!$getNumberOfUpvotes||$getNumberOfUpvotes->num_rows==0) return;

    while($row=$getNumberOfUpvotes->fetch_assoc())
        $upvotes+=$row["upvotes"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Be Positive'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$upvotes>=40&&$upvotes<70){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Be Positive'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be Positive. Just received the Bronze Tag for Receiving 40 Upvotes on Puzzles Created By You");
        updateBadges($username,"Be Positive",1);
    }

    if($data["silverBadge"]=="0"&&$upvotes>=70&&$upvotes<90){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Be Positive'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be Positive. Just received the Silver Tag for Receiving 70 Upvotes on Puzzles Created By You");
        updateBadges($username,"Be Positive",2);
    }

    if($data["goldBadge"]=="0"&&$upvotes>=90&&$upvotes<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Be Positive'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be Positive. Just received the Gold Tag for eceiving 90 Upvotes on Puzzles Created By You");
        updateBadges($username,"Be Positive",3);
        awardXPForAchievementCompletion($username,200,'Be Positive');
    }
    else beMorePositive($upvotes);
}

function influencer($username){
    //Takes the username parameter since the function is called for both the author and the solver...
    global $conn;

    $totalAttempts=0;    
    $getAllThePostsSQL="SELECT `postId` FROM `questions` WHERE `userid`='$username'";
    $getAllThePosts=$conn->execute_query($getAllThePostsSQL);
    if(!$getAllThePosts||$getAllThePosts->num_rows==0) return;
    
    while($row=$getAllThePosts->fetch_assoc()){
        $puzzleId=$row["postId"];
        $getPuzzleData="SELECT * FROM `puzzle_{$puzzleId}_attempts`";
        $puzzleData=$conn->execute_query($getPuzzleData);
        $totalAttempts+=$puzzleData->num_rows;
    }

    if($totalAttempts>=40){
      
        $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Influencer'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalAttempts>=40&&$totalAttempts<90){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Influencer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Influencer. Just received the Bronze Tag for a Total of 40 Attempts on Your Puzzles");
        updateBadges($username,"Influencer",1);
    }

    if($data["silverBadge"]=="0"&&$totalAttempts>=90&&$totalAttempts<150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Influencer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Influencer. Just received the Silver Tag for a Total of 90 Attempts on Your Puzzles");
        updateBadges($username,"Influencer",2);
    }

    if($data["goldBadge"]=="0"&&$totalAttempts>=150&&$totalAttempts<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Influencer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Influencer. Just received the Gold Tag for a Total of 150 Attempts on Your Puzzles");
        updateBadges($username,"Influencer",3);
        awardXPForAchievementCompletion($username,200,'Influencer');
    }
    else extravagantInfluencer($username, $totalAttempts);
    }
}

function commentsAndCommitments(){
    global $username;
    global $conn;

    $totalComments=0;    
    $getAllThePostsSQL="SELECT `postId` FROM `questions` WHERE `userid`=?";
    $getAllThePosts=$conn->execute_query($getAllThePostsSQL,[$username]);
    if(!$getAllThePosts||$getAllThePosts->num_rows==0) return;
    
    while($row=$getAllThePosts->fetch_assoc()){
        $puzzleId=$row["postId"];
        $tableName = "puzzle_{$puzzleId}_comments";
        $query = "SHOW TABLES LIKE '$tableName'";
        $cmntTableExists = $conn->execute_query($query);
        if($cmntTableExists->num_rows>0){
        $getPuzzleData="SELECT * FROM `puzzle_{$puzzleId}_comments`";
        $puzzleData=$conn->execute_query($getPuzzleData);
        $totalComments+=$puzzleData->num_rows;
        }
    }

    $updateFill="UPDATE `{$username}_achievements` SET `fill`=? WHERE `achievementName`='Comments and Commitments'";
    $conn->execute_query($updateFill,[$totalComments]);

    $updateFill="UPDATE `{$username}_achievements` SET `fill`=? WHERE `achievementName`='Comments and Commitments 2.0'";
    $conn->execute_query($updateFill,[$totalComments]);


    if($totalComments>=60){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Comments and Commitments'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalComments>=60&&$totalComments<150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Comments and Commitments'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Comments and Commitments. Just received the Bronze Tag for a Total of 60 Comments on Your Puzzles");
        updateBadges($username,"Comments and Commitments",1);
    }

    if($data["silverBadge"]=="0"&&$totalComments>=150&&$totalComments<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Comments and Commitments'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Comments and Commitments. Just received the Silver Tag for a Total of 150 Comments on Your Puzzles");
        updateBadges($username,"Comments and Commitments",2);
        awardXPForAchievementCompletion($username,150,'Comments and Commitments');
    }

    if($data["goldBadge"]=="0"&&$totalComments>=250&&$totalComments<300){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Comments and Commitments'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Comments and Commitments. Just received the Gold Tag for a Total of 300 Comments on Your Puzzles");
        updateBadges($username,"Comments and Commitments",3);
        awardXPForAchievementCompletion($username,200,'Comments and Commitments');
    }
    else commentsAndCommitments2($totalComments);
    }
}

function commentsAndCommitments2($totalComments){
    global $username;
    global $conn;
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Comments and Commitments 2.0'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalComments>=300&&$totalComments<450){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Comments and Commitments 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Comments and Commitments 2.0. Just received the Bronze Tag for a Total of 300 Comments on Your Puzzles");
        updateBadges($username,"Comments and Commitments 2.0",1);
        awardXPForAchievementCompletion($username,250,'Comments and Commitments 2.0');
    }

    if($data["silverBadge"]=="0"&&$totalComments>=450&&$totalComments<600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Comments and Commitments 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Comments and Commitments 2.0. Just received the Silver Tag for a Total of 450 Comments on Your Puzzles");
        updateBadges($username,"Comments and Commitments 2.0",2);
        awardXPForAchievementCompletion($username,350,'Comments and Commitments 2.0');
    }

    if($data["goldBadge"]=="0"&&$totalComments>=600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Comments and Commitments 2.0'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Comments and Commitments 2.0. Just received the Gold Tag for a Total of 600 Comments on Your Puzzles");
        updateBadges($username,"Comments and Commitments 2.0",3);
        awardXPForAchievementCompletion($username,500,'Comments and Commitments 2.0');
   
    }
}

function unpaidVisitors($username){
    global $conn;
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Unpaid Visitors'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";
    $data=$getWittySolverData->fetch_assoc();
    $totalVisits=(int)($data["fill"]);

    if($totalVisits>=150){

    if($data["bronzeBadge"]=="0"&&$totalVisits>=150&&$totalVisits<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Unpaid Visitors'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Unpaid Visitors. Just received the Bronze Tag for a Total of 150 Visits on Your Puzzles");
        updateBadges($username,"Unpaid Visitors",1);
    }

    if($data["silverBadge"]=="0"&&$totalVisits>=250&&$totalVisits<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Unpaid Visitors'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Unpaid Visitors. Just received the Silver Tag for a Total of 250 Visits on Your Puzzles");
        updateBadges($username,"Unpaid Visitors",2);
    }

    if($data["goldBadge"]=="0"&&$totalVisits>=400&&$totalVisits<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Unpaid Visitors'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Unpaid Visitors. Just received the Gold Tag for a Total of 400 Visits on Your Puzzles");
        updateBadges($username,"Unpaid Visitors",3);
        awardXPForAchievementCompletion($username,200,'Unpaid Visitors');
   
    }
    else untimedVisitors($totalVisits);
    }
}

function untimedVisitors($totalVisits){
    global $username;
    global $conn;

      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Untimed Visitors'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalVisits>=500&&$totalVisits<700){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Untimed Visitors'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Untimed Visitors. Just received the Bronze Tag for a Total of 500 Visits on Your Puzzles");
        updateBadges($username,"Untimed Visitors",1);
        awardXPForAchievementCompletion($username,500,'Untimed Visitors');
    }

    if($data["silverBadge"]=="0"&&$totalVisits>=700&&$totalVisits<1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Untimed Visitors'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Untimed Visitors. Just received the Silver Tag for a Total of 700 Visits on Your Puzzles");
        updateBadges($username,"Untimed Visitors",2);
        awardXPForAchievementCompletion($username,700,'Untimed Visitors');
    }

    if($data["goldBadge"]=="0"&&$totalVisits>=1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Untimed Visitors'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Untimed Visitors. Just received the Gold Tag for a Total of 1000 Visits on Your Puzzles");
        updateBadges($username,"Untimed Visitors",3);
        awardXPForAchievementCompletion($username,1000,'Untimed Visitors');
    }
}

function beMorePositive(){
    global $username;
    global $conn;

    $upvotes=0;

    $getNumberOfUpvotesSQL="SELECT `upvotes` FROM `questions` WHERE `userid`=?";
    $getNumberOfUpvotes=$conn->execute_query($getNumberOfUpvotesSQL,[$username]);
    if(!$getNumberOfUpvotes||$getNumberOfUpvotes->num_rows==0) return;

    while($row=$getNumberOfUpvotes->fetch_assoc())
        $upvotes+=$row["upvotes"];

    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Be More Positive'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$upvotes>=250&&$upvotes<350){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Be More Positive'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be More Positive. Just received the Bronze Tag for Receiving 250 Upvotes on Puzzles Created By You");
        updateBadges($username,"Be More Positive",1);
        awardXPForAchievementCompletion($username,250,'Be More Positive');
    }

    if($data["silverBadge"]=="0"&&$upvotes>=350&&$upvotes<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Be More Positive'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be More Positive. Just received the Silver Tag for Receiving 350 Upvotes on Puzzles Created By You");
        updateBadges($username,"Be More Positive",2);
        awardXPForAchievementCompletion($username,350,'Be More Positive');
    }

    if($data["goldBadge"]=="0"&&$upvotes>=500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Be More Positive'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Be More Positive. Just received the Gold Tag for eceiving 500 Upvotes on Puzzles Created By You");
        updateBadges($username,"Be More Positive",3);
        awardXPForAchievementCompletion($username,500,'Be More Positive');
    }

}

function extravagantInfluencer($username, $totalAttempts){
    global $username;
    global $conn;
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Extravagant Influencer'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$totalAttempts>=250&&$totalAttempts<350){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Extravagant Influencer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Extravagant Influencer. Just received the Bronze Tag for a Total of 250 Attempts on Your Puzzles");
        updateBadges($username,"Extravagant Influencer",1);
    }

    if($data["silverBadge"]=="0"&&$totalAttempts>=350&&$totalAttempts<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Extravagant Influencer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Extravagant Influencer. Just received the Silver Tag for a Total of 350 Attempts on Your Puzzles");
        updateBadges($username,"Extravagant Influencer",2);
        awardXPForAchievementCompletion($username,400,'Extravagant Influencer');
    }

    if($data["goldBadge"]=="0"&&$totalAttempts>=500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Extravagant Influencer'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Extravagant Influencer. Just received the Gold Tag for a Total of 500 Attempts on Your Puzzles");
        updateBadges($username,"Extravagant Influencer",3);
        awardXPForAchievementCompletion($username,600,'Extravagant Influencer');
    }
}

//The functions tumbleweed is called through cron jobs and solve system too...
function tumbleweed($username){
    global $conn;

    $getTumbleWeedPuzzlesSQL="SELECT `fill` FROM `{$username}_achievements` WHERE `achievementName`='Tumbleweed'";
    $getTumbleWeedPuzzles=$conn->execute_query($getTumbleWeedPuzzlesSQL);
    if(!$getTumbleWeedPuzzles) return;
    $tumbleWeedPuzzles=$getTumbleWeedPuzzles->fetch_assoc()["fill"];

    
    if($tumbleWeedPuzzles>=40){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Tumbleweed'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tumbleWeedPuzzles>=40&&$tumbleWeedPuzzles<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Tumbleweed'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Tumbleweed. Just received the Bronze Tag for Creating 40 Tumbleweed Puzzles");
        updateBadges($username,"Tumbleweed",1);
    }

    if($data["silverBadge"]=="0"&&$tumbleWeedPuzzles>=60&&$tumbleWeedPuzzles<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Tumbleweed'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Tumbleweed. Just received the Silver Tag for Creating 60 Tumbleweed Puzzles");
        updateBadges($username,"Tumbleweed",2);
    }

    if($data["goldBadge"]=="0"&&$tumbleWeedPuzzles>=80&&$tumbleWeedPuzzles<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Tumbleweed'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Tumbleweed. Just received the Gold Tag for Creating 80 Tumbleweed Puzzles");
        updateBadges($username,"Tumbleweed",3);
        awardXPForAchievementCompletion($username,200,'Tumbleweed');
    }
    else flammable($tumbleWeedPuzzles, $username);
    }
}

function flammable($tumbleWeedPuzzles,$username){
    global $conn;
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Flammable'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tumbleWeedPuzzles>=120&&$tumbleWeedPuzzles<180){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Flammable'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Flammable. Just received the Bronze Tag for Creating 120 Tumbleweed Puzzles");
        updateBadges($username,"Flammable",1);
        awardXPForAchievementCompletion($username,200,'Flammable');
    }

    if($data["silverBadge"]=="0"&&$tumbleWeedPuzzles>=180&&$tumbleWeedPuzzles<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Flammable'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Flammable. Just received the Silver Tag for Creating 180 Tumbleweed Puzzles");
        updateBadges($username,"Flammable",2);
        awardXPForAchievementCompletion($username,400,'Flammable');
    }

    if($data["goldBadge"]=="0"&&$tumbleWeedPuzzles>=250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Flammable'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Flammable. Just received the Gold Tag for Creating 250 Tumbleweed Puzzles");
        updateBadges($username,"Flammable",3);
        awardXPForAchievementCompletion($username,600,'Flammable');
    }
}

function firefly($username){
    
    global $conn;

    $getTumbleWeedPuzzlesSQL="SELECT `fill` FROM `{$username}_achievements` WHERE `achievementName`='Firefly'";
    $getTumbleWeedPuzzles=$conn->execute_query($getTumbleWeedPuzzlesSQL);
    if(!$getTumbleWeedPuzzles) return;
    $tumbleWeedPuzzles=$getTumbleWeedPuzzles->fetch_assoc()["fill"];

    
    if($tumbleWeedPuzzles>=40){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Firefly'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tumbleWeedPuzzles>=40&&$tumbleWeedPuzzles<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Firefly'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Firefly. Just received the Bronze Tag for Creating 40 Firefly Puzzles");
        updateBadges($username,"Firefly",1);
    }

    if($data["silverBadge"]=="0"&&$tumbleWeedPuzzles>=60&&$tumbleWeedPuzzles<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Firefly'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Firefly. Just received the Silver Tag for Creating 60 Firefly Puzzles");
        updateBadges($username,"Firefly",2);
    }

    if($data["goldBadge"]=="0"&&$tumbleWeedPuzzles>=80&&$tumbleWeedPuzzles<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Firefly'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Firefly. Just received the Gold Tag for Creating 80 Firefly Puzzles");
        updateBadges($username,"Firefly",3);
        awardXPForAchievementCompletion($username,200,'Firefly');
    }
    else ingenious($tumbleWeedPuzzles, $username);
    }

}

function ingenious($tumbleWeedPuzzles,$username){
    
    global $conn;

    $getTumbleWeedPuzzlesSQL="SELECT `fill` FROM `{$username}_achievements` WHERE `achievementName`='Ingenious'";
    $getTumbleWeedPuzzles=$conn->execute_query($getTumbleWeedPuzzlesSQL);
    if(!$getTumbleWeedPuzzles) return;
    $tumbleWeedPuzzles=$getTumbleWeedPuzzles->fetch_assoc()["fill"];

    
    if($tumbleWeedPuzzles>=40){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Ingenious'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tumbleWeedPuzzles>=120&&$tumbleWeedPuzzles<180){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Ingenious'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Ingenious. Just received the Bronze Tag for Creating 120 Firefly Puzzles");
        updateBadges($username,"Ingenious",1);
        awardXPForAchievementCompletion($username,200,'Ingenious');
    }

    if($data["silverBadge"]=="0"&&$tumbleWeedPuzzles>=180&&$tumbleWeedPuzzles<240){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Ingenious'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Ingenious. Just received the Silver Tag for Creating 180 Firefly Puzzles");
        updateBadges($username,"Ingenious",2);
        awardXPForAchievementCompletion($username,400,'Ingenious');
    }

    if($data["goldBadge"]=="0"&&$tumbleWeedPuzzles>=240){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Ingenious'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Ingenious. Just received the Gold Tag for Creating 240 Firefly Puzzles");
        updateBadges($username,"Ingenious",3);
        awardXPForAchievementCompletion($username,600,'Ingenious');
    }
    
    }
}

function incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles($achievementName) {
    global $conn;
    global $username;

    $updateFill="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`=?";
    $conn->execute_query($updateFill,[$achievementName]);
}
?>