<?php
	function tax_salary(){
		global $value; global $success; global $fail; global $LVL; global $companyid; global $cut1;
		global $cut2; 
		
		$letternum=date('YmdHis').$i;
		$empid=$value[1];
		$name=$value[2];
		
		list($Y, $M, $D)=explode("-", formatDate($value[3]));
		$datefr=date("Y-m-d", mktime(0, 0, 0, $M - 1, $cut1, $Y));
		$datetl=date("Y-m-d", mktime(0, 0, 0, $M, $cut2, $Y));
		
		$ttlincome=floatval(str_replace(",", "", $value[4]));
		$annualincome=floatval(str_replace(",", "", $value[5]));
		$jobsupport=floatval(str_replace(",", "", $value[6]));
		$iurantht=floatval(str_replace(",", "", $value[7]));
		$bruto=floatval(str_replace(",", "", $value[8]));
		$ttlptkp=floatval(str_replace(",", "", $value[9]));
		$pkp=floatval(str_replace(",", "", $value[10]));
		$ypph2=floatval(str_replace(",", "", $value[11]));
		$ypph=floatval(str_replace(",", "", $value[12]));
		$pph21monthly=floatval(str_replace(",", "", $value[13]));
		$pph21bonus=floatval(str_replace(",", "", $value[14]));
		$pph21paid=floatval(str_replace(",", "", $value[15]));
		
		$query="SELECT `process` FROM `tbpaylockprocessa` WHERE `datefr`='{$datefr}' AND `datetl`='{$datetl}'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$lock=intval($r["process"]);
		
		if($M != 12 && $lock != 1){
			$query	="SELECT `empid` FROM `tbpayprocessa` WHERE `empid`='$empid' AND `datefr`='$datefr' AND 
					`datetl`='$datetl' AND `processpay`='sly'";
			$mysql	=sql_query($query);
			$num	=sql_num_rows($mysql);
			
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid' AND `companyid`='$companyid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
		
			$query="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$empid' AND `datet` <= '$datetl' ORDER BY 
					`datet` DESC";
			$mysql2=sql_query($query);
			$r2=sql_fetch_array($mysql2);
		
			$query="SELECT * FROM `tbpayparama` WHERE `taxarea`='{$r["astekcalc"]}' AND `datetl` <= '$datetl' ORDER BY 
					`datet` DESC";
			$mysql3=sql_query($query);
			$r3=sql_fetch_array($mysql3);
			
			$name=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
			
			$ptkpwp=$r3["yptkp"];
			$ptkpallw=$ttlptkp - $ptkpwp;
			
			if($num == 0){
				$INS1="`empid`, `name`, `leveltrk`, `pph21param`, `empsts`, `deptid`, `titleid`, `datefr`, 
						`datetl`, `processpay`, `maritalsts`, `incometxth`, `ptkpbiayajbt`, `deducbtx`, `bruto`, 
						`annual_income`, `ptkpwpsendiri`, `ptkptunjangan`, `ptkptotal`, `pkp`, `pph21annual`, 
						`pph21annual2`, `pph21bonus`, `pph21monthly`, `pph21paid`, `pph21prev`, `iuran_tht`";
				$INS2="'{$r["empid"]}', '{$name}', '{$r["paygrpid"]}', '{$r["astekcalc"]}', '{$r["empstsid"]}', 
						'{$r["deptid"]}', '{$r["titleid"]}', '{$datefr}', '{$datetl}', 'sly', '{$r2["maritalcid"]}', 
						'" . encrypt($ttlincome) . "', '" . encrypt($jobsupport) . "', '" . encrypt($iurantht) . "', 
						'" . encrypt($bruto) . "', '" . encrypt($annualincome) . "', '" . encrypt($ptkpwp) . "', 
						'" . encrypt($ptkpallw) . "', '" . encrypt($ttlptkp) . "', '" . encrypt($pkp) . "', 
						'" . encrypt($ypph) . "', '" . encrypt($ypph2) . "', '" . encrypt($pph21bonus) . "', 
						'" . encrypt($pph21monthly) . "', '" . encrypt($pph21paid) . "', '" . encrypt(0) . "', 
						'" . encrypt($iurantht) . "'";
				
				$query="INSERT INTO `tbpayprocessa` ({$INS1}) VALUES ({$INS2})";
			} else {
				$query="UPDATE `tbpayprocessa` SET `empid`='{$r["empid"]}', `name`='{$name}', `leveltrk`='{$r["paygrpid"]}', 
					 `pph21param`='{$r["astekcalc"]}', `empsts`='{$r["empstsid"]}', `deptid`='{$r["deptid"]}', `titleid`=
					 '{$r["titleid"]}', `datefr`='{$datefr}', `datetl`='{$datetl}', `processpay`='sly', `maritalsts`=
					 '{$r2["maritalcid"]}', `incometxth`='" . encrypt($ttlincome) . "', `ptkpbiayajbt`='" . encrypt($jobsupport) . 
					 "', `deducbtx`='" . encrypt($iurantht) . "', `iuran_tht`='" . encrypt($iurantht) . "', `bruto`='" . 
					 encrypt($bruto) . "', `annual_income`='" .  encrypt($annualincome) . "', `ptkpwpsendiri`='" . 
					 encrypt($ptkpwp) . "', `ptkptunjangan`='" .  encrypt($ptkpallw) . "', `ptkptotal`='" . encrypt($ttlptkp) . 
					 "', `pkp`='" .  encrypt($pkp) . "', `pph21annual`='" . encrypt($ypph) . "', `pph21annual2`='" . 
					 encrypt($ypph2) . "', `pph21bonus`='" . encrypt($pph21bonus) . "', `pph21monthly`='" . encrypt($pph21monthly) 
					 . "', `pph21paid`='" . encrypt($pph21paid) . "', `pph21prev`='" . encrypt(0) . "' WHERE `empid`='$empid' 
					 AND `datefr`='$datefr' AND `datetl`='$datetl' AND `processpay`='sly'";
			}
			
			$mysql=sql_query($query);
				
			if(sql_error($mysql))
				$fail++;
			else
				$success++;
		} else {
			$fail++;
		}
	}