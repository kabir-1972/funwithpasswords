<?php
error_reporting(E_ALL); 
ini_set('display_errors', 1); 

$comment=isset($_POST["comment"])?$_POST["comment"]:"";
if($comment=="") { echo $comment; return;}

$username="";

require "dbconnect.php";
require "checkCompletedAchievements.php";

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];


$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}
else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
    $username=$getUsernameResult->fetch_assoc()["username"];
    $lookForBanData="SELECT * FROM `suspended_users` WHERE `userid`=?";
    $lookForBan=$conn->execute_query($lookForBanData,[$username]);
    if($lookForBan->num_rows>=1){
        $banData=$lookForBan->fetch_assoc();
        $banEnd=$banData["suspensionEnd"];
        $banEndTime=strtotime($banEnd);
        $currentTime=time();
        if($banEndTime>$currentTime) echo 0;
    }


    $tableName = "puzzle_{$puzzleId}_comments";
    $query = "SHOW TABLES LIKE '$tableName'";
    $cmntTableExists = $conn->execute_query($query);

    if($cmntTableExists->num_rows==0){
        $createCommentTableSQL="CREATE TABLE IF NOT EXISTS `puzzle_{$puzzleId}_comments` (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(10) NOT NULL,
        commentString TEXT,
        commentDate TIMESTAMP,
        edited INT DEFAULT 0
    )";
    $conn->execute_query($createCommentTableSQL);
    }

    $addCommentSQL="INSERT INTO `puzzle_{$puzzleId}_comments` (`username`,`commentString`,`commentDate`) VALUES (?,?,'$currentDateTime')";
    $addComment=$conn->execute_query($addCommentSQL,[$username,$comment]);
    if($addComment) {
        $commentatorSQL="SELECT `pageName` FROM user_additionaldata WHERE `username`='$username'";
        $commentatorData=$conn->execute_query($commentatorSQL);
        if($commentatorData->num_rows!=0) $commentator=$commentatorData->fetch_assoc();
        else return;

        $commentatorSQL2="SELECT `name` FROM user_primarydata WHERE `username`='$username'";
        $commentatorData2=$conn->execute_query($commentatorSQL2);
        if($commentatorData2->num_rows==0) return;
        else $commentator2=$commentatorData2->fetch_assoc();
        
        $query = "SELECT `id` AS `last_id` FROM `puzzle_{$puzzleId}_comments` ORDER BY `id` DESC LIMIT 1";
        $result=$conn->execute_query($query);
        $commentId=$result->fetch_assoc()["last_id"];

        //Insert commentId into the user comments list
        $insertCommentIntoProfileSQL="INSERT INTO {$username}_comments (`postId`,`commentId`, `date`) VALUES (?,?,'$currentDateTime')";
        $conn->execute_query($insertCommentIntoProfileSQL,[$puzzleId,$commentId]);

        $editOption="<span class='editComment' id=\"$commentId\" title='Edit Comment'>Edit</span>";    
        $deleteOption="<span class='deleteComment' id=\"$commentId\" title='Delete Comment'>Delete</span>";
        
        echo "<div class='userComment' id='userComment$commentId'>
        <div class=\"cmntVoteFlag\">
        <button><svg aria-hidden=\"true\" id=\"$commentId\" width=\"18\" height=\"18\" viewBox=\"0 0 18 18\"><path class='upvoteFlag' d=\"M3 2v14h2v-6h3.6l.4 1h6V3H9.5L9 2z\"></path></svg>
        </button title='Flag this Comment for serious issues or moderators attention'>
        </div>    
        <div class='userCommentBody'>
        <span>$comment</span>
        <span class='commentAuthorHyphen'>&mdash;</span>
        <a href=\"/users/$username/".$commentator["pageName"]."\"><span class='commentAuthor'>".$commentator2["name"]."</span></a>
        <span class='commentDate'>Just Now</span>&emsp;".$editOption.'&emsp;'.$deleteOption."
        </div></div>
        ";
        commentsAndCommitments();
    }
    else echo 0;
    }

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

?>