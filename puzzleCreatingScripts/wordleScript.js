var wordleArea=document.getElementsByClassName('wordle')[0];

var textAreaCorrect17,wordLengthCorrect17,textAreaLengthCorrect17;
textAreaCorrect17=wordLengthCorrect17=textAreaLengthCorrect17=true;


function resetWordleArea(){
    wordleArea.innerHTML="";
for(let i=0;i<wordlesize;i++){
    let rowElement=document.createElement('div');rowElement.classList.add('wordleRow');
    for(let j=0;j<wordlesize;j++){
        let boxElement = document.createElement('div');
        boxElement.classList.add('wordleBox');
        rowElement.appendChild(boxElement);
    }
    wordleArea.appendChild(rowElement);
}
wordleRows=document.querySelectorAll('.wordleRow');
}

switch(wordlesize){
case 4: words=wordsFour.split(', ');break;
case 5: words=wordsFive.split(', '); break;
case 6: words=wordsSix.split(', '); break;
case 7: words=wordsSeven.split(', '); break;
}
var word="";
var chosenWord="";

if(document.getElementById('wordToConsider').value!="") {
    chosenWord=document.getElementById('wordToConsider').value;
    wordlesize=chosenWord.length;
}

else chosenWord=words[Math.floor(Math.random()*words.length)];

resetWordleArea();

document.getElementById('wordToConsider').value=chosenWord;
chosenWord=chosenWord.toUpperCase();

document.addEventListener('keydown', async function(event) {
    if ((event.key.length === 1&&event.key.match(/[a-zA-Z]/))|| event.key === 'Enter'|| event.key === 'Backspace') { 
    if(currentRow>wordlesize) {currentRow=1; currentBox=1; resetWordleArea();}     
    if(currentBox-1<wordlesize&&(event.key!='Enter'&&event.key!='Backspace')){  
    wordleRows[currentRow-1].querySelectorAll('.wordleBox')[currentBox-1].innerHTML=event.key.toUpperCase();
    word+=event.key.toUpperCase();
    currentBox++;
    }

    if(currentBox>1&&event.key==='Backspace'){
        word=word.slice(0,word.length-1);
        wordleRows[currentRow-1].querySelectorAll('.wordleBox')[currentBox-2].innerHTML='';
        currentBox--;
    }
    if(currentBox==(wordlesize+1)&&event.key==='Enter')
        await lookForInputWords();
    }   
});


async function lookForInputWords(){
    let check= await checkinDictionary(word);
    if(!check) {
        let vibrateDiv=document.querySelector('.wordleWarning');
        vibrateDiv.style.display='block';
        vibrateDiv.classList.add('vibrate');

        setTimeout(()=>{
            vibrateDiv.classList.remove('vibrate');
            vibrateDiv.style.display='none';
        },1000)
        return;
}
    currentRow++;
    wordleWords.push(word);
    word="";
    currentBox=1;
    updateBoxesForResult();
}

function updateBoxesForResult(){
let selectedRow=document.querySelectorAll('.wordleRow')[currentRow-2];

let selectedWord=wordleWords[wordleWords.length-1];

for(let i=0;i<selectedWord.length;i++){
    setTimeout(()=>{selectedRow.querySelectorAll('.wordleBox')[i].style.scale='1.1';
        
    setTimeout(()=>{selectedRow.querySelectorAll('.wordleBox')[i].style.scale='1';
    
    if(chosenWord[i]==selectedWord[i])
    selectedRow.querySelectorAll('.wordleBox')[i].style.background='#08b308';
    else if(chosenWord.includes(selectedWord[i]))
    selectedRow.querySelectorAll('.wordleBox')[i].style.background='#e0e015';},500)    
    },500 + (i * 300));
}

}

var lowerMiddleSection = document.querySelector('.lowermiddleSection');
var targetElement = document.querySelectorAll('.wordleBox');
var targetElementArr=Array.from(targetElement);

var resizeObserver = new ResizeObserver(() => {
    const currentWidth = lowerMiddleSection.offsetWidth;
    if (currentWidth > 60*wordlesize*1.2) {
        targetElementArr.forEach((element)=>{
            element.style.fontSize = '30px'; 
            element.style.width ='50px';
            element.style.height = '50px';
        });
    } else {
        targetElementArr.forEach((element)=>{
        element.style.width = (currentWidth/(wordlesize+3))+'px';
        element.style.height = element.style.width;
        element.style.fontSize = ((currentWidth/(wordlesize+4))*0.565)+'px';
        })

    }
});

resizeObserver.observe(lowerMiddleSection);

function checkinDictionary(word){
    return new Promise((resolve,reject)=>{
    let xhr=new XMLHttpRequest();
    xhr.open("POST","checkForTheWordleWord.php","true");
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onreadystatechange=function(){
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText.length!=0){
            if(xhr.responseText==1) resolve(1);
            else resolve(0);
        }
        }
        else console.log("Error:"+xhr.status);
    }
    xhr.send("word="+word);
    });

}

function typeKey(char){
    const event = new KeyboardEvent('keydown', {
        key: char,
        code: `Key${char}`,
        charCode: char.charCodeAt(0),
        keyCode: char.charCodeAt(0), 
        bubbles: true,
    });
    document.dispatchEvent(event); 
}


checkboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');

updateParagraph();
document.getElementById('secondLine').innerHTML=document.getElementsByClassName('CustomConditionTextArea')[0].value;
if(checkboxes[0].checked)document.getElementById("canOrNot").innerHTML="cannot";
else document.getElementById("canOrNot").innerHTML="needs to";


if (document.querySelector('#theRange')) {   
    document.getElementById("theRange").addEventListener('input',function(){
    updateParagraph();
    })
}

function updateParagraph(){
    let para=document.getElementById('theRange').value;
    if(para.startsWith(',')||para.endsWith(',')||para.length>50||para==""||para.match(/[^0-9,-]/)||para.includes('--')||para.includes(',,')){
         document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
         textAreaCorrect17=false;
        }
    else{
        textAreaCorrect17=true;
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
        if(input.startsWith("0 to")) return "at the beginning of your password";
        if(input.endsWith(" to 0")) return "at the end of your password";
        if(input.startsWith(' to')) return "last "+input.slice(3)+" positions";
        if(input.endsWith('to ')) return input+" the end";
        return input;
    });
 
    para=para.length==1?para.join():para.join(', ');
    para=para.replace(/,(?=[^,]*$)/, ' and ');
    document.querySelectorAll('#mark')[1].innerHTML=para;
    
    if(para==="as a whole"||para.includes("at the end of your password")||para.includes("at the beginning of your password")){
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
        document.getElementById('secondLine').innerHTML=document.getElementsByClassName('CustomConditionTextArea')[0].value;
        if(currentLength>450){
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        textAreaLengthCorrect17=false;
        }
        else {
            textAreaLengthCorrect17=true;
            if(checkAllCorrect())    
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
});
}
    if(document.querySelector('#wordToConsider')){
    document.getElementById('wordToConsider').addEventListener('input',function(){
    const currentLength = document.getElementById('wordToConsider').value.length;
    if(currentLength>7){
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        wordLengthCorrect17=false;
    }
    else {
        wordLengthCorrect17=true;
        if(checkAllCorrect()) document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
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

function wordle(){
    if(!checkAllCorrect()) return;
        let wordToConsider=document.getElementById('wordToConsider').value;
        let theRange=document.getElementById('theRange').value;
        let description=document.getElementsByClassName('CustomConditionTextArea')[0].value;
        let checks=checkboxes[0].checked?"0":"1";
        let positionChecks=positionCheckboxes[0].checked?"0":"1";
    
    if(editMode){
        document.cookie="wordle"+wordleEditMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
        document.cookie="wordle"+wordleEditMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
        document.cookie="wordle"+wordleEditMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
        document.cookie="wordle"+wordleEditMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
        document.cookie="wordle"+wordleEditMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";
    }
    else{
        document.cookie="wordle"+wordleMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
        document.cookie="wordle"+wordleMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
        document.cookie="wordle"+wordleMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
        document.cookie="wordle"+wordleMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
        document.cookie="wordle"+wordleMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";
    }

    if(!editMode){
        let previousCustomConditionCookie=getCookie("FWP_Puzzle");
        previousCustomConditionCookie=previousCustomConditionCookie==""?"":previousCustomConditionCookie+"+";
        document.cookie="FWP_Puzzle="+previousCustomConditionCookie+"wordle"+wordleMarks+"; max-age=86400";
        addListItem("wordle"+wordleMarks);
        wordleMarks++;}
}

function checkAllCorrect(){
    return textAreaCorrect17&&wordLengthCorrect17&&textAreaLengthCorrect17;
}