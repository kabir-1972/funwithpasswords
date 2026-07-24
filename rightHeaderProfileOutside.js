//Similar to rightHeaderProfile.js just for pages outside the user Profile Section

if(document.getElementsByClassName('leftSectionBtn')[0])
document.getElementsByClassName('leftSectionBtn')[0].querySelector('img').addEventListener('click',()=>{
    document.getElementsByClassName('leftSection')[0].style.width="250px";
    document.getElementsByClassName('leftSectionBtn')[0].querySelector('img').style.visibility='hidden';
  })
 
if(document.getElementsByClassName('closeBtn')[0]) 
  document.getElementsByClassName('closeBtn')[0].addEventListener('click',()=>{
    document.getElementsByClassName('leftSection')[0].style.width="0";
    setTimeout(()=>{
    document.getElementsByClassName('leftSectionBtn')[0].querySelector('img').style.visibility='visible';},400);
  })
  
  if(document.getElementsByClassName('rightSectionBtn')[0]){
    document.getElementsByClassName('rightSectionBtn')[0].querySelector('img').addEventListener('click',()=>{
    document.getElementsByClassName('rightSection')[0].style.width="350px";
    document.getElementsByClassName('rightSectionBtn')[0].querySelector('img').style.visibility='hidden';
  })
  document.getElementsByClassName('closeBtn')[1].addEventListener('click',()=>{
    document.getElementsByClassName('rightSection')[0].style.width="0";
    setTimeout(()=>{
    document.getElementsByClassName('rightSectionBtn')[0].querySelector('img').style.visibility='visible';},400);
  })
  }
  
  if(document.getElementsByClassName('inboxContainer')[0]){
    let element=document.getElementsByClassName('inboxContainer')[0];
    element.addEventListener('click',()=>{
    document.getElementsByClassName('messageLists')[0].style.display=document.getElementsByClassName('messageLists')[0].style.display=='block'?'none':'block';
    const currentBg = window.getComputedStyle(element).backgroundColor;
    element.style.background = (document.getElementsByClassName('messageLists')[0].style.display=='none'?"rgb(23, 23, 23)":"rgb(49, 57, 66)");
  });
  } 
  
  if(document.getElementsByClassName('achievementContainer')[0]){
      let element=document.getElementsByClassName('achievementContainer')[0];
      element.addEventListener('click',()=>{
      document.getElementsByClassName('achievementLists')[0].style.display=document.getElementsByClassName('achievementLists')[0].style.display=='block'?'none':'block';
    
      element.style.background = (document.getElementsByClassName('achievementLists')[0].style.display=='none'?"rgb(23, 23, 23)":"rgb(49, 57, 66)");
      let achievementMessageCount=document.getElementsByClassName('achievementMessageCount')[0];
      if(achievementMessageCount.style.opacity!='0'){
        let xhr=new XMLHttpRequest();
        xhr.open("POST","/makeAllReadOutside.php","true");
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        xhr.onreadystatechange=function(){
          if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText=="1"){
            achievementMessageCount.style.opacity='0';
            achievementRead=false;
          }
          }
          else console.log(xhr.responseText);
        }
        //Sending any value of type is okay, whether it be 1,2 or 3
        xhr.send("type=2");
      }
    });
    } 
    
    
    if(document.getElementsByClassName('markPrompt')[0]){
      let element=document.getElementsByClassName('markPrompt')[0].getElementsByTagName('span')[0];
      element.addEventListener('click',()=>{
        if(element.id==='active'){
        let xhr=new XMLHttpRequest();
        xhr.open("POST","/makeAllReadOutside.php","true");
        xhr.onreadystatechange=function(){
          if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText=="1"){
            document.getElementsByClassName('inboxMessageCount')[0].style.opacity='0';
            document.getElementsByClassName('inboxContainer')[0].click();
            document.getElementsByClassName('markPrompt')[0].id='inactive';
            element.removeAttribute("id");
          }
    
          }
          else console.log(xhr.responseText);
        }
        xhr.send();
      }
      })
    
    }
    
    var messageElement=document.getElementsByClassName('messageLists')[0];
    var inboxContainer=document.getElementsByClassName('inboxContainer')[0];
    
    var achievementElement=document.getElementsByClassName('achievementLists')[0];
    var achievementContainer=document.getElementsByClassName('achievementContainer')[0];
    
  if(messageElement&&inboxContainer&&achievementContainer&&achievementElement){

    document.addEventListener('click', (event) => {
      if (!messageElement.contains(event.target) &&
      event.target !== messageElement && 
      event.target!==inboxContainer &&
      !inboxContainer.contains(event.target) &&
      messageElement.style.display=='block'){
          
      inboxContainer.click();
      if(achievementContainer.contains(event.target))
        achievementContainer.click();
    }
      
      if (!achievementElement.contains(event.target) &&
      event.target !== achievementElement && 
      event.target!==achievementContainer &&
      !achievementContainer.contains(event.target) &&
      achievementElement.style.display=='block'){
          
      achievementContainer.click();
      if(inboxContainer.contains(event.target))
        inboxContainer.click();
      
    }
    });
    }
    
    if(document.getElementsByClassName('achievementContainer')[0]&&document.getElementsByClassName('achievementMessageCount')[0].style.opacity!=0){
      let element=document.getElementsByClassName('achievementContainer')[0];
      element.addEventListener('click',()=>{
        let xhr=new XMLHttpRequest();
        xhr.open("POST","/makeAllReadOutside.php","true");
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        xhr.onreadystatechange=function(){
          console.log(xhr.responseText);
          if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText=="1"){
            document.getElementsByClassName('achievementMessageCount')[0].style.opacity='0';
            document.getElementsByClassName('achievementContainer')[0].click();
          }
    
          }
          else console.log(xhr.responseText);
        }
        xhr.send("type=2");
      })
    
    }
      
if(document.getElementsByClassName('cookieYes')[0])
  document.getElementsByClassName('cookieYes')[0].addEventListener('click',setCookieForCookiePermission);
    
function setCookieForCookiePermission(){
  console.log(5);
  document.cookie="darkCookie=1; max-age=3135600;";
  document.getElementsByClassName('cookieDiv')[0].remove();
}
    