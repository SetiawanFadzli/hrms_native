<?php	 
	ini_set('memory_limit', '-1'); // Set kisaran besaran isi variable
	ini_set('max_execution_time', 36000); // Set waktu maksimal eksekusi
	
	ob_start();
	if(strtolower($_GET["ajax"]) == "progress"){
		echo $_SESSION["countprocess"];
		exit;
	}
	
	include "function_file/function_getsys.php";
	include "function_file/function_processa.php";
	getSystem();
	
	$empid=	$_GET['empid'];
	$deptid =  str_replace("-amp-", "&", $_GET['deptid']);
	$titleid =  str_replace("-amp-", "&", $_GET['titleid']);	
	$companyid =  str_replace("-amp-", "&", $_GET['companyid']);
	$divisionid =  str_replace("-amp-", "&", $_GET['divisionid']);	
	$startdate =  $_GET['startdate'];	
	$enddate =  $_GET['enddate'];	
	
	list($from_years, $from_month, $from_date)=explode("-", $startdate);
	list($to_years, $to_month, $to_date)=explode("-", $enddate);
	
	
	
	
	ExecuteData("graphic", 1);
	
	$countprocess=$_SESSION["countprocess"] + 1;
	$_SESSION["countprocess"]=$countprocess;