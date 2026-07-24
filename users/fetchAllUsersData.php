<?php
$index=isset($_POST["index"])?$_POST["index"]:"";
if($index=="") return;


$parent=dirname(getcwd());
require $parent."/dbconnect.php";


if($index==1){
$getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata ORDER BY xp DESC";

$additionalData=$conn->execute_query($getAllTheUsersAdditionalDataSQL);


$position=1;
while($additionalrow=$additionalData->fetch_assoc()){
        $username=$additionalrow["username"];
        
        $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata WHERE `username`=? LIMIT 1";
        $getAllTheUsersActivityDataSQL="SELECT * FROM user_activity WHERE `username`=? LIMIT 1";
        
        $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL,[$username]);
        $activityData=$conn->execute_query($getAllTheUsersActivityDataSQL,[$username]);
        
        $activityrow=$activityData->fetch_assoc();
        $primaryrow=$primaryData->fetch_assoc();
        
        echo "<div class='list'>
<div class='badged'>
<span class='position' id='number'>$position</span>
</div>
<div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
<div class='name'>".$primaryrow["name"]."</div>
<div class='accessoryData'>
<div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
<div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
<div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>

<div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
<div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
</div></div>
";
$position++;
}
}

else if($index==2){

$getAllTheUsersActivityDataSQL="SELECT * FROM user_activity ORDER BY `puzzlesSolved` DESC";
$activityData=$conn->execute_query($getAllTheUsersActivityDataSQL);


$position=1;
while($activityrow=$ac->fetch_assoc()){
        $username=$activityrow["username"];
        
        $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata WHERE `username`=? LIMIT 1";
        $getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata WHERE `username`=? LIMIT 1";
        
        $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL,[$username]);
        $additionalData=$conn->execute_query($getAllTheUsersActivityDataSQL,[$username]);
        
        $additionalrow=$additionalData->fetch_assoc();
        $primaryrow=$primaryData->fetch_assoc();

        
        echo "<div class='list'>
<div class='badged'>
<span class='position' id='number'>$position</span>
</div>
<div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
<div class='name'>".$primaryrow["name"]."</div>
<div class='accessoryData'>
<div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
<div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
<div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>

<div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
<div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
</div></div>";
$position++;
}

}

else if($index==3){

    $getAllTheUsersActivityDataSQL="SELECT * FROM user_activity ORDER BY `puzzlesCreated` DESC";
    $activityData=$conn->execute_query($getAllTheUsersActivityDataSQL);
    
    
    $position=1;
    while($activityrow=$ac->fetch_assoc()){
            $username=$activityrow["username"];
            
            $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata WHERE `username`=? LIMIT 1";
            $getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata WHERE `username`=? LIMIT 1";
            
            $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL,[$username]);
            $additionalData=$conn->execute_query($getAllTheUsersActivityDataSQL,[$username]);
            
            $additionalrow=$additionalData->fetch_assoc();
            $primaryrow=$primaryData->fetch_assoc();
            
            echo "<div class='list'><div class='badged'>
    $badgeForUser
    <span class='position' id='number'>$position</span>
    </div>
    <div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
    <div class='name'>".$primaryrow["name"]."</div>
    <div class='accessoryData'>
    <div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
    <div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
    <div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>
    
    <div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
    <div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
    <div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
    <div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
    </div></div>";
    $position++;
    }
}

else if($index==4){
$getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata ORDER BY `totalBadges` DESC";
$additionalData=$conn->execute_query($getAllTheUsersAdditionalDataSQL);

$position=1;
while($additionalrow=$additionalData->fetch_assoc()){
        $username=$additionalrow["username"];
        
        $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata WHERE `username`=? LIMIT 1";
        $getAllTheUsersActivityDataSQL="SELECT * FROM user_activity WHERE `username`=? LIMIT 1";
        
        $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL,[$username]);
        $activityData=$conn->execute_query($getAllTheUsersActivityDataSQL,[$username]);
        
        $activityrow=$activityData->fetch_assoc();
        $primaryrow=$primaryData->fetch_assoc();
       
        
        echo "<div class='list'><div class='badged'>
$badgeForUser
<span class='position' id='number'>$position</span>
</div>
<div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
<div class='name'>".$primaryrow["name"]."</div>
<div class='accessoryData'>
<div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
<div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
<div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>

<div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
<div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
</div></div>";
$position++;
}
}    

else if($index==5){
    $getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata ORDER BY `reach` DESC";
    $additionalData=$conn->execute_query($getAllTheUsersAdditionalDataSQL);
    
    $position=1;
    while($additionalrow=$additionalData->fetch_assoc()){
            $username=$additionalrow["username"];
            
            $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata WHERE `username`=? LIMIT 1";
            $getAllTheUsersActivityDataSQL="SELECT * FROM user_activity WHERE `username`=? LIMIT 1";
            
            $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL,[$username]);
            $activityData=$conn->execute_query($getAllTheUsersActivityDataSQL,[$username]);
            
            $activityrow=$activityData->fetch_assoc();
            $primaryrow=$primaryData->fetch_assoc();
            
            echo "<div class='list'><div class='badged'>
    $badgeForUser
    <span class='position' id='number'>$position</span>
    </div>
    <div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
    <div class='name'>".$primaryrow["name"]."</div>
    <div class='accessoryData'>
    <div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
    <div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
    <div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>
    
    <div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
    <div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
    <div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
    <div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
    </div></div>";
    $position++;
    }    
}

else if($index==0){

    $getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata";
    $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata";
    $getAllTheUsersActivityDataSQL="SELECT * FROM user_activity";
    $additionalData=$conn->execute_query($getAllTheUsersAdditionalDataSQL);
    $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL);
    $activityData=$conn->execute_query($getAllTheUsersActivityDataSQL);
    
    $position=1;
    while($primaryrow=$primaryData->fetch_assoc()){
            $additionalrow=$additionalData->fetch_assoc();
            $activityrow=$activityData->fetch_assoc();
            
            echo "<div class='list'><div class='badged'>
    <span class='position' id='number'>$position</span>
    </div>
    <div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
    <div class='name'>".$primaryrow["name"]."</div>
    <div class='accessoryData'>
    <div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
    <div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
    <div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>
    
    <div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
    <div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
    <div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
    <div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
    </div></div>";
    $position++;
    }
}


function managePostDate($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 &&$interval-> m==0 && $interval->y==0) { 
        if ($interval->h > 0) 
            return '<span id="number">'.$interval->h . "</span> hours ago";
        elseif ($interval->i > 0) 
            return '<span id="number">'. $interval->i . "</span> minutes ago";
        else 
            return '<span id="number">'.$interval->s . "</span> seconds ago";
    } else {
        $m=$dateTime->format('M');
        $d=$dateTime->format('j');
        $y=$dateTime->format('Y');
        $h=$dateTime->format('G');
        $mi=$dateTime->format('i');
        if($interval->y ==0)
        return $m.' <span id="number">'.$d."</span> at <span id='number'>$h:$mi</span>";
        return $m.' <span id="number">'.$d."</span> <span id='number'>$y</span> at <span id='number'>$h:$mi</span>";
    }
}


?>
