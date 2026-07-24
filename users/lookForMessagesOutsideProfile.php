<?php
$ban=checkForBan();

function checkForBan(){
    global $conn;
    global $username;
    if($username=="") return 0;
    $lookForBanData="SELECT * FROM `suspended_users` WHERE `userid`=?";
    $lookForBan=$conn->execute_query($lookForBanData,[$username]);
    if($lookForBan->num_rows==0) return 0;
    else{
        $banData=$lookForBan->fetch_assoc();
        $banEnd=$banData["suspensionEnd"];
        $banEndTime=strtotime($banEnd);
        $currentTime=time();
        if($banEndTime>$currentTime) return 1;
        else return 0;
    }
}

function managePostDate($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 && $interval->m==0 &&$interval->y==0) { 
        if ($interval->h > 0) 
            return '<span id="number">'.$interval->h . "</span> hours ago";
        elseif ($interval->i > 0) 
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

if($userlogin){
    printProfileData();
}
else{
    echo "<div class=\"rightHeaderContent\"><a href=\"/account\" style=\"color:#ff1c72\"><div class='rightHeaderLinks'>Login</div></a>
    <a href=\"/account#register\" style=\"color:turquoise\"><div class='rightHeaderLinks'>Register</div></a></div>";
    echo "
    <script src=\"https://accounts.google.com/gsi/client\" async defer></script>
    <script>
  window.onload = () => {
    google.accounts.id.initialize({
      client_id: '240858791153-hvoinsdctl4ftohm3gqouc112u9paed4.apps.googleusercontent.com',
      callback: handleCredentialResponse,
      auto_select: false
    });
    google.accounts.id.prompt();
  };

  function handleCredentialResponse(response) {
    const idToken = response.credential; 
    const userInfo = parseJwt(idToken);
    const email = userInfo.email;
    if(document.getElementsByClassName(\"modalForAccount\")[0])
    document.getElementsByClassName(\"modalForAccount\")[0].style.display='block';
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/setSecurityCodesForOneTap.php','true');
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange= async function(){
        if(xhr.readyState==4){
        if(xhr.status>=200&&xhr.status<=400){
            let cookies=xhr.responseText.trim();
            if(cookies.includes('|')){
            cookies=cookies.split('|');
            document.cookie=\"fwp_securityCode=\"+cookies[0]+\";max-age=31536000;path=/\";
            document.cookie=\"fwp_extraSecurityCode=\"+cookies[1]+\";max-age=31536000;path=/\";
            setTimeout(()=>{ window.location.reload();},500);
        }
        else alert(xhr.responseText);
        }
        else alert(xhr.responseText);
      }
    }
    xhr.send(\"email=\"+encodeURIComponent(email));
  }

  function parseJwt(token) {
    const base64Url = token.split('.')[1];
    const base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
    const jsonPayload = decodeURIComponent(
      atob(base64)
        .split('')
        .map(c => '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2))
        .join('')
    );
    return JSON.parse(jsonPayload);
  }
</script>
    ";
    return;
}
$achievementMessages=0;
$inboxMessages=0;
function printProfileData(){
    global $username;
    global $conn;
    global $primaryRow; 
    global $additionalRow;
    global $ban;
    if(!isset($primaryRow)){
        $fetchPrimarydata="SELECT * FROM `user_primarydata` WHERE `username`='$username'";
        $result=$conn->execute_query($fetchPrimarydata);
        $primaryRow=$result->fetch_assoc();
    }
    if(!isset($additionalRow)){
        $fetchAdditionaldata="SELECT * FROM `user_additionaldata` WHERE `username`='$username'";
        $result=$conn->execute_query($fetchAdditionaldata);
        $additionalRow=$result->fetch_assoc();
    }

    global $achievementMessages;
    global $inboxMessages;

    $getAchievementNotification="SELECT * FROM {$username}_notifications WHERE `seen`=0 AND (`type`=1 OR `type`=2 OR `type`=3) ORDER BY `id` DESC";
    $getInboxNotification="SELECT * FROM {$username}_notifications WHERE `seen`=0 AND (`type`=-1 OR `type`=-2 OR `type`=0 OR `type`=-3) ORDER BY `id` DESC";

    $achievementResult=$conn->execute_query($getAchievementNotification);
    $inboxResult=$conn->execute_query($getInboxNotification);

    $achievementMessages=$achievementResult->num_rows;
    $inboxMessages=$inboxResult->num_rows;
    $changeInAchievements=0;
    if($achievementMessages>0){
        while($achieveRow=$achievementResult->fetch_assoc())
        $changeInAchievements+=$achieveRow["changeInAchievements"];
    }
    $tagsLine="";
    if($primaryRow["bronzeBadge"]>0)
        $tagsLine.="<div><img src=\"/images/tagActivity/bronze.svg\"><span class=\"bronzeNumber\">".$primaryRow["bronzeBadge"]."</span></div>";
    if($primaryRow["silverBadge"]>0)
        $tagsLine.="<div><img src=\"/images/tagActivity/silver.svg\"><span class=\"silverNumber\">".$primaryRow["silverBadge"]."</span></div>";
    if($primaryRow["goldBadge"]>0)
        $tagsLine.="<div><img src=\"/images/tagActivity/gold.svg\"><span class=\"goldNumber\">".$primaryRow["goldBadge"]."</span></div>";

    $inboxMessageLine="";
    if($inboxMessages>0)$inboxMessageLine.="<div class=\"inboxMessageCount message\">$inboxMessages</div>";   
    else $inboxMessageLine.="<div class=\"inboxMessageCount message opaque\">$inboxMessages</div>";
    
    $achievementMessageLine="";
    if($achievementMessages>0)$achievementMessageLine.="<div class=\"achievementMessageCount message \"".($changeInAchievements>=0?"id='green'":"id='red'")."\">".formatAchievementNumber($achievementMessages)."</div>";        
    else $achievementMessageLine.="<div class=\"achievementMessageCount message opaque\">$inboxMessages</div>";

    $userid=substr($primaryRow["username"], 4);
    echo "<div class=\"rightHeaderAccount\">
        <a href=\"/users/$userid/".$additionalRow["pageName"]."\"><div class=\"headerInfo\" title=\"".$primaryRow["name"]."\">
        <div><img class=\"profileImage\" src=\"/images/profile/".$additionalRow["image"]."\"></div>";
    if($ban==0)    
    echo "<div><img src=\"/images/tagActivity/star.svg\">".number_format($additionalRow["xp"])."</div>";
    else echo "<div><img src=\"/images/tagActivity/star.svg\">1</div>";
    echo "<div class=\"headerBadges\">$tagsLine</div></div></a>
        <div class=\"inboxAndAchievements\">
        <div class=\"inboxContainer\" title=\"Unread notifications would appear here.\">
        <div class=\"inbox\" id=\"leftLinks\" >
        <img src=\"/images/profile/inbox.svg\">$inboxMessageLine</div></div>
        <div class=\"achievementContainer\" title=\"Your Recent Achievements, Badges, Changes in Experience Points would be shown here.\">
        <div class=\"achievements\" id=\"leftLinks\" >
        <img src=\"/images/profile/achievements.svg\">$achievementMessageLine
        </div></div></div>";
    printMessages();
}

function formatAchievementNumber($number){
    if($number>0) return '+'.$number;
    if($number<0) return '-'.$number;
}
function printMessages(){
    global $username;
    global $conn;
    global $inboxMessages;

    $getAchievementNotification="SELECT * FROM {$username}_notifications WHERE (`type`=1 OR `type`=2 OR `type`=3)  ORDER BY `id` DESC";
    $getInboxNotification="SELECT * FROM {$username}_notifications WHERE (`type`=0 OR `type`=-1 OR `type`=-2 OR `type`=-3)  ORDER BY `id` DESC";
    $inboxResult=$conn->execute_query($getInboxNotification);
    $achievementResult=$conn->execute_query($getAchievementNotification);

    echo "<div class=\"messageLists\"><div class='markPrompt' ><h3>Inbox</h3>";
    $printedMessage=0;
    if($inboxMessages>0) echo "<span id='active'>Mark All as Read</span></div>";
    else echo "<span id='inactive'>Mark All as Read</span></div>";
    echo "<span class='inboxLink'><a href='".$_SERVER["PHP_SELF"]."?tab=notifications'>View All Messages</a></span>";
    if($inboxResult->num_rows==0) {echo "<div class=\"messages\">No Messages</div>";}
    
    while($achievementRow=$inboxResult->fetch_assoc()){
        $printedMessage++;
        $requiredPostId=$achievementRow["postId"];
        if($requiredPostId=="--")
        continue;
        $getPostDetails="SELECT title, link FROM questions WHERE `postId`=$requiredPostId";
        $postDetails=$conn->execute_query($getPostDetails)->fetch_assoc();
        $notificationType=$achievementRow["type"];
        if($notificationType==-1)
        $cmntTitle="Someone mentioned you in the puzzle: ";
        else if($notificationType==-2)
        $cmntTitle="Your puzzle has received someone's comment: ";
        else $cmntTitle="";
        
        if($notificationType==-1||$notificationType==-2) $cmntHeading="comment";
        else if($notificationType==0) $cmntHeading="Puzzle Edit";
        else if($notificationType==-3) $cmntHeading="Puzzle Bounty";
        echo"
            <div class=\"messages\">
            <div class=\"messageTitle\">
            <span><svg viewBox=\"0 0 512 512\" width=\"15px\"><path d=\"M168.2 384.9c-15-5.4-31.7-3.1-44.6 6.4c-8.2 6-22.3 14.8-39.4 22.7c5.6-14.7 9.9-31.3 11.3-49.4c1-12.9-3.3-25.7-11.8-35.5C60.4 302.8 48 272 48 240c0-79.5 83.3-160 208-160s208 80.5 208 160s-83.3 160-208 160c-31.6 0-61.3-5.5-87.8-15.1zM26.3 423.8c-1.6 2.7-3.3 5.4-5.1 8.1l-.3 .5c-1.6 2.3-3.2 4.6-4.8 6.9c-3.5 4.7-7.3 9.3-11.3 13.5c-4.6 4.6-5.9 11.4-3.4 17.4c2.5 6 8.3 9.9 14.8 9.9c5.1 0 10.2-.3 15.3-.8l.7-.1c4.4-.5 8.8-1.1 13.2-1.9c.8-.1 1.6-.3 2.4-.5c17.8-3.5 34.9-9.5 50.1-16.1c22.9-10 42.4-21.9 54.3-30.6c31.8 11.5 67 17.9 104.1 17.9c141.4 0 256-93.1 256-208S397.4 32 256 32S0 125.1 0 240c0 45.1 17.7 86.8 47.7 120.9c-1.9 24.5-11.4 46.3-21.4 62.9zM144 272a32 32 0 1 0 0-64 32 32 0 1 0 0 64zm144-32a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm80 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z\" /></svg></span>
            <h5 ".($achievementRow["seen"]?"id='read'":"").">$cmntHeading</h5><p>".managePostDate($achievementRow["date"])."</p></div>
            <div class=\"messageBody\">
            <a href=\"/puzzles/".$requiredPostId."/".$postDetails["link"]."\"><h4>".$postDetails["title"]."</h4></a>
            <p>$cmntTitle".(strlen($achievementRow["notificationString"])>135?substr($achievementRow["notificationString"], 0, 135).'...':$achievementRow["notificationString"])."</p></div></div>";
        }

    echo "</div><div class=\"achievementLists\"><h3>Achievements and Privileges</h3>";
    $printedMessage=0;
    if($achievementResult->num_rows==0) {echo "<div class=\"messages\">No Notifications</div>"; return;}
    while($achievementRow=$achievementResult->fetch_assoc()){
        $printedMessage++;
        $requiredPostId=$achievementRow["postId"];
        if($requiredPostId=='--'){
        $title=$achievementRow["type"]=='1'?"New Achievement Completed":($achievementRow["type"]=='3'?"New Privilege Unlocked":"");
        $paragraph=$achievementRow["type"]=='1'?"You just completed the Achievement":($achievementRow["type"]=='3'?"You just got a new previlege":"");
        
        $xpChange=(int)($achievementRow["xpChange"]);
        
        echo"<div class=\"messages\">
            <div class=\"messageTitle\">
            <svg viewBox=\"0 0 576 512\" width=\"15px\"><path d=\"M287.9 0c9.2 0 17.6 5.2 21.6 13.5l68.6 141.3 153.2 22.6c9 1.3 16.5 7.6 19.3 16.3s.5 18.1-5.9 24.5L433.6 328.4l26.2 155.6c1.5 9-2.2 18.1-9.7 23.5s-17.3 6-25.3 1.7l-137-73.2L151 509.1c-8.1 4.3-17.9 3.7-25.3-1.7s-11.2-14.5-9.7-23.5l26.2-155.6L31.1 218.2c-6.5-6.4-8.7-15.9-5.9-24.5s10.3-14.9 19.3-16.3l153.2-22.6L266.3 13.5C270.4 5.2 278.7 0 287.9 0zm0 79L235.4 187.2c-3.5 7.1-10.2 12.1-18.1 13.3L99 217.9 184.9 303c5.5 5.5 8.1 13.3 6.8 21L171.4 443.7l105.2-56.2c7.1-3.8 15.6-3.8 22.6 0l105.2 56.2L384.2 324.1c-1.3-7.7 1.2-15.5 6.8-21l85.9-85.1L358.6 200.5c-7.8-1.2-14.6-6.1-18.1-13.3L287.9 79z\"/></svg>
            <h5".($achievementRow["seen"]?" id='read'":"").">$title</h5><p>".managePostDate($achievementRow["date"])."</p></div>
            <div class=\"messageBody\">";
            
            if($xpChange!=0) {
                if($xpChange>0) $class="green";
                else $class="red";
                if($xpChange>0) $xpChange='+'.$xpChange;
                echo "<div class='experiencePointsDiv'><p>".(strlen($achievementRow["notificationString"])>135?substr($achievementRow["notificationString"], 0, 135).'...':$achievementRow["notificationString"])."</p><div><img src='/images/tagActivity/star.svg'><span style='color:$class'>$xpChange</span></div></div></div></div>";
            }  
            else {echo" <p>$paragraph: ".(strlen($achievementRow["notificationString"])>135?substr($achievementRow["notificationString"], 0, 135).'...':$achievementRow["notificationString"])."</p></div></div>";}
            
        }
        else{
        $title=$achievementRow["type"]=='1'?"New Achievement Completed":($achievementRow["type"]=='3'?"New Privilege Unlocked":"Experience Points Update");"";
        $paragraph=$achievementRow["type"]=='1'?"You just completed the Achievement":($achievementRow["type"]=='3'?"You just got a new previlege":"");

        $getPostDetails="SELECT title, link FROM questions WHERE `postId`='$requiredPostId'";
        $postDetails=$conn->execute_query($getPostDetails)->fetch_assoc();

        $xpChange=(int)($achievementRow["xpChange"]);

        echo "<div class=\"messages\">
            <div class=\"messageTitle\"> 
            <svg viewBox=\"0 0 576 512\" width=\"15px\"><path d=\"M287.9 0c9.2 0 17.6 5.2 21.6 13.5l68.6 141.3 153.2 22.6c9 1.3 16.5 7.6 19.3 16.3s.5 18.1-5.9 24.5L433.6 328.4l26.2 155.6c1.5 9-2.2 18.1-9.7 23.5s-17.3 6-25.3 1.7l-137-73.2L151 509.1c-8.1 4.3-17.9 3.7-25.3-1.7s-11.2-14.5-9.7-23.5l26.2-155.6L31.1 218.2c-6.5-6.4-8.7-15.9-5.9-24.5s10.3-14.9 19.3-16.3l153.2-22.6L266.3 13.5C270.4 5.2 278.7 0 287.9 0zm0 79L235.4 187.2c-3.5 7.1-10.2 12.1-18.1 13.3L99 217.9 184.9 303c5.5 5.5 8.1 13.3 6.8 21L171.4 443.7l105.2-56.2c7.1-3.8 15.6-3.8 22.6 0l105.2 56.2L384.2 324.1c-1.3-7.7 1.2-15.5 6.8-21l85.9-85.1L358.6 200.5c-7.8-1.2-14.6-6.1-18.1-13.3L287.9 79z\"/></svg>
            <h5".($achievementRow["seen"]?" id='read'":"").">$title</h5><p>".managePostDate($achievementRow["date"])."</p></div>
            <div class=\"messageBody\">";
        if($xpChange!=0) {
            if($xpChange>0) $class="green";
            else $class="red";
            if($xpChange>0) $xpChange='+'.$xpChange;
            echo "<div class='experiencePointsDiv'><h4><a href=\"/puzzles/".$requiredPostId."/".$postDetails["link"]."\">".$postDetails["title"]."</a></h4><div><img src='/images/tagActivity/star.svg'><span style='color:$class'>$xpChange</span></div></div></div></div>";
        }  
        else {
        echo "<a href=\"/puzzles/".$requiredPostId."/".$postDetails["link"]."\"><h4>".$postDetails["title"]."</h4></a>";
        echo" <p>$paragraph: ".(strlen($achievementRow["notificationString"])>135?substr($achievementRow["notificationString"], 0, 135).'...':$achievementRow["notificationString"])."</p></div></div>";}
        
    }
  }
}
?>