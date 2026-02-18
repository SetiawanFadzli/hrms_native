<?php
	include "function_file/function_getsys.php";
	require "function_file/function_paging.php";
	getSystem();

	$valuemenu="tbtaccessloga.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Table Access Log";
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$myFile = "setting/tbt.dat";
	
	if ($_POST["save"]){
		$choice	=	$_POST["choice"];
		$fh 	= 	@fopen($myFile, 'w');
		$data 	= 	@fwrite($fh, $choice);
		@fclose($fh);	
	}
	
	$datepicker	=	$_POST["datepicker"];
	$datepicker2=	$_POST["datepicker2"];
	$datepicker3=	$_POST["datepicker3"];
	
	if ($_POST["export"]){
		echo "<script>window.open('app/settings/tbtaccesslogexporta.php?date1=$datepicker2&date2=$datepicker3', '_blank');</script>";
	}else if ($_POST["restart"]){
		exec("C:\\xampp\htdocs\hrms_emi\setting\shellService.exe");
		exec('Taskkill /IM KeicoHRMS.exe /F');
	}else if($_POST['repair']){
		$S="REPAIR TABLE `tbarawdata`";
		sql_query($S);
		echo "<script type='text/javascript'>alert('Repair Success!');</script>";
	}else if ($_POST["get"]){
		$dt=str_replace("-", "", $_POST["datepicker"]);
		
		$myfile="rd/".$dt.".dat";
		$thisline=0;
		
		if (file_exists($myfile)){			
			$fh 		= @fopen($myfile, 'r');
			$thefile 	= @fread($fh, @filesize($myfile));
			@fclose($fh);
				
			if(!empty($thefile)){
				$thislines	=	@explode("\n", $thefile);		
				$thisline	=	count($thislines);
			}		
		} 
		
		for ($i=0; $i < $thisline; $i++){
			if(!empty($thislines[$i])){
				$row	=	@explode(",", $thislines[$i]);
				$no		=	$row[0];
				$no		=	substr("0000000", 0, 7 - strlen($no)).$no;
				$id		=	$row[1];
				$fk		=	$row[2];
				$dt		=	$row[3];
				$time	=	$row[4];
				$mode	=	$row[5];
					
				// Pencarian user ID untuk mendapatkan No Induk Karyawan 
				$thisquery		=	"select * from `tbempinfa` where `userid` = '$id'";
				$thismysql		=	sql_query($thisquery);
				$thisexe		=	sql_fetch_array($thismysql);
				if($thisexe) $id	=	$thisexe['empid'];
					
				$thisquery		=	"delete from `tbarawdata` where `datet` = '$dt' and `time`='$time' and `empid`='$id'";
				sql_query($thisquery);
					
				// Memasukan data dari mesin kedalam database
				$thisquery="insert into `tbarawdata`(`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, 
							`mode`, `proc`, `updateid`, `username`, `approved`, `notapproved`, `acc`) values ('$id', 
							'$dt', '$time', '$fk', '0', '$no', 'E104', '$mode', '0', '$now', '$keico_username', 'c', 
							'u', 'System')";
				
				sql_query($thisquery);
			}
		}
		
		if ($datepicker==date("Y-m-d")) $_SESSION["linesrows"]=$thisline - 1;
		
		$datepicker	=	$_POST["datepicker"];
	}
	
	if(!file_exists($myFile)){
		$fh 	= @fopen($myFile, 'w');
		$data 	= @fwrite($fh, "0");
		@fclose($fh);	
	}
	
	$fh 	= @fopen($myFile, 'r');
	$text 	= fread($fh, filesize($myFile));
	@fclose($fh);	
	
	if($text!="1"){ $ya1="checked"; $ya2=""; } else { $ya1=""; $ya2="checked"; }
	
	if ($fndmenu>0){
		if($arrmenuread[$fndmenu]!="c"){
			echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
		}
	}else{
		echo "You don`t have access  this page..<br />Please contact your administrator, if you want to access this page..";exit();
	}
	
	$mytext	=	"setting/setip.dat";
	
	getFileTextStatus();
	
	if (strtolower($_GET["action"]) == "viewemployee"){
		setMyCookies("empidemp", $_GET["id"]);
		
		header("location:employee.php?menu=tbempinfa.php");
	}

	if (getMyCookies("pagetitle") != $valuemenu){
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");//
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
		
		header("location:".$_SERVER["PHP_SELF"]."?menu=tbtaccessloga.php");
	}
	
	setMyCookies("pagetitle", $valuemenu);
	
	if(intval($_GET["page"])>0){
		$page	=	intval($_GET["page"]);
		setMyCookies("pagecookies", $page);
	}else{
		$page=(intval(getMyCookies("pagecookies")) == 0)?1:getMyCookies("pagecookies");
	}
	
	if(!empty($_GET["order"])){
		$order	=	strtolower($_GET["order"]);
		
		if(strtolower(getMyCookies("order")) == strtolower($_GET["order"])){
			$sort=(strtolower(getMyCookies("sort"))=="asc")?"desc":"asc";
		}else{
			$sort="asc";
		}
		
		setMyCookies("order", $order);
		setMyCookies("sort", $sort);
	}else{
		$order	=	getMyCookies("order");
		$sort	=	getMyCookies("sort");
	}
		
	if($_POST["go"]){
		$tfind	=	$_POST["tfind"];
		$order	=	"";
		$sort	=	"";
		
		clearMyCookies("order");
		clearMyCookies("sort");
		setMyCookies("tfindcookies", $_POST["tfind"]);
	}else{
		$tfind=getMyCookies("tfindcookies");
	}
	
	if ($_POST["get_backup"]){ //LOG-20161124A
		$datepicker_from	=	$_POST['datepicker4'];
		$datepicker_to		=	$_POST['datepicker5'];
		$fromMachine		=	$_POST['fromMachine'];
		$dir    			= 	'RD/Backup_GLOG/';
		$files1 			=	scandir($dir);
		
		for($count_arr=0;$count_arr<=count($files1);$count_arr++){
			$nm_file=$files1[$count_arr];
			echo $nm_file."<br/>";
			list($gLOG,$noMchn,$dtatime)=explode("_",$nm_file);
			
			if(strlen($fromMachine)==1){
				$fromMachine	=	"00".$fromMachine;
			}elseif(strlen($fromMachine)==2){
				$fromMachine	=	"0".$fromMachine;
			}else{
				$fromMachine	=	$fromMachine;
			}
			
			$dtatime_new		=	"20".substr($dtatime,4,2)."-".substr($dtatime,2,2)."-".substr($dtatime,0,2);
			// echo "Dtatime_new =>".$dtatime_new."<br/>";
			// echo "Datepicker from =>".$datepicker_from."<br/>";
			// echo "Datepicker to =>".$datepicker_to."<br/>";
			if($dtatime_new>=$datepicker_from && $dtatime_new <= $datepicker_to){
				// echo "Masuk  Sini";
				if($noMchn==$fromMachine){
					$NAMA_FILE	=	$files1[$count_arr];
					$myfile		=	"RD/Backup_GLOG/".$NAMA_FILE;
					$thisline	=	0;
					
					if (file_exists($myfile)){	//
						$fh 	 =	@fopen($myfile, 'r');
						$thefile = @fread($fh, @filesize($myfile));
						@fclose($fh);
							
						if(!empty($thefile)){
							$thislines	=	@explode("\n", $thefile);		
							$thisline	=	count($thislines);
						}		
					}
		
					for ($i=0; $i < $thisline; $i++){
						if(!empty($thislines[$i])){
							$row	=	preg_split("/[\t]/", $thislines[$i]);
							$id		=	$row[1];
							$acess	=	$row[3];
							$mode	=	$row[4];
							$fk		=	$row[6];
							$dtTime	=	$row[8];
							
							$dtTime_e		=	explode(" ",$dtTime);
							$dt				=	$dtTime_e[0];
							$time			=	$dtTime_e[1];
							$now			=	date(Y-m-d);
							$keico_username	=	getMyCookies("keico_username");
							$no				=	substr("0000000", 0, 7 - strlen($Nopid[1])).$Nopid[1];
							
							if($acess=="1"){ 
								// Pencarian user ID untuk mendapatkan No Induk Karyawan
								$thisquery	=	"select * from `tbempinfa` where `userid` = '$id'";
								$thismysql	=	sql_query($thisquery);
								$thisexe	=	sql_fetch_array($thismysql);
								if($thisexe) $id=$thisexe['empid'];
									
								$thisquery	=	"delete from `tbarawdata` where `datet` = '$dt' and `time`='$time' and `empid`='$id'";
								sql_query($thisquery);
								
								// Memasukan data dari mesin kedalam database
								$thisquery	=	"insert into `tbarawdata`(`empid`, `datet`, `time`, `fk`, `trans`, `nodeid`, `event`, ";
								$thisquery.=	"`mode`, `proc`, `updateid`, `username`, `approved`, `approved2`, `approve3`) values ('$id', '$dt', '$time', '$fk', ";
								$thisquery.=	"'0', '$no', 'E104', '$mode', '0', '$now', '$keico_username', 'c', 'c', 'c')";
								// echo $thisquery."<br/>";
								sql_query($thisquery);
							}
						}
					}
				}
			}
		}
		// exit;
		if ($datepicker==date("Y-m-d")) $_SESSION["linesrows"]=$thisline - 1;
		echo  "<script type='text/javascript'>alert('Process Success');</script>";
	}
	
	function clearCOOKIES(){
		clearMyCookies("empidemp");
		setMyCookies("pagecookies", "1");
		clearMyCookies("order");
		clearMyCookies("sort");
		clearMyCookies("tfindcookies");
	}
	
	function getFileTextStatus(){	
		global $thisrowtext;global $mytext;
		
		if (file_exists($mytext)){
			$lines		=	array();
			$myrows		=	array();
			
			$fh 		= 	@fopen($mytext, 'r');
			$theData	= 	@fread($fh, @filesize($mytext));
			@fclose($fh);
			$max		=	0;
			
			if(!empty($theData)){
				$lines	=	@explode("\n", $theData);
				
				for ($i=0; $i < count($lines); $i++){
					if(!empty($lines[0])){
						$max++;
						$myrows[$i]			=	@explode(",", $lines[$i]);
						$thisrowtext[$max]	=	substr("0000000", 0, 7 - strlen($myrows[$i][0])).$myrows[$i][0].",".$myrows[$i][4];
					}
				}
			}		
		}
	}
	
	if(empty($datepicker)) $datepicker=date("Y-m-d");
	if(empty($datepicker2)) $datepicker2=date("Y-m-d");
	if(empty($datepicker3)) $datepicker3=date("Y-m-d");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Table -> Access Log</title>
		<?php echo $grabber; ?>
		<style type="text/css">
			img{border:0;}
			.quest a:link, .quest a:visited{text-decoration:none; color:#C33; font-weight:600; line-height:18px; font-size:10px;}
			.quest a:hover{text-decoration:none; color:#36C; font-weight:600; font-size:10px;}
			
			.title{
				font-family:Georgia, "Times New Roman", Times, serif;
				font-size:11px;
				font-weight:bold;
				color:#930;
				text-decoration:underline;
				line-height:25px;
			}
		</style>
		<script language="javascript">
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
				
				$( "#datepicker3" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker3" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker4" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker4" ).datepicker( "option", "showAnim", "slideDown" );
				
				$( "#datepicker5" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker5" ).datepicker( "option", "showAnim", "slideDown" );
			});
	
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
				return showWait();
			}
	
			function showWait(){
				var wait=document.getElementById("wait").style;
				var content=document.getElementById("content").style;
				wait.visibility="visible";
				wait.top="75px";
				content.visibility="hidden";
			}
	
			function changeBG(varID, eventMouse){
				if (eventMouse == 1){
					window.document.getElementById(varID).style.background="#F5F5F5";
				}else{
					window.document.getElementById(varID).style.background="#FFFFFF";	
				}
			}
	
			function clickIMG(linkdirect){
				window.location=linkdirect;
			}
	
			function cekSelected(){
				h=0;
				i=0;
				j=parseInt(document.getElementById("num").value);
				
				for (i=1;i<=j;i++){
					if(document.getElementById("chk"+i).checked == true){
						h=1;
						if(confirm("Are your sure for delete selected records..?!")){
							document.forms["frmAccLog"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&action=delete'; document.forms["frmAccLog"].submit();
						}else{
							break;
						}
					}
				}
				
				if(h==0){alert ("No Records selected for delete..");}
			}
		</script>
	</head>

	<body id="content">
		<p class="title_top_content">Access Log</p>
		<?php if(!empty($msg)) echo "<span style='color:#F00;font-weight:bold;'>$msg</span><br /><br />";?>

		<form name="frmAccLog" method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&page=1">
			<!--<hr width="100%" color="#666666">-->
			<p><span class="title">List Data Log</p>
			<table width="900" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td style="padding:0">
						<strong>Find</strong>&nbsp;&nbsp;&nbsp;&nbsp;
						<input name="tfind" type="text" onKeyPress="return NotCharSpecial(event)" value="<?php echo $tfind;?>"> <input name="go" type="submit" class="go" value="GO">
					</td>
				</tr>
			</table>
			<br />
			<div class="quest">
				<table width="900" border="1" cellpadding="2" cellspacing="2" style="border-collapse: collapse;">
					<tr bgcolor="#F9F9F9">
						<td width="123" height="25" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=id'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Employee ID</strong>
								<?php 
								if($order=="id") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
						<td width="200" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=name'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Full Name</strong>
								<?php 
								if($order=="name") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
						<td width="122" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=datet'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Date</strong>
								<?php 
								if($order=="datet") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
						<td width="92" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=timet'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Time</strong>
								<?php 
								if($order=="timet") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
						<td width="92" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=status'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Status</strong>
								<?php 
								if($order=="status") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
						<td width="119" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=nid'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>NID</strong>
								<?php 
								if($order=="nid") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
						<td width="92" align="center" style="font-size:9px">
							<div onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtaccessloga.php&order=mode'" onMouseOver="this.style.cursor='pointer';this.style.color='#003366'" onMouseOut="this.style.color='#00F'"><strong>Mode</strong>
								<?php 
								if($order=="mode") {
									$show="<span style='position:absolute'>&nbsp;&nbsp;<img src='";
									if(strtolower($sort)=="asc") $show.="image/up.gif"; else $show.="image/down.gif";
									$show.="' height='7' width='10' /></span>";
									echo $show;
								}
								?>
							</div>
						</td>
					</tr>
					<?php
					$Rlimit		=	$_REQUEST["limits"];
					if(empty($Rlimit)) $Rlimit=15;
					
					$position	=	($page * $Rlimit)-$Rlimit+1;
					
					$n			=	0;
					
					// Pendifinisian variable pencarian	
					$FROM		=	"`tbempinfa` a inner join `tbarawdata` b on ";
					$FROM.=			"a.`empid`=b.`empid`";	
					
					// $tgl		=	strtotime(date('Y-m-d'))-(86400*3); // -3 hari dari tgl skr
					$tgl		=	strtotime(date('Y-m-d'))-(86400*30); // -3 hari dari tgl skr
					$tgl1		=	date('Y-m-d',$tgl);
					
					if (strtolower($tfind)=="in") {
						$tfind	=	'0';
					}elseif(strtolower($tfind)=="out") {
						$tfind	=	'30';
					}
					
					$WHERE		=	"(a.`empid` like '%$tfind%' or CONCAT(a.`firstname`, ' ', a.`midname`, ' ', a.`lastname`) like '%$tfind%')";
					
					if ($tfind==''){
						$WHERE.=" and b.`datet` >='$tgl1' and b.`time`<>'00:00:00'";
					}else{
						if ($tfind=='0' or $tfind=='30') {
							$WHERE.="and b.`fk` = '$tfind' and b.`datet` >='$tgl1' and b.`time`<>'00:00:00'";
						}else{
							$WHERE.=" and b.`datet` >='$tgl1' and b.`time`<>'00:00:00'";
						}
					}
					
					if($order=="id") 	$ORDER="a.`empid`";
					if($order=="name") 	$ORDER="a.`firstname`";
					if($order=="datet") $ORDER="b.`datet`";
					if($order=="timet") $ORDER="b.`time`";
					if($order=="status")$ORDER="b.`fk`";
					if($order=="nid") 	$ORDER="b.`nodeid`";
					
					if(!empty($ORDER)){ 
						$ORDER	=	" ORDER BY ".$ORDER." ".$sort;
					}else{
						$ORDER	=	" ORDER BY b.`datet` desc, b.`time` desc";
					}
					// akhir pendifinisian
					
					$query	=	"a.`empid`, a.`firstname`, a.`midname`, a.`lastname`, ";
					$query.=	"b.`datet`, b.`time`, b.`fk`, b.`nodeid`, b.`mode` from ".$FROM." where ".$WHERE.$ORDER;
					
					if(strtolower($DBTYPE) == "sql server")
						$query	=	"SELECT TOP 350 " . $query;
					else
						$query	=	"SELECT " . $query ." LIMIT 350";
					
					$mysql		=	sql_query($query);
					
					while($r=sql_fetch_array($mysql)){
						$inccolor+=	1; 

						if (($inccolor>=$position) && ($inccolor<($position+$Rlimit))){			
							$n++;
							
							$name=$r['firstname'];
							$name.=(!empty($r['midname']))?" ".$r['midname']:"";
							$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
							
							$datet		=	date("d F Y", strtotime($r['datet']));
							$timet		=	$r['time'];
							$status		=	intval($r['fk']);
							$nid		=	$r['nodeid'];	
							$mode		=	$r['mode'];
							
							$query		=	"select * from `tbtfka`";
							$exequery	=	sql_query($query);
							$row		=	sql_fetch_array($exequery);
							$status		=	$row['fk'.$status];			
							
							for($i=1;$i<=count($thisrowtext);$i++){
								$fnd	=	@strstr($thisrowtext[$i], $nid);
								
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
									$mode	=	"by CD2";
									break;
								case 1:
									$mode	=	"by ID";
									break;
								case 2:
									$mode	=	"by CD";
									break;
								case 3:
									$mode	=	"by ID&CD";
									break;
								case 4:
									$mode	=	"by FP";
									break;
								case 5:
									$mode	=	"by ID&FP";
									break;
								case 6:
									$mode	=	"by CD&FP";
									break;
								case 7:
									$mode	=	"by ID&CD&FP";
									break;
								case 8:
									$mode	=	"Access by Limit Time";
									break;
								case 9:
									$mode	=	"Anti pass back";
									break;
								case 10:
									$mode	=	"Time Zone";
									break;
								case 11:
									$mode	=	"Area";
									break;
							}
							/*onClick="window.location='tbtaccessloga.php?action=viewemployee&id=<?php echo $r['empid'];?>'"*/;
				  ?>
							<tr onMouseOver="changeBG('bg<?php echo $n;?>', '1');" onMouseOut="changeBG('bg<?php echo $n;?>', '0')" id="bg<?php echo $n;?>" >      
								<td height="25" style="padding:0"><input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" readonly value="<?php echo "&nbsp;&nbsp;&nbsp;".$r['empid'];?>" style="background:#FFF; font-size:9px; width:100%; border:0;"></td>
								<td style="padding:0"><input name="name" type="text" id="name" readonly value="<?php echo "&nbsp;&nbsp;&nbsp;".$name;?>" style="background:#FFF; font-size:9px; width:100%; border:0;"></td>
								<td style="padding:0"><input name="datet" type="text" id="datet" readonly value="<?php echo "&nbsp;&nbsp;&nbsp;".$datet;?>" style="background:#FFF;font-size:9px; width:100%; border:0;"></td>
								<td style="padding:0"><input name="timet" type="text" id="timet" readonly value="<?php echo $timet;?>" style="background:#FFF; width:100%; text-align:center; font-size:9px; border:0; "></td>
								<td style="padding:0"><input name="status" type="text" id="status" readonly value="<?php echo strtoupper($status);?>" style="background:#FFF; width:100%;font-size:9px; text-align:center; border:0;"></td>
								<td style="padding:0"><input name="nid" type="text" id="nid" readonly value="<?php if($nid =="0000000"){echo "&nbsp;&nbsp;&nbsp;MANUAL";}else{ echo $nid; }?>" style="background:#FFF; width:100%;font-size:9px; border:0;"></td>
								<td style="padding:0"><input name="mode" type="text" id="mode" readonly value="<?php if($mode =="1"){ echo "&nbsp;&nbsp;&nbsp;MANUAL";}else{ echo $mode;}?>" style="background:#FFF; width:100%;font-size:9px; text-align:center; border:0;"></td>
							</tr>
					<?php
						}
					}
					?>
				</table>
			</div>
		<?php
			$Rcount	=	sql_num_rows($mysql);
			$Rpages	=	ceil($Rcount/$Rlimit);	
			$PagingPage=new PagingPage107(intval($Rcount), intval($Rpages), intval($page));
			$PagingPage->PrintLinkPage();
		?>
		<br /><br />
		
		
		
		<table width="900" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td class="title_in_box1" height="30" style="padding:0 5px;">Setting Get Data</td>
				</tr>
				<tr>
					<td height="30" style="line-height:25px; border-left:1px solid #CCC; border-right:1px solid #CCC; padding-left: 10px;"><strong>
						<div style="float:left; width: 30px;"><input type="radio" name="choice" id="choice" value="0" <?php echo $ya1;?>></div>
						<div style="float:left; margin-top:-2px; width:100px;">Manual</div>
						<div style="float:left; width: 30px;"><input type="radio" name="choice" id="choice" value="1" <?php echo $ya2;?>></div>
						<div style="float:left; margin-top:-2px">Auto</div></strong>
					</td>
				</tr>
				<tr>
					<td height="50" style="border:1px solid #CCC; border-top:0; padding-left: 5px;">
						<input name="save" type="submit" class="button_add" value="Save Setting"> &nbsp; 
						<input name="restart" type="submit" class="button_delete" value="Restart Service"> &nbsp;
						<input name="repair" type="submit" class="button_other" value="Repair Table Raw Data">
					</td>
				</tr>
			</table>
			<br />
			<table width="900" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td height="30" colspan="2" class="title_in_box2" style="padding:0 5px;">Get Data Machine</td>
				</tr>
				<tr>
					<td height="5" colspan="2" style="border-left:1px solid #CCC; border-right:1px solid #CCC;">&nbsp;</td>
				</tr>
				<tr>
					<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;"><strong>Date</strong></td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" align="top">
						&nbsp; &nbsp; &nbsp; 
						<input name="get" type="submit" class="button_other" value="  Get Data Machine  " onClick="return cekDate('datepicker');">
						&nbsp;
					</td>
				</tr>
				<tr>
					<td height="15" colspan="2" style="border:1px solid #CCC; border-top:0;"></td>
				</tr>
			</table>
			<br/>
			<table width="900" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td height="30" colspan="2" class="title_in_box2" style="padding:0 5px;">Get Data Backup Machine</td>
				</tr>
				<tr>
					<td height="5" colspan="2" style="border-left:1px solid #CCC; border-right:1px solid #CCC;"></td>
				</tr>
				<tr>
					<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;"><strong>From Machine</strong> </td> 
					<td>
						<select name="fromMachine" id="fromMachine">
							<?php
								for ($j=1; $j <= 1; $j++){
							?>
									<option value="<?php echo $j;?>"><?php echo $j;?></option>
							<?php
								}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;">
						<strong>From Date</strong>
					</td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input type="text" name="datepicker4" id="datepicker4" value="<?php echo $datepicker4;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker4').focus();" align="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <span style="color:red;">Max 3 Days to export</span>
					</td>
				</tr>
				<tr>
					<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;">
						<strong>To Date</strong>
					</td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input type="text" name="datepicker5" id="datepicker5" value="<?php echo $datepicker5;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker5').focus();" align="top">
					</td> 
				</tr>
				<tr>
					<td height="50" colspan="2" style="border:1px solid #CCC; border-top:0;"><input name="get_backup" type="submit" class="button_other" value="  Get Data Backup  " onClick="return cekDate('datepicker');"></td>
				</tr>
			</table>
			<BR/>
			<table width="900" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td height="30" colspan="2" class="title_in_box2" style="padding:0 5px;">Raw Data</td>
				</tr>
				<tr>
					<td height="5" colspan="2" style="border-left:1px solid #CCC; border-right:1px solid #CCC;">&nbsp;</td>
				</tr>
				<tr>
					<td width="104" height="30" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;"><strong>Date</strong></td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input type="text" name="datepicker2" id="datepicker2" value="<?php echo $datepicker2;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker2').focus();" align="top">
						&nbsp; &nbsp; &nbsp;&nbsp;
						<input type="text" name="datepicker3" id="datepicker3" value="<?php echo $datepicker3;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker23).focus();" align="top">
					</td>
				</tr>
				<tr>
					<td width="104" height="40" style="line-height:25px; border-left:1px solid #CCC; padding-left: 15px;"></td>
					<td width="796" style="line-height:25px; border-right:1px solid #CCC;">
						<input name="export" type="submit" class="button_other" value="  Export Raw Data  " onClick="return cekDate('datepicker');" style="margin: 0;">
					</td>
				</tr>
				<tr>
					<td height="15" colspan="2" style="border:1px solid #CCC; border-top:0;"></td>
				</tr>
			</table>
			<br /><br />
		
	</form>
	<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px">
		<img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong>
	</div>
</body>
</html>