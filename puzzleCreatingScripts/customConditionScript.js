checkboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');

var textAreaCorrect1,wordLengthCorrect1,textAreaLengthCorrect1;
textAreaCorrect1=wordLengthCorrect1=textAreaLengthCorrect1=true;

updateParagraph();
document.getElementById('secondLine').innerHTML=document.getElementsByClassName('CustomConditionTextArea')[0].value;
if(checkboxes[0].checked)document.getElementById("canOrNot").innerHTML="cannot";
else document.getElementById("canOrNot").innerHTML="needs to";

function customCondition(){
        if(!checkAllCorrect()) return;
        let wordToConsider=document.getElementById('wordToConsider').value;
        let theRange=document.getElementById('theRange').value;
        let checks=checkboxes[0].checked?"0":"1";
        let positionChecks=positionCheckboxes[0].checked?"0":"1";
        if(editMode){
        document.cookie="customCondition"+customConditionEditMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
        document.cookie="customCondition"+customConditionEditMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
        document.cookie="customCondition"+customConditionEditMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
        document.cookie="customCondition"+customConditionEditMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
        document.cookie="customCondition"+customConditionEditMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";
        }
        else{
            document.cookie="customCondition"+customConditionMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
            document.cookie="customCondition"+customConditionMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
            document.cookie="customCondition"+customConditionMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
            document.cookie="customCondition"+customConditionMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
            document.cookie="customCondition"+customConditionMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";        
        }
        if(!editMode){
        let previousCustomConditionCookie=getCookie("FWP_Puzzle");
        previousCustomConditionCookie=previousCustomConditionCookie==""?"":previousCustomConditionCookie+"+";
        document.cookie="FWP_Puzzle="+previousCustomConditionCookie+"customCondition"+customConditionMarks+"; max-age=86400";
        addListItem("customCondition"+customConditionMarks);
        customConditionMarks++;
    }
}
if (document.querySelector('#theRange')) {   
    document.getElementById("theRange").addEventListener('input',function(){
    updateParagraph();
    })
}

function updateParagraph(){
    let para=document.getElementById('theRange').value;
    if(para.startsWith(',')||para.endsWith(',')||para.length>50||para==""||para.match(/[^0-9,-]/)||para.includes('--')||para.includes(',,')){
         document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
         textAreaCorrect1=false;
        }
    else{
        textAreaCorrect1=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }    
     
    para=para.split(',');
    para=para.filter(item => item !== '' && item != null && item !== undefined);
    let hyphens=0;
    for(let i=0;i<para.length;i++)
        if(para[i]=='-') hyphens++;
    para = para.map(input => input.replace('-', ' to '));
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
        document.getElementById('position').innerHTML="";
        if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
            document.getElementById('withinThePosition').innerHTML="";
    }
    else {
        document.getElementById("position").innerHTML=positionCheckboxes[0].checked?"counted from the beginning of the word":"counted from the end of the word";
        document.getElementById('withinThePosition').innerHTML="within the position";
    }

}
        if (document.querySelector('.CustomConditionTextArea')) { 
        document.getElementsByClassName('CustomConditionTextArea')[0].addEventListener('input', function() {
        const currentLength = document.getElementsByClassName('CustomConditionTextArea')[0].value.length;
        wordCount.textContent = currentLength + '/' + 450;
        let descriptionText=document.getElementsByClassName('CustomConditionTextArea')[0].value;
        descriptionText=descriptionText.replaceAll('\n','<br>');
        document.getElementById('secondLine').innerHTML=descriptionText;
        if(currentLength>450){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
            textAreaLengthCorrect1=false;
        }
        else {
            textAreaLengthCorrect1=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
});
}
    if(document.querySelector('#wordToConsider')){
    document.getElementById('wordToConsider').addEventListener('input',function(){
    const currentLength = document.getElementById('wordToConsider').value.length;
    if(currentLength>50){
        wordLengthCorrect1=false;
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    
    }
    else {
        wordLengthCorrect1=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }
})}

if(document.querySelector('input[name="container"]')){
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
        checkboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
        if(checkboxes[0].checked)document.getElementById("canOrNot").innerHTML="cannot";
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

        if(document.getElementById('theRange').value.trim()=="-") {document.getElementById("position").innerHTML=""; return;}  
        if(positionCheckboxes[0].checked)document.getElementById("position").innerHTML="counted from the beginning of the word";
        else document.getElementById("position").innerHTML="counted from the end of the word";
        });
    });
}

function checkAllCorrect(){
    return textAreaCorrect1&&textAreaLengthCorrect1&&wordLengthCorrect1;
}