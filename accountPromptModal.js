function createAccountPrompt(){
    let modalForAccount=document.getElementsByClassName('modalForAccount')[0];
    modalForAccount.style.display='block';
    if(modalForAccount.innerHTML.trim().length==0){
    modalForAccount.classList.add('spinner');
    modalForAccount.classList.add('spinnerForModals');

    let xhr=new XMLHttpRequest();
    xhr.open('GET','/documents/accountModal.txt',true);
    xhr.onreadystatechange=function(){
        if(xhr.readyState==4){
            if(xhr.status>=200&&xhr.status<=400){
                modalForAccount.classList.remove('spinner');
                modalForAccount.classList.remove('spinnerForModals');
                setTimeout(()=>{
                modalForAccount.innerHTML=xhr.responseText;
                addListenersToModalForAccount();
                },300);
            }
            else console.log(xhr.responseText);
        }
    }
    xhr.send();
    }
}

function closeModal(element){
    element=element.target;
    document.getElementsByClassName('modalForAccount')[0].style.display='none';
    element.removeEventListener('click',closeModal);
}

function addListenersToModalForAccount(){
    document.getElementsByClassName('closeModalButton')[0].addEventListener('click',(element)=>{closeModal(element)});
    document.getElementsByClassName('passwordBtn')[0].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});
    document.getElementsByClassName('passwordBtn')[1].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});
    document.getElementsByClassName('passwordBtn')[2].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});
    document.getElementsByClassName("googlePrompt")[0].addEventListener('click',googleAccount);
    document.getElementsByClassName("googlePrompt")[1].addEventListener('click',googleAccount);
    
    let modalAccountForContent=document.getElementsByClassName("modal-contentForAccount")[0];
    
    if(modalAccountForContent){
    document.addEventListener('click', function(event) {
        if (!modalAccountForContent.contains(event.target)) 
        modalAccountForContent.remove();
        document.getElementsByClassName("modalForAccount")[0].style.display="none";
    });
    }
    let signInElement=document.getElementsByClassName('signInForModal')[0];
    const passwordInput = signInElement.querySelector('.password input');
    const inputMarker = signInElement.querySelectorAll('.inputMarker')[1];
    
    document.getElementsByClassName('signInButtonOnModal')[0].addEventListener('click',signIn);
    passwordInput.addEventListener('focus', () => {
        inputMarker.style.width = '290px';
    });
    
    passwordInput.addEventListener('blur', () => {
        inputMarker.style.width = '';
    });


    let registerElement=document.getElementsByClassName('registerForModal')[0];
    const passwordInput2 = registerElement.querySelector('.password input');
    const inputMarker2 = registerElement.querySelectorAll('.inputMarker')[1];
    
    passwordInput2.addEventListener('focus', () => {
        inputMarker2.style.width = '290px';
    });
    
    passwordInput2.addEventListener('blur', () => {
        inputMarker2.style.width = '';
    });


let accountPromptButtons=document.getElementsByClassName('modalTitle')[0].querySelectorAll('button');
accountPromptButtons=Array.from(accountPromptButtons);
accountPromptButtons.forEach((btn)=>{
    btn.addEventListener('click',(elem)=>{
        
        let index=accountPromptButtons.indexOf(elem.target);
        let activeElement=elem.target;
        if(activeElement.classList.contains('activeElement')) return;
        if(index==0){
            accountPromptButtons[1].classList.remove('activeElement');
            activeElement.classList.add('activeElement');
            document.getElementsByClassName('registerForModal')[0].style.opacity=0;
            setTimeout(()=>{
            document.getElementsByClassName('signInForModal')[0].style.display="block";
            },300);
            setTimeout(()=>{
            document.getElementsByClassName('signInForModal')[0].style.opacity=1;
            document.getElementsByClassName('registerForModal')[0].style.display="none";
            },500);
        }
        else if(index==1){

            accountPromptButtons[0].classList.remove('activeElement');
            activeElement.classList.add('activeElement');
            document.getElementsByClassName('signInForModal')[0].style.opacity=0;
            document.getElementsByClassName('registerForModal')[0].style.display="block";
            setTimeout(()=>{
            document.getElementsByClassName('registerForModal')[0].style.opacity=1;
            document.getElementsByClassName('signInForModal')[0].style.display="none";
            },500);
        }   
    });
});
document.getElementsByClassName('getCode')[0].addEventListener('click',signUp)
}



let previousEmail="";
let email;
function signUp(){
    const errorClass=document.getElementsByClassName('error')[1];
    email=document.querySelectorAll('input[name="email"]')[1].value;
    if(email==''||email.length>320){
        errorClass.style.display='block';
        errorClass.innerHTML="Data cannot be empty or contain too many characters.";
        errorClass.classList.add('vibrate');
        setTimeout(()=>{errorClass.classList.remove('vibrate'); errorClass.style.display='none';},1000);
        return;
    }
    else {
        const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if(!regex.test(email)){
            showAnError(errorClass,"Email needs to be valid");
            return;
        }

        const xhr=new XMLHttpRequest();
        xhr.open("POST","checkForEmailReuse.php",true);
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        xhr.onreadystatechange = function(){
            if(xhr.status>=200&&xhr.status<=400&&xhr.readyState==4){
                if(xhr.responseText==0){
                    showAnError(errorClass,"Email already in use");
                    return;
                }
                else{
                    sendCodesForEmailAuthorization(previousEmail!=email);
                    previousEmail=email;
                }
            }
        }
        xhr.send("email="+encodeURIComponent(email));
    }
}


function sendCodesForEmailAuthorization(previousEntry){
    sendCodes();
    document.getElementsByClassName("codeSendOption")[0].style.display="none"; 
    document.getElementsByClassName("codeForRegister")[0].style.display="block";
    document.getElementsByClassName('checkCode')[0].addEventListener('click',checkCode);
    if(previousEntry)
    startTimer(previousEntry);
    document.getElementsByClassName('changeMail')[0].addEventListener('click',changeBackToEmail);
}

function sendCodes(){
    const errorClass=document.getElementsByClassName('error')[1];
    const xhr=new XMLHttpRequest();
    xhr.open("POST","/sendVerificationCodesForRegistration.php",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onreadystatechange = function(){
      if(xhr.readyState==4){  
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText==1){
                startTimer();
                return;
            }
            else{
                showAnError(errorClass,"An error occured while sending codes");
                return;
            }
        }
        else console.log(xhr.responseText);
    }
}
    xhr.send("email="+encodeURIComponent(email));
}


function changeBackToEmail(){
    document.getElementsByClassName("codeSendOption")[0].style.display="block"; 
    document.getElementsByClassName("codeForRegister")[0].style.display="none";
}

let countdown;
let timeLeft;
function startTimer(){
    const timerElement = document.getElementById("timer");
    timeLeft = 59;
    
    countdown = setInterval(() => {
        if (timeLeft <= 0) {
            clearInterval(countdown);
            document.getElementsByClassName('changeMail')[1].style.display='flex';
            document.getElementsByClassName('changeMail')[1].addEventListener('click',sendCodesAgain);
            document.getElementsByClassName('timerParagraph')[0].style.visibility='hidden';
        } else {
            timerElement.textContent = timeLeft;
            timeLeft -= 1;
        }
    }, 1000);
}

function sendCodesAgain(){
    sendCodes();
    document.getElementsByClassName('timerParagraph')[0].style.visibility='visible';
    document.getElementsByClassName('timerParagraph')[0].innerHTML="Another Code has been sent through email. You can request for another code just after <span id='timer'>60</span> seconds.";
    document.getElementById("timer").innerHTML="60";
    document.getElementsByClassName('changeMail')[1].style.display='none';
    document.getElementsByClassName('changeMail')[1].removeEventListener('click',sendCodesAgain);
    document.getElementsByClassName('checkCode')[0].addEventListener('click',checkCode);
    startTimer();
}

function checkCode(){
    let code=document.querySelector("input[name='code']").value;
    const errorClass=document.getElementsByClassName('error')[1];
    const xhr=new XMLHttpRequest();
    xhr.open("POST","/checkVerificationCodesForRegistration.php",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onreadystatechange = function(){
      if(xhr.readyState==4) { 
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText==1){
                showAnError(errorClass,"Email Verified Successfully");
                setTimeout(()=>{
                    passwordAndConfirmPassword();
                },2000);
            }
            else{
                console.log(xhr.responseText);
                if(xhr.responseText=="-1") showAnError(errorClass,"The code has expired. Request for another code");
                else if(xhr.responseText=="0") showAnError(errorClass,"The code does not match. Try again.");
                else showAnError(errorClass,"An error occured while sending codes");
                return;
            }
        }
        else console.log(xhr.responseText);
      }
    }
    xhr.send("code="+code+"&email="+encodeURIComponent(email));
}

function passwordAndConfirmPassword(){
    document.getElementsByClassName('codeForRegister')[0].style.display='none';
    document.getElementsByClassName('emailAuth')[0].style.display='block';
    document.getElementsByClassName('registerButtonOnModal')[0].addEventListener('click',proceedForSignUp);
}

function proceedForSignUp(){
        let email=previousEmail;
        let passwords=document.querySelectorAll('input[name="password"]');
        let password=passwords[1].value;
        let confirmPassword=passwords[2].value;
        
        const errorClass=document.getElementsByClassName('error')[1];
        console.log(password);
        console.log(confirmPassword);
        
        if(password.length<8){
        showAnError(errorClass,"Password must be at least of 8 characters");
        return;
        }

        if(password!=confirmPassword) {
        showAnError(errorClass,"Password do not match");
        return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/registerUserPHP.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
        xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status >= 200 && xhr.status<= 400) {
            if(xhr.responseText=="-2") showAnError(errorClass,"Email is Already in Use");
            if(xhr.responseText.trim().startsWith('user'))
                addCookies(xhr.responseText.trim().split('|')[0])
        }
            
    else if(xhr.readyState === 4) {
        console.log(xhr.responseText);
        showAnError(errorClass);
    }
    
    };
        xhr.send("email="+encodeURIComponent(email)+"&password="+encodeURIComponent(password));     
}



function showAnError(errorClass, text="An Unknown Error occured."){
    errorClass.style.display='block';
    errorClass.innerHTML=text;
    errorClass.classList.add('vibrate');
    setTimeout(()=>{errorClass.classList.remove('vibrate'); errorClass.style.display='none';},2000);
}

function addCookies(username){
    let errorClass=document.getElementsByClassName('error')[1];
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/setSecurityCodes.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status >= 200 && xhr.status<=400) {
        if(xhr.responseText.trim()==="0") {
            showAnError(errorClass);
            return -1;
        }
        else {
            let bunchOfCodes=xhr.responseText;
            if(bunchOfCodes.includes('|')){
            bunchOfCodes=bunchOfCodes.split('|');
            document.cookie="fwp_securityCode="+bunchOfCodes[0]+";max-age=3153600; path=/";
            document.cookie="fwp_extraSecurityCode="+bunchOfCodes[1]+";max-age=3153600; path=/";
           
            errorClass.classList.remove('error');
            errorClass.classList.add('correct');
            errorClass.style.display='block';
            errorClass.innerHTML="Account Created Successfully";
            
            setTimeout(()=>{
            document.getElementsByClassName('modalForAccount')[0].style.display="none";},1000);
        }
        }   
    }
        
else if(xhr.readyState === 4) {
    console.log(xhr.responseText);
    showAnError(errorClass);
    return -1;
}
else return -1;
};
    xhr.send("secUsername="+username); 

}


function passwordTypeOrNot(element){
    let input = element.previousElementSibling;

    if (input.type === 'password') {
        input.type = 'text';
        element.innerHTML="<svg  viewBox=\"0 0 640 512\" width=\"15px\"><path d=\"M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zM223.1 149.5C248.6 126.2 282.7 112 320 112c79.5 0 144 64.5 144 144c0 24.9-6.3 48.3-17.4 68.7L408 294.5c8.4-19.3 10.6-41.4 4.8-63.3c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3c0 10.2-2.4 19.8-6.6 28.3l-90.3-70.8zM373 389.9c-16.4 6.5-34.3 10.1-53 10.1c-79.5 0-144-64.5-144-144c0-6.9 .5-13.6 1.4-20.2L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5L373 389.9z\"/></svg>";
    }
    else {
        input.type = 'password';
        element.innerHTML="<svg viewBox=\"0 0 576 512\" width=\"15px\"><path d=\"M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z\"/></svg>";
    
    }
}


function signIn(){
    const parent=document.querySelector('.signInForModal');
    let errorClass=document.getElementsByClassName('error')[1];
    if(parent.getElementsByClassName('error')[0])
    errorClass=parent.getElementsByClassName('error')[0];
    else  errorClass=parent.getElementsByClassName('correct')[0];

    let emailForLogin=parent.querySelector('input[name="email"]').value;
    const password=parent.querySelector('input[name="password"]').value;
    if(emailForLogin==''||password==''||emailForLogin.length>50||password.length>50){
        showAnError(errorClass,"No records with such credentials");
        return;
    }
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/signUserPHP.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
        console.log(xhr.responseText);
        if(xhr.responseText.includes('|')&&xhr.responseText.trim().split('|')[0]==='1'){
            if(errorClass.classList.contains('error')){
            errorClass.classList.remove('error');
            errorClass.classList.add('correct');
        }
            errorClass.style.display='block';
            errorClass.innerHTML="Login Successful";
            setLoginCookies(xhr.responseText.split('|')[1],errorClass);
        }
        else if(xhr.responseText.trim()==="-1") showAnError(errorClass,"The email has never been used to register an account before.");
        else showAnError(errorClass,"Credentials do not match our records. Please try again later.");  
    }
        
   else if(xhr.readyState === 4) showAnError(errorClass,"Unable to login now. Please try again later.");
  };
    xhr.send("email="+encodeURIComponent(emailForLogin)+"&password="+encodeURIComponent(password));
}

function googleAccount(){
    const loginUrl = "/googleRegisterConfiguration?newWindow=true";
    const newWindow = window.open(
        loginUrl,
        "_blank",
        "width=600,height=800,resizable,scrollbars"
    );

    if (!newWindow) 
        alert("Popup blocked! Please allow popups for this website.");
    else newWindow.focus();
    
    window.addEventListener("message", (event) => {
    if (event.origin === "https://funwithpasswords.com") {
        let codes=event.data;
        codes=codes.split('|');
        document.cookie="fwp_securityCode="+codes[1]+";max-age=31536000; path=/";
        document.cookie="fwp_extraSecurityCode="+codes[0]+";max-age=31536000; path=/";
        
        newWindow.close();
        document.location.reload();
    }
});
}