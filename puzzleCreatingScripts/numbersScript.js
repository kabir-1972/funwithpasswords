characterCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');


var numbersListCorrect12,textAreaCorrect12,wordCorrect12,wordCorrectLength12,paragraphCorrect12;
numbersListCorrect12=textAreaCorrect12=wordCorrect12=wordCorrectLength12=paragraphCorrect12=true;

function numbers(){
       const numbers=document.getElementById('charactersToConsider').value;
       const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':characterCheckboxes[1]=='1'?'1':characterCheckboxes[2]=='0'?'2':'3';
       const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
       const numberPositions=document.querySelector('input[name="numbersPos"]').value;
       if(editMode){ 
       document.cookie="numbers"+numbersEditMarks+".numberPositions="+encodeURIComponent(numberPositions)+"; max-age=86400";
       document.cookie="numbers"+numbersEditMarks+".numbers="+encodeURIComponent(numbers)+"; max-age=86400";
       document.cookie="numbers"+numbersEditMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
       document.cookie="numbers"+numbersEditMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";
       }
       else{
        document.cookie="numbers"+numbersMarks+".numberPositions="+encodeURIComponent(numberPositions)+"; max-age=86400";
        document.cookie="numbers"+numbersMarks+".numbers="+encodeURIComponent(numbers)+"; max-age=86400";
        document.cookie="numbers"+numbersMarks+".checkedCanOrNot="+encodeURIComponent(checkedCanOrNot)+"; max-age=86400";
        document.cookie="numbers"+numbersMarks+".checkedPositions="+encodeURIComponent(checkedPositions)+"; max-age=86400";
       }        

       if(!editMode){
       let previousnumbersCookie=getCookie("FWP_Puzzle");
       previousnumbersCookie=previousnumbersCookie==""?"":previousnumbersCookie+"+";
       document.cookie="FWP_Puzzle="+previousnumbersCookie+"numbers"+numbersMarks+"; max-age=86400";
       addListItem("numbers"+numbersMarks);
       numbersMarks++;
    }
}

function checkForUserInputs(){
       let positionValue=document.getElementById('positionsToConsider').value;
       let characterValue=document.getElementById('charactersToConsider').value;

       if(positionValue.endsWith(',')||characterValue.endsWith(',')||positionValue.split(',').length!=characterValue.split(',').length){
           document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
           wordCorrect12=false;
       }
       else if(positionValue.match(/^[0-9,-]+$/) == null||characterValue==""||characterValue.match(/^[0-9,-]+$/) == null){
           document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
           wordCorrect12=false;
       }
       else {
            wordCorrect12=true;
            if(checkAllCorrect())
           document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
       }
       console.log(wordCorrect12);
}

if(document.querySelector('#charactersToConsider')){
   document.getElementById('charactersToConsider').addEventListener('input',function(){
   const currentLength = document.getElementById('charactersToConsider').value.length;
   if(currentLength>50){
       document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
       wordCorrectLength12=false; 
    }
   else{
    wordCorrectLength12=true;
    if(checkAllCorrect()) 
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
   updateParagraph();
   checkForUserInputs();
})}


function updateParagraph(){
   textAreaCorrect12=true;
   let para=document.getElementById('charactersToConsider').value;
   para=para.split(',');
    for(let i=0;i<para.length;i++){
        if(!para[i].includes('-')){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        textAreaCorrect12=false;
    }
    }

   para=para.filter(item => item !== '' && item != null && item !== undefined);

   para = para.map(input => input.replace('-', ' to '));
   para = para.map(input => {
       if(input==' to ') return " any number";
       return input;

   });


   para=para.length==1?para.join():para.join(', ');
   para=para.replace(/,(?=[^,]*$)/, ' and ');
   document.querySelectorAll('#mark')[0].innerHTML=para;
   
   if(para.endsWith('to ')){
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    paragraphCorrect12=false;
   }
   else {
    paragraphCorrect12=true;
    if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
   }
  
}


if(document.querySelector('input[name="container"]')){
   characterCheckboxes.forEach(checkbox => {
       checkbox.addEventListener('change', function() {
           characterCheckboxes.forEach(cb => {
           if (cb !== this) {cb.checked = false;}
           if(cb == this){if(!cb.checked) cb.checked=true;}
           });
       if(characterCheckboxes[1].checked)document.getElementById("canOrNot").innerHTML="has to contain any numbers but not between";
       else if(characterCheckboxes[2].checked)document.getElementById("canOrNot").innerHTML="has to contain any numbers between";
       else if(characterCheckboxes[3].checked)document.getElementById("canOrNot").innerHTML="cannot contain any numbers between";
       else document.getElementById("canOrNot").innerHTML="has to contain all the number(s) between";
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
       if(positionCheckboxes[0].checked)document.getElementById("positionalText").innerHTML="starting from the beginning";
       else document.getElementById("positionalText").innerHTML="starting from the end";
       });
   });
}


if(document.querySelector('input[name="numbersPos"]')){
   document.querySelector('input[name="numbersPos"]').addEventListener('input', function() {
        editNumbersPosToList();
        checkForUserInputs();
       });
}


function editNumbersPosToList(){
   let numbersPosValue = document.querySelector('input[name="numbersPos"]').value;
   if(numbersPosValue.endsWith(',')||numbersPosValue.startsWith(',')){
       document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
       numbersListCorrect12=false;
       return;
   }
   else {numbersListCorrect12=true;
    if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;    
   }

   numbersPosValue=numbersPosValue.split(',');
   numbersPosValue=numbersPosValue.filter(item => item !== '' && item != null && item !== undefined);
   numbersPosValue = numbersPosValue.map(input => input.replace('-', ' to '));
   numbersPosValue = numbersPosValue.map(input => {
       if(input==' to ') return " the whole password ";
       if(input.startsWith("0 to")) return "at the beginning of your password";
       if(input.endsWith(" to 0")) return "at the end of your password";
       if(input.endsWith('to ')) return input+"the end";
       if(input.startsWith(' to')) return "last "+input.slice(3)+" positions ";
       return input;
   });

   numbersPosValue=numbersPosValue.length==1?numbersPosValue.join():numbersPosValue.join(', ');
   numbersPosValue=numbersPosValue.replace(/,(?=[^,]*$)/, ' and ');
   document.querySelectorAll('#mark')[1].innerHTML=numbersPosValue;    
}


function checkAllCorrect(){
    return wordCorrect12&&wordCorrectLength12&&textAreaCorrect12&&numbersListCorrect12&&paragraphCorrect12;
}

