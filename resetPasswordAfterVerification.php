<?php
$password=isset($_POST["password"])?$_POST["password"]:"";
$resetToken=(isset($_POST["token"]))?$_POST["token"]:"";
$authTime=(isset($_POST["authtime"]))?$_POST["authtime"]:"";


if($password==""||$resetToken==""||$authTime=="") return;
$password=urldecode($password);
$password=kabir_encoding($password);

require "dbconnect.php";

$selectDataFromVerifications="SELECT `email` FROM `verification_links` WHERE `token`=? AND `timestamp`=?";
$result=$conn->execute_query($selectDataFromVerifications,[$resetToken,$authTime]);

if($result->num_rows==0)return;
$email=$result->fetch_assoc()["email"];

$updatePassword="UPDATE `user_data` SET `password`=? WHERE `email`=?";
$passwordUp=$conn->execute_query($updatePassword,[$password,$email]);

if(!$passwordUp) return;
else {
    $deleteAuthorizationData="DELETE FROM `verification_links` WHERE `token`=? AND `timestamp`=?";
    $conn->execute_query($deleteAuthorizationData,[$resetToken, $authTime]);
    $getUsernameSQL="SELECT `username` FROM `user_data` WHERE `email`=? LIMIT 1";
    $usernameData=$conn->execute_query($getUsernameSQL,[$email]);
    if($usernameData->num_rows==0) return;
    else{
        $username=$usernameData->fetch_assoc()["username"];
        $userid=substr($username,4);

        $getPageLink="SELECT `pageName` FROM user_additionaldata WHERE `username`=?";
        $pageLink=$conn->execute_query($getPageLink,[$username]);

        if($pageLink->num_rows==0) return;

        $pagelink=$pageLink->fetch_assoc()["pageName"];
        echo "1|users/$userid/$pagelink";
    }
}

function kabir_encoding($pass){
    $consonants=['b','d','f','g','h','j','k','l','m','n','p','q','r','s','t','v','w','x','y','z'];
    $numbers=['0','1','2','3','4','5','6','7','8','9'];
    $consonantsCap=[];
    for($i=0;$i<count($consonants);$i++)
        $consonantsCap[$i]=strtoupper($consonants[$i]);


    for($i=0;$i<strlen($pass);$i++){
        if($pass[$i]=='a') $pass[$i]='e';
        else if($pass[$i]=='e') $pass[$i]='i';
        else if($pass[$i]=='i') $pass[$i]='o';
        else if($pass[$i]=='o') $pass[$i]='u';
        else if($pass[$i]=='u') $pass[$i]='a';
        else if($pass[$i]=='A') $pass[$i]='E';
        else if($pass[$i]=='E') $pass[$i]='I';
        else if($pass[$i]=='I') $pass[$i]='O';
        else if($pass[$i]=='O') $pass[$i]='U';
        else if($pass[$i]=='U') $pass[$i]='A';    
        else if(in_array($pass[$i],$consonants)){
            $index = array_search($pass[$i],$consonants);
            $futureIndex = ($index+15)%20;
            $pass[$i]=$consonants[$futureIndex];
        }
        else if(in_array($pass[$i],$consonantsCap)){
            $index = array_search($pass[$i],$consonantsCap);
            $futureIndex = ($index+15)%20;
            $pass[$i]=$consonantsCap[$futureIndex];
        }
        else if(in_array($pass[$i],$numbers)){
            $index = array_search($pass[$i],$numbers);
            $futureIndex = ($index+3)%9;
            $pass[$i]=$numbers[$futureIndex];
        }
        
}
    return $pass;
}

?>