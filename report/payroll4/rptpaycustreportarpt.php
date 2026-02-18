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


$nmdb="`hr_rpt`.`rptcustrekap_".$username."`";
$nmdb2="`rptcustrekap_".$username."`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".`emp_id`=`tbempinfa`.`empid` where ".$nmdb2.".`emp_id`=`tbempinfa`.`empid`";

if (!empty($companyids)){$company=" and `tbempinfa`.`companyid`='$companyids'";}
if (strtolower($username)=="everyone"){$company=" and `tbempinfa`.`companyid` like '%%'";}
define("EW_REPORT_TABLE_VAR", "rptrekap_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekap_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekap_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekap_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekap_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekap_orderby", TRUE);

$grpreport=$_POST['grpreport'];

// Table level SQL
$query = "SELECT * FROM ".$nmdb.$innerjoin.$company."order by ".$nmdb2.".`status`, ".$nmdb2.".`name` ASC";	



$sql= sql_query($query);	
$row=sql_fetch_array($sql);
if ($row){
	//echo "Tes";
	$pnarr=$row['pnarr'];
	//echo $pnarr;
}

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=RekapCust_Slip_' . date("dmY") .'.xls');
}
if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=RekapCust_Slip_' . date("dmY").'.doc');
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
  <p><span class="organization">PERHITUNGAN PPH21</span></p>
  <p style="font-size:10px"><strong>Bulan : </strong><?php echo $periode1 ." - ". $periode2;?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="<?php echo $uri;?>?menu=rptpaycustreportarpt.php&export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="<?php echo $uri;?>?menu=rptpaycustreportarpt.php&export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
	$kolom[1]="No";
	$kolom[2]="Nama Pegawai Tetap";
	$kolom[3]="NPWP";
	$kolom[4]="Jabatan";
	$kolom[5]="P/L";
	$kolom[6]="Status";
	$kolom[7]="Status Marrital";
	//$kolom[7]="Status"
	$kolom[8]="Gaji";
	$kolom[9]="Jamsostek";
	$kolom[10]="Total Gaji";
	$kolom[11]="Pinjaman/Potongan";
	$kolom[12]="Total Bayar";
	$kolom[13]="PPH21";
	for ($z=1;$z<=count($kolom);$z++){		
			if (@$sExport <> "") { 
?>
  <td valign="bottom" class="ewTableHeader" style='background-color:#ACB5FD; height:25px;font-weight:bold;text-align:center; 
<?php echo $border;?>'>
<?php echo $kolom[$z]; ?>
  </td>
<?php } else { ?>
  <td class="ewTableHeader" style="<?php echo $border;?>">
    <table cellspacing="0" class="ewTableHeaderBtn">
    <tr>
      <td><?php  echo $kolom[$z]; ?></td>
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
	
	$totalGaji=0;
	$totalGaji1=0;
	$pinjaman=0;
	$totalbayar=0;
	$bayar1=0;
	$bayar2=0;
	$totalpph=0;
	
	
	$status="{null}";
	$nomor=0;	
	$query5 = "SELECT * FROM " .$nmdb.$innerjoin.$company." order by ".$nmdb2.".`status`, ".$nmdb2.".`name` ASC";
	
	
	
	$sql= sql_query($query5);
	
	
	
	while($r=sql_fetch_array($sql)){
		
		//echo "tes".$r["Emp_id"];exit; 
		if (($r["Emp_id"]<>"")&&($r["Name"]<>"")){
			//baca access denied salary
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			
			$sql1=sql_query($query);
			
			$dr=sql_fetch_array($sql1);
			if($dr){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}
						
			$query="SELECT * FROM `hr_sec`.`tbsecdenyviewa` INNER JOIN `hr_sec`.`tbsecusernamea` ON 
			`tbsecdenyviewa`.`grpdenyviewa` ";
			$query.="= `tbsecusernamea`.`grpdenyviewa` WHERE `tbsecdenyviewa`.`empid`='$r[Emp_id]' 
			AND `tbsecusernamea`.`username` = ";
			$query.="'$username' AND `tbsecusernamea`.`viewsalary`='c'";
			
			$sql1=sql_query($query);
			$data=sql_fetch_array($sql1);
			$num1=sql_num_rows($sql1);
			if(strtolower($vslry) == "c"){ 
			  if($num1 > 0){			
				  if(($data['empid']==$r['Emp_id']) && strtolower($username)<>"admin"){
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
				//if(($r["Status"]!=$status)){
					
				if ($nomor>0){
						
					}
					
					$totalGaji=0;
					$totalGaji1=0;
					$pinjaman=0;
					$totalbayar=0;
					$totalbayar1=0;
					$totalbayar2=0;
					$totalpph=0;
					
					//$nomor=0;				
					$status= $r["Status"];
					$colspan=$num-5;
					//echo "<tr bgcolor='#CCCCCC'><td colspan='$colspan' bgcolor='#CAE1FF' $sItemRowClass style='padding-left:10px; border:1px solid #000;'> <strong>Status : ".$status."</strong></td></tr>";
					$ncolor=0;
										
				//}//endif staus
				
				$nomor++;
				
				$ncolor++;				
				if($ncolor % 2 == 0) $color="background:#F9F9F9;"; else $color="background:#FFF;";
				$align=" align='left'";
				echo "<tr>";
				echo "<td $sItemRowClass $align style='$border $color'>$nomor</td>";	
				echo "<td $sItemRowClass $align style='$border $color'>$r[Name]</td>";
				echo "<td $sItemRowClass $align style='$border $color'>$r[NPWP]</td>";
				echo "<td $sItemRowClass $align style='$border $color'>$r[Position]</td>";
				//jk
				$jk="";
				$cari="select * from `hr_emp`.`tbemppersinfa` where empid='$r[Emp_id]'";
				
				$cep=sql_query($cari);
				$l=sql_fetch_array($cep);
				$jks=strtolower($l['genderid']);				
				if ($jks=="1,male"){
					$jk="L";
				}elseif ($jks=="2,female"){
					$jk="P";
				}
				
				echo "<td $sItemRowClass $align style='$border $color'>$jk</td>";
					echo "<td $sItemRowClass $align style='$border $color'>$status</td>";
				
				//list($code,$status)=explode(",",$r['Marital_Status']);
				
				switch (strtolower($r['Marital_Status'])){
					case "1,s0":$ms="TK/0";break;
					case "2,k0":$ms="K/0";break;
					case "3,k1":$ms="K/1";break;
					case "4,k2":$ms="K/2";break;
					case "5,k3":$ms="K/3";break;
					case "6,k4":$ms="K/4";break;
					case "7,k5":$ms="K/5";break;
				}
				echo "<td $sItemRowClass $align style='$border $color'>$ms</td>"; // urutan ke 6
				
				
				//kalau untuk karyawan yang daily/phl maka upah gak dipakai yang dipakai basic salary
				$cekuser="select * from `hr_emp`.`tbempinfa` where empid='$r[Emp_id]'";
				$sqlc=sql_query($cekuser);
				$dt=sql_fetch_array($sqlc);
				if (strtolower($dt['empcatid'])=="2,daily"){
					//baca ke tbpayprocessa untuk gajinya saja/upah
					$str1="SELECT * FROM `hr_pay`.`tbpayprocessa` where datefr='$date1' and empid='$r[Emp_id]'";
					$mys=sql_query($str1);
					$det=sql_fetch_array($mys);
					$g1=floatval(decrypt($det['amount1']));
					
					$str2="SELECT * FROM `hr_pay`.`tbpayprocessa` where datetl='$date2' and empid='$r[Emp_id]'";
					$mys=sql_query($str2);
					$det=sql_fetch_array($mys);
					$g2=floatval(decrypt($det['amount1']));
					
					
					
					$upah=floatval($g1+$g2);	
				}else{			
					$upah=floatval(decrypt($r['Upah']));		
				}
				
				if (@$sExport == ""){
					$rcrd=number_format((double)$upah, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$upah, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd</td>";	 //untuk tampilin total gaji C7
				//=======================untuk menghitung totsl gaji==	
				$totalGaji=$totalGaji+$upah;
				//=====================================================
				
				$rcrd=$r['jamsostek'];
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd </td>";	 // punya lembur  C8
				
				//total gaji lembur + upah
				$totgaji=pembulatan($upah+floatval(decrypt($r['Lembur'])));
				if (@$sExport == ""){
					$rcrd=number_format((double)$totgaji, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$totgaji, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd</td>";	//C9
				//=======================untuk menghitung total semua gaji==	
				$totalGaji1=$totalGaji1+$totgaji;
				//=====================================================
				
				$deduct=pembulatan(decrypt($r['Total_Deduction'])+decrypt($r['Potongan_Absen']));
				if (@$sExport == ""){
					$rcrd=number_format((double)$deduct, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$deduct, 0, '.', ',');
				}
			
				echo "<td $sItemRowClass $align style='$border $color'>(".$rcrd.")</td>";	//kolom c10 untuk pinjaman
				//=======================untuk menghitung total pinjaman==	
				$pinjaman=$pinjaman+$deduct;
				//=====================================================
				
				$totbayar=$totgaji-$deduct;
				if (@$sExport == ""){
					$rcrd=number_format((double)$totbayar, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$totbayar, 0, '.', ',');
				}
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd</td>";	//kolom c11
				//=======================untuk menghitung total total bayar==	
				$totalbayar=$totalbayar+$totbayar;
				//=====================================================				
			
				
				
			
			//endif transfer
			
				//pph21	
				$pph21=decrypt($r['PPH21']);
				$a=decrypt($r['PPH21']);
				$pph21=number_format((double)$pph21, 0, '.', ',');
				echo "<td $sItemRowClass $align style='$border $color'>$pph21</td>";	
				//=======================untuk menghitung total total bayar==	
				$totalpph=$totalpph+$a;
				//=====================================================								
				echo "</tr>";
			}//endif view salary	
		}
	  }
					if ($nomor>0){
					$totalgaji=number_format((double)$totalGaji, 0, '.', ',');	
					$totalGaji1=number_format((double)$totalGaji1, 0, '.', ',');	
					$pinjaman=number_format((double)$pinjaman, 0, '.', ',');	
					$totalbayar=number_format((double)$totalbayar, 0, '.', ',');	
					$totalbayar1=number_format((double)$totalbayar1, 0, '.', ',');	
					$totalbayar2=number_format((double)$totalbayar2, 0, '.', ',');	
					$totalpph=number_format((double)$totalpph, 0, '.', ',');	
	
					echo "<tr>";
						echo "<td $sItemRowClass $align style='$border $color'>Total</td>";
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'>$totalgaji</td>"; // total gaji
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'>$totalGaji1</td>";// total gaji
						echo "<td $sItemRowClass $align style='$border $color'>$pinjaman</td>";// pinajaman
						echo "<td $sItemRowClass $align style='$border $color'>$totalbayar</td>";// total bayar
						echo "<td $sItemRowClass $align style='$border $color'>$totalpph</td>";	//pph 21							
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