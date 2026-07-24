<?php
$data = [];
$values = [];

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$parent=dirname(dirname(getcwd()));
$son=dirname(getcwd()).'/';
$parent=$parent.'/';
if(file_exists($parent."dbconnect.php"))
require $parent."dbconnect.php";
else require $son."dbconnect.php";

$tier=isset($_POST["tier"])?(int)$_POST["tier"]:0;
if($tier==""||$tier==0)  file_exists($parent."achievements1.php")?require $parent."achievements1.php": require $son."achievements1.php";
else if($tier==1) file_exists($parent."achievements2.php")?require $parent."achievements2.php": require $son."achievements2.php";
else if($tier==2) file_exists($parent."achievements3.php")?require $parent."achievements3.php": require $son."achievements3.php";
else return;

foreach ($data as $innerArray) {
    $getAchievements="SELECT * from {$username}_achievements WHERE `tier`=$tier AND `achievementName`='$innerArray[0]'";
    $result=$conn->execute_query($getAchievements)->fetch_assoc();
    $maxBadge=$result["bronzeBadge"]==0?"0":($result["silverBadge"]==0?"bronze":($result["goldBadge"]==0?"silver":"gold"));
    $showBadges=1;
    $selectTarget=$result["target1"];
    $target=$result["fill"];
    switch($maxBadge){
        case "bronze": $selectTarget=$result["target2"];break;
        case "silver": $showBadges=2; $selectTarget=$result["target3"];break;
        case "gold": $showBadges=3;$selectTarget=$result["target3"];break;
    }
    $badgeList="";

    if($maxBadge=="bronze")
    $badgeList="
    <div class='awardedBadges'>
    <div class='eachBadge'><img src='/images/tagActivity/bronze.svg'><span>Awarded at ".managePostDateForThisPage($result["bronzeBadgeDate"])."</span></div>
    </div>
    ";
    else if($maxBadge=="silver")
    $badgeList="
    <div class='awardedBadges'>
    <div class='eachBadge'><img src='/images/tagActivity/bronze.svg'><span>Awarded at ".managePostDateForThisPage($result["bronzeBadgeDate"])."</span></div>
    <div class='eachBadge'><img src='/images/tagActivity/silver.svg'><span>Awarded at ".managePostDateForThisPage($result["silverBadgeDate"])."</span></div>
    </div>
    ";
    else if($maxBadge=="gold")
    $badgeList="
    <div class='awardedBadges'>
    <div class='eachBadge'><img src='/images/tagActivity/bronze.svg'><span>Awarded at ".managePostDateForThisPage($result["bronzeBadgeDate"])."</span></div>
    <div class='eachBadge'><img src='/images/tagActivity/silver.svg'><span>Awarded at ".managePostDateForThisPage($result["silverBadgeDate"])."</span></div>
    <div class='eachBadge'><img src='/images/tagActivity/gold.svg'><span>Awarded at ".managePostDateForThisPage($result["goldBadgeDate"])."</span></div>
    </div>
    ";
    echo "<div class='achieveContent'>
    <div class='theAchivementTitle'>
    <p class='achieveTitleName'>$innerArray[0]</p>
    $badgeList
    </div>
    <hr><div class='achieveBody'>
    <div><p>{$innerArray[1][0]}</p>
    <div class='activity'>
        <p class='statistics'>$target/$selectTarget</p>
        <div class='bar-container'>
            <div class='bar-fill' style='width:".(($target/$selectTarget)*100<=100?($target/$selectTarget)*100:100)."%'></div>
        </div>
    </div>
    </div>
    <div><div class='badgesList'>
    <div class='badgeInfo'><span><img src='/images/tagActivity/bronze.svg'></span><span>{$innerArray[1][1]}</span></div>
    <div class='badgeInfo'><span><img src='/images/tagActivity/silver.svg'></span><span>{$innerArray[1][2]}</span></div>
    <div class='badgeInfo'><span><img src='/images/tagActivity/gold.svg'></span><span>{$innerArray[1][3]}</span></div>
    </div></div>
    <div><img src='/images/tagActivity/achieveIcon.svg'></div></div>
    </div>";
}



function managePostDateForThisPage($date){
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