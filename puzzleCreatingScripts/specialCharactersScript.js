characterCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');
updateParagraph();

var textAreaCorrect13,characterCorrect13,characterCorrect13,specialCharactersPosCorrect13;
textAreaCorrect13=characterCorrect13=characterCorrect13=specialCharactersPosCorrect13=true;


function specialCharacters(){
    if(!checkAllCorrect()) return;
       const specialCharacters=document.getElementById('charactersToConsider').value; 
       const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':'1';
       const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
       const numberPositions=document.querySelector('input[name="specialCharactersPos"]').value;

       if(editMode){
       document.cookie="specialCharacters"+specialCharactersEditMarks+".spCharactersPositions="+encodeURIComponent(numberPositions)+"; max-age=86400";
       document.cookie="specialCharacters"+specialCharactersEditMarks+".specialCharacters="+encodeURIComponent(specialCharacters)+"; max-age=86400";
       document.cookie="specialCharacters"+specialCharactersEditMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
       document.cookie="specialCharacters"+specialCharactersEditMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";}
       
       else{
        document.cookie="specialCharacters"+specialCharactersMarks+".spCharactersPositions="+encodeURIComponent(numberPositions)+"; max-age=86400";
        document.cookie="specialCharacters"+specialCharactersMarks+".specialCharacters="+encodeURIComponent(specialCharacters)+"; max-age=86400";
        document.cookie="specialCharacters"+specialCharactersMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
        document.cookie="specialCharacters"+specialCharactersMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";  
       }        
       
       if(!editMode){
       let previousspecialCharactersCookie=getCookie("FWP_Puzzle");
       previousspecialCharactersCookie=previousspecialCharactersCookie==""?"":previousspecialCharactersCookie+"+";
       document.cookie="FWP_Puzzle="+previousspecialCharactersCookie+"specialCharacters"+specialCharactersMarks+"; max-age=86400";
       addListItem("specialCharacters"+specialCharactersMarks);
       specialCharactersMarks++;}
}

function checkForUserInputs(){
       let positionValue=document.getElementById('positionsToConsider').value;
       let characterValue=document.getElementById('charactersToConsider').value;
       
       if(positionValue.endsWith(',')||characterValue.endsWith(',')){
           document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
       textAreaCorrect13=false;
       }
       else if(positionValue.match(/^[0-9,-]+$/) == null||characterValue==""||characterValue.match(/^(comma|0|1|[,`~!@#$%^&*()_+\-=\[\]{};':"\\|.<>\/?])*$/) == null){
           document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
           textAreaCorrect13=false;
       
       }
       else if(positionValue.split(',').length!=characterValue.split(',').length){
           document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
           textAreaCorrect13=false;
       }
       else {
        textAreaCorrect13=true;
        if(checkAllCorrect())
           document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
       }
}

if(document.querySelector('#charactersToConsider')){
   document.getElementById('charactersToConsider').addEventListener('input',function(){
   const currentLength = document.getElementById('charactersToConsider').value.length;
   if(currentLength>50){
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    characterCorrect13=false;
    }
   else {
    characterCorrect13=true;
    if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
   updateParagraph();
   checkForUserInputs();
})}


function updateParagraph(){
   let chars=document.getElementById('charactersToConsider').value;
   chars=chars.split(',');
   chars=chars.filter(item => item !== '' && item != null && item !== undefined);
   chars = chars.map(input => {
       if(input=='0') return " all special characters";
       if(input=='1') return " any special characters";
       return input;

   });
   if(chars=="") {specialCharactersListCorrect13=false;
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    }
    else{
        specialCharactersListCorrect13=false;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;  
    }
   chars=chars.length==1?chars.join():chars.join(', ');
   chars=chars.replace(/,(?=[^,]*$)/, ' and ');
   chars=chars.replace('comma',' ,');
   document.querySelectorAll('#mark')[0].innerHTML=chars;
}


if(document.querySelector('input[name="container"]')){
   characterCheckboxes.forEach(checkbox => {
       checkbox.addEventListener('change', function() {
           characterCheckboxes.forEach(cb => {
           if (cb !== this) {cb.checked = false;}
           if(cb == this){if(!cb.checked) cb.checked=true;}
           });
       if(characterCheckboxes[0].checked)document.getElementById("canOrNot").innerHTML="need to contain all the Special Characters but";
       else document.getElementById("canOrNot").innerHTML="has to contain the Special Character(s)";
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


if(document.querySelector('input[name="specialCharactersPos"]')){
   document.querySelector('input[name="specialCharactersPos"]').addEventListener('input', function() {
        editNumbersPosToList();
        checkForUserInputs();
       });
}


function editNumbersPosToList(){
   let specialCharactersPosValue = document.querySelector('input[name="specialCharactersPos"]').value;
   if(specialCharactersPosValue.endsWith(',')||specialCharactersPosValue.startsWith(',')||specialCharactersPosValue.includes(',,')||specialCharactersPosValue.includes('--')){
       document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
       specialCharactersPosCorrect13=false;
       return;
   }
   else {
    specialCharactersPosCorrect13=true;
    if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }

   specialCharactersPosValue=specialCharactersPosValue.split(',');
   specialCharactersPosValue=specialCharactersPosValue.filter(item => item !== '' && item != null && item !== undefined);
   specialCharactersPosValue = specialCharactersPosValue.map(input => input.replace('-', ' to '));
   specialCharactersPosValue = specialCharactersPosValue.map(input => {
       if(input==' to ') return "as a whole";
       if(input.startsWith("0 to")) return "at the beginning";
       if(input.endsWith(" to 0")) return "at the end";
       if(input.endsWith('to ')) return input+"the end";
       if(input.startsWith(' to')) return "last "+input.slice(3)+" positions ";
       return input;

   });

   let para=specialCharactersPosValue.join(', ');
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
    return textAreaCorrect13&&characterCorrect13&&specialCharactersPosCorrect13;
}


