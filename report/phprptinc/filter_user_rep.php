<?php
include"connhr_atts.php";

$empid=$_POST["empid"];
$deptid=$_POST["deptid"];
$companyid=$_POST["companyid"];
$divisionid=$_POST["divisionid"];
$titleid=$_POST["titleid"];
$tag=$_POST["tag"];

$from_years =$_POST[from_years];
$from_month =$_POST[from_month];
$from_date= $_POST[from_date];

$to_years =$_POST[to_years];
$to_month =$_POST[to_month];
$to_date= $_POST[to_date];

$chkpresent=$_POST["chkpresent"];
$chknotworking=$_POST["chknotworking"];
$chkleave=$_POST["chkleave"];
$chkabsent=$_POST["chkabsent"];




$to=date("Y-m-d",mktime(0,0,0,(int)$to_month,(int)$to_date,(int)$to_years));
$from=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date,(int)$from_years));



if ($empid=="*"){$empid="";}
if ($companyid=="*"){$companyid="";}
if ($divisionid=="*"){$divisionid="";}
if ($deptid=="*"){$deptid="";}
if ($titleid=="*"){$titleid="";}
if (!empty($empid)){$search1="`hr_emp`.tbempinfa.empid='$empid'";}
if (!empty($companyid)){$search2="`hr_emp`.tbempinfa.companyid='$companyid'";}
if (!empty($divisionid)){$search3="`hr_emp`.tbempinfa.divisionid='$divisionid'";}
if (!empty($deptid)){$search4="`hr_emp`.tbempinfa.deptid='$deptid'";}
if (!empty($titleid)){$search5="`hr_emp`.tbempinfa.titleid='$titleid'";}

$searchdate="`hr_tas`.tbamonthlytsa.datem>='$from' and `hr_tas`.tbamonthlytsa.datem<='$to'";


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
	$search=$search2." AND ".$search4;
}else if($search1=="" && $search2!="" && $search3=="" && $search4!="" && $search5==""){
	$search=$search1." AND ".$search4;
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

if ($search==""){
	$search=$searchdate;
}else{
	$search=$search . " AND ". $searchdate;
}

//echo "$tag";
//filter ceklist for daily report
if ($tag=="dailyreport"){	
	$tahap1="no";
	if ($chkpresent=="on"){
		$search=$search . " and (`hr_tas`.tbamonthlytsa.timein<>'' or `hr_tas`.tbamonthlytsa.timeout<>'' ";
		$tahap1="yes";			
	}else{$tahap1="no";}
			
	$tahap2="no";
	if ($chkabsent=="on") {
		if ($tahap1=="no"){
			$search=$search . " and (`hr_tas`.tbamonthlytsa.timein='' or `hr_tas`.tbamonthlytsa.timeout=''";
			$tahap2="yes";}
		else{
			$search=$search . " or `hr_tas`.tbamonthlytsa.timein='' or `hr_tas`.tbamonthlytsa.timeout=''";
			$tahap2="no"; }
	}
			
	$tahap3="no";			
	if ($chknotworking=="on") {
		if ($tahap1=="no"){
			if ($tahap2=="no"){
				$search=$search . " and (`hr_tas`.tbamonthlytsa.shiftid='Off'"; $tahap3="yes";}
			else{$search=$search . " or `hr_tas`.tbamonthlytsa.shiftid='Off'"; $tahap3="no";}
		}else{
			$search=$search . " or `hr_tas`.tbamonthlytsa.shiftid='Off'"; $tahap3="no";}
	}
			
			
	$tahap4="no";		
	if ($chkleave=="on") {
		if ($tahap1=="no"){
			if ($tahap2=="no"){
				if ($tahap3=="no"){
					$search=$search . " and (`hr_tas`.tbamonthlytsa.leaveid<>''";$tahap4="yes";}
				else{
					$search=$search . " or `hr_tas`.tbamonthlytsa.leaveid<>''";
				}
			}else{$search=$search . " or `hr_tas`.tbamonthlytsa.leaveid<>''";
			}
		}else{$search=$search . " or `hr_tas`.tbamonthlytsa.leaveid<>''";}
	}
			
	if ($tahap1="yes" || $tahap2="yes" || $tahap3="yes" || $tahap4="yes"){
		$search=$search . " )";}			
}else if ($tag=="detailrecord") {	
	$search=$search . " and (`hr_tas`.tbamonthlytsa.timein<>'' or `hr_tas`.tbamonthlytsa.timeout<>'') ";
}else if ($tag=="overtimereport"){
	$search=$search . " and (`hr_tas`.tbamonthlytsa.overtime<>'') ";
}else if ($tag=="leavereport"){
	$search=$search . " and (`hr_tas`.tbamonthlytsa.leaveid<>'') ";
}else if ($tag=="weekly report") {
	
	$to=date("Y-m-d",mktime(0,0,0,(int)$from_month,(int)$from_date+7,(int)$from_years));
	$sql="select hr_rpt`.`rep_sum_daily`.empid,hr_rpt`.`rep_sum_daily`.name,hr_rpt`.`rep_sum_daily`.titleid,hr_rpt`.`rep_sum_daily`.deptid,hr_rpt`.`rep_sum_daily`.totnormal,hr_rpt`.`rep_sum_daily`.tot_overtime,hr_rpt`.`rep_sum_daily`,hr_rpt`.`rep_sum_daily`.tdk_masuk ";
	
	$sqlf="select `hr_rpt`.`cutoff`";
	$RqueryR=mysql_query($sqlf);			
	while($data=mysql_fetch_array($RqueryR)){ 	
		for ($i=1;$i<=14;$i++){
			$datanya=$data["day_$i"];
			$sql=$sql . ",hr_rpt`.`rep_sum_daily`.day_$i as $datanya ";
			$p=$p+1;
			$sql=$sql . ",hr_rpt`.`rep_sum_daily`.day_$p as $datanya ";
		}
	}//end while	
	$search=$sql;	
}
//endif tag daily report
				
/*$sql="select `hr_rpt`.`rep_sum_daily`.empid,`hr_rpt`.`rep_sum_daily`.name,`hr_rpt`.`rep_sum_daily`.titleid,`hr_rpt`.`rep_sum_daily`.deptid,`hr_rpt`.`rep_sum_daily`.tot_normal,`hr_rpt`.`rep_sum_daily`.tot_overtime,`hr_rpt`.`rep_sum_daily`.tdk_masuk ";
	
	$sqlf="select * from `hr_rpt`.`cutoff`";
	$RqueryR=mysql_query($sqlf);			
	while($data=mysql_fetch_array($RqueryR)){ 	
		for ($i=1;$i<=14;$i++){
			$datanya=$data["day_$i"];
			$sql=$sql . ",`hr_rpt`.`rep_sum_daily`.day_$i as '$datanya' ";
			$p=$p+1;
			$sql=$sql . ",`hr_rpt`.`rep_sum_daily`.day_$p as '$datanya' ";
		}
	}//end while	
	$search=$sql . " FROM ";*/	
?>