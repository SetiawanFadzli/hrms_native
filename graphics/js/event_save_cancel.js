function tanyadel(){
  var empid=document.getElementById("empid").value.replace(" ","");
  
  if (empid!=""){
    if(confirm("Do yo want delete data ?")){
      return true;
    }else{
      return false;
    }
  }else{
    return false;
  }
}
	
function tanyasave(){
  var empid=document.getElementById("empid").value.replace(" ","");
  
  if (empid!=""){
    if(confirm("Do yo want to save data ?")){
      validData();
      return false;
    }else{
      return false;
    }
  }else{			
    return false;
  }
}