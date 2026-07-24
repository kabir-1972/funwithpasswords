<?php

$email=$pass="";
$email=isset($_POST["email"])?$_POST["email"]:"";

$ip = getenv('HTTP_CLIENT_IP')?:
getenv('HTTP_X_FORWARDED_FOR')?:
getenv('HTTP_X_FORWARDED')?:
getenv('HTTP_FORWARDED_FOR')?:
getenv('HTTP_FORWARDED')?:
getenv('REMOTE_ADDR');


if(isset($_POST["password"]))
$pass=isset($_POST["password"])?$_POST["password"]:"";

require "dbconnect.php";
$sqlconnect="SELECT `password`, `username` FROM user_data WHERE email=?";
$result=$conn->execute_query($sqlconnect,[$email]);

if($result->num_rows>0){
    $row=$result->fetch_assoc();
    $pass=kabir_encoding($pass);
    if($pass==$row["password"]) {
        $username=$row["username"];
        $getPageNameSQL="SELECT `pageName` FROM `user_additionalData` WHERE `username`='$username'";
        $getPageName=$conn->execute_query($getPageNameSQL);
        
        $sqlinsert = "INSERT INTO user_data (`username`, `ipAddress`, `password`, `email`, `registerOrSignIn`) VALUES (?, ?, ?, ?,?)";
        $result=$conn->execute_query($sqlinsert,[$name,$ip,$pass,$email,1]);

        echo "1|".$username.'/'.$getPageName->fetch_assoc()["pageName"];}
    else echo "0";
}
else echo "-1";

function kabir_encoding($pass){
    $consonants=['b','d','f','g','h','j','k','l','m','n','p','q','r','s','t','v','w','x','y','z'];
    $numbers=['0','1','2','3','4','5','6','7','8','9'];
    $consonantsCap=[];
    for($i=0;$i<count($consonants);$i++){
        $consonantsCap[$i]=strtoupper($consonants[$i]);
    }
    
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

