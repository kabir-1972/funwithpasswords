var achievementRead=0;

var linkCount=0;
var linkTexts=[];
var linksWithTexts=[];
var foundLinkIndexes=[];

window.addEventListener('DOMContentLoaded', () => {
  if(document.getElementsByClassName('profileAbout')[0]){
    let xhr = new XMLHttpRequest();
    xhr.open('POST', '/users/getLinks.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status >= 200 && xhr.status < 300) {
                let data=JSON.parse(xhr.responseText);
                let aboutLinks=data["aboutLinks"];
                let aboutLinksText=data["aboutLinksText"];
                aboutLinks=aboutLinks.split('|');
                aboutLinksText=aboutLinksText.split('|');
                linkTexts=aboutLinks;
                linksWithTexts=aboutLinksText;
                linkCount=linkTexts.length;
                manualLink();
            } else {
                console.log("The XML is:"+data);
                console.error('Error:', xhr.statusText);
            }
        }
    };
    xhr.send();
  }
});


document.getElementsByClassName('leftSectionBtn')[0].addEventListener('click',()=>{
    document.getElementsByClassName('leftSection')[0].style.width='250px';
    document.getElementsByClassName('closeBtn')[0].style.display='block';
  })
  
  document.getElementsByClassName('closeBtn')[0].addEventListener('click',()=>{
    document.getElementsByClassName('leftSection')[0].style.width='0';
    setTimeout(()=>{document.getElementsByClassName('closeBtn')[0].style.display='none'},250);
}
  )
  
if(document.getElementsByClassName('profileAbout')[0]){
manualBold();
manualItalic();
manualUnderline();
manualBlockquote();
manualHeading();
manualHorizontalBar();
}


document.addEventListener('click', (event) => {
    
  if (messageElement &&!messageElement.contains(event.target) &&
  event.target !== messageElement && 
  event.target !==inboxContainer &&
  !inboxContainer.contains(event.target) &&
  messageElement.style.display=='block'){
      
  inboxContainer.click();
  if(achievementContainer.contains(event.target))
    achievementContainer.click();
}
  
  if (achievementElement &&!achievementElement.contains(event.target) &&
  event.target !== achievementElement && 
  event.target!==achievementContainer &&
  !achievementContainer.contains(event.target) &&
  achievementElement.style.display=='block'){
      
  achievementContainer.click();
  if(inboxContainer.contains(event.target))
    inboxContainer.click();
  
}
});


if(document.getElementsByClassName('achievementContainer')[0]&&document.getElementsByClassName('achievementMessageCount')[0].style.opacity!=0){
  let element=document.getElementsByClassName('achievementContainer')[0];
  element.addEventListener('click',()=>{
    let xhr=new XMLHttpRequest();
    xhr.open("POST","/users/makeAllRead.php","true");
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


function manualBold(){
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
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
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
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
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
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
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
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
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
  let content = outputTextElement.innerHTML;
  let updatedContent = content.replace(/\!\-\-\-\!/g, ()=> {
  return '<hr>';
  });
outputTextElement.innerHTML = updatedContent;
}

function manualBlockquote(){
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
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
  let outputTextElement=document.getElementsByClassName('profileAbout')[0];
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
}
