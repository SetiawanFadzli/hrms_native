<?php
function medicalprocess($data){
	global $strsql;
	global $datelastyear;
	global $username;
	$strmedicalprocess="01-01";//perhitungan medical budget setiap 1 januari setiap tahunnya
	$proses=explode("-",$strmedicalprocess);
    $strdayprocess =sprintf("%02d", $proses[0]);
    $strmonthprocess=$proses[1];
    $datelastyear=date("Y-m-d",mktime(0,0,0,$strmonthprocess,$strdayprocess,date("Y")));
	
   if (((int)$strdayprocess <=(int)sprintf("%02d", date('d'))) and ($strmonthprocess==date('m'))) {
		$strsql="select * from `hr_emp`.`tbempinfa` where `hiredate` <'$datelastyear' and 
		`resigndate` > '$datelastyear'";	
		calculationmedical();
	}//endif
	
}//end function

function calculationmedical(){
	global $strsql;
	global $datelastyear;
	global $username;
	$Sekarang=date("Y-m-d");
	
	$Tahun=substr($datelastyear,0,4);
	$mysql=sql_query($strsql);		
	while($r=sql_fetch_array($mysql)){
		  $Jabatan=explode(",",$r['positionid']);
		  
		  //cek gender
		  $query_pers="select * from `hr_emp`.`tbemppersinfa` where `empid`='$r[empid]'";
		  $Proses=sql_query($query_pers);
		  while($Data_Pers=sql_fetch_array($Proses)){
			  $Gender="";
			  if(!empty($Data_Pers['genderid'])){
				  $Kela=explode(",",$Data_Pers['genderid']);
				  $Gender=$Kela[1];
			  }
			  $Status="";
			   if(!empty($Data_Pers['maritalid'])){
				  $Set=explode(",",$Data_Pers['maritalid']);
				  $Status=$Set[1];
			  }
			  
		  }
		  
		  if(strtolower($Gender)=='female'){
			 $POS="S0"; 
		  }else {
			  //cek anak
			  $Num_Anak=0;
			  $query_anak="select * from `hr_emp`.`tbempfamilya` where `empid`='$r[empid]' and
				`status_family`='Children'";
			  $Ex_anak=sql_query($query_anak);
			  $Num_Anak=sql_num_rows($Ex_anak);
			  
			  if($Num_Anak >3)$Num_Anak=3;
			  
			  if(strtolower($Status)=='single'){
				 if($Num_Anak==0){
					$POS="S0"; 
				 }else if($Num_Anak==1){
					 $POS="M0";
				 }else if ($Num_Anak==2){
					 $POS="M1";
				 }else if($Num_Anak==3){
					 $POS="M2";
				 }
				  
			  }else {
				  if($Num_Anak==0){
					$POS="M0"; 
				 }else if($Num_Anak==1){
					 $POS="M1";
				 }else if ($Num_Anak==2){
					 $POS="M2";
				 }else if($Num_Anak==3){
					 $POS="M3";
				 }
			  }
			  
		  }
		  $empid=$r['empid'];
		  $Nom_Medical=0;
		  $QRY_Med="select * from `hr_pay`.`tbpaymedicala` where `medicalgrp`='$Jabatan' and ('$datelastyear' between `datefr` and `datetl`)  and `status`='$POS' order by `datefr` limit 1 ";
		  //echo $QRY_Leave;exit;
		  $Exec=sql_query($QRY_Med);
		  while($DT_Med=sql_fetch_array($Exec)){
			  $Nom_Medical=$DT_Med['yearamount'];
		  }
		  $Query_Nums="select * from `hr_pay`.`tbpaymedbudget` where empid='$empid' and year='$Tahun'";
		  $Execute=sql_query($Query_Nums);
		  $Nums=sql_num_rows($Execute);
		  if($Nums < 1){
		  //sql_query("delete from `hr_pay`.`tbpaymedbudget` where empid='$empid' and year='$Tahun'");
			  $Query_Insert="insert into `hr_pay`.`tbpaymedbudget` (`empid`,`year`,`value`,`descr`,`updated`,`username`)
			   values ('$empid','$Tahun','".encrypt($Nom_Medical)."','','$Sekarang','$username')";
			   
			   sql_query($Query_Insert);
		  }
	  
	}//end while
}

?>