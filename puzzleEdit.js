addEventListenersToConditionClasses();
let previousPuzzleName=document.querySelector('input[name="title"]').value;
//Cannot recall why this is set to true
let editMode=true;
/**
 * Set deepCopy to true while you are changing the condition in the database as soon as the user changes it
 * It occurs after creating a puzzle, not being dependent on cookies or localStorage
**/

let deepCopy=true;
/**
 * No need to slice image, it is already sliced up
 */
let sliceImageForFirstTime=false;
/**
 * Variables like marks in puzzle creation has been named as editMarks for Editing Purposes here
 */
//Variable to hold the giant image in p5
let source;
let rows=3,cols=3;size=80;
let dataURL;
let data=[];
let arr=[];
let allowedWhiteBackgrounds=[];
let imageSlideConditioningEditMarksDeepCopy=0;
let imageConditioningEditMarksDeepCopy=0;
let setBackgroundsSelf=false;
let choosenTags=[];


let conditionsClasses=document.getElementsByClassName('conditions');
conditionsClasses = Array.from(conditionsClasses);

let allowDataToLoad=false;
let allowDataToLoadFromServer=false;
let conditionCheckboxes,containerCheckboxes,positionCheckboxes,characterCheckboxes,consonantCheckboxes,vowelCheckboxes,checkboxes;
let theTags;

function fetchData(id){
    allowDataToLoad=false;
    document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML="";
    document.getElementsByClassName('lowermiddleSectionContent')[0].classList.add('spinner');
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/fetchConditionParagraphs.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementsByClassName('lowermiddleSectionContent')[0].classList.remove('spinner');
            document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML=this.responseText;
                loadScript(id);
            }        
    };
    xhr.send("id="+id);
}

function fetchDataFromList(id) {
    return new Promise((resolve, reject) => {
        document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML = "";
        document.getElementsByClassName('lowermiddleSectionContent')[0].classList.add('spinner');

        var xhr = new XMLHttpRequest();
        xhr.open('POST', '/fetchConditionParagraphs.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4) {
                document.getElementsByClassName('lowermiddleSectionContent')[0].classList.remove('spinner');
                if (xhr.status == 200) {
                    document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML = this.responseText;
                    resolve();
                } else reject('Failed to fetch data');      
            }
        };
        xhr.onerror = function() {
            reject('Network error');
        };
        xhr.send("id=" + id);
    });
}

function loadScript(id) {
    return new Promise((resolve) => {
        var script = document.createElement('script');
        script.src = "/puzzleCreatingScripts/"+id + "Script.js";
        script.type = 'text/javascript';
        script.async = false;
        script.onload = function() {resolve();};
        document.head.appendChild(script);
    });
}

function removeAllScripts(){
    const scripts = document.querySelectorAll('script');
    scripts.forEach(script => {
        if (!script.src.includes("createPuzzleScript.js")) 
            script.parentNode.removeChild(script);
    });
}


function addEventListenersToConditionClasses() {
    const sortableList = document.querySelector(".sortedConditionList");
    const items = sortableList.querySelectorAll(".listedConditions");

    items.forEach(item => {
        item.addEventListener("dragstart", () => {
            setTimeout(() => item.classList.add("dragging"), 0);
        });
        item.addEventListener("dragend", () => item.classList.remove("dragging"));

        item.addEventListener("touchstart", (e) => {
            e.preventDefault();
            setTimeout(() => item.classList.add("dragging"), 0);
        });
        item.addEventListener("touchend", (e) => {
            e.preventDefault();
            item.classList.remove("dragging");
        });
    });

    const initSortableList = (e) => {
        e.preventDefault();
        const draggingItem = document.querySelector(".dragging");
        let siblings = [...sortableList.querySelectorAll(".listedConditions:not(.dragging)")];
        
        let clientY = e.clientY ?? e.touches[0].clientY;
        let nextSibling = siblings.find(sibling => {
            return clientY + window.scrollY - 120 <= sibling.offsetTop + 20;
        });

        sortableList.insertBefore(draggingItem, nextSibling);
    };

    sortableList.addEventListener("dragover", initSortableList);
    sortableList.addEventListener("dragenter", e => e.preventDefault());
    sortableList.addEventListener("touchmove", initSortableList);

    
    document.querySelectorAll('.fetchIcon').forEach(icon => {
        icon.addEventListener('click', (event) => {
            const clickedId = event.currentTarget.id;
            fetchDatafromCookie(clickedId);
        });
    });

    document.querySelectorAll('.removeIcon').forEach(icon => {
        icon.addEventListener('click', (event) => {
            const clickedId = event.currentTarget.id;
            removeDatafromCookie(clickedId);
        });
    });
}

async function fetchDatafromServer(id){
    removeAllScripts();
    allowDataToLoadFromServer=true;
    let conditionData=""; 
    let applyBtn;
if(id.startsWith('customCondition')){
    await fetchDataFromList("customCondition");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));
    
    document.getElementById('wordToConsider').value=conditionData[3];
    document.getElementsByClassName('CustomConditionTextArea')[0].value=conditionData[0];
    document.getElementById('theRange').value=conditionData[4];
    let checks=conditionData[2];
    let checkboxes = document.querySelectorAll('input[name="container"]');
    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;

    let positionCheckboxes=document.querySelectorAll('input[name="position"]');
    let positionChecks=conditionData[1];
    
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    }
    await loadScript('customCondition');
}
else if(id.startsWith('customCharacterMapping')){
    await fetchDataFromList("customCharacterMapping");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.getElementById('charactersToConsider').value=conditionData[0];
    document.getElementById('positionsToConsider').value=conditionData[1];
    document.getElementsByClassName('customCharacterMappingTextArea')[0].innerHTML=conditionData[3]+'\n'+conditionData[2];
    let positionCheckboxes=document.querySelectorAll('input[name="position"]');
    let positionChecks=conditionData[4];
    
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;

    }
    await loadScript('customCharacterMapping');
}
else if(id.startsWith('containCharacters')){
    await fetchDataFromList("containCharacters");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));
    
    document.getElementById('charactersToConsider').value=conditionData[0];
    document.getElementById('positionsToConsider').value=conditionData[1];
    let containChecks=conditionData[2];
    let positionChecks=conditionData[3];

    let containerCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    containerCheckboxes[containChecks == '0' ? 0 : 1].checked = true;
    containerCheckboxes[containChecks == '0' ? 1 : 0].checked = false;
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    }
    await loadScript('containCharacters');
}
else if(id.startsWith('containVowels')){
    await fetchDataFromList("containVowels");

    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelectorAll('input[name="vowelsPos"]').value=conditionData[0];
    let checkedVowels=conditionData[1];
    let checkedCanOrNot=conditionData[2];
    let checkedPositions = conditionData[3];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    let vowelCheckboxes = document.querySelectorAll('input[name="vowels"]');

    characterCheckboxes[checkedCanOrNot == '0' ? 0 : 1].checked = true;
    characterCheckboxes[checkedCanOrNot == '0' ? 1 : 0].checked = false;
    positionCheckboxes[checkedPositions == '0' ? 0 : 1].checked = true;
    positionCheckboxes[checkedPositions == '0' ? 1 : 0].checked = false;
    for(let i=0;i<vowelCheckboxes.length;i++)
        vowelCheckboxes[i].checked=false;

    for(let i=0;i<checkedVowels.length;i++)
       vowelCheckboxes[checkedVowels[i]*1].checked=true;
    
    }
    await loadScript('containVowels');
}

else if(id.startsWith('containConsonants')){
    await fetchDataFromList("containConsonants");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelectorAll('input[name="consonantsPos"]').value=conditionData[0];
    let checkedConsonants = conditionData[1];
    let checkedCanOrNot = conditionData[2];
    let checkedPositions = conditionData[3];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    let consonantCheckboxes = document.querySelectorAll('input[name="consonants"]');

    characterCheckboxes[checkedCanOrNot == '0' ? 0 : 1].checked = true;
    characterCheckboxes[checkedCanOrNot == '0' ? 1 : 0].checked = false;
    positionCheckboxes[checkedPositions == '0' ? 0 : 1].checked = true;
    positionCheckboxes[checkedPositions == '0' ? 1 : 0].checked = false;

    checkedConsonants=checkedConsonants.split(',');
    checkedConsonants=checkedConsonants.map(item => item.trim());
    for(let i=0;i<consonantCheckboxes.length;i++)
        consonantCheckboxes[i].checked=false;

    for(let i=0;i<checkedConsonants.length;i++)
       consonantCheckboxes[checkedConsonants[i]*1].checked=true;
    }
await loadScript('containConsonants');
}

else if(id.startsWith('vowelsMoreThanConsonants')){
    await fetchDataFromList("vowelsMoreThanConsonants");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelectorAll('input[type="number"]').value=conditionData[1];
    document.querySelector('input[name="range"]').value=conditionData[0];

    let checkedCondition=conditionData[2];
    let positionCondition=conditionData[3];

    let conditionCheckboxes = document.querySelectorAll('input[name="condition"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <= 2; i++) conditionCheckboxes[i].checked = false;
    
    if(checkedCondition!='-1')conditionCheckboxes[checkedCondition*1].checked = true;
    positionCheckboxes[positionCondition*1].checked = true;
    }
    await loadScript('vowelsMoreThanConsonants');
}

else if(id.startsWith('oddEvenVowelsConsonants')){
    await fetchDataFromList("oddEvenVowelsConsonants");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelector('input[name="range"]').value=conditionData[2];

    let vowelConditions=conditionData[0];
    let consonantConditions=conditionData[0];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    if(vowelConditions*1!=-1)characterCheckboxes[vowelConditions*1].checked = true;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;
    if(consonantConditions*1!=-1)positionCheckboxes[consonantConditions*1].checked = true;
    }
    await loadScript('oddEvenVowelsConsonants');

}

else if(id.startsWith('notContainAnyCaseEnglish')){
    await fetchDataFromList("notContainAnyCaseEnglish");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelector('input[name="range"]').value=conditionData[3];
    let vowelConditions=conditionData[1];
    let consonantConditions=conditionData[2];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    if(vowelConditions!='-1')characterCheckboxes[vowelConditions*1].checked = true;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;
    if(consonantConditions!='-1')positionCheckboxes[consonantConditions*1].checked = true;
    }
    await loadScript('notContainAnyCaseEnglish');
}

else if(id.startsWith('notContainCharacterMore')){
    await fetchDataFromList("notContainCharacterMore");
    
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelector('input[name="range"]').value=conditionData[1];
    document.querySelector('input[name="character"]').value=conditionData[2];
    document.querySelector('input[type="number"]').value=conditionData[3];

    let canOrNotConditions=conditionData[0];
    let offsetConditions=conditionData[4];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionalOffsetCheckBoxes = document.querySelectorAll('input[name="positionOffset"]');

    for (let i = 0; i <4; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <2; i++) positionalOffsetCheckBoxes[i].checked = false;

    characterCheckboxes[canOrNotConditions*1].checked = true;
    positionalOffsetCheckBoxes[offsetConditions*1].checked=true;

    document.querySelectorAll('#mark')[1].innerHTML=conditionData[3];
    document.querySelectorAll('#mark')[0].innerHTML=conditionData[2];
    document.querySelectorAll('#mark')[2].innerHTML=returnEditedNumbersPosToList(conditionData[1]);
    
    }
    await loadScript('notContainCharacterMore');
}

else if(id.startsWith('minimumMaximumLength')){
    await fetchDataFromList("minimumMaximumLength");
    
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        conditionData=conditionData.split('`');
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelector('input[type="number"]').value=conditionData[1];

    let vowelConditions=conditionData[0];
    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    characterCheckboxes[vowelConditions*1].checked = true;
    }
    await loadScript('minimumMaximumLength'); 
}

else if(id.startsWith('camelCase')){
    await fetchDataFromList("camelCase");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        conditionData=conditionData.split('`');
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.querySelector('input[name="words"]').value=conditionData[2];
    document.querySelectorAll('#mark')[1].innerHTML=conditionData[2];
    let vowelConditions=conditionData[0];
    let positionConditions=conditionData[1];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <3; i++) positionCheckboxes[i].checked = false;

    characterCheckboxes[vowelConditions*1].checked = true;
    positionCheckboxes[positionConditions*1].checked=true;
    document.querySelectorAll('#mark')[0].innerHTML=vowelConditions[0]=="0"?"cannot contain":"need to contain";
    document.querySelectorAll('#mark')[2].innerHTML=(positionConditions[0]=="0"?"camel case":positionConditions[1]=="0"?"snake case":"pascal case");
    }
    await loadScript('camelCase'); 
}

else if(id.startsWith('numbers')){
    await fetchDataFromList("numbers");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        conditionData=conditionData.split('`');
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.getElementById('charactersToConsider').value=conditionData[1];
    document.querySelector('input[name="numbersPos"]').value=conditionData[0];
    document.querySelectorAll('#mark')[1].innerHTML=returnEditedNumbersPosToList(conditionData[0]);
    let numberConditions=conditionData[2];
    let positionConditions=conditionData[3];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;

    characterCheckboxes[numberConditions*1].checked = true;
    positionCheckboxes[positionConditions*1].checked=true;
    document.querySelector('#canOrNot').innerHTML=numberConditions[0]=="0"?"has to contain":"cannot contain any numbers but";
    document.querySelectorAll('#positionalText').innerHTML=(positionConditions[0]=="0"?"starting from the beginning":"starting from the end");
    }
    await loadScript('numbers'); 

}

else if(id.startsWith('specialCharacters')){
    await fetchDataFromList("specialCharacters");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        conditionData=conditionData.split('`');
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));

    document.getElementById('charactersToConsider').value=conditionData[1];
    document.querySelector('input[name="specialCharactersPos"]').value=conditionData[0];
    document.querySelectorAll('#mark')[1].innerHTML=returnEditedNumbersPosToList(conditionData[0]);
    
    let numberConditions=conditionData[2];
    let positionConditions=conditionData[3];

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;

    characterCheckboxes[numberConditions*1].checked = true;
    positionCheckboxes[positionConditions*1].checked=true;
    document.querySelector('#canOrNot').innerHTML=numberConditions[0]=="0"?"has to contain":"cannot contain any Special Characters but";
    document.querySelectorAll('#positionalText').innerHTML=(positionConditions[0]=="0"?"starting from the beginning":"starting from the end");
    }
    await loadScript('specialCharacters'); 

}

else if(id.startsWith('imageConditioning')){
    imageConditioningEditMarksDeepCopy=id.slice('imageConditioning'.length);
    await fetchDataFromList("imageConditioning");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        conditionData=conditionData.split('`');
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));
    document.getElementById('wordToConsider').value=conditionData[3];
    document.getElementsByClassName('ImageConditioningTextArea')[0].value=conditionData[0];
    document.getElementById('theRange').value=conditionData[4];

    let checks=conditionData[2];
    let positionChecks=conditionData[1];

    let checkboxes = document.querySelectorAll('input[name="container"]');
    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;
    
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    }
    await loadScript('imageConditioning');
}

else if(id.startsWith('mathematics')){
    await fetchDataFromList("mathematics");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
    conditionData=conditionData.split('`');
    conditionData=conditionData.map(data=>data=decodeURIComponent(data));
    document.getElementById('wordToConsider').value=conditionData[3];
    document.getElementsByClassName('CustomConditionTextArea')[0].value=conditionData[0];
    document.getElementById('theRange').value=conditionData[4];

    let checks=conditionData[2];
    let positionChecks=conditionData[1];

    let checkboxes = document.querySelectorAll('input[name="container"]');
    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    MathJax.typeset();
    }
    await loadScript('mathematics');
}

else if(id.startsWith('imageSlideConditioning')){
    imageSlideConditioningEditMarksDeepCopy=id.slice('imageSlideConditioning'.length);
    setBackgroundsSelf=false;
    await fetchDataFromList("imageSlideConditioning");
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.innerHTML="Edit Condition";
    applyBtn.addEventListener('click',()=>editCondition(id));

    conditionData=await fetchConditionDataFromDataBase(id);

    if(conditionData!=""){
        conditionData=conditionData.split('`');
        let setUpImage=conditionData[0];
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));
        if(setUpImage.trim()=="MultipleImage"||setUpImage.trim()=="OneImage"){

        let myContainer=document.getElementsByClassName('multipleImageViews')[0];
        document.getElementsByClassName('container')[0].remove();
          

        myContainer.innerHTML="<div class='spinner'></div>";            
        document.getElementsByClassName('multipleImageButtonSet')[0].querySelectorAll('button')[0].disabled=false;
        document.getElementsByClassName('multipleImageButtonSet')[0].querySelectorAll('button')[1].disabled=false;
        document.getElementsByClassName('multipleImageinstruc')[0].innerHTML="Click the Delete Button To Remove Any Image and add other images.";


        let xhr=new XMLHttpRequest();
        xhr.open('POST','/getNamesOfImages.php','true');
        xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400)
                    setTheImagesToTheSlidePuzzle(xhr.responseText);
                
            }
        }
    
        xhr.send("imageNumber="+imageSlideConditioningEditMarksDeepCopy+"&imageType=imagePieces");
        let editCondBtn=document.getElementsByClassName('applyConditionBtn')[0];
        editCondBtn.disabled=false;
        editCondBtn.id=imageSlideConditioningEditMarksDeepCopy;
        editCondBtn.innerHTML="Edit Condition";

        addTheCancelBtn(editCondBtn);
    }
    document.getElementById('wordToConsider').value=conditionData[4];
    document.getElementsByClassName('CustomConditionTextArea')[0].value=conditionData[1];
    document.getElementById('theRange').value=conditionData[5];
    let checks=conditionData[3];
    let positionChecks=conditionData[2];
    let checkboxes = document.querySelectorAll('input[name="container"]');
    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    document.getElementById('secondLine').innerHTML=conditionData[1];
    }

    await loadScript('imageSlideConditioning');
    await setUserDataArray(imageSlideConditioningEditMarksDeepCopy);

}
else if(id.startsWith('wordle')){
    await fetchDataFromList("wordle");
    
    applyBtn=document.getElementsByClassName('applyConditionBtn')[0];

    applyBtn.removeAttribute('onclick');
    applyBtn.addEventListener('click',()=>editCondition(id));
    applyBtn.innerHTML="Edit Condition";
    conditionData=await fetchConditionDataFromDataBase(id);
 
    if(conditionData!=""){
        conditionData=conditionData.split('`');
        conditionData=conditionData.map(data=>data=decodeURIComponent(data));
    document.getElementById('wordToConsider').value=conditionData[0];
    document.getElementsByClassName('CustomConditionTextArea')[0].value=conditionData[2];
    document.getElementById('theRange').value=conditionData[1];
    let checks=conditionData[3];
    let positionChecks=conditionData[4];
    let checkboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;

    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    }
    await loadScript('wordle');
}
}

async function fetchConditionDataFromDataBase(id){
    return new Promise((resolve, reject)=>{
        let xhr=new XMLHttpRequest();
        xhr.open("POST","/getDataForPuzzleEditing.php",true);
        xhr.setRequestHeader("content-type","application/x-www-form-urlencoded");
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400)
                    resolve (xhr.responseText);
                else reject(xhr.status);
            }
        }
        xhr.send('id='+id);
    });
}

function addTheCancelBtn(editCondBtn){
    let path=window.location.pathname;
    path=path.split('/').filter(item => item !== 'edit'&&item!=='').join('/');
    let cancelBtn=document.createElement('button');
    cancelBtn.classList.remove('applyConditionBtn');
    cancelBtn.classList.add('cancelConditionBtn');
    cancelBtn.textContent="Cancel Edit";
    document.getElementsByClassName('buttons')[0].insertBefore(cancelBtn,editCondBtn);
    cancelBtn.addEventListener('click',()=>{
        window.location.href='/'+path;
    })
}

function setTheImagesToTheSlidePuzzle(imageList){  
    imageList=imageList.split(',');

    let whiteBackg=Math.floor(Math.random()*9);
    let container=document.getElementsByClassName('multipleImageViews')[0];
    container.innerHTML="";
    let arr=[];
    let size=80;

    for(let i=0;i<8;i++)
    arr.push(i);
    arr=shuffleMyArray(arr);

    arr.splice(whiteBackg,0,'*');

    for (let i = 0; i < 9; i++) {
    const div = document.createElement('div');
    div.classList.add('grid-item');
    
    if(i==whiteBackg) {
        div.style.background='white';
        div.classList.add('target');
    }
    else 
    div.style.background='url(/puzzleImages/'+imageList[arr[i]]+')';
    div.style.width=size+"px";
    div.style.height=size+"px";
    container.appendChild(div);
    }
    addPreListeners();
}

function returnEditedNumbersPosToList(numbersPosValue){
    if(numbersPosValue.endsWith(',')||numbersPosValue.startsWith(',')){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    }
    else document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
 
    if(numbersPosValue.includes(',')){
 
    numbersPosValue=numbersPosValue.split(',');
    numbersPosValue=numbersPosValue.filter(item => item !== '' && item != null && item !== undefined);
    numbersPosValue = numbersPosValue.map(input => input.replace('-', ' to '));
    numbersPosValue = numbersPosValue.map(input => {
        if(input==' to ') return " as a whole ";
        if(input.startsWith("0 to")) return "at the beginning";
        if(input.endsWith(" to 0")) return "at the end";
        if(input.endsWith('to ')) return input+"the end";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions ";
        return input;
    });
 
    numbersPosValue=numbersPosValue.length==1?numbersPosValue.join():numbersPosValue.join(', ');
    numbersPosValue=numbersPosValue.replace(/,(?=[^,]*$)/, ' and ');
    return numbersPosValue;    
 }
  
}

/**
 * checks is a value that says whether to contain or not
 * positionChecks is a value that says to count from the beginning or the end of the password
**/

if(document.getElementsByClassName('reviewPuzzle')[0]){
    document.getElementsByClassName('reviewPuzzle')[0].addEventListener('click',()=>{
    document.getElementsByClassName('lowermiddleSectionContent')[0].classList.add('slideLeft');
    
    setTimeout(() => {
        document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML="";
        document.getElementsByClassName('lowermiddleSectionContent')[0].classList.remove('slideLeft');
        fetchData('reviewPuzzle');
    }, 400);
    })
}

document.getElementsByClassName('rightSectionBtn')[0].querySelector('img').addEventListener('click',()=>{
    document.getElementsByClassName('rightSection')[0].style.width="350px";
    document.getElementsByClassName('rightSectionBtn')[0].querySelector('img').style.visibility='hidden';
})
document.getElementsByClassName('closeBtn')[1].addEventListener('click',()=>{
    document.getElementsByClassName('rightSection')[0].style.width="0";
    setTimeout(()=>{
    document.getElementsByClassName('rightSectionBtn')[0].querySelector('img').style.visibility='visible';},400);
})

window.addEventListener('resize', function() {
    if (window.innerWidth > 800) {
        var element = document.getElementsByClassName('rightSection')[0];
        if (element.style.width === '0px') {
            element.style.width = '';
        }
    }
});

function shuffleMyArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

function addPreListeners(){
    let container=document.getElementsByClassName('secondContainer')[0];
    container.addEventListener('click',(e)=>{
    
    let target=e.target;
    let allChildren=Array.from(container.querySelectorAll('.grid-item'));
    let index=allChildren.indexOf(target);
        
        const tgt = e.target.closest('.grid-item');
        if (!tgt || tgt.matches('.target')) return;
    
        if(allowedMoves[targetIndex].includes(index)){
        const targetItem = container.querySelector('.target');    
        const targetClone = targetItem.cloneNode(true);
        const clickedClone = tgt.cloneNode(true);
        container.replaceChild(clickedClone, targetItem);
        container.replaceChild(targetClone, tgt);
        targetIndex=index;
    }
    })
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1);
        if (c.indexOf(nameEQ) === 0) {
            return decodeURIComponent(c.substring(nameEQ.length, c.length));
        }
    }
    return "";
}

/**
 * Function to store the Images in Local Storage 
 * and Fill the userData2 with that data
 */

async function sendFileToServerInDeepEdit(imageType) {
    let fileSendingParameter=1;
    /**
     * imageType=1 is a group of 8 pieces, not sliced
     * imageType=2 is a set of 8 pieces, sliced
     * imageType=3 is a single Image
     */
        try {
            if(imageType==1)
            fileSendingParameter = await prepareFileForSendingInDeepEdit(0);
            else if(imageType==2) fileSendingParameter = await prepareFileForSendingInDeepEdit(1);
            else if(imageType==3) fileSendingParameter = await prepareFileForSendingInDeepEdit(2);
            } 
        catch (error) {
            console.error("Error sending file for imageSlideConditioning", error);
            fileSendingParameter = 0;
        }
    return fileSendingParameter;
}

async function prepareFileForSendingInDeepEdit(a){
    /**
     * Capture imageSlices and Send for a==0
     */
    return new Promise ((resolve,reject)=>{
    
    if(a==0){
    for(let i=0;i<8;i++){
    const base64String=userData2[i];    
    if(base64String==null) return reject(-1);

    let fileName="imagePieces"+imageSlideConditioningEditMarksDeepCopy+'-'+i;
    let fileExtension = getFileExtension(base64String);
    if (fileExtension) fileName += `.${fileExtension}`;
        
    else {
        console.error("Invalid Base64 string: Cannot determine file extension.");
        return reject(0);
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "/editPuzzleImages.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if(xhr.status>=200&&xhr.status<=400)
            if(xhr.responseText.trim()==='0') return reject(-1);
            if(i===7) {
                resolve(1);
                showEditCompletePrompt();
            }
        }
    };
    
    xhr.onerror = function () {
        reject(`Request error for imagePieces${imageSlideConditioningEditMarksDeepCopy}-${i}`);
    };
    xhr.send("file_data=" + encodeURIComponent(base64String) + "&file_name=" + encodeURIComponent(fileName));
}
}

else if(a==1){
        for(let i=0;i<8;i++){
        const base64String=userData[i];    
        if(base64String==null) return reject(-1);
    
        let fileName="imagePieces"+imageSlideConditioningEditMarksDeepCopy+'-'+i;
        let fileExtension = getFileExtension(base64String);
        if (fileExtension) fileName += `.${fileExtension}`;
    
        else {
            console.error("Invalid Base64 string: Cannot determine file extension.");
            return reject(0);
        }
    
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "/editPuzzleImages.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if(xhr.status>=200&&xhr.status<=400)
                if(xhr.responseText.trim()==='0') return reject(-1);
                if(i===7) {resolve(1);
                showEditCompletePrompt();
                }
            }
        };
        
        xhr.onerror = function () {
            reject(`Request error for imagePieces${b}-${i}`);
        };
        xhr.send("file_data=" + encodeURIComponent(base64String) + "&file_name=" + encodeURIComponent(fileName));
    }
}
//A single image to be changed for a=2

else if(a==2){
    const img = document.querySelector('.userImage');
    const base64String =img.src;

    let fileName="singleImage"+imageConditioningEditMarksDeepCopy;
    let fileExtension = getFileExtension(base64String);
    if (fileExtension) fileName += `.${fileExtension}`;

    console.log(base64String);
    console.log(fileName);

    const xhr = new XMLHttpRequest();
        xhr.open("POST", "/editPuzzleImages.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if(xhr.status>=200&&xhr.status<=400)
                if(xhr.responseText.trim()==='0') return reject(-1);
                else { resolve(1);
                showEditCompletePrompt();
                }
            }
        };
        
        xhr.onerror = function () {
            reject(`Request error for imagePieces${b}-${i}`);
        };
        xhr.send("file_data=" + encodeURIComponent(base64String) + "&file_name=" + encodeURIComponent(fileName));
}
else reject("Invalid value for 'a'.");


});
}

function getFileExtension(base64String) {
    const match = base64String.match(/^data:image\/([a-zA-Z0-9]+);base64,/);
    return match ? match[1] : null;
}

function editCondition(id){
    let fileDeepEditParameter=0;

    if(id.startsWith('imageSlideConditioning')){
        if(document.getElementsByClassName('multipleImage')[0].style.display!='none')
            fileDeepEditParameter=sendFileToServerInDeepEdit(1);
        else fileDeepEditParameter=sendFileToServerInDeepEdit(2);
    }
    else if(id.startsWith('imageConditioning'))
        fileDeepEditParameter=sendFileToServerInDeepEdit(3);
    
    if(fileDeepEditParameter==0){
        let updateDiv=document.createElement('div');
        updateDiv.classList.add('editComplete');
        updateDiv.innerHTML="<div>Unknown Error Occured while Editing Image Files</div><div class='bar'></div>";
        if(!document.getElementsByClassName('editComplete')[0])  {
        document.getElementsByTagName('body')[0].appendChild(updateDiv);
        setTimeout(()=>{
        updateDiv.style.right='50px';
        },50);
        document.getElementsByClassName('bar')[0].classList.add('bar-change');
        setTimeout(()=>{
        document.getElementsByClassName('bar')[0].classList.remove('bar-change');
        updateDiv.remove();  
        },1500);}
    }
    else submitEditedPuzzle(id);
}

function showEditCompletePrompt(text="Puzzle Successfully Edited",error=0){
    let updateDiv=document.createElement('div');
    updateDiv.classList.add('editComplete');
    updateDiv.innerHTML="<div>"+text+"</div><div class='bar'></div>";
    if(!document.getElementsByClassName('editComplete')[0])  {
    document.getElementsByTagName('body')[0].appendChild(updateDiv);
    setTimeout(()=>{
    updateDiv.style.right='50px';
    },50);
    document.getElementsByClassName('bar')[0].classList.add('bar-change');
    setTimeout(()=>{
    document.getElementsByClassName('bar')[0].classList.remove('bar-change');
    updateDiv.remove();  
    },1500);}
    if(error==0)sendUpdateNotificationToFollowers();
}

function sendUpdateNotificationToFollowers(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/sendUpdateNotifications.php',true);
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4&&xhr.status>=400)
            console.log('An Error Occured while Sending Notification: '+xhr.responseText);
    }
    xhr.send();
}

/*
Working with input Div
Get the list of Tags
Find all the array of tags and add cross button event handler
*/
document.getElementsByClassName('inputDiv')[0].addEventListener('click',()=>{
    document.querySelector('input[name="tags"]').focus();
})

fetchTheChosenTags();
activateCrossButtons();

let previousTagInputs="";

function fetchTheChosenTags(){
    const tagSpans = document.getElementsByClassName('inputDiv')[0].querySelectorAll('.tag');
    let tagChosen;
    for(let i=0;i<tagSpans.length;i++){
    tagChosen=tagSpans[i].textContent;
    choosenTags.push(tagChosen);}
}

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
      }
    
     else{
      document.querySelector('input[name="tags"]').setAttribute('placeholder',"English Grammar, Mathematics, Science etc.");  
      tagInput.style.minWidth = '97.5%';
     }     
     if(tagInput.value.length>previousTagInputs.length){
        console.log(tagInput.style.width);
        tagInput.style.width=(parseFloat(tagInput.style.width) || 0)+10+'px';}
     else if(tagInput.value.length<previousTagInputs.length)tagInput.style.width=(parseFloat(tagInput.style.width) || 0)-10+'px';
    
    
     tagInput=tagInput.value;
     previousTagInputs=tagInput;
    
    document.getElementsByClassName('tagsDiv')[0].innerHTML="";
    document.getElementsByClassName('tagsDiv')[0].classList.add('spinner');
    
    
     var xhr = new XMLHttpRequest();
     xhr.open('POST', '/fetchTagData.php', true);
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
        tagInput.setAttribute('placeholder','');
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
        activateCrossButtons(); 
      });
    });
    }
    }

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
        }
    }
    

async function submitEditedPuzzle(id){
    /*
    * Only works with Condition Queue Statments, nothing else
    */
    let dataList=[];
    if(id.includes('customCondition')||id.includes('imageSlideConditioning')||id.includes('mathematics')||id.includes('wordle')||id.includes('imageConditioning')) {
        const wordToConsider=document.getElementById('wordToConsider').value;
        const theRange=document.getElementById('theRange').value;
        const description=document.getElementsByClassName('ImageConditioningTextArea')[0].value;
        const checks=checkboxes[0].checked?"0":"1";
        const positionOffset=positionCheckboxes[0].checked?"0":"1";
        if(id.includes('imageSlideConditioning')){
            if(document.getElementsByClassName('multipleImage')[0].style.display!="block")
            dataList.push('OneImage');
            else dataList.push('MultipleImage');
        }
    dataList.push(description,positionOffset,checks,wordToConsider,theRange);
   }
   else if(id.includes('numbers')){
    const numbers=document.getElementById('charactersToConsider').value;
    const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':characterCheckboxes[1]=='1'?'1':characterCheckboxes[2]=='0'?'2':'3';
    const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
    const numberPositions=document.querySelector('input[name="numbersPos"]').value;
    dataList.push(numberPositions,numbers,checkedCanOrNot,checkedPositions);
   }
   else if(id.includes('customCharacterMapping')){
    const charactersToConsider=document.getElementById('charactersToConsider').value;
    const positionsToConsider=document.getElementById('positionsToConsider').value;
    const description=document.getElementsByClassName('customCharacterMappingTextArea')[0].value;
    const positionOffset=positionCheckboxes[0].checked?'0':'1';
    const paragraphs = description.split(/\r?\n/);
    dataList.push(paragraphs[1],charactersToConsider,positionsToConsider,paragraphs[0],positionOffset);
   }
   else if(id.includes('camelCase')){
    const cond = (()=>{
        for(let i=0;i<containerCheckboxes.length;i++){
          if(containerCheckboxes[i].checked==true)
            return i;}
          return '0';
      })();
    
      const cases = (()=>{
        for(let i=0;i<positionCheckboxes.length;i++){
          if(positionCheckboxes[i].checked==true)
            return i;}
          return '0';
      })();
      const words=document.querySelector('input[name="words"]').value;
      dataList.push(cond,cases,words);
   }
   else if(id.includes('containCharacters')){
    const charactersToConsider=document.getElementById('charactersToConsider').value;
    const positionsToConsider=document.getElementById('positionsToConsider').value;
    const containChecks=containerCheckboxes[0].checked?"0":"1";
    const positionChecks=positionCheckboxes[0].checked?"0":"1";
    dataList.push(charactersToConsider,positionsToConsider,containChecks,positionChecks);
   }
   else if(id.includes('containConsonants')){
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
    dataList.push(consonantPositions,checkedConsonants,checkedCanOrNot,checkedPositions);
    
   }
   else if(id.includes('containVowels')){
        let checkedVowels="";
        for(let i=0;i<vowelCheckboxes.length;i++){
            if(vowelCheckboxes[i].checked)
            checkedVowels+=i;     
        }
        const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':'1';
        const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
        const vowelPositions=document.querySelector('input[name="vowelsPos"]').value;
        dataList.push(vowelPositions,checkedVowels,checkedCanOrNot,checkedPositions);
   }
   else if(id.includes('minimumMaximumLength')){
    const cond = (()=>{
        for(let i=0;i<containerCheckboxes.length;i++){
          if(containerCheckboxes[i].checked==true)
            return i;}
          return '-1';
      })();
    
      const length=document.querySelector('input[type="number"]').value;
      dataList.push(cond,length);
   }
   else if(id.includes('notContainAnyCaseEnglish')){
    const vowelCond = (()=>{
        for(let i=0;i<containerCheckboxes.length;i++){
          if(containerCheckboxes[i].checked==true)
            return i;}
          return '-1';
      })();
      const constCond = (()=>{
        for(let i=0;i<positionCheckboxes.length;i++){
          if(positionCheckboxes[i].checked==true)
            return i;}
          return '-1';
      })();
    
      const positionCond = (()=>{
        for(let i=0;i<containerCheckboxes.length;i++){
          if(containerCheckboxes[i].checked==true)
            return i;}
          return '0';
      })();
    
      const range=document.querySelector('input[name="range"]').value;
      dataList.push(positionCond,vowelCond,constCond,range);
   }
   else if(id.includes('oddEvenVowelsConsonants')){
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
      dataList.push(positionCond,vowelCond,constCond,range);
   }
   else if(id.includes('notContainCharacterMore')){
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
    dataList.push(numberCond,positionCond,range,character,number,offsetPositionCond);
   }
   else if(id.includes('specialCharacters')){
    const specialCharacters=document.getElementById('charactersToConsider').value; 
    const checkedCanOrNot = characterCheckboxes[0]=='0'?'0':'1';
    const checkedPositions = positionCheckboxes[0]=='0'?'0':'1';
    const numberPositions=document.querySelector('input[name="specialCharactersPos"]').value;
    dataList.push(numberPositions,specialCharacters,checkedCanOrNot,checkedPositions);
}
   else if(id.includes('vowelsMoreThanConsonants')){
    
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
    dataList.push(conditionPositions,difference,checkedCondition,position);
   }

    dataList=dataList.join('`'); 

    let xhr=new XMLHttpRequest();
    xhr.open('POST','updatePuzzleData.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                if(xhr.responseText=="-1") createAccountPrompt();
                else if(xhr.responseText=="-2"||xhr.responseText=="-3") showEditCompletePrompt("An Error Occured while Editing Puzzle",1);
                else if(xhr.responseText=="1") showEditCompletePrompt();
            }
        }
    }
    xhr.send("conditionElement="+id+"&cookieDataList="+dataList);
}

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
    document.getElementsByClassName('editPuzzleData')[0].disabled=true;
    }
    else{
    element.style.display='none';
    document.getElementsByClassName('editPuzzleData')[0].disabled=false;
    }
}

function checkDescription(){
    let theDescrip=document.getElementById('DescriptionTextarea').value;
    let theTitle=document.querySelector('input[name="title"]').value;
    let requiredElement=document.querySelector('#textAreaDescription');
    theDescrip=theDescrip.replaceAll('\n','<br>');
    if(theDescrip.length<35){
        requiredElement.style.textAlign='right';
        requiredElement.innerHTML='<span id="number">'+theDescrip.length+"</span> characters to go";
        document.getElementsByClassName('editPuzzleData')[0].disabled=true;
    }
    else if(theDescrip.length<450){
        requiredElement.style.textAlign='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+theDescrip.length+"/450</span>";
        if(theTitle.length<7||theTitle.length>50)
        document.getElementsByClassName('editPuzzleData')[0].disabled=true;
        else document.getElementsByClassName('editPuzzleData')[0].disabled=false;
    }
    else if((theTitle.length<7||theTitle.length>50)||(theDescrip.length>450||theDescrip.length<35)){
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600;color:red">'+theDescrip.length+"/450</span>";
        requiredElement.classList.add('vibrate');
        setTimeout(() => {
            requiredElement.classList.remove('vibrate');
        }, 500);
        document.getElementsByClassName('editPuzzleData')[0].disabled=true;
    }
    else{
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+theDescrip.length+"/450</span>";
        document.getElementsByClassName('editPuzzleData')[0].disabled=false;
    }
}


function checkAttribution(){ 
    let attribution=document.getElementsByClassName('CustomConditionTextArea')[0].value;
    let requiredElement=document.querySelector('#attributionAreaDescription');
    attribution=attribution.replaceAll('\n','<br>');
    if(attribution.length<=250){
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+attribution.length+"/250</span>";
        if(!document.getElementsByClassName('editPuzzleData')[0].disabled)
            document.getElementsByClassName('editPuzzleData')[0].disabled=false;
    }
    else{
        requiredElement.style.float='left';
        requiredElement.innerHTML='<span id="number" style="font-weight:600">'+attribution.length+"/250</span>";
        document.getElementsByClassName('editPuzzleData')[0].disabled=false;
    }
}

let title=document.querySelector('input[name="title"]');
title.addEventListener('input',checkTitle);

let description=document.querySelector('#DescriptionTextarea');
description.addEventListener('input',checkDescription);

let attributionElement=document.querySelector('#AttributionTextarea');
attributionElement.addEventListener('input',checkAttribution);

let middleSectionContent=document.getElementsByClassName('middleSectionContent')[0];
let middleSectionHeight=(middleSectionContent.getBoundingClientRect().height).toFixed(2);

document.getElementsByClassName('slider')[0].addEventListener('click',slider);

function slider(){
    let sliderButton=document.getElementsByClassName('sliderButton')[0];
    sliderButton.style.left=(sliderButton.style.left!='19px')?'19px':'0px';
    if(sliderButton.style.left=='0px') {
        middleSectionContent.style.height=middleSectionHeight+'px';
        setTimeout(()=>{
        middleSectionContent.style.height='auto';   
        },200);

    }
    else {
        middleSectionContent.style.height=((middleSectionContent.getBoundingClientRect().height).toFixed(2))+'px';
        setTimeout(()=>{
        middleSectionContent.style.height='40px';   
        },200);
    }
}

document.getElementsByClassName('submit')[0].addEventListener('click',changeConditionQueue);
document.getElementsByClassName('editPuzzleData')[0].addEventListener('click',editPuzzleData);

function changeConditionQueue(){
    let listedConditions = Array.from(document.querySelectorAll('.listedConditions'))
    let conditionElements=[];
    for(let i=0;i<listedConditions.length;i++) conditionElements.push(Array.from(listedConditions[i].children)[0].id);
    conditionElements=conditionElements.join('|');
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/updatePuzzleRawData.php','true');
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange= async function(){
        if(xhr.readyState==4){
        if(xhr.status>=200||xhr.status<=400){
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
        else if(xhr.responseText.trim()==='-2') {
            let element=document.querySelector('.instructionPanel');
            element.style.display='block';
            element.textContent="Only The Author Can Change the Puzzle. If you are the Author, Login Again.";   
            element.classList.add('vibrate');
            setTimeout(() => {
                element.style.display='none';
                element.classList.remove('vibrate');
            }, 3000);  
        }
        else if(xhr.responseText.trim()=='1'){
            showEditCompletePrompt("Puzzle Condition Queue Rearranged Successfully");
        }
        else console.log(xhr.responseText);
        }
    }
    }
    xhr.send('conditionElements='+conditionElements);
}

function editPuzzleData(){
    let theTitle=document.querySelector('input[name="title"]').value;
    let theDescrip=document.getElementById('DescriptionTextarea').value;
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

    updatePuzzleRawData(theDescrip,theTitle,theTags.join(','),attribution);
}


function updatePuzzleRawData(theDescrip,theTitle,listOfTags,attribution){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/updatePuzzleTitleData.php','true');
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange= async function(){
        if(xhr.readyState==4){
        if(xhr.status>=200||xhr.status<=400){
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
        else if(xhr.responseText.trim()==='-2') {
            let element=document.querySelector('.instructionPanel');
            element.style.display='block';
            element.textContent="Only The Author Can Change the Puzzle. If you are the Author, Login Again.";   
            element.classList.add('vibrate');
            setTimeout(() => {
                element.style.display='none';
                element.classList.remove('vibrate');
            }, 3000);  
        }
        else if(xhr.responseText.includes('|')){
            let link=xhr.responseText.split('|')[1];
            window.location.href="/puzzles/edit/"+link+".php";
        }
        else console.log(xhr.responseText);
        }
        else console.log(xhr.status);
    }
    }
    xhr.send('description='+theDescrip+'&title='+theTitle+'&tags='+listOfTags+'&attribution='+attribution);
}
