<?php
$puzzleId=$_SERVER['PHP_SELF'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];


$getPasswordConditions="SELECT * FROM `puzzle_$puzzleId`";
$passwordData=$conn->execute_query($getPasswordConditions);
$conditionList=$passwordData->fetch_assoc()["conditionQuery"];
$conditionList=explode('|',$conditionList);

for($i=0;$i<count($conditionList);$i++){
    $passwordDataGrp=$passwordData->fetch_assoc();
    $conditionData=$passwordDataGrp["conditionQuery"];
    $conditionTitle=$passwordDataGrp["conditionTitle"];
    $theCookie=$conditionList[$i];
    if (str_starts_with($theCookie, 'customCondition'))
    printCustomConditionList($theCookie);
    if (str_starts_with($theCookie, 'customCharacterMapping'))
    printCustomCharacterMappingList($theCookie);
    if (str_starts_with($theCookie, 'containCharacters'))
    printContainCharacters($theCookie);
    if (str_starts_with($theCookie, 'containVowels'))
    printContainVowels($theCookie);
    if (str_starts_with($theCookie, 'containConsonants'))
    printContainconsonants($theCookie);
    if (str_starts_with($theCookie, 'vowelsMoreThanConsonants'))
    printVowelsMoreThanConsonants($theCookie);
    if (str_starts_with($theCookie, 'oddEvenVowelsConsonants'))
    printOddEvenVowelsConsonants($theCookie);
    if (str_starts_with($theCookie, 'notContainCharacterMore'))
    printnotContainCharacterMore($theCookie);
    if (str_starts_with($theCookie, 'minimumMaximumLength'))
    printMinimumMaximumLength($theCookie);
    if (str_starts_with($theCookie, 'camelCase'))
    printCamelCase($theCookie);
    if (str_starts_with($theCookie, 'numbers'))
    printNumbers($theCookie);
    if (str_starts_with($theCookie, 'mathematics'))
    printMathematics($theCookie);
    if (str_starts_with($theCookie, 'imageConditioning'))
    printImageConditioning($theCookie);
    if (str_starts_with($theCookie, 'imageSlideConditioning'))
    printImageSlideConditioning($theCookie);
    if (str_starts_with($theCookie, 'wordle'))
    printWordle($theCookie);
    if (str_starts_with($theCookie, 'specialCharacters'))
    printSpecialCharacters($theCookie);
    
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
        <div class=\"imageIcon\" title=\"The condition contains an image\"><i class=\"fa-solid fa-image\"></i></div>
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