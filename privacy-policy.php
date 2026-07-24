<!DOCTYPE html><html lang="en"><head> <title>Fun with Passwords | Privacy Policy</title><link rel="stylesheet" href="tour-style.css"><link rel="stylesheet" href="rightHeaderProfile.css"><link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet"><script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <meta name="keywords" content="password, passwords, fun, with, #password, #passwords, #fun, #with"/> <meta name="description" content="Have fun with different types of passwords. Create puzzles to crack passwords by yoursef, share it with your friends and have fun."/> <meta name="author" content="Kabir : mrk studio ceo"/> <meta name="generator" content="Fun with Passwords"/> <link rel="icon" href="logo.svg" type="image/svg+xml">
<style>
    .middleSection{
        padding-bottom: 30px;
    }
</style>
<script src="rightHeaderProfile.js" defer></script>
</head>
<?php
require "dbconnect.php";
$username="";
$userlogin=checkForLogin();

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
</head>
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
<div class="middleSectionContent" style="min-height:80vh;">
<p class='title'>Privacy Policy</p>
<p>Last updated <b>November 10, 2024</b></p>
<p>This privacy notice for Dark Calculator ("we," "us," or "our"), describes how and why we might collect, store, use, and/or share ("process") your information when you use our services ("Services"), such as when you:</p>
<ul>
<li>Visit our website at <a href="https://www.funwithpasswords.com">https://www.funwithpasswords.com</a>, or any website of ours that links to this privacy notice</li>
<li>Engage with us in other related ways, including any sales, marketing, or events</li></ul>
<p>Questions or concerns? Reading this privacy notice will help you understand your privacy rights and choices. If you do not agree with our policies and practices, please do not use our Services. If you still have any questions or concerns, please contact us <a href="mailto:services@funwithpasswords.com">here</a>.</p>
<h3>SUMMARY OF KEY POINTS</h3>
<p>This summary provides key points from our privacy notice, but you can find out more details about any of these topics by clicking the link following each key point or by using our <a href="#table_of_contents">table of contents</a> below to find the section you are looking for.</p>
<h4>What personal information do we process?</h4><p>When you visit, use, or navigate our Services, we may process personal information depending on how you interact with us and the Services, the choices you make, and the products and features you use.</p>
<h4>Do we process any sensitive personal information?</h4><p>We do not process sensitive personal information.</p>
<h4>Do we receive any information from third parties?</h4><p>We do not receive any information from third parties.</p>
<h4>How do we process your information?</h4><p>We process your information to provide, improve, and administer our Services, communicate with you, for security and fraud prevention, and to comply with law. We may also process your information for other purposes with your consent. We process your information only when we have a valid legal reason to do so. Learn more about how we process your information.</p>
<h4>In what situations and with which parties do we share personal information?</h4><p>We may share information in specific situations and with specific third parties. Learn more about when and with whom we share your personal information.</p>
<h4>How do we keep your information safe?</h4><p>We have organizational and technical processes and procedures in place to protect your personal information. However, no electronic transmission over the internet or information storage technology can be guaranteed to be 100% secure, so we cannot promise or guarantee that hackers, cybercriminals, or other unauthorized third parties will not be able to defeat our security and improperly collect, access, steal, or modify your information. Learn more about how we keep your information safe.</p>
<h4>What are your rights?</h4><p>Depending on where you are located geographically, the applicable privacy law may mean you have certain rights regarding your personal information. Learn more about your privacy rights.</p>
<h4>How do you exercise your rights?</h4><p>The easiest way to exercise your rights is by visiting services@funwithpasswords.com, or by contacting us. We will consider and act upon any request in accordance with applicable data protection laws.</p>
<h4>Want to learn more about what we do with any information we collect?</h4><p>Review the privacy notice in full.</p>
<h3 id="table_of_contents">TABLE OF CONTENTS</h3>
<a href="#infocollect">1. What information do we collect?</a><br>
<a href="#infoprocess">2. How do we process your information?</a><br>
<a href="#legalbases">3. What legal bases do we rely on to process your personal information?</a><br>
<a href="#infoshare">4. When and with whom do we share your personal information?</a><br>
<a href="#cookieuse">5. Do we use cookies and other tracking technologies?</a><br>
<a href="#socialhandle">6. How do we handle your social logins?</a><br>
<a href="#keepinfo">7. How long do we keep your information?</a><br>
<a href="#infosafe">8. How do we keep your information safe?</a><br>
<a href="#infocollectminor">9. Do we collect information from minors?</a><br>
<a href="#privacypolicy">10. What are your privacy rights?</a><br>
<a href="controls">11. Controls for do-not-track features</a><br>
<a herf="unitedstates">12. Do united states residents have specific privacy rights</a><br>
<a herf="noticeupdates">13. Do we have updates to this notice?</a><br>
<a herf="noticecontact">14. How can you contact us about this notice?</a><br>
<a herf="updatedata">15. How can you review, update, or delete the data we collect from you?</a>
<h3 id='infocollect'>1. WHAT INFORMATION DO WE COLLECT?</h3>
<h4>Personal information you disclose to us</h4>
<p>In Short: We collect personal information that you provide to us.<br>
We collect personal information that you voluntarily provide to us when you register on the Services, express an interest in obtaining information about us or our products and Services, when you participate in activities on the Services, or otherwise when you contact us.</p>
<h4>Personal Information Provided by You.</h4>
The personal information that we collect depends on the context of your interactions with us and the Services, the choices you make, and the products and features you use. The personal information we collect may include the following:<br><ul>
<li>names</li>
<li>email addresses</li>
<li>usernames</li>
<li>passwords</li>
<li>ip addresses</li></ul>
<p><b>Sensitive Information</b>. We do not process sensitive information.</p>
<p><b>Social Media Login Data</b>. We may provide you with the option to register with us using your existing social media account details, like your Facebook, Twitter, or other social media account. If you choose to register in this way, we will collect the information described in the section called <a href="#socialhandle">"HOW DO WE HANDLE YOUR SOCIAL LOGINS?"</a> below.</p>
<p>All personal information that you provide to us must be true, complete, and accurate, and you must notify us of any changes to such personal information. Information automatically collected
In Short: Some information - such as your Internet Protocol (IP) address and/or browser and device characteristics—is collected automatically when you visit our Services.</p>
<p>We automatically collect certain information when you visit, use, or navigate the Services. This information does not reveal your specific identity (like your name or contact information) but may include device and usage information, such as your IP address, browser and device characteristics, operating system, language preferences, referring URLs, device name, country, location, information about how and when you use our Services, and other technical information. This information is primarily needed to maintain the security and operation of our Services, and for our internal analytics and reporting purposes.</p>
<p>Like many businesses, we also collect information through cookies and similar technologies. You can find out more about this in our Cookie Notice:<br>
<a href="https://www.funwithpasswords.com/cookie-policy">http://www.funwithpasswords.com/cookie-policy</a>.</p>
<p>The information we collect includes:<ul>
<li><b>Log and Usage Data.</b> Log and usage data is service-related, diagnostic, usage, and performance information our servers automatically collect when you access or use our Services and which we record in log files. Depending on how you interact with us, this log data may include your IP address and information about your activity in the Services (such as the date/time stamps associated with your usage, pages and files viewed, searches, and other actions you take such as which features you use).</li></ul></p>
<h3 id="infoprocess">2. HOW DO WE PROCESS YOUR INFORMATION?</h4>
<p><b>In Short:</b> We process your information to provide, improve, and administer our Services, communicate with you, for security and fraud prevention, and to comply with law. We may also process your information for other purposes with your consent.</p>
<p>We process your personal information for a variety of reasons, depending on how you interact with our Services, including:<ul>
<li><b>To facilitate account creation and authentication and otherwise manage user accounts.</b> We may process your information so you can create and log in to your account, as well as keep your account in working order.</li>
<li><b>To save or protect an individual's interest.</b> We may process your information when necessary to save or protect an individual's vital interest, such as to prevent harm.</li></ul></p>
<h3 id="legalbases">3. WHAT LEGAL BASES DO WE RELY ON TO PROCESS YOUR INFORMATION?</h4>
<p><b>In short:</b> We only process your personal information when we believe it is necessary and we have a valid legal reason (ie., legal basis) to do so under applicable law, like with your consent, to comply with laws, to provide you with services to enter into or fulfill our contractual obligations, to protect your rights, or to fulfill our legitimate business interests.</p>
<h4>If you are located in the EU or UK, this section applies to you.</h4>
<p>The General Data Protection Regulation (GDPR) and UK GDPR require us to explain the valid legal bases we rely on in order to process your personal information. As such, we may rely on the following legal bases to process your personal information:<ul>
<li><b>Consent.</b> We may process your information if you have given us permission (i.e., consent) to use your personal information for a specific purpose. You can withdraw your consent at any time. Learn more about <a href="#withdrawconstent">withdrawing your consent</a>.</li>
<li><b>Legal Obligations.</b> We may process your information where we believe it is necessary for compliance with our legal obligations, such as to cooperate with a law enforcement body or regulatory agency, exercise or defend our legal rights, or disclose your information as evidence in litigation in which we are involved.</li>
<li><b>Vital Interests.</b> We may process your information where we believe it is necessary to protect your vital interests or the vital interests of a third party, such as situations involving potential threats to the safety of any person.</li></ul>
<h4>If you are located in Canada, this section applies to you.</h4>
<p>We may process your information if you have given us specific permission (i.e., express consent) to use your personal information for a specific purpose, or in situations where your permission can be inferred (i.e., implied consent). You can <a href="#withdrawconstent">withdraw your consent</a> at any time.</p>
In some exceptional cases, we may be legally permitted under applicable law to process your information without your consent, including, for example:<ul>
<li>If collection is clearly in the interests of an individual and consent cannot be obtained in a timely way</li>
<li>For investigations and fraud detection and prevention</li>
<li>For business transactions provided certain conditions are met</li>
<li>If it is contained in a witness statement and the collection is necessary to assess, process, or settle an insurance claim</li>
<li>For identifying injured, ill, or deceased persons and communicating with next of kin</li>
<li>If we have reasonable grounds to believe an individual has been, is, or may be victim of financial abuse</li>
<li>If it is reasonable to expect collection and use with consent would compromise the availability or the accuracy of the information and the collection is reasonable for purposes related to investigating a breach of an agreement or a contravention of the laws of Canada or a province</li>
<li>If disclosure is required to comply with a subpoena, warrant, court order, or rules of the court relating to the production of records</li>
<li>If it was produced by an individual in the course of their employment, business, or profession and the collection is consistent with the purposes for which the information was produced</li>
<li>If the collection is solely for journalistic, artistic, or literary purposes</li>
<li>f the information is publicly available and is specified by the regulations</li></ul></p>
<h3 id="infoshare">4. WHEN AND WITH WHOM DO WE SHARE YOUR PERSONAL INFORMATION?</h4>
<p><b>In short:</b> We may share information in specific situations described in this section and/or with the following third parties.
<br>We may need to share your personal information only in the following situation:<ul>
<li><b>When we use Google Analytics.</b> We may share your information with Google Analytics to track and analyze the use of the Services. To opt out of being tracked by Google Analytics across the Services, visit <a href="https://tools.google.com/dlpage/gaoptout">https://tools.google.com/dlpage/gaoptout</a>. For more information on the privacy practices of Google, please visit the Google Privacy & Terms page.</li></ul></p>
<h3 id="cookieuse">5. DO WE USE COOKIES AND OTHER TRACKING TECHNOLOGIES?</h4>
<p><b>In Short:</b> We may use cookies and other tracking technologies to collect and store your information.
<br>We may use cookies and similar tracking technologies (like web beacons and pixels) to access or store information. Specific information about how we use such technologies and how you can refuse certain cookies is set out in our Cookie Notice: <a href="/cookie-policy">https://www.funwithpasswords.com/cookie-policy</a>.</p>
<h3 id="socialhandle">6. HOW DO WE HANDLE YOUR SOCIAL LOGINS?</h4>
<p><b>In Short:</b> If you choose to register or log in to our Services using a social media account, we may have access to certain information about you.
Our Services offer you the ability to register and log in using your third-party social media account details (like your Facebook or Twitter logins). Where you choose to do this, we will receive certain profile information about you from your social media provider. The profile information we receive may vary depending on the social media provider concerned, but will often include your name, email address, friends list, and profile picture, as well as other information you choose to make public on such a social media platform.</p>
<p>We will use the information we receive only for the purposes that are described in this privacy notice or that are otherwise made clear to you on the relevant Services. Please note that we do not control, and are not responsible for, other uses of your personal information by your third-party social media provider. We recommend that you review their privacy notice to understand how they collect, use, and share your personal information, and how you can set your privacy preferences on their sites and apps.</p>
<h3 id="keepinfo">7. HOW LONG DO WE KEEP YOUR INFORMATION?</h4>
<p><b>In Short:</b> We keep your information for as long as necessary to fulfill the purposes outlined in this privacy notice unless otherwise required by law.
We will only keep your personal information for as long as it is necessary for the purposes set out in this privacy notice, unless a longer retention period is required or permitted by law (such as tax, accounting, or other legal requirements). No purpose in this notice will require us keeping your personal information for longer than one (1) months past the start of the idle period of the user's account.</p>
<p>When we have no ongoing legitimate business need to process your personal information, we will either delete or anonymize such information, or, if this is not possible (for example, because your personal information has been stored in backup archives), then we will securely store your personal information and isolate it from any further processing until deletion is possible.</p>
<h3 id="infosafe">8. HOW DO WE KEEP YOUR INFORMATION SAFE?</h4>
<p><b>In short:</b> We aim to protect your personal information through a system of organizational and technical security measures.</p>
<p>We have implemented appropriate and reasonable technical and organizational security measures designed to protect the security of any personal information we process. However, despite our safeguards and efforts to secure your information, no electronic transmission over the Internet or information storage technology can be guaranteed to be 100% secure, so we cannot promise or guarantee that hackers, cybercriminals, or other unauthorized third parties will not be able to defeat our security and improperly collect, access, steal, or modify your information. Although we will do our best to protect your personal information, transmission of personal information to and from our Services is at your own risk. You should only access the Services within a secure environment.</p>
<h3 id="infocollectminor">9. DO WE COLLECT INFORMATION FROM MINORS?</h4>
<p><b>In Short:</b> We do not knowingly collect data from or market to children under 18 years of age.</p>
<p>We do not knowingly solicit data from or market to children under 18 years of age. By using the Services, you represent that you are at least 18 or that you are the parent or guardian of such a minor and consent to such minor dependent's use of the Services. If we learn that personal information from users less than 18 years of age has been collected, we will deactivate the account and take reasonable measures to promptly delete such data from our records. If you become aware of any data we may have collected from children under age 18, please contact us at <a href="mailto:services@funwithpasswords.com">services@funwithpasswords.com</a>.</p>
<h3 id="privacypolicy">10. WHAT ARE YOUR PRIVACY RIGHTS?</h4>
<p><b>In Short:</b> In some regions, such as the European Economic Area (EEA), United Kingdom (UK), Switzerland, and Canada, you have rights that allow you greater access to and control over your personal information. You may review, change, or terminate your account at any time.</p>
<p>In some regions (like the EEA, UK, Switzerland, and Canada), you have certain rights under applicable data protection laws. These may include the right (i) to request access and obtain a copy of your personal information, (ii) to request rectification or erasure; (iii) to restrict the processing of your personal information; (iv) if applicable, to data portability; and (v) not to be subject to automated decision-making. In certain circumstances, you may also have the right to object to the processing of your personal information. You can make such a request by contacting us by using the contact details provided in the section <a href="#noticecontact">"HOW CAN YOU CONTACT US ABOUT THIS NOTICE?"</a> below.</p>
<p>We will consider and act upon any request in accordance with applicable data protection laws.</p>
<p>If you are located in the EEA or UK and you believe we are unlawfully processing your personal information, you also have the right to complain to your <a href="https://ec.europa.eu/newsroom/article29/items/612080">Member State data protection authority</a> or <a href="https://ico.org.uk/make-a-complaint/data-protection-complaints/data-protection-complaints/">UK data protection authority</a>.</p>
<p>If you are located in Switzerland, you may contact the <a href="https://www.edoeb.admin.ch/edoeb/en/home.html">Federal Data Protection and Information Commissioner</a>.</p>
<p><b id="withdrawconsent">Withdrawing your consent:</b> If we are relying on your consent to process your personal information, which may be express and/or implied consent depending on the applicable law, you have the right to withdraw your consent at any time. You can withdraw your consent at any time by contacting us by using the contact details provide in the section <a href="#noticecontact">"HOW CAN YOU CONTACT US ABOUT THIS NOTICE?"</a> below or updating your preferences.</p>
<p>However, please note that this will not affect the lawfulness of the processing before its withdrawal nor, when applicable law allows, will it affect the processing of your personal information conducted in reliance on lawful processing grounds other than consent.</p>
<h4>Account Information</h4>
<p>If you would at any time like to review or change the information in your account or terminate your account, you can:<ul>
<li>Log in to your account settings and update your user account.</li></ul></p>
<p>Upon your request to terminate your account, we will deactivate or delete your account and information from our active databases. However, we may retain some information in our files to prevent fraud, troubleshoot problems, assist with any investigations, enforce our legal terms and/or comply with applicable legal requirements. Cookies and similar technologies: Most Web browsers are set to accept cookies by default. If you prefer, you can usually choose to set your browser to remove cookies and to reject cookies. If you choose to remove cookies or reject cookies, this could affect certain features or services of our Services. For further information, please see our Cookie Notice: <a href="https://www.funwithpasswords.com/cookie-policy">https://www.funwithpasswords.com/cookie-policy</a>.</p>
<p>If you have questions or comments about your privacy rights, you may email us at <a href="mailto:services@funwithpasswords.com">services@funwithpasswords.com</a>.</p>
<h3 id="controls">11. CONTROLS FOR DO-NOT-TRACK FEATURES</h4>
<p>Most web browsers and some mobile operating systems and mobile applications include a Do-Not-Track ("DNT") feature or setting you can activate to signal your privacy preference not to have data about your online browsing activities monitored and collected. At this stage no uniform technology standard for recognizing and implementing DNT signals has been finalized. As such, we do not currently respond to DNT browser signals or any other mechanism that automatically communicates your choice not to be tracked online. If a standard for online tracking is adopted that we must follow in the future, we will inform you about that practice in a revised version of this privacy notice.</p>
<h3 id="unitedstates">12. DO UNITED STATES RESIDENTS HAVE SPECIFIC PRIVACY RIGHTS?</h4>
<p><b>In Short:</b> If you are a resident of California, you are granted specific rights regarding access to your personal information.</p>
We have collected the following categories of personal information in the past twelve (12) months:
<div style="overflow-x: auto">
<table>
<tr><td class='titleTable'>Category</td><td>Examples</td><td>Collected</td></tr>    
<tr><td class='titleTable'>A. Identifiers</td><td>Contact details, such as real name, alias, postal address, telephone or mobile contact number, unique personal identifier, online identifier, Internet Protocol address, email address, and account name</td><td>NO</td></tr>
<tr><td class='titleTable'>B. Personal information as defined in the California Customer Records statute</td><td>Name, contact information, education, employment, employment history, and financial information</td><td>NO</td></tr>
<tr><td class='titleTable'>C. Protected classification characteristics under state or federal law</td><td>Gender and date of birth</td><td>NO</td></tr>
<tr><td class='titleTable'>D. Commercial information</td><td>Transaction information, purchase history, financial details, and payment information</td><td>NO</td></tr>
<tr><td class='titleTable'>E. Biometric information</td><td>Fingerprints and voiceprints</td><td>NO</td></tr>
<tr><td class='titleTable'>F. Internet or other similar network activity</td>
<td>Browsing history, search history, online behavior, interest data, and interactions with our and other websites, applications, systems, and advertisements</td><td>NO</td></tr>
<tr><td class='titleTable'>G. Geolocation data</td><td>Device location</td><td>NO</td></tr>
<tr><td class='titleTable'>H. Audio, electronic, visual, thermal, olfactory, or similar information</td><td>Images and audio, video or call recordings created in connection with our business information activities</td><td>NO</td></tr>
<tr><td class='titleTable'>I. Professional or employment-related information</td><td>Business contact details in order to provide you our Services at a business level or job title, work history, and professional qualifications if you apply for a job with us</td><td>NO</td></tr>
<tr><td class='titleTable'>J. Education Information</td><td>Student records and directory information</td><td>NO</td></tr>
<tr><td class='titleTable'>K. Inferences drawn from collected personal information</td><td>Inferences drawn from any of the collected personal information listed above to create a profile or summary about, for example, an individual's preferences and characteristics</td><td>NO</td></tr>
<tr><td class='titleTable'>L. Sensitive Information</td><td></td><td>NO</td></tr></table></div>
<p>We may also collect other personal information outside of these categories through instances where you interact with us in person, online, or by phone or mail in the context of:<ul>
<li>Receiving help through our customer support channels;</li>
<li>Participation in customer surveys or contests; and</li>
<li>Facilitation in the delivery of our Services and to respond to your inquiries.</li></ul></p>
<p>How do we use and share your personal information?</p>
<p>Learn about how we use your personal information in the section, <a href="#infoprocess">"HOW DO WE PROCESS YOUR INFORMATION?"</a></p>
<p style="font-weight: 700;">Will your information be shared with anyone else?</p>
<p>We may disclose your personal information with our service providers pursuant to a written contract between us and each service provider. Learn more about how we disclose personal information to in the section, <a href="#infoshare">"WHEN AND WITH WHOM DO WE SHARE YOUR PERSONAL INFORMATION?"</a></p>
<p>We may use your personal information for our own business purposes, such as for undertaking internal research for technological development and demonstration. This is not considered to be "selling" of your personal information.</p>
<p>We have not disclosed, sold, or shared any personal information to third parties for a business or commercial purpose in the preceding twelve (12) months. We will not sell or share personal information in the future belonging to website visitors, users, and other consumers.</p>
<h4>California Residents</h4>
<p>California Civil Code Section 1798.83, also known as the "Shine The Light" law permits our users who are California residents to request and obtain from us, once a year and free of charge, information about categories of personal information (if any) we disclosed to third parties for direct marketing purposes and the names and addresses of all third parties with which we shared personal information in the immediately preceding calendar year. If you are a California resident and would like to make such a request, please submit your request in writing to us using the contact information provided below.</p>
<p>If you are under 18 years of age, reside in California, and have a registered account with the Services, you have the right to request removal of unwanted data that you publicly post on the Services. To request removal of such data, please contact us using the contact information provided below and include the email address associated with your account and a statement that you reside in California. We will make sure the data is not publicly displayed on the Services, but please be aware that the data may not be completely or comprehensively removed from all our systems (e.g., backups, etc.).</p>
<h4>CCPA Privacy Notice</h4>
<p>This section applies only to California residents. Under the California Consumer Privacy Act (CCPA), you have the rights listed below.</p>
<p>The California Code of Regulations defines a "residents" as:</p>
(1) every individual who is in the State of California for other than a temporary or transitory purpose and<br>
(2) every individual who is domiciled in the State of California who is outside the State of California for a temporary or transitory purpose<br>
All other individuals are defined as "non-residents."<br>
<p>If this definition of "resident" applies to you, we must adhere to certain rights and obligations regarding your personal information.</p>
<h4>Your rights with respect to your personal data</h4>
<p><b>Right to request deletion of the data - Request to delete</b><br>
You can ask for the deletion of your personal information. If you ask us to delete your personal information, we will respect your request and delete your personal information, subject to certain exceptions provided by law, such as (but not limited to) the exercise by another consumer of his or her right to free speech, our compliance requirements resulting from a legal obligation, or any processing that may be required to protect against illegal activities.</p>
<h4>Right to be informed - Request to know</h4>
<p>Depending on the circumstances, you have a right to know.<ul>
<li>whether we collect and use your personal information;</li>
<li>the categories of personal information that we collect;</li>
<li>the purposes for which the collected personal information is used;</li>
<li>whether we sell or share personal information to third parties;</li>
<li>the categories of personal information that we sold, shared, or disclosed for a business purpose;</li>
<li>the categories of third parties to whom the personal information was sold, shared, or disclosed for a business purpose;</li>
<li>the business or commercial purpose for collecting, selling, or sharing personal information; and</li>
<li>the specific pieces of personal information we collected about you.</li></ul></p>
<p>In accordance with applicable law, we are not obligated to provide or delete consumer information that is de-identified in response to a consumer request or to re-identify individual data to verify a consumer request.</p>
<h4>Right to Non-Discrimination for the Exercise of a Consumer's Privacy Rights</h4>
We will not discriminate against you if you exercise your privacy rights.
<h4>Right to Limit Use and Disclosure of Sensitive Personal Information</h4>
We do not process consumer's sensitive personal information.
<h4>Verification process</h4>
Upon receiving your request, we will need to verify your identity to determine you are the same person about whom we have the information in our system. These verification efforts require us to ask you to provide information so that we can match it with information you have previously provided us. For instance, depending on the type of request you submit, we may ask you to provide certain information so that we can match the information you provide with the information we already have on file, or we may contact you through a communication method (e.g., phone or email) that you have previously provided to us. We may also use other verification methods as the circumstances dictate.
<p>We will only use personal information provided in your request to verify your identity or authority to make the request. To the extent possible, we will avoid requesting additional information from you for the purposes of verification. However, if we cannot verify your identity from the information already maintained by us, we may request that you provide additional information for the purposes of verifying your identity and for security or fraud-prevention purposes. We will delete such additionally provided information as soon as we finish verifying you.</p>
<h4>Other privacy rights</h4>
<ul>
<li>You may object to the processing of your personal information.</li>
<li>You may request correction of your personal data if it is incorrect or no longer relevant, or ask to restrict the processing of the information.</li>
<li>You can designate an authorized agent to make a request under the CCPA on your behalf. We may deny a request from an authorized agent that does not submit proof that they have been validly authorized to act on your behalf in accordance with the CCPA.</li>
<li>You may request to opt out from future selling or sharing of your personal information to third parties. Upon receiving an opt-out request, we will act upon the request as soon as feasibly possible, but no later than fifteen (15) days from the date of the request submission.</li></ul>
<p>To exercise these rights, you can contact us by an email to <a href="mailto:services@funwithpasswords.com">services@funwithpasswords.com</a> or by referring to the contact details at the bottom of this document. If you have a complaint about how we handle your data, we would like to hear from you.</p>
<h3 id="noticeupdates">13. DO WE MAKE UPDATES TO THIS NOTICE?</h4>
<p><b>In Short:</b>Yes, we will update this notice as necessary to stay compliant with relevant laws.</p>
<p>We may update this privacy notice from time to time. The updated version will be indicated by an updated "Revised" date and the updated version will be effective as soon as it is accessible. If we make material changes to this privacy notice, we may notify you either by prominently posting a notice of such changes or by directly sending you a notification. We encourage you to review this privacy notice frequently to be informed of how we are protecting your information.</p>
<h3 id="noticecontact">14. HOW CAN YOU CONTACT US ABOUT THIS NOTICE?</h4>
If you have questions or comments about this notice, you may email us at <a href="mailto:services@funwithpasswords.com">services@funwithpasswords.com</a> or contact us by post at<br>MRK Studio<br>Mohakhali, Dhaka, <br>Bangladesh
<h3 id="updatedata">15. HOW CAN YOU REVIEW, UPDATE OR DELETE THE DATA WE COLLECT FROM YOU?</h4>
<p>You surely have the right to request access to the personal information we collect from uoy, change that information or delete it. To request to review, update or delete your personal information, please mail us at <a href="mailto:services@funwithpasswords.com">services@funwithpasswords.com</a>.</p>
</div></div></div>
<?php echo file_get_contents('documents/footer.txt'); ?>
<?php echo file_get_contents('documents/bottom-style.txt'); ?>
</body>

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
</html>