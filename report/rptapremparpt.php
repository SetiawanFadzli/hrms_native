<?php	
	require_once "report/fpdf16/fpdf.php";
	require_once "function_file/function_cookies.php";

	$myFile = "syshrms.dat";
	$fh = @fopen($myFile, 'r');
	$data = @explode("^=^", @fread($fh, @filesize($myFile)));
	@fclose($fh);
		
	$server=$data[0];
	$user=$data[1];
	$pass=$data[2];
	
	$koneksi=@mysql_connect($server, $user, $pass);
	$pilih_db=@mysql_select_db("hr_sec", $koneksi);
	
	$empid=str_replace("*","",($_POST['empid']));
	$name=str_replace("*","",ltrim($_POST['name']));
	$dept=str_replace("*","",($_POST['dept']));
	$title=str_replace("*","",($_POST['title']));
	$year=$_POST['from_years'];
	$now=date("Y-m-d");
	setMyCookies("datefr_apr", $year);
	
	$SQL_PARAMETER_WHERE="";
	if(!empty($empid)){$SQL_PARAMETER_WHERE.=" `hr_emp`.`tbempinfa`.empid='$empid'";}		
		
	if(!empty($empid)){
		if(!empty($dept)){$SQL_PARAMETER_WHERE.=" and `hr_emp`.`tbempinfa`.deptid='$deptid'";}
	}else{
		if(!empty($dept)){$SQL_PARAMETER_WHERE.=" `hr_emp`.`tbempinfa`.deptid='$deptid'";}
	}
		
	if(!empty($empid) || !empty($deptid)){
		if(!empty($title)){$SQL_PARAMETER_WHERE.=" and `hr_emp`.`tbempinfa`.titleid='$titleid'";}
	}else{
		if(!empty($title)){$SQL_PARAMETER_WHERE.=" `hr_emp`.`tbempinfa`.titleid='$titleid'";}
	}		
		
	if (!empty($SQL_PARAMETER_WHERE)){
		$SQL_PARAMETER_WHERE=" WHERE".$SQL_PARAMETER_WHERE;
	}
	$sql="select * from `hr_emp`.`tbempinfa`".$SQL_PARAMETER_WHERE;
	$mysql=mysql_query($sql);
	$r=mysql_fetch_array($mysql);
	if($r){
		$pdf = new FPDF();
		$mysql=mysql_query($sql);
		while($r=mysql_fetch_array($mysql)){		
			$name="";
			$name=$r['firstname'];
			if (!empty($r['midname'])){$name.=" ".$r['midname'];}
			if (!empty($r['lastname'])){$name.=" ".$r['lastname'];}
			$deptids=explode(",",$r['deptid']);
			$titleids=explode(",",$r['titleid']);
			$divisionids=explode(",",$r['divisionid']);
			$deptid=$deptids[1];
			$titleid=$titleids[1];
			$divisionid=$divisionids[1];
			$pdf->AddPage(); 
			cetak();
		}
		$pdf->Output();
		$pdf->Close();
	}else{
		echo "<strong>No Record's Found.</strong><br />";		
	}
	
	function cetak(){
		global $deptid;
		global $divisionid;
		global $name;
		global $now;
		global $pdf;
		global $r;
		global $titleid;
		global $year;
		
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(0, 5, "Employee Appraisal", 0, 1,'L');
		$pdf->Ln();
		$pdf->SetFont('Times','','12');
		$pdf->Cell(30, 5, "Date", 0, 0,'L');
		$pdf->Cell(3, 5, ":", 0, 0,'L');
		$pdf->Cell(297, 5, $year, 0, 0,'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Emp ID", 0, 0,'L');
		$pdf->Cell(3, 5, ":", 0, 0,'L');
		$pdf->Cell(297, 5, $r['empid'], 0, 0,'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Name", 0, 0,'L');
		$pdf->Cell(3, 5, ":", 0, 0,'L');
		$pdf->Cell(297, 5, $name, 0, 0,'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Title", 0, 0,'L');
		$pdf->Cell(3, 5, ":", 0, 0,'L');
		$pdf->Cell(297, 5, $titleid, 0, 0,'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Dept", 0, 0,'L');
		$pdf->Cell(3, 5, ":", 0, 0,'L');
		$pdf->Cell(297, 5, $deptid, 0, 0,'L');
		$pdf->Ln();
		$pdf->Cell(30, 5, "Division", 0, 0,'L');
		$pdf->Cell(3, 5, ":", 0, 0,'L');
		$pdf->Cell(297, 5, $divisionid, 0, 0,'L');
		$pdf->Ln();
		$pdf->Ln();
		
		$query="select count(*) as ttl from `hr_tas`.`tbalatepermita` where `hr_tas`.`tbalatepermita`.`empid`='".$r['empid']."' and ";
		if (substr($now,0,4)+0==$year){
			$query.="`hr_tas`.`tbalatepermita`.`datet` <= '".$now."'";
		}else{
			$query.="`hr_tas`.`tbalatepermita`.`datet` like '".$year."%'";
		}
		$mysql2=mysql_query($query);		
		$r2=@mysql_fetch_array($mysql2);
		$ttllate=intval($r2[0]);
		
		$query="select count(*) as ttl from `hr_tas`.`tbaleavea` where `hr_tas`.`tbaleavea`.`empid`='".$r['empid']."' and ";
		if (substr($now,0,4)+0==$year){
			$query.="`hr_tas`.`tbaleavea`.`datet` <= '".$now."'";
		}else{
			$query.="`hr_tas`.`tbaleavea`.`datet` like '".$year."%'";
		}
		$query.=" and approved='c' and notapproved<>'c' and `hr_tas`.`tbaleavea`.`leaveid`='leave'";
		$mysql2=mysql_query($query);		
		$r2=@mysql_fetch_array($mysql2);
		$ttlleave=intval($r2[0]);
		
		$query="select count(*) as ttl from `hr_tas`.`tbaleavea` where `hr_tas`.`tbaleavea`.`empid`='".$r['empid']."' and ";
		if (substr($now,0,4)+0==$year){
			$query.="`hr_tas`.`tbaleavea`.`datet` <= '".$now."'";
		}else{
			$query.="`hr_tas`.`tbaleavea`.`datet` like '".$year."%'";
		}
		$query.=" and approved='c' and notapproved<>'c' and `hr_tas`.`tbaleavea`.`leaveid`='sick'";
		$mysql2=mysql_query($query);		
		$r2=@mysql_fetch_array($mysql2);
		$ttlsick=intval($r2['ttl']);
		
		$query="select count(*) as ttl from `hr_tas`.`tbaleavea` where `hr_tas`.`tbaleavea`.`empid`='".$r['empid']."' and ";
		if (substr($now,0,4)+0==$year){
			$query.="`hr_tas`.`tbaleavea`.`datet` <= '".$now."'";
		}else{
			$query.="`hr_tas`.`tbaleavea`.`datet` like '".$year."%'";
		}
		$query.="  and approved='c' and notapproved<>'c' and `hr_tas`.`tbaleavea`.`leaveid`='permit'";
		$mysql2=mysql_query($query);		
		$r2=@mysql_fetch_array($mysql2);
		$ttlpermit=intval($r2['ttl']);
		
		// Attendance
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(0, 5, "Attendance", 0, 1,'L');
		$pdf->SetFont('Times','','12');
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Absent", 0, 0,'L');
		$pdf->Cell(100, 5, "", 0, 0,'L');
		$pdf->Cell(30, 5, "", 0, 0,'R');
		$pdf->Ln();
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Late", 0, 0,'L');
		$pdf->Cell(100, 5, $ttllate."/288 days", 0, 0,'L');
		$pdf->Cell(30, 5, round(($ttllate/288) * 100,2)."%", 0, 0,'R');
		$pdf->Ln();
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Leave", 0, 0,'L');
		$pdf->Cell(100, 5, $ttlleave."/288 days", 0, 0,'L');
		$pdf->Cell(30, 5, round(($ttlleave/288) * 100,2)."%", 0, 0,'R');
		$pdf->Ln();
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Overtime", 0, 0,'L');
		$pdf->Cell(100, 5, "", 0, 0,'L');
		$pdf->Cell(30, 5, "", 0, 0,'R');
		$pdf->Ln();
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Permit", 0, 0,'L');
		$pdf->Cell(100, 5, $ttlpermit."/288 days", 0, 0,'L');
		$pdf->Cell(30, 5, round(($ttlpermit/288) * 100,2)."%", 0, 0,'R');
		$pdf->Ln();
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Presence", 0, 0,'L');
		$pdf->Cell(100, 5, "", 0, 0,'L');
		$pdf->Cell(30, 5, "", 0, 0,'R');
		$pdf->Ln();
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(41, 5, "Sick", 0, 0,'L');
		$pdf->Cell(100, 5, $ttlsick."/288 days", 0, 0,'L');
		$pdf->Cell(30, 5, round(($ttlsick/288) * 100,2)."%", 0, 0,'R');
		$pdf->Ln();
		$pdf->Ln();
		
		// Employee Log
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(0, 5, "Employee Log", 0, 1,'L');
		$pdf->SetFont('Times','','12');
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Career", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempcareera` where `hr_emp`.`tbempcareera`.`empid`='".$r['empid']."' and ";
		$query.="`hr_emp`.`tbempcareera`.`datec` like '".$year."%'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['datec'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['oldpositionid']." to ".$r2['newpositionid'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Education", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempeducationa` where `hr_emp`.`tbempeducationa`.`empid`='".$r['empid']."'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$edus=explode(",",$r2['eduid']);
			$edu=$edus[1];
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(105, 5, $edu, 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Language", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbemplanguagea` where `hr_emp`.`tbemplanguagea`.`empid`='".$r['empid']."'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$langs=explode(",",$r2['langid']);
			$lang=$langs[1];
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(105, 5, $lang, 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Mistake", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempmistakea` where `hr_emp`.`tbempmistakea`.`empid`='".$r['empid']."' and ";
		$query.="`hr_emp`.`tbempmistakea`.`datem` like '".$year."%'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['datem'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['warndescr'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Mutation", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempmutationa` where `hr_emp`.`tbempmutationa`.`empid`='".$r['empid']."' and ";
		$query.="`hr_emp`.`tbempmutationa`.`datec` like '".$year."%'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['datec'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['oldpositionid']." to ".$r2['newpositionid'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Other", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempothera` where `hr_emp`.`tbempothera`.`empid`='".$r['empid']."' and ";
		$query.="`hr_emp`.`tbempothera`.`dateo` like '".$year."%'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['dateo'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['about'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Rating", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempratinga` where `hr_emp`.`tbempratinga`.`empid`='".$r['empid']."' and ";
		$query.="`hr_emp`.`tbempratinga`.`dater` like '".$year."%'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['dater'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['descr'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Training", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbemptraininga` where `hr_emp`.`tbemptraininga`.`empid`='".$r['empid']."' and ";
		$query.="`hr_emp`.`tbemptraininga`.`datefr` like '".$year."%'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['datefr'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['topic'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Work Exprience", 0, 0,'L');
		$pdf->Ln();
		
		$query="select * from `hr_emp`.`tbempexprhista` where `hr_emp`.`tbempexprhista`.`empid`='".$r['empid']."'";
		$mysql2=mysql_query($query);
		while($r2=mysql_fetch_array($mysql2)){
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(105, 5, $r2['descr'], 0, 0,'L');
			$pdf->Cell(30, 5, $r2['weighting']."/4", 0, 0,'L');
			$pdf->Cell(30, 5, ($r2['weighting']*25)."%", 0, 0,'R');
			$pdf->Ln();
		}		
		$pdf->Ln();
		
		// Questioner
		$pdf->SetFont('Times','B','12');
		$pdf->Cell(0, 5, "Questioner", 0, 1,'L');
		$pdf->SetFont('Times','','12');
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "My Self Questioner", 0, 0,'L');
		$pdf->Ln();
		$grandttl=0;
		$query="select * from `hr_aprsl`.`tbaprquesanswa` where `hr_aprsl`.`tbaprquesanswa`.`empid`='".$r['empid']."' and ";
		$query.="`hr_aprsl`.`tbaprquesanswa`.`dateanswer` like '".$year."%' and `hr_aprsl`.`tbaprquesanswa`.`assessment`=";
		$query.="'My Self'";
		$mysql2=mysql_query($query);		
		while($r2=@mysql_fetch_array($mysql2)){
			$ttlquests=explode(",",$r2['arranswer']);
			$ttlvalues=explode(",",$r2['arrvalue']);
			$ttlweights=explode(",",$r2['arrweight']);
			$ttlquest=count($ttlquests);
			for($i=1;$i<=$ttlquest;$i++){
				if (intval($ttlvalues[$i])!=0){
					$grandttl=$grandttl + ($ttlvalues[$i]/$ttlweights[$i]) * 100;
				}
			}			
			
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['dateanswer'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['name'], 0, 0,'L');
			$pdf->Cell(60, 5, ($grandttl/$ttlquest)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Assessment from Superior", 0, 0,'L');
		$pdf->Ln();
		$grandttl=0;
		$query="select * from `hr_aprsl`.`tbaprquesanswa` where `hr_aprsl`.`tbaprquesanswa`.`empid`='".$r['empid']."' and ";
		$query.="`hr_aprsl`.`tbaprquesanswa`.`dateanswer` like '".$year."%' and `hr_aprsl`.`tbaprquesanswa`.`assessment`=";
		$query.="'Immediate Supervisor'";
		$mysql2=mysql_query($query);		
		while($r2=@mysql_fetch_array($mysql2)){
			$ttlquests=explode(",",$r2['arranswer']);
			$ttlvalues=explode(",",$r2['arrvalue']);
			$ttlweights=explode(",",$r2['arrweight']);
			$ttlquest=count($ttlquests);
			for($i=1;$i<=$ttlquest;$i++){
				if (intval($ttlvalues[$i])!=0){
					$grandttl=$grandttl + ($ttlvalues[$i]/$ttlweights[$i]) * 100;
				}
			}			
			
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['dateanswer'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['frname'], 0, 0,'L');
			$pdf->Cell(60, 5, round(($grandttl/$ttlquest),2)."%", 0, 0,'R');
			$pdf->Ln();
		}
		
		$pdf->Cell(7, 5, "", 0, 0,'L');
		$pdf->Cell(45, 5, "Assessment from Subordinates", 0, 0,'L');
		$pdf->Ln();
		$grandttl=0;
		$query="select * from `hr_aprsl`.`tbaprquesanswa` where `hr_aprsl`.`tbaprquesanswa`.`empid`='".$r['empid']."' and ";
		$query.="`hr_aprsl`.`tbaprquesanswa`.`dateanswer` like '".$year."%' and `hr_aprsl`.`tbaprquesanswa`.`assessment`=";
		$query.="'Sub Ordinates'";
		$mysql2=mysql_query($query);		
		while($r2=@mysql_fetch_array($mysql2)){
			$ttlquests=explode(",",$r2['arranswer']);
			$ttlvalues=explode(",",$r2['arrvalue']);
			$ttlweights=explode(",",$r2['arrweight']);
			$ttlquest=count($ttlquests);
			for($i=1;$i<=$ttlquest;$i++){
				if (intval($ttlvalues[$i])!=0){
					$grandttl=$grandttl + ($ttlvalues[$i]/$ttlweights[$i]) * 100;
				}
			}			
			
			$pdf->Cell(13, 5, "", 0, 0,'L');
			$pdf->Cell(35, 5, $r2['dateanswer'], 0, 0,'L');
			$pdf->Cell(70, 5, $r2['frname'], 0, 0,'L');
			$pdf->Cell(60, 5, ($grandttl/$ttlquest)."%", 0, 0,'R');
			$pdf->Ln();
		}
	}
?>