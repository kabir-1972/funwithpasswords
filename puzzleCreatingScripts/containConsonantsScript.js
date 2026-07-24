characterCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');
consonantCheckboxes = document.querySelectorAll('input[name="consonants"]');

 
let consonantList=document.querySelectorAll('#mark')[0];

var consonantsChosen;

editConsonantsPosToList();
updateParagraph();
reviewConsonantsToList();


var textAreaCorrect2,wordLengthCorrect2,consonantChosingCorrect2;
textAreaCorrect2=wordLengthCorrect2=consonantChosingCorrect2=true;

function containConsonants(){
        if(!checkAllCorrect()) return;
        let checkedConsonants="";
        for(let i=0;i<consonantCheckboxes.length;i++){
            if(consonantCheckboxes[i].checked){
            checkedConsonants+=i;
        if(i!=consonantCheckboxes.length-1)
            checkedConsonants+=',';}
        }
        if(checkedConsonants.endsWith(',')) checkedConsonants=checkedConsonants.slice(0,-1);
        
        const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':'1';
        const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
        const consonantPositions=document.querySelector('input[name="consonantsPos"]').value;
        if(editMode){
        document.cookie="containConsonants"+containConsonantsEditMarks+".consonantPositions="+encodeURIComponent(consonantPositions)+"; max-age=86400";
        document.cookie="containConsonants"+containConsonantsEditMarks+".checkedConsonants="+encodeURIComponent(checkedConsonants)+"; max-age=86400";
        document.cookie="containConsonants"+containConsonantsEditMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
        document.cookie="containConsonants"+containConsonantsEditMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";        
        }
        else{
        document.cookie="containConsonants"+containConsonantsMarks+".consonantPositions="+encodeURIComponent(consonantPositions)+"; max-age=86400";
        document.cookie="containConsonants"+containConsonantsMarks+".checkedConsonants="+encodeURIComponent(checkedConsonants)+"; max-age=86400";
        document.cookie="containConsonants"+containConsonantsMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
        document.cookie="containConsonants"+containConsonantsMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";        
        }

        if(!editMode){
        let previouscontainConsonantsCookie=getCookie("FWP_Puzzle");
        previouscontainConsonantsCookie=previouscontainConsonantsCookie==""?"":previouscontainConsonantsCookie+"+";
        document.cookie="FWP_Puzzle="+previouscontainConsonantsCookie+"containConsonants"+containConsonantsMarks+"; max-age=86400";
        addListItem("containConsonants"+containConsonantsMarks);
        containConsonantsMarks++;
    }
    }

if(document.querySelector('input[name="container"]')){
    characterCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            characterCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });

            updateConsonantListing();
        });
    });
}

if(document.querySelector('input[name="position"]')){
    positionCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', function() {
            positionCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        if(positionCheckboxes[0].checked)document.getElementById("positionOffset").innerHTML="starting from the beginning";
        else document.getElementById("positionOffset").innerHTML="starting from the end";
        });
    });
}


if(document.querySelector('input[name="consonants"]')){
    consonantCheckboxes.forEach((checkbox, i) => {
        checkbox.addEventListener('change', function() {
            if(consonantCheckboxes[i].checked)
                addConsonantsToList(i);
            else removeConsonantsFromList(i);
        
        });
    });
}

if(document.querySelector('input[name="consonantsPos"]')){
    document.querySelector('input[name="consonantsPos"]').addEventListener('input', function() {
                updateParagraph();
        });
}

function addConsonantsToList(i){
    let alreadyTaken=consonantList.innerHTML.replace(' and ', ',');
    let consonantListRough=alreadyTaken;
switch(i){
    case 0:if(!alreadyTaken.includes('b'))consonantListRough+=',b';consonantsChosen++;break;
    case 1:if(!alreadyTaken.includes('c'))consonantListRough+=',c';consonantsChosen++;break;
    case 2:if(!alreadyTaken.includes('d'))consonantListRough+=',d';consonantsChosen++;break;
    case 3:if(!alreadyTaken.includes('f'))consonantListRough+=',f';consonantsChosen++;break;
    case 4:if(!alreadyTaken.includes('g'))consonantListRough+=',g';consonantsChosen++;break;
    case 5:if(!alreadyTaken.includes('h'))consonantListRough+=',h';consonantsChosen++;break;
    case 6:if(!alreadyTaken.includes('j'))consonantListRough+=',j';consonantsChosen++;break;
    case 7:if(!alreadyTaken.includes('k'))consonantListRough+=',k';consonantsChosen++;break;
    case 8:if(!alreadyTaken.includes('l'))consonantListRough+=',l';consonantsChosen++;break;
    case 9:if(!alreadyTaken.includes('m'))consonantListRough+=',m';consonantsChosen++;break;
    case 10:if(!alreadyTaken.includes('n'))consonantListRough+=',n';consonantsChosen++;break;
    case 11:if(!alreadyTaken.includes('p'))consonantListRough+=',p';consonantsChosen++;break;
    case 12:if(!alreadyTaken.includes('q'))consonantListRough+=',q';consonantsChosen++;break;
    case 13:if(!alreadyTaken.includes('r'))consonantListRough+=',r';consonantsChosen++;break;
    case 14:if(!alreadyTaken.includes('s'))consonantListRough+=',s';consonantsChosen++;break;
    case 15:if(!alreadyTaken.includes('t'))consonantListRough+=',t';consonantsChosen++;break;
    case 16:if(!alreadyTaken.includes('v'))consonantListRough+=',v';consonantsChosen++;break;
    case 17:if(!alreadyTaken.includes('w'))consonantListRough+=',w';consonantsChosen++;break;
    case 18:if(!alreadyTaken.includes('x'))consonantListRough+=',x';consonantsChosen++;break;
    case 19:if(!alreadyTaken.includes('y'))consonantListRough+=',y';consonantsChosen++;break;   
    case 20:if(!alreadyTaken.includes('z'))consonantListRough+=',z';consonantsChosen++;break;
}

consonantListRough=consonantListRough.split(',');
consonantListRough=consonantListRough.map(item => item.trim());
consonantListRough=consonantListRough.sort().join(', ');

if(consonantListRough.startsWith(',')) consonantListRough=consonantListRough.slice(1);

consonantListRough=consonantListRough.replace(/,(?=[^,]*$)/, ' and ');
document.querySelectorAll('#mark')[0].innerHTML=consonantListRough;
updateConsonantListing();
}

function removeConsonantsFromList(i){
    let alreadyTaken=consonantList.innerHTML.replace(' and ', ',');
    alreadyTaken=alreadyTaken.split(',');
    alreadyTaken = alreadyTaken.map(item => item.trim());
    
switch(i){
    case 0:if(alreadyTaken.includes('b'))alreadyTaken=alreadyTaken.filter(item => item !=='b');consonantsChosen--;break;
    case 1:if(alreadyTaken.includes('c'))alreadyTaken=alreadyTaken.filter(item => item !=='c');consonantsChosen--;break;
    case 2:if(alreadyTaken.includes('d'))alreadyTaken=alreadyTaken.filter(item => item !=='d');consonantsChosen--;break;
    case 3:if(alreadyTaken.includes('f'))alreadyTaken=alreadyTaken.filter(item => item !=='f');consonantsChosen--;break;
    case 4:if(alreadyTaken.includes('g'))alreadyTaken=alreadyTaken.filter(item => item !=='g');consonantsChosen--;break;
    case 5:if(alreadyTaken.includes('h'))alreadyTaken=alreadyTaken.filter(item => item !=='h');consonantsChosen--;break;
    case 6:if(alreadyTaken.includes('j'))alreadyTaken=alreadyTaken.filter(item => item !=='j');consonantsChosen--;break;
    case 7:if(alreadyTaken.includes('k'))alreadyTaken=alreadyTaken.filter(item => item !=='k');consonantsChosen--;break;
    case 8:if(alreadyTaken.includes('l'))alreadyTaken=alreadyTaken.filter(item => item !=='l');consonantsChosen--;break;
    case 9:if(alreadyTaken.includes('m'))alreadyTaken=alreadyTaken.filter(item => item !=='m');consonantsChosen--;break;
    case 10:if(alreadyTaken.includes('n'))alreadyTaken=alreadyTaken.filter(item => item !=='n');consonantsChosen--;break;
    case 11:if(alreadyTaken.includes('p'))alreadyTaken=alreadyTaken.filter(item => item !=='p');consonantsChosen--;break;
    case 12:if(alreadyTaken.includes('q'))alreadyTaken=alreadyTaken.filter(item => item !=='q');consonantsChosen--;break;
    case 13:if(alreadyTaken.includes('r'))alreadyTaken=alreadyTaken.filter(item => item !=='r');consonantsChosen--;break;
    case 14:if(alreadyTaken.includes('s'))alreadyTaken=alreadyTaken.filter(item => item !=='s');consonantsChosen--;break;
    case 15:if(alreadyTaken.includes('t'))alreadyTaken=alreadyTaken.filter(item => item !=='t');consonantsChosen--;break;
    case 16:if(alreadyTaken.includes('v'))alreadyTaken=alreadyTaken.filter(item => item !=='v');consonantsChosen--;break;
    case 17:if(alreadyTaken.includes('w'))alreadyTaken=alreadyTaken.filter(item => item !=='w');consonantsChosen--;break;
    case 18:if(alreadyTaken.includes('x'))alreadyTaken=alreadyTaken.filter(item => item !=='x');consonantsChosen--;break;
    case 19:if(alreadyTaken.includes('y'))alreadyTaken=alreadyTaken.filter(item => item !=='y');consonantsChosen--;break;   
    case 20:if(alreadyTaken.includes('z'))alreadyTaken=alreadyTaken.filter(item => item !=='z');consonantsChosen--;break;
}

alreadyTaken=alreadyTaken.sort().join(', ');
alreadyTaken=alreadyTaken.replace(/,(?=[^,]*$)/, ' and ');
document.querySelectorAll('#mark')[0].innerHTML=alreadyTaken;
updateConsonantListing();
}
function updateParagraph(){
    let para=document.getElementById('positionsToConsider').value;
    if(para.startsWith(',')||para.endsWith(',')||para.length>50||para==""||para.match(/[^0-9,-]/)||para.includes('--')||para.includes(',,')){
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

function editConsonantsPosToList(){
    const checkedCount = Array.from(consonantCheckboxes).filter(checkbox => checkbox.checked).length;
    consonantsChosen=checkedCount;

    let consonantsPosValue = document.querySelector('input[name="consonantsPos"]').value;
    if(consonantsPosValue.endsWith(',')||consonantsPosValue.startsWith(',')||!(/^[0-9,-]*$/.test(consonantsPosValue))||consonantsPosValue.includes("--")||consonantsPosValue.includes(",,")){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        conditionListCorrect5=false;
    }
    else {
        conditionListCorrect5=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
    if(consonantsPosValue.includes(',')){
    consonantsPosValue=consonantsPosValue.split(',');
    if(checkedCount<consonantsPosValue.length){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        conditionListCorrect5=false;
    }
    else {
        conditionListCorrect5=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }

    consonantsPosValue=consonantsPosValue.filter(item => item !== '' && item != null && item !== undefined);
    consonantsPosValue = consonantsPosValue.map(input => input.replace('-', ' to '));
    consonantsPosValue = consonantsPosValue.map(input => {
        if(input==' to ') return " the whole password ";
        if(input.endsWith('to ')) return input+"the end";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions ";
        return input;

    });

    consonantsPosValue=consonantsPosValue.length==1?consonantsPosValue.join():consonantsPosValue.join(', ');
    consonantsPosValue=consonantsPosValue.replace(/,(?=[^,]*$)/, ' and ');
    document.querySelectorAll('#mark')[1].innerHTML=consonantsPosValue;    
}
}

function reviewConsonantsToList(){
    consonantCheckboxes.forEach((checkbox) => {
        if (checkbox.checked)  addConsonantsToList(checkbox);
         else removeConsonantsFromList(checkbox);  
    });
} 

function checkAllCorrect(){
    return textAreaCorrect2&&wordLengthCorrect2&&consonantChosingCorrect2;
}

function updateConsonantListing(){
    if(characterCheckboxes[1].checked){
        if(consonantsChosen==0){
            consonantChosingCorrect2=false;
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        }
        else{
            consonantChosingCorrect2=true;
            if(checkAllCorrect())
                document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        document.getElementById("canOrNot").innerHTML="need to contain the consonant(s)";
        }
    }
    else {
        if(consonantsChosen==0){
            document.getElementById("canOrNot").innerHTML="need to contain all the consonant(s)";
            consonantChosingCorrect2=true;
            if(checkAllCorrect())
                document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
        else if(consonantsChosen==21) document.getElementById("canOrNot").innerHTML="cannot contain any consonant(s)";
        else document.getElementById("canOrNot").innerHTML="need to contain any consonant(s) but";
    }
}