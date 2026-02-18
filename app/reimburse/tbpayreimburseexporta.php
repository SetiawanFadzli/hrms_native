<?php	
	set_time_limit(36000);
	include "function_file/function_cookies.php"; 
	require ("function_file/function_crypt.php");		
	require ("function_file/function_pass.php");		
	require ("function_file/function_cutoff.php");	
	
	$action=$_GET["action"];
	$files=$_GET["files"];
	$periode=$_GET["periode"];
	
	if($action != "download" || $files != "excell" || $periode == ""){
		echo "<script>window.location='benefit.php?menu=tbpaylistreimbursea.php';</script>";
		exit;	
	}
	
	$periodes=@explode("-", $periode);
	$Y=$periodes[0];
	$M=$periodes[1];
	
	$dateP=$Y . "-" . sprintf("%02d", $M);
	$datepicker=date("Y-m-d", mktime(0, 0, 0, $M - 1, $cut1, $Y));
	$datepicker2=date("Y-m-d", mktime(0, 0, 0, $M, $cut2, $Y));
	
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
	$bg="background: #FFF;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	
	header('Content-Type: application/vnd.ms-excel');	
	header('Content-Disposition: attachment; filename=Reimburse_(' . $dateP . ').xls');	
	$output="<table>
				<tr>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Employee ID</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 250px; $fw\">Name</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Tanggal</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Component</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Description</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Days</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Amount</td>
				</tr>";
			
	$N=0;
	
	$QUERY="SELECT TRIM(CONCAT(TRIM(CONCAT(`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) 
			AS `fullname`, `tbempinfa`.* FROM `tbempinfa` WHERE `empstsid`<>'3,Not Active' ORDER BY TRIM(CONCAT(TRIM(CONCAT(
			`tbempinfa`.`firstname`, ' ', `tbempinfa`.`midname`)), ' ', `tbempinfa`.`lastname`)) ASC";
	$MYSQL=mysql_query($QUERY);
	while($R=mysql_fetch_array($MYSQL)):
		$display=1;
		$resign=$R["resigndate"];
		if($resign == "") $resign="9999-99-99" ;
		
		if($resign <= $datepicker2) $display=0;
		
		$N0+=0;
		$N1+=0;
		$N2+=0;
		$N3+=0;
		
		if($display == 1){
			$output.="<tr>
					<td align=\"left\" style=\"$bg $bl $brb $fs\">". $R["empid"] ."</td>
					<td align=\"left\" style=\"$bg $brb\">". $R["fullname"] ."</td>
					<td align=\"center\" style=\"$bg $brb $fd\">". $datepicker2 ."</td>
					<td align=\"right\" style=\"$bg $brb $fs\">Other</td>
					<td align=\"right\" style=\"$bg $brb $fs\"></td>
					<td align=\"right\" style=\"$bg $brb $fn\">0</td>
					<td align=\"right\" style=\"$bg $brb $fn\">0</td>
				</tr>";
		}
	endwhile;
	
	$output.="</table>";
	
	echo $output;