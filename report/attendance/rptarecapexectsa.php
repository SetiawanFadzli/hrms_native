<?php
	ini_set('memory_limit', '-1'); // Set kisaran besaran isi variable
	ini_set('max_execution_time', 36000); // Set waktu maksimal eksekusi
	
	ob_start();
	if(strtolower($_GET["ajax"]) == "progress"){
		echo $_SESSION["countprocess"];
		exit;
	}
	
	include "function_file/function_getsys.php";
	include "function_file/function_paging.php";
	include "function_file/function_processa.php";
	
	$empid = $_GET['empid'];
	//$firstname = $_POST['name'];
	$deptid =  str_replace("-amp-", "&", $_GET['deptid']);
	$titleid =  str_replace("-amp-", "&", $_GET['titleid']);	
	$companyid =  str_replace("-amp-", "&", $_GET['companyid']);
	$divisionid =  str_replace("-amp-", "&", $_GET['divisionid']);	
	$chkpresent=$_GET['chkpresent'];
	$chkabsent=$_GET['chkabsent'];
	$chknotworking=$_GET['chknotworking'];
	$chkleave=$_GET['chkleave'];	
	$datepicker =$_GET['datepicker'];
	$datepicker2 =$_GET['datepicker2'];
	$startdate=$datepicker;
	$enddate=$datepicker2;
	
	$sqlR="DELETE from `rpt_dailytsa` where username='$keico_username'";//hapus dulu rptdaily_tsa sesuai yang login
	$RqueryR=sql_query($sqlR);//convert_query($sqlR);
	ExecuteData("recap",1);
		
	if ($chkpresent=="on" && $chkabsent=="on" && $chknotworking=="on" && $chkleave=="on"){
	}else{			
		$sql="DELETE FROM `rpt_dailytsa` WHERE `username`='$keico_username' ";
		
		if ($chkpresent=="on")	$sql.=" and (`timein`='' or `timeout`='')";	
		if ($chkabsent=="on")	$sql.=" and (`timein`<>'' or `timeout`<>'' and `day`=0)";			
		if($chknotworking=="on") $sql.=" and (`day`=0)";			
		if($chkleave=="on")$sql.=" and (`leaveid`='')";
		$exe=sql_query($sql);
	}
	$countprocess=$_SESSION['countprocess'] + 1;
	$_SESSION['countprocess']=$countprocess;
	
?>