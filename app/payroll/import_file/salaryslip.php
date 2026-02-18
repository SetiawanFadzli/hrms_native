<?php
	function salary_slip(){
		global $value; global $success; global $fail; global $LVL; global $companyid; global $cut1;
		global $cut2; global $header; global $yn; global $descr; global $amounts;
		
		$letternum=date('YmdHis').$i;
		$empid=$value[1];
		$name=$value[2];
		list($Y, $M, $D)=explode("-", formatDate($value[3]));
		$datefr=date("Y-m-d", mktime(0, 0, 0, $M - 1, $cut1, $Y));
		$datetl=date("Y-m-d", mktime(0, 0, 0, $M, $cut2, $Y));
		
		$query="SELECT `process` FROM `tbpaylockprocessa` WHERE `datefr`='{$datefr}' AND `datetl`='{$datetl}'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$lock=intval($r["process"]);
		
		if($M != 12 && $lock != 1){	
			$query="SELECT `empid` FROM `tbpayprocessa` WHERE `empid`='$empid' AND `datefr`='$datefr' AND 
					`datetl`='$datetl' AND `processpay`='sly'";
			$mysql=sql_query($query);
			$num=sql_num_rows($mysql);
			
			$query="SELECT * FROM `tbempinfa` WHERE `empid`='$empid' AND `companyid`='$companyid'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
		
			$query="SELECT * FROM `tbemptaxstatusa` WHERE `empid`='$empid' AND `datet` <= '$datetl' ORDER BY 
					`datet` DESC";
			$mysql2=sql_query($query);
			$r2=sql_fetch_array($mysql2);
			
			$name=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
			
			$inctx=0; $inctxth=0; $bruto=0;	$netto=0; $txnth=0;	$ntx=0;
			$disparr="1"; $pnarr="1"; $ptdarr="1"; $INS1=""; $INS2="";
			$UPD=""; $tempPARR=array(); $x=0;
			
			if($num == 0){
				$INS1="`empid`, `name`, `leveltrk`, `pph21param`, `empsts`, `deptid`, `titleid`, `datefr`, 
						`datetl`, `processpay`, `maritalsts`";
				$INS2="'{$r["empid"]}', '{$name}', '{$r["paygrpid"]}', '{$r["astekcalc"]}', '{$r["empstsid"]}', 
						'{$r["deptid"]}', '{$r["titleid"]}', '{$datefr}', '{$datetl}', 'sly', '{$r2["maritalcid"]}'";
			} else {
				$UPD="`empid`='{$r["empid"]}', `name`='{$name}', `leveltrk`='{$r["paygrpid"]}', `pph21param`=
					 '{$r["astekcalc"]}', `empsts`='{$r["empstsid"]}', `deptid`='{$r["deptid"]}', `titleid`=
					 '{$r["titleid"]}', `datefr`='{$datefr}', `datetl`='{$datetl}', `processpay`='sly'";
			}
		
			$query="SELECT `paygrpid` FROM `tbempinfa` WHERE `empid`='$empid'";
			$sql=sql_query($query);
			$r=sql_fetch_array($sql);
			$paygrp=$r["paygrpid"];
			
			if($paygrp != ""){
				$idx=3;
				foreach($header as $key => $items){
					$find=array_search($items, $descr[$paygrp]);
					
					$index=$idx + $key;
					
					if($find > 0){
						if($amounts[$paygrp][$find] > 0)
							$amount=$amounts[$paygrp][$find];
						else
							$amount=floatval(str_replace(",", "", $value[$index]));
							
						if($yn[$paygrp][$find] == "c"){
							$INS1.=", `desc{$key}`, `amount{$key}`";
							$INS2.=", '{$items}', '" . encrypt($amount) . "'";
							$UPD.=", `desc{$key}`='{$items}', `amount{$key}`='" . encrypt($amount) . "'";
						}
						
						if($LVL[$r["paygrpid"]]["parr"][$find] == "t"){
							$find2=array_search($items, $tempPARR);
							if($find2 == 0){
								$x++;
								$tempPARR[$x]=$items;
								$pnarr.="+";
								$parr="+";
							}else{ 
								$pnarr.="-";
								$parr="-";
							}
						} else {
							$parr=$LVL[$r["paygrpid"]]["parr"][$find];
							$pnarr.=$LVL[$r["paygrpid"]]["parr"][$find];
						}
				
						$disparr.=$LVL[$r["paygrpid"]]["disparr"][$find];						
						$ptdarr.=$LVL[$r["paygrpid"]]["tdarr"][$find];							
						$tx.=$LVL[$r["paygrpid"]]["taxarr"][$find];
						$txth.=$LVL[$r["paygrpid"]]["tharr"][$find];
						
						if($yn[$r["paygrpid"]][$find] == "-")
							$netto-=$amount;
						else if($LVL[$r["paygrpid"]][$find] == "+")
							$netto+=$amount;								
						
						if($txth == "c"){
							if($parr == "+" || strtolower($parr) == "t") $inctxth+=$amount;
						} else {
							if($parr == "+" || strtolower($parr) == "t") $inctxth+=$amount;
							if($tx == "c") $txnth+=$amount; else $ntx+=$amount;
						}
						
						if(strtolower($items) == "pph21"){
							$pph21=$amount;
						}
					}
				}
			}		
			
			if($num == 0){
				$INS1.=", `incometxth`, `incometxnth`, `incomentx`, `pph21monthly`, `pph21paid`, `netto`, 
						`pnarr`, `ptdarr`, `disparr`";
				$INS2.=", '" . encrypt($inctxth) . "', '" . encrypt($txnth) . "', '" . encrypt($ntx) . "', 
						'" . encrypt($pph21) . "', '" . encrypt($pph21) . "', '" . encrypt($netto) . 
						"', '{$pnarr}', '{$ptdarr}', '{$disparr}'";
				
				$query="INSERT INTO `tbpayprocessa` ({$INS1}) VALUES ({$INS2})";
			} else {
				$query="UPDATE `tbpayprocessa` SET $UPD, `incometxth`='" . encrypt($inctxth) . "', `incometxnth`='" . 
						encrypt($txnth) . "', `incomentx`='" . encrypt($ntx) . "', `pph21monthly`='" . 
						encrypt($pph21) . "', `pph21paid`='" . encrypt($pph21) . "', `netto`='" . encrypt($netto) . 
						"', `pnarr`='{$pnarr}', `ptdarr`='{$ptdarr}', `disparr`='{$disparr}' WHERE `empid`='$empid' 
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