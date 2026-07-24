checkboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');

var textAreaCorrect14,wordLengthCorrect14,textAreaLengthCorrect14,fileCorrect14;
textAreaCorrect14=wordLengthCorrect14=textAreaLengthCorrect14=true;
fileCorrect14=false;

updateParagraph();
document.getElementById('secondLine').innerHTML=document.getElementsByClassName('ImageConditioningTextArea')[0].value;
if(checkboxes[0].checked)document.getElementById("canOrNot").innerHTML="cannot";
else document.getElementById("canOrNot").innerHTML="needs to";


if(!allowDataToLoad&&allowDataToLoadFromServer) displayImageFromServer();
else if(allowDataToLoad&&!allowDataToLoadFromServer) displayImage();
if(editMode) document.getElementById('file-selected').innerHTML="";

function displayImageFromServer(){
    let xhr=new XMLHttpRequest();
        xhr.open('POST','/getNamesOfImages.php','true');
        xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400){
                    document.getElementsByClassName("userImage")[0].src="/puzzleImages/"+xhr.responseText;
                    console.log(xhr.responseText);
                    fileCorrect14=true;
                }
            }
    }
    xhr.send("imageNumber="+imageConditioningEditMarksDeepCopy+"&imageType=singleImage");
}

function displayImage(){
    
    const imageDataURL = localStorage.getItem('savedImage'+(imageConditioningMarks-1));
    
    const displayImage = document.getElementsByClassName('userImage')[0];
    
    if (imageDataURL) {
        displayImage.src = imageDataURL;
        displayImage.style.display = 'block';
        fileCorrect14=true;
    }
    else{
        displayImage.src = "puzzleImage.jpg";
        displayImage.style.display = 'block';
    }
}

/*
if(document.getElementById('file-upload').files.length==0&&!allowDataToLoadFromServer){
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    fileCorrect14=false;
}
else{
    fileCorrect14=true;
    if(checkAllCorrect()) document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
}
*/

function imageConditioning(){
        let wordToConsider=document.getElementById('wordToConsider').value;
        let theRange=document.getElementById('theRange').value;
        let description=document.getElementsByClassName('ImageConditioningTextArea')[0].value;
        let checks=checkboxes[0].checked?"0":"1";
        let positionOffset=positionCheckboxes[0].checked?"0":"1";

        if(editMode){
        document.cookie="imageConditioning"+imageConditioningEditMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
        document.cookie="imageConditioning"+imageConditioningEditMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
        document.cookie="imageConditioning"+imageConditioningEditMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
        document.cookie="imageConditioning"+imageConditioningEditMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
        document.cookie="imageConditioning"+imageConditioningEditMarks+".positionChecks="+encodeURIComponent(positionOffset)+"; max-age=86400";
        }
        else{
            document.cookie="imageConditioning"+imageConditioningMarks+".wordToConsider="+encodeURIComponent(wordToConsider)+"; max-age=86400";
            document.cookie="imageConditioning"+imageConditioningMarks+".theRange="+encodeURIComponent(theRange)+"; max-age=86400";
            document.cookie="imageConditioning"+imageConditioningMarks+".description="+encodeURIComponent(description)+"; max-age=86400";
            document.cookie="imageConditioning"+imageConditioningMarks+".checks="+encodeURIComponent(checks)+"; max-age=86400";
            document.cookie="imageConditioning"+imageConditioningMarks+".positionChecks="+encodeURIComponent(positionOffset)+"; max-age=86400";        
        }
        
        const fileInput = document.getElementById('file-upload');
        if (fileInput.files.length > 0) {
            document.getElementsByClassName('instructions')[0].innerHTML="";
            const file = fileInput.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
            console.log(imageConditioningMarks);    
            if(editMode) localStorage.setItem('savedImage'+imageConditioningEditMarks, e.target.result);
            else localStorage.setItem('savedImage'+imageConditioningMarks, e.target.result);

            let previousImageConditioningCookie=getCookie("FWP_Puzzle");
            previousImageConditioningCookie=previousImageConditioningCookie==""?"":previousImageConditioningCookie+"+";
            document.cookie="FWP_Puzzle="+previousImageConditioningCookie+"imageConditioning"+imageConditioningMarks+"; max-age=86400";
            addListItem("imageConditioning"+imageConditioningMarks);
            imageConditioningMarks++;
        };
        if (file) reader.readAsDataURL(file);
        }

        else{
            document.getElementsByClassName('instructions')[0].innerHTML="Unknown Error while Saving Image. Please Choose an Image.";
            return;
        }



    }
        if (document.querySelector('#theRange')) {   
        document.getElementById("theRange").addEventListener('input',function(){
        updateParagraph();
    })
}

function updateParagraph(){
    let para=document.getElementById('theRange').value;
    if(para.startsWith(',')||para.endsWith(',')){
         document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
         textAreaCorrect14=false;
        }
    else{
        textAreaCorrect14=true;
        if(checkAllCorrect())
        document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    }    
     
    para=para.split(',');

    para=para.filter(item => item !== '' && item != null && item !== undefined);
 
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
        document.getElementById("position").innerHTML=positionCheckboxes[0].checked?"counted from the beginning of the password":"counted from the end of the password";
        document.getElementById('withinThePosition').innerHTML="within the position";   
    }
}
        if (document.querySelector('.ImageConditioningTextArea')) { 
        document.getElementsByClassName('ImageConditioningTextArea')[0].addEventListener('input', function() {
        const currentLength = document.getElementsByClassName('ImageConditioningTextArea')[0].value.length;
        wordCount.textContent = currentLength + '/' + 450;
        document.getElementById('secondLine').innerHTML=document.getElementsByClassName('ImageConditioningTextArea')[0].value;
        if(currentLength>450){
            textAreaLengthCorrect14=false;
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
        }
        else {
            textAreaLengthCorrect14=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;}
});
}
    if(document.querySelector('#wordToConsider')){
    document.getElementById('wordToConsider').addEventListener('input',function(){
    const currentLength = document.getElementById('wordToConsider').value.length;
    if(currentLength>50){
        wordLengthCorrect14=false;
        document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    }
    else {
        wordLengthCorrect14=true;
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
        if(positionCheckboxes[0].checked)document.getElementById("position").innerHTML="counted from the beginning of the password";
        else document.getElementById("position").innerHTML="counted from the end of the password";

        });
    });
}


document.getElementById('file-upload').addEventListener('change', function(event) {
    handlefileUpload(event);
});

function handlefileUpload(event) {
    const file = event.target.files[0];
    if (file) {
        document.getElementById('file-selected').innerHTML=file.name;
        if(file.size>6291456){
            document.getElementsByClassName('image-upload-error')[0].innerHTML="Unable to preview image. File is too large.";
            document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
            fileCorrect14=false;
            return;
        }

        else{
            fileCorrect14=true;
            if(checkAllCorrect())
            document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
        }

        const previewImage = document.getElementsByClassName('userImage')[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewImage.style.display = 'block'; 
        }

        reader.readAsDataURL(file);

    } else {
        previewImage.style.display = 'none';
    }
}

function checkAllCorrect(){
    console.log(fileCorrect14,textAreaCorrect14,wordLengthCorrect14,textAreaLengthCorrect14);
    return fileCorrect14&&textAreaCorrect14&&wordLengthCorrect14&&textAreaLengthCorrect14;
}