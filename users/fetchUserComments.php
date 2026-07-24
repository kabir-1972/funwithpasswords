<?php
$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$index=isset($_POST["index"])?$_POST["index"]:"";


$parent=(dirname(getcwd()));

require $parent."//dbconnect.php";
if($index=='') return;

$index=(int)$index;
$count=0;
$limit=35;

$start=$limit*($index-1);

$getPostData = "SELECT * FROM `{$username}_comments`";;
$result=$conn->execute_query($getPostData);
if($result->num_rows==0){echo "<div class='centerData'>The user has not yet commented on any posts</div>"; return;}

while($rows=$result->fetch_assoc()){
    if($count<$start) {$count++; continue;}
    $count++;

    $postId=$rows["postId"];
    $commentId=$rows["commentId"];

    $getPuzzleData="SELECT `title`, `link` FROM `questions` WHERE `postId`=?";
    $puzzleData=$conn->execute_query($getPuzzleData,[$postId]);

    if($puzzleData->num_rows==0) continue;
    $puzzleData_=$puzzleData->fetch_assoc();

    $title=$puzzleData_["title"];
    $link=$puzzleData_["link"];

    $date=$rows["date"];

    $commentSQL="SELECT `commentString` FROM `puzzle_{$postId}_comments` WHERE `id`=?";
    $comment=$conn->execute_query($commentSQL,[$commentId]);
    $comment=$comment->fetch_assoc()["commentString"];

    echo "<div class=\"commentBoxes\">
<div class=\"commentPart\">
<div class='dataTitle'>
<a href=\"/puzzles/$postId/$link\"><span title='Puzzle Name'>$title</span></a>
<span class='comment'>$comment</span>
</div>
</div>
<div class=\"datePart\">".managePostDate($date)."</div>
</div>";
    $count++;
    if($count>$limit) break;
}



function pruneDate($date){
    $dateTimeParts = explode(' ', $date);
    $dateOnly = $dateTimeParts[0];
    return $dateOnly;
}

 
function dateToRead($date){
    $dateTime = DateTime::createFromFormat('Y-m-d', $date);
    $now = new DateTime(); 
    $interval = $now->diff($dateTime);
        $m=$dateTime->format('M');
        $d=$dateTime->format('j');
        $y=$dateTime->format('Y');
        if($interval->y ==0)
        return $m.' <span id="number">'.$d."</span>";
        return $m.' <span id="number">'.$d." $y</span>";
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
?>