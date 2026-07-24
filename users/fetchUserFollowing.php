<?php
$index=isset($_POST["index"])?$_POST["index"]:"";
$list=isset($_POST["list"])?$_POST["list"]:"";

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$set=30;
$list=(int)$list-1;
if($index=="") exit();   
    
    $parent=dirname(dirname(getcwd())).'/';
    $son=(dirname(getcwd())).'/';
    require file_exists($parent.'dbconnect.php')?$parent.'dbconnect.php':$son.'dbconnect.php';

    
function managePostDate($date){
    $dateTime = new DateTime($date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
    if ($interval->d == 0 &&$interval-> m==0 && $interval->y==0) { 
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

    $getPostData = "SELECT postId FROM `{$username}_posts` WHERE `postState`=-1";
    $result=$conn->execute_query($getPostData);
    $start=$set*$list;
    $count=1;
    if($result->num_rows==0){echo "<div class='centerData'>The user has not yet created any puzzle</div>"; return; }
    while($rows=$result->fetch_assoc()){
        if($count<$start+1) {
            $count++;continue;}
        if($count>$start+$set) break;    
        $postId=$rows["postId"];
        $getTagsData = "SELECT * FROM `questions` WHERE `postId` = '$postId' AND `deleted`!=1 ORDER BY $index DESC ";
        $nextResult=$conn->execute_query($getTagsData);
        if($nextResult->num_rows==0) continue;
        $nextRow=$nextResult->fetch_assoc();
        $score=$nextRow["score"];
        $hardness=$nextRow["hardness"];
        $scoreClass=$score<10?($score<0?"minusScore":"smallScore"):"largeScore";
        $hardClass=$hardness<0.5?($hardness==0?"neutral":"lessHard"):"muchHard";

        echo "<div class=\"puzzles\"><div class='dataTitle'><span title='Puzzle Score' class=$scoreClass><span id='number'>".$nextRow["score"]."</span> Votes</span>
        <span title='Puzzle Hardness' class=$hardClass><span id='number' >".$nextRow["hardness"]."</span><span> Hardness</span></span>
        <span title='Puzzle Answer'><span id='number' >".$nextRow["solves"]."</span> Answers</span>
        <span title='Puzzle Views'><span id='number' >".$nextRow["views"]."</span> Views</span>
        </div>";
        echo "<a href=\"\puzzles/".$nextRow["postId"]."/".$nextRow["link"]."\">".$nextRow["title"]."</a>";
        $allTags=$nextRow["tags"];
        $allTags=explode(',',$allTags);
        echo "<div class=\"tagFooter\">";
        echo "<div class=\"tagLists\">";
        foreach($allTags as $tag)
        echo "<a href=\"/tags#$tag\"><div class='tag'>$tag</div></a>";
        
        echo "</div>";
        echo "<div class=\"puzzleDate\"> asked ".managePostDate($nextRow["postDate"])."</div></div></div>";
        $count++;
    }
?>