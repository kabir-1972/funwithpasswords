<?php
$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$start=isset($_POST["start"])?$_POST["start"]:"";
$type=isset($_POST["type"])?$_POST["type"]:"";
if($start==''||$type=='') return;


$parent=dirname(dirname(getcwd())).'/';
$son=(dirname(getcwd())).'/';
require file_exists($parent.'dbconnect.php')?$parent.'dbconnect.php':$son.'dbconnect.php';

$i=0;
$perPage=20;
$startLimit=$perPage*(int)($start)-1;
$start=$perPage*($start-1);

if($type=='a'){
$getPostData = "SELECT * FROM `{$username}_notifications` WHERE `type`=1 OR `type`=2 OR `type`=3";
$achievementRowResult=$conn->execute_query($getPostData);


if($achievementRowResult->num_rows==0){echo "<div class='centerData'>The user has not yet received any notifications</div>"; return; }
while($achievementRow=$achievementRowResult->fetch_assoc()){
    if($i<$start) {$i++; continue; } 
    $requiredPostId=$achievementRow["postId"];
    if($requiredPostId=='--'){
        $title=$achievementRow["type"]=='1'?"New Achievement Completed":($achievementRow["type"]=='2'?"Experience Points Awarded":"New Previlege Unlocked");
        $paragraph=$achievementRow["type"]=='1'?"You just completed the Achievement":($achievementRow["type"]=='2'?"You have been awarded experience points for your hard work":"You just got a new previlege");
        echo"
        <div class=\"messages\">
        <div class=\"messageTitle\">
        <i class=\"fa-regular fa-star\"></i><h5".($achievementRow["seen"]?" id='read'":"").">$title</h5><p>".managePostDate($achievementRow["date"])."</p></div>
        <div class=\"messageBody\">
        <p>$paragraph: ".$achievementRow["notificationString"]."</p></div></div>";  
    }
    else{
    $title=$achievementRow["type"]=='1'?"New Achievement Completed":($achievementRow["type"]=='2'?"Experience Points Awarded":"New Previlege Unlocked");
    $paragraph=$achievementRow["type"]=='1'?"You just completed the Achievement":($achievementRow["type"]=='2'?"You have been awarded experience points for your hard work":"You just got a new previlege");
    
    $getPostDetails="SELECT title, link FROM questions WHERE `postId`=$requiredPostId";
    $postDetails=$conn->execute_query($getPostDetails)->fetch_assoc();

    echo "<div class=\"messages\">
        <div class=\"messageTitle\">
        <i class=\"fa-regular fa-star\"></i><h5".($achievementRow["seen"]?" id='read'":"").">$title</h5><p>".managePostDate($achievementRow["date"])."</p></div>
        <div class=\"messageBody\">
        <a href=\"/puzzles/".$requiredPostId."/".$postDetails["link"]."\"><h4>".$postDetails["title"]."</h4></a>
        <p>$paragraph: ".$achievementRow["notificationString"]."</p></div></div>";  
    }
    $i++;
if($i>=($startLimit+1)) break; 
}
}
else{
    $getPostData = "SELECT * FROM `{$username}_notifications` WHERE `type`=0 OR `type`=-1 OR `type`=-2";
    $achievementRowResult=$conn->execute_query($getPostData);
    
    if($achievementRowResult->num_rows==0){echo "<div class='centerData'>The user has not yet received any notifications</div>"; return; }
    while($achievementRow=$achievementRowResult->fetch_assoc()){
        if($i<$start) {$i++; continue; } 
        $requiredPostId=$achievementRow["postId"];
        if($requiredPostId=="--")
        continue;
        $getPostDetails="SELECT title, link FROM questions WHERE `postId`=$requiredPostId";
        $postDetails=$conn->execute_query($getPostDetails)->fetch_assoc();
        $notificationType=$achievementRow["type"];
        if($notificationType==-1)
        $cmntTitle="Someone mentioned you in the puzzle: ";
        else if($notificationType==-2)
        $cmntTitle="Your puzzle has received someone's comment: ";
        else $cmntTitle="";
        echo"
            <div class=\"messages\">
            <div class=\"messageTitle\">
            <span><svg viewBox=\"0 0 512 512\" width=\"15px\"><path d=\"M168.2 384.9c-15-5.4-31.7-3.1-44.6 6.4c-8.2 6-22.3 14.8-39.4 22.7c5.6-14.7 9.9-31.3 11.3-49.4c1-12.9-3.3-25.7-11.8-35.5C60.4 302.8 48 272 48 240c0-79.5 83.3-160 208-160s208 80.5 208 160s-83.3 160-208 160c-31.6 0-61.3-5.5-87.8-15.1zM26.3 423.8c-1.6 2.7-3.3 5.4-5.1 8.1l-.3 .5c-1.6 2.3-3.2 4.6-4.8 6.9c-3.5 4.7-7.3 9.3-11.3 13.5c-4.6 4.6-5.9 11.4-3.4 17.4c2.5 6 8.3 9.9 14.8 9.9c5.1 0 10.2-.3 15.3-.8l.7-.1c4.4-.5 8.8-1.1 13.2-1.9c.8-.1 1.6-.3 2.4-.5c17.8-3.5 34.9-9.5 50.1-16.1c22.9-10 42.4-21.9 54.3-30.6c31.8 11.5 67 17.9 104.1 17.9c141.4 0 256-93.1 256-208S397.4 32 256 32S0 125.1 0 240c0 45.1 17.7 86.8 47.7 120.9c-1.9 24.5-11.4 46.3-21.4 62.9zM144 272a32 32 0 1 0 0-64 32 32 0 1 0 0 64zm144-32a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm80 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z\" /></svg></span><h5 ".($achievementRow["seen"]?"<id='read'":"").">comment</h5><p>".managePostDate($achievementRow["date"])."</p></div>
            <div class=\"messageBody\">
            <a href=\"\puzzles/".$requiredPostId."/".$postDetails["link"]."\"><h4>".$postDetails["title"]."</h4></a>
            <p>$cmntTitle".(strlen($achievementRow["notificationString"])>135?substr($achievementRow["notificationString"], 0, 135).'...':$achievementRow["notificationString"])."</p></div></div>";
        $i++;
    if($i>=($startLimit+1)) break; 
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