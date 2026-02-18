<?php
	include "function_file/function_getsys.php";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys //buat dapetin company
	$comp1=$companyids;
	$comp= explode(",",$companyids);
	$i=1;
	$companyids=$comp[$i];
	
	if (!empty($companyids)){$companyid=$companyids;}
	
	getSystem();
	
	$noAnnouncement=$no="AN".date("YmdHis");
	$valuemenu="tbtralistrequesta.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Request";
	$username=getMyCookies("keico_username");
	$get_form=getMyCookies("form");
	$BROWS=1;
	if(strtolower($keico_username) == "everyone"){
		$userid=getMyCookies("keico_empid");
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '7' OR (a.`positionid`='SS,Senior Staff' 
				AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
				'$userid'";
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if(!$r) $BROWS = 0;
		
		$query="SELECT a.`empid`, a.`firstname`, a.`midname`, a.`lastname` FROM `tbempinfa` a  INNER JOIN `tbtpositiona` b ON 
				a.`positionid`=CONCAT(b.`positionid`, ',', b.`descr`) WHERE (b.`grade` >= '9' OR (a.`positionid`='SS,Senior Staff' 
				AND a.`deptid`='SP,Staf Personalia' AND a.`divisionid`='DPU,Divisi Personalia dan Umum')) AND a.`empid` = 
				'$userid'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		if($r) $APPROVED = 1;
		
		$username=trim(trim($r["firstname"] . " " . $r["midname"]) . " " . $r["lastname"]);
		
		if($BROWS == 0) $empid=getMyCookies("keico_empid");
	} else if(strtolower($keico_username) == "admin"){
		$APPROVED=1;
	}
	
	if (strtolower($username)!="admin"){ //cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
		$str="select * from `tbsecusernamea` where username='$username'";
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys);
		$empid=$dtsec['empid'];
		
		if(getMyCookies("keico_username")=="everyone"){
			$empid=getMyCookies("keico_empid");
		}
		
		setAction();
	
	}   
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
			<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
			You don't have access this page..<br />Please contact your administrator, if you want to access this page..
			</div>";
		exit();
	}
	
	if(strtolower($_GET["action"]) == "findemp"){
		$findid=$_POST["tfind"];
		$load="onLoad='showFind();'";
	}else if(strtolower($_GET["action"]) == "selected"){
		$empid=$_GET["empid"];	
		$page=1;
	}
	
	if ($_POST["find"]){		
		$norequest=$_POST["norequest"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$topic=$_POST["topic"];
		$typetra=$_POST["type"];
		$location=$_POST["location"];
		$purn=$_POST["purn"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];	
		$organizer=$_POST["organizer"];	
		$descr=$_POST["descr"];
		$hourBox=$_POST["hourBox"];
		$textBox=$_POST["textBox"];
		
		if(intval($purn) != 0){
			for($i=0;$i<$purn;$i++){
				if($i!=0) {	$pur1.="^"; $pur2.="^";}
				$pur1.=$_POST['purpose1'.$i]; $pur2.=$_POST['purpose2'.$i];
			}
		}
		
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		
		if(intval($listn) != 0){
			for($i=0;$i<$listn;$i++){
				if($i!=0) {	$list.=","; $list2.=","; $list3.=","; $list4.=",";}
				$lists[$i]=$_POST['s1'.$i];	
				$lists2[$i]=$_POST['s2'.$i];	
				$lists3[$i]=$_POST['s3'.$i];	
				$lists4[$i]=$_POST['s4'.$i];	
				$list.=$_POST['s1'.$i]; $list2.=$_POST['s2'.$i]; $list3.=$_POST['s3'.$i]; $list4.=$_POST['s4'.$i];
			}
		}
		
		$_SESSION["emplisttra_".$keico_username]=$list;
		$_SESSION["emplisttra2_".$keico_username]=$list2;
		$_SESSION["emplisttra3_".$keico_username]=$list3;
		$_SESSION["emplisttra4_".$keico_username]=$list4;
		
		
	}else if($_POST["search"]){
		$norequest=$_POST["norequest"];
		$empid=$_POST["empid"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		$topic=$_POST["topic"];
		$typetra=$_POST["type"];
		$location=$_POST["location"];	
		$purn=$_POST["purn"];
		$listn=$_POST["listn"];		
		$tfind=$_POST["tfind"];	
		$organizer=$_POST["organizer"];	
		$descr=$_POST["descr"];
		$hourBox=$_POST["hourBox"];
		$textBox=$_POST["textBox"];
		
		if(intval($purn) != 0){
			for($i=0;$i<$purn;$i++){
				if($i!=0) {	$pur1.="^"; $pur2.="^";}
				$pur1.=$_POST['purpose1'.$i]; $pur2.=$_POST['purpose2'.$i];
			}
		}
		
		setMyCookies("norequesttra", $norequest);
		setMyCookies("datepicker1tra", $datepicker);
		setMyCookies("datepicker2tra", $datepicker2);
		setMyCookies("topictra", $topic);
		setMyCookies("typetra", $typetra);
		setMyCookies("locationtra", $location);
		setMyCookies("purposetra1", $pur1);
		setMyCookies("purposetra2", $pur2);
		setMyCookies("trafind", $tfind);
		setMyCookies("organizertra", $organizer);
		setMyCookies("descrtra", $descr);
		setMyCookies("tralistapp", $_SESSION["emplisttra_".$keico_username]);
		setMyCookies("tralistapp2", $_SESSION["emplisttra2_".$keico_username]);
		setMyCookies("tralistapp3", $_SESSION["emplisttra3_".$keico_username]);
		setMyCookies("tralistapp4", $_SESSION["emplisttra4_".$keico_username]);
		
		echo "
			<script language='javascript'>
			window.location='tblstempinfa.php?action=finduser&callphp={$uri}__menu=tbtrarequesta.php';
			</script>
			";
	}else if(strtolower($_GET["action"])=="selectuser"){
		$empid=$_GET["empid"];
		$norequest=getMyCookies("norequesttra");
		$norequest="TRA".date("YmdHis");
		$datepicker=getMyCookies("datepicker1tra");
		$datepicker2=getMyCookies("datepicker2tra");
		$topic=getMyCookies("topictra");
		$typetra=getMyCookies("typetra");
		$location=getMyCookies("locationtra");
		$pur1=getMyCookies("purposetra1");
		$pur2=getMyCookies("purposetra2");
		$tfind=getMyCookies("trafind");	
		$organizer=getMyCookies("organizertra");
		$descr=getMyCookies("descrtra");	
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		
		if(getMyCookies('tralistapp')!=""){
			$lists=@explode(",", getMyCookies('tralistapp'));
		}
		
		if(getMyCookies('tralistapp2')!=""){
			$lists2=@explode(",", getMyCookies('tralistapp2'));
		}
		
		if(getMyCookies('tralistapp3')!=""){
			$lists3=@explode(",", getMyCookies('tralistapp3'));
		}
		
		if(getMyCookies('tralistapp4')!=""){
			$lists4=@explode(",", getMyCookies('tralistapp4'));
		}
		
		$_SESSION["emplisttra_".$keico_username]=getMyCookies('tralistapp');
		$_SESSION["emplisttra2_".$keico_username]=getMyCookies('tralistapp2');
		$_SESSION["emplisttra3_".$keico_username]=getMyCookies('tralistapp3');
		$_SESSION["emplisttra4_".$keico_username]=getMyCookies('tralistapp4');
	}else if(strtolower($_GET["action"])=="edit"){
		$norequest=$_GET["norequest"];
		$act="edit";
		$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		$empid=$r['empid'];
		$name=$r['name'];
		$companyid=$r['companyid'];
		$divisionid=$r['divisionid'];
		$deptid=$r['deptid'];
		$positionid=$r['positionid'];
		$datepicker=$r['datefr'];
		$datepicker2=$r['datetl'];
		$topic=$r['topic'];
		$typetra=$r['typetra'];
		$location=$r['location'];
		$organizer=$r['provider'];
		$descr=$r['descr'];
		$chkshow=$r['chktraininglist'];
		$traininglist=$r['topic'];
		$hour_start=$r['hour_start'];
		$hour_end=$r['hour_end'];
		$reason=$r['reasonapproved'];
		$approved=$r['approved'];
		$approved2=$r['approved2'];
		$mentorid=$r['mentorid'];
		$pur1=$r['purpose1'];
		$pur2=$r['purpose2'];
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		$hourBox=array();
		$textBox=array();
		
		for($i=1; $i <= 18; $i++){
			$hourBox[]=$r["hour" . $i];
			$textBox[]=$r["descHour" . $i];
		}
		
		if(intval(count($purposes1)) != 0){
			for($i=0;$i<count($purposes1);$i++){
				$p1[$i+1]=$purposes1[$i];
				$p2[$i+1]=$purposes2[$i];				
			}
		}
		
		$location=$r['location'];
		$lists=@explode(",", $r['attendee']);
		
		$lists2=@explode(",", $r['names']);
		$lists3=@explode(",", $r['title_attendee']);
		$lists4=@explode(",", $r['position_attendee']);
		
		$_SESSION["emplisttra_".$keico_username]=$r['attendee'];
		$_SESSION["emplisttra2_".$keico_username]=$r['names'];	
		$_SESSION["emplisttra3_".$keico_username]=$r['title_attendee'];	
		$_SESSION["emplisttra4_".$keico_username]=$r['position_attendee'];	
	}else if($_POST["save"] || $_GET["action"] == "change"){
		$norequest=$_POST["norequest"];
		$empid=$_POST["empid"];
		$name=$_POST["name"];
		$companyid=$_POST["companyid"];
		$divisionid=$_POST["divisionid"];
		$deptid=$_POST["deptid"];
		$positionid=$_POST["positionid"];
		$datepicker=$_POST["datepicker"];
		$datepicker2=$_POST["datepicker2"];
		
		if (!empty($companyids)){$companyid=$companyids;} //kalo data company ada yang dipilih maka yang di ambil company yang dipiih
		
		$location=$_POST["location"];
		$descr=$_POST["descr"];
		$purn=$_POST["purn"];
		$listn=$_POST["listn"];
		$attendee=$_SESSION["emplisttra_".$keico_username];	
		$names=$_SESSION["emplisttra2_".$keico_username];	
		$positions=$_SESSION["emplisttra3_".$keico_username];	
		$titles=$_SESSION["emplisttra4_".$keico_username];	
		$tfind=$_POST["tfind"];	
		$chkshow=$_POST['chkshow'];
		$traininglist=$_POST['traininglist'];
		$topic=$traininglist;
		$hour_start=$_POST['hour_start1'].":".$_POST['hour_start2'];
		$hour_end=$_POST['hour_end1'].":".$_POST['hour_end2'];
		$reason=$_POST['reason'];		
		$mentorid=$_POST['ta2'];
		$typetra=$_POST['typetra'];
		$approved=$_POST['status'];
		$hourBox=$_POST["hourBox"];
		$textBox=$_POST["textBox"];
		
		$query="select * from `tbtratraininga` where `trasubject`='$traininglist'"; //BACA KE TABEL 
		$mys=sql_query($query);
		$r=sql_fetch_array($mys);
		$tracode=$r['tracode'];
		$organizer=$r['traprovider'];
		$typetra=$r['tratype'];
		$type=explode(",",$typetra);
		$typetra=$type[0];
		$tracategory=$r['tracategory'];
		$pur1="";
		$pur2="";
		
		if(intval($purn) != 0){
			for($i=0;$i<$purn;$i++){
				if($i!=0) {	$pur1.="^"; $pur2.="^";}
				$pur1.=$_POST['purpose1'.$i]; $pur2.=$_POST['purpose2'.$i];
			}
		}

		if($_POST["save"]){
			$organizer=$_POST["ta"];
			$typetra=$_POST["type"];
		
			$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			if($r){
				if ($fndmenu>0){
					if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
					
				if ($authorized==1){
					$query="select * from `tbtrarequesta` where `norequest`='$norequest'";
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					
					if(!empty($r["attendee"])){
						$ats=@explode(",", $r["attendee"]);
						$lines=count($ats);
						
						for($i=0; $i < $lines; $i++){
							$fnd="";
							$fnd=@stristr($attendee, $ats[$i]);		
							
							if (!empty($fnd)){
								$emp=$ats[$i];
								$query2="delete from `tbemptraininga` where `empid`='$emp' and `topic`='".$r["topic"]."' and ";
								$query2.="`typetra`='".$r["typetra"]."' and `datefr`='".$r["datefr"]."' and `datetl`='".$r["datetl"]."'";
							}
						}
					}
					
					$updSch="";
					
					for($j=1; $j <= 18; $j++){
						$updSch.=", `hour". $j ."`='".$hourBox[$j - 1]."', `descHour". $j ."`='".$textBox[$j - 1]."'";	
					}
					
					/*if($APPROVED == 1){
						$UPD=", `approved`='c', `approvedby`='$username', `approveddate`='$now'";	
					}*/
						
					$query="update `tbtrarequesta` set `datefr` = '$datepicker', `datetl` = '$datepicker2', `topic` = '$topic', `typetra` = ";
					$query.="'$typetra', `location` = '$location', `empid` = '$empid', `name` = '$name', `companyid` = '$companyid', `divisionid` = ";
					$query.="'$divisionid', `deptid` = '$deptid', `positionid` = '$positionid', `updated` = '$now', `username` = ";
					$query.="'$keico_username', `attendee` = '$attendee', `names` = '$names', `title_attendee` = '$titles', `position_attendee` = '$positions', ";
					$query.="`purpose1` = '$pur1', `purpose2` = '$pur2', `provider`='$organizer', `descr`='$descr',";
					$query.="`chktraininglist`='$chkshow',`hour_start`='$hour_start',`hour_end`='$hour_end',`reasonapproved`='$reason',`mentorid`='$mentorid'{$updSch} where `norequest`='$norequest'";
					$aktif=1;
					$time1= date("d-M-y",$datepicker); //simpan kedalam pengumuman==========================================================================
					$time2= date("d-M-y",$datepicker2);
					$strtime= $datepicker." to ".$datepicker2;
					$subject= "Will Be Held ".$topic.": on >> ".$strtime." << We are expected for employees are to be able to fill the attendance data.";
					
					save_annauncment($noAnnouncement,'Attention',$subject,$comp1,$datepicker,$datepicker2,$now,$keico_username);
					
				}else{
					$msg="You don't have access to update data..";
				}
			}else{
				
				if ($fndmenu>0){
					if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
				}else{
					$authorized=0;
				}
					
				if ($authorized==1){
					$empids=$attendee;//buat simpan kedalam tabel inbox.
					
					if(!empty($empids)){
						$ats=@explode(",", $empids);
						$lines=count($ats);
						
						for($i=0; $i < $lines; $i++){
							$fnd="";
							$fnd=@stristr($attendee, $ats[$i]);
							$lama=(strtotime($datepicker2) - strtotime($datepicker))/(60*60*24)+1;
							
							if (!empty($fnd)){
								$emp=$ats[$i];
								
								for($a=0; $a<$lama; $a++){
									$dateinbox=date("Y-m-d",mktime(0,0,0,substr($datepicker,5,2),substr($datepicker,8,2)+$a,substr($datepicker,0,4)));
									
									save_inbox($emp,$dateinbox,$hour_start."-".$hour_end,$datepicker2,$keico_username,'training',$i,0,$now,$keico_username,"absent",$norequest);
								}
							}
						}
					}
					
					$insSch1="";
					$insSch2="";
					for($j=1; $j <= 18; $j++){
						$insSch1.=", `hour". $j ."`, `descHour". $j ."`";	
						$insSch2.=", '".$hourBox[$j - 1]."', '".$textBox[$j - 1]."'";
					}
					
					if(strtolower(getMyCookies("keico_username")) == "admin"){
						$INS1=", `approved`, `approvedby`, `approveddate`";	
						$INS2=", 'c', '$username', '$now'";	
					}
					
					
				
					$query="insert into `tbtrarequesta` (`norequest`, `empid`, `name`,  `companyid`, `divisionid`, `deptid`, ";
					$query.="`positionid`, `datefr`, `datetl`, `topic`, `typetra`, `location`, `attendee`, `names`, `position_attendee`, ";
					$query.="`purpose1`,`purpose2`,`updated`,`username`,`provider`,`descr`{$INS1},`chktraininglist`,`hour_start`,`hour_end`,`reasonapproved`,`mentorid`{$insSch1}) values ('$norequest','$empid','$name','$companyid','$divisionid','$deptid','$positionid','$datepicker','$datepicker2','$topic','$typetra','$location',";
					$query.="'$attendee', '$names', '$positions', '$pur1', '$pur2', '$now', '$keico_username', '$organizer', '$descr'{$INS2},'$chkshow'";
					$query.=",'$hour_start','$hour_end','$reason','$mentorid'{$insSch2})";
					$aktif=0;
					$time1= date("d-M-y",$datepicker); //simpan kedalam pengumuman==========================================================================
					$time2= date("d-M-y",$datepicker2);
					$strtime= $datepicker." to ".$datepicker2;
					$subject= "Will Be Held ".$topic.": on >> ".$strtime." << We are expected for employees are to be able to fill the attendance data.";
					
					save_annauncment($noAnnouncement,'Attention',$subject,$companyids,$datepicker,$datepicker2,$now,$keico_username);
				}else{
					$msg="You don't have access to write data..";
				}
			}
			
			 // echo $query;
			
			$hasil=sql_query($query);
			
			if ($hasil)  {
				echo "<script type='text/javascript'>alert('Save Process Complete!');</script>";
				if(empty($msg)){
					if($aktif==0){
						Log_User("Add", $hal, $norequest);
					}else{
						Log_User("Update", $hal, $norequest);
					}
					
					sql_query($query2);
						
					if(!empty($attendee)){
						$ats=@explode(",", $attendee);
						$lines=count($ats);
						
						for($i=0; $i < $lines; $i++){
							$query2="insert into `tbemptraininga` (`empid`, `topic`, `typetra`,  `provider`, `address`, ";
							$query2.="`datefr`, `datetl`, `updated`, `username`, `descr`) values ('".$ats[$i]."', '$topic', '$typetra', ";
							$query2.="'$organizer', '$location', '$datepicker', '$datepicker2', '$now', '$keico_username', '$descr')";
							
							// sql_query($query2);
						}
					}
					$msg="Save process success..";
				}
			}else{
				if(empty($msg)){$msg="Save process fail..";}
			}	
		}
		
		$purposes1=@explode("^", $pur1);
		$purposes2=@explode("^", $pur2);
		
		$lists=@explode(",", $_SESSION["emplisttra_".$keico_username]);
		$lists2=@explode(",", $_SESSION["emplisttra2_".$keico_username]);
		$lists3=@explode(",", $_SESSION["emplisttra3_".$keico_username]);
		$lists4=@explode(",", $_SESSION["emplisttra4_".$keico_username]);
	}else{
		$norequest="TRA".date("YmdHis");
		$_SESSION["emplisttra_".$keico_username]="";
		$_SESSION["emplisttra2_".$keico_username]="";
		$_SESSION["emplisttra3_".$keico_username]="";
		$_SESSION["emplisttra4_".$keico_username]="";
	}
	
	function setAction(){
		global $requestid;global $empid;global $name_rq;global $company_rq;global $division_rq;global $dept_rq;
		global $title_rq;global $position_rq;
		
		$query="select * from `tbempinfa` where `empid`='$empid'";		
		$mysql=sql_query($query);
		$row=sql_fetch_array($mysql);
		$name_rq=$row['firstname'];
		$name_rq.=(!empty($row['midname']))?" ".$row['midname']:"";
		$name_rq.=(!empty($row['lastname']))?" ".$row['lastname']:"";
		$company_rq=$row['companyid'];
		$position_rq=$row['positionid'];
		
		if(strtolower($position_rq) == "001,director"){
			$division_rq="===All Branch===";
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "002,head division"){
			$division_rq=$row['divisionid'];
			$dept_rq="===All Branch===";
			$title_rq="===All Branch===";
		}else if(strtolower($position_rq) == "003,head department"){
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
			$title_rq="===All Branch===";
		}else{
			$division_rq=$row['divisionid'];
			$dept_rq=$row['deptid'];
		}
	}


	$query="select * from `tbempinfa` where `empid`='$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	if(empty($name)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	}
	
	if(empty($companyid)){ $company=@explode(",", $r['companyid']); $companyid=$company[1];}
	if(empty($divisionid)){ $division=@explode(",", $r['divisionid']); $divisionid=$division[1];}
	if(empty($deptid)){ $dept=@explode(",", $r['deptid']); $deptid=$dept[1];}
	if(empty($positionid)){ $position=@explode(",", $r['positionid']); $positionid=$position[1];}
	if(empty($datepicker)) $datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y")));
	if(empty($datepicker2)) $datepicker2=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d") + 3, date("Y")));
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Training -> Request Training</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			var isdrag=false;
			var x,y;
			var dobj;
			var ie=document.all;
			var nn6=document.getElementById&&!document.all;
			
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker2" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker2" ).datepicker( "option", "showAnim", "slideDown" );
			});

			function cekDate(varID, varID2){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var el2= document.getElementById(varID2);
				var M= el.value.match(re);
				var M2= el2.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				if(!M2){alert('Date not valid..'); return false;}
				return compareDate("datepicker", "datepicker2");
			}
			
			function compareDate(varID, varID2){
				if(document.getElementById(varID).value > document.getElementById(varID2).value){
					alert('Cek date from and date until..'); 
					return false;
				}
			}
			
			function tanyadel(){
				var empid=document.getElementById("empid").value.replace(" ","");
		  
				if (empid!=""){
					if(confirm("Do yo want delete data ?")){
						return true;
					}else{
						return false;
					}
				}else{
					return false;
				}
			}
			
			function tanyasave(){
				var a=document.getElementById("empid").value.replace(" ","");
				var b=document.getElementById("topic").value.replace(" ","");
				var c=document.getElementById("type").value.replace(" ","");
				var d=document.getElementById("hour_start").value.replace(" ","");
				var e=document.getElementById("hour_end").value.replace(" ","");
				var f=document.getElementById("location").value.replace(" ","");
				
				if(a=="" || b=="" || c=="" || d=="" || e=="" || f==""){
					alert ("Required data is empty...");
					return false;
				}
				
				return cekDate("datepicker", "datepicker2");
			}
			
			function gotoLocation(varLink){
				window.location=varLink;	
			}
			
			function changeBG(varID, varEvent){
				var IDBG=document.getElementById(varID);
				
				if (parseInt(varEvent)==1){
					IDBG.style.background="#F5F5F5";
				}else{
					IDBG.style.background="#FFFFFF";
				}
			}

			function EmpListTRA(varID, varValue, varAction){
				var varIDS = document.getElementById(varID);
				var dataSource="function_file/function_trarequesta.php?empid="+varValue+"&action="+varAction;
				
				var XMLHttpRequestObject = false;
					
				if (window.XMLHttpRequest) {
					XMLHttpRequestObject = new XMLHttpRequest();
				} else if (window.ActiveXObject) {
					XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHTTP");
				}
					
				if(XMLHttpRequestObject) {
					XMLHttpRequestObject.open("GET", dataSource);
					XMLHttpRequestObject.onreadystatechange = function()
					{
						if (XMLHttpRequestObject.readyState == 4 && XMLHttpRequestObject.status == 200) {
							varIDS.innerHTML=XMLHttpRequestObject.responseText;
						}
					}
					
					XMLHttpRequestObject.send(null);
				}
			}
			
			function movemouse(e)
			{
			  if (isdrag)
			  {
				dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
				dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
				return false;
			  }
			}
			
			function selectmouse(e){
			  var fobj       = nn6 ? e.target : event.srcElement;
			  var topelement = nn6 ? "HTML" : "BODY";
			
			  while (fobj.tagName != topelement && fobj.className != "dragme")
			  {
				fobj = nn6 ? fobj.parentNode : fobj.parentElement;
			  }
			
			  if (fobj.className=="dragme")
			  {
				isdrag = true;
				dobj = document.getElementById("controlFrm");
				tx = parseInt(dobj.style.left+0);
				ty = parseInt(dobj.style.top+0);
				x = nn6 ? e.clientX : event.clientX;
				y = nn6 ? e.clientY : event.clientY;
				document.onmousemove=movemouse;
				return false;
			  }
			}
			
			function hideList(){
				$("#controlFrm").hide("slow");	
			}
			
			function viewList(){
				document.getElementById("controlFrm").style.visibility="visible";
				$("#controlFrm").show("slow");	
			}
			
			document.onmousedown=selectmouse;
			document.onmouseup=new Function("isdrag=false");
			
			function show_sel(a){
			  var selected = "";
			  for (var i=0; i<a.options.length; i++){
				if (a.options[i].selected){
				  selected += a.options[i].text + "\n"; 
				}
			  }
			  document.getElementById("ta").value = selected;
			}
			function show_sel2(a){
			  var selected = "";
			  for (var i=0; i<a.options.length; i++){
				if (a.options[i].selected){
				  selected += a.options[i].text +  ","; 
				}
			  }
			  document.getElementById("ta2").value = selected;
			}
			
			
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				var container=document.getElementById("container").style;
				wait.visibility="block";
				wait.top="75px";
				content.display="none";
				container.display="none";
			}
			
			function showDefault(){
				document.getElementById("container").style.display="block";	
				document.getElementById("srcEMP").style.display="none";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
			}
			
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
		</script>
<style>
	th{background:#328aa4 url(tr_back.gif) repeat-x;color:#FFFFFF;}
</style>
</head>

<body <?php echo $load;?>>
<p class="title_top_content">Training Request</p>
<form action="<?php echo $uri; ?>?menu=tbtrarequesta.php&action=change" method="post" name="frmTRA">  
<div id="container">  
<div style="border:1px solid #CCC; width:850px; overflow:auto">
  <table width="846" border="0" cellspacing="2" cellpadding="2">
    <tr>
      <td height="30" class="title_in_box1">Sorting Method</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" valign="top" style="padding:0"><table width="100%" border="0" cellspacing="2" cellpadding="2">
        <tr>
          <td width="140" height="28"><strong>Request Number</strong></td>
          <td width="688"><input name="norequest" type="text" id="norequest" size="34" readonly  value="<?php echo $norequest;?>"></td>
        </tr>
        <tr>
			<?php
			//$username="admin";
			?>
          <td height="27"><strong>Employee ID</strong></td>
          <td><input name="empid" type="text" id="empid" size="22" readonly  value="<?php echo $empid;?>">
			<?php
				// echo $username;
				if ((strtolower($username)=="admin" || ($get_form=='request' &&  strtolower($username)<>"admin")) && (getMyCookies("keico_username")<>"everyone") || $BROWS == 1){
					if((strtolower($username)=="admin") || (getMyCookies("keico_empid")==$empid && $act=-"edit")){
			?>	
					<input type="button" name="searchemp" id="search" value="search" onClick="showFind()"> 
			<?php 
					}
				}
			?>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Name</strong></td>
          <td><input name="name" type="text" id="name" size="34" readonly  value="<?php echo $name;?>"></td>
        </tr>
        <tr>
          <td height="27"><strong>Company</strong></td>
          <td><input name="companyid" type="text" id="companyid" size="34" readonly  value="<?php echo $companyid;?>"></td>
        </tr>
        <tr>
          <td height="27"><strong>Division</strong></td>
          <td><input name="divisionid" type="text" id="divisionid" size="34" readonly  value="<?php echo $divisionid;?>"></td>
        </tr>
        <tr>
          <td height="27"><strong>Department</strong></td>
          <td><input name="deptid" type="text" id="deptid" size="34" readonly  value="<?php echo $deptid;?>"></td>
        </tr>
        <!--<tr>
          <td height="27"><strong>Title</strong></td>
          <td><input name="titleid" type="text" id="titleid" size="34" readonly value="<?php echo $titleid;?>"></td>
        </tr>-->
        <tr>
          <td height="27"><strong>Position</strong></td>
          <td><input name="positionid" type="text" id="positionid" size="34" readonly  value="<?php echo $positionid;?>"></td>
        </tr>
        <tr>
          <td height="27"><strong>Topic</strong></td>
          <td>
          
          <select name="traininglist" id="traininglist" onChange="frmTRA.submit();"  >
            <option value="">===Select Training List===</option>
            <?php
				$query="select * from `tbtratraininga` order by `tracategory`";
				$mys=sql_query($query);
				while ($r=sql_fetch_array($mys)){
					$trl=$r['trasubject'];
					$trc=$r['trasubject'];
					$ya=(strtolower($trl)==strtolower($traininglist))?"selected":"";
					echo "<option value=\"".$trl."\" $ya> ".$trc."</option>";
				}
		  ?>
          </select>
			<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
		<!--<tr>
			<td></td>
			<td>
				<textarea style="width:250px" id="topic" name="topic" readonly>
					<?php	
					if(isset($_POST['traininglist'])){						
						echo $_POST['traininglist'];
					}elseif($_GET['action']=="edit"){
						echo $traininglist;
					}else{
						echo $traininglist;
					}
					?>
				</textarea>
			</td>
		</tr>-->
        <tr>
          <td height="27"><strong>Date</strong></td>
          <td><input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="vertical-align:top;"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>To</strong>&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;
            <input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" style="vertical-align:top;"></td>
        </tr>
        <tr>
			<td height="27">
				<strong>Hour</strong>
			</td>
			<td>
				<?php
				$ex_hourstart=explode(":",$hour_start);
				$hour_start1=$ex_hourstart[0];
				$hour_start2=$ex_hourstart[1];
				?>
				<input name="hour_start1" placeholder="00" type="text" id="hour_start1" value="<?php echo $hour_start1;?>" size="1" maxlength="2" onKeyPress="return NumberOnly(event)"> : <input placeholder="00" name="hour_start2" type="text" id="hour_start2" value="<?php echo $hour_start2;?>" size="1" maxlength="2" onKeyPress="return NumberOnly(event)">
				To
				<?php
				$ex_hourend=explode(":",$hour_end);
				$hour_end1=$ex_hourend[0];
				$hour_end2=$ex_hourend[1];
				?>
				<input name="hour_end1" placeholder="00" type="text" id="hour_end1" value="<?php echo $hour_end1;?>" size="1" maxlength="2" onKeyPress="return NumberOnly(event)">  <span style="vertical-align:top;color:#F00000"> : <input placeholder="00" name="hour_end2" type="text" id="hour_end2" value="<?php echo $hour_end2;?>" size="1" maxlength="2" onKeyPress="return NumberOnly(event)">  <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td> 
        </tr>
        <tr>
          <td height="27"><strong>Training Type</strong></td>
          <td><select name="type" id="type" <?php echo $styletype;?> >
            <option value=""> ===Select One=== </option>
            <?php
			$query="select * from `tbtratypea`";
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$tptra=$r['trainingid'];//.",".$r['trainingname'];
				$ya=(strtolower($tptra)==strtolower($typetra))?"selected":"";
				echo "<option value=\"".$r['trainingid']."\" $ya> ".$r['trainingname']."</option>";
			}
		?>
          </select>
            <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
        </tr>
        <tr>
          <td height="27"><strong>Mentor</strong></td>
          <td><select name="sel2" height="30px" multiple id="sel2" onChange="show_sel2(this)" style="height:auto; width:50%" <?php echo $styleprovider;?> >
            <?php
			$query="select * from `tbtramentora`";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				echo "<option value=\"".$r['mentorid']."\" $ya> ".$r['name']."[".$r['status']."]"."</option>";
			}
		?>
          </select>
            <textarea cols="30" rows="3" readonly id="ta2" name="ta2" style="font-family:Verdana, Geneva, sans-serif; font-size:11px;width:40%"><?php echo $mentorid;?>
            </textarea></td>
        </tr>
        <tr>
          <td height="28" valign="top" style="padding-top:5px;"><strong>Location</strong></td>
          <td style="padding-top:3px;">
			<textarea name="location" cols="30" rows="3" id="location" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px;"><?php echo $location;?></textarea>
			 <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
			</td>
        </tr>
        <tr>
          <td height="27"><strong>Provider</strong></td>
          <td><select name="sel" height="30px" multiple id="lsbox" onChange="show_sel(this)" style="height:auto; width:50%" <?php echo $styleprovider;?> >
            <?php
			$query="select * from `tbtraprovidera`";
			$mys=sql_query($query);
			while ($r=sql_fetch_array($mys)){
				echo "<option value=\"".$r['providerid']."\" $ya> ".$r['providername']."</option>";
			}
		?>
          </select>            <textarea cols="30" rows="3" readonly id="ta" name="ta"style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:40%"><?php echo $organizer;?>
            </textarea></td>
        </tr>
        <tr>
          <td height="27" valign="top" style="padding-top:5px;"><strong>Description</strong></td>
          <td style="padding-top:3px;"><textarea name="descr" cols="30" rows="3" id="descr" onKeyPress="return NotCharSpecial(event)" style="font-family:Verdana, Geneva, sans-serif; font-size:11px"><?php echo $descr;?></textarea>
            <span style="padding-top:5px;visibility:hidden">Status
              <input type="radio" name="status" id="radio3" value="0"  <?php if ($approved=="0") echo "checked";?>>
              Pending
              <input type="radio" name="status" id="radio2" value="1" <?php if ($approved=="1") echo "checked";?>>
              Rejected
              <input type="radio" name="status" id="radio" value="2" <?php if ($approved=="2") echo "checked";?>>
              Approved Reason
              <textarea name="reason" cols="5" rows="2" id="reason"><?php echo $reason;?></textarea>
              </span></td>
        </tr>
        
        </table></td>
      </tr>
    <tr>
      <td height="10"></td>
    </tr>    
    <tr>
      <td height="30" class="title_in_box2">Schedule Information</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>    
    <tr>
    	<td>
        	<style type="text/css">
	*{font-family: arial; font-size: 11px;}
	.box{
		height: 30px; line-height: 30px; font-weight: bold; font-size: 14px; 
		text-align: center; background: #F3FDAC;
	}
	.box1{width:200px; height:75px;}
	.box2{
		width:200px; height:24px; border-bottom: 1px solid #CCC; 
		text-align: center; font-family: arial; font-size: 11px;
		line-height: 24px; background: #EFF5F5; cursor: pointer;
	}
	.box3{width:194px; max-width:200px; height:44px; max-height:50px; padding: 3px;}
</style>
<script type="text/javascript">
	function showCombo(id){
		if($("#comboBox").css("display") == "none"){
			var value=(parseInt(id.replace("hourBox", "")) + 5).toString();
			var splits=value.split(":", 1);
			var hour=parseInt(splits[0]) - 1;
			var hourA=(parseInt(splits[0]) - 1) + 0.25;
			var hourB=parseInt(splits[0]) + (1 - 0.25);
			
			var node=document.getElementById("comboBox");
			while (node.firstChild) {
				 node.removeChild(node.firstChild);
			}
			
			var h=0;
			for(i=hourA; i <= hourB; i+=0.25){ 
				h++;
				
				var text=i.toString();
				
				var splits2=text.split(".", 2);
				var hour2=splits2[0];
				var minute2=parseFloat("0." + splits2[1]) * 60;
				minute2=minute2.toString();
				
				if(hour2.length == 1)
					var newH="0" + hour2;
				else
					var newH=hour2;
				
				if(minute2.length == 1)
					var newM="0" + minute2;
				else
					var newM=minute2;
					
				text=newH + ":" + newM;
				var element=document.createElement("div");	
				element.id="optionBox" + h;					
				element.appendChild(document.createTextNode(text)); 
				node.appendChild(element);
				
				var onClick="document.getElementById('" + id + "').value='" + text + "';";
				onClick+="document.getElementById('comboBox').style.display='none';";
				
				$("#" + element.id).css({border: "1px solid #666", background: "#FFF", padding: "3px"});
				$("#" + element.id).attr("onMouseOver", "this.style.backgroundColor='#FFFFCC'; this.style.cursor='pointer';");
				$("#" + element.id).attr("onMouseOut", "this.style.backgroundColor='#FFF';");
				$("#" + element.id).attr("onClick", onClick);
			}
			
			node.style.display="block";
			rePostBox(id);
		} else {
			closeBox();	
		}
	}
	
	function rePostBox(id){
		var h=$("#" + id).height();
		var t=$("#" + id).offset().top;
		var l=$("#" + id).offset().left - 62;
		
		$("#comboBox").css({top: (h + t), left: l});
	}
	
	function closeBox(){
		$("#comboBox").css("display", "none");
	}
</script>
<table border="1" bordercolor="#CCC" style="border-collapse: collapse; margin: auto auto;">
  <tr>
  	<td colspan="3" class="box" onClick="closeBox();">Schedule Training</td>
  </tr>
  <?php
  	$start=6;
  	for($i=1; $i <= 6; $i++){
  ?>
  <tr>
	  <?php
        for($j=1; $j <= 3; $j++){
			$time=date("H:i", mktime($start, 0, 0, 1, 1, 2014));
      ?>
  	<td valign="top" class="box1">
        <div class="box2" onClick="showCombo('hourBox<?php echo ((($i - 1) * 3) + $j); ?>');">
			<input id="hourBox<?php echo ((($i - 1) * 3) + $j); ?>" name="hourBox[]" value="<?php if($hourBox[((($i - 1) * 3) + $j) - 1] == "") echo $time; else echo $hourBox[((($i - 1) * 3) + $j) - 1]; ?>" style="width: 40px; border: none; background: none; height: 25px; cursor: pointer;" readonly />
        </div>
        <div class="box3" id="descBox<?php echo ((($i - 1) * 3) + $j); ?>" onClick="closeBox();"><textarea id="textBox" name="textBox[]" style="width: 100%; height: 100%; background: none; border: none; outline: none; resize: none; text-outline: none;"><?php echo $textBox[((($i - 1) * 3) + $j) - 1]; ?></textarea></div>
    </td>
	  <?php
			$start++;
        }
      ?>
  </tr>  
  <?php
	}
  ?>
</table>
<div id="comboBox" style="display: none; width: 165px; position: absolute;"></div>
        </td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="30" class="title_in_box2">Attendee Information</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>
    <tr>
      <td height="27" valign="top" style="padding:0; padding-left:20px;">
        <a onClick="viewList();" style="text-decoration:none; cursor:pointer;" onMouseOut="this.style.textDecoration='none'" onMouseOver="this.style.textDecoration='underline'"><strong>Manage Attendee</strong></a>
        <br /><br />
      <div style="max-height:500px; overflow:auto" id="listtraining">
        <table width="700" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
          <tr bgcolor="#F3F3F3">
            <th width="111" height="25" style="padding: 5px; font-size: 10px;">Employee  ID</th>
            <th width="195" style="padding: 5px; font-size: 10px;">Name</th>
            <th width="173" style="padding: 5px; font-size: 10px;">Position</th>
            <!--<th width="241" style="padding: 5px; font-size: 10px;">Title</th>-->
            <th width="36" style="padding: 5px; font-size: 10px;">&nbsp;</th>
          </tr>
          <?php
				for($i=0;$i<count($lists);$i++){
					$s1[$i]=$lists[$i];
					$s2[$i]=$lists2[$i];
					$s3[$i]=$lists3[$i];
					$s4[$i]=$lists4[$i];
					
					$query="select * from `tbempinfa` where `empid` = '".$s1[$i]."'";
					//echo $query;
					$mysql=sql_query($query);
					$r=sql_fetch_array($mysql);
					
					if(empty($s2)){	
						$s2[$i]=$r['firstname'];
						$s2[$i].=(!empty($r['midname']))?" ".$r['midname']:"";
						$s2[$i].=(!empty($r['lastname']))?" ".$r['lastname']:"";
					}						
						
					if(empty($s3[$i])){ $pos=@explode(",", $r['positionid']); $s3[$i]=$pos[1];}
					//if(empty($s4[$i])){ $ttl=@explode(",", $r['titleid']); $s4[$i]=$ttl[1];}
				}
				
				if(!empty($_SESSION["emplisttra_".$keico_username])){			
					for($i=0;$i<count($lists);$i++){
		  ?>
          <tr id="list1<?php echo $i;?>" onMouseOver="changeBG('list1<?php echo $i;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list1<?php echo $i;?>', 0);">
            <td height="25"style="padding:0"><input name="s1<?php echo $i;?>" type="text" id="s1<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s1[$i];?>"></td>
            <td style="padding:0"><input name="s2<?php echo $i;?>" type="text" id="s2<?php echo $i;?>" style="font-size:9px; border:0; width:100%;" readonly value="<?php echo $s2[$i];?>"></td>
            <td style="padding:0"><input name="s3<?php echo $i;?>" type="text" id="s3<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s3[$i];?>"></td>
            <!--<td style="padding:0"><input name="s4<?php echo $i;?>" type="text" id="s4<?php echo $i;?>" style="font-size:9px;  border:0; width:100%;" readonly value="<?php echo $s4[$i];?>"></td>-->
            <td align="center" style="padding:0"><img src="image/delete.gif" width="18" height="18" title="Remove" onClick="EmpListTRA('listtraining', '<?php echo $s1[$i];?>', 'remove')"></td>
          </tr>
          <?php		
					}
				}
		  ?>
        </table>
        <input name="listn" id="listn" type="hidden" value="<?php echo count($lists);?>">
      </div></td>
    </tr>
     <div style="clear:both; height:10px;"></div>
	<?php 
        $query="select * from `tbtrapurposea` where `tracode`='$tracode' order by `noid`";
        $mysql=sql_query($query);
        $num=sql_num_rows($mysql);		
        if($num > 0){
  ?>
    <tr>
      <td height="20"></td>
    </tr>
    <tr>
      <td height="30" class="title_in_box2">Request Purpose</td>
    </tr>
    <tr>
      <td height="5"></td>
    </tr>   
    <tr>
      <td>
        <tr>
          <td colspan="2" valign="top" style="padding:0; padding-left:10px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <?php
				/*if(!empty($pur1)){
					for($n=0;$n<count($purposes1);$n++){
						$p1[$n]=$purposes1[$n];
						$p2[$n]=$purposes2[$n];
					}
				}else{*/
		  			$n=0;
					while($r=sql_fetch_array($mysql)){
						$p1[$n]=$r['purpose'];
						$p2[$n]="";
						$n++;
					}
				//}
				
				$num=$n;
				
				for($n=0;$n<$num;$n++){
		  ?>
            <tr>
              <td width="5%" valign="top" style="padding:0"><?php echo $n + 1;?></td>
              <td width="95%" style="padding:0"><textarea name="purpose1<?php echo $n;?>" rows="2" readonly style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:95%;"><?php echo $p1[$n];?></textarea></td>
            </tr>
            <tr>
              <td style="padding:0">&nbsp;</td>
              <td style="padding:0"><textarea name="purpose2<?php echo $n;?>" rows="2" style="width:95%;" onKeyPress="return NotCharSpecial(event)"><?php echo $p2[$n];?></textarea></td>
            </tr>
            <?php
          		}
          ?>
            <input name="purn" type="hidden" value="<?php echo $n;?>">
          </table></td>
        </tr>
      </td>
    </tr>
    <?php
		}
	?>
    <tr>
      <td height="5"></td>
    </tr>
  </table>
</div>
<div style="clear:both; height:10px;"></div>
  <div style="border:1px solid #CCC; width:850px; overflow:hidden">
    <table width="846" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" class="title_in_box2"></td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
      <tr>
        <td class="asADS">
			<span style="padding:0">
				<?php
					if(($empid=="") || (strtolower($username)=="admin") || (getMyCookies("keico_empid")==$empid)){
						if($approved<>"c" && $approved2<>"c"){
				?>
						<input type="submit" name="save" id="save" value="Save" onClick="return tanyasave();" class="button_add">
				<?php
						}
					}
				?>
				<input type="button" name="back" id="back" value="Back" onClick="window.location='<?php echo $uri; ?>?menu=tbtralistrequesta.php'" class="button_other">
			</span>
			<?php 
				if(!empty($msg)){
					echo "&nbsp;&nbsp;&nbsp;$msg";
				}
			?>
			<span style="color:#F00000;font-weight:bold"><br /><br />
				&nbsp;&nbsp;&nbsp;* = Required <br/>
				<?php
				if($approved=="c" && $approved2=="c"){
							echo "Note! : Approval has been complete, Cannot Save!";
				}
				?>
			</span>
        </td>
      </tr>
      <tr>
        <td height="5"></td>
      </tr>
    </table>
  </div>
</div>
  <div id="controlFrm" style="position:absolute; background:#CCCCCC; width:660px; height:420px; top:450px; left:180px; visibility:hidden;">
    <div style="clear:both; height:1px;"></div>
    <div class="dragme" style="float:left; width:93.7%; height:30px; text-align:center; color:#F00; line-height:30px; background:#F5F5F5; margin:2px; cursor:move">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>List Employee</strong>
    </div><div style="float:left; width:5%; height:30px; text-align:center; color:#00F; line-height:30px; background:#F5F5F5; margin:2px; cursor:pointer;" onClick="hideList();" onMouseDown="this.style.color='#F00';" onMouseOut="this.style.color='#00F';" onMouseOver="this.style.color='#09F';">
      <strong>X</strong>
    </div>
    <div style="clear:both; height:5px;"></div>
    <div style="height:360px; background:#F9F9F9; width:630px; margin:0 10px 10px 10px; padding:0 0 10px 10px;">
    <div style="overflow:auto; height:350px;">
    <br />
    <table width="600" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
      <tr bgcolor="#F3F3F3">
        <th width="106" height="25" style="padding: 5px;">Emp ID</th>
        <th width="131" style="padding: 5px;">Name</td>
        <th width="133" style="padding: 5px;">Position</th>
        <th width="157" style="padding: 5px;">Title</th>
        <th width="29" style="padding: 5px;">&nbsp;</th>
      </tr>
      <?php
	  		$n=0;
			
			//baca training
			$query="select * from `tbtratraininga` where `trasubject`='$traininglist'";
			$mys=sql_query($query);
			$r=sql_fetch_array($mys);
			$tracategory=explode(",",$r['tracategory']);
			$query="select * from `tbtracategorya` where `categoryid`='$tracategory[0]' and `categoryname`='$tracategory[1]'";
			$mys=sql_query($query);
			$tra=sql_fetch_array($mys);
			
			$comp=$tra['companyid'];
			$pos=$tra['positionid'];
			$div=$tra['division'];
			$deptid=$rtra['deptid'];
			//$titleid=$rtra['titleid'];
			$empid=$rtra['empid'];
			$comp=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
			if (empty($rtra['empid'])){
				$ex_comp=explode(",",$comp);
				$comp=$ex_comp[1];
				if (!empty($comp)){
					$where.= "`companyid` like '%$comp%'";		
				}
				if (!empty($pos)){
					if (!empty($comp)){$where.=" and ";}
					$where.= "`positionid`='$pos'";
				}
				if (!empty($div)){
					if (!empty($comp)){$where.=" and ";}
					$where.= "`divisonid`='$div'";
				}
				if (!empty($deptid)){
					if (!empty($comp)){$where.=" and ";}
					$where.= "`deptid`='$deptid'";
				}
				/*if (!empty($titleid)){
					if (!empty($deptid)){$where.=" and ";}
					$where.= "`titleid`='$titleid'";
				}*/
			}else{
				$where=" where `empid`='$empid'";
			}
			if (!empty($where)){				
				$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
			}else{
				$query="select * from `tbempinfa` where (".$where.") and (`empstsid`<>'3,Not Active') ORDER BY `firstname` ASC";
			}
			
			$mysql=sql_query($query);
			while($r=sql_fetch_array($mysql)){
				$n++;
				//echo "ss".$companyid;exit;
				//select * from `tbempinfa` where companyid = '004,PT. DEMO'
				$name=$r['firstname'];
				$name.=(!empty($r['midname']))?" ".$r['midname']:"";
				$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
				
				$positions=@explode(",", $r['positionid']);
				$positionid=$positions[1];
				//$titles=@explode(",", $r['titleid']);
				//$titleid=$titles[1];
					  ?>
					  <tr id="list2<?php echo $n;?>" onMouseOver="changeBG('list2<?php echo $n;?>', 1); this.style.cursor='pointer';" onMouseOut="changeBG('list2<?php echo $n;?>', 0);" bgcolor="#FFFFFF">
						<td height="25" style="padding:0"><input name="t1" type="text" id="t1" style="font-size:11px; background:#FFF; border:0; width:100%;" size="18" readonly value="<?php echo $r['empid'];?>"></td>
						<td style="padding:0"><input name="t2" type="text" id="t2" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $name;?>"></td>
						<td style="padding:0"><input name="t3" type="text" id="t3" style="font-size:11px; background:#FFF; border:0; width:100%;" size="25" readonly value="<?php echo $positionid;?>"></td>
						<!--<td style="padding:0"><input name="t4" type="text" id="t4" style="font-size:11px; background:#FFF; border:0; width:100%;" size="30" readonly value="<?php echo $titleid;?>"></td>-->
						<td style="padding:0" align="center"><img src="image/add.gif" width="18" height="18" title="Add" onClick="EmpListTRA('listtraining', '<?php echo $r['empid'];?>', 'add')"></td>
					  </tr>
					  <?php
			}
	  ?>
    </table></td>
    </tr>
  <tr>
    <td>
    </td>
    </tr>
  </table>
    </div>
	
    </div>
  </div>
  <?php printListEmp("frmTRA");?>
</form>
</body>
</html>