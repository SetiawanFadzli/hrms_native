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
require ("../function_file/function_crypt.php");
include "../function_file/function_cookies.php";
include "../function_file/function_Pembulatan.php";

$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$datefr=getMyCookies('datefrpay');
$datetl=getMyCookies('datetlpay');

$username=getMyCookies("keico_username");
$nmdb="`hr_rpt`.`rptlabour_".$username."`";
 
define("EW_REPORT_TABLE_VAR", "rptlabour_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptlabour_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptlabour_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptlabour_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptlabour_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptlabour_orderby", TRUE);

// Table level SQL
$query = "SELECT * FROM " . $nmdb ."order by ".$nmdb.".`department`, ".$nmdb.".`name` ASC";	
$mysql= @mysql_query($query);	
$row=@mysql_fetch_array($mysql);
if ($row){
	$pnarr=$row['pnarr'];
}

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Rekap_Labour_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Rekap_Labour_' . date("dmY").'.doc');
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
  <p><span class="organization">REKAPITULASI UPAH KARYAWAN BULAN <?php echo $nmmonth2." ".$y1; ?></span></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="rptpaylabourarpt.php?export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="rptpaylabourarpt.php?export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
	for ($z=1;$z<=$num-1;$z++){
		$temp="";
		switch (strtolower($var[$z])){
			case "upah":$temp=$z;break;
			case "department":$temp=$z;break;
			case "code_labour":$temp=$z;break;
			case "lembur":$temp=$z;break;
			case "potongan":$temp=$z;break;
			case "net salary":$temp=$z;break;
		}
		if ($z==$temp){
			if (@$sExport <> "") { 
?>
  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:25px;font-weight:bold;text-align:center; 
<?php echo $border;?>'>
<?php echo $var[$z]; ?>
  </td>
<?php } else { ?>
  <td class="ewTableHeader" style="<?php echo $border;?>">
    <table cellspacing="0" class="ewTableHeaderBtn">
    <tr>
      <td><?php  echo $var[$z]; ?></td>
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
	$status="{null}";
	
	$nomor=0;
	$intkk=0;
	$intd=0;
	//status karyawan
	$query="select distinct(status) from ". $nmdb ."";
	$mysql= @mysql_query($query);	  
	while ($data=@mysql_fetch_array($mysql)){
		$intkk++;
		$arrstatus[$intkk]=$data['status'];
	}
	//dapatkan department
	$query="select distinct(department) from ". $nmdb ."";
	$mysql= @mysql_query($query);	  
	while ($data=@mysql_fetch_array($mysql)){
		$intd++;
		$arrdept[$intd]=$data['department'];
	}
	

	//dapatkan code_labour
	for ($intl=1;$intl<=count($arrdept);$intl++){
		$intd=0;
		$query = "SELECT  * FROM `hr_atts`.`tbtcodea` where branchfrid='$arrdept[$intl]'";
		$mysql= @mysql_query($query);	  
		$numcode[$arrdept[$intl]]=@mysql_num_rows($mysql);		
		while ($data=@mysql_fetch_array($mysql)){
			$intd++;
			$arrcodelabour[$arrdept[$intl]][$intd]=$data['code'].",".$data['name_code'];
		}
	}	
	
	$totalnet=0;
	$totaltransfer=0;
	$totalcash=0;
	$totalny=0;
	for ($intl=1;$intl<=count($arrstatus);$intl++){
		for ($intx=1;$intx<=count($arrdept);$intx++){
			for ($inty=1;$inty<=$numcode[$arrdept[$intx]];$inty++){
				$query = "SELECT  * FROM " . $nmdb ." where department='$arrdept[$intx]' and status='$arrstatus[$intl]' 
				and code_labour='".$arrcodelabour[$arrdept[$intx]][$inty]."'";
				$mysql= @mysql_query($query);	  
				while($data=@mysql_fetch_array($mysql)){
					$upah[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['Upah']);
					$lembur[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['Lembur']);
					$potongan[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['Potongan']);
					$potabsen[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['Potongan_Absen']);
					$jht2persen[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['JHT_-kr2-prkr-']);
					$netsalary[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['Net_Salary']);
					$totdeduct[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]+=decrypt($data['Potongan_Absen'])+decrypt($data['Potongan'])+decrypt($data['JHT_-kr2-prkr-']);
					
					$totalnet+=decrypt($data['Net_Salary']);
					
					//baca transfer atau tidak
					if (strtolower($data['type_payment'])=="1,cash"){
						$totalcash+=decrypt($data['Net_Salary']);
					}else if (strtolower($data['type_payment'])=="2,transfer"){
						$totaltransfer+=decrypt($data['Net_Salary']);
					}else{
						$totalny+=decrypt($data['Net_Salary']);
					}
					
				}
			}
		}
	}
	
	
	$ncolor=0;
	for ($intl=1;$intl<=count($arrstatus);$intl++){	
		echo "<tr bgcolor='#CCCCCC'><td colspan=5 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <font color='#FF0000'><strong>$arrstatus[$intl]</strong></font></td></tr>";
			$ncolor=0;
		for ($intx=1;$intx<=count($arrdept);$intx++){
			echo "<tr bgcolor='#CCCCCC'><td colspan=5 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>$arrdept[$intx]</strong></td></tr>";
			$ncolor=0;
			for ($inty=1;$inty<=$numcode[$arrdept[$intx]];$inty++){				
				$ncolor++;			
				if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
			
				echo "<tr>";
				list($code,$nama)=explode(",",$arrcodelabour[$arrdept[$intx]][$inty]);
				echo "<td $sItemRowClass $align style='$border $color'>".$nama."</td>";
				echo "<td $sItemRowClass $align style='$border $color'>Rp ".number_format(pembulatan($upah[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]),'0','.',',')."</td>";
				echo "<td $sItemRowClass $align style='$border $color'>Rp".number_format(pembulatan($lembur[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]),'0','.',',')." </td>";
				echo "<td $sItemRowClass $align style='$border $color'>Rp".number_format(pembulatan($totdeduct[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]),'0','.',',')." </td>";
				echo "<td $sItemRowClass $align style='$border $color'> Rp".number_format(pembulatan($netsalary[$arrstatus[$intl]][$arrdept[$intx]][$arrcodelabour[$arrdept[$intx]][$inty]]),'0','.',',')." </td>";
				echo "</tr>";				
				
				
				echo "</tr>";
				echo "</tr>";
			}//end for inty
		}//end for intx
	}//end for intl
	echo "<tr bgcolor='#CCCCCC'><td align='center' colspan=4 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Total</strong></td>";

				echo "<td $sItemRowClass $align style='$border $color'>Rp".number_format(pembulatan($totalnet),'0','.',',')."</td>";
	
	echo "</tr>";
	
	echo "<tr bgcolor='#CCCCCC'><td colspan=5 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Pembayaran</strong></td>";
	echo "</tr>";
		
	if ($totaltransfer<>0){
		echo "<tr bgcolor='#CCCCCC'><td align='center' colspan=4 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Transfer</strong></td>";
		echo "<td $sItemRowClass $align style='$border $color'>Rp".number_format(pembulatan($totaltransfer),'0','.',',')."</td>";	
		echo "</tr>";
	}
	
	if ($totalcash<>0){
		echo "<tr bgcolor='#CCCCCC'><td align='center' colspan=4 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Cash</strong></td>";
		echo "<td $sItemRowClass $align style='$border $color'>Rp".number_format(pembulatan($totalcash),'0','.',',')."</td>";	
		echo "</tr>";
	}
	
	if ($totalny<>0){
		echo "<tr bgcolor='#CCCCCC'><td align='center' colspan=4 bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Lainnya</strong></td>";
		echo "<td $sItemRowClass $align style='$border $color'>Rp".number_format(pembulatan($totalny),'0','.',',')."</td>";	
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
<br /><br />