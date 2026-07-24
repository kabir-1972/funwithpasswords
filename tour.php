<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Tour | Take a tour of our site</title> <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"><link rel="stylesheet" href="tour-style.css"><link rel="stylesheet" href="rightHeaderProfile.css"> <link rel="preconnect" href="https://fonts.googleapis.com"><script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Have fun with different types of passwords. Create puzzles to crack passwords by yoursef, share it with your friends and have fun."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="logo.svg" type="image/svg+xml">
<script src="/rightHeaderProfileOutside.js" defer></script>
</head>
<body>
<?php

require "dbconnect.php";
$username="";
$userlogin=checkForLogin();
require "checkCompletedAchievements.php";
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

if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents("documents/cookie-text.txt");?>
<header>
<div class='leftHeader'>
<a href="https://funwithpasswords.com">
    <div class='headerImages'>
    <img src="logo.svg" class="logo-svg">
    <img src="header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'><?php require "users/lookForMessagesOutsideProfile.php";?></div>
</header>

<div class="bunchOfSections">
<div class="leftSection">
<div class="leftSectionNavigationBar">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <a href="https://funwithpasswords.com"><div class='leftLinks'><span><svg viewBox="0 0 576 512" width="15px"><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg></span><span>Home</span></div></a>
    <a href="create-a-puzzle"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M192 104.8c0-9.2-5.8-17.3-13.2-22.8C167.2 73.3 160 61.3 160 48c0-26.5 28.7-48 64-48s64 21.5 64 48c0 13.3-7.2 25.3-18.8 34c-7.4 5.5-13.2 13.6-13.2 22.8c0 12.8 10.4 23.2 23.2 23.2l56.8 0c26.5 0 48 21.5 48 48l0 56.8c0 12.8 10.4 23.2 23.2 23.2c9.2 0 17.3-5.8 22.8-13.2c8.7-11.6 20.7-18.8 34-18.8c26.5 0 48 28.7 48 64s-21.5 64-48 64c-13.3 0-25.3-7.2-34-18.8c-5.5-7.4-13.6-13.2-22.8-13.2c-12.8 0-23.2 10.4-23.2 23.2L384 464c0 26.5-21.5 48-48 48l-56.8 0c-12.8 0-23.2-10.4-23.2-23.2c0-9.2 5.8-17.3 13.2-22.8c11.6-8.7 18.8-20.7 18.8-34c0-26.5-28.7-48-64-48s-64 21.5-64 48c0 13.3 7.2 25.3 18.8 34c7.4 5.5 13.2 13.6 13.2 22.8c0 12.8-10.4 23.2-23.2 23.2L48 512c-26.5 0-48-21.5-48-48L0 343.2C0 330.4 10.4 320 23.2 320c9.2 0 17.3 5.8 22.8 13.2C54.7 344.8 66.7 352 80 352c26.5 0 48-28.7 48-64s-21.5-64-48-64c-13.3 0-25.3 7.2-34 18.8C40.5 250.2 32.4 256 23.2 256C10.4 256 0 245.6 0 232.8L0 176c0-26.5 21.5-48 48-48l120.8 0c12.8 0 23.2-10.4 23.2-23.2z"/></svg></span><span>Create a Puzzle</span></div></a>
    <a href="solve-puzzles"><div class='leftLinks'><span><svg viewBox="0 0 384 512" width="13px"><path d="M297.2 248.9C311.6 228.3 320 203.2 320 176c0-70.7-57.3-128-128-128S64 105.3 64 176c0 27.2 8.4 52.3 22.8 72.9c3.7 5.3 8.1 11.3 12.8 17.7c0 0 0 0 0 0c12.9 17.7 28.3 38.9 39.8 59.8c10.4 19 15.7 38.8 18.3 57.5L109 384c-2.2-12-5.9-23.7-11.8-34.5c-9.9-18-22.2-34.9-34.5-51.8c0 0 0 0 0 0s0 0 0 0c-5.2-7.1-10.4-14.2-15.4-21.4C27.6 247.9 16 213.3 16 176C16 78.8 94.8 0 192 0s176 78.8 176 176c0 37.3-11.6 71.9-31.4 100.3c-5 7.2-10.2 14.3-15.4 21.4c0 0 0 0 0 0s0 0 0 0c-12.3 16.8-24.6 33.7-34.5 51.8c-5.9 10.8-9.6 22.5-11.8 34.5l-48.6 0c2.6-18.7 7.9-38.6 18.3-57.5c11.5-20.9 26.9-42.1 39.8-59.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0c4.7-6.4 9-12.4 12.7-17.7zM192 128c-26.5 0-48 21.5-48 48c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16s-7.2 16-16 16zm0 384c-44.2 0-80-35.8-80-80l0-16 160 0 0 16c0 44.2-35.8 80-80 80z"/></svg></span><span>Solve Puzzles</span></div></a>
<hr style="border: solid 0.5px black">
    <a href="tour" id="active"><svg viewBox="0 0 512 512" width="15px"><path d="M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z"/></svg>Tour</a>
    <a href="/users/all-users"><svg viewBox="0 0 640 512" width="15px"><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/></svg>Users</a>
    <a href="tags" ><svg  viewBox="0 0 512 512" width="15px"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5L0 80C0 53.5 21.5 32 48 32l149.5 0c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg>Tags</a></div>
</div>
<div class='leftSectionBtn'>
<img src="right_arrow.svg" width="20px">
</div>

<div class="middleSection">
    <div class="middleSectionContent">
<p class='title'>Welcome to Fun with Passwords</p>
<p class='heading'>This site is all about creating puzzles based with passwords, solving others' puzzles. No chit-chat and distractions. Unleash your creativity by creating puzzles, but this time, mixed up with passwords.</p>
<hr>
<p class='subtitle'>Create Puzzles and Solve Puzzles from Others</p>
<div class='introDiv'>
<div class='introDivLeft'>
Only Puzzles and Solutions. Create Puzzles, Share it with People. This site is more like a game, that has achievements and keeps you tracked down to how much you have contributed for the site.
<div class='imageTrack'>
<div class='topImageTrack'>
<span><img src="/images/tagActivity/puzzleIcon.svg" width="50px"></span><span class='imageTrackText'>Just Puzzles...</span></div>
<div class='btmImageTrack'>
<span><img src="/images/tagActivity/lightbulb.svg" width="50px"></span><span class="imageTrackText"> ... and Answers</span></div>
</div>
<h4>Attribution in Using Our Puzzle</h4>
<p class='smallText'>We love creating unique and engaging puzzles for everyone to enjoy! If you wish to share, use, or republish any of the puzzles from our site, we kindly ask you to provide proper attribution. This helps us continue creating quality content and acknowledges the effort put into each puzzle.</p>
<h4>Attribution in Using Other's Puzzles</h4>
<p class='smallText'>While using others' puzzles in yours, make sure you can proper attribution to them. You can take help from different puzzle creating sites and implement them here, but it is really a necessity to ensure that the contributors have been properly mentioned. Lack of proper citation and attribution may lead to a temporary ban to permanent ban on your account.</p>
</div>

<div class='introDivRight'>
<div class="middleRightSection">
    <svg class="voteUp" viewBox="0 0 10.2 10.2" width="45px" height="45px">
<style type="text/css">
	.st0{fill:#ffffff;stroke:#000000;stroke-width:0.1538;stroke-miterlimit:10;}
	.upvote{fill:#414042;}
</style>
<circle class="st0" cx="5.1" cy="5.1" r="5"></circle>
<polygon class="upvote" points="5.1,2.1 2.8,6 7.3,6 "></polygon>
</svg>
    <div class="score" id="number">0</div>
    <svg class="voteDown" viewBox="0 0 10.2 10.2" width="45px" height="45px" xml:space="preserve">
<style type="text/css">
	.st1{fill:#ffffff;stroke:#000000;stroke-width:0.1538;stroke-miterlimit:10;}
	.downvote{fill:#414042;}
</style>
<circle class="st1" cx="5.1" cy="5.1" r="5"></circle>
<polygon class="downvote" points="5.1,7.3 7.3,3.4 2.8,3.4 "></polygon>
</svg>
<div title="Puzzle Is Saved" class="saveIcon"><svg x="0px" y="0px" viewBox="0 0 397.1 514.2" width="11px" height="20px">
<style type="text/css">
	.save{fill:none;stroke:#313942;stroke-width:47.5634;stroke-miterlimit:10;}
</style>
<path class="save" d="M330.3-15H66.8C42.5-15,22.9,6.2,22.9,32.4v435.2c0,8.9,4.6,17,11.9,21.1c7.3,4.1,16.1,3.4,22.8-1.8l141-108.8
	l141,108.8c6.7,5.1,15.5,5.8,22.8,1.8c7.3-4.1,11.9-12.2,11.9-21.1V32.4C374.2,6.2,354.6-15,330.3-15z"></path>
</svg>
</div>
<div title="You Attempted to Solve the Puzzle For the First time, on Oct-16 at 15:31"><svg x="0px" y="0px" viewBox="0 0 16.3 21" width="30px" height="25px">
        <path d="M15,5.2c0.2,0,0.3,0.1,0.5,0.2c0.2,0.2,0.2,0.7,0,0.9l-9.2,9.2c-0.1,0.1-0.3,0.2-0.4,0.2s-0.4-0.1-0.4-0.2l-4.6-4.6l0,0l0,0c-0.1-0.1-0.2-0.2-0.2-0.4c0-0.2,0-0.3,0.1-0.4C0.8,10,1,9.9,1.2,9.9s0.4,0.1,0.4,0.2l3.8,3.8l0.4,0.4l0.4-0.4l8.4-8.4C14.7,5.3,14.9,5.2,15,5.2 M15,4.7c-0.3,0-0.6,0.1-0.8,0.4l-8.4,8.4L2,9.7C1.8,9.5,1.5,9.4,1.2,9.4S0.6,9.5,0.4,9.7C0,10.1,0,10.9,0.5,11.3l4.6,4.6c0.2,0.2,0.5,0.3,0.8,0.3s0.6-0.1,0.8-0.3l9.2-9.2c0.4-0.4,0.4-1.2,0-1.6C15.6,4.8,15.3,4.7,15,4.7L15,4.7z"></path>
        </svg></div>
</div>
<div class="puzzleBody ">    
<h1>Violet Puzzle</h1>
<p class="description">A tiny puzzle, probably one of the oldest puzzles, made up of a bit of wordle, number conditionining and position conditioning. Enjoy.</p>
<div class="puzzleTags">
<a href="/tags#wordle"><span class="tag">wordle</span></a>
<a href="/tags#image"><span class="tag">image</span></a>
<a href="/tags#english-grammar"><span class="tag">english-grammar</span></a>
</div>
<div class="profile">
<div class="puzzleOptions">
<span>Share</span>
<span>Follow</span>
<span>Flag</span>
<span>Edit</span>
</div>
</div>
<div class="commentArea">

<div class="userComment" id="userComment41">
    <div class="cmntVoteFlag">
    <button><svg aria-hidden="true" id="41" width="18" height="18" viewBox="0 0 18 18"><path class="upvoteFlag" d="M3 2v14h2v-6h3.6l.4 1h6V3H9.5L9 2z"></path></svg>
    </button>
    </div>    
    <div class="userCommentBody">
    <span>An intriguing puzzle that challenges both logic and creativity! It has just the right balance of complexity to keep you engaged without feeling overwhelmed. Every clue is a breadcrumb that pulls you deeper, and the 'aha' moment at the end...</span>
    </div>
</div>
    <p class="addCommentSpan">Add a Comment</p>

</div>
</div>

</div>
</div>
<hr>
<p class='subtitle'>Tags: How Do They Help?</p>
<p>Tags are attributes attached to code that help you shape your puzzle. A puzzle must have at least one tag and can have any number of tags that's necessary as per demand, depending on the person who created the puzzle. Tags can be used for a filter too. You can watch tags and unwatch tags, as per your choice.</p>
<div class='textTrack'>
<div>
<h4>Tags You Watch</h4>
<p>You may have a seperate liking for some sort of tags and may mark them watched. Tags that are marked watched are considered to be more prioritized and the system sorts the question out first and presents them to you before other questions. Tags you have marked to be watched are found on the page of <a href="solve-a-puzzle">answering puzzles</a>.
</p></div>
<div>
<h4>Tags You Do Not</h4>
<p>There might be several tags that you might unappealing to your taste, like <span class='tag'>mathematics</span>, <span class='tag'>physics</span> etc. In that case, you can mark them unwatched. Unwatched tags are least prioritized and puzzles made on that tags would be shown to you sure, but with a different opacity than the original one. Tags you have marked to be unwatched are found on the page of <a href="solve-a-puzzle">answering puzzles</a>.</p></div></div><hr>
<p class='subtitle'>Puzzles: Ways to Solve Them</p>
<div class='textTrack2'>
<div>
<h4>Attempts and Views</h4>
<p>Whenever, you <b>visit any puzzle</b>, each IP Address (logged in or not) accounts for a view count for that puzzle. Each IP address visit is counted only once for that puzzle in its entire lifetime. Whenever you start solving any puzzle, an attempt to solve that puzzle is counted. Numerous attempts can be counted from each user. Once, you have finished solving the puzzle, you can try solving the puzzle again for a memory refresh, obviosuly, but the attempts are not counted anymore. The ratio of attempts taken and the number of solutions of a puzzle defines how hard the puzzle is. We find it necessary to challenge the user by explicitly showing them the percentage of hardness of a puzzle.</p></div>
<div style="display: flex;">
<p>$$\text{Hardness of a Puzzle}=1-\frac{\text{Number of Solves}}{\text{Number of Attempts}}$$</p></div></div><hr>
<p class='subtitle'>Puzzle Edits: Whenever Necessary</p>
<p class='para'>You can edit the puzzle whenever you think it is necessary. The person who created the puzzle can only edit the body of it, while you can change the tags. The puzzle cannot be edited after it has been solved at least once. You cannot add any other conditions of the puzzle during its edits, only changing the title, description and the setup conditions are allowed.</p><hr>
<p class='subtitle'>Earning Experience Points</p>
<p>Experience points, or XPs in short are the only way that measures your contribution to the site. There are four ways that earns XP:</p>
<div class='xpTrack'>
<div class='profile'>
<div class="profileContent">
<div class='profileImage'><img src="/images/tagActivity/account.svg"></div>
<div class='profileData'>
<p>Admin</p>
<div class='profileBadges'>
<div title="Experience Points"><img src="/images/tagActivity/star.svg">1,972</div>
<div title="Gold Badges"><img src="/images/tagActivity/gold.svg">4</div>
<div title="Silver Badges"><img src="/images/tagActivity/silver.svg">12</div>
<div title="Bronze Badges"><img src="/images/tagActivity/bronze.svg">35</div></div>
</div>    
</div>
</div>
<div class="xpWrapper">
<div><span><img src="/images/tagActivity/star.svg">+5</span><p class='xpTrackPara'>Getting Your Puzzle Solved</p></div>
<div><span><img src="/images/tagActivity/star.svg">+15</span><p class='xpTrackPara'>Solving a Puzzle</p></div>
<div><span><img src="/images/tagActivity/star.svg">+10</span><p class='xpTrackPara'>Getting Upvoted on your Puzzle</p></div>
<div><span class='red'><img src="/images/tagActivity/star.svg">-2</span><p class='xpTrackPara'>Getting Downvoted on your Puzzle</p></div>
<div><span class='achievementSpan'><img src="/images/tagActivity/star.svg"><span class="alignCenter">+Depends</span></span><p class='xpTrackPara'>Completing Achievements</p></div>
</div></div>
<p>As you earn Experience Points, you unlock more privileges. As the list goes by:</p>
<div class='privilege'>
<table>
<tr><th>Experience Points</th><th>Privilege</th></tr>
<tr><td>25</td><td>Include Mathematics In Your Puzzles</td></tr>
<tr><td>50</td><td>Comment on Other People's Post</td></tr>
<tr><td>75</td><td>Include Image-Slide in Puzzles for your Posts</td></tr>
<tr><td>100</td><td>Include up to <span id='number'>18</span> Conditions in your Puzzles</td></tr>
<tr><td>125</td><td>Include Wordle for your Puzzles</td></tr>
<tr><td>300</td><td>Include up to <span id='number'>15 Images in your Puzzles</td></tr>
<tr><td>500</td><td>Include up to <span id='number'>20</span> Conditions in your Puzzles</td></tr>
<tr><td>750</td><td>Include up to <span id='number'>18 Images in your Puzzles</td></tr>
<tr><td>1000</td><td>Create Extra Tags.</td></tr>
<tr><td>1250</td><td>Include up to <span id='number'>25 Conditions in your Puzzles</td></tr>
<tr><td>1500</td><td>Include up to <span id='number'>20</span> Images in your Puzzles</td></tr>
</table>
</div>
<hr>
<p class="subtitle">Bounties: To Appreciate Your Wit</p> 
<p>Bounty is a kcertain amount of experience points that a puzzle author awards you after you complete solving their puzzles. You can start bounty on our puzzle and wait for people to solve. There are three tiers of bounty and all of them lasts for seven days:</p>
<h3>General Tier Bounty</h3>
<p>This type of bounty has equal share of experience points for each win. Just declare the number of people you want to send the reward to and the amount of experience points per reward. You are all set.</p>
<h3>Tier 1 Bounty</h3>
<p>For a Tier-1 Bounty, there can be different experience points set for the first three solves and same amount of experience points for the next solvers. You need to select the amount of experience points you will send as a reward explicitly for the first three solvers and then you need to set the number of solvers and experience points as a award for the rest.</p>
<h3>Tier 2 Bounty</h3>
<p>For a Tier-2 Bounty, there can be different experience points set for the first five solves and same amount of experience points for the next solvers. You need to select the amount of experience points you will send as a reward explicitly for the first five solvers and then you need to set the number of solvers and experience points as a award for the rest.</p>
<p>After you have declared a bounty, expericence points of yours would be locked for the bounty. The bounty always is kept active for seven days, always ending at <span id='number'>0:00</span> [UTC time] at the end of the seventh day. After the time has passed, bounty is made deactivated and any experience points that has not been awarded would be refunded to you. Note that, any experience points once awarded on bounty from you, would never be refunded.</p>

<p class="subtitle">Unlock Badges by Completing Achievements</p>
<div class='achievements'>
<div><p>The more you play with our site, the more you complete our achievements. Take a full list of our achievements here. Finishing each of the achievements, presents you with a bronze, silver and eventually a golden fire-badge, a small gift from the community to commemorate your contribution regarding our site. The badges are shown in your profile.</p></div>
<div class='badges'>
<div class='badgeInfo'><span><img src="/images/tagActivity/bronze.svg"></span><span>For slight effort and mild contribution</span></div>
<div class='badgeInfo'><span><img src="/images/tagActivity/silver.svg"></span><span>For commendable activity and notable contribution.</span></div>
<div class='badgeInfo'><span><img src="/images/tagActivity/gold.svg"></span><span>For exceptional labour and outstanding contribution</span></div>
</div>
</div>

<p class='subtitle'>Media: How to use Them?</p>
<p>Media, more specifically photos and images can make a puzzle way more attractive and challenging. So, it is necessary to know and surely, to remember, what sorts of image are allowed here?</p>
<ul>
<li><b>Advertisements:</b> Fortunately [or not, perhaps?], we allow images that may incur promotion or lead to any sort of advertisements. You are free to use any image you want, unless it violates our terms and conditions.</li>
<li><b>Adult Imagery and Nudity:</b> We are striclty setting a bound of not allowing any sort of nudity in our website. Moreover, any sort of other adult content, like any text or photo that supports racism, dark humour or questionable sarcasm are to be strictly monitored. You are highly requested to stay aloof from these sort of uploads.</li>
<li><b>Unwanted Attacks:</b>Image that causes unwanted attacks, like QR codes to unknown or unauthorized sites and services are not allowed. Those puzzles would be removed without any prior notice.</li>
</ul>

<p class='subtitle'>Suspensions: Way to Warn People</p>
<p>Any violation of our <a href="/terms">terms and conditions</a> may lead to a suspension of your account. While you are suspended, you cannot create, vote or solve any puzzles. Even, you cannot comment on puzzles nor start a bounty. You can delete comments and posts, though, if needed. Suspension, at the first term, are usually 7 days long. Later, they are extended to 14 days and then 4 weeks. After this threshold is reached, the user is permanently deleted from our server with the records, but the puzzles stay as it is.</p>
<p>If you are suspended, your experience points is shown as 1. After the suspension period is over, it is restored to the previous value, after calculation, if necessary.</p>
<p class='subtitle'>List of Achievements</p>
<div class='achievementsList'>
<div class='achieveTitle'>
<div class="active">Overall</div>
<div>Creating Puzzle</div>
<div>Solving Puzzle</div>
</div>
</div>
<div class='numberOfAchievements'>Total <span id='number'>20</span> Achievements</div>
<div class="listOfAchievements">
<?php
require "printAchievementsLists.php";

?>
</div>

</div></div></div>
<?php
echo file_get_contents("documents/footer.txt");
echo file_get_contents("documents/bottom-style.txt");
?>
</body>
<style>
@media (max-width: 730px){
    .introDiv{
        flex-direction: column;
    }
    .puzzleBody .description{
        width: 100%;
    }
}    
@media (max-width: 1280px) {
    .leftSection{
    bottom: 0vh;
    top: 50px;
    overflow-y: auto;
    z-index: 1;
    position: fixed;
    padding: 0;
    width: 0px;
    transition: width 0.5s ease;
    background: white;
    }
    .middleSection{
        max-width: 80%;
        margin: auto;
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
@media (max-width: 1050px){
.textTrack2{
    flex-direction: column;
}
}

@media (max-width: 850px){
    .xpTrack{flex-direction: column;}
}
@media (max-width: 850px){
.middleSection{
    max-width: 90%;
}
.textTrack{
    flex-direction: column;
}
.textTrack div{
    width: 100%;
}
}

@media (max-width: 720px){
}
@media (max-width: 600px){
.middleSection{
    max-width: 100%;
}
}

@media(max-width:500px){
    .achieveBody div:nth-child(3) img:not(.badgeInfo img) {
    width: 80% !important;
    max-width: 0px;
}

    .achieveBody div:nth-child(3) {
    flex: 0;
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
}

@media (max-width: 365px){
    .achievementLists, .messageLists{
        margin-left: auto;
        left:0;
        right: auto;
        width: 100%;
    }
}
</style>
<script>
let activeClass=0;
let childDivs=document.getElementsByClassName('achieveTitle')[0].querySelectorAll('div');
childDivs.forEach(div => {
    div.addEventListener('click', ()=>{
    let clickedDiv = event.target;
    let index = Array.prototype.indexOf.call(childDivs, clickedDiv);
    if(index==activeClass) return;
    clickedDiv.classList.add('active');
    childDivs[activeClass].classList.remove('active');
    
    let achievementNumberSpan=document.getElementsByClassName('numberOfAchievements')[0].querySelector('#number');

    activeClass= index;
    var xttp=new XMLHttpRequest;
    xttp.open("POST","printAchievementsLists.php","true");
    xttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xttp.onload=function(){
        if (this.status >= 200 && this.status < 400) {
        switch(index){
            case 0: achievementNumberSpan.innerHTML="14"; break;
            case 1: achievementNumberSpan.innerHTML="40"; break;
            case 2: achievementNumberSpan.innerHTML="20"; break;
        }    
        document.getElementsByClassName("listOfAchievements")[0].innerHTML=this.responseText;
    }
        else console.error('Request failed with status:', this.status);
    };
    xttp.send("info="+index);
    });
});

document.getElementsByClassName('leftSectionBtn')[0].addEventListener('click',()=>{
  document.getElementsByClassName('leftSection')[0].style.width='250px';
  document.getElementsByClassName('closeBtn')[0].style.display='block';
})

document.getElementsByClassName('closeBtn')[0].addEventListener('click',()=>{
  document.getElementsByClassName('leftSection')[0].style.width='0';
  
})
</script>
</html>