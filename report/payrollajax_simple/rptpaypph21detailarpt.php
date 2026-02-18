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
	
	//============================
$starttime = ewrpt_microtime();
$conn = ewrpt_Connect();
$sExport=$_GET['export'];
$datefr=getMyCookies('datefrpay');
$datetl=getMyCookies('datetlpay');
$date1=getMyCookies('date1');
$date2=getMyCookies('date2');
$grpreport=$_POST['grpreport'];


$username=getMyCookies("keico_username");
$nmdb="`hr_rpt`.`rptpaypph21detaila_".$username."`";
$nmdb2="`rptpaypph21detaila_".$username."`";
$innerjoin=" inner join `hr_emp`.`tbempinfa` on ".$nmdb2.".`emp_id`=`tbempinfa`.`empid` where ".$nmdb2.".`emp_id`=`tbempinfa`.`empid`";

if (!empty($companyids)){$company=" and `tbempinfa`.`companyid`='$companyids'";}
if (strtolower($username)=="everyone"){$company=" and `tbempinfa`.`companyid` like '%%'";}
define("EW_REPORT_TABLE_VAR", "rptrekap_".$username, TRUE);
define("EW_REPORT_TABLE_SESSION_GROUP_PER_PAGE", "rptrekap_grpperpage", TRUE);
define("EW_REPORT_TABLE_SESSION_START_GROUP", "rptrekap_start", TRUE);
define("EW_REPORT_TABLE_SESSION_SEARCH", "rptrekap_search", TRUE);
define("EW_REPORT_TABLE_SESSION_CHILD_USER_ID", "rptrekap_childuserid", TRUE);
define("EW_REPORT_TABLE_SESSION_ORDER_BY", "rptrekap_orderby", TRUE);

// Table level SQL
$query = "SELECT * FROM " .$nmdb.$innerjoin.$company."order by ".$nmdb2.".`status`, ".$nmdb2.".`name` ASC";

$sql= sql_query($query);	
$row=sql_fetch_array($sql);
if ($row){
	$pnarr=$row['pnarr'];
}

if ($sExport == "excel"){
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment; filename=RekapPPH21detail_' . date("dmY") .'.xls');
}if ($sExport == "word"){
  header('Content-Type: application/vnd.ms-word');
  header('Content-Disposition: attachment; filename=RekapPPH21detail_' . date("dmY").'.doc');
}

$qColumnNames = sql_query("select * FROM $nmdb");
$numColumns = sql_num_fields($qColumnNames,$i);
$num = 0;
$nmrc= 0;
for($i=0;$i<=$numColumns;$i++){
  $colname = sql_field_name($qColumnNames);
  $flds[$i]=$colname;
  //$typecol=$colname[1];
  $var[$i]=str_replace("_"," ",$colname[0]);
  $var[$i]=str_replace("-kr","[",$var[$i]);
  $var[$i]=str_replace("kr-","]",$var[$i]);
  $var[$i]=str_replace("-km",",",$var[$i]);
  $var[$i]=str_replace("-pr","%",$var[$i]);
  $var[$i]=str_replace("-or","/",$var[$i]);
  //$num++;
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
  <p><span class="organization">Employee PPH21 Detail</span></p>
  <p><span class="organization">PERHITUNGAN PPH21</span></p>
  <p style="font-size:10px"><strong>Bulan : </strong><?php echo $periode1 ." - ". $periode2;?></p>
</div>
<?php if (@$sExport == "") { ?>
<div style="padding-left:10px;padding-right:10px;">
  <br />
  <a href="<?php echo $uri;?>?menu=rptpaypph21detailarpt.php&export=excel&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Excel</a>&nbsp;&nbsp;
  <a href="<?php echo $uri;?>?menu=rptpaypph21detailarpt.php&export=word&<?php echo "datefr=$datefr&datetl=$datetl";?>">Export to Word</a>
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
	$kolom[8]="Gaji";
	$kolom[9]="Lembur";
	$kolom[10]="Tunjangan Jamsostek";
	$kolom[11]="Pinjaman/Potongan";	
	$kolom[12]="Total Gaji";	
	$kolom[13]="Penghasilan Setahun+THR";
	$kolom[14]="Penghasilan Setahun Normal";
	$kolom[15]="B.Jabatan Normal+THR";
	$kolom[16]="B.Jabatan Normal";
	$kolom[17]="PTKP NETTO";
	$kolom[18]="PKP Normal+THR";
	$kolom[19]="PKP Normal";
	$kolom[20]="PPH Utang(Normal+THR)";
	$kolom[21]="PPH Utang Normal";
	$kolom[22]="PPH21 Perbulan";
	$kolom[23]="Non NPWP";
	$kolom[24]="Total PPH";
	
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
	$totalgaji=0;
	$totaltunjanganjamsostek=0;
	$totaltotalpinjaman=0;
	$totalsemuagaji=0;
	$totalhasilsetahun=0;
	$totalhasilsetahunnormal=0;
	$totalbiayajabatan=0;
	$totalbiayajabatannormal=0;
	$totalptkp=0;
	$totalpkp=0;
	$totalpkpnormal=0;
	$totalpphutang=0;
	$totalpphutangnormal=0;
	$totalpphsebulan=0;
	$totalnpwp=0;
	$totalpphsemua=0;
	
	
		
	  
	$status="{null}";
	$nomor=0;	
	$query = "SELECT * FROM " .$nmdb.$innerjoin.$company." order by ".$nmdb2.".`status`, ".$nmdb2.".`name` ASC";
	$sql= sql_query($query);	
	while($r=sql_fetch_array($sql)){
		if (($r["Emp_id"]<>"")&&($r["Name"]<>"")){
			//baca eccess denied salary
			$query="select * from `hr_sec`.`tbsecusernamea` where `username`='$username'";
			$sql1=sql_query($query);
			$dr=sql_fetch_array($sql1);
			if($dr){
				$vslry=$dr['viewsalary'];
			}else{
				$vslry="u";
			}
			$status=$r['Status'];
						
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
			//echo $username;
			if (($vslry=='c' || strtolower($username=='everyone')) && $viewgroup=="c"){
				
				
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
				
				switch (strtolower($r['Marital_Status'])){
					case "1,s0":$ms="TK/0";break;
					case "2,k0":$ms="K/0";break;
					case "3,k1":$ms="K/1";break;
					case "4,k2":$ms="K/2";break;
					case "5,k3":$ms="K/3";break;
					case "6,tk1":$ms="TK/1";break;
					case "7,tk2":$ms="TK/2";break;
					case "8,tk3":$ms="TK/3";break;
				}
				echo "<td $sItemRowClass $align style='$border $color'>$status</td>";
				echo "<td $sItemRowClass $align style='$border $color'>$ms</td>";
				
			
				//kalau untuk karyawan yang daily/phl maka upah gak dipakai yang dipakai basic salary
				$cekuser="select * from `hr_emp`.`tbempinfa` where empid='$r[Emp_id]'";
				$sqlc=sql_query($cekuser);
				$dt=sql_fetch_array($sqlc);
				if (strtolower($dt['empcatid'])=="2,daily"){
					//baca ke tbpayprocessa untuk gajinya saja/upah
					$str1="SELECT * FROM `hr_pay`.`tbpayprocessa` where datefr='$date1' and empid='$r[Emp_id]'";
					$mys=sql_query($str1);
					$det=sql_fetch_array($mys);
					$g1=decrypt($det['amount1']);
					
					$str2="SELECT * FROM `hr_pay`.`tbpayprocessa` where datetl='$date2' and empid='$r[Emp_id]'";
					$mys=sql_query($str2);
					$det=sql_fetch_array($mys);
					$g2=decrypt($det['amount1']);
					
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
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd</td>";		
				//=======================untuk menghitung totsl gaji==	
				$totalgaji=$totalgaji+$upah;
				//=====================================================
				
				//show lembur
				$lembur=pembulatan(floatval(decrypt($r['Lembur'])));		
				if (@$sExport == ""){
					$rcrd=number_format((double)$lembur, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$lembur, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd</td>";	//buat lembur
				
				//tunjangan jamsosotek
				echo "<td $sItemRowClass $align style='$border $color'></td>";
				//=======================untuk menghitung totsl gaji==	
				$totaltunjanganjamsostek=$totaltunjanganjamsostek+$jamsostek;
				//=====================================================
				
				//pinjaman/potongan
				$deduct=pembulatan(decrypt($r['Potongan'])+decrypt($r['Potongan_Absen']));
				if (@$sExport == ""){
					$rcrd=number_format((double)$deduct, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$deduct, 0, '.', ',');
				}
				echo "<td $sItemRowClass $align style='$border $color'>(".$rcrd.")</td>";	 //potongan pinjaman
				//=======================untuk menghitung totsl pinjaman==	
				$totalpinjaman=$totalpinjaman+$deduct;
				//=====================================================
							
				//total gaji lembur + upah
				$totgaji=pembulatan($upah+floatval(decrypt($r['Lembur'])));
				if (@$sExport == ""){
					$rcrd=number_format((double)$totgaji, 2, '.', ',');
				}else{
					$rcrd=number_format((double)$totgaji, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$rcrd</td>";	 //total gaji
				//=======================untuk menghitung totsl gaji==	
				$totalsemuagaji=$totalsemuagaji+$totgaji;
				//=====================================================
				
				//penghasilan setahun +THR
				$netoyearthr=(($upah * 12)+ ($lembur*12))+decrypt($r['THR']);
				if (@$sExport == ""){
					$netoyearthr1=number_format((double)$netoyearthr, 2, '.', ',');
				}else{
					$netoyearthr1=number_format((double)$netoyearthr, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$netoyearthr1</td>";
				//=======================untuk menghitung penghasilan setahun==	
				$totalhasilsetahun=$totalhasilsetahun+$netoyearthr;
				//=====================================================				
				
				
				//Penghasilan setahun Normal
				$netoyear=($upah * 12)+ ($lembur*12);
				if (@$sExport == ""){
					$netoyear1=number_format((double)$netoyear, 2, '.', ',');
				}else{
					$netoyear1=number_format((double)$netoyear, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$netoyear1</td>";				
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalhasilsetahunnormal=$totalhasilsetahunnormal+$netoyear;
				//=====================================================		
				
				//B. Jabatan Normal + THR
				$bjabatanthr=(decrypt($r['TJab_Nml'])*12)+decrypt($r['TJab-THR']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalbiayajabatan=$totalbiayajabatan+$bjabatanthr;
				//=====================================================	
				if (@$sExport == ""){
					$bjabatanthr=number_format((double)$bjabatanthr, 2, '.', ',');
				}else{
					$bjabatanthr=number_format((double)$bjabatanthr, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$bjabatanthr</td>";
	
				
				//B. Jabatan Normal 
				$bjabatan=decrypt($r['TJab_Nml'])*12;//($netoyear * 0.05)<6000000?($netoyear * 0.05):6000000;
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalbiayajabatannormal=$totalbiayajabatannormal+$bjabatan;
				//=====================================================	
				if (@$sExport == ""){
					$bjabatan=number_format((double)$bjabatan, 2, '.', ',');
				}else{
					$bjabatan=number_format((double)$bjabatan, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$bjabatan</td>";

				
				//PTKP NETTO
				$ptkp=decrypt($r['PTKP']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalptkp=$totalptkp+$ptkp;
				//=====================================================	
				if (@$sExport == ""){
					$ptkp=number_format((double)$ptkp, 2, '.', ',');
				}else{
					$ptkp=number_format((double)$ptkp, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$ptkp</td>";	

				
				//PKP Normal +THR
				$pkpthr=decrypt($r['PKP-THR']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalpkp=$totalpkp+$pkpthr;
				//=====================================================	
				if (@$sExport == ""){
					$pkpthr=number_format((double)$pkpthr, 2, '.', ',');
				}else{
					$pkpthr=number_format((double)$pkpthr, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$pkpthr</td>";

				
				//PKP Normal				
				$pkp=decrypt($r['PKP_Nml']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalpkpnormal=$totalpkpnormal+$pkp;
				//=====================================================	
				if (@$sExport == ""){
					$pkp=number_format((double)$pkp, 2, '.', ',');
				}else{
					$pkp=number_format((double)$pkp, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$pkp</td>";	

				
				//PPH Utang Normal + THR
				$pphthr=decrypt($r['PPH-THR']);
				echo "<td $sItemRowClass $align style='$border $color'>$pphthr</td>";
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalpphutang=$totalpphutang+$pphthr;
				//=====================================================	
				if (@$sExport == ""){
					$pphthr=number_format((double)$pphthr, 2, '.', ',');
				}else{
					$pphthr=number_format((double)$pphthr, 0, '.', ',');
				}
				$align=" align='right'";

				//PPH Utang Normal 
				$pphnml=decrypt($r['PPH_Nml']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalpphutangnormal=$totalpphutangnormal+$pphnml;
				//=====================================================	
				if (@$sExport == ""){
					$pphnml=number_format((double)$pphnml, 2, '.', ',');
				}else{
					$pphnml=number_format((double)$pphnml, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$pphnml</td>";

				
				//PPH21 perbulan
				$pph21normal=decrypt($r['NonNPWP']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalpphsebulan=$totalpphsebulan+$pph21normal;
				//=====================================================	
				if (@$sExport == ""){
					$pph21normal=number_format((double)$pph21normal, 2, '.', ',');
				}else{
					$pph21normal=number_format((double)$pph21normal, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$pph21normal</td>";
				
				//Non NPWP
				$sisapph21=floatval(decrypt($r['PPH21'])- decrypt($r['NonNPWP']));
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalnpwp=$totalnpwp+$sisapph21;
				//=====================================================	
				if (@$sExport == ""){
					$sisapph21=number_format((double)$sisapph21, 2, '.', ',');
				}else{
					$sisapph21=number_format((double)$sisapph21, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$sisapph21</td>";
				
				//PPH21
				$pph21=decrypt($r['PPH21']);
				//=======================untuk menghitung penghasilan setahun normal==	
				$totalpphsemua=$totalpphsemua+$pph21;
				//=====================================================	
				if (@$sExport == ""){
					$pph21=number_format((double)$pph21, 2, '.', ',');
				}else{
					$pph21=number_format((double)$pph21, 0, '.', ',');
				}
				$align=" align='right'";
				echo "<td $sItemRowClass $align style='$border $color'>$pph21</td>";
				
				echo "</tr>";
			}//endif view salary	
		}
	  }
					if ($nomor>0){
					$totalgaji=number_format((double)$totalgaji, 0, '.', ',');	
					$totaltunjanganjamsostek=number_format((double)$totaltunjanganjamsostek, 0, '.', ',');	
					$totaltotalpinjaman=number_format((double)$totaltotalpinjaman, 0, '.', ',');	
					$totalsemuagaji=number_format((double)$totalsemuagaji, 0, '.', ',');	
					$totalhasilsetahun=number_format((double)$totalhasilsetahun, 0, '.', ',');	
					$totalhasilsetahunnormal=number_format((double)$totalhasilsetahunnormal, 0, '.', ',');	
					$totalbiayajabatan=number_format((double)$totalbiayajabatan, 0, '.', ',');	
					$totalbiayajabatannormal=number_format((double)$totalbiayajabatannormal, 0, '.', ',');	
					$totalptkp=number_format((double)$totalptkp, 0, '.', ',');	
					$totalpkp=number_format((double)$totalpkp, 0, '.', ',');	
					$totalpkpnormal=number_format((double)$totalpkpnormal, 0, '.', ',');	
					$totalpphutang=number_format((double)$totalpphutang, 0, '.', ',');	
					$totalpphutangnormal=number_format((double)$totalpphutangnormal, 0, '.', ',');	
					$totalpphsebulan=number_format((double)$totalpphsebulan, 0, '.', ',');	
					$totalnpwp=number_format((double)$totalnpwp, 0, '.', ',');	
					$totalpphsemua=number_format((double)$totalpphsemua, 0, '.', ',');	

					echo "<tr>";
						echo "<td $sItemRowClass align='center' style='$border $color' colspan=\"7\"><strong>Total</strong></td>";
						
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalgaji</strong></td>"; // total gaji
						echo "<td $sItemRowClass $align style='$border $color'></td>";
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totaltunjanganjamsostek</strong></td>";// total gaji
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpinjaman</strong></td>";// pinajaman
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalsemuagaji</strong></td>";// total bayar
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalhasilsetahun</strong></td>";//bayar1
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalhasilsetahunnormal</strong></td>";// bayar2
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalbiayajabatan</strong></td>";
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalbiayajabatannormal</strong></td>";
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalptkp</strong></td>";
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpkp</strong></td>";
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpkpnormal</strong></td>";	//pph 21	
						
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpphutang</strong></td>";	//pph 21	
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpphutangnormal</strong></td>";	//pph 21	
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpphsebulan</strong></td>";	//pph 21	
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalnpwp</strong></td>";	//pph 21	
						echo "<td $sItemRowClass $align style='$border $color'><strong>$totalpphsemua</strong></td>";	//pph 21								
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