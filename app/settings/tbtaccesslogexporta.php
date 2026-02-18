<?php
	include "../../common/function/function.php";
	
	$myFile = "../../syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);

	$nama_server=$data[0];
	$nama_user=$data[1];
	$passmy=$data[2];
	$DBTYPE=$data[3];
	$DB=$data[4];
	
	$koneksi=sql_connect($nama_server, $nama_user, $passmy);
	$pilih_db=sql_select_db($DB, $koneksi);
	
	$datepicker=$_GET["date1"];	
	$datepicker2=$_GET["date2"];
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
	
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
	$bg="background: #CECECE;";
	$wd="width: 135px;";
	$wd2="width: 25px;";
	$wd3="width: 110px;";
	$fw="font-weight: bold;";
	$fn="mso-number-format:\#\,\#\#0";
	$fs="mso-number-format:\@";
	$fp="mso-number-format:0%";
	$fd="mso-number-format:dd\ mmmm\ yyyy";
	$ft="mso-number-format:hh\:mm\:ss";
	
	header('Content-Type: application/vnd.ms-excel');	
	header('Content-Disposition: attachment; filename=RD' . str_replace("-", "", $datepicker) . 'TO' . str_replace("-", "", $datepicker2) . '.xls');
	
	$output="<table>
				<tr>
					<td align=\"center\" valign=\"middle\" height=\"25\" style=\"$bg $brtbs $wd $fw\">Employee ID</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs width: 250px; $fw\">Name</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Date</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Time</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Status</td>
					<td align=\"center\" valign=\"middle\" style=\"$bg $brtbs $wd $fw\">Mode</td>
				</tr>";	
	
	$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname`, b.`datet`, b.`time`, b.`fk`, b.`nodeid`, 
			b.`mode` FROM `tbempinfa` a inner join `tbarawdata` b on a.`empid`=b.`empid` WHERE b.`datet` BETWEEN 
			'$datepicker' AND '$datepicker2' ORDER BY a.`firstname` ASC, a.`midname` ASC, a.`lastname` ASC";
	$mysql=sql_query($query);
	while($r=sql_fetch_array($mysql)){		
		$n++;
		
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
		$datet=date("d F Y", strtotime($r['datet']));
		$timet=$r['time'];
		$status=intval($r['fk']);
		$nid=$r['nodeid'];	
		$mode=$r['mode'];
		
		$query="select * from `tbtfka`";
		$exequery=sql_query($query);
		$row=sql_fetch_array($exequery);
		$status=$row['fk'.$status];			
		
		for($i=1;$i<=count($thisrowtext);$i++){
			$fnd=@strstr($thisrowtext[$i], $nid);
			if(!empty($fnd)){
				$nid="&nbsp;&nbsp;&nbsp;".str_replace($nid.",", "", $thisrowtext[$i]);
				break;
			}
		}
		
		if($mode ==  0) $status="OUT";
		
		/*mode 0 = "by CD2"
		  mode 1 = "by ID"
		  mode 2 = "by CD"
		  mode 3 = "by ID&CD"
		  mode 4 = "by FP"
		  mode 5 = "by ID&FP"
		  mode 6 = "by CD&FP"
		  mode 7 = "by ID&CD&FP"
		  mode 8 = "Access by Limit Time"
		  mode 9 = "Anti pass back"
		  mode 10 = "Time Zone"
		  mode 11 = "Area"
		 */  

		switch ($mode) {
			case 0:
				$mode="by CD2";
				break;
			case 1:
				$mode="by ID";
				break;
			case 2:
				$mode="by CD";
				break;
			case 3:
				$mode="by ID&CD";
				break;
			case 4:
				$mode="by FP";
				break;
			case 5:
				$mode="by ID&FP";
				break;
			case 6:
				$mode="by CD&FP";
				break;
			case 7:
				$mode="by ID&CD&FP";
				break;
			case 8:
				$mode="Access by Limit Time";
				break;
			case 9:
				$mode="Anti pass back";
				break;
			case 10:
				$mode="Time Zone";
				break;
			case 11:
				$mode="Area";
				break;
		}	

		$output.="
			<tr>
				<td align=\"left\" style=\"$brtbs $wd $fs\">" . $r["empid"] . "</td>
				<td align=\"left\" style=\"$brtbs\">$name</td>
				<td align=\"center\" style=\"$brtbs $wd $fd\">$datet</td>
				<td align=\"center\" style=\"$brtbs $wd $ft\">$timet</td>
				<td align=\"left\" style=\"$brtbs $wd\">$status</td>
				<td align=\"left\" style=\"$brtbs $wd\">$mode</td>
			</tr>";	
	}

	$output.="</table>";
	
	echo $output;