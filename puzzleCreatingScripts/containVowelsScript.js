 characterCheckboxes = document.querySelectorAll('input[name="container"]');
 positionCheckboxes = document.querySelectorAll('input[name="position"]');
 vowelCheckboxes = document.querySelectorAll('input[name="vowels"]');


var vowelsChosen;

editVowelsPosToList();
updateParagraph();
reviewVowelsToList();

var textAreaCorrect4,wordLengthCorrect4,conditionCorrect4,vowelChosingCorrect4;
textAreaCorrect4=wordLengthCorrect4=conditionCorrect4=vowelChosingCorrect4=true;


function containVowels(){
        if(!checkAllCorrect()) return;
        let checkedVowels="";
        for(let i=0;i<vowelCheckboxes.length;i++){
            if(vowelCheckboxes[i].checked)
            checkedVowels+=i;     
        }
        const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':'1';
        const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
        const vowelPositions=document.querySelector('input[name="vowelsPos"]').value;
        if(editMode){
        document.cookie="containVowels"+containVowelsEditMarks+".vowelPositions="+encodeURIComponent(vowelPositions)+"; max-age=86400";
        document.cookie="containVowels"+containVowelsEditMarks+".checkedVowels="+encodeURIComponent(checkedVowels)+"; max-age=86400";
        document.cookie="containVowels"+containVowelsEditMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
        document.cookie="containVowels"+containVowelsEditMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";        
        }
        else{
            document.cookie="containVowels"+containVowelsMarks+".vowelPositions="+encodeURIComponent(vowelPositions)+"; max-age=86400";
            document.cookie="containVowels"+containVowelsMarks+".checkedVowels="+encodeURIComponent(checkedVowels)+"; max-age=86400";
            document.cookie="containVowels"+containVowelsMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
            document.cookie="containVowels"+containVowelsMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";                
        }
        if(!editMode){
        let previouscontainVowelsCookie=getCookie("FWP_Puzzle");
        previouscontainVowelsCookie=previouscontainVowelsCookie==""?"":previouscontainVowelsCookie+"+";
        document.cookie="FWP_Puzzle="+previouscontainVowelsCookie+"containVowels"+containVowelsMarks+"; max-age=86400";
        addListItem("containVowels"+containVowelsMarks);
        containVowelsMarks++;
    }
}


if (document.querySelector('#positionsToConsider')) 
    document.querySelector('#positionsToConsider').addEventListener('input',updateParagraph);   

if(document.querySelector('#charactersToConsider')){
    document.getElementById('charactersToConsider').addEventListener('input',function(){
    let characterPos=document.getElementById('charactersToConsider').value;
    document.getElementsByClassName('promptMark')[0].innerHTML=characterPos;
    const currentLength = characterPos.length;
    if(currentLength>50)
        wordLengthCorrect4=false;
    
    else {
        wordLengthCorrect4=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;}
})}


if(document.querySelector('input[name="container"]')){
    characterCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        characterCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
            
        updateVowelListing();
        });
    });
}

if(document.querySelector('input[name="position"]')){
    positionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        positionCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        if(positionCheckboxes[0].checked)document.getElementById("positionOffset").innerHTML="counted from the beginning";
        else document.getElementById("positionOffset").innerHTML="counted from the end";
        
        });
    });
}


function updateParagraph(){
    let para=document.getElementById('positionsToConsider').value;
    if(para.startsWith(',')||para.endsWith(',')||para.length>50||para==""||para.match(/[^0-9,-]/)||para.includes('--')||para.includes(',,')){
         document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
         textAreaCorrect4=false;
    }
    else{
        textAreaCorrect4=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }    
     
    para=para.split(',');
    para=para.filter(item => item !== '' && item != null && item !== undefined);
    let hyphens=para.length;
    for(let i=0;i<para.length;i++)
        if(para[i]=='-') hyphens++;
    para = para.map(input => input.trim().replace('-', ' to '));
    para = para.map(input => {
        if(input==' to ') return "as a whole";
        if(input.startsWith("0 to")) return "at the beginning";
        if(input.endsWith(" to 0")) return "at the end";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions";
        if(input.endsWith('to ')) return input+" the end";
        return input;
    });
 
    para=para.length==1?para.join():para.join(', ');
    para=para.replace(/,(?=[^,]*$)/, ' and ');
    document.querySelectorAll('#mark')[1].innerHTML=para;

    if(para==="as a whole"||para.includes("at the end")||para.includes("at the beginning")){
        if(hyphens==1) document.getElementById('positionOffset').innerHTML="";
        else document.getElementById('positionOffset').innerHTML=positionCheckboxes[0].checked?"counted from the beginning":"counted from the end";
        if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
            document.getElementById('withinThePosition').innerHTML="";
    }
    else {
        document.getElementById('positionOffset').innerHTML=positionCheckboxes[0].checked?"counted from the beginning":"counted from the end";
        document.getElementById('withinThePosition').innerHTML="within the position";
    }
}

if(document.querySelector('input[name="vowels"]')){
    vowelCheckboxes.forEach((checkbox, i) => {
        checkbox.addEventListener('change', function() {
            if(vowelCheckboxes[i].checked)
                addVowelsToList(i);
            else removeVowelsFromList(i);
        });
    });
}

function reviewVowelsToList(){
    vowelCheckboxes.forEach((checkbox) => {
        if (checkbox.checked)  addVowelsToList(checkbox);
         else removeVowelsFromList(checkbox);  
    });
}    

function updateVowelListing(){
    if(characterCheckboxes[1].checked){
        if(vowelsChosen==0){
            vowelChosingCorrect4=false;
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        }
        else{
            vowelChosingCorrect4=true;
            if(checkAllCorrect())
                document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        document.getElementById("canOrNot").innerHTML="need to contain the vowel(s)";
        }
    }
    else {
        if(vowelsChosen==0){
            document.getElementById("canOrNot").innerHTML="need to contain all the vowel(s)";
            vowelChosingCorrect4=true;
            if(checkAllCorrect())
                document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
        else if(vowelsChosen==5) document.getElementById("canOrNot").innerHTML="cannot contain any vowel(s)";
        else document.getElementById("canOrNot").innerHTML="need to contain any vowel(s) but";
    }
}

function addVowelsToList(i){
    let vowelList=document.querySelectorAll('#mark')[0];
    let alreadyTaken=vowelList.innerHTML.replace(' and ', ',');
    let vowelListRough=alreadyTaken;
switch(i){
    case 0:if(!alreadyTaken.includes('a'))vowelListRough+=',a';vowelsChosen++;break;
    case 1:if(!alreadyTaken.includes('e'))vowelListRough+=',e';vowelsChosen++;break;
    case 2:if(!alreadyTaken.includes('i'))vowelListRough+=',i';vowelsChosen++;break;
    case 3:if(!alreadyTaken.includes('o'))vowelListRough+=',o';vowelsChosen++;break;
    case 4:if(!alreadyTaken.includes('u'))vowelListRough+=',u';vowelsChosen++;break;
}

vowelListRough=vowelListRough.split(',');
vowelListRough=vowelListRough.map(item => item.trim());
vowelListRough=vowelListRough.sort().join(', ');

if(vowelListRough.startsWith(',')) vowelListRough=vowelListRough.slice(1);

vowelListRough=vowelListRough.replace(/,(?=[^,]*$)/, ' and ');
document.querySelectorAll('#mark')[0].innerHTML=vowelListRough;

updateVowelListing();
}

function removeVowelsFromList(i){
    let vowelList=document.querySelectorAll('#mark')[0];
    let alreadyTaken=vowelList.innerHTML.replace(' and ', ',');
    alreadyTaken=alreadyTaken.split(',');
    alreadyTaken = alreadyTaken.map(item => item.trim());
    
switch(i){
    case 0:if(alreadyTaken.includes('a'))alreadyTaken=alreadyTaken.filter(item => item !== 'a');vowelsChosen--;break;
    case 1:if(alreadyTaken.includes('e'))alreadyTaken=alreadyTaken.filter(item => item !== 'e');vowelsChosen--;break;
    case 2:if(alreadyTaken.includes('i'))alreadyTaken=alreadyTaken.filter(item => item !== 'i');vowelsChosen--;break;
    case 3:if(alreadyTaken.includes('o'))alreadyTaken=alreadyTaken.filter(item => item !== 'o');vowelsChosen--;break;
    case 4:if(alreadyTaken.includes('u'))alreadyTaken=alreadyTaken.filter(item => item !== 'u');vowelsChosen--;break;
}

alreadyTaken=alreadyTaken.sort().join(', ');
alreadyTaken=alreadyTaken.replace(/,(?=[^,]*$)/, ' and ');
document.querySelectorAll('#mark')[0].innerHTML=alreadyTaken;

updateVowelListing();
}

function editVowelsPosToList(){
    const checkedCount = Array.from(vowelCheckboxes).filter(checkbox => checkbox.checked).length;
    vowelsChosen=checkedCount;

    let vowelsPosValue = document.querySelector('input[name="vowelsPos"]').value;
    if(vowelsPosValue.endsWith(',')||vowelsPosValue.startsWith(',')){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        conditionCorrect4=false;
    }
    else {
        conditionCorrect4=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
    if(vowelsPosValue.includes(',')){
    vowelsPosValue=vowelsPosValue.split(',');
    if(checkedCount<vowelsPosValue.length){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        conditionCorrect4=true;
    }
    else {
        conditionCorrect4=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }

    vowelsPosValue=vowelsPosValue.filter(item => item !== '' && item != null && item !== undefined);
    vowelsPosValue = vowelsPosValue.map(input => input.replace('-', ' to '));
    vowelsPosValue = vowelsPosValue.map(input => {
        if(input==' to ') return " as a whole ";
        if(input.startsWith("0 to")) return "at the beginning";
        if(input.endsWith(" to 0")) return "at the end";
        if(input.endsWith('to ')) return input+"the end";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions ";
        return input;

    });

    vowelsPosValue=vowelsPosValue.length==1?vowelsPosValue.join():vowelsPosValue.join(', ');
    vowelsPosValue=vowelsPosValue.replace(/,(?=[^,]*$)/, ' and ');
    document.querySelectorAll('#mark')[1].innerHTML=vowelsPosValue;    
}
}

function checkAllCorrect(){
    return conditionCorrect4&&textAreaCorrect4&&wordLengthCorrect4&&vowelChosingCorrect4;
}
