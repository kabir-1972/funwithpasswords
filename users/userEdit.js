let linkCount=0;
let linkTexts=[];
let linksWithTexts=[];
let foundLinkIndexes=[];

let fullURL = window.location.href;
fullURL=fullURL.split('/');
fullURL=fullURL[fullURL.length-1].split('.');
const username='user'+fullURL[0];

window.addEventListener('DOMContentLoaded', () => {
    let xhr = new XMLHttpRequest();
    xhr.open('POST', '/users/getLinksForEdit.php', true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded')
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status >= 200 && xhr.status <=400) {
                if(xhr.responseText.length!=0){
                let data=JSON.parse(xhr.responseText);
                let aboutLinks=data["aboutLinks"];
                let aboutLinksText=data["aboutLinksText"];
                aboutLinks=aboutLinks.split('|');
                aboutLinksText=aboutLinksText.split('|');
                linkTexts=aboutLinks;
                linksWithTexts=aboutLinksText;
                linkCount=linkTexts.length;
                manualLink();}
            } else {
                console.error('Error:', xhr.responseText);
            }
        }
    };
    xhr.send('username='+username);
});

manualBold();
manualItalic();
manualUnderline();
manualBold();
manualBlockquote();
manualHeading();
manualHorizontalBar();

document.getElementById('fileInput').addEventListener('change', checkUpdateImage);
document.getElementsByClassName('imageDropper')[0].addEventListener("dragover",function(e){
    e.preventDefault();
});
document.getElementsByClassName('imageDropper')[0].addEventListener("drop",function(e){
    e.preventDefault();
    let theFiles=document.getElementById('fileInput');
    theFiles.files=e.dataTransfer.files;
    checkUpdateImage();
});

let pureInput="";

function checkUpdateImage(){
    let theFiles=document.getElementById('fileInput');

        const file = theFiles.files[0]; 
            const maxSize = 5 * 1024 * 1024;     
        if (file) {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Only JPG, PNG, and WebP formats are allowed.');
                theFiles.value = '';
                return;
            }
            else if (file.size > maxSize) {
                alert('File size must be less than 5MB.');
                theFiles.value = '';
            }
            else {
            const imgLink=URL.createObjectURL(file);
            document.getElementsByClassName('imageView')[0].style.display="block";
            document.getElementsByClassName('imageView')[0].src=imgLink;
}
}
}

document.querySelector('.buttonParent button').addEventListener('click',sendPhoto);

function sendPhoto(){
        const fileInput = document.getElementById('fileInput');
        const file = fileInput.files[0];

        if (file) {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('username', username);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '/users/uploadProfileImage.php', true);

            xhr.onload = function () {
                if (xhr.status === 200) {
                    if(xhr.responseType=='1')
                        console.log('1');
                } else {
                    console.error('Error:', (xhr.statusText));
                }
            };

            xhr.onerror = function () {
                console.error('Request failed');
            };

            xhr.send(formData);
        }
}
let selectedText="";
let cursorStart="";
let cursorEnd="";

document.getElementsByClassName('textArea')[0].addEventListener('click',()=>{
    cursorStart=document.getElementsByClassName('textArea')[0].selectionStart;
});
document.getElementsByClassName('textArea')[0].addEventListener('input',()=>{
    let userInput=document.getElementsByClassName('textArea')[0].value;
    pureInput=userInput;
    userInput=userInput.replaceAll('<','&lt;');
    userInput=userInput.replaceAll('>','&gt;');
    userInput=userInput.replaceAll('\n\n','<br>');
    document.getElementsByClassName('outputTextArea')[0].innerHTML=userInput;
    manualBold();
    manualItalic();
    manualUnderline();
    manualBlockquote();
    manualHeading();
    manualHorizontalBar();
    manualLink();
    cursorStart=document.getElementsByClassName('textArea')[0].selectionStart;
});

document.getElementsByClassName('textArea')[0].addEventListener('select',()=>{
    let input=document.getElementsByClassName('textArea')[0];
    cursorStart=input.selectionStart;
    cursorEnd=input.selectionEnd;
});

let fontStyles=document.querySelectorAll('.toolset');
fontStyles.forEach((fontstyle,index)=>{
if(index==0){
    let imageBtns=fontstyle.querySelectorAll('img');
    imageBtns[0].addEventListener('click',bold);
    imageBtns[1].addEventListener('click',italic);
    imageBtns[2].addEventListener('click',underline);
}
else if(index==1){
    let imageBtns=fontstyle.querySelectorAll('img');
    imageBtns[0].addEventListener('click',()=>{
    let hyperLinkAddress=document.getElementsByClassName('hyperLinkAddress')[0];
    hyperLinkAddress.style.display=(hyperLinkAddress.style.display=='block'?'none':'block');   
    });
    imageBtns[1].addEventListener('click',blockquote);
}
else if(index==2){
    let imageBtns=fontstyle.querySelectorAll('img');
    imageBtns[0].addEventListener('click',heading);
    imageBtns[1].addEventListener('click',horizontal);
}
});

function bold(){
    if(!cursorStart&&!cursorEnd&&cursorStart==cursorEnd) return;
    
    let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
    inputText=inputText.slice(0, cursorStart) + '**' + inputText.slice(cursorStart);
    inputText=inputText.slice(0, cursorEnd+2) + '**' + inputText.slice(cursorEnd+2);

    document.getElementsByClassName('textArea')[0].innerHTML=inputText;
    document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
    manualBold();
}

function manualBold(){
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;
    let occurrenceCount = 0;
    let totalOccurence=(()=>{return content.split('**').length - 1;})();
    let updatedContent = content.replace(/\*\*/g, ()=> {
    occurrenceCount++;
    if(totalOccurence%2==0) return (occurrenceCount % 2 === 1) ? '<b>' : '</b>';
    else {
        if(occurrenceCount<totalOccurence) return (occurrenceCount % 2 === 1) ? '<b>' : '</b>';
        else return "**";
    }
    });
outputTextElement.innerHTML = updatedContent;
}

function manualItalic(){
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;
    let occurrenceCount = 0;
    let totalOccurence=(()=>{return content.split('*!').length - 1;})();
    let updatedContent = content.replace(/\*\!/g, ()=> {
    occurrenceCount++;
    if(totalOccurence%2==0) return (occurrenceCount % 2 === 1) ? '<i>' : '</i>';
    else {
        if(occurrenceCount<totalOccurence) return (occurrenceCount % 2 === 1) ? '<i>' : '</i>';
        else return "*!";
    }
    });
outputTextElement.innerHTML = updatedContent;
}

function manualUnderline(){
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;
    let occurrenceCount = 0;
    let totalOccurence=(()=>{return content.split('!,').length - 1;})();
    let updatedContent = content.replace(/\!\,/g, ()=> {
    occurrenceCount++;
    if(totalOccurence%2==0) return (occurrenceCount % 2 === 1) ? '<u>' : '</u>';
    else {
        if(occurrenceCount<totalOccurence) return (occurrenceCount % 2 === 1) ? '<u>' : '</u>';
        else return "!,";
    }
    });
outputTextElement.innerHTML = updatedContent;
}

function manualHeading(){
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;
    let occurrenceCount = 0;
    let totalOccurence=(()=>{return content.split('``').length - 1;})();
    let updatedContent = content.replace(/\`\`/g, ()=> {
    occurrenceCount++;
    if(totalOccurence%2==0) return (occurrenceCount % 2 === 1) ? '<h2>' : '</h2>';
    else {
        if(occurrenceCount<totalOccurence) return (occurrenceCount % 2 === 1) ? '<h2>' : '</h2>';
        else return "**";
    }
    });
outputTextElement.innerHTML = updatedContent;
}

function manualHorizontalBar(){
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;
    let updatedContent = content.replace(/\!\-\-\-\!/g, ()=> {
    return '<hr>';
    });
outputTextElement.innerHTML = updatedContent;
}

function manualBlockquote(){
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;
    let occurrenceCount = 0;
    let totalOccurence=(()=>{return content.split('`!').length - 1;})();
    let updatedContent = content.replace(/\`\!/g, ()=> {
    occurrenceCount++;
    if(totalOccurence%2==0) return (occurrenceCount % 2 === 1) ? '<blockquote>' : '</blockquote>';
    else {
        if(occurrenceCount<totalOccurence) return (occurrenceCount % 2 === 1) ? '<blockquote>' : '</blockquote>';
        else return "**";
    }
    });
outputTextElement.innerHTML = updatedContent;
}

function manualLink(){
    foundLinkIndexes=[];
    let outputTextElement=document.getElementsByClassName('outputTextArea')[0];
    let content = outputTextElement.innerHTML;

    let updatedContent = content.replace(/\[(\d+)\]\[(\w+)\]/g, (match, number, string) => {
        let index=parseInt(number);
        if (linkCount>(index) && linksWithTexts[index]==(string)){
            foundLinkIndexes.push(index);            
            return '<a href="https://'+linkTexts[index]+"\">"+linksWithTexts[index]+"</a>";
        }
        return match;
    });
    outputTextElement.innerHTML=updatedContent;

    let notFoundListIndexes=[];
    for(let i=0;i<linkCount;i++){
        if(!foundLinkIndexes.includes(i))
            notFoundListIndexes.push(i);
    }

    for(let i=0;i<notFoundListIndexes.length;i++){
        linkTexts.splice(notFoundListIndexes[i], 1);
        linksWithTexts.splice(notFoundListIndexes[i], 1);
    }
    updateLinkTable();
}

function italic(){
    if(!cursorStart&&!cursorEnd&&cursorStart==cursorEnd) return;
    
    let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
    inputText=inputText.slice(0, cursorStart) + '*!' + inputText.slice(cursorStart);
    inputText=inputText.slice(0, cursorEnd+2) + '*!' + inputText.slice(cursorEnd+2);

    document.getElementsByClassName('textArea')[0].innerHTML=inputText;
    document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
    manualItalic();
}

function underline(){
    if(!cursorStart&&!cursorEnd&&cursorStart==cursorEnd) return;
    
    let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
    inputText=inputText.slice(0, cursorStart) + '!,' + inputText.slice(cursorStart);
    inputText=inputText.slice(0, cursorEnd+2) + '!,' + inputText.slice(cursorEnd+2);

    document.getElementsByClassName('textArea')[0].innerHTML=inputText;
    document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
    manualUnderline();
}

function blockquote(){
    if(!cursorStart&&!cursorEnd&&cursorStart==cursorEnd) return;
    
    let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
    inputText=inputText.slice(0, cursorStart) + '`!' + inputText.slice(cursorStart);
    inputText=inputText.slice(0, cursorEnd+2) + '`!' + inputText.slice(cursorEnd+2);

    document.getElementsByClassName('textArea')[0].innerHTML=inputText;
    document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
    manualBlockquote();
}

function hyperlink(){
    if(!cursorStart&&!cursorEnd&&cursorStart==cursorEnd) return;
    if(document.querySelector('input[name=hyperlink]').value.length==0) {
        document.querySelector('.buttonWithWarning span').innerHTML="Empty URL is not allowed";
        return;
    }
    let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
    let linkText=(inputText.slice(cursorStart,cursorEnd));
    let link=(document.querySelector('input[name=hyperlink]').value);
    
    inputText=inputText.slice(0, cursorStart) + '['+linkCount+']['+ inputText.slice(cursorStart,cursorEnd)+']'+inputText.slice(cursorEnd);
    
    linkCount++;
    
    linksWithTexts.push(linkText);
    linkTexts.push(link);

    document.getElementsByClassName('textArea')[0].innerHTML=inputText;
    document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
    manualLink();
}

function updateLinkTable(){
    if(linkTexts.length==0){
        document.getElementsByClassName('linklists')[0].style.display='none';
        return;
    }
    console.log(linkTexts.length);
    document.getElementsByClassName('linklists')[0].style.display='block';

let linksTable=document.getElementsByClassName('linksTable')[0];
linksTable.innerHTML="";
for(let i=0;i<linkTexts.length;i++){
    const row=document.createElement('tr');
    
    const idcell=document.createElement('td');
    idcell.textContent=(i+1);
    row.appendChild(idcell);

    const linkcell=document.createElement('td');
    linkcell.textContent=linkTexts[i];
    row.appendChild(linkcell);

    linksTable.appendChild(row);
}
}

function heading(){
    if(!cursorStart&&!cursorEnd&&cursorStart==cursorEnd) return;
    
    let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
    inputText=inputText.slice(0, cursorStart) + '``' + inputText.slice(cursorStart);
    inputText=inputText.slice(0, cursorEnd+2) + '``' + inputText.slice(cursorEnd+2);

    document.getElementsByClassName('textArea')[0].innerHTML=inputText;
    document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
    manualHeading();
}

function horizontal(){
    if(cursorStart&&!cursorEnd) {
        let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
        inputText=inputText.slice(0, cursorStart) + '!---!' + inputText.slice(cursorStart);
    
        document.getElementsByClassName('textArea')[0].innerHTML=inputText;
        document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
        manualHorizontalBar();
    }
    if(cursorStart&&cursorEnd) {
        let inputText=document.getElementsByClassName('textArea')[0].innerHTML;
        inputText=inputText.slice(0, cursorStart) + '!---!' + inputText.slice(cursorStart+cursorEnd);
    
        document.getElementsByClassName('textArea')[0].innerHTML=inputText;
        document.getElementsByClassName('outputTextArea')[0].innerHTML=inputText;
        manualHorizontalBar();     
    }
}

document.querySelector('.toolset button').addEventListener('click',()=>{
    document.getElementsByClassName('toolSetInstructions')[0].style.height=document.getElementsByClassName('toolSetInstructions')[0].style.height=='auto'?'0px':'auto';
    if(document.getElementsByClassName('toolSetInstructions')[0].style.height=="auto")
        addEventHandler();
});
let fontStyleButtons=[[0,0,0],[0,0],[0,0]];
const fontEdit=document.querySelectorAll('.fontEditing');
const fontEditImages=document.querySelectorAll('.toolset');

function addEventHandler(){
    fontEdit.forEach((fontEditElement,topIndex)=>{
    let fontEditChildren=fontEditElement.querySelectorAll('div');        
    fontEditChildren.forEach((div,index)=>{
    div.addEventListener('mouseover',(event)=>{
        if (event.target === event.currentTarget){
        if(fontStyleButtons[topIndex][index]==0){
            fontStyleButtons[topIndex][index]=1;
            fontEditImages[topIndex].querySelectorAll('img')[index].classList.add('vibrateVertical');
            setTimeout(()=>{
            fontEditImages[topIndex].querySelectorAll('img')[index].classList.remove('vibrateVertical');},800);
        }
        }
    });
    div.addEventListener('mouseout',(event)=>{
        if (event.target === event.currentTarget){
            if(fontStyleButtons[topIndex][index]==1)
                fontStyleButtons[topIndex][index]=0;       
        }
    });
});
});
}


document.addEventListener('click', function(event) {
    let hyperlinkDiv = document.querySelector('.hyperLinkAddress');

    let toolSetInstructions = document.querySelector('.toolSetInstructions');
    let insideTheModal = document.querySelector('.insideTheModal');
    let imageChangeModal = document.querySelector('.imageChangeModal');
    let imageChangeModalBtn = document.querySelector('.imgChangeBtn');
    let toolSetBtn = document.querySelector('.toolset button');
    let hyperlinkBtn = document.querySelectorAll('.toolset')[1].querySelectorAll('img')[0];
    let textArea = document.getElementsByClassName('textArea')[0];


if(imageChangeModal.style.display=='block' && !imageChangeModalBtn.contains(event.target) && !insideTheModal.contains(event.target)) imageChangeModal.style.display = 'none';  

if (!textArea.contains(event.target)&&!hyperlinkBtn.contains(event.target)&& !hyperlinkDiv.contains(event.target)&& hyperlinkDiv.style.display=='block') 
        hyperlinkDiv.style.display = 'none';

if (!toolSetBtn.contains(event.target)&&!toolSetInstructions.contains(event.target) && toolSetInstructions.style.height=='auto') 
        toolSetInstructions.style.height = '0px';

});

document.querySelector('.hyperLinkAddress button').addEventListener('click',hyperlink);

const textarea=document.getElementsByClassName('textArea')[0];
const image=document.querySelectorAll('.toolset')[1].querySelectorAll('img')[0];


document.getElementsByClassName('textArea')[0].addEventListener('blur', function() {
    start = textarea.selectionStart;
    end = textarea.selectionEnd;
    setTimeout(() => {
        if (document.activeElement == image) {
            textarea.focus();
            textarea.setSelectionRange(start, end);
        }
    }, 0);
});

document.addEventListener('click', function(event) {
    if (event.target === image) textarea.focus();
});

let errorLists=['name','location','about','website','link'];
let dataValidation=[1,1,1,1,1];

errorLists.forEach((error,index)=>{
    let target=document.querySelector('input[name='+error+']');
    if(error=='about')target=document.querySelector('textarea');
    target.addEventListener('input',()=>{
        let maxLimit=50;
        const regex = /^[a-zA-Z0-9.\- ]+$/;
        if(error=='about') maxLimit=1000;
        document.getElementById(error+'Error').innerHTML=target.value.length+'/'+maxLimit;
        if(target.value.length>maxLimit&&!document.querySelectorAll('.error')[index].querySelector('.errorText')){
            let errorClass=document.createElement('span');
            errorClass.classList.add('errorText');
            errorClass.textContent='Maximum Length Exceeded';
            document.getElementById(error+'Error').parentNode.insertBefore(errorClass,document.getElementById(error+'Error').nextSibling);
            errorClass.classList.add('vibrate');
            dataValidation[index]=0;
            setTimeout(()=>{
                errorClass.classList.remove('vibrate');
            },1000);    
            
        }
        else if(error=='name'&&target.value.length>0&&!regex.test(target.value)){
            if(document.querySelectorAll('.error')[index].querySelector('.errorText')){
              let myElement=document.querySelectorAll('.error')[index].querySelector('.errorText');
              myElement.textContent='Only Spaces, Dots and Hyphens are allowed';
              myElement.classList.add('vibrate');                
              dataValidation[index]=0;
              setTimeout(()=>{
                myElement.classList.remove('vibrate');
            },1000);
        
            }    
            else{
            let errorClass=document.createElement('span');
            errorClass.classList.add('errorText');
            errorClass.textContent='Only Spaces, Dots and Hyphens are allowed';
            document.getElementById(error+'Error').parentNode.insertBefore(errorClass,document.getElementById(error+'Error').nextSibling);
            errorClass.classList.add('vibrate');
            dataValidation[index]=0;
            setTimeout(()=>{
                errorClass.classList.remove('vibrate');
            },1000); }   
        }
        else if(error=='name'&&target.value.length==0){
            if(document.querySelectorAll('.error')[index].querySelector('.errorText')){
                let myElement=document.querySelectorAll('.error')[index].querySelector('.errorText');
                myElement.textContent='Name cannot be empty';
                myElement.classList.add('vibrate');                
                dataValidation[index]=0;
                setTimeout(()=>{
                  myElement.classList.remove('vibrate');
              },1000);
          
              }    
              else{
              let errorClass=document.createElement('span');
              errorClass.classList.add('errorText');
              errorClass.textContent='Name cannot be empty';
              document.getElementById(error+'Error').parentNode.insertBefore(errorClass,document.getElementById(error+'Error').nextSibling);
              errorClass.classList.add('vibrate');
              dataValidation[index]=0;
              setTimeout(()=>{
                  errorClass.classList.remove('vibrate');
              },1000); } 
        }
        else if(target.value.length<=10){
            let element=document.querySelectorAll('.error')[index].querySelector('.errorText');
            if(element) element.remove();
            dataValidation[index]=1;
        }

    if(dataValidation.includes(0))
        document.getElementsByClassName('submitBtn')[0].disabled=true;
    else document.getElementsByClassName('submitBtn')[0].disabled=false;
    }) 
})

document.getElementsByClassName('submitBtn')[0].addEventListener('click',submitData);

function submitData(){
    let name=document.querySelector('input[name=name]').value;
    let location=document.querySelector('input[name=location]').value;
    let about=document.querySelector('textarea').value;
    let site=document.querySelector('input[name=website]').value;
    let link=document.querySelector('input[name=link]').value;
    let aboutLinks="";
    let aboutLinksText="";
    if(document.querySelector('.linksTable').querySelectorAll('tr')){
    let linksTableRows=document.querySelector('.linksTable').querySelectorAll('tr');
    linksTableRows.forEach((row)=>{
        aboutLinks.push(row.querySelectorAll('td')[1].textContent);
    })
    const encodedLinks = linkTexts.map(link => encodeURIComponent(link));
    aboutLinks=encodedLinks.join('|');

    const encodedTextWithLinks = linksWithTexts.map(link => encodeURIComponent(link));
    aboutLinksText=encodedTextWithLinks.join('|');
    }
    const xhr=new XMLHttpRequest();
    xhr.open('POST','/users/updateUserData.php',true);
    xhr.setRequestHeader('content-type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange=function(){
    if(xhr.readyState==4){
        if(xhr.status>=200&&xhr.status<=400){
            console.log(xhr.responseText);
            if(xhr.responseText=="1"){
                showPrompt("Profile Edited Successfully");
                setTimeout(()=>{window.location.reload();},1000);
            }
            else if(xhr.responseText=="-1")
                showPrompt("Unexpected Error has Occured. Please try again later");
        }
        else console.log(xhr.responseText);
      }
    };
    xhr.send('name='+name+'&location='+location+'&about='+about+'&site='+site+'&link='+link+'&aboutLinks='+aboutLinks+'&aboutLinksText='+aboutLinksText+'&username='+username);
}

function showPrompt(text){
    console.log(text);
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
    },950);}
}


