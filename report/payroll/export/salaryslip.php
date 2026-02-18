<?php	
	$bl="border-left: 1px solid #666;";
	$br="border-right: 1px solid #666;";
	$bt="border-top: 1px solid #666;";
	$bb="border-bottom: 1px solid #666;";
	$bbs="border-bottom: 1px double #666;";
	$brtb="border: 1px solid #666;";
	$brtbs="border: 1px solid #666; $bbs";
	$brt=$br . " " . $bt;
	$brb=$br . " " . $bb;
	$brtb=$br . " " . $bt . " " . $bb;
	$bg="background: #CCC;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	
	$date1=date("d M Y", mktime(0, 0, 0, $from_month - 1, $cut1, $from_years));
	$date2=date("d M Y", mktime(0, 0, 0, $from_month, $cut2, $from_years));
	
	$DT1=date("Y-m-d", strtotime($date1));
	$DT2=date("Y-m-d", strtotime($date2));
	
	$count=0;
	$sqlquery="SELECT * FROM `tbpayleveltrka`";
	$Rquery=sql_query($sqlquery);
	while($data=sql_fetch_array($Rquery)){	
		$num=0;
		$plsDescTmp=array();
		$minDescTmp=array();
		for ($i=1; $i <= 50; $i++) {
			if($data["desc" . $i] != ""){
				if(substr($data["disparr"], $i, 1) == "c"){
					$num++;
					
					if(substr($data["parr"], $i, 1) == "+"){
						$plsDescTmp[$num]=$data["desc" . $i];
					} else if(strtolower(substr($data["parr"], $i, 1)) == "t"){
						$plsDescTmp[$num]=$data["desc" . $i];
						$minDescTmp[$num]=$data["desc" . $i];
					} else if(substr($data["parr"], $i, 1) == "-"){
						$minDescTmp[$num]=$data["desc" . $i];
					} 
				}
			}
		}
		
		if($num > $count){
			$count=$num;
			$plsDesc=$plsDescTmp;	
			$minDesc=$minDescTmp;		
		}
	}
	
	$output="<style>*{ margin: 0; padding: 0; font-family: tahoma, arial; font-size: 12px; }</style>";
	$output.="<span style=\"font-size: 14px; font-weight: bold;\">SALARY SLIP DETAILS</span><br />";
	$output.="<span style=\"font-size: 12px; font-weight: bold;\">PERIODE : $date1 TO $date2</span><br /><br />";
	
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">NIP</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 250px; $fw\">Name</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 285px; $fw\">Department</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb width: 185px; $fw\">Position</td>
				<td align=\"center\" valign=\"middle\" rowspan=\"2\" style=\"$bg $brtb $wd $fw\">Marital</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Type</td>
				<td align=\"center\" valign=\"middle\" colspan=\"".(count($plsDesc) + 1)."\" style=\"$bg $brtb $wd $fw height: 25px;\">Salary Income</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Total</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Income</td>
				<td align=\"center\" valign=\"middle\" colspan=\"".(count($minDesc))."\" style=\"$bg $brtb $wd $fw\">Salary Deduction</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">After</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Actual</td>
			</tr>
			<tr>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw height: 25px;\">Payment</td>";
			
	foreach($plsDesc as $index => $value){
		$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw font-size: 10px;\">" . $value . "</td>";
		
	}
	
	$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw font-size: 10px;\">Tunjangan PPH21</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Income</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Tax</td>";
			
	foreach($minDesc as $index => $value){
		$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw font-size: 10px;\">" . $value . "</td>";
		
	}
	
	$output.="	
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Deduction</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brb $wd $fw\">Payment</td>
			</tr>";
			
	$NO=0;
	
	$where="";
	
	if ($empid!=""){$where.=" and b.`empid`='$empid'";}
	if ($deptid!=""){$where.=" and b.`deptid`='$deptid'";}
	if ($titleid!=""){$where.=" and b.`titleid`='$titleid'";}
	
	if($process==1){
	$query="SELECT a.*, b.`typepayment` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='sly'{$where} ORDER BY a.`name` ASC";
	}
	if($process==2){
	$query="SELECT a.*, b.`typepayment` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='thr'{$where} ORDER BY a.`name` ASC";
	}
	if($process==3){
	$query="SELECT a.*, b.`typepayment` FROM `tbpayprocessa` a INNER JOIN `tbempinfa` b ON a.`empid`=b.`empid` WHERE 
			(a.`datefr`='$DT1' AND a.`datetl`='$DT2') AND a.`processpay`='bns'{$where} ORDER BY a.`name` ASC";
	}
			
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){
		$NO++;
		
		list($deptid, $deptname)=explode(",", $r["deptid"]);
		list($titleid, $titlename)=explode(",", $r["titleid"]);
		list($typepayid, $typepayname)=explode(",", $r["typepayment"]);
		
		$query="SELECT `maritalcid` FROM `tbemptaxstatusa` WHERE `empid`='" . $r["empid"] . "' AND `datet` <= '$DT2' 
				ORDER BY `datet` DESC";
		$sql=sql_query($query);
		$row=sql_fetch_array($sql);
		
		list($maritalid, $maritalname)=explode(",", $row["maritalcid"]);
		
		$output.="
			<tr>
				<td align=\"right\" style=\"$brtbs $fn\">{$NO}</td>
				<td align=\"left\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $r["name"] . "</td>
				<td align=\"left\" style=\"$brtb\">" . $deptname . "</td>
				<td align=\"left\" style=\"$brtb\">" . $titlename . "</td>
				<td align=\"center\" style=\"$brtb\">" . strtoupper($maritalname) . "</td>
				<td align=\"center\" style=\"$brtb\">" . ucfirst($typepayname) . "</td>";
				
		$ARRAY=array();
		$IDX=0;
		for($i = 1; $i <= 50; $i++){
			if($r["desc" . $i] != ""){
				$IDX++;
				$ARRAY["desc"][$IDX]=strtolower($r["desc" . $i]);	
				$ARRAY["amount"][$IDX]=floatval(decrypt($r["amount" . $i]));	
			}
		}
		
		$INCOME=0;
		
		foreach($plsDesc as $index => $value){
			$AMOUNT=$ARRAY["amount"][array_search(strtolower($value), $ARRAY["desc"])];
			$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;
			
			$INCOME+=$AMOUNT;
			
			$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";		
		}
		
		$AMOUNT=$ARRAY["amount"][array_search(strtolower("Tunjangan PPH21"), $ARRAY["desc"])];
		$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;
			
		$INCOME+=$AMOUNT;
		
		$AMOUNT=$ARRAY["amount"][array_search(strtolower("PPH21"), $ARRAY["desc"])];
		$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;
		
		$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>
				<td align=\"right\" style=\"$brb $fn\">" . $INCOME . "</td>";		
				
		$DEDUCT=0;		
		
		$AMOUNT=$ARRAY["amount"][array_search(strtolower("PPH21"), $ARRAY["desc"])];
		$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;		
				
		$DEDUCT+=$AMOUNT;
		
		$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";
				
		foreach($minDesc as $index => $value){
			$AMOUNT=$ARRAY["amount"][array_search(strtolower($value), $ARRAY["desc"])];
			$AMOUNT=intval($AMOUNT) == 0? 0: $AMOUNT;	
				
			$DEDUCT+=$AMOUNT;
			
			$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $AMOUNT . "</td>";		
			
		}
		
		if($DEDUCT > intval($DEDUCT / 100) * 100)
			$ACTUAL=(intval($DEDUCT / 100) * 100) + 100;
		else
			$ACTUAL=$DEDUCT;
	
		$output.="	
				<td align=\"right\" style=\"$brb $fn\">" . $DEDUCT . "</td>
				<td align=\"right\" style=\"$brb $fn\">" . $ACTUAL . "</td>
			</tr>";
	}
	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=salaryslip" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;