<?php
$index=isset($_POST["index"])?$_POST["index"]:"";
if($index=="") return;

require "dbconnect.php";

if($index==1){
    $getPuzzlesFromDateSQL="SELECT * FROM `questions` WHERE (`deleted` = 0 AND `bountied`=1) ORDER BY COALESCE(editDate, postDate) DESC";
    $allPuzzles=$conn->execute_query($getPuzzlesFromDateSQL);
    
    $maxPuzzles=40;
    $count=0;
    while($row=$allPuzzles->fetch_assoc()){
    $count++;
    $puzzleAuthorUserName=$row["userid"];    
    $listOfTags=$row["tags"];
    $listOfTags=explode(',',$listOfTags);
    $activity=isset($row["editDate"])?"edited":'created';
    $description=$row["description"];
    $description=strlen($description) > 135 ? substr($description, 0, 135) . "..." : $description;

    $author=$row["userid"];
    $getAuthorDataSQL="SELECT `xp`, `image`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getAuthorData=$conn->execute_query($getAuthorDataSQL,[$puzzleAuthorUserName]);

    $getAuthorNameSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=? ";
    $getAuthorName=$conn->execute_query($getAuthorNameSQL,[$puzzleAuthorUserName]);
    $authorName=$getAuthorName->fetch_assoc()["name"];

    $getAuthorPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=? ";
    $getAuthorPageName=$conn->execute_query($getAuthorPageNameSQL,[$puzzleAuthorUserName]);
    $authorPageName=$getAuthorPageName->fetch_assoc()["pageName"];

    $puzzleId=$row["postId"];
    $getBountyDataSQL="SELECT `totalXp`, `totalPeople`, `bountyEnd` FROM `puzzle_{$puzzleId}_bounties` WHERE `active`=1";
    $getBountyData=$conn->execute_query($getBountyDataSQL);

    if($getBountyData->num_rows==0) continue;
    else $bountyData=$getBountyData->fetch_assoc();

    $authorData=$getAuthorData->fetch_assoc();
    $xp=$authorData["xp"];
    if($xp>=1000){
    $formatedXp=number_format($xp/1000,1);
    $formatedXp=$xp.'k';
    }
    else $formatedXp=$xp;    

    echo "<div class='puzzle'>
    <div class='firstRow'>
    <div class='firstColumn'>
    <div><span id='number'>".$row["attempts"]."</span><p>attempts</p></div>
    <div><span id='number'>".$row["score"]."</span><p>score</p></div>
    <div><span id='number'>".$row["views"]."</span><p>views</p></div>
    </div>

    <div class='secondColumn'>
    <a href=\"/puzzles/$puzzleId/".$row["link"].".php\"><p class='puzzleName'>".$row["title"]."</p></a>
    <p class='description'>$description</p>
    <div class='listOfTags'>";
    
    for($i=0;$i<count($listOfTags);$i++){
        echo "<a href=\"/tags.php#".$listOfTags[$i]."\"><span class='tag'>".$listOfTags[$i]."</span></a>&emsp;";
    }

    $authorUserid=substr($puzzleAuthorUserName,4);
    echo "</div>
    </div>
    </div>
    <div class='secondRow'>
    <div class='authorData'>
        <img src='/images/profile/".$authorData["image"]."'>
        <span><a href=\"/users/$authorUserid/$authorPageName.php\">".$authorName."</a></span>
    </div>
    <div class='puzzleActivity'>$activity</div> 
    <div class='puzzleDate'>".managePostDate($row["postDate"])."</div>
    </div>
    <div class='thirdRow'>
    <div class='bountyDate'>Bounty Expired at ".managePostDate($bountyData["bountyEnd"])."</div>
    <div class='bountyData'><span title='Experience Points to be Awarded' id='number'>".$bountyData["totalXp"]."</span><img title='Experience Points to be Awarded' src='/images/tagActivity/star.svg'><span title='Number of People to be Awarded' id='number'>".$bountyData["totalPeople"]."</span><svg title='Number of People to be Awarded' width=\"12px\" viewBox=\"0 0 448 512\"><path d=\"M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z\"/></svg></div>
    </div>
    </div>";

    if($count>=$maxPuzzles) break;
    }
}
    
else if($index==2){
    $getPuzzlesFromDateSQL = "SELECT * FROM `questions` WHERE `deleted` = 0 ORDER BY `solves` DESC";
    $allPuzzles=$conn->execute_query($getPuzzlesFromDateSQL);
    
    $maxPuzzles=40;
    $count=0;
    while($row=$allPuzzles->fetch_assoc()){
    $count++;
    $puzzleAuthorUserName=$row["userid"];    
    $listOfTags=$row["tags"];
    $listOfTags=explode(',',$listOfTags);
    $activity=isset($row["editDate"])?"edited":'created';
    $description=$row["description"];
    $description=strlen($description) > 135 ? substr($description, 0, 135) . "..." : $description;

    $author=$row["userid"];
    $getAuthorDataSQL="SELECT `xp`, `image`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getAuthorData=$conn->execute_query($getAuthorDataSQL,[$puzzleAuthorUserName]);

    $getAuthorNameSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=? ";
    $getAuthorName=$conn->execute_query($getAuthorNameSQL,[$puzzleAuthorUserName]);
    $authorName=$getAuthorName->fetch_assoc()["name"];

    $getAuthorPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=? ";
    $getAuthorPageName=$conn->execute_query($getAuthorPageNameSQL,[$puzzleAuthorUserName]);
    $authorPageName=$getAuthorPageName->fetch_assoc()["pageName"];

    $authorData=$getAuthorData->fetch_assoc();
    $xp=$authorData["xp"];
    if($xp>=1000){
    $formatedXp=number_format($xp/1000,1);
    $formatedXp=$xp.'k';
    }
    else $formatedXp=$xp;    



    echo "<div class='puzzle'>
    <div class='firstRow'>
    <div class='firstColumn'>
    <div><span id='number'>".$row["attempts"]."</span><p>attempts</p></div>
    <div><span id='number'>".$row["score"]."</span><p>score</p></div>
    <div><span id='number'>".$row["views"]."</span><p>views</p></div>
    </div>

    <div class='secondColumn'>
    <a href=\"/puzzles/".$row["postId"]."/".$row["link"].".php\"><p class='puzzleName'>".$row["title"]."</p></a>
    <p class='description'>$description</p>
    <div class='listOfTags'>";
    
    for($i=0;$i<count($listOfTags);$i++){
        echo "<a href=\"/tags.php#".$listOfTags[$i]."\"><span class='tag'>".$listOfTags[$i]."</span></a>&ensp;";
    }
    $authorUserid=substr($puzzleAuthorUserName,4);
    echo "</div>
    </div>
    </div>
    <div class='secondRow'>
    <div class='authorData'>
        <img src='/images/profile/".$authorData["image"]."'>
        
        <span><a href=\"/users/$authorUserid/$authorPageName.php\">".$authorName."</a></span>
    </div>
    <div class='puzzleActivity'>$activity</div> 
    <div class='puzzleDate'>".managePostDate($row["postDate"])."</div>
    </div>
    </div>";

    if($count>=$maxPuzzles) break;
    }
}

else if($index==3){
    $getPuzzlesFromDateSQL = "SELECT * FROM `questions` WHERE `deleted` = 0 ORDER BY `attempts` DESC";
    $allPuzzles=$conn->execute_query($getPuzzlesFromDateSQL);
    
    $maxPuzzles=40;
    $count=0;
    while($row=$allPuzzles->fetch_assoc()){
    $count++;
    $puzzleAuthorUserName=$row["userid"];    
    $listOfTags=$row["tags"];
    $listOfTags=explode(',',$listOfTags);
    $activity=isset($row["editDate"])?"edited":'created';
    $description=$row["description"];
    $description=strlen($description) > 135 ? substr($description, 0, 135) . "..." : $description;

    $author=$row["userid"];
    $getAuthorDataSQL="SELECT `xp`, `image`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getAuthorData=$conn->execute_query($getAuthorDataSQL,[$puzzleAuthorUserName]);

    $getAuthorNameSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=? ";
    $getAuthorName=$conn->execute_query($getAuthorNameSQL,[$puzzleAuthorUserName]);
    $authorName=$getAuthorName->fetch_assoc()["name"];

    $getAuthorPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=? ";
    $getAuthorPageName=$conn->execute_query($getAuthorPageNameSQL,[$puzzleAuthorUserName]);
    $authorPageName=$getAuthorPageName->fetch_assoc()["pageName"];

    $authorData=$getAuthorData->fetch_assoc();
    $xp=$authorData["xp"];
    if($xp>=1000){
    $formatedXp=number_format($xp/1000,1);
    $formatedXp=$xp.'k';
    }
    else $formatedXp=$xp;    



    echo "<div class='puzzle'>
    <div class='firstRow'>
    <div class='firstColumn'>
    <div><span id='number'>".$row["attempts"]."</span><p>attempts</p></div>
    <div><span id='number'>".$row["score"]."</span><p>score</p></div>
    <div><span id='number'>".$row["views"]."</span><p>views</p></div>
    </div>

    <div class='secondColumn'>
    <a href=\"/puzzles/".$row["postId"]."/".$row["link"].".php\"><p class='puzzleName'>".$row["title"]."</p></a>
    <p class='description'>$description</p>
    <div class='listOfTags'>";
    
    for($i=0;$i<count($listOfTags);$i++){
        echo "<a href=\"/tags.php#".$listOfTags[$i]."\"><span class='tag'>".$listOfTags[$i]."</span></a>&ensp;";
    }
    $authorUserid=substr($puzzleAuthorUserName,4);
    echo "</div>
    </div>
    </div>
    <div class='secondRow'>
    <div class='authorData'>
        <img src='/images/profile/".$authorData["image"]."'>
        <span><a href=\"/users/$authorUserid/$authorPageName.php\">".$authorName."</a></span>
    </div>
    <div class='puzzleActivity'>$activity</div> 
    <div class='puzzleDate'>".managePostDate($row["postDate"])."</div>
    </div>
    </div>";

    if($count>=$maxPuzzles) break;
    }
}

else if($index==4){
    
    $getPuzzlesFromDateSQL = "SELECT * FROM `questions` WHERE `deleted` = 0 ORDER BY `views` DESC";
    $allPuzzles=$conn->execute_query($getPuzzlesFromDateSQL);
    
    $maxPuzzles=40;
    $count=0;
    while($row=$allPuzzles->fetch_assoc()){
    $count++;
    $puzzleAuthorUserName=$row["userid"];    
    $listOfTags=$row["tags"];
    $listOfTags=explode(',',$listOfTags);
    $activity=isset($row["editDate"])?"edited":'created';
    $description=$row["description"];
    $description=strlen($description) > 135 ? substr($description, 0, 135) . "..." : $description;

    $author=$row["userid"];
    $getAuthorDataSQL="SELECT `xp`, `image`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getAuthorData=$conn->execute_query($getAuthorDataSQL,[$puzzleAuthorUserName]);

    $getAuthorNameSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=? ";
    $getAuthorName=$conn->execute_query($getAuthorNameSQL,[$puzzleAuthorUserName]);
    $authorName=$getAuthorName->fetch_assoc()["name"];

    $getAuthorPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=? ";
    $getAuthorPageName=$conn->execute_query($getAuthorPageNameSQL,[$puzzleAuthorUserName]);
    $authorPageName=$getAuthorPageName->fetch_assoc()["pageName"];

    $authorData=$getAuthorData->fetch_assoc();
    $xp=$authorData["xp"];
    if($xp>=1000){
    $formatedXp=number_format($xp/1000,1);
    $formatedXp=$xp.'k';
    }
    else $formatedXp=$xp;    



    echo "<div class='puzzle'>
    <div class='firstRow'>
    <div class='firstColumn'>
    <div><span id='number'>".$row["attempts"]."</span><p>attempts</p></div>
    <div><span id='number'>".$row["score"]."</span><p>score</p></div>
    <div><span id='number'>".$row["views"]."</span><p>views</p></div>
    </div>

    <div class='secondColumn'>
    <a href=\"/puzzles/".$row["postId"]."/".$row["link"].".php\"><p class='puzzleName'>".$row["title"]."</p></a>
    <p class='description'>$description</p>
    <div class='listOfTags'>";
    
    for($i=0;$i<count($listOfTags);$i++){
        echo "<a href=\"/tags.php#".$listOfTags[$i]."\"><span class='tag'>".$listOfTags[$i]."</span></a>&ensp;";
    }
    $authorUserid=substr($puzzleAuthorUserName,4);
    echo "</div>
    </div>
    </div>
    <div class='secondRow'>
    <div class='authorData'>
        <img src='/images/profile/".$authorData["image"]."'>
        <span><a href=\"/users/$authorUserid/$authorPageName.php\">".$authorName."</a></span>
    </div>
    <div class='puzzleActivity'>$activity</div> 
    <div class='puzzleDate'>".managePostDate($row["postDate"])."</div>
    </div>
    </div>";

    if($count>=$maxPuzzles) break;
    }
}

else if($index==5){
    $getPuzzlesFromDateSQL = "SELECT * FROM `questions` WHERE `deleted` = 0 ORDER BY `score` DESC";
    $allPuzzles=$conn->execute_query($getPuzzlesFromDateSQL);
    
    $maxPuzzles=40;
    $count=0;
    while($row=$allPuzzles->fetch_assoc()){
    $count++;
    $puzzleAuthorUserName=$row["userid"];    
    $listOfTags=$row["tags"];
    $listOfTags=explode(',',$listOfTags);
    $activity=isset($row["editDate"])?"edited":'created';
    $description=$row["description"];
    $description=strlen($description) > 135 ? substr($description, 0, 135) . "..." : $description;

    $author=$row["userid"];
    $getAuthorDataSQL="SELECT `xp`, `image`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getAuthorData=$conn->execute_query($getAuthorDataSQL,[$puzzleAuthorUserName]);

    $getAuthorNameSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=? ";
    $getAuthorName=$conn->execute_query($getAuthorNameSQL,[$puzzleAuthorUserName]);
    $authorName=$getAuthorName->fetch_assoc()["name"];

    $getAuthorPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=? ";
    $getAuthorPageName=$conn->execute_query($getAuthorPageNameSQL,[$puzzleAuthorUserName]);
    $authorPageName=$getAuthorPageName->fetch_assoc()["pageName"];
    
    $authorData=$getAuthorData->fetch_assoc();
    $xp=$authorData["xp"];
    if($xp>=1000){
    $formatedXp=number_format($xp/1000,1);
    $formatedXp=$xp.'k';
    }
    else $formatedXp=$xp;    



    echo "<div class='puzzle'>
    <div class='firstRow'>
    <div class='firstColumn'>
    <div><span id='number'>".$row["attempts"]."</span><p>attempts</p></div>
    <div><span id='number'>".$row["score"]."</span><p>score</p></div>
    <div><span id='number'>".$row["views"]."</span><p>views</p></div>
    </div>

    <div class='secondColumn'>
    <a href=\"/puzzles/".$row["postId"]."/".$row["link"].".php\"><p class='puzzleName'>".$row["title"]."</p></a>
    <p class='description'>$description</p>
    <div class='listOfTags'>";
    
    for($i=0;$i<count($listOfTags);$i++){
        echo "<a href=\"/tags.php#".$listOfTags[$i]."\"><span class='tag'>".$listOfTags[$i]."</span></a>&ensp;";
    }
    $authorUserid=substr($puzzleAuthorUserName,4);
    echo "</div>
    </div>
    </div>
    <div class='secondRow'>
    <div class='authorData'>
        <img src='/images/profile/".$authorData["image"]."'>
        <span><a href=\"/users/$authorUserid/$authorPageName.php\">".$authorName."</a></span>
    </div>
    <div class='puzzleActivity'>$activity</div> 
    <div class='puzzleDate'>".managePostDate($row["postDate"])."</div>
    </div>
    </div>";

    if($count>=$maxPuzzles) break;
    }
}

else if($index==0){
    $getPuzzlesFromDateSQL = "SELECT * FROM `questions` WHERE `deleted` = 0 ORDER BY COALESCE(editDate, postDate) DESC";
    $allPuzzles=$conn->execute_query($getPuzzlesFromDateSQL);
    
    $maxPuzzles=40;
    $count=0;
    while($row=$allPuzzles->fetch_assoc()){
    $count++;
    $puzzleAuthorUserName=$row["userid"];    
    $listOfTags=$row["tags"];
    $listOfTags=explode(',',$listOfTags);
    $activity=isset($row["editDate"])?"edited":'created';
    $description=$row["description"];
    $description=strlen($description) > 135 ? substr($description, 0, 135) . "..." : $description;

    $author=$row["userid"];
    $getAuthorDataSQL="SELECT `xp`, `image`, `pageName` FROM `user_additionaldata` WHERE `username`=?";
    $getAuthorData=$conn->execute_query($getAuthorDataSQL,[$puzzleAuthorUserName]);

    $getAuthorNameSQL="SELECT `name` FROM `user_primarydata` WHERE `username`=? ";
    $getAuthorName=$conn->execute_query($getAuthorNameSQL,[$puzzleAuthorUserName]);
    $authorName=$getAuthorName->fetch_assoc()["name"];

    $getAuthorPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=? ";
    $getAuthorPageName=$conn->execute_query($getAuthorPageNameSQL,[$puzzleAuthorUserName]);
    $authorPageName=$getAuthorPageName->fetch_assoc()["pageName"];

    $authorData=$getAuthorData->fetch_assoc();
    $xp=$authorData["xp"];
    if($xp>=1000){
    $formatedXp=number_format($xp/1000,1);
    $formatedXp=$xp.'k';
    }
    else $formatedXp=$xp;    



    echo "<div class='puzzle'>
    <div class='firstRow'>
    <div class='firstColumn'>
    <div><span id='number'>".$row["attempts"]."</span><p>attempts</p></div>
    <div><span id='number'>".$row["score"]."</span><p>score</p></div>
    <div><span id='number'>".$row["views"]."</span><p>views</p></div>
    </div>

    <div class='secondColumn'>
    <a href=\"/puzzles/".$row["postId"]."/".$row["link"].".php\"><p class='puzzleName'>".$row["title"]."</p></a>
    <p class='description'>$description</p>
    <div class='listOfTags'>";
    
    for($i=0;$i<count($listOfTags);$i++){
        echo "<a href=\"/tags.php#".$listOfTags[$i]."\"><span class='tag'>".$listOfTags[$i]."</span></a>&ensp;";
    }
    $authorUserid=substr($puzzleAuthorUserName,4);
    echo "</div>
    </div>
    </div>
    <div class='secondRow'>
    <div class='authorData'>
        <img src='/images/profile/".$authorData["image"]."'>
        <span><a href=\"/users/$authorUserid/$authorPageName.php\">".$authorName."</a></span>
    </div>
    <div class='puzzleActivity'>$activity</div> 
    <div class='puzzleDate'>".managePostDate($row["postDate"])."</div>
    </div>
    </div>";

    if($count>=$maxPuzzles) break;
    }
}

    function managePostDate($date){
        $dateTime = new DateTime($date);
        $now = new DateTime(); 
        $interval = $now->diff($dateTime);
        if ($interval->d == 0&&$interval->h==0&&$interval->y==0) { 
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
    

?>