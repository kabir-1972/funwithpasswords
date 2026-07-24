<?php

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;


$start=isset($_POST["start"])?$_POST["start"]:"";
$badgeId=isset($_POST["typeOfBadge"])?$_POST["typeOfBadge"]:"";

if($start==''||$badgeId=='') return;

$parent=dirname(dirname(getcwd())).'/';
$son=(dirname(getcwd())).'/';
require file_exists($parent.'dbconnect.php')?$parent.'dbconnect.php':$son.'dbconnect.php';

$i=0;
$startLimit=20*(int)($start-1)-1;

if($badgeId==0){
    $getPostData = "SELECT achievementName, badgeDate, badge FROM `{$username}_badges`";
    
    $result=$conn->execute_query($getPostData);
    if($result->num_rows==0){echo "<div class='centerData'>The user has not yet won any badges</div>"; return; }
    while($rows=$result->fetch_assoc()){
    if($i<=$startLimit) {$i++;continue;}
    $name=$rows["achievementName"];
    $img="";
    $tempBadgeId=$rows["badge"];

    switch($tempBadgeId){
    case "1":$img="\"/images/tagActivity/bronze.svg\"";break;
    case "2":$img="\"/images/tagActivity/silver.svg\"";break;
    case "3":$img="\"/images/tagActivity/gold.svg\"";break;
    }
        
    $titleData="SELECT `description` FROM achievements WHERE `name`='$name'";
    $nameResult=$conn->execute_query($titleData);
    $title=$nameResult->fetch_assoc()["description"];
    echo "<div class='badgesDiv'><span class='activityAchievementNameForBadges' title='".$title."'><img src=$img>".$rows["achievementName"]."</span><span>Awarded ".managePostDate($rows["badgeDate"]).'</div>';    
    $i++;
    if($i>=($startLimit+20)) break;    
    } 
}

else{
    $getPostData = "SELECT achievementName, badgeDate, badge FROM `{$username}_badges` WHERE `badge`=$badgeId";
    $result=$conn->execute_query($getPostData);
    if($result->num_rows==0){echo "<div class='centerData'>The user has not yet won any badges</div>"; return; }
    while($rows=$result->fetch_assoc()){
    if($i<=$startLimit) {$i++;continue;}
    $name=$rows["achievementName"];
    $img="";
    $tempBadgeId=$rows["badge"];

    switch($tempBadgeId){
    case "1":$img="\"/images/tagActivity/bronze.svg\"";break;
    case "2":$img="\"/images/tagActivity/silver.svg\"";break;
    case "3":$img="\"/images/tagActivity/gold.svg\"";break;
    }
        
    $titleData="SELECT `description` FROM achievements WHERE `name`='$name'";
    $nameResult=$conn->execute_query($titleData);
    $title=$nameResult->fetch_assoc()["description"];
    echo "<div class='badgesDiv'><span class='activityAchievementNameForBadges' title='".$title."'><img src=$img>".$rows["achievementName"]."</span><span>Awarded ".managePostDate($rows["badgeDate"]).'</div>';    
    $i++;
    if($i>=($startLimit+20)) break;    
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