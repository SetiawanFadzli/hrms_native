<?php
session_start();
ob_start();

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

 include "report/phprptinc/ewmysql.php"; 
 include "report/phprptinc/ewrcfg3.php"; 
 include "report/phprptinc/ewrfn3.php";
 include "function_file/function_cookies.php";
 include "function_file/function_crypt.php";
 include "function_file/function_Pembulatan.php";

	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================

$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$datefr=getMyCookies('datefrpay');
$datetl=getMyCookies('datetlpay');

$username=getMyCookies("keico_username");
$nmdb="`hr_rpt`.`rptrekap_".$username."`";
$nmdb2="`rptrekap_".$username."`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".`emp_id`=`tbempinfa`.`empid` where ".$nmdb2.".`emp_id`=`tbempinfa`.`empid`";
if (!empty($companyids)){$company=" and `tbempinfa`.`companyid`='$companyids'";}
if (strtolower($username)=="everyone"){$company=" and `tbempinfa`.`companyid` like '%%'";}

$grpreport=$_POST['grpreport'];
define("EW_REPORT_TABLE_VAR", "rptrekap_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekap_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekap_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekap_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekap_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekap_orderby", TRUE);

// Table level SQL
$query = "SELECT * FROM ".$nmdb.$innerjoin.$company."order by ".$nmdb2.".`department`, ".$nmdb2.".`title`, ".$nmdb2.".`emp_id` ASC";
//echo $query;
$mysql= sql_query($query);	
$row=sql_fetch_array($mysql);
if ($row){
	$pnarr=$row['pnarr'];
}

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Rekap_Slip_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Rekap_Slip_' . date("dmY").'.doc');
}

$qColumnNames = sql_query("select * FROM $nmdb");
$numColumns = sql_num_fields($qColumnNames);

$num = 0;
$nmrc= 0;
for($i=0;$i<=$numColumns;$i++){
  $colname = sql_field_name($qColumnNames,$i);
	
  $flds[$i]=$colname;
 
  //$typecol=$colname[1];
  $var[$i]=str_replace("_"," ",$colname);
  $var[$i]=str_replace("-kr","[",$var[$i]);
  $var[$i]=str_replace("kr-","]",$var[$i]);
  $var[$i]=str_replace("-km",",",$var[$i]);
  $var[$i]=str_replace("-pr","%",$var[$i]);
  $var[$i]=str_replace("-or","/",$var[$i]);
  //$num++;
}


// Samakan isi array dengan nama field yang bersangkutan (* besar kecil tulisan tidak masalah)
$notview=array("emp_id", "departement", "title", "marital_status");
?>

<link href="report/phprptcss/makerphp.css" type="text/css" media="screen" rel="stylesheet" />
<style type="text/css">
.organization {
	font-weight: bold;
	color: #900;
	font-size:12px;
	font-family:Tahoma, "Trebuchet MS", Arial;
}
</style>

<?php 
	$d1=substr($datefr,8,2);
	$m1=substr($datefr,5,2);
	$y1=substr($datefr,0,4);
	$d2=substr($datetl,8,2);
	$m2=substr($datetl,5,2);
	$y2=substr($datetl,0,4);
	
	$nmmonth1=date("F", mktime(0,0,0,$m1+0,$d1+0,$y1));
	$nmmonth2=date("F", mktime(0,0,0,$m2+0,$d2+0,$y2));
	
	$periode1=$d1." ".$nmmonth1." ".$y1;
	$periode2=$d2." ".$nmmonth2." ".$y2;
?>

<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Employee Salary Recapitulation</span></p>
  <p style="font-size:10px"><strong>Periode : </strong><?php echo $periode1 ." - ". $periode2;?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="<?php echo $uri;?>?menu=rptpayrekapsliparpt.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="<?php echo $uri;?>?menu=rptpayrekapsliparpt.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
<tr>
<?php 
	$border="border:1px solid #000;"; 

for ($z=0;$z<=$i-2;$z++){

	
	if(!array_search(strtolower($flds[$z]), $notview)){
		
		if (@$sExport <> "") { 
?>
  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:25px;font-weight:bold;text-align:center; <?php echo $border;?>'>
  <?php echo $var[$z]; ?>
  </td>
<?php } else { ?>
  <td class="ewTableHeader" style="<?php echo $border;?>">
    <table cellspacing="0" class="ewTableHeaderBtn">
    <tr>
      <td><?php echo $var[$z]; ?></td>
    </tr>
    </table>
  </td>
<?php 	
  		} 
	}
}
?>
</tr>
  </thead>
  <tbody>
<?php	  
	$dept="{null}";
		
	$query = "SELECT * FROM ".$nmdb.$innerjoin.$company."order by ".$nmdb2.".`department`, ".$nmdb2.".`title`, ".$nmdb2.".`emp_id` ASC";
	$nomor=0;
	$mysql= sql_query($query);	  
	while($r=sql_fetch_array($mysql)){
		if($r["Name"]<>""){
		if($r["Department"]!=$dept){
			
			if ($nomor>0){
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' colspan=\"4\"><strong>Total</strong></td>";		
				for ($i=9;$i<=40;$i++){
					$total[$i]=number_format((double)$total[$i], 0, '.', ',');
					echo "<td $sItemRowClass $align style='$border $color'><strong>$total[$i]</strong></td>"; // total gaji
					$total[$i]=0;
				}
				echo "</tr></td>";	
			}
			
			$depts=@explode(",", $r["Department"]);
			$department=$depts[1];
			$dept=$r["Department"];
			$department=(empty($department))?"-----":$department;
			$colspan=$num-5;
			echo "<tr bgcolor='#CCCCCC'><td colspan='$colspan' bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Department ".$department."</strong></td></tr>";
			$ncolor=0;
		}
		
		$ncolor++;
		
		if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
		$query1="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
		$mysql1=sql_query($query1);
		$dr=sql_fetch_array($mysql1);
		if($dr){
			$vslry=$dr['viewsalary'];
		}else{
			$vslry="u";
		}
					
		$query1="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON 
		`tbsecdenyviewa`.`grpdenyviewa` ";
		$query1.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[Emp_id]' 
		AND `tbsecusernamea`.`username` = ";
		$query1.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
		$mysql1=sql_query($query1);
		$data1=sql_fetch_array($mysq1l);
		$num1=sql_num_rows($mysql1);
		if(strtolower($vslry) == "c"){ 
		  if($num1 > 0){ 		  	
			  if(($data1['empid']==$r['Emp_id']) && strtolower($username)<>"admin"){
				  $vslry="c"; 	
			  }else{
				  $vslry="u"; 
			  }
		  }else{
			  $vslry="c"; 
		  }
		}
		
		//baca groupnya			
		if (strtolower($username)=="admin")$viewgroup="c";
		if ($grpreport<>""){
			$str="select * from `hr_emp`.`tbempinfa` where empid='$r[empid]'";
			$mys=sql_query($str);
			$f=sql_fetch_array($mys);
			if (strtolower($f['grpreport'])==$username){
				$viewgroup="c";
			}else{
				$viewgroup="u";
			}
		}else{
			$viewgroup="c";
		}
		

		if(strtolower(getMyCookies("keico_username"))=="everyone" and (getMyCookies("keico_empid")==$r["empid"])){$viewgroup="c";$vslry="c";}
		
		if ($vslry=='c' && $viewgroup=="c"){			
			echo "<tr>";
			echo "<td $sItemRowClass $align style='$border $color'><strong>$username</strong></td>";
			echo "<td $sItemRoeClass $align style='$border $color'><strong>$r[empid]</strong></td>";
			echo "<td $sItemRoeClass $align style='$border $color'><strong>$r[Name]</strong></td>";
			echo "<td $sItemRoeClass $align style='$border $color'><strong>$department</strong></td>";
			
			$posi=explode(",",$r['Position']);
			$position=$posi[1];
			echo "<td $sItemRoeClass $align style='$border $color'><strong>$position</strong></td>";
			echo "<td $sItemRoeClass $align style='$border $color'><strong>$r[Shift]</strong></td>";
			echo "<td $sItemRoeClass $align style='$border $color'><strong>$r[pnarr]</strong></td>";
			
			for ($z=9;$z<=strlen($r['pnarr'])-4;$z++){
				$nomor++;
				
				if(!array_search(strtolower($flds[$z]), $notview)){
					if (substr($r['pnarr'], $z-1, 1)=="-"){				
						$rcrd=floatval(decrypt($r[$flds[$z]]));
						
						$total[$z]=$total[$z]+$rcrd;
						//echo $total[$z]."(".$z.")";
						if (@$sExport == "")
							$rcrd="(".number_format($rcrd, 2, '.', ',').")";
						else
							$rcrd="(".number_format($rcrd, 0, '.', ',').")";
							
						$align=" align='right'";
					}else if (substr($r['pnarr'], $z-1,1)=="+" || strtolower(substr($r['pnarr'], $z-1,1))=="t"){
						$rcrd=floatval(decrypt($r[$flds[$z]]));
						
						$total[$z]=$total[$z]+$rcrd;
						//echo $total[$z]."(".$z.")";
						if (@$sExport == "")
							$rcrd=number_format($rcrd, 2, '.', ',');
						else
							$rcrd=number_format($rcrd, 0, '.', ',');
						
						$align=" align='right'";
					}else{
						//echo $flds[$z]." masuk </br>";
						
						$rcrd=floatval(decrypt($r[$flds[$z]]));
						$rcrds=@explode(",", $rcrd); 
						//echo $rcrd."</br>";
					if(!empty($rcrds[1])) $rcrd=$rcrds[1];
						$align=" align='left'";
					}	
					
					if(strtolower($var[$z])=="marital status") $align=" align='center'";
					echo "<td $sItemRowClass $align style='$border $color'> $rcrd</td>";	
				}	
			}
			echo "</tr>";
		}
		}
	  }
			if ($nomor>0){
				echo "<tr>";
				echo "<td $sItemRowClass align='center' style='$border $color' colspan=\"7\"><strong>Total</strong></td>";		
				for ($i=9;$i<=40;$i++){
					$total[$i]=number_format((double)$total[$i], 0, '.', ',');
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