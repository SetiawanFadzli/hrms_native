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
	
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

//buat dapetin company
$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
//============================

$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$datefr=getMyCookies('datefrpay');
$datetl=getMyCookies('datetlpay');

$username=getMyCookies("keico_username");
$nmdb="`rptrekap_".$username."`";
$nmdb2="`rptrekap_".$username."`";

$grpreport=$_POST['grpreport'];
define("EW_REPORT_TABLE_VAR", "rptrekap_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekap_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekap_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekap_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekap_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekap_orderby", TRUE);

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Rekap_Slip_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Rekap_Slip_' . date("dmY").'.doc');
}

$fn="mso-number-format:\#\,\#\#0";
$fs="mso-number-format:\@";

$arrCom=$_SESSION["arrCom"];
$arrComponent=$_SESSION["arrComponent"];
for($i=1; $i <= count($arrComponent); $i++){
  	$var[$i]=str_replace("_"," ",$arrCom[$i]);
  	$var[$i]=str_replace("-kr","[",$var[$i]);
  	$var[$i]=str_replace("kr-","]",$var[$i]);
  	$var[$i]=str_replace("-km",",",$var[$i]);
  	$var[$i]=str_replace("-pr","%",$var[$i]);
  	$var[$i]=str_replace("-or","/",$var[$i]);
}

$MONTHS=array(1 => "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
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
  <p><span class="organization">Recapitulation Salary</span></p>
  <p style="font-size:10px"><strong>Periode : <?php echo getMyCookies("periodepay");?></strong></p>
</div>

<?php 
  if (@$sExport == "") { 
?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
<!--payroll_report.php?menu=rptpayrekapsliparpt.php-->
  <a href="payroll_report.php?menu=rptpayrekapsliparpt.php&export=excel&years_date=<?php echo $years_date;?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="payroll_report.php?menu=rptpayrekapsliparpt.php&export=word&years_date=<?php echo $years_date;?>">Export to Word</a>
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
    ?>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 85px;">NIK</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 175px;">Nama</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 125px;">Department</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 125px;">Position</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 55px;">Marital</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 55px;">Type</td>
      <?php
        for($i=1; $i <= count($arrComponent); $i++){
			if($arrComponent[$i] != ""){
      ?>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 85px;" nowrap="nowrap"><?php echo $var[$i]; ?></td>
      <?php
			}
        }
      ?>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 85px;">Total Reimburse</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 85px;">Total Loan</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 85px;">Total Deduction</td>
      <td align="center" class="ewTableHeader" style="padding: 3px 5px; min-width: 85px;">Net Salary</td>
    </tr>
  </thead>
  <tbody>
    <?php	
	$output="";
	$ncolor=0;
	$username=getMyCookies("keico_username");
	
	$query="SELECT * FROM `rptrekap_" . $username . "` ORDER BY `Name`, `Datetl` ASC";
	$sql= sql_query($query);	  
	while($r=sql_fetch_array($sql)){
		$ncolor++;
		
		$output.="
	<tr>";
				
		if($ncolor % 2 == 0) $color="background:#f0f0f0;"; else $color="background:#ffffff;";
		
		list($a, $deptid)=explode(",", $r["Department"]);
		list($a, $positionid)=explode(",", $r["Position"]);
		
		if($sExport != "") $format=" $fs";
		
		if($r["ProcessPay"] == "sly") $type="Salary";
		elseif($r["ProcessPay"] == "bns") $type="Bonus";
		elseif($r["ProcessPay"] == "thr") $type="THR";
						
        $output.="
	  <td $sItemRowClass align=\"left\" style=\"$border $color padding: 3px 5px;{$format}\">" . $r["Emp_ID"] . "</td>
	  <td $sItemRowClass align=\"left\" style=\"$border $color padding: 3px 5px;{$format}\">" . $r["Name"] . "</td>
	  <td $sItemRowClass align=\"left\" style=\"$border $color padding: 3px 5px;{$format}\">" . $deptid . "</td>
	  <td $sItemRowClass align=\"left\" style=\"$border $color padding: 3px 5px;{$format}\">" . $positionid . "</td>
	  <td $sItemRowClass align=\"center\" style=\"$border $color padding: 3px 5px;{$format}\">" . $r["Marital_Status"] . "</td>
	  <td $sItemRowClass align=\"center\" style=\"$border $color padding: 3px 5px;{$format}\">" . $type . "</td>";
		
		$S="select * from `tbpayprocessa` where `empid`='".$r['Emp_ID']."' and `processpay`='thr' and `datetl`='2018-06-24'";
		// echo $S."<br/>";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		for($G=1;$G<=50;$G++){
			$arr_THR[$r['Emp_ID']][strtolower($D['desc'.$G])]=$D['amount'.$G];
		}
		$val_THR["PPH21_(-)"]="";
		$r["THR_(+)"]=$arr_THR[$r['Emp_ID']]["thr"];
		$val_THR["PPH21_(-)"]=floatval(decrypt($arr_THR[$r['Emp_ID']]["pph21"]));
		
		// echo $arrCom["THR_(+)"]."<br/>";
		if($sExport != "") $format=" $fn";
		
		for($i=1; $i <= count($arrCom); $i++){
			// echo "178 =>".$arrCom[$i]."<br/>";
			if($arrCom[$i] != ""){
				$value=floatval(decrypt($r[$arrCom[$i]]));
				if($arrCom[$i]=="PPH21_(-)"){
					$value+=$val_THR["PPH21_(-)"];
				}
				if($value < 0){
					if($sExport != ""){
						if(substr($r["pnarr"], $i + 8, 1) == "-") $value=number_format($value * (-1), 0, ".", ",");
						elseif(substr($r["pnarr"], $i + 8, 1) == "+") $value=number_format($value, 0, ".", ",");
					} else {
						if(substr($r["pnarr"], $i + 8, 1) == "-") $value=number_format($value * (-1), 0, ".", ",");
						elseif(substr($r["pnarr"], $i + 8, 1) == "+") $value="(" . number_format(($value * (-1)), 0, ".", ",") . ")";
					}
				} else if($value > 0) {
					if($sExport != ""){
						if(substr($r["pnarr"], $i + 8, 1) == "-") $value=$value * (-1);
						elseif(substr($r["pnarr"], $i + 8, 1) == "+") $value=number_format($value, 0, ".", ",");
					} else {
						if(substr($r["pnarr"], $i + 8, 1) == "+") $value=number_format($value, 0, ".", ",");
						elseif(substr($r["pnarr"], $i + 8, 1) == "-") $value="(" . number_format($value, 0, ".", ",") . ")";
					}
				}
				
			$output.="
		<td $sItemRowClass align=\"right\" style=\"$border $color padding: 3px 5px;{$format}\">" . $value . "</td>";
			}
		}
		// exit;
		
		$ttlR=floatval(decrypt($r["Total_Reimburse"]));
		$ttlL=floatval(decrypt($r["Total_Loan"]));
		$ttlD=floatval(decrypt($r["Total_Deduction"]));
		$NET=floatval(decrypt($r["Net_Salary"]));
		
		if($ttlR < 0){
			if($sExport != "") $ttlR=$ttlR * (-1); else	$ttlR="(" . number_format(($ttlR * (-1)), 0, ".", ",") . ")";
		} else if($ttlR > 0) {
			if($sExport != "") $ttlR=$ttlR * (-1); else $ttlR="(" . number_format($ttlR, 0, ".", ",") . ")";
		}
		
		if($ttlL < 0){
			if($sExport != "") $ttlL=$ttlL * (-1); else	$ttlL="(" . number_format(($ttlL * (-1)), 0, ".", ",") . ")";
		} else if($ttlL > 0) {
			if($sExport != "") $ttlL=$ttlL * (-1); else $ttlL="(" . number_format($ttlL, 0, ".", ",") . ")";
		}
		
		if($ttlD < 0){
			if($sExport != "") $ttlD=$ttlD * (-1); else	$ttlD="(" . number_format(($ttlD * (-1)), 0, ".", ",") . ")";
		} else if($ttlD > 0) {
			if($sExport != "") $ttlD=$ttlD * (-1); else $ttlD="(" .number_format( $ttlD, 0, ".", ",") . ")";
		}
		
		if($NET < 0){
			if($sExport != "") $NET=$NET; else $NET=number_format(0, 0, ".", ",");
		} else if($NET > 0) {
			if($sExport != "") $NET=$NET; else $NET=number_format($NET, 0, ".", ",");
		}
		
		$output.="
	  <td $sItemRowClass align=\"right\" style=\"$border $color padding: 3px 5px;{$format}\">" . $ttlR . "</td>
	  <td $sItemRowClass align=\"right\" style=\"$border $color padding: 3px 5px;{$format}\">" . $ttlL . "</td>
	  <td $sItemRowClass align=\"right\" style=\"$border $color padding: 3px 5px;{$format}\">" . $ttlD . "</td>
	  <td $sItemRowClass align=\"right\" style=\"$border $color padding: 3px 5px;{$format}\">" . $NET . "</td>
	</tr>";
	}
	
	echo $output;
    ?>
  </tbody>
</table>
</div>
</td>
</tr>
</table>
</div>
<br /><br />