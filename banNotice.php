<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Ban Notice</title> <script src="https://kit.fontawesome.com/80df41528c.js" crossorigin="anonymous"></script><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="/tag-style.css"> <link rel="stylesheet" href="/rightHeaderProfile.css"> <link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Edit Puzzle | "/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="/logo.svg" type="image/svg+xml">
<?php
$parent=(dirname(dirname(getcwd())));
require $parent."/dbconnect.php";
require $parent."checkCompletedAchievements.php";
$userlogin=checkForLogin();
$username;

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

checkForVisit();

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

$folderPath=$_SERVER["PHP_SELF"];
$banPageUrl=explode('/',$folderPath);
$banUserName=$banPageUrl[count($banPageUrl)-2];

$banPageId_=$banPageUrl[count($banPageUrl)-1];
$banPageId_=explode('.',$banPageId_);

$banPageId=$banPageId_[0];

$getDatesFromBanData="SELECT * FROM `suspended_users` WHERE `banPageId`=?";
$getDates=$conn->execute_query($getDatesFromBanData,[$banPageId]);
$dates=$getDates->fetch_assoc();

function profileDifferenceOfDates($visit){
    $visit = DateTime::createFromFormat('d-m-Y', $visit);
    $today = new DateTime();
    
    $interval = $today->diff($visit);
    $daysDifference = (int)$interval->days;
    return $daysDifference;
}

?>

<style>
.leftSection{
    background: transparent;
    max-width: 210px;
}
.bunchOfSections{
    background: transparent;
}
.leftSectionNavigationBar{
    margin-left: 10px;
}
h1{
    color:#313942;
    font-size: 30px;
    font-weight: 700;
    margin: 15px;
}
h4{
    margin:20px;
}

.middleSectionContent #number{
    font-size: 12px !important;
}

</style>
<script src="/rightHeaderProfile.js" defer></script>
</head>
<body>
<?php
if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents($parent."/documents/cookie-text.txt");?>
<header>
<div class='leftHeader'>
    <a href="https://funwithpasswords.com"><div class='headerImages'>
    <img src="/logo.svg" class="logo-svg">
    <img src="/header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'>
<?php require $parent."/users/lookForMessagesOutsideProfile.php";?>
</div>
</header><div class="bunchOfSections">
<div class="leftSection">
<div class="leftSectionNavigationBar">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <p></p>
    <a href="https://funwithpasswords.com"><div class='leftLinks'><span><i class="fa-solid fa-house"></i></span><span>Home</span></div></a>
    <a href="/create-a-puzzle"><div class='leftLinks'><span><i class="fa-solid fa-puzzle-piece"></i></span><span>Create a Puzzle</span></div></a>
    <a href="/solve-puzzles"><div class='leftLinks'><span><i class="fa-regular fa-lightbulb"></i></span><span>Solve Puzzles</span></div></a>
<hr style="border: solid 0.5px black">
    <a href="/tour"><i class="fa-solid fa-globe"></i>&emsp;Tour</a>
    <a href="/users/all-users"><i class="fa-solid fa-users"></i>&emsp;Users</a>
    <a href="/tags"><i class="fa-solid fa-tags"></i>&emsp;Tags</a></div>
</div>
<div class='leftSectionBtn'>
<img src="/right_arrow.svg" width="20px">
</div>

<div class="middleSection">
    <div class="middleSectionContent">

<?php
?>
<h1>You have been suspended</h1><hr>
<h4>Our system has detected suspicious activities from you and so have decided to keep you suspended. If you think it is a mistake, <a href='/contact'>contact</a> us. This page is only visible to you.</h4>
<p>The suspension period spans from <?php echo managePostDateForBan($dates["suspensionStart"]);?> to <?php echo managePostDateForBan($dates["suspensionEnd"]);?> in local time. While you are suspended, your experience points would be shown 1 in your profile. Casting votes, taking attempts on solving puzzles and creating new puzzles are disallowed during this period. If you further proceed to do such things, the period of suspension may extend more and this may lead to permanent deletion of your account [but not the puzzles].</p>
<div class='imageAtCenter'>
<img src="/errorScreen.jpg">
</div>
</div></div></div>
<?php


function managePostDateForBan($date){
    $dateTime = new DateTime($date);
        $m=$dateTime->format('M');
        $d=$dateTime->format('j');
        $y=$dateTime->format('Y');
        $h=$dateTime->format('G');
        $mi=$dateTime->format('i');

        return $m.' <span id="number">'.$d."</span> at <span id='number'>$h:$mi</span>";
        return $m.' <span id="number">'.$d."</span> <span id='number'>$y</span> at <span id='number'>$h:$mi</span>";

}

echo file_get_contents($parent."/documents/footer.txt");
echo file_get_contents($parent."/documents/bottom-style.txt");
?>
</body>
</body>
<style>
@media (max-width: 1000px) {
    .leftSection{
        width:0px;
        overflow-x: hidden;
        transition: width 0.5s ease;
        padding: 0;
        position: fixed;
        z-index: 1;
        height: 100%;
        top: 52px;
        background: white;
    }
    .middleSection{
        max-width: 80%;
        margin: 10px auto;
    }
    .rightSection{
       width:40%;
       max-width: none;
    }
    .leftSectionBtn img{
        display: inline;
        position: fixed;
    }
    .closeBtn:not(.rightSectionContent .closeBtn){
        display: block;
    }
    .tagsDiv{
        width: 900px;
    }
    .tagInfo{
        width: 31.2%;
    }
}

@media (max-width:960px){
    .tagsDiv{
        width: 800px;
    }
    .tagInfo{
        width: 30%;
    }
}

@media (max-width:855px){
    .tagsDiv{
        width: 700px;
    }
}

@media (max-width: 800px){
    .rightSectionBtn img{ display: inline;}

    .rightSection{
    border-left: solid 1px black;
    bottom: 3.6vh;
    right:0;
    top: 8vh;
    overflow-y: auto;
    z-index: 1;
    position: absolute;
    padding: 0;
    width: 0px;
    transition: width 0.5s ease;
    }

    .middleSection{
        margin: 10px auto;
        max-width: 90%;
    }
    .closeBtn{
        display: block;
    }
    .tagsDiv{
        width: 100%;
    }
    .tagInfo{
        width: 45%;
    }
}
@media (max-width:610px){
.header-svg{
    display: none;
}
.leftHeader{margin-left: 5%;}
.badgeInfo{
    flex-direction: column;
}
}

@media (max-width:420px){
    .headerBadges{
        display: none!important;
    }
}
</style>

</html>
