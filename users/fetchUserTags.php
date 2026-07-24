<?php
$index=isset($_POST["index"])?$_POST["index"]:"";

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

if($index=="") return;   
    $parent=dirname(dirname(getcwd())).'/';
    $son=dirname(getcwd()).'/';
    require file_exists($parent.'dbconnect.php')?$parent.'dbconnect.php':$son."dbconnect.php";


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
if($index==0)
    $getTagDataSQL="SELECT * FROM `{$username}_tags`";
else if($index==1)
    $getTagDataSQL="SELECT * FROM `{$username}_tags` WHERE `watched` =1";
else $getTagDataSQL="SELECT * FROM `{$username}_tags` WHERE `watched` =-1";

$getTagData=$conn->execute_query($getTagDataSQL);
if($getTagData->num_rows==0)
    echo "<p style='font-size: 20px;text-align: center;font-weight: 800; min-height:200px'>There are no such tags in our records</p>";
else{
    while($row=$getTagData->fetch_assoc()){
        $key=$row["tag"];
        echo "<div class='tagsElement'><div class='tagHeader'><span class='tag'><a href=\"/tags#$key\">$key</a></span></div>
        <div class='tagData'><span><span id='number'>".$row["used"]."</span> puzzles</span>
        <span><span id='number'>".$row["solved"]."</span> answers</span>
        </div></div>";
    }
}

?>