conditionCheckboxes = document.querySelectorAll('input[name="condition"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');

var conditionCorrect6,positionCorrect6,positionValueCorrect6;
conditionCorrect6=positionValueCorrect6=positionCorrect6=true;

updateParagraph();
changeInConditionCheckboxes();

if(positionCheckboxes[1].checked)document.getElementById("positionOffset").innerHTML="starting from the beginning"; 
else document.getElementById("positionOffset").innerHTML="starting from the end";


function vowelsMoreThanConsonants(){
        if(!checkAllCorrect()) return;
        const checkedCondition = (()=>{
            for(let i=0;i<conditionCheckboxes.length;i++){
                if(conditionCheckboxes[i].checked==true)
                    return i;}
                return '0';
        })();
        const position = (()=>{
            for(let i=0;i<positionCheckboxes.length;i++){
                if(positionCheckboxes[i].checked==true)
                    return i;}
                return '0';
        })();
        const difference=document.querySelector('input[type="number"]').value;
        const conditionPositions=document.querySelector('input[name="range"]').value;

        if(editMode){
        document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsEditMarks+".conditionPositions="+encodeURIComponent(conditionPositions)+"; max-age=86400";
        document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsEditMarks+".difference="+encodeURIComponent(difference)+"; max-age=86400";
        document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsEditMarks+".checkedCondition="+encodeURIComponent(checkedCondition)+"; max-age=86400";
        document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsEditMarks+".position="+encodeURIComponent(position)+"; max-age=86400";        
        }
        else{
            document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsMarks+".conditionPositions="+encodeURIComponent(conditionPositions)+"; max-age=86400";
            document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsMarks+".difference="+encodeURIComponent(difference)+"; max-age=86400";
            document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsMarks+".checkedCondition="+encodeURIComponent(checkedCondition)+"; max-age=86400";
            document.cookie="vowelsMoreThanConsonants"+vowelsMoreThanConsonantsMarks+".position="+encodeURIComponent(position)+"; max-age=86400";               
        }

        if(!editMode){
        let previousvowelsMoreThanConsonantsCookie=getCookie("FWP_Puzzle");
        previousvowelsMoreThanConsonantsCookie=previousvowelsMoreThanConsonantsCookie==""?"":previousvowelsMoreThanConsonantsCookie+"+";
        document.cookie="FWP_Puzzle="+previousvowelsMoreThanConsonantsCookie+"vowelsMoreThanConsonants"+vowelsMoreThanConsonantsMarks+"; max-age=86400";
        addListItem("vowelsMoreThanConsonants"+vowelsMoreThanConsonantsMarks);
        vowelsMoreThanConsonantsMarks++;}

}

if(document.querySelector('input[name="condition"]')){
    conditionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            changeInConditionCheckboxes();
        });
    });
}

if(document.querySelector('input[type="number"]')){
    document.querySelector('input[type="number"]').addEventListener('input',()=>{
        let difference=document.querySelector('input[type="number"]').value;
        if(difference.includes('.')||difference.endsWith('-')||difference=='--'||difference=='-'||difference.length==0||difference.toString().length>50){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        conditionCorrect6=false;
        }
        else {
            conditionCorrect6=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
        document.querySelectorAll('#mark')[0].innerHTML=difference;
        }) 
}


if(document.querySelector('input[name="range"]')){
    document.querySelector('input[name="range"]').addEventListener('input',()=>{
    updateParagraph();
    }) 
}

if(document.querySelector('input[name="position"]')){
    positionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            positionCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        if(positionCheckboxes[1].checked)document.getElementById("positionOffset").innerHTML="starting from the beginning"; 
        else document.getElementById("positionOffset").innerHTML="starting from the end";
        });
    });
}

function checkAllCorrect(){
    return conditionCorrect6&&positionCorrect6&&positionValueCorrect6;
}

function updateParagraph(){

    let positionValue=document.querySelector('input[name="range"]').value;
    if(positionValue.startsWith(',')||positionValue.endsWith(',')||positionValue.match(/^[0-9,-]+$/)==null||positionValue.includes(',,')||positionValue.includes('--')){
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    positionCorrect6=false;
    }
    else {
        positionCorrect6=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
    positionValue=positionValue.split(',');
    let hyphens=positionValue.length;
    for(let i=0;i<positionValue.length;i++){
        if(!positionValue[i].includes('-')){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
            positionValueCorrect6=false;
        }
        else{
            positionValueCorrect6=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
    }
    positionValue = positionValue.map(input => input.replace('-', ' to '));
    positionValue = positionValue.map(input => {
        if(input==' to ') return "as a whole";
        if(input.startsWith("0 to")) return "at the beginning";
        if(input.endsWith(" to 0")) return "at the end";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions";
        if(input.endsWith('to ')) return input+" the end";
        return input;
    });
    let para=positionValue.length==1?positionValue.join():positionValue.join(', ');
    para=para.replace(/,(?=[^,]*$)/, ' and ');
    document.querySelectorAll('#mark')[1].innerHTML=para;

    if(para==="as a whole"||para.includes("at the end")||para.includes("at the beginning")){
        if(hyphens==1) document.getElementById('positionOffset').innerHTML="";
        else document.getElementById('positionOffset').innerHTML=positionCheckboxes[0].checked?"starting from the beginning":"starting from the end";
        if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
            document.getElementById('withinThePosition').innerHTML="";
    }
    else {
        document.getElementById('positionOffset').innerHTML=positionCheckboxes[0].checked?"starting from the beginning":"starting from the end";
        document.getElementById('withinThePosition').innerHTML="within the position";
    }
}

function changeInConditionCheckboxes(){
    conditionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            conditionCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        })});
        document.querySelectorAll('#mark')[1].style.display='inline';
        document.querySelectorAll('#mark')[0].style.display='inline';
    if(conditionCheckboxes[1].checked)document.getElementById("canOrNot").innerHTML="more Vowels than Consonants";
    else if(conditionCheckboxes[2].checked){
        document.getElementById("canOrNot").innerHTML="equal number of Vowels and Consonants";
        document.querySelectorAll('#mark')[0].style.display='none';
    }
    else document.getElementById("canOrNot").innerHTML="more Consonants than Vowels";
}