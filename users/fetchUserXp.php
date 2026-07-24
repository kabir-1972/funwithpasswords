<?php
$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$index=isset($_POST["index"])?$_POST["index"]:"";


$parent=(dirname(getcwd()));

require $parent."//dbconnect.php";
if($index=='') return;

$count=0;
$limit=25;

$start=$limit*($index-1);

$getPostData = "SELECT xp, xpDate, postId FROM `{$username}_xp` ORDER BY `xpDate` DESC";
$result=$conn->execute_query($getPostData);
if($result->num_rows==0){echo "<div class='centerData'>The user has not yet received any change in its experience points</div>"; return; }
while($rows=$result->fetch_assoc()){
    $postId=$rows["postId"];
    if($count<=$start){$count++; continue;}
    $count++;
    if($postId=='--'){
    $preferredDate=pruneDate($rows["xpDate"]);
    $getAchievementDataForDate="SELECT * FROM {$username}_badges WHERE `badgeDate`=?";
    $getAchievementDataResult=$conn->execute_query($getAchievementDataForDate,[$rows["xpDate"]]);
    if($getAchievementDataResult->num_rows!=0){
        $firstRowForAchievement=$getAchievementDataResult->fetch_assoc();
        $achievementName=$firstRowForAchievement["achievementName"];
        $badgeNumber=(int)$firstRowForAchievement["badge"];
        $achievementTitleData="SELECT `description` FROM `achievements` WHERE `name`=?";
        $achievementTitleResult=$conn->execute_query($achievementTitleData,[$achievementName]);
        if($achievementTitleResult->num_rows!=0){
            $achievementtitle=$achievementTitleResult->fetch_assoc()["description"];
            $assocArr[$preferredDate][] = [[$rows["xp"],'--',$badgeNumber,$achievementName,$achievementtitle,$rows["xpDate"]]];
    }
    }
    }
    else{
    $getTagsData = "SELECT * FROM `questions` WHERE `postId` = '$postId' AND `deleted`!=1 ";
    $nextResult=$conn->execute_query($getTagsData);
    if($nextResult->num_rows==0) continue;
    $nextRow=$nextResult->fetch_assoc();
    $preferredDate=pruneDate($rows["xpDate"]);
    $assocArr[$preferredDate][] = [[$rows["xp"],$nextRow["postId"],$nextRow["link"],$nextRow["title"],$nextRow["postDate"],$rows["xpDate"]]];
    }

    if($count>=$start+$limit) break;
    }
    
foreach ($assocArr as $key => $values) {
    echo "<p>".dateToRead($key)."</p>";
    foreach($values as $largeData){
        foreach($largeData as $value){
        if($value[1]=='--'){
            switch($value[2]){
                case 1:$img="/images/tagActivity/bronze.svg"; break;
                case 2:$img="/images/tagActivity/silver.svg"; break;
                case 3:$img="/images/tagActivity/gold.svg"; break;
            }
            echo "<div class=\"xps\"><img src='/images/tagActivity/star.svg'><div class='greenMark'>+".($value[0])."</div>";
            echo "<div class='badgesDiv'>Completed an Achievement and earned the badge</div><div class='badgesDiv'><span class='activityAchievementNameForBadges' title='".$value[4]."'><img src=$img>".$value[3]."</span></div>";
            echo "<div class=\"puzzleDate\"><div>".managePostDate($value[5])."</div></div></div>";    
        }    
        else{
        $class=(int)$value[0]<0?'redMark':'greenMark';
        $value[0]=(int)$value[0]>0?'+'.$value[0]:$value[0];
        echo "<div class=\"xps\"><img src='/images/tagActivity/star.svg'><div class=$class>".($value[0])."</div>";
        echo "<a href=\"\puzzles/".$value[1]."/".$value[2]."\">".$value[3]."</a>";
        echo "<div class=\"puzzleDate\"><div>".managePostDate($value[5])."</div></div></div>";
        }
    }
    }
} 

function pruneDate($date){
    $dateTimeParts = explode(' ', $date);
    $dateOnly = $dateTimeParts[0];
    return $dateOnly;
}

 
function dateToRead($date){
    $dateTime = DateTime::createFromFormat('Y-m-d', $date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
        $m=$dateTime->format('M');
        $d=$dateTime->format('j');
        $y=$dateTime->format('Y');
        if($interval->y ==0)
        return $m.' <span id="number">'.$d."</span>";
        return $m.' <span id="number">'.$d." $y</span>";
}


function managePostDate($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 && $interval->m==0 &&$interval->y==0) { 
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