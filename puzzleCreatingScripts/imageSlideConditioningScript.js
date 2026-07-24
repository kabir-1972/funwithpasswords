var multipleDeleteButton=document.getElementsByClassName('multipleImageButtonSet')[0].querySelectorAll('button')[0];
var multipleRemoveButton=document.getElementsByClassName('multipleImageButtonSet')[0].querySelectorAll('button')[1];
var oneDeleteButton=document.getElementsByClassName('oneImageButton')[0].querySelector('button');

var submitBtn=document.getElementsByClassName('applyConditionBtn')[0];

if(editMode){
    multipleDeleteButton.disabled=false;
    multipleRemoveButton.disabled=false;
    submitBtn.innerText='Edit Condition';
}

/**
 * At least three correct based boolean variables for each page
 * An Extra here for image Slices being 8 in number
 */
var mainConditionCorrect16,rangeCorrect16,wordCorrect16,textAreaCorrect16;
rangeCorrect16=wordCorrect16=textAreaCorrect16=true;
mainConditionCorrect16=false;

checkboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');


var imageURLForSlicing="";
var allowMultipleImages=true;

function loadP5(callback) {
    let src = 'https://cdnjs.cloudflare.com/ajax/libs/p5.js/1.10.0/p5.min.js';
    if (!document.querySelector(`script[src="${src}"]`)) {
        var script = document.createElement('script');
        script.src = src;
        script.onload = function() {
          if (typeof callback === 'function') callback();
        };
        document.head.appendChild(script);
      } else if (typeof callback === 'function') callback();
}

if(!editMode) {
    loadP5(function() {preload();});

switch(imagePrefix){
    case 1:allowedWhiteBackgrounds=[0,1,2,6,7,8]; break;
    case 2:allowedWhiteBackgrounds=[1,2,8]; break;
    case 3: allowedWhiteBackgrounds=[8]; break;
    case 4: allowedWhiteBackgrounds=[8]; break; 
    case 5: allowedWhiteBackgrounds=[8]; break;
    default: allowedWhiteBackgrounds=[0,1,2,3,4,5,6,7];break;
}
}
else{
}
async function setUserDataArray(){
    userData2=[];
    let xhr=new XMLHttpRequest();
    let firstImage;
    promises=[];

    return new Promise((resolve, reject)=>{
        xhr.open('POST','/getNamesOfImages.php',true);
        xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400){
                    let fileExtensions=xhr.responseText.split(',');
                    fileExtensions=fileExtensions.map(data=>data=data.split('.')[1]);
                    firstImage=xhr.responseText.split(',')[0];
                    let puzzleFolder=firstImage.split('/')[0];
                    for(let i=0;i<8;i++){
                        const filePath='/puzzleImages/'+puzzleFolder+'/imagePieces'+imageSlideConditioningEditMarks+'-'+i+'.'+fileExtensions[i];
                        promises.push(fillUrlArrayWithBase64(filePath));
                    }
                    
                    Promise.all(promises).then(base64Strings=>{
                        base64Strings.forEach(base64 => {
                            userData2.push(base64);
                        }
                    );
                    resolve();
                    }).
                    catch(error=>{
                        console.error("Image Pieces Not Found: "+error);
                    });
                    
                    }
            }
        }
    xhr.send("imageNumber="+imageSlideConditioningEditMarks+"&imageType=imagePieces");
});
}

updateParagraph();

function fillUrlArrayWithBase64(file){
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', file, true);
        xhr.responseType = 'blob';

        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                const reader = new FileReader();
                reader.onloadend = function() {
                    resolve(reader.result);
                };
                reader.onerror = reject;
                reader.readAsDataURL(xhr.response);
            } else reject(new Error(`Failed to load file: ${filePath}`));       
        };

        xhr.onerror = function() {
            reject(new Error("Network Error"));
        };

        xhr.send();
    });
}

function preload(){
    if(sliceImageForFirstTime) source=loadImage(imageURLForSlicing,()=>{setup()});
    else if(!editMode) source=loadImage("/puzzleImages/freeport-"+imagePrefix+".jpg");
    else source=loadImage(imageURLForSlicing,()=>{setup()});
}

function setup() {
    //if(document.getElementsByClassName('canvas'[0]))
    if(!sliceImageForFirstTime)
        noCanvas();
    let dataURL;
    data=[];
    width=source.width/rows;
    height=source.height/cols;

    for(let i=0;i<rows;i++)
        for(let j=0;j<cols;j++){
    childImages=createImage(width,height);
    childImages.copy(source,j*width,i*height,width,height,0,0,width,height);
    childImages.resize(size,size);
    childImages.loadPixels();
    dataURL = childImages.canvas.toDataURL();
    data.push(dataURL);
    }
if(sliceImageForFirstTime||editMode) {
    userData=data;
    setBackgroundsAgain(-1);
}  
else if(setBackgroundsSelf)setBackgrounds();
}

var targetDiv;
var targetDivLeft;
var targetDivTop;
var targetIndex=0;



function setBackgrounds(){
    let container=document.querySelector('.container');
    let textArea=document.getElementsByClassName('CustomConditionTextArea')[0];
    let secondLine=document.getElementById('secondLine');
    let wordToConsider=document.getElementById('wordToConsider');

    switch(imagePrefix){
    case 1:{textArea.innerHTML="From The Image-Slide Puzzle Above: Evaluate the above integral and add the answer to your password.";
    wordToConsider.value="-1";
    } break;  
    case 2:{textArea.innerHTML="From The Image-Slide Puzzle Above: Find the area of the quadrilateral from the given four vertices.";
    wordToConsider.value="18";
    } break;  
    case 3:{textArea.innerHTML="From The Image-Slide Puzzle Above: Write the symbol of elements of Periodic Table next to each of the last elements in the corresponding periods maintaining order according to the groups.";
    wordToConsider.value="NiPdPtDs";    
    } break;  
    case 4:{textArea.innerHTML="From The Image-Slide Puzzle Above: Write the symbol of elements of Periodic Table before each of the first elements in the corresponding periods maintaining order according to the groups.";
    wordToConsider.value="BAlGaIn";     
    } break;  
    case 5:{textArea.innerHTML="From The Image-Slide Puzzle Above: Out of these black and white icons, one of the icon is not relevant to the logo set. Which is it?"
    wordToConsider.value="Google";    
    }; break;  
    }
    secondLine.innerHTML=textArea.innerHTML;
    
    document.getElementById('wordCount').innerHTML=textArea.innerHTML.length+"/450";

for(let i=0;i<rows*cols;i++)
    arr.push(i);

arr=shuffleMyArray(arr);
let allowedWhiteBackground=Math.floor(Math.random()*9);
let count=0;
while(!allowedWhiteBackgrounds.includes(allowedWhiteBackground)){
    allowedWhiteBackground=Math.floor(Math.random()*10);
    count++;
    if(count>100) break;
}
    container.innerHTML="";
for (let i = 0; i < rows*cols; i++) {
    const div = document.createElement('div');
    div.classList.add('grid-item');
    
    if(arr[i]==allowedWhiteBackground){
    div.style.background='white';
    div.classList.add('target');
    targetDiv=div;
    targetIndex=i;
    }
    else div.style.background='url('+data[arr[i]]+')';
    div.style.width=size+"px";
    div.style.height=size+"px";
    container.appendChild(div);
  }
  addListeners();
}

function shuffleMyArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

function addListeners(){
let container=document.querySelector('.container');
document.getElementsByClassName('container')[0].addEventListener('click',(e)=>{
let target=e.target;
let allChildren=Array.from(document.getElementsByClassName('container')[0].querySelectorAll('.grid-item'));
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

document.getElementsByClassName('imgUploadForSlidePuzzle')[0].addEventListener('click',()=>{
    document.getElementsByClassName('imgUploadForSlidePuzzle')[0].classList.add('activeBtn');
    document.getElementsByClassName('imgUploadForSlidePuzzle')[1].classList.remove('activeBtn');
    document.getElementsByClassName('multipleImage')[0].style.display='block';
    document.getElementsByClassName('oneImage')[0].style.display='none';
    allowMultipleImages=true;
})

document.getElementsByClassName('imgUploadForSlidePuzzle')[1].addEventListener('click',()=>{
    document.getElementsByClassName('imgUploadForSlidePuzzle')[1].classList.add('activeBtn');
    document.getElementsByClassName('imgUploadForSlidePuzzle')[0].classList.remove('activeBtn');
    document.getElementsByClassName('oneImage')[0].style.display='block';
    document.getElementsByClassName('multipleImage')[0].style.display='none';
    allowMultipleImages=false;
})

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

document.getElementById('secondFileInput').addEventListener('change', checkUpdateImage2);
document.getElementsByClassName('imageDropper')[1].addEventListener("dragover",function(e){
    e.preventDefault();
});
document.getElementsByClassName('imageDropper')[1].addEventListener("drop",function(e){
    e.preventDefault();
    let theFiles=document.getElementById('secondFileInput');
    theFiles.files=e.dataTransfer.files;
    checkUpdateImage2();
});


function checkUpdateImage(){
    document.getElementsByClassName('multipleImageinstruc')[0].innerHTML="";
    console.log(userData2);
    let theFiles=document.getElementById('fileInput');
        const files = theFiles.files; 
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        
        const maxSize = 100 * 1024;  
        
        for (let i = 0; i < files.length; i++) {
        let file = files[i];
           
        if (file) {
            if (!allowedTypes.includes(file.type)) {
                alert('Only JPG, PNG, and WebP formats are allowed.');
                theFiles.value = '';
                return;
            }
            else if (file.size > maxSize) {
                alert('File size must be less than 100kB.');
                theFiles.value = '';
                return;
            }
            else {
            const tempImg=new Image();
            
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onloadend = function() {
            const base64data = reader.result;

            tempImg.src=base64data;
            tempImg.onload = function() {
            if(tempImg.width!=tempImg.height){
            alert('Must choose a square shaped image. Image must have the same width and height');
            URL.revokeObjectURL(base64data);
            return;
            }
            console.log(userData2); 
            userData2.push(base64data);
            const imageView=document.createElement('div');
            imageView.classList.add('grid-item');
            imageView.style.background='url('+base64data+')';
            document.getElementsByClassName('multipleImageViews')[0].appendChild(imageView); 
            
            if(i==(files.length)-1){
                document.getElementsByClassName('multipleImageinstruc')[0].innerHTML=
                "You have successfully chosen "+userData2.length+
                " images. The slide puzzle would be playable in the password-puzzle.";

if(userData2.length>0){
    multipleDeleteButton.disabled=false;
    multipleRemoveButton.disabled=false;
    if(userData2.length==8){
        mainConditionCorrect16=true;
        if(checkAllCorrect()) submitBtn.disabled=false;
    }
    else{
        submitBtn.disabled=true;
        mainConditionCorrect16=false;
    }
}
else {
    submitBtn.disabled=true;
    multipleDeleteButton.disabled=true;
    multipleRemoveButton.disabled=true;
    mainConditionCorrect16=false;
}
theFiles.value='';
}
}
};
}
}
}
}

function checkUpdateImage2(){
        submitBtn.disabled=true;
        let theFiles=document.getElementById('secondFileInput');
        const file = theFiles.files[0]; 
        const maxSize = 1024 * 1024;  
          
        if (file) {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Only JPG, PNG, and WebP formats are allowed.');
                theFiles.value = '';
                return;
            }
            else if (file.size > maxSize) {
                alert('File size must be less than 1MB.');
                theFiles.value = '';
                return;
            }
            else {
            const imgLink=URL.createObjectURL(file);
            const tempImg=new Image();
            tempImg.src=imgLink;
            tempImg.onload = function() {
                
            if(tempImg.width!=tempImg.height){
            alert('Must choose a square shaped image. Image must have the same width and height');
            URL.revokeObjectURL(imgLink);
            return;
            }
            imageURLForSlicing=imgLink;
            setBackgroundsSelf=false;
            sliceImageForFirstTime=true;
            loadP5(function() {preload()});

            theFiles.value='';
            if(imgLink) submitBtn.disabled=false;
}
}
};
}

function sliceImages(theSource){
    width=theSource.width/rows;
    height=theSource.height/cols;

    for(let i=0;i<rows;i++)
        for(let j=0;j<cols;j++){
    childImages=createImage(width,height);
    childImages.copy(theSource,j*width,i*height,width,height,0,0,width,height);
    childImages.resize(size,size);
    childImages.loadPixels();
    dataURL = childImages.canvas.toDataURL();
    userData.push(dataURL);
    }

setBackgroundsAgain(-1);
}

function setBackgroundsAgain(allowedWhiteBackground){
    for(let i=0;i<rows*cols;i++)
        arr.push(i);
    arr=shuffleMyArray(arr);

    let secondContainer=document.getElementsByClassName('secondContainer')[0];
    for (let i = 0; i < rows*cols; i++) {
        const div = document.createElement('div');
        div.classList.add('grid-item');
        
        if(arr[i]==allowedWhiteBackground){
        div.style.background='white';
        div.classList.add('target');
        targetDiv=div;
        targetIndex=i;
        }
        else div.style.background='url('+userData[arr[i]]+')';
        div.style.width=size+"px";
        div.style.height=size+"px";
        secondContainer.appendChild(div);
      }
      document.getElementsByClassName('multipleImageinstruc')[1].innerHTML='Select the slice that you want to remove. We will keep the remaining eight.';
      addListenersAgain();
}

var handleClickOnMultipleDelete = (event) => removeImageFromMultipleImageView(event);

multipleDeleteButton.addEventListener('click',()=>{
    if(userData2.length>0){
        if (multipleDeleteButton.innerHTML.includes('fa-xmark'))  
            multipleDeleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>Delete';
        else multipleDeleteButton.innerHTML = '<i class="fa-solid fa-xmark"></i>Cancel';
    
    document.getElementsByClassName('multipleImageinstruc')[0].innerHTML=multipleDeleteButton.innerHTML.includes('fa-xmark')?'Select the Image that is to be removed':'';
    let multipleImages=document.getElementsByClassName('multipleImageViews')[0].querySelectorAll('div');
    if(multipleDeleteButton.innerHTML.includes('fa-xmark')){
    for(let i=0;i<multipleImages.length;i++)
        if(!multipleImages[i].classList.contains('targetForDelete')&&!multipleImages[i].classList.contains('target')){
            multipleImages[i].classList.add('targetForDelete');
            let targetsForDeletes=document.querySelectorAll('.targetForDelete');
            targetsForDeletes=Array.from(targetsForDeletes);
            targetsForDeletes.forEach((element)=>{
                element.addEventListener('click',handleClickOnMultipleDelete);
            })
        }
    }
    else{
        for(let i=0;i<multipleImages.length;i++)
            if(multipleImages[i].classList.contains('targetForDelete')&&!multipleImages[i].classList.contains('target')){
                let targetsForDeletes=document.querySelectorAll('.targetForDelete');
                targetsForDeletes=Array.from(targetsForDeletes);
                targetsForDeletes.forEach((element)=>{
                    element.removeEventListener('click',handleClickOnMultipleDelete);
                    element.classList.remove('targetForDelete');
                })
            } 
    }
}
else{
    if(userData2.length==0){
    mainConditionCorrect16=false;
    multipleDeleteButton.disabled=true;
    multipleRemoveButton.disabled=true;
    document.getElementsByClassName('multipleImageinstruc')[0].innerHTML='';
}

}
});

multipleRemoveButton.addEventListener('click',()=>{
    document.getElementsByClassName("multipleImageViews")[0].innerHTML="";
    userData2=[];
    mainConditionCorrect16=false;
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
});

function removeImageFromMultipleImageView(event){
    console.log(userData2);
    let children=Array.from(document.getElementsByClassName('multipleImageViews')[0].querySelectorAll('div'));
    children=children.filter(child=>!child.classList.contains('target'));
    let index=children.indexOf(event.target);
    userData2 = userData2.slice(0, index).concat(userData2.slice(index + 1));

    event.target.remove();
    console.log(userData2);
    if(userData2.length!=8){
        mainConditionCorrect16=false;
        submitBtn.disabled=true;
    }
    else {
        mainConditionCorrect16=true;
        if(checkAllCorrect()) submitBtn.disabled=false;
    }
}
/**
 * Adding Listeners For The Nine Sliced Images to keep the remaining eight
**/
function addListenersAgain(){
    let allChildren=Array.from(document.getElementsByClassName('secondContainer')[0].querySelectorAll('.grid-item'));
    allChildren.forEach((element)=>element.classList.add('targetForDelete'));

    let targettedChildren=Array.from(document.getElementsByClassName('secondContainer')[0].querySelectorAll('.grid-item.targetForDelete'));
    oneDeleteButton.disabled=false;
    targettedChildren.forEach((element,index)=>{element.addEventListener('click',()=>{
        element.remove();
        userData = userData.slice(0, index).concat(userData.slice(index + 1));
        allChildren.forEach((element)=>element.classList.remove('targetForDelete'));
        document.getElementsByClassName('multipleImageinstruc')[1].innerHTML='Eight Slices Created Successfully.';

    if(userData.length==0) {submitBtn.disabled=true; oneDeleteButton.disabled=true}
    else {
        mainConditionCorrect16=true;
        oneDeleteButton.disabled=false;
        if(checkAllCorrect()) submitBtn.disabled=false;
    }   
    })});
}

oneDeleteButton.addEventListener('click',()=>{
    document.getElementsByClassName('secondContainer')[0].innerHTML="";
    userData=[];
    oneDeleteButton.disabled=true;
    document.getElementsByClassName('multipleImageinstruc')[1].innerHTML='';
})

function imageSlideConditioning(){
    if(!checkAllCorrect()) {
        submitBtn.disabled=true;
        return;
    }
    else submitBtn.disabled=false;

        let wordToConsider=document.getElementById('wordToConsider').value;
        let theRange=document.getElementById('theRange').value;
        let description=document.getElementsByClassName('CustomConditionTextArea')[0].value;
        let checks=checkboxes[0].checked?"0":"1";
        let positionChecks=positionCheckboxes[0].checked?"0":"1";
        if(editMode){
        document.cookie="imageSlideConditioning"+imageSlideConditioningEditMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningEditMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningEditMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningEditMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningEditMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";
    }
    else{
        document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
        document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+".positionChecks="+encodeURIComponent(positionChecks)+"; max-age=86400";
    }
        if(document.getElementsByClassName('multipleImage')[0].style.display!='none'){
        for(let i=1;i<userData2.length+1;i++){
        if(editMode) localStorage.setItem('imagePieces'+imageSlideConditioningEditMarks+'|'+i, userData2[i-1]);
        else localStorage.setItem('imagePieces'+imageSlideConditioningMarks+'|'+i, userData2[i-1]);        
        }
        if(!editMode) document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+"=OneImage;max-age=86400";
    }
        else{
            for(let i=1;i<userData.length+1;i++){
            if(editMode) localStorage.setItem('imagePieces'+imageSlideConditioningEditMarks+'|'+i, userData[i-1]);
            else localStorage.setItem('imagePieces'+imageSlideConditioningMarks+'|'+i, userData[i-1]);
            }

            if(!editMode)document.cookie="imageSlideConditioning"+imageSlideConditioningMarks+"=MultipleImage;max-age=86400";  
        }
    
    if(!editMode){
    let previousCustomConditionCookie=getCookie("FWP_Puzzle");
    previousCustomConditionCookie=previousCustomConditionCookie==""?"":previousCustomConditionCookie+"+";
    document.cookie="FWP_Puzzle="+previousCustomConditionCookie+"imageSlideConditioning"+imageSlideConditioningMarks+"; max-age=86400";
    addListItem("imageSlideConditioning"+imageSlideConditioningMarks);
    imageSlideConditioningMarks++;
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
         rangeCorrect16=false;
        }
    else{
        rangeCorrect16=true;
        if(checkAllCorrect()) document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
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
    
    if(para==="as a whole"||para.includes("at the end")||para.includes("at the beginning")){
        document.getElementById('position').innerHTML="";
        if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
            document.getElementById('withinThePosition').innerHTML="";
    }
    else {
        document.getElementById("position").innerHTML=positionCheckboxes[0].checked?"counted from the beginning of the password":"counted from the end of the password";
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
            textAreaCorrect16=false;
        }
        else {
            textAreaCorrect16=true;
            if(checkAllCorrect()) document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }
});
}
    if(document.querySelector('#wordToConsider')){
    document.getElementById('wordToConsider').addEventListener('input',function(){
    const currentLength = document.getElementById('wordToConsider').value.length;
    if(currentLength>50){
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    wordCorrect16=false;
    }
    else {
        wordCorrect16=true;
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

function checkAllCorrect(){
    console.log(wordCorrect16,rangeCorrect16,mainConditionCorrect16,textAreaCorrect16);
    return wordCorrect16&&rangeCorrect16&&mainConditionCorrect16&&textAreaCorrect16;
}
