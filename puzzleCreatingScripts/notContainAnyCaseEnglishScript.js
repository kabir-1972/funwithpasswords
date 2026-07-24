
containerCheckboxes = document.querySelectorAll('input[name="container"]');
positionCheckboxes = document.querySelectorAll('input[name="position"]');
secondCasePositionCheckboxes = document.querySelectorAll('input[name="position2"]');
var firstPreviousStatement="cannot contain any small case";
var secondPreviousStatement="";

var firstcheckBoxesCorrect10, secondCheckBoxesCorrect10=false, rangeCorrect10;
firstcheckBoxesCorrect10=rangeCorrect10=true;


editTheFirstStatement();
editTheSecondStatement();
editTheBox();

if(document.querySelector('input[name="container"]')){
  containerCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
    firstPreviousStatement="";
    editTheFirstStatement();
    });
  });
}

function editTheFirstStatement(){
  if(containerCheckboxes[0].checked||containerCheckboxes[1].checked)
    firstcheckBoxesCorrect10=true;
  else firstcheckBoxesCorrect10=false;
    
  if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
  else document.getElementsByClassName('applyConditionBtn')[0].disabled=true;

  if(containerCheckboxes[0].checked){document.querySelectorAll('#mark')[0].innerHTML=secondPreviousStatement==""?"cannot contain any small case":"cannot contain any small case and "+secondPreviousStatement;
      firstPreviousStatement="cannot contain any small case";
    }
    if(containerCheckboxes[1].checked) {document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"can only contain small case":"cannot contain any small case and can only contain small case")+(secondPreviousStatement==""?"":" and "+secondPreviousStatement);
      firstPreviousStatement=containerCheckboxes[0].checked?"cannot contain any small case and can only contain small case":"can only contain small case";
    }

    else if(!containerCheckboxes[0].checked&&!containerCheckboxes[1].checked) {document.querySelectorAll('#mark')[0].innerHTML="";
      firstPreviousStatement="";
    }
}

if(document.querySelector('input[name="position"]')){
  positionCheckboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
    secondPreviousStatement="";
    editTheSecondStatement();
 });
})
}

function editTheSecondStatement(){
  
  if(positionCheckboxes[0].checked||positionCheckboxes[1].checked)
    secondCheckBoxesCorrect10=true;
  else secondCheckBoxesCorrect10=false;

  if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
  else document.getElementsByClassName('applyConditionBtn')[0].disabled=true;

  if(positionCheckboxes[0].checked) secondPreviousStatement="cannot contain any capital case";
  if(positionCheckboxes[1].checked) secondPreviousStatement="can only contain capital case";
  if(positionCheckboxes[0].checked&&positionCheckboxes[1].checked) secondPreviousStatement="odd and can only contain capital case";
   
  if(positionCheckboxes[0].checked) document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"cannot contain any capital case":firstPreviousStatement+" and cannot contain any capital case");
  if(positionCheckboxes[1].checked) document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"can only contain capital case":firstPreviousStatement+" and can only contain capital case");
  if(positionCheckboxes[0].checked&&positionCheckboxes[1].checked) document.querySelectorAll('#mark')[0].innerHTML=(firstPreviousStatement==""?"cannot contain any capital case and can only contain capital case":firstPreviousStatement+" and cannot contain any capital case and can only contain capital case");
  else if(!positionCheckboxes[0].checked&&!positionCheckboxes[1].checked) document.querySelectorAll('#mark')[0].innerHTML=firstPreviousStatement;
}

function editTheBox(){
  let positionValue=document.querySelector('input[name="range"]').value;
  if(positionValue.startsWith(',')||positionValue.endsWith(',')||positionValue.match(/^[0-9,-]+$/)==null||positionValue.includes('--')||positionValue.includes(',,')){
  document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
  rangeCorrect10=false;
  return;
  }
  else {
    rangeCorrect10=true;
    if(checkAllCorrect())
    document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
  }
  positionValue=positionValue.split(',');
  let hyphens=positionValue.length;
  for(let i=0;i<positionValue.length;i++){
    if(!positionValue[i].includes('-')){
      document.getElementsByClassName('applyConditionBtn')[0].disabled=true;
      rangeCorrect10=false;
    }
    else{
      rangeCorrect10=true; 
      if(checkAllCorrect())
      document.getElementsByClassName('applyConditionBtn')[0].disabled=false;
      
    }
  }
  positionValue = positionValue.map(input => input.replace('-', ' to '));

  positionValue = positionValue.map(input => {
    if(input==' to ') return "as a whole";
    if(input.startsWith("0 to")) return "at the beginning";
    if(input.endsWith(" to 0")) return "at the end";
    if(input.endsWith('to ')) return input+" the end";
    if(input.startsWith(' to')) return "last "+input.slice(3)+" positions";
    return input;
  });
  let para=positionValue.length==1?positionValue.join():positionValue.join(', ');
  para=para.replace(/,(?=[^,]*$)/, ' and ');
  document.querySelectorAll('#mark')[1].innerHTML=para;

if(para==="as a whole"||para.includes("at the end")||para.includes("at the beginning")){
if(hyphens==1) document.getElementById('positionOffset').innerHTML="";
else document.getElementById('positionOffset').innerHTML=secondCasePositionCheckboxes[0].checked?"counted from the beginning":"counted from the end";

if(para.trim()===("as a whole")||para.trim()==="at the end"||para.trim()==="at the beginning")
  document.getElementById('withinThePosition').innerHTML="";
}
else {
document.getElementById('positionOffset').innerHTML=secondCasePositionCheckboxes[0].checked?"counted from the beginning":"counted from the end";
document.getElementById('withinThePosition').innerHTML="within the position";
}
}

if(document.querySelector('input[name="range"]')){
  document.querySelector('input[name="range"]').addEventListener('input',()=>{
    editTheBox();
    })
}


function notContainAnyCaseEnglish(){
  const vowelCond = (()=>{
    for(let i=0;i<containerCheckboxes.length;i++){
      if(containerCheckboxes[i].checked==true)
        return i;}
      return '-1';
  })();
  const constCond = (()=>{
    for(let i=0;i<positionCheckboxes.length;i++){
      if(positionCheckboxes[i].checked==true)
        return i;}
      return '-1';
  })();

  const positionCond = (()=>{
    for(let i=0;i<containerCheckboxes.length;i++){
      if(containerCheckboxes[i].checked==true)
        return i;}
      return '0';
  })();

  const range=document.querySelector('input[name="range"]').value;
  if(editMode){
  document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishEditMarks+".positionCond="+encodeURIComponent(positionCond)+"; max-age=86400";
  document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishEditMarks+".vowelCond="+encodeURIComponent(vowelCond)+"; max-age=86400";
  document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishEditMarks+".constCond="+encodeURIComponent(constCond)+"; max-age=86400";
  document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishEditMarks+".range="+encodeURIComponent(range)+"; max-age=86400";    
  }
  else{
    document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishMarks+".positionCond="+encodeURIComponent(positionCond)+"; max-age=86400";
    document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishMarks+".vowelCond="+encodeURIComponent(vowelCond)+"; max-age=86400";
    document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishMarks+".constCond="+encodeURIComponent(constCond)+"; max-age=86400";
    document.cookie="notContainAnyCaseEnglish"+notContainAnyCaseEnglishMarks+".range="+encodeURIComponent(range)+"; max-age=86400";    
      
  }

  if(!editMode){ 
  let previousnotContainAnyCaseEnglishCookie=getCookie("FWP_Puzzle");
  previousnotContainAnyCaseEnglishCookie=previousnotContainAnyCaseEnglishCookie==""?"":previousnotContainAnyCaseEnglishCookie+"+";
  document.cookie="FWP_Puzzle="+previousnotContainAnyCaseEnglishCookie+"notContainAnyCaseEnglish"+notContainAnyCaseEnglishMarks+"; max-age=86400";
  addListItem("notContainAnyCaseEnglish"+notContainAnyCaseEnglishMarks);
  notContainAnyCaseEnglishMarks++;
}
}

if(document.querySelector('input[name="position2"]')){
  secondCasePositionCheckboxes.forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        secondCasePositionCheckboxes.forEach(cb => {
              if (cb !== this) {cb.checked = false;}
              if(cb == this){if(!cb.checked) cb.checked=true;}
              });
      if(secondCasePositionCheckboxes[0].checked)
          document.querySelector("#positionOffset").innerHTML="starting from the beginning";
      else 
          document.querySelector("#positionOffset").innerHTML="starting from the end";
      
      });
  });
}

function checkAllCorrect(){
  return (firstcheckBoxesCorrect10||secondCheckBoxesCorrect10)&&rangeCorrect10;
}