
var conditionMismatchFound=false;

checkTitle();
checkDescription();

document.querySelector('input[name="tags"]').addEventListener('input',()=>{
tagInput=document.querySelector('input[name="tags"]');


if(tagInput.value=="") {
    designTagData("");
    if(choosenTags.length!=0){
        document.querySelector('input[name="tags"]').removeAttribute('placeholder');
        tagInput.style.minWidth = 'auto';
    }
    
    else{
      document.querySelector('input[name="tags"]').setAttribute('placeholder',"English Grammar, Mathematics, Science etc.");  
      tagInput.style.minWidth = '97.5%';
    }   
    return;
} 
 if(choosenTags.length!=0){
    document.querySelector('input[name="tags"]').removeAttribute('placeholder');
    tagInput.style.minWidth = 'auto';
    document.querySelector('.instructions').style.display='none';
  }

 else{
  document.querySelector('input[name="tags"]').setAttribute('placeholder',"English Grammar, Mathematics, Science etc.");  
  tagInput.style.minWidth = '97.5%';
  if(document.querySelector('.instructions')) document.querySelector('.instructions').style.display='block';
 }     
 if(tagInput.value.length>previousTagInputs.length)
    tagInput.style.width=(parseFloat(tagInput.style.width) || 0)+10+'px';
 else if(tagInput.value.length<previousTagInputs.length)tagInput.style.width=(parseFloat(tagInput.style.width) || 0)-10+'px';


 tagInput=tagInput.value;
 previousTagInputs=tagInput;

document.getElementsByClassName('tagsDiv')[0].innerHTML="";
document.getElementsByClassName('tagsDiv')[0].classList.add('spinner');


 var xhr = new XMLHttpRequest();
 xhr.open('POST', 'fetchTagData.php', true);
 xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
 
 xhr.onreadystatechange = function () {
     if (xhr.readyState == 4 && xhr.status == 200) {   
        document.getElementsByClassName('tagsDiv')[0].classList.remove('spinner');
        designTagData(this.responseText);
    }
 };
 xhr.send("tagInput="+tagInput);
})


function designTagData(text){
    const parentDiv = document.getElementsByClassName('tagsDiv')[0];
    if(text==""){
    parentDiv.style.display="none";
    return;
    }

    else parentDiv.style.display='flex';
    parentDiv.innerHTML="";
    
    let queryString;

    if(text.trim()=="No matching records found."){
    queryString='<div class="tagInfo" style="width:auto"><div class="tag">'+text+'</div></div>';
    parentDiv.innerHTML+=queryString;
    return;
    }
    text=text.slice(0,-1);
    text=text.split('|');
    document.getElementsByClassName('lowermiddleSection')[0].style.overflowX='visible';

    parentDiv.innerHTML+="<h3>Total <span id='number'>"+text.length/3+"</span> matches found<hr></h3>";
    for(let i=0;i<text.length;i=i+3){
        if(choosenTags.includes(text[i])) continue;
    queryString='<div class="tagInfo"><div class="tagTitle"><div class="tagName"><a href="tags.php#'+text[i]+'" target="_blank"><div class="tag">'+text[i]+'</div></a></div><div class="tagUsage"><span id="number">'+text[i+2]+'</span> puzzles</div></div><p>'+text[i+1]+'</p></div>';
    parentDiv.innerHTML+=queryString;
    }
    activeHandlerForTags();
}

function activeHandlerForTags(){
if(document.getElementsByClassName('tagInfo')[0]){
    const tagElements = document.querySelectorAll('.tagInfo');
    tagElements.forEach(function (element) {
    element.addEventListener('click', function () {
    const tagChosen = element.querySelector('.tag').textContent;
    choosenTags.push(tagChosen);
    const tagInput=document.querySelector('input[name="tags"]');
    tagInput.style.minWidth = 'auto';
    tagInput.removeAttribute('placeholder');
    tagInput.value = '';
    const divElement = document.createElement('span');

    divElement.classList.add('tag');
    divElement.textContent=tagChosen;
    const buttonElement = document.createElement('button');
    buttonElement.classList.add(tagChosen);
    buttonElement.innerHTML="&times;";
    divElement.appendChild(buttonElement);
    document.getElementsByClassName('inputDiv')[0].insertBefore(divElement,document.querySelector("input[name='tags']"));
    document.getElementsByClassName('tagsDiv')[0].style.display='none';
    document.querySelector('.instructions').style.display='none';
    activateCrossButtons(); 
  });
});

}
}

document.getElementsByClassName('inputDiv')[0].addEventListener('click',()=>{
    document.querySelector('input[name="tags"]').focus();
})

function activateCrossButtons(){
    const tagElements=document.querySelectorAll('span.tag');
    tagElements.forEach(function (tag) {
   
    const button= tag.querySelector('button');
    button.addEventListener('click',()=>{
        removeTagsFromList(button.className);
    })
    });
}

function removeTagsFromList(tag){
    const tagElements=document.querySelectorAll('span.tag');
    const targettedTag=(()=>{
        for(let i=0;i<tagElements.length;i++){
            if(tagElements[i].textContent.slice(0,-1).trim()===tag)
                return tagElements[i];}
        return "";    
    })();
    if(targettedTag!="") {
        targettedTag.remove();
        choosenTags = choosenTags.filter(item => item !== tag);
    }
    if(choosenTags.length==0){
        let tagInput=document.querySelector('input[name="tags"]');
        tagInput.setAttribute('placeholder',"English Grammar, Mathematics, Science etc.");  
        tagInput.style.minWidth = '97.5%';
        document.querySelector('.instructions').style.display='block';

    }
}

 title=document.querySelector('input[name="title"]');
title.addEventListener('input',checkTitle);

 description=document.querySelector('#DescriptionTextarea');
description.addEventListener('input',checkDescription);

 attributionElement=document.querySelector('#AttributionTextarea');
attributionElement.addEventListener('input',checkAttribution);


function checkTitle(){
    let theTitle=document.querySelector('input[name="title"]').value;
    let element=document.querySelector('.instructionPanel');
    let theDescrip=document.getElementById('DescriptionTextarea').value;

    if((theTitle.length<7||theTitle.length>50)||(theDescrip.length>450||theDescrip.length<35)){
    
    if(theTitle.length<7||theTitle.length>50){
    element.style.display='block';
    element.textContent=theTitle.length<7?"Title too small.":"Title too large.";   
    element.classList.add('vibrate');
    setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);
    }
    else element.style.display='none';
    document.getElementsByClassName('submitBtn')[0].disabled=true;
    }
    else{
    element.style.display='none';
    document.getElementsByClassName('submitBtn')[0].disabled=false;
    }
}

function checkDescription(){
    let theDescrip=document.getElementById('DescriptionTextarea').value;
    let theTitle=document.querySelector('input[name="title"]').value;
    let requiredElement=document.querySelector('#textAreaDescription');
    theDescrip=theDescrip.replaceAll('\n','<br>');
    if(theDescrip.length<35){
        requiredElement.style.float='right';
        requiredElement.innerHTML='<span id="number">'+theDescrip.length+"</span> characters to go";
        document.getElementsByClassName('submitBtn')[0].disabled=true;
    }
    else if(theDescrip.length<450){
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+theDescrip.length+"/450</span>";
        if(theTitle.length<7||theTitle.length>50)
        document.getElementsByClassName('submitBtn')[0].disabled=true;
        else document.getElementsByClassName('submitBtn')[0].disabled=false;
    }
    else if((theTitle.length<7||theTitle.length>50)||(theDescrip.length>450||theDescrip.length<35)){
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600;color:red">'+theDescrip.length+"/450</span>";
        requiredElement.classList.add('vibrate');
        setTimeout(() => {
            requiredElement.classList.remove('vibrate');
        }, 500);
        document.getElementsByClassName('submitBtn')[0].disabled=true;
    }
    else{
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+theDescrip.length+"/450</span>";
        document.getElementsByClassName('submitBtn')[0].disabled=false;
    }
}


function checkAttribution(){ 
    let attribution=document.getElementsByClassName('CustomConditionTextArea')[0].value;
    let requiredElement=document.querySelector('#attributionAreaDescription');
    attribution=attribution.replaceAll('\n','<br>');
    if(attribution.length<=250){
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+attribution.length+"/250</span>";
        if(!document.getElementsByClassName('submitBtn')[0].disabled)
            document.getElementsByClassName('submitBtn')[0].disabled=false;
    }
    else{
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+attribution.length+"/250</span>";
        document.getElementsByClassName('submitBtn')[0].disabled=false;
    }
}


if(document.querySelector('.submitBtn')){
    document.querySelector('.submitBtn').addEventListener('click',()=>{
        submitPuzzle();
    })
}
async function submitPuzzle(){
    let theDescrip=document.getElementById('DescriptionTextarea').value;
    let theTitle=document.querySelector('input[name="title"]').value;
    let attribution=document.getElementsByClassName('CustomConditionTextArea')[0].value;
    attribution=attribution.replaceAll('\n','<br>');
    theDescrip=theDescrip.replaceAll('\n','<br>');

    let listOfTags=document.querySelector('.inputDiv').querySelectorAll('span.tag');
    listOfTags=Array.from(listOfTags);
    const theTags=listOfTags.map(element=>element=element.textContent.slice(0,-1));

    if(theDescrip.length<35||theDescrip.length>450||theTitle.length<7||theTitle.length>50||attribution.length>250) return;
    
    if(theTags.length==0){
        let element=document.querySelector('.instructionPanel');
        element.style.display='block';
        element.textContent="You need to choose at least one tag";   
        element.classList.add('vibrate');
        setTimeout(() => {
            element.style.display='none';
            element.classList.remove('vibrate');
        }, 1000);
    return;
    }

    let listedConditions = Array.from(document.querySelectorAll('.listedConditions'))
    let conditionElements=[];
    for(let i=0;i<listedConditions.length;i++) conditionElements.push(Array.from(listedConditions[i].children)[0].id);
      
    let cookieDataList=[];
    for(let i=0;i<conditionElements.length;i++)
    cookieDataList.push(fetchCookieDataForSubmission(conditionElements[i]));
    
    createThePuzzleCompletionModal();
    cookieDataList = cookieDataList.map(encodeURIComponent).join('|');
    conditionElements=conditionElements.join('|');
    let fileSendingParameter=1;
    if(fileSendingParameter==0||fileSendingParameter==-1||conditionMismatchFound){
        showErrorPuzzleCreationModal(fileSendingParameter);
        return;
    }
    else createPuzzleRawData(theDescrip,theTitle,theTags.join(','),attribution,conditionElements,cookieDataList);
}

function fetchCookieDataForSubmission(name){
        const ca = document.cookie.split(';'); 
        let cookieData=[];
        let splitCookie;
        let tempCookie=[];
        for(let i=0;i<ca.length;i++){
            splitCookie=ca[i].split('=');
            if(splitCookie[0].includes(name))
            tempCookie.push((splitCookie[0].trim().slice(name.length+1)+'='+splitCookie[1]));
        }

        if(name.includes('customCondition')||name.includes('imageSlideConditioning')||name.includes('mathematics')||name.includes('wordle')||name.includes('imageConditioning')) {                
            if(name.includes('imageSlideConditioning')&&tempCookie.length!=6) conditionMismatchFound=true;
            else if(!name.includes('imageSlideConditioning')&&tempCookie.length!=5) conditionMismatchFound=true;
            //Already there's been a mismatch
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['description', 'positionChecks', 'checks', 'wordToConsider', 'theRange'];
        
                return order.indexOf(keyA) - order.indexOf(keyB);
            });
        }

        else if(name.includes('numbers')){
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['numberPositions', 'numbers', 'checkedCanOrNot', 'checkedPositions'];
            
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}

        else if(name.includes('customCharacterMapping')){
            if(tempCookie.length!=5) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['description', 'charactersToConsider', 'positionsToConsider', 'conditionImposed','positionChecks'];
            
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}
            
        else if(name.includes('camelCase')){
            if(tempCookie.length!=3) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['cond', 'cases', 'words'];
            
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}

        else if(name.includes('containCharacters')){
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['charactersToConsider', 'positionsToConsider', 'containChecks','positionChecks'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}
        else if(name.includes('containConsonants')){
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 
            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['consonantPositions', 'checkedConsonants', 'checkedCanOrNot','checkedPositions'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}
        
        else if(name.includes('containVowels')){
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 
            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['vowelPositions', 'checkedVowels', 'checkedCanOrNot','checkedPositions'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}

        else if(name.includes('minimumMaximumLength')){
            if(tempCookie.length!=2) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['cond', 'length'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            }); }
        

        else if(name.includes('notContainAnyCaseEnglish')||name.includes('oddEvenVowelsConsonants')){
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 
            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['positionCond', 'vowelCond', 'constCond','range'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            }); }
        
        else if(name.includes('notContainCharacterMore')) {  
            if(tempCookie.length!=5) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false;  
            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['numberCond', 'positionCond', 'range', 'character', 'number', 'offsetPosition'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            }); }

        else if(name.includes('specialCharacters')) {
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 

            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['spCharactersPositions', 'specialCharacters','checkedCanOrNot', 'checkedPositions'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}
        
        else if(name.includes('vowelsMoreThanConsonants')){
            if(tempCookie.length!=4) conditionMismatchFound=true;
            else if(!conditionMismatchFound) conditionMismatchFound=false; 
            tempCookie.sort(function(a, b) {
                let keyA = a.split('=')[0];
                let keyB = b.split('=')[0];
                const order = ['conditionPositions', 'difference','checkedCondition', 'position'];
                return order.indexOf(keyA) - order.indexOf(keyB);
            });}

        for(let i=0;i<tempCookie.length;i++)
            cookieData.push(tempCookie[i].split('=')[1]);
        
        cookieData=cookieData.join('`');
        return(cookieData);      
}

function createPuzzleRawData(theDescrip,theTitle,listOfTags,attribution,conditionElements,cookieDataList){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/insertPuzzleRawData.php','true');
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange= async function(){
        if(xhr.readyState==4){
        if(xhr.status>=200&&xhr.status<=400){
            console.log(xhr.responseText);
        if(xhr.responseText.trim()==='0'){
        let element=document.querySelector('.instructionPanel');
        element.style.display='block';
        element.textContent="Unknown error occured while creating Puzzle";   
        element.classList.add('vibrate');
        setTimeout(() => {
            element.style.display='none';
            element.classList.remove('vibrate');
        }, 1000);
        }
        else if(xhr.responseText.trim()==='-1') createAccountPrompt();
        else {
            if(conditionElements.includes('imageSlideConditioning')||conditionElements.includes('imageConditioning')) 
                await sendFileToServer(conditionElements);
            clearCookieAndLocalStorage();
            window.location.href="/puzzles/"+xhr.responseText;
        }
        }
        else console.log(xhr.responseText);
    }}
    xhr.send('description='+theDescrip+'&title='+theTitle+'&tags='+listOfTags+'&attribution='+attribution+'&conditionElements='+conditionElements+"&cookieDataList="+cookieDataList);
}

async function sendFileToServer(conditionElements) {
    console.log(conditionElements);
    let fileSendingParameter=1;

    let conditionTitles=conditionElements.split('|');
    let imageSlideConditioning=0;
    let imageConditioning=[];

    for(let i=0;i<conditionTitles.length;i++){
        if(conditionTitles[i].includes('imageSlideConditioning'))
            imageSlideConditioning.push(conditionTitles[i]);
        else if(conditionTitles[i].includes('imageConditioning'))
            imageConditioning.push(conditionTitles[i]);
    }

    if(conditionElements.includes('imageSlideConditioning')){
    for (let i = 0; i < imageSlideConditioning.length; i++) {
        try {
            let parameter=imageConditioning[i].slice('imageConditioning'.length);
            fileSendingParameter = await prepareFileForSending(0, parameter);
            } 
        catch (error) {
            console.error(`Error sending file for imageSlideConditioning ${i}:`, error);
            fileSendingParameter = 0;
            break;
        }
    }
}
    else if(conditionElements.includes('imageConditioning')){
    for (let i = 0; i < imageConditioning.length; i++) {
        try {
            let parameter=imageConditioning[i].slice('imageConditioning'.length);
            fileSendingParameter = await prepareFileForSending(1, parameter);
            } 
        catch (error) {
            console.error(`Error sending file for imageConditioning ${i}:`, error);
            fileSendingParameter = 0;
            break;
        }
    }
        console.log(fileSendingParameter);
}
    else return 0;
    return fileSendingParameter;
}

async function prepareFileForSending(a,b){
        /**
         * Capture imageSlices and Send
         */
        return new Promise ((resolve,reject)=>{
        
        if(a==0){
        for(let i=0;i<8;i++){

        let base64String=localStorage.getItem('imagePieces'+b+'|'+(i*1+1));
        
        if(base64String==null) return reject(-1);

        let fileName="imagePieces"+b+'-'+i;
        let fileExtension = getFileExtension(base64String);

        if (fileExtension) fileName += `.${fileExtension}`;

        else {
            console.error("Invalid Base64 string: Cannot determine file extension.");
            return reject(0);
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "/savePuzzleImages.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if(xhr.status>=200&&xhr.status<=400)
                if(xhr.responseText.trim()==='0') return reject(-1);
                if(i===7) resolve(1);
            }
        };
        
        xhr.onerror = function () {
            reject(`Request error for imagePieces${b}-${i}`);
        };

        xhr.send("file_data=" + encodeURIComponent(base64String) + "&file_name=" + encodeURIComponent(fileName));
    }
    }

    else if(a==1){
        let base64String=localStorage.getItem('savedImage'+b);
        if(base64String==null) return reject(-1);
        let fileName="singleImage"+b;
        let fileExtension = getFileExtension(base64String);

        if (fileExtension) fileName += `.${fileExtension}`;

        else {
            console.error("Invalid Base64 string: Cannot determine file extension.");
            return reject(0);
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "/savePuzzleImages.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if(xhr.status>=200&&xhr.status<=400)
                if(xhr.responseText.trim()==='0') return reject(-1);
                else resolve(1);
            }
        };
        xhr.onerror = function () {
            reject(`Request error for imagePieces${b}-${i}`);
        };
        xhr.send("file_data=" + encodeURIComponent(base64String) + "&file_name=" + encodeURIComponent(fileName));  
    }

    else {
        reject("Invalid value for 'a'.");
    }

});
}

function createThePuzzleCompletionModal(){
    let modal=document.createElement('div');
    modal.classList.add('modal');

    let modalContent=document.createElement('div');
    let modalBody=document.createElement('div');

    let modalBodyContent="<div>Almost There<span id='ellipsis'></span></div><div class='spinner'></div>";
    modalContent.classList.add('modal-content');
    modalBody.classList.add('modalBody');
    modalContent.innerHTML="<div class='modalHeader'><h1>Creating Puzzle</h1><div><button class='close' onclick='closeTheModal()'>&times;</button></div></div>";
    modalBody.innerHTML=modalBodyContent;
    modalContent.appendChild(modalBody);
    modal.appendChild(modalContent);
    document.getElementsByTagName('body')[0].insertBefore(modal, document.getElementsByTagName('body')[0].firstChild);
}

function getFileExtension(base64String) {
    const match = base64String.match(/^data:image\/([a-zA-Z0-9]+);base64,/);
    return match ? match[1] : null;
}

function showErrorPuzzleCreationModal(parameter){
    if(parameter==-1)
        document.getElementsByClassName('modalBody')[0].innerHTML="<h3>Images for the Puzzle are Missing</h3><p>Oops! Seems like one or more of the Images for Image Sliding Puzzles are Missing. Unable to Create The Puzzle. Please Check the Data and Rebuild the Puzzle</p>";
    else if(parameter==0)
        document.getElementsByClassName('modalBody')[0].innerHTML="<h3>Perphaps a Connectivity Problem</h3><p>Heish! Probably we are facing connectivity issues in sending images to the server, due to corrupted file formats or other circumstances. Unable to Create The Puzzle. Please Check the Data and Rebuild the Puzzle</p>";
    else if(conditionMismatchFound) 
        document.getElementsByClassName('modalBody')[0].innerHTML="<h3>Gnaw. Snap! Some Conditions for the Puzzle Seem to be Missing</h3><p>Oops! Seems like one or more of the conditions required for setting the conditions on the puzzle are Missing. Please Check the Data and Rebuild the Puzzle</p>";
}
function closeTheModal(){
    document.getElementsByClassName('modal')[0].remove();
}

function clearCookieAndLocalStorage(){
        for (let i = 0; i < localStorage.length; i++) {
            let key = localStorage.key(i);
            if(key.includes('imagePieces'))
                localStorage.removeItem(key);
            else if(key.includes('savedImage'))
                localStorage.removeItem(key);
        }
let allCookies=document.cookie.split('; ');
    for(let i=0;i<allCookies.length;i++){
        if(checkIfValidCookie(allCookies[i].split('=')[0]))
            document.cookie=allCookies[i].split('=')[0]+"=;max-age=-1";
    }

    document.cookie="FWP_Date=;max-age=-1";
    document.cookie="FWP_Puzzle=;max-age=-1";
}

function checkIfValidCookie(cookieName){
    cookieName=cookieName.trim();
if(cookieName.startsWith('imageSlideConditioning')
||cookieName.startsWith("customCondition")
||cookieName.startsWith("customCharacterMapping")
||cookieName.startsWith("containCharacters")
||cookieName.startsWith("containVowels")
||cookieName.startsWith("containConsonants")
||cookieName.startsWith("vowelsMoreThanConsonants")
||cookieName.startsWith("oddEvenVowelsConsonants")
||cookieName.startsWith("notContainCharacterMore")
||cookieName.startsWith("notContainAnyCaseEnglish")
||cookieName.startsWith("minimumMaximumLength")
||cookieName.startsWith("camelCase")
||cookieName.startsWith("numbers")
||cookieName.startsWith("specialCharacters")
||cookieName.startsWith("mathematics")
||cookieName.startsWith("imageConditioning")
||cookieName.startsWith("wordle")  
)
return true;
}