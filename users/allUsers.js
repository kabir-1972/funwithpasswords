let criteriaTabs=document.getElementsByClassName('criteria')[0].querySelectorAll('div');
criteriaTabs=Array.from(criteriaTabs);
criteriaTabs.forEach((element)=>{
    element.addEventListener('click',(element)=>{fetchAllUsers(element)});
});

function fetchAllUsers(element){
    element=element.target;
    if(element.classList.contains('activeTab')) return;

    for(let i=0;i<criteriaTabs.length;i++)
        criteriaTabs[i].classList.remove('activeTab');

    element.classList.add('activeTab');

    let index=criteriaTabs.indexOf(element);
    let xhr=new XMLHttpRequest();
    xhr.open('POST','fetchAllUsersData.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.readyState==4)
                document.getElementsByClassName('listOfUsers')[0].innerHTML=xhr.responseText;
        }
        else console.log(xhr.responseText);
    }
    xhr.send('index='+index);
}
