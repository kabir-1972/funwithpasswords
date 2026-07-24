<?php
$email=isset($_POST["email"])?$_POST["email"]:"";
if($email=="") return;
else $email=urldecode($email);
//There would be no sorts of redirects here...
error_reporting(E_ALL); 
ini_set('display_errors', 1);

require "dbconnect.php";

    $lookForRegisteredDataSQL="SELECT * FROM `googleLogins` WHERE `email`=?";
    $resultData=$conn->execute_query($lookForRegisteredDataSQL,[$email]);
    $code1=generateRandomString();
    $code2=generateRandomString();
    if($resultData->num_rows==0){
        $lookForEmailInUserData="SELECT * FROM `user_data` WHERE `email`=?";
        $resultData2=$conn->execute_query($lookForEmailInUserData,[$email]);
        if($resultData2->num_rows==0)
            proceedForSignUp($email);
            else{
        $username=$resultData2->fetch_assoc()["username"];
        $userid=substr($username,4);
        setSecurityCodesAndAuthorizationCodes($username,$code1,$code2);
      }
    }
    else{
        $username=$resultData->fetch_assoc()["username"];
        $userid=substr($username,4);
        setSecurityCodesAndAuthorizationCodes($username,$code1,$code2);
    }

function proceedForSignUp($email){
global $conn;
$pass="";

$ip = getenv('HTTP_CLIENT_IP')?:
getenv('HTTP_X_FORWARDED_FOR')?:
getenv('HTTP_X_FORWARDED')?:
getenv('HTTP_FORWARDED_FOR')?:
getenv('HTTP_FORWARDED')?:
getenv('REMOTE_ADDR');


$collectId = "SELECT MAX(id) AS last_id FROM user_primarydata";
$result = $conn->query($collectId);
$currentDateTime = date("Y-m-d H:i:s"); 

if($result->num_rows==0)
    $userid='1';

else{
    $idRow = $result->fetch_assoc();
    $userid=(int)($idRow['last_id'])+1;
}
$name="user".$userid;
    
$insertDataIntoGoogleLogin = "INSERT INTO `googleLogins` (`email`, `username`, `time`) VALUES (?, ?, '$currentDateTime')";
    $conn->execute_query($insertDataIntoGoogleLogin,[$email,$name]);
    
$sqlinsert = "INSERT INTO user_data (username, ipAddress, `password`, email) VALUES (?, ?, ?, ?)";
$result=$conn->execute_query($sqlinsert,[$name,$ip,$pass,$email]);


$tableCheck=createTheTables($conn,$name);

if($tableCheck==-1) {echo 0; return;}
if(createFolder($userid)==-1) {echo 0; return;}

$image='profile-'.rand(1, 4).'.svg';
$theDateToday=date("d-m-Y");
$datainsert="INSERT INTO user_primarydata (email, name, username, visitDate, lastVisit, goldBadge, silverBadge, bronzeBadge, consecutiveVisits, totalVisits, location) VALUES (?,?,?,?,?,?,?,?,?,?,'')";
$result=$conn->execute_query($datainsert,[$email,$name,$name,$theDateToday, $theDateToday,0,0,0,1,1]);

$datainsert="INSERT INTO user_additionaldata (accountCreate, image, impact, xp, username, pageName, mentionName, about, link, website, aboutLinks, aboutLinksText) VALUES ('$currentDateTime',?,?,?,?,?,?,'','','','','')";
$result=$conn->execute_query($datainsert,[$image,0,1,$name,$name,$name]);

$datainsert="INSERT INTO user_ip (ip, email) VALUES (?,?)";
$result=$conn->execute_query($datainsert,[$ip,$email]);

$datainsert="INSERT INTO user_activity (username) VALUES (?)";
$result=$conn->execute_query($datainsert,[$name]);

$code1=generateRandomString();
$code2=generateRandomString();

$sqlInsert="INSERT INTO `securitycodes` (`securityCode`, `extraSecurityCode`, `username`) VALUES (?,?,?)";
$conn->execute_query($sqlInsert,[$code1,$code2,$name]);
    
$_SESSION = array();
session_destroy();

    setSecurityCodesAndAuthorizationCodes($name,$code1,$code2);
    require "sendWelcomeMail.php";
}

function generateRandomString($length = 25) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $randomString = '';
    $charactersLength = strlen($characters);
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function setSecurityCodesAndAuthorizationCodes($username,$extraSecurityCode, $securityCode){
    global $conn;
    $setSecurityCodes="INSERT INTO `securitycodes` (`securityCode`, `extraSecurityCode`, `username`) VALUES (?,?,?)";
    $conn->execute_query($setSecurityCodes,[$securityCode,$extraSecurityCode,$username]);
    echo $securityCode."|".$extraSecurityCode;
}


function createTheTables($conn,$name) {
    
    $sql = "CREATE TABLE IF NOT EXISTS {$name}_badges (
        id INT(5) AUTO_INCREMENT PRIMARY KEY,
        badge INT(5) NOT NULL,
        achievementName VARCHAR(50) NOT NULL,
        badgeDate TIMESTAMP NOT NULL
        )";

    $sql2 = "CREATE TABLE IF NOT EXISTS {$name}_achievements (
        id INT(5) AUTO_INCREMENT PRIMARY KEY,
        achievementName VARCHAR(50) NOT NULL,
        bronzeBadge INT(3) DEFAULT 0,
        silverBadge INT(3) DEFAULT 0,
        goldBadge INT(3) DEFAULT 0,
        bronzeBadgeDate TIMESTAMP NULL,
        silverBadgeDate TIMESTAMP NULL,
        goldBadgeDate TIMESTAMP NULL,
        fill INT(5) DEFAULT 0,
        tier INT NOT NULL,
        target1 INT NOT NULL,
        target2 INT NOT NULL,
        target3 INT NOT NULL
    )";
    
    $sql3 = "CREATE TABLE IF NOT EXISTS {$name}_tags (
        id INT(5) AUTO_INCREMENT PRIMARY KEY,
        tag VARCHAR(100) NOT NULL,
        watched INT DEFAULT 0,
        used INT DEFAULT 0,
        solved INT DEFAULT 0
    )";

/*
state is 1, it is question
state is 0, it is answer
state is -1, it is followed
state is -2, it is saved
*/
    $sql4 = "CREATE TABLE IF NOT EXISTS {$name}_posts (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    postId VARCHAR(8) NOT NULL,
    postState VARCHAR(2) NOT NULL,
    postDate TIMESTAMP NOT NULL
    )";

    $sql5 = "CREATE TABLE IF NOT EXISTS {$name}_notifications (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    date TIMESTAMP NOT NULL,
    notificationString VARCHAR(200) NOT NULL,
    seen VARCHAR(1)  DEFAULT 0,
    type INT NOT NULL,
    postId VARCHAR(10),
    changeInAchievements INT DEFAULT 0,
    xpChange INT DEFAULT 0
    )";

    $sql6 = "CREATE TABLE IF NOT EXISTS {$name}_votes (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    vote INT NOT NULL,
    voteLocation VARCHAR(9) NOT NULL,
    voteDate TIMESTAMP NOT NULL
    )";

    $sql7 = "CREATE TABLE IF NOT EXISTS {$name}_privileges (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    privilegeXp INT(5) NOT NULL,
    awarded TIMESTAMP NOT NULL
    )";

    $sql8 = "CREATE TABLE IF NOT EXISTS {$name}_bounties (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    postId VARCHAR(8) NOT NULL,
    xp INT NOT NULL,
    bountyEnd TIMESTAMP NOT NULL,
    solves INT DEFAULT 0,
    bountyStart TIMESTAMP NOT NULL,
    `limit` INT NOT NULL,
    active INT DEFAULT 1
    )";

    $sql9 = "CREATE TABLE IF NOT EXISTS {$name}_comments (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    postId VARCHAR(8) NOT NULL,
    commentId VARCHAR(10) NOT NULL,
    date TIMESTAMP NOT NULL
    )";

    $sql10 = "CREATE TABLE IF NOT EXISTS {$name}_xp (
    id INT(5) AUTO_INCREMENT PRIMARY KEY,
    xp VARCHAR(6) NOT NULL,
    xpDate TIMESTAMP NOT NULL,
    postId VARCHAR(8) NOT NULL
    )";

    if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE && $conn->query($sql3) === TRUE && $conn->query($sql4) === TRUE && $conn->query($sql5) === TRUE && $conn->query($sql6) === TRUE && $conn->query($sql7) === TRUE && $conn->query($sql8) === TRUE &&$conn->query($sql9) === TRUE &&$conn->query($sql10) === TRUE) {
        populaterUserAchievementsLists($name);
        return 1;}
    else  return -1;
}

function populaterUserAchievementsLists($username){
    global $conn;
    $tableName=$username."_achievements";

    $achievementData=[
        ["Save and Safe",0,100,400,800],
        ["Notable Visitor",0,30,50,100],
        ["Frequent Visitor",0,60,90,150],
        ["Honest Upvoter",0,200,400,600],
        ["Being Noticed",0,200,400,600],
        ["Renowned",0,100,250,500],
        ["Bounty Hunter",0,500,1200,2000],
        ["Philanthropist",0,500,1200,2000],
        ["Contributor",0,1,5,10],
        ["Solve and Win",0,2500,3500,5000],
        ["Donor",0,2500,3500,5000],
        ["Pochhammer",0,2500,3500,4500],
        ["Single Riddler",0,100,500,1000],
        ["Creator Achievements",0,50,80,120],
        ["Achievements Completion",0,30,60,90],
        ["Be Tagged",0,50,80,120],
        ["Experienced",0,300,500,1000],
        ["PathFinder",0,1200,1500,2000],
        ["Enlightened",0,3000,4500,6000],
        ["GrandMaster",0,6500,7500,10000],
        ["Grammarian",1,50,80,120],
        ["Grammarian 2.0",1,180,300,450],
        ["Grammarian 3.0",1,600,700,800],
        ["Riddler",1,50,80,120],
        ["Puzzler",1,150,300,400],
        ["Riddle Geek",1,500,750,900],
        ["Riddle Dealer",1,1000,1200,1500],
        ["Mathematician",1,50,80,120],
        ["Wordler",1,100,200,350],
        ["Physicist",1,50,80,120],
        ["Schrodinger",1,250,400,500],
        ["Chemist",1,50,80,120],
        ["Mendeleev",1,250,300,500],
        ["Science Fantasy",1,150,300,400],
        ["Image Print",1,50,80,120],
        ["Artist",1,30,50,80],
        ["Calligrapher",1,90,150,250],
        ["PhotoStar",1,350,500,700],
        ["Tourist",1,50,80,120],
        ["Sight-Seeing",1,50,80,120],
        ["Historian",1,80,80,120],
        ["Freud",1,50,80,120],
        ["Fan Favorite",1,40,60,80],
        ["Steganographer",1,40,60,80],
        ["Tumbleweed",1,40,60,80],
        ["Flammable",1,120,180,250],
        ["Firefly",1,40,60,80],
        ["Ingenious",1,120,180,240],
        ["Hard Nut",1,40,60,80],
        ["Hard Nut 2.0",1,120,180,240],
        ["Walnut",1,40,60,80],
        ["Walnut 2.0",1,120,180,240],
        ["Be Positive",1,40,70,90],
        ["Influencer",1,40,90,150],
        ["Comments and Commitments",1,60,150,250],
        ["Unpaid Visitors",1,150,250,450],
        ["Be More Positive",1,250,350,500],
        ["Extravagant Influencer",1,250,350,500],
        ["Comments and Commitments 2.0",1,250,350,500],
        ["Untimed Visitors",1,500,700,1000],
        ["Witty Solver",2,50,80,120],
        ["Brilliance",2,200,350,500],
        ["Indomitable Wit",2,600,750,900],
        ["The Godfather",2,1000,1200,1500],
        ["Grammar Maven",2,50,80,120],
        ["Patience",2,50,80,120],
        ["Perseverance",2,150,250,500],
        ["Riddle Fiddler",2,200,300,500],
        ["Riddle Wizard",2,600,900,1200],
        ["Mathematics Grinder",2,50,80,120],
        ["Word Wizard",2,50,80,120],
        ["Einstein",2,50,80,120],
        ["Lavoisier",2,50,80,120],
        ["Scientist",2,50,80,120],
        ["Human Lens",2,50,80,120],
        ["SportsLover",2,50,80,120],
        ["Classic",2,60,120,200],
        ["Necessary Twists",2,120,200,300],
        ["Firefighter",2,40,60,80],
        ["Capcut",2,40,60,80]  
    ];

    $insertSQL="INSERT INTO $tableName (`achievementName`, `tier`, `target1`, `target2`, `target3`) VALUES (?,?,?,?,?)";
    for($i=0;$i<count($achievementData);$i++)
        $conn->execute_query($insertSQL,[$achievementData[$i][0],$achievementData[$i][1],$achievementData[$i][2],$achievementData[$i][3],$achievementData[$i][4]]);
}



function createFolder($id){
$parentFolder = 'users';
$newFolder = $parentFolder . '/'.$id;
$newFile = $newFolder . '/user'.$id.'.php';
$indexFile = $newFolder.'/index.php';

$editFolder=$parentFolder.'/edit';
$editFile=$editFolder."/$id.php";

if (!file_exists($parentFolder)) 
    mkdir($parentFolder, 0777, true);


if (!file_exists($newFolder)) 
    mkdir($newFolder, 0777, true);

if(!file_exists($editFolder))
    mkdir($editFolder, 0777, true);

if (!file_exists($newFile)) {
    $phpContent = "<?php 
                  \$parentDir = dirname(getcwd()); 
                  require \$parentDir . '/userStyle.php'; 
                  ?>";
    file_put_contents($newFile, $phpContent);
}


if (!file_exists($indexFile)) {
    $phpContent = '<?php

$userid=basename(__DIR__);
$username=\'user\'.$userid;

$parent=dirname(dirname(getcwd()));
require $parent."/dbconnect.php";

$getPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=?";
$pageNameSQL=$conn->execute_query($getPageNameSQL,[$username]);
if($pageNameSQL->num_rows==0) {
    header("Location: account");
    exit();
};
$pageName=$pageNameSQL->fetch_assoc()["pageName"];
header("Location: /users/" . basename(__DIR__) . "/$pageName");
exit;
?>';
    file_put_contents($indexFile, $phpContent);
}


if (!file_exists($editFile)) {
    $phpContent = "<?php 
                  \$parentDir = (dirname(getcwd())); 
                  require \$parentDir . '/userEditStyle.php'; 
                  ?>";
    file_put_contents($editFile, $phpContent);
}
}
?>