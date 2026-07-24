let tagButtons=document.getElementsByClassName('tagButtons')[0].querySelectorAll('span');
tagButtons=Array.from(tagButtons);

tagButtons.forEach((spanElement)=>{
    spanElement.addEventListener('click',(element)=>{fetchTagData(element)})
});

function fetchTagData(element){
    element=element.target;
    if(element.classList.contains('activeTagButton')) return;
    let index=tagButtons.indexOf(element);
    tagButtons.forEach((spanElement)=>{
        spanElement.classList.remove('activeTagButton');
    });

    element.classList.add('activeTagButton');
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/users/fetchUserTags.php',true);
    xhr.setRequestHeader('content-type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                document.getElementsByClassName('tagsData')[0].innerHTML=xhr.responseText;
            }
        }
    }
    xhr.send('index='+index);

}