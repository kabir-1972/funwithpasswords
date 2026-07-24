<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | All Users </title> 
<link rel="stylesheet" href="allUsers.css"><link rel="stylesheet" href="/rightHeaderProfile.css"> <link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with, users"/> <meta name="description" content="Have fun with different types of passwords. Create puzzles to crack passwords by yoursef, share it with your friends and have fun."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="/logo.svg" type="image/svg+xml">
<?php
$parent=dirname(getcwd());
require $parent."/dbconnect.php";
require $parent."/checkCompletedAchievements.php";
$username="";
$userlogin=checkForLogin();

checkForVisit();

function profileDifferenceOfDates($visit){
   $visit = DateTime::createFromFormat('d-m-Y', $visit);
   $today = new DateTime();
   
   $interval = $today->diff($visit);
   $daysDifference = (int)$interval->days;
   return $daysDifference;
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
?>
<script src="/rightHeaderProfile.js" defer></script>
<script src="allUsers.js" defer></script>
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
<?php require "lookForMessagesOutsideProfile.php";?>
</div>
</header>
<div class="bunchOfSections">
<div class="leftSection">
<div class="leftSectionNavigationBar">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <a href="https://funwithpasswords.com"><div class="leftlinks"><span><svg viewBox="0 0 576 512" width="15px"><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg></span><span>Home</span></div></a>
    <a href="/create-a-puzzle"><div class="leftlinks"><span><svg viewBox="0 0 512 512" width="15px"><path d="M192 104.8c0-9.2-5.8-17.3-13.2-22.8C167.2 73.3 160 61.3 160 48c0-26.5 28.7-48 64-48s64 21.5 64 48c0 13.3-7.2 25.3-18.8 34c-7.4 5.5-13.2 13.6-13.2 22.8c0 12.8 10.4 23.2 23.2 23.2l56.8 0c26.5 0 48 21.5 48 48l0 56.8c0 12.8 10.4 23.2 23.2 23.2c9.2 0 17.3-5.8 22.8-13.2c8.7-11.6 20.7-18.8 34-18.8c26.5 0 48 28.7 48 64s-21.5 64-48 64c-13.3 0-25.3-7.2-34-18.8c-5.5-7.4-13.6-13.2-22.8-13.2c-12.8 0-23.2 10.4-23.2 23.2L384 464c0 26.5-21.5 48-48 48l-56.8 0c-12.8 0-23.2-10.4-23.2-23.2c0-9.2 5.8-17.3 13.2-22.8c11.6-8.7 18.8-20.7 18.8-34c0-26.5-28.7-48-64-48s-64 21.5-64 48c0 13.3 7.2 25.3 18.8 34c7.4 5.5 13.2 13.6 13.2 22.8c0 12.8-10.4 23.2-23.2 23.2L48 512c-26.5 0-48-21.5-48-48L0 343.2C0 330.4 10.4 320 23.2 320c9.2 0 17.3 5.8 22.8 13.2C54.7 344.8 66.7 352 80 352c26.5 0 48-28.7 48-64s-21.5-64-48-64c-13.3 0-25.3 7.2-34 18.8C40.5 250.2 32.4 256 23.2 256C10.4 256 0 245.6 0 232.8L0 176c0-26.5 21.5-48 48-48l120.8 0c12.8 0 23.2-10.4 23.2-23.2z"/></svg></span><span>Create a Puzzle</span></div></a>
    <a href="/solve-puzzles"><div class="leftlinks"><span><svg viewBox="0 0 384 512" width="13px"><path d="M297.2 248.9C311.6 228.3 320 203.2 320 176c0-70.7-57.3-128-128-128S64 105.3 64 176c0 27.2 8.4 52.3 22.8 72.9c3.7 5.3 8.1 11.3 12.8 17.7c0 0 0 0 0 0c12.9 17.7 28.3 38.9 39.8 59.8c10.4 19 15.7 38.8 18.3 57.5L109 384c-2.2-12-5.9-23.7-11.8-34.5c-9.9-18-22.2-34.9-34.5-51.8c0 0 0 0 0 0s0 0 0 0c-5.2-7.1-10.4-14.2-15.4-21.4C27.6 247.9 16 213.3 16 176C16 78.8 94.8 0 192 0s176 78.8 176 176c0 37.3-11.6 71.9-31.4 100.3c-5 7.2-10.2 14.3-15.4 21.4c0 0 0 0 0 0s0 0 0 0c-12.3 16.8-24.6 33.7-34.5 51.8c-5.9 10.8-9.6 22.5-11.8 34.5l-48.6 0c2.6-18.7 7.9-38.6 18.3-57.5c11.5-20.9 26.9-42.1 39.8-59.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0c4.7-6.4 9-12.4 12.7-17.7zM192 128c-26.5 0-48 21.5-48 48c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16s-7.2 16-16 16zm0 384c-44.2 0-80-35.8-80-80l0-16 160 0 0 16c0 44.2-35.8 80-80 80z"/></svg></span><span>Solve Puzzles</span></div></a>
<hr style="border: solid 0.5px black">
    <a href="/tour"><div class="leftlinks"><span><svg viewBox="0 0 512 512" width="15px"><path d="M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z"/></svg></span><span>Tour</span></div></a>
    <a href="#" id="active"><div class="leftlinks"><span><svg viewBox="0 0 640 512" width="15px"><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/></svg></span><span> Users</span></div></a>
    <a href="/tags"><div class="leftlinks"><span><svg viewBox="0 0 512 512" width="15px"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5L0 80C0 53.5 21.5 32 48 32l149.5 0c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg></span><span>Tags</span></div></a></div>
</div>
<div class='leftSectionBtn'>
<img src="/right_arrow.svg" width="20px">
</div>    
<div class="middleSection">
    <div class="middleSectionContent">
        <h1>Leaderboard</h1><hr>
        <div class='navButtons'>
        <?php
        $getAllTheUsersAdditionalDataSQL="SELECT * FROM user_additionaldata";
        $getAllTheUsersPrimaryDataSQL="SELECT * FROM user_primarydata";
        $getAllTheUsersActivityDataSQL="SELECT * FROM user_activity";
        $additionalData=$conn->execute_query($getAllTheUsersAdditionalDataSQL);
        $primaryData=$conn->execute_query($getAllTheUsersPrimaryDataSQL);
        $activityData=$conn->execute_query($getAllTheUsersActivityDataSQL);
        $totalUsers=$primaryData->num_rows;

        $sets=(int)($totalUsers/50);
        if($sets>1){
            for($i=0;$i<=$sets;$i++){
                if($i==0)
                echo "<button class='active' id='1'>1</button>";
                else echo "<button id='".($i+1)."'>".($i+1)."</button>";
            }   
        }
        ?>
        </div>
        <h2><span id='number'><?php echo $totalUsers;?></span> Users Registered</h2>
        <div class='criteria'>
<div class='tab activeTab'>Age</div>
<div class='tab'>Experience Points</div>
<div class='tab'>Puzzles Solved</div>
<div class='tab'>Puzzles Created</div>
<div class='tab'>Badges</div>
<div class='tab'>Reach</div>

        </div>
        <div class='listOfUsers'>
<?php
$position=1;
while($primaryrow=$primaryData->fetch_assoc()){
        $additionalrow=$additionalData->fetch_assoc();
        $activityrow=$activityData->fetch_assoc();
        $username=$primaryrow["username"];
        $userid=substr($username,4);
        
        echo "<div class='list'>
<div class='badged'>
<span class='position' id='number'>$position</span>
</div>
<div class='profileImage'><img src=\"/images/profile/".$additionalrow["image"]."\"></div>
<div class='name'><a href='/users/$userid'>".$primaryrow["name"]."</a></div>
<div class='accessoryData'>
<div class='data' title=\"Experience Points\"><span id='number'>".number_format($additionalrow["xp"])."</span><img class='smallImage' src=\"/images/tagActivity/star.svg\"></div>
<div class='data'><span id='number'>".$activityrow["puzzlesCreated"]."</span><span>Puzzles Created</span></div>
<div class='data'><span id='number'>".$activityrow["puzzlesSolved"]."</span><span>Puzzles Solved</span></div>

<div class='data badges'><span id='number'>".$primaryrow["bronzeBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/bronze.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["silverBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/silver.svg\"></div>
<div class='data badges'><span id='number'>".$primaryrow["goldBadge"]."</span><img class='smallImage' src=\"/images/tagActivity/gold.svg\"></div>
<div class='data'><span id='number'>".managePostDate($additionalrow["accountCreate"])."</span><span>Member Since</span></div>
</div>
</div>";
$position++;
}
?>
        </div>
    </div>
</div>

<div class="rightSection">
    <div class="rightSectionContent">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <div class="rightSectionBody">
        <h2>Leagues</h2>
    <p>Leagues would be seasonal leaderboard based on your recent activites. Starting soon. We will let you know about this update through a newsletter. Get subscribed today by submitting your email at the homepage.</p>
    <img src="/images/tagActivity/bronze-Tag.svg">
    <h1>Coming Soon...</h1>
</div></div>
</div>

<div class='rightSectionBtn'>
<img src="/left_arrow.svg" width="20px">
</div>
<div style="clear:both"></div>
</div>
<?php
echo file_get_contents($parent."/documents/footer.txt");
echo file_get_contents($parent."/documents/bottom-style.txt");
?>
</body>
<style>
@media (max-width: 1000px) {
    .leftSection{
        width:0px;
        overflow-x: hidden;
        transition: width 0.8s ease;
        padding:0;
        position:absolute;
        z-index: 1;
        height: 100%;
    }
    .middleSection{
        max-width: 100% !important;
        margin-left: 20px;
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
}

@media (max-width: 1290px){
    .rightSectionBtn img{ display: inline;}

    .rightSection{
    border-left: solid 1px black;
    bottom: 3.6vh;
    right:0;
    top: 0;
    overflow-y: auto;
    z-index: 1;
    position: absolute;
    padding: 0;
    width: 0px;
    transition: width 0.5s ease;
    }

    .middleSection{
        max-width: 90%;
    }
    .rightSection .closeBtn{
        display: block;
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

@media (max-width: 780px){
    .list{
        width: 750px;
    }
    .listOfUsers{
        overflow-x: auto;
    }
}

@media (max-width:410px){
    .criteria{
        display: grid;
        grid-template-rows: 1fr 1fr 1fr;
        grid-template-columns: 1fr 1fr 1fr;

    }
}
@media (max-width: 260px){
    .criteria{
        display: flex;
        flex-direction: column;
    }
}
@media (max-width: 275px){
    .inboxAndAchievements{
        display: none;
    }
}
</style>

</html>
