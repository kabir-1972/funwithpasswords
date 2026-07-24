<?php
$parameter=isset($_GET["tab"])?$_GET["tab"]:"";
$data=isset($_GET["data"])?$_GET["data"]:"";

$username='user'.basename(getcwd());
$userid=basename(getcwd());

$parent=dirname(getcwd());
require dirname($parent).'/dbconnect.php';

$fetchPrivacyData="SELECT * FROM userprivacy WHERE username=?";

$result=$conn->execute_query($fetchPrivacyData,[$username]);
if($result->num_rows!=0){
$privacyData=$result->fetch_assoc();
$securityData=[$privacyData['setting1'],$privacyData['setting2'],$privacyData['setting3']];
}

else $securityData=[0,1,0];

$fetchPrimarydata="SELECT * FROM `user_primarydata` WHERE `username`='$username'";
$result=$conn->execute_query($fetchPrimarydata);
$primaryRow=$result->fetch_assoc();

$fetchAdditionaldata="SELECT * FROM `user_additionaldata` WHERE `username`='$username'";
$result=$conn->execute_query($fetchAdditionaldata);
$additionalRow=$result->fetch_assoc();

$fetchVotedata="SELECT * FROM {$username}_votes";
$result=$conn->execute_query($fetchVotedata);
$voteRow=$result->fetch_assoc();

$fetchPostdata="SELECT * FROM {$username}_achievements";
$result=$conn->execute_query($fetchPostdata);
$achievementsRow=$result->fetch_assoc();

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


$visitorUsername=visitorsData();

function visitorsData(){
    global $conn;
    $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
    $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
    if($securityCode==""||$extraSecurityCode=="") return "";
    else{
       $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
       $result=$conn->execute_query($checkForSecurity);
       if($result->num_rows>0) {
        $row=$result->fetch_assoc();
        return $row["username"];
        }
       else return "";
    }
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


if($parameter=="activity"){
   switch($data){
    case"puzzles": 
    case"solves": 
    case"following": 
    case"badges": 
    case"achievements": 
    case"bounties": 
    case"votes": 
    case"tags":
    case"xp":
    case"comments": require $parent."user". ucfirst($data).".php"; break;
    default: require $parent."userActivity.php";break;
   } 
}

else if($parameter=="notifications") require $parent."userNotifications.php";
else if($parameter=="saves") require $parent."userSaves.php";
else if($parameter=="settings" &&$access) require $parent."userSettings.php";
else if($parameter=="privileges") require $parent."userPrivileges.php";
else require $parent."profileStyle.php";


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


function getDateStudy($visit){
   $visit = DateTime::createFromFormat('d-m-Y', $visit);
   
   $today = new DateTime();
   
   $interval = $today->diff($visit);
   $daysDifference = abs((int)$interval->format('%r%a'));
   $weeksDifference = floor($daysDifference / 7);
   $monthsDifference = abs((int)$interval->format('%r%m'));
   $yearsDifference = abs((int)$interval->format('%r%y'));

    if ($yearsDifference > 1) 
    return "More than a year ago";
elseif ($yearsDifference == 1) 
    return "A year ago";
elseif ($monthsDifference > 6) 
    return "More than six months ago";
else if($monthsDifference>1 && $monthsDifference<=6)
    return "More than one month ago";
elseif ($monthsDifference == 1) 
    return "Last month";
elseif ($monthsDifference === 0) 
    return "This month";
else if($weeksDifference>1 && $weeksDifference<=4)
    return "More than one week ago";
elseif ($weeksDifference === 1) 
    return "Last week";
elseif ($daysDifference > 0 && $daysDifference <= 6) 
    return "This week";
elseif ($daysDifference === 0) 
    return "Today";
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


function furnishDate($date){
   $dateTime = new DateTime($date);
   $now = new DateTime(); 
   $interval = $now->diff($dateTime);
       $m=$dateTime->format('M');
       $d=$dateTime->format('j');
       $y=$dateTime->format('Y');
       $h=$dateTime->format('G');
       $mi=$dateTime->format('i');
       if($interval->y ==0)
       return $m.' <span id="number">'.$d."</span> at <span id='number'>$h:$mi</span>";
       return $m.' <span id="number">'.$d."</span> <span id='number'>$y</span> at <span id='number'>$h:$mi</span>";
}

?>
