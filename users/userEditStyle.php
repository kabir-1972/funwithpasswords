<?php

$parameter=isset($_GET["tab"])?$_GET["tab"]:"";
$data=isset($_GET["data"])?$_GET["data"]:"";

$url = $_SERVER['REQUEST_URI'];
$parts = explode('/', $url);
$lastPart = explode('.', end($parts));
$username = 'user'.$lastPart[0];
$userid=$lastPart[0];

$parent=dirname(getcwd());
require dirname($parent).'/dbconnect.php';

$fetchPrivacyData="SELECT * FROM userprivacy WHERE username=?";
$result=$conn->execute_query($fetchPrivacyData,[$username]);
$privacyData=$result->fetch_assoc();

$fetchPrimarydata="SELECT * FROM `user_primarydata` WHERE `username`='$username'";
$result=$conn->execute_query($fetchPrimarydata);
$primaryRow=$result->fetch_assoc();

$fetchAdditionaldata="SELECT * FROM `user_additionaldata` WHERE `username`='$username'";
$result=$conn->execute_query($fetchAdditionaldata);
$additionalRow=$result->fetch_assoc();

$access=checkForAccess();

$grandParent=dirname($parent).'/';
$parent=$parent.'/';

$login=checkForLogin();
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
   $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
   $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
   if($securityCode==""||$extraSecurityCode=="") return 0;
   else{
      $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
      $result=$conn->execute_query($checkForSecurity);
      $row=$result->num_rows;
      if($row>0) return 1;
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
}
      if(profileDifferenceOfDates($lastVisit)==1){
         $setDate="UPDATE user_primarydata SET `lastVisit`='$todaysDate',`consecutiveVisits`=`consecutiveVisits`+1 WHERE `username`='$username'";
         $result=$conn->execute_query($setDate);      
         if(!$result) echo "<script>console.log('Unable to set today's Date')</script>";
      }
      else if(profileDifferenceOfDates($lastVisit)>1){
         $setDate="UPDATE user_primarydata SET `lastVisit`='$todaysDate',`consecutiveVisits`=0 WHERE `username`='$username'";
         $result=$conn->execute_query($setDate);      
         if(!$result) echo "<script>console.log('Unable to set today's Date')</script>";
      }
      }
}

function checkForAccess(){
    global $conn;
    global $username;
    $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
    $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
    if($securityCode==""||$extraSecurityCode=="") return 0;
    else{
       $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
       $result=$conn->execute_query($checkForSecurity);
       $row=$result->fetch_assoc();
       if($result->num_rows>0&&$row["username"]==$username) return 1;
       else return 0;
    }
 
}

if($access==0){
$name=$primaryRow["name"];
header("Location: /users/$userid/$name");
exit();
}

function getDateStudy($visit){
    $visit = DateTime::createFromFormat('d-m-Y', $visit);
    
    $today = new DateTime();
    
    $interval = $today->diff($visit);
    $daysDifference = (int)$interval->format('%r%a');
    $weeksDifference = floor($daysDifference / 7);
    $monthsDifference = (int)$interval->format('%r%m');
    $yearsDifference = (int)$interval->format('%r%y');
    
    if ($daysDifference === 0) 
        return "Today";
     elseif ($daysDifference > 0 && $daysDifference <= 6) 
        return "This week";
     elseif ($weeksDifference === -1) 
        return "Last week";
     elseif ($monthsDifference === 0) 
        return "This month";
     elseif ($monthsDifference === -1) 
        return "Last month";
     elseif ($monthsDifference <= -6) 
        return "More than six months ago";
     elseif ($yearsDifference ==-1) 
        return "More than a year ago";
     else 
        return "More than $yearsDifference ago";
}

function managePostDate($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 &&$interval-> m==0 && $interval->y==0) { 
        if ($interval->h > 0) 
            return '<span id="number">'.$interval->h . "</span> hours ago";
        else if ($interval->i > 0) 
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
    $reach=0;
$reachData="SELECT `impact` FROM user_additionaldata WHERE `username`=?";
$result=$conn->execute_query($reachData,[$username]);
    $reach=$result->fetch_assoc()["impact"];
    return $reach;
}
$name=$additionalRow["pageName"];

function getAge($date){
    $now = new DateTime();
    $input = DateTime::createFromFormat('Y-m-d H:i:s', $date);
    $difference = $now->diff($input);
    $days=$difference->days;
    $months=$difference->m;
    $years=$difference->y;
    if($years>0){
       if($years==1) return "for <span id='number'>$years</span> year <span id='number'>1</span> month";
       if($months==1) return "for <span id='number'>$years</span> years <span id='number'>1</span> month";
    else if($months>1&&$months<12) return "for <span id='number'>$years</span> years <span id='number'>$months</span> months "; 
    }
    if($days==0) return "since Today";
    else if($days==1) return "since Yesterday";
    else if($days>1&&$days<=7) return "since this week";
    else if($days>7&&$days<=30) return "since this month";
    else if($months==1) return "for <span id='number'>1</span> month";
    else return "for <span id='number'>$months</span> months";
}
?>

<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Edit Profile | <?php echo $primaryRow["name"];?></title> <link rel="preconnect" href="https://fonts.googleapis.com">
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Create an account if you do not have one or sign in."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="/logo.svg" type="image/svg+xml">
</head>
<link rel="stylesheet" href="/users/user.css">
<link rel="stylesheet" href="/users/userEdit.css">
<link rel="stylesheet" href="/rightHeaderProfile.css">
<script src="/users/userEdit.js" defer></script>
<script src="/rightHeaderProfile.js" defer></script>
<body>

<?php
if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents($grandParent."/documents/cookie-text.txt");?>
<header>
<div class='leftHeader'>
    <a href="https://funwithpasswords.com"><div class='headerImages'>
    <img src="/logo.svg" class="logo-svg">
    <img src="/header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'>
<?php require $grandParent."/users/lookForMessages.php";?>
</div>
</header>
<div class="imageChangeModal">

  <div class="modal-content">
    <div class="close">
    <svg width="14px" height="14px" viewBox="0 0 14 14">
    <path d="M12 3.41 10.59 2 7 5.59 3.41 2 2 3.41 5.59 7 2 10.59 3.41 12 7 8.41 10.59 12 12 10.59 8.41 7z"></path></svg>
    </div>
    <div class="insideTheModal">
    <h2>Set an Image By Yourself</h2>
    <label for="fileInput" class="labelInputFile">
    <div class="imageDropper">
        <input type="file" accept=".jpg,.jpeg,.png,.webp" id="fileInput" hidden>
    <img src="/images/profile/uploadImage.svg" width="100px">
    <h2>Drag and Drop or Click Here</h2>
    <p>to choose the Image as you want</p>

</div>
    </label>
    <div class="imageDropInstructions">
<p>Permissible Image Formats are .jpg, .png, .webp.</p>
    </div>
    <img class="imageView">
<div class='buttonParent'><button class="updateButton">Update Image</button></div>
</div></div>
</div>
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
    <a href="/users" id="active"><div class='leftLinks'><span><svg viewBox="0 0 640 512" width="15px"><path d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192l42.7 0c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0L21.3 320C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7l42.7 0C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3l-213.3 0zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352l117.3 0C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7l-330.7 0c-14.7 0-26.7-11.9-26.7-26.7z"/></svg></span><span>Users</span></div></a>
    <a href="/tags"><div class='leftLinks'><span><svg viewBox="0 0 512 512" width="15px"><path d="M345 39.1L472.8 168.4c52.4 53 52.4 138.2 0 191.2L360.8 472.9c-9.3 9.4-24.5 9.5-33.9 .2s-9.5-24.5-.2-33.9L438.6 325.9c33.9-34.3 33.9-89.4 0-123.7L310.9 72.9c-9.3-9.4-9.2-24.6 .2-33.9s24.6-9.2 33.9 .2zM0 229.5L0 80C0 53.5 21.5 32 48 32l149.5 0c17 0 33.3 6.7 45.3 18.7l168 168c25 25 25 65.5 0 90.5L277.3 442.7c-25 25-65.5 25-90.5 0l-168-168C6.7 262.7 0 246.5 0 229.5zM144 144a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg></span><span>Tags</span></div></a></div>
</div>
<div class='leftSectionBtn'>
<img src="/right_arrow.svg" width="20px">
</div>

<div class="middleSection">
    <div class="middleSectionContent">
        <div class="topContent">
            <div><img src="/images/profile/<?php echo $additionalRow['image'];?>"></div>
            <div class="editTopContent">
    <h2><?php echo $primaryRow["name"];?></h2>
    <div class='horizontalInfo'>
    <div><i class="fa-solid fa-cake-candles"></i>Member <?php echo getAge($additionalRow["accountCreate"]);?></div>
    <div><i class="fa-regular fa-clock"></i>Last Seen <span id='number'><?php echo getDateStudy($primaryRow["visitDate"]);?></span></div>
    <div><i class="fa-solid fa-calendar"></i>Visited <span id='number'><?php echo $primaryRow["totalVisits"];?></span> days, <span id='number'><?php echo $primaryRow["consecutiveVisits"];?></span> consecutive</div>
</div>
</div>
</div>
<div class='profileNavigations'>
<a href="<?php echo '/users/'.$userid.'/'.$name.'?tab=profile';?>"><svg viewBox="0 0 448 512" width="12px"><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/></svg>Profile</a>
<a href="<?php echo '/users/'.$userid.'/'.$name.'?tab=activity';?>"><svg viewBox="0 0 512 512" width="15px"><path d="M64 64c0-17.7-14.3-32-32-32S0 46.3 0 64L0 400c0 44.2 35.8 80 80 80l400 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L80 416c-8.8 0-16-7.2-16-16L64 64zm406.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L320 210.7l-57.4-57.4c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L240 221.3l57.4 57.4c12.5 12.5 32.8 12.5 45.3 0l128-128z"/></svg>Activity</a>
<?php if($access==1||$securityData[1]==1) echo "<a href='/users/".$userid.'/'.$name."?tab=saves'><svg viewBox='0 0 448 512' width='14px'><path d='M48 96l0 320c0 8.8 7.2 16 16 16l320 0c8.8 0 16-7.2 16-16l0-245.5c0-4.2-1.7-8.3-4.7-11.3l33.9-33.9c12 12 18.7 28.3 18.7 45.3L448 416c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96C0 60.7 28.7 32 64 32l245.5 0c17 0 33.3 6.7 45.3 18.7l74.5 74.5-33.9 33.9L320.8 84.7c-.3-.3-.5-.5-.8-.8L320 184c0 13.3-10.7 24-24 24l-192 0c-13.3 0-24-10.7-24-24L80 80 64 80c-8.8 0-16 7.2-16 16zm80-16l0 80 144 0 0-80L128 80zm32 240a64 64 0 1 1 128 0 64 64 0 1 1 -128 0z'/></svg>Saves</a>";?>
<?php if($access) echo "<a class='active' href='/users/$userid/$name?tab=settings'><svg viewBox='0 0 512 512' width='15px'><path d='M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z'/></svg>Settings</a>";?>
<a href="<?php echo '/users/'.$userid.'/'.$name.'?tab=notifications';?>">
<svg viewBox="0 0 512 512" width="15px"><path d="M160 368c26.5 0 48 21.5 48 48l0 16 72.5-54.4c8.3-6.2 18.4-9.6 28.8-9.6L448 368c8.8 0 16-7.2 16-16l0-288c0-8.8-7.2-16-16-16L64 48c-8.8 0-16 7.2-16 16l0 288c0 8.8 7.2 16 16 16l96 0zm48 124l-.2 .2-5.1 3.8-17.1 12.8c-4.8 3.6-11.3 4.2-16.8 1.5s-8.8-8.2-8.8-14.3l0-21.3 0-6.4 0-.3 0-4 0-48-48 0-48 0c-35.3 0-64-28.7-64-64L0 64C0 28.7 28.7 0 64 0L448 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64l-138.7 0L208 492z"/></svg>Notifications</a>
<a href="<?php echo '/users/'.$userid.'/'.$name.'?tab=privileges';?>">
<svg viewBox="0 0 448 512" width="14px"><path d="M246.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L224 109.3 361.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160zm160 352l-160-160c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L224 301.3 361.4 438.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3z"/></svg>Privileges</a>

</div>
<div class="profileSubjects">
<div class="profileRightLinks">
<?php $url="/users/$userid/$name";?>
<a href="<?php echo $url."?tab=activity&data=summary"?>">Summary</a>
<a href="<?php echo $url."?tab=activity&data=puzzles"?>">Puzzles</a>
<a href="<?php echo $url."?tab=activity&data=solves"?>">Solves</a>
<?php if($access==1||$securityData[2]==1)
echo "<a href='".$url."?tab=activity&data=following'>Following</a>";?>
<a href="<?php echo $url."?tab=activity&data=badges"?>">Badges</a>
<a href="<?php echo $url."?tab=activity&data=achievements"?>">Achievements</a>
<a href="<?php echo $url."?tab=activity&data=bounties"?>">Bounties</a>
<?php if($access==1||$securityData[0]==1)
echo "<a href='".$url."?tab=activity&data=votes'>Votes</a>";?>
<a href="<?php echo $url."?tab=activity&data=tags"?>">Tags</a>
<a href="<?php echo $url."?tab=activity&data=xp"?>">Experience Points</a>
<?php if($access==1)
echo "<a href=\"".$_SERVER["PHP_SELF"]."?tab=activity&data=comments\">Comments</a>";?>
</div>

<div class="profileLeft">
<h2>Edit your Profile</h2>
<div class="editProfileContents">
<h3>Profile Photo</h3>
<div class="photoContent">
<img src="/images/profile/<?php echo $additionalRow["image"]?>">
<button class='imgChangeBtn'>Change Image</button>
</div>
<h3>Profile Name</h3>
<input name="name" placeholder="Type your name" value="<?php echo $primaryRow["name"]?>">
<div class='error'><span id='nameError'><?php echo strlen($primaryRow["name"]);?>/50</span></div>
<h3>Location</h3>
<input name="location" placeholder="Set your location" value="<?php echo $primaryRow["location"]?>">
<div class='error'><span id='locationError'><?php echo strlen($primaryRow["location"]);?>/50</span></div>
<h3>About You</h3>
<div class="textAreaDiv">
<div class="textAreaOptions">
<div class="toolset">
<img src="/images/profile/bold.svg" title="Bold the Text After Selecting it"></img>
<img src="/images/profile/italic.svg" title="Make the Text Italic After Selecting it"></img>
<img src="/images/profile/underline.svg" title="Underline the Text After Selecting it"></img>
</div>
<div class="toolset">
<img src="/images/profile/hyperlink.svg" title="Set Hyperlink to the Text After Selecting it."></img>
<img src="/images/profile/blockquote.svg" title="Blockquote the Text After Selecting it."></img>
</div>
<div class="toolset">
<img src="/images/profile/heading.svg" title="Make the Text into a Heading After Selecting it"></img>
<img src="/images/profile/horizontalBar.svg" title="Insert a Horizontal Bar at the Current Cursor Position"></img>
</div>
<div class="toolset"><button>Editing Help</button></div></div>
</div>

<div class="toolSetInstructions">
<div class="fontEditing">
<div><h3>Bolding Text</h3>
<p>Use the bold option after selecting a text to bold it. The selection gets enclosed within a pair of asterisks <b>**</b>. To remove the bold style, just remove the asterisks from your text.</p></div>
<div><h3>Italic Text</h3>
<p>Use the italic option after selecting a text to make it italic. The selection gets enclosed within a combination of <b>*!</b>. To remove the italic style, just remove the markers from your text.</p></div>
<div><h3>Underlining Text</h3>
<p>Use the bold option after selecting a text to underline it. The selection gets enclosed within a combination of <b>!,</b>. To remove the underline, just remove the markers from your text.</p></div>
</div>

<div class="fontEditing">
<div><h3>Hyperlink Text</h3>
<p>Use the hyperlink option after selecting a text to link it to an external source. The selection gets enclosed within a pair of third brackets <b>[][]</b> where the first pair holds the link and the second one the text. To remove the hyperlink, just remove the brackets and the link from your text. Hyperlink must be to a site that has <b>https://</b> in it.</p></div>
<div><h3>Blockquote Text</h3>
<p>Use the blockquote option after selecting a text to make it blockquoted. The selection gets enclosed within a combination of <b>`|</b>. To remove the italic style, just remove the markers from your text.</p></div>
</div>

<div class="fontEditing">
<div><h3>Heading Text</h3>
<p>Use the heading option after selecting a text to make it a heading [text bold with center aligned]. The selection gets enclosed within a pair of backticks <b>``</b>. To remove the bold style, just remove the asterisks from your text.</p></div>
<div><h3>Horizontal Bar</h3>
<p>Use the horizontal bar option place it at the current cursor position. Clicking the horizontal bar with a text being selected with cause the text to get replaced. The horizontal bar is addressed with a combination of <b>!---!</b>. To remove the horizontal bar, just remove the markers from your text.</p></div>
</div>
</div>
<div class="hyperLinkAddress">
<div>Select the link that would be attached.</div>
<div>
<span class='https'>https://</span>
<input name="hyperlink">
</div>
<div class='buttonWithWarning'>
<button>Set Hyperlink</button><span></span>
</div>
</div>
<textarea class="textArea">
<?php echo $additionalRow["about"]?>
</textarea>
<div class='error' id='textareaError'><span id='aboutError'><?php echo strlen($additionalRow["about"]);?>/1000</span></div>
</div>
<div class="outputTextArea">
<?php
echo $additionalRow["about"];
?>
</div>
<div class="linklists">
<h3>List of Embedded Links</h3>
<table class="linksTable">
</table>
</div>
<h3>Links</h3>
<div class="linksContent">
<h4>Website Link</h4>

<input name="website" placeholder="Add an url to your website" value="<?php echo $additionalRow["website"]?>">
<div class='error'><span id='websiteError'><?php echo strlen($additionalRow["website"]);?>/50</span></div>

<h4>Social Media Link</h4>
<input name="link" placeholder="Add an url to your social media" value="<?php echo $additionalRow["link"]?>">
<div class='error'><span id='linkError'><?php echo strlen($additionalRow["link"]);?>/50</span></div>
<div class='submit'>
<button class="submitBtn" style="margin-top: 20px;">Apply Changes</button>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
echo file_get_contents($grandParent."documents/footer.txt");
echo file_get_contents($grandParent."documents/bottom-style.txt");
?>
</body>

<style>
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
    .achievementLists{
        margin-left: auto;
        left:0;
    }
}

@media (max-width:670px){    
.profileSubjects{
    flex-direction: column;
}
.profileRightLinks{
    top: 50px;
    background: white;
    display: flex;
    max-width: 100%;
    gap: 20px;
    overflow-x: auto;
    display: flex;
    align-items: center;
    z-index: 2;
}
}
    @media (max-width:1220px){
.leftSectionNavigationBar{
    margin-left: 0px;
}

.leftSection{
    max-width: 200px;
}
.middleSection{
    max-width: 90%;
}
}

@media (max-width: 1080px) {
    .leftSection{
    top: 53px;
    overflow-y: auto;
    z-index: 1;
    position: fixed;
    padding: 0;
    width: 0px;
    height: 100%;
    max-width: 250px;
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
        z-index: 3;
    }
    .leftSectionNavigationBar{
    position: static;
    width: 250px;
    margin-left: 0px;
    }
}
@media (min-width:1080px){
    .closeBtn{
        display: none!important;
    }
}

@media (max-width: 890px){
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
<script>
document.getElementsByClassName('imgChangeBtn')[0].addEventListener('click',()=>{
    document.getElementsByClassName('imageChangeModal')[0].style.display='block';
})
document.getElementsByClassName('close')[0].addEventListener('click',()=>{
    document.getElementsByClassName('imageChangeModal')[0].style.display='none';
})

</script>

</html>
