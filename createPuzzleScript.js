addEventListenersToConditionClasses();
checkforLocalStorageItems();

let allowedConditions=fetchAllowedConditions();
let allowedImages=fetchAllowedImages();
let editMode=false;
/*
* For Wordle Puzzles
*/
let wordleWords=[];
let currentRow=1;
let currentBox=1;
let wordlesize=4+Math.floor(Math.random()*4);

let wordleRows;

let wordsFour="Bark, Blue, Chat, Dive, Fast, Gift, Hurt, Joke, Leap, Mine, Nest, Open, Quiz, Rain, Snow";
let wordsFive="Apple, Bread, Chair, Dance, Earth, Flute, Green, House, Ideal, Knife, Lemon, Mango, Night, Olive, Peach, Quilt, River, Smile, Tasty, Under, Water, Zebra, Blaze, Crisp, Dream, Eagle, Flame, Giant, Honey, Jumpy, Kites, Noble, Orbit, Quest, Shell, Trend, Unity, Vapor, Angel";
let wordsSix="Basket, Carrot, Orange, Sunset, Stream, Breeze, Gravel, Meadow, Energy, Bright, Forest, Flower, Branch, Sparkle, Little, Circle, Friend, Animal, Candle, Planet";
let wordsSeven="Picture, Example, Journey, Fantasy, Promise, Morning, Gateway, Lantern, Mystery, Harvest, Tension, Victory, Imagine, Trouble, Project, Theater, Elastic, College, Amazing";
let words="";

let arr=[];

let allowedMoves=[
    [1,3],
    [0,2,4],
    [1,5],
    [0,4,6],
    [1,3,5,7],
    [2,4,8],
    [3,7],
    [4,6,8],
    [5,7]
];

let userData2=[];
let userData=[];
/* 
For Image Sliding Puzzles
*/
let source;
let rows=3;
let cols=3;
let setBackgroundsSelf=true;
let sliceImageForFirstTime=false;
let size=80;

let width, height;
let childImages;
let data=[];

let imagePrefix=1+Math.floor(Math.random()*10)%5;
let dataURL=[];
let allowedWhiteBackgrounds=[];
let choosenTags=[];

let selectedImages=fetchSelectedImages();
let selectedConditions=fetchSelectedConditions();

//Review Puzzle
let tagInput, description, attributionElement, title;
let previousTagInputs="";

let customConditionMarks=getMarks("customCondition");
let customCharacterMappingMarks=getMarks("customCharacterMapping");
let containCharactersMarks=getMarks("containCharacters");
let containVowelsMarks=getMarks("containVowels");
let containConsonantsMarks=getMarks("containConsonants");
let vowelsMoreThanConsonantsMarks=getMarks("vowelsMoreThanConsonants");
let oddEvenVowelsConsonantsMarks=getMarks("oddEvenVowelsConsonants");
let notContainCharacterMoreMarks=getMarks("notContainCharacterMore");
let minimumMaximumLengthMarks=getMarks("minimumMaximumLength");
let notContainAnyCaseEnglishMarks=getMarks("notContainAnyCaseEnglish");
let camelCaseMarks=getMarks("camelCase");
let numbersMarks=getMarks("numbers");
let specialCharactersMarks=getMarks("specialCharacters");
let imageConditioningMarks=getMarks("imageConditioning");
let imageSlideConditioningMarks=getMarks("imageSlideConditioning");
let mathematicsMarks=getMarks("mathematics");
let wordleMarks=getMarks("wordle");


let customConditionEditMarks=0;
let customCharacterMappingEditMarks=0;
let containCharactersEditMarks=0;
let containVowelsEditMarks=0;
let containConsonantsEditMarks=0;
let vowelsMoreThanConsonantsEditMarks=0;
let oddEvenVowelsConsonantsEditMarks=0;
let notContainCharacterMoreEditMarks=0;
let minimumMaximumLengthEditMarks=0;
let notContainAnyCaseEnglishEditMarks=0;
let camelCaseEditMarks=0;
let numbersEditMarks=0;
let specialCharactersEditMarks=0;
let imageConditioningEditMarks=0;
let imageSlideConditioningEditMarks=0;
let mathematicsEditMarks=0;
let wordleEditMarks=0;

let cookieTimer=getCookie("FWP_Date");


if(getCookie('FWP_Puzzle')==="")
    document.getElementsByClassName('savePuzzlePrompt')[0].style.display='none';
else document.getElementsByClassName('savePuzzlePrompt')[0].style.display='block';

let conditionsClasses=document.getElementsByClassName('conditions');
conditionsClasses = Array.from(conditionsClasses);

let nonImageConditionsClasses = conditionsClasses.filter(element => 
    element.id !== 'imageConditioning'&&element.id !== 'imageSlideConditioning');

let imageConditionsClasses=conditionsClasses.filter(element => 
    element.id == 'imageConditioning'||element.id == 'imageSlideConditioning');

/*
* Making the left Section active or disabled based on the number of conditions or images
*/
if(selectedConditions>=allowedConditions){
    for(let i=0;i<nonImageConditionsClasses.length;i++)
        nonImageConditionsClasses[i].classList.add('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapper');
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "not-allowed";
    
}
else{
    for(let i=0;i<nonImageConditionsClasses.length;i++)
        nonImageConditionsClasses[i].classList.remove('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapper');
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "default";

}

if(selectedImages>=allowedImages){
    for(let i=0;i<imageConditionsClasses.length;i++)
        imageConditionsClasses[i].classList.add('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapperImage')
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "not-allowed";
    
}
else{
    for(let i=0;i<imageConditionsClasses.length;i++)
        imageConditionsClasses[i].classList.remove('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapperImage')
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "default";
}


let allowDataToLoad=false;
/*
There would never be data loaded from server for puzzle creating scripts.
Use local storage instead.
Variable is set to false for using only once.
There would be no further changes for this variable throughtout this script.
*/
let allowDataToLoadFromServer=false;
let conditionCheckboxes,containerCheckboxes,positionCheckboxes,characterCheckboxes,consonantCheckboxes,vowelCheckboxes,checkboxes,secondPositionCheckboxes,positionalOffsetCheckBoxes;
document.getElementsByClassName('conditionDiv')[0].addEventListener('click', function(event) {
    if (event.target.id) {
        fetchData(event.target.id);
    }
});

function fetchData(id){
    if(id.startsWith('imageConditioning')){
    let condWrapper=document.getElementsByClassName('conditions')[0];
    if(condWrapper.classList.contains('disabledCondition')) return;
    if(selectedImages>=allowedImages) return;
    }
    else if(id.startsWith('imageSlideConditioning')){
    let condWrapper=document.getElementsByClassName('conditions')[0];
        
    if(condWrapper.classList.contains('disabledCondition')) return;
    if(selectedImages>=allowedImages) return;
    }
    allowDataToLoad=false;
    editMode=false;
    document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML="";
    document.getElementsByClassName('lowermiddleSectionContent')[0].classList.add('spinner');
    
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'fetchConditionParagraphs.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementsByClassName('lowermiddleSectionContent')[0].classList.remove('spinner');
            document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML=this.responseText;
                
            loadScript(id);
                if(document.getElementsByClassName('applyConditionBtn')[0])
                    document.getElementsByClassName('applyConditionBtn')[0].addEventListener('click',()=>{
                        setTheCookieTimer();  
                })
            }        
    };
    xhr.send("id="+id);
}

function fetchDataFromList(id) {
    return new Promise((resolve, reject) => {
        document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML = "";
        document.getElementsByClassName('lowermiddleSectionContent')[0].classList.add('spinner');

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'fetchConditionParagraphs.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4) {
                document.getElementsByClassName('lowermiddleSectionContent')[0].classList.remove('spinner');
                if (xhr.status == 200) {
                    document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML = this.responseText;
                    resolve();
                    if(document.getElementsByClassName('applyConditionBtn')[0])
                        document.getElementsByClassName('applyConditionBtn')[0].addEventListener('click',()=>{
                            setTheCookieTimer();  
                    })
                } else {
                    reject('Failed to fetch data');
                }
            }
        };
        xhr.onerror = function() {
            reject('Network error');
        };
        xhr.send("id=" + id);
    });
}

function addCondition(id){
    if(selectedConditions>=allowedConditions) return;
    
    if(document.getElementsByClassName('savePuzzlePrompt')[0].innerHTML.trimEnd().length==0){
        document.getElementsByClassName('savePuzzlePrompt')[0].innerHTML='<p class="draftSavingTime">Draft saved</p><button class="reviewPuzzle">Review Puzzle</button>';
        document.getElementsByClassName('savePuzzlePrompt')[0].style.display='block';
        reviewPuzzleClick();
    }

    switch(id){
    case "customCondition": customCondition();break;
    case "customCharacterMapping": customCharacterMapping(); break;
    case "containCharacters": containCharacters();break;
    case "containVowels": containVowels();break;
    case "containConsonants": containConsonants();break;
    case "vowelsMoreThanConsonants": vowelsMoreThanConsonants(); break;
    case "oddEvenVowelsConsonants": oddEvenVowelsConsonants(); break;
    case "notContainCharacterMore": notContainCharacterMore(); break;
    case "notContainAnyCaseEnglish": notContainAnyCaseEnglish(); break;
    case "minimumMaximumLength": minimumMaximumLength(); break;
    case "camelCase": camelCase();break;
    case "numbers": numbers();break;
    case "specialCharacters": specialCharacters();break;
    case "mathematics": mathematics(); break;
    case "imageConditioning": {selectedImages++;imageConditioning();break;}
    case "imageSlideConditioning": {selectedImages++;imageSlideConditioning();break;} 
    case "wordle": wordle(); break;    
    }
    selectedConditions++;
    if(selectedConditions>=allowedConditions){
        for(let i=0;i<nonImageConditionsClasses.length;i++)
            nonImageConditionsClasses[i].classList.add('disabledCondition');
        let wrappers=document.getElementsByClassName('conditionWrapper')
        for(let i=0;i<wrappers.length;i++)
            wrappers[i].style.cursor = "not-allowed";
        
    }
    else{
        for(let i=0;i<nonImageConditionsClasses.length;i++)
            nonImageConditionsClasses[i].classList.remove('disabledCondition');
        let wrappers=document.getElementsByClassName('conditionWrapper')
        for(let i=0;i<wrappers.length;i++)
            wrappers[i].style.cursor = "default";
    
    }
    
    if(selectedImages>=allowedImages){
        for(let i=0;i<imageConditionsClasses.length;i++)
            imageConditionsClasses[i].classList.add('disabledCondition');
        let wrappers=document.getElementsByClassName('conditionWrapperImage')
        for(let i=0;i<wrappers.length;i++)
            wrappers[i].style.cursor = "not-allowed";
        
    }
    else{
        for(let i=0;i<imageConditionsClasses.length;i++)
            imageConditionsClasses[i].classList.remove('disabledCondition');
        let wrappers=document.getElementsByClassName('conditionWrapperImage')
        for(let i=0;i<wrappers.length;i++)
            wrappers[i].style.cursor = "default";
    }
}

function addListItem(id) {
    let idno = id.match(/\d+/);
    let idname = id.match(/[a-zA-Z]+/);

    idno = idno ? idno[0] : '';
    idname = idname ? idname[0] : '';

    var li = document.createElement('li');
    li.className = 'listedConditions';
    li.draggable = true;
    
    
    var divListedItems = document.createElement('div');
    divListedItems.className = 'listedItems';

    var largeDiv = document.createElement('div');
    largeDiv.id=id;

    var divText = document.createElement('div');

    switch(idname){
        case "customCondition": divText.textContent = 'Custom Condition Prompt '+idno; break;
        case "customCharacterMapping": divText.textContent = 'Custom Condition Prompt [Character Mapping] '+idno; break;
        case "containCharacters": divText.textContent = 'Contains [or Not] Character(s) '+idno; break;
        case "containVowels": divText.textContent = 'Contains [or Not] Vowels(s) '+idno; break;
        case "containConsonants": divText.textContent = 'Contains [or Not] Consonant(s) '+idno; break;
        case "vowelsMoreThanConsonants": divText.textContent = 'Vowels [More, Less or Equal] than/to Consonant(s) '+idno; break;
        case "oddEvenVowelsConsonants": divText.textContent = 'Odd [or Even] number of Vowel(s) [or Consonant(s)] '+idno; break;
        case "notContainAnyCaseEnglish": divText.textContent = 'Contains [or Not] English Alphabets of Any Case '+idno; break;
        case "notContainCharacterMore": divText.textContent = 'Contains [or Not] Characters More [or Less] than a Number of Times '+idno; break;
        case "minimumMaximumLength": divText.textContent = 'Minimum and Maximum Length of the Password '+idno; break;
        case "camelCase": divText.textContent = 'Camel/Snake/Pascal Case Conditioning '+idno; break;
        case "numbers": divText.textContent = 'Numbers Allowed [or Not] '+idno; break;
        case "specialCharacters": divText.textContent = 'Special Characters Allowed [or Not] '+idno; break;
        case "imageConditioning": divText.textContent = 'Condition Imposed by an Image '+idno; break;
        case "imageSlideConditioning": divText.textContent = 'Condition Imposed by Image Sliding '+idno; break;
        case "mathematics": divText.textContent = 'Condition Imposed by Mathematics '+idno; break;
        case "wordle": divText.textContent = 'Condition Imposed by Wordle '+idno; break;
    }

    var divEllipsisIcon = document.createElement('div');
    divEllipsisIcon.className = 'ellipsisIcon';
    divEllipsisIcon.innerHTML = '&#x283F;';

    var divFetchIcon = document.createElement('div');
    divFetchIcon.className = 'fetchIcon';
    divFetchIcon.id = idname+idno;
    divFetchIcon.textContent = 'i';
    divFetchIcon.setAttribute('title', 'Edit the Condition');


    var divRemoveIcon = document.createElement('div');
    divRemoveIcon.className = 'removeIcon';
    divRemoveIcon.id = idname+idno;
    divRemoveIcon.innerHTML = '&#x2716;';
    divRemoveIcon.setAttribute('title', 'Delete the Condition');

    var divImageIcon = document.createElement('div');
    divImageIcon.id=idname+idno;
    divImageIcon.className = 'imageIcon';
    divImageIcon.innerHTML='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6l96 0 32 0 208 0c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"/></svg>';
    divImageIcon.setAttribute('title', 'Condition contains an Image');

    divListedItems.appendChild(divText);
    divListedItems.appendChild(divEllipsisIcon);
    
    if(idname.includes('imageConditioning')||idname.includes('imageSlideConditioning')) 
    divListedItems.appendChild(divImageIcon);
    
    divListedItems.appendChild(divFetchIcon);
    divListedItems.appendChild(divRemoveIcon);

    largeDiv.appendChild(divListedItems);

    li.appendChild(largeDiv);

    var listContainer = document.getElementsByClassName("sortedConditionList")[0];
    listContainer.appendChild(li);
    addEventListenersToConditionClasses();
}



function loadScript(id) {
    return new Promise((resolve) => {
        var script = document.createElement('script');
        script.src = "puzzleCreatingScripts/"+id + "Script.js";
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

    let idsOfRearrangedItems;
    let listedItemsAfterSorting;
    
    const initSortableList = (e) => {
        e.preventDefault();
        idsOfRearrangedItems=[];
        const draggingItem = document.querySelector(".dragging");
        let siblings = [...sortableList.querySelectorAll(".listedConditions:not(.dragging)")];
        
        let clientY = e.clientY ?? e.touches[0].clientY;
        let nextSibling = siblings.find(sibling => {
            return clientY + window.scrollY - 120 <= sibling.offsetTop + 20;
        });

        sortableList.insertBefore(draggingItem, nextSibling);
        listedItemsAfterSorting=sortableList.querySelectorAll("li");
        
        for(let i=0;i<listedItemsAfterSorting.length;i++){
        idsOfRearrangedItems.push(listedItemsAfterSorting[i].querySelector('div').id);    
        }
        
        idsOfRearrangedItems=idsOfRearrangedItems.join('+');
        console.log(idsOfRearrangedItems);
        document.cookie="FWP_Puzzle="+idsOfRearrangedItems+"; max-age=3153600";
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

async function fetchDatafromCookie(id){
    removeAllScripts();
    allowDataToLoad=true;
    editMode=true;
if(id.startsWith('customCondition')){
    customConditionEditMarks=id.slice('customCondition'.length);
    await fetchDataFromList("customCondition");
    document.getElementById('wordToConsider').value=getCookie(id+'.wordToConsider');
    document.getElementsByClassName('CustomConditionTextArea')[0].value=getCookie(id+'.description');
    document.getElementById('theRange').value=getCookie(id+'.theRange');
    let checks=getCookie(id+'.checks');
    let positionChecks=getCookie(id+'.positionChecks');
    let checkboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    await loadScript('customCondition');
}
else if(id.startsWith('customCharacterMapping')){
    customCharacterMappingEditMarks=id.slice('customCharacterMapping'.length);
    await fetchDataFromList("customCharacterMapping");
    document.getElementById('charactersToConsider').value=getCookie(id+".charactersToConsider");
    document.getElementById('positionsToConsider').value=getCookie(id+".positionsToConsider");
    document.getElementsByClassName('customCharacterMappingTextArea')[0].innerHTML=getCookie(id+".conditionImposed")+'\n'+getCookie(id+".description");
    
    let positionCheckboxes=document.querySelectorAll('input[name="position"]');
    let positionChecks=getCookie(id+".positionChecks");;
    
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;

    await loadScript('customCharacterMapping');
}
else if(id.startsWith('containCharacters')){
    containCharactersEditMarks=id.slice('containCharacters'.length);
    await fetchDataFromList("containCharacters");
    document.getElementById('charactersToConsider').value=getCookie(id+".charactersToConsider");
    document.getElementById('positionsToConsider').value=getCookie(id+".positionsToConsider");
    let containChecks=getCookie(id+'.containChecks');
    let positionChecks=getCookie(id+'.positionChecks');
    let containerCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    containerCheckboxes[containChecks == '0' ? 0 : 1].checked = true;
    containerCheckboxes[containChecks == '0' ? 1 : 0].checked = false;
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    await loadScript('containCharacters');
}
else if(id.startsWith('containVowels')){
    containVowelsEditMarks=id.slice('containVowels'.length);
    await fetchDataFromList("containVowels");
    document.querySelectorAll('input[name="vowelsPos"]').value=getCookie(id+".charactersToConsider");
    let checkedVowels=getCookie(id+'.checkedVowels');
    let checkedCanOrNot=getCookie(id+'.checkedCanOrNot');
    let checkedPositions = getCookie(id+".checkedPositions");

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
    
    await loadScript('containVowels');
}

else if(id.startsWith('containConsonants')){
    containConsonantsEditMarks=id.slice('containConsonants'.length);
    
    await fetchDataFromList("containConsonants");
    document.querySelectorAll('input[name="consonantsPos"]').value=getCookie(id+".charactersToConsider");
    let checkedConsonants=getCookie(id+'.checkedConsonants');
    let checkedCanOrNot=getCookie(id+'.checkedCanOrNot');
    let checkedPositions = getCookie(id+".checkedPositions");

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
    await loadScript('containConsonants');
}

else if(id.startsWith('vowelsMoreThanConsonants')){
    
    vowelsMoreThanConsonantsEditMarks=id.slice('vowelsMoreThanConsonants'.length);
    await fetchDataFromList("vowelsMoreThanConsonants");
    
    document.querySelector('input[type="number"]').value=getCookie(id+".difference");
    document.querySelector('input[name="range"]').value=getCookie(id+".conditionPositions");

    let checkedCondition=getCookie(id+'.checkedCondition');
    let checkedPosition=getCookie(id+'.position');
    
    
    let conditionCheckboxes = document.querySelectorAll('input[name="condition"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <= 2; i++)    conditionCheckboxes[i].checked = false;
    
    if(checkedCondition!='-1')conditionCheckboxes[checkedCondition*1].checked = true;
    positionCheckboxes[checkedPosition*1].checked = true;
    
    await loadScript('vowelsMoreThanConsonants');
}

else if(id.startsWith('oddEvenVowelsConsonants')){
    oddEvenVowelsConsonantsEditMarks=id.slice('oddEvenVowelsConsonants'.length);
    await fetchDataFromList("oddEvenVowelsConsonants");
    document.querySelector('input[name="range"]').value=getCookie(id+".range");

    let vowelConditions=getCookie(id+'.vowelCond');
    let consonantConditions=getCookie(id+'.constCond');
    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    if(vowelConditions*1!=-1)characterCheckboxes[vowelConditions*1].checked = true;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;
    if(consonantConditions*1!=-1)positionCheckboxes[consonantConditions*1].checked = true;
    await loadScript('oddEvenVowelsConsonants');

}

else if(id.startsWith('notContainAnyCaseEnglish')){
    notContainAnyCaseEnglishEditMarks=id.slice('notContainAnyCaseEnglish'.length);
    await fetchDataFromList("notContainAnyCaseEnglish");
    
    document.querySelector('input[name="range"]').value=getCookie(id+".range");
    let vowelConditions=getCookie(id+'.vowelCond');
    let consonantConditions=getCookie(id+'.constCond');
    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    if(vowelConditions!='-1')characterCheckboxes[vowelConditions*1].checked = true;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;
    if(consonantConditions!='-1')positionCheckboxes[consonantConditions*1].checked = true;
    await loadScript('notContainAnyCaseEnglish');
}
else if(id.startsWith('notContainCharacterMore')){
    notContainAnyCaseEnglishEditMarks=id.slice('notContainCharacterMore'.length);
    await fetchDataFromList("notContainCharacterMore");
    
    document.querySelector('input[name="range"]').value=getCookie(id+".range");
    document.querySelector('input[name="character"]').value=getCookie(id+".character");
    document.querySelector('input[type="number"]').value=getCookie(id+".number");

    let vowelConditions=getCookie(id+'.numberCond');
    let offsetConditions=getCookie(id+'.offsetPosition');

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionalOffsetCheckBoxes = document.querySelectorAll('input[name="positionOffset"]');

    for (let i = 0; i <4; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <2; i++) positionalOffsetCheckBoxes[i].checked = false;

    if(vowelConditions!='-1') characterCheckboxes[vowelConditions*1].checked = true;
    positionalOffsetCheckBoxes[offsetConditions*1].checked=true;

    
    await loadScript('notContainCharacterMore');
}

else if(id.startsWith('minimumMaximumLength')){
    minimumMaximumLengthEditMarks=id.slice('minimumMaximumLength'.length);
    await fetchDataFromList("minimumMaximumLength");
    document.querySelector('input[type="number"]').value=getCookie(id+".length");

    let vowelConditions=getCookie(id+'.cond');
    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    characterCheckboxes[vowelConditions*1].checked = true;
    await loadScript('minimumMaximumLength'); 
}

else if(id.startsWith('camelCase')){
    await fetchDataFromList("camelCase");
    camelCaseEditMarks=id.trim().slice('camelCase'.length);
    document.querySelector('input[name="words"]').value=getCookie(id+".words");
    document.querySelectorAll('#mark')[1].innerHTML=getCookie(id+".words");
    let vowelConditions=getCookie(id+'.cond');
    let positionConditions=getCookie(id+'.cases');

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <3; i++) positionCheckboxes[i].checked = false;

    characterCheckboxes[vowelConditions*1].checked = true;
    positionCheckboxes[positionConditions*1].checked=true;
    document.querySelectorAll('#mark')[0].innerHTML=vowelConditions[0]=="0"?"cannot contain":"need to contain";
    document.querySelectorAll('#mark')[2].innerHTML=(positionConditions[0]=="0"?"camel case":positionConditions[1]=="0"?"snake case":"pascal case");
    await loadScript('camelCase'); 
}
else if(id.startsWith('numbers')){
    numbersEditMarks=id.slice('numbers'.length);
    await fetchDataFromList("numbers");
    document.getElementById('charactersToConsider').value=getCookie(id+".numbers");
    document.querySelector('input[name="numbersPos"]').value=getCookie(id+".numberPositions");
    document.querySelectorAll('#mark')[1].innerHTML=returnEditedNumbersPosToList(getCookie(id+".numberPositions"));
    let numberConditions=getCookie(id+'.checkedCanOrNot');
    let positionConditions=getCookie(id+'.checkedPositions');

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;

    characterCheckboxes[numberConditions*1].checked = true;
    positionCheckboxes[positionConditions*1].checked=true;
    document.querySelector('#canOrNot').innerHTML=numberConditions[0]=="0"?"has to contain":"cannot contain any numbers but";
    document.querySelectorAll('#positionalText').innerHTML=(positionConditions[0]=="0"?"starting from the beginning":"starting from the end");
    await loadScript('numbers'); 

}

else if(id.startsWith('specialCharacters')){
    specialCharactersEditMarks=id.slice('specialCharacters'.length);
    await fetchDataFromList("specialCharacters");
    document.getElementById('charactersToConsider').value=getCookie(id+".specialCharacters");
    document.querySelector('input[name="specialCharactersPos"]').value=getCookie(id+".spCharactersPositions");
    document.querySelectorAll('#mark')[1].innerHTML=returnEditedNumbersPosToList(getCookie(id+".spCharactersPositions"));
    
    let numberConditions=getCookie(id+'.checkedCanOrNot');
    let positionConditions=getCookie(id+'.checkedPositions');

    let characterCheckboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    for (let i = 0; i <2; i++) characterCheckboxes[i].checked = false;
    for (let i = 0; i <2; i++) positionCheckboxes[i].checked = false;

    characterCheckboxes[numberConditions*1].checked = true;
    positionCheckboxes[positionConditions*1].checked=true;
    document.querySelector('#canOrNot').innerHTML=numberConditions[0]=="0"?"has to contain":"cannot contain any Special Characters but";
    document.querySelectorAll('#positionalText').innerHTML=(positionConditions[0]=="0"?"starting from the beginning":"starting from the end");
    await loadScript('specialCharacters'); 
}

else if(id.startsWith('imageConditioning')){
    
    imageConditioningEditMarks=id.slice('imageConditioning'.length);
    await fetchDataFromList("imageConditioning");

    document.getElementById('wordToConsider').value=getCookie(id+'.wordToConsider');
    document.getElementsByClassName('ImageConditioningTextArea')[0].value=getCookie(id+'.description');
    document.getElementById('theRange').value=getCookie(id+'.theRange');
    let checks=getCookie(id+'.checks');
    let positionChecks=getCookie(id+'.positionChecks');

    let checkboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;

    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
    await loadScript('imageConditioning');
}

else if(id.startsWith('mathematics')){
    mathematicsEditMarks=id.slice('mathematics'.length);
    await fetchDataFromList("mathematics");

    document.getElementById('wordToConsider').value=getCookie(id+'.wordToConsider');
    document.getElementsByClassName('CustomConditionTextArea')[0].value=getCookie(id+'.description');
    document.getElementById('theRange').value=getCookie(id+'.theRange');
    let checks=getCookie(id+'.checks');
    let positionChecks=getCookie(id+'.positionChecks');

    let checkboxes = document.querySelectorAll('input[name="container"]');
    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');
    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;

    MathJax.typeset();
    await loadScript('mathematics');
}

else if(id.startsWith('imageSlideConditioning')){
    imageSlideConditioningEditMarks=id.slice('imageSlideConditioning'.length);
    let cookieRows=3; let cookieCols=3;
    setBackgroundsSelf=false;
    await fetchDataFromList("imageSlideConditioning");
    if(getCookie(id)!=""){
        let tempArr=[];
        let setUpImage=getCookie(id);

        if(setUpImage.trim()=="MultipleImage"||setUpImage.trim()=="OneImage"){

        let myContainer=document.getElementsByClassName('multipleImageViews')[0];
        document.getElementsByClassName('container')[0].remove();

        myContainer.innerHTML="";

        for(let i=0;i<cookieRows*cookieCols;i++)tempArr.push(i);
        tempArr=shuffleMyArray(tempArr);

        let fromCookieData=[];
        for(let i=1; i<cookieCols*cookieRows;i++)
            fromCookieData.push(localStorage.getItem('imagePieces'+imageSlideConditioningEditMarks+'|'+i));
        for (let i=1, j=0;i <= cookieCols*cookieRows; i++,j++) {
            const div = document.createElement('div');
            div.classList.add('grid-item');
            
            if(tempArr[i-1]==8){
            div.style.background='white';
            div.classList.add('target');
            targetDiv=div;
            targetIndex=i;
            }
            else div.style.background='url('+fromCookieData[tempArr[i-1]]+')';
            userData2[j]=fromCookieData[tempArr[i-1]];

            div.style.width=size+"px";
            div.style.height=size+"px";
            myContainer.appendChild(div);
          }
          userData2=userData2.filter(Boolean);
          addPreListeners();
          
          document.getElementById('wordToConsider').value=getCookie(id+'.wordToConsider');
          document.getElementsByClassName('CustomConditionTextArea')[0].value=getCookie(id+'.description');
          document.getElementById('theRange').value=getCookie(id+'.theRange');
          let checks=getCookie(id+'.checks');
          let positionChecks=getCookie(id+'.positionChecks');
      
          let checkboxes = document.querySelectorAll('input[name="container"]');
          checkboxes[checks == '0' ? 0 : 1].checked = true;
          checkboxes[checks == '0' ? 1 : 0].checked = false;
          let positionCheckboxes = document.querySelectorAll('input[name="position"]');
          positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
          positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;
        
          document.getElementById('secondLine').innerHTML=getCookie(id+'.description');
        }
    }

    await loadScript('imageSlideConditioning');
}
else if(id.startsWith('wordle')){
    wordleEditMarks=id.slice('wordle'.length);
    await fetchDataFromList("wordle");
    
    document.getElementById('wordToConsider').value=getCookie(id+'.wordToConsider');
    document.getElementsByClassName('CustomConditionTextArea')[0].value=getCookie(id+'.description');
    document.getElementById('theRange').value=getCookie(id+'.theRange');
    let checks=getCookie(id+'.checks');
    let positionChecks=getCookie(id+'.positionChecks');


    let checkboxes = document.querySelectorAll('input[name="container"]');
    let positionCheckboxes = document.querySelectorAll('input[name="position"]');

    checkboxes[checks == '0' ? 0 : 1].checked = true;
    checkboxes[checks == '0' ? 1 : 0].checked = false;

    positionCheckboxes[positionChecks == '0' ? 0 : 1].checked = true;
    positionCheckboxes[positionChecks == '0' ? 1 : 0].checked = false;

    await loadScript('wordle');
}
    let applyBtn=document.getElementsByClassName('applyConditionBtn')[0];
    applyBtn.innerHTML="Edit Condition";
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
 */
function removeDatafromCookie(id){
selectedConditions--;

if(id.startsWith('customCondition')){
    document.cookie=id+".wordToConsider=0; max-age=-1";
    document.cookie=id+".theRange=0; max-age=-1";
    document.cookie=id+".description=0; max-age=-1";
    document.cookie=id+".checks=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1";

}
else if(id.startsWith('customCharacterMapping')){
    document.cookie=id+".charactersToConsider=0; max-age=-1";
    document.cookie=id+".positionsToConsider=0; max-age=-1";
    document.cookie=id+".description=0; max-age=-1";
    document.cookie=id+".conditionImposed=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1";

}
else if(id.startsWith('containCharacters')){
    document.cookie=id+".charactersToConsider=0; max-age=-1";
    document.cookie=id+".positionsToConsider=0; max-age=-1";
    document.cookie=id+".containChecks=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1";

}
else if(id.startsWith('containVowels')){
    document.cookie=id+".vowelPositions=0; max-age=-1";
    document.cookie=id+".checkedVowels=0; max-age=-1";
    document.cookie=id+".checkedCanOrNot=0; max-age=-1";
    document.cookie=id+".checkedPositions=0; max-age=-1";  

}
else if(id.startsWith('containConsonants')){
    document.cookie=id+".consonantPositions=0; max-age=-1";
    document.cookie=id+".checkedConsonants=0; max-age=-1";
    document.cookie=id+".checkedCanOrNot=0; max-age=-1";
    document.cookie=id+".checkedPositions=0; max-age=-1";  

}

else if(id.startsWith("vowelsMoreThanConsonants")){
    document.cookie=id+".conditionPositions=0; max-age=-1";
    document.cookie=id+".difference=0; max-age=-1";
    document.cookie=id+".checkedCondition=0; max-age=-1"; 
    document.cookie=id+".position=0; max-age=-1";        
 
}

else if(id.startsWith("oddEvenVowelsConsonants")){
    document.cookie=id+".vowelCond=0; max-age=-1";
    document.cookie=id+".positionCond=0; max-age=-1";
    document.cookie=id+".range=0; max-age=-1";
    document.cookie=id+".constCond=0; max-age=-1";        
}

else if(id.startsWith("notContainAnyCaseEnglish")){
    document.cookie=id+".vowelCond=0; max-age=-1";
    document.cookie=id+".range=0; max-age=-1";
    document.cookie=id+".constCond=0; max-age=-1"; 
    document.cookie=id+".positionCond=0; max-age=-1";        
}

else if(id.startsWith('notContainCharacterMore')){
    document.cookie=id+".numberCond=0; max-age=-1";
    document.cookie=id+".range=0; max-age=-1"; 
    document.cookie=id+".character=0; max-age=-1"; 
    document.cookie=id+".number=0; max-age=-1"; 
    document.cookie=id+".offsetPosition=0; max-age=-1"; 
}

else if(id.startsWith('minimumMaximumLength')){
  document.cookie=id+".cond=0; max-age=-1";
  document.cookie=id+".length=0; max-age=-1"; 
}

else if(id.startsWith('camelCase')){
    document.cookie=id+".cond=0; max-age=-1";
    document.cookie=id+".cases=0; max-age=-1"; 
    document.cookie=id+".words=0; max-age=-1";  
}

else if(id.startsWith('numbers')){
    document.cookie=id+".numberPositions=0; max-age=-1";
    document.cookie=id+".numbers=0; max-age=-1";
    document.cookie=id+".checkedCanOrNot=0; max-age=-1";
    document.cookie=id+".checkedPositions=0; max-age=-1";   
} 

else if(id.startsWith('specialCharacters')){
    document.cookie=id+".spCharactersPositions=0; max-age=-1";
    document.cookie=id+".specialCharacters=0; max-age=-1";
    document.cookie=id+".checkedCanOrNot=0; max-age=-1";
    document.cookie=id+".checkedPositions=0; max-age=-1";
} 

else if(id.startsWith('imageConditioning')){
    document.cookie=id+".wordToConsider=0; max-age=-1";
    document.cookie=id+".theRange=0; max-age=-1";
    document.cookie=id+".description=0; max-age=-1";
    document.cookie=id+".checks=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1"; 
    selectedImages--;   
}
else if(id.startsWith('mathematics')){
    document.cookie=id+".wordToConsider=0; max-age=-1";
    document.cookie=id+".theRange=0; max-age=-1";
    document.cookie=id+".description=0; max-age=-1";
    document.cookie=id+".checks=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1"; 
}
else if(id.startsWith('imageSlideConditioning')){
    document.cookie=id+".wordToConsider=0; max-age=-1";
    document.cookie=id+".theRange=0; max-age=-1";
    document.cookie=id+".description=0; max-age=-1";
    document.cookie=id+".checks=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1";
    selectedImages--;
    clearPartialLocalStorage(id);  
}

if(id.startsWith('wordle')){
    document.cookie=id+".wordToConsider=0; max-age=-1";
    document.cookie=id+".theRange=0; max-age=-1";
    document.cookie=id+".description=0; max-age=-1";
    document.cookie=id+".checks=0; max-age=-1";
    document.cookie=id+".positionChecks=0; max-age=-1";
}

removeListItems(id);
if(selectedConditions>=allowedConditions){
    for(let i=0;i<nonImageConditionsClasses.length;i++)
        nonImageConditionsClasses[i].classList.add('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapper')
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "not-allowed";
    
}
else{
    for(let i=0;i<nonImageConditionsClasses.length;i++)
        nonImageConditionsClasses[i].classList.remove('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapper')
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "default";

}

if(selectedImages>=allowedImages){
    for(let i=0;i<imageConditionsClasses.length;i++)
        imageConditionsClasses[i].classList.add('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapperImage')
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "not-allowed";
    
}
else{
    for(let i=0;i<imageConditionsClasses.length;i++)
        imageConditionsClasses[i].classList.remove('disabledCondition');
    let wrappers=document.getElementsByClassName('conditionWrapperImage')
    for(let i=0;i<wrappers.length;i++)
        wrappers[i].style.cursor = "default";
}

changeTheCookie(id);
if(getCookie('FWP_Puzzle')==""){
    document.getElementsByClassName('savePuzzlePrompt')[0].style.display='none';
    document.cookie="FWP_Date=;max-age=-1";
}
else document.getElementsByClassName('savePuzzlePrompt')[0].style.display='block';


}

function changeTheCookie(id){
    let theCookie=getCookie("FWP_Puzzle");
    theCookie=theCookie.replace(id,'');
    theCookie=theCookie.replace('++','+');
    if(theCookie.startsWith('+'))theCookie=theCookie.slice(1);
    if(theCookie.endsWith('+'))theCookie=theCookie.slice(0,-1);

    document.cookie="FWP_Puzzle="+theCookie+";max-age=31536000";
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

let hoverTimeout;

function removeListItems(id) {
    const listedConditionsItems = document.querySelectorAll('li.listedConditions');
    listedConditionsItems.forEach(item => {
    const firstDiv = item.querySelector('div');
  if (firstDiv && firstDiv.id==id) item.remove();
});
    
}

function fetchAllowedConditions(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/fetchNumberOfAllowedConditions.php',true);
    xhr.onreadystatechange=function(){
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.readyState==4)
                return xhr.responseText;
        }
    }
    xhr.send();
}
function fetchAllowedImages(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/fetchNumberOfAllowedImages.php',true);
    xhr.onreadystatechange=function(){
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.readyState==4)
                return xhr.responseText;
        }
    }
    xhr.send();
}

function fetchSelectedConditions(){
    let fwpCookies=getCookie("FWP_Puzzle");
    if(fwpCookies=="") return 0;
    fwpCookies=fwpCookies.split('+');
    return fwpCookies.length;
}

function fetchSelectedImages(){
    let fwpCookies=getCookie("FWP_Puzzle");
    if(fwpCookies=="") return 0;
    fwpCookies=fwpCookies.split('+');
    let count=0;

    for(let i=0;i<fwpCookies.length;i++){
        if(fwpCookies[i].startsWith("imageConditioning")||fwpCookies[i].startsWith('imageSlideConditioning'))
            count++;
    }
    return count;
}

function getMarks(id){
    let fwpCookies=getCookie("FWP_Puzzle");
    if(fwpCookies=="") return 1;
    fwpCookies=fwpCookies.split('+');
    let selectedCookies=[];
    let selectedCookiesMarks=[];
    
    for(let i=0;i<fwpCookies.length;i++){
        if(fwpCookies[i].startsWith(id))
            selectedCookies.push(fwpCookies[i]);
    }
    
    if(selectedCookies.length==0) return 1;

    for(let i=0;i<selectedCookies.length;i++)
        selectedCookiesMarks[i]=selectedCookies[i].match(/\d+/)[0];
    selectedCookiesMarks=selectedCookiesMarks.sort((a, b) => b - a);
    
    return selectedCookiesMarks[0]*1+1;
}
if(document.getElementsByClassName('reviewPuzzle')[0])  reviewPuzzleClick();

function reviewPuzzleClick(){
    document.getElementsByClassName('reviewPuzzle')[0].addEventListener('click',()=>{
        document.getElementsByClassName('lowermiddleSectionContent')[0].classList.add('slideLeft');
        
        setTimeout(() => {
            document.getElementsByClassName('lowermiddleSectionContent')[0].innerHTML="";
            document.getElementsByClassName('lowermiddleSectionContent')[0].classList.remove('slideLeft');
            fetchData('reviewPuzzle');
            choosenTags=[];
            previousTagInputs="";
        }, 400);
        
        })
}

window.addEventListener('resize', function() {
    if (window.innerWidth > 800) {
        var element = document.getElementsByClassName('rightSection')[0];
        if (element.style.width === '0px') {
            element.style.width = '';
        }
    }
});

function setTheCookieTimer(){
    if(cookieTimer==""){
        let now = new Date();
        let hours = now.getUTCHours();
        let minutes = now.getUTCMinutes();
        let seconds = now.getUTCSeconds();
        let timeString = `${hours}:${minutes}:${seconds}`;
        document.cookie = `FWP_Date=${timeString};max-age=86400`;
    }
}

function shuffleMyArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

function addPreListeners(){
    let container=document.getElementsByClassName('multipleImageViews')[0];
    document.getElementsByClassName('multipleImageViews')[0].addEventListener('click',(e)=>{
    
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

document.addEventListener('click', function(event) {
    const leftSection = document.querySelector('.leftSection');
    const leftSectionBtn = document.querySelector('.leftSectionBtn');

    if (!leftSection.contains(event.target)&&window.getComputedStyle(leftSection).position=="absolute"&&!leftSectionBtn.contains(event.target)) {
        leftSection.style.width = '0';
        setTimeout(()=>{leftSectionBtn.querySelector('img').style.visibility='visible'},300);
    }
});

function checkforLocalStorageItems(){
    if(getCookie('FWP_Puzzle')==''){
        for (let i = 0; i < localStorage.length; i++) {
            let key = localStorage.key(i);
            if(key.trim().includes('imagePieces'))
                localStorage.removeItem(key);
            else if(key.includes('savedImage'))
                localStorage.removeItem(key);
        }
    }
}

function clearPartialLocalStorage(id){
    for (let i = 0; i < localStorage.length; i++) {
        let key = localStorage.key(i);
        if(key.trim().includes(id)) localStorage.removeItem(key);
    }
}

function showEditCompletePrompt(){
    let updateDiv=document.createElement('div');
    updateDiv.classList.add('editComplete');
    updateDiv.innerHTML="<div>Condition Successfully Edited</div><div class='bar'></div>";
    if(!document.getElementsByClassName('editComplete')[0])  {
    document.getElementsByTagName('body')[0].appendChild(updateDiv);
    setTimeout(()=>{
    updateDiv.style.right='50px';
    },50);
    document.getElementsByClassName('bar')[0].classList.add('bar-change');
    setTimeout(()=>{
    document.getElementsByClassName('bar')[0].classList.remove('bar-change');
    },1500);}
}