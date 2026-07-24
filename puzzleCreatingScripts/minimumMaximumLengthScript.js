var passwordLengthCorrect=true;
containerCheckboxes = document.querySelectorAll('input[name="container"]');
document.getElementById('mark').innerHTML=document.querySelector('input[type="number"]').value;

if(document.querySelector('input[name="container"]')){
  containerCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        containerCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
    if(containerCheckboxes[0].checked)document.querySelectorAll("#premark")[0].innerHTML="must be"; 
    else if(containerCheckboxes[1].checked)document.querySelectorAll("#premark")[0].innerHTML="must be at least";    
    else if(containerCheckboxes[2].checked) document.querySelectorAll("#premark")[0].innerHTML="cannot be more than";

    });
  });
}

if(document.querySelector('input[type="number"]')){
  document.querySelector('input[type="number"]').addEventListener('input', function() {
  let userLength=document.querySelector('input[type="number"]').value;
  if(userLength.length>5||userLength.includes('.')||userLength.includes('-')||userLength.length==0){
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    passwordLengthCorrect=false;
  }
  else{
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    passwordLengthCorrect=true;
  }
  document.getElementById('mark').innerHTML=userLength;
  });
}

function minimumMaximumLength(){
  const cond = (()=>{
    for(let i=0;i<containerCheckboxes.length;i++){
      if(containerCheckboxes[i].checked==true)
        return i;}
      return '-1';
  })();

  const length=document.querySelector('input[type="number"]').value;
  if(editMode){
  document.cookie="minimumMaximumLength"+minimumMaximumLengthEditMarks+".cond="+encodeURIComponent(cond)+"; max-age=86400";
  document.cookie="minimumMaximumLength"+minimumMaximumLengthEditMarks+".length="+encodeURIComponent(length)+"; max-age=86400";
  }
  else{
    document.cookie="minimumMaximumLength"+minimumMaximumLengthMarks+".cond="+encodeURIComponent(cond)+"; max-age=86400";
    document.cookie="minimumMaximumLength"+minimumMaximumLengthMarks+".length="+encodeURIComponent(length)+"; max-age=86400";

  }   
  
  if(!editMode){
  let previousminimumMaximumLengthCookie=getCookie("FWP_Puzzle");
  previousminimumMaximumLengthCookie=previousminimumMaximumLengthCookie==""?"":previousminimumMaximumLengthCookie+"+";
  document.cookie="FWP_Puzzle="+previousminimumMaximumLengthCookie+"minimumMaximumLength"+minimumMaximumLengthMarks+"; max-age=86400";
  addListItem("minimumMaximumLength"+minimumMaximumLengthMarks);
  minimumMaximumLengthMarks++;
}
}