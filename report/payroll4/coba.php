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
 include "function_file/function_CekAccess.php";




//buat dapetin company
$companyid=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
//============================


$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();

$sExport=$_GET['export'];
$datefr=getMyCookies('datefrpay');
$datetl=getMyCookies('datetlpay');
$comp=getMyCookies('company');
$div=getMyCookies('divisi');
$deptid=getMyCookies('deptidpay');
$typepayment=$_GET['type'];

if (empty($typepayment)){
$typepayment='All Payment';
}
//echo $typepayment;
if(!empty($deptid))$depart=explode(",",$deptid);
if(!empty($div))$divisi=explode(",",$div);
if(!empty($comp))$company=explode(",",$comp);

$username=getMyCookies("keico_username");

$nmdb="`hr_rpt`.`rptrekap_".$username."`";
$nmdb2="`rptrekap_".$username."`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".`emp_id`=`tbempinfa`.`empid` where ";

if (!empty($companyid)){$comp="`tbempinfa`.`companyid`='$companyid'";}
if (($username)=="everyone"){$comp=" and `tbempinfa`.`companyid` like '%%'";}

$Arrcompany=Cek_Access_ListComp("`tbtcompanya`.`companyname`",$username);
$Arrdivision=Cek_Access_ListDiv("`tbtdivisiona`.`divisionname`",$username);
$Arrdept=Cek_Access_ListDept("`tbtdepta`.`deptname`",$username);
if(!empty($Arrcompany))$Arrcompany=" ( ".$Arrcompany.") ";
if(!empty($Arrdivision))$Arrdivision="( ".$Arrdivision.") ";
if(!empty($Arrdept))$Arrdept=" ( ".$Arrdept." )";

$grpreport=$_POST['grpreport'];
define("EW_REPORT_TABLE_VAR", "rptrekap_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekap_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekap_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekap_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekap_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekap_orderby", TRUE);

// Table level SQL
$query = "SELECT * FROM ".$nmdb.$innerjoin.$comp." order by ".$nmdb2.".`department`, ".$nmdb2.".`title`, ".$nmdb2.".`emp_id` ASC";



$sql= sql_query($query);	
$row=sql_fetch_array($sql);
if ($row){
	$pnarr=$row['pnarr'];
}

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=Rekapitulasi_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=Rekapitulasi_' . date("dmY").'.doc');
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
  <p><span class="organization">Employee Salary Recapitulation</span></p>
  <p style="font-size:10px"><strong>Periode : </strong><?php echo $periode1 ." - ". $periode2;?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="<?php echo $uri;?>?menu=coba.php&export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="<?php echo $uri;?>?menu=coba.php&export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
	if (@$sExport <> "") { 
?>
  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:25px;font-weight:bold;text-align:center; <?php echo $border;?>' width="100">
  <?php echo "Category " ; ?>
  </td>
<?php } else { ?>
  <td class="ewTableHeader" style="<?php echo $border;?>">
    <table cellspacing="0" class="ewTableHeaderBtn">
    <tr>
      <td><?php echo  "Category "; ?></td>
    </tr>
    </table>
  </td>
<?php 	
  		}
$intNomor=1;
		 $type=$i-16;
		 //$var[$type]='cash';	

for ($z=9;$z<=$i-16;$z++){

	$intNomor++;
		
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
$intNomor++;
?>	
  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:25px;font-weight:bold;text-align:center; <?php echo $border;?>'>
  <?php echo'Type Payment'; ?>
  </td>
</tr>
  </thead>
  <tbody>
<?php	

if(!empty($comp)){
	$select_comp="select * from `hr_atts`.`tbtcompanya` where companyid='$company[0]'";
}else {
	$select_comp="select * from `hr_atts`.`tbtcompanya` where ".$Arrcompany;
}
$exec_comp=sql_query($select_comp);
$int_comp=0;
while($data_comp=sql_fetch_array($exec_comp)){
	$int_comp++;
	if($int_comp > 0){
		echo "<tr bgcolor='#999999' ><td colspan='$intNomor' bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Filter : $typepayment</strong></td></tr>";
		echo "<tr bgcolor='#999999' ><td colspan='$intNomor' bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Company : $data_comp[companyname]</strong></td></tr>";
		
	}
	$int_tt=$intNomor + 7;
	$Grand_Total=array();
	for($qr=9;$qr<=$int_tt;$qr++){
		$Grand_Total[$qr]=0;
	}
	$comp_code=$data_comp['companyid'].",".$data_comp['companyname'];
	if(!empty($div)){
		$select_div="select * from `hr_atts`.`tbtdivisiona` where `branchfrid`='$comp_code' and `divisionid`='$divisi[0]' ";
	}else {
		$select_div="select * from `hr_atts`.`tbtdivisiona` where ".$Arrdivision." AND  `branchfrid`='$comp_code'";
	}
	
	$int_div=0;
	$exec_div=sql_query($select_div);
	while($data_div=sql_fetch_array($exec_div)){
		
		$int_div++;
		if($int_div > 0){
			echo "<tr bgcolor='#00FFFF'><td colspan='$intNomor' bgcolor='#00FFFF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'>&nbsp;&nbsp;&nbsp; <strong>Division : $data_div[divisionname]</strong></td></tr>";
			
		}
		$int_tt1=$intNomor + 7;
		$Total_div=array();
		for($qd=9;$qd<=$int_tt1;$qd++){
			$Total_div[$qd]=0;
		}
		$div_code=$data_div['divisionid'].",".$data_div['divisionname'];
		if(!empty($deptid)){
			$select_dept="select * from `hr_atts`.`tbtdepta` where `branchfrid`='$div_code' and companyid='$comp_code' and deptid='$depart[0]'";
		}else {
			$select_dept="select * from `hr_atts`.`tbtdepta` where ".$Arrdept." AND `branchfrid`='$div_code' AND companyid='$comp_code'";
		}
		
		$int_dept=0;
		$exec_dept=sql_query($select_dept);
		while($data_dept=sql_fetch_array($exec_dept)){
			$int_dept++;
			$dept_code=$data_dept['deptid'].",".$data_dept['deptname'];
			$int_tt2=$intNomor + 7;
			echo "<tr>";
			echo "<td $sItemRowClass align='center' style='$border $color' ><strong>$data_dept[deptname]</strong></td>";
			
			for($m=9;$m<=$int_tt2;$m++){
				
				$field=$var[$m];
				$field=str_replace(" ","_",$field);
				
				$query_sum="select `".$field."`  as total from ".$nmdb." inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".Emp_id=`tbempinfa`.`empid` where tbempinfa.deptid='$dept_code'";
				
				//echo $query_sum."<br />";
				
				
			
				
				$ono_sum=sql_query($query_sum);
				$Total_dept=0;
				while($data_sum=sql_fetch_array($ono_sum)){
					
					$Total_dept+=floatval(decrypt($data_sum['total']));
					$Grand_Total[$m]+=floatval(decrypt($data_sum['total']));
					$Total_div[$m]+=floatval(decrypt($data_sum['total']));
				}
			echo "<td  align='center' style='$border $color'><strong>".number_format((double)$Total_dept, 0, '.', ',')."</strong></td>";	
			}
			
			echo "</tr>";
		}
		
		echo "<tr>";
		echo "<td $sItemRowClass align='center' style='$border $color'  bgcolor=\"#CCCCCC\"><strong>Total</strong></td>";
		for($j=9;$j<=count($Total_div)+8;$j++){
			echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#CCCCCC\"><strong>".number_format((double)$Total_div[$j], 0, '.', ',')."</strong></td>";
		}
		echo "</tr>";
	}
	
		echo "<tr>";
		echo "<td $sItemRowClass align='center' style='$border $color'  bgcolor=\"#999999\"><strong>Grand Total </strong></td>";
		for($j=9;$j<=count($Grand_Total)+8;$j++){
			echo "<td $sItemRowClass align='center' style='$border $color' bgcolor=\"#999999\"><b><strong>".number_format((double)$Grand_Total[$j], 0, '.', ',')."</strong></td>";
		}
		echo "</tr>";
}
  
	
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