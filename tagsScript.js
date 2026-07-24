const fullUrl = window.location.href;
let hashPart = fullUrl.split('#')[1] || '';
let activeBtn=1;
let allowtoScroll=false;

if(hashPart!="")
  chooseDataFroHashPart(hashPart);

else if(hashPart=="") {allowtoScroll=false; fetchPage(1);}

function chooseDataFroHashPart(hashPart){
  const xhr = new XMLHttpRequest();
  xhr.open('POST', 'getTagsList.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

  xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
      let activebtn=this.responseText; 
      allowtoScroll=true;

      fetchPage(activebtn);
      document.getElementById('a'+activeBtn).classList.remove('active');
      document.getElementById('b'+activeBtn).classList.remove('active');
  
      document.getElementById('a'+activebtn).classList.add('active');
      document.getElementById('b'+activebtn).classList.add('active');
  
      activeBtn=activebtn; 
    }
          
    else if (xhr.readyState === 4) 
    console.error('Failed to load the text file:', xhr.status, xhr.statusText);
      
  };
  
  xhr.send("tagName="+hashPart);
}

let navButtons=document.getElementsByClassName('navButtons')[0];
let navButtons2=document.getElementsByClassName('navButtons')[1];
let buttons1 = navButtons.children;
let buttons2= navButtons2.children;

let buttons = [...buttons1, ...buttons2];

for (let i = 0; i < buttons.length; i++) {
  buttons[i].addEventListener('click', function(e) {
    let id=e.target.id;
    fetchPage(id[id.length-1]);
    document.getElementById('a'+activeBtn).classList.remove('active');
    document.getElementById('b'+activeBtn).classList.remove('active');

    document.getElementById('a'+id[id.length-1]).classList.add('active');
    document.getElementById('b'+id[id.length-1]).classList.add('active');

    activeBtn=id[id.length-1];

  });
}

function fetchPage(page){
   
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'documents/tagsData-'+page+'.txt', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
        document.querySelector('.tagContent').innerHTML = xhr.responseText;
        MathJax.typeset();
        if(allowtoScroll)
        customScrollTo(document.querySelector('#'+hashPart), -50, 500);
      }  
         else if (xhr.readyState === 4) 
            console.error('Failed to load the text file:', xhr.status, xhr.statusText);
        
    };
    xhr.send();
}

function customScrollTo(element, offset, duration) {
  if(!element) return;
  const start = window.scrollY || document.documentElement.scrollTop;
  const startTime = performance.now();

  function animateScroll(currentTime) {
      const timeElapsed = currentTime - startTime;
      const progress = Math.min(timeElapsed / duration, 1);
      const easeInOutQuad = t => t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;

      window.scrollTo(0, start + (element.getBoundingClientRect().top + window.scrollY - start + offset) * easeInOutQuad(progress));

      if (progress < 1) requestAnimationFrame(animateScroll);
      
  }
  requestAnimationFrame(animateScroll);
}

document.querySelector('input[name="bar"]').addEventListener('input',()=>{
  let tagInput=document.querySelector('input[name="bar"]');
  if(tagInput.value=="") designTagData("");
  else
   if(document.querySelector('.instructions')) 
    document.querySelector('.instructions').style.display='block';

  tagInput=tagInput.value;
 
 document.getElementsByClassName('tagsDiv')[0].innerHTML="";
 document.getElementsByClassName('tagsDiv')[0].classList.add('spinner');
 
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'fetchTagData.php', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  
  xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {   
         document.getElementsByClassName('tagsDiv')[0].classList.remove('spinner');
         designTagData(this.responseText);
     }
  };
  xhr.send("tagInput="+tagInput);
 })
 
 
 function designTagData(text){
     const parentDiv = document.getElementsByClassName('tagsDiv')[0];
     if(text==""){
     parentDiv.style.display="none";
     return;
     }
 
     else parentDiv.style.display='flex';
     parentDiv.innerHTML="";
     
     let queryString;
 
     if(text.trim()=="No matching records found."){
     queryString='<div class="tagInfo" style="width:auto"><div class="tag">'+text+'</div></div>';
     parentDiv.innerHTML+=queryString;
     return;
     }
     text=text.slice(0,-1);
     text=text.split('|');
 
     parentDiv.innerHTML+="<h3>Total <span id='number'>"+text.length/3+"</span> matches found<hr></h3>";
     for(let i=0;i<text.length;i=i+3){
     queryString='<div class="tagInfo"><div class="tagTitle"><div class="tagName"><div class="tag">'+text[i]+'</div></div><div class="tagUsage"><span id="number">'+text[i+2]+'</span> puzzles</div></div><p>'+text[i+1]+'</p></div>';
     parentDiv.innerHTML+=queryString;
     }
     addListenersToTags();
}


function handleClickOutside(event) {
  if (event.target !== document.getElementsByClassName('tagsDiv')[0]) 
      document.getElementsByClassName('tagsDiv')[0].style.display = 'none';
  
}

document.addEventListener('click', handleClickOutside);

function addListenersToTags(){
let tagElements=document.querySelectorAll('.tagInfo');

tagElements.forEach(element => {
  element.addEventListener('click', function() {
    let tagName=this.querySelector('.tag').textContent;
    hashPart=tagName
    chooseDataFroHashPart(tagName);
  });
});


}
document.getElementsByClassName('leftSectionBtn')[0].addEventListener('click',()=>{
  document.getElementsByClassName('leftSection')[0].style.width='250px';
  document.getElementsByClassName('closeBtn')[0].style.display='block';
})

document.getElementsByClassName('closeBtn')[0].addEventListener('click',()=>{
  document.getElementsByClassName('leftSection')[0].style.width='0';
})