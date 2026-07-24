containerCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');
secondPositionCheckboxes = document.querySelectorAll('input[name="position2"]'); 

var firstPreviousStatement="odd number of vowels";
var secondPreviousStatement="";

updateParagraph();
updateMarkStatements();
updateMarkStatementsFirst();

var textAreaCorrect7,firstcheckBoxesCorrect7,secondcheckBoxesCorrect7;
textAreaCorrect7=firstcheckBoxesCorrect7=true;
secondcheckBoxesCorrect7=false;

if(document.querySelector('input[name="container"]')){
    containerCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        firstPreviousStatement="";
        updateMarkStatementsFirst();
        });
    });
}

if(document.querySelector('input[name="position"]')){
    positionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        secondPreviousStatement="";
        updateMarkStatements();
        });
    });
}

if(document.querySelector('input[name="position2"]')){
    secondPositionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        secondPositionCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        if(secondPositionCheckboxes[0].checked)document.getElementById("positionOffset").innerHTML="counted from the beginning";
        else document.getElementById("positionOffset").innerHTML="counted from the end";
        });
    });
}

function updateMarkStatements(){
    if(positionCheckboxes[0].checked||positionCheckboxes[1].checked)
        secondcheckBoxesCorrect7=true;
    else secondcheckBoxesCorrect7=false;

    if(positionCheckboxes[0].checked) secondPreviousStatement="odd number of consonants";
    if(positionCheckboxes[1].checked) secondPreviousStatement="even number of consonants";
    if(positionCheckboxes[0].checked&&positionCheckboxes[1].checked) secondPreviousStatement="odd and even number of consonants";
    
    if(positionCheckboxes[0].checked) document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"odd number of consonants":firstPreviousStatement+" and odd number of consonants");
    if(positionCheckboxes[1].checked) document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"even number of consonants":firstPreviousStatement+" and even number of consonants");
    if(positionCheckboxes[0].checked&&positionCheckboxes[1].checked) document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"odd and even number of consonants":firstPreviousStatement+" and odd and even number of consonants");
    else if(!positionCheckboxes[0].checked&&!positionCheckboxes[1].checked) document.querySelectorAll('#mark')[0].innerHTML=firstPreviousStatement;  
    
    if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    else document.getElementsByClassName('applyConditionBtn')[0].disabled=true;

}

function updateMarkStatementsFirst(){
    if(containerCheckboxes[0].checked||containerCheckboxes[1].checked)
        firstcheckBoxesCorrect7=true;
    else firstcheckBoxesCorrect7=false;
    if(containerCheckboxes[0].checked){document.querySelectorAll('#mark')[0].innerHTML=secondPreviousStatement==""?"odd number of vowels":"odd number of vowels and "+secondPreviousStatement;
        firstPreviousStatement="odd number of vowels";
    }
    if(containerCheckboxes[1].checked) {document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"even number of vowels":"odd and even number of vowels")+(secondPreviousStatement==""?"":" and "+secondPreviousStatement);
        firstPreviousStatement=containerCheckboxes[0].checked?"odd and even number of vowels":"even number of vowels";
    }

    else if(!containerCheckboxes[0].checked&&!containerCheckboxes[1].checked) {document.querySelectorAll('#mark')[0].innerHTML="";
        firstPreviousStatement="";
    }

    if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    else document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
}

if(document.querySelector('input[name="range"]')){
    document.querySelector('input[name="range"]').addEventListener('input',()=>{
    updateParagraph();     
});
}

function updateParagraph(){
let positionValue=document.querySelector('input[name="range"]').value;
        if(positionValue.startsWith(',')||positionValue.endsWith(',')||positionValue.match(/^[0-9,-]+$/)==null||positionValue.includes(',,')||positionValue.includes('--')){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
            textAreaCorrect7=false;
            return;
        }
        else {
            textAreaCorrect7=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
        positionValue=positionValue.split(',');
        let hyphens=positionValue.length;
        for(let i=0;i<positionValue.length;i++){
            if(!positionValue[i].includes('-')){
                document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
                textAreaCorrect7=false;
            }
            else{
                textAreaCorrect7=true;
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
        document.querySelectorAll('#mark')[1].innerHTML=para;

    if(para==="as a whole"||para.includes("at the end")||para.includes("at the beginning")){
        if(hyphens==1) document.getElementById('positionOffset').innerHTML="";
        else document.getElementById('positionOffset').innerHTML=secondPositionCheckboxes[0].checked?"counted from the beginning":"counted from the end";
        
        if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
        document.getElementById('withinThePosition').innerHTML="";
    }
    else {
        document.getElementById('positionOffset').innerHTML=secondPositionCheckboxes[0].checked?"counted from the beginning":"counted from the end";
        document.getElementById('withinThePosition').innerHTML="within the position";
    }
}


function oddEvenVowelsConsonants(){
    if(!checkAllCorrect()) return;
    let vowelCond='',constCond='';
    vowelCond += (() => {
        let indices = []; 
        for (let i = 0; i < containerCheckboxes.length; i++) {
            if (containerCheckboxes[i] .checked==true) {
                indices.push(i.toString());
            }
        }
        return indices.length > 0 ? indices.join('') : '-1';
    })();

    constCond += (() => {
        let indices = []; 
        for (let i = 0; i < positionCheckboxes.length; i++) {
            if (positionCheckboxes[i] .checked==true) {
                indices.push(i.toString());
            }
        }
        return indices.length > 0 ? indices.join('') : '-1';
    })();

    const positionCond = (()=>{
        for(let i=0;i<secondPositionCheckboxes.length;i++){
            if(secondPositionCheckboxes[i].checked==true)
                return i;}
            return '0';
    })();

    const range=document.querySelector('input[name="range"]').value;
    
    if(editMode){
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsEditMarks+".vowelCond="+encodeURIComponent(vowelCond)+"; max-age=86400";
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsEditMarks+".constCond="+encodeURIComponent(constCond)+"; max-age=86400";
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsEditMarks+".range="+encodeURIComponent(range)+"; max-age=86400";
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsEditMarks+".positionCond="+encodeURIComponent(positionCond)+"; max-age=86400";}
    else{
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsMarks+".vowelCond="+encodeURIComponent(vowelCond)+"; max-age=86400";
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsMarks+".constCond="+encodeURIComponent(constCond)+"; max-age=86400";
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsMarks+".range="+encodeURIComponent(range)+"; max-age=86400";
    document.cookie="oddEvenVowelsConsonants"+oddEvenVowelsConsonantsMarks+".positionCond="+encodeURIComponent(positionCond)+"; max-age=86400";
    }        

    if(!editMode){
    let previousoddEvenVowelsConsonantsCookie=getCookie("FWP_Puzzle");
    previousoddEvenVowelsConsonantsCookie=previousoddEvenVowelsConsonantsCookie==""?"":previousoddEvenVowelsConsonantsCookie+"+";
    document.cookie="FWP_Puzzle="+previousoddEvenVowelsConsonantsCookie+"oddEvenVowelsConsonants"+oddEvenVowelsConsonantsMarks+"; max-age=86400";
    addListItem("oddEvenVowelsConsonants"+oddEvenVowelsConsonantsMarks);
    oddEvenVowelsConsonantsMarks++;
    }
}

function checkAllCorrect(){
    return textAreaCorrect7&&(firstcheckBoxesCorrect7||secondcheckBoxesCorrect7);
}