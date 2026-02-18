<?php
	require_once ("report/fpdf16/fpdf.php");
	include "function_file/function_cookies.php";
	include "function_file/function_Pembulatan.php";
	include "function_file/function_getsys.php";
	include "function_file/function_cutoff.php";
	 
	 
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
	
	$koneksi=sql_connect($server, $user, $pass, $DB);
	// $pilih_db=sql_select_db($DB, $koneksi);
	$username=getMyCookies('keico_username');
	$now=date("Y-m-d");
	
	$empid=getMyCookies("empidpay");
	$companyid=getMyCookies("companyidpay");
	$empid=getMyCookies("empid");
	$companyid=getMyCookies("companyidpay");
	$companyid_e=explode(",",$companyid);
	$id_company=$companyid_e[0];
	$divisionid=getMyCookies("dividpay");	
	$deptid=getMyCookies("deptidpay");
	$titleid=getMyCookies("titleidpay");	
	
	$yearfr=getMyCookies("yearfr");
	
	$datefr=$yearfr."-01-" . $cut2;
	$datetl=$yearfr."-12-" . $cut2;
	
	$periode="";
	for($i=1; $i <= 12; $i++){
		if($periode != "") $periode.=", ";
		$MONTH=sprintf("%02d", $i);
		$periode.="'" . $yearfr . "-" . $MONTH . "-" . $cut2 . "'";	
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
	$v_id="";
	
	if($empid != ""){
		$where="AND (b.`empid`='$empid')";
	}	
	
	if($divisionid != ""){
		$where="AND (b.`divisionid`='$divisionid')";
	}	
	
	if($deptid != ""){
		$where="AND (b.`deptid`='$deptid')";
	}	
	
	if($titleid != ""){
		$where="AND (b.`titleid`='$titleid')";
	}	
	
	$m=0;
	$query="SELECT * FROM `tbpayleveltrka`";
	$q=sql_query($query);
	while($r=sql_fetch_array($q)){
		for($i=1; $i <= 50; $i++){
			if(trim($r["desc" . $i]) != ""){
				$m++;
				$LVL[$r["leveltrk"]]["desc"][$m]=strtolower($r["desc" . $i]);
				$LVL[$r["leveltrk"]]["ynarr"][$m]=substr($r["ynarr"], $i, 1);
				$LVL[$r["leveltrk"]]["parr"][$m]=substr($r["parr"], $i, 1);
				$LVL[$r["leveltrk"]]["taxarr"][$m]=substr($r["taxarr"], $i, 1);
				$LVL[$r["leveltrk"]]["tdarr"][$m]=substr($r["tdarr"], $i, 1);
				$LVL[$r["leveltrk"]]["tharr"][$m]=substr($r["tharr"], $i, 1);
				$LVL[$r["leveltrk"]]["disparr"][$m]=substr($r["disparr"], $i, 1);
			}
		}
	}
	
	$m=0;
	$PERS=array();
	$query="SELECT a.`firstname`, a.`midname`, a.`lastname`,  a.`citizenid`, a.`address1`, a.`address2`, a.`genderid` 
			FROM `tbemppersinfa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (b.`companyid`='$companyids')" 
			. $where;
	$q=sql_query($query);
	while($r=sql_fetch_array($q)){
		$PERS[$r["empid"]]["name"]=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
		$PERS[$r["empid"]]["citizenid"]=$r["citizenid"];
		$PERS[$r["empid"]]["address1"]=$r["address1"];
		$PERS[$r["empid"]]["address2"]=$r["address2"];
		$PERS[$r["empid"]]["genderid"]=$r["genderid"];
	}
	
	$query="SELECT * FROM `tbempinfa` WHERE `companyid`='$companyids' AND `divisionid`='DKA,Divisi Keuangan dan Administrasi' 
			AND `positionid`='MG,Manager'";
	$q=sql_query($query);
	$r=sql_fetch_array($q);
	$advisorId=$r["empid"];
	$advisorName=trim(trim($r["firstname"]." ".$r["midname"])." ".$r["lastname"]);
	$advisorTaxId=$r['taxid'];
	$advisorSignature=$r["imagesignature"];
	
	$arrJOB=array();
	$arrPPh=array();
	$s="SELECT b.`firstname`, b.`midname`, b.`lastname`, b.`companyid`, b.`divisionid`, b.`deptid`, b.`positionid`, b.`titleid`, 
		b.`taxid`, b.`empstsid`, b.`maritalcid`, b.`astekcalc`, b.`hiredate`, b.`resigndate`, b.`paygrpid`, b.`astekcalc`, a.* FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (b.`companyid`='$companyids') and 
		(a.`datetl` IN ($periode)) AND a.`processpay`='sly'" . $where . " ORDER BY b.`firstname` ASC, b.`midname` ASC, b.`lastname` 
		ASC, a.`datefr` ASC";
	
	
		
	$q=sql_query($s);
	while($r=sql_fetch_array($q)){
		$n++;
		
		$taxid=$r['taxid'];		
		
		// Ambil data dari table personal karyawan
		$citizenid=$PERS[$r["empid"]]['citizenid'];
		$name=trim(trim($r['firstname']." " .$r['midname'])." ".$r['lastname']);
		if($r['address2'] != "") $address=$PERS[$r["empid"]]['address2']; else $address=$PERS[$r["empid"]]['address1'];
		$gender=$PERS[$r["empid"]]['genderid'];
		// ========================================
				
		$titleid=$r['titleid'];
		$titleid_e=explode(",",$titleid);
		$title_name=$titleid_e[1];
		
		switch(strlen($n)){
			case 1 : $noTrans = "0000".$n ; break;
			case 2 : $noTrans = "000".$n; break;
			case 3 : $noTrans = "00".$n; break;
			case 4 : $noTrans = $n; break;
		}
		
		$tax_status=$arr_tax_status[$r['empid']]['taxStatus'];		
		$joindate=$r['hiredate'];
		$year_joindate=substr($joindate, 0, 4);
		$empstsid=$r['empstsid'];
		
		$EMP[$r["empid"]]["name"]=$name;
		
		list($postid, $postname)=explode(",", $r["positionid"]);
		$EMP[$r["empid"]]["position"]=$postname;
		
		$EMP[$r["empid"]]["address"]=$address;
		$EMP[$r["empid"]]["status"]=$empstsid;
		$EMP[$r["empid"]]["astekcalc"]=$r["astekcalc"];
		$EMP[$r["empid"]]["marital"]=$r["maritalcid"];
		$EMP[$r["empid"]]["npwp"]=$taxid;
		$EMP[$r["empid"]]["gender"]=$r["genderid"];
		
		$QUERY="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='".$r["empid"]."' ORDER BY `datet` DESC";
		$MYSQL=sql_query($QUERY);
		while($ROW=sql_fetch_array($MYSQL)){
			if(substr($ROW["datet"],0, 4) <= $yearfr){
				if($EMP[$r["empid"]]["marital"] == "") $EMP[$r["empid"]]["marital"]=$ROW["maritalcid"];
			}
		}
		
		$bonus=0;
		$job=0;
		$QUERY="SELECT * FROM `tbpayprocessa` WHERE `empid`='".$r["empid"]."' and `processpay`='thr' 
				AND `datetl`='".$r["datetl"]."' ORDER BY `datefr` ASC";
		$MYSQL=sql_query($QUERY);
		$ROW=sql_fetch_array($MYSQL);
		if($ROW){
			for($i=1; $i <= 50; $i++){
				if(strtolower($ROW["desc" . $i]) == "thr"){
					$bonus=floatval(decrypt($ROW["amount" . $i]));
					
					break;
				}
			}
			
			$tax=floatval(decrypt($ROW["pph21paid"]));
		}		
						
		$fee=0;
		for($i=1; $i <= 50; $i++){
			$desc=trim(strtolower($r["desc" . $i]));
			
			switch($desc){
				case "basic salary": case "base salary": case "salary": case "upah": case "fee":
				case "upah pokok":
					$fee+=floatval(decrypt($r["amount" . $i]));
					$EMP[$r["empid"]]["salarytemp"]=$EMP[$r["empid"]]["allowance"];
					$EMP[$r["empid"]]["salary"]+=floatval(decrypt($r["amount" . $i]));
					
					$EMPS[$r["empid"]][$r["datetl"]]["salary"]+=floatval(decrypt($r["amount" . $i]));	
					$EMPS[$r["empid"]][$r["datetl"]]["ttlnetto"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "tunjangan pph21":
					$EMP[$r["empid"]]["tax"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
				case "tenaga kerja [4,89%]": case "bpjs kesehatan [4%]": case "bpjs kesehatan [0,5%]": case "bpjs kesehatan [1%]":
					$EMP[$r["empid"]]["JHT489"]+=floatval(decrypt($r["amount" . $i]));
					
					break;
			}
			
			$fnd=array_search($desc, $LVL[$r["paygrpid"]]["desc"]);
			if($fnd >= 1){
				if($LVL[$r["paygrpid"]]["tharr"][$fnd] == "u"){
					$bonus+=floatval(decrypt($r["amount" . $i]));
				}
			}
				
			if($desc=="tunjangan tetap"){
				$fee+=floatval(decrypt($r["amount" . $i]));
			}
		}
					
		if(substr($r["datetl"], 5, 2) != 12) $EMP[$r["empid"]]["taxbefore"]+=floatval(decrypt($r["pph21paid"]));
		
		$EMP[$r["empid"]]["jhtnettotemp"]=$EMP[$r["empid"]]["jhtnetto"];
		$EMP[$r["empid"]]["jhtnetto"]+=round($fee * (1.19 / 100));
		$EMPS[$r["empid"]][$r["datetl"]]["jhtnetto"]+=round($fee * (1.19 / 100));
		
		$EMP[$r["empid"]]["bonustemp"]+=$bonus;
		$EMP[$r["empid"]]["bonus"]+=$bonus;
				
		$EMP[$r["empid"]]["jobtemp"]+=floatval(decrypt($r["ptkpbiayajbt"]));
		$EMP[$r["empid"]]["job"]+=floatval(decrypt($r["ptkpbiayajbt"]));
		
		$EMP[$r["empid"]]["ptkp"]=floatval(decrypt($r["ptkpwpsendiri"]));
										  
		$EMP[$r["empid"]]["ttlnetto"]=$EMP[$r["empid"]]["bonus"] + $EMP[$r["empid"]]["jhtnetto"] +
									  $EMP[$r["empid"]]["allowance"] + $EMP[$r["empid"]]["salary"] +
									  $EMP[$r["empid"]]["tax"];
										  
		$EMP[$r["empid"]]["ttlbrutotemp"]=$EMP[$r["empid"]]["ttlbruto"];
		
		$EMP[$r["empid"]]["netbefore"]=0;
										  
		$EMPS[$r["empid"]][$r["datetl"]]["bonus"]+=$bonus;
		
		$EMP[$r["empid"]]["allowance"]=(floatval(decrypt($r["incometxth"])) - $EMP[$r["empid"]]["bonus"]) - $EMP[$r["empid"]]["salary"] - $EMP[$r["empid"]]["jhtnetto"] - $EMP[$r["empid"]]["tax"];
		
		if($EMP[$r["empid"]]["allowance"] < 0) $EMP[$r["empid"]]["allowance"]=0;
		
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r["astekcalc"] . "'"; 
		$mysql=sql_query($query);
		$rs=sql_fetch_array($mysql);
		
		$EMP[$r["empid"]]["ttlnetto"]=floatval(decrypt($r["incometxth"]));
		$EMP[$r["empid"]]["job"]=$EMP[$r["empid"]]["ttlnetto"] * (5 / 100);
		if($EMP[$r["empid"]]["job"] > $rs["yposalwamo"]) $EMP[$r["empid"]]["job"]=$rs["yposalwamo"];
		$EMP[$r["empid"]]["ttlbruto"]=$EMP[$r["empid"]]["job"] + $EMP[$r["empid"]]["jhtbruto"];
		$EMP[$r["empid"]]["pphbefore"]=round($EMP[$r["empid"]]["taxbefore"]);
	}
	
	function rateTax($taxarea, $pkp_mirror){
		$ypph=0;
		$sql=@mysql_query("SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "'");	
		$r3=@mysql_fetch_array($sql);
		for($t=1;$t<=5;$t++){
			if ($pkp_mirror<=0){
				break;
			}else if ($r3['rate'.$t.'limit'] >= $pkp_mirror){
				$ypph=round(($pkp_mirror * ($r3['percrate'.$t] / 100))) + $ypph;
			}else{
				$ypph=round(($r3['rate'.$t.'limit'] * ($r3['percrate'.$t] / 100))) + $ypph;
			}			
			
			$pkp_mirror=$pkp_mirror - $r3['rate'.$t.'limit'];
		}	
		
		$pph21monthly=round($ypph);
		
		return $pph21monthly; 
	}
	
	function Pembulatan1000($angka, $rounding){
	   	$kelipatan = $rounding;
	   	if ($angka!=0){
		   	if ($kelipatan<>0) $sisa = $angka % $kelipatan;
	   	}else{
		   	$sisa=0;
	   	}
	   
	   	$hasilBulat = $angka - $sisa;
	   
	  	floor($hasilBulat);

	  	return $hasilBulat;
	} 
?>

<style>
td{
	font-family: arial;	
	font-size: 12px;	
}
</style>

<?php
	$n=0;
	// foreach($EMP as $key => $val){
		if($n != 0) echo "<div style=\"page-break-after: always;\"></div> <!-- Akhir page -->";
		
		$n++;
?>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td width="773" style="border-bottom:dashed 0.5px #000; color:#999; font-size: 14px;" height="14" valign="top"><strong>a r e a &nbsp; &nbsp;s t a p l e s</strong></td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0">
	<tr>
		<td>
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td width="727">
		
		</td>
		<td bgcolor="#000" width="17" height="7">
		
		</td>
		<td>
		
		</td>
	</tr>
</table>
<table cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" width="200px">
    	<?php
			$logo="report/payroll/logo.jpg";
		?>
    	<img style="margin-bottom: 6px;" height="75" width="75" src="<?php echo $logo; ?>"> 
        <br />
        <strong>KEMENTRIAN KEUANGAN RI<br />
        DIREKTORAT JENDRAL PAJAK</strong>
    </td>
    <td colspan="2">
        <table cellpadding="0" cellspacing="0">
			<tr>
				<td style="margin: 0; padding: 0;">
					<table cellpadding="0" cellspacing="0" width="580">
					  <tr>
						<td style="font-size:17px; font-weight: bold;border-right:solid 1px #000; border-left:solid 1px #000;" align="center" width="330" valign="top">
							SURAT PEMBERITAHUAN (SPT) MASA<br />				
							PAJAK PENGHASILAN<br />
							PASAL 21 DAN/ATAU PASAL 26<br />
						</td>
						<td align="right" width="230" valign="top">
							<table cellpadding="0" cellspacing="0" align="right">
							  <tr> 
								  <td  width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
								  <td bgcolor="#000" width="10" height="5"></td>
								  <td width="6" height="5" style="border-left:solid 1px #000; border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000;"></td>
								  <td bgcolor="#000" width="10" height="5"></td>
							  </tr>
							</table>
							<table cellpadding="0" cellspacing="0" align="right">
							  <tr>
								  <td align="right" height="5"></td>
							  </tr>
							  <tr>
								  <td align="right" style="font-size:14px;">
								  <strong>FORMULIR 1721 - A1</strong>
								  
								  </td>
							  </tr>
							</table>
						</td>
					  </tr>
					</table>
				</td>
			</tr>
			<tr>
				<td style="padding:0;">
					<table cellpadding="0" cellspacing="0">
						<tr>
							<td style="border: 1px solid #000; border-top: none; border-bottom: none;" height="8" width="330">
						
							</td>
							<td width="90"></td>
							<td rowspan="2" width="135" valign="top">
								<table cellpadding="0" cellspacing="0" align="center">
								  <tr>
									<td align="center" style="font-size: 9px; padding-top: 3px;">
									  
									</td>
								  </tr>
								  <?php
									if ($year_joindate != $yearfr){
										$masa=1;
									}else{
										$masa=substr($r['hiredate'], 5, 2) + 0;
										
										if($cut2 >= 16){
											if(substr($rowr["hiredate"], 8, 2) >= 16) $masa++;
										} else {
											if(substr($rowr["hiredate"], 8, 2) >= 16) $masa--;					
										}
									}
									//
									if (substr($r['resigndate'], 0, 4) != $yearfr){
										$masa2=12;
									}else{
										$masa2=substr($r['resigndate'], 5, 2) + 0;
									}//
								  ?>
								  <tr>
									<td style="font-size: 9px;">
										<span style="font-size:8px; color:#0CF;"></span>
									</td>
								  </tr>
								</table>
							</td>
						</tr>
						<tr>
							<td style="border: 1px solid #000; border-bottom: none;" >
								<table cellpadding="0" cellspacing="0">
								  <tr>
									<td width="100px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
									<td style="font-size:17px; font-weight: bold;font-size:12px;" align="center" >
										Formulir ini digunakan untuk melaporkan<br />				
										Pemotongan Pajak Penghasilan Pasal 21 dan/atau<br />
										Pasal 26
									</td>
									<td> 
									</td>
								  </tr>
								</table>
							</td>
						</tr>
					</table>
				</td>
			</tr>
        </table>
	</td>
  </tr>
  <tr>
    <td style="padding:0;">
    	<table cellpadding="0" cellspacing="0" style="border: solid 1px #000; padding: 5px 10px 0 5px;">
          <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="90px" style="font-size:10px; font-weight: bold;">
                       MASA PAJAK :
                    </td>
                    <td width="5px" style="font-size:12px; font-weight: bold;">
                       
                    </td>
                    <td width="5px" style="font-size:8px; color: #0CF;">
                       
                    </td>
                    <td width="22px" style="font-size:12px;" align="left">
                        
                    </td>
                    <td width="10px" style="font-size:14px;" align="center">
                        
                    </td>
                    <td width="10px" style="font-size:12px;" align="left">
                        
                    </td>
                    <td width="3px" style="font-size:14px;">
                     
                    </td>
                    <td width="10px" style="font-size:12px;" align="left">
                     
                    </td>
                  </tr>
                  <!--<tr style="height:1px; overflow: hidden;"></tr>-->
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="50" style="font-size:8px; font-weight: bold;">
                        (mm - yyyy)
                    </td>
                   <td style="font-size:8px; color:#0CF;">
                       H.01
                    </td>
                    <td width="110" style="font-size:8px;  padding-top: 8px;">
						<table>
							<tr>
								<td style="border-bottom:solid 1px black;">
									<?php echo getMyCookies("monthfr");?>
								</td>
								<td>-</td>
								<td style="border-bottom:solid 1px black;"> 
									<?php echo getMyCookies("yearfr");?>
								</td>
							</tr>
						</table>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="3" style="height:9px;"></td>
                    <td style="border-top: 1px solid #000;"></td>
                  </tr>
                </table>
            </td>
          </tr>
		</table>
    </td>
	
	<td style="border-bottom:solid 1px black; border-top:solid 1px black;">
		<table cellpadding="0" cellspacing="0" >
                  <tr>
                    <td colspan="7" width="331" style="font-size:10px; font-weight: bold; border-bottom:solid 1px black;">
                       Bacalah petunjuk pengisian sebelum mengisi formulir ini 
                    </td>
                  </tr> 
                  <tr style="height:1px;">
					<td width="2px"  align="center">
						<label style="font-size:8px; color:#0CF;">
						 H.02
						 </label>
					</td>
					<td style="width:3px;">
						<div style="width:20px; height:20px; border:solid 1px black; position:relative; text-align:center;">
						  X
						</div>
					</td>
					<td style="font-size:8px;" width="30px">
						SPT<br/>
						NORMAL
					</td>
					<td width="10px" style="font-size:8px; color:#0CF;">
						H.03
					</td>
					<td>
						<div style="width:20px; height:20px; border:solid 1px black;">
						
						</div>
					</td>
					<td width="10px" style="font-size:8px;">
						SPT <br/>PEMBETULAN KE-___
					</td>
					<td width="10px" style="font-size:8px; color:#0CF;">
						H.04
					</td>
				</tr>
		</table>
	</td>
	
		<td width="200px;" style="border-top:solid 1px black; padding:0px;">
			<table cellpadding="0" cellspacing="0" style="border-left:solid 1px black; border-bottom:solid 1px black; border-right:solid 1px black;  padding-bottom:3px;">
					  <tr>
						<td style="font-size:8px; font-weight:bold;" width="100px;">
							JUMLAH LEMBAR SPT<br/>
							TERMASUK LAMPIRAN :
						</td>
						<td>
						
						</td>
						<td width="60px;">
						
						</td>
					  </tr>
					  <tr style="height:1px;">
						<td width="2px"  align="center" style="font-size:8px;">
							(DIISI OLEH PETUGAS) 
						</td>
						<td>
							_________ 
						</td>
						<td>
							_________
						</td>
					  </tr>
					   <tr>
							<td width="2px"  align="center" style="font-size:8px;">
								
							</td>
							<td>
								<label style="font-size:8px; color:#0CF;">
								 H.05
								 </label>
							</td>
							<td>
								<label style="font-size:8px; color:#0CF;">
								 H.06
								 </label>
							</td>
					  </tr>
					  <tr>
						<td></td>
						<td></td>
						<td height="11px;"></td>
					  </tr>
			</table>
		</td>
  </tr>
</table>
<br />
<span style="font-size:10px"><strong>A. IDENTITAS PEMOTONG</strong></span><br />
<table style="border:solid 1px #000; margin: 0; padding: 0 0 5px 0;" cellspacing="0" cellpadding="0">	
	<tr>
		<td>
			<strong>1.</strong>
			<strong>NPWP</strong>
		</td>
		<td>
			<strong>:</strong>
		</td>
		<td colspan="4">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;">
					A.01
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="190" valign="bottom" align="left"> 
						<?php
							$exps=explode("-", $npwp);
							
							echo "&nbsp; &nbsp;<strong>" . $exps[0] . "</strong>";
						?>
					</td>
					<td style="font-size: 14px;">
						<strong>-</strong>
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="50" valign="bottom" align="left">
						<?php
							$exp=explode(".", $npwp);
							
							echo "<strong>" . $exp[0] . "</strong>";
						?>
					</td>
					<td style="font-size: 14px;"><strong>.</strong></td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="50" valign="bottom" align="left">
						<?php
							echo "<strong>" . $exp[1] . "</strong>";
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			<strong>2.</strong>
			<strong>NAMA</strong>
		</td>
		<td>
			<strong>:</strong>
		</td>
		<td colspan="4">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;">
					A.01
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="640" valign="bottom" align="left"> 
						<?php
							
							
							echo "&nbsp; &nbsp;<strong>" . $fullname . "</strong>";
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			<strong>3.</strong>
			<strong>ALAMAT</strong>
		</td>
		<td>
			<strong>:</strong>
		</td>
		<td colspan="4">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;">
					A.01
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="640" valign="bottom" align="left"> 
						<?php
							
							
							echo "&nbsp; &nbsp;<strong>" . $address1 . "</strong>";
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td>
		</td>
		<td>
			
		</td>
		<td colspan="4">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;">
					A.01
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="640" valign="bottom" align="left"> 
						<?php
							$exps=explode("-", $EMP[$key]["npwp"]);//
							
							echo "&nbsp; &nbsp;<strong>" . $exps[0] . "</strong>";
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td>
			<strong>4.</strong>
			<strong>NO. TELEPON</strong>
		</td>
		<td>
			<strong>:</strong>
		</td>
		<td>
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;">
					A.01
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="310" valign="bottom" align="left"> 
						<?php
							
							
							echo "&nbsp; &nbsp;<strong>" . $notelp . "</strong>";
						?>
					</td>
				</tr>
			</table>
		</td>
		<td>
			<strong>5.</strong>
			<strong>EMAIL</strong>
		</td>
		<td >
			<strong>:</strong>
		</td>
		<td>
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;">
					A.01
					</td>
					<td style="border-bottom: 1px solid #000; font-size: 10px;" width="260" valign="bottom" align="left"> 
						<?php
							
							
							echo "&nbsp; &nbsp;<strong>" . $email . "</strong>";
						?>
					</td>
				</tr>
			</table>
		</td>
	</tr>
</table>

<br />
<span style="font-size:10px"><strong>B. OBJEK PAJAK</strong></span><br />
<table cellspacing="0" cellpadding="0" border="1" style="border: 1px solid #000; border-collapse: collapse;">
	<tr>
		<td  align="center" style="font-size:9px;">
			<strong>NO</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>PENERIMA PENGHASILAN</strong>
		</td>
		<td align="center"  style="font-size:9px; padding: 5px;">
			<strong>KODE OBJEK <BR/> PAJAK</strong>
		</td>
		<td align="center"  style="font-size:9px; padding: 5px;">
			<strong>JUMLAH <BR/> PENERIMA<BR/>PENGHASILAN</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>JUMLAH PENGHASILAN<BR/>BRUTO (Rp)</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>JUMLAH PAJAK<BR/> DIPOTONG (Rp)</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			(1)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(2)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(3)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(4)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(5)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(6)
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			1.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PEGAWAI TETAP
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-01
		</td>
		<?php
			$TOTAL_VAL=0;
			$TOTAL_TTL=0;
			$TOTAL_PPH21=0;
			$S="select count(tbempinfa.empid) as ttl from tbpayprocessa INNER JOIN tbempinfa ON tbpayprocessa.empid=tbempinfa.empid where empstsid = '2,Permanent' and LEFT(datefr,7)='".getMyCookies("yearfr")."-".getMyCookies("monthfr")."'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q);
		?>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>
				<?php
					echo $D['ttl'];
					$TOTAL_TTL+=$D['ttl'];
				?>
			</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<?php
				$val=0;
				$S="select * from tbpayprocessa INNER JOIN tbempinfa ON tbpayprocessa.empid=tbempinfa.empid where empstsid = '2,Permanent' and LEFT(datefr,7)='".getMyCookies("yearfr")."-".getMyCookies("monthfr")."'";
				$Q=sql_query($S);
				while($D=sql_fetch_array($Q)){
					$val+=decrypt($D['amount6']);
					for($y=1;$y<=50;$y++){
						if(strtolower($D['desc'.$y])=="pph21"){
							$val_pph21+=decrypt($D['amount'.$y]);
						}
					}
					
				}
				$TOTAL_VAL+=$val;
				$TOTAL_PPH21+=$val_pph21;
			?>
			<strong><?php
				echo $val;
			?></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>
				<?php
					echo $val_pph21;
				?>
			</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			2.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PENERIMA PENSIUN BERKALA
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-02
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			-
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			3.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PEGAWAI TIDAK TETAP ATAU TENAGA KERJA LEPAS
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-03
		</td>
		<?php
			$S="select count(tbempinfa.empid) as ttl from tbpayprocessa INNER JOIN tbempinfa ON tbpayprocessa.empid=tbempinfa.empid where empstsid = '1,Contract'";
			$Q=sql_query($S);
			$D=sql_fetch_array($Q);
			$TOTAL_TTL+=$D['ttl'];
		?>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong><?php echo $D['ttl'];?></strong>
		</td>
		<?php
			$S="select * from tbpayprocessa INNER JOIN tbempinfa ON tbpayprocessa.empid=tbempinfa.empid where empstsid = '1,Contract' and LEFT(datefr,7)='".getMyCookies("yearfr")."-".getMyCookies("monthfr")."'";
			$Q=sql_query($S);
			while($D=sql_fetch_array($Q)){
				$val+=decrypt($D['amount6']);
				for($y=1;$y<=50;$y++){
					if(strtolower($D['desc'.$y])=="pph21"){
						$val_pph21_contract+=decrypt($D['amount'.$y]);
					}
				}
				
			}
			$TOTAL_PPH21+=$val_pph21_contract;
		?>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong><?php echo $val_pph21_contract;?></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			4.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			BUKAN PEGAWAI:
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;" rowspan="6">
			
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			4a. DISTRIBUTOR MULTILEVEL MARKETING (MLM)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-04
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		
		<td align="center" style="font-size:9px; padding: 5px;">
			4b. PETUGAS DINAS LUAR ASURANSI 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-05
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		
		<td align="center" style="font-size:9px; padding: 5px;">
			4c. PENJAJA BARANG DAGANGAN
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-06
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		
		<td align="center" style="font-size:9px; padding: 5px;">
			4d. TENAGA AHLI 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-07
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		
		<td align="center" style="font-size:9px; padding: 5px;">
			4e. BUKAN PEGAWAI YANG MENERIMA IMBALAN YANG BERSIFAT<br/>
				BERKESINAMBUNGAN
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-08
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td align="center" style="font-size:9px; padding: 5px;">
			4f. BUKAN PEGAWAI YANG MENERIMA IMBALAN YANG TIDAK BERSIFAT<br/>
				BERKESINAMBUNGAN 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-09
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			5.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			ANGGOTA DEWAN KOMISARIS ATAU DEWAN PENGAWAS YANG TIDAK <br/>
			MERANGKAP SEBAGAI PEGAWAI TETAP 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-10
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			6.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			MANTAN PEGAWAI YANG MENERIMA JASA PRODUKSI,TANTIEM, BONUS ATAU <br/>
			IMBALAN LAIN
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-11
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			7.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PEGAWAI YANG MELAKUKAN PENARIKAN DANA PENSIUN
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-12
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			8.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PESERTA KEGIATAN
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-13
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			9.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PENERIMA PENGHASILAN YANG DIPOTONG PPh PASAL 21 TIDAK FINAL<br/>
			LAINNYA
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-100-99
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			10.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PEGAWAI/PEMBERI JASA/PESERTA KEGIATAN/PENERIMA PENSIUN BERKALA<br/>
			SEBAGAI WAJIB PAJAK LUAR NEGERI 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			27-100-99
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>-</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			11.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			JUMLAH (PENJUMLAHAN ANGKA 1 S.D. 10)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>
				<?php
					echo $TOTAL_TTL;
				?>
			</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>
				<?php
					echo $TOTAL_VAL;
				?>
			</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>
				<?php
					echo $TOTAL_PPH21;
				?>
			</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px; background-color:#ccc;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px; background-color:#ccc;" colspan="4">
			PENGHITUNGAN PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR
		</td>
		<td align="center" style="font-size:9px; padding: 5px; background-color:#ccc;">
			JUMLAH (Rp)
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			12.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="4">
			STP PPh PASAL 21 DAN/ATAU PASAL 26 (HANYA POKOK PAJAK)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr> 
		<td  align="center" style="font-size:9px; padding: 5px;">
			13. 
		</td>
		<td align="center" style="font-size:8px; padding: 5px;" colspan="4">
			<table cellpadding="5px;">
				<tr>
					<td colspan="16"> 
						KELEBIHAN PENYETORAN PPh PASAL 21 DAN/ATAU PASAL 26 DARI: 
					</td>
				</tr>
				<tr>
					<td style="font-size:8px;">MASA PAJAK :</td>
					<td style="width:19px; height:10px; border:solid 1px black;"></td>
					<td style="width:19px; height:10px; border:solid 1px black;"></td>
					<td style="width:19px; height:10px; border:solid 1px black;"></td>
					<td style="width:19px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="width:18px; height:10px; border:solid 1px black;"></td>
					<td style="font-size: 8px; color:#0CF;">
						B.02 
					</td>
					<td style="font-size: 8px;  color:#0CF; border-right:solid 1px black; border-bottom:solid 1px black; border-right:solid 1px black; border-left:solid 1px black; width:100px;">
						
					</td>
					<td style="font-size: 8px; color:#0CF;">
						B.03
					</td>
				</tr>
				<tr>
					<td style="font-size:8px;"></td>
					<td style="width:19px; height:10px; ">01</td>
					<td style="width:19px; height:10px; ">02</td>
					<td style="width:19px; height:10px; ">03</td>
					<td style="width:19px; height:10px; ">04</td>
					<td style="width:18px; height:10px; ">05</td>
					<td style="width:18px; height:10px; ">06</td> 
					<td style="width:18px; height:10px; ">07</td>
					<td style="width:18px; height:10px; ">08</td>
					<td style="width:18px; height:10px; ">09</td>
					<td style="width:18px; height:10px; ">10</td>
					<td style="width:18px; height:10px; ">11</td>
					<td style="width:18px; height:10px; ">12</td>
					<td style="font-size: 8px;" colspan="3">
						TAHUN KALENDER [yyyy] 
					</td> 
					
				</tr>
			</table>
		</td>
		
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			14.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="4">
			JUMLAH (ANGKA 12 + ANGKA 13)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			15.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="4">
			PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR (ANGKA 11 KOLOM 6 - ANGKA 14)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="4">
			LANJUTKAN PENGISIAN PADA ANGKA 16 & 17 APABILA SPT PEMBETULAN DAN/ATAU PADA ANGKA 18 APABILA PPh LEBIH DISETOR
		</td>
		<td align="center" style="font-size:9px; padding: 5px; background-color:#ccc;2">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			16.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="4">
			PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR PADA SPT YANG DIBETULKAN<br/>
			(PINDAHAN DARI BAGIAN B ANGKA 15 DARI SPT YANG DIBETULKAN) 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			17.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="4">
			PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR KARENA PEMBETULAN (ANGKA 15 - ANGKA 16)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			18.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;" colspan="5">
			PPh PASAL 21 DAN/ATAU PASAL 26 YANG KURANG (LEBIH) DISETOR KARENA PEMBETULAN (ANGKA 15 - ANGKA 16)
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;" colspan="6">
			<table>
				<tr>
					<td>
						<strong>NPWP PEMOTONG</strong>
					</td>
					<td>:</td>
					<td style="border-bottom:solid 1px black;">
						<?PHP
							$exp=explode(".", $npwp);
							
							echo "<strong>" . $exp[0] . "</strong>";
						?>
					</td>
					<td>-</td>
					<td style="border-bottom:solid 1px black;"></td>
					<td><-</td>
					<td style="border-bottom:solid 1px black;"></td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<br />
<span style="font-size:10px"><strong>C. OBJEK PAJAK FINAL</strong></span><br />
<table cellspacing="0" cellpadding="0" border="1" style="border: 1px solid #000; border-collapse: collapse;">
	<tr>
		<td  align="center" style="font-size:9px;">
			<strong>NO</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>PENERIMA PENGHASILAN</strong>
		</td>
		<td align="center"  style="font-size:9px; padding: 5px;">
			<strong>KODE OBJEK <BR/> PAJAK</strong>
		</td>
		<td align="center"  style="font-size:9px; padding: 5px;">
			<strong>JUMLAH <BR/> PENERIMA<BR/>PENGHASILAN</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>JUMLAH PENGHASILAN<BR/>BRUTO (Rp)</strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong>JUMLAH PAJAK<BR/> DIPOTONG (Rp)</strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			(1)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(2)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(3)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(4)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(5)
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			(6)
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			1.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PENERIMA UANG PESANGON YANG DIBAYARKAN SEKALIGUS
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-401-01
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			2.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PENERIMA UANG MANFAAT PENSIUN, TUNJANGAN HARI TUA ATAU JAMINAN<BR/>
			HARI TUA DAN PEMBAYARAN SEJENIS YANG DIBAYARKAN SEKALIGUS 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-401-02
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			3.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PEJABAT NEGARA, PEGAWAI NEGERI SIPIL, ANGGOTA TNI/POLRI DAN<BR/>
			PENSIUNAN YANG MENERIMA HONORARIUM DAN IMBALAN LAIN YANG<BR/>
			DIBEBANKAN KEPADA KEUANGAN NEGARA/DAERAH
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-402-01
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;">
			4.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			PENERIMA PENGHASILAN YANG DIPOTONG PPh PASAL 21 FINAL LAINNYA
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			21-499-99
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
	<tr>
		<td  align="center" style="font-size:9px; padding: 5px;" rowspan="6">
			5.
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			JUMLAH BAGIAN C (PENJUMLAHAN ANGKA 1 S.D. 5) 
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
		<td align="center" style="font-size:9px; padding: 5px;">
			<strong></strong>
		</td>
	</tr>
</table>
<br />
<span style="font-size:10px"><strong>D. LAMPIRAN</strong></span><br />
<br />
<table cellpadding="0" cellspacing="0" style="border:solid 1px black;">
	<tr>
		<td style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>1.</td>
					<td>FORMULIR 1721 - I</td>
					<td></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					A.01
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.02
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
		<td width="17" height="7" style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>5.</td>
					<td>FORMULIR 1721 - IV</td>
					<td width="195px;"></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					D.09
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.10 
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>2.</td>
					<td>FORMULIR 1721 - I</td>
					<td></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					A.01
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.02
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
		<td width="17" height="7" style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>6.</td>
					<td>FORMULIR 1721 - IV</td>
					<td width="160px;"></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					D.09
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.10 
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>	
	</tr>
	<tr>
		<td style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>3.</td>
					<td>FORMULIR 1721 - I</td>
					<td></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					A.01
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.02
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
		<td width="17" height="7" style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>7.</td>
					<td>FORMULIR 1721 - IV</td>
					<td width="160px;"></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					D.09
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.10 
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td  style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>4.</td>
					<td>FORMULIR 1721 - I</td>
					<td></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					A.01
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.02
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
		<td style="border:solid 1px black; padding:5px;">
			<table cellpadding="0" cellspacing="0">
				<tr>
					<td height="2px;" width="15px;" rowspan="2" style="border:solid 1px black; "></td>
					<td>8.</td>
					<td>FORMULIR 1721 - IV</td>
					<td width="160px;"></td>
					<td></td>
					<td>LEMBAR</td>
				</tr>
				<tr>
					<td height="1px;" width="15px;" style="font-size: 8px;  color:#0CF;">
					D.09
					</td>
					<td style="font-size: 8px;">
						(untuk Satu Masa Pajak)
					</td>
					<td style="font-size: 8px;  color:#0CF;">
					D.10 
					</td>
					<td width="25px;" style="border-bottom:solid 1px black;">
					
					</td>
					<td></td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<br />
<span style="font-size:10px"><strong>E. PERNYATAAN DAN TANDA TANGAN PEMOTONG</strong></span><br />
<br />
<table cellspacing="0" cellpadding="0" style="border:solid 1px black;">
	<tr>
		<td colspan="2" align="center" style="border:solid 1px black;">
			Dengan menyadari sepenuhnya atas segala akibatnya termasuk sanksi-sanksi sesuai dengan ketentuan yang berlaku, saya menyatakan
			bahwa apa yang telah saya beritahukan di atas beserta lampiran-lampirannya adalah benar, lengkap dan jelas.
		</td>
	</tr>
	<tr>
		<td>
			<table>
				<tr>
					<td style="padding:5px;">1.</td>
					<td style="padding:5px;">
						<table>
							<tr>
								<td style="border:solid 1px black;" width="5px;" height="5px;">
								X	
								</td>
								<td style="font-size: 8px;  color:#0CF;">
									E.01
								</td>
								<td>
									PEMOTONG
								</td>
							</tr>
						</table>
					</td>
					<td style="padding:5px;">
						<table>
							<tr>
								<td style="border:solid 1px black;" width="5px;" height="5px;">
								
								</td>
								<td style="font-size: 8px;  color:#0CF;">
									E.01
								</td>
								<td>
									KUASA
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td style="padding:5px;">2.</td>
					<td style="padding:5px;" colspan="2">
						NPWP : 	<label style="font-size: 8px; color:#0CF;">E.03</label>____________________-_________-________
					</td>
				</tr>
				<tr>
					<td style="padding:5px;">3.</td>
					<td style="padding:5px;" colspan="2">
						NAMA : 	<label style="font-size: 8px; color:#0CF;">E.03</label>____________________-_________-________
					</td>
				</tr>
				<tr>
					<td style="padding:5px;">4.</td>
					<td colspan="2" style="padding:5px;">
						TANGGAL : 	<label style="font-size: 8px; color:#0CF;">E.03</label>____________________-_________-________
					</td>
				</tr>
				<tr>
					<td style="padding:5px;">5.</td>
					<td colspan="2" style="padding:5px;">
						TEMPAT : 	<label style="font-size: 8px; color:#0CF;">E.03</label>____________________-_________-________
					</td>
				</tr>
			</table>
		</td>
		<td style="border:solid 1px black; padding:5px;">
			<table>
				<tr>
					<td>6.</td>
					<td>TANDA TANGAN:</TD>
				</tr>
				<TR>
					<td height="90px;"></td>
					<td></td>
				</TR>
				<tr>
					<td></td>
					<td></td>
				</tr>
				<tr>
					<td></td>
					<td></td>
				</tr>
				<tr>
					<td></td>
					<td>__________________________________</td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<?php

// } 

?>