
<?php
function furnish($date){
    $dateObject = new DateTime($date);
    $M = $dateObject->format('M');
    $d=$dateObject->format('d');
    $h=$dateObject->format('G');
    $mi=$dateObject->format('i');

    $formattedDate=$M." <span id='number'>$d at $h : $mi</span>";
    return $formattedDate;
}

function differenceOfDates($visit){
    $visit = DateTime::createFromFormat('Y-m-d H:i:s', $visit);
    $today = new DateTime();
    
    $interval = $today->diff($visit);
    $daysDifference = (int)$interval->days;
    if($interval->invert)
    return -1*$daysDifference;
    else return $daysDifference;
}

function nDaysBefore($n){
    $date = new DateTime();
    $date->setTime(0, 0); 
    $date = $date->format('d-m-Y');
$dateObject = DateTime::createFromFormat('d-m-Y', $date);
$dateObject->modify('-'.$n.' days');
$m= $dateObject->format('m');
$d= $dateObject->format('d');
$y= $dateObject->format('Y');
return $y."-".$m."-".$d;
}  

function truncated($n){
    $date = new DateTime();
    $date->setTime(0, 0); 
    $date = $date->format('d-m-Y');
$dateObject = DateTime::createFromFormat('d-m-Y', $date);
$dateObject->modify('-'.$n.' days');
$m= $dateObject->format('M');
$d= $dateObject->format('d');
return $m." <span id='number'>".$d."</span>";
}

function getXpData(){
    global $username;
    global $conn;
    $getxpData="SELECT xp, xpDate from `{$username}_xp`";
    $result=$conn->execute_query($getxpData);
    $maxXp=0;
    $targetDateXP=0;
    $dayBefore=0;
    $xpGraphs=[
'0'=>'0',
'1'=>'0',
'2'=>'0',
'3'=>'0',
'4'=>'0',
'5'=>'0',
'6'=>'0'
    ];

    while($dayBefore<7){
    $targetDateXP=0;    
    $targetDate=nDaysBefore($dayBefore);  
    $getxpData="SELECT xp from `{$username}_xp` WHERE DATE(`xpDate`)='$targetDate'";

    $result=$conn->execute_query($getxpData);
    if($result->num_rows==0) {$dayBefore++; continue;}
        while($row=$result->fetch_assoc())
            $targetDateXP+=$row["xp"];
          
    $xpGraphs[($dayBefore)]=$targetDateXP;
    $dayBefore++;
    if($maxXp<$targetDateXP) $maxXp=$targetDateXP;
    }
    
    $xpGraphs = array_reverse($xpGraphs, true);
    if($maxXp!=0)
    $tempMax=$maxXp/3;
    else {$tempMax=0;$maxXp=1;}
    $maxXp=ceil($tempMax)*3;
    $step=$maxXp/3;
    echo "<div class='chart'>";
    echo "<div class='chartMark'><span id='number'>".($step*3)."</span><span id='number'>".($step*2)."</span><span id='number'>".($step*1)."</span><span id='number'>".($step*0)."</span></div>";
    foreach($xpGraphs as $day=>$thexp){
    if($maxXp!=0)    
    echo "<div class='barData'><div title = '$thexp Experience Points' class='bar' style='height:".(($thexp/$maxXp)*100)."px'></div><div>".truncated($day)."</div></div>";    
    else echo "<div class='barData'><div title = '$thexp Experience Points' class='bar' style='height:0px'></div><div>".truncated($day)."</div></div>";    
    
}
    echo "</div>";
}   

function createDate($theDate){
    $dateObject = DateTime::createFromFormat('Y-m-d H:i:s', $theDate);
    $month = $dateObject->format('M');
    $day = $dateObject->format('d'); 
    $dayMonth = $month. " <span id='number'>".$day."</span>";

    $year = $dateObject->format('Y');
    $currentYear = date('Y');
    return  ($year == $currentYear) ? $dayMonth : "$dayMonth $year"; 
}

function getTitle($name,$additionalData=""){
    global $conn;
    $getTitle="SELECT `description` FROM achievements WHERE `name`='$name'";
    $result=$conn->execute_query($getTitle);
    if($result->num_rows==0) return "";
    return ($result->fetch_assoc())["description"].$additionalData;
}

function getBadgeData(){
    global $primaryRow;
    global $username;
    global $conn;
    $bronzeBadgeNumber=$primaryRow['bronzeBadge'];
    $silverBadgeNumber=$primaryRow['silverBadge'];
    $goldBadgeNumber=$primaryRow['goldBadge'];
    if($bronzeBadgeNumber==0&&$silverBadgeNumber==0&&$goldBadgeNumber==0){
        echo "<p>You do not have any badges yet. Complete any of the Tier-1 Achievements to earn your first.</p><a href='/tour#achievements'>Go to Achievements</a>";
        return;
    }    
    
    else{
        echo "<div class='badgeDiv'>";
        echo "<div class='badgeSpan'><img src='/images/tagActivity/bronze.svg'><span id='number'>$bronzeBadgeNumber</span></div>";
        echo "<div class='badgeSpan'><img src='/images/tagActivity/silver.svg'><span id='number'>$silverBadgeNumber</span></div>";
        echo "<div class='badgeSpan'><img src='/images/tagActivity/gold.svg'><span id='number'>$goldBadgeNumber</span></div></div>";
        $fetchBadgeData="SELECT badge, achievementName FROM `{$username}_badges`";
        $result=$conn->execute_query($fetchBadgeData);
        if($result->num_rows==0)return;
        else{
            $rowCounter = 0;
            while ($row = $result->fetch_assoc()) {
                if ($rowCounter === 0) 
                $firstRow = $row;
                $lastRow = $row;
                $rowCounter++;
            }
        $firstBadgeIcon="";
        $lastBadgeIcon="";
        switch($firstRow["badge"]){
            case "1":$firstBadgeIcon="bronze"; break;
            case "2":$firstBadgeIcon="silver"; break;
            case "3":$firstBadgeIcon="gold"; break;
             default: $firstBadgeIcon="bronze";
        }    

        switch($lastRow["badge"]){
            case "1":$lastBadgeIcon="bronze"; break;
            case "2":$lastBadgeIcon="silver"; break;
            case "3":$lastBadgeIcon="gold"; break;
             default: $lastBadgeIcon="bronze";
        } 

        echo "<span class=\"activityBadges\"><span class=\"badgeWrapper\"><span class=\"badgeInfo\">Latest Badge</span> <span title='".getTitle($lastRow["achievementName"], " (".ucfirst($firstBadgeIcon)." badge)")."' class='activityAchievementName'> <img src=\"/images/tagActivity/$lastBadgeIcon.svg\"><span>".$lastRow["achievementName"]."</span></span></span>";     
        echo "<span class=\"badgeWrapper\"><span class=\"badgeInfo\">First Badge</span> <span title='".getTitle($firstRow["achievementName"], " (".ucfirst($lastBadgeIcon)." badge)")."' class='activityAchievementName'><img src=\"/images/tagActivity/$firstBadgeIcon.svg\"><span>".$firstRow["achievementName"]."</span></span></span></span>";     
        ;        
    }
        }
}

function manipulatePostData($username,$conn){
    $fetchPostdata="SELECT * from {$username}_posts";
    $result=$conn->execute_query($fetchPostdata);
    if($result->num_rows===0) return [0,0];
    $stateArrays=[];
    $questions=0;
    $answers=0;

   while ($postRow = $result->fetch_assoc()) 
    $stateArrays[] = $postRow["postState"];

    foreach ($stateArrays as $state) {
    if ($state == 1) 
        $questions++;
    elseif ($state == 0) 
        $answers++;   
}

    return [$questions,$answers];
}


$qa=manipulatePostData($username,$conn);

$reach=getReach();

function getReach(){
global $username;
global $conn;
$roughReach=0;
$reachData="SELECT `postId` FROM {$username}_posts WHERE `postState`=1";
$result=$conn->execute_query($reachData);
while($row=$result->fetch_assoc()){
    $puzzleId=$row["postId"];
    $getViewData="SELECT * FROM `puzzle_{$puzzleId}_views`";
    $getViewResult=$conn->execute_query($getViewData);
    $roughReach+=$getViewResult->num_rows;
}
return $roughReach;
}


function getQuestionsData(){
    global $username;
    global $conn;
    $getPostData = "SELECT postId FROM `{$username}_posts` WHERE `postState`=1";
    $result=$conn->execute_query($getPostData);
    
    if($result->num_rows==0){echo "<div class='centerData'>The user has not yet created any puzzle</div>"; return; }
    $list=0;  
    while($rows=$result->fetch_assoc()){
        $postId=$rows["postId"];
        if($postId=='--') continue;
        $getTagsData = "SELECT title, postDate, score, hardness, link FROM `questions` WHERE `postId` = '$postId' AND `deleted`=0 ORDER BY score DESC ";
        $nextResult=$conn->execute_query($getTagsData);
        if($nextResult->num_rows==0) continue;
        $nextRow=$nextResult->fetch_assoc();
        $score=$nextRow["score"];
        $class=$score<0?'red':'green';
        echo "<div class='postInfo'><span id='number' class=$class title='Puzzle Score'>".$score."</span><span id='number' class='hardness' title='Puzzle Hardness'>".$nextRow["hardness"]."</span><span><a href=\"/puzzles/".$postId."/".$nextRow["link"]."\">".$nextRow["title"]."</a></span><span>".furnish($nextRow["postDate"])."</span></div>";
        $list++;
        if($list>10) return;
    }
}

function getAnswersData(){
    global $username;
    global $conn;
    $getPostData = "SELECT postId FROM `{$username}_posts` WHERE `postState`=0";
    $result=$conn->execute_query($getPostData);
    
    if($result->num_rows==0){echo "<div class='centerData'>The user has not yet solved any puzzle</div>"; return; }
    $list=0;  
    while($rows=$result->fetch_assoc()){
        $postId=$rows["postId"];
        if($postId=='--') continue;
        $getTagsData = "SELECT title, postDate, score, hardness, link FROM `questions` WHERE `postId` = '$postId' AND `deleted`=0 ORDER BY score DESC ";
        $nextResult=$conn->execute_query($getTagsData);
        if($nextResult->num_rows==0) continue;
        $nextRow=$nextResult->fetch_assoc();
        $score=$nextRow["score"];
        $class=$score<0?'red':'green';
        echo "<div class='postInfo'><span id='number' class=$class title='Puzzle Score'>".$score."</span><span id='number' class='hardness' title='Puzzle Hardness'>".$nextRow["hardness"]."</span><span><a href=\"/puzzles/".$postId."/".$nextRow["link"]."\">".$nextRow["title"]."</a></span><span>".furnish($nextRow["postDate"])."</span></div>";
        $list++;
        if($list>10) return;
    }
}


function getTagUsageData(){
    global $username;
    global $conn;
    $assocArr=[];
    $tagsToSearch=[];
    $getQuestionData="SELECT postId from `{$username}_posts` where `postState`=1";
    $result=$conn->execute_query($getQuestionData);
    
    if($result->num_rows==0){echo "";return;}
    while($rows=$result->fetch_assoc()){
        $postId=$rows["postId"];
        $getTagsData = "SELECT tags FROM `questions` WHERE `postId` = '$postId' AND `deleted`=0";
        $nextResult=$conn->execute_query($getTagsData);
        if($nextResult->num_rows==0) {echo ""; return;}
        $nextRow=$nextResult->fetch_assoc();
        $theResult=explode(',',$nextRow["tags"]);
        array_push($tagsToSearch,$theResult);

    }
    $tagsToSearch=call_user_func_array('array_merge', $tagsToSearch);
    $tagsToSearch=array_unique($tagsToSearch);

    foreach($tagsToSearch as $tags){
    $getTagsData = "SELECT score FROM `questions` WHERE `tags` LIKE '%$tags%' AND `deleted`=0";
    $result=$conn->execute_query($getTagsData);
    $targetScore=0;
    while($row=$result->fetch_assoc())
        $targetScore+=$row['score'];
        $assocArr[$tags] = $targetScore;
    }
    $list=0;        
    foreach ($assocArr as $key => $value) {
        
        echo "<div class='tagsElement'><span class='tag'><a href=\"/tags#$key\">$key</a></span><span class='tagValue'><span id='number'>$value</span> score</span></div>";
        $list++;
        if($list>5) return;
    }
}


function getXPUsageData(){
    global $username;
    global $conn;

    $targetDate=nDaysBefore(7);
    $count=0;

    $getxpData="SELECT * from `{$username}_xp` WHERE xpDate >= '$targetDate'";
    $result=$conn->execute_query($getxpData);
    if($result->num_rows==0) 
        echo "<div class=\"centerData\">There is no recent activity in the last seven days.</div>";
    else{
    while($nextRow=$result->fetch_assoc()){    
    $xp=$nextRow["xp"];
    $postId=$nextRow["postId"];
    $class=$xp<0?'red':'green';
    if($postId=='--') continue;

    $fetchHardness="SELECT hardness, link, title, postDate FROM questions WHERE `postId`='$postId'";
    $nextRow=$conn->execute_query($fetchHardness)->fetch_assoc();
    if($xp>0) $xp='+'.$xp;
    
    echo "<div class='postInfo'>
    <span id='puzzleCriteria' class=$class title='Puzzle XP'><img src=\"/images/tagActivity/star.svg\"><span id=\"number\">".$xp."</span></span>
    <span id='number' class='hardness' title='Puzzle Hardness'>".$nextRow["hardness"]."</span>
    <span><a href=\"/puzzles/".$postId."/".$nextRow["link"]."\">".$nextRow["title"]."</a></span>
    <span title='Puzzle Created'>".managePostDate($nextRow["postDate"])."</span>
    </div>";
    
    $count++;
    if($count>=6) break;
    }  
}
}

function manageDataAboutGoldBadges(){
    global $primaryRow;
    global $username;
    global $conn;
$goldBadgeNumber=$primaryRow['goldBadge'];
if($goldBadgeNumber==0){
    
    echo "<img src='/images/tagActivity/gold.svg'><p>You do not have any gold badges yet. Complete any of the Tier-3 Achievements to earn your first.</p><a href='/tour#achievements'>Go to Achievements</a>";
    return;
}    
else{
    $getBadgeData="SELECT * FROM `{$username}_achievements` WHERE goldBadge=1";
    $result=$conn->execute_query($getBadgeData);
    echo "<div class='badgeTitle'><img src='/images/tagActivity/gold.svg'><span><span id='number'>$goldBadgeNumber</span><br>gold badges</span></div>";
    while($row=$result->fetch_assoc()){
        echo "<div class='badgeList'><span title='".getTitle($row["achievementName"])."' class='achievementName'><img src='/images/tagActivity/gold.svg'>{$row["achievementName"]}</span>
        <span class='date'>".createDate($row["goldBadgeDate"])."</span>
        </div>";
    }
}
}
function manageDataAboutSilverBadges(){
    global $primaryRow;
    global $username;
    global $conn;
    $silverBadgeNumber=$primaryRow['silverBadge'];
    if($silverBadgeNumber==0){
        echo "<img src='/images/tagActivity/silver.svg'><p>You do not have any silver badges yet. Complete any of the Tier-2 Achievements to earn your first.</p><a href='/tour#achievements'>Go to Achievements</a>";
        return;
    }    
    else{
    echo "<div class='badgeTitle'><img src='/images/tagActivity/silver.svg'><span><span id='number'>$silverBadgeNumber</span><br>silver badges</span></div>";
    $getBadgeData="SELECT * FROM `{$username}_achievements` WHERE silverBadge=1";
    $result=$conn->execute_query($getBadgeData);
    while($row=$result->fetch_assoc()){
        echo "<div class='badgeList'><span title='".getTitle($row["achievementName"])."' class='achievementName'><img src='/images/tagActivity/silver.svg'>{$row["achievementName"]}</span>
        <span class='date'>".createDate($row["silverBadgeDate"])."</span>
        </div>";
    }
    }


}
function manageDataAboutBronzeBadges(){
    global $primaryRow;
    global $username;
    global $conn;
    $bronzeBadgeNumber=$primaryRow['bronzeBadge'];
    if($bronzeBadgeNumber==0){
        echo "<img src='/images/tagActivity/bronze.svg'><p>You do not have any bronze badges yet. Complete any of the Tier-1 Achievements to earn your first.</p><a href='/tour#achievements'>Go to Achievements</a>";
        return;
    }    
    else{
        $getBadgeData="SELECT * FROM `{$username}_achievements` WHERE bronzeBadge=1";
        $result=$conn->execute_query($getBadgeData);
        echo "<div class='badgeTitle'><img src='/images/tagActivity/bronze.svg'><span><span id='number'>$bronzeBadgeNumber</span><br>bronze badges</span></div>";
    
        while($row=$result->fetch_assoc()){
            echo "<div class='badgeList'><span title='".getTitle($row["achievementName"])."' class='achievementName'><img src='/images/tagActivity/bronze.svg'>{$row["achievementName"]}</span>
            <span class='date'>".createDate($row["bronzeBadgeDate"])."</span>
            </div>";
        }
    }

}



function getVoteData(){
    global $username;
    global $conn;
    $getPostData = "SELECT voteDate FROM `{$username}_votes` WHERE `vote`=1";
    $result=$conn->execute_query($getPostData);
    
    if($result->num_rows==0){echo "<div class='centerData'>The user has not casted any vote till today</div>"; return; }
    $votes=$result->num_rows;
    $dates=[];
    $voteToday=0;
    $voteLastWeek=0;
    $voteLastMonth=0;
    while($rows=$result->fetch_assoc())
    array_push($dates,$rows["voteDate"]);
    
    foreach($dates as $date){
        if(differenceOfDates($date)==0)$voteToday++;
        if(differenceOfDates($date)>=0&&differenceOfDates($date)<=7) $voteLastWeek++;
        if(differenceOfDates($date)>7&&differenceOfDates($date)<30) $voteLastMonth++;
    }
    echo "<div><span id='number'><h2>$votes</h2></span>Upvotes</div>";
    echo "<div><span id='number'><h2>$voteToday</h2></span>Today</div>";
    echo "<div><span id='number'><h2>$voteLastWeek</h2></span>This Week</div>";
    echo "<div><span id='number'><h2>$voteLastMonth</h2></span>This Month</div>";
}

function getBountiesData(){
    global $username;
    global $conn;
    $getPostData = "SELECT postId, xp, bountyEnd FROM `{$username}_bounties`";
    $result=$conn->execute_query($getPostData);
    
    if($result->num_rows==0){echo "<div class='centerData'>The user has not set any bounty till today</div>"; return; }
    $list=0;  
    while($rows=$result->fetch_assoc()){
        $postId=$rows["postId"];
        if($postId=='--') continue;
        $getTagsData = "SELECT title, hardness, link FROM `questions` WHERE `postId` = '$postId' AND `deleted` !=1";
        $nextResult=$conn->execute_query($getTagsData);
        if($nextResult->num_rows==0) continue;
        $nextRow=$nextResult->fetch_assoc();
        $class=differenceOfDates($rows["bountyEnd"]);
        $class=$class<0?"":"<span class='activeBounty' title='$class The Bounty is Still Active'>active</span>";
        echo "<div class='postInfo'>".$class."<span id='number' class='hardness' title='Puzzle Hardness'>".$nextRow["hardness"]."</span><span><a href='/puzzles/".$postId."/".$nextRow["link"]."'>".$nextRow["title"]."</a></span><span title='Expiry Date of Bounty' class='bountyExpire'>".furnish($rows["bountyEnd"])."</span></div>";
        $list++;
        if($list>10) return;
    }
}

?>


<!DOCTYPE html><html lang="en"><head> <title><?php echo $primaryRow["name"];?> | Profile | Fun with Passwords</title> <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Create an account if you do not have one or sign in."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="/logo.svg" type="image/svg+xml">
</head>
<link rel="stylesheet" href="/users/user.css">
<link rel="stylesheet" href="/users/userActivity.css">
<link rel="stylesheet" href="/rightHeaderProfile.css">
<script src="/users/userOverall.js" defer></script>
<script src="/rightHeaderProfile.js" defer></script>
<body>

<?php
if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents($grandParent."/documents/cookie-text.txt");?>
<header>
<div class='leftHeader'>
    <a href="https://funwithpasswords.com">
    <div class='headerImages'>
    <img src="/logo.svg" class="logo-svg">
    <img src="/header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'><?php require "lookForMessages.php";?></div>
</header>

<div class="bunchOfSections">
<div class="leftSection">
<div class="leftSectionNavigationBar">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <p></p>
    <a href="https://funwithpasswords.com"><div class='leftLinks'><span><svg viewBox="0 0 576 512" width="15px"><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg></span><span>Home</span></div></a>
    <a href="/create-a-puzzle"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M192 104.8c0-9.2-5.8-17.3-13.2-22.8C167.2 73.3 160 61.3 160 48c0-26.5 28.7-48 64-48s64 21.5 64 48c0 13.3-7.2 25.3-18.8 34c-7.4 5.5-13.2 13.6-13.2 22.8c0 12.8 10.4 23.2 23.2 23.2l56.8 0c26.5 0 48 21.5 48 48l0 56.8c0 12.8 10.4 23.2 23.2 23.2c9.2 0 17.3-5.8 22.8-13.2c8.7-11.6 20.7-18.8 34-18.8c26.5 0 48 28.7 48 64s-21.5 64-48 64c-13.3 0-25.3-7.2-34-18.8c-5.5-7.4-13.6-13.2-22.8-13.2c-12.8 0-23.2 10.4-23.2 23.2L384 464c0 26.5-21.5 48-48 48l-56.8 0c-12.8 0-23.2-10.4-23.2-23.2c0-9.2 5.8-17.3 13.2-22.8c11.6-8.7 18.8-20.7 18.8-34c0-26.5-28.7-48-64-48s-64 21.5-64 48c0 13.3 7.2 25.3 18.8 34c7.4 5.5 13.2 13.6 13.2 22.8c0 12.8-10.4 23.2-23.2 23.2L48 512c-26.5 0-48-21.5-48-48L0 343.2C0 330.4 10.4 320 23.2 320c9.2 0 17.3 5.8 22.8 13.2C54.7 344.8 66.7 352 80 352c26.5 0 48-28.7 48-64s-21.5-64-48-64c-13.3 0-25.3 7.2-34 18.8C40.5 250.2 32.4 256 23.2 256C10.4 256 0 245.6 0 232.8L0 176c0-26.5 21.5-48 48-48l120.8 0c12.8 0 23.2-10.4 23.2-23.2z"/></svg></span><span>Create a Puzzle</span></div></a>
    <a href="/solve-puzzles"><div class='leftLinks'><span><svg viewBox="0 0 384 512" width="13px"><path d="M297.2 248.9C311.6 228.3 320 203.2 320 176c0-70.7-57.3-128-128-128S64 105.3 64 176c0 27.2 8.4 52.3 22.8 72.9c3.7 5.3 8.1 11.3 12.8 17.7c0 0 0 0 0 0c12.9 17.7 28.3 38.9 39.8 59.8c10.4 19 15.7 38.8 18.3 57.5L109 384c-2.2-12-5.9-23.7-11.8-34.5c-9.9-18-22.2-34.9-34.5-51.8c0 0 0 0 0 0s0 0 0 0c-5.2-7.1-10.4-14.2-15.4-21.4C27.6 247.9 16 213.3 16 176C16 78.8 94.8 0 192 0s176 78.8 176 176c0 37.3-11.6 71.9-31.4 100.3c-5 7.2-10.2 14.3-15.4 21.4c0 0 0 0 0 0s0 0 0 0c-12.3 16.8-24.6 33.7-34.5 51.8c-5.9 10.8-9.6 22.5-11.8 34.5l-48.6 0c2.6-18.7 7.9-38.6 18.3-57.5c11.5-20.9 26.9-42.1 39.8-59.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0c4.7-6.4 9-12.4 12.7-17.7zM192 128c-26.5 0-48 21.5-48 48c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16s-7.2 16-16 16zm0 384c-44.2 0-80-35.8-80-80l0-16 160 0 0 16c0 44.2-35.8 80-80 80z"/></svg></span><span>Solve Puzzles</span></div></a>
<hr style="border: solid 0.5px black">
    <a href="/tour"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z"/></svg></span><span>Tour</span></div></a>
    <a href="/users" id="active"><div class='leftLinks'><span><svg viewBox="0 0 640 512" width="15px"><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/></svg></span><span> Users</a></div>
    <a href="/tags"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5L0 80C0 53.5 21.5 32 48 32l149.5 0c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg></span><span>Tags</span></div></a></div>
</div>
<div class='leftSectionBtn'>
<img src="/right_arrow.svg" width="20px">
</div>

<div class="middleSection">
    <div class="middleSectionContent">
    <?php if($ban==1) echo "<div class='banDiv'>The User has been suspended for suspicius activites that violates our terms and conditions. The suspension ends at <b>".furnishDate($banEnd)."</b>.";
    if($access==1&&$ban==1) echo "You can look into the notice <a href='/notices/$username/$banUrl'>here</a>.";
    echo "</div>";
    ?>
    <div class="topContent">
            <div><img src="/images/profile/<?php echo $additionalRow['image'];?>"></div>
            <div>
    <h2><?php echo $primaryRow["name"];?></h2>
    <div class='horizontalInfo'>
    <div><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" height="18px"><path d="M86.4 5.5L61.8 47.6C58 54.1 56 61.6 56 69.2L56 72c0 22.1 17.9 40 40 40s40-17.9 40-40l0-2.8c0-7.6-2-15-5.8-21.6L105.6 5.5C103.6 2.1 100 0 96 0s-7.6 2.1-9.6 5.5zm128 0L189.8 47.6c-3.8 6.5-5.8 14-5.8 21.6l0 2.8c0 22.1 17.9 40 40 40s40-17.9 40-40l0-2.8c0-7.6-2-15-5.8-21.6L233.6 5.5C231.6 2.1 228 0 224 0s-7.6 2.1-9.6 5.5zM317.8 47.6c-3.8 6.5-5.8 14-5.8 21.6l0 2.8c0 22.1 17.9 40 40 40s40-17.9 40-40l0-2.8c0-7.6-2-15-5.8-21.6L361.6 5.5C359.6 2.1 356 0 352 0s-7.6 2.1-9.6 5.5L317.8 47.6zM128 176c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 48c-35.3 0-64 28.7-64 64l0 71c8.3 5.2 18.1 9 28.8 9c13.5 0 27.2-6.1 38.4-13.4c5.4-3.5 9.9-7.1 13-9.7c1.5-1.3 2.7-2.4 3.5-3.1c.4-.4 .7-.6 .8-.8l.1-.1s0 0 0 0s0 0 0 0s0 0 0 0s0 0 0 0c3.1-3.2 7.4-4.9 11.9-4.8s8.6 2.1 11.6 5.4c0 0 0 0 0 0s0 0 0 0l.1 .1c.1 .1 .4 .4 .7 .7c.7 .7 1.7 1.7 3.1 3c2.8 2.6 6.8 6.1 11.8 9.5c10.2 7.1 23 13.1 36.3 13.1s26.1-6 36.3-13.1c5-3.5 9-6.9 11.8-9.5c1.4-1.3 2.4-2.3 3.1-3c.3-.3 .6-.6 .7-.7l.1-.1c3-3.5 7.4-5.4 12-5.4s9 2 12 5.4l.1 .1c.1 .1 .4 .4 .7 .7c.7 .7 1.7 1.7 3.1 3c2.8 2.6 6.8 6.1 11.8 9.5c10.2 7.1 23 13.1 36.3 13.1s26.1-6 36.3-13.1c5-3.5 9-6.9 11.8-9.5c1.4-1.3 2.4-2.3 3.1-3c.3-.3 .6-.6 .7-.7l.1-.1c2.9-3.4 7.1-5.3 11.6-5.4s8.7 1.6 11.9 4.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0l.1 .1c.2 .2 .4 .4 .8 .8c.8 .7 1.9 1.8 3.5 3.1c3.1 2.6 7.5 6.2 13 9.7c11.2 7.3 24.9 13.4 38.4 13.4c10.7 0 20.5-3.9 28.8-9l0-71c0-35.3-28.7-64-64-64l0-48c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 48-64 0 0-48c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 48-64 0 0-48zM448 394.6c-8.5 3.3-18.2 5.4-28.8 5.4c-22.5 0-42.4-9.9-55.8-18.6c-4.1-2.7-7.8-5.4-10.9-7.8c-2.8 2.4-6.1 5-9.8 7.5C329.8 390 310.6 400 288 400s-41.8-10-54.6-18.9c-3.5-2.4-6.7-4.9-9.4-7.2c-2.7 2.3-5.9 4.7-9.4 7.2C201.8 390 182.6 400 160 400s-41.8-10-54.6-18.9c-3.7-2.6-7-5.2-9.8-7.5c-3.1 2.4-6.8 5.1-10.9 7.8C71.2 390.1 51.3 400 28.8 400c-10.6 0-20.3-2.2-28.8-5.4L0 480c0 17.7 14.3 32 32 32l384 0c17.7 0 32-14.3 32-32l0-85.4z"/></svg>Member <?php echo getAge($additionalRow["accountCreate"]);?></div>
    <div><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" height="18px"><path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg>Last Seen <?php echo getDateStudy($primaryRow["visitDate"]);?></div>
    <div><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" height="18px"><path d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z"/></svg><span>Visited <span id='number'><?php echo $primaryRow["totalVisits"];?></span> days, <span id='number'><?php echo $primaryRow["consecutiveVisits"];?></span> consecutive</span></div>
</div>
</div><div>
<?php if($access==1) echo '<a href="/users/edit/'.$userid.'"><svg viewBox="0 0 640 512" width="15px"><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l293.1 0c-3.1-8.8-3.7-18.4-1.4-27.8l15-60.1c2.8-11.3 8.6-21.5 16.8-29.7l40.3-40.3c-32.1-31-75.7-50.1-123.9-50.1l-91.4 0zm435.5-68.3c-15.6-15.6-40.9-15.6-56.6 0l-29.4 29.4 71 71 29.4-29.4c15.6-15.6 15.6-40.9 0-56.6l-14.4-14.4zM375.9 417c-4.1 4.1-7 9.2-8.4 14.9l-15 60.1c-1.4 5.5 .2 11.2 4.2 15.2s9.7 5.6 15.2 4.2l60.1-15c5.6-1.4 10.8-4.3 14.9-8.4L576.1 358.7l-71-71L375.9 417z"/></svg>Edit Profile</a>';?>
<?php if($visitorUsername!="") echo '<button class="logOut">Log Out</button>';?></div>
</div>
<div class='profileNavigations'>
<a href="<?php
    $pageName=$additionalRow["pageName"];
    $completePageLink='/users/'.$userid.'/'.$pageName;
    echo $completePageLink.'?tab=profile';?>"> <svg viewBox="0 0 448 512" width="12px"><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/></svg> Profile</a>
<a class="active" href="<?php echo $completePageLink.'?tab=activity';?>"><svg viewBox="0 0 512 512" width="15px"><path d="M64 64c0-17.7-14.3-32-32-32S0 46.3 0 64L0 400c0 44.2 35.8 80 80 80l400 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L80 416c-8.8 0-16-7.2-16-16L64 64zm406.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L320 210.7l-57.4-57.4c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L240 221.3l57.4 57.4c12.5 12.5 32.8 12.5 45.3 0l128-128z"/></svg>Activity</a>
<?php if($access==1||$securityData[1]==1) echo "<a href='".$completePageLink."?tab=saves'><svg viewBox='0 0 448 512' width='14px'><path d='M48 96l0 320c0 8.8 7.2 16 16 16l320 0c8.8 0 16-7.2 16-16l0-245.5c0-4.2-1.7-8.3-4.7-11.3l33.9-33.9c12 12 18.7 28.3 18.7 45.3L448 416c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96C0 60.7 28.7 32 64 32l245.5 0c17 0 33.3 6.7 45.3 18.7l74.5 74.5-33.9 33.9L320.8 84.7c-.3-.3-.5-.5-.8-.8L320 184c0 13.3-10.7 24-24 24l-192 0c-13.3 0-24-10.7-24-24L80 80 64 80c-8.8 0-16 7.2-16 16zm80-16l0 80 144 0 0-80L128 80zm32 240a64 64 0 1 1 128 0 64 64 0 1 1 -128 0z'/></svg>Saves</a>";?>
<?php if($access) echo "<a href='".$completePageLink."?tab=settings'><svg viewBox='0 0 512 512' width='15px'><path d='M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z'/></svg>Settings</a>";?>
<a href="<?php echo $completePageLink.'?tab=notifications';?>">
<svg viewBox="0 0 512 512" width="15px"><path d="M160 368c26.5 0 48 21.5 48 48l0 16 72.5-54.4c8.3-6.2 18.4-9.6 28.8-9.6L448 368c8.8 0 16-7.2 16-16l0-288c0-8.8-7.2-16-16-16L64 48c-8.8 0-16 7.2-16 16l0 288c0 8.8 7.2 16 16 16l96 0zm48 124l-.2 .2-5.1 3.8-17.1 12.8c-4.8 3.6-11.3 4.2-16.8 1.5s-8.8-8.2-8.8-14.3l0-21.3 0-6.4 0-.3 0-4 0-48-48 0-48 0c-35.3 0-64-28.7-64-64L0 64C0 28.7 28.7 0 64 0L448 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64l-138.7 0L208 492z"/></svg>Notifications</a>
<a href="<?php echo $completePageLink.'?tab=privileges';?>">
<svg viewBox="0 0 448 512" width="14px"><path d="M246.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L224 109.3 361.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160zm160 352l-160-160c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L224 301.3 361.4 438.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3z"/></svg>Privileges</a>
</div>

<div class="profileSubjects">
<div class="profileRightLinks">
<a class="active" href="<?php echo $completePageLink."?tab=activity&data=summary"?>">Summary</a>
<a href="<?php echo $completePageLink."?tab=activity&data=puzzles"?>">Puzzles</a>
<a href="<?php echo $completePageLink."?tab=activity&data=solves"?>">Solves</a>
<?php if($access==1||$securityData[2]==1)
echo "<a href='".$completePageLink."?tab=activity&data=following'>Following</a>";?>
<a href="<?php echo $completePageLink."?tab=activity&data=badges"?>">Badges</a>
<a href="<?php echo $completePageLink."?tab=activity&data=achievements"?>">Achievements</a>
<a href="<?php echo $completePageLink."?tab=activity&data=bounties"?>">Bounties</a>
<?php if($access==1||$securityData[0]==1)
echo "<a href='".$completePageLink."?tab=activity&data=votes'>Votes</a>";?>
<a href="<?php echo $completePageLink."?tab=activity&data=tags"?>">Tags</a>
<a href="<?php echo $completePageLink."?tab=activity&data=xp"?>">Experience Points</a>
<?php if($access==1)
echo "<a href=\"".$completePageLink."?tab=activity&data=comments\">Comments</a>";
?>
</div>

<div class="profileLeft">
<h2>Summary</h2>
<div class="activityTop">
<div class="xp">
<h3>Experience Points</h3>
<div class="xpFlex">
<span id='number'><?php echo number_format($additionalRow["xp"])?></span>
<img src="/images/tagActivity/star.svg">
</div>
<div class="xpGraph">
<h4>Timeline [Graphed Last Seven Days]</h4>
<?php getXpData();?>
</div>
</div>
<div class="badge">
<h3>Badges</h3>
<?php getBadgeData();?>
</div>

<div class="contributeData">
<h3>Contribution</h3>
<div class='contributionWrapper'>
<p><span id='number'><?php echo number_format($additionalRow["xp"]);?></span><br>Experience Points </p>
<p><span id='number'><?php echo $reach?></span><br>People Reach</p>
<p><span id='number'><?php echo $qa[0]?></span><br>Puzzles Created</p>
<p><span id='number'><?php echo $qa[1]?></span><br>Puzzles Solved</p>
</div>
</div>
</div>
<h2>Puzzles Activities</h2>
<div class="postDivs">
<div class="postWrapper">
<div class="postTitle">    
<h2>Puzzles Created</h2>
<div class="postButtons">
<span class="activeButton">Score</span>
<span>Hardness</span>
<span>Newest</span>
<span>Views</span>
</div>
</div>
<div class="postContents">
<?php getQuestionsData()?>
</div>
</div>

<div class="postWrapper">
<div class="postTitle">  
<h2>Puzzles Solved</h2>
<div class="postButtons">
<span class="activeButton">Score</span>
<span>Hardness</span>
<span>Newest</span>
<span>Views</span>
</div>
</div>
<div class="postContents">
<?php getAnswersData()?>
</div>
</div>

</div>
<div class="postDivs">
<div class="postWrapper">
<div class="postTitle"><h2>Tags</h2>
<a href="<?php echo $completePageLink."?tab=activity&data=tags"?>">View All Tags</a>
</div>
<div class='tagsData'>
<?php echo getTagUsageData();?>
</div></div>


<div class="postWrapper">
<div class="postTitle"><h2>Experience Points</h2>
<a href="<?php echo $completePageLink."?tab=activity&data=xp"?>">View All XP Data</a>
</div>
<div class='tagsData'>
<?php echo getXPUsageData();?>
</div></div></div>
<h2>Badges</h2>

<div class="badgeInfo">
<div class="gold"><?php manageDataAboutGoldBadges();?></div>
<div class="silver"><?php manageDataAboutSilverBadges();?></div>
<div class="bronze"><?php manageDataAboutBronzeBadges();?></div>
</div>


<div class='profileTitle'><h2>Votes</h2><div><a href="<?php echo $completePageLink."?tab=activity&data=votes"?>">View All Votes</a></div></div>
<div class="voteLists">
<?php
echo getVoteData();
?>    
</div>

<div class='profileTitle'><h2>Bounties</h2><div><a href="<?php echo $completePageLink."?tab=activity&data=bounties"?>">View All Bounties</a></div></div>
<div class="postLists">
<?php
echo getBountiesData();
?>
</div>


</div></div></div></div></div>
<?php
echo file_get_contents($grandParent."documents/footer.txt");
echo file_get_contents($grandParent."documents/bottom-style.txt");
?>
</body>

<style>
@media (max-width: 800px){
    .profileNavigations{
        margin: 20px 40px;
        display: grid;
        grid-template-columns: 3fr 3fr 3fr;
        grid-template-rows: 2fr 2fr;
    }
}

@media (max-width: 420px){
    .profileNavigations{
        grid-template-columns: 3f 3fr;
        margin: 20px 0;
    }
}
    
@media (max-width:360px){
    .profileNavigations{
        display: flex!important;
        flex-direction: column!important;
    }
    
    .headerBadges{
        display: none!important;
    }
} 
@media (max-width:376px){
    .postWrapper{
        min-width: 100%;
    }
}

@media (max-width:304px){
    .badgeDiv{
        flex-direction: column;
    }
    .activityTop>div{
        min-width: auto;
    }
}


#puzzleCriteria{
    display: flex;
    gap:5px;
    justify-content: center;
}
#puzzleCriteria img{
    width: 15px;
    position: relative;
    display: flex;
    top: 1px;
}

@media (max-width:1220px){
.leftSectionNavigationBar{
    margin-left: 0px;
}

.middleSection{
    max-width: 90%;
}
}

@media (min-width:1080px){
    .closeBtn{
        display: none!important;
    }
}
@media (max-width: 1160px) {
    .leftSection{
    bottom: 0vh;
    top: 50px;
    overflow-y: auto;
    z-index: 9;
    position: fixed;
    padding: 0;
    width: 0px;
    transition: width 0.5s ease;
    background: white;
    }
    .middleSection{
        max-width: 95%;
        margin: 0 auto 45px auto;
    }
    .leftSectionBtn img{
        display: inline;
        position: fixed;
    }
    .leftSectionNavigationBar{
    position: static;
    width: 250px;
    margin-left: 0px;
}
}

@media (max-width: 520px){
.profileSubjects{
    flex-direction: column;
}
.profileRightLinks{
    top: 53px;
    background: white;
    display: flex;
    max-width: 100%;
    gap: 20px;
    overflow-x: auto;
    display: flex;
    align-items: center;
}
.wrapper{
    width: 95%;
    max-width: 400px;
    margin: auto;
}
.horizontalInfo{
    gap: 8px;
    flex-direction: column;
}
}

@media (max-width: 890px){
.horizontalInfo{
    gap: 8px;
    flex-direction: column;
}
}
@media(max-width:860px){
    .badgeInfo{
    flex-direction: column;
}
}

@media (max-width:610px){
.header-svg{
    display: none;
}
.leftHeader{margin-left: 5%;}
}
@media (max-width:525px){
    .profileNavigations{
    margin: 20px 0;
    }
}
@media (max-width:470px){
    .profileNavigations{
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr; 
    gap: 10px;
    }
}
</style>
</html>
