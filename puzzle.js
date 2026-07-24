/**
 * Js file regarding solving a puzzle
 */


let totalConditions;
getNumberofTotalConditions();

function getNumberofTotalConditions(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/getTotalNumberOfConditions.php',true);
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400)
                totalConditions=xhr.responseText;
        }
    }
    xhr.send();
}

let correctGuess=0;
const diamonds=document.getElementsByClassName('diamond');
const locks=document.querySelectorAll('#locks');

let editMode=false;

/**
 * Next variables are for wordle
 */

let currentRow=1;
let currentBox=1;
let word="";
let wordleWords=[];
let wordleRows=[];

/*
wordle variables are set
*/
let allowDataToLoadFromServer=false;

let keyDownListenerPlaced=false;

let hoverTimeout;
let currentlyHoveredTag;

let tagSpans=Array.from(document.getElementsByClassName('puzzleTags')[0].querySelectorAll('a'));

for(let i=0;i<tagSpans.length;i++){
tagSpans[i].addEventListener('mouseenter',(element)=>{
    if(hoverTimeout)
    clearTimeout(hoverTimeout);
    hoverTimeout=setTimeout(()=>{
    fetchTagData(element)},800);
});
}


let tagDiv;

function fetchTagData(element){
    element=element.target;
    if(!element.matches(':hover')) return;
    const rect=element.getBoundingClientRect();
    const puzzleElement=document.getElementsByClassName('puzzleTags')[0];
    const xhr=new XMLHttpRequest();
    xhr.open('POST','/getTagData.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.status>=200&&xhr.status<=400&&xhr.readyState==4){  
            tagDiv=document.createElement('div');
            tagDiv.classList.add('tagDiv');
            tagDiv.id=element.textContent;
            tagDiv.innerHTML=xhr.responseText;
            if(xhr.responseText!=""){  
            puzzleElement.appendChild(tagDiv);
            const tagDivWidth=tagDiv.getBoundingClientRect().width;
            tagDiv.style.left=(-tagDivWidth/2+(element.offsetLeft)+(rect.width)/2)+"px";
            tagDiv.style.top=(element.offsetTop+30)+'px';
            addListenersToWatchIgnoreButtons(tagDiv.id);    
            
            element.addEventListener('mouseleave',()=>{
                if (!tagDiv.matches(':hover')) {
                    setTimeout(()=>{
                    removeTagData()},100);
                }});

                tagDiv.addEventListener('mouseenter',()=>{
                tagDiv.addEventListener('mouseleave',()=>{
                setTimeout(()=>{removeTagData()},100);    
            });
            })
        }
        }
    }
    xhr.send('tag='+element.textContent);
}

function addListenersToWatchIgnoreButtons(tagName){
    let tagButtons=document.getElementsByClassName('tagButton')[0].querySelectorAll('button');
    tagButtons=Array.from(tagButtons);
    tagButtons.forEach((element)=>{
        element.addEventListener('click',(button)=>{
            watchOrIgnoreTag(tagButtons.indexOf(button.target),tagName);
        })
    })
}

function watchOrIgnoreTag(btnNo,tagName){
    let tagButtons=document.getElementsByClassName('tagButton')[0].querySelectorAll('button');
    tagButtons=Array.from(tagButtons);

    if(btnNo==0){
        let xhr=new XMLHttpRequest();
        xhr.open('POST','/watchOrIgnoreTagForUser.php',true);
        xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400)
                    tagButtons[btnNo].innerHTML=tagButtons[btnNo].innerHTML.includes('Unwatch')?"<i class=\"fa-solid fa-eye\"></i>Watch Tag":"<i class=\"fa-solid fa-eye\"></i>Unwatch Tag";
                
                else console.log(xhr.responseText);
            }
        }
        xhr.send('button='+btnNo+"&tagName="+tagName);
    }
    else{
        let xhr=new XMLHttpRequest();
        xhr.open('POST','watchOrIgnoreTagForUser.php',true);
        xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400)
                    tagButtons[btnNo].innerHTML=tagButtons[btnNo].innerHTML.includes('Don\'t')?"<i class=\"fa-solid fa-ban\"></i>Ignore Tag":"<i class=\"fa-solid fa-ban\"></i>Ignore Tag";
                
                else console.log(xhr.responseText);
            }
        }
        xhr.send('button='+btnNo);
    }
}


function removeTagData(){
    if(document.querySelector('.tagDiv'))  
        document.querySelector('.tagDiv').remove();
}

function vote(voteCount){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/puzzleVote.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if (xhr.readyState === 4){
        if(xhr.status>=200&&xhr.status<=400){
        switch(xhr.responseText){
            case '0':notifyUser('Unknown Error Has Occured'); break;
            case '-1':notifyUser('Cannot Vote For Your Own Puzzle'); break;
            case '-2':notifyUser('You need to have at least 15 experience points to cast a vote. Revote again after winning the privilege.'); break;
            case '-3':createAccountPrompt(); break;
            case '-4':notifyUser('You need to have at least 100 experience points to cast a downvote. Revote again after winning the privilege.'); break; 
            default:designTheVoteButtons(voteCount,xhr.responseText); break;
        }
        }
    }
}
    xhr.send('vote='+voteCount);
}

document.querySelector('.voteUp').addEventListener('click',()=>vote(1));
document.querySelector('.voteDown').addEventListener('click',()=>vote(-1));

function notifyUser(prompt){
    const notification=document.querySelector('.notification');
    notification.style.display='flex';
    document.getElementsByClassName('notificationBody')[0].textContent=prompt;
    notification.style.top='auto';
    notification.style.background='#F7EAEA';
    notification.style.borderColor='#310005';
    document.getElementsByClassName('crossBtn')[0].addEventListener('click',removeNotification);
}

function designTheVoteButtons(voteCount,score){
    console.log(score);
    score=score.split('|')[1];
    let upvote=document.querySelector('.upvote');
    let downvote=document.querySelector('.downvote');

    let st0=document.querySelector('.st0');
    let st1=document.querySelector('.st1');


    let st0Col=window.getComputedStyle(st0).fill;
    let upvoteCol=window.getComputedStyle(upvote).fill;

    let st1Col=window.getComputedStyle(st1).fill;
    let downvoteCol=window.getComputedStyle(downvote).fill;

    if(voteCount>0){
        st0.style.fill = st0Col  === "rgb(8, 169, 111)"?'#ffffff':'#08a96f';
        upvote.style.fill = upvoteCol  === "rgb(65, 64, 66)"? '#f1f1f1' : '#414042';
        
        st1.style.fill='#ffffff';
        downvote.style.fill="rgb(65, 64, 66)";
    }
    else{
        st0.style.fill='#ffffff';
        upvote.style.fill="rgb(65, 64, 66)";

        st1.style.fill=st1Col==="rgb(248, 78, 78)"?'#ffffff':'#f84e4e';
        downvote.style.fill=downvoteCol === "rgb(65, 64, 66)"? '#f1f1f1' : '#414042';
    }
    document.querySelector('.score').innerHTML=score;

}

let puzzleOptions=Array.from(document.querySelectorAll('.puzzleOptions span'));

puzzleOptions[0].addEventListener('click',sharePuzzle);
puzzleOptions[1].addEventListener('click',followPuzzle);
puzzleOptions[2].addEventListener('click',flagPuzzle);

function sharePuzzle(){
    navigator.clipboard.writeText(window.location.href);
    notifyUserGreen('Link Copied to Clipboard successfully');
}

function followPuzzle(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/followPuzzle.php',true);
    xhr.onreadystatechange=function(){
        console.log(xhr.responseText);
        if (xhr.readyState === 4){
        if(xhr.status>=200&&xhr.status<=400)  if(xhr.responseText==1) {
            notifyUserGreen('You are Following this Puzzle. You will be notified whenever this puzzle has any edits or changes.');
        }
            puzzleOptions[1].querySelector('a').textContent=puzzleOptions[1].querySelector('a').textContent.includes('Following')?'Follow':'Following';

    }
}
    xhr.send();
}

function flagPuzzle(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/flagPuzzle.php',true);
    xhr.onreadystatechange=function(){
        if (xhr.readyState === 4){
        if(xhr.status>=200&&xhr.status<=400)  if(xhr.responseText==1) notifyUserGreen('Thanks for Flagging this Puzzle. We would be looking at it.'); 
        else if(xhr.responseText==="-1") notifyUser("You have Already Flagged this puzzle recently. Wait For Moderators Change First.");  
                   
    }
}
    xhr.send();
}

function notifyUserGreen(prompt){
    const notification=document.querySelector('.notification');
    notification.style.display='flex';
    document.getElementsByClassName('notificationBody')[0].textContent=prompt;
    notification.style.top='auto';
    notification.style.background='#EEF7F2';
    notification.style.borderColor='#0c520c';
    document.getElementsByClassName('crossBtn')[0].addEventListener('click',removeNotification);
}

function removeNotification(){
    const notification=document.querySelector('.notification');
    notification.style.display='none';
    notification.style.top='-50%';
}
if(document.getElementsByClassName('editComment')){
    let elements=Array.from(document.getElementsByClassName('editComment'));
    for(let i=0;i<elements.length;i++)
        elements[i].addEventListener('click',event=>editComment(event));
}

if(document.getElementsByClassName('deleteComment')){
    let elements=Array.from(document.getElementsByClassName('deleteComment'));
    for(let i=0;i<elements.length;i++)
        elements[i].addEventListener('click',event=>deleteComment(event));
}

if(document.getElementsByClassName('addComment')[0])
    document.getElementsByClassName('addComment')[0].addEventListener('click',addComment);

function deleteComment(element){
    showDeleteCommentPrompt(element);
}

function showDeleteCommentPrompt(targettedComment){
    const modal = document.createElement('div');
    modal.id = 'myModal';
    modal.className = 'modal';
    modal.style.display = 'none'; 
    
    const modalContent = document.createElement('div');
    modalContent.className = 'modal-content2';

    
    const closeBtn = document.createElement('span');
    closeBtn.className = 'close2';
    closeBtn.innerHTML = '<svg  viewBox="0 0 384 512" width="14px"><path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/></svg>';

    const modalText = document.createElement('div');
    modalText.innerHTML = '<p>Are you sure you want to delete the Comment?</p>';
    modalText.innerHTML+='<div class="innerModalButtons"><button>Yes</button><button>No</button></div>';

    
    modalContent.appendChild(closeBtn);
    modalContent.appendChild(modalText);
    modal.appendChild(modalContent);

    document.body.appendChild(modal);
    modal.style.display = 'block'; 

    let yesNoButtons=document.getElementsByClassName('innerModalButtons')[0].querySelectorAll('button');
    yesNoButtons=Array.from(yesNoButtons);
    console.log(yesNoButtons);
    yesNoButtons.forEach(
        element=>{
            console.log(element);
            element.addEventListener('click',e=>{
                console.log(e);
                let resultFromModalPrompt= yesNoButtons.indexOf(e.target);
                if(resultFromModalPrompt==0){
                    let id=targettedComment.target.id;
                    let xhr=new XMLHttpRequest();
                    xhr.open('POST','/deleteComment.php',true);
                    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
                
                    xhr.onreadystatechange=function(){
                       if(xhr.readyState === 4){
                        console.log(xhr.responseText);
                            if(xhr.status>=200&&xhr.status<=400){
                                if(xhr.responseText==='1'){
                                    notifyUserGreen('Comment Deleted');
                                    document.querySelector('#userComment'+id).remove();
                                    modal.remove();
                                }
                                else notifyUser('Unknown Error. Comment Could not be Deleted');
                            }
                
                       } 
                    }
                    xhr.send('id='+id);}
                    else 
                        modal.remove();
                
            })
        }
    )

    closeBtn.addEventListener('click', function() {
    modal.remove();
    });

    window.addEventListener('click', function(event) {
    if (event.target === modal) 
        modal.remove();
    
    });

}

function showBountyBox(){
    const modal = document.createElement('div');
    modal.id = 'myModal';
    modal.className = 'modal';
    modal.style.display = 'none'; 

    
    const modalContent = document.createElement('div');
    modalContent.className = 'modal-contentBountyBox';

    
    const closeBtn = document.createElement('span');
    closeBtn.className = 'close2';
    closeBtn.innerHTML = '<svg  viewBox="0 0 384 512" width="14px"><path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/></svg>';

    
    const modalText = document.createElement('div');
    modalText.innerHTML = "<div class='spinner'></div>";
    
    let xhr=new XMLHttpRequest();
    xhr.open('GET','/fetchBountyDataForPuzzle.txt',true);
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                modalText.innerHTML=xhr.responseText;
                modalContent.appendChild(closeBtn);
                modalContent.appendChild(modalText);
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                modal.style.display = 'block';
                setTheListenersForBountyBox(modal);
            }
            else console.error(xhr.responseText);
        }
        
    }
    xhr.send();
}

function setTheListenersForBountyBox(modal){
    let bountyButtons=document.getElementsByClassName('bountyButtons')[0].querySelectorAll('button');
    bountyButtons=Array.from(bountyButtons);
    bountyButtons.forEach(element=>{
        element.addEventListener('click',(e)=>{
            let index=bountyButtons.indexOf(e.target);
            if(index==0) customizableBountForThree();
            else customizableBountForFive();
        })
    })

    const closeBtn = document.getElementsByClassName('close2')[0];
    closeBtn.addEventListener('click', function() {
    modal.style.display = 'none'; 
    });

    let inputs=document.getElementsByClassName('modal-contentBountyBox')[0].querySelectorAll('input');
    inputs=Array.from(inputs);
    inputs.forEach(element=>{
        element.addEventListener('input',updateBountyExperienceChange);
    })

    document.getElementsByClassName('submitBounty')[0].querySelector('button').addEventListener('click', submitBounty);
    window.addEventListener('click', function(event) {
    if (event.target === modal) 
        modal.style.display = 'none';
    });
}

function customizableBountForThree(){
    document.getElementsByClassName('Uniform')[0].style.display='none';
    document.getElementsByClassName('Five')[0].style.display='none';
    document.getElementsByClassName('Three')[0].style.display='block';
}

function customizableBountForFive(){
    document.getElementsByClassName('Uniform')[0].style.display='none';
    document.getElementsByClassName('Three')[0].style.display='none';
    document.getElementsByClassName('Five')[0].style.display='block';
}


function editComment(e){
    let event=e.target.parentElement;
    let comment=event.querySelectorAll('span')[0];
    document.getElementsByClassName('addCommentSpan')[0].click();
    document.getElementsByClassName('commentTextArea')[0].value=comment.innerHTML;
    editMode=true;

    if(document.getElementsByClassName('addComment')[0]){
    let addCmntBtn=document.getElementsByClassName('addComment')[0];
    addCmntBtn.textContent='Edit Comment';
    addCmntBtn.classList.remove('addComment');
    addCmntBtn.classList.add('editCommentFinal');
    }
    
    document.getElementsByClassName('editCommentFinal')[0].addEventListener('click',()=>{editCommentFinal(e.target)});
}


function editCommentFinal(e){
    let id=e.id;
    let span=e.parentElement.querySelectorAll('span')[0];
    let textArea=document.getElementsByClassName("commentTextArea")[0];
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/editComment.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');

    xhr.onreadystatechange=function(){
       if(xhr.readyState === 4){
           console.log(xhr.responseText);
            if(xhr.status>=200&&xhr.status<=400){
                if(xhr.responseText==='1') {
                    notifyUserGreen('Comment Edited');
                    span.innerHTML=textArea.value;
                    cancelCommentBox();
                }
                else notifyUser('Unknown Error. Comment Could not be Edited');
            }
       } 
    }
    
    xhr.send('id='+id+"&comment="+encodeURIComponent(textArea.value));
}
if(document.getElementsByClassName('commentTextArea')[0]){
    let textArea=document.getElementsByClassName('commentTextArea')[0];
    textArea.addEventListener('input',checkForCommentText);}

function checkForCommentText(){
    let textArea=document.getElementsByClassName('commentTextArea')[0];
    let comment=textArea.value;
    let instruction=document.getElementsByClassName('commentInstructions')[0];
    if(editMode){
        let addCmntBtn=document.getElementsByClassName('editCommentFinal')[0];
    if(comment.length<6){
        instruction.innerHTML='Enter at least six characters';
        addCmntBtn.disabled=true;
    }
    else {
        instruction.innerHTML=comment.length+'/250';
        addCmntBtn.disabled=false;
    }    
    }
    else{
    let addCmntBtn=document.getElementsByClassName('addComment')[0];
    if(comment.length<6){
        instruction.innerHTML='Enter at least six characters';
        addCmntBtn.disabled=true;
    }
    else {
        instruction.innerHTML=comment.length+'/250';
        addCmntBtn.disabled=false;
    }}
}

function addComment(){
    if(editMode) return;
    let textArea=document.getElementsByClassName('commentTextArea')[0];
    if(textArea.value.length>250){
        let parent=document.getElementsByClassName('puzzleBody')[0];
        const commentWarn = document.createElement("div");
        commentWarn.textContent = "Comment Limit Exceeded";
        commentWarn.classList.add("vibrate");
        commentWarn.classList.add("commentWarn");
        parent.appendChild(commentWarn);
        setTimeout(()=>{
            parent.removeChild(commentWarn);
        },1000);
        return;
    }
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/addComment.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
       if(xhr.readyState === 4){
            console.log(xhr.responseText);
            if(xhr.status>=200&&xhr.status<=400){
                if(xhr.responseText==='-3') createAccountPrompt();
                else if(xhr.responseText!='0') {
                    document.getElementsByClassName('commentArea')[0].innerHTML+=xhr.responseText;
                    document.getElementsByClassName('commentTextArea')[0].value='';
                    document.getElementsByClassName('commentInstructions')[0].innerHTML="0/250";
                    addListernersToAllComments();
                }
                else notifyUser('Unknown Error. Comment Could not be Added.');
            }
       } 
    }
    xhr.send("comment="+encodeURIComponent(textArea.value));
}

function addListernersToAllComments(){
    
if(document.getElementsByClassName('editComment')){
    let elements=Array.from(document.getElementsByClassName('editComment'));
    for(let i=0;i<elements.length;i++)
        elements[i].addEventListener('click',event=>editComment(event));
}

if(document.getElementsByClassName('deleteComment')){
    let elements=Array.from(document.getElementsByClassName('deleteComment'));
    for(let i=0;i<elements.length;i++)
        elements[i].addEventListener('click',event=>deleteComment(event));
}

}

if(document.getElementsByClassName('addCommentSpan')[0])
document.getElementsByClassName('addCommentSpan')[0].addEventListener('click',showCommentBox);
if(document.getElementsByClassName('cancelComment')[0])
document.getElementsByClassName('cancelComment')[0].addEventListener('click',cancelCommentBox);
if(document.getElementsByClassName('addBountySpan')[0])
document.getElementsByClassName('addBountySpan')[0].addEventListener('click',showBountyBox);


function showCommentBox(){
    document.getElementsByClassName('addCommentSpan')[0].style.display='none';
    document.getElementsByClassName('commentContainer')[0].style.display='block';
}

function cancelCommentBox(){
    if(editMode){
    if(document.getElementsByClassName('editCommentFinal')[0]){
        let addCmntBtn=document.getElementsByClassName('editCommentFinal')[0];
            addCmntBtn.textContent='Add Comment';
            addCmntBtn.classList.add('addComment');
            addCmntBtn.classList.remove('editCommentFinal');
        editMode=false;
    }
    }

    document.getElementsByClassName('addCommentSpan')[0].style.display='block';
    document.getElementsByClassName('commentContainer')[0].style.display='none';
}

document.getElementById('labellineId').addEventListener('click',()=>{
    document.getElementById('passWordInput').focus();
})


const inputField = document.getElementById('passWordInput');
inputField.addEventListener('change', checkForPosition);


function checkForPosition(){
const passwordContent = document.querySelector('.passwordContent');
if (inputField.value.trim() !== '') passwordContent.classList.add('no-animation');
else passwordContent.classList.remove('no-animation');
}

document.getElementsByClassName('passwordCheckBtn')[0].addEventListener('click',checkThePassword);

function checkThePassword(){
    let checkBtn=document.getElementsByClassName('passwordCheckBtn')[0];
    if(checkBtn.classList.contains("suspended")) return;
    const passwordContent = inputField.value;
        document.getElementById('comment').innerHTML="";
        let element=document.getElementById('conditionsContent');

    if(passwordContent.length==0){
        element.innerHTML='The Password cannot be empty. Start with a guess.';
        element.classList.add('vibrate');
        setTimeout(() => {
            element.classList.remove('vibrate');
        }, 500);
        setTimeout(()=>{
            element.innerHTML='';
        },1000)
        correctGuess=0;
        changetheConditionStatus(0);
        document.getElementsByClassName("cusCharMap")[0].remove();
        return;
    }
    else{
        const xhr=new XMLHttpRequest();
        xhr.open('POST','/checkThePassword.php','POST');
        xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                console.log(xhr.responseText);
                if(xhr.status>=200&&xhr.status<=400){
                    let text=xhr.responseText;

                    if(text.includes('|')){
                    text=text.split('|');
                    correctGuess=text[text.length-1];
                    changetheConditionStatus();  
                    if(text[0].startsWith('wordle')) {
                        placeTheWordle(text[1],text[0]);
                        removeImage();
                        removeImageSlide();
                    }
                    else if(text[0].startsWith('imageSlide')) {
                        placeTheImageSlide(text[0]);
                        removeWordle();
                        removeImage();
                    }
                    else if(text[0].startsWith('image')) {
                        placeTheImage(text[0]);
                        removeWordle();
                        removeImageSlide();
                    }
                    else{
                        removeImage();
                        removeWordle();
                        removeImageSlide();
                    }
                    if(text[0].startsWith('customCharacterMapping')||text[0].startsWith('customCondition')||text[0].startsWith('imageConditioning')||text[0].startsWith('mathematics')){
                        element.innerHTML=decodeURIComponent(text[1]);
                    if(document.getElementsByClassName('cusCharMap')[0]){
                            document.getElementsByClassName('cusCharMap')[0].innerHTML=decodeURIComponent(text[2]);
                            if(text[0].startsWith('mathematics')) MathJax.typeset();
                    }
                    else{
                        let cusCharMap=document.createElement('div');
                        cusCharMap.classList.add('cusCharMap');
                        cusCharMap.innerHTML=decodeURIComponent(text[2]);
                        document.getElementsByClassName('conditionsDiv')[0].appendChild(cusCharMap);
                        if(text[0].startsWith('mathematics')) MathJax.typeset();

                    }}
                    else {
                        element.innerHTML=(text[0].startsWith('wordle'))?decodeURIComponent(text[2]):decodeURIComponent(text[1]);
                        
                        if(document.getElementsByClassName('cusCharMap')[0])
                            document.getElementsByClassName('cusCharMap')[0].remove(); 
                    }
                    element.classList.add('vibrate');
                    setTimeout(() => {
                        element.classList.remove('vibrate');
                    }, 500);
                    return; }
                    else if(text.trim()=='-3')
                        createAccountPrompt();
                    
                    else{
                        if(text.includes('Puzzle Solved Successfully')) {
                            confetti({
                            particleCount: 100,
                            spread: 70
                        });
                    showSucessMessage();
                    correctGuess=totalConditions;
                    changetheConditionStatus(); 
                    }

                    } 
                }
            }
        }
    xhr.send('password='+passwordContent);
    }
}

function placeTheWordle(wordlesize,conditionTitle){
    wordlesize=wordlesize*1;
    if(!document.querySelector('.wordle')) {
        resetWordleArea(wordlesize);
        wordleRows=document.querySelectorAll('.wordleRow');
        if(!keyDownListenerPlaced)
        document.addEventListener('keydown', async function(event) {
            keyDownListenerPlaced=true;
            if(document.activeElement !== document.querySelector('#passWordInput')){
            if ((event.key.length === 1&&event.key.match(/[a-zA-Z]/))|| event.key === 'Enter'|| event.key === 'Backspace') { 
            if(currentRow>wordlesize) {currentRow=1; currentBox=1;
                document.querySelector('.wordle').remove();
                document.querySelector('.keyboard').remove();
                document.querySelector('.wordleWarning').remove();

                resetWordleArea(wordlesize);
                wordleRows=document.querySelectorAll('.wordleRow');
            }     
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

            if(currentBox==(wordlesize+1)&&event.key==='Enter'){
                await lookForInputWords(conditionTitle);
            }
            }   
        }}
    );
    }
}

function showSucessMessage(){
    document.getElementById('conditionsContent').innerHTML="";
    document.getElementsByClassName('modal')[0].style.display='block';
}


function resetWordleArea(wordlesize){
    var wordleArea =document.createElement('div');
    wordleArea.classList.add('wordle');

for(let i=0;i<wordlesize;i++){
    let rowElement=document.createElement('div');
    rowElement.classList.add('wordleRow');
    for(let j=0;j<wordlesize;j++){
        let boxElement = document.createElement('div');
        boxElement.classList.add('wordleBox');
        rowElement.appendChild(boxElement);
    }
    wordleArea.appendChild(rowElement);
}
    document.getElementsByClassName('puzzleSubsidiaries')[0].appendChild(wordleArea); 
    document.getElementsByClassName('puzzleSubsidiaries')[0].innerHTML+="<div class='wordleWarning'>You need to insert a valid word</div><div class=\"keyboard\"></div>";

    let xhr=new XMLHttpRequest();
    xhr.open('GET','/documents/printWordleKeyBoard.txt',true);
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&xhr.status<=400)
                document.getElementsByClassName('keyboard')[0].innerHTML=xhr.responseText;
        }
    }
    xhr.send();

}

async function lookForInputWords(conditionTitle){
        let check= await checkinDictionary();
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
        currentBox=1;
        await updateBoxesForResult(conditionTitle);
        word="";
}

function updateBoxesForResult(conditionTitle){
    return new Promise((resolve,reject)=>{
        let xhr=new XMLHttpRequest();
        xhr.open("POST","/checkForTheWordleWordInPuzzle.php","true");
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4)
            if(xhr.status>=200&&xhr.status<=400){
                let array=xhr.responseText;
                if(array.includes(',')) {
                        array=array.split(', ');
                        let selectedRow=document.querySelectorAll('.wordleRow')[currentRow-2];
                        
        let boxes = selectedRow.querySelectorAll(".wordleBox");
        for (let i = 0; i < array.length; i++) {
          setTimeout(() => {
            boxes[i].style.transform = "scale(1.1)";
            setTimeout(() => {
              boxes[i].style.transform = "scale(1)";
              if (array[i] === "1") {boxes[i].style.background = "#08b308";
              }
              else if (array[i] === "0") boxes[i].style.background = "#e0e015";
            }, 500);
          }, 500 + i * 300);
        }
        }
        else if(array.includes('Puzzle Solved Successfully')) celebrate();
        
            resolve(1);
            }
            else console.log("Error:"+xhr.status);
        }
        xhr.send("word="+word+"&conditionTitle="+conditionTitle);
        });
}

function checkinDictionary(){
    return new Promise((resolve,reject)=>{
    let xhr=new XMLHttpRequest();
    xhr.open("POST","/checkForTheWordleWord.php","true");
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4)
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText==1) resolve(1);
            else resolve(0);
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


function placeTheImage(singleImage){
    let slideNumber=singleImage.trim().slice('imageConditioning'.length);

    let xhr=new XMLHttpRequest();
    xhr.open('POST','/getNamesOfImages.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400)
                setTheSingleImage(xhr.responseText);
        }
    }
    xhr.send("imageNumber="+slideNumber+"&imageType=singleImage");
}

function placeTheImageSlide(imageSlide){
    let slideNumber=imageSlide.trim().slice('imageSlideConditioning'.length);

    let xhr=new XMLHttpRequest();
    xhr.open('POST','/getNamesOfImages.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400)
                setTheImagesToTheSlidePuzzle(xhr.responseText);
        }
    }

    xhr.send("imageNumber="+slideNumber+"&imageType=imagePieces");
}

function setTheSingleImage(imageName){
    let singleImage=document.createElement("img");
    singleImage.classList.add("singleImage");
    singleImage.src="/puzzleImages/"+imageName;
    if(!document.getElementsByClassName("singleImage")[0])
        document.getElementsByClassName("conditionsDiv")[0].insertBefore(singleImage,document.getElementById("conditionsContent").nextSibling);
}

function setTheImagesToTheSlidePuzzle(imageList){  
    imageList=imageList.split(',');
    console.log(imageList);
    let container;
    let whiteBackg=Math.floor(Math.random()*9);
    if(document.getElementsByClassName('container')[0]){
        container=document.getElementsByClassName('container')[0];
        container.innerHTML="";
    }
    else{   
    container=document.createElement('div');
    container.classList.add('container');
    document.getElementsByClassName('conditionsDiv')[0].insertBefore(container,document.getElementById('conditionsContent'));
    }
    let arr=[];
    let size=80;

    for(let i=0;i<8;i++)
    arr.push(i);
    arr=shuffleMyArray(arr);

    arr.splice(whiteBackg,0,'*');
    //imageList.splice(arr[whiteBackg],0,'*');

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
    puzzleImageSlideListeners();
}

function removeWordle(){
    if(document.querySelector('.wordle')){
        document.querySelector('.wordle').remove();
        document.querySelector('.keyboard').remove();
        document.querySelector('.wordleWarning').remove();
    }
    word="";
    wordleWords=[];
    currentRow=1;
}

function removeImage(){
    if(document.getElementsByClassName('singleImage')[0])
        document.getElementsByClassName('singleImage')[0].remove();
}
function removeImageSlide(){
    if(document.getElementsByClassName('container')[0])
    document.getElementsByClassName('container')[0].remove();
}


document.getElementsByClassName('modalBtn')[0].addEventListener('click',()=>{
    document.getElementsByClassName('modal')[0].style.display='none';
})

function changetheConditionStatus(a=1){
    document.getElementById('conditionsNumbering').innerHTML=correctGuess+"/"+totalConditions;
    document.getElementById('progressBar').style.width=correctGuess/totalConditions*100+"%";
    changeTheMarksInDiamonds(a);
}

function changeTheMarksInDiamonds(parameter){
    correctGuess=correctGuess*1;
    for(let i=0;i<totalConditions;i++){
        diamonds[i].style.background="#f44336";
        diamonds[i].innerHTML="<img src=\"/lock.svg\" id=\"locks\">";
    }

    setTimeout(() => {
    for(let i=0;i<=correctGuess-parameter;i++){
        const spanElement = diamonds[i].querySelector("#locks");
        diamonds[i].style.background = parameter == 0 ? "#f44336" : "#4caf50";
  
        if (parameter == 1) spanElement.src = "/check.svg";
         else spanElement.src = "/lock.svg";
    
        spanElement.classList.add("rotate-and-change");
      }
    }, 500);    
    
    let marginStep=(30+50/totalConditions).toFixed(3);
    if(parameter==1)
    document.getElementsByClassName('conditionsStatistics')[0].style.marginLeft=(200 - correctGuess * marginStep) + "px";
}

document.getElementsByClassName('saveIcon')[0].addEventListener('click',savePuzzle);

function savePuzzle(){
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/savePuzzles.php',true);
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            console.log(xhr.responseText);
            if(xhr.status>=200&&xhr.status<=500){
                if(xhr.responseText.trim()!="3"){
                if(xhr.responseText.trim()=="1"){
                notifyUserGreen("Puzzle Saved Sucessfully");
                document.getElementsByClassName('save')[0].style.fill='#313942';
            }
                else if(xhr.responseText.trim()=="-1"){
                notifyUserGreen("Puzzle Unsaved Sucessfully");
                document.getElementsByClassName('save')[0].style.fill='#ffffff';
            }
            }
            }
            else createAccountPrompt();
        }
    }
    xhr.send();
}

function puzzleImageSlideListeners(){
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

    let container=document.querySelector('.container');
    let targetIndex;
    document.getElementsByClassName('container')[0].addEventListener('click',(e)=>{
    let target=e.target;
    let allChildren=Array.from(document.getElementsByClassName('container')[0].querySelectorAll('.grid-item'));
    let index=allChildren.indexOf(target);

    for(let i=0;i<allChildren.length;i++){
        if(allChildren[i].classList.contains('target'))
            targetIndex=i;
    }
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

function shuffleMyArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
return array;
}
    
function updateBountyExperienceChange(){
    if(document.getElementsByClassName('Three')[0].style.display=='block'){
        let first=document.getElementById('firstThree').value;
        let second=document.getElementById('secondThree').value;
        let third=document.getElementById('thirdThree').value;
        
        let eachBounty=document.getElementsByClassName('Three')[0].querySelector('input[name="bountyToEach"]').value;
        let totalPeople=document.getElementsByClassName('Three')[0].querySelector('input[name="numberOfPeople"]').value;

        let total=eachBounty*totalPeople;
        total=total+parseInt(first)+parseInt(second)+parseInt(third);
        document.getElementsByClassName('threeCount')[0].innerHTML=total;
    }
    else if(document.getElementsByClassName('Five')[0].style.display=='block'){
        let first=document.getElementById('firstFive').value;
        let second=document.getElementById('secondFive').value;
        let third=document.getElementById('thirdFive').value;
        let fourth=document.getElementById('fourthFive').value;
        let fifth=document.getElementById('fifthFive').value;
        
        let eachBounty=document.getElementsByClassName('Five')[0].querySelector('input[name="bountyToEach"]').value;
        let totalPeople=document.getElementsByClassName('Five')[0].querySelector('input[name="numberOfPeople"]').value;

        let total=eachBounty*totalPeople;
        total=total+parseInt(first)+parseInt(second)+parseInt(third)+parseInt(fourth)+parseInt(fifth);
        document.getElementsByClassName('fiveCount')[0].innerHTML=total;
    }
    else{
        let eachBounty=document.getElementsByClassName('Uniform')[0].querySelector('input[name="bountyToEach"]').value;
        let totalPeople=document.getElementsByClassName('Uniform')[0].querySelector('input[name="numberOfPeople"]').value;
        document.getElementsByClassName('uniformCount')[0].innerHTML=eachBounty*totalPeople;
    }
}

function submitBounty(){
    let bountyIndex=0;
    if(document.getElementsByClassName('Three')[0].style.display=='block') bountyIndex=1;
    else if(document.getElementsByClassName('Five')[0].style.display=='block') bountyIndex=2;

    let eachBounty, totalPeople;
    if(bountyIndex==0){
        eachBounty=parseInt(document.getElementsByClassName('Uniform')[0].querySelector('input[name="bountyToEach"]').value);
        totalPeople=parseInt(document.getElementsByClassName('Uniform')[0].querySelector('input[name="numberOfPeople"]').value);
    }
    else if(bountyIndex==1){
        eachBounty=parseInt(document.getElementById('firstThree').value)+'`'+parseInt(document.getElementById('secondThree').value)+'`'+parseInt(document.getElementById('thirdThree').value)+'`'+parseInt(document.getElementsByClassName('Three')[0].querySelector('input[name="bountyToEach"]').value);
        totalPeople=3+parseInt(document.getElementsByClassName('Three')[0].querySelector('input[name="numberOfPeople"]').value);
    }
    else {
        eachBounty=parseInt(document.getElementById('firstFive').value)+'`'+parseInt(document.getElementById('secondFive').value)+'`'+parseInt(document.getElementById('thirdFive').value)+'`'+parseInt(document.getElementById('fourthFive').value)+'`'+parseInt(document.getElementById('fifthFive').value)+'`'+parseInt(document.getElementsByClassName('Five')[0].querySelector('input[name="bountyToEach"]').value);
        totalPeople=5+parseInt(document.getElementsByClassName('Five')[0].querySelector('input[name="numberOfPeople"]').value);
    } 

    console.log(bountyIndex,totalPeople);

        let xhr=new XMLHttpRequest();
        xhr.open('POST','/setBountyForPuzzle.php', true);
        xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400){
                    if(xhr.responseText==1)
                    bountySetSuccessfully();
                    else if(xhr.responseText==-2)
                    createAccountPrompt();
                    else if(xhr.responseText==-3)
                    notifyUser('Only Puzzle Author Can Start a Bounty');
                    else if(xhr.responseText==-4)
                    notifyUser('Author Does not Enough Experience Points To Set This Bounty');    
                    else console.log(xhr.responseText);        
                }
                else console.error(xhr.responseText);
            }
        }
        xhr.send('index='+bountyIndex+'&eachBounty='+eachBounty+'&totalPeople='+totalPeople);
}

if(document.getElementsByClassName('undelete')[0])
    document.getElementsByClassName('undelete')[0].addEventListener('click',undeletePuzzlePrompt);

function undeletePuzzlePrompt(){
        const modal = document.createElement('div');
        modal.id = 'myModal';
        modal.className = 'modal';
        modal.style.display = 'none'; 
    
        
        const modalContent = document.createElement('div');
        modalContent.className = 'modal-content2';
    
        
        const closeBtn = document.createElement('span');
        closeBtn.className = 'close2';
        closeBtn.innerHTML = '<svg  viewBox="0 0 384 512" width="14px"><path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/></svg>';
    
        
        const modalText = document.createElement('div');
        modalText.innerHTML = '<p>Are you sure you want to undelete the Puzzle?</p>';
        modalText.innerHTML+='<div class="innerModalButtons"><button>Yes</button><button>No</button></div>';
    
        
        modalContent.appendChild(closeBtn);
        modalContent.appendChild(modalText);
        modal.appendChild(modalContent);
    
        
        document.body.appendChild(modal);
        modal.style.display = 'block'; 
    
        let yesNoButtons=document.getElementsByClassName('innerModalButtons')[0].querySelectorAll('button');
        yesNoButtons=Array.from(yesNoButtons);
        yesNoButtons.forEach(
            element=>{
                element.addEventListener('click',e=>{
                    let resultFromModalPrompt= yesNoButtons.indexOf(e.target);
                    if(resultFromModalPrompt==0){
                        let xhr=new XMLHttpRequest();
                        xhr.open('POST','/undeletePuzzle.php',true);
                    
                        xhr.onreadystatechange=function(){
                           if(xhr.readyState === 4){
                            console.log(xhr.responseText);
                                if(xhr.status>=200&&xhr.status<=400){
                                    if(xhr.responseText==='1'){
                                        notifyUserGreen('Puzzle Undeleted');
                                        modal.style.display = 'none';
                                        document.getElementsByClassName('deletePrompt')[0].remove();
                                        document.getElementsByClassName('puzzleBody')[0].classList.remove('deletedBody');
                                    }
                                    else notifyUser('Unknown Error. Puzzle Could not be undeleted');
                                }
                           } 
                        }
                        xhr.send();
                    }
                        else modal.style.display = 'none'; 
                }
            )
        }
    )
    
        closeBtn.addEventListener('click', function() {
        modal.style.display = 'none'; 
        });
    
        window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
        });
}

//Hitting Enter on Keyboard
document.getElementById("passWordInput").addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
        document.getElementsByClassName("passwordCheckBtn ")[0].click();
        
    }
});