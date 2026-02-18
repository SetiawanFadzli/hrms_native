<?php
	include "function_file/function_getsys.php";
  	include "function_file/function_paging.php";
	getSystem();
	
	$valuemenu="tbrctlistassa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Core Performance";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	$username=getMyCookies("keico_username");
	
	if($arrmenuread[$fndmenu]!="c"){ 
		// echo "You don't have access this page... Contact your administrator if you want access this page..."; 
		// exit;
	}
	$empid="";	//cari nomor empid berdasarkan nama yang login dan di ikuti dengan nomor empid di tabel tbsecusernamea
	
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
		
		header("location:tblstempinfa.php?callphp=".$uri."__menu=tbrctphyfacanswa.php");

	}else if((strtolower($_GET["action"]) == "selectuser") || (strtolower($_GET["action"]) == "selected")){
		$empid2=getMyCookies("empidrct");
		getDataCore();
		$empid=$_GET["empid"];
	}else if($_POST["save"]){
		$empid=$_POST["empid"];
		$empid2=$_POST['newempid'];	
		$titleid2=$_POST["titleid2"];
		$positionid2=$_POST["positionid2"];
		$n_table1=$_POST["n"];
		$n_table2=$_POST["n_table2"];
		$n_table3=$_POST["n_table3"];
		$n_table4=$_POST["n_table4"];
		$n_table5=$_POST["n_table5"];

		$answer1=""; $answer2=""; $answer3=""; $answer4=""; $answer5="";
		$value1=0; $value2=0; $value3=0; $value4=0; $value5=0;
		$index1=0; $index2=0; $index3=0; $index4=0; $index5=0;
		$sumvalue=0;
		
		for($i=1;$i<=10;$i++){//daya tahan kerja
			$dtk[$i]=$_POST['textfield'.$i];
			$sumvalue+=$dtk[$i];
			$vdtk.=$dtk[$i];
			$vdtk.=",";
		}
		
		$average=$sumvalue/10;
		
		for($i=1;$i<=$n_table1;$i++){	
			$index1+=$_POST["opt1".$i];	
			$answer1.=$_POST["opt1".$i];
			$answer1.=",";
		}
		
		$value1=number_format((double)($index1/$n_table1),2,'.',',');
		
		if($n_table1!=0){ $answer1 = substr($answer1, 0, strlen($answer1) - 1);}
			
		for($i=1;$i<=$n_table2;$i++){	
			$index2+=$_POST["opt2".$i];			
			$answer2.=$_POST["opt2".$i];
			$answer2.=",";
		}
		
		$value2=number_format((double)($index2/$n_table2),2,'.',',');
		
		if($n_table2!=0){ $answer2 = substr($answer2, 0, strlen($answer2) - 1);}
		
		for($i=1;$i<=$n_table3;$i++){
			$index3+=$_POST["opt3".$i];				
			$answer3.=$_POST["opt3".$i];
			$answer3.=",";
		}

		$value3=number_format((double)($index3/$n_table3),2,'.',',');
		
		if($n_table3!=0){ $answer3 = substr($answer3, 0, strlen($answer3) - 1);}
		
		for($i=1;$i<=$n_table4;$i++){			
			$index4+=$_POST["opt4".$i];	
			$answer4.=$_POST["opt4".$i];
			$answer4.=",";
		}
		
		$value4=number_format((double)($index4/$n_table4),2,'.',',');
		
		if($n_table4!=0){ $answer4 = substr($answer4, 0, strlen($answer4) - 1);}

		for($i=1;$i<=$n_table5;$i++){			
			$index5+=$_POST["opt5".$i];	
			$answer5.=$_POST["opt5".$i];
			$answer5.=",";
		}
		
		$value5=number_format((double)($index5/$n_table5),2,'.',',');
		
		if($n_table5!=0){ $answer5 = substr($answer5, 0, strlen($answer5) - 1);}

		$query="select * from `tbrctphyfacanswa` where `empid` = '$empid2' ";
		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		
		if(!$r){
				$query="insert into `tbrctphyfacanswa` (`empid`, `appraiserid`, `titleid`, `positionid`, ";
				$query.="`yearfr`, `type_status`, `answer1_level`, `answer2_level`,`answer3_level`,`answer4_level`,`answer5_level`, ";
				$query.="`updated`,`username`,`answer1_value`,`answer2_value`,`answer3_value`,`answer4_value`,`answer5_value`) values ('$empid2', '$empid', '$titleid2', '$positionid2', ";
				$query.="'$datefr', '$opt1', '$answer1', '$answer2','$answer3','$answer4','$answer5','$now','$username','$value1','$value2','$value3','$value4','$value5')  ";
				
		}else{
				$query="update `tbrctphyfacanswa` set `empid`='$empid2', `appraiserid`='$empid', ";
				$query.="`titleid`='$titleid2', `positionid`='$positionid2', `yearfr`='$datefr', ";
				$query.="`type_status`='$opt1', `answer1_level`='$answer1', `answer2_level`='$answer2', ";
				$query.="`answer3_level`='$answer3', `answer4_level`='$answer4',`answer5_level`='$answer5', `answer6_level`='$vdtk', ";
				$query.="`answer1_value`='$value1',`answer2_value`='$value2',`answer3_value`='$value3',`answer4_value`='$value4',";
				$query.="`answer5_value`='$value5',`answer6_value`='$value6',";
				$query.="`updated`='$now' where `empid` = '$empid2' ";
		}
		
		$hasil=sql_query($query);
	
		if($hasil){
			$msg="Save process success...";
		}else{
			$msg="Save process fail...";
		}	
		
		$query="select * from `tbrctphyfacanswa_dtka` where `empid` = '$empid2' ";	//untuk daya tahan kerja		
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
	
		if ($r){
			$query="update `tbrctassfacanswa_dtka` set `empid`='$empid2', `appraiserid`='$empid', ";
			$query.="`titleid`='$titleid2', `positionid`='$positionid2', `yearfr`='$datefr', ";
			$query.="`type_status`='$opt1'";
			
			for ($i=1;$i<=10;$i++){
				$query.=",`value$i`='".$dtk[$i]."'";
			}
			
			$query.=",`average`='$average',`updated`='$now' where `empid` = '$empid2' ";
		}else{
			
			$query="insert into `tbrctphyfacanswa_dtka` (`empid`, `appraiserid`, `titleid`, `positionid`, ";
			$query.="`yearfr`, `type_status`";
			
			for ($i=1;$i<=10;$i++){
				$query.=",`value$i`";
			}
			
			$query.=",`average`,`updated`,`username`) values ('$empid2', '$empid', '$titleid2', '$positionid2', ";
			$query.="'$datefr', '$opt1'";
			
			for ($i=1;$i<=10;$i++){
				$query.=",'".$dtk[$i]."'";
			}
			$query.=",'$average','$now','$username')";
		}
		
		$hasil=sql_query($query);
		echo "<script type='text/javascript'>window.location='recruitment.php?menu=tbrctlistphya.php&action=edit&id=$empid2';</script>";
		
	}else{	
		$empid2=getMyCookies("empidrct");
		$query="select * from `tbrctphyfacanswa` where `empid` = '$empid2' ";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
		$table1=$r['answer1_level'];
		$table2=$r['answer2_level'];
		$table3=$r['answer3_level'];
		$table4=$r['answer4_level'];
		$table5=$r['answer5_level'];
		$table6=$r['answer6_level'];
		
		getDataCore();
		
		$query="select * from `tbrctphyfacanswa` where empid='$empid2' and `appraiserid`='$empid'"; 	//cek apakah sudah pernah diisi apa belum
		$mys=sql_query($query);
		$r=sql_fetch_array($mys);
		if ($r){$flagthere='1';}else{$flagthere='0';}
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
	$query="select * from `tbrctphyfacanswa`  where `empid` = '$empid' and `appraiserid` = '$empid2' and ";
	$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";
	$mysql=sql_query($query);
	$r=sql_fetch_array($mysql);
	
	if(!$r){
		$query="select * from `tbrctphyfacanswa` where `appraiserid` = '$empid2' and ";
		$query.="`yearfr` = '$datefr' and `type_status` = '$opt1'";	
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

		$answ1=array();$answ2=array();
		$answ3=array();$answ4=array();
		$answ5=array();$answ6=array();
		$conclusion1=array();$conclusion2=array();
		
		$query="select * from `tbrctphyfacanswa` where `empid` = '$empid2'";
		$mysql=sql_query($query);
		$r=sql_fetch_array($mysql);
			
		$empid=($r['appraiserid']==""?$empid:$r['appraiserid']);
		$answ1s=@explode(",", $r['answer1_level']);
		$answ2s=@explode(",", $r['answer2_level']);
		$conclusion1s=@explode("^", $r['conclusion1']);
		$conclusion2s=@explode("^", $r['conclusion2']);
			
		if (!empty($r['answer1_level'])){
			for($i=1;$i<=count($answ1s);$i++){
				$opt1[$i]=$answ1s[$i-1];
			}
		}
	
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
			}
		}
		
		if (!empty($r['answer3_level'])){
			for($i=1;$i<=count($answ3s);$i++){
				$answ3[$i]=$answ3s[$i-1];
			}
		}
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
			}
		}
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
			}
		}
		if (!empty($r['answer2_level'])){
			for($i=1;$i<=count($answ2s);$i++){
				$answ2[$i]=$answ2s[$i-1];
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
		</script>
		<style type="text/css">
			.form-assessment{
				color:#fff;
			}
		</style>
	</head>
	<body>
		<div style="width:100%; line-height:30px; color:#116B8D; border-bottom:2px double #CCCCCC; font-weight:bold; text-align:center; margin-left:-10px;">Psychology Factors</div>
		<br/>
		<form name="frmTable" method="post" action="<?php echo $uri; ?>?menu=tbrctphyfacanswa.php">
			<div id="container">
				<div style="border:1px solid #CCC; width:855px; overflow:auto">
					<table  width="855" border="0" cellspacing="2" cellpadding="2">
						<tr>
							<td width="841" height="30" class="title_in_box1">Sorting Method</td>
						</tr>
						<tr>
							<td height="27" style="padding:0" scope="row">
								<table width="843" border="0" cellspacing="2" cellpadding="2">
									<tr>
										<td><span class="red">Applicant</span></td>
										<td>&nbsp;</td>
									</tr>
									<tr>
										<span style="color:#F00; vertical-align:top">&nbsp;&nbsp;&nbsp;*</span>
										<td width="134"><strong>Recruit ID</strong></td>
										<td width="243"><input name="newempid" type="text" id="empid2" size="30" readonly style="background:#FFF" value="<?php echo $empid2;?>"/></td>
									</tr>
									<tr>
										<td><strong>Name</strong></td>
										<td>
											<input name="name2" type="text" id="name2" size="40" readonly  style="background:#FFF" value="<?php echo $name2;?>"/>
										</td>
									</tr>
									<tr>
										<td><strong>Proposed Position</strong></td>
										<td><input name="positionid2" type="text" id="positionid2" size="40" readonly  style="background:#FFF" value="<?php echo $positionid2;?>"/></td>
									</tr>
									<tr>
										<td><strong>Proposed Title</strong></td>
										<td><input name="titleid2" type="text" id="titleid2" size="40" readonly  style="background:#FFF" value="<?php echo $titleid2;?>"/></td>
									</tr>
									<tr>
										<td><strong>Expected Salary</strong></td>
										<td><input name="salary2" type="text" id="salary2" size="40" readonly  style="background:#FFF" value="<?php echo $salary2;?>"/></td>
									</tr>
									<tr>
			 
									</tr>
									<tr>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
									</tr>
								</table>
							</td>
						</tr>
						<tr>
						</tr>
					</table>
				</div>
				<p></p>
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
																	<td width="5" align="center"><strong class="form-assessment">Aspect Form</strong></td>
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
												
												<td class="fieldlisth"></td>
												<td class="fieldlisth"></td>
												<td class="fieldlisth">Field</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													1
												</td>
												<td class="fieldvalue">
													Spontan, Fleksibel, tidak diikat waktu
												</td>
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="1" <?php if($opt1[1]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt11" id="opt11" value="2" <?php if($opt1[1]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Terencana dan memiliki deadline jelas
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													2
												</td>
												<td class="fieldvalue">
													Lebih memilih berkomunikasi dengan menulis
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="1" <?php if($opt1[2]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt12" id="opt12" value="2" <?php if($opt1[2]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Lebih memilih berkomunikasi dengan bicara
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													3
												</td>
												<td class="fieldvalue">
													Tidak menyukai hal-hal yang bersifat mendadak dan di luar perencanaan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="1" <?php if($opt1[3]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt13" id="opt13" value="2" <?php if($opt1[3]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Perubahan mendadak tidak jadi masalah
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													4
												</td>
												<td class="fieldvalue">
													Obyektif
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="1" <?php if($opt1[4]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt14" id="opt14" value="2" <?php if($opt1[4]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Subyektif
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													5
												</td>
												<td class="fieldvalue">
													Menemukan dan mengembangkan ide dengan mendiskusikannya
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt15" id="opt15" value="1" <?php if($opt1[5]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt15" id="opt15" value="2" <?php if($opt1[5]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Menemukan dan mengembangkan ide dengan merenungkan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													6
												</td>
												<td class="fieldvalue">
													Bergerak dari gambaran umum baru ke detail
												</td>
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt16" id="opt16" value="1" <?php if($opt1[6]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt16" id="opt16" value="2" <?php if($opt1[6]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Bergerak dari detail ke gambaran umum sebagai kesimpulan akhir
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													7
												</td>
												<td class="fieldvalue">
													Berorientasi pada dunia eksternal (kegiatan, orang)
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt17" id="opt17" value="1" <?php if($opt1[7]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt17" id="opt17" value="2" <?php if($opt1[7]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berorientasi pada dunia internal (memori, pemikiran, ide)
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													8
												</td>
												<td class="fieldvalue">
													Berbicara mengenai masalah yang dihadapi hari ini dan langkah-langkah praktis mengatasinya
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt18" id="opt18" value="1" <?php if($opt1[8]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt18" id="opt18" value="2" <?php if($opt1[8]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berbicara mengenai visi masa depan dan konsep-konsep mengenai visi tersebut
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													9
												</td>
												<td class="fieldvalue">
													Diyakinkan dengan penjelasan yang menyentuh perasaan
												</td>
											
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt19" id="opt19" value="1" <?php if($opt1[9]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt19" id="opt19" value="2" <?php if($opt1[9]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Diyakinkan dengan penjelasan yang masuk akals
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													10
												</td>
												<td class="fieldvalue">
													Fokus pada sedikit hobi namun mendalam
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt110" id="opt110" value="1" <?php if($opt1[10]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt110" id="opt110" value="2" <?php if($opt1[10]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Fokus pada banyak hobi secara luas dan umum
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													11
												</td>
												<td class="fieldvalue">
													Tertutup dan mandiri
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt111" id="opt111" value="1" <?php if($opt1[11]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt111" id="opt111" value="2" <?php if($opt1[11]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Sosial dan ekspresif
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													12
												</td>
												<td class="fieldvalue">
													Aturan, jadwal dan target sangat mengikat dan membebani
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt112" id="opt112" value="1" <?php if($opt1[12]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt112" id="opt112" value="2" <?php if($opt1[12]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Aturan, jadwal dan target akan sangat membantu dan memperjelas tindakan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													13
												</td>
												<td class="fieldvalue">
													Menggunakan pengalaman sebagai pedoman
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt113" id="opt113" value="1" <?php if($opt1[13]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt113" id="opt113" value="2" <?php if($opt1[13]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Menggunakan imajinasi dan perenungan sebagai pedoman
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													14
												</td>
												<td class="fieldvalue">
													Berorientasi tugas dan job description
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt114" id="opt114" value="1" <?php if($opt1[14]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt114" id="opt114" value="2" <?php if($opt1[14]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berorientasi pada manusia dan hubungan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													15
												</td>
												<td class="fieldvalue">
													Pertemuan dengan orang lain dan aktivitas sosial melelahkan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt115" id="opt115" value="1" <?php if($opt1[15]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt115" id="opt115" value="2" <?php if($opt1[15]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Bertemu orang dan aktivitas sosial membuat bersemangat
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													16
												</td>
												<td class="fieldvalue">
													SOP sangat membantu
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt116" id="opt116" value="1" <?php if($opt1[16]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt116" id="opt116" value="2" <?php if($opt1[16]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													SOP sangat membosankan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													17
												</td>
												<td class="fieldvalue">
													Mengambil keputusan berdasar logika dan aturan main
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt117" id="opt117" value="1" <?php if($opt1[17]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt117" id="opt117" value="2" <?php if($opt1[17]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Mengambil keputusan berdasar perasaan pribadi dan kondisi orang lain
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													18
												</td>
												<td class="fieldvalue">
													Bebas dan dinamis
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt118" id="opt118" value="1" <?php if($opt1[18]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt118" id="opt118" value="2" <?php if($opt1[18]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Prosedural dan tradisional
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													19
												</td>
												<td class="fieldvalue">
													Berorientasi pada hasil
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt119" id="opt119" value="1" <?php if($opt1[19]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt119" id="opt119" value="2" <?php if($opt1[19]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berorientasi pada proses
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													20
												</td>
												<td class="fieldvalue">
													Beraktifitas sendirian di rumah menyenangkan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt120" id="opt120" value="1" <?php if($opt1[20]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt120" id="opt120" value="2" <?php if($opt1[20]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Beraktifitas sendirian di rumah membosankan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													21
												</td>
												<td class="fieldvalue">
													Membiarkan orang lain bertindak bebas asalkan tujuan tercapai
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt121" id="opt121" value="1" <?php if($opt1[21]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt121" id="opt121" value="2" <?php if($opt1[21]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Mengatur orang lain dengan tata tertib agar tujuan tercapai
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													22
												</td>
												<td class="fieldvalue">
													Memilih ide inspiratif lebih penting daripada fakta
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt122" id="opt122" value="1" <?php if($opt1[22]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt122" id="opt122" value="2" <?php if($opt1[22]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Memilih fakta lebih penting daripada ide inspiratif
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													23
												</td>
												<td class="fieldvalue">
													Mengemukakan tujuan dan sasaran lebih dahulu
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt123" id="opt123" value="1" <?php if($opt1[23]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt123" id="opt123" value="2" <?php if($opt1[23]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Mengemukakan kesepakatan terlebih dahulu
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													24
												</td>
												<td class="fieldvalue">
													Fokus pada target dan mengabaikan hal-hal baru
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt124" id="opt124" value="1" <?php if($opt1[24]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt124" id="opt124" value="2" <?php if($opt1[24]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Memperhatikan hal-hal baru dan siap menyesuaikan diri serta mengubah target
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													25
												</td>
												<td class="fieldvalue">
													Kontinuitas dan stabilitas lebih diutamakan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt125" id="opt125" value="1" <?php if($opt1[25]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt125" id="opt125" value="2" <?php if($opt1[25]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Perubahan dan variasi lebih diutamakan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													26
												</td>
												<td class="fieldvalue">
													Pendirian masih bisa berubah tergantung situasi nantinya
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt126" id="opt126" value="1" <?php if($opt1[26]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt126" id="opt126" value="2" <?php if($opt1[26]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berpegang teguh pada pendirian
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													27
												</td>
												<td class="fieldvalue">
													Bertindak step by step dengan timeframe yang jelas
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt127" id="opt127" value="1" <?php if($opt1[27]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt127" id="opt127" value="2" <?php if($opt1[27]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Bertindak dengan semangat tanpa menggunakan timeframe
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													28
												</td>
												<td class="fieldvalue">
													Berinisiatif tinggi hampir dalam berbagai hal meskipun tidak berhubungan dengan dirinya
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt128" id="opt128" value="1" <?php if($opt1[28]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt128" id="opt128" value="2" <?php if($opt1[28]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berinisiatif bila situasi memaksa atau berhubungan dengan kepentingan sendiri
												</td>
											</tr>
											
											
											<tr>
												<Td class="fieldlist" align="center">
													29
												</td>
												<td class="fieldvalue">
													Lebih memilih tempat yang tenang dan pribadi untuk berkonsentrasi
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt129" id="opt129" value="1" <?php if($opt1[29]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt129" id="opt129" value="2" <?php if($opt1[29]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Lebih memilih tempat yang ramai dan banyak interaksi / aktifitas
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													30
												</td>
												<td class="fieldvalue">
													Menganalisa
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt130" id="opt130" value="1" <?php if($opt1[30]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt130" id="opt130" value="2" <?php if($opt1[30]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berempati
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													31
												</td>
												<td class="fieldvalue">
													Berpikir secara matang sebelum bertindak
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt131" id="opt131" value="1" <?php if($opt1[31]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt131" id="opt131" value="2" <?php if($opt1[31]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berani bertindak tanpa terlalu lama berfikir
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													32
												</td>
												<td class="fieldvalue">
													Menghargai seseorang karena sifat dan perilakunya
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt132" id="opt132" value="1" <?php if($opt1[32]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt132" id="opt132" value="2" <?php if($opt1[32]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Menghargai seseorang karena skill dan faktor teknis
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													33
												</td>
												<td class="fieldvalue">
													Merasa nyaman bila situasi tetap terbuka terhadap pilihan-pilihan lain
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt133" id="opt133" value="1" <?php if($opt1[33]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt133" id="opt133" value="2" <?php if($opt1[33]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Merasa tenang bila semua sudah diputuskan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													34
												</td>
												<td class="fieldvalue">
													Menarik kesimpulan dengan lama dan hati-ha
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt134" id="opt134" value="1" <?php if($opt1[34]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt134" id="opt134" value="2" <?php if($opt1[34]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													menarik kesimpulan dengan cepat sesuai naluri
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													35
												</td>
												<td class="fieldvalue">
													Mengekspresikan semangat
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt135" id="opt135" value="1" <?php if($opt1[35]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt135" id="opt135" value="2" <?php if($opt1[35]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Menyimpan semangat dalam hati
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													36
												</td>
												<td class="fieldvalue">
													Mengklarifikasi ide dan teori sebelum dipraktekkan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt136" id="opt136" value="1" <?php if($opt1[36]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt136" id="opt136" value="2" <?php if($opt1[36]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Memahami ide dan teori saat mempraktekkannya langsung
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													37
												</td>
												<td class="fieldvalue">
													Melibatkan perasaan itu tidak profesional
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt137" id="opt137" value="1" <?php if($opt1[37]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt137" id="opt137" value="2" <?php if($opt1[37]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Terlalu kaku pada peraturan dan pekerjaan itu kejam
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													38
												</td>
												<td class="fieldvalue">
													Mencari kesempatan untuk berkomunikasi secara perorangan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt138" id="opt138" value="1" <?php if($opt1[38]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt138" id="opt138" value="2" <?php if($opt1[38]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Memilih berkomunikasi pada sekelompok orang
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													39
												</td>
												<td class="fieldvalue">
													Yang penting situasi harmonis terjaga
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt139" id="opt139" value="1" <?php if($opt1[39]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt139" id="opt139" value="2" <?php if($opt1[39]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Yang penting tujuan tercapai
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													40
												</td>
												<td class="fieldvalue">
													Ketidakpastian itu seru, menegangkan dan membuat hati lebih senang
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt140" id="opt140" value="1" <?php if($opt1[40]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt140" id="opt140" value="2" <?php if($opt1[40]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Ketidakpastian membuat bingung dan meresahkan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													41
												</td>
												<td class="fieldvalue">
													Berfokus pada masa kini (apa yang bisa diperbaiki sekarang)
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt141" id="opt141" value="1" <?php if($opt1[41]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt141" id="opt141" value="2" <?php if($opt1[41]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berfokus pada masa depan (apa yang mungkin dicapai di masa depan)
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													42
												</td>
												<td class="fieldvalue">
													Mempertanyakan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt142" id="opt142" value="1" <?php if($opt1[42]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt142" id="opt142" value="2" <?php if($opt1[42]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Mengakomodasi
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													43
												</td>
												<td class="fieldvalue">
													Secara konsisten mengamati dan mengingat detail
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt143" id="opt143" value="1" <?php if($opt1[43]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt143" id="opt143" value="2" <?php if($opt1[43]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Mengamati dan mengingat detail hanya bila berhubungan dengan pola
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													44
												</td>
												<td class="fieldvalue">
													Situasi last minute membuat bersemangat dan memunculkan potensi
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt144" id="opt144" value="1" <?php if($opt1[44]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt144" id="opt144" value="2" <?php if($opt1[44]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Situasi last minute sangat menyiksa, membuat stress dan merupakan kesalahan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													45
												</td>
												<td class="fieldvalue">
													Lebih suka komunikasi tidak langsung (telp, surat, e-mail)
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt145" id="opt145" value="1" <?php if($opt1[45]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt145" id="opt145" value="2" <?php if($opt1[45]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Lebih suka komunikasi langsung (tatap muka)
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													46
												</td>
												<td class="fieldvalue">
													Praktis
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt146" id="opt146" value="1" <?php if($opt1[46]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt146" id="opt146" value="2" <?php if($opt1[46]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Konseptual
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													47
												</td>
												<td class="fieldvalue">
													Perubahan adalah musuh
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt147" id="opt147" value="1" <?php if($opt1[47]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt147" id="opt147" value="2" <?php if($opt1[47]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Perubahan adalah semangat hidup
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													48
												</td>
												<td class="fieldvalue">
													Sering dianggap keras kepala
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt148" id="opt148" value="1" <?php if($opt1[48]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt148" id="opt148" value="2" <?php if($opt1[48]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Sering dianggap terlalu memihak
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													49
												</td>
												<td class="fieldvalue">
													Bersemangat saat menolong orang keluar dari kesalahan dan meluruskan
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt149" id="opt149" value="1" <?php if($opt1[49]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt149" id="opt149" value="2" <?php if($opt1[49]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Bersemangat saat mengkritik dan menemukan kesalahan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													50
												</td>
												<td class="fieldvalue">
													Bertindak sesuai situasi dan kondisi yang terjadi saat itu
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt150" id="opt150" value="1" <?php if($opt1[50]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt150" id="opt150" value="2" <?php if($opt1[50]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Bertindak sesuai apa yang sudah direncanakan
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													51
												</td>
												<td class="fieldvalue">
													Menggunakan keterampilan yang sudah dikuasai
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt151" id="opt151" value="1" <?php if($opt1[51]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt151" id="opt151" value="2" <?php if($opt1[51]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Menyukai tantangan untuk menguasai keterampilan baru
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													52
												</td>
												<td class="fieldvalue">
													Membangun ide pada saat berbicara
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt152" id="opt152" value="1" <?php if($opt1[52]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt152" id="opt152" value="2" <?php if($opt1[52]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Membangun ide dengan matang baru membicarakannya
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													53
												</td>
												<td class="fieldvalue">
													Memilih cara yang sudah ada dan sudah terbukti
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt153" id="opt153" value="1" <?php if($opt1[53]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt153" id="opt153" value="2" <?php if($opt1[53]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Memilih cara yang unik dan belum dipraktekkan orang lain
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													54
												</td>
												<td class="fieldvalue">
													Hidup harus sudah diatur dari awal
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt154" id="opt154" value="1" <?php if($opt1[54]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt154" id="opt154" value="2" <?php if($opt1[54]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Hidup seharusnya mengalir sesuai kondisi
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													55
												</td>
												<td class="fieldvalue">
													Standar harus ditegakkan di atas segalanya (itu menunjukkan kehormatan dan harga diri)
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt155" id="opt155" value="1" <?php if($opt1[55]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt155" id="opt155" value="2" <?php if($opt1[55]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Perasaan manusia lebih penting dari sekadar standar (yang adalah benda mati)
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													56
												</td>
												<td class="fieldvalue">
													Daftar dan checklist adalah panduan penting
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt156" id="opt156" value="1" <?php if($opt1[56]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt156" id="opt156" value="2" <?php if($opt1[56]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Daftar dan checklist adalah tugas dan beban
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													57
												</td>
												<td class="fieldvalue">
													Menuntut perlakuan yang adil dan sama pada semua orang
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt157" id="opt157" value="1" <?php if($opt1[57]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt157" id="opt157" value="2" <?php if($opt1[57]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Menuntut perlakuan khusus sesuai karakteristik masing-masing orang
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													58
												</td>
												<td class="fieldvalue">
													Mementingkan sebab-akibat
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt158" id="opt158" value="1" <?php if($opt1[58]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt158" id="opt158" value="2" <?php if($opt1[58]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Mementingkan nilai-nilai personal
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													59
												</td>
												<td class="fieldvalue">
													Puas ketika mampu beradaptasi dengan momentum yang terjadi
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt159" id="opt159" value="1" <?php if($opt1[59]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt159" id="opt159" value="2" <?php if($opt1[59]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Puas ketika mampu menjalankan semuanya sesuai rencana
												</td>
											</tr>
											
											<tr>
												<Td class="fieldlist" align="center">
													60
												</td>
												<td class="fieldvalue">
													Spontan, Easy Going, fleksibel
												</td>
												
												<td class="fieldvalue">	
													&nbsp;&nbsp;<input type="radio" name="opt160" id="opt160" value="1" <?php if($opt1[60]=="1"){ echo "checked='checked'"; }?>> 
												</td>
												<td class="fieldvalue">
													 &nbsp;&nbsp;<input type="radio" name="opt160" id="opt160" value="2" <?php if($opt1[60]=="2"){ echo "checked='checked'"; }?>>
												</td>
												<td class="fieldvalue">
													Berhati-hati, penuh pertimbangan, kaku
												</td>
											</tr>
										</tbody>
										<input type="hidden" name="n" value="60"/>
									</table>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
				<?php
					if(strtolower(getMyCookies("keico_username"))<>"everyone"){
				?>
						<input type="submit" name="save" id="next" class="button_add" value="Save" <?php echo $dis;?> onClick="return tanyaSave()">
				<?php
					}
				?>
			</div>
			<?php printListEmp("frmTable");?><br /><br />
			<input name="n_table1" type="hidden" value="<?php echo $n_table1;?>">
			<input name="n_table2" type="hidden" value="<?php echo $n_table2;?>">
			<input name="n_table3" type="hidden" value="<?php echo $n_table3;?>">
			<input name="n_table4" type="hidden" value="<?php echo $n_table4;?>">
			<input name="n_table5" type="hidden" value="<?php echo $n_table5;?>">
		</form>
	<div id="wait" style="position:absolute; visibility:hidden; top:0; left:0; color:#F00; text-align:center;width:100%;line-height:35px"><img src="image/wait.gif" width="64" height="64"><br /><strong>Please Wait until process finish...</strong></div>
</body>
</html>