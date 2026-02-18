<?php
	include "function_file/function_cookies.php";
	include "function_file/function_Pembulatan.php";
	include "function_file/function_crypt.php";
	 
	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
	
	include "function_file/function_cutoff.php";
	
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	$norequest=str_replace("*", "", $_GET["norequest"]);
	$empid=str_replace("*", "", $_GET["empid"]);
	$companyid=$_GET["companyidpay"];
	$companyid_e=explode(",", $companyid);
	$id_company=$companyid_e[0];
	$divisionid=str_replace("*", "", $_GET["divisionid"]);
	$deptid=str_replace("*", "", $_GET["deptid"]);
	$titleid=str_replace("*", "", $_GET["titleid"]);
	$yearfr=$_GET["year"];
	$export=$_GET["export"];
	
	if($export == 1){
		$fn="mso-number-format:\#\,\#\#0";
		$fs="mso-number-format:\@";
		$fp="mso-number-format:0%";
		
		header('Content-Type: application/vnd.ms-excel');	
		header('Content-Disposition: attachment; filename=pph21yearly'.$yearfr.substr(str_replace(",", "", microtime(true)), 0, 7).'.xls');		
	}
	
	$s="select * from `tbtcompanya` where `companyid`='$id_company'";
	$q=sql_query($s);
	$d=sql_fetch_array($q);
	
	$fullname=$d['companyname'];
	$npwp=$d['npwp'];
	$address1=$d['address1'];
	$notelp=$d['telp'];
	$email=$d['email'];
	$city=$d['city'];
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	
	$where="";
	
	if($empid != "") $where="AND (a.`empid`='$empid')";
	if($empid != "") $where="AND (a.`companyid`='$companyid')";
	if($divisionid != "") $where="AND (a.`divisionid`='$divisionid')";
	if($deptid != "") $where="AND (a.`deptid`='$deptid')";
	if($titleid != "") $where="AND (a.`titleid`='$titleid')";
	
	for($x=1; $x<=12; $x++){	
		$datefr=$yearfr."-".sprintf("%02d", $x)."-".sprintf("%02d", $cut2);
		
		$arrJOB=array();
		$arrPPh=array();
		$s="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname`, a.`titleid`, a.`taxid`, a.`maritalcid`, b.* FROM `tbpayprocessa` 
			b INNER JOIN `tbempinfa` a ON b.`empid`=a.`empid` WHERE (a.`companyid`='$companyids') and b.`datetl` = '$datefr' AND 
			b.`processpay`='sly'" . $where . " ORDER BY a.`firstname` ASC, a.`midname` ASC, a.`lastname` ASC, b.`datefr` 
			ASC";
		$q=sql_query($s);
		while($r=sql_fetch_array($q)){
			if($empid != $r["empid"]){
				$empid=$r["empid"];
				$n=0;
			}
			
			$n++;
			
			$query="SELECT * FROM `tbemppersinfa` WHERE `empid`='" . $r["empid"] . "'";
			$ex=sql_query($query);
			$row=sql_fetch_array($ex);
			
			$taxid=$r['taxid'];
			$citizenid=$row['citizenid'];
			$name=trim(trim($r['firstname']." " .$r['midname'])." ".$r['lastname']);
			if($r['address2'] != "") $address=$row['address2']; else $address=$row['address1'];
			$titleid=$r['titleid'];
			$titleid_e=explode(",",$titleid);
			$title_name=$titleid_e[1];
			$tax_status=$arr_tax_status[$r['empid']]['taxStatus'];
			
			$joindate=$r['hiredate'];
			$year_joindate=substr($joindate,0,4);
			$empstsid=$r['empstsid'];
			
			$EMP[$r["empid"]]["name"]=$name;
			list($postid, $postname)=explode(",", $r["titleid"]);
			$EMP[$r["empid"]]["position"]=$postname;
			$EMP[$r["empid"]]["address"]=$address;
			$EMP[$r["empid"]]["status"]=$empstsid;
			$EMP[$r["empid"]]["astekcalc"]=$r["astekcalc"];
			
			$QUERY="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='".$r["empid"]."' ORDER BY `datet` DESC";
			$MYSQL=sql_query($QUERY);
			while($ROW=sql_fetch_array($MYSQL)){
				if($ROW["datet"] <= $r["datetl"]){
					$r["maritalcid"]=$ROW["maritalcid"];
					break;
				}
			}
			
			list($marid, $marname)=explode(",", $r["maritalcid"]);
			$EMP[$r["empid"]]["marital"]=$marname;
			$EMP[$r["empid"]]["npwp"]=$taxid;
			list($genid, $genname)=explode(",", $row["genderid"]);
			$EMP[$r["empid"]]["gender"]=$genname;
			
			if($x != 12){
				$EMP[$r["empid"]]["tax"][$x]=floatval(decrypt($r["pph21paid"]));
			} else {
				$pph21last=floatval(decrypt($r["pph21annual2"])) - floatval(decrypt($r["pph21dec"]));
				if($pph21last <= 0) $pph21last=0;
				$EMP[$r["empid"]]["tax"][$x]=$pph21last;
			}
		}
	}
	
	$link=$uri . "?menu=rptpaypph21yearlyrpta.php?empid=$empid&company=$companyid";
	$link.="&division=$divisionid&dept=$deptid&title=$titleid&year=$yearfr&download=1;";
	
	$stlHead=" style=\"background: url('report/phprptimages/blue.png');\"";
?>
<?php if($export != 1){ ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Payroll -&gt; PPH21 Yearly Report</title>
<?php echo $grabber;?>
</head>
<body>
<p class="title_top_content">PPH21 Yearly Report</p>
<?php } else { ?>
<span style="font-size: 16px;"><b>PPH21 Yearly Report</b></span>
<?php } ?>
<style>
	thead{ color: #FFF;	}
	tbody{ color: #000;	}
	.title{ color: #000; font-weight: bold; }
	.export{ color: #000; font-weight: bold; }
	.export a{ color: #03F; text-decoration: none; }
	.export a:hover{ color: #F90; }
</style>
<span class="title">Periode : <?php echo $yearfr; ?></span><br />
<?php
	if($export != 1){
?>
<span class="export">	
    <p style="line-height: 23px;">
		Export :<br />
    	<a href="<?php echo $uri; ?>?menu=rptpaypph21yearlyrpta.php&year=<?php echo $yearfr; ?>&export=1">
        	<img src="image/excel.gif" align="absmiddle" /> &nbsp; Excell
        </a>
    </p>
</span>
<?php
	} else {
		echo "<br />";
	}
?>
<?php if($export != 1){ ?>
<table border="1" style="border-collapse: collapse;" cellspacing="0" cellpadding="0" width="1680">	
<?php } else { ?>
<table border="1" style="border-collapse: collapse;" cellspacing="0" cellpadding="0">	
<?php } ?>
  <thead>
  <tr<?php echo $stlHead; ?>>
  	<td height="25" width="100" align="center" style="font-size: 11px;">NIK</td>
  	<td width="200" align="center" style="font-size: 11px;">Name</td>
  	<td width="90" align="center" style="font-size: 11px;">Position</td>
  	<td width="135" align="center" style="font-size: 11px;">NPWP</td>
  	<td width="45" align="center" style="font-size: 11px;">L/P</td>
  	<td width="55" align="center" style="font-size: 11px;">Status</td>
  	<td width="90" align="center" style="font-size: 11px;">Januari</td>
  	<td width="90" align="center" style="font-size: 11px;">Februari</td>
  	<td width="90" align="center" style="font-size: 11px;">Maret</td>
  	<td width="90" align="center" style="font-size: 11px;">April</td>
  	<td width="90" align="center" style="font-size: 11px;">Mei</td>
  	<td width="90" align="center" style="font-size: 11px;">Juni</td>
  	<td width="90" align="center" style="font-size: 11px;">Juli</td>
  	<td width="90" align="center" style="font-size: 11px;">Agustus</td>
  	<td width="90" align="center" style="font-size: 11px;">September</td>
  	<td width="90" align="center" style="font-size: 11px;">Oktober</td>
  	<td width="90" align="center" style="font-size: 11px;">November</td>
  	<td width="90" align="center" style="font-size: 11px;">Desember</td>
  	<td width="135" align="center" style="font-size: 11px;">Total</td>
  </tr>
  </thead>
  <tbody>
<?php
	foreach($EMP as $key => $val){
?>
  <tr>
  	<td height="25" style="font-size: 10px; padding: 0 5px; <?php echo $fs; ?>"><?php echo $key; ?></td>
  	<td style="font-size: 10px; padding: 0 5px;"><?php echo $EMP[$key]["name"]; ?></td>
  	<td style="font-size: 10px; padding: 0 5px;"><?php echo $EMP[$key]["position"]; ?></td>
  	<td style="font-size: 10px; padding: 0 5px; <?php echo $fs; ?>"><?php echo $EMP[$key]["npwp"]; ?></td>
  	<td align="center" style="font-size: 10px; padding: 0 5px;"><?php if($EMP[$key]["gender"] == "Male") echo "L"; else echo "P"; ?></td>
  	<td style="font-size: 10px; padding: 0 5px;"><?php echo $EMP[$key]["marital"];; ?></td>
  <?php
  	$ttltax=0;
	
  	for($i=1; $i <= 12; $i++){
		$valtax=0;
		
		$valtax=$EMP[$key]["tax"][$i];
		$ttltax+=$valtax;
  ?>
  	<td style="font-size: 10px; padding: 0 5px; <?php echo $fn; ?>" align="right"><?php if($export == 1) echo $valtax; else echo number_format($valtax, 0, ".", ","); ?></td>
  <?php
	}
  ?>
  	<td style="font-size: 10px; padding: 0 5px; <?php echo $fn; ?>" align="right"><?php if($export == 1) echo $ttltax; else  echo number_format($ttltax, 0, ".", ","); ?></td>
  </tr>
<?php
}
?>
  </tbody>
</table>
<br /><br />
<?php if($export != 1){ ?>
</body>
</html>
<?php } ?>