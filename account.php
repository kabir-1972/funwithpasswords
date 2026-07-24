<?php
if(isset($_COOKIE["fwp_securityCode"])||isset($_COOKIE["fwp_extraSecurityCode"])){
      require "dbconnect.php";
      $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode=? AND extraSecurityCode=?";
      $result=$conn->execute_query($checkForSecurity,[$_COOKIE["fwp_securityCode"],$_COOKIE["fwp_extraSecurityCode"]]);
      if($result->num_rows!=0){
        $username_=$result->fetch_assoc();
        $username=$username_["username"];
        $userid=substr($username,4);
        $getPageName="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=?";
        $pageNameData=$conn->execute_query($getPageName,[$username]);
        $pageName=$pageNameData->fetch_assoc()["pageName"];
        header("location:/user/$userid/$pageName");
      }
}
?>

<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Login | Register</title> <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Create an account if you do not have one or sign in."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="logo.svg" type="image/svg+xml">
</head>
<link rel="stylesheet" href="form.css">
<link rel="stylesheet" href="vertical-form.css">
<script src="account.js" defer></script>
<body>
<?php
if(!isset($_COOKIE["darkCookie"]))
echo file_get_contents("documents/cookie-text.txt");?>
<header>
<div class='leftHeader'>
    <a href="https://funwithpasswords.com">
    <div class='headerImages'>
    <img src="/logo.svg" class="logo-svg">
    <img src="/header-icon.svg" class="header-svg">
    </div></a>
</div>
<div class='rightHeader'>
    <div class="rightHeaderContent">
    <a href="https://www.funwithpasswords.com/account" style="color:#ff1c72"><div class='rightHeaderLinks'>Login</div></a>
    <a href="https://www.funwithpasswords.com/account?tab=registerUser" style="color:turquoise"><div class='rightHeaderLinks'>Register</div></a>
    </div>
</div>
</header>
<div class='formToFill'>
</div>
<?php
echo file_get_contents("documents/footer.txt");
echo file_get_contents("documents/bottom-style.txt");
?>

</body>
<style>
@media (max-width:650px){
    .verticalContainer{
        max-width: 100%;
    }
    .vertical-toggle-container{
        border-radius: 100px 100px 0 0;
    }
    
    .verticalContainer.active .vertical-toggle-container{
        border-radius: 0 0 100px 100px;
    }
}

@media (max-width: 500px){
    .formToFill{
        margin-top: 1100px!important;
    }
    .vertical-toggle-container{
        border-radius: 50px 50px 0 0;
    }

    .verticalContainer{
        border-radius: 15px;
    }

    .verticalContainer.active .vertical-toggle-container{
        border-radius: 0 0 50px 50px;
    }
}

@media (max-width: 400px){
    .vertical-toggle-container{
        border-radius: 20px 20px 0 0;
    }

    .verticalContainer.active .vertical-toggle-container{
        border-radius: 0 0 20px 20px;
    }
    .verticalContainer form{
        padding: 0;
    }
    .verticalContainer{
        border-radius: 10px;
    }
}
@media (max-width: 290px) {
    .vertical-toggle-container{
        border-radius: 5px 5px 0 0;
    }

    .verticalContainer.active .vertical-toggle-container{
        border-radius: 0 0 5px 5px;
    }

    .formToFill{
        margin-top: 1300px!important;
    }

    .verticalContainer{
        border-radius: 5px;
    }
}

@media (max-width: 350px) {
    .passwordContent{
        width: fit-content;
    }
    .passwordContent input{
        width: auto;
    }
    .inputWrapper{
        width: 100%;
    }
}

@media (max-width:610px){
.header-svg{
    display: none;
}
.leftHeader{margin-left: 5%;}
}
.badgeInfo{
    flex-direction: column;
}


</style>
</html>