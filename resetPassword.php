<?php
$resetToken=(isset($_GET["resetToken"]))?$_GET["resetToken"]:"";
$authTime=(isset($_GET["auth_time"]))?$_GET["auth_time"]:"";

if($resetToken==""||$authTime==""){
    header("Location: account");
    exit();
}
require "dbconnect.php";
$selectDataFromVerifications="SELECT * FROM `verification_links` WHERE `token`=? AND `timestamp`=?";
$result=$conn->execute_query($selectDataFromVerifications,[$resetToken,$authTime]);

if($result->num_rows==0){
    header("Location: account");
    exit();
}
else {
    $data=$result->fetch_assoc();
    $time=$data["time"];

$currentDateTime = new DateTime();
$targetDateTime = new DateTime($time);

$interval = $currentDateTime->getTimestamp() - $targetDateTime->getTimestamp();
    if($interval>180){
        header("Location: account");
        exit();
    }
}
?>
<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Reset Password</title><link rel="stylesheet" href="tour-style.css"><link rel="stylesheet" href="rightHeaderProfile.css"><link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Have fun with different types of passwords. Create puzzles to crack passwords by yoursef, share it with your friends and have fun."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="logo.svg" type="image/svg+xml">
<style>
    h2{color:seagreen}
    #about_hr{margin-top: 15px; margin-bottom: 30px;}
    #middiv{font-size: 14px;max-width:700px;margin: auto;width:95%}
    #middiv h2{margin-bottom: 0px;}
    #middiv h3{color:orangered}
    #middiv a{text-decoration: none; color: steelblue;}#style-calc{padding:10px; border: solid 1px white; border-radius: 10px; margin-top:6px; margin-bottom:6px}
    .spinner {
    border: 3px solid lightblue;
    border-top: solid 3px darkslategrey;
    border-radius: 50% !important;
    width: 25px!important;
    height: 25px;
    animation: spin 1s linear infinite;
    padding: 0;
}
    @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
<script src="rightHeaderProfile.js" defer></script>
</head>
<?php

$username="";
$userlogin=checkForLogin();
if($userlogin==1){
    $userid=substr($username,4);
    $getPageLink="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getPageLinkResult=$conn->execute_query($getPageLink,[$username]);
    $pageLink=$getPageLinkResult->fetch_assoc()["pageName"];
    header("Location: users/$userid/$pageLink");
    exit();
}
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

?>
<style>

#myform h2{color:steelblue;text-align: center;margin-bottom: 100px;
    line-height: 35px;
    font-weight: 800;
}
#myform button{
    background: blanchedalmond;
    border-radius: 5px;
    border: none;
    font-weight: 600;
    padding: 5px 10px;
    display: flex;
    margin-left: auto;
    margin-right: 30px;
    font-family: Catamaran;
}
#myform button:hover{cursor: pointer;}
#err{color:darkviolet;text-align: center; font-size: 13px;
    margin: 20px auto;
}
#myform{margin:auto; width:70%;max-width: 380px; line-height: 15px;border: solid 1px steelblue; border-radius: 10px;padding: 10px;
    min-height:500px;
    
}
.formData{
    width: 80%;
    margin: 20px auto;
    margin-bottom: 120px;
}
button>svg{
    width: 15px!important;
}
.passwordInputDiv{
    display: flex;
    gap: 10px;
}
.credentialData{max-width: fit-content;
    margin: auto;
    background: aliceblue;
    padding: 0px 50px;
}

.credentialData>p{
    font-size: 14px !important 
}
</style></head>
<body><?php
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

<div class="bunchOfSections" style="margin-bottom: 50px;">
<div class="leftSection">
<div class="leftSectionNavigationBar">
    <div class="closeBtn">&times;</div>
    <div style="clear:both"></div>
    <a href="https://funwithpasswords.com"><div class='leftLinks'><span><svg viewBox="0 0 576 512" width="15px"><path d="M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 32l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z"/></svg></span><span>Home</span></div></a>
    <a href="create-a-puzzle"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M192 104.8c0-9.2-5.8-17.3-13.2-22.8C167.2 73.3 160 61.3 160 48c0-26.5 28.7-48 64-48s64 21.5 64 48c0 13.3-7.2 25.3-18.8 34c-7.4 5.5-13.2 13.6-13.2 22.8c0 12.8 10.4 23.2 23.2 23.2l56.8 0c26.5 0 48 21.5 48 48l0 56.8c0 12.8 10.4 23.2 23.2 23.2c9.2 0 17.3-5.8 22.8-13.2c8.7-11.6 20.7-18.8 34-18.8c26.5 0 48 28.7 48 64s-21.5 64-48 64c-13.3 0-25.3-7.2-34-18.8c-5.5-7.4-13.6-13.2-22.8-13.2c-12.8 0-23.2 10.4-23.2 23.2L384 464c0 26.5-21.5 48-48 48l-56.8 0c-12.8 0-23.2-10.4-23.2-23.2c0-9.2 5.8-17.3 13.2-22.8c11.6-8.7 18.8-20.7 18.8-34c0-26.5-28.7-48-64-48s-64 21.5-64 48c0 13.3 7.2 25.3 18.8 34c7.4 5.5 13.2 13.6 13.2 22.8c0 12.8-10.4 23.2-23.2 23.2L48 512c-26.5 0-48-21.5-48-48L0 343.2C0 330.4 10.4 320 23.2 320c9.2 0 17.3 5.8 22.8 13.2C54.7 344.8 66.7 352 80 352c26.5 0 48-28.7 48-64s-21.5-64-48-64c-13.3 0-25.3 7.2-34 18.8C40.5 250.2 32.4 256 23.2 256C10.4 256 0 245.6 0 232.8L0 176c0-26.5 21.5-48 48-48l120.8 0c12.8 0 23.2-10.4 23.2-23.2z"/></svg></span><span>Create a Puzzle</span></div></a>
    <a href="solve-puzzles"><div class='leftLinks'><span><svg viewBox="0 0 384 512" width="13px"><path d="M297.2 248.9C311.6 228.3 320 203.2 320 176c0-70.7-57.3-128-128-128S64 105.3 64 176c0 27.2 8.4 52.3 22.8 72.9c3.7 5.3 8.1 11.3 12.8 17.7c0 0 0 0 0 0c12.9 17.7 28.3 38.9 39.8 59.8c10.4 19 15.7 38.8 18.3 57.5L109 384c-2.2-12-5.9-23.7-11.8-34.5c-9.9-18-22.2-34.9-34.5-51.8c0 0 0 0 0 0s0 0 0 0c-5.2-7.1-10.4-14.2-15.4-21.4C27.6 247.9 16 213.3 16 176C16 78.8 94.8 0 192 0s176 78.8 176 176c0 37.3-11.6 71.9-31.4 100.3c-5 7.2-10.2 14.3-15.4 21.4c0 0 0 0 0 0s0 0 0 0c-12.3 16.8-24.6 33.7-34.5 51.8c-5.9 10.8-9.6 22.5-11.8 34.5l-48.6 0c2.6-18.7 7.9-38.6 18.3-57.5c11.5-20.9 26.9-42.1 39.8-59.8c0 0 0 0 0 0s0 0 0 0s0 0 0 0c4.7-6.4 9-12.4 12.7-17.7zM192 128c-26.5 0-48 21.5-48 48c0 8.8-7.2 16-16 16s-16-7.2-16-16c0-44.2 35.8-80 80-80c8.8 0 16 7.2 16 16s-7.2 16-16 16zm0 384c-44.2 0-80-35.8-80-80l0-16 160 0 0 16c0 44.2-35.8 80-80 80z"/></svg></span><span>Solve Puzzles</span></div></a>
<hr style="border: solid 0.5px black">
    <a href="tour"><svg viewBox="0 0 512 512" width="15px"><path d="M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z"/></svg>Tour</a>
    <a href="/users/all-users"><svg viewBox="0 0 640 512" width="15px"><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/></svg>Users</a>
    <a href="tags" ><svg  viewBox="0 0 512 512" width="15px"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5L0 80C0 53.5 21.5 32 48 32l149.5 0c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg>Tags</a></div>
</div>
<div class='leftSectionBtn'>
<img src="right_arrow.svg" width="20px">
</div>
<div class="middleSection">
<div class="middleSectionContent" style="min-height:80vh; padding-bottom: 50px;">
<p class='title'>Reset Password</p>
<p>Make sure you are at the right link, <a href="https://funwithpasswords.com">https://funwithpasswords.com</a>. You are resetting password for the account with the following credentials:</p>
<div class="credentialData">
<p><b>Email Address:&emsp; </b><?php 
function secureString($string) {
    $length = strlen($string);
    if ($length <= 8) 
        return $string;
    $maskedPart = str_repeat('*', $length - 8);
    return substr_replace($string, $maskedPart, 4, $length - 8);
}
echo secureString($data["email"]);?></p>
<p><b>Username:&emsp;</b><?php
$getUsername="SELECT `username` FROM user_data WHERE `email`=?";
$usernameResult=$conn->execute_query($getUsername,[$data["email"]]);    
echo $usernameResult->fetch_assoc()["username"];
?>
</p>
</div>
<div id='myform'>
<div class='formData'>
    <h2>Password Reset</h2>
    <b style="display: block; padding: 20px 0">Enter New Password</b>
    <div class="passwordInputDiv"><input id='newpassword' type="password">
    <button class='passwordBtn' type='button'><svg viewBox="0 0 576 512" width="15px"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg></button>
    </div>                   
    <b style="display: block; padding: 20px 0">Confirm Password</b>
    <div class="passwordInputDiv"> <input id='confirmpassword' type="password">
    <button class='passwordBtn' type='button'><svg viewBox="0 0 576 512" width="15px"><path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"/></svg></button>
    </div>
    <input id="accesstoken" hidden value="<?php echo $resetToken?>">
    <input id="authtime" hidden value="<?php echo $authTime?>">

</div>
<button type="button" class="submit">Change Password</button>
<p id='err'></p>
</div>
</div></div></div>
<?php echo file_get_contents('documents/footer.txt');?>
<?php echo file_get_contents('documents/bottom-style.txt');?>
<script>
document.getElementsByClassName('submit')[0].addEventListener('click',submit);

document.getElementsByClassName('passwordBtn')[0].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});
document.getElementsByClassName('passwordBtn')[1].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});

function passwordTypeOrNot(element){
    const siblings = [...element.parentNode.children].filter(sibling => sibling !== element);
    let input= siblings.length === 1 ? siblings[0] : null;
    
    if(input===null) return;
    
    if (input.type === 'password') {
        input.type = 'text';
        element.innerHTML="<svg  viewBox=\"0 0 640 512\" width=\"15px\"><path d=\"M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zM223.1 149.5C248.6 126.2 282.7 112 320 112c79.5 0 144 64.5 144 144c0 24.9-6.3 48.3-17.4 68.7L408 294.5c8.4-19.3 10.6-41.4 4.8-63.3c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3c0 10.2-2.4 19.8-6.6 28.3l-90.3-70.8zM373 389.9c-16.4 6.5-34.3 10.1-53 10.1c-79.5 0-144-64.5-144-144c0-6.9 .5-13.6 1.4-20.2L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5L373 389.9z\"/></svg>";
    }
    else {
        input.type = 'password';
        element.innerHTML="<svg viewBox=\"0 0 576 512\" width=\"15px\"><path d=\"M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z\"/></svg>";
    
    }
}

function submit(){
    document.getElementById('err').innerHTML="";
    document.getElementById('err').classList.add('spinner');

    let password=document.getElementById('newpassword').value;
    let confirmPassword=document.getElementById('confirmpassword').value;

    let accessToken=document.getElementById('accesstoken').value;
    let authTime=document.getElementById('authtime').value;

if(password.length<8)
    document.getElementById('err').innerHTML="A valid email is required.";
else if(password!==confirmPassword)
    document.getElementById('err').innerHTML="Passwords do not match";
else{
    let xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {

      if (this.readyState == 4 && this.status >= 200&& this.status<=400) {
        document.getElementById('err').classList.remove('spinner');
        if(this.responseText.includes("|"))
            {
                document.getElementById('err').innerHTML="Password changed successfully.";
                let link=this.responseText.split('|');
                setTimeout(() => {
                    window.location.href=link[1];
                }, 1000);
            }
        else{
        document.getElementById('err').innerHTML="An unknown error occured.";
        console.log(this.responseText);                    
           }
      }
      else console.log(this.responseText);
    };
    xmlhttp.open("POST", "/resetPasswordAfterVerification.php", true);
    xmlhttp.setRequestHeader("content-type","application/x-www-form-urlencoded");
    xmlhttp.send("password="+encodeURIComponent(password)+"&token="+accessToken+"&authtime="+authTime);
}
}

</script>
<style>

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

@media (max-width: 600px){
.middleSection{
    max-width: 100%;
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
</style>
</body>
