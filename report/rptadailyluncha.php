<?php
session_start();
ob_start();
?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php include "phprptinc/ewrcfg3.php"; ?>
<?php include "phprptinc/ewmysql.php"; ?>
<?php include "phprptinc/ewrfn3.php"; ?>
<?php require ("../function_file/function_crypt.php");?>
<?php require ("../function_file/function_terbilang.php");?>
<?php require ("../function_file/function_cookies.php");?>
<?php require ("../function_file/function_ppli.php");?>

<?php
$keico_username=getMyCookies("keico_username");
$starttime = ewrpt_microtime();
$datefr=$_GET['startdate'];
$datetl=$_GET['enddate'];
setMyCookies("datefr",$datefr);
setMyCookies("datetl",$datetl);
if(empty($datefr)){
	$datefr=getMyCookies("datefr");
}
if(empty($datetl)){
	$datetl=getMyCookies("datetl");
}
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$nmdb="`hr_rpt`.`rpt_dailytsa`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb.".`empid`=`hr_emp`.`tbempinfa`.`empid` where `hr_rpt`.`rpt_dailytsa`.`username`='$keico_username' ";

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptadailyalunch", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptadailya_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptadailya_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptadailya_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptadailya_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptadailya_orderby", TRUE);


if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Daily_Attendance_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Daily_Attendance_' . date("dmY").'.doc');
}


?>

<link href="phprptcss/makerphp.css" type="text/css" media="screen" rel="stylesheet" />
<style type="text/css">
.organization {
	font-weight: bold;
	color: #900;
	font-size:12px;
	font-family:Tahoma, "Trebuchet MS", Arial;
}
</style>

<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Employee Daily Attendance </span></p>
  <p style="font-size:10px"><strong>Periode : </strong><?php echo date("d F Y",strtotime($datefr))  ." - ". date("d F Y",strtotime($datetl));?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="rptadailyalunch.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptadailyalunch.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
  <br /><br />
</div>
<?php } ?>

<div id="report_summary" style="padding-left:10px; padding-right:10px">
<table class="ewGrid" cellspacing="0">
<tr>
<td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0">
<thead>
<tr class="ewTableHeader">
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		NIK</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>NIK</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Name</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Department</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Department</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Date</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Date</td>
			</tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Time In
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" >
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Time In</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Time Out
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Time Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Meals
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Meals</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Amount
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Amount</td>
			</tr></table>
		</td>
<?php } ?>
</tr>

  </thead>
  <tbody>
<?php	
//================================================================================================
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
	$exe=@mysql_query($query);
	$row=@mysql_fetch_array($exe);
	if(!$row){
		$query="select * from `hr_atts`.`tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$exe=@mysql_query($query);
		$row=@mysql_fetch_array($exe);
	}
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,Top Level'";
	$mysql=@mysql_query($query);
	$r=@mysql_fetch_array($mysql);
	
	$g=0;
	$company=$r['companyname'];
	$datefr=getMyCookies("datefrday");
	$datetl=getMyCookies("datetlday");
	$username=getMyCookies("keico_username");
	$QRY=getMyCookies("query_meal");
	
	$Query="select distinct(tbempinfa.empid) from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbamonthlytsa` on 	`tbempinfa`.`empid`=`tbamonthlytsa`.`empid` where ".$QRY." order by tbempinfa.divisionid asc,tbempinfa.deptid asc ";
		$mysql=@mysql_query($Query);
	$num=@mysql_num_rows($mysql);
	if(intval($num)==0){
		echo "<b>No Record's found !!</b>";
	}else{
		$Arr_Emp=array();
		$Arr_Name=array();
		$Arr_Dept=array();
		$Arr_Hadir=array();
		$Arr_Nominal=array();
		$Arr_In=array();
		$Arr_Out=array();
		$Arr_JumlahMeal=array();
		$Arr_NilaiMeal=array();
		$Arr_Day=array();
		
		//global $Arr_Emp;
		Array_Makan();
		$tahun=substr($datetl,0,4);
		Ramadhan($tahun);
		$mulai=0;
		$nilaimeal=0;
		
		while($r=@mysql_fetch_array($mysql)){
			$empid=$r['empid'];
			$Qry_Infa="select * from `hr_emp`.`tbempinfa` where `empid`='$empid'";
			$pro=@mysql_query($Qry_Infa);
			while($DAPAT=@mysql_fetch_array($pro)){
				
				if(!empty($DAPAT['lunchid']) && strtolower($DAPAT['bolattendance'])=='2,no'){
					
					$depts=@explode(",", $DAPAT['deptid']);
					$department=$depts[1];
					
					$name=$DAPAT['firstname'];	
					$name.=(!empty($DAPAT['midname']))?" ".$DAPAT['midname']:"";
					$name.=(!empty($DAPAT['lastname']))?" ".$DAPAT['lastname']:"";
					
					$resigndate=($DAPAT['resigndate']=="0000-00-00")?date("Y-m-d",mktime(0,0,0,12,31,substr($datefr,0,4)+1)):$DAPAT['resigndate'];
					
					$hiredate=$DAPAT['hiredate'];
					$Meal_Grp=$DAPAT['lunchid'];
					$hasil=meal($empid,$datefr,$datetl,$Meal_Grp,$username,$resigndate,$hiredate,$name,$department);
					$mulai++;
					$Nilai=explode("-",$hasil);
					$Arr_Nominal[$mulai]=$Nilai[0];
					$Arr_Hadir[$mulai]=$Nilai[1];
				}			
			}
		}
		if(!empty($Arr_Emp)){
			Cetak();
		}else {
			echo "<b>None Get Meal Allowance !!</b>";
		}
	}
//================================================================================================
    ?>
  </tbody>
</table>
</div>
</td>
</tr>
</table>
</div>
</td>
</tr>
</table>
</div>
<?php
	function Cetak(){
		global $pdf;
		global $temp;
		global $company;
		global $datefr;
		global $datetl;
		global $Arr_Emp;
		global $Arr_Dept;
		global $Arr_Name;
		global $Arr_Nominal;
		global $Arr_Hadir;
		//tambahan by yanuar
		global $Arr_In;
		global $Arr_Out;
		global $Arr_JumlahMeal;
		global $Arr_NilaiMeal;
		global $mulai;
		global $nilaimeal;
		global $Arr_Day;
		global $Nilai;
		
		for($i=1;$i<=count($Arr_Emp);$i++){
			echo"<tr>";
			echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$Arr_Emp[$i]."</strong></td>";
			echo "<td $sItemRowClass align='left' style='$border $color' ><strong>".$Arr_Name[$i]."</strong></td>";
			echo "<td $sItemRowClass align='left' style='$border $color' ><strong>".$Arr_Dept[$i]."</strong></td>";

			echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$Arr_Day[$i]."</strong></td>";
			echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$Arr_In[$i]."</strong></td>";
			echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$Arr_Out[$i]."</strong></td>";
			echo "<td $sItemRowClass align='right' style='$border $color' ><strong>".$Arr_JumlahMeal[$i]."</strong></td>";
			echo "<td $sItemRowClass align='right' style='$border $color' ><strong>".($nilaimeal*$Arr_JumlahMeal[$i])."</strong></td>";
			echo"</tr>";	
		}
		echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" colspan=\"6\" ><strong>Total</strong></td>";
				echo "<td $sItemRowClass align='right' style='$border $color' ><strong>". $Nilai[1]."</strong></td>";
				echo "<td $sItemRowClass align='right' style='$border $color' ><strong>". $Nilai[0]."</strong></td>";
		echo "</tr>";
	}
?>