<?php
session_start();
ob_start();

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

include "phprptinc/ewrcfg3.php";
include "phprptinc/ewmysql.php";
include "phprptinc/ewrfn3.php";
include "../function_file/function_cookies.php"; 

$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$years_date=$_GET['years_date'];

$username=getMyCookies("keico_username");
$nmdb="`hr_rpt`.`rptrekaploan_".$username."`";
 
define("EW_REPORT_TABLE_VAR", "rptrekaploan_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekaploan_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekaploan_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekaploan_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekaploan_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekaploan_orderby", TRUE);

// Table level SQL
$query = "SELECT * FROM " . $nmdb ."order by ".$nmdb.".deptid, ".$nmdb.".titleid, ".$nmdb.".empid ASC";
$mysql= @mysql_query($query);	
$row=@mysql_fetch_array($mysql);
if ($row){
	$pnarr=$row['pnarr'];
}

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Rekap_Loan_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Rekap_Loan_' . date("dmY").'.doc');
}

$qColumnNames = @mysql_query("SHOW COLUMNS FROM $nmdb");
$numColumns = mysql_num_rows($qColumnNames);
$num = 0;
$nmrc= 0;
while ($num < $numColumns)
{
  $colname = mysql_fetch_row($qColumnNames);
  $flds[$num]=$colname[0];
  $typecol=$colname[1];
  if ($typecol=="double" && $nmrc==0){$nmrc=$num;}
  $var[$num]=str_replace("_"," ",$colname[0]);
  $var[$num]=str_replace("dpnk","[",$var[$num]);
  $var[$num]=str_replace("blkngk","]",$var[$num]);
  $var[$num]=str_replace("comma",",",$var[$num]);
  $var[$num]=str_replace("prc","%",$var[$num]);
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

<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Employee Recapitulation Loan</span></p>
  <p style="font-size:10px"><strong>Periode : <?php echo $years_date;?></strong></p>
</div>

<?php 
  if (@$sExport == "") { 
?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="rptpayrekaploanarpt.php?export=excel&years_date=<?php echo $years_date;?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptpayrekaploanarpt.php?export=word&years_date=<?php echo $years_date;?>">Export to Word</a>
  <br /><br />
</div>
<?php
  }
?>

<table class="ewTable ewTableSeparate" cellspacing="0" style="padding-left:10px;padding-right:10px">
<thead>
<tr>
<?php 
	$border="border:1px solid #000;"; 
	
for ($z=0;$z<=$num-1;$z++){
	
  if (@$sExport <> "") { 
?>
  <td valign="bottom" class="ewTableHeader" style='background-color:#F4F4F4; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>
  <?php 
    $ttle=str_replace("id"," ID",$var[$z]); 
    $ttle=str_replace("sts"," Status",$ttle); 
    $ttle=str_replace("datefr","Date From",$ttle); 
    $ttle=str_replace("datetl","Date Until",$ttle); 
    $ttle=str_replace("pay"," Pay",$ttle); 
	$ttle=str_replace("loantype","Type Loan",$ttle); 
	$ttle=str_replace("payseq","Installment to",$ttle);
	$ttle=str_replace("pay_ttl","Pay Total",$ttle);
	$ttle=str_replace("_"," ",$ttle);
	echo ucfirst($ttle);
  ?>
  </td>
<?php } else { ?>
  <td class="ewTableHeader">
    <table cellspacing="0" class="ewTableHeaderBtn">
    <tr>
      <td>
      <?php 
        $ttle=str_replace("id"," ID",$var[$z]); 
        $ttle=str_replace("sts"," Status",$ttle); 
        $ttle=str_replace("datefr","Date From",$ttle); 
        $ttle=str_replace("datetl","Date Until",$ttle); 
    	$ttle=str_replace("datepay","Date Pay",$ttle); 
		$ttle=str_replace("loantype","Type Loan",$ttle); 
		$ttle=str_replace("payseq","Installment to",$ttle); 	
		$ttle=str_replace("pay_ttl","Pay Total",$ttle);	
		$ttle=str_replace("_"," ",$ttle);
	    echo ucfirst($ttle);
      ?>
      </td>
    </tr>
    </table>
  </td>
<?php 
  } 
}
?>
</tr>
  </thead>
  <tbody>
<?php 
$mysql=@mysql_query($query);	  
$process=0;
$nrecords=0;
$ncolor=0;
while($r=@mysql_fetch_array($mysql)){
  echo "<tr>";
  $d=substr($r['datetl'],8,2);
  $m=substr($r['datetl'],5,2);
  $y=substr($r['datetl'],0,4);
  for ($z=0;$z<=$num-1;$z++)
  {
	$fld=$flds[$z];
    $rcrd=$r[$fld];
	$ncolor++;
	if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
	
    if ($z >= $nmrc){			  
      $rcrd=number_format($rcrd, 0, '.', ',');
			  
      $align=" align='right'";
    }else{
      $align=" align='left'";
    }
			
    echo "<td $sItemRowClass $align style=\"$border $color\">".ewrpt_ViewValue($rcrd)."</td>";
  }
  
  echo "</tr>";
		
  $process++;
}
?>
  </tbody>
</table>