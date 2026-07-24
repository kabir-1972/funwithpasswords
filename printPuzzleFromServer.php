<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

//Find Mode For Video Capturing

$mode=isset($_GET["mode"])?$_GET["mode"]:"";

$folderPath=$_SERVER["PHP_SELF"];
$puzzleId=explode('/',$folderPath);
$puzzleId=$puzzleId[count($puzzleId)-2];

$parent=dirname(dirname(getcwd()));

require $parent."/dbconnect.php";
require $parent."/checkCompletedAchievements.php";

$username="";

$puzzleCreator;

$userlogin=checkForLogin();
$access=checkForAccess();
checkIfDeleted();

checkForVisit();

findPuzzleCreator();

function findPuzzleCreator(){
    global $conn;
    global $puzzleId;
    global $puzzleCreator;

    $getThePuzzleData="SELECT * FROM `questions` WHERE `postId`=?";
    $thePuzzleData=$conn->execute_query($getThePuzzleData,[$puzzleId]);
    if($thePuzzleData->num_rows==0)
        exit();
    else
        $puzzleCreator=$thePuzzleData->fetch_assoc()["userid"];
     
}
function profileDifferenceOfDates($visit){
    $visit = DateTime::createFromFormat('d-m-Y', $visit);
    $today = new DateTime();
    
    $interval = $today->diff($visit);
    $daysDifference = (int)$interval->days;
    return $daysDifference;
}

function checkForVisit(){
    global $conn;
    global $username;
    $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
    $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
    if($securityCode==""||$extraSecurityCode=="") return;
    $todaysDate = date('d-m-Y');
    $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
       $result=$conn->execute_query($checkForSecurity);
       if($result->num_rows==0||$result->fetch_assoc()["username"]!=$username) return 0;
       else{
          $getDates="SELECT visitDate, lastVisit FROM user_primarydata WHERE `username`='$username'";
          $result=$conn->execute_query($getDates);
          $row=$result->fetch_assoc();
          $visitDate=$row["visitDate"];
          $lastVisit=$row["lastVisit"];
          if($visitDate!=$todaysDate) {
       $setDate="UPDATE user_primarydata SET `visitDate`='$todaysDate' WHERE `username`='$username'";
       $result=$conn->execute_query($setDate);      
       if(!$result) echo "<script>console.log('Unable to set today's Date')</script>";
       $result=$conn->execute_query("UPDATE user_primarydata SET `totalVisits`=`totalVisits`+1 WHERE `username`='$username'");
       if(!$result) echo "<script>console.log('Unable to set today's visit')</script>";

       $updateFillData="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`=?";
       $conn->execute_query($updateFillData,["Frequent Visitor"]);
       frequentVisitor();
 }
       if(profileDifferenceOfDates($lastVisit)==1){
          $setDate="UPDATE user_primarydata SET `lastVisit`='$todaysDate',`consecutiveVisits`=`consecutiveVisits`+1 WHERE `username`='$username'";
          $result=$conn->execute_query($setDate);      
          if(!$result) echo "<script>console.log('Unable to set today's Date')</script>";
          $updateConsecutiveVisitFill="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`=?";
          $conn->execute_query($updateConsecutiveVisitFill,["Notable Visitor"]);
          notableVisitor();
       }
       else if(profileDifferenceOfDates($lastVisit)>1){
          $setDate="UPDATE user_primarydata SET `lastVisit`='$todaysDate',`consecutiveVisits`=0 WHERE `username`='$username'";
          $result=$conn->execute_query($setDate);  
          $updateConsecutiveVisitFill="UPDATE {$username}_achievements SET `fill`=0 WHERE `achievementName`=?";
          $conn->execute_query($updateConsecutiveVisitFill,["Notable Visitor"]);
          if(!$result) echo "<script>console.log('Unable to set today's Date')</script>";
       }
       }
 }


function checkIfDeleted(){
    global $puzzleId;
    global $conn;
    global $delete;
    global $access;

    $getDeletedData="SELECT `deleted` FROM `questions` WHERE `postId`=?";
    $deleteData=$conn->execute_query($getDeletedData,[$puzzleId]);
    $delete=$deleteData->fetch_assoc()["deleted"];
    $delete=trim($delete);
}

function checkForLogin(){
    global $conn;
    global $username;
    $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
    $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
    if($securityCode==""||$extraSecurityCode=="") return 0;
    else{
       $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
       $result=$conn->execute_query($checkForSecurity);
       $row=$result->num_rows;
       if($row>0) {
        $username=$result->fetch_assoc()["username"];
        return 1;
    }
       else return 0;
    }
}

if($username!=""){
$voteData="SELECT * FROM {$username}_votes WHERE `voteLocation`=? ORDER BY `voteDate` DESC LIMIT 1";
$voteDataResult=$conn->execute_query($voteData,[$puzzleId]);
if($voteDataResult->num_rows==0) $vote=0;
else $vote=$voteDataResult->fetch_assoc()['vote'];
}
else $vote=0;
function checkForAccess(){
    global $username;
    global $puzzleCreator;
if($username=="") return 0;
    global $conn;
    global $puzzleId;
$checkAccessSQL="SELECT `userid` FROM `questions` WHERE `postId`= ?";
$checkAccessResult=$conn->execute_query($checkAccessSQL,[$puzzleId]);

if($checkAccessResult->num_rows==0) {$puzzleCreator=""; return 0;}
else {
    $puzzleCreator=$checkAccessResult->fetch_assoc()["userid"];
    if($puzzleCreator==$username) return 1;
    else return 0;
}
}

countPuzzleView();

function countPuzzleView(){
    global $puzzleId;
    global $conn;
    global $puzzleCreator;

$ip = getenv('HTTP_CLIENT_IP')?:
getenv('HTTP_X_FORWARDED_FOR')?:
getenv('HTTP_X_FORWARDED')?:
getenv('HTTP_FORWARDED_FOR')?:
getenv('HTTP_FORWARDED')?:
getenv('REMOTE_ADDR');

$checkForIpView="SELECT * FROM puzzle_{$puzzleId}_views WHERE `viewIP`=?";
$checkForIpData=$conn->execute_query($checkForIpView,[$ip]);
if($checkForIpData->num_rows==0){
    $insertIPView="INSERT INTO puzzle_{$puzzleId}_views (`viewIP`) VALUES (?)";
    $insertIPData=$conn->execute_query($insertIPView,[$ip]);

    if($insertIPData){
    $updateView="UPDATE `questions` SET `views`=`views`+1 WHERE `postId`=?";
    $conn->execute_query($updateView,[$puzzleId]);

    //Fill for unpaid visitors and untimed visitors
    $updateFillForAchievements="UPDATE {$puzzleCreator}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Unpaid Visitors'";
    $conn->execute_query($updateFillForAchievements);

    $updateFillForAchievements="UPDATE {$puzzleCreator}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Untimed Visitors'";
    $conn->execute_query($updateFillForAchievements);
    
    $updateReachForPuzzleCreatorSQL="UPDATE `user_additionaldata` SET `impact`=`impact`+1 WHERE `username`=?";
    $conn->execute_query($updateReachForPuzzleCreatorSQL,[$puzzleCreator]);
    unpaidVisitors($puzzleCreator);
    }
    else echo "<script>console.log('Problem Detected in Entering View Data')</script>";
}
}


$puzzleDataSQL="SELECT * from questions WHERE postId=?";
$puzzleDataResult=$conn->execute_query($puzzleDataSQL,[$puzzleId]);
$puzzleData=$puzzleDataResult->fetch_assoc();


$saved=checkSave();
$following=checkFollow();

function checkSave(){
    global $username;
    global $puzzleId;
    global $conn;

    if($username!=""){
        $lookForSave="SELECT `postDate` FROM {$username}_posts WHERE `postState`=-2 AND `postId`='$puzzleId'";
        $lookForSaveData=$conn->execute_query($lookForSave);
        if($lookForSaveData->num_rows==0) return 0;
        else return 1;
    }
}

function checkFollow(){
    global $username;
    global $puzzleId;
    global $conn;

    if($username!=""){
        $lookForSave="SELECT `postDate` FROM {$username}_posts WHERE `postState`=-1 AND `postId`='$puzzleId'";
        $lookForSaveData=$conn->execute_query($lookForSave);
        if($lookForSaveData->num_rows==0)return 0;
        else return 1;
    }
}

function getXpOfUser(){
    global $username;
    global $conn;

    if($username!=""){
        $findXp="SELECT `xp` FROM user_additionaldata WHERE `username`=?";
        $findXpData=$conn->execute_query($findXp,[$username]);
        if($findXpData->num_rows==0)return 0;
        else return (int)($findXpData->fetch_assoc()['xp']);
    }
    else return 0;
}
function formatTimeForPuzzle($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 &&$interval-> m==0 && $interval->y==0) { 
        if ($interval->h > 0) 
            return 'about <span id="number">'.$interval->h . "</span> hours ago";
        elseif ($interval->i > 0) 
            return 'about <span id="number">'. $interval->i . "</span> minutes ago";
        else 
            return 'about <span id="number">'.$interval->s . "</span> seconds ago";
        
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


 function formatTimeForPuzzleBounty($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 &&$interval-> m==0 && $interval->y==0) { 
        if ($interval->h > 0) 
            return ' within about <span id="number">'.$interval->h . "</span> hours";
        elseif ($interval->i > 0) 
            return ' within about <span id="number">'. $interval->i . "</span> minutes";
        else 
            return ' within about <span id="number">'.$interval->s . "</span> seconds";
        
    } else {
        $m=$dateTime->format('M');
        $d=$dateTime->format('j');
        $y=$dateTime->format('Y');
        $h=$dateTime->format('G');
        $mi=$dateTime->format('i');
        if($interval->y ==0)
        return ' at '. $m.' <span id="number">'.$d."</span> at <span id='number'>$h:$mi</span>";
        return ' at '.$m.' <span id="number">'.$d."</span> <span id='number'>$y</span> at <span id='number'>$h:$mi</span>";
    }
 }

 function formatTimeForPuzzleAttempt($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 &&$interval-> m==0 && $interval->y==0) { 
        if ($interval->h > 0) 
            return 'about '.$interval->h . " hours ago";
        elseif ($interval->i > 0) 
            return 'about '. $interval->i . " minutes ago";
        else 
            return 'about '.$interval->s . " seconds ago";
        
    } else {
        $m=$dateTime->format('M');
        $d=$dateTime->format('j');
        $y=$dateTime->format('Y');
        $h=$dateTime->format('G');
        $mi=$dateTime->format('i');
        if($interval->y ==0)
        return "on $m-$d at $h:$mi";
        return "on $m-$d-$y at $h:$mi";
    }
}

$visitorBan=checkVisitorBan();

function checkVisitorBan(){
    global $conn;

    $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
    $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
    if($securityCode==""||$extraSecurityCode=="") return 0;
    $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
       $result=$conn->execute_query($checkForSecurity);
       if($result->num_rows==0) return 0;
       $visitorUsername=$result->fetch_assoc()["username"];
        $lookForBanData="SELECT * FROM `suspended_users` WHERE `userid`=?";
        $lookForBan=$conn->execute_query($lookForBanData,[$visitorUsername]);
        if($lookForBan->num_rows==0) return 0;
        else{
            $banData=$lookForBan->fetch_assoc();
            $banEnd=$banData["suspensionEnd"];
            $banEndTime=strtotime($banEnd);
            $currentTime=time();
            if($banEndTime>$currentTime) return 1;
            else return 0;
        } 
}
?>
<!DOCTYPE html><html lang="en"><head> <title><?php echo $puzzleData["title"]?> | Fun with Passwords</title><link rel="preconnect" href="https://fonts.googleapis.com"><script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="<?php echo $puzzleData["description"];?>"/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="/logo.svg" type="image/svg+xml">
</head>
<link rel="stylesheet" href="/puzzleStyle.css">
<link rel="stylesheet" href="/accountPromptModal.css">
<link rel="stylesheet" href="/rightHeaderProfile.css">
<script src="/puzzle.js" defer></script>
<script src="/accountPromptModal.js" defer></script>
<script src="/rightHeaderProfileOutside.js" defer></script>
<body>
    <div class='notification'>
<div class='notificationBody'></div>
<svg class='crossBtn' viewBox="0 0 18 18" preserveAspectRatio="xMidYMid"><path d="M12 3.41 10.59 2 7 5.59 3.41 2 2 3.41 5.59 7 2 10.59 3.41 12 7 8.41 10.59 12 12 10.59 8.41 7z"></path></svg>
</div>
<?php
if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents($parent."/documents/cookie-text.txt");?>
<header>
<div class='leftHeader'>
    <a href="https://funwithpasswords.com">
    <div class='headerImages'>
    <img src="/logo.svg" class="logo-svg">
    <img src="/header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'>
<?php require $parent."/users/lookForMessagesOutsideProfile.php";?>
</div>
</header>
<div id="myModal" class="modal">
  <div class="modal-content">
    <h1>Congratulations!</h1>
    <p> You have solved the Puzzle</p>
    <button class='modalBtn'>Thank You</button>
  </div>
</div>
<div id="myModal" class="modalForAccount"></div>
<div class="bunchOfSections">
<div class="leftSection">
<div class="leftSectionNavigationBar">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <a href="https://funwithpasswords.com"><div class='leftLinks'><span><svg viewBox="0 0 576 512" width="15px"><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg></span><span>Home</span></div></a>
    <a href="/create-a-puzzle"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M192 104.8c0-9.2-5.8-17.3-13.2-22.8C167.2 73.3 160 61.3 160 48c0-26.5 28.7-48 64-48s64 21.5 64 48c0 13.3-7.2 25.3-18.8 34c-7.4 5.5-13.2 13.6-13.2 22.8c0 12.8 10.4 23.2 23.2 23.2l56.8 0c26.5 0 48 21.5 48 48l0 56.8c0 12.8 10.4 23.2 23.2 23.2c9.2 0 17.3-5.8 22.8-13.2c8.7-11.6 20.7-18.8 34-18.8c26.5 0 48 28.7 48 64s-21.5 64-48 64c-13.3 0-25.3-7.2-34-18.8c-5.5-7.4-13.6-13.2-22.8-13.2c-12.8 0-23.2 10.4-23.2 23.2L384 464c0 26.5-21.5 48-48 48l-56.8 0c-12.8 0-23.2-10.4-23.2-23.2c0-9.2 5.8-17.3 13.2-22.8c11.6-8.7 18.8-20.7 18.8-34c0-26.5-28.7-48-64-48s-64 21.5-64 48c0 13.3 7.2 25.3 18.8 34c7.4 5.5 13.2 13.6 13.2 22.8c0 12.8-10.4 23.2-23.2 23.2L48 512c-26.5 0-48-21.5-48-48L0 343.2C0 330.4 10.4 320 23.2 320c9.2 0 17.3 5.8 22.8 13.2C54.7 344.8 66.7 352 80 352c26.5 0 48-28.7 48-64s-21.5-64-48-64c-13.3 0-25.3 7.2-34 18.8C40.5 250.2 32.4 256 23.2 256C10.4 256 0 245.6 0 232.8L0 176c0-26.5 21.5-48 48-48l120.8 0c12.8 0 23.2-10.4 23.2-23.2z"/></svg></span><span>Create a Puzzle</span></div></a>
    <a href="/solve-puzzles" id="active"><div class='leftLinks'><span><svg viewBox="0 0 384 512" width="13px"><path d="M297.2 248.9C311.6 228.3 320 203.2 320 176c0-70.7-57.3-128-128-128S64 105.3 64 176c0 27.2 8.4 52.3 22.8 72.9c3.7 5.3 8.1 11.3 12.8 17.7c0 0 0 0 0 0c12.9 17.7 28.3 38.9 39.8 59.8c10.4 19 15.7 38.8 18.3 57.5L109 384c-2.2-12-5.9-23.7-11.8-34.5c-9.9-18-22.2-34.9-34.5-51.8c0 0 0 0 0 0s0 0 0 0c-5.2-7.1-10.4-14.2-15.4-21.4C27.6 247.9 16 213.3 16 176C16 78.8 94.8 0 192 0s176 78.8 176 176c0 37.3-11.6 71.9-31.4 100.3c-5 7.2-10.2 14.3-15.4 21.4c0 0 0 0 0 0s0 0 0 0c-12.3 16.8-24.6 33.7-34.5 51.8c-5.9 10.8-9.6 22.5-11.8 34.5l-48.6 0c2.6-18.7 7.9-38.6 18.3-57.5c11.5-20.9 26.9-42.1 39.8-59.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0c4.7-6.4 9-12.4 12.7-17.7zM192 128c-26.5 0-48 21.5-48 48c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16s-7.2 16-16 16zm0 384c-44.2 0-80-35.8-80-80l0-16 160 0 0 16c0 44.2-35.8 80-80 80z"/></svg></span><span>Solve Puzzles</span></div></a>
<hr style="border: solid 0.5px black">
    <a href="/tour"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z"/></svg></span><span>Tour</span></div></a>
    <a href="users/all-users"><div class='leftLinks'><span><svg viewBox="0 0 640 512" width="15px"><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/></svg></span><span>Users</span></div></a>
    <a href="/tags"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5L0 80C0 53.5 21.5 32 48 32l149.5 0c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg></span><span>Tags</span></div></a></div>
</div>
<div class='leftSectionBtn'>
<img src="/right_arrow.svg" width="20px">
</div>
<div class='rightTwoSections'>
<div class='middleSection'>
    <div class='middleSectionContent'>
<?php
            
    if($delete==-1){
        echo "<h1>Puzzle Out of Reach</h1><hr><h4>The puzzle has been removed by the community for violating our code of conduct. If you think it is a mistake, <a href='/contact'>contact</a> us.</h4><div class='imageAtCenter'><img src=\"/errorScreen.jpg\"></div></div></div></div></div>";
        $parent=dirname(dirname(getcwd()));
        echo file_get_contents($parent."/documents/footer.txt");
        echo file_get_contents($parent."/documents/bottom-style.txt");
        echo "</body>";
        echo file_get_contents($parent."/documents/styleForPuzzleEditPages.txt");
        exit();
    }
    else if($delete==1){
        if($access==0){
            echo "<h1>Puzzle Out of Reach</h1><hr><h4>The puzzle has been voluntarily removed by the author. If you think it is a mistake, <a href='/contact'>contact</a> us.</h4><div class='imageAtCenter'><img src=\"/errorScreen.jpg\"></div></div></div></div></div>";
            $parent=dirname(dirname(getcwd()));
            echo file_get_contents($parent."/documents/footer.txt");
            echo file_get_contents($parent."/documents/bottom-style.txt");
            echo "</body>";
            echo file_get_contents($parent."/documents/styleForPuzzleEditPages.txt");
            exit();
        }
    }  
        
?>
        <div class='middleTopSection'>
    <div class='middleRightSection'>
    <svg class='voteUp' 
	 viewBox="0 0 10.2 10.2" width="45px" height="45px">
<style type="text/css">
	.st0{fill:<?php echo $vote==1?"#08a96f":"#ffffff"?>;stroke:#000000;stroke-width:0.1538;stroke-miterlimit:10;}
	.upvote{fill:<?php echo $vote==1?"#f1f1f1":"#414042"?>;}
</style>
<circle class="st0" cx="5.1" cy="5.1" r="5"/>
<polygon class="upvote" points="5.1,2.1 2.8,6 7.3,6 "/>
</svg>
    <div class='score' id='number'><?php echo $puzzleData["score"]?></div>
    <svg class='voteDown'
	 viewBox="0 0 10.2 10.2" width="45px" height="45px" xml:space="preserve">
<style type="text/css">
	.st1{fill:<?php echo $vote==-1?"#f84e4e":"#ffffff"?>;stroke:#000000;stroke-width:0.1538;stroke-miterlimit:10;}
	.downvote{fill:<?php echo $vote==-1?"#f1f1f1":"#414042"?>;}
</style>
<circle class="st1" cx="5.1" cy="5.1" r="5"/>
<polygon class="downvote" points="5.1,7.3 7.3,3.4 2.8,3.4 "/>
</svg>
<div title="<?php echo $saved?"Save the Puzzle":"Puzzle Is Saved";?>" class='saveIcon'><svg x="0px" y="0px" viewBox="0 0 397.1 514.2" width="11px" height="20px">
<style type="text/css">
	.save{fill:<?php echo !$saved?"none":"#313942"?>;stroke:#313942;stroke-width:47.5634;stroke-miterlimit:10;}
</style>
<path class="save" d="M330.3-15H66.8C42.5-15,22.9,6.2,22.9,32.4v435.2c0,8.9,4.6,17,11.9,21.1c7.3,4.1,16.1,3.4,22.8-1.8l141-108.8
	l141,108.8c6.7,5.1,15.5,5.8,22.8,1.8c7.3-4.1,11.9-12.2,11.9-21.1V32.4C374.2,6.2,354.6-15,330.3-15z"/>
</svg>
</div>
<?php
$getSolversData="SELECT `attemptTime` FROM puzzle_{$puzzleId}_attempts WHERE `username`='$username' AND `status`=1";
$getSolvers=$conn->execute_query($getSolversData);

$getSolversData2="SELECT `attemptTime` FROM puzzle_{$puzzleId}_attempts WHERE `username`='$username' AND `status`=0";
$getSolvers2=$conn->execute_query($getSolversData2);
    
if($getSolvers->num_rows==0){
    if($getSolvers2->num_rows>0){
        echo '<div title="You Attempted to Solve the Puzzle For the First time, '.formatTimeForPuzzleAttempt($getSolvers2->fetch_assoc()["attemptTime"]).'" ><svg x="0px" y="0px" viewBox="0 0 16.3 21" width="30px" height="25px">
        <path d="M15,5.2c0.2,0,0.3,0.1,0.5,0.2c0.2,0.2,0.2,0.7,0,0.9l-9.2,9.2c-0.1,0.1-0.3,0.2-0.4,0.2s-0.4-0.1-0.4-0.2l-4.6-4.6l0,0l0,0c-0.1-0.1-0.2-0.2-0.2-0.4c0-0.2,0-0.3,0.1-0.4C0.8,10,1,9.9,1.2,9.9s0.4,0.1,0.4,0.2l3.8,3.8l0.4,0.4l0.4-0.4l8.4-8.4C14.7,5.3,14.9,5.2,15,5.2 M15,4.7c-0.3,0-0.6,0.1-0.8,0.4l-8.4,8.4L2,9.7C1.8,9.5,1.5,9.4,1.2,9.4S0.6,9.5,0.4,9.7C0,10.1,0,10.9,0.5,11.3l4.6,4.6c0.2,0.2,0.5,0.3,0.8,0.3s0.6-0.1,0.8-0.3l9.2-9.2c0.4-0.4,0.4-1.2,0-1.6C15.6,4.8,15.3,4.7,15,4.7L15,4.7z"/>
        </svg></div>';
    }
}
else{
    echo '<div title="You Solved the Puzzle For the First time, '.formatTimeForPuzzleAttempt($getSolvers->fetch_assoc()["attemptTime"]).'" ><svg x="0px" y="0px" viewBox="0 0 16.3 21" width="30px" height="25px">
    <style type="text/css">
	.st3{fill:#059948;}
</style>
<g><path class="st3" d="M5.9,15.9c-0.2,0-0.5-0.1-0.6-0.2l-4.6-4.6c-0.2-0.2-0.3-0.4-0.3-0.6c0-0.2,0.1-0.5,0.2-0.6
		C0.7,9.7,1,9.7,1.2,9.7c0.2,0,0.5,0.1,0.6,0.2l4,4l8.6-8.6C14.6,5.1,14.8,5,15,5c0.2,0,0.5,0.1,0.7,0.3c0.3,0.3,0.3,0.9,0,1.2
		l-9.2,9.2C6.4,15.9,6.1,15.9,5.9,15.9z"/>
	<g><path class="st3" d="M15,5.2c0.2,0,0.3,0.1,0.5,0.2c0.2,0.2,0.2,0.7,0,0.9l-9.2,9.2c-0.1,0.1-0.3,0.2-0.4,0.2s-0.4-0.1-0.4-0.2
			l-4.6-4.6l0,0l0,0c-0.1-0.1-0.2-0.2-0.2-0.4c0-0.2,0-0.3,0.1-0.4C0.8,10,1,9.9,1.2,9.9s0.4,0.1,0.4,0.2l3.8,3.8l0.4,0.4l0.4-0.4
			l8.4-8.4C14.7,5.3,14.9,5.2,15,5.2 M15,4.7c-0.3,0-0.6,0.1-0.8,0.4l-8.4,8.4L2,9.7C1.8,9.5,1.5,9.4,1.2,9.4S0.6,9.5,0.4,9.7
			C0,10.1,0,10.9,0.5,11.3l4.6,4.6c0.2,0.2,0.5,0.3,0.8,0.3s0.6-0.1,0.8-0.3l9.2-9.2c0.4-0.4,0.4-1.2,0-1.6
			C15.6,4.8,15.3,4.7,15,4.7L15,4.7z"/>
</g></g></svg></div>';
}

?>
    </div>
    <div class='middleLeftSection'>
    <?php
    if($delete==1) echo "<p class='deletePrompt'>The Puzzle has been deleted by you. It is only visible to you. You can <span class='undelete'>undelete</span> it, if you want.";        
    ?>
<div class="puzzleBody <?php
    if($delete==1) echo "deletedBody";?>">    
<h1><?php echo $puzzleData["title"];?></h1>
<p class='description'><?php echo $puzzleData["description"];?></p>
<div class='puzzleTags'>
<?php
$listOfTags=explode(',',$puzzleData["tags"]);
for($i=0;$i<count($listOfTags);$i++)
    echo "<a href=/"."tags#".$listOfTags[$i]."><span class='tag'>".$listOfTags[$i].'</span></a>';

$getAdditionalData="SELECT * FROM user_additionaldata WHERE `username`='$puzzleCreator'"; 
$additionalData=$conn->execute_query($getAdditionalData);

$getPrimaryData="SELECT * FROM user_primarydata WHERE `username`='$puzzleCreator'"; 
$primaryData=$conn->execute_query($getPrimaryData);

if($additionalData->num_rows==0) $additionalData="";
else $additionalData=$additionalData->fetch_assoc();

if($primaryData->num_rows==0) $primaryData="";
else $primaryData=$primaryData->fetch_assoc();
?>
</div>

<div class='puzzleDataTrio'>
<span><span id='number'><?php echo $puzzleData["hardness"]."</span> Hardness"?></span>
<span><span id='number'><?php echo $puzzleData["solves"]."</span>  Solves"?></span>
<span><span id='number'><?php echo $puzzleData["views"]."</span>  Views"?></span>
</div>
<div class='attribution'><?php
if($access)echo $puzzleData["attribution"];
else{
if($getSolvers->num_rows>=0&&$getSolvers2->num_rows>0)echo $puzzleData["attribution"];
else if($puzzleData["attribution"]!="") echo "Puzzle Attribution would be revealed after you have solved the puzzle.";
}
?></div>
<div class='profile'>
<div class='puzzleOptions'>
<span><a>Share</a></span>
<span><a><?php echo $following?'Following':'Follow'?></a></span> 
<span><a>Flag</a></span>
<?php
if($access&&$puzzleData["solves"]==0&&$ban!=1)
echo "<span><a href=\"/puzzles/edit/$puzzleId/".$puzzleData["link"]."\">Edit</a></span>";
if($access) echo "<span class='delete'>Delete</span>";
?>
</div>    
<div class="profileContent">

<div class='profileImageInPuzzle'><img src="/images/profile/<?php echo $additionalData["image"]?>"></div>
<div class='profileDataInPuzzle'>
<p><a href="/users/<?php echo substr($primaryData["username"],4)."/".$additionalData["pageName"]?>"><?php echo $primaryData["name"]?></a></p>
<div class='profileBadges'>

<div id='number'><img src="/images/tagActivity/star.svg"><?php if($ban!=1) echo number_format($additionalData["xp"]); else echo 1;?></div>
<div id='number'><img src="/images/tagActivity/gold.svg"><?php echo $primaryData["goldBadge"]?></div>
<div id='number'><img src="/images/tagActivity/silver.svg"><?php echo $primaryData["silverBadge"]?></div>
<div id='number'><img src="/images/tagActivity/bronze.svg"><?php echo $primaryData["bronzeBadge"]?></div>
</div>
<p class='puzzleTime'><?php 
if($puzzleData["editDate"]!==null)
echo 'edited '.formatTimeForPuzzle($puzzleData["editDate"]);
else echo 'created '.formatTimeForPuzzle($puzzleData["postDate"])?></p>
<?php
if($puzzleData["solvedByAuthor"]=='1')
    echo "
<div class='puzzleSolve' title='Puzzle has been once solved by the Author'><svg x='0px' y='0px'
	 width='12' height='12' viewBox='0 0 1342.37 1342.37'>
<style type='text/css'>
	.st9{fill:mediumseagreen;}
	.st10{fill:#FFFFFF;}
</style>
<g>
	<circle class='st9' cx='671.18' cy='671.18' r='671.18'/>
	<path class='st10' d='M1141.53,475.93l-579.19,579.19c-14.82,14.82-38.85,14.82-53.68,0L200.83,747.29
		c-27.22-27.22-27.22-71.35,0-98.57l0,0c27.22-27.22,71.35-27.22,98.57,0l236.1,236.1l507.46-507.46
		c27.22-27.22,71.35-27.22,98.57,0l0,0C1168.75,404.58,1168.75,448.71,1141.53,475.93z'/>
</g>
</svg><span>Solved</span></div>";

?>
</div></div></div>
<div class='commentArea'>

<?php
$commentTable="puzzle_{$puzzleId}_comments";
$commentTableCheckquery = "SHOW TABLES LIKE '$commentTable'";
$cmntResultQuery = $conn->query($commentTableCheckquery);

if ($cmntResultQuery && $cmntResultQuery->num_rows!=0) {

$getCommentsSQL="SELECT * FROM `puzzle_{$puzzleId}_comments`";
$getComments=$conn->execute_query($getCommentsSQL);
if($getComments->num_rows!=0){
    while($comment=$getComments->fetch_assoc()){

    $commentatorUserName=$comment["username"];    
    $commentatorSQL="SELECT `pageName` FROM user_additionaldata WHERE `username`='$commentatorUserName'";
    $primaryDataSQL="SELECT `name` FROM user_primarydata WHERE `username`='$commentatorUserName'";
    $commentatorData=$conn->execute_query($commentatorSQL);
    $primaryData=$conn->execute_query($primaryDataSQL);

    $commentator=$commentatorData->fetch_assoc();

    if($primaryData->num_rows==0) $commentatorAuthor="";
    else $commentatorAuthor=$primaryData->fetch_assoc()["name"];
    
    $commentatorUserName=substr($commentatorUserName,4);
    $commentId=$comment["id"];
    $editCommentString="";
    $editOption="";
    $deleteOption="";

    if($comment["edited"]>0){
        $editCommentString="<span class='commentEdit' title=\"This comment was edited ".$comment["edited"]." times\">
        <svg aria-hidden=\"true\" class=\"va-text-bottom o50 svg-icon iconPencilSm\" width=\"14\" height=\"14\" viewBox=\"0 0 14 14\"><path fill=\"#313942\" d=\"m2 10.12 6.37-6.43 1.88 1.88L3.88 12H2z\"></path><path fill=\"#313942\" d=\"m11.1 1.71 1.13 1.12c.2.2.2.51 0 .71L11.1 4.7 9.21 2.86l1.17-1.15c.2-.2.51-.2.71 0\"></path></svg>
        </span>";
    }
    if('user'.$commentatorUserName==$username){
        $editOption="<span class='editComment' id=\"$commentId\" title='Edit Comment'>Edit</span>";    
        $deleteOption="<span class='deleteComment' id=\"$commentId\" title='Delete Comment'>Delete</span>";
    }
    echo "<div class='userComment' id='userComment$commentId'>
    <div class=\"cmntVoteFlag\">
    <button class=\"flag\" id=\"flag$commentId\" title=\"Flag this comment to draw moderators attention\"><svg aria-hidden=\"true\" id=\"$commentId\" width=\"18\" height=\"18\" viewBox=\"0 0 18 18\"><path class='upvoteFlag' d=\"M3 2v14h2v-6h3.6l.4 1h6V3H9.5L9 2z\"></path></svg>
    </button title='Flag this Comment for serious issues or moderators attention'>
    </div>    
    <div class='userCommentBody'>
    <span>".$comment["commentString"]."</span>
    <span class='commentAuthorHyphen'>&mdash;</span>
    <a href=\"/users/$commentatorUserName/".$commentator["pageName"]."\"><span class='commentAuthor'>$commentatorAuthor</span></a>
    <span class='commentDate'>".formatTimeForPuzzle($comment["commentDate"])."</span>".$editCommentString.''.$editOption.''.$deleteOption."
    </div></div>
    ";
}
}
}
?>
</div>
<?php

if($access==1||getXpOfUser()>=50)
echo "<div class='commentContainer'>
<div class='commentBox'>
<textarea rows='50' class='commentTextArea' placeholder=\"Enter at least six characters\"></textarea>
<div class='commentButtons'>
<button class='addComment'>Add Comment</button>
<button class='cancelComment'>Cancel</button>
</div></div>
<div>
<span class='commentInstructions'>Enter at least six characters</span>
</div></div>
";

?>

</div>
<?php
if(($access==1||getXpOfUser()>=50)&&$visitorBan!=1)
echo "<p class='addCommentSpan'>Add a Comment</p>";
$bountyActive=getCurrentBountyData();
if($access==1 && ($bountyActive==0||$bountyActive==-1) &&$ban!=1) echo "<p class='addBountySpan'>Start a Bounty</p>";


function getCurrentBountyData(){
    global $puzzleId;
    global $conn;

    $tableName = 'puzzle_'.$puzzleId.'_bounties';
    $query = "SHOW TABLES LIKE '$tableName'";
    $queryResult=$conn->execute_query($query);

    if($queryResult->num_rows==0) return -1;
    $getTheLastBountyExpireData="SELECT * FROM `$tableName` ORDER BY `bountyEnd` DESC LIMIT 1";
    $lastBountyResult=$conn->execute_query($getTheLastBountyExpireData);
    if($lastBountyResult->num_rows==0) return 0;
    $expire=$lastBountyResult->fetch_assoc()['bountyEnd'];
    $currentDateTime = new DateTime();
    $expireDateTime = new DateTime($expire);

    if ($expireDateTime <= $currentDateTime) return 0;
    else return 1;
}

function showCurrentlyActiveBounty(){
    global $puzzleId;
    global $conn;
    global $access;

    $getTheActiveBountyData="SELECT * FROM `puzzle_{$puzzleId}_bounties` WHERE `active`=1";
    $data=$conn->execute_query($getTheActiveBountyData);
    if($data->num_rows==0) return;
    else $totalData=$data->fetch_assoc();
    echo "<h2>Bounty Currently Active</h2>";
    if($totalData['bountyType']==0) $bountyType='General';
    if($totalData['bountyType']==1) $bountyType='Tier <span id="number">1</span>';
    if($totalData['bountyType']==2) $bountyType='Tier <span id="number">2</span>';
    
    $totalPeople=$totalData['totalPeople'];
    $xpPoints=$totalData['totalXp'];
    $bountyData=$totalData['bountyData'];
    $winnerPeople=$totalData['peopleAwarded'];
    $winnerXp=$totalData['xpAwarded'];

    if($totalData['bountyType']==1||$totalData['bountyType']==1)
        $bountyData=explode('`',$bountyData);
    
        if($totalData['bountyType']==0)
            $totalSolvers=$totalPeople;
        else if($totalData['bountyType']==1)
            $totalSolvers=$totalPeople-3;
        else $totalSolvers=$totalPeople-5;

    echo "<div class='bountyInformation'>
    <p>Bounty Expires".formatTimeForPuzzleBounty($totalData["bountyEnd"])."</p>";
    echo "<p>$bountyType Bounty Declared Among <span id=\"number\">$totalPeople</span> Solvers to reward <span id='number'>$xpPoints</span> Experience Points</p>";
    if($totalData['bountyType']==1)
    echo "<p>First Solve: <span id='number'>".$bountyData[0]."</span> <img src='/images/tagActivity/star.svg'><br>Second Solve: <span id='number'>".$bountyData[1]."</span> <img src='/images/tagActivity/star.svg'><br>Third Solve: <span id='number'>".$bountyData[2]."</span> <img src='/images/tagActivity/star.svg'></p>"
    ."<p>Next <span id='number'>$totalSolvers</span> solvers will receive <span id=\"number\">".$bountyData[3]."</span> Experience Points Each.</p>";
    else if($totalData['bountyType']==2)
    echo "<p>First Solve: <span id='number'>".$bountyData[0]."</span> <img src='images/tagActivity/star.svg'><br>Second Solve: <span id='number'>".$bountyData[1]."</span> <img src='images/tagActivity/star.svg'><br>Third Solve: <span id='number'>".$bountyData[2]."</span> <img src='images/tagActivity/star.svg'><br>Fourth Solve: <span id='number'>".$bountyData[3]."</span> <img src='images/tagActivity/star.svg'><br>Fifth Solve: <span id='number'>".$bountyData[4]."</span> <img src='images/tagActivity/star.svg'></p>"
    ."<p>Next <span id='number'>$totalSolvers</span> solvers will receive <span id=\"number\">".$bountyData[5]."</span> Experience Points Each.</p>";
    else echo "<p>Each $totalSolvers solvers will receive <span id=\"number\">".$bountyData."</span> Experience Points.</p>";

    echo "<div class='bountyStat'><p>Bounty Awarded to:<br></p><p>$winnerPeople/$totalPeople</p></div>";
    fillBountyAwardBar($totalPeople,$winnerPeople);
    echo "<div class='bountyStat'><p>Total Experience Points Awarded:<br></p><p>$winnerXp/$xpPoints</p></div>";
    showXpAwardBar($xpPoints,$winnerXp);

    if($access==1){
        $winnerList=$totalData["winnerList"];
        if(strlen($winnerList)!=0){
        $winnerList=explode(', ', $winnerList);
        echo "<div class='bountyWinners'><p>Bounty Winners: ";
        
        if (trim($winnerList[0]) === "") 
            array_shift($winnerList);
        
        for($i=0;$i<count($winnerList);$i++){
            $winnerName=$winnerList[$i];
            $winnerName=trim($winnerName);
            $getWinnerDataSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=?";
            $nameData=$conn->execute_query($getWinnerDataSQL,[$winnerName]);
            $name=$nameData->fetch_assoc()["name"];

            
            $getWinnerDataMoreSQL="SELECT `xp`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
            $moreDataSQL=$conn->execute_query($getWinnerDataMoreSQL,[$winnerName]);
            $moreData=$moreDataSQL->fetch_assoc();
            $xp=$moreData["xp"];
            $pageName=$moreData["pageName"];

            $userid=substr($winnerName,4);

            echo "<a href='/users/$userid/$pageName' title='".number_format($xp)." Experience Points'>$name</a>";
            if($i!=count($winnerList)-1) echo ", ";
        }
        echo "</p></div>";    
    }
    }
    echo "</div>";
}
function fillBountyAwardBar($totalPeople,$winnerPeople){
    $percentage=$winnerPeople/$totalPeople;
    $percentage=number_format($percentage*100,2);
    echo "<div class=\"fill-container\">
    <div class=\"filled\" style='width: $percentage%;'></div>
    </div>";

}

function showXpAwardBar($xpPoints,$winnerXp){
    $percentage=$winnerXp/$xpPoints;
    $percentage=number_format($percentage*100,2);
    echo "<div class=\"fill-container\">
    <div class=\"filled\" style='width: $percentage%;'></div>
    </div>";
}


?>
</div>
</div>
<hr class='middleHR'>
<div class='middleBottomSection <?php if($visitorBan==1) echo 'banned';?>'>
<!--Arrange the Puzzle Here-->
<div class="passwordContent">
<?php

$getPuzzleData="SELECT * FROM `puzzle_$puzzleId`";
$puzzleData=$conn->execute_query($getPuzzleData);
if($puzzleData->num_rows==0) echo "";
else{
    $puzzle=$puzzleData->fetch_assoc();
    $conditionList=$puzzle["conditionQuery"];
    $conditionList=explode('|',$conditionList);
}
   
?>
<input type="text" id="passWordInput" <?php if($visitorBan==1) echo 'class="suspended"';?>><div class="labelline" id="labellineId">Start with a Password</div>
<button class="passwordCheckBtn <?php if($visitorBan==1) echo 'suspended';?>">Check Password</button>
</div>
<br>
<div class="conditionsDiv">
<p <?php if($mode=="video") echo "style='display:none'";?>>Conditions Met [<span class='number' id='conditionsNumbering'>0/<?php echo count($conditionList);?></span>]</p>
<div class="progress-bar" <?php if($mode=="video") echo "style='margin-top: 0px'";?>><div id='progressBar' class="progress-bar-fill"></div></div><br>
<div class="conditionsStatistics" style="width: <?php echo 60*count($conditionList).'px';
    if($mode=="video") echo "; scale:0.8; margin-top: -20px";?>">
<?php
for($i=0;$i<count($conditionList);$i++)
    echo "<div class=\"diamond\"><img src=\"/lock.svg\" id=\"locks\"></div>";
?>

</div>
<p id='comment'></p>
<hr <?php if($mode=="video") echo "style='display:none'";?>>
<hr <?php if($mode=="video") echo "style='display:none'";?>>
<p id='conditionsContent'  <?php if($mode=="video") echo "style='scale:0.9'";?>></p><br><br>
</div>
<div class='puzzleSubsidiaries'>
</div>
</div>
</div></div>



<div class='rightSection'>
    <div>
<h4>Other Puzzles From The Same Author</h4>
<div class='puzzleContainer'>
<?php
$getPostData = "SELECT postId FROM `{$puzzleCreator}_posts` WHERE `postState`=1 ORDER BY postDate DESC ";
$result=$conn->execute_query($getPostData);
$count=1;
if($result->num_rows==0){echo "<div class='centerData'>The user has not yet created any puzzle</div>"; return; }
while($rows=$result->fetch_assoc()){
    if($count>10) break;    
    $postId=$rows["postId"];
    $getTagsData = "SELECT * FROM `questions` WHERE `postId` = '$postId' AND `deleted`!=1";
    $nextResult=$conn->execute_query($getTagsData);
    if($nextResult->num_rows==0) continue;
    $nextRow=$nextResult->fetch_assoc();
    $score=$nextRow["score"];
    $hardness=$nextRow["hardness"];
    $scoreClass=$score<10?($score<0?"minusScore":"smallScore"):"largeScore";
    $hardClass=$hardness<0.5?($hardness==0?"neutral":"lessHard"):"muchHard";

    echo "<div class=\"puzzles\"><span title='Puzzle Score' class=$scoreClass><span id='number'>".$nextRow["score"]."</span></span>
    <span title='Puzzle Hardness' class=$hardClass><span id='number' >".$nextRow["hardness"]."</span></span>
    <span title='Puzzle Solves'><span id='number' >".$nextRow["solves"]."</span></span>
    <a href=\"/puzzles/".$nextRow["postId"]."/".$nextRow["link"]."\">".$nextRow["title"]."</a>";
    echo "</div>";
    $count++;
}

?>
</div>
    </div>
<div>
<h4 class='lowerRightHeader'>Puzzles Based on These Tags</h4>
<div class='puzzleContainer'>
<?php
$tagsString = "'" . implode("','", $listOfTags) . "'";
$getPostData = "SELECT postId FROM `{$puzzleCreator}_posts` WHERE `postState`=1 ORDER BY postDate DESC ";
$result=$conn->execute_query($getPostData);
$count=1;
if($result->num_rows==0){echo "<div class='centerData'>The user has not yet created any puzzle</div>"; return; }
while($rows=$result->fetch_assoc()){
    $getTagsData = "SELECT * FROM `questions` WHERE `postId` = '$postId' AND `deleted`!=1";
    $nextResult=$conn->execute_query($getTagsData);
    if($nextResult->num_rows==0) continue;

    if($count>10) break;    
    $postId=$rows["postId"];
    $nextRow=$nextResult->fetch_assoc();
    $tagList=explode(',',$nextRow["tags"]);
    $found=0;
    for($i=0;$i<count($tagList);$i++){
        if(in_array($tagList[$i], $listOfTags)) {
            $found=1; break;
        } 
    }
    if($found==0) continue;
    $score=$nextRow["score"];
    $hardness=$nextRow["hardness"];
    $scoreClass=$score<10?($score<0?"minusScore":"smallScore"):"largeScore";
    $hardClass=$hardness<0.5?($hardness==0?"neutral":"lessHard"):"muchHard";

    echo "<div class=\"puzzles\"><span title='Puzzle Score' class=$scoreClass><span id='number'>".$nextRow["score"]."</span></span>
    <span title='Puzzle Hardness' class=$hardClass><span id='number' >".$nextRow["hardness"]."</span></span>
    <span title='Puzzle Solves'><span id='number' >".$nextRow["solves"]."</span></span>
    <a href=\"\puzzles/".$nextRow["postId"]."/".$nextRow["link"]."\">".$nextRow["title"]."</a>";
    echo "</div>";
    $count++;
}

?>
</div>
</div>
<div>
<h4>Information about This Puzzle</h4>
<div class='puzzleData'>
<?php
$getFirstAttemptData="SELECT `attemptTime` FROM `puzzle_{$puzzleId}_attempts` WHERE `status`=0 ORDER BY `attemptTime` ASC LIMIT 1";
$getLastAttemptData="SELECT `attemptTime` FROM `puzzle_{$puzzleId}_attempts` WHERE `status`=0 ORDER BY `attemptTime` DESC LIMIT 1";
$getFirstSolveData="SELECT `attemptTime` FROM `puzzle_{$puzzleId}_attempts` WHERE `status`=1 ORDER BY `attemptTime` ASC LIMIT 1";
$getLastSolveData="SELECT `attemptTime` FROM `puzzle_{$puzzleId}_attempts` WHERE `status`=1 ORDER BY `attemptTime` DESC LIMIT 1";

$getFirstAttempt=$conn->execute_query($getFirstAttemptData);
$getLastAttempt=$conn->execute_query($getLastAttemptData);
$getFirstSolve=$conn->execute_query($getFirstSolveData);
$getLastSolve=$conn->execute_query($getLastSolveData);

$firstAttemptStr=$lastAttemptStr=$firstSolveStr=$lastSolveStr="";

if($getFirstAttempt->num_rows!=0)
    echo "<span><b>First Attempt:</b> ".formatTimeForPuzzle($getFirstAttempt->fetch_assoc()["attemptTime"])."</span>";

if($getLastAttempt->num_rows!=0)
    echo "<span><b>Last Attempt:</b> ".formatTimeForPuzzle($getLastAttempt->fetch_assoc()["attemptTime"])."</span>";

if($getFirstSolve->num_rows!=0)
    echo "<span><b>First Solve:</b> ".formatTimeForPuzzle($getFirstSolve->fetch_assoc()["attemptTime"])."</span>";

if($getLastSolve->num_rows!=0)
    echo "<span><b>Last Solve:</b> ".formatTimeForPuzzle($getLastSolve->fetch_assoc()["attemptTime"])."</span>";
  
if($getFirstAttempt->num_rows==0&&$getLastAttempt->num_rows==0&&$getFirstSolve->num_rows==0&&$getLastSolve->num_rows==0)
echo "<h2>No Data About Puzzle Attempts or Solves</h2>";

if($bountyActive==1) showCurrentlyActiveBounty();

?>
</div>
</div>

</div>
</div>
</div>
<?php
echo file_get_contents($parent."/documents/footer.txt");
echo file_get_contents($parent."/documents/bottom-style.txt");
?>
</body>
<style>
<?php
if($mode=="video"){
    echo "
    .cusCharMap {
    margin-top: -40px;
    scale: 0.9;}";
}

?>
@media (max-width: 650px){
    .rightSection>div{
        width: 100%!important;
    }
    .rightSection{
        flex-direction: column;
    }
}


@media (max-width: 500px){
    .profile{
        flex-direction: column;
    }
    .middleTopSection{
        gap: 10px
    }
}

@media (max-width: 1190px){
    .leftSectionNavigationBar{
        margin-left: 0px;
    }
    .leftSection{
        width: 200px;
        max-width: 200px;
    }
}


@media (max-width: 1050px) {
    .leftSectionNavigationBar{
        margin-left: 0px;
        width: 250px;
    }

    .leftSection{
        width: 0px;
        overflow-x: hidden;
        transition: width 0.5s ease;
        padding: 0;
        position: fixed;
        z-index: 2;
        top: 53px;
        height: 100vh;
        max-width: 250px;
        background: white;
    }
    .middleSection{
        max-width: 60%;
        margin-left: 1px;
    }
    .leftSectionBtn img{
        display: inline;
        position: fixed;
    }
    .closeBtn:not(.rightSectionContent .closeBtn){
        display: block;
    }
    .rightTwoSections{
        max-width: 95%;
        margin: 0 auto;
    }
}

@media (max-width: 900px) {
    .middleBottomSection{
        min-height: auto;
    }

.rightTwoSections{
    flex-direction: column;
    padding-bottom: 30px;
}
.middleSection,.rightSection{
    max-width: 95%;
    margin: auto;
}
.rightSection{
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.rightSection>div{
    width: 48%;
}
.rightSection>div:nth-child(3){
    width: 100%;;
}
 
@media (max-width:610px){
.header-svg{
    display: none;
}
.leftHeader{margin-left: 5%;}
}
.badgeInfo{
    flex-direction: column;
}
}

@media (max-width: 350px){
    .profileContent{
    flex-direction: column;
    width: 100%;
    max-width: 80%;
    margin-left: 0px;
    }

}

@media (max-width:420px){
    .headerBadges{
        display: none!important;
    }
    .achievementLists{
        margin-left: auto;
        left:0;
    }
}

</style>

</html>