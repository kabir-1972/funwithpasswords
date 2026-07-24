<?php
$vote=isset($_POST["vote"])?$_POST["vote"]:"";
if($vote=="") return;
require "dbconnect.php";
require "checkCompletedAchievements.php";

error_reporting(E_ALL); 
ini_set('display_errors', 1); 

$ip = getenv('HTTP_CLIENT_IP')?:
getenv('HTTP_X_FORWARDED_FOR')?:
getenv('HTTP_X_FORWARDED')?:
getenv('HTTP_FORWARDED_FOR')?:
getenv('HTTP_FORWARDED')?:
getenv('REMOTE_ADDR');

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];


$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";


$checkAccessSQL="SELECT `userid` FROM `questions` WHERE `postId`= ?";
$checkAccessResult=$conn->execute_query($checkAccessSQL,[$puzzleId]);
$puzzleCreator=$checkAccessResult->fetch_assoc()['userid'];

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}
else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
        $username=$getUsernameResult->fetch_assoc()["username"];
        if($username==$puzzleCreator) {echo -1; return;}
        $additionalDataSQL="SELECT * from user_additionaldata WHERE `username`=?";
        $additionalDataResult=$conn->execute_query($additionalDataSQL,[$username]);
        $userXp=$additionalDataResult->fetch_assoc()["xp"];

        if($userXp<15){ echo -2; return;}
        if($userXp<100&&$vote<0){ echo -4; return;}

        $checkForVote="SELECT * from {$username}_votes WHERE `voteLocation`=? AND `vote`=?";
        $checkForVoteResult=$conn->execute_query($checkForVote,[$puzzleId,$vote]);
        if($checkForVoteResult->num_rows>0) {
            /*
                User has already voted it, remove it now if its the same
            */
            
            //Since user is cancelling its upvote, remove the upvote from the questions table first
                if($vote>0){
                    $removeUpvoteForQuestions="UPDATE `questions` SET `upvotes`=`upvotes`-1 WHERE `postId` = ?";
                    $removeUpvoteForQuestionData=$conn->execute_query($removeUpvoteForQuestions,[$puzzleId]);
                    if(!$removeUpvoteForQuestionData) return;
                    bePositive();
                }

                //Insert the Delete Record Into the Global Votings

                $deleteVote="INSERT INTO globalvotes (postId, receiverUserName, senderIp, senderUserName, voteTime, addOrDelete) VALUES (?,?,?,?,'$currentDateTime',?)";
                $conn->execute_query($deleteVote,[$puzzleId,$puzzleCreator, $ip, $username, 1]);

                $deleteVote="DELETE FROM {$username}_votes WHERE `voteLocation`=?";
                $conn->execute_query($deleteVote,[$puzzleId]);
                
                $changeScoreForPuzzle="UPDATE questions SET `score` = `score`-$vote WHERE `postId` = ?";
                $conn->execute_query($changeScoreForPuzzle,[$puzzleId]);
                
                $changeInXp=$vote<0?2:-10;
                $changeXPForAuthor="UPDATE user_additionaldata SET `xp` = `xp`+$changeInXp WHERE `username` = ?";
                $conn->execute_query($changeXPForAuthor,[$puzzleCreator]);
                experienced($puzzleCreator);
                $deleteXPForAuthor="DELETE FROM {$puzzleCreator}_xp WHERE `postId`=? AND `xp`=?";
                $conn->execute_query($deleteXPForAuthor,[$puzzleId,$changeInXp]);
                
                $insertIntoNotifications="INSERT INTO {$puzzleCreator}_notifications (date, notificationString, seen, type, postId, xpChange) VALUES ('$currentDateTime',?,0,3,?,?)";
                $conn->execute_query($insertIntoNotifications,['Change in Vote',$puzzleId,-$changeInXp]);  

                $chooseScore="SELECT score FROM `questions` WHERE `postId` = ?";
                $scoreData=$conn->execute_query($chooseScore,[$puzzleId]);

                if($conn) echo "a|".$scoreData->fetch_assoc()["score"];
        }
        else{
            /**
             * In case this is the first time the user is voting a new vote
             * Or this is the first time the user is voting a new puzzle
             */ 
                if($vote>0){
                    $incrementUpvoteForQuestions="UPDATE `questions` SET `upvotes`=`upvotes`+1 WHERE `postId` = ?";
                    $incrementUpvoteForQuestionData=$conn->execute_query($incrementUpvoteForQuestions,[$puzzleId]);
                    if(!$incrementUpvoteForQuestionData) return;
                    bePositive();
                }
                $deleteVote="INSERT INTO globalvotes (postId, receiverUserName, senderIp, senderUserName, voteTime, addOrDelete) VALUES (?,?,?,?,'$currentDateTime',?)";
                $conn->execute_query($deleteVote,[$puzzleId,$puzzleCreator, $ip, $username, 0]);

                $insertVote="INSERT INTO {$username}_votes (`vote`, `voteLocation`, `voteDate`) VALUES (?,?,'$currentDateTime')";
                
                $conn->execute_query($insertVote,[$vote,$puzzleId]);
                
                $changeScoreForPuzzle="UPDATE questions SET `score` = `score`+$vote WHERE `postId` = ?";
                $conn->execute_query($changeScoreForPuzzle,[$puzzleId]);
                
                $changeInXp=$vote<0?-2:10;

                $changeXPForAuthor="UPDATE user_additionaldata SET `xp` = `xp`+$changeInXp WHERE `username` = ?";
                $conn->execute_query($changeXPForAuthor,[$puzzleCreator]);
                experienced($puzzleCreator);
                $insertXPForAuthor="INSERT INTO {$puzzleCreator}_xp (`xp`,`xpDate`,`postId`) VALUES (?,'$currentDateTime',?)";
                $conn->execute_query($insertXPForAuthor,[$changeInXp,$puzzleId]);
                
                $insertIntoNotifications="INSERT INTO {$puzzleCreator}_notifications (date, notificationString, seen, type, postId, xpChange) VALUES ('$currentDateTime',?,0,3,?,?)";
                $conn->execute_query($insertIntoNotifications,['Change in Vote',$puzzleId,$changeInXp]);  
                
                $chooseScore="SELECT score FROM `questions` WHERE `postId` = ?";
                $scoreData=$conn->execute_query($chooseScore,[$puzzleId]);

                if($conn) echo "a|".$scoreData->fetch_assoc()["score"];
        }
    }
}


?>