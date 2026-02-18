<?php
	include "function_file/function_getsys.php";
	//buat dapetin company
	$companyids=getMyCookies("companyselect_".getMyCookies('keico_username'));//load companys
	//============================
	getSystem();
		
  	$valuemenu="tbrcttoempa.php";
  	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
  	$hal="Recruitment Export To Employee";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	
	if($arrmenuread[$fndmenu]!="c"){
		echo "
		<div style='font-family:tahoma; font-size:12px; font-weight:bold; margin:20px 0 0 20px; color:#F00; line-height:20px;'>
		You don't have access this page..<br />Please contact your administrator, if you want to access this page..
		</div>";
		exit();
	}
	
	$companyid=$_POST["companyid"];
	$nvalue=$_POST["nvalue"];
	
	for ($i=1;$i<=$nvalue;$i++){
		$opt[$i]=$_POST["opt".$i];
		$reqid[$i]=$_POST["reqid".$i];
		$rctid[$i]=$_POST["rctid".$i];
		$empid[$i]=$_POST["empid".$i];
		$positionid[$i]=$_POST["positionid".$i];
		$titleid[$i]=$_POST["titleid".$i];
		$empstsid[$i]=$_POST["empstsid".$i];
		$name[$i]=$_POST["name".$i];
		$descr[$i]=$_POST["descr".$i];
		
	}	
	
	if ($_POST["find"]){
		$tfind=$_POST["tfind"];	
		$WHERE=" and (`requestid` like '%$tfind%' or `empid` like '%$tfind%' or `firstname` like '%$tfind%' ";
		$WHERE.="or `midname` like '%$tfind%' or `lastname` like '%$tfind%' or `positionid` like '%$tfind%' ";
		$WHERE.="or `titleid` like '%$tfind%')";
	}else if ($_POST["process"]){			
		$prc=1;
		$tno=0;
		$tyes=0;
		$msg="";
		$maxdata=readMax();
		
		// Lakukan container penggandaan penyimpanan history 
		for ($i=1;$i<=$nvalue;$i++){
			if ($opt[$i] == "accept"){
				$proc=1;
				if(empty($empstsid[$i])){
					$tno++;
					$proc=0;
				}else{
					$query="SELECT * FROM `tbempinfa` WHERE LEFT(`empstsid`, 1) <> '3'";
					
					$mysql=sql_query($query);
					$num=sql_num_rows($mysql);
					
					
					if(($num + 1) >= $maxdata): //Pengecekan pada table MAX DATA
						$proc=0;
						$msg.="  -  Applicant ID : {$rctid[$i]} \n";
					else:// Menyimpan Master Recruitment kedalam Master Employee
						$query="select * from `tbrctpersinfa` where `empid`='$empid[$i]'";
						$mysql=sql_query($query);
						$r=sql_fetch_array($mysql);
						
						if ($r){
							$tno++;
							$ket.="Recuit ID : ".$rctid[$i].", ";
							$proc=0;
						}else{
							$query="select * from `tbrctjobsvacancya` where `requestid`='".$reqid[$i]."'";
							// echo $query;
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							$company=$r['company'];
							$ex_company=explode(",",$company);
							$comp=$ex_company[1];
							$division=$r['division'];
							$department=$r['department'];
							$ex_dept = explode(",",$department);
							$dept = $ex_dept[1];
							$position=$r['positionrequired'];
							$query="select * from `tbrctpersinfa` where `empid`='$rctid[$i]'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							$query="insert into `tbempinfa` (`empid`, `firstname`, `midname`, ";
							$query.="`lastname`, `companyid`, `divisionid`, `deptid`, `positionid`, ";
							$query.="`titleid`, `empstsid`, `email`, `maritalcid`, `hiredate`, ";
							$query.="`updated`, `username`) Values ('".$empid[$i]."', ";
							$query.="'".$r['firstname']."', '".$r['midname']."', '".$r['lastname']."', ";
							$query.="'".$comp."', '".$division."', '".$dept."', ";
							$query.="'".$positionid[$i]."', '".$titleid[$i]."', '".$empstsid[$i]."', ";
							$query.="'".$r['email']."', '".$maritalcid[$i]."', '$now', '$now', ";
							$query.="'$keico_username')";
							
							sql_query($query);
							$tyes++;
							
							sql_query("update `tbrctpersinfa` set `flags`='1' where `empid`='".$rctid[$i]."'");
						}
					endif;
				}

				if ($proc==1){	// Menyimpan history family recruitment kedalam history family employee
					$query="select * from `tbrctfamilya` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbempfamilya` where `empid`='$empid[$i]' and ";
						$query.="name_family='$r[name_family]'";
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						if($row){
							$query="update `tbempfamilya` set status_family='$r[status_family]', ";
							$query.="address='$r[address]', telpnum='$r[telpnum]', born='$r[born]', ";
							$query.="sex='$r[sex]', lastedu='$r[lastedu]', lastedu='$r[lastactivity]', ";
							$query.="descr='$r[descr]', updated='$now', username='$keico_username' ";
							$query.="where `empid`='$empid[$i]' and name_family='$r[name_family]'";
						}else{
							$query="insert into `tbempfamilya` values ('$empid[$i]', '$r[name_family]', ";
							$query.="'$r[status_family]', '$r[telpnum]', '$r[address]', '$r[born]', '$r[sex]', ";
							$query.="'$r[lastedu]', '$r[lastactivity]', '$r[descr]', '$now', '$keico_username')";
						}
						
						sql_query($query);
					} 			
						
					
					$query="select * from `tbrcteducationa` where `empid`='$rctid[$i]'"; // Menyimpan history education recruitment kedalam history education employee
					$mysql=sql_query($query);
					
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbempeducationa` where `empid`='$empid[$i]' and ";
						$query.="eduid='$r[eduid]'";
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						
						if($row){
							$query="update `tbempeducationa` set datefr='$r[datefr]', ";
							$query.="datetl='$r[datetl]', placee='$r[placee]', schooln='$r[schooln]', ";
							$query.="certificate='$r[certificate], course='$r[course]', descr='$r[descr]', ";
							$query.="weighting=$r[weighting], updated='$now', username='$keico_username' ";
							$query.="where `empid`='$empid[$i]' and eduid='$r[eduid]'";
						}else{
							$query="insert into `tbempeducationa` values ('$empid[$i]', ";
							$query.="'$r[eduid]', '$r[datefr]', '$r[datetl]', '$r[placee]', '$r[schooln]', ";
							$query.="'$r[certificate]', '$r[course]', '$r[descr]', $r[weighting], '$now', '$keico_username')";
						}
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)
						
					// Menyimpan history training recruitment kedalam history training employee
					$query="select * from `tbrcttraininga` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbemptraininga` where `empid`='$empid[$i]' and ";
						$query.="topic='$r[topic]'";
						
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						if($row){
							$query="update `tbemptraininga` set `provider`='$r[provider]', ";
							$query.="`address`='$r[address]', `datefr`='$r[datefr]', `datetl`='$r[datetl]', ";
							$query.="`score`='$r[score]', `descr`='$r[descr]', `weighting`=$r[weighting], ";
							$query.="`updated`='$now', `username`='$keico_username' where `empid`='$empid[$i]' and ";
							$query.="`topic`='$r[topic]'";
						}else{
							$query="insert into `tbemptraininga` (`empid`, `provider`, `topic`, `address`, `datefr`, ";
							$query.="`datetl`, `score`, `descr`, `weighting`, `updated`, `username`) values ('$empid[$i]', ";
							$query.="'$r[provider]', '$r[topic]', '$r[address]', '$r[datefr]', '$r[datetl]', '$r[score]', ";
							$query.="'$r[descr]', $r[weighting], '$now', '$keico_username')";
						}
						
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)
						
					// Menyimpan history certificate recruitment kedalam history certificate employee
					$query="select * from `tbrctcertificatea` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbempcertificatea` where `empid`='$empid[$i]' and ";
						$query.="`certificate`='$r[certificate]'";
						
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						if($row){
							$query="update `tbempcertificatea` set `yearfr`='$r[yearfr]', ";
							$query.="`descr`='$r[descr]', `updated`='$now', `username`='$keico_username' ";
							$query.="where `empid`='$empid[$i]' and `certificate`='$r[certificate]'";
						}else{
							$query="insert into `tbempcertificatea` values ('$empid[$i]', ";
							$query.="'$r[certificate]', '$r[yearfr]', '$r[descr]', '$now', '$keico_username')";
						}
							
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)
						
					// Menyimpan history language recruitment kedalam history language employee
					$query="select * from `tbrctlanguagea` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbemplanguagea` where `empid`='$empid[$i]' and ";
						$query.="langid='$r[langid]'";
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						if($row){
							$query="update `tbemplanguagea` set `authority`='$r[authority]', ";
							$query.="`passiveval`='$r[passiveval]', `activeval`='$r[activeval]', ";
							$query.=", `descr`='$r[descr]', `weighting`=$r[weighting], ";
							$query.="`updated`='$now', `username`='$keico_username' where `empid`='$empid[$i]' and ";
							$query.="`langid`='$r[langid]'";
						}else{
							$query="insert into `tbemplanguagea` (`empid`, `langid`, `authority`, `passiveval`, ";
							$query.="`activeval`, `descr`, `weighting`, `updated`, `username`) values ('$empid[$i]', ";
							$query.="'$r[langid]', '$r[authority]', '$r[passiveval]', '$r[activeval]', '$r[descr]', ";
							$query.="$r[weighting], '$now', '$keico_username')";
						}
							
						
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)		
						
					// Menyimpan history sick recruitment kedalam history sick employee
					$query="select * from `tbrctsicksa` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbempsicksa` where `empid`='$empid[$i]' and ";
						$query.="sicks='$r[sicks]'";
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						
						if($row){
							$query="update `tbempsicksa` set `descr`='$r[descr]', `weighting`=$r[weighting], ";
							$query.="`updated`='$now', `username`='$keico_username' where `empid`='$empid[$i]' and ";
							$query.="`sicks`='$r[sicks]'";
						}else{
							$query="insert into `tbempsicksa` (`empid`, `sicks`, `descr`, `weighting`, `updated`, ";
							$query.="`username`) values ('$empid[$i]', '$r[sicks]', '$r[descr]', $r[weighting], '$now', ";
							$query.="'$keico_username')";
						}
							
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)			
						
					// Menyimpan history skills recruitment kedalam history skills employee
					$query="select * from `tbrctskillsa` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbempskillsa` where `empid`='$empid[$i]' and ";
						$query.="skills='$r[skills]'";
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						
						if($row){
							$query="update `tbempskillsa` set `descr`='$r[descr]', `weighting`=$r[weighting], ";
							$query.="`updated`='$now', `username`='$keico_username' where `empid`='$empid[$i]' and ";
							$query.="`skills`='$r[skills]'";
						}else{
							$query="insert into `tbempskillsa` (`empid`, `skills`, `descr`, `weighting`, `updated`, ";
							$query.="`username`) values ('$empid[$i]', '$r[skills]', '$r[descr]', $r[weighting], '$now', '$keico_username')";
						}
							
							
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)			
						
					// Menyimpan history Work Experience recruitment kedalam history Work Experience employee
					$query="select * from `tbrctexprhista` where `empid`='$rctid[$i]'";
					$mysql=sql_query($query);
					while ($r=sql_fetch_array($mysql)){
						$query="select * from `tbempexprhista` where `empid`='$empid[$i]' and ";
						$query.="datefr='$r[datefr]'";
						$ext=sql_query($query);
						$row=sql_fetch_array($ext);
						
						if($row){
							$query="update `tbempexprhista` set `company`='$r[company]', ";
							$query.="`address`='$r[address]', `datetl`='$r[datetl]', `lastposition`='$r[lastposition]', ";
							$query.="`lastsalary`='$r[lastsalary]', `reason`='$r[reason]', `weighting`=$r[weighting], ";
							$query.="`descr`='$descr', `updated`='$now', `username`='$keico_username' where `empid`='$empid[$i]' and ";
							$query.="`datefr`='$r[datefr]'";
						}else{
							$query="insert into `tbempexprhista` (`empid`, `company`, `address`, `datefr`, `datetl`, ";
							$query.="`lastposition`, `lastsalary`, `reason`, `descr`, `weighting`, `updated`, `username`) values ";
							$query.="('$empid[$i]', '$r[company]', '$r[address]', '$r[datefr]', '$r[datetl]', '$r[lastposition]', ";
							$query.="$r[lastsalary], '$r[reason]', '$r[descr]', $r[weighting], '$now', '$keico_username')";
						}
							
						sql_query($query);
					} // end while $r=sql_fetch_array($mysql)
						
					// Menyimpan history Contracts recruitment kedalam history Contracts employee
					$query="select * from `tbempappointltra` where `empid`='$empid[$i]' and ";
					$query.="nocontract=''";
					$ext=sql_query($query);
					$row=sql_fetch_array($ext);
					if($row){
						$query="update `tbempappointltra` set `datet`='$now', ";
						$query.="`empstsid`='$empstsid[$i]', `datefr`='$r[datefr]', `datetl`='$r[datetl]', ";
						$query.="`updated`='$now', `username`='$keico_username' where `empid`='$empid[$i]' and ";
						$query.="`nocontract`=''";
					}else{
						$query="insert into `tbempappointltra` (`empid`, `datet`, `empstsid`, `datefr`, ";
						$query.="`datetl`, `descr`, `$upname`, `$username`) values ('$empid[$i]', '$now', '$empstsid[$i]', ";
						$query.="'$now', '$now', '$r[descr]', '$now', '$keico_username')";
					}
					
					sql_query($query);				
				}
			}else if($opt[$i]=="reject"){
				$tyes++;
				
				sql_query("update `tbrctpersinfa` set `flags`='2', `reason`='".$descr[$i]."' where `empid`='".$rctid[$i]."'");
			}else if($opt[$i]=="pending"){
				$tyes++;	
				
				sql_query("update `tbrctpersinfa` set `flags`='0', `reason`='".$descr[$i]."' where `empid`='".$rctid[$i]."'");
			}else{
				$tno++;	
			}
		} // end for i
		
		if ($tno != $nvalue){
			if (!empty($ket)){
				$ket="(".substr($ket,0,strlen($ket)-2).")";
				if (strlen($ket)>600){
					$ket1=rtrim(substr($ket,0,150))."<br />";
					$ket2=ltrim(substr($ket,151,300))."<br />";
					$ket3=rtrim(substr($ket,301,600))."...)";
				}else if (strlen($ket)>300){
					$ket1=rtrim(substr($ket,0,150))."<br />";
					$ket2=ltrim(substr($ket,151,300))."<br />";
					$ket3=rtrim(substr($ket,301,600));
				}else if (strlen($ket)>150){
					$ket1=rtrim(substr($ket,0,150))."<br />";
					$ket2=ltrim(substr($ket,151,300));
				}else{
					$ket1=rtrim(substr($ket,0,150));
				}
					
				$msg=$ket1.$ket2.$ket3;
			}
				
			echo "<span style='font-size:11px;'>";
			echo "Success : ".$tyes."<br />";
			echo "Failed : ".$tno."<br />";
			
			if (!empty($msg)){
				echo $msg." ==>> Employee ID Has been Registed..<br /><br />";
			}else{ 
				echo "<br />";
				$hal="Export Recruitment To Employee";
				Log_User("-----", $hal, "-----");
			}
			echo "<a href='recruitment.php?menu=tbrcttoempa.php'><strong>Click Me</strong></a> if you want go to page ''Export To Employee'' again..";
			echo "</span>";
		}else{
			echo "<span style='font-size:11px;'>";
			echo "* Data not valid for the process, check back all the data prior to reprocessing<br /><br />";
			echo "<a href='tbrcttoempa.php'><strong>Click Me</strong></a> if you want go to page ''Export To Employee'' again..";
			echo "</span>";
		}
	}

	
if ($prc!=1){
?>

	<html xmlns="http://www.w3.org/1999/xhtml">
		<head>
		<title>Recruitment -> Export to Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript">	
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
		</script>
		<style type="text/css">
			body{
				font-size:9px;	
			}

			td{
				font-size:9px;	
			}

			input{
				font-size:9px;	
			}

			radio{
				font-size:9px;	
			}

			select{
				font-size:9px;
			}

			input submit{
				font-size:11px;
			}
		</style>
	</head>
	<body>
		<?php
			if(!empty($msg)):
				$msg.="Reject By System, export to employee : \n" . $msg ."\n" . "Employee data has reached the maximum limit.";
				echo "<script>alert('{$msg}');</script>";
			endif;
		?>
		<p class="title_top_content">Export to Employee</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrcttoempa.php">
			<div style="overflow:auto; width:100%; min-height:450px;">
				<br />
				<table width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-20px">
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
																	<td align="left" style="padding-left:10px">
																		<strong style="color:#fff; ">Search</strong>
																		<input name="tfind" type="text" id="tfind" size="25" style="font-size:11px; " value="<?php echo $tfind;?>">
																		<input type="submit" name="find" id="find" value="  find  " style="font-size:11px;">
																	</td>
																	<td  align="center"></td>
																	<td  align="center"></td>
																	<td  align="center"></td>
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
												<td class="fieldlisth">A</td>
												<td class="fieldlisth">R</td>
												<td class="fieldlisth">P</td>
												<td class="fieldlisth">Request ID</td>
												<td class="fieldlisth">Recruit ID</td>
												<td class="fieldlisth">Emp. ID</td>
												<td class="fieldlisth">Name</td>
												<td class="fieldlisth" style="display:none;">Applicant Step</td>
												<td class="fieldlisth">Status</td>
												<td class="fieldlisth">Description</td>
											</tr>
											 <?php
											 if(strtolower(getMyCookies("keico_username"))=="everyone"){
												 $aprid=getMyCookies("keico_empid");
												 $s="SELECT * FROM `tbrctjobsvacancya` WHERE `empid` ='$aprid'";
												 $q=sql_query($s);
												 
												 while($d=sql_fetch_array($q)){
													$reqid=$d['requestid'];
													
													if($pr<>""){
														$pr.=" or ";
													}else{
														$pr.=" ( ";
													}
													$pr.=" (`requestid`='$reqid')";
												 }
												 $pr.=" ) AND ";
											}
											
											$n=0;
											$query="select * from `tbrctpersinfa` where {$pr} (`flags`='0' or `flags`='') and (`company_dest`='$companyids')".$WHERE;
											$mysql=sql_query($query);
											
											while($r=sql_fetch_array($mysql)){
												$n++;
												$numchild=(intval($r['numofchild'])>3)?3:intval($r['numofchild']);
												$married=(strtolower($r['maritalid'])=="1,single")?"1,S0":(1 + $numchild).",K".$numchild;
												$name[$n]=$r['firstname'];
												$name[$n].=(!empty($r['midname']))?" ".$r['midname']:"";
												$name[$n].=(!empty($r['lastname']))?" ".$r['lastname']:"";
												$reqid[$n]=$r['requestid'];
												$rctid[$n]=$r['empid'];
												$email[$n]=$r['email'];
												$positionid[$n]=$r['positionid'];
												$titleid[$n]=$r['titleid'];
												$maritalcid[$n]=$married;
												$descr[$n]=$r['reason'];
				
												$s="select * from `tbrctassfacanswa` where empid='$rctid[$n]'";
												$q=sql_query($s);
												$history="";
												
												while($d=sql_fetch_array($q)){
													$recid=$d['empid'];
													$apprid=$d['appraiserid'];
													$s2="select * from `tbrctinterviewa` where recruitid like '%$recid%' and empid='$apprid'";
													$q2=sql_query($s2);
													$d2=sql_fetch_array($q2);
													
													if($d['resultstatus']=="notpass"){
														$d['resultstatus']="Not Pass";
													}else{
														$d['resultstatus']="Pass";
													}
													$history.=$d['resultstatus']." : ".$d2['interview_step']."\n";
												}
											?>
												<tr>
													<Td class="fieldvalue" align="center">
														 <input type="radio" name="opt<?php echo $n;?>" id="opt<?php echo $n;?>" value="accept">
													</td>
													<td class="fieldvalue">
														<input type="radio" name="opt<?php echo $n;?>" id="opt<?php echo $n;?>" value="reject">
													</td>
													<td class="fieldvalue">
														<input name="opt<?php echo $n;?>" type="radio" id="opt<?php echo $n;?>" value="pending" checked>
													</td>
													<td class="fieldvalue">
														<input name="reqid<?php echo $n;?>" type="text" id="reqid<?php echo $n;?>" value="<?php echo $r['requestid'];?>" size="18" readonly style=" font-size:11px;width:100%; border:none"/>
													</td>
													<td class="fieldvalue">
														<input name="rctid<?php echo $n;?>" type="text" id="rctid<?php echo $n;?>" value="<?php echo $rctid[$n];?>" size="18" readonly style=" font-size:11px;width:100%; border:none"/>
													</td>
													<td class="fieldvalue">
														<input name="empid<?php echo $n;?>" type="text" id="empid<?php echo $n;?>" value="<?php echo $empid[$n];?>" size="18" maxlength="15" onKeyPress="return NotSpace(event)" style=" font-size:11px;width:100%; border:none" />
													</td>
													<td class="fieldvalue">
														<input name="name<?php echo $n;?>" type="text" id="name<?php echo $n;?>" value="<?php echo $name[$n];?>" size="30" maxlength="51" readonly style=" font-size:11px;width:100%; border:none" />
													</td>
													<td class="fieldvalue" style="display:none;">
														<textarea rows="3" cols="25" readonly><?php echo $history?></textarea>
													</td>
												
													<input name="positionid<?php echo $n;?>" type="hidden" id="positionid<?php echo $n;?>" value="<?php echo $positionid[$n];?>" size="30" maxlength="51" readonly style=" font-size:11px;width:100%; border:none"  />
												
													<input name="titleid<?php echo $n;?>" type="hidden" id="titleid<?php echo $n;?>" value="<?php echo $titleid[$n];?>" size="40" maxlength="51" readonly style=" font-size:11px;width:100%; border:none" />
													
													<Td class="fieldvalue">
														<select class="textbox" name="empstsid<?php echo $n;?>" style="width:100%">
															<option value=""></option>
															<?php
															$stemp=array(1=>"1,Contract", "2,Permanent");
															for ($i=1;$i<=2;$i++){
																$ya=($stemp[$i]==$empstsid[$n])?"selected":"";
																echo "<option value='".$stemp[$i]."' $ya> ".$stemp[$i]."</option>";
															}
															?>
														</select class="textbox">
													</td>
													<Td class="fieldvalue">
														<input name="descr<?php echo $n;?>" type="text" id="descr<?php echo $n;?>" value="<?php echo $descr[$n];?>" size="18" maxlength="15" onKeyPress="return NotSpace(event)" style="width:100%" />
													</td>
												</tr> 
												<input name="nvalue" type="hidden" value="<?php echo $n;?>" />
											<?php
											}
											?>
										</tbody>
									</table>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			<input name="process" type="submit" class="button_add" value="Process" style="font-size:11px" />
		</form>
	</body>
<?php 
} 
?>
</html>