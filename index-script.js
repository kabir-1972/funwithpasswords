document.getElementById('labellineId').addEventListener('click', function() {
    document.getElementById('passWordInput').focus();
});

function updateProgressBar(percentage) {
    const progressBarFill = document.querySelector('.progress-bar-fill');
    progressBarFill.style.width = percentage + '%';
}

document.addEventListener('keydown', function(event) {
    if (document.activeElement.id === 'passWordInput') {
        if (event.key === 'Enter') {
            checkthePassword();
        }
    }
});

const inputField = document.getElementById('passWordInput');
inputField.addEventListener('input', checkForPosition);


const passwordContent = document.querySelector('.passwordContent');
const totalConditions=6;
function checkForPosition(){
    const passwordContent = document.querySelector('.passwordContent');

if (inputField.value.trim() !== '') passwordContent.classList.add('no-animation');
else passwordContent.classList.remove('no-animation');
}

let theConditions=["Password must contain an odd number between 1966 to 1972 that is divisible by 3.",
"Password needs to contain the letters in the name of Capital City of Morocco.",
"Password needs to contain the name of a animal, that's a small, furry mammal with long ears.",
"Password cannot contain any special character, it can only contain numbers and english alphabets",
"Password cannot be more than 12 characters",
"Password cannot contain the letter 't' and 'a' together"
];
let correctGuess=0;
function checkthePassword(){
correctGuess=0;
let timeout;

for(let i=0;i<totalConditions;i++){
    diamonds[i].style.background="#f44336";
    diamonds[i].innerHTML="<img src=\"lock.svg\" id=\"locks\">";
}

let password=document.getElementById('passWordInput').value;
if(password.includes('1971')){
    document.getElementById('comment').innerHTML="Well done. The first guess is correct.";
    timeout=setTimeout(() => {
        document.getElementById('comment').innerHTML="";
    }, 1000);
    correctGuess++;
    changetheConditionStatus();
}
else {
    document.getElementById('comment').innerHTML="";
    correctGuess=0;
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    element.classList.add('vibrate');
    changetheConditionStatus(0);
    timeout=setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);
    return;
}
if(password.includes('r')&&password.includes('t')&&password.includes('b')&&password.includes('a')){
    clearTimeout(timeout);
    document.getElementById('comment').innerHTML="Well done. The second guess is correct.";
    timeout=setTimeout(() => {
        document.getElementById('comment').innerHTML="";
    }, 1000);
    correctGuess++;
    changetheConditionStatus();
}
else{
    document.getElementById('comment').innerHTML="";
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    element.classList.add('vibrate');

    setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);    return;
}
if(password.includes('rabbit')){
    clearTimeout(timeout);
    document.getElementById('comment').innerHTML="Well done. The third guess is correct.";
    timeout=setTimeout(() => {
        document.getElementById('comment').innerHTML="";
    }, 1000);
    correctGuess++;
    changetheConditionStatus();
}
else{
    document.getElementById('comment').innerHTML="";
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    element.classList.add('vibrate');

    setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);    return;
}

if(containsNonEnglishChars(password)){
    clearTimeout(timeout);
    document.getElementById('comment').innerHTML="Well done. The fourth guess is correct.";
    timeout=setTimeout(() => {
        document.getElementById('comment').innerHTML="";
    }, 1000);
    correctGuess++;
    changetheConditionStatus();
}
else{
    document.getElementById('comment').innerHTML="";
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    element.classList.add('vibrate');

    setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);    return;
}
if(password.length<=12){
    clearTimeout(timeout);
    document.getElementById('comment').innerHTML="Well done. The fifth guess is correct.";
    timeout=setTimeout(() => {
        document.getElementById('comment').innerHTML="";
    }, 1000);
    correctGuess++;
    changetheConditionStatus();
}
else{
    document.getElementById('comment').innerHTML="";
    clearTimeout(timeout);
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    element.classList.add('vibrate');

    timeout=setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);    return;
}

if(!password.includes('ta')){
    clearTimeout(timeout);
    document.getElementById('comment').innerHTML="Well done. The sixth guess is correct.";
    timeout=setTimeout(() => {
        document.getElementById('comment').innerHTML="";
    }, 1000);
    correctGuess++;
    changetheConditionStatus();
}
else{
    document.getElementById('comment').innerHTML="";
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    element.classList.add('vibrate');

    setTimeout(() => {
        element.classList.remove('vibrate');
    }, 500);    return;
}

if(correctGuess==totalConditions){
    clearTimeout(timeout);
    document.getElementById('comment').innerHTML="Well Done. You have successfully guessed the whole Password";
    document.getElementById('comment').classList.add("puzzleComplete");
    confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
        
    document.getElementById('conditionsContent').innerHTML="";
    return;
}

}

function changetheConditionStatus(a=1){
    document.getElementById('conditionsNumbering').innerHTML=correctGuess+"/"+totalConditions;
    document.getElementById('progressBar').style.width=correctGuess/totalConditions*100+"%";
    showtheNextCondition(a);
}

function showtheNextCondition(a){
    let element=document.getElementById('conditionsContent');
    element.innerHTML=theConditions[correctGuess];
    changeTheMarksInDiamonds(a);
}

function containsNonEnglishChars(input) {
    const regex = /[^a-zA-Z]/;
    return regex.test(input);
}

    let diamonds=document.getElementsByClassName('diamond');
    let locks=document.querySelectorAll('#locks');

function changeTheMarksInDiamonds(parameter){
    setTimeout(() => {
    for(let i=0;i<=correctGuess-parameter;i++){
        const spanElement = diamonds[i].querySelector("#locks");
        diamonds[i].style.background = parameter == 0 ? "#f44336" : "#4caf50";
  
        if (parameter == 1) {
          spanElement.src = "check.svg";
        } else {
            console.log(spanElement);
          spanElement.textContent = "lock";
        }
        spanElement.classList.add("rotate-and-change");
      }
    }, 500);    

  if(parameter==1){
    document.getElementsByClassName('conditionsStatistics')[0].style.paddingLeft=200-correctGuess*50+"px";
  }

}

document.addEventListener('DOMContentLoaded', () => {
    const slideElements = document.querySelectorAll('.slide-in');
  
    const checkVisibility = () => {
      const windowHeight = window.innerHeight;
  
      slideElements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const elementBottom = element.getBoundingClientRect().bottom;
  
        if (elementTop < windowHeight && elementBottom >= 0) {
          element.classList.add('visible');
        } else {
          element.classList.remove('visible');
        }
      });
    };
  
    window.addEventListener('scroll', checkVisibility);
  });
  
const leftPrompt = document.querySelector('.leftPrompt');
const rightPrompt = document.querySelector('.rightPrompt');
const leftlink = leftPrompt.querySelector('a');
const rightlink = rightPrompt.querySelector('a');


function changeBackgroundColor(color) {
    if(color!=""){
    leftPrompt.style.backgroundColor = color;
    leftPrompt.style.color="#D2242E";
    rightPrompt.style.backgroundColor = "#D2242E";
    rightPrompt.style.color=color;
    leftlink.style.backgroundColor="#D2242E";
    leftlink.style.color="#ffffff";
    rightlink.style.backgroundColor=color;
    rightlink.style.color="#D2242E";

}
    if(color==""){
    rightPrompt.style.backgroundColor="#ffffff";
    rightPrompt.style.color="#D2242E";
    leftPrompt.style.backgroundColor = "#D2242E";
    leftPrompt.style.color=color;
    leftlink.style.backgroundColor=color;
    leftlink.style.color="#D2242E";
    rightlink.style.backgroundColor="#D2242E";
    rightlink.style.color="#ffffff";

}}


leftlink.addEventListener('mouseover', () => changeBackgroundColor('#ffffff'));
leftlink.addEventListener('mouseout', () => changeBackgroundColor(''));
rightlink.addEventListener('mouseover', () => changeBackgroundColor('#ffffff'));
rightlink.addEventListener('mouseout', () => changeBackgroundColor(''));

const leftDiv = document.getElementById('leftWebsiteInfo');
const rightDiv = document.getElementById('rightWebsiteInfo');

const observerOptions = {
    root: null,
    threshold: 0.1
};

const observerCallback = (entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            observer.unobserve(entry.target);
        }
    });
};

const observer = new IntersectionObserver(observerCallback, observerOptions);

observer.observe(leftDiv);
observer.observe(rightDiv);

function sendEmail(){
    let email=document.getElementById("newsletterEmail").value;
    if(isValidEmail(email)){
        email=decodeURIComponent(email);
        let xhr=new XMLHttpRequest();
        xhr.open('POST','sendEmailsForNewsletter.php');
        xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
        xhr.onreadystatechange=function(){
            if(xhr.readyState==4){
                if(xhr.status>=200&&xhr.status<=400){
                    showEmailAcceptance(xhr.responseText);
                }
                else console.log(xhr.responseText);
            }
        }
        xhr.send('email='+email);
    }
    else showEmailAcceptance('Valid Email Required');
}

function showEmailAcceptance(str){
    str=str.replace('letter on','letter on <br>');
    console.log(str);
    let updateDiv=document.createElement('div');
    updateDiv.classList.add('editComplete');
    updateDiv.innerHTML="<div>"+str+"</div><div class='bar'></div>";
    if(!document.getElementsByClassName('editComplete')[0])  {
    document.getElementsByTagName('body')[0].appendChild(updateDiv);
    setTimeout(()=>{
        updateDiv.style.right='50px';
        },50);
    
    setTimeout(()=>{
    updateDiv.remove();  
    },1500);
    }
}
function isValidEmail(email) {
    if(email.length>320) return false;
    const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailRegex.test(email);
}

var options = {
    strings: ["Create a Puzzle By Yourself", "Use  Different Tags", "Share The Puzzle and Enjoy"],
    typeSpeed: 100,
    backSpeed: 100,
    backDelay: 1000,  // Delay before starting to erase
    loop: true,
    showCursor: false
  };

var options2 = {
    strings: ["Solve Puzzle From Others", "Find Interesting Puzzles"],
    typeSpeed: 100,
    backSpeed: 100,
    backDelay: 1000,  // Delay before starting to erase
    loop: true,
    showCursor: false
  };  

var typed = new Typed("#leftH1", options); 
var typed = new Typed("#rightH1", options2);  