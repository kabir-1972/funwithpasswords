<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Create Puzzles with Passwords | Share with Friends and Solve Theirs</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="rightHeaderProfile.css"> <link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Have fun with different types of passwords. Create puzzles to crack passwords by yoursef, share it with your friends and have fun."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="logo.svg" type="image/svg+xml">
<?php
require "dbconnect.php";
require "checkCompletedAchievements.php";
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

$xp=0;
if($username!=""){
$additionalData="SELECT xp FROM user_additionaldata WHERE `username`='$username'";
$result=$conn->execute_query($additionalData);
if($result->num_rows>0) $xp=$result->fetch_assoc()["xp"];
}
if($xp>0)
echo "<script src=\"https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js\"></script>";
?>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
</head>
<body>
<?php
if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents("documents/cookie-text.txt");?>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<header>
<div class='leftHeader'>
    <a href="https://funwithpasswords.com"><div class='headerImages'>
    <img src="logo.svg" class="logo-svg">
    <img src="header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'>
<?php require "users/lookForMessagesOutsideProfile.php";?>
</div>
</header>
<div id="myModal" class="modalForAccount"></div>
<section class='topSection'>
<div class="topDiv">
<div class='h1Container'>
<h1 class='leftH1'>Welcome to Fun with Passwords!</h1></div>
<p >Create Password Cracking Puzzles by Yourself. Share with your friends, earn reputation, brainstorm your ideas, unleash your creativity with just one thing. Yes. Passwords it is. Just simple Passwords.</p><br>
</div>
<div class="passwordDiv"><br>
        <h3>Let's Welcome You With Our First Password</h3><hr class='top_hr'><br>
    <div class="passwordContent">
<input type="text" id="passWordInput" onchange="checkForPosition()"><div class="labelline" id="labellineId">Start with a Password</div>
<button class="passwordCheckBtn" onclick="checkthePassword()">Check Password</button>
</div>
<br>
<div class="conditionsDiv">
<p>Conditions Met [<span id='conditionsNumbering'>0/6</span>]</p>
<div class="progress-bar"><div id='progressBar' class="progress-bar-fill"></div></div><br>
<div class="conditionsStatistics">

<div class="diamond"><img src="lock.svg" id="locks"></div>
<div class="diamond"><img src="lock.svg" id="locks"></div>
<div class="diamond"><img src="lock.svg" id="locks"></div>
<div class="diamond"><img src="lock.svg" id="locks"></div>
<div class="diamond"><img src="lock.svg" id="locks"></div>
<div class="diamond"><img src="lock.svg" id="locks"></div>
</div>
<p id='comment'></p>
<hr><hr>
<p id='conditionsContent'></p><br><br>
</div>

</div>
<section>
<div class="promptDiv">
<div class="leftPrompt">
<div class='h1Container'><h1 id='leftH1'></h1><span id="typed-cursor"></span></div>
<div style="min-height: 100px;">
<p >Create a Puzzle Combining different tags. Receive Peoples Upvotes and Reputations. Choose Selected Tags, Make Unique and Creative Puzzles to Start a Competition of Password Hunting. Thousands of player have already joined. Are you ready to rock the party? We are always here to Welcome You.<br><br>
</p>
</div>
<a href="create-a-puzzle">Create A Puzzle</a><br><br>
</div>
<div class="rightPrompt">
<div class='h1Container'><h1 id='rightH1'></h1><span id="typed-cursor-2"></span></div>
<div style="min-height: 100px;">
<p>Puzzles made from curious-calculative minds have been waiting for you to be solved. One Puzzle can be solved more than once. Join thousand of players around the world, find puzzles that has suitable tags to charm your mind and get things going. So what are you waiting for? Click that button.<br><br></p>
</div>
<a href="solve-puzzles">Solve Puzzles</a><br><br>
</div>
</div>
</section>
<div>

</div>

</section>
<div class="midDiv"><br>
<div class="midDivContent">
<div class="midDivText">    
<h2>&emsp;What is this Password Cracking Thing?</h2><br>
<p>Well, it is almost similiar to guessing-and-trying quizzes. There would be different clues, you think and think and present us with your thought and if that matches, you would be given the next clue to try. Once you match all the clues and find a suitable password, there it is. We have found a winner and it is you. Well, obviously there would some password cracking games that would have more than one password as an answer. Feel free to have that as an answer too. For a more detailed study, take a <a href="tour">tour</a>.</p><br><br>
</div>
</div>
</section>
<section>
<div class="websiteInfoDiv">
<div class="leftWebsiteInfo" id="leftWebsiteInfo">
    <div class="leftWebsitePara">
        <div>
<p style="font-size: 30px; font-weight: 600">Puzzles Statistics</p>
        <hr></div>
<div class="StatisticsPara">
<?php
require "dbconnect.php";

$getOverallSolvedPuzzleDataSQL="SELECT * FROM `questions` WHERE `solves`>0";
$getOverallSolvedPuzzleData=$conn->execute_query($getOverallSolvedPuzzleDataSQL);
$solvedPuzzle=$getOverallSolvedPuzzleData->num_rows;

$getOverallSolvedPuzzleDataSQL="SELECT * FROM `questions`";
$getOverallSolvedPuzzleData=$conn->execute_query($getOverallSolvedPuzzleDataSQL);
$allPuzzle=$getOverallSolvedPuzzleData->num_rows;
if($allPuzzle==0) $allPuzzle=1;
$totalAttempts=0;

$red=100*number_format(($solvedPuzzle)/($allPuzzle),2);
$green=100-$red;

while($row=$getOverallSolvedPuzzleData->fetch_assoc())
    $totalAttempts+=$row["attempts"];

$getUserDataSQL="SELECT * FROM `user_primarydata`";
$getUserData=$conn->execute_query($getUserDataSQL);
$totalNumberOfUsers=$getUserData->num_rows;


?>
<p>Total Puzzles Made: <span class='number'><?php echo $allPuzzle;?></span></p>
<p>Total Puzzles Solved: <span class='number'><?php echo $solvedPuzzle;?></span></p>
<p>Total Attempts to Solve Puzzles: <span class='number'><?php echo $totalAttempts;?></span></p>
<p>Total Number of Registered Users: <span class='number'><?php echo $totalNumberOfUsers;?></span></p>
<div class="Statistics-Pie-Chart" id="statPieChart"
style="background: conic-gradient(#2DB079 0% <?php echo $red; ?>%, #D91D57 <?php echo $red; ?>%);"></div>
<div class="Pie-Chart-Circle"></div>
<div class="StatisticsPara">
<div class="legendNotationParagraphs">
<p><span class='Legend' id='solvedPuzzlesLegend'></span> Solved Puzzles <span style="font-family: Lato"><?php echo $red;?></span>%</p>
<p><span class='Legend' id='unsolvedPuzzlesLegend'></span> Unsolved Puzzles <span style="font-family: Lato"><?php echo $green;?></span>%</p>
</div>
</div>
</div>
</div><br>
</div>
<div class="rightWebsiteInfo" id="rightWebsiteInfo">
    <div class="leftWebsitePara"><div>
    <p style="font-size: 30px; font-weight: 600">Tag Statistics</p>
        <hr></div>
<div class="StatisticsPara">
<?php
$getTopUsageTagsDataSQL="SELECT * FROM `tags_data` ORDER BY `tag_usage` DESC";
$getTopUsageTagsData=$conn->execute_query($getTopUsageTagsDataSQL);
$topTagsData=$getTopUsageTagsData->fetch_assoc();

$getLeastUsageTagsDataSQL="SELECT * FROM `tags_data` ORDER BY `tag_usage` ASC";
$getLeastUsageTagsData=$conn->execute_query($getLeastUsageTagsDataSQL);

$getTopWatcherUsageTagsDataSQL="SELECT * FROM `tags_data` ORDER BY `tag_watchers` DESC";
$getTopWatcherUsageTagsData=$conn->execute_query($getTopWatcherUsageTagsDataSQL);

?>
<p>Most Used Tag: <span class='tag'><?php echo $topTagsData["tag_name"]?></span></p>
<p>Least Used Tag: <span class='tag'><?php echo $getLeastUsageTagsData->fetch_assoc()["tag_name"]?></span></p>
<p>Tag with Most Watchers: <span class='tag'><?php echo $getTopWatcherUsageTagsData->fetch_assoc()["tag_name"]?></span></p>
<p>Total Number of Tags at Present: <span class='number'>120</span></p>
<?php
$getTopUsageTagsDataSQL="SELECT * FROM `tags_data` ORDER BY `tag_usage` DESC";
$getTopUsageTagsData=$conn->execute_query($getTopUsageTagsDataSQL);        
$totalTagUsage=0;

while($row=$getLeastUsageTagsData->fetch_assoc())
    $totalTagUsage+=$row["tag_usage"];

    if($totalTagUsage==0) $totalTagUsage=1;

$getTopUsageTagsDataSQL="SELECT * FROM `tags_data` ORDER BY `tag_usage` DESC";
$getTopUsageTagsData=$conn->execute_query($getTopUsageTagsDataSQL);
$topFiveUsages=[];     
$topFivePercentages=[];
$topFiveTagsNames=[];
$i=0;
while($row=$getTopUsageTagsData->fetch_assoc()){
    array_push($topFiveUsages,$row["tag_usage"]);
    array_push($topFiveTagsNames,$row["tag_name"]);
    array_push($topFivePercentages,$row["tag_usage"]);
    $i++;
    if($i>=4) break;
}
$topFiveUsages[4]=$totalTagUsage-($topFiveUsages[0]+$topFiveUsages[1]+$topFiveUsages[2]+$topFiveUsages[3]);
for($i=0;$i<count($topFivePercentages);$i++)
    $topFivePercentages[$i]=100*($topFivePercentages[$i]/$totalTagUsage);
    $topFivePercentages[4]=100-($topFivePercentages[0]+$topFivePercentages[1]+$topFivePercentages[2]+$topFivePercentages[3]);
    ?>

<div class="pieDiv">    
<div class="pieChartHolder">
<div class="Tag-Pie-Chart" id="statPieChart"
style="background: conic-gradient(#2DB079 0% <?php echo $topFivePercentages[0]?>%,#D91D57 <?php echo $topFivePercentages[0]?>% <?php echo ($topFivePercentages[0]+$topFivePercentages[1])?>%,darkslateblue <?php echo ($topFivePercentages[0]+$topFivePercentages[1])?>% <?php echo ($topFivePercentages[0]+$topFivePercentages[1]+$topFivePercentages[2])?>%,aliceblue <?php echo $topFivePercentages[0]+$topFivePercentages[1]+$topFivePercentages[2]?>% <?php echo $topFivePercentages[0]+$topFivePercentages[1]+$topFivePercentages[2]+$topFivePercentages[3]?>%,sandybrown <?php echo $topFivePercentages[0]+$topFivePercentages[1]+$topFivePercentages[2]+$topFivePercentages[3]?>%);"
></div>
<div class="Pie-Chart-Circle"></div>
</div>

<div class="StatisticsPara">
    
<div class="tagStatisticsDiv"><div class="blocks green"></div><span class="gpercentageData"><?php echo number_format($topFivePercentages[0],3)?>%</span></div>
<div class="tagStatisticsDiv"><div class="blocks red"></div><span class="rpercentageData"><?php echo number_format($topFivePercentages[1],3)?>%</span></div>
<div class="tagStatisticsDiv"><div class="blocks blue"></div><span class="bpercentageData"><?php echo number_format($topFivePercentages[2],3)?>%</span></div>
<div class="tagStatisticsDiv"><div class="blocks white"></div><span class="wpercentageData"><?php echo number_format($topFivePercentages[3],3)?>%</span></div>
<div class="tagStatisticsDiv"><div class="blocks brown"></div><span class="brpercentageData"><?php echo number_format($topFivePercentages[4],3)?>%</span></div>
</div></div>

<div class="legendNotationParagraphs2">
<p><span class='Legend' id='tag1'></span> <?php echo $topFiveTagsNames[0]?> <span class="number">(<?php echo $topFiveUsages[0];?>)</span></p>
<p><span class='Legend' id='tag2'></span> <?php echo $topFiveTagsNames[1]?> <span class="number">(<?php echo $topFiveUsages[1];?>)</span></p>
<p><span class='Legend' id='tag3'></span> <?php echo $topFiveTagsNames[2]?> <span class="number">(<?php echo $topFiveUsages[2];?>)</span></p>
<p><span class='Legend' id='tag4'></span> <?php echo $topFiveTagsNames[3]?> <span class="number">(<?php echo $topFiveUsages[3];?>)</span></p>
<p><span class='Legend' id='tag5'></span> others <span class="number">(<?php echo $topFiveUsages[4];?>)</span></p>
</div></div></div></div><br></div>

<div class="finalSection">
<div class="contactSection">
    <div class="contactContent">
        <div class="contactImages">
    <img src="/images/tagActivity/contacts-icon.svg" class="contactImage2">
    <img src="/images/tagActivity/contacts.svg" class="contactImage">
        </div>
<p>Get connected to us on social media.</p>
<a href="https://www.facebook.com/profile.php?id=61551054710073"><p class="FacebookParagraph">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="12px" id="contactIconFacebook"><path class="contactIconFacebookPath" d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z" fill="white"/></svg>    
&emsp;&emsp;Facebook</p></a>
<a href="https://t.me/mrk_stud"><p class="TelegramParagraph"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" width="20px" id="contactIconTelegram"><path class="contactIconTelegramPath" d="M248 8C111 8 0 119 0 256S111 504 248 504 496 393 496 256 385 8 248 8zM363 176.7c-3.7 39.2-19.9 134.4-28.1 178.3-3.5 18.6-10.3 24.8-16.9 25.4-14.4 1.3-25.3-9.5-39.3-18.7-21.8-14.3-34.2-23.2-55.3-37.2-24.5-16.1-8.6-25 5.3-39.5 3.7-3.8 67.1-61.5 68.3-66.7 .2-.7 .3-3.1-1.2-4.4s-3.6-.8-5.1-.5q-3.3 .7-104.6 69.1-14.8 10.2-26.9 9.9c-8.9-.2-25.9-5-38.6-9.1-15.5-5-27.9-7.7-26.8-16.3q.8-6.7 18.5-13.7 108.4-47.2 144.6-62.3c68.9-28.6 83.2-33.6 92.5-33.8 2.1 0 6.6 .5 9.6 2.9a10.5 10.5 0 0 1 3.5 6.7A43.8 43.8 0 0 1 363 176.7z" fill="white"/></svg>&emsp;&emsp;Telegram</p></a>
<a href="https://www.instagram.com/mrkstudio_71/"><p class="InstagramParagraph">
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="15px" id="contactIconInstagram"><path class="contactIconInstagramPath" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg>&emsp;&emsp;Instagram</p></a>
</div></div>
<div class="newsletterSection">
    <div class="newsletterContent">
<p class="newsletterPara"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="25px"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z" fill="cadetblue"/></svg><span style="font-size: clamp(12px, 5vw, 25px)">Receive Emails from Us</span></p>
<input placeholder="Enter your email" id="newsletterEmail">&emsp;&emsp;
<button onclick="sendEmail()">Submit</button>
<p>Remain subscribed to our community to let yourself be aware about different kinds of events, contests, announcements and other notices from the community moderators.</p>
</div></div>
</div>
    
</section>
<?php
echo file_get_contents("documents/footer.txt");
echo file_get_contents("documents/bottom-style.txt");
?>
<script src="index-script.js" defer></script>
<script src="rightHeaderProfileOutside.js"></script>
<style>
@media (max-width: 940px) {
    h1{font-size: 5vw;}
.leftWebsiteInfo,.rightWebsiteInfo,.contactSection,.newsletterSection{
    width:100%;
}
.leftWebsitePara{
    width:90%;
}
.finalSection{
    display: block;
}
.websiteInfoDiv{
    display: block;
}
.newsletterContent{
    width:80%;
    margin: auto;
}
}

@media (max-width: 900px){
    .promptDiv{
        flex-direction: column;
    }
    .leftPrompt{
        width:100%;
    }
    .rightPrompt{
        width: 100%;
    }

}

@media (max-width:610px){
.header-svg{
    display: none;
}
.leftHeader{margin-left: 5%;}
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
</body>
</html>