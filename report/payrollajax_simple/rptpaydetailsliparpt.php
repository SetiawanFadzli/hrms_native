<?php
session_start();
ob_start();

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0


 include "report/phprptinc/ewrcfg3.php"; 
 include "report/phprptinc/ewmysql.php"; 
 include "report/phprptinc/ewrfn3.php";

 include "function_file/function_cookies.php";

 include "function_file/function_crypt.php";
 include "function_file/function_Pembulatan.php";
 
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//$companyids="001,PT. Prasadha Pamunah Limbah Industri";

	//============================

	
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$datefr=getMyCookies('datefrpay');
$datetl=getMyCookies('datetlpay');
$date1=getMyCookies('date1');
$date2=getMyCookies('date2');
$username=getMyCookies("keico_username");



$username=getMyCookies("keico_username");
$nmdb="`hr_rpt`.`rptrekapdetail_".$username."`";
$nmdb2="`rptrekapdetail_".$username."`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".`emp_id`=`tbempinfa`.`empid` where ".$nmdb2.".`emp_id`=`tbempinfa`.`empid`";
if (!empty($companyids)){$company=" and `tbempinfa`.`companyid`='$companyids'";}
if (strtolower($username)=="everyone"){$company=" and `tbempinfa`.`companyid` like '%%'";}

define("EW_REPORT_TABLE_VAR", "rptrekapdetail_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekapdetail_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekapdetail_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekapdetail_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekapdetail_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekapdetail_orderby", TRUE);


$grpreport=$_POST['grpreport'];
// Table level SQL
if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Details_Rekap_Slip_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Details_Rekap_Slip_' . date("dmY").'.doc');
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
  $var[$i]=str_replace("Datetl","Month",$var[$i]);
}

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

<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Employee Salary History (Details)</span></p>
  <p style="font-size:10px"><strong>Periode : <?php echo getMyCookies("yearfr");?></strong></p>
</div>

<?php 
  if (@$sExport == "") { 
?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="rptpaydetailsliparpt.php?export=excel&years_date=<?php echo $years_date;?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptpaydetailsliparpt.php?export=word&years_date=<?php echo $years_date;?>">Export to Word</a>
  <br /><br />
</div>
<?php
  }
?>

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

for ($z=0;$z<=$i;$z++){

  if($var[$z]!="pnarr"){

	if (@$sExport <> "") { 
	
?>
  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>
  <?php echo $var[$z]; ?>
  </td>
<?php } else { ?>
  <td class="ewTableHeader">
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
	  $query = "SELECT * FROM ".$nmdb.$innerjoin.$company." order by ".$nmdb2.".`department`, ".$nmdb2.".`title`, ".$nmdb2.".`emp_id`, `datetl` ASC";
	
	 $sql= sql_query($query);	  
	  while($r=sql_fetch_array($sql)){
		if($r[2] != $empid){
			$empid=$r[2];
			$colspan=$num - 2;
			echo "<tr bgcolor='#F3F3F3'><td colspan='$colspan' height='16'> </td></tr>";
		}
		
		$ncolor++;
				
		if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
		
		$query1="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
		$sql1=sql_query($query1);
		$dr=sql_fetch_array($sql1);
		if($dr){
			$vslry=$dr['viewsalary'];
		}else{
			$vslry="u";
		}
			
		$query1="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON `tbsecdenyviewa`.`grpdenyviewa` ";
		$query1.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[Emp_ID]' AND `tbsecusernamea`.`username` = ";
		$query1.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
		$sql1=sql_query($query1);
		$data1=sql_fetch_array($mysq1l);
		$num1=sql_num_rows($sql1);
		if(strtolower($vslry) == "c"){ 
		  if($num1 > 0){ 			  		
			  if(($data1['empid']==$r['Emp_ID']) && strtolower($username)<>"admin"){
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
		
		//echo $viewgroup."---".$username."---".$vslry;
		if (($vslry=='c' || strtolower($username)=="everyone") && $viewgroup=="c"){
			echo "<tr>";
			for ($z=0;$z<=$i;$z++)
			{
			  if($var[$z]!="pnarr"){
				if (substr($r['pnarr'], $z,1)=="-"){				
					$rcrd=floatval(decrypt($r[$z]));
					$rcrd="(".number_format($rcrd, 0, '.', ',').")";
					$align=" align='right'";
				}else if (substr($r['pnarr'], $z,1)=="+" || strtolower(substr($r['pnarr'], $z,1))=="t"){
					$rcrd=floatval(decrypt($r[$z]));
					$rcrd=number_format($rcrd, 0, '.', ',');
					$align=" align='right'";
				}else{				
					if(strtolower($var[$z])!="month"){
						$rcrd=$r[$z];
						$rcrds=@explode(",", $rcrd);
						if(!empty($rcrds[1])) $rcrd=$rcrds[1];
					}else{
						$y=substr($r[$z], 0, 4);
						$m=substr($r[$z], 5, 2);
						$d=substr($r[$z], 8, 2);
						
						$rcrd=ucfirst(date("F", mktime(0, 0, 0, $m, $d, $y)));
					}
					
					if(strtolower($var[$z])=="marital status"){
						$align=" align='center'";
					}else{
						$align=" align='left'";
					}
				}	
				
				echo "<td $sItemRowClass $align style='$border $color'> $rcrd</td>";				
			  }
			}
			echo "</tr>";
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
<br /><br />