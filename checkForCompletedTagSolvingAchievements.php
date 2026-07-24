<?php

//Here $username is always the puzzleSolver

function lookForTagsPuzzleForPuzzleSolving($tags){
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
        //Tag has been never solved before
    $insertTagUsageDataSQL="INSERT INTO {$username}_tags (`tag`, `solved`) VALUES (?,1)";
    $insertTagUsageData=$conn->execute_query($insertTagUsageDataSQL,[$tagName]);
    if(!$insertTagUsageData) return;
    }
    else{

        $updateTagUsageDataSQL="UPDATE {$username}_tags SET `solved`=`solved`+1 WHERE `tag`=$tagName";
        $updateTagUsageData=$conn->execute_query($updateTagUsageDataSQL);
        if(!$updateTagUsageData) return;    
    }
    
    /**
     * Checks Which Tag has been solved how many times to Create Puzzles and look for any achievement completion
    **/
       switch($tagName){
            case "english-grammar": grammarMaven();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Grammar-Maven');
            break;
            case "riddle": riddleFiddler(); 
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Riddle Fiddler');
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Riddle Wizard');
            break;
            case "mathematics": mathematicsGrinder();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Mathematics Grinder');
            break;
            case "wordle":
            case "wordplay":
            case "wordladder": 
            case "word":       
            wordWizard();    
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Word Wizard');
                break;
            case "physics": einstein();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Einstein');
            break;
            case "chemistry": lavoisier();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Lavoisier');
            break;
            case "science": scientist();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Scientist');
            break;
            case "sports": sportsLover();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('SportsLover');
            break;
            case "history": classic();
            incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Classic');
            break;
            case "twisty-puzzle":
            case "enigmatic-puzzle":
            case "meta-puzzle":        
                necessaryTwists();
                incrementTheAchievementFillForCompletingAchievementsCreatingPuzzles('Necessary Twists');
                break;
       } 
       incrementTheAchievementFillForCompletingAchievementsSolvingPuzzles($tagName);
    }
}

function wittySolver($solvedPuzzle){
    global $username;
    global $conn;

    $updateFillInAchievement="UPDATE {$username}_achievements SET `fill`=$solvedPuzzle WHERE `achievementName`='Witty Solver'";
    $conn->execute_query($updateFillInAchievement);
    
    $updateFillInAchievement="UPDATE {$username}_achievements SET `fill`=$solvedPuzzle WHERE `achievementName`='Brilliance'";
    $conn->execute_query($updateFillInAchievement);
    
    $updateFillInAchievement="UPDATE {$username}_achievements SET `fill`=$solvedPuzzle WHERE `achievementName`='Indomitable Wit'";
    $conn->execute_query($updateFillInAchievement);
    
    $updateFillInAchievement="UPDATE {$username}_achievements SET `fill`=$solvedPuzzle WHERE `achievementName`='The Godfather'";
    $conn->execute_query($updateFillInAchievement);


    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Witty Solver'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$solvedPuzzle>=50&&$solvedPuzzle<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Witty Solver'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Witty Solver. Just received the Bronze Tag for Solving 100 Puzzles");
        updateBadges($username,"Witty Solver",1);
    }

    if($data["silverBadge"]=="0"&&$solvedPuzzle>=80&&$solvedPuzzle<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Witty Solver'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Witty Solver. Just received the Silver Tag for Solving 400 Puzzles");
        updateBadges($username,"Witty Solver",2);
    }

    if($data["goldBadge"]=="0"&&$solvedPuzzle>=120&&$solvedPuzzle<200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Witty Solver'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Witty Solver. Just received the Gold Tag for Solving 800 Puzzles");
        updateBadges($username,"Witty Solver",3);
        awardXPForAchievementCompletion($username,200,'Witty Solver');
    }
    else brilliance($solvedPuzzle);
}

function brilliance($solvedPuzzle){

    global $username;
    global $conn;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Brilliance'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$solvedPuzzle>=200&&$solvedPuzzle<350){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Brilliance'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Brilliance. Just received the Bronze Tag for Solving 200 Puzzles");
        updateBadges($username,"Brilliance",1);
        awardXPForAchievementCompletion($username,200,'Brilliance');
    }

    if($data["silverBadge"]=="0"&&$solvedPuzzle>=350&&$solvedPuzzle<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Brilliance'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Brilliance. Just received the Silver Tag for Solving 350 Puzzles");
        updateBadges($username,"Brilliance",2);
        awardXPForAchievementCompletion($username,400,'Brilliance');
    }

    if($data["goldBadge"]=="0"&&$solvedPuzzle>=500&&$solvedPuzzle<600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Brilliance'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Brilliance. Just received the Gold Tag for Solving 500 Puzzles");
        updateBadges($username,"Brilliance",3);
        awardXPForAchievementCompletion($username,700,'Brilliance');
    }
    else indomitableWit($solvedPuzzle);
}

function indomitableWit($solvedPuzzle){
    
    global $username;
    global $conn;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Indomitable Wit'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$solvedPuzzle>=600&&$solvedPuzzle<750){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Indomitable Wit'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Indomitable Wit. Just received the Bronze Tag for Solving 200 Puzzles");
        updateBadges($username,"Indomitable Wit",1);
        awardXPForAchievementCompletion($username,600,'Indomitable Wit');
    }

    if($data["silverBadge"]=="0"&&$solvedPuzzle>=750&&$solvedPuzzle<900){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Indomitable Wit'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Indomitable Wit. Just received the Silver Tag for Solving 350 Puzzles");
        updateBadges($username,"Indomitable Wit",2);
        awardXPForAchievementCompletion($username,800,'Indomitable Wit');
    }

    if($data["goldBadge"]=="0"&&$solvedPuzzle>=900&&$solvedPuzzle<1000){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Indomitable Wit'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Indomitable Wit. Just received the Gold Tag for Solving 500 Puzzles");
        updateBadges($username,"Indomitable Wit",3);
        awardXPForAchievementCompletion($username,1200,'Indomitable Wit');
    }
    else theGodfather($solvedPuzzle);
}

function theGodfather($solvedPuzzle){
    
    global $username;
    global $conn;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='The Godfather'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$solvedPuzzle>=1000&&$solvedPuzzle<1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='The Godfather'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"The Godfather. Just received the Bronze Tag for Solving 1000 Puzzles");
        updateBadges($username,"The Godfather",1);
        awardXPForAchievementCompletion($username,1500,'The Godfather');
    }

    if($data["silverBadge"]=="0"&&$solvedPuzzle>=1200&&$solvedPuzzle<1500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='The Godfather'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"The Godfather. Just received the Silver Tag for Solving 1200 Puzzles");
        updateBadges($username,"The Godfather",2);
        awardXPForAchievementCompletion($username,2000,'The Godfather');
    }

    if($data["goldBadge"]=="0"&&$solvedPuzzle>=1500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='The Godfather'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"The Godfather. Just received the Gold Tag for Solving 1500 Puzzles");
        updateBadges($username,"The Godfather",3);
        awardXPForAchievementCompletion($username,3000,'The Godfather');
    }
}

function grammarMaven(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='english-grammar'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Grammar Maven'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Grammar Maven'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammar Maven. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammar Maven",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Grammar Maven'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammar Maven. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammar Maven",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Grammar Maven'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Grammar Maven. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>english-grammar</span>");
        updateBadges($username,"Grammar Maven",3);
    }
}

function riddleFiddler(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='riddle'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Riddle Fiddler'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=200&&$tagUsage<300){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Fiddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Fiddler. Just received the Bronze Tag for Solving 200 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Fiddler",1);
        awardXPForAchievementCompletion($username,200,'Riddle Fiddler');
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=300&&$tagUsage<500){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Fiddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Fiddler. Just received the Silver Tag for Solving 300 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Fiddler",2);
        awardXPForAchievementCompletion($username,400,'Riddle Fiddler');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=500&&$tagUsage<600){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Fiddler'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Fiddler. Just received the Gold Tag for Solving 500 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Fiddler",3);
        awardXPForAchievementCompletion($username,600,'Riddle Fiddler');
    }
    else riddleWizard($tagUsage);
}

function riddleWizard($tagUsage){
    global $username;
    global $conn;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Riddle Wizard'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=600&&$tagUsage<900){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Wizard'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Wizard. Just received the Bronze Tag for Solving 600 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Wizard",1);
        awardXPForAchievementCompletion($username,750,'Riddle Wizard');
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=900&&$tagUsage<1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Wizard'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Wizard. Just received the Silver Tag for Solving 900 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Wizard",2);
        awardXPForAchievementCompletion($username,1500,'Riddle Wizard');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=1200){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Riddle Wizard'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Riddle Wizard. Just received the Gold Tag for Solving 1200 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Riddle Wizard",3);
        awardXPForAchievementCompletion($username,2000,'Riddle Wizard');
    }
}

function mathematicsGrinder(){
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='mathematics'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Mathematics Grinder'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Mathematics Grinder'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mathematics Grinder. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Mathematics Grinder",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Mathematics Grinder'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mathematics Grinder. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Mathematics Grinder",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Mathematics Grinder'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Mathematics Grinder. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>riddle</span>");
        updateBadges($username,"Mathematics Grinder",3);
        awardXPForAchievementCompletion($username,200,'Mathematics Grinder');
    }

}

function wordWizard(){
    
    global $username;
    global $conn;
    
    $tagUsage=0;

    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='wordle' OR `tag`='word-ladder' OR `tag`='word' OR `tag`='wordplay'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    while($row=$getNumberOfPuzzlesCreatedData->fetch_assoc())
     $tagUsage+=$row["solved"];

    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Word Wizard'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Word Wizard'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Word Wizard. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>wordle</span>, <span class='tag'>word-ladder</span>, <span class='tag'>word</span> and <span class='tag'>wordplay</span>");
        updateBadges($username,"Word Wizard",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Word Wizard'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Word Wizard. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>wordle</span>, <span class='tag'>word-ladder</span>, <span class='tag'>word</span> and <span class='tag'>wordplay</span>");
        updateBadges($username,"Word Wizard",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Word Wizard'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Word Wizard. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>wordle</span>, <span class='tag'>word-ladder</span>, <span class='tag'>word</span> and <span class='tag'>wordplay</span>");
        updateBadges($username,"Word Wizard",3);
        awardXPForAchievementCompletion($username,200,'Word Wizard');
    }
}

function einstein(){
    
    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='physics'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Einstein'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Einstein'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Einstein. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Einstein",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Einstein'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Einstein. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Einstein",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Einstein'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Einstein. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>physics</span>");
        updateBadges($username,"Einstein",3);
        awardXPForAchievementCompletion($username,200,'Einsten');
    }

}

function lavoisier(){

    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='chemistry'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Lavoisier'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Lavoisier'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Lavoisier. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Lavoisier",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Lavoisier'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Lavoisier. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Lavoisier",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Lavoisier'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Lavoisier. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>chemistry</span>");
        updateBadges($username,"Lavoisier",3);
        awardXPForAchievementCompletion($username,200,'Lavoisier');
    }

}

function scientist(){

    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='science'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Scientist'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Scientist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Scientist. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>science</span>");
        updateBadges($username,"Scientist",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Scientist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Scientist. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>science</span>");
        updateBadges($username,"Scientist",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Scientist'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Scientist. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>science</span>");
        updateBadges($username,"Scientist",3);
        awardXPForAchievementCompletion($username,200,'Scientist');
    }
    
}

function sportsLover(){

    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='sports'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='SportsLover'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='SportsLover'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"SportsLover. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>sports</span>");
        updateBadges($username,"SportsLover",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='SportsLover'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"SportsLover. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>sports</span>");
        updateBadges($username,"SportsLover",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='SportsLover'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"SportsLover. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>sports</span>");
        updateBadges($username,"SportsLover",3);
        awardXPForAchievementCompletion($username,200,'SportsLover');
    }

}

function classic(){

    global $username;
    global $conn;
    
    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='history'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    $tagUsage=$getNumberOfPuzzlesCreatedData->fetch_assoc()["solved"];
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Classic'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Classic'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Classic. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>history</span>");
        updateBadges($username,"Classic",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Classic'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Classic. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>history</span>");
        updateBadges($username,"Classic",2);
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Classic'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Classic. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>history</span>");
        updateBadges($username,"Classic",3);
        awardXPForAchievementCompletion($username,300,'Classic');
    }

}

function necessaryTwists(){
    
    global $username;
    global $conn;
    
    $tagUsage=0;

    $getNumberOfPuzzlesCreatedSQL="SELECT `solved` FROM {$username}_tags WHERE `tag`='twisty-puzzle' OR `tag`='enigmatic-puzzle' OR `tag`='meta-puzzle'";
    $getNumberOfPuzzlesCreatedData=$conn->execute_query($getNumberOfPuzzlesCreatedSQL);
    if(!$getNumberOfPuzzlesCreatedData||$getNumberOfPuzzlesCreatedData->num_rows==0) return;
    
    while($row=$getNumberOfPuzzlesCreatedData->fetch_assoc())
     $tagUsage+=$row["solved"];

    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Necessary Twists'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$tagUsage>=50&&$tagUsage<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Necessary Twists'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Necessary Twists. Just received the Bronze Tag for Solving 50 Puzzles tagged <span class='tag'>twisty-puzzle</span>, <span class='tag'>enigmatic-puzzle</span> and <span class='tag'>meta-puzzle</span>");
        updateBadges($username,"Necessary Twists",1);
    }

    if($data["silverBadge"]=="0"&&$tagUsage>=80&&$tagUsage<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Necessary Twists'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Necessary Twists. Just received the Silver Tag for Solving 80 Puzzles tagged <span class='tag'>twisty-puzzle</span>, <span class='tag'>enigmatic-puzzle</span> and <span class='tag'>meta-puzzle</span>");
        updateBadges($username,"Necessary Twists",2);
        awardXPForAchievementCompletion($username,300,'Necessary Twists');
    }

    if($data["goldBadge"]=="0"&&$tagUsage>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Necessary Twists'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Necessary Twists. Just received the Gold Tag for Solving 120 Puzzles tagged <span class='tag'>twisty-puzzle</span>, <span class='tag'>enigmatic-puzzle</span> and <span class='tag'>meta-puzzle</span>");
        updateBadges($username,"Necessary Twists",3);
        awardXPForAchievementCompletion($username,500,'Necessary Twists');
    }
}

function firefighter($username){
    global $conn;
    
    $getTumbleWeedPuzzlesSQL="SELECT `fill` FROM `{$username}_achievements` WHERE `achievementName`='Firefighter'";
    $getTumbleWeedPuzzles=$conn->execute_query($getTumbleWeedPuzzlesSQL);
    if(!$getTumbleWeedPuzzles) return;
    $firefighterPuzzles=$getTumbleWeedPuzzles->fetch_assoc()["fill"];

    
    if($firefighterPuzzles>=40){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Firefighter'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$firefighterPuzzles>=40&&$firefighterPuzzles<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Firefighter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Firefighter. Just received the Bronze Tag for Solving 40 Firefighter Puzzles");
        updateBadges($username,"Firefighter",1);
    }

    if($data["silverBadge"]=="0"&&$firefighterPuzzles>=60&&$firefighterPuzzles<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Firefighter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Firefighter. Just received the Silver Tag for Solving 60 Firefighter Puzzles");
        updateBadges($username,"Firefighter",2);
    }

    if($data["goldBadge"]=="0"&&$firefighterPuzzles>=80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Firefighter'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Firefighter. Just received the Gold Tag for Solving 80 Firefighter Puzzles");
        updateBadges($username,"Firefighter",3);
        awardXPForAchievementCompletion($username,120,'Firefighter');
    }
    }
}

function capcut($username){
    global $conn;
    
    $getTumbleWeedPuzzlesSQL="SELECT `fill` FROM `{$username}_achievements` WHERE `achievementName`='Capcut'";
    $getTumbleWeedPuzzles=$conn->execute_query($getTumbleWeedPuzzlesSQL);
    if(!$getTumbleWeedPuzzles) return;
    $capcutPuzzles=$getTumbleWeedPuzzles->fetch_assoc()["fill"];

    if($capcutPuzzles>=40){
      
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Capcut'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();

    if($data["bronzeBadge"]=="0"&&$capcutPuzzles>=40&&$capcutPuzzles<60){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Capcut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Capcut. Just received the Bronze Tag for Solving 40 Firefighter Puzzles");
        updateBadges($username,"Capcut",1);
    }

    if($data["silverBadge"]=="0"&&$capcutPuzzles>=60&&$capcutPuzzles<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Capcut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Capcut. Just received the Silver Tag for Solving 60 Firefighter Puzzles");
        updateBadges($username,"Capcut",2);
    }

    if($data["goldBadge"]=="0"&&$capcutPuzzles>=80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Capcut'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Capcut. Just received the Gold Tag for Solving 80 Firefighter Puzzles");
        updateBadges($username,"Capcut",3);
        awardXPForAchievementCompletion($username,120,'Capcut');
    }
    }
}

function incrementTheAchievementFillForCompletingAchievementsSolvingPuzzles($achievementName){
    global $conn;
    global $username;

    $updateFill="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`=?";
    $conn->execute_query($updateFill,[$achievementName]);
}

function patience($username){
    global $conn;

    $getAttemptsSQL="SELECT * FROM `{$username}_achievements` WHERE `achievementName`='Patience'";
    $getAttempts=$conn->execute_query($getAttemptsSQL);
    if(!$getAttempts) return;

    $data=$getAttempts->fetch_assoc();
    $totalAttempts=$data["fill"];

    if($totalAttempts>=50){  
    if($data["bronzeBadge"]=="0"&&$totalAttempts>=50&&$totalAttempts<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Patience'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Patience. Just received the Bronze Tag for Taking 50 Attempts for Solving our Puzzles");
        updateBadges($username,"Patience",1);
    }

    if($data["silverBadge"]=="0"&&$totalAttempts>=80&&$totalAttempts<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Patience'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Patience. Just received the Silver Tag for Taking 80 Attempts for Solving our Puzzles");
        updateBadges($username,"Patience",2);
    }

    if($data["goldBadge"]=="0"&&$totalAttempts>=120&&$totalAttempts<150){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Patience'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Patience. Just received the Gold Tag for Taking 120 Attempts for Solving our Puzzles");
        updateBadges($username,"Patience",3);
        awardXPForAchievementCompletion($username,200,'Patience');
    }

    else perseverance($username, $totalAttempts);
    }
}

function perseverance($username, $totalAttempts){

    global $conn;
    global $username;

    $getAttemptsSQL="SELECT * FROM `{$username}_achievements` WHERE `achievementName`='Patience'";
    $getAttempts=$conn->execute_query($getAttemptsSQL);
    if(!$getAttempts) return;

    $data=$getAttempts->fetch_assoc();

    if($totalAttempts>=150){  
    if($data["bronzeBadge"]=="0"&&$totalAttempts>=150&&$totalAttempts<250){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Perseverance'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Perseverance. Just received the Bronze Tag for Taking 150 Attempts for Solving our Puzzles");
        updateBadges($username,"Perseverance",1);
        awardXPForAchievementCompletion($username,200,'Perseverance');
    }

    if($data["silverBadge"]=="0"&&$totalAttempts>=250&&$totalAttempts<400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Perseverance'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Perseverance. Just received the Silver Tag for Taking 250 Attempts for Solving our Puzzles");
        updateBadges($username,"Perseverance",2);
        awardXPForAchievementCompletion($username,400,'Perseverance');
    }

    if($data["goldBadge"]=="0"&&$totalAttempts>=400){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Perseverance'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Perseverance. Just received the Gold Tag for Taking 400 Attempts for Solving our Puzzles");
        updateBadges($username,"Perseverance",3);
        awardXPForAchievementCompletion($username,600,'Perseverance');
    }
    }
}

function humanLens(){

    global $conn;
    global $username;
    
    $getWittySolverDataSQL="SELECT * FROM {$username}_achievements WHERE `achievementName`='Human Lens'";
    $getWittySolverData=$conn->execute_query($getWittySolverDataSQL);
    if(!$getWittySolverData) echo "0";

    $data=$getWittySolverData->fetch_assoc();
    $puzzlesWithImages=$data["fill"];

    if($data["bronzeBadge"]=="0"&&$puzzlesWithImages>=50&&$puzzlesWithImages<80){
        $updateAchievementSQL="UPDATE {$username}_achievements SET bronzeBadge=1, bronzeBadgeDate='$currentDateTime' WHERE `achievementName`='Human Lens'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Human Lens. Just received the Bronze Tag for Solving 50 Puzzles that has Images");
        updateBadges($username,"Human Lens",1);
    }

    if($data["silverBadge"]=="0"&&$puzzlesWithImages>=80&&$puzzlesWithImages<120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET silverBadge=1, silverBadgeDate='$currentDateTime' WHERE `achievementName`='Human Lens'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Human Lens. Just received the Silver Tag for Solving 80 Puzzles that has Images");
        updateBadges($username,"Human Lens",2);
        awardXPForAchievementCompletion($username,200,'Human Lens');
    }

    if($data["goldBadge"]=="0"&&$puzzlesWithImages>=120){
        $updateAchievementSQL="UPDATE {$username}_achievements SET goldBadge=1, goldBadgeDate='$currentDateTime' WHERE `achievementName`='Human Lens'";
        $updateAchievement=$conn->execute_query($updateAchievementSQL);    
        if(!$updateAchievement) echo "0";
        sendNotification($username,"Human Lens. Just received the Gold Tag for Solving 120 Puzzles that has Images");
        updateBadges($username,"Human Lens",3);
        awardXPForAchievementCompletion($username,400,'Human Lens');
    }

}
?>