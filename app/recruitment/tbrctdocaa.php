<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbrctlistdoca.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Core Performance";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");
	if($arrmenuread[$fndmenu]!="c"){ 
		echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		exit;
	}
	
	//cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
	$empid="";
	if (strtolower($username)!="admin"){
		$str="select * from `tbsecusernamea` where username='$username'";
		$mys=sql_query($str);
		$dtsec=sql_fetch_array($mys);
		$empid=$dtsec['empid'];		
	}
	
	if($_POST["search"]){
		$opt1=$_POST["opt1"];
		clearMyCookies("coreapr");
		setMyCookies("optapr", $opt1);
		
		header("location:tblstempinfa.php?callphp=".$uri."?menu=tbrctdocaa.php");
	
	}else if((strtolower($_GET["action"]) == "selectuser") || (strtolower($_GET["action"]) == "selected")){
		
		$empid2=getMyCookies("empidrct");
		$core=getMyCookies("coreapr");
		$opt1=getMyCookies("optapr");
		$emp=$_GET['empid'];
		getDataCore();
		$empid=$_GET["empid"];
	}else if($_POST["save"]){
		
		$empid=$_POST["empid"];
		$empid2=getMyCookies("empidrct");
		$titleid2=$_POST["titleid2"];
		$positionid2=$_POST["positionid2"];
		$core=$_POST["core"];
		$opt1=$_POST["opt1"];
		$n=intval($_POST["n"]);
		$n2=intval($_POST["n2"]);
		$n3=intval($_POST["n3"]);
		
		$value1=0;
		$value2=0;
		
		for($i=1;$i<=$n;$i++){			
			if($_POST["opt1".$i]!=""){
				$answer1.=(intval($_POST["opt1".$i]) < 1)?1:intval($_POST["opt1".$i]);
			}
			
			// if($_POST["answ2".$i]!=""){
				// $answer2.=(intval($_POST["answ2".$i]) > 4)?4:intval($_POST["answ2".$i]);
			// }
			
			// $conclusionansw1.=$_POST["comment1".$i];
			// $conclusionansw2.=$_POST["comment2".$i];
			
			// if($_POST["answ1".$i]!=""){
				// $answ1[$i]=(intval($_POST["answ1".$i]) < 1)?1:intval($_POST["answ1".$i]);
			// }
			
			// if($_POST["answ2".$i]!=""){
				// $answ2[$i]=(intval($_POST["answ2".$i]) < 1)?1:intval($_POST["answ2".$i]);
			// }
			
			// $conclusion1[$i]=$_POST["comment1".$i];
			// $conclusion2[$i]=$_POST["comment2".$i];
			// $value1+=$answ1[$i];
			// $value2+=$answ2[$i];
			
			$answer1.=",";
			// $answer2.=",";
			// $conclusionansw1.="^";
			// $conclusionansw2.="^";
		}
		
		for($i=1;$i<=$n2;$i++){			
			if($_POST["opt2".$i]!=""){
				$answer2.=(intval($_POST["opt2".$i]) < 1)?1:intval($_POST["opt2".$i]);
			}
			$answer2.=",";
		}	
		
		for($i=1;$i<=$n3;$i++){			
			if($_POST["opt3".$i]!=""){
				$answer3.=(intval($_POST["opt3".$i]) < 1)?1:intval($_POST["opt3".$i]);
			}
			$answer3.=",";
		}	
		
		if($n!=0){ $answer1 = substr($answer1, 0, strlen($answer1) - 1);}
		if($n!=0){ $answer2 = substr($answer2, 0, strlen($answer2) - 1);}
		if($n!=0){ $conclusionansw1 = substr($conclusionansw1, 0, strlen($conclusionansw1) - 1);}
		if($n!=0){ $conclusionansw2 = substr($conclusionansw2, 0, strlen($conclusionansw2) - 1);}
			$concluresult=$_POST['concluresult'];
			$assessvalue=$_POST['assessvalue'];
			$status=$_POST['status'];
			$query="select * from `tbrctdocaa` where `empid` = '$empid2' and `appraiserid`='$empid' ";
			
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			
			if(!$r){			
				$query="insert into `tbrctdocaa` (`empid`, `appraiserid`, `titleid`, `positionid`, 
						`updated`, `username`, 
						`answer1_level`, `answer2_level`, `answer3_level`) values ('$empid2', '$empid', '$titleid2', 
						'$positionid2', '$now', '$username', '$answer1', '$answer2', '$answer3')";
			}else{
				$query="update `tbrctdocaa` set `empid`='$empid2', `appraiserid`='$empid', 
						`titleid`='$titleid2', `positionid`='$positionid2', `answer1_level`='$answer1', `answer2_level`='$answer2', `answer3_level`='$answer2'
						where `empid` = '$empid2' ";
			}
			$hasil=sql_query($query);
			
			$s="SELECT * FROM `tbrctinterviewa` where `empid`='$empid'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$c_recruitid=$d['recruitid'];
			$id_interview=$d['id_interview'];
			$ex_recruitid=explode(",",$c_recruitid);
			$count_recruitid=count($ex_recruitid);
			
			$s="SELECT * FROM `tbrctdocaa` where `appraiserid` ='$empid'";
			$q=sql_query($s);
			$c_empid=sql_num_rows($q);
			
			if($c_empid==$count_recruitid){
				sql_query("UPDATE `tbrctinterviewa` SET `status`='1' WHERE id_interview='$id_interview'");
			}
			
			if($hasil){
				$msg="Save process success...";
				echo "<script type='text/javascript'>alert('Save process success...');</script>";
				header("location:recruitment.php?menu=tbrctlistdoca.php");
				
			}else{
				$msg="Save process fail...";
			}
	}else{		
		$empid2=getMyCookies("empidrct");
		
		getDataCore();
	}
	
	if(strtolower(getMyCookies("keico_username"))=="everyone"){
		$empid=getMyCookies("keico_empid");
	}
	$query="select * from `tbempinfa` where `empid` = '$empid'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name=$r['firstname'];
	$name.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	$divisionid=$r['divisionid'];
	$deptid=$r['deptid'];
	$titleid=$r['titleid'];
	$positions=@explode(",", $r['positionid']);
	$positionid=$positions[1];
	$statuses=@explode(",", $r['empstsid']);
	$status=$statuses[1];
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	if(!$r){
		$query="select * from `tbrctdocaa` where `appraiserid` = '$empid2'";	
	}
	$query="select * from `tbrctpersinfa` where `empid` = '$empid2'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	$name2=$r['firstname'];
	$name2.=(!empty($r['midname']))?" ".$r['midname']:"";
	$name2.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	
	if(empty($titleid2)){
		$titleid2=$r['titleid'];
	}
	
	if(empty($positionid2)){
		$positionid2=$r['positionid'];
	}

	if(empty($salary2)){
		$salary2=$r['salary'];
	}

	function getDataCore(){
		global $empid;global $empid2;global $opt1;
		global $core;global $answ1;global $answ2;global $conclusion1;global $conclusion2;
		global $assessvalue; global $concluresult; global $status2; global $reason1; global $reason2;
		global $reason3; global $reason4; global $otherPosition; global $emp; global $opt2;global $opt3;
		
		
	
		$query="select * from `tbrctpersinfa` where `empid` = '$empid2'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$name2=$r['firstname'];
		$name2.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name2.=(!empty($r['lastname']))?" ".$r['lastname']:"";
		
		if(empty($titleid2)){
			$titleid2=$r['titleid'];
		}
		
		if(empty($positionid2)){
			$positionid2=$r['positionid'];
		}
	
		if(empty($salary2)){
			$salary2=$r['salary'];
		}

		$answ1=array();$answ2=array();$conclusion1=array();$conclusion2=array();
		
		$id_recruit=getMyCookies("empidrct");
		// $id_appr=getMyCookies("keico_empid");
		
		if($emp==""){
			$id_appr=getMyCookies("keico_empid");
		}else{
			$id_appr=$emp;
		}
		$query="SELECT * FROM `tbrctdocaa` where `empid`='$id_recruit' and `appraiserid`='$id_appr'";
		
	
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		$empid=($r['appraiserid']==""?$empid:$r['appraiserid']);
		$assessvalue=$r['resultvalue'];
		$concluresult=$r['resultconclu'];
		$status2=$r['resultstatus'];
		$answ1s=@explode(",", $r['answer1_level']);
		$answ2s=@explode(",", $r['answer2_level']);
		$answ3s=@explode(",", $r['answer3_level']);
		$conclusion1s=@explode("^", $r['conclusion1']);
		$conclusion2s=@explode("^", $r['conclusion2']);
		$reason1=$r['reason1'];
		$reason2=$r['reason2'];
		$reason3=$r['reason3'];
		$reason4=$r['reason4'];
		$otherPosition=$r['otherPosition'];
		$opt1=array();	
		$opt2=array();	
		$opt3=array();	
		if (!empty($r['answer1_level'])){
			for($i=1;$i<=count($answ1s);$i++){
			
				$opt1[$i]=$answ1s[$i-1];
				
			}
		}
		
			
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$opt2[$i]=$answ2s[$i-1];
			}
		}
		
		if (!empty($r['answer3_level'])){
			for($i=1;$i<=count($answ3s);$i++){
				$opt3[$i]=$answ3s[$i-1];
			}
		}
		
		
		if (!empty($r['conclusion1'])){
			for($i=1;$i<=count($conclusion1s);$i++){
				$conclusion1[$i]=$conclusion1s[$i-1];
			}
		}
		
		if (!empty($r['conclusion2'])){
			for($i=1;$i<=count($conclusion2s);$i++){
				$conclusion2[$i]=$conclusion2s[$i-1];
			}
		}	
	}
	
	
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Appraisal -> Core Performance</title>
<?php echo $grabber; ?>
<script language="javascript">
	
	
	function tanyaSave(){
		var empid=document.getElementById("empid").value.replace(" ", "");
		var empid2=document.getElementById("empid2").value.replace(" ", "");
		var core=document.getElementById("core").value.replace(" ", "");
		
		if(empid=="" || core==""){
			alert("Can not proceed.. Require is empty..");
			
			return false;
		}else{
			if(core=="SubOrdinates" && empid2==""){
				alert("Can not proceed.. Require is empty (Appraiser ID)..");
				
				return false;
			}else{
				if(confirm("Do yo want to save data ?!")){
					return true;
				}else{
					return false;
				}
			}
		}
	}
	function showWait(){
		var wait=document.getElementById("wait").style;
		var content=document.getElementById("content").style;
		var container=document.getElementById("container").style;
		wait.visibility="visible";
		wait.top="75px";
		content.visibility="hidden";
		container.visibility="hidden";
	}
	
	function showDefault(){
		document.getElementById("container").style.visibility="visible";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
	}
	
	function showFind(){
		document.getElementById("container").style.visibility="hidden";	
		document.getElementById("srcEMP").style.visibility="visible";	
		var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
		var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
	}
	
	function changePeriode(){
		var value=document.getElementById("category").value;var frame=document.getElementById("periode");if (value == "2,Daily"){frame.innerHTML=" &nbsp;&nbsp; For periode &nbsp;&nbsp; <select name='periode'><option value='1'>1&nbsp;&nbsp;&nbsp;&nbsp;</option><option value='2'>2&nbsp;&nbsp;&nbsp;&nbsp;</option></select> &nbsp;&nbsp; on this month";}else if (value == ""){frame.innerHTML="<span style='color:#F00; font-weight:bold; vertical-align:top;'>&nbsp;&nbsp;*</span>";}else{frame.innerHTML="";}
	}
	
	function changePosition(){
		
		var status=document.getElementById("status2").value;
	
		if(status=="otherPass"){
			document.getElementById("otherPosition").style.visibility="visible";	
		}else{
			document.getElementById("otherPosition").style.visibility="hidden";	
		}
	}
	
</script>
<style type="text/css">

</style>
</head>

<body>
<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Assessment Factors</div>

<!--FORM=====================================================================================-->
<form name="frmTable" method="post" action="<?php echo $uri; ?>?menu=tbrctdocaa.php">
	<div id='container' style="margin-top:20px; margin-top:20px;">
		<div style="border:1px solid #CCC; width:855px; overflow:auto">
			<table width="855" border="0" cellspacing="2" cellpadding="2">
				<tr>
					<td height="30" colspan="4" style="color:#FFF;background:#116B8D;border:1px solid #CCC">
						<strong>Assessment Applicant Information</strong>
					</td>
				</tr>
				<tr>
					<td height="27" style="padding:0" scope="row">
						<table width="843" border="0" cellspacing="2" cellpadding="2">
							<tr>
								<td><span class="red">Assessment by</span></td>
								<td>&nbsp;</td>
								<td><span class="red">Applicant</span></td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td width="145"><strong>Employee ID</strong></td>
								<td width="295">
									<input name="empid" type="text" id="empid" size="25" readonly style="background:#FFF" value="<?php echo $empid;?>"/>
									<?php if (strtolower($username)<> "everyone"){?>
									<input type="button" name="searchemp" id="search" value="search" onClick="showFind()" /><?php }?>
									<span style="color:#F00; vertical-align:top">&nbsp;&nbsp;&nbsp;*</span>
								</td>
								<td width="134"><strong>Recruit ID</strong></td>
								<td width="243"><input name="empid2" type="text" id="empid2" size="30" readonly style="background:#FFF" value="<?php echo $empid2;?>"/></td>
							</tr>
							<tr>
								<td><strong>Name</strong></td>
								<td>
									<input name="name" type="text" id="name" size="40" readonly  style="background:#FFF" value="<?php echo $name;?>"/>
								</td>
								<td><strong>Name</strong></td>
								<td><input name="name2" type="text" id="name2" size="40" readonly  style="background:#FFF" value="<?php echo $name2;?>"/></td>
							</tr>
							<tr>
								<td><strong>Division</strong></td>
								<td>
									<input name="divisionid" type="text" id="divisionid" size="40" readonly  style="background:#FFF" value="<?php echo $divisionid;?>"/>
								</td>
								<td><strong>Proposed Position</strong></td>
								<td><input name="positionid2" type="text" id="positionid2" size="40" readonly  style="background:#FFF" value="<?php echo $positionid2;?>"/></td>
							</tr>
							<tr>
								<td><strong>Department</strong></td>
								<td>
									<input name="deptid" type="text" id="deptid" size="40" readonly  style="background:#FFF" value="<?php echo $deptid;?>"/>
								</td>
								<td><strong>Proposed Title</strong></td>
								<td><input name="titleid2" type="text" id="titleid2" size="40" readonly  style="background:#FFF" value="<?php echo $titleid2;?>"/></td>
							</tr>
							<tr>
								<td><strong>Title</strong></td>
								<td>
									<input name="titleid" type="text" id="titleid" size="40" readonly  style="background:#FFF" value="<?php echo $titleid;?>"/>
								</td>
								<td><strong>Expected Salary</strong></td>
								<td><input name="salary2" type="text" id="salary2" size="40" readonly  style="background:#FFF" value="<?php echo $salary2;?>"/></td>
							</tr>
							<tr>
								<td><strong>Position</strong></td>
								<td>
									<input name="positionid" type="text" id="positionid" size="40" readonly  style="background:#FFF" value="<?php echo $positionid;?>"/>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td><strong>Status</strong></td>
								<td>
									<input name="status" type="text" id="status" size="40" readonly  style="background:#FFF" value="<?php echo $status;?>"/>
								</td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr></tr>
			</table>
		</div>
		<div style="clear:both; height:10px;"></div>
		<div style="clear:both; height:10px;"></div>
		<div style="border:1px solid #CCC; width:855px; overflow:hidden">
<table width="90%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
	<tbody>
		<tr>
			<td>
				<div id="listluar">
					<table width="100%" border="0" cellpadding="1" cellspacing="0">
						<tbody>
							<tr>
								<td>
									<div class="listheader">
										<table width="100%" border="0" cellpadding="0" cellspacing="0">
											<tbody>
												<tr>
													<td width="5" align="center"><strong class="form-assessment">IJAZAH</strong></td>
													<td width="25" align="center"></td>
													<td width="25" align="center"></td>
													<td width="25" align="center"></td>
												</tr>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
					<table width="100%" border="0" cellpadding="1" cellspacing="0">
						<tbody>
							<Tr>
								<td class="fieldlisth">NO</td>
								<td class="fieldlisth">Field</td>
								
								<td class="fieldlisth">Sesuai</td>
								<td class="fieldlisth">Tidak Sesuai</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									A
								</td>
								<td class="fieldvalue">
									Diploma 1 / 2 / 3 / 4 *
								</td>
								
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="1" <?php if($opt1[1]=="1"){ echo "checked='checked'"; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="2" <?php if($opt1[1]=="2"){ echo "checked='checked'"; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									B
								</td>
								<td class="fieldvalue">
									S1
								</td>
								
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="1" <?php if($opt1[2]=="1"){ echo "checked='checked'"; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="2" <?php if($opt1[2]=="2"){ echo "checked='checked'"; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									C
								</td>
								<td class="fieldvalue">
									S2
								</td>
								
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="1" <?php if($opt1[3]=="1"){ echo "checked='checked'"; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="2" <?php if($opt1[3]=="2"){ echo "checked='checked'"; }?>>
								</td>
							</tr>
							
							<tr>
								<Td class="fieldlist" align="center">
									D
								</td>
								<td class="fieldvalue">
									S3
								</td>
								
								<td class="fieldvalue">	
									&nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="1" <?php if($opt1[4]=="1"){ echo "checked='checked'"; }?>> 
								</td>
								<td class="fieldvalue">
									 &nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="2" <?php if($opt1[4]=="2"){ echo "checked='checked'"; }?>>
								</td>
							</tr>
							</tbody>
								<input type="hidden" name="n" value="4"/>
							</table>
						</div>
					</td>
				</tr>
	</tbody>
</table>


			<table width="90%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
						<tbody>
							<tr>
								<td>
									<div id="listluar">
										<table width="100%" border="0" cellpadding="1" cellspacing="0">
											<tbody>
												<tr>
													<td>
														<div class="listheader">
															<table width="100%" border="0" cellpadding="0" cellspacing="0">
																<tbody>
																	<tr>
																		<td width="5" align="center"><strong class="form-assessment">Transkrip Nilai </strong></td>
																		<td width="25" align="center"></td>
																		<td width="25" align="center"></td>
																		<td width="25" align="center"></td>
																	</tr>
																</tbody>
															</table>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
										<table width="100%" border="0" cellpadding="1" cellspacing="0">
											<tbody>
												<Tr>
													<td class="fieldlisth">NO</td>
													<td class="fieldlisth">Field</td>
													<td class="fieldlisth">Sesuai</td>
													<td class="fieldlisth">Tidak Sesuai</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														A
													</td>
													<td class="fieldvalue">
														Diploma 1 / 2 / 3 / 4 *
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt21" id="opt21" value="1" <?php if($opt2[1]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt21" id="opt21"  value="2" <?php if($opt2[1]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														B
													</td>
													<td class="fieldvalue">
														S1
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt22" id="opt22" value="1" <?php if($opt2[2]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt22" id="opt22"  value="2" <?php if($opt2[2]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														C
													</td>
													<td class="fieldvalue">
														S2
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt23" id="opt23" value="1" <?php if($opt2[3]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt23" id="opt23"  value="2" <?php if($opt2[3]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														D
													</td>
													<td class="fieldvalue">
														S3
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt24" id="opt24" value="1" <?php if($opt2[4]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt24" id="opt24"  value="2" <?php if($opt2[4]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												
												<input type="hidden" name="n2" value="4"/>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					  </table>
					  
					  
					  
					  
					  
					  <table width="90%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
						<tbody>
							<tr>
								<td>
									<div id="listluar">
										<table width="100%" border="0" cellpadding="1" cellspacing="0">
											<tbody>
												<tr>
													<td>
														<div class="listheader">
															<table width="100%" border="0" cellpadding="0" cellspacing="0">
																<tbody>
																	<tr>
																		<td width="5" align="center"><strong class="form-assessment">Other</strong></td>
																		<td width="25" align="center"></td>
																		<td width="25" align="center"></td>
																		<td width="25" align="center"></td>
																	</tr>
																</tbody>
															</table>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
										<table width="100%" border="0" cellpadding="1" cellspacing="0">
											<tbody>
												<Tr>
													<td class="fieldlisth">NO</td>
													<td class="fieldlisth">Field</td>
													<td class="fieldlisth">Sesuai</td>
													<td class="fieldlisth">Tidak Sesuai</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														A
													</td>
													<td class="fieldvalue">
														Sertifikat Pelatihan
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt31" id="opt31" value="1" <?php if($opt3[1]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt31" id="opt31"  value="2" <?php if($opt3[1]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														B
													</td>
													<td class="fieldvalue">
														Referensi Kerja
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt32" id="opt32" value="1" <?php if($opt3[2]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt32" id="opt32"  value="2" <?php if($opt3[2]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														C
													</td>
													<td class="fieldvalue">
														Dokumen Lain, Sebutkan
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt33" id="opt33" value="1" <?php if($opt3[3]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt33" id="opt33"  value="2" <?php if($opt3[3]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												
												<tr>
													<Td class="fieldlist" align="center">
														D
													</td>
													<td class="fieldvalue">
														Verifikasi Referensi
													</td>
													<td class="fieldvalue">	
														&nbsp;&nbsp;<input type="radio" name="opt34" id="opt34" value="1" <?php if($opt3[4]=="1"){ echo "checked='checked'"; }?>>
													</td>
													<td class="fieldvalue">
														&nbsp;&nbsp;<input type="radio" name="opt34" id="opt34"  value="2" <?php if($opt3[4]=="2"){ echo "checked='checked'"; }?>>
													</td>
												</tr>
												<input type="hidden" name="n3" value="4"/>
											</tbody>
										</table>
									</div>
								</td>
							</tr>
						</tbody>
					  </table>
		
		</div>
		<p>&nbsp;</p>
		
		<br /><br />
		<?php if ($arrmenuwrt[$fndmenu]!="c" || $arrmenuupd[$fndmenu]!="c")$dis="disabled";?>
		<?php if ($arrmenudel[$fndmenu]!="c")$del="disabled";?>
		<input type="submit" name="save" id="next" class="button_add" value="Save" <?php echo $dis;?>> 
		<?php echo $msg;?><br /><br />
	</div>
	<?php printListEmp("frmTable");?>
</form>
<!--END FORM=====================================================================================-->

<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>