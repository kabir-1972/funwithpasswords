<?php
$conditionElements=isset($_POST["conditionElements"])?$_POST["conditionElements"]:"";
$cookieDataList=isset($_POST["cookieDataList"])?$_POST["cookieDataList"]:"";

if($conditionElements==""||$cookieDataList=="") return;
/*
conditionElementList contains names of conditions like in the format of: imageConditioning | imageSlideConditioning | ... etc
*/

/*
cookieDataList contains in the format of cookieData1|cookieData2|cookieData3 while each cookieData is made up of ` and `
*/

$conditionElementList=explode('|',$conditionElements);
$cookieDataList=explode('|',$cookieDataList);


require "dbconnect.php";
require "createPuzzleInQuery.php";

if($condition==0||$condition==-1||$condition==-2){
    return;
}

if(count($conditionElementList)!=count($cookieDataList)){
    echo 0; return;
}

$correctCnd=checkTheConditions();
$correctCookie=checkCookieList();

if($correctCnd==0||$correctCookie==0){
    echo 0; return;
}

function checkTheConditions(){
    global $conditionElementList;
    global $cookieDataList;
    $stringToConsider="";
    
    
for($i=0;$i<count($conditionElementList);$i++){
    $conditions=explode('`',$cookieDataList[$i]);
    
    if(str_starts_with($conditionElementList[$i],'imageConditioning')||
    str_starts_with($conditionElementList[$i],'wordle')||
    str_starts_with($conditionElementList[$i],'customCondition')||
    str_starts_with($conditionElementList[$i],'mathematics')
    )
        $stringToConsider=urldecode($conditions[4]);
    else if(str_starts_with($conditionElementList[$i],'imageSlideConditioning'))
        $stringToConsider=urldecode($conditions[5]);
    else if(str_starts_with($conditionElementList[$i],'numbers')||
    str_starts_with($conditionElementList[$i],'specialCharacters')||
    str_starts_with($conditionElementList[$i],'vowelsMoreThanConsonants')||
    str_starts_with($conditionElementList[$i],'containConsonants')||
    str_starts_with($conditionElementList[$i],'containVowels')
    )
        $stringToConsider=urldecode($conditions[0]);
    else if(str_starts_with($conditionElementList[$i],'notContainAnyCaseEnglish')||str_starts_with($conditionElementList[$i],'oddEvenVowelsConsonants'))
        $stringToConsider=urldecode($conditions[3]);
    else if(str_starts_with($conditionElementList[$i],'notContainCharacterMore')||str_starts_with($conditionElementList[$i],'customCharacterMapping'))
        $stringToConsider=urldecode($conditions[2]);
    else return 0;
    
    //echo $stringToConsider;
    
    if(str_starts_with($stringToConsider,',')||
    str_ends_with($stringToConsider,',')||
    str_starts_with($stringToConsider,'--')||
    str_ends_with($stringToConsider,'--')
    )
    return 0;

    else if(preg_match('/^[0-9,-]+$/', $stringToConsider)===0) return 0;
    else return 1;
}

}

function checkCookieList(){
    global $conditionElementList;
    global $cookieDataList;

for($i=0;$i<count($conditionElementList);$i++){
    
    $conditions=explode('`',$cookieDataList[$i]);

    if(str_starts_with($conditionElementList[$i],'imageConditioning')||
    str_starts_with($conditionElementList[$i],'wordle')||
    str_starts_with($conditionElementList[$i],'customCondition')||
    str_starts_with($conditionElementList[$i],'mathematics')||
    str_starts_with($conditionElementList[$i],'notContainCharacterMore')
    ){
        if(count($conditions)!=5) return 0;
    }
    else if(str_starts_with($conditionElementList[$i],'imageSlideConditioning')){
        if(count($conditions)!=6) return 0;
    }
    else if(str_starts_with($conditionElementList[$i],'numbers')||
    str_starts_with($conditionElementList[$i],'containCharacters')||
    str_starts_with($conditionElementList[$i],'notContainAnyCaseEnglish')||
    str_starts_with($conditionElementList[$i],'containConsonants')||
    str_starts_with($conditionElementList[$i],'containVowels')||
    str_starts_with($conditionElementList[$i],'oddEvenVowelsConsonants')||
    str_starts_with($conditionElementList[$i],'specialCharacters')||
    str_starts_with($conditionElementList[$i],'vowelsMoreThanConsonants')
    ){
        if(count($conditions)!=4) return 0;
    }
    else if(str_starts_with($conditionElementList[$i],'customCharacterMapping')){
        if(count($conditions)!=5) return 0;
        
        $characters=urldecode($conditions[1]);
        $positions=urldecode($conditions[2]);

        $characters=explode(',',$characters);
        $positions=explode(',',$positions);

        if(count($characters)!=count($positions)) return 0;
    }
    else return 0;
}
    return 1;
}


$insertTitle="INSERT INTO `puzzle_{$puzzleId}` (conditionTitle, conditionQuery) VALUES (?,?)";
$insertResult=$conn->execute_query($insertTitle,['conditionArrangement',$conditionElements]);

$imagesUsed=0;

for($i=0;$i<count($conditionElementList);$i++){
    if(str_starts_with($conditionElementList[$i],'imageConditioning')||str_starts_with($conditionElementList[$i],'imageSlideConditioning'))
    $imagesUsed++;
$insertResult=$conn->execute_query($insertTitle,[$conditionElementList[$i],$cookieDataList[$i]]);
if(!$insertResult) {echo 0; return;}
}

$updateImageData="UPDATE `questions` SET `imagesUsed`=? WHERE `postId`=?";
$updateImage=$conn->execute_query($updateImageData,[$imagesUsed,$puzzleId]);
imagePrint();
artist();

$getLink="SELECT `link` FROM `questions` WHERE `postId`=?";
$getLink=$conn->execute_query($getLink,[$puzzleId]);

if($getLink->num_rows==0) {echo 0; return;}
else $link=$getLink->fetch_assoc()['link'];

$parentFolder = __DIR__.'/puzzles';
$childFolder = __DIR__.'/puzzles'.'/'.$puzzleId;
$editFolder=__DIR__.'/puzzles'.'/edit/'.$puzzleId;

$filePath = $childFolder.'/'.$nameOfFile.'.php';
$editFilePath=$editFolder.'/'.$nameOfFile.'.php';

if (!file_exists($parentFolder))  mkdir($parentFolder, 0777, true);
if (!file_exists($childFolder))  mkdir($childFolder, 0777, true);
if (!file_exists($editFolder))  mkdir($editFolder, 0777, true);

$file = fopen($filePath, 'w');
if ($file) {
    fwrite($file, "<?php ".'$parent'."=dirname(dirname(getcwd()));require ".'$parent.'."\"/printPuzzleFromServer.php\";?>");
    fclose($file);
    echo $puzzleId.'/'.$link;
} 
else echo 0;

$editFile = fopen($editFilePath, 'w');

if ($editFile){
    fwrite($editFile, "<?php ".'$parent'."=dirname(dirname(dirname(getcwd())));require ".'$parent.'."\"/printPuzzleEditFromServer.php\";?>");
    fclose($editFile);
} 
else echo 0;
?>