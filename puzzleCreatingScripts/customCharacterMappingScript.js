positionCheckboxes=document.querySelectorAll('input[name="position"]');

document.getElementById('firstLine').innerHTML=document.getElementsByClassName('customCharacterMappingTextArea')[0].value.split(/\r?\n/)[1];
updateParagraph();

var userInputCorrect3,positionsLengthCorrect3,userInputLengthCorrect3,charactersLengthCorrect3;
userInputCorrect3=positionsLengthCorrect3=userInputLengthCorrect3=charactersLengthCorrect3=true;

function customCharacterMapping(){
        if(!checkAllCorrect()) return;
        let charactersToConsider=document.getElementById('charactersToConsider').value;
        let positionsToConsider=document.getElementById('positionsToConsider').value;
        let description=document.getElementsByClassName('customCharacterMappingTextArea')[0].value;
        const paragraphs = description.split(/\r?\n/);
        let positionOffset=positionCheckboxes[0].checked?'0':'1';

        if(editMode){
        document.cookie="customCharacterMapping"+customCharacterMappingEditMarks+".charactersToConsider="+encodeURIComponent(charactersToConsider)+"; max-age=86400";
        document.cookie="customCharacterMapping"+customCharacterMappingEditMarks+".positionsToConsider="+encodeURIComponent(positionsToConsider)+"; max-age=86400";
        let conditionParagraph="";
        
        for(let i=0;i<paragraphs.length-1;i++){
            conditionParagraph+=paragraphs[i];
        if(i!=paragraphs.length-2)
            conditionParagraph+="<br>";
            
        }
        
        document.cookie="customCharacterMapping"+customCharacterMappingEditMarks+".description="+encodeURIComponent(paragraphs[paragraphs.length-1])+"; max-age=86400";
        document.cookie="customCharacterMapping"+customCharacterMappingEditMarks+".conditionImposed="+encodeURIComponent(conditionParagraphs)+"; max-age=86400";
        document.cookie="customCharacterMapping"+customCharacterMappingEditMarks+".positionChecks="+encodeURIComponent(positionOffset)+"; max-age=86400";
        showEditCompletePrompt();    
    }
        else{
            
            for(let i=0;i<paragraphs.length-1;i++){
                conditionParagraphs+=paragraphs[i];
            if(i!=paragraphs.length-2)
                conditionParagraph+="<br>";
            }
            
            document.cookie="customCharacterMapping"+customCharacterMappingMarks+".charactersToConsider="+encodeURIComponent(charactersToConsider)+"; max-age=86400";
            document.cookie="customCharacterMapping"+customCharacterMappingMarks+".positionsToConsider="+encodeURIComponent(positionsToConsider)+"; max-age=86400";
            document.cookie="customCharacterMapping"+customCharacterMappingMarks+".description="+encodeURIComponent(paragraphs[paragraphs.length-1])+"; max-age=86400";
            document.cookie="customCharacterMapping"+customCharacterMappingMarks+".conditionImposed="+encodeURIComponent(conditionParagraphs)+"; max-age=86400";
            document.cookie="customCharacterMapping"+customCharacterMappingMarks+".positionChecks="+encodeURIComponent(positionOffset)+"; max-age=86400";        
        }
        if(!editMode){
        let previouscustomCharacterMappingCookie=getCookie("FWP_Puzzle");
        previouscustomCharacterMappingCookie=previouscustomCharacterMappingCookie==""?"":previouscustomCharacterMappingCookie+"+";
        document.cookie="FWP_Puzzle="+previouscustomCharacterMappingCookie+"customCharacterMapping"+customCharacterMappingMarks+"; max-age=86400";
        addListItem("customCharacterMapping"+customCharacterMappingMarks);
        customCharacterMappingMarks++;
    }
}

        if (document.querySelector('#positionsToConsider')&&document.querySelector('#charactersToConsider')) {
        document.getElementById('positionsToConsider').addEventListener('input', function() {checkForUserInputs();});
        document.getElementById('charactersToConsider').addEventListener('input', function() {checkForUserInputs();});
    }


function checkForUserInputs(){
        let positionValue=document.getElementById('positionsToConsider').value;
        let characterValue=document.getElementById('charactersToConsider').value;

        if(positionValue.endsWith(',')||characterValue.endsWith(',')){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        userInputCorrect3=false;
        }
        else if(positionValue.match(/^[0-9,-]+$/) == null||characterValue==""){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
            userInputCorrect3=false;
        }
        else if(positionValue.split(',').length!=characterValue.split(',').length){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
            userInputCorrect3=false;
        }
        else {
            userInputCorrect3=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
}

        if (document.querySelector('.customCharacterMappingTextArea')) { 
        document.getElementsByClassName('customCharacterMappingTextArea')[0].addEventListener('input', function() {
        const currentLength = document.getElementsByClassName('customCharacterMappingTextArea')[0].value.length;
        wordCount.textContent = currentLength + '/' + 600;
        if(currentLength>600){
            userInputLengthCorrect3=false;
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        return;
        }
        else {
            userInputLengthCorrect3=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
        updateParagraph();
        
});
}

function updateParagraph(){
    let theText=document.getElementsByClassName('customCharacterMappingTextArea')[0].value;
    const paragraphs = theText.split(/\r?\n/);
    let conditionParagraph="";
    
    for(let i=0;i<paragraphs.length-1;i++){
        conditionParagraph+=paragraphs[i];
        if(i!=paragraphs.length-2)
            conditionParagraph+="<br>";
    }
    
        document.getElementById('secondLine').innerHTML=conditionParagraph;
        const backticks = [];
        let lastParagraphIndex=paragraphs.length-1;
        for (let i = 0; i < paragraphs[lastParagraphIndex].length; i++) 
        if (paragraphs[1][i] === '`') 
            backticks.push(i);
        
        for(let i=0;i<backticks.length;i++){
            if(i%2==0)
                paragraphs[lastParagraphIndex]=paragraphs[lastParagraphIndex].replace('`',"<span id='mark'>");
            else paragraphs[lastParagraphIndex]=paragraphs[lastParagraphIndex].replace('`',"</span>");
        }
        document.getElementById('firstLine').innerHTML=paragraphs[lastParagraphIndex];
}

if(document.querySelector('#charactersToConsider')){
    document.getElementById('charactersToConsider').addEventListener('input',function(){
        console.log(5);
    const currentLength = document.getElementById('charactersToConsider').value.length;
    if(currentLength>50){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        charactersLengthCorrect3=false;
    return;
    }
    else {
        charactersLengthCorrect3=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;}
})}

if(document.querySelector('#positionsToConsider')){
    document.getElementById('positionsToConsider').addEventListener('input',function(){
    const currentLength = document.getElementById('positionsToConsider').value.length;
    if(currentLength>50){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        positionsLengthCorrect3=false;
    return;
    }
    else {
        positionsLengthCorrect3=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;

    }
})}

function insertCharacter(str, char, position) {
    if (position < 0 || position > str.length) 
        return str;
    return str.slice(0, position) + char + str.slice(position);
}

function checkAllCorrect(){
    return userInputCorrect3&&positionsLengthCorrect3&&userInputLengthCorrect3&&charactersLengthCorrect3;
}