var lengthCorrect11=true;

containerCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');

checkCases();
checkLength();

if(editMode) document.getElementsByClassName('applyConditionBtn')[0].textContent="Edit Condition";
if(document.querySelector('input[name="container"]')){
  containerCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        containerCheckboxes.forEach(cb => {
            if (cb !== this) {cb.checked = false;}
            if(cb == this){if(!cb.checked) cb.checked=true;}
            });
    if(containerCheckboxes[0].checked)document.querySelectorAll("#mark")[0].innerHTML="can only contain";    
    else document.querySelectorAll("#mark")[0].innerHTML="needs to contain";

    });
  });
}

if(document.querySelector('input[name="position"]')){
    positionCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', function() {
          positionCheckboxes.forEach(cb => {
              if (cb !== this) {cb.checked = false;}
              if(cb == this){if(!cb.checked) cb.checked=true;}
              checkCases();
              });
        });
    });
  }


if(document.querySelector('input[name="words"]')){
  document.querySelector('input[name="words"]').addEventListener('input', function() {
    checkLength();
  });
}

function checkCases(){
  document.querySelectorAll("#mark")[2].innerHTML=positionCheckboxes[0].checked?"camel case":positionCheckboxes[1].checked?"snake case":"pascal case";
}

function checkLength(){
  let userLength=document.querySelector('input[name="words"]').value;
  if(userLength.length>50||userLength.length==0||!userLength.includes(',')||userLength.endsWith(',')){
    console.log('true');
    document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
    lengthCorrect11=false;
  }
  else{
    lengthCorrect11=true;
    if(checkIfAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
    
  }
  document.querySelectorAll('#mark')[1].innerHTML=userLength;
}

function camelCase(){
  if(!checkIfAllCorrect()) return;
  const cond = (()=>{
    for(let i=0;i<containerCheckboxes.length;i++){
      if(containerCheckboxes[i].checked==true)
        return i;}
      return '0';
  })();

  const cases = (()=>{
    for(let i=0;i<positionCheckboxes.length;i++){
      if(positionCheckboxes[i].checked==true)
        return i;}
      return '0';
  })();
  const words=document.querySelector('input[name="words"]').value;

  if(editMode){
  document.cookie="camelCase"+camelCaseEditMarks+".cond="+encodeURIComponent(cond)+"; max-age=86400";
  document.cookie="camelCase"+camelCaseEditMarks+".cases="+encodeURIComponent(cases)+"; max-age=86400";
  document.cookie="camelCase"+camelCaseEditMarks+".words="+encodeURIComponent(words)+"; max-age=86400";  
  }
  else{
  document.cookie="camelCase"+camelCaseMarks+".cond="+encodeURIComponent(cond)+"; max-age=86400";
  document.cookie="camelCase"+camelCaseMarks+".cases="+encodeURIComponent(cases)+"; max-age=86400";
  document.cookie="camelCase"+camelCaseMarks+".words="+encodeURIComponent(words)+"; max-age=86400";
  }  
  
  if(!editMode){
  let previouscamelCaseCookie=getCookie("FWP_Puzzle");
  previouscamelCaseCookie=previouscamelCaseCookie==""?"":previouscamelCaseCookie+"+";
  document.cookie="FWP_Puzzle="+previouscamelCaseCookie+"camelCase"+camelCaseMarks+"; max-age=86400";
  addListItem("camelCase"+camelCaseMarks);
  camelCaseMarks++;
  }
}
function checkIfAllCorrect(){
  return lengthCorrect11;
}