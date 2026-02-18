<?php
mysql_connect("localhost", "root", "123");
	mysql_select_db("hr_hrms_emi");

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
	$bgtd="background: #EDBB99;";
	$bgtdtotal="background: #C0C0C0;";
	$bgtdbatas="background: #FFFFFF;";
	#FFFFFF
	
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	$username=getMyCookies('keico_username');
	$periode=getMyCookies('periode');
	$grpreport=getMyCookies('grpreport');
	
	
	
	// echo "empi ".$empid;exit;
	
	
	
	// echo $DT1."--".$DT2;
	// EXIT;
	$output.="<table cellpadding=\"0\" cellspacing=\"0\">
			<tr>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 30px; $fw\">No.</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw\">USER ID</td>
				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brtb $wd $fw height: 25px;\">Full Name</td>
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Division</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Department</td>				
				<td align=\"center\" valign=\"middle\" style=\"$bg $brt $wd $fw\">Position</td>				
							
			</tr>";
	$query="SELECT * FROM `tbempinfa` WHERE `empstsid` <>'3,Not Active' ORDER BY `firstname` ASC";
	
	
	// echo $query;exit;
	$gt_perrecord=0;	
	$deptidfilter="";	
	$gtot_ot=0;
	$gtot_val_ot=0;
	$gtot_day_tran=0;
	$gtot_val_tran=0;
	$gtot_day_meal=0;
	$gtot_val_meal=0;
	$gtot_gt_record=0;
	$noUrut=0;		
	$mysql=mysql_query($query);
	while($r=mysql_fetch_array($mysql)){
		$noUrut++;
		list($dvid,$dvname)=explode(",",$r["divisionid"]);
		list($dpid,$dpname)=explode(",",$r['deptid']);
		list($poid,$poname)=explode(",",$r["positionid"]);
		list($ctid,$ctname)=explode(",",$r["empcatid"]);
		list($stid,$stname)=explode(",",$r['empstsid']);
		if($r['firsttitle']<>""){
			$firsttitle=$r['firsttitle'].".";
		}else{
			$firsttitle="";
		}

		
		if($r['edutitle']<>""){
			$edutitle=$r['edutitle'].".";
		}else{
			$edutitle="";
		}
		$output.="
			<tr>
				<td align=\"middle\" style=\"$brtbs $fn\">{$noUrut}</td>
				<td align=\"right\" style=\"$brtb $fs\">" . $r["empid"] . "</td>
				
				<td align=\"left\" style=\"$brtb\">". $firsttitle. $r["firstname"]." ".$r["midname"]." ".$r["lastname"] . $edutitle. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $dvname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $dpname. "</td>
				<td align=\"middle\" style=\"$brtb\">" . $poname. "</td>
				
			</tr>";
		
	}	
	$timefile=$from_years . sprintf("%02d", $from_month) . substr(str_replace(".", "", microtime(true)), 7);
	
	header("Content-Disposition: attachment; filename=Master Employee" . $timefile . ".xls");	
	header("Content-Type: application/vnd.ms-excel");
	
	echo $output;
