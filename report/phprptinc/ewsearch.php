<?php	
$empid=$_POST["empid"];
$companyid=$_POST["companyid"];
$divisionid=$_POST["divisionid"];
$deptid=$_POST["deptid"];
$titleid=$_POST["titleid"];

if (!empty($empid)){$search1=" tbempinfa.empid='$empid'";}
if (!empty($companyid)){$search2=" tbempinfa.companyid='$companyid'";}
if (!empty($divisionid)){$search3=" tbempinfa.divisionid='$divisionid'";}
if (!empty($deptid)){$search4=" tbempinfa.deptid='$deptid'";}
if (!empty($titleid)){$search5=" tbempinfa.titleid='$titleid'";}

if($search1!="" && $search2!="" && $search3!="" && $search4!="" && $search5!=""){//Jika kriteria tidak ada yang kosong
	$search=$search1." AND ".$search2." AND ".$search3." AND ".$search4." AND ".$search5;
}else if($search1!="" && $search2!="" && $search3!="" && $search4!="" && $search5==""){//Jika 1 buah kriteria kosong
	$search=$search1." AND ".$search2." AND ".$search3." AND ".$search4;
}else if($search1!="" && $search2!="" && $search3!="" && $search4=="" && $search5!=""){
	$search=$search1." AND ".$search2." AND ".$search3." AND ".$search5;
}else if($search1!="" && $search2!="" && $search3=="" && $search4!="" && $search5!=""){
	$search=$search1." AND ".$search2." AND ".$search4." AND ".$search5;
}else if($search1!="" && $search2=="" && $search3!="" && $search4!="" && $search5!=""){
	$search=$search1." AND ".$search3." AND ".$search4." AND ".$search5;
}else if($search1!="" && $search2!="" && $search3!="" && $search4!="" && $search5!=""){
	$search=$search2." AND ".$search3." AND ".$search4." AND ".$search5;
}else if($search1!="" && $search2!="" && $search3!="" && $search4=="" && $search5==""){//Jika 2 buah kriteria kosong
	$search=$search1." AND ".$search2." AND ".$search3;
}else if($search1!="" && $search2!="" && $search3=="" && $search4!="" && $search5==""){
	$search=$search1." AND ".$search2." AND ".$search4;
}else if($search1!="" && $search2!="" && $search3=="" && $search4=="" && $search5!=""){
	$search=$search1." AND ".$search2." AND ".$search5;
}else if($search1!="" && $search2=="" && $search3!="" && $search4!="" && $search5==""){
	$search=$search1." AND ".$search3." AND ".$search4;
}else if($search1!="" && $search2=="" && $search3!="" && $search4=="" && $search5!=""){
	$search=$search1." AND ".$search3." AND ".$search5;
}else if($search1!="" && $search2=="" && $search3=="" && $search4!="" && $search5!=""){
	$search=$search1." AND ".$search4." AND ".$search5;
}else if($search1=="" && $search2=="" && $search3!="" && $search4!="" && $search5==""){
	$search=$search2." AND ".$search3." AND ".$search4;
}else if($search1=="" && $search2!="" && $search3!="" && $search4=="" && $search5!=""){
	$search=$search2." AND ".$search3." AND ".$search5;
}else if($search1=="" && $search2!="" && $search3=="" && $search4!="" && $search5!=""){
	$search=$search2." AND ".$search4." AND ".$search5;
}else if($search1=="" && $search2=="" && $search3!="" && $search4!="" && $search5!=""){
	$search=$search3." AND ".$search4." AND ".$search5;
}else if($search1!="" && $search2!="" && $search3=="" && $search4=="" && $search5==""){//Jika 3 buah kriteria kosong
	$search=$search1." AND ".$search2;
}else if($search1!="" && $search2=="" && $search3!="" && $search4=="" && $search5==""){
	$search=$search1." AND ".$search3;
}else if($search1=="" && $search2!="" && $search3!="" && $search4=="" && $search5==""){
	$search=$search2." AND ".$search3;
}else if($search1!="" && $search2=="" && $search3=="" && $search4!="" && $search5==""){
	$search=$search1." AND ".$search4;
}else if($search1=="" && $search2!="" && $search3=="" && $search4!="" && $search5==""){
	$search=$search2." AND ".$search4;
}else if($search1!="" && $search2=="" && $search3=="" && $search4=="" && $search5!=""){
	$search=$search1." AND ".$search5;
}else if($search1=="" && $search2!="" && $search3=="" && $search4=="" && $search5!=""){
	$search=$search2." AND ".$search5;
}else if($search1=="" && $search2=="" && $search3!="" && $search4=="" && $search5!=""){
	$search=$search3." AND ".$search5;
}else if($search1=="" && $search2=="" && $search3=="" && $search4!="" && $search5!=""){
	$search=$search4." AND ".$search5;
}else if($search1=="" && $search2=="" && $search3!="" && $search4!="" && $search5==""){
	$search=$search3." AND ".$search4;
}else if($search1!="" && $search2=="" && $search3=="" && $search4=="" && $search5==""){//Jika 4 buah kriteria kosong
	$search=$search1;
}else if($search1=="" && $search2!="" && $search3=="" && $search4=="" && $search5==""){
	$search=$search2;
}else if($search1=="" && $search2=="" && $search3!="" && $search4=="" && $search5==""){
	$search=$search3;
}else if($search1=="" && $search2=="" && $search3=="" && $search4!="" && $search5==""){
	$search=$search4;
}else if($search1=="" && $search2=="" && $search3=="" && $search4=="" && $search5!=""){
	$search=$search5;
}else if($search1=="" && $search2=="" && $search3=="" && $search4=="" && $search5==""){//Jika semua kriteria kosong
	$search="";
}
?>