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
$nmdb="`hr_rpt`.`rep_sum_daily`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb.".`empid`=`hr_emp`.`tbempinfa`.`empid` where `hr_rpt`.`rep_sum_daily`.`username`='$keico_username' ";

// Table level constants
define("EW_REPORT_TABLE_VAR", "rptarecapitulationarpt_new", TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptarecapitulationarpt_new_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptarecapitulationarpt_new_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptarecapitulationarpt_new_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptarecapitulationarpt_new_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptarecapitulationarpt_new_orderby", TRUE);


if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Rekapitulasi_Keahdiran_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Rekapitulasi_Keahdiran_' . date("dmY").'.doc');
}

$qColumnNames = @mysql_query("SHOW COLUMNS FROM $nmdb");
$numColumns = @mysql_num_rows($qColumnNames);
$num = 0;
$nmrc= 0;
while ($num < $numColumns)
{
  $colname = mysql_fetch_row($qColumnNames);
  $flds[$num]=$colname[0];
  $typecol=$colname[1];
  $var[$num]=str_replace("_"," ",$colname[0]);
  $var[$num]=str_replace("-kr","[",$var[$num]);
  $var[$num]=str_replace("kr-","]",$var[$num]);
  $var[$num]=str_replace("-km",",",$var[$num]);
  $var[$num]=str_replace("-pr","%",$var[$num]);
  $var[$num]=str_replace("-or","/",$var[$num]);
  $num++;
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

<?php 
  $n=0;
  $query="Select * from `hr_atts`.`tbtleavea` order by `hr_atts`.`tbtleavea`.`leaveid` asc";
  $mysql=mysql_query($query);
  while($row=mysql_fetch_array($mysql)){
	  $n++;
	  $ketleave[$n]=$row['leaveid'];	
	  $ketname[$n]=$row['leavename'];	  
  }
  
  
  $LOOP=11+$n;
  $intNomor=$LOOP+2;
  
  $ARR_AWAL=array(1=>"masuk","tot_jam_kerja","masuklibur","tdk_lengkap","lbr_kerja","late","tdk_masuk");
  
?>

<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Employee Attendance Recapitulation</span></p>
  <p style="font-size:10px"><strong>Periode : </strong><?php echo date("d F Y",strtotime($datefr))  ." - ". date("d F Y",strtotime($datetl));?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="rptarecapitulationarpt_new.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptarecapitulationarpt_new.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
		<td rowspan="2" align="center" class="ewTableHeader">
		Emp. ID</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Emp. ID</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
		Name
		</td>
<?php } else { ?>
		<td rowspan="2" align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Name</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" rowspan="2" class="ewTableHeader">
		PSR
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>PSR</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" rowspan="2" class="ewTableHeader">
		Working (Hour)
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Working (Hour)</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader" rowspan="2">
		PSH
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>PSH</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader" rowspan="2">
		NC
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>NC</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader" rowspan="2">
		CHol
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>CHol</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader" rowspan="2">
		LT
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>LT</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader" rowspan="2">AB</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>AB</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" valign="bottom" class="ewTableHeader" colspan="4">
		Overtime Calc
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader" colspan="4">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>Overtime Calc</td>
			</tr></table>
		</td>
<?php } ?>


<?php

  for ($i=1;$i<=$n;$i++){
	if (@$sExport <> "") { 
?>
		<td valign="bottom" class="ewTableHeader" rowspan="2">
		<?php echo $ketleave[$i];?>
		</td>
<?php } else { ?>
		<td class="ewTableHeader" rowspan="2">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td><?php echo $ketleave[$i];?></td>
			</tr></table>
		</td>
<?php 
	}
  }
?>
</tr>
<tr class="ewTableHeader">
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
		x 1.5</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>x 1.5</td>
			</tr></table>
		</td>
<?php } ?>
<?php if (@$sExport <> "") { ?>
		<td align="center" class="ewTableHeader">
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
		<td align="center" class="ewTableHeader">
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
		<td align="center" class="ewTableHeader">
		x 4
		</td>
<?php } else { ?>
		<td align="center" class="ewTableHeader">
			<table cellspacing="0" class="ewTableHeaderBtn"><tr>
			<td>x 4</td>
			</tr></table>
		</td>
<?php } ?>

</tr>
  </thead>
  <tbody>
<?php	


$select_comp="select distinct(tbempinfa.companyid) as comp from ".$nmdb." ".$innerjoin;
//echo $select_comp;exit;
$exec_comp=@mysql_query($select_comp);
$int_comp=0;
while($data_comp=@mysql_fetch_array($exec_comp)){
	$int_comp++;
	$comp=explode(",",$data_comp['comp']);
	if($int_comp > 0){
		echo "<tr bgcolor='#999999' ><td colspan='$intNomor' bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Company : $comp[1]</strong></td></tr>";
		
	}
	$int_tt=$LOOP;
	$Grand_Total=array();
	for($qr=1;$qr<=$int_tt;$qr++){
		$Grand_Total[$qr]=0;
	}
	$comp_code=$data_comp['comp'];
	
	$select_div="select distinct(tbempinfa.divisionid) as divisi from ".$nmdb." ".$innerjoin." and  
	`tbempinfa`.`companyid`='$comp_code'";
	$int_div=0;
	$exec_div=@mysql_query($select_div);
	while($data_div=@mysql_fetch_array($exec_div)){
		$int_div++;
		$div=explode(",",$data_div['divisi']);
		if($int_div > 0){
			echo "<tr bgcolor='#00FFFF'><td colspan='$intNomor' bgcolor='#00FFFF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'>&nbsp;&nbsp;&nbsp; <strong>Division : $div[1]</strong></td></tr>";
			
		}
		$int_tt1=$LOOP;
		$Total_div=array();
		for($qd=1;$qd<=$int_tt1;$qd++){
			$Total_div[$qd]=0;
		}
		$div_code=$data_div['divisi'];
		
		$select_dept="select distinct(tbempinfa.deptid) as dept from  ".$nmdb."  ".$innerjoin." and 
		`tbempinfa`.`divisionid`='$div_code' and `tbempinfa`.`companyid`='$comp_code'";
		$int_dept=0;
		$exec_dept=@mysql_query($select_dept);
		while($data_dept=@mysql_fetch_array($exec_dept)){
			$int_dept++;
			$dept=explode(",",$data_dept['dept']);
			$dept_code=$data_dept['dept'];
			$int_tt2=$LOOP;
			$Total_dept=array();
			for($qd1=1;$qd1<=$int_tt2;$qd1++){
				$Total_dept[$qd1]=0;
			}
			if($int_dept > 0){
				echo "<tr bgcolor='#00FFFF'><td colspan='$intNomor' bgcolor='#0099FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'>&nbsp;&nbsp;&nbsp; <strong>Department : $dept[1]</strong></td></tr>";
				
			}
		
			$query_sum=" select ".$nmdb.".*,`tbempinfa`.`positionid` from ".$nmdb." ".$innerjoin."  
			and tbempinfa.deptid='$dept_code' and tbempinfa.divisionid='$div_code' and 
			tbempinfa.companyid='$comp_code'";
			//echo $query_sum."</br>";
			$ono_sum=@mysql_query($query_sum);
			while($data_sum=@mysql_fetch_array($ono_sum)){
				$Posisinya=explode(",",$data_sum['positionid']);
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' ><strong>$data_sum[empid]</strong></td>";
				echo "<td $sItemRowClass align='center' style='$border $color' ><strong>$data_sum[name]</strong></td>";	
				
				$ok=count($arr_Shift);
				$AW=16+$ok;
				for($m=1;$m<=$LOOP;$m++){
					if($m>=1 && $m<=7){
						$value=$data_sum[$ARR_AWAL[$m]];
						
						echo "<td $sItemRowClass align='center' style='$border $color' ><strong>$value</strong></td>";
						
						$Total_dept[$m]+=$value;
						$Total_div[$m]+=$value;
						$Grand_Total[$m]+=$value;
					}else if ($m >=8 && $m <=11){
						$z=$m-7;
						$value=$data_sum['OV'.$z];
						echo "<td $sItemRowClass align='center' style='$border $color' ><strong>$value</strong></td>";
						
						$Total_dept[$m]+=$value;
						$Total_div[$m]+=$value;
						$Grand_Total[$m]+=$value;
					}else if($m>11 && $m<=$LOOP){
						$d=$m-$AW;
						$value=$data_sum['leave'.$d];
						echo "<td $sItemRowClass align='center' style='$border $color' ><strong>$value</strong></td>";
						
						$Total_dept[$m]+=$value;
						$Total_div[$m]+=$value;
						$Grand_Total[$m]+=$value;
							
						
					}
					
					
				}
				
				echo "</tr>";
				
			}
				
		echo "<tr>";
			echo "<td $sItemRowClass align='center' style='$border $color'  bgcolor=\"#CCCCCC\" colspan=\"2\"><strong>Total Department</strong></td>";
			for($j=1;$j<=$LOOP;$j++){
				echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\"><strong>$Total_dept[$j]</strong></td>";
			}
			echo "</tr>";
			
		}
		
		echo "<tr>";
		echo "<td $sItemRowClass align='center' style='$border $color'  bgcolor=\"#CCCCCC\" colspan=\"2\"><strong>Total Division</strong></td>";
		for($j=1;$j<=$LOOP;$j++){
			echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\"><strong>$Total_div[$j]</strong></td>";
		}
		echo "</tr>";
	}
	
		echo "<tr>";
		echo "<td $sItemRowClass align='center' style='$border $color'  bgcolor=\"#999999\" colspan=\"2\"><strong>Grand Total </strong></td>";
		for($j=1;$j<=$LOOP;$j++){
			echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#999999\"><b><strong>$Grand_Total[$j]</strong></td>";
		}
		echo "</tr>";
}
  
	
			if ($nomor>0){
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' colspan=\"2\"><strong>Total</strong></td>";		
				for ($i=1;$i<=$LOOP;$i++){
					$total[$i]=$total[$i];
					echo "<td $sItemRowClass $align style='$border $color'><strong>$total[$i]</strong></td>"; // total gaji
					$total[$i]=0;
				}
				echo "</tr></td>";	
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
<br /><br />
<?php if (@$sExport == "") { ?>
<div class="ewGridLowerPanel">
  <br />
  <table width="700" border="0" cellspacing="2" cellpadding="2">
    <tr style="font-size:10px; border:0;">
      
      <td width="40" style="border:0;"><strong>PSR</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Regular Day</strong></td>
      <td width="40" style="border:0;"><strong>PSH</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Holiday</strong></td>
      <td style="border:0;"><strong>AB</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Absent</strong></td>
    </tr>
    <tr style="font-size:10px; border:0;">
      <td style="border:0;"><strong>NC</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Not Complete</strong></td>
      <td style="border:0;"><strong>CHol</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Current Holiday</strong></td>
      <td style="border:0;"><strong>LT</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Late</strong></td>
    </tr>
   
     
      <?php
	  $bol=0;
	  for ($i=1;$i<=count($ketleave);$i++){
		  $bol++;
		  if($bol==1){echo" <tr style=\"font-size:10px; border:0;\">";}
			 if (!empty($ketleave[$i])){
			   echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
			   echo "<td style='border:0;'>=</td>";
			   echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
			 }else{
			   echo "<td style='border:0;'></td>";
			   echo "<td style='border:0;'></td>";
			   echo "<td style='border:0;'></td>";
			 }
			 if($bol==3){echo"</tr>";$bol=0;}
	  }
	?>
   
   
  </table><br />
  </div>
  <?php }else {?>
  <div class="ewGridLowerPanel">
  <br />
  <table width="700" border="0" cellspacing="2" cellpadding="2">
    <tr style="font-size:10px; border:0;">
      
      <td width="40" style="border:0;"><strong>PSR</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Regular Day</strong></td>
      <td width="40" style="border:0;"><strong>PSH</strong></td>
      <td width="10" style="border:0;">=</td>
      <td width="150" style="border:0;"><strong>Present In Holiday</strong></td>
      <td style="border:0;"><strong>AB</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Absent</strong></td>
    </tr>
    <tr style="font-size:10px; border:0;">
      <td style="border:0;"><strong>NC</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Not Complete</strong></td>
      <td style="border:0;"><strong>CHol</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Current Holiday</strong></td>
      <td style="border:0;"><strong>LT</strong></td>
      <td style="border:0;">=</td>
      <td style="border:0;"><strong>Late</strong></td>
    </tr>
   
     
      <?php
	  $bol=0;
	  for ($i=1;$i<=count($ketleave);$i++){
		  $bol++;
		  if($bol==1){echo" <tr style=\"font-size:10px; border:0;\">";}
			 if (!empty($ketleave[$i])){
			   echo "<td style='border:0;'><strong>".$ketleave[$i]."</strong></td>";
			   echo "<td style='border:0;'>=</td>";
			   echo "<td style='border:0;'><strong>".$ketname[$i]."</strong></td>";
			 }else{
			   echo "<td style='border:0;'></td>";
			   echo "<td style='border:0;'></td>";
			   echo "<td style='border:0;'></td>";
			 }
			 if($bol==3){echo"</tr>";$bol=0;}
	  }
	?>
   
   
  </table><br />
  </div>
<?php }?>
