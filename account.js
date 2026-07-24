var largeScreen=false;
var initialLoading=true;
handleSize();
function handleSize() {
    const currentWidth = document.documentElement.clientWidth;
    if(currentWidth>768&&!largeScreen){
        fetchForm(1);
    largeScreen=true;
    initialLoading=false;
    }
    else if(initialLoading||(currentWidth<768&&largeScreen)){
    fetchForm(2);
    largeScreen=false;    
    initialLoading=false;
    }
}

function fetchForm(a){
  const xhr = new XMLHttpRequest();
  if(a==1) xhr.open('GET', '/documents/horizontal-form.txt', true);
  else xhr.open('GET', '/documents/vertical-form.txt', true);
  xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

  xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
        document.getElementsByClassName('formToFill')[0].innerHTML=xhr.responseText;
        if(a==1)
            document.getElementsByClassName('formToFill')[0].style.marginTop='400px'; 
        else {
            document.getElementsByClassName('formToFill')[0].style.marginTop='1000px';
            document.getElementsByClassName('formToFill')[0].style.minHeight="150vh";
        }
        triggerHandlers();
        setTimeout(()=>{
        const params = new URLSearchParams(window.location.search);
        const paramValue = params.get('tab');
        if(paramValue === "registerUser"){
            let button = document.getElementById('register');
            if (button) button.click();
        }    
        },500);
    }
        
   else if(xhr.readyState === 4) console.log('Failed to load the text file:', xhr.readyState, xhr.status, a);
  };
  xhr.send();

}

function triggerHandlers(){
    document.getElementsByClassName('emailContent')[0].addEventListener('input', checkForEmailPosition1);
    document.getElementsByClassName('passwordContent')[0].addEventListener('input', checkForPasswordPosition1);

    document.getElementsByClassName('passwordBtn')[0].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});
    document.getElementsByClassName('passwordBtn')[1].addEventListener('click', btnElement=>{passwordTypeOrNot(btnElement.currentTarget)});
    document.getElementsByClassName('passwordBtn2')[0].addEventListener('click', btnElement=>{passwordTypeOrNot2(btnElement.currentTarget)});

    document.getElementsByClassName('emailContent')[1].addEventListener('input', checkForEmailPosition2);
    document.getElementsByClassName('passwordContent')[1].addEventListener('input', checkForPasswordPosition2);

    document.querySelectorAll('#emailLabellineId')[0].addEventListener('click', function() {
        document.querySelector('#emailInput1').focus();
    });
    
    document.querySelectorAll('#emailLabellineId')[1].addEventListener('click', function() {
        document.querySelector('#emailInput2').focus();
    });
    
    document.querySelectorAll('#passwordLabellineId')[0].addEventListener('click', function() {
        document.querySelector('#passwordInput1').focus();
    });
    
    document.querySelectorAll('#passwordLabellineId')[1].addEventListener('click', function() {
        document.querySelector('#passwordInput2').focus();
    });

    document.querySelector(".registerButtonOnModal").addEventListener('click', signIn);
    document.querySelector(".getCode").addEventListener('click', signUp);

    const container = document.getElementById("container");
    const registerBtn = document.getElementById("register");
    const loginBtn = document.getElementById("login");

    registerBtn.addEventListener("click", () => {
        container.classList.add("active");
    });

    loginBtn.addEventListener("click", () => {
        container.classList.remove("active");
    });
    
    const googleSignUpButton = document.getElementsByClassName("googleSignUp")[0];
    if (googleSignUpButton) {
    googleSignUpButton.addEventListener('click', () => {
        window.location.href = "/googleRegisterConfiguration";
    });
}

    const googleSignInButton = document.getElementsByClassName("googleSignUp")[1];
    if (googleSignInButton) {
    googleSignInButton.addEventListener('click', () => {
        window.location.href = "/googleRegisterConfiguration";
    });
}
}

function checkForEmailPosition1(){
    const emailContent=document.querySelectorAll('.emailContent')[0];
    const emailInput = document.querySelector('#emailInput1');
    
    if (emailInput.value.trim() !== '') emailContent.classList.add('no-animation');
    else emailContent.classList.remove('no-animation');
}

function checkForPasswordPosition1(){
    const passwordContent=document.querySelectorAll('.passwordContent')[0];
    const passwordInput = document.querySelector('#passwordInput1');
    
    if (passwordInput.value.trim() !== '') passwordContent.classList.add('no-animation');
    else passwordContent.classList.remove('no-animation');
}


function checkForEmailPosition2(){
    const emailContent=document.querySelectorAll('.emailContent')[1];
    const emailInput = document.querySelector('#emailInput2');
    if (emailInput.value.trim() !== '') emailContent.classList.add('no-animation');
    else emailContent.classList.remove('no-animation');
}

function checkForPasswordPosition2(){
    const passwordContent=document.querySelectorAll('.passwordContent')[1];
    const passwordInput = document.querySelector('#passwordInput2');
    
    if (passwordInput.value.trim() !== '') passwordContent.classList.add('no-animation');
    else passwordContent.classList.remove('no-animation');
}

window.addEventListener('resize', handleSize);
let errorClass;

let email;

function signIn(){
    const parent=document.querySelector('.inputWrapper2');
    errorClass=document.getElementsByClassName('error')[1];
    if(parent.getElementsByClassName('error')[0])
    errorClass=parent.getElementsByClassName('error')[0];
    else  errorClass=parent.getElementsByClassName('correct')[0];
    let emailForLogin=parent.querySelector('#emailInput2').value;
    const password=parent.querySelector('#passwordInput2').value;
    if(emailForLogin===''||password===''){
        showAnError("No records with such credentials");
        return;
    }
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'signUserPHP.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
        if(xhr.responseText.includes('|')&&xhr.responseText.trim().split('|')[0]==='1'){
            if(errorClass.classList.contains('error')){
            errorClass.classList.remove('error');
            errorClass.classList.add('correct');
        }
            errorClass.style.display='block';
            errorClass.innerHTML="Login Successful";
            setLoginCookies(xhr.responseText.split('|')[1],errorClass);
        }
        else if(xhr.responseText.trim()==="0") showAnError(errorClass,"The email has never been used to register an account before.");
        else showAnError(errorClass,"Credentials do not match our records. Please try again later.");  
    }
        
   else if(xhr.readyState === 4) showAnError(errorClass,"Unable to login now. Please try again later.");
  };
    xhr.send("email="+encodeURIComponent(emailForLogin)+"&password="+encodeURIComponent(password));
}

function setLoginCookies(_username,errorClass){
    let linkToPage=_username.substring(4);
    let username=_username.split('/')[0];
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'setCookiesForLogin.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
        if(xhr.responseText.includes('|')){
            let cookies=xhr.responseText.trim();
            cookies=cookies.split('|');
            document.cookie="fwp_securityCode="+cookies[0]+";max-age=31536000";
            document.cookie="fwp_extraSecurityCode="+cookies[1]+";max-age=31536000";
            setTimeout(()=>{window.location.href = '/users/'+linkToPage},2000);
        }
        else if(xhr.responseText.trim()==="0") showAnError(errorClass,"Unable to Login. Please Try Again Later");

    }
        
   else if(xhr.readyState === 4) showAnError(errorClass,"Unable to login now. Please try again later.");
  }
    xhr.send("username="+username);
}

let sentCode;

let previousEmail="";

function signUp(){
    errorClass=document.getElementsByClassName('error')[0];
    email=document.getElementById('emailInput1').value;
    if(email==''||email.length>320){
        showAnError("Data cannot be empty or too long");
        return;
    }
    else {
        const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if(!regex.test(email)){
            showAnError("Email needs to be valid");
            return;
        }

        const xhr=new XMLHttpRequest();
        xhr.open("POST","checkForEmailReuse.php",true);
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        xhr.onreadystatechange = function(){
            if(xhr.status>=200&&xhr.status<=400&&xhr.readyState==4){
                if(xhr.responseText==0){
                    showAnError("Email already in use");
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
    document.getElementsByClassName("inputWrapper1")[0].querySelector(".emailContent").style.display="none"; 
    document.getElementsByClassName("codeForRegister")[0].style.display="block";
    document.getElementsByClassName('checkCode')[0].addEventListener('click',checkCode);
    if(previousEntry)
    startTimer(previousEntry);
    document.getElementsByClassName('changeMail')[0].addEventListener('click',changeBackToEmail);
}

function sendCodes(){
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
                showAnError("An error occured while sending codes");
                return;
            }
        }
        else console.log(xhr.responseText);
    }
}
    xhr.send("email="+encodeURIComponent(email));
    console.log(email);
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
    const xhr=new XMLHttpRequest();
    xhr.open("POST","/checkVerificationCodesForRegistration.php",true);
    xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    xhr.onreadystatechange = function(){
      if(xhr.readyState==4) { 
        if(xhr.status>=200&&xhr.status<=400){
            if(xhr.responseText==1){
                showAnError("Email Verified Successfully");
                setTimeout(()=>{
                    passwordAndConfirmPassword();
                },2000);
            }
            else{
                console.log(xhr.responseText);
                if(xhr.responseText=="-1") showAnError("The code has expired. Request for another code");
                else if(xhr.responseText=="0") showAnError("The code does not match. Try again.");
                else showAnError("An error occured while sending codes");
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
        let password=passwords[0].value;
        let confirmPassword=passwords[1].value;
        
        
        if(password.length<8){
        showAnError("Password must be at least of 8 characters");
        return;
        }

        if(password!=confirmPassword) {
        showAnError("Password do not match");
        return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/registerUserPHP.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
        xhr.onreadystatechange = function() {
        if(xhr.readyState === 4){
            if (xhr.status >= 200 && xhr.status<= 400) {
                if(xhr.responseText=="-2") showAnError("Email is Already in Use");
                    else if(xhr.responseText.trim().startsWith('user'))
                    addCookies(xhr.responseText.trim().split('|')[0])
                }
        }
            
    else if(xhr.readyState === 4) {
        console.log(xhr.responseText);
        showAnError();}
    
    };
        xhr.send("email="+encodeURIComponent(email)+"&password="+encodeURIComponent(password));     
}

function showAnError(text="An Unknown Error occured."){
    console.log(text);
    errorClass.style.display='block';
    errorClass.innerHTML=text;
    errorClass.classList.add('vibrate');
    setTimeout(()=>{errorClass.classList.remove('vibrate'); errorClass.style.display='none';},2000);
}


function addCookies(username){
    
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'setSecurityCodes.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
        if(xhr.responseText.trim()==="0") {
            showAnError(errorClass);
            return -1;
        }
        else {
            let bunchOfCodes=xhr.responseText;
            if(bunchOfCodes.includes('|')){
            bunchOfCodes=bunchOfCodes.split('|');
            document.cookie="fwp_securityCode="+bunchOfCodes[0]+";max-age=3153600";
            document.cookie="fwp_extraSecurityCode="+bunchOfCodes[1]+";max-age=3153600";
            
            if(errorClass.classList.contains('error'))
            errorClass.classList.remove('error');
            errorClass.classList.add('correct');
            errorClass.style.display='block';
            errorClass.innerHTML="Account Created Successfully";

            const xhr2 = new XMLHttpRequest();
            xhr2.open('POST', 'getPageNameAndLink.php', true);
            xhr2.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr2.onreadystatechange = function() {
                if (xhr2.readyState === 4 && xhr2.status >= 200 && xhr2.status<=400) {
                    if(xhr2.responseText.trim()==="0") {
                        showAnError(errorClass);
                        return -1;
                    }
                    else
                        window.location.href="/users/"+xhr2.responseText;
                
                }
                else console.log(xhr2.responseText);
            }
            xhr2.send("secCode="+bunchOfCodes[0]+"&exSecCode="+bunchOfCodes[1]);
        }
    }   
    }
        
else if(xhr.readyState === 4) {showAnError(errorClass);
return -1;
}
else return -1;
};
    xhr.send("secUsername="+username); 

}

function passwordTypeOrNot2(element){
    const siblings = [...element.parentNode.children].filter(sibling => sibling !== element);
    let input= siblings.length === 1 ? siblings[0] : null;
    
    if(input==null) return;
    input=input.querySelector('input');
    
    if (input.type === 'password') {
        input.type = 'text';
        element.innerHTML="<svg  viewBox=\"0 0 640 512\" width=\"15px\"><path d=\"M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zM223.1 149.5C248.6 126.2 282.7 112 320 112c79.5 0 144 64.5 144 144c0 24.9-6.3 48.3-17.4 68.7L408 294.5c8.4-19.3 10.6-41.4 4.8-63.3c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3c0 10.2-2.4 19.8-6.6 28.3l-90.3-70.8zM373 389.9c-16.4 6.5-34.3 10.1-53 10.1c-79.5 0-144-64.5-144-144c0-6.9 .5-13.6 1.4-20.2L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5L373 389.9z\"/></svg>";
    }
    else {
        input.type = 'password';
        element.innerHTML="<svg viewBox=\"0 0 576 512\" width=\"15px\"><path d=\"M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z\"/></svg>";
    
    }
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

