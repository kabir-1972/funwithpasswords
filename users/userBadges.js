let allBadgeButtons, bronzeBadgeButtons, silverBadgeButtons, goldBadgeButtons;
if(document.getElementById('allBadgesButtons'))
    allBadgeButtons=document.getElementById('allBadgesButtons').querySelectorAll('button');

if(document.getElementById('bronzeBadgesButtons'))
    bronzeBadgeButtons=document.getElementById('bronzeBadgesButtons').querySelectorAll('button');

if(document.getElementById('silverBadgesButtons'))
    silverBadgeButtons=document.getElementById('silverBadgesButtons').querySelectorAll('button');

if(document.getElementById('goldBadgesButtons'))
    goldBadgeButtons=document.getElementById('goldBadgesButtons').querySelectorAll('button');

console.log(silverBadgeButtons);
if(allBadgeButtons)
    allBadgeButtons=Array.from(allBadgeButtons);

if(bronzeBadgeButtons)
    bronzeBadgeButtons=Array.from(bronzeBadgeButtons);

if(silverBadgeButtons)
    silverBadgeButtons=Array.from(silverBadgeButtons);

if(goldBadgeButtons)
    goldBadgeButtons=Array.from(goldBadgeButtons);

if(allBadgeButtons)
allBadgeButtons.forEach((element)=>{
    element.addEventListener('click',(event)=>{workWithAllBadges(event);});
});

if(bronzeBadgeButtons)
bronzeBadgeButtons.forEach((element)=>{
    element.addEventListener('click',(event)=>{workWithBronzeBadges(event);});
});

if(silverBadgeButtons)
silverBadgeButtons.forEach((element)=>{
    element.addEventListener('click',(event)=>{workWithSilverBadges(event);});
});

if(goldBadgeButtons)
goldBadgeButtons.forEach((element)=>{
    element.addEventListener('click',(event)=>{workWithGoldBadges(event);});
});


function workWithAllBadges(e){
    e=e.target;
    if(e.classList.contains('active')) return;
    let buttonNo=e.innerHTML;
    console.log(buttonNo);
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/users/fetchUserBadges.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                let badgeContent=document.getElementsByClassName("badgeContent")[0].innerHTML;
                let navButtons=badgeContent.split('</div>')[0];
                navButtons=navButtons.replace('class="active"','');
                navButtons=navButtons.replace('id="allBadges">'+buttonNo,'id="allBadges" class="active">'+buttonNo);
                document.getElementsByClassName("badgeContent")[0].innerHTML=navButtons+'</div>'+xhr.responseText;

                resetEventHandler(0);
            }
            else console.log(xhr.responseText);
        }
    }
    xhr.send('start='+buttonNo+"&typeOfBadge=0");
}

function workWithBronzeBadges(e){
    e=e.target;
    let buttonNo=e.innerHTML;
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/users/fetchUserBadges.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                let badgeContent=document.getElementsByClassName("badgeContent")[1].innerHTML;
                let navButtons=badgeContent.split('</div>')[0];
                navButtons=navButtons.replace('class="active"','');
                navButtons=navButtons.replace('id="bronzeBadges">'+buttonNo,'id="bronzeBadges" class="active">'+buttonNo);

                document.getElementsByClassName("badgeContent")[1].innerHTML=navButtons+'</div>'+xhr.responseText;
                resetEventHandler(1);
            }
            else console.log(xhr.responseText);
        }
    }
    xhr.send('start='+buttonNo+"&typeOfBadge=1");
}

function workWithSilverBadges(e){
    e=e.target;
    let buttonNo=e.innerHTML;
    console.log(buttonNo);
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/users/fetchUserBadges.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                let badgeContent=document.getElementsByClassName("badgeContent")[2].innerHTML;
                let navButtons=badgeContent.split('</div>')[0];
                
                navButtons=navButtons.replace('class="active"','');
                navButtons=navButtons.replace('id="silverBadges">'+buttonNo,'id="silverBadges" class="active">'+buttonNo);

                document.getElementsByClassName("badgeContent")[2].innerHTML=navButtons+'</div>'+xhr.responseText;
                resetEventHandler(2);
            }
            else console.log(xhr.responseText);
        }
    }
    xhr.send('start='+buttonNo+"&typeOfBadge=2");
}

function workWithGoldBadges(e){
    e=e.target;
    let buttonNo=e.innerHTML;
    let xhr=new XMLHttpRequest();
    xhr.open('POST','/users/fetchUserBadges.php',true);
    xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                let badgeContent=document.getElementsByClassName("badgeContent")[3].innerHTML;
                let navButtons=badgeContent.split('</div>')[0];
                
                navButtons=navButtons.replace('class="active"','');
                navButtons=navButtons.replace('id="goldBadges">'+buttonNo,'id="goldBadges" class="active">'+buttonNo);

                document.getElementsByClassName("badgeContent")[3].innerHTML=navButtons+'</div>'+xhr.responseText;
                resetEventHandler(3);
            }
            else console.log(xhr.responseText);
        }
    }
    xhr.send('start='+buttonNo+"&typeOfBadge=3");
}

function resetEventHandler(badgeContainer){
    
switch(badgeContainer){
    case 0: 
    resetBadgeButtons=document.getElementById('allBadgesButtons').querySelectorAll('button');
    resetBadgeButtons.forEach((element)=>{
        element.addEventListener('click',(event)=>{workWithAllBadges(event);});});
    break;  
    
    case 1: 
    resetBadgeButtons=document.getElementById('bronzeBadgesButtons').querySelectorAll('button');
    resetBadgeButtons.forEach((element)=>{
        element.addEventListener('click',(event)=>{workWithBronzeBadges(event);});});
    break;  

    case 2: 
    resetBadgeButtons=document.getElementById('silverBadgesButtons').querySelectorAll('button');
    resetBadgeButtons.forEach((element)=>{
        element.addEventListener('click',(event)=>{workWithSilverBadges(event);});});
    break;  

    case 3:
        resetBadgeButtons=document.getElementById('goldBadgesButtons').querySelectorAll('button');
    resetBadgeButtons.forEach((element)=>{
        element.addEventListener('click',(event)=>{workWithGoldBadges(event);});});
    break;  
}
}
