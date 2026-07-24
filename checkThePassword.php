<?php

error_reporting(E_ALL); 
ini_set('display_errors', 1); 

$password=isset($_POST["password"])?$_POST["password"]:"";
$passedconditions=0;
if($password=="") return;

$username="";
require "dbconnect.php";
require "checkCompletedAchievements.php";

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}

$getUsernameSQL="SELECT `username` FROM securitycodes WHERE `securityCode`=? AND `extraSecurityCode`=?";
$getUsername=$conn->execute_query($getUsernameSQL,[$securityCode,$extraSecurityCode]);

if($getUsername->num_rows==0) {echo -3; return;}
else $username=$getUsername->fetch_assoc()["username"];

$checkBan=checkVisitorBan();
if($checkBan==1) return;

function checkVisitorBan(){
    global $conn;
    global $username;
    global $currentDateTime;

    $lookForBanData="SELECT * FROM `suspended_users` WHERE `userid`=?";
    $lookForBan=$conn->execute_query($lookForBanData,[$username]);
    if($lookForBan->num_rows==0) return 0;
    else{
        $banData=$lookForBan->fetch_assoc();
        $banEnd=$banData["suspensionEnd"];
        $banEndTime=strtotime($banEnd);
        $currentTime=time();
        if($banEndTime>$currentTime) {echo 0; return 1;}
        else return 0;
    } 
}

addAnAttempt();

$consonants=['b','c','d','f','g','h','j','k','l','m','n','p','q','r','s','t','v','w','x','y','z'];
$vowels=['a','e','i','o','u'];

function addAnAttempt(){
    global $puzzleId;
    global $conn;
    global $username;
    global $password;
    global $passedconditions;
    global $currentDateTime;

    $checkForAttemptSQL="SELECT * FROM puzzle_{$puzzleId}_attempts WHERE status=0 AND `username`=?";
    $attemptData=$conn->execute_query($checkForAttemptSQL,[$username]);
    if(!$attemptData) {echo 0; return;}

    $getAttemptsAndSolves="SELECT `attempts`, `solves`, `userid` FROM `questions` WHERE `postId`=?";
    $attemptsAndSolves=$conn->execute_query($getAttemptsAndSolves,[$puzzleId]);
    $attemptsAndSolvesData=$attemptsAndSolves->fetch_assoc();
    $puzzleAuthor=$attemptsAndSolvesData["userid"];

if($puzzleAuthor==$username) return;

$checkForSolveSQL="SELECT * FROM puzzle_{$puzzleId}_attempts WHERE status=1 AND `username`=?";
$solveData=$conn->execute_query($checkForSolveSQL,[$username]);

if($solveData->num_rows>0) return;

if($attemptData->num_rows==0){
    /**
     * Insert attempt data since no attempt has been taken before
    **/
    $insertAttemptData="INSERT INTO puzzle_{$puzzleId}_attempts (`username`, `attemptTime`, `attemptPassword`, `status`,`attemptEnd`) VALUES (?, '$currentDateTime', ?, 0, ?)";
    $insertAttempt=$conn->execute_query($insertAttemptData,[$username,$password,$passedconditions]);
    if(!$insertAttempt){echo '0'; return;}
    //update The Fill Value
    $updateFillValue="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Patience'";
    $conn->execute_query($updateFillValue);

    $updateFillValue="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Perseverance'";
    $conn->execute_query($updateFillValue);

    $hardness=1-(((int)$attemptsAndSolvesData["solves"])/((int)($attemptsAndSolvesData["attempts"])+1));
    $hardness=number_format($hardness, 3);
    $setAttemptData="UPDATE `questions` SET `attempts`=`attempts`+1, `hardness`=? WHERE `postId`=?";
    $setAttempt=$conn->execute_query($setAttemptData,[$hardness,$puzzleId]);
    if(!$setAttempt){echo '0'; return;}
    updateTheHardnessTable($hardness);
    influencer($puzzleAuthor);
    patience($username);
}
else{
    //An attempt has already been taken previously from this id, check that attempt
    $attemptAndPasswordData=$attemptData->fetch_assoc();
    $lastAttempt=$attemptAndPasswordData["attemptEnd"];
    $lastPassword=$attemptAndPasswordData["attemptPassword"];

    if($lastPassword==$password||$lastAttempt>=$passedconditions) return;

    $insertAttemptData="UPDATE puzzle_{$puzzleId}_attempts SET `attemptTime`='$currentDateTime', `attemptEnd`='$lastAttempt', `attemptPassword`=?, `status`=0 WHERE `username`=?";
    $insertAttempt=$conn->execute_query($insertAttemptData,[$lastPassword,$username]);
    if(!$insertAttempt){echo '0'; return;}
    
    $hardness=1-((int)$attemptsAndSolvesData["solves"]/(int)($attemptsAndSolvesData["attempts"])+1);
    $hardness=number_format($hardness, 3);

    $setAttemptData="UPDATE `questions` SET `attempts`=`attempts`+1, `hardness`=? WHERE `postId`=?";
    $setAttempt=$conn->execute_query($setAttemptData,[$hardness,$puzzleId]);
    if(!$setAttempt){echo '0'; return;}

        //update The Fill Value
    $updateFillValue="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Patience'";
    $conn->execute_query($updateFillValue);
    
    $updateFillValue="UPDATE {$username}_achievements SET `fill`=`fill`+1 WHERE `achievementName`='Perseverance'";
    $conn->execute_query($updateFillValue);

    updateTheHardnessTable($hardness);
    influencer($puzzleAuthor);
    patience($username);
}

}
$getPasswordConditions="SELECT * FROM `puzzle_$puzzleId`";
$passwordData=$conn->execute_query($getPasswordConditions);
$conditionList=$passwordData->fetch_assoc()["conditionQuery"];
$conditionList=explode('|',$conditionList);

for($i=0;$i<count($conditionList);$i++){
    $passwordDataGrp=$passwordData->fetch_assoc();
    $conditionData=$passwordDataGrp["conditionQuery"];
    $conditionTitle=$passwordDataGrp["conditionTitle"];
    if(!checkThePassword($conditionData,$conditionTitle)) {
        break;
    }
    if($passedconditions==count($conditionList)){
        echo "Puzzle Solved Successfully";
        addSolveData($password,$passedconditions);
        break;
        
    }
}

function updateTheHardnessTable($hardness){
    global $puzzleId;
    global $conn;
    global $currentDateTime;
    
    $getHardnessSQL="SELECT `hardness` FROM `questions` WHERE `postId`=?";
    $getHardness=$conn->execute_query($getHardnessSQL,[$puzzleId]);
    if(!$getHardness) return;

    $insertHardnesSQL="INSERT INTO `puzzle_{$puzzleId}_hardness` (`hardness`, `date`) VALUES ($hardness, '$currentDateTime')";
    $conn->execute_query($insertHardnesSQL);
}


function checkThePassword($conditionData,$conditionTitle){
    global $password;
    global $passedconditions;
    global $consonants;
    global $vowels;
    global $currentDateTime;
    
    $length=strlen($password);
    /*conditionData must always have the format of:
    0 Prompt: Explaination of the user prompt
    1 CountingChecks: Whether to count position from the beginning or the end
    2 ContainChecks: Whether to hold the character or not
    3 Word: Something that is to be in the password
    4 Range: Range where the condition needs to be applied
    
    -->imageSlideConditioning has an extra conditionData
    */

    /*
    The above works for condiitonTitle that starts with 
    customCondition, imageConditioning, mathematics, imageSlideConditioning, wordle
    */

    $conditionData=explode('`',$conditionData);
    if(str_starts_with($conditionTitle,'customCondition')||
    str_starts_with($conditionTitle,'imageConditioning')||
    str_starts_with($conditionTitle,'mathematics')||
    str_starts_with($conditionTitle,'imageSlideConditioning')||
    str_starts_with($conditionTitle,'wordle')){
    
    if(str_starts_with($conditionTitle,'imageSlideConditioning'))
    array_shift($conditionData);    
        $prompt="Password ";
        $theRange=urldecode($conditionData[4]);
        $words=urldecode($conditionData[3]);
        $position=$conditionData[1];
        $contain=$conditionData[2];
        /**
         * Include other data alongside the conditionTitle to the echo statement
         * For example, the word length for wordle
         */
        if(str_starts_with($conditionTitle,'wordle')) $newConditionTitle=$conditionTitle.'|'.strlen($words);  
        else $newConditionTitle=$conditionTitle;
        //Necessary Prompt for Mathematics, since there is no custom Prompt made for it
        
        if($theRange=='0-'){
        if($contain=='0'){
                //Check whether to start from the beginning or end based on 0 or 1s of position
            if($position==0){
            if(str_starts_with($conditionTitle,'mathematics'))
                $prompt.="cannot contain the answer to the following mathematical problem at the beginning of the password.";
            else $prompt.="cannot contain the answer to the following question (or riddle) at the beginning of the password. ";    

            if(str_starts_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.urldecode($conditionData[0]).'|'.$passedconditions;
                return false;
            }
            else {$passedconditions++; return true;}
            }
            else{
            if(str_starts_with($conditionTitle,'mathematics'))
                $prompt.="cannot contain the answer to the following mathematical problem at the beginning";
            else $prompt.="cannot contain the answer to the following question (or riddle) at the beginning";    
            $prompt.=" starting from the end of the password.";
            if(str_ends_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.urldecode($conditionData[0]).'|'.$passedconditions;
                return false;
            }
            else {$passedconditions++; return true;}
            }
        }
        //Password can contain at the beginning
        else{
        if($position==0){
            if(str_starts_with($conditionTitle,'mathematics'))
            $prompt.="needs to contain the answer to the following mathematical problem at the beginning of the password.";
            else $prompt.="needs to contain the answer to the following question (or riddle) at the beginning of the password. ";    
            
            if(!str_starts_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.urldecode($conditionData[0]).'|'.$passedconditions;
                return false;
            }

            else {$passedconditions++; return true;}
        }
        else{
            if(str_starts_with($conditionTitle,'mathematics'))
            $prompt.="needs to contain the answer to the following mathematical problem at the beginning";
            else $prompt.="needs to contain the answer to the following question (or riddle) at the beginning";    
            $prompt.="starting from the end of the password";
            if(!str_ends_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.urldecode($conditionData[0]).'|'.$passedconditions;
                return false;
            }

            else {$passedconditions++; return true;}
        }
        }
}
    else if($theRange=='-0'){
        if($contain=='0'){
            if($position==0){
            if(str_starts_with($conditionTitle,'mathematics'))
            $prompt.="cannot contain the answer to the following mathematical problem at the end of the password.";
            else $prompt.="cannot contain the answer to the following question (or riddle) at the end of the password. ";    
            
            if(str_ends_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.($conditionData[0]).'|'.$passedconditions;
                return false;
            }

            else {$passedconditions++; return true;}
        }
        else{
            if(str_starts_with($conditionTitle,'mathematics'))
            $prompt.="cannot contain the answer to the following mathematical problem at the end";
            else $prompt.="cannot contain the answer to the following question (or riddle) at the end";    
            $prompt.="starting from the end of the password";
            if(str_starts_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.($conditionData[0]).'|'.$passedconditions;
                return false;
            }

            else {$passedconditions++; return true;}
        }
        }
        else{
            if($position==0){
                if(str_starts_with($conditionTitle,'mathematics'))
            $prompt.="needs to contain the answer to the following mathematical problem at the end of the password.";
            else $prompt.="needs to contain the answer to the following question (or riddle) at the end of the password. ";    
            
            if(!str_ends_with($password,$words)){
                echo $newConditionTitle.'|'.$prompt.'|'.($conditionData[0]).'|'.$passedconditions;
                return false;
            }

            else {$passedconditions++; return true;}
        }
        else{
            if(!str_starts_with($conditionTitle,'mathematics'))
        $prompt.="needs to contain the answer to the following mathematical problem at the end";
        else $prompt.="needs to contain the answer to the following question (or riddle) at the end";     
        $prompt.="starting from the end of the password";   
        
        if(!str_starts_with($password,$words)){
            echo $newConditionTitle.'|'.$prompt.'|'.($conditionData[0]).'|'.$passedconditions;
            return false;
        }

        else {$passedconditions++; return true;}
        }
        }
    }
    else if(str_contains($theRange,',')){
        
        $rangesForPrompt=str_replace(",",", ",$theRange);
        if($conditionData[2]==0)   $prompt.="cannot contain";
        else $prompt.="needs to contain";

        if (strrpos($rangesForPrompt, ',') !== false) 
        $rangesForPrompt = substr_replace($rangesForPrompt, ' and ', strrpos($rangesForPrompt, ','), 1);
        $prompt.=" the answer to the following question (or riddle) in position(s) <span id='mark'>".$rangesForPrompt."</span>";
        
        if($position==0)
        $prompt.=" starting from the beginning of the Password.";
        else $prompt.=" starting from the end of the Password.";
        $ranges=explode(',',$theRange);
        foreach($ranges as $range){
            if(!checkWithinRange($range,$words,$conditionData[2],$position)){
                echo "$conditionTitle|$prompt|".($conditionData[0])."|$passedconditions";
                return false;
            }
            return true;
        }
    }
    else{
        
        $rangesForPrompt=str_replace(",",", ",$theRange);
        if($conditionData[2]==0)   $prompt.="cannot contain";
        else $prompt.="need to contain";

        if (strrpos($rangesForPrompt, ',') !== false) 
        $rangesForPrompt = substr_replace($rangesForPrompt, ' and ', strrpos($rangesForPrompt, ','), 1);
        $prompt.=" the answer to the following question (or riddle) in position(s) <span id='mark'>".$rangesForPrompt."</span>";
        
        
        if($position==0)
        $prompt.=" starting from the beginning of the Password.";
        else $prompt.=" starting from the end of the Password.";

        if(!checkWithinRange($theRange,$words,$conditionData[2],$position)){
            echo "$conditionTitle|$prompt|".($conditionData[0])."|$passedconditions";
            return false;
        }
        return true; 
    }

}
    /*
    Number must have the format like this:
    0. NumberPositions: The position or range of position where the number needs to be    
    1. Numbers: The range where the number is within, or the single number
    2. checkedCanOrNot: Several options: like 0,1,2,3 which means:
    0 means contain all
    1 means not contain all
    2 means contain any
    3 means not contain any
    3. checkedPositions: Counting position from beginning or end
    */

    if(str_starts_with($conditionTitle,'numbers')){
    $theRange=urldecode($conditionData[0]);
    $theNumber=urldecode($conditionData[1]);
    $option=urldecode($conditionData[2]);
    $position=(int)urldecode($conditionData[3]);

if($position==0){
    if(str_contains($theNumber,',')){
    $theNumbers=explode(',',$theNumber);
      /**
       * If there are multiple ranges, then divide them out
       * else do not divide them out
       **/
    if(str_contains($theRange,',')){
    $theRanges=explode(',',$theRange);
    $logicCount=count($theNumbers)>count($theRanges)?count($theNumbers):count($theRanges);
      for($i=0;$i<$logicCount;$i++){
        if(!isset($theNumbers[$i]))     $i=count($theNumbers)-1;
        
        for($j=0;$j<$logicCount;$j++){
            if(!isset($theRanges[$j]))   $j=count($theRanges)-1;
            if(!checkNumbersPosition($option,$conditionTitle,$theNumbers[$i],$theRanges[$j]))
            return false;                 
        }    
        }
        $passedconditions++; return true;
    }
    else{
        for($i=0;$i<count($theNumbers);$i++){
        if(!checkNumbersPosition($option,$conditionTitle,$theNumbers[$i],$theRange))
        return false;     
    }
    $passedconditions++; return true;
    }
    }   
    else{
        if(str_contains($theRange,',')){
            $theRanges=explode(',',$theRange);
              for($i=0;$i<count($theRanges);$i++){
                    if(!checkNumbersPosition($option,$conditionTitle,$theNumber[$i],$theRanges[$i]))
                    return false;   
                }
                $passedconditions++; return true;
            }
            else{ 
                if(checkNumbersPosition($option,$conditionTitle,$theNumber,$theRange)){
            $passedconditions++; return true;
            }
            else return false;
        }     
    }
}
/**
 * If the position is 1, consider starting from the end of the password.
 */
else{
    if(str_contains($theNumber,',')){
        $theNumbers=explode(',',$theNumber);
          /**
           * If there are multiple ranges, then divide them out
           * else do not divide them out
           **/
        if(str_contains($theRange,',')){
        $theRanges=explode(',',$theRange);
        $logicCount=count($theNumbers)>count($theRanges)?count($theNumbers):count($theRanges);
          for($i=0;$i<$logicCount;$i++){
            if(!isset($theNumbers[$i]))     $i=count($theNumbers)-1;
            
            for($j=0;$j<$logicCount;$j++){
                if(!isset($theRanges[$j]))   
                    $j=count($theRanges)-1;
                    //var_dump($theRanges);
                if(!checkNumbersPosition2($option,$conditionTitle,$theNumbers[$i],$theRanges[$j]))
                return false;                 
            }    
            }
            $passedconditions++; return true;
        }
        else{
            for($i=0;$i<count($theNumbers);$i++){
            if(!checkNumbersPosition2($option,$conditionTitle,$theNumbers[$i],$theRange))
            return false;     
        }
        $passedconditions++; return true;
        }
        }   
        else{
            if(str_contains($theRange,',')){
                $theRanges=explode(',',$theRange);
                  for($i=0;$i<count($theRanges);$i++){
                        if(!checkNumbersPosition2($option,$conditionTitle,$theNumber[$i],$theRanges[$i]))
                        return false;   
                    }
                    $passedconditions++; return true;
                }
                else{ 
                    if(checkNumbersPosition2($option,$conditionTitle,$theNumber,$theRange)){
                $passedconditions++; return true;
                }
                else return false;
            }     
        }
}    
}

/**
 * For Custom Character Mapping, conditionData is arranged in this way:
 * 0. description: to be shown to the user [First Half]
 * 1. characters: to map them
 * 2. positions: to set them or not
 * 3. description: other half that is to be shown:
 * 4. positionCondition: 0 or 1 for beginning or end
 */

if(str_starts_with($conditionTitle,'customCharacterMapping')){
        $description=$conditionData[0];
        $description2=$conditionData[3];
        $characters=urldecode($conditionData[1]);
        $characters=explode(',',$characters);        
        $positions=urldecode($conditionData[2]);
        $positions=explode(',',$positions);
        $position=$conditionData[4];
    if($position==0){
        for($i=0;$i<count($characters);$i++){
            if($positions[$i]<0){
                if(!isset($password[-$positions[$i]-1])||$password[-$positions[$i]-1]==$characters[$i]){
                    echo $conditionTitle.'|'.$description.'|'.$description2.'|'.$passedconditions; return false;
                }}
                else{
                  if(!isset($password[$positions[$i]-1])||$password[$positions[$i]-1]!=$characters[$i]){
                    echo $conditionTitle.'|'.$description.'|'.$description2.'|'.$passedconditions; return false;
                }} 
        }
        $passedconditions++; return true;
    }    
else{
   for($i=0;$i<count($characters);$i++){
    if($positions[$i]<0){
        if($password[$length+$positions[$i]]==$characters[$i]){
            echo $conditionTitle.'|'.$description.'|'.$description2.'|'.$passedconditions; return false;
        }}
        else{
          if($password[$length-$positions[$i]]!=$characters[$i]){
            echo $conditionTitle.'|'.$description.'|'.$description2.'|'.$passedconditions; return false;
        }} 
} 
$passedconditions++; return true;
}
  }

  if(str_starts_with($conditionTitle,'containConsonants')||str_starts_with($conditionTitle,'containVowels')){
        $theRange=urldecode($conditionData[0]);
        $consonantsPosition=urldecode($conditionData[1]);
        $consonantsPosition=explode(',',$consonantsPosition);
        $consonantsPosition = array_map(function($n) {
            return (int)$n;
        }, $consonantsPosition);

        if(str_starts_with($conditionTitle,'containConsonants')){
        $consonantsToConsider=array_map(function($index) use ($consonants) {
            return $consonants[$index];
        }, $consonantsPosition); }
        
        else{
        $consonantsToConsider=array_map(function($index) use ($vowels) {
                return $vowels[$index];
        }, $consonantsPosition);    
        };

        $containOrNot=$conditionData[2];
        $position=$conditionData[3];
        
        //Replace the last comma with an and
        $consonantsToConsiderForPrompt=implode(', ',$consonantsToConsider);
        if (strrpos($consonantsToConsiderForPrompt, ',') !== false) 
        $consonantsToConsiderForPrompt = substr_replace($consonantsToConsiderForPrompt, ' and ', strrpos($consonantsToConsiderForPrompt, ','), 1);

    if(str_starts_with($conditionTitle,'containConsonants')){        
if($position==0){
      /**
       * If there are multiple ranges, then divide them out
       * else do not divide them out
       **/
    if($containOrNot==0){
        if(count($consonantsToConsider)==21)
        $prompt="Password cannot contain any consonants";
        else $prompt="Password needs to contain all the consonants but <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
    }
    else{
        if(count($consonantsToConsider)==21)
        $prompt="Password needs to contain all the consonants";
        else $prompt="Password needs to contain the consonant(s) <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
    } 
    if(str_contains($theRange,',')){
    $theRanges=explode(',',$theRange);
    for($i=0;$i<count($theRanges);$i++)
        if(!checkCharactersFromConsonantsArray($consonantsToConsider,$theRanges[$i],$containOrNot)){
            echo $conditionTitle."|".$prompt." within the position(s) ".$theRange." starting from the beginning of the password.|". $passedconditions;
            return false;
    }
    }
    else{
        if(!checkCharactersFromConsonantsArray($consonantsToConsider,$theRange,$containOrNot)){
            echo $conditionTitle."|".$prompt." within the position(s) ".$theRange." starting from the beginning of the password.|". $passedconditions;
            return false;
    }
    }
    $passedconditions++; return true;  
}
else{
         /**
       * If there are multiple ranges, then divide them out
       * else do not divide them out
       **/

      if($containOrNot==0){
        if(count($consonantsToConsider)==21)
        $prompt="Password cannot contain any consonants";
        else $prompt="Password needs to contain all the consonants but <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
    }
    else{
        if(count($consonantsToConsider)==21)
        $prompt="Password needs to contain all the consonants";
        else $prompt="Password needs to contain the consonant(s) <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
    } 
    if(str_contains($theRange,',')){
    $theRanges=explode(',',$theRange);
    for($i=0;$i<count($theRanges);$i++)
        if(!checkCharactersFromConsonantsArrayStartFromEnd($consonantsToConsider,$theRanges[$i],$containOrNot)){
            echo $conditionTitle."|".$prompt." within the position(s) <span id='mark'>".$theRange.".</span> starting from the end of the password.|". $passedconditions;
            return false;
    }
    }
    else{
        if(!checkCharactersFromConsonantsArrayStartFromEnd($consonantsToConsider,$theRange,$containOrNot)){
            echo $conditionTitle."|".$prompt." within the position(s) <span id='mark'>".$theRange.".</span> starting from the end of the password.|". $passedconditions;
            return false;
    }
    }
    $passedconditions++; return true;  
} 
} 

else{
    if($position==0){
        /**
         * If there are multiple ranges, then divide them out
         * else do not divide them out
         **/
      if($containOrNot==0){
          if(count($consonantsToConsider)==5)
          $prompt="Password cannot contain any vowels";
          else $prompt="Password needs to contain all the vowels but <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
      }
      else{
          if(count($consonantsToConsider)==5)
          $prompt="Password needs to contain all the vowels";
          else $prompt="Password needs to contain the vowel(s) <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
      } 
      
      if(str_contains($theRange,',')){
      $theRanges=explode(',',$theRange);
      for($i=0;$i<count($theRanges);$i++)
          if(!checkCharactersFromVowelsArray($consonantsToConsider,$theRanges[$i],$containOrNot)){
              echo $conditionTitle."|".$prompt." within the position(s) ".$theRange." starting from the beginning of the password.|". $passedconditions;
              return false;
      }
      }
      else{
          if(!checkCharactersFromVowelsArray($consonantsToConsider,$theRange,$containOrNot)){
              echo $conditionTitle."|".$prompt." within the position(s) ".$theRange." starting from the beginning of the password.|". $passedconditions;
              return false;
      }
      }
      $passedconditions++; return true;  
  }
  else{
        if($containOrNot==0){
          if(count($consonantsToConsider)==5)
          $prompt="Password cannot contain any vowels";
          else $prompt="Password needs to contain all the vowels but <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
      }
      else{
          if(count($consonantsToConsider)==5)
          $prompt="Password needs to contain all the vowels";
          else $prompt="Password needs to contain the vowel(s) <span id='mark'>".$consonantsToConsiderForPrompt.'</span>';
      } 
      if(str_contains($theRange,',')){
      $theRanges=explode(',',$theRange);
      for($i=0;$i<count($theRanges);$i++)
          if(!checkCharactersFromVowelsArrayStartFromEnd($consonantsToConsider,$theRanges[$i],$containOrNot)){
              echo $conditionTitle."|".$prompt." within the position(s) <span id='mark'>".$theRange."</span> starting from the end of the password.|". $passedconditions;
              return false;
      }
      }
      else{
          if(!checkCharactersFromVowelsArrayStartFromEnd($consonantsToConsider,$theRange,$containOrNot)){
              echo $conditionTitle."|".$prompt." within the position(s) <span id='mark'>".$theRange."</span> starting from the end of the password.|". $passedconditions;
              return false;
      }
      }
      $passedconditions++; return true;  
  } 
  }    
}

    if(str_starts_with($conditionTitle,'vowelsMoreThanConsonants')){
    $theRange=urldecode($conditionData[0]);
    $difference=$conditionData[1];
    $condition=$conditionData[2];
    $position=$conditionData[3];
    if($condition==0)
    $prompt="Password must contain <span id='mark'>$difference</span> more vowels than consonants";
    else if($condition==1)
    $prompt="Password must contain equal number of vowels and consonants";
    else $prompt="Password must contain <span id='mark'>$difference</span> more consonants than vowels";

    $prompt.=" within the position(s) <span id='mark'>$theRange</span>";
    $prompt.=$position==0?" starting from the beginning of the Password":"starting from the end of the Password";    
    if(str_contains($theRange,',')){
        $theRanges=explode(',',$theRange);
          for($i=0;$i<count($theRanges);$i++){
                if(!countVowelsAndConsonants($condition,$difference,$theRanges[$i],$position))
                echo $conditionTitle."|".$prompt.'|'. $passedconditions;
                return false;   
            }
            $passedconditions++; 
            return true;
        }
        else{ 
        if(!countVowelsAndConsonants($condition,$difference,$theRange,$position)){
            echo $conditionTitle."|".$prompt.'|'. $passedconditions;
            return false;
        }
        $passedconditions++; 
        return true;
    }
    }

if(str_starts_with($conditionTitle,'containCharacters')){
        $theCharacters=urldecode($conditionData[0]);
        $theCharacters=explode(',',$theCharacters);
        $thepositions=urldecode($conditionData[1]);
        $thepositions=explode(',',$thepositions);


        $condition=(int)$conditionData[2];
        $position=(int)$conditionData[3];

        $charactersForPrompt=implode(', ',$theCharacters);
        if (strrpos($charactersForPrompt, ',') !== false) 
        $consonantsToConsiderForPrompt = substr_replace($charactersForPrompt, ' and ', strrpos($charactersForPrompt, ','), 1);

        $positionsForPrompt=implode(', ',$thepositions);
        if (strrpos($positionsForPrompt, ',') !== false) 
        $positionsForPrompt = substr_replace($positionsForPrompt, ' and ', strrpos($positionsForPrompt, ','), 1);

        if($condition==0)
        $prompt="Password cannot contain";
        else $prompt="Password needs to contain";

        $prompt.=" the characters <span id='mark'>".$charactersForPrompt."</span> in the positions <span id='mark'>".$positionsForPrompt.'</span>';

        if($position==0)
        $prompt.=" starting from the begining of the password.";
        else $prompt.=" starting from the end of the password.";


        for($i=0;$i<count($thepositions);$i++){
            if(!checkIfContainsCharacters($thepositions[$i],$position,$condition,$theCharacters[$i])){
                echo $conditionTitle.'|'.$prompt.'|'.$passedconditions; break;
                return false;
            }
        }
        $passedconditions++; return true;   
}
if(str_starts_with($conditionTitle,'oddEvenVowelsConsonants')){
    $theRange=urldecode($conditionData[3]);
    $OddOrEvenVowel=$conditionData[1];
    $OddOrEvenConsonant=$conditionData[2];
    $position=$conditionData[0];
    $overallConditionString="";

    $prompt="Password need to contain ";
    if($OddOrEvenVowel!='-1'){
    for($i=0;$i<strlen($OddOrEvenVowel);$i++)
        $overallConditionString.=$OddOrEvenVowel[$i];
    }
    if($OddOrEvenConsonant!='-1'){
        for($i=0;$i<strlen($OddOrEvenConsonant);$i++)
            $overallConditionString.=(string)((int)$OddOrEvenConsonant[$i]+2);
    }

    if($OddOrEvenVowel==0) $prompt.="odd number of vowels";
    else if ($OddOrEvenVowel==1) {if($prompt!="Password need to contain ") $prompt.=", "; $prompt.="even number of vowels";}

        
    if($OddOrEvenConsonant==0) {if($prompt!="Password need to contain ") $prompt.=", "; $prompt.="odd number of consonants";}
    else if ($OddOrEvenConsonant==1) {if($prompt!="") $prompt.=", "; $prompt.="even number of consonants";}


    if (strrpos($prompt, ',') !== false) 
        $prompt = substr_replace($prompt, ' and ', strrpos($prompt, ','), 1);

    if (strrpos($theRange, ',') !== false) 
    $theRangeForPrompt = substr_replace($theRange, ' and ', strrpos($theRange, ','), 1);
    else $theRangeForPrompt=$theRange;

    $prompt.=' in the positions <span id="mark">'.$theRangeForPrompt.'</span> starting from the ';
    if($position==0) $prompt.="beginning";
    else $prompt.="end";

    $prompt.=" of the password.";

    
    if(str_contains($theRange,',')){
        $theRanges=explode(',',$theRange);
        if(count($theRanges)>strlen($overallConditionString)){
            $paddingLength=count($theRanges)-strlen($overallConditionString);
            $overallConditionString.=str_repeat(substr($overallConditionString, -1), $paddingLength);
            }
          for($i=0;$i<count($theRanges);$i++){
                if(!oddVowelsOrConsonants($overallConditionString[$i],$theRanges[$i],$position)){
                echo $conditionTitle."|".$prompt.'|'. $passedconditions;
                return false;} 
            }
            $passedconditions++; 
            return true;
        }
        else{ 
            if(!oddVowelsOrConsonants($OddOrEvenVowel,$OddOrEvenConsonant,$theRange,$position)){
            echo $conditionTitle."|".$prompt.'|'. $passedconditions;
            return false;
        }
        $passedconditions++; 
        return true;
    }
}

if(str_starts_with($conditionTitle,'notContainCharacterMore')){
    $minOrMax=(int)$conditionData[0];
    $theRange=urldecode($conditionData[1]);
    $theCharacter=urldecode($conditionData[2]);
    $times=(int)$conditionData[3];
    $position=(int)$conditionData[4];
    $prompt="Password must have a ";

    if($minOrMax==1) $prompt.="minimum";
    else $prompt.="maximum";

    if (strrpos($theRange, ',') !== false) 
    $theRangeForPrompt = substr_replace($theRange, ' and ', strrpos($theRange, ','), 1);
    else $theRangeForPrompt=$theRange;

    $prompt.=" occurence of <span id='mark'>$times</span> of the character(s) <span id='mark'>$theCharacter</span> in the position(s) <span id='mark'>$theRangeForPrompt</span>";
    if($theRange!="0-"||$theRange!="-0"){
    if($position==0)    $prompt.=" starting from the beginning of the password.";
    else    $prompt.=" starting from the end of the password."; 
    }
    
    if(str_contains($theRange,',')){
        $theRanges=explode(',',$theRange);
          for($i=0;$i<count($theRanges);$i++){
                if(!notContainCharacterMore($minOrMax,$theRanges[$i],$theCharacter,$times,$position))
                echo $conditionTitle."|".$prompt.'|'. $passedconditions;
                return false;   
            }
            $passedconditions++; 
            return true;
        }
        else{ 
            if(!notContainCharacterMore($minOrMax,$theRange,$theCharacter,$times,$position)){
            echo $conditionTitle."|".$prompt.'|'. $passedconditions;
            return false;
        }
        $passedconditions++; 
        return true;
    }

}
if(str_starts_with($conditionTitle,'minimumMaximumLength')){
    $length=(int)$conditionData[1];
    $condition=(int)$conditionData[0];
    $pasLength=strlen($password);

    switch($condition){
        case 0: if($pasLength!=$length){
            echo $conditionTitle."|Password must be <span id='mark'>$length</span> characters long.|".$passedconditions;
            return false;} break;
        case 1: if($pasLength<$length){
            echo $conditionTitle."|Password must be at least <span id='mark'>$length</span> characters long.|".$passedconditions;
            return false;} break;
        case 2: if($pasLength>$length){
            echo $conditionTitle."|Password cannot be more than <span id='mark'>$length</span> characters long.|".$passedconditions;
            return false;} break;    
    }
    $passedconditions++; return true;
}

if(str_starts_with($conditionTitle,"specialCharacters")){
    $theRange=urldecode($conditionData[0]);
    $spCharacters=urldecode($conditionData[1]);
    $spCharactersForPrompt=$spCharacters;
    $spCharactersForPrompt=explode(',',$spCharactersForPrompt);

    for($i=0;$i<count($spCharactersForPrompt);$i++){
        if($spCharactersForPrompt[$i]=="0")
        $spCharactersForPrompt[$i]="<b>All Special Characters</b>";
    
        else if($spCharactersForPrompt[$i]=="0")
        $spCharactersForPrompt[$i]="<b>Any Special Characters</b>";
    
        else
        $spCharactersForPrompt[$i]="<b>".$spCharactersForPrompt[$i]."</b>";
    }
    $spCharactersForPrompt=implode(", ",$spCharactersForPrompt);

    if (strrpos($spCharactersForPrompt, ',') !== false) 
        $spCharactersForPrompt = substr_replace($spCharactersForPrompt, ' and ', strrpos($spCharactersForPrompt, ','), 1);

    $spCharactersForPrompt=str_replace("comma",",",$spCharactersForPrompt);

    $spCharacters=explode(',',$spCharacters);

    for($i=0;$i<count($spCharacters);$i++){
        if($spCharacters[$i]=='comma')
        $spCharacters[$i]=',';
    }
    $contain=$conditionData[2];
    $position=$conditionData[3];

    if (strrpos($theRange, ',') !== false) 
    $theRangeForPrompt = substr_replace($theRange, ' and ', strrpos($theRange, ','), 1);
    else $theRangeForPrompt=$theRange;

    $theRangeForPrompt=str_replace(",",", ",$theRangeForPrompt);
    $prompt="Password ";
    $contain==0?$prompt.="cannot contain ":$prompt.="needs to contain ";
    $prompt.=$spCharactersForPrompt."  in the position(s) ";
    $prompt.="<span id='mark'>".$theRangeForPrompt."</span>";

    if($position==0)
    $prompt.=" starting from the beginning of the Password.";
    else $prompt.=" starting from the end of the Password.";

    if(str_contains($theRange,',')){
        $theRanges=explode(',',$theRange);
        if(count($theRanges)>count($spCharacters)){
            $paddingLength=count($theRanges)-count($spCharacters);
            $lastSpCharacter=$spCharacters[count($spCharacters)-1];
            for($i=0;$i<$paddingLength;$i++)
                array_push($spCharacters,$lastSpCharacter);
            }
          for($i=0;$i<count($theRanges);$i++){
                if(!checkIfContainsCharacters($theRanges[$i],$position,$contain,$spCharacters[$i],1)){
                echo $conditionTitle."|".$prompt.'|'. $passedconditions;
                return false;} 
            }
            $passedconditions++; 
            return true;
        }
        else{ 
            if(!checkIfContainsCharacters($theRange,$position,$contain,$spCharacters[$i],1)){
            echo $conditionTitle."|".$prompt.'|'. $passedconditions;
            return false;
        }
        $passedconditions++; 
        return true;
    }

}

if(str_starts_with($conditionTitle,"camelCase")){
    $theWordsToConsider=urldecode($conditionData[2]);
 
    $theWords=explode(',',$theWordsToConsider);
    $listOfWordsForPrompt=join(', ',$theWords);
    $containOrNot=$conditionData[0];
    $case=$conditionData[1];
    if($case==0){
        $word=$theWords[0];
        for($i=1;$i<count($theWords);$i++)
            $word.=ucfirst($theWords[$i]);
    }
    else if($case==1){
        $word=$theWords[0];
        for($i=1;$i<count($theWords);$i++)
            $word.='_'($theWords[$i]);
    }
    else if($case==2){
        $word="";
        for($i=0;$i<count($theWords);$i++)
            $word.=ucfirst($theWords[$i]);
    }

    $position = strpos($password, $word);
    $format=$case==0?"camel case":($case==1?"snake case":"pascal case");
    if($containOrNot==0){
        if($position!==false){
            echo $conditionTitle."|Password cannot contain the words <span id='mark'>$listOfWordsForPrompt</span> in <span id='mark'>$format</span> format.|". $passedconditions;
            return false;
        }
        else {
            $passedconditions++; 
            return true;
        }
    }
    else{
        if($position==false){
            echo $conditionTitle."|Password must contain the words <span id='mark'>$listOfWordsForPrompt</span> in <span id='mark'>$format</span> format.|". $passedconditions;
            return false;
        }
        else {
            $passedconditions++; 
            return true;
        } 
    }
}
}

function notContainCharacterMore($minOrMax,$theRange,$theCharacter,$times,$position){
    global $password;
    $length=strlen($password);
    $theRange=trim($theRange);

    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;

    if($position==0) $substring = substr($password, $first-1, $last - $first + 1);
    else  {
        if($length<$last) return false;
        else $substring = substr($password, $length-$last, $last-$first+1);}
    
    if($minOrMax==0){
        if(substr_count($substring,$theCharacter)<=$times) return true;
        else return false;
    }
    else{
        if(substr_count($substring,$theCharacter)>=$times) return true;
        else return false;
    }
}
$specialCharacters=['!','@','#','$','%','^','&','*','(',')','-','_','=','+','\\','|','[',']','{','}',';',':','/','?','.','>','\'','"'];

function checkIfContainsCharacters($theRange,$position,$condition,$character,$special=0){
    //$special is 1 if it is a special character

    global $password;
    global $specialCharacters;
    $length=strlen($password);

    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;

    if($position==0) $substring = substr($password, $first-1, $last - $first + 1);
    else  {
        if($length<$last) return false;
        $substring = substr($password, $length-$last, $last-$first+1);}

    //if $special is 1, deal with special characters as well    
    if($special==1){
        if($character=='1'){
            if($condition==0){
            //Check if does not contain any of the special characters
            for($i=0;$i<count($specialCharacters);$i++){
                if(strpos($substring, $character)==false)
                return true;
            }
            return false;
            }
            else{
            //Check if contains any of the special characters
            for($i=0;$i<count($specialCharacters);$i++){
                if(strpos($substring, $character)!==false)
                return true;
            }
            return false;

            }
        }
        else if($character=='0'){
            if($condition==0){
            //Check if does not all of the special characters
            for($i=0;$i<count($specialCharacters);$i++){
                if(strpos($substring, $character)!==false)
                return false;
            }
            return true;
            }
            else{
            //Check if contains all of the special characters
            for($i=0;$i<count($specialCharacters);$i++){
                if(strpos($substring, $character)==false)
                return false;
            }
            return true;    
            }
        }
        else{
            if($condition==0){
                if(strpos($substring, $character)==false)
                return true;
                else return false;       
        }  
        else {
            if(strpos($substring, $character)!==false)
                return true;
                else return false;       
            }
        }
    }

    if($condition==0){
            if(strpos($substring, $character)==false)
            return true;
            else return false;       
    }  
    else {
        if(strpos($substring, $character)!==false)
            return true;
            else return false;       
        }
}

function countVowelsAndConsonants($condition,$difference,$theRange,$beginOrend){
    global $password;
    global $consonants;
    global $vowels;

    $numVowels=0;
    $numConsonants=0;
    $length=strlen($password);

    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}
    $first=(int)$first; $last=(int)$last;

    if($beginOrend==0)$substring = substr($password, $first-1, $last - $first + 1);
    else  {
        if($length<$last) return false;
        $substring = substr($password, $length-$last, $last-$first+1);}

    for($i=0;$i<strlen($substring);$i++){
        if(in_array($substring[$i],$vowels))
            $numVowels++;
        else if(in_array($substring[$i],$consonants))
            $numConsonants++;
    }
    
    switch($condition){
case '1':{
    if($numVowels==$numConsonants) return true;
    else return false;
};break;
case '0':{
    if($numVowels-$numConsonants==$difference) return true;
    else return false;
};break;
case '2':{
    if($numConsonants-$numVowels==$difference) return true;
    else return false;
    };break;
}
}

function oddVowelsOrConsonants($condition,$theRange,$position){
    global $password;
    global $consonants;
    global $vowels;

    $numVowels=0;
    $numConsonants=0;
    $length=strlen($password);

    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;
    if($position==0)$substring = substr($password, $first-1, $last - $first + 1);
    else  {
        if($length<$last) return false;
        $substring = substr($password, $length-$last, $last-$first+1);}

    for($i=0;$i<strlen($substring);$i++){
        if(in_array($substring[$i],$vowels))
            $numVowels++;
        else if(in_array($substring[$i],$consonants))
            $numConsonants++;
    }

    if((int)$condition==0){
        if($numVowels%2==1) return true;
        else return false;
    }
    else if((int)$condition==1){
        if($numVowels%2==0) return true;
        else return false;
    }

    else if((int)$condition==2){
        if($numConsonants%2==1) return true;
        else return false;
    }
    else if((int)$condition==3){
        if($numConsonants%2==0) return true;
        else return false;
    }  
}

function checkCharactersFromConsonantsArray($arrayToConsider,$theRange,$containOrNot){
    global $password;
    global $vowels;
    
    $forbiddenCharacters=array_merge($arrayToConsider,$vowels);
    $forbiddenCharacters=implode($forbiddenCharacters);

    $allowedCharacters=implode($arrayToConsider);
    $length=strlen($password);
    
    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;
    $substring = substr($password, $first, $last - $first + 1);
    
    if($containOrNot==1){
        for ($i = 0; $i < strlen($allowedCharacters); $i++) {
            if (strpos($substring, $forbiddenCharacters[$i]) === false) 
                return false;
            }
    return true;
    }
    else{
        if(strpbrk($substring,$forbiddenCharacters))
        return false;
    else return true; 
    }
}

function checkCharactersFromConsonantsArrayStartFromEnd($arrayToConsider,$theRange,$containOrNot){
    global $password;
    global $vowels;
    
    $forbiddenCharacters=array_merge($arrayToConsider,$vowels);
    $forbiddenCharacters=implode($forbiddenCharacters);

    $length=strlen($password);
    $allowedCharacters=implode($arrayToConsider);

    
    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;
    if($length<$last) return false;
    $substring = substr($password, $length-$last, $last-$first+1);
    
    if($containOrNot==1){
        for ($i = 0; $i < strlen($allowedCharacters); $i++) {
            if (strpos($substring, $forbiddenCharacters[$i]) === false) 
                return false;    
            }
    return true;
    }
    else{
        if(strpbrk($substring,$forbiddenCharacters))
        return false;
    else return true; 
    }
}

function checkCharactersFromVowelsArray($arrayToConsider,$theRange,$containOrNot){
    global $password;
    global $consonants;
    $forbiddenCharacters=array_merge($arrayToConsider,$consonants);
    $forbiddenCharacters=implode($forbiddenCharacters);

    $allowedCharacters=implode($arrayToConsider);
    $length=strlen($password);

    
    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;} 
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;
    $substring = substr($password, $first, $last - $first + 1);
    
    if($containOrNot==1){
        for ($i = 0; $i < strlen($allowedCharacters); $i++) {
            if (strpos($substring, $forbiddenCharacters[$i]) === false) 
                return false;    
            }
    return true;
    }
    else{
        if(strpbrk($substring,$forbiddenCharacters))
        return false;
    else return true; 
    }
}

function checkCharactersFromVowelsArrayStartFromEnd($arrayToConsider,$theRange,$containOrNot){
    global $password;
    global $consonants;
    
    $forbiddenCharacters=array_merge($arrayToConsider,$consonants);
    $forbiddenCharacters=implode($forbiddenCharacters);

    $allowedCharacters=implode($arrayToConsider);
    $length=strlen($password);

    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    //Choose the last $last positions then  
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    //Choose the first $first position then
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}
    
    $first=(int)$first; $last=(int)$last;
    if($length<$last) return false;
    $substring = substr($password, $length-$last, $last-$first+1);
    
    if($containOrNot==1){
        for ($i = 0; $i < strlen($allowedCharacters); $i++) {
            if (strpos($substring, $forbiddenCharacters[$i]) === false) 
                return false;    
            }
    return true;
    }
    else{
        if(strpbrk($substring,$forbiddenCharacters))
        return false;
    else return true; 
    }
}


function addSolveData($password,$passedConditions){
    global $conn;
    global $puzzleId;
    global $username;
    global $currentDateTime;
    
    $checkForAttemptSQL="SELECT * FROM puzzle_{$puzzleId}_attempts WHERE status=1 AND `username`=?";
    $attemptData=$conn->execute_query($checkForAttemptSQL,[$username]);
    
    $getAttemptsAndSolves="SELECT `attempts`, `solves`, `userid` FROM `questions` WHERE `postId`=?";
    $attemptsAndSolves=$conn->execute_query($getAttemptsAndSolves,[$puzzleId]);
    $attemptsAndSolvesData=$attemptsAndSolves->fetch_assoc();
    $puzzleAuthor=$attemptsAndSolvesData["userid"];

    if($puzzleAuthor==$username) {
        $updatePuzzleAuthorSolveDataSql="UPDATE `questions` SET `solvedByAuthor`=1 WHERE `postId`=?";
        $updatePuzzleAuthorSolveData=$conn->execute_query($updatePuzzleAuthorSolveDataSql,[$puzzleId]);
        if(!$updatePuzzleAuthorSolveData) echo 0;
        return;
    }
    echo $attemptData->num_rows;
    if($attemptData->num_rows==0){
    /**
     * Insert success data since no success has been taken before
    **/
    $insertAttemptData="INSERT INTO puzzle_{$puzzleId}_attempts (`username`, `attemptTime`,`status`,`attemptPassword`,`attemptEnd`) VALUES (?, '$currentDateTime',?,?,?)";
    $insertAttempt=$conn->execute_query($insertAttemptData,[$username,1,$password,$passedConditions]);
    if(!$insertAttempt){echo '0'; return;}
    $hardness=1-(((int)$attemptsAndSolvesData["solves"]+1)/((int)($attemptsAndSolvesData["attempts"])));

    $updateHardnessSQL="UPDATE `questions` SET `hardness`=?, `solves`=`solves`+1 WHERE `postId`=?";
    $updateHardness=$conn->execute_query($updateHardnessSQL,[$hardness,$puzzleId]);
    if(!$updateHardness){echo '0'; return;}
    /**
     * insert solve data into solver info
     * Update their experience points and send notifications and edit XP List
     * Check for their achievements
     * Update solver data on useractivity
    **/
    $insertSolveDataIntoSolver="INSERT INTO {$username}_posts (`postId`, `postState`, `postDate`) VALUES (?, -2, '$currentDateTime')";
    $insertSolveData=$conn->execute_query($insertSolveDataIntoSolver,[$puzzleId]);
    if(!$insertSolveData){echo '0'; return;}

    $insertSolveDataIntoSolverXPList="INSERT INTO {$username}_xp (`xp`, `xpDate`, `postId`) VALUES (15, '$currentDateTime', ?)";
    $insertSolveData=$conn->execute_query($insertSolveDataIntoSolverXPList,[$puzzleId]);
    if(!$insertSolveData){echo '0'; return;}

    $updateXpForSolver="UPDATE user_additionaldata SET `xp`=`xp`+15 WHERE `username`=?";
    $updateXPData=$conn->execute_query($updateXpForSolver,[$username]);
    if(!$updateXPData){echo '0'; return;}

    //Update User Activity
    $checkForRow="SELECT * FROM user_activity WHERE `username`='$username'";
    $checkForRowResult=$conn->execute_query($checkForRow);

    if($checkForRowResult->num_rows==0){
        $insertRow="INSERT INTO user_activity (username, puzzlesSolved, puzzlesCreated) VALUES (?,?,?)";
        $conn->execute_query($insertRow,[$username,0,1]);
    }
    else{
        $updateRow="UPDATE user_activity SET `puzzlesSolved`=`puzzlesSolved`+1 WHERE `username`=?";
        $conn->execute_query($updateRow,[$username]);
    }


    $insertSolveDataIntoAuthorXPList="INSERT INTO {$puzzleAuthor}_xp (`xp`, `xpDate`, `postId`) VALUES (5, '$currentDateTime', ?)";
    $insertSolveData=$conn->execute_query($insertSolveDataIntoAuthorXPList,[$puzzleId]);
    if(!$insertSolveData){echo '0'; return;}

    $updateXpForAuthor="UPDATE user_additionaldata SET `xp`=`xp`+5 WHERE `username`=?";
    $updateXPData=$conn->execute_query($updateXpForAuthor,[$puzzleAuthor]);
    if(!$updateXPData){echo '0'; return;}

    $solvedPuzzleDataSQL="SELECT * FROM {$username}_posts WHERE `postState`=-2";
    $solvedPuzzleData=$conn->execute_query($solvedPuzzleDataSQL);
    $solvedPuzzle=$solvedPuzzleData->num_rows;
    
    if($solvedPuzzle>0){

    //Check if it was a hard crack puzzle if it was the first solve
    $checkForFirstAttemptSQL="SELECT * FROM puzzle_{$puzzleId}_attempts WHERE status=1";
    $checkForFirstAttempt=$conn->execute_query($checkForFirstAttemptSQL);

    if($checkForFirstAttempt->num_rows==1){
        $getPostDateSQL="SELECT `postDate` FROM `questions` WHERE `postId`=?";
        $getPostDate=$conn->execute_query($getPostDateSQL,$puzzleId);
        if(!$getPostDate) return;
        
        $creationTime=$getPostDate->fetch_assoc()["postDate"];
        $creation = new DateTime($creationTime);
        $firstSolve = new DateTime();

        $interval = $creation->diff($firstSolve);
        $intervalDays=$interval->days;
        if($intervalDays>=3&&$intervalDays<5){
            $updatePuzzleSpeciality="UPDATE `questions` SET `puzzleSpeciality`=1 WHERE `postId`=?";
            $conn->execute_query($updatePuzzleSpeciality,[$puzzleId]);
            $updateFillInAchievements="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Tumbleweed'";
            $conn->execute_query($updateFillInAchievements);
            
            $updateFillInAchievements="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Flammable'";
            $conn->execute_query($updateFillInAchievements);

            $updateFillInAchievements="UPDATE `{$username}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Firefighter'";
            $conn->execute_query($updateFillInAchievements);
            
            tumbleweed($puzzleAuthor);
            firefighter($username);
            //Just solved a puzzle that was unsolved for three days, celebrate by calling firefighter
        }
        else if($intervalDays>=5){
            $updatePuzzleSpeciality="UPDATE `questions` SET `puzzleSpeciality`=2 WHERE `postId`=?";
            $conn->execute_query($updatePuzzleSpeciality,[$puzzleId]);
            $updateFillInAchievements="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Firefly'";
            $conn->execute_query($updateFillInAchievements);
            
            $updateFillInAchievements="UPDATE `{$puzzleAuthor}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Ingenious'";
            $conn->execute_query($updateFillInAchievements);
            firefly($puzzleAuthor);

            $updateFillInAchievements="UPDATE `{$username}_achievements` SET `fill`=`fill`+1 WHERE `achievementName`='Capcut'";
            $conn->execute_query($updateFillInAchievements);
            capcut($username);

        }
    }
}
    //Check if there was a bounty here....

    $getBountyData="SELECT `bountied`, `userid` FROM `questions` WHERE `postId`=?";
    $bountyDataSQL=$conn->execute_query($getBountyData,[$puzzleId]);
    $bountyData=$bountyDataSQL->fetch_assoc();

    if($bountyData["bountied"]==1){
        $bountySQL="SELECT * FROM `puzzle_{$puzzleId}_bounties` WHERE `active`=1 LIMIT 1";
        $bountyData=$conn->execute_query($bountySQL);
        $bounty=$bountyData->fetch_assoc();
        $peopleAwarded=$bounty["peopleAwarded"];
        $totalPeople=$bounty["totalPeople"];
        $bountyAwards=$bounty["bountyData"];
        $bountyType=(int)($bounty["bountyType"]);
        $bountyId=$bounty["id"];
        if($bountyType==0){
            //General tier bounty, so just distribute equal amount of xps
            $bountyAward=(int)$bountyAwards;
            $updateBountyDataSQL="UPDATE `puzzle_{$puzzleId}_bounties` SET `xpAwarded`=`xpAwarded`+$bountyAward, `peopleAwarded`=`peopleAwarded`+1, `winnerList`=CONCAT(`winnerList`, ?) WHERE `id`=?";
            $conn->execute_query($updateBountyDataSQL,[$username,$bountyId]);
            sendNotificationForBounty($username,"$bountyAward Experience Points has been awarded to you for bounty on solving the puzzle",$bountyAward,2);
            sendNotificationForBounty($puzzleAuthor,"$bountyAward Experience Points has been awarded for bounty on solving the puzzle",0,0);

        }

        else if($bountyType==1){
            $bountyAwards=explode("`",$bountyAwards);
            if($peopleAwarded<3)
            $bountyAward=$bountyAwards[0];
            else $bountyAward=$bountyAwards[3];

            $bountyAward=(int)$bountyAward;
            $updateBountyDataSQL="UPDATE `puzzle_{$puzzleId}_bounties` SET `xpAwarded`=`xpAwarded`+$bountyAward, `peopleAwarded`=`peopleAwarded`+1, `winnerList`=CONCAT(`winnerList`, ?) WHERE `id`=?";
            $conn->execute_query($updateBountyDataSQL,[', '.$username,$bountyId]);
            sendNotificationForBounty($username,"<span id='number'>$bountyAward</span> Experience Points has been awarded to you for bounty on solving the puzzle",$bountyAward,2);
            sendNotificationForBounty($puzzleAuthor,"<span id='number'>$bountyAward</span> Experience Points has been awarded for bounty on solving the puzzle",0,0);
        }
        else if($bountyType==2){
            $bountyAwards=explode("`",$bountyAwards);
            if($peopleAwarded<5)
            $bountyAward=$bountyAwards[0];
            else $bountyAward=$bountyAwards[5];

            $bountyAward=(int)$bountyAward;
            $updateBountyDataSQL="UPDATE `puzzle_{$puzzleId}_bounties` SET `xpAwarded`=`xpAwarded`+$bountyAward, `peopleAwarded`=`peopleAwarded`+1, `winnerList`=CONCAT(`winnerList`, ?) WHERE `id`=?";
            $conn->execute_query($updateBountyDataSQL,[', '.$username,$bountyId]);
            sendNotificationForBounty($username,"<span id='number'>$bountyAward</span> Experience Points has been awarded to you for bounty on solving the puzzle",$bountyAward,2);
            sendNotificationForBounty($puzzleAuthor,"<span id='number'>$bountyAward</span> Experience Points has been awarded for bounty on solving the puzzle",0,-3);
        }

        $insertSolveDataIntoAuthorXPList="INSERT INTO {$username}_xp (`xp`, `xpDate`, `postId`) VALUES (?, '$currentDateTime', ?)";
        $insertSolveData=$conn->execute_query($insertSolveDataIntoAuthorXPList,[$bountyAward, $puzzleId]);
        
        $updateFillDataForSolversAchievement="UPDATE `{$username}_achievements` SET `fill`+=? WHERE `achievementName`=?";
        $conn->execute_query($updateFillDataForSolversAchievement,[$bountyAward,'Bounty Hunter']);
        $conn->execute_query($updateFillDataForSolversAchievement,[$bountyAward,'Solve and Win']);

        $updateFillDataForAuthorsAchievement="UPDATE `{$puzzleAuthor}_achievements` SET `fill`+=? WHERE `achievementName`=?";
        $conn->execute_query($updateFillDataForAuthorsAchievement,[$bountyAward,'Philanthropist']);
        $conn->execute_query($updateFillDataForAuthorsAchievement,[$bountyAward,'Donor']);

        bountyHunter($username);
        philanthropist($puzzleAuthor);

        $updateXpForSolver="UPDATE user_additionaldata SET `xp`=`xp`+? WHERE `username`=?";
        $updateXPData=$conn->execute_query($updateXpForSolver,[$bountyAward, $username]);


        if($peopleAwarded==$totalPeople-1){
            $closeBountySQL="UPDATE `puzzle_{$puzzleId}_bounties` SET `active`=0 WHERE `id`=?";
            $conn->execute_query($closeBountySQL,[$username,$bountyId]);
            sendNotificationForBounty($puzzleAuthor,"Bounty on the puzzle is complete and It has been closed",0,-3);
            }
    }
    //Check for the achievement Experience For The Author
    experienced($puzzleAuthor);

    //Check for the achievement Experienced For The Solver
    experienced($username);

    if($solvedPuzzle>=100){
        /* 
        *Check for ther Witty Solver Achievement
        */
        require "checkCompletedAchievements.php";
        wittySolver($solvedPuzzle);
        return;
    }
}

}
function checkNumbersPosition($option,$conditionTitle,$theNumber,$theRange){
    global $password;
    if(str_contains($theNumber,'-')){
        list($start, $end) = explode('-', $theNumber);
        $numbers = range($start, $end);
    }
    
        else $numbers = range ($theNumber,$theNumber);
        $length=strlen($password);
        
    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

        if(isset($numbers)){
            switch($option){
        case '0': return hasAllNumbers($conditionTitle,$numbers,$first,$last); break; 
        case '1': return hasNoNumbers($conditionTitle,$numbers,$first,$last); break; 
        case '2': return hasAnyNumbers($conditionTitle,$numbers,$first,$last); break; 
        case '3': return hasNotAnyNumbers($conditionTitle,$numbers,$first,$last); break;        
            }
        } 
}

function checkNumbersPosition2($option,$conditionTitle,$theNumber,$theRange){
    global $password;
    if(str_contains($theNumber,'-')){
        list($start, $end) = explode('-', $theNumber);
        $numbers = range($start, $end);
    }
    
    else $numbers = range ($theNumber,$theNumber);
    $length=strlen($password);
    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}
        

        if(isset($numbers)){
            switch($option){
        case '0': return hasAllNumbers2($conditionTitle,$numbers,$first,$last); break; 
        case '1': return hasNoNumbers2($conditionTitle,$numbers,$first,$last); break; 
        case '2': return hasAnyNumbers2($conditionTitle,$numbers,$first,$last); break; 
        case '3': return hasNotAnyNumbers2($conditionTitle,$numbers,$first,$last); break;        
            }
        }
}

function hasAllNumbers($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $first=(int)$first; $last=(int)$last;
    $substring = substr($password, $first-1, $last - $first + 1);
    
    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="all the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (!str_contains($substring, (string) $number)) {
        echo $conditionTitle."|Password must contain $numberRangePrompt $positionRangePrompt starting from the beginning of the Password.|".$passedconditions;
        return false;
    }
    }
    return true;
}

function hasNoNumbers($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $first=(int)$first; $last=(int)$last;
    $substring = substr($password, $first-1, $last - $first + 1);
    $hasNone=false;

    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="all the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (!str_contains($substring, (string) $number)){
            $hasNone=true;
            break;
        }
    }
    if(!$hasNone){
        echo $conditionTitle."|Password cannot contain $numberRangePrompt $positionRangePrompt starting from the beginning of the Password.|".$passedconditions;
        return false;  
    }
    else return true;

}

function hasNotAnyNumbers($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $first=(int)$first; $last=(int)$last;
    $substring = substr($password, $first-1, $last - $first + 1);

    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="any of the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (str_contains($substring, (string) $number)){
        echo $conditionTitle."|Password cannot contain $numberRangePrompt $positionRangePrompt starting from the beginning of the Password.|".$passedconditions;
        return false;
        }
    }
     return true;
}

function hasAnyNumbers($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $first=(int)$first; $last=(int)$last;
    $substring = substr($password, $first-1, $last - $first + 1);
    $hasOne=false;
    foreach ($numbers as $number) {
        if (str_contains($substring, (string) $number)){
        $hasOne=true;
        break;
        }
    }
    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="one of the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    if(!$hasOne){
        echo $conditionTitle."|Password must contain $numberRangePrompt $positionRangePrompt starting from the beginning of the Password.|".$passedconditions;
        return false;  
    }
    else return true;
}

function hasAllNumbers2($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $length=strlen($password);
    $first=(int)$first; $last=(int)$last;
    if($length<$last) return false;
    $substring=substr($password, $length-$last, $last-$first+1);

    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="all the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (!str_contains($substring, (string) $number)) {
        echo $conditionTitle."|Password must contain $numberRangePrompt $positionRangePrompt starting from the end of the Password.|".$passedconditions;
        return false;
    }
    }
    return true;
}

function hasNoNumbers2($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $length=strlen($password);
    $first=(int)$first; $last=(int)$last;
    if($length<$last) return false;
    $substring=substr($password, $length-$last, $last-$first+1);

    $hasNone=false;

    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="all the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (!str_contains($substring, (string) $number)){
            $hasNone=true;
            break;
        }
    }
    if(!$hasNone){
        echo $conditionTitle."|Password cannot contain $numberRangePrompt $positionRangePrompt within the position $first to $last starting from the end of the Password.|".$passedconditions;
        return false;  
    }
    else return true;

}

function hasNotAnyNumbers2($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $length=strlen($password);
    $first=(int)$first; $last=(int)$last;
    if($length<$last) return false;
    $substring=substr($password, $length-$last, $last-$first+1);

    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="any of the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (str_contains($substring, (string) $number)){
        echo $conditionTitle."|Password cannot contain $numberRangePrompt $positionRangePrompt starting from the end of the Password.|".$passedconditions;
        return false;
        }
    }
     return true;
}

function hasAnyNumbers2($conditionTitle,$numbers,$first,$last){
    global $password;
    global $passedconditions;
    $length=strlen($password);
    $first=(int)$first; $last=(int)$last;
    if($length<$last) return false;
    $substring=substr($password, $length-$last, $last-$first+1);

    $hasOne=false;
    $numberRangePrompt="";
    $positionRangePrompt="";

    if($numbers[0]==$numbers[count($numbers)-1])
    $numberRangePrompt="the number ".$numbers[0];
    else $numberRangePrompt="one of the numbers within the range ". $numbers[0]." to ".$numbers[count($numbers)-1];

    if($first==$last)
    $positionRangePrompt="in position ".$first;
    else $positionRangePrompt="within the position $first to $last";

    foreach ($numbers as $number) {
        if (str_contains($substring, (string) $number)){
        $hasOne=true;
        break;
        }
    }
    if(!$hasOne){
        echo $conditionTitle."|Password must contain $numberRangePrompt $positionRangePrompt starting from the end of the Password.|".$passedconditions;
        return false;  
    }
    else return true;
}

/*
*Only for group-of-five conditionTitles
*/
function checkWithinRange($theRange,$word,$contain,$positionCounting){
    global $password;
    global $passedconditions;

    $length=strlen($password);

    if(str_starts_with($theRange,'0-')) {$first=0; $last=0;}  
    else if(str_ends_with($theRange,'-0')) {$first=$length-1; $last=$first;}
    else if($theRange=='-') {$first=0; $last=$length;}
    else if(str_contains($theRange,'-')){ 
    list($first, $last) = explode('-', $theRange);
    if($first=='')
    {   
    $first=$length-$last+1;
    $last=$last-1+$first;
    }
    else if($last==''){
    $last=$first;
    $first=1;
    }
    }
    else{$first=$theRange; $last=$theRange;}

    $first=(int)$first; $last=(int)$last;
    
    if($positionCounting==0){
    $substring = substr($password, $first-1, $last - $first + 1);
}
    else { 
    if($length<$last) return false;
    $substring= substr($password, $length-$last, $last - $first + 1);
    }
    /**
     * Updated Once
     * Updated Based on customConditon
     * 
     */
    if($contain==0){
        if(str_contains($substring,$word)) return false;
        else {$passedconditions++; return true;}
    }
    else{
        if(!str_contains($substring,$word)) return false;
        else {$passedconditions++; return true;}
    }

}

?>