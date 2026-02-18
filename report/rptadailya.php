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
<?php include "../function_file/function_cookies.php"; ?>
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
define("EW_REPORT_TABLE_VAR", "rptadailya", TRUE);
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
  <a href="rptadailya.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptadailya.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
		Date In</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Date In</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Date Out</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Date Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Day
		</td>
<?php } else { ?>
		<td  align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Day</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		Shift
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Shift</td>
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
		Break
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Break</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Working
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Working</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Normal Hour
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" >
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Normal Hour</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">Late</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Late</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		SPL In
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>SPL In</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		SPL Out
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>SPL Out</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Overtime
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Overtime</td>
			</tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		x 1.5
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>x 1.5</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		x 2
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>x 2</td>
			</tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		x 3
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>x 3</td>
			</tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		x 4
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>x 4</td>
			</tr></table>
		</td>
<?php } ?>

<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader">
		Description
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Description</td>
			</tr></table>
		</td>
<?php } ?>

</tr>

  </thead>
  <tbody>
<?php	
			$query_sum=" select distinct(`tbempinfa`.`empid`) from ".$nmdb." ".$innerjoin;
			//echo $query_sum."</br>";
			$ono_sum=@mysql_query($query_sum);
			while($data_sum=@mysql_fetch_array($ono_sum)){
				$Employee=$data_sum['empid'];
				$query_infa="select * from `hr_emp`.`tbempinfa` where `empid`='$Employee'";
				$exec=@mysql_query($query_infa);
				while($ada_infa=@mysql_fetch_array($exec)){
					$Emp_Name=$ada_infa['firstname'];
					$Emp_Name.=(!empty($ada_infa['midname']))?" ".$ada_infa['midname']:"";
					$Emp_Name.=(!empty($ada_infa['lastname']))?" ".$ada_infa['lastname']:"";
				}
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#999999\" colspan=\"18\" $sItemRowClass style='padding-left:10px; border:1px solid #000;'><strong>$Employee    :  $Emp_Name</strong></td>";
				echo "</tr>";	
				
				
				$total_ot=0;$total_1=0;
				$total_2=0;$total_3=0;$total_4=0;
				$query_daily="select * from ".$nmdb." where `username`='$keico_username' and `empid`='$Employee' and (`datem` between '$datefr' and '$datetl') order by `datem` asc"  ;
				$proses=@mysql_query($query_daily);
				while($dt_day=@mysql_fetch_array($proses)){
					echo"<tr>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".date("d M y",strtotime($dt_day['datem']))."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".date("d M Y",strtotime($dt_day['datem_out']))."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['day']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['shiftid']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['timein']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['timeout']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['temp5']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['totalworking']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['normalhour']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['late']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['splin']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['splout']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color'><strong>".$dt_day['overtime']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['OV1']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['OV2']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['OV3']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['OV4']."</strong></td>";
					echo "<td $sItemRowClass align='center' style='$border $color' ><strong>".$dt_day['descr']."</strong></td>";
					echo"</tr>";
					$total_1+=$dt_day['OV1'];
					$total_2+=$dt_day['OV2'];
					$total_3+=$dt_day['OV3'];
					$total_4+=$dt_day['OV4'];
					$total_ot+=$dt_day['overtime'];
					
				}
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" colspan=\"12\" ><strong>Total</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\"  ><strong>$total_ot</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" ><strong>$total_1</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" ><strong>$total_2</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" ><strong>$total_3</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" ><strong>$total_4</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" ></td>";
				echo "</tr>";
				
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\" colspan=\"18\" ></td>";
				
				echo "</tr>";
				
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
