<?php
session_start();
ob_start();
	
$myurls=explode("/", $_SERVER["PHP_SELF"]);
$uris=explode("?", $myurls[count($myurls) - 1]);
$uri=$uris[0];

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0

include "report/phprptinc/ewrcfg3.php";
include "report/phprptinc/ewmysql.php";
include "report/phprptinc/ewrfn3.php";
require ("function_file/function_crypt.php");
include "function_file/function_cookies.php";

$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$username=getMyCookies("keico_username");

$arrdata = $_SESSION['arrdata'];
$arrdataskill=$_SESSION["arrdataskill"];
$arrdatahealth=$_SESSION["arrdatahealth"];
$arrdatacertific=$_SESSION["arrdatacertific"];
$arrdataeducat=$_SESSION["arrdataeducat"];
$arrdatalang=$_SESSION["arrdatalang"];
$arrdataexperien=$_SESSION["arrdataexperien"];
$arrdatanilai=$_SESSION["arrdatanilai"];
$titleid=$_SESSION["titleid"];

define("EW_REPORT_TABLE_VAR", "rptrctgrade_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrctgrade_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrctgrade_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrctgrade_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrctgrade_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrctgrade_orderby", TRUE);

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=rptrctgrade_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=rptrctgrade_' . date("dmY").'.doc');
}
?>

<link href="report/phprptcss/makerphp.css" type="text/css" media="screen" rel="stylesheet" />
<?php echo $grabber; ?>

<script language="javascript">
$(function()
    {
		for (int=1;int<=1000;int++){
	        $('#link_content'+int).colorbox({opacity:0.3});
		}
	 });

</script>

<div style="padding-left:10px;padding-right:10px;">
  <p><span class="organization">Applicant Gradding</span></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="<?php echo $uri; ?>?menu=rptrctgraderpt.php&export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="<?php echo $uri; ?>?menu=rptrctgraderpt.php&export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
	if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Grade</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Grade</td>
            </tr>
            </table>
	    </td>
	<?php 
    }

	if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Value</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Value</td>
            </tr>
            </table>
	    </td>
	<?php 
    }	
	
	 if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Recruit ID</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Recruit ID</td>
            </tr>
            </table>
	    </td>
	<?php 
    }	
	
    if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Applicant Name</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Applicant Name</td>
            </tr>
            </table>
	    </td>
	<?php 
    }	
	
	 if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Position</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Position</td>
            </tr>
            </table>
	    </td>
	<?php 
    }
	
	 if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Education</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Education</td>
            </tr>
            </table>
	    </td>
	<?php 
    }
	
	if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Skill & Knowledge</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Skill & Knowledge</td>
            </tr>
            </table>
	    </td>
	<?php 
    }
	
	
	if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Exprerience</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Experience</td>
            </tr>
            </table>
	    </td>
	<?php 
    }
	
	if (@$sExport <> "") {?>
	  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:20px;font-weight:bold;text-align:center; <?php echo $border;?>'>Language</td>
	<?php } else { ?>
  		<td class="ewTableHeader">
            <table cellspacing="0" class="ewTableHeaderBtn">
            <tr>
                  <td>Language</td>
            </tr>
            </table>
	    </td>
	<?php 
    }
	
	?>
</tr>
  </thead>
  <tbody>
<?php	
	$nomor=0;	
	$ncolor=0;
	$grade[1]=0;
	if(!empty($arrdatanilai))$maxval=max($arrdatanilai); // jika nilai $arrdatanilai kosong hasiil error jadi di buat pengecekan dulu dengan if not empty

	for ($intp=1;$intp<=count($arrdata);$intp++){
		$grade[$intp]=($arrdatanilai[$intp]=="0"?"0":$arrdatanilai[$intp]);	
		$query="SELECT * FROM `tbrctpersinfa` where `empid`='$arrdata[$intp]'";
		$mys=sql_query($query);
		$rr=sql_fetch_array($mys);				
		$rctpid[$intp]=$arrdata[$intp];
		$rctname[$intp]=$rr['firstname']." ".$rr['midname']." ".$rr['lastname'];
		$pos=explode(",",$rr['positionid']);
		$rctpos[$intp]=$pos[1];
		$rctsal[$intp]=($rr['salary']);
		
		//cari education
		$eduid[$intp]="";
		$query="Select * from `tbrcteducationa` where `empid`='$rctpid[$intp]'";
		$mys=sql_query($query);
		while($rr=sql_fetch_array($mys)){
			$edu=explode(",",$rr['eduid']);
			$eduid[$intp].=$edu[0].",";	
		}
		
		//baca skill
		$skill[$intp]="";
		$query="Select * from `tbrctskillsa` where `empid`='$rctpid[$intp]'";
		$mys=sql_query($query);
		while($rr=sql_fetch_array($mys)){
			$skil=explode(",",$rr['skills']);
			$skill[$intp].=$skil[1].",";	
		}
		
		//baca experience
		$expr[$intp]="";
		$query="Select * from `tbrctexprhista` where `empid`='$rctpid[$intp]'";
		$mys=sql_query($query);
		while($rr=sql_fetch_array($mys)){
			$expr[$intp].=$rr['descr'];
		}
		
		//baca language
		$lang[$intp]="";
		$query="Select * from `tbrctlanguagea` where `empid`='$rctpid[$intp]'";
		$mys=sql_query($query);
		while($rr=sql_fetch_array($mys)){
			$lg=explode(",",$rr['langid']);
			$lang[$intp].=$lg[1].",";	
		}
		
		$arrgrade[$intp]=$grade[$intp]."=>".$rctpid[$intp];
		$arrgradedata[$intp]=$grade[$intp]."=>".$rctpid[$intp]."=>".$rctname[$intp]."=>".$rctpos[$intp]."=>".$rctsal[$intp]."=>".$eduid[$intp]."=>".$skill[$intp]."=>".$expr[$intp]."=>".$lang[$intp];
	}
	
	//var_dump($arrgrade);
	if(!empty($arrgrade)){
		ksort($arrgrade);
		foreach ($arrgrade as $key => $val) {
			//echo $key."===".$val."<br>";
			$fnd=array_search($val,$arrgrade);
			if ($fnd){
				$nomor++;
				$ncolor++;	
				if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;"; 
				$align=" align='left'";
				echo "<tr>";
				echo "<td $sItemRowClass $align style='$border $color'>$nomor</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$grade[$fnd]</td>";	
				echo "<td $sItemRowClass $align style='$border $color'><a href ='../tbrctpersinfa.php?id_emp=$rctpid[$fnd]' id='link_content$nomor'>$rctpid[$fnd]</a></td>";							
				echo "<td $sItemRowClass $align style='$border $color'>$rctname[$fnd]</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$rctpos[$fnd]</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$eduid[$fnd]</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$skill[$fnd]</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$expr[$fnd]</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$lang[$fnd]</td>";	
				echo "</tr>";			
			}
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

<?php
	echo "<h4 style=\"padding-left: 10px;\"> Information </h4>";
	//$title = explode(",",$titleid);
//tampilkan informasi point
	$sqlquery="SELECT count(*) as total FROM `tbttitlea_skill` WHERE `titleid`='$titleid[0]' ";
	$rr=sql_query($sqlquery);
	$mm=sql_fetch_array($rr);
	if ($mm['total']>0){
		$titleid=explode(",",$titleid);
		$sqlquery="SELECT * FROM `tbttitlea_skill` WHERE `titleid`='$titleid[0]' ";
		$Rquery=sql_query($sqlquery);
		echo "<ul style=\"padding-left: 10px;\">Skill and Knowledge";
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){						
				echo "<li> ".$data['skill']."==>".$data['point']."</li>";
			}
		}
		echo "</ul></br>";
	}
	
	$sqlquery="SELECT count(*) as total FROM `tbttitlea_healthy` WHERE `titleid`='$titleid[0]' ";
	$rr=sql_query($sqlquery);
	$mm=sql_fetch_array($rr);
	if ($mm['total']>0){
		echo "<ul style=\"padding-left: 10px;\">Health";
		$sqlquery="SELECT * FROM `tbttitlea_healthy` WHERE `titleid`='$titleid[0]' ";
		$Rquery=sql_query($sqlquery);
		$row3=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				echo "<li> ".$data['Healthy']."==>".$data['point']."</li>";
			}
		}
		echo "</ul></br>";
	}	
	
	$sqlquery="SELECT count(*) as total FROM `tbttitlea_certific` WHERE `titleid`='$titleid[0]' ";
	$rr=sql_query($sqlquery);
	$mm=sql_fetch_array($rr);
	if ($mm['total']>0){
		echo "<ul style=\"padding-left: 10px;\">Certificat";
		$sqlquery="SELECT * FROM `tbttitlea_certific` WHERE `titleid`='$titleid[0]' ";
		$Rquery=sql_query($sqlquery);
		$row4=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				echo "<li> ".$data['certific']."==>".$data['point']."</li>";
			}
		}
		echo "</ul></br>";
	}
	
	$sqlquery="SELECT count(*) as total FROM `tbttitlea_educat` WHERE `titleid`='$titleid[0]' ";
	$rr=sql_query($sqlquery);
	$mm=sql_fetch_array($rr);
	if ($mm['total']>0){
		echo "<ul style=\"padding-left: 10px;\">Education";
		$sqlquery="SELECT * FROM `tbttitlea_educat` WHERE `titleid`='$titleid[0]' ";
		$Rquery=sql_query($sqlquery);
		$row5=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				echo "<li> ".$data['educat']."==>".$data['point']."</li>";
			}
		}
		echo "</ul></br>";
	}
	
	$sqlquery="SELECT count(*) as total FROM `tbttitlea_lang` WHERE `titleid`='$titleid[0]' ";
	$rr=sql_query($sqlquery);
	$mm=sql_fetch_array($rr);
	if ($mm['total']>0){		
		echo "<ul>Language";
		$sqlquery="SELECT * FROM `tbttitlea_lang` WHERE `titleid`='$titleid[0]' ";
		$Rquery=sql_query($sqlquery);
		$row6=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				echo "<li> ".$data['language']."==>".$data['point']."</li>";
			}
		}
		echo "</ul></br>";
	}
	
	$sqlquery="SELECT count(*) as total FROM `tbttitlea_experien` WHERE `titleid`='$titleid[0]' ";
	$rr=sql_query($sqlquery);
	$mm=sql_fetch_array($rr);
	if ($mm['total']>0){		
		echo "<ul style=\"padding-left: 10px;\">Experience";
		$sqlquery="SELECT * FROM `tbttitlea_experien` WHERE `titleid`='$titleid[0]' ";
		$Rquery=sql_query($sqlquery);
		$row7=0;
		while($data=sql_fetch_array($Rquery)){
			if ($titleid<>''){
				echo "<li> ".$data['experien']."==>".$data['point']."</li>";
			}
		}
		echo "</ul></br>";
	}
?>
</div>
<br /><br />