<?php
	include "function_file/function_getsys.php";
	getSystem();	
	
	$valuemenu="tbapreditlista.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Title";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbapreditlista.php");exit();}
			 
	if($_POST["save"] || $_POST["reload"] || $_GET['action'] =='change'){
		getPOST();
	}elseif($_GET["action"]=="edit"){
		$aprid = getMyCookies("apridatts");
		get_fr_DB();
	}else{
		list($usec, $sec) = explode(" ",microtime());
		$usec = (string)$usec;
		$usec = substr ($usec, 3, 4);
		$aprid=date("YmdHis").$usec;

		$row1=0;$row2=0;$row3=0;$row4=0;$row5=0;$row6=0;
	}
	
  	if($_POST["addrow1"] || $_POST["addrow2"] || $_POST["addrow3"] || $_POST["addrow4"] || $_POST["addrow5"] || $_POST["addrow6"]){
   		if($_POST["addrow1"]){ getPOST(); $row1++;}
  		if($_POST["addrow2"]){ getPOST(); $row2++;}
  		if($_POST["addrow3"]){ getPOST(); $row3++;}
		if($_POST["addrow4"]){ getPOST(); $row4++;}
		if($_POST["addrow5"]){ getPOST(); $row5++;}
		if($_POST["addrow6"]){ getPOST(); $row6++;}
	}else if($_POST["delrow1"] || $_POST["delrow2"] || $_POST["delrow3"] || $_POST["delrow4"] || $_POST["delrow5"] || $_POST["delrow6"]){
   		if($_POST["delrow1"]){ getPOST(); $row1--;}
  		if($_POST["delrow2"]){ getPOST(); $row2--;}
  		if($_POST["delrow3"]){ getPOST(); $row3--;}
		if($_POST["delrow4"]){ getPOST(); $row4--;}
		if($_POST["delrow5"]){ getPOST(); $row5--;}
		if($_POST["delrow6"]){ getPOST(); $row6--;}
  	}else if($_POST['save']){save();}

function get_fr_DB(){
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $branchfrid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $divisionid;global $companyid;
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;
		
		global $kpiweight; global $compweight; global $quisweight; global $attweight; global $logweight; global $titleweight;
		global $kpisubweight; global $compsubweight; global $quissubweight; global $attsubweight; global $logsubweight;
		global $titlesubweight;
		global $kpi; global $comp; global $quis; global $att; global $attmin; global $attmax; global $logmin; global $logmax;
		global $aprid; global $aprname; global $aprdescr;
		global $ttl_weight;
		global $ttl_kpisubweight; global $ttl_compsubweight; global $ttl_quissubweight; global $ttl_attsubweight; 
		global $ttl_logsubweight; global $ttl_titlesubweight;
		
		global $positionid; global $durationid; global $startdate_month; global $startdate_years; 
		global $enddate_month; global $enddate_years; global $dt1; global $dt2;

		$query="SELECT * FROM `tbapredita` where `tbapredita`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		while($r=sql_fetch_array($mysql)){
			$aprname=$r['aprname'];
			$aprdescr=$r['aprdescr'];
			$companyid=$r['companyid'];
			$divisionid=$r['divisionid'];
			$branchfrid=$r['deptid'];
			$titleid=$r['titleid'];

			$positionid=$r['positionid'];
			$durationid=$r['durationid'];

			$dt1=$r['datefr'];
			$dt2=$r['datetl'];
			$startdate_month=substr($dt1, 5, 2);
			$startdate_years=substr($dt1, 0, 4);
			$enddate_month=substr($dt2, 5, 2);
			$enddate_years=substr($dt2, 0, 4);

			$kpiweight=$r['kpiweight'];
			$compweight=$r['compweight'];
			$quisweight=$r['quisweight'];
			$attweight=$r['attweight'];
			$logweight=$r['logweight'];
			$titleweight=$r['titleweight'];
			$ttl_weight=$r['totalweight'];
		}

		$row1=0; $ttl_kpisubweight=0;
		$query="SELECT * FROM `tbapredita_kpi` where `tbapredita_kpi`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$row1+=1;
			$kpisubweight[$r['numberapr']]=$r['subweightapr'];
			$kpi[$r['numberapr']]=$r['indicatorapr'];
			$ttl_kpisubweight+=$r['subweightapr'];
		}

		$row2=0; $ttl_compsubweight=0;
		$query="SELECT * FROM `tbapredita_comp` where `tbapredita_comp`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$row2+=1;
			$compsubweight[$r['numberapr']]=$r['subweightapr'];
			$comp[$r['numberapr']]=$r['indicatorapr'];
			$ttl_compsubweight+=$r['subweightapr'];
		}

		$row3=0; $ttl_quissubweight=0;
		$query="SELECT * FROM `tbapredita_quis` where `tbapredita_quis`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$row3+=1;
			$quissubweight[$r['numberapr']]=$r['subweightapr'];
			$quis[$r['numberapr']]=$r['indicatorapr'];
			$ttl_quissubweight+=$r['subweightapr'];
		}

		$row4=0; $ttl_attsubweight=0;
		$query="SELECT * FROM `tbapredita_att` where `tbapredita_att`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$row4+=1;
			$attsubweight[$r['numberapr']]=$r['subweightapr'];
			$att[$r['numberapr']]=$r['indicatorapr'];
			$attmin[$r['numberapr']]=$r['attmin'];
			$attmax[$r['numberapr']]=$r['attmax'];
			$ttl_attsubweight+=$r['subweightapr'];
		}

		$row5=0; $ttl_logsubweight=0;
		$query="SELECT * FROM `tbapredita_log` where `tbapredita_log`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$row5+=1;
			$logsubweight[$r['numberapr']]=$r['subweightapr'];
			$logmin[$r['numberapr']]=$r['logmin'];
			$logmax[$r['numberapr']]=$r['logmax'];
			$ttl_logsubweight+=$r['subweightapr'];
		}

		$row6=0; $ttl_titlesubweight=0;
		$query="SELECT * FROM `tbapredita_title` where `tbapredita_title`.`aprid`='$aprid'";
		$mysql=sql_query($query);
		
		while($r=sql_fetch_array($mysql)){
			$row6+=1;
			$titlesubweight[$r['numberapr']]=$r['subweightapr'];
			$ttl_titlesubweight+=$r['subweightapr'];
		}
}

function getPOST(){
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $branchfrid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $divisionid;global $companyid;
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;
		global $kpiweight; global $compweight; global $quisweight; global $attweight; global $logweight; global $titleweight;
		global $kpisubweight; global $compsubweight; global $quissubweight; global $attsubweight; global $logsubweight;
		global $titlesubweight;
		global $kpi; global $comp; global $quis; global $att; global $attmin; global $attmax; global $logmin; global $logmax;
		global $aprid; global $aprname; global $aprdescr;
		global $ttl_weight;
		global $ttl_kpisubweight; global $ttl_compsubweight; global $ttl_quissubweight; global $ttl_attsubweight; 
		global $ttl_logsubweight; global $ttl_titlesubweight;
		global $positionid; global $durationid; global $startdate_month; global $startdate_years; 
		global $enddate_month; global $enddate_years; global $dt1; global $dt2;

		$ttl_kpisubweight=$_POST['ttl_kpisubweight'];
		$ttl_compsubweight=$_POST['ttl_compsubweight'];
		$ttl_quissubweight=$_POST['ttl_quissubweight'];
		$ttl_attsubweight=$_POST['ttl_attsubweight'];
		$ttl_logsubweight=$_POST['ttl_logsubweight'];
		$ttl_titlesubweight=$_POST['ttl_titlesubweight'];
		$ttl_weight=$_POST['ttl_weight'];

		$aprid=$_POST['aprid'];
		$aprname=$_POST['aprname'];
		$aprdescr=$_POST['aprdescr'];
		$titleid=$_POST['titleid'];
		$titlename=$_POST['titlename'];
		$branchfrid=$_POST['branchfrid'];
		$companyid=$_POST['companyid'];
		$divisionid=$_POST['divisionid'];
		$titleid=$_POST['titleid'];

		$positionid=$_POST['positionid'];
		$durationid=$_POST['durationid'];
		$startdate_month=$_POST['startdate_month'];
		$startdate_years=$_POST['startdate_years'];
		$enddate_month=$_POST['enddate_month'];
		
		$enddate_years=$_POST['enddate_years'];

		/*if($startdate_years."-".$startdate_month > $enddate_years."-".$enddate_month){
			$enddate_month=$startdate_month;
			$enddate_years=$startdate_years;
		}*/
		$daycount=cal_days_in_month(CAL_GREGORIAN, $enddate_month, $enddate_years);
		$dt1=$startdate_years."-".$startdate_month."-01";		
		$dt2=$enddate_years."-".$enddate_month."-".$daycount;
		
		$kpiweight=$_POST['kpiweight'];
		$compweight=$_POST['compweight'];
		$quisweight=$_POST['quisweight'];
		$attweight=$_POST['attweight'];
		$logweight=$_POST['logweight'];
		$titleweight=$_POST['titleweight'];
	
		$row1=$_POST["row1"];
		$row2=$_POST["row2"];
		$row3=$_POST["row3"];
		$row4=$_POST["row4"];
		$row5=$_POST["row5"];
		$row6=$_POST["row6"];
	
		for ($i=1;$i<=$row1;$i++){
	  		$kpisubweight[$i]=$_POST["kpisubweight".$i];
			$kpi[$i]=$_POST["kpi".$i];
		}
	
		for ($i=1;$i<=$row2;$i++){
	 		 $compsubweight[$i]=$_POST["compsubweight".$i];
	 		 $comp[$i]=$_POST["comp".$i];
		}
	
		for ($i=1;$i<=$row3;$i++){
	  		$quissubweight[$i]=$_POST["quissubweight".$i];
	  		$quis[$i]=$_POST["quis".$i];
		}
	
		for ($i=1;$i<=$row4;$i++){
	  		$attsubweight[$i]=$_POST["attsubweight".$i];
	  		$att[$i]=$_POST["att".$i];
	  		$attmin[$i]=$_POST["attmin".$i];
	  		$attmax[$i]=$_POST["attmax".$i];
		}
	
		for ($i=1;$i<=$row5;$i++){
	  		$logsubweight[$i]=$_POST["logsubweight".$i];
	  		$logmin[$i]=$_POST["logmin".$i];
	  		$logmax[$i]=$_POST["logmax".$i];
		}
		for ($i=1;$i<=$row6;$i++){
	  		$titlesubweight[$i]=$_POST["titlesubweight".$i];
		}
	
 	} //end function getPOST(){

	
	function save() {
		global $keico_username;global $now;global $msg;global $titleid;global $titlename;global $branchfrid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $keyname;
		global $num;global $query;global $divisionid;global $companyid;
		global $row1;global $row2;global $row3;global $row4;global $row5;global $row6;
		
		global $kpiweight; global $compweight; global $quisweight; global $attweight; global $logweight; global $titleweight;
		global $kpisubweight; global $compsubweight; global $quissubweight; global $attsubweight; global $logsubweight;
		global $titlesubweight;
		global $kpi; global $comp; global $quis; global $att; global $attmin; global $attmax; global $logmin; global $logmax;
		global $aprid; global $aprname; global $aprdescr;
		global $ttl_weight;
		global $ttl_kpisubweight; global $ttl_compsubweight; global $ttl_quissubweight; global $ttl_attsubweight; 
		global $ttl_logsubweight; global $ttl_titlesubweight;

		global $positionid; global $durationid; global $startdate_month; global $startdate_years; 
		global $enddate_month; global $enddate_years; global $dt1; global $dt2;

		if ($fndmenu>0){
			if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
				cekID($aprid);
				if($num > 0) {
					deleteROW($aprid);
					insertROW();
					echo "<script language='javascript'>alert('Data has updated');</script>";
					$msg="Save process update.. Appraisal ID has used by another in list..";
				}else{
					insertROW();
					echo "<script language='javascript'>alert('Data has save');</script>";
					$msg="Save process finished";
				}
			$aktif=1;
		}else{
			$msg="You don't have access to update data..";	
			echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
		}
	}// End function save()
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $titleid; global $titlename; global $branchfrid;
		global $fndmenu;global $arrmenuupd;global $arrmenuwrt; global $hal;global $query;global $keyname;
		global $num; global $query; global $divisionid; global $companyid;
		global $row1; global $row2; global $row3; global $row4; global $row5; global $row6;
		 
		global $kpiweight; global $compweight; global $quisweight; global $attweight; global $logweight; global $titleweight;
		global $kpisubweight; global $compsubweight; global $quissubweight; global $attsubweight; global $logsubweight;
		global $titlesubweight;
		global $kpi; global $comp; global $quis; global $att; global $attmin; global $attmax; global $logmin; global $logmax;
		global $aprid; global $aprname; global $aprdescr;
		global $ttl_weight;
		global $ttl_kpisubweight; global $ttl_compsubweight; global $ttl_quissubweight; global $ttl_attsubweight; 
		global $ttl_logsubweight; global $ttl_titlesubweight;

		global $positionid; global $durationid; global $startdate_month; global $startdate_years; 
		global $enddate_month; global $enddate_years; global $dt1; global $dt2;

		$query="INSERT INTO `tbapredita` (`aprid`, `aprname`, `aprdescr`, `updated`, `username`, `companyid`, `divisionid`, `deptid`, `titleid`, `positionid`, `durationid`, `datefr`, `datetl`, `kpiweight`, `compweight`, `quisweight`, `attweight`, `logweight`, `titleweight`, `totalweight`) VALUES ('$aprid', '$aprname', '$aprdescr', '$now', '$keico_username', '$companyid', '$divisionid', '$branchfrid', '$titleid', '$positionid', '$durationid', '$dt1', '$dt2', '$kpiweight', '$compweight', '$quisweight', '$attweight', '$logweight', '$ttl_weight', '');";
		$hasil=sql_query($query);

	  	if ($hasil)  { 

 		for ($i=1;$i<=$row1;$i++){
			if (!empty($kpi[$i])){
				$query="INSERT INTO `tbapredita_kpi` (`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `updated`, `username`) VALUES ";
				$query.="('$aprid', '$i', '".$kpisubweight[$i]."', '".$kpi[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row2;$i++){
			if (!empty($comp[$i])){
				$query="INSERT INTO `tbapredita_comp` (`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `updated`, `username`) VALUES ";
				$query.="('$aprid', '$i', '".$compsubweight[$i]."', '".$comp[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row3;$i++){
			if (!empty($quis[$i])){
				$query="INSERT INTO `tbapredita_quis` (`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `updated`, `username`) VALUES ";
				$query.="('$aprid', '$i', '".$quissubweight[$i]."', '".$quis[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row4;$i++){
			if (!empty($att[$i])){
				$query="INSERT INTO `tbapredita_att` (`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `attmin`, `attmax`, `updated`, `username`) VALUES ";
				$query.="('$aprid', '$i', '".$attsubweight[$i]."', '".$att[$i]."', '".$attmin[$i]."', '".$attmax[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row5;$i++){
			if (!empty($logmin[$i])){
				$query="INSERT INTO `tbapredita_log` (`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `logmin`, `logmax`, `updated`, `username`) VALUES ";
				$query.="('$aprid', '$i', '".$logsubweight[$i]."', 'All of Log employee has point within ranges of time period', '".$logmin[$i]."', '".$logmax[$i]."', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}

 		for ($i=1;$i<=$row6;$i++){
			if (!empty($titlesubweight[$i])){
				$query="INSERT INTO `tbapredita_title` (`aprid`, `numberapr`, `subweightapr`, `indicatorapr`, `updated`, `username`) VALUES ";
				$query.="('$aprid', '$i', '".$titlesubweight[$i]."', 'Compliance indicators with self', '$now', '$keico_username')";
	  			sql_query($query);
			}
  		}
		} //End if ($hasil)  { 
	} //End function insertROW()


	function deleteROW($id){
		$query="delete from `tbapredita` where `aprid` = '$id'";
		sql_query($query);
		
		$query="delete from `tbapredita_att` where `aprid` = '$id'";
		sql_query($query);

		$query="delete from `tbapredita_comp` where `aprid` = '$id'";
		sql_query($query);

		$query="delete from `tbapredita_kpi` where `aprid` = '$id'";
		sql_query($query);

		$query="delete from `tbapredita_log` where `aprid` = '$id'";
		sql_query($query);

		$query="delete from `tbapredita_quis` where `aprid` = '$id'";
		sql_query($query);

		$query="delete from `tbapredita_title` where `aprid` = '$id'";
		sql_query($query);


	} //End function deleteROW($id,$dept,$divisi,$comprany){
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbapredita` where `tbapredita`.`aprid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Tabel -> Title</title>
<?php echo $grabber; ?>
<script type = "text/javascript" language="javascript">	
	function tanyadel(){
		var frm=document.forms["frmTable"];
		var titleid=frm.titleid.value.replace(" ","");
		
		if (titleid!=""){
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
  		if(confirm("Do yo want to save data ?")){
			return validData();
		}else{			
			return false;
		}
	}
	
	function autoSUM(){
	  	var kpiweight=0; var compweight=0; var quisweight=0;
		var attweight=0; var logweight=0; var titleweight=0;
	  	var ttl_weight=0;
	  
	  	kpiweight=parseInt(document.getElementById("kpiweight").value);
	  	compweight=parseInt(document.getElementById("compweight").value);
	  	quisweight=parseInt(document.getElementById("quisweight").value);
	  	attweight=parseInt(document.getElementById("attweight").value);
	  	titleweight=parseInt(document.getElementById("titleweight").value);
	  	logweight=parseInt(document.getElementById("logweight").value);
		
		ttl_weight=kpiweight + compweight + quisweight + attweight + logweight + titleweight;
		
	  	document.getElementById("ttl_weight").value=ttl_weight;
	  	document.getElementById("ttl_weight2").value=ttl_weight;
	  	document.getElementById("ttl_weight3").value=ttl_weight;
	  	document.getElementById("ttl_weight4").value=ttl_weight;
	  	document.getElementById("ttl_weight5").value=ttl_weight;
	  	document.getElementById("ttl_weight6").value=ttl_weight;
	}

	function KPI_autoSUM(){
	  	var kpisubweight=new Array();
		var row1=0;
	  	var ttl_kpisubweight=0;
	  
	  	row1=parseInt(document.getElementById("row1").value);
		
	  	for (i=1;i<=row1;i++){
			kpisubweight[i]=parseInt(document.getElementById("kpisubweight"+i).value);
	 	 }
	  
	  	for (i=1;i<=row1;i++){
			ttl_kpisubweight=ttl_kpisubweight + kpisubweight[i];
	  	}
	  
	  	document.getElementById("ttl_kpisubweight").value=ttl_kpisubweight;
	}

	function COMP_autoSUM(){
	  	var compsubweight=new Array();
		var row2=0;
	  	var ttl_compsubweight=0;
	  
	  	row2=parseInt(document.getElementById("row2").value);
		
	  	for (i=1;i<=row2;i++){
			compsubweight[i]=parseInt(document.getElementById("compsubweight"+i).value);
	 	 }
	  
	  	for (i=1;i<=row2;i++){
			ttl_compsubweight=ttl_compsubweight + compsubweight[i];
	  	}
	  
	  	document.getElementById("ttl_compsubweight").value=ttl_compsubweight;
	}

	function QUIS_autoSUM(){
	  	var quissubweight=new Array();
		var row3=0;
	  	var ttl_quissubweight=0;
	  
	  	row3=parseInt(document.getElementById("row3").value);
		
	  	for (i=1;i<=row3;i++){
			quissubweight[i]=parseInt(document.getElementById("quissubweight"+i).value);
	 	 }
	  
	  	for (i=1;i<=row3;i++){
			ttl_quissubweight=ttl_quissubweight + quissubweight[i];
	  	}
	  
	  	document.getElementById("ttl_quissubweight").value=ttl_quissubweight;
	}

	function ATT_autoSUM(){
	  	var attsubweight=new Array();
		var row4=0;
	  	var ttl_attsubweight=0;
	  
	  	row4=parseInt(document.getElementById("row4").value);
		
	  	for (i=1;i<=row4;i++){
			attsubweight[i]=parseInt(document.getElementById("attsubweight"+i).value);
	 	 }
	  
	  	for (i=1;i<=row4;i++){
			ttl_attsubweight=ttl_attsubweight + attsubweight[i];
	  	}
	  
	  	document.getElementById("ttl_attsubweight").value=ttl_attsubweight;
	}

	function validData(){
		var a=document.getElementById("subdeptid").value;	
		var b=document.getElementById("subdeptname").value;		
		var c=document.getElementById("branchfrid").value;
		var e=document.getElementById("divisionid").value;
		var d=document.getElementById("companyid").value;
		
		if(a.replace(" ","")=="" || b.replace(" ","")=="" || c.replace(" ","")=="" || d.replace(" ","")=="" || e.replace(" ","")==""){
			alert ("Required data is empty...");
			return false;
		}
	}
</script>
</head>
<body>
	<p class="title_top_content">APPRAISAL EDITOR</p>
	<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbapredita.php&action=change">
		<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
		<tr>
			<td height="30" colspan="2" class="title_in_box1">Sorting Method</td>
		</tr>
		<tr>
			<td height="5" colspan="2"></td>
		</tr>
		<tr>
			<td width="126" height="27"><strong>Apr ID</strong></td>
			<td width="786">
				<input name="aprid" type="text" id="aprid" value="<?php echo $aprid; ?>" size="25" maxlength="25"/>
				<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Apr Name</strong></td>
			<td>
				<input name="aprname" id="aprname" type="text" value="<?php echo $aprname; ?>" size="40">
				<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Apr Description</strong></td>
			<td>
				<textarea name="aprdescr" cols="60" id="aprdescr"><?php echo $aprdescr; ?></textarea>
				<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
		</tr>
		<tr>
			<td height="27">
				<strong>Company</strong>
			</td>
			<td>
				<select name="companyid" id="companyid"	 onChange="frmTable.submit();">
					<option value=""></option>
					<?php 
						$query="select * from `tbtcompanya`";
						$mysql=sql_query($query);
						
						while($r=sql_fetch_array($mysql)){
							$compr=$r['companyid'].",".$r['companyname'];
							$ya=($compr==$companyid)?"selected":"";
							echo "<option value='$compr' $ya> $compr</option>";  
						}
					?>
				</select>
			</td>
		</tr>
        <tr>
			<td height="27">
				<strong>Division</strong>
			</td>
			<td>
				<select name="divisionid" id="divisionid" onChange="frmTable.submit();">
					<option value=""></option>
					<?php 
						$query="select * from `tbtdivisiona` where branchfrid ='$companyid'";
						$mysql=sql_query($query);
					  
						while($r=sql_fetch_array($mysql)){
							$div=$r['divisionid'].",".$r['divisionname'];
							$ya=($div==$divisionid)?"selected":"";
							echo "<option value='$div' $ya> $div</option>";  
						}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Department</strong></td>
			<td>
				<select name="branchfrid" id="branchfrid" onChange="frmTable.submit();">
					<option value=""></option>
					<?php 
						$query="select * from `tbtdepta` where `branchfrid`='$divisionid' and `companyid`='$companyid' ";
						$mysql=sql_query($query);
				  
						while($r=sql_fetch_array($mysql)){
							$branch=$r['deptid'].",".$r['deptname'];
							$ya=($branch==$branchfrid)?"selected":"";
							echo "<option value='$branch' $ya> $branch</option>";  
						}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Position</strong></td>
			<td>
				<select name="positionid" id="positionid">
					<option value=""></option>
					<?php 		
						$s="SELECT * FROM `tbtpositiona`";
						$q=sql_query($s);
						
						while($d=sql_fetch_array($q)){
							$pos=$d['positionid'].",".$d['descr'];
							$ya=(strtolower($pos) == strtolower($positionid))?"selected":"";
							echo "<option value=\"$pos\" $ya> $pos</option>";
						}
					?>
				</select>
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Duration</strong></td>
			<td>
				<select class="textbox" name="durationid">
					<?php
						$processes=array(1 => "Annual","Monthly","Weekly","Daily");
						
						for ($i=1;$i<=4;$i++){
							$ya=($durationid==$processes[$i])?"selected":"";
					?>
							<option value="<?php echo $processes[$i];?>" <?php echo $ya;?>><?php echo $processes[$i];?></option>
					<?php
						}
					?>
				</select class="textbox">
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Valid Date</strong></td>
			<td>
				<strong>
					<select class="textbox" name="startdate_month">
						<?php 
						$months=array(1 => "January", "February", "March", "April", "May", 
									  "June", "July", "August", "September", "October", 
									  "November", "December");
								  
						foreach($months as $key => $value):
							$ya=($startdate_month==$key)? " selected": "";
							echo "<option value=\"{$key}\"{$ya}>{$value}</option>";
						endforeach;
						?>
					</select class="textbox">
					<select class="textbox" name="startdate_years">
						<?php
							for ($i=2000;$i<=(date("Y")+2);$i++){
								if ($i == $startdate_years) { print "<option selected>$i</option>";}
								else {print "<option>$i</option>";}
							}
						?>
					</select class="textbox">
				</strong>&nbsp;&nbsp;&nbsp;
				<strong>To</strong>&nbsp;&nbsp;&nbsp;
				<strong>
					<select class="textbox" name="enddate_month">
						<?php 
							$months=array(1 => "January", "February", "March", "April", "May", 
								  "June", "July", "August", "September", "October", 
								  "November", "December");
								  
							foreach($months as $key => $value):
								$ya=($enddate_month==$key)? " selected": "";
								echo "<option value=\"{$key}\"{$ya}>{$value}</option>";
							endforeach;
						?>
					</select class="textbox">
					<select class="textbox" name="enddate_years">
						<?php
						for ($i=2000;$i<=2028;$i++){
							if ($i == $enddate_years) { print "<option selected>$i</option>";}
							else {print "<option>$i</option>";}
						}
						?>
					</select class="textbox">
				</strong>
			</td>
		</tr>
		<tr>
			<td height="27"><strong>Status</strong></td>
			<td>
				<?php
					$datetnow=strtotime(date("Y-m"));
					$datetfrom = strtotime($startdate_years."-".$startdate_month);
					$datetto= strtotime($enddate_years."-".$enddate_month);
					
					if($datetnow >= $datetfrom && $datetnow <= $datetto){
						echo "OPENED";
					}else{
						echo "CLOSED";
					}
				?>
			</td>
		</tr>
		<tr>
			<td height="5" colspan="2"></td>
		</tr>
	</table>
</div>
<div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="0" cellpadding="0" style="border:1px solid #CCC">
		<tr>
			<td width="848" height="5"></td>
		</tr>
    </table>
     <!--
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td height="30" colspan="3" class="title_in_box2">KPI Performance</td>
      </tr>
      <tr>
        <td width="725" height="33" bgcolor="#FFFFCC"><p>KPI Weight <span style="border:1px solid #CCCCCC; border-top:0;">
          <input name="kpiweight" type="text" id="kpiweight" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($kpiweight)?"0":$kpiweight); ?>" size="8" maxlength="3" onKeyDown="autoSUM();" onKeyUp="autoSUM();"/>
        </span>%</p></td>
        <td width="49" bgcolor="#FFFFCC">Total</td>
        <td width="74" bgcolor="#FFFFCC"><input name="ttl_weight" type="text" id="ttl_weight"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_weight;?>" size="5" maxlength="3" readonly>
        %</td>
      </tr>
      <tr>
        <td height="27" colspan="3"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="11%" style="border:1px solid #CCCCCC;">Weight (%)</td>
            <td width="84%" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC;"><strong>Assessment Indicators (KPI ID, KPI Name)</strong></td>
          </tr>
          <?php
		  $row1=(intval($row1)==0)?1:intval($row1);
		  for ($i=1;$i<=$row1;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;"><input name="kpisubweight<?php echo $i;?>" type="text" id="kpisubweight<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($kpisubweight[$i])?"0":$kpisubweight[$i]); ?>" size="8" maxlength="3" onKeyDown="KPI_autoSUM();" onKeyUp="KPI_autoSUM();"/></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="kpi<?php echo $i;?>" id="kpi<?php echo $i;?>">
            <option value="<?php echo $kpi[$i];?>" selected></option>
            <?php 
		  $query="select * from `tbaprkpilista`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$compr=$r['idkpi'].",".$r['namekpi'];
			$ya=($compr==$kpi[$i])?"selected":"";
		    echo "<option value='$compr' $ya> $compr</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
          <tr>
            <td height="27" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">Sub</td>
            <td align="center" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><input name="ttl_kpisubweight" type="text" id="ttl_kpisubweight"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_kpisubweight;?>" size="8" maxlength="3" readonly></td>
            <td align="right" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
              <input name="addrow1" type="submit" class="button_add" value="Add Row" />
              <input name="delrow1" type="submit" class="button_delete" value="Del Row" id="delrow1" />
              <input type="hidden" name="row1" id="row1" value="<?php echo $row1;?>" />
            </span></td>
          </tr>
        </table>
        <div style="width:100%; text-align:right; height:25px; padding-top:10px;"></div></td>
      </tr>
    </table> -->
    <!--
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td height="30" colspan="3" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Competency Performance</td>
      </tr>
      <tr>
        <td width="726" height="33" bgcolor="#FFFFCC"><p>Competency Weight <span style="border:1px solid #CCCCCC; border-top:0;">
            <input name="compweight" type="text" id="compweight" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($compweight)?"0":$compweight); ?>" size="8" maxlength="3" onKeyDown="autoSUM();" onKeyUp="autoSUM();"/>
        </span>%</p></td>
        <td width="49" bgcolor="#FFFFCC">Total</td>
        <td width="73" bgcolor="#FFFFCC"><input name="ttl_weight2" type="text" id="ttl_weight2"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_weight;?>" size="5" maxlength="3" readonly>
        %</td>
      </tr>
      <tr>
        <td height="27" colspan="3"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="11%" style="border:1px solid #CCCCCC;">Weight (%)</td>
            <td width="84%" style="border:1px solid #CCCCCC;"><strong>Assessment Indicators (Competency ID, Competency Name)</strong></td>
          </tr>
          <?php
		  $row2=(intval($row2)==0)?1:intval($row2);
		  for ($i=1;$i<=$row2;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;"><input name="compsubweight<?php echo $i;?>" type="text" id="compsubweight<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($compsubweight[$i])?"0":$compsubweight[$i]); ?>" size="8" maxlength="3" onKeyDown="COMP_autoSUM();" onKeyUp="COMP_autoSUM();"/></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
            <select name="comp<?php echo $i;?>" id="comp<?php echo $i;?>">
              <option value=""></option>
              <?php 
		  $query="select * from `tbaprcomplista`";
		  $mysql=sql_query($query);
		  while($r=sql_fetch_array($mysql)){
			$compr=$r['idcomp'].",".$r['namecomp'];
			$ya=($compr==$comp[$i])?"selected":"";
		    echo "<option value='$compr' $ya> $compr</option>";  
		  }
		?>
            </select></td>
          </tr>
          <?php
		  }
		?>
          <tr>
            <td height="27" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">Sub</td>
            <td align="center" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><input name="ttl_compsubweight" type="text" id="ttl_compsubweight"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_compsubweight;?>" size="8" maxlength="3" readonly></td>
            <td align="right" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
              <input name="addrow2" type="submit" class="button_add" value="Add Row" />
              <input name="delrow2" type="submit" class="button_delete" value="Del Row" id="delrow2" />
              <input type="hidden" name="row2" id="row2" value="<?php echo $row2;?>" />
            </span></td>
          </tr>
        </table>
        <div style="width:100%; text-align:right; height:25px; padding-top:10px;"></div></td>
      </tr>
    </table> -->
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td height="30" colspan="3" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Quesioner Performance</td>
      </tr>
      <tr>
        <td width="721" height="33" bgcolor="#FFFFCC">Quisioner Weight <span style="border:1px solid #CCCCCC; border-top:0;">
		
        <input name="quisweight" type="text" id="quisweight" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($quisweight)?"0":$quisweight); ?>" size="8" maxlength="3" onKeyDown="autoSUM();" onKeyUp="autoSUM();"/>
        %</span></td>
        <td width="49" bgcolor="#FFFFCC">Total</td>
        <td width="78" bgcolor="#FFFFCC"><input name="ttl_weight3" type="text" id="ttl_weight3"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_weight;?>" size="5" maxlength="3" readonly>
        %</td>
      </tr>
      <tr>
        <td height="27" colspan="3" align="center"><table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="11%" style="border:1px solid #CCCCCC;">Weight (%)</td>
            <td width="84%" style="border:1px solid #CCCCCC;">
				<strong>Assessment Indicators (Quesioner ID, Quesioner Name)</strong>
			</td>
		</tr>
          <?php
		  $row3=(intval($row3)==0)?1:intval($row3);
		  
		  for ($i=1;$i<=$row3;$i++){
		?>
		<tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;"><input name="quissubweight<?php echo $i;?>" type="text" id="quissubweight<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($quissubweight[$i])?"0":$quissubweight[$i]); ?>" size="8" maxlength="3" onKeyDown="QUIS_autoSUM();" onKeyUp="QUIS_autoSUM();"/></td>
            <td style="border:1px solid #CCCCCC; border-top:0;">
				<select name="quis<?php echo $i;?>" id="quis<?php echo $i;?>">
					<option value=""></option>
					<?php 
						$query="select * from `tbaprtypea`";
						$mysql=sql_query($query);
					  
						while($r=sql_fetch_array($mysql)){
							$compr=$r['type_id'].",".$r['type_name'];
							$ya=($compr==$quis[$i])?"selected":"";
							echo "<option value='$compr' $ya> $compr</option>";  
						}
					?>
				</select>
            </td>
		</tr>
          <?php
		  }
		?>
          <tr>
            <td height="27" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">Sub</td>
            <td align="center" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><input name="ttl_quissubweight" type="text" id="ttl_quissubweight"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_quissubweight;?>" size="8" maxlength="3" readonly></td>
            <td align="right" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
              <input name="addrow3" type="submit" class="button_add" value="Add Row" />
              <input name="delrow3" type="submit" class="button_delete" value="Del Row" id="delrow3" />
              <input type="hidden" name="row3" id="row3" value="<?php echo $row3;?>" />
            </span></td>
          </tr>
        </table>
        <div style="width:100%; text-align:right; height:25px; padding-top:10px;"></div></td>
      </tr>
    </table> 
     <!--
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td height="30" colspan="3" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Time Attendance Performance</td>
      </tr>
      <tr>
        <td width="723" height="33" bgcolor="#FFFFCC">Time Attendance Weight <span style="border:1px solid #CCCCCC; border-top:0;">
        <input name="attweight" type="text" id="attweight" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($attweight)?"0":$attweight); ?>" size="8" maxlength="3" onKeyDown="autoSUM();" onKeyUp="autoSUM();"/>
        %</span></td>
        <td width="49" bgcolor="#FFFFCC">Total</td>
        <td width="76" bgcolor="#FFFFCC"><input name="ttl_weight4" type="text" id="ttl_weight4"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_weight;?>" size="5" maxlength="3" readonly>
        %</td>
      </tr>
      <tr>
        <td height="27" colspan="3"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="11%" style="border:1px solid #CCCCCC;">Weight (%)</td>
            <td colspan="3" style="border:1px solid #CCCCCC;"><strong>Assessment Indicators</strong></td>
          </tr>
			<?php
			$row4=(intval($row4)==0)?1:intval($row4);
		  
			for ($i=1;$i<=$row4;$i++){
			?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;"><input name="attsubweight<?php echo $i;?>" type="text" id="attsubweight<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($attsubweight[$i])?"0":$attsubweight[$i]); ?>" size="8" maxlength="3" onKeyDown="ATT_autoSUM();" onKeyUp="ATT_autoSUM();"/></td>
            <td width="33%" style="border:1px solid #CCCCCC; border-top:0;">
            <select name="att<?php echo $i;?>" id="att<?php echo $i;?>">
            <option value=""></option>
              <option <?php if ($att[$i]=="Never been ill") { print "selected ";}?>value="Never been ill">Never been ill</option>
              <option <?php if ($att[$i]=="Never absent") { print "selected ";}?>value="Never absent">Never absent</option>
              <option <?php if ($att[$i]=="Never too late") { print "selected ";}?>value="Never too late">Never too late</option>
              <option <?php if ($att[$i]=="Never early out") { print "selected ";}?>value="Never early out">Never early out</option>
            </select>
            </td>
            <td width="16%" style="border:1px solid #CCCCCC; border-top:0;">Min
              <input name="attmin<?php echo $i;?>" type="text" id="attmin<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($attmin[$i])?"0":$attmin[$i]); ?>" size="3" maxlength="2"/> 
              day(s)</td>
            <td width="35%" style="border:1px solid #CCCCCC; border-top:0;">Max
              <input name="attmax<?php echo $i;?>" type="text" id="attmax<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($attmax[$i])?"0":$attmax[$i]); ?>" size="3" maxlength="2"/>
              day(s)</td>
          </tr>
          <?php
		  }
			?>
          <tr>
            <td height="27" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">Sub</td>
            <td align="center" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><input name="ttl_attsubweight" type="text" id="ttl_attsubweight"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_attsubweight;?>" size="8" maxlength="3" readonly></td>
            <td colspan="3" align="right" bgcolor="#F9F9F9" style="border:1px solid #CCCCCC; border-top:0;"><span style="width:100%; text-align:right; height:25px; padding-top:10px;">
              <input name="addrow4" type="submit" class="button_add" value="Add Row" />
              <input name="delrow4" type="submit" class="button_delete" value="Del Row" id="delrow4" />
              <input type="hidden" name="row4" id="row4" value="<?php echo $row4;?>" />
            </span></td>
          </tr>
        </table>
        <div style="width:100%; text-align:right; height:25px; padding-top:10px;"></div></td>
      </tr>
    </table> 
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td height="30" colspan="3" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Log History Improvement Performance</td>
      </tr>
      <tr>
        <td width="724" height="33" bgcolor="#FFFFCC">Log History Improvement Weight <span style="border:1px solid #CCCCCC; border-top:0;">
        <input name="logweight" type="text" id="logweight" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($logweight)?"0":$logweight); ?>" size="8" maxlength="3" onKeyDown="autoSUM();" onKeyUp="autoSUM();"/>
        %</span></td>
        <td width="49" bgcolor="#FFFFCC">Total</td>
        <td width="75" bgcolor="#FFFFCC"><input name="ttl_weight5" type="text" id="ttl_weight5"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_weight;?>" size="5" maxlength="3" readonly>
        %</td>
      </tr>
      <tr>
        <td height="27" colspan="3"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="11%" style="border:1px solid #CCCCCC;">Weight (%)</td>
            <td colspan="3" style="border:1px solid #CCCCCC;"><strong>Assessment Indicators</strong></td>
          </tr>
          <?php
		  $row5=(intval($row5)==0)?1:intval($row5);
		  for ($i=1;$i<=$row5;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;"><input name="logsubweight<?php echo $i;?>" type="text" id="logsubweigh<?php echo $i;?>t" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($logsubweight[$i])?"0":$logsubweight[$i]); ?>" size="8" maxlength="3"/></td>
            <td width="47%" style="border:1px solid #CCCCCC; border-top:0;">All of Log employee has point within ranges of time period</td>
            <td width="17%" style="border:1px solid #CCCCCC; border-top:0;">Min
              <input name="logmin<?php echo $i;?>" type="text" id="logmin<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($logmin[$i])?"0":$logmin[$i]); ?>" size="3" maxlength="2"/>
point(s)</td>
            <td width="20%" style="border:1px solid #CCCCCC; border-top:0;">Max
              <input name="logmax<?php echo $i;?>" type="text" id="logmax<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($logmax[$i])?"0":$logmax[$i]); ?>" size="3" maxlength="2"/>
point(s)</td>
          </tr>
          <?php
		  }
		?>
          <tr>
            <td height="27" bgcolor="#F3F3F3" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">&nbsp;</td>
            <td bgcolor="#F3F3F3" style="border:1px solid #CCCCCC; border-top:0;">&nbsp;</td>
            <td colspan="3" bgcolor="#F3F3F3" style="border:1px solid #CCCCCC; border-top:0;">&nbsp;</td>
          </tr>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input type="hidden" name="row5" id="row5" value="<?php echo $row5;?>" />
        </div></td>
      </tr>
    </table>
    <table width="850" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #CCC">
      <tr>
        <td height="30" colspan="3" bgcolor="#F3F3F3" style="border-bottom:1px solid #CCC; color:#F00; font-weight: bold">Title Position Congruence Performance</td>
      </tr>
      <tr>
        <td width="700" height="33" bgcolor="#FFFFCC">Title Position Congruence Weight <span style="border:1px solid #CCCCCC; border-top:0;">
        <input name="titleweight" type="text" id="titleweight" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($titleweight)?"0":$titleweight); ?>" size="8" maxlength="3" onKeyDown="autoSUM();" onKeyUp="autoSUM();"/>
        %</span></td>
        <td width="73" bgcolor="#FFFFCC">Total</td>
        <td width="75" bgcolor="#FFFFCC"><input name="ttl_weight6" type="text" id="ttl_weight6"  onKeyPress="return NumberOnly(event)" value="<?php echo $ttl_weight;?>" size="5" maxlength="3" readonly>
        %</td>
      </tr>
      <tr>
        <td height="27" colspan="3"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr bgcolor="#F9F9F9">
            <td width="5%" height="27" align="center" style="border:1px solid #CCCCCC; border-right:0;"><strong>No</strong></td>
            <td width="11%" style="border:1px solid #CCCCCC;">Weight (%)</td>
            <td width="84%" align="left" style="border:1px solid #CCCCCC;"><strong>Assessment Indicators</strong></td>
          </tr>
          <?php
		  $row6=(intval($row6)==0)?1:intval($row6);
		  for ($i=1;$i<=$row6;$i++){
		?>
          <tr>
            <td height="27" style="border:1px solid #CCCCCC; border-top:0; border-right:0;"><?php echo $i;?></td>
            <td align="center" style="border:1px solid #CCCCCC; border-top:0;"><input name="titlesubweight<?php echo $i;?>" type="text" id="titlesubweight<?php echo $i;?>" onKeyPress="return NumberOnly(event)" value="<?php echo (empty($titlesubweight[$i])?"0":$titlesubweight[$i]); ?>" size="8" maxlength="3"/></td>
            <td align="left" style="border:1px solid #CCCCCC; border-top:0;"><span id="result_box" lang="en">Compliance indicators with self</span></td>
          </tr>
          <?php
		  }
		?>
          <tr>
            <td height="27" bgcolor="#F3F3F3" style="border:1px solid #CCCCCC; border-top:0; border-right:0;">&nbsp;</td>
            <td bgcolor="#F3F3F3" style="border:1px solid #CCCCCC; border-top:0;">&nbsp;</td>
            <td align="left" bgcolor="#F3F3F3" style="border:1px solid #CCCCCC; border-top:0;">&nbsp;</td>
          </tr>
        </table>
          <div style="width:100%; text-align:right; height:25px; padding-top:10px;">
            <input type="hidden" name="row6" id="row6" value="<?php echo $row6;?>" />
        </div></td>
      </tr>
    </table> -->
    <div style="border:1px solid #CCC; width:850px; overflow:auto">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="912" height="5"></td>
        </tr>
      </table>
    </div>
  </div>
<div style="clear:both; height:10px;"></div>
    <div style="border:1px solid #CCC; width:850px; overflow:hidden">
      <table width="850" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td height="30" class="title_in_box2"><strong></strong></td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
        <tr>
          <td class="asADS">
            <input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
            <input type="submit" name="reload" class="button_other" value="Reload">
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbapreditlista.php'">
            <?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
            <span style="color:#F00000;font-weight:bold"><br /><br />
              &nbsp;&nbsp;&nbsp;* = Required</span>
          </td>
        </tr>
        <tr>
          <th height="5" class="asADS" scope="row"></th>
        </tr>
      </table>
    </div>
</form>
</body>
</html>
