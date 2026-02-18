<?php

session_start();
ob_start();
require ("../function_file/function_crypt.php");
require ("../function_file/function_terbilang.php");	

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
<?php include "../function_file/function_cookies.php"; ?>
<?php
$keico_username=getMyCookies("keico_username");
$company=$r['companyname'];
$datefr=getMyCookies("datefrday");
$datetl=getMyCookies("datetlday");
$username=getMyCookies("keico_username");
$QRY=getMyCookies("query_meal");
echo $datefr."==>".$datetl."<br>";
/*$starttime = ewrpt_microtime();
$datefr=$_GET['startdate'];
$datetl=$_GET['enddate'];
setMyCookies("datefr",$datefr);
setMyCookies("datetl",$datetl);
*/if(empty($datefr)){
	$datefr=getMyCookies("datefr");
}
if(empty($datetl)){
	$datetl=getMyCookies("datetl");
}
$sExport=$_GET['export'];
/*$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$nmdb="`hr_rpt`.`rpt_dailytsa`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb.".`empid`=`hr_emp`.`tbempinfa`.`empid` where `hr_rpt`.`rpt_dailytsa`.`username`='$keico_username' ";
*/
// Table level constants
define("EW_REPORT_TABLE_VAR", "rptadailya", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptadailya_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptadailya_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptadailya_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptadailya_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptadailya_orderby", TRUE);


if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=meal_alowance_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=meal_alowance_' . date("dmY").'.doc');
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
.bground{
	background:#0033FF;
	color:#FFF;
}
</style>



<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Meal Allowance</span></p>
  <p style="font-size:10px"><strong>Periode : </strong><?php echo date("d F Y",strtotime($datefr))  ." - ". date("d F Y",strtotime($datetl));?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="rptpaylunchrpt2.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptpaylunchrpt2.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
  <br /><br />
</div>
<?php } ?>

<div id="report_summary" style="padding-left:10px; padding-right:10px">
<table width="1088" cellspacing="0" class="ewGrid">
<tr>
<td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table class="ewTable ewTableSeparate" cellspacing="0" border="1">
<thead>
<tr class="ewTableHeader">
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="20">
		No.
        </td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" width="20">
			No.
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="50">
		NIK</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" width="50">
			NIK
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="110">
		Nama</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" width="110">
			Nama
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="90">
		Department
		</td>
<?php } else { ?>
		<td  align="center" class="ewTableHeader" width="90">
			Department
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="50">
		Meal Times
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" width="50">
			Meal Times
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="bground" width="50">
		Nominal
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader"  width="50">
			Nominal		
		</td>
<?php } ?>
</tr>

  </thead>
  <tbody>
<?php	

	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_tas", $koneksi);
	
	
	
	
	$query="select * from `hr_atts`.`tbtcompanya` where `branchfr`='1,top level'";
	$exe=@mysql_query($query);
	$row=@mysql_fetch_array($exe);
	if(!$row){
		$query="select * from `hr_atts`.`tbtcompanya` ORDER BY `branchfr` ASC LIMIT 1";
		$exe=@mysql_query($query);
		$row=@mysql_fetch_array($exe);
	}
	
	if(!empty($row['imagedir'])){
		$image = ImageCreateFromString($row['imagedir']); 
		$temp = 'tra.jpg'; 
		ImageJPEG($image,$temp,75); 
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
	

			$Query="select distinct(tbempinfa.empid) from `hr_emp`.`tbempinfa` inner join `hr_tas`.`tbamonthlytsa` on `tbempinfa`.`empid`=`tbamonthlytsa`.`empid` where ".$QRY."
			 order by tbempinfa.divisionid asc,tbempinfa.deptid asc ";
			//echo $Query;
			
			$ono_sum=mysql_query($Query) or die(mysql_error());
			$num=@mysql_num_rows($ono_sum);
			if(intval($num)==0){
				echo "<b>No Record's found !!</b>";
			}else{
						
				$Arr_Emp=array();
				$Arr_Name=array();
				$Arr_Dept=array();
				$Arr_Hadir=array();
				$Arr_Nominal=array();
				Array_Makan();
				$tahun=substr($datetl,0,4);
				Ramadhan($tahun);
				$mulai=0;
				$no=0;
				while($r=@mysql_fetch_array($ono_sum)){	
					$no++;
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
							$hasil=meal($empid,$datefr,$datetl,$Meal_Grp,$username,$resigndate,$hiredate);
							//echo $hasil."<br>";
							$Nilai=explode("-",$hasil);
							if($Nilai[0] >0){
								$mulai++;
								$Arr_Emp[$mulai]=$empid;
								$Arr_Dept[$mulai]=$department;
								$Arr_Name[$mulai]=$name;
								$Arr_Nominal[$mulai]=$Nilai[0];
								$Arr_Hadir[$mulai]=$Nilai[1];
							}
						}			
					}
				}//end while awal
					for($a=1;$a<=count($Arr_Emp);$a++){
						if($a % 2 ==0){
							$bground = "background:#E1FDFF;";
						}else{
							$bground = "background:#FFFFFF;";
						}
						
						//echo $bground."<br>";
 					echo"<tr>";
						echo "<td width=\"10\" $bground align='center' style='$border $bground' ><strong>".$a."</strong></td>";
						echo "<td width=\"20\" $bground align='center' style='$border $bground' ><strong>".$Arr_Emp[$a]."</strong></td>";
						echo "<td width=\"20\" align='center' style='$border $bground' ><strong>".$Arr_Name[$a]."</strong></td>";
						echo "<td $sItemRowClass align='center' style='$border $bground' ><strong>".$Arr_Dept[$a]."</strong></td>";
						echo "<td $sItemRowClass align='center' style='$border $bground' ><strong>".$Arr_Hadir[$a]."</strong></td>";
						echo "<td $sItemRowClass align='center' style='$border $bground' ><strong>".$Arr_Nominal[$a]."</strong></td>";
						echo"</tr>";
						$total+=$Arr_Nominal[$a];
					}
					echo "<tr>";
					echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" colspan=\"5\" ><strong>Total</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" >".$total."</td>";
					echo "</tr>";
										
			//	}
			}
	function monthlytsa($data){
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_project;
		global $monthlytsa_overtime;global $monthlytsa_workday;global $monthlytsa_late;global $monthlytsa_dateout;
		global $month_drive;
		
		$intmonthly=0;
		$query="select * from `hr_tas`.`tbamonthlytsa` ".$data;
		
		$mysql=@mysql_query($query);
		while($sql=@mysql_fetch_array($mysql)){
			$intmonthly++;
			$monthlytsa_leave[$intmonthly]=$sql['leaveid'];
			$monthlytsa_date[$intmonthly]=$sql['datem'];
			$monthlytsa_shiftid[$intmonthly]=$sql['shiftid']; 
			$monthlytsa_in[$intmonthly]=$sql['timein']; 
			$monthlytsa_out[$intmonthly]=$sql['timeout']; 
			$monthlytsa_overtime[$intmonthly]=$sql['overtime']; 
			$monthlytsa_workday[$intmonthly]=$sql['work_day'];
			$monthlytsa_late[$intmonthly]=$sql['late']; 
			$monthlytsa_project[$intmonthly]=$sql['projectid'];
			$monthlytsa_dateout[$intmonthly]=$sql['datem_out'];
			$month_drive[$intmonthly]=$sql['driving'];
			
		 }
		
	}
	
			
function meal($emp,$datepicker,$datepicker2,$group,$username,$resigndate,$hiredate){
	
		global $monthlytsa_leave;global $monthlytsa_date;global $monthlytsa_shiftid; global $monthlytsa_in;
		global $monthlytsa_out;global $monthlytsa_overtime;global $monthlytsa_workday;
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		global $Arr_MealHour;global $Arr_MealDrive;
		
		$Makan=0;
		$Masuk=0;
		$query_meal="select * from `hr_pay`.`tbpaymeala` where `mealgrp`='".$group."' and datefr <='$datepicker' and datetl >='$datepicker2' ";
		
		$mysql3=@mysql_query($query_meal);
		$r3=@mysql_fetch_array($mysql3);
		
		if ($r3){	
			$where="where `datem` between '$datepicker' and '$datepicker2' and `empid` = '$emp' 
			 AND `username`='$username'";
			monthlytsa($where);
			if(!empty($monthlytsa_date)){
				$bsdamount=0; $fixamount=0; $otamount=0;
				for($m=1;$m<=count($monthlytsa_date);$m++){
					$nomor=0;
						 if($monthlytsa_date[$m] <= $resigndate && $monthlytsa_date[$m] >=$hiredate){
							 if($monthlytsa_date[$m] >= $Ramadhan_awal && $monthlytsa_date[$m] <= $Ramadhan_akhir){
								if(strtolower($group)=='driver'){ // kalo untuk driver
									if($r3['based']=='c'){
										 if(($monthlytsa_in[$m] <>"" && $monthlytsa_out[$m] <>"")){
											 if(substr($monthlytsa_out[$m],0,5) < substr($monthlytsa_in[$m],0,5)){ 
												 for($y=1;$y<=count($Arr_MealHour);$y++){
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] <='24:00'){
														 $Masuk++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }else if($Arr_MealHour[$y] >="00:00" && $Arr_MealHour[$y] <  substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
												 
											 }else {
												  for($y=1;$y<=count($Arr_MealHour);$y++){
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] < substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
											 } 
										  }
									 }
								}else { // yang bukan driver
									if(($monthlytsa_in[$m] <>"" && $monthlytsa_out[$m] <>"")){
									   if(substr($monthlytsa_out[$m],0,5) < substr($monthlytsa_in[$m],0,5)){ 
										   for($y=1;$y<=count($Arr_MealHour);$y++){
											   if(strtolower($Arr_MealDrive[$y])=='c'){
												   if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] <='24:00'){
													   $Masuk++;
													  
													   $bsdamount+=floatval(decrypt($r3['basedamount']));
												   }else if($Arr_MealHour[$y] >="00:00" && $Arr_MealHour[$y] <  substr($monthlytsa_out[$m],0,5)){
													   $Masuk++;
													   $bsdamount+=floatval(decrypt($r3['basedamount']));
												   }
											   }
										   
										   }
										   
									   }else {
										  for($y=1;$y<=count($Arr_MealHour);$y++){
											  if(strtolower($Arr_MealDrive[$y])=='c'){
												 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] < substr($monthlytsa_out[$m],0,5)){
													 $Masuk++;
													 $bsdamount+=floatval(decrypt($r3['basedamount']));
												 }
											  }
										 
										  }
									   } 
									}
								}
								 
								 if($r3['fixmonth']=='c'){
									   $fixamount=floatval(decrypt($r3['fixamount']));
								 }
								 if($r3['ottrans']=='c'){
									 if($monthlytsa_overtime[$m] >= $r3['minothour']){
										 $otamount+=floatval(decrypt($r3['otamountday']));
									 }
								 }	
								 
							}else {		
								if(strtolower($group)=='driver'){
									if($r3['based']=='c'){
										 if(($monthlytsa_in[$m] <>"" && $monthlytsa_out[$m] <>"")){
											 if(substr($monthlytsa_out[$m],0,5) < substr($monthlytsa_in[$m],0,5)){ 
											
												 for($y=1;$y<=count($Arr_MealHour);$y++){
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] <='24:00'){
														 $Masuk++;
														  $nomor++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }else if($Arr_MealHour[$y] >="00:00" && $Arr_MealHour[$y] <  substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														  $nomor++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
												 
											 }else {
												  
												  for($y=1;$y<=count($Arr_MealHour);$y++){
													  
													 if($Arr_MealHour[$y] >=substr($monthlytsa_in[$m],0,5) && $Arr_MealHour[$y] < substr($monthlytsa_out[$m],0,5)){
														 $Masuk++;
														  $nomor++;
														 $bsdamount+=floatval(decrypt($r3['basedamount']));
													 }
												 
												 }
											 } 
										 }
									}
								
								   if($r3['fixmonth']=='c'){
										 $fixamount=floatval(decrypt($r3['fixamount']));
								   }
								   if($r3['ottrans']=='c'){
									   if($monthlytsa_overtime[$m] >= $r3['minothour']){
										   $otamount+=floatval(decrypt($r3['otamountday']));
									   }
								   }
								}
								 //echo $monthlytsa_date[$m]." jumlah ".$nomor."</br>"; 
							 }
						 }
					 }
				
			   $Makan=$bsdamount + $otamount + $fixamount;
			  
			}
		
		}
				
		return $Makan."-".$Masuk;
		
	}// end function transport
			
function Array_Makan(){
	global $Arr_MealHour;global $Arr_MealDrive;
	
	$int_M=0;
	$myquery="select * from `hr_atts`.`tbtmealramadhan` order by jam asc";
	$execute=@mysql_query($myquery);
	while($sql=@mysql_fetch_array($execute)){
		$int_M++;
		$Arr_MealHour[$int_M]=$sql['jam'];
		$Arr_MealDrive[$int_M]=$sql['nondrive'];
	}
}
	function Ramadhan($data){
		global $Ramadhan_awal;global $Ramadhan_akhir;global $Ramadhan_nonmuslim;
		
		$query="select * from `hr_atts`.`tbtramadhan` where year ='$data' Limit 1";
		
		$mysql=@mysql_query($query);
		while($ada=@mysql_fetch_array($mysql)){
			$Ramadhan_awal=$ada['datefr'];
			$Ramadhan_akhir=$ada['datetl'];
			$Ramadhan_nonmuslim=$ada['paidnonmuslim'];
		}
	}

			
		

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
