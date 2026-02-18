<?php
	include "function_file/function_getsys.php";
	require "function_file/function_crypt.php";	
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];	
	
	$periode=$_GET["periode"];
	$export=$_GET["export"];
	
	list($Y, $M)=explode("-", $periode);
	$MTH=array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", 
					"November", "Oktober", "November", "Desember");
	
	$stlHead=" style=\"background: url('report/phprptimages/blue.png');\"";
	
	if($export !== "true"){
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -&gt; PPH21 Report Detail</title>
<?php echo $grabber;?>
</head>
<body>
<p class="title_top_content">PPH21 Detail Report</p>
<?php
	} else {
		$fn="mso-number-format:\#\,\#\#0";
		$fs="mso-number-format:\@";
		$fp="mso-number-format:0%";
		
		header('Content-Type: application/vnd.ms-excel');	
		header('Content-Disposition: attachment; filename=pph21detail_' . $periode . '.xls');	
			
		echo "<span style=\"font-size: 16px;\"><b>PPH21 Detail Report</b></span>";
	}
?>
<style>
	thead{ color: #FFF;	}
	tbody{ color: #000;	}
	.title{ color: #000; font-weight: bold; }
	.export{ color: #000; font-weight: bold; }
	.export a{ color: #03F; text-decoration: none; }
	.export a:hover{ color: #F90; }
</style>
<span class="title">Periode : <?php echo $MTH[intval($M)] . " " . $Y; ?></span><br />
<?php
	if($export !== "true"){
?>
<span class="export">	
    <p style="line-height: 23px;">
		Export :<br />
    	<a href="<?php echo $uri; ?>?menu=rptpaypph21detailarpt.php&periode=<?php echo $periode; ?>&export=true">
        	<img src="image/excel.gif" align="absmiddle" /> &nbsp; Excell
        </a>
    </p>
</span>
<?php
	} else {
		echo "<br />";
	}
?>
<table border="1" style="border-collapse: collapse;" cellspacing="0" cellpadding="0">	
  <thead>
  <tr<?php echo $stlHead; ?>>
  	<td height="25" width="40" align="center" style="padding: 5px;">No</td>
  	<td width="85" align="center" style="padding: 5px;">NIK</td>
  	<td width="200" align="center" style="padding: 5px;">Name</td>
  	<td width="90" align="center" style="padding: 5px;">Position</td>
  	<td width="140" align="center" style="padding: 5px;">NPWP</td>
  	<td width="55" align="center" style="padding: 5px;">L/P</td>
  	<td width="75" align="center" style="padding: 5px;">Status</td>
  	<td width="75" align="center" style="padding: 5px;">Tax</td>
	<td width="90" align="center" style="padding: 5px;">Bruto</td>
  	<!--<td width="90" align="center" style="padding: 5px;">Upah Pokok</td>
  	<td width="90" align="center" style="padding: 5px;">Tunjagan Tetap</td>
  	<td width="90" align="center" style="padding: 5px;">Bonus / THR</td>-->
  	<!--<td width="90" align="center" style="padding: 5px;">JK, JKK</td> -->
  	<td width="90" align="center" style="padding: 5px;">PPh 21</td>
  </tr>
  </thead>
  <tbody>
<?php
	$n=0;
	$query="SELECT * FROM `tbpaypph21` WHERE `periode` = '$periode' AND `empid`<>'KOM23' ORDER BY `name` ASC"; //Khusus Syarkawi tidak dimunculkan
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$n++;
		
		$npwp=$r["npwp"];
		if ($npwp<>""){
			list($a,$b,$c)=explode(".",$npwp);
			
			if ($a=="" || $b=="" || $c==""){
				
				$a=substr($npwp,0,2);
				$b=substr($npwp,3,3);
				$c=substr($npwp,6,3);
				$d=substr($npwp,9,1);
				$e=substr($npwp,10,3);
				$f=substr($npwp,13,3);
				$npwp=$a.".".$b.".".$c.".".$d."-".$e.".".$f;
			}			
		}
		
		$empidd=$r['empid'];
		$S="SELECT * FROM `tbpayprocessa` WHERE `empid`='$empidd' AND LEFT(`datetl`,7)='$periode'";
		$Q=sql_query($S);
		$D=sql_fetch_array($Q);
		
		
		
		$salary=floatval(decrypt($r["salary"]));
		$bonus=floatval(decrypt($r["bonus"])) + floatval(decrypt($r["thr"]));
		$allowance=floatval(decrypt($r["allowance"]));
		$jamsostek=floatval(decrypt($r["jamsostek"]));
		list($pph21,$pph21_ex)=explode(".",floatval(decrypt($r["pph21"])));
		// $bruto=$salary + $bonus + $allowance;
		$bruto=floatval(decrypt($D['incometxth']));
		list($bruto,$bruto_ex)=explode(".",$bruto);
		// $bruto_display=number_format($bruto, 0, ".", ",");
		// $pph21_display=number_format($pph21, 0, ".", ",");
		
		$a+=$salary;
		$b+=$allowance;
		$c+=$bonus;
		$d+=$jamsostek;
		$e_total+=$pph21;
		$bruto_total+=$bruto;
		
		if($export !== "true"){
			/*$salary=number_format($salary, 0, ".", ",");
			$bonus=number_format($bonus, 0, ".", ",");
			$allowance=number_format($allowance, 0, ".", ",");
			$jamsostek=number_format($jamsostek, 0, ".", ",");*/
			$bruto=number_format($bruto, 0, ".", ",");
			$pph21=number_format($pph21, 0, ".", ",");
			
		}else{
			/*$salary=number_format($salary, 0, ".", ".");
			$bonus=number_format($bonus, 0, ".", ".");
			$allowance=number_format($allowance, 0, ".", ".");
			$jamsostek=number_format($jamsostek, 0, ".", ".");
			$pph21=number_format($pph21, 0, ".", ".");*/
		}
?>
  <tr>
  	<td height="25" style="font-size: 11px; padding: 0 5px; <?php echo $fn; ?>"><?php echo $n; ?></td>
  	<td style="font-size: 11px; padding: 0 5px; <?php echo $fs; ?>"><?php echo $r["empid"]; ?></td>
  	<td style="font-size: 11px; padding: 0 5px;"><?php echo $r["name"]; ?></td>
  	<td style="font-size: 11px; padding: 0 5px; <?php echo $fs; ?>" nowrap><?php echo $r["titleid"]; ?></td>
  	<td style="font-size: 11px; padding: 0 5px;"><?php echo $npwp; ?></td>
  	<td style="font-size: 11px; padding: 0 5px;"><?php echo $r["gender"]; ?></td>
  	<td style="font-size: 11px; padding: 0 5px;"><?php echo $r["status_work"]; ?></td>
  	<td style="font-size: 11px; padding: 0 5px;"><?php echo $r["status_tax"]; ?></td>
	<td align="right" style="font-size: 11px; padding: 0 5px; <?php echo $fn; ?>"><?php echo $bruto; ?></td>
  	<!--<td align="right" style="font-size: 11px; padding: 0 5px; <?php echo $fn; ?>"><?php echo $salary; ?></td>
  	<td align="right" style="font-size: 11px; padding: 0 5px; <?php echo $fn; ?>"><?php echo $allowance; ?></td>
  	<td align="right" style="font-size: 11px; padding: 0 5px; <?php echo $fn; ?>"><?php echo $bonus; ?></td>-->
   <!--<td align="right" style="font-size: 11px; padding: 0 5px; <?php //echo $fn; ?>"><?php//echo $jamsostek; ?></td>-->
  	<td align="right" style="font-size: 11px; padding: 0 5px; <?php echo $fn; ?>"><?php echo $pph21; ?></td>
  </tr>
<?php
	}
		
	if($export !== "true"){
		// $a=number_format($a, 0, ".", ",");
		// $b=number_format($b, 0, ".", ",");
		// $c=number_format($c, 0, ".", ",");
		// $d=number_format($d, 0, ".", ",");
		// $e=number_format($e, 0, ".", ",");
		$bruto_total=number_format($bruto_total, 0, ".", ",");
		$e_total=number_format($e_total, 0, ".", ",");
	}
?>	
  <tr bgcolor="#CCCCCC">
  	<td height="25" align="center" colspan="8"><strong>TOTAL</strong></td>
  	<!--<td align="right" style="<?php echo $fn; ?>; padding: 3px 5px;"><strong><?php echo $a; ?></strong></td>
  	<td align="right" style="<?php echo $fn; ?>; padding: 3px 5px;"><strong><?php echo $b; ?></strong></td>-->
  	<td align="right" style="<?php echo $fn; ?>; padding: 3px 5px;"><strong><?php echo $bruto_total; ?></strong></td>
  	<!-- <td align="right" style="<?php //echo $fn; ?>; padding: 3px 5px;"><strong><?php //echo $d; ?></strong></td> -->
  	<td align="right" style="<?php echo $fn; ?>; padding: 3px 5px;"><strong><?php echo $e_total; ?></strong></td>
  </tr>
  </tbody>
</table>
<?php		
	if($export !== "true"){
?>
</body>
</html>
<?php } ?>