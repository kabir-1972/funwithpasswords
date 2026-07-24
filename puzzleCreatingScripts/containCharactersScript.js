var textAreaCorrect2,wordLengthCorrect2;
textAreaCorrect2=wordLengthCorrect2=true;

containerCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');

if(containerCheckboxes[1].checked)document.getElementById("canOrNot").innerHTML="cannot";
else document.getElementById("canOrNot").innerHTML="needs to";
if(positionCheckboxes[0].checked)document.getElementById("positionOffset").innerHTML="counted from the beginning of";
else document.getElementById("positionOffset").innerHTML="counted from the end of";

updateParagraph();

function containCharacters(){
        if(!checkAllCorrect()) return;
        
        let charactersToConsider=document.getElementById('charactersToConsider').value;
        let positionsToConsider=document.getElementById('positionsToConsider').value;
        let containChecks=containerCheckboxes[0].checked?"0":"1";
        let positionChecks=positionCheckboxes[0].checked?"0":"1";
 
        if(editMode){
            document.cookie="containCharacters"+containCharactersEditMarks+".charactersToConsider="+encodeURIComponent(charactersToConsider)+"; max-age=86400";
            document.cookie="containCharacters"+containCharactersEditMarks+".positionsToConsider="+encodeURIComponent(positionsToConsider)+"; max-age=86400";
            document.cookie="containCharacters"+containCharactersEditMarks+".containChecks="+encodeURIComponent(containChecks)+"; max-age=86400";
            document.cookie="containCharacters"+containCharactersEditMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";      
        }
        else{
        document.cookie="containCharacters"+containCharactersMarks+".charactersToConsider="+encodeURIComponent(charactersToConsider)+"; max-age=86400";
        document.cookie="containCharacters"+containCharactersMarks+".positionsToConsider="+encodeURIComponent(positionsToConsider)+"; max-age=86400";
        document.cookie="containCharacters"+containCharactersMarks+".containChecks="+encodeURIComponent(containChecks)+"; max-age=86400";
        document.cookie="containCharacters"+containCharactersMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";
        }
        if(!editMode){
        let previouscontainCharactersCookie=getCookie("FWP_Puzzle");
        previouscontainCharactersCookie=previouscontainCharactersCookie==""?"":previouscontainCharactersCookie+"+";
        document.cookie="FWP_Puzzle="+previouscontainCharactersCookie+"containCharacters"+containCharactersMarks+"; max-age=86400";
        addListItem("containCharacters"+containCharactersMarks);
        containCharactersMarks++;}
}

if (document.querySelector('#positionsToConsider')) 
    document.querySelector('#positionsToConsider').addEventListener('input',updateParagraph);   
   
if(document.querySelector('#charactersToConsider')){
    document.getElementById('charactersToConsider').addEventListener('input',function(){
    let characterPos=document.getElementById('charactersToConsider').value;
    document.getElementsByClassName('promptMark')[0].innerHTML=characterPos;
    const currentLength = characterPos.length;
    if(currentLength>50){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        wordLengthCorrect2=false;
    }
    
    else{
        wordLengthCorrect2=true;
        if(checkAllCorrect()) 
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;}
})}


if(document.querySelector('input[name="container"]')){
    containerCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        containerCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        if(containerCheckboxes[0].checked)document.getElementById("canOrNot").innerHTML="cannot";
        else document.getElementById("canOrNot").innerHTML="needs to";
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
        if(positionCheckboxes[0].checked)document.getElementById("positionOffset").innerHTML="starting from the beginning";
        else document.getElementById("positionOffset").innerHTML="starting from the end";
        });
    });
}

function updateParagraph(){
    let para=document.getElementById('positionsToConsider').value;
    if(para.startsWith(',')||para.endsWith(',')||para.length>50||para==""||para.match(/[^0-9,-]/)||para.includes('--')||para.includes(',,')){
         document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
         textAreaCorrect2=false;
    }
    else{
        textAreaCorrect2=true;
        if(checkAllCorrect()) document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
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

function checkAllCorrect(){
    return textAreaCorrect2&&wordLengthCorrect2;
}