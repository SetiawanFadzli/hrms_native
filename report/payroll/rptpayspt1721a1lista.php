<?php
	include "function_file/function_cookies.php";
	 include "function_file/function_Pembulatan.php";
	include "function_file/function_getsys.php";
	 
	$myFile = 	"syshrms.dat";
	$fh 	= 	@fopen($myFile, 'r');
	$data 	= 	@explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
	$myurls	=	explode("/", $_SERVER["PHP_SELF"]);
	$uris	=	explode("?", $myurls[count($myurls) - 1]);
	$uri	=	$uris[0];
	$server	=	$data[0];
	$user	=	$data[1];
	$pass	=	$data[2];
	$DBTYPE	=	$data[3];
	
	$koneksi	=	sql_connect($server, $user, $pass);
	$pilih_db	=	sql_select_db("hr_hrms_emi", $koneksi);
	$username	=	getMyCookies('keico_username');
	$now		=	date("Y-m-d");
	$norequest	=	str_replace("*", "", $_POST["norequest"]);
	$empid		=	str_replace("*", "", $_POST["empid"]);
	$companyid	=	getMyCookies("companyidpay");
	$empid		=	getMyCookies("empid");
	$companyid	=	getMyCookies("companyidpay");
	$companyid_e=	explode(",",$companyid);
	$id_company	=	$companyid_e[0];
	
	$yearfr		=	getMyCookies("yearfr");
	$export		=	$_GET["download"];
	
	if($export == 1){
		$fn		=	"mso-number-format:\#\,\#\#0";
		$fs		=	"mso-number-format:\@";
		$fp		=	"mso-number-format:0%";
		$fd		=	"mso-number-format:mmmm\ yyyy";
		
		header('Content-Type: application/vnd.ms-excel');	
		header('Content-Disposition: attachment; filename=spt1721A1detail'.$yearfr.substr(str_replace(",", "", microtime(true)), 0, 7).'.xls');		
	}
	
	$datefr		=	$yearfr."-01-15";
	$datetl		=	$yearfr."-12-15";
	
	$s			=	"select * from `tbtcompanya` where `companyid`='$id_company'";
	$q			=	sql_query($s);
	$d			=	sql_fetch_array($q);
	$fullname	=	$d['companyname'];
	$npwp		=	$d['npwp'];
	$address1	=	$d['address1'];
	$notelp		=	$d['telp'];
	$email		=	$d['email'];
	$city		=	$d['city'];
	$companyids	=	getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	$v_id		=	"";
	$s			=	"select * from `tbemptaxstatusa` order by datet desc ";
	$q			=	sql_query($s);
	
	while($d=sql_fetch_array($q)){
		if($v_id<>$d['empid']){
			$arr_tax_status[$d['empid']]=	array("taxStatus"=>$d['maritalcid']);
			$v_id						=	$d['empid'];
		}
	}
	
	if($empid<>""){
		$where	=	"and (`tbempinfa`.`empid`='$empid')";
		$where2	=	"and ([tbempinfa].[empid]='$empid')";
	}else{
		$where	=	"";
		$where2	=	"";
	}	
?>
<style>
*{
	font-family: tahoma;
	font-size: 11px;
}

td{
	font-family: arial;	
	font-size: 12px;	
}
</style>
<span style="font-size: 14px;"><b>PEROLEHAN PAJAK Thn. <?php echo $yearfr; ?></b></span><br /><br />
<?php
	$arrJOB	=	array();
	$arrPPh	=	array();
	$s		=	"SELECT * FROM `tbpayprocessa` INNER JOIN `tbempinfa` ON `tbpayprocessa`.`empid`=`tbempinfa`.`empid` 
				INNER JOIN `tbemppersinfa` ON `tbpayprocessa`.`empid`=`tbemppersinfa`.`empid` where (`tbempinfa`.`companyid`=
				'$companyids') and (`tbpayprocessa`.`datetl` between '$datefr' and '$datetl') AND `processpay`='sly'" . $where . " 
				ORDER BY `tbempinfa`.`firstname` ASC, `tbempinfa`.`midname` ASC, `tbempinfa`.`lastname` ASC, `tbpayprocessa`.`datefr` ASC";
		
	$q		=	sql_query($s);
	
	while($r=sql_fetch_array($q)){
		$n++;
		
		$taxid		=	$r['taxid'];
		$citizenid	=	$r['citizenid'];
		$name		=	trim(trim($r['firstname']." " .$r['midname'])." ".$r['lastname']);
		if($r['address2'] != "") $address=$r['address2']; else $address=$r['address1'];
		$gender		=	$r['genderid'];
		$titleid	=	$r['titleid'];
		$titleid_e	=	explode(",",$titleid);
		$title_name	=	$titleid_e[1];
		
		switch(strlen($n)){
			case 1 : $noTrans = "0000".$n ; break;
			case 2 : $noTrans = "000".$n; break;
			case 3 : $noTrans = "00".$n; break;
			case 4 : $noTrans = $n; break;
		}
		$tax_status		=	$arr_tax_status[$r['empid']]['taxStatus'];	
		$joindate		=	$r['rejoin_date'];
		$year_joindate	=	substr($joindate,0,4);
		$empstsid		=	$r['empstsid'];
		
		$EMP[$r["empid"]]["name"]		=	$name;
		list($postid, $postname)		=	explode(",", $r["positionid"]);
		$EMP[$r["empid"]]["position"]	=	$postname;
		$EMP[$r["empid"]]["address"]	=	$address;
		$EMP[$r["empid"]]["status"]		=	$empstsid;
		$EMP[$r["empid"]]["astekcalc"]	=	$r["astekcalc"];
		list($marid, $marname)			=	explode(",", $r["maritalcid"]);
		$EMP[$r["empid"]]["marital"]	=	$marname;
		$EMP[$r["empid"]]["npwp"]		=	$taxid;
		list($genid, $genname)			=	explode(",", $r["genderid"]);
		$EMP[$r["empid"]]["gender"]		=	$genname;
		
		$bonus	=	0;
		$job	=	0;
		
		//untuk dapat thr
		$QUERY	=	"SELECT * FROM `tbpayprocessa` WHERE `empid`='".$r["empid"]."' and (`processpay`='thr' or `processpay`='bns') AND `datetl`='".$r["datetl"]."' ORDER BY `datefr` ASC";
		$MYSQL	=	sql_query($QUERY);
		$ROW	=	sql_fetch_array($MYSQL);
		$tax	=	0;
		
		if($ROW){
			for($i=1; $i <= 50; $i++){
				if(strtolower($ROW["desc" . $i]) == "thr" || strtolower($ROW["desc" . $i]) == "bns"){
					$bonus	=	floatval(decrypt($ROW["amount" . $i]));
					break;
				}
			}
			$tax	=	floatval(decrypt($ROW["pph21paid"]));
		}
		
		$EMP[$r["empid"]]["taxallw"]			=	$EMP[$r["empid"]]["tax"];
		$EMP[$r["empid"]]["tax"]+=floatval(decrypt($r["pph21paid"])) + $tax;
		
		$EMPS[$r["empid"]][$r["datetl"]]["tax"]+=floatval(decrypt($r["pph21paid"])) + $tax;
		$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["pph21paid"]));// + $tax;				
		$EMP[$r["empid"]]["jobtemp"]			=	$EMP[$r["empid"]]["job"];		
		$EMPS[$r["empid"]][$r["datetl"]]["job"]	=	floatval(decrypt($r["ptkpbiayajbt"]));			
		$EMPS[$r["empid"]][$r["datetl"]]["ttlbruto"]+=floatval(decrypt($r["ptkpbiayajbt"])) - $arrJOB[$r["empid"]];			
		// $EMPS[$r["empid"]][$r["datetl"]]["job"]+=floatval(decrypt($r["ptkpbiayajbt"])) - $arrJOB[$r["empid"]];
		$arrJOB[$r["empid"]]					=	floatval(decrypt($r["ptkpbiayajbt"]));
		
		if(decrypt($r["ptkptotal"]) != 0){
			$EMP[$r["empid"]]["ptkp"]				=	floatval(decrypt($r["ptkptotal"]));
			$EMPS[$r["empid"]][$r["datetl"]]["ptkp"]=	floatval(decrypt($r["ptkptotal"]));
		}
		$EMPS[$r["empid"]][$r["datetl"]]["pkp"]		=	floatval(decrypt($r["pkp"]));
		$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["rapel_salary"]));
		$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["rapel_service"]));
		$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["rapel_overtime"]));
		$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["rapel_addalw"]));
		
		$EMP[$r["empid"]]["jhtnetto"]+=floatval(decrypt($r["rapel_jht489"]));
		$EMP[$r["empid"]]["jhtbruto"]+=floatval(decrypt($r["rapel_jht2"]));
		
		$EMPS[$r["empid"]][$r["datetl"]]["allowance"]+=floatval(decrypt($r["rapel_salary"]));
		$EMPS[$r["empid"]][$r["datetl"]]["allowance"]+=floatval(decrypt($r["rapel_service"]));
		$EMPS[$r["empid"]][$r["datetl"]]["allowance"]+=floatval(decrypt($r["rapel_overtime"]));
		$EMPS[$r["empid"]][$r["datetl"]]["allowance"]+=floatval(decrypt($r["rapel_addalw"]));
		
		$EMPS[$r["empid"]][$r["datetl"]]["jhtnetto"]+=floatval(decrypt($r["rapel_jht489"]));
		$EMPS[$r["empid"]][$r["datetl"]]["jhtbruto"]+=floatval(decrypt($r["rapel_jht2"]));
		$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=$EMPS[$r["empid"]][$r["datetl"]]["allowance"];
		$EMPS[$r["empid"]][$r["datetl"]]["ttlbruto"]+=$EMPS[$r["empid"]][$r["datetl"]]["jhtbruto"];
					
		for($i=1; $i <= 50; $i++){
			switch($r["desc" . $i]){				
				case "Upah Pokok":
					$EMP[$r["empid"]]["salarytemp"]	=	$EMP[$r["empid"]]["allowance"];
					$EMP[$r["empid"]]["salary"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["salary"]+=floatval(decrypt($r["amount" . $i]));	
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "Tunjangan Tetap": //tidak tetap
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Tunjangan Cuti Tahunan":
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Tunjangan Cuti Besar":
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Tunjangan Kendaraan":
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Tunjangan Komunikasi":
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Tunjangan Jabatan":
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Tunjangan PPH21":
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
				case "Upah 13":
					$EMP[$r["empid"]]["upah13"]+=floatval(decrypt($r["amount" . $i]));
				case "other allowance": case "work over night": case "overtime meal & transport":
					$EMP[$r["empid"]]["allowancetemp"]=$EMP[$r["empid"]]["allowance"];
					$EMP[$r["empid"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["allowance"]+=floatval(decrypt($r["amount" . $i]));					
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
						
					break;
				case "BPJS Kesehatan [0.5%]":
					$EMP[$r["empid"]]["jhtnettotemp"]=$EMP[$r["empid"]]["jhtnetto"];
					$EMP[$r["empid"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "BPJS Kesehatan [4%]":
					$EMP[$r["empid"]]["jhtnettotemp"]=$EMP[$r["empid"]]["jhtnetto"];
					$EMP[$r["empid"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				
				case "JKK, JK":
					$EMP[$r["empid"]]["jhtnettotemp"]=$EMP[$r["empid"]]["jhtnetto"];
					$EMP[$r["empid"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				
				case "BPJS Kesehatan [1%]":
					$EMP[$r["empid"]]["jhtnettotemp"]=$EMP[$r["empid"]]["jhtnetto"];
					$EMP[$r["empid"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["jhtnetto"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				
				case "jamsostek [2%]":case "bpjs (t) [2%]": case "bpjs (t) [3,7%]":
					$EMP[$r["empid"]]["jhtbrutotemp"]=$EMP[$r["empid"]]["jhtbruto"];
					$EMP[$r["empid"]]["jhtbruto"]=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["jhtbruto"]+=floatval(decrypt($r["amount" . $i])) - $arrPPh[$r["empid"]];
					$EMPS[$r["empid"]][$r["datetl"]]["ttlbruto"]+=floatval(decrypt($r["amount" . $i])) - $arrPPh[$r["empid"]];
					$arrPPh[$r["empid"]]=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "jamsostek [3,7%]":
					$EMPS[$r["empid"]][$r["datetl"]]["jhtbruto"]+=floatval(decrypt($r["amount" . $i])); 
					break;
				case "bonus": case "thr": 
					$EMP[$r["empid"]]["bonustemp"]=$EMP[$r["empid"]]["bonus"];
					$EMP[$r["empid"]]["bonus"]+=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["bonus"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "absence deduction":					
					$EMP[$r["empid"]]["absencetemp"]=$EMP[$r["empid"]]["absence"];
					$EMP[$r["empid"]]["absence"]+=floatval(decrypt($r["amount" . $i]));					
					$EMPS[$r["empid"]][$r["datetl"]]["absence"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "absence deduction":					
					$EMP[$r["empid"]]["absencetemp"]=$EMP[$r["empid"]]["absence"];
					$EMP[$r["empid"]]["absence"]+=floatval(decrypt($r["amount" . $i]));					
					$EMPS[$r["empid"]][$r["datetl"]]["absence"]+=floatval(decrypt($r["amount" . $i]));
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
			}
			
		}
		
		$EMP[$r["empid"]]["bonustemp"]+=$bonus;
		$EMP[$r["empid"]]["bonus"]+=$bonus;				
		$EMP[$r["empid"]]["ttlnettotemp"]	=	$EMP[$r["empid"]]["ttlnetto"];										  
		$EMP[$r["empid"]]["ttlnetto"]		=	$EMP[$r["empid"]]["bonus"] + $EMP[$r["empid"]]["jhtnetto"] +
												$EMP[$r["empid"]]["allowance"] + $EMP[$r["empid"]]["upah13"] + $EMP[$r["empid"]]["salary"] + $EMP[$r["empid"]]["tax"];
		
										  
		$EMP[$r["empid"]]["ttlbrutotemp"]	=	$EMP[$r["empid"]]["ttlbruto"];
		$EMP[$r["empid"]]["ttlbruto"]		=	$EMP[$r["empid"]]["job"] + $EMP[$r["empid"]]["jhtbruto"];
		
		$EMP[$r["empid"]]["netbefore"]		=	$EMP[$r["empid"]]["ttlnettotemp"] - $EMP[$r["empid"]]["ttlbrutotemp"];
										  
		$EMPS[$r["empid"]][$r["datetl"]]["bonus"]+=$bonus;
		$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=$bonus;
		
		
	}
	
	function rateTax($taxarea, $pkp_mirror){
		$ypph	=	0;
		$sql	=	sql_query("SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' limit 1");	
		$r3		=	sql_fetch_array($sql);
		
		for($t=1;$t<=5;$t++){
			if ($pkp_mirror<=0){
				break;
			}else if ($r3['rate'.$t.'limit'] >= $pkp_mirror){
				$ypph	=	round(($pkp_mirror * ($r3['percrate'.$t] / 100))) + $ypph;
			}else{
				$ypph	=	round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ypph;
			}			
			
			$pkp_mirror	=	$pkp_mirror - $r3['rate'.$t.'limit'];
		}	
		
		$pph21monthly	=	round($ypph);
		
		return number_format($pph21monthly, 0, ".", ","); 
}
	
	function Pembulatan1000($angka, $rounding){
	   	$kelipatan 		=	$rounding;
		
	   	if ($angka!=0){
		   	if ($kelipatan<>0) $sisa = $angka % $kelipatan;
	   	}else{
		   	$sisa		=	0;
	   	}
	   
	   	$hasilBulat 	= $angka - $sisa;
	   
	  	floor($hasilBulat);

	  	return $hasilBulat;
	} 
	
	foreach($EMP as $key => $val){
?>
NIK  	 : <b><?php echo $key; ?></b><br />
Name 	 : <b><?php echo $EMP[$key]["name"]; ?></b><br />
NPWP 	 : <?php echo $EMP[$key]["npwp"]; ?><br />
Position : <?php echo $EMP[$key]["position"]; ?><br />
Status   : <?php echo $EMP[$key]["marital"]; ?><br />
Gender   : <?php echo $EMP[$key]["gender"]; ?><br /><br />
<table border="1" style="border-collapse: collapse;" cellspacing="0" cellpadding="0">	
	<tr bgcolor="#E3E3E3">
		<td width="90" rowspan="2" align="center" style="font-size: 11px;"><strong>Periode</strong></td>
		<td height="25" colspan="5" align="center" style="font-size: 11px;"><strong>Pengahasilan Bruto</strong></td>
		<td colspan="3" align="center" style="font-size: 11px;"><strong>Pengurangan</strong></td>
		<td width="90" rowspan="2" align="center" style="font-size: 11px;"><strong>Total Netto</strong></td>
		<td width="90" colspan="3" align="center" style="font-size: 11px;"><strong></strong></td>
	</tr>
	<tr bgcolor="#E3E3E3">
		<td height="25" width="90" align="center" style="font-size: 11px;"><strong>Salary</strong></td>
		<!--<td width="90" align="center" style="font-size: 11px;"><strong>Tunj. PPh</strong></td>-->
		<td width="90" align="center" style="font-size: 11px;"><strong>Tunj. Lainnya</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>Premi Asuransi</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>Bonus & THR</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>Total</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>Biaya Jabatan</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>Iuran THT</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>Total</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>PTKP</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>PKP</strong></td>
		<td width="90" align="center" style="font-size: 11px;"><strong>PPH21</strong></td>
	</tr>
	<?php
		$a	=	0;
		$b	=	0;
		$c	=	0;
		$d	=	0;
		$e	=	0;
		$f	=	0;
		$g	=	0;
		$h	=	0;
		$i	=	0;
		$j	=	0 ;
		$k	=	0;
		$l	=	0;
		$m	=	0;
		$n	=	0;
		
		foreach($EMPS[$key] as $index => $values){	
			$a+=$EMPS[$key][$index]["salary"];
			$b+=$EMPS[$key][$index]["tax"];
			$c+=$EMPS[$key][$index]["allowance"];
			$d+=$EMPS[$key][$index]["jhtnetto"];
			$e+=$EMPS[$key][$index]["bonus"];
			//$f+=$EMPS[$key][$index]["ttlnetto"];//total bruto
			$f+=$EMPS[$key][$index]["salary"]+$EMPS[$key][$index]["allowance"]+$EMPS[$key][$index]["jhtnetto"]+$EMPS[$key][$index]["bonus"];//total bruto
			$g+=$EMPS[$key][$index]["job"];
			$h+=$EMPS[$key][$index]["jhtbruto"]+ $EMPS[$key][$index]["job"];//$EMPS[$key][$index]["jhtbruto"];
			$i+=$EMPS[$key][$index]["ttlbruto"];
			$k+=$EMPS[$key][$index]["ptkp"];
			$j+=$EMPS[$key][$index]["ttlnetto"] - ($EMPS[$key][$index]["jhtbruto"]+ $EMPS[$key][$index]["job"]);//+ $EMPS[$key][$index]["ttlbruto"];
			$l+=$EMPS[$key][$index]["pkp"];
			$m+=$EMPS[$key][$index]["jhtbruto"];
			$n+=$EMP[$r["empid"]]["upah13"];//	
	?>
			<tr>
				<td height="25" align="left" style="font-size: 10px; padding-left: 5px; <?php echo $fd; ?>"><?php if($export == 1) echo $index; else echo date("F Y", strtotime($index)); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["salary"]; else  echo number_format($EMPS[$key][$index]["salary"], 0, ".", ","); ?></td>
				<!--<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php //if($export == 1) echo $EMPS[$key][$index]["tax"]; else  echo number_format($EMPS[$key][$index]["tax"], 0, ".", ","); ?></td>-->
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["allowance"]; else  echo number_format($EMPS[$key][$index]["allowance"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["jhtnetto"]; else  echo number_format($EMPS[$key][$index]["jhtnetto"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["bonus"]; else  echo number_format($EMPS[$key][$index]["bonus"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["salary"]+$EMPS[$key][$index]["allowance"]+$EMPS[$key][$index]["jhtnetto"]+$EMPS[$key][$index]["bonus"]; else  echo number_format($EMPS[$key][$index]["salary"]+$EMPS[$key][$index]["allowance"]+$EMPS[$key][$index]["jhtnetto"]+$EMPS[$key][$index]["bonus"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["job"]; else  echo number_format($EMPS[$key][$index]["job"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["jhtbruto"]; else  echo number_format($EMPS[$key][$index]["jhtbruto"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["jhtbruto"]+ $EMPS[$key][$index]["job"]; else  echo number_format($EMPS[$key][$index]["jhtbruto"]+ $EMPS[$key][$index]["job"], 0, ".", ","); ?></td>
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["ttlnetto"] - ($EMPS[$key][$index]["jhtbruto"]+ $EMPS[$key][$index]["job"]); else  echo number_format($EMPS[$key][$index]["ttlnetto"] - ($EMPS[$key][$index]["jhtbruto"]+ $EMPS[$key][$index]["job"]), 0, ".", ","); ?></td> <!-- neto -->  	
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["ptkp"]; else  echo number_format($EMPS[$key][$index]["ptkp"], 0, ".", ","); ?></td><!--ptkp-->
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["pkp"]; else  echo number_format($EMPS[$key][$index]["pkp"], 0, ".", ","); ?></td><!--pkp-->
				<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $EMPS[$key][$index]["tax"]; else  echo number_format($EMPS[$key][$index]["tax"], 0, ".", ","); ?></td><!--pph-->
			</tr>
	<?php
		}
	?>
		<tr bgcolor="#E9E9E9">
			<td height="25" align="left" style="font-size: 10px; padding-left: 5px;"><strong>TOTAL</strong></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $a; else  echo number_format($a, 0, ".", ","); ?></td>
			<!--<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php //if($export == 1) echo $b; else  echo number_format($b, 0, ".", ","); ?></td>-->
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $c; else  echo number_format($c, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $d; else  echo number_format($d, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $e; else  echo number_format($e, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $f; else  echo number_format($f, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $g; else  echo number_format($g, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $m; else  echo number_format($m, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $h; else  echo number_format($h, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $j; else  echo number_format($j, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $k; else  echo number_format($k, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $k; else  echo number_format($l, 0, ".", ","); ?></td>
			<td align="right" style="font-size: 10px; padding-right: 5px; <?php echo $fn; ?>"><?php if($export == 1) echo $k; else  echo number_format($b, 0, ".", ","); ?></td>
		</tr>
</table>
<br /><br />
<?php
}
?>