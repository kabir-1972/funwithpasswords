let tabs=document.getElementsByClassName('criteria')[0].querySelectorAll('.tab');
tabs=Array.from(tabs);
tabs.forEach((element)=>{
    element.addEventListener('click',(elem)=>{fetchPuzzlesToSolve(elem)});
})

function fetchPuzzlesToSolve(elem){
    let element=elem.target;
    if(element.classList.contains('activeTab')) return;

    for(let i=0;i<tabs.length;i++)
        tabs[i].classList.remove('activeTab');

    element.classList.add('activeTab');
   
    let index=tabs.indexOf(element);
    let xhr=new XMLHttpRequest();
    xhr.open('POST','fetchPuzzlesToSolve.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.readyState==4)
                document.getElementsByClassName('listOfPuzzles')[0].innerHTML=xhr.responseText;
        }
        else console.log(xhr.responseText);
    }
    xhr.send('index='+index);
}




let tagDiv, tagSpans, hoverTimeout;
const viewportWidth = window.innerWidth;

if(document.getElementsByClassName('listOfTags').length>0){
    let listOfTags=document.getElementsByClassName('listOfTags');
    for(let i=0;i<listOfTags.length;i++){
    
    tagSpans=Array.from(document.getElementsByClassName('listOfTags')[i].querySelectorAll('a'));
    for(let j=0;j<tagSpans.length;j++){
    tagSpans[j].addEventListener('mouseenter',(element)=>{
    if(hoverTimeout)
    clearTimeout(hoverTimeout);
    hoverTimeout=setTimeout(()=>{
    fetchTagData(element,i)},1000);
});
}}

}



function fetchTagData(element,i){
    element=element.target;
    if(!element.matches(':hover')) return;
    const rect=element.getBoundingClientRect();
    const puzzleElement=document.getElementsByClassName('puzzle')[i];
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
            puzzleElement.insertAdjacentElement('afterend', tagDiv);
            const tagDivWidth=tagDiv.getBoundingClientRect().width;
            if(viewportWidth<=800)
            tagDiv.style.left=((-tagDivWidth/2+(element.offsetLeft)+(rect.width)/2)+30)+"px";
            else tagDiv.style.left=(-tagDivWidth/2+(element.offsetLeft)+(rect.width)/2)+"px";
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