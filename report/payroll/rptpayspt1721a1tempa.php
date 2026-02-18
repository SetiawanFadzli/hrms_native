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
	
	$koneksi=sql_connect($server, $user, $pass);
	$pilih_db=sql_select_db($DB, $koneksi);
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
	
	$dateend="'" . $yearfr . "-12-" . $cut2 . "'";	
	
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
		b.`taxid`, b.`empstsid`, b.`maritalcid`, b.`astekcalc`, b.`hiredate`, b.`resigndate`, b.`paygrpid`, b.`astekcalc`, a.* 
		FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE (b.`companyid`='$companyids') and 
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
		
		$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $r["astekcalc"] . "' AND `datefr`<='".$r["datetl"]."' AND `datetl`>='".$r["datetl"]."'"; 
		$mysql=sql_query($query);
		$rs=sql_fetch_array($mysql);
		
		$EMP[$r["empid"]]["ttlnetto"]=floatval(decrypt($r["incometxth"]));
		$EMP[$r["empid"]]["job"]=$EMP[$r["empid"]]["ttlnetto"] * (5 / 100);
		if($EMP[$r["empid"]]["job"] > $rs["yposalwamo"]) $EMP[$r["empid"]]["job"]=$rs["yposalwamo"];
		$EMP[$r["empid"]]["ttlbruto"]=$EMP[$r["empid"]]["job"] + $EMP[$r["empid"]]["jhtbruto"];
		$EMP[$r["empid"]]["pphbefore"]=round($EMP[$r["empid"]]["taxbefore"]);
	}
	
	function rateTax($taxarea, $pkp_mirror){
		global $dateend;
		
		$ypph=0;
		$sql=@mysql_query("SELECT * FROM `tbpayparama` WHERE `taxarea`='" . $taxarea . "' AND `datefr`<='$dateend' AND `datetl`>='$dateend'");	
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
	foreach($EMP as $key => $val){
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
    <td align="center" valign="top" width="200">
    	<?php
			$logo="report/payroll/logo.jpg";
		?>
    	<img style="margin-bottom: 6px;" height="75" width="75" src="<?php echo $logo; ?>"> 
        <br />
        <strong>KEMENTRIAN KEUANGAN RI<br />
        DIREKTORAT JENDRAL PAJAK</strong>
    </td>
    <td>
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="margin: 0; padding: 0;">
                <table cellpadding="0" cellspacing="0" width="580">
                  <tr>
                    <td style="font-size:14px; font-weight: bold;border-right:solid 1px #000; border-left:solid 1px #000;" align="center" width="330" valign="top">
                        BUKTI PEMOTONGAN PAJAK PENGHASILAN<br />				
                        PASAL 21 BAGI PEGAWAI TETAP ATAU<br />
                        PENERIMA PENSIUN ATAU TUNJANGAN HARI<br />
                        TUA/JAMINAN HARI TUA BERKALA
                    </td>
                    <td align="right" width="230" valign="top">
                        <table cellpadding="1" cellspacing="2" align="right">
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
                              <p style="font-size: 9px; text-align: left;">
                                  Lembar ke-1 : Untuk Penerima Penghasilan<br />
                                  Lembar ke-2 : Untuk Pemotong
                              </p>
                              </td>
                          </tr>
                        </table>
                    </td>
                  </tr>
                </table>
            </td>
          </tr>
          <tr>
            <td style="margin: 0; padding: 0;">
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="border: 1px solid #000; border-top: none; border-bottom: none;" height="8" width="330">
                    
                    </td>
                    <td width="90"></td>
                    <td rowspan="2" width="135" valign="top">
                        <table cellpadding="0" cellspacing="0" align="center">
                          <tr>
                            <td align="center" style="font-size: 9px; padding-top: 3px;">
                                <strong>MASA PEROLEHAN<br />PENGHASILAN [mm - mm]</strong>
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
							
                            if (substr($r['resigndate'], 0, 4) != $yearfr){
                                $masa2=12;
                            }else{
                                $masa2=substr($r['resigndate'], 5, 2) + 0;
                            }
                          ?>
                          <tr>
                            <td style="font-size: 9px;">
                                <span style="font-size:8px; color:#0CF;">H-02</span> &nbsp;&nbsp; <?php echo $masa;?> - <?php echo $masa2;?>
                            </td>
                          </tr>
                        </table>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="2" style="border: 1px solid #000; border-bottom: none;" height="25">
                        <table cellpadding="0" cellspacing="0">
                          <tr>
                            <td style="font-size:12px; padding-left: 8px;"><strong>NOMOR :</strong></td>
                            <td style="font-size:8px; padding-top: 6px; color:#0CF;">H.01</td>
                            <td style="font-size:13px;" align="center" width="22">
                                1
                             </td>
                            <td style="font-size:16px;">
                                <strong>.</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="22">
                                1
                             </td>
                            <td style="font-size:16px; padding: 0 5px;">
                                <strong>-</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="35">
                                
                             </td>
                            <td style="font-size:16px; padding: 0 5px;">
                                <strong>.</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="35">
                                
                             </td>
                            <td style="font-size:16px; padding: 0 5px;">
                                <strong>-</strong>
                             </td>
                            <td style="font-size:13px;" align="center" width="150">
                                
                             </td>
                          </tr>
                          <tr>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                             <td></td>
                            <td></td>
                            <td style="border-top: 1px solid #000;"></td>
                            <td></td>
                            <td style="border-top: 1px solid #000;"></td>
                            <td></td>
                            <td style="border-top: 1px solid #000;"></td>
                          </tr>
                        </table>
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
  <tr>
    <td height="20" colspan="2" style="padding: 0; margin: 0;">
    	<table cellpadding="0" cellspacing="0" style="border: solid 1px #000; padding: 5px 10px 0 5px;">
          <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="60" style="font-size:10px; font-weight: bold;">
                        NPWP<br />PEMOTONG
                    </td>
                    <td width="5" style="font-size:12px; font-weight: bold;">
                        :
                    </td>
                    <td width="20" style="font-size:8px; color: #0CF; padding-top: 8px;">
                        H.03
                    </td>
                    <td width="170" style="font-size:12px;" align="left">
                        <?php
                        	$exps=explode("-", $npwp);
							
							echo "<strong>" . $exps[0] . "</strong>";
                        ?>
                    </td>
                    <td width="10" style="font-size:14px;" align="center">
                        -
                    </td>
                    <td width="50" style="font-size:12px;" align="left">
                        <?php
                        	$exp=explode(".", $exps[1]);
							
							echo "<strong>" . $exp[0] . "</strong>";
                        ?>
                    </td>
                    <td width="3" style="font-size:14px;">
                        <strong>.</strong>
                    </td>
                    <td width="50" style="font-size:12px;" align="left">
                        <?php							
							echo "<strong>" . $exp[1] . "</strong>";
                        ?>
                    </td>
                  </tr>
                  <tr style="height:1px; overflow: hidden;">
                    <td colspan="3"></td>
                    <td style="border-top: 1px solid #000;"></td>
                    <td></td>
                    <td style="border-top: 1px solid #000;"></td>
                    <td></td>
                    <td style="border-top: 1px solid #000;"></td>
                  </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table cellpadding="0" cellspacing="0">
                  <tr>
                    <td width="60" style="font-size:10px; font-weight: bold;">
                        NAMA<br />PEMOTONG
                    </td>
                    <td width="5" style="font-size:12px; font-weight: bold;">
                        : 
                    </td>
                    <td width="20" style="font-size:8px; color: #0CF; padding-top: 8px;">
                        H.04
                    </td>
                    <td width="661" style="font-size:12px;">
                        <strong><?php echo $fullname; ?></strong>
                    </td>
                  </tr>
                  <tr>
                    <td colspan="3" style="height:1px;"></td>
                    <td style="border-top: 1px solid #000;"></td>
                  </tr>
                </table>
            </td>
          </tr>
		</table>
    </td>
  </tr>
</table>

<br />
<span style="font-size:10px"><strong>A. IDENTITAS PENERIMA PENGHASILAN YANG DIPOTONG</strong></span><br />
<table style="border:solid 1px #000; margin: 0; padding: 0 0 5px 0;" cellspacing="0" cellpadding="0">	
  <tr>
    <td style="font-size: 9px; padding: 5px 4px 5px 10px;"><strong>1.</strong></td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" width="48"><strong>NPWP</strong></td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" width="7" align="center"><strong>:</strong></td>
    <td style="font-size: 8px; padding: 20px 0 5px 0; color:#0CF;" width="15">A.01</td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" width="322">
        <table cellpadding="0" cellspacing="0">
          <tr>
            <td style="border-bottom: 1px solid #000; font-size: 10px;" width="190" valign="bottom" align="left"> 
				<?php
                    $exps=explode("-", $EMP[$key]["npwp"]);
                    
                    echo "&nbsp; &nbsp;<strong>" . $exps[0] . "</strong>";
                ?>
            </td>
            <td style="font-size: 14px;"><strong>-</strong></td>
            <td style="border-bottom: 1px solid #000; font-size: 10px;" width="50" valign="bottom" align="left">
				<?php
                    $exp=explode(".", $exps[1]);
                    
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
    <td style="font-size: 9px; padding: 5px 4px 5px 20px;"><strong>6.</strong></td>
    <td style="font-size: 9px; padding: 5px 0 5px 0;" colspan="5"><strong>STATUS / JUMLAH TANGGUNGAN KELUARGA UNTUK PTKP</strong></td>
  </tr>	
  <tr>
    <td style="font-size: 9px; padding: 0 4px 0 10px;"><strong>2.</strong></td>
    <td style="font-size: 9px;"><strong>NIK/NO<br />PASPOR</strong></td>
    <td style="font-size:9px;" align="center" valign="bottom"><strong>:</strong></td>
    <td style="font-size:8px; color:#0CF; padding-top: 15px;" width="15">A.02</td>
    <td style="font-size: 10px; border-bottom: 1px solid #000;" valign="bottom">
    	&nbsp; &nbsp;<?php echo $key; ?>
    </td>
    <td style="font-size: 9px; padding: 0 4px 0 20px;"> </td>
    <td colspan="5">
    	<table cellpadding="0" cellspacing="0" style="margin: 0; padding: 0;">
          <tr>
            <td style="font-size: 9px;"><strong>K/</strong></td>
            <td width="25" style="font-size: 10px; padding-left: 3px;" valign="bottom">&nbsp; &nbsp;
			<?php
            	if($EMP[$key]["marital"] == "2,M0" || $EMP[$key]["marital"] == "3,M1" ||
				   $EMP[$key]["marital"] == "4,M2" || $EMP[$key]["marital"] == "5,M3"){
					echo substr($EMP[$key]["marital"], -1);
				}
			?>
            </td>
            <td width="40"></td>
            <td style="font-size: 9px;"><strong>TK/</strong></td>
            <td width="25" style="font-size: 10px; padding-left: 3px;" valign="bottom">
			<?php
            	if($EMP[$key]["marital"] == "1,S0" || $EMP[$key]["marital"] == "6,TK1" ||
				   $EMP[$key]["marital"] == "7,TK2" || $EMP[$key]["marital"] == "8,TK3"){
					echo substr($EMP[$key]["marital"], -1);
				}
			?>
            </td>
            <td width="40"></td>
            <td style="font-size: 9px;"><strong>HB/</strong></td>
            <td width="25"></td>
            <td></td>
          </tr>
          <tr>
            <td></td>
            <td style="border-bottom: 1px solid #000;"></td>
            <td style="font-size:8px; color:#0CF;">A.07</td>
            <td></td>
            <td style="border-bottom: 1px solid #000;"></td>
            <td style="font-size:8px; color:#0CF;">A.08</td>
            <td></td>
            <td style="border-bottom: 1px solid #000;"></td>
            <td style="font-size:8px; color:#0CF;">A.09</td>
          </tr>
        </table>
    </td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 0 4px 0 10px;"><strong>3.</strong></td>
    <td style="font-size: 9px;"><strong>NAMA</strong></td>
    <td style="font-size:9px;" align="center"><strong>:</strong></td>
    <td style="font-size:8px; color:#0CF; padding-top: 15px;" width="15">A.03</td>
    <td style="font-size: 10px; border-bottom: 1px solid #000;" valign="bottom">
    	&nbsp; &nbsp;<?php echo $EMP[$key]["name"]; ?>
    </td>
    <td style="font-size: 9px; padding: 0 4px 0 20px;"><strong>7.</strong></td>
    <td style="font-size: 9px;" width="80"><strong>NAMA JABATAN</strong></td>
    <td width="14" align="center" style="font-size: 9px;"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding-top: 15px;" width="20">A.10</td>
    <td width="178" style="font-size: 10px; border-bottom: 1px solid #000;" valign="bottom">
    	&nbsp; &nbsp;<?php echo strtoupper($EMP[$key]["position"]); ?>
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 8px 4px 0 10px;"><strong>4.</strong></td>
    <td style="font-size: 9px; padding-top: 8px;"><strong>ALAMAT</strong></td>
    <td style="font-size:9px; padding-top: 8px;" align="center"><strong>:</strong></td>
    <td style="font-size:8px; color:#0CF; padding-top: 23px;" width="15">A.04</td>
    <td style="font-size: 9px; padding-top: 8px; border-bottom: 1px solid #000;" valign="bottom">
    	&nbsp; &nbsp;
		<?php 
			if(strlen($EMP[$key]["address"]) > 66){ 
				$addrs=explode(" ", $EMP[$key]["address"]);
				$length=0;
				for($i=1; $i <= count($addrs); $i++){
					$length+=strlen($addrs[$i]) + (($i != 1)? 1: 0);
					if($length > 66){
						break;	
					} else {
						$rows=$i + 1;
						if ($i > 1) echo " ";
						echo $addrs[$i - 1]; 
					}
				}
			} else {
				echo $EMP[$key]["address"]; 
			}
		?>
    </td>
    <td style="font-size: 9px; padding: 8px 4px 0 20px;"><strong>8.</strong></td>
    <td style="font-size: 9px; padding-top: 8px;"><strong>KARYAWAN ASING</strong></td>
    <td width="14" align="center" style="font-size: 9px; padding-top: 8px;"><strong>:</strong></td>
    <td style="font-size: 8px; color:#0CF; padding: 8px 0 0 30px;" colspan="2">A.11
    <img src="report/payroll/border.png" width="23" height="18" />
    <strong><span style="font-size: 9px; color: #000;">&nbsp; YA</span></strong>
    </td>
    <td width="5"></td>
  </tr>
  <tr>
    <td style="padding: 0 4px 0 10px;"></td>
    <td></td>
    <td></td>
    <td style="font-size:8px;padding-top: 15px;"> </td>
    <td style="font-size: 9px; border-bottom: 1px solid #000;" valign="bottom">
    	&nbsp; &nbsp;
        <?php 
			if(strlen($EMP[$key]["address"]) > 66){ 
				for($i=$rows; $i <= count($addrs); $i++){
					if ($i > $rows) echo " ";
					echo $addrs[$i - 1]; 
				}
			}
		?>
    </td>
    <td style="font-size: 9px; padding: 0 4px 0 20px;"><strong>9.</strong></td>
    <td colspan="5">
    	<table cellspacing="0" cellspacing="0">
          <tr>
          	<td style="font-size: 9px;">
            	<strong>KODE NEGARA DOMISILI</strong>
            </td>
    		<td style="font-size:9px;" align="center">
            	<strong>:</strong>
            </td>
    		<td style="font-size: 8px; color:#0CF; padding-top: 15px;" width="17">A.12</td>
    		<td style="font-size: 10px; border-bottom: 1px solid #000;" width="50" align="center" valign="bottom">
    			
    		</td>
          </tr>
        </table>
    </td>
  </tr>
  <tr>
    <td style="font-size: 9px; padding: 10px 4px 0 10px;"><strong>5.</strong></td>
    <td colspan="10" style="padding: 10px 0 0 0;">
    	<table cellspacing="0" cellspacing="0">
          <tr>
          	<td style="font-size: 9px;">
            	<strong>JENIS KELAMIN</strong>
            </td>
    		<td style="font-size:9px;" align="center">
            	<strong>:</strong>
            </td>
    		<td style="font-size:8px; color:#0CF; " width="15">A.05</td>
    		<td style="font-size: 9px; padding: 0 10px 0 5px;">
    			<strong><img src="<?php if($EMP[$key]["gender"] == "1,Male") echo "report/payroll/xborder.png"; else echo "report/payroll/border.png"; ?>" width="23" height="18" /> &nbsp; LAKI-LAKI</strong>
    		</td>
    		<td style="font-size:8px; color:#0CF; " width="15">A.06</td>
    		<td style="font-size: 9px; padding: 0 10px 0 5px;">
    			<strong><img src="<?php if($EMP[$key]["gender"] != "1,Male") echo "report/payroll/xborder.png"; else echo "report/payroll/border.png"; ?>" width="23" height="18" /> &nbsp; PEREMPUAN</strong>
    		</td>
          </tr>
        </table>
    </td>
  </tr>
</table>

<br />
<span style="font-size:10px"><strong>B. RINCIAN PENGHASILAN DAN PENGHITUNGAN PPh PASAL 21</strong></span><br />
<table cellspacing="0" cellpadding="0" border="1" style="border: 1px solid #000; border-collapse: collapse;">
	<tr>
		<td colspan="2" align="center" width="545" style="font-size:9px; padding: 5px;"><strong>URAIAN</strong></td>
		<td align="center" width="188" style="font-size:9px; padding: 5px;"><strong>JUMLAH (Rp)</strong></td>
	</tr>
	<tr>
		<td colspan="2" align="left" style="padding:1px;">
			<table>
				<tr>
					<td style="font-size: 9px;">
						<strong>KODE OBJEK PAJAK &nbsp;&nbsp;&nbsp; :</strong>
					</td>
					<td width="10" height="10">
                    	<img src="report/payroll/xborder.png" width="23" height="18" />						
					</td>
					<td style="font-size: 9px;">
						<strong>21-100-01</strong>
					</td>
					<td width="10" height="10">
                    	<img src="report/payroll/border.png" width="23" height="18" />	
                    </td>
					<td style="font-size: 9px;">
						<strong>21-100-02</strong>
					</td>
					<td></td>
				</tr>	
			</table>
		</td>
		<td align="center" bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td colspan="2" align="left" style="font-size:9px; padding: 5px;"><strong>PENGHASILAN BRUTO :</strong></td>
		<td align="center" bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">1.</td>
		<td style="padding: 5px; font-size: 9px;">GAJI/PENSIUN ATAU THT/JHT</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["salary"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">2.</td>
		<td style="padding: 5px; font-size: 9px;">TUNJANGAN PPh</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["tax"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">3.</td>
		<td style="padding: 5px; font-size: 9px;">TUNJANGAN LAINNYA, UANG LEMBUR DAN SEBAGAINYA</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["allowance"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding:5px;"><span style="font-size: 9px;">4.</span></td>
		<td style="padding:5px;"><span style="font-size: 9px;">HONORARIUM DAN IMBALAN LAIN SEJENISNYA</span></td>
		<td style="padding: 5px; font-size: 9px;" align="right">0</td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">5.</td>
		<td style="padding: 5px; font-size: 9px;">PREMI ASURANSI YANG DIBAYAR PEMBERI KERJA</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["jhtnetto"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">6.</td>
		<td style="padding: 5px; font-size: 9px;">PENERIMAAN DALAM BENTUK NATURA DAN KENIKMATAN LAINNYA YANG DIKENAKAN PEMOTONGAN PPh PASAL 21</td>
		<td style="padding: 5px; font-size: 9px;" align="right">0</td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">7.</td>
		<td style="padding: 5px; font-size: 9px;">TANTIEM, BONUS, GRATIFIKASI, JASA PRODUKSI DAN THR</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["bonus"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">8.</td>
		<td style="padding: 5px; font-size: 9px;">JUMLAH PENGHASILAN BRUTO (1 S.D.7)</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["ttlnetto"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td colspan="2" style="padding: 5px; font-size: 9px;"><strong>PENGURANGAN :</strong></td>
		<td bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">9.</td>
		<td style="padding: 5px; font-size: 9px;">BIAYA JABATAN/BIAYA PENSIUN</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["job"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">10.</td>
		<td style="padding: 5px; font-size: 9px;">IURAN PENSIUN ATAU IURAN THT/JHT</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["jhtbruto"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">11.</td>
		<td style="padding: 5px; font-size: 9px;">JUMLAH PENGURANGAN (9 S.D 10)</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["ttlbruto"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td colspan="2" style="padding: 5px; font-size: 9px;"><strong>PENGHITUNGAN PPh PASAL 21 :</strong></td>
		<td bgcolor="#CCC"></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">12.</td>
		<td style="padding: 5px; font-size: 9px;">JUMLAH PENGHASILAN NETO (8-11)</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
			<?php echo number_format($EMP[$key]["ttlnetto"] - $EMP[$key]["ttlbruto"], 0, ".", ","); ?>
        </td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">13.</td>
		<td style="padding: 5px; font-size: 9px;">PENGHASILAN NETO MASA SEBELUMNYA</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["netbefore"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">14.</td>
		<td style="padding: 5px; font-size: 9px;">JUMLAH PENGHASILAN NETO UNTUK PENGHITUNGAN PPh PASAL 21 (SETAHUN/DISETAHUNKAN)</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
		<?php 
			$net=round($EMP[$key]["ttlnetto"]) - round($EMP[$key]["ttlbruto"]); 
			
			echo number_format($net, 0, ".", ",");
		?>
        </td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">15.</td>
		<td style="padding: 5px; font-size: 9px;">PENGHASILAN TIDAK KENA PAJAK (PTKP)</td>
		<td style="padding: 5px; font-size: 9px;" align="right"><?php echo number_format($EMP[$key]["ptkp"], 0, ".", ","); ?></td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">16.</td>
		<td style="padding: 5px; font-size: 9px;">PENGJASILAN KENA PAJAK SETAHUN/DISETAHUNKAN (14 - 15)</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
		<?php 
			$pkp=$net - round($EMP[$key]["ptkp"]);
			
			echo number_format($pkp, 0, ".", ","); 
		?>
        </td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">17.</td>
		<td style="padding: 5px; font-size: 9px;">PPh PASAL 21 ATAS PENGHASILAN KENA PAJAK SETAHUN/DISETAHUNKAN</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
        <?php 
			$tax=rateTax($EMP[$key]["astekcalc"], $pkp);
			echo number_format($tax, 0, ".", ",");
		?>
        </td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">18.</td>
		<td style="padding: 5px; font-size: 9px;">PPh PASAL 21 YANG TELAH DIPOTONG MASA SEBELUMNYA</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
        <?php 
			echo number_format($EMP[$key]["pphbefore"], 0, ".", ",");
		?>
        </td>
	</tr>
	<tr>
		<td style="padding: 5px; font-size: 9px;">19.</td>
		<td style="padding: 5px; font-size: 9px;">PPh PASAL 21 TERUTANG</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
        <?php 
			$pphpaid=$tax - $EMP[$key]["pphbefore"];
			if($pphpaid < 0) $pphpaid=0;
			echo number_format($pphpaid, 0, ".", ",");
		?>
        </td>
	</tr>
	<tr>
		<td style="padding:5px; font-size: 9px;">20.</td>
		<td style="padding:5px; font-size: 9px;">PPh PASAL 21 DAN PPh PASAL 26 YANG TELAH DIPOTONG DAN DILUNASI</td>
		<td style="padding: 5px; font-size: 9px;" align="right">
        <?php 
			echo number_format($pphpaid, 0, ".", ",");
		?>
        </td>
	</tr>
</table>
<br />
<span style="font-size:10px"><strong>C. IDENTITAS PEMOTONG</strong></span><br />
<table style="border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000; border-left:solid 1px #000;" cellpadding="0" cellspacing="0">
	<tr>
		<td style="font-size:9px; padding: 8px 3px 5px 8px;"><strong>1.</strong></td>
		<td style="font-size:9px; padding: 8px 0 5px 0;"><strong>NPWP</strong></td>
		<td style="font-size:9px;">:</td>
		<td style="font-size:8px; color:#0CF; padding: 8px 0 5px 0;">C.01</td>
		<td width="350" style="font-size:11px; padding: 8px 0 5px 0; border-bottom: 1px solid #000; letter-spacing: 0.3px;">&nbsp; &nbsp; <?php echo $advisorTaxId;?></td>
		<td></td>
		<td width="160" style="font-size:9px; padding-top: 8px;"><strong>3.TANGGAL & TANDA TANGAN</strong></td>
		<td rowspan="3">
			<table>
				<tr>
					<td style="border-top:solid 1px #000; border-right:solid 1px #000; border-bottom:solid 1px #000; border-left:solid 1px #000;" width="150" height="65" valign="middle" align="center"><?php if($advisorSignature != ""){ ?><img src="<?php echo $advisorSignature; ?>" height="60" /><?php } ?></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td style="font-size:9px; padding: 8px 3px 0 8px;"><strong>2.</strong></td>
		<td style="font-size:9px; padding: 8px 0 0 0;"><strong>NAMA</strong></td>
		<td style="font-size:9px; padding: 0 3px;">:</td>
		<td style="font-size:8px; color:#0CF; padding: 8px 0 5px 0;">C.02</td>
		<td style="font-size:12px; border-bottom: 1px solid #000;">&nbsp; &nbsp; <?php echo $advisorName;?></td>
		<td style="font-size:8px; color:#0CF; padding: 8px 0 0 10px;">C.03</td>
		<td valign="bottom">
        	<table cellpadding="0" cellspacing="0">
              <tr>
                <td style="border-bottom: 1px solid #000;" width="30"></td>
                <td>-</td>
                <td style="border-bottom: 1px solid #000;" width="30"></td>
                <td>-</td>
                <td style="border-bottom: 1px solid #000;" width="75"></td>
              </tr>
            </table>
        </td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td align="left" valign="top"><span style="font-size: 8px;"><strong>[dd - mm - yyyy]</strong></span></td>
	</tr>
</table>
<br /><br /><br /><br /><br />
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
<?php
}
?>