<?php
$cookies=isset($_COOKIE["FWP_Puzzle"])?$_COOKIE["FWP_Puzzle"]:"";
if($cookies!=''){
    $theCookies=explode('+',$cookies);

for($i=0;$i<count($theCookies);$i++){
if (str_starts_with($theCookies[$i], 'customCondition'))
printCustomConditionList($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'customCharacterMapping'))
printCustomCharacterMappingList($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'containCharacters'))
printContainCharacters($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'containVowels'))
printContainVowels($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'containConsonants'))
printContainconsonants($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'vowelsMoreThanConsonants'))
printVowelsMoreThanConsonants($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'oddEvenVowelsConsonants'))
printOddEvenVowelsConsonants($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'notContainCharacterMore'))
printnotContainCharacterMore($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'minimumMaximumLength'))
printMinimumMaximumLength($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'camelCase'))
printCamelCase($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'numbers'))
printNumbers($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'mathematics'))
printMathematics($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'imageConditioning'))
printImageConditioning($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'imageSlideConditioning'))
printImageSlideConditioning($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'wordle'))
printWordle($theCookies[$i]);
if (str_starts_with($theCookies[$i], 'specialCharacters'))
printSpecialCharacters($theCookies[$i]);
}

}

function printCustomConditionList($id){
$pos = strpos($id, "customCondition");
$charAfter = ($pos !== false) ? $id[$pos + strlen("customCondition")] : null;
if($charAfter!=null){
echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
<div>Custom Condition Prompt $charAfter</div>
<div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
<div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
<div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
</div></div>
</li>";
}
}

function printCustomCharacterMappingList($id){
    $pos = strpos($id, "customCharacterMapping");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("customCharacterMapping")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Custom Condition Prompt [Character Mapping] $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";
    }
}

function printContainCharacters($id){
    $pos = strpos($id, "containCharacters");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("containCharacters")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Contains [Or Not] Character(s) $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";
    }  
}

function printContainVowels($id){
    $pos = strpos($id, "containVowels");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("containVowels")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Contains [Or Not] Vowel(s) $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";
    }  
}

function printContainConsonants($id){
    $pos = strpos($id, "containConsonants");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("containConsonants")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Contains [Or Not] Consonants(s) $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";
    }  
}

function printVowelsMoreThanConsonants($id){
    $pos = strpos($id, "vowelsMoreThanConsonants");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("vowelsMoreThanConsonants")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Vowels [More, Less or Equal] than/to Consonant(s) $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";
    } 
}

function printOddEvenVowelsConsonants($id){
    $pos = strpos($id, "oddEvenVowelsConsonants");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("oddEvenVowelsConsonants")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Odd [or Even] number of Vowel(s) [or Consonant(s)] $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
}
}
function printnotContainCharacterMore($id){
    $pos = strpos($id, "notContainCharacterMore");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("notContainCharacterMore")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Contains [or Not] Characters More [or Less] than a Number of Times $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";  
}
}

function printMinimumMaximumLength($id){
    $pos = strpos($id, "minimumMaximumLength");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("minimumMaximumLength")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Minimum and Maximum Length of the Password $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";  
}
}

function printCamelCase($id){
    $pos = strpos($id, "camelCase");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("camelCase")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Camel/Snake/Pascal Case Conditioning $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>";  
}
}

function printNumbers($id){
    $pos = strpos($id, "numbers");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("numbers")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Numbers Allowed [or Not] $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
}
}

function printSpecialCharacters($id){
    $pos = strpos($id, "specialCharacters");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("specialCharacters")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Special Characters Allowed [or Not] $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
} 
}

function printImageConditioning($id){
    $pos = strpos($id, "imageConditioning");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("imageConditioning")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Condition Imposed by an Image $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"imageIcon\" title=\"The condition contains an image\"><svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 512 512\"><path d=\"M0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6l96 0 32 0 208 0c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z\"/></svg></div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
} 
}

function printImageSlideConditioning($id){
    $pos = strpos($id, "imageSlideConditioning");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("imageSlideConditioning")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Condition Imposed by Image Slide Puzzle $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"imageIcon\" title=\"The condition contains an image\"><i class=\"fa-solid fa-image\"></i></div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
} 
}

function printMathematics($id){
    $pos = strpos($id, "mathematics");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("mathematics")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Condition Imposed by Mathematics $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
} 
}

function printWordle($id){
    $pos = strpos($id, "wordle");
    $charAfter = ($pos !== false) ? $id[$pos + strlen("wordle")] : null;
    if($charAfter!=null){
    echo "<li class=\"listedConditions\" draggable=\"true\"><div id=\"$id\"><div class=\"listedItems\">
    <div>Condition Imposed by Wordle $charAfter</div>
    <div class=\"ellipsisIcon\" title=\"Move the Condition in the Queue\">&#x283F;</div>
    <div class=\"fetchIcon\" title=\"Edit the Condition\" id='$id'>i</div>
    <div class=\"removeIcon\" title=\"Delete the Condition\" id='$id'>&#x2716;</div>
    </div></div>
    </li>"; 
} 
}

?>