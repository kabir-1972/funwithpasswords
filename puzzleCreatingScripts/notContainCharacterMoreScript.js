containerCheckboxes = document.querySelectorAll('input[name="container"]');
positionalOffsetCheckBoxes = document.querySelectorAll('input[name="positionOffset"]');

if(containerCheckboxes[0].checked)
    document.getElementById("premark").innerHTML="maximum";
else document.getElementById("premark").innerHTML="minimum";

updateStatus();
checkCharacterLength();
checkNumberLength();

var rangeCorrect8,rangeHyphenCorrect8,numberLengthCorrect8,characterLengthCorrect8; 
rangeCorrect8=rangeHyphenCorrect8=numberLengthCorrect8=characterLengthCorrect8=true;

if(document.querySelector('input[name="container"]')){
    containerCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            containerCheckboxes.forEach(cb => {
                if (cb !== this) {cb.checked = false;}
                if(cb == this){if(!cb.checked) cb.checked=true;}
                });
                if(containerCheckboxes[0].checked)
                    document.getElementById("premark").innerHTML="maximum";
                else 
                    document.getElementById("premark").innerHTML="minimum";
        });
    });
}

if(document.querySelector('input[name="positionOffset"]')){
    positionalOffsetCheckBoxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            positionalOffsetCheckBoxes.forEach(cb => {
                if (cb !== this) {cb.checked = false;}
                if(cb == this){if(!cb.checked) cb.checked=true;}
                });
        if(positionalOffsetCheckBoxes[0].checked) document.querySelector("#positionOffset").innerHTML="counted from the beginning";     
        else document.querySelector("#positionOffset").innerHTML="counted from the end";        
        });
    });
}


if(document.querySelector('input[name="range"]'))
    document.querySelector('input[name="range"]').addEventListener('input',updateStatus);

function updateStatus(){
    let positionValue=document.querySelector('input[name="range"]').value;
    if(positionValue.startsWith(',')||positionValue.endsWith(',')||positionValue.match(/^[0-9,-]+$/)==null||positionValue.includes(',,')||positionValue.includes('--')){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        rangeCorrect8=false;
        return;
    }
    else {
        rangeCorrect8=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        
    }
    positionValue=positionValue.split(',');
    let hyphens=positionValue.length;
    for(let i=0;i<positionValue.length;i++){
        if(!positionValue[i].includes('-')){
            rangeHyphenCorrect8=false;
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        }
        else{
            rangeHyphenCorrect8=false;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false; 
        }
    }
    positionValue = positionValue.map(input => input.replace('-', ' to '));
    positionValue = positionValue.map(input => {
        if(input==' to ') return "as a whole";
        if(input.startsWith("0 to")) return "at the beginning";
        if(input.endsWith(" to 0")) return "at the end";
        if(input.endsWith('to ')) return input+" the end";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions";
        return input;
    });
    let para=positionValue.length==1?positionValue.join():positionValue.join(', ');
            para=para.replace(/,(?=[^,]*$)/, ' and ');
            document.querySelectorAll('#mark')[2].innerHTML=para;

    if(para==="as a whole"||para.includes("at the end")||para.includes("at the beginning")){
        if(hyphens==1) document.getElementById('positionOffset').innerHTML="";
        else document.getElementById('positionOffset').innerHTML=positionalOffsetCheckBoxes[0].checked?"counted from the beginning":"counted from the end";
        
        if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
        document.getElementById('withinThePosition').innerHTML="";
    }
    else {
        document.getElementById('positionOffset').innerHTML=positionalOffsetCheckBoxes[0].checked?"counted from the beginning":"counted from the end";
        document.getElementById('withinThePosition').innerHTML="within the position";
    }
}

if(document.querySelector('input[name="character"]')){
    document.querySelector('input[name="character"]').addEventListener('input',()=>{
    checkCharacterLength();
});
}

function checkCharacterLength(){
        let theCharacter=document.querySelector('input[name="character"]').value;
    document.querySelectorAll('#mark')[1].innerHTML=theCharacter;
    if(theCharacter.length>5){
        characterLengthCorrect8=false;
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    }
    else {
        characterLengthCorrect8=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
}

if(document.querySelector('input[type="number"]')){
    document.querySelector('input[type="number"]').addEventListener('input',()=>{
        checkNumberLength();
});
}


function checkNumberLength(){
    let theNumber=document.querySelector('input[type="number"]').value;
    document.querySelectorAll('#mark')[0].innerHTML=theNumber;

    if(theNumber.length>50||theNumber.includes('.')||theNumber.includes('-')||theNumber==""){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    numberLengthCorrect8=false;
    }
    else {
        numberLengthCorrect8=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
}

function notContainCharacterMore(){
    if(!checkAllCorrect()) return;
    const numberCond = (()=>{
        for(let i=0;i<containerCheckboxes.length;i++){
            if(containerCheckboxes[i].checked==true)
                return i;}
            return '-1';
    })();

    const offsetPositionCond = (()=>{
        for(let i=0;i<positionalOffsetCheckBoxes.length;i++){
            if(positionalOffsetCheckBoxes[i].checked==true)
                return i;}
            return '0';
    })();

    const range=document.querySelector('input[name="range"]').value;
    const character=document.querySelector('input[name="character"]').value;
    const number=document.querySelector('input[type="number"]').value;

    if(editMode){
    document.cookie="notContainCharacterMore"+notContainCharacterMoreEditMarks+".numberCond="+encodeURIComponent(numberCond)+"; max-age=86400";
    document.cookie="notContainCharacterMore"+notContainCharacterMoreEditMarks+".range="+encodeURIComponent(range)+"; max-age=86400"; 
    document.cookie="notContainCharacterMore"+notContainCharacterMoreEditMarks+".character="+encodeURIComponent(character)+"; max-age=86400"; 
    document.cookie="notContainCharacterMore"+notContainCharacterMoreEditMarks+".number="+encodeURIComponent(number)+"; max-age=86400";
    document.cookie="notContainCharacterMore"+notContainCharacterMoreEditMarks+".offsetPosition="+encodeURIComponent(offsetPositionCond)+"; max-age=86400";        
    }
    else{
        document.cookie="notContainCharacterMore"+notContainCharacterMoreMarks+".numberCond="+encodeURIComponent(numberCond)+"; max-age=86400";
        document.cookie="notContainCharacterMore"+notContainCharacterMoreMarks+".range="+encodeURIComponent(range)+"; max-age=86400"; 
        document.cookie="notContainCharacterMore"+notContainCharacterMoreMarks+".character="+encodeURIComponent(character)+"; max-age=86400"; 
        document.cookie="notContainCharacterMore"+notContainCharacterMoreMarks+".number="+encodeURIComponent(number)+"; max-age=86400";
        document.cookie="notContainCharacterMore"+notContainCharacterMoreMarks+".offsetPosition="+encodeURIComponent(offsetPositionCond)+"; max-age=86400";      
    }
    if(!editMode){
    let previousnotContainCharacterMoreCookie=getCookie("FWP_Puzzle");
    previousnotContainCharacterMoreCookie=previousnotContainCharacterMoreCookie==""?"":previousnotContainCharacterMoreCookie+"+";
    document.cookie="FWP_Puzzle="+previousnotContainCharacterMoreCookie+"notContainCharacterMore"+notContainCharacterMoreMarks+"; max-age=86400";
    addListItem("notContainCharacterMore"+notContainCharacterMoreMarks);
    notContainCharacterMoreMarks++;
}
}

function checkAllCorrect(){
    return rangeCorrect8&&rangeHyphenCorrect8&&numberLengthCorrect8&&characterLengthCorrect8;
}