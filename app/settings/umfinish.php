<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$now=date("Ymd");
	$mytext="um/".$now.".dat";
	$value=0;
	$datamy='';
	
?>
<html>
<head>
<title>Settings -> User Management</title>
<?php echo $grabber; ?>
<style type="text/css">
	body{
		font-family:Tahoma, Geneva, sans-serif;
		font-size:11px;
	}
	
	td{
		padding:0;
		font-family:Tahoma, Geneva, sans-serif;
		font-size:10px;
	}
	
	td input, td select{
		font-family:Verdana, Geneva, sans-serif;
		font-size:9px;
	}
	
	input, select{
		font-family:Tahoma, Arial, "Trebuchet MS";
		font-size:11px;
	}
	
	.title{
		font-family:Georgia, "Times New Roman", Times, serif;
		font-size:11px;
		font-weight:bold;
		color:#930;
		text-decoration:underline;
		line-height:25px;
	}
</style>
</head>
<script language="javascript">
function cekSelected(){
	h=0;
	i=0;
	j=parseInt(document.getElementById("num").value);
	
	if(confirm("Are your sure for Add selected records..?!")){
		document.forms["frmEMP"].action='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=umfinish.php&action=add'; 
		document.forms["frmEMP"].submit();
	}

}
</script>
<body>
<p class="title_top_content">User Management</p>
<p class="title_in_box1">Status Process</p>
<?php
	if (file_exists($mytext)){
		
		$fh = @fopen($mytext, 'r');
		$theData = @fread($fh, @filesize($mytext));
		@fclose($fh);
		
		if(!empty($theData)){
			$num=0;
			$lines=@explode("\n", $theData);
			for ($i=0; $i < count($lines); $i++){
				if(trim($lines[0])!=""){
					$myrows=@explode(",", $lines[$i]);
					if(!empty($myrows[0])){
						$num++;
						if(strtolower($myrows[0]) == "senduser"){
							$myrows[0] = "Send User";
						
							/*$s="select * from `tbtsys_accessa` where `userid`='".trim($myrows[3])."'";
							$q=sql_query($s);
							$num=sql_num_rows($q);
							
							if(($num=="") || ($num===0)){
								if(strtolower(trim($myrows[4])) == "yes"){
									$query="insert into `tbtsys_accessa` (`userid`, `nidid`, `leveluser`, `accessbyid`, 
									`timezone1`, `timezone2`, `updated`, `username`, `user_type`) values ('".trim($myrows[3])."', 
									'".trim($myrows[1])."', 'user', 
									'No', null, null, '".date("Y-m-d")."', '$keico_username','1')";
									
									sql_query($query);
								}
							} */
						}else if(strtolower($myrows[0]) == "senditem"){
							$myrows[0] = "Send DateItem";
							
						}else if(strtolower($myrows[0]) == "receiveall"){
							$query="select * from `tbempinfa` where `userid` = '".trim($myrows[6])."'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							
							if($r){
								$query="update `tbempinfa` set `cardid` = '".$card."' where `userid` = '".trim($myrows[6])."'";							
							}/*else{
								$query="insert into `tbempinfa` (`empid`, `cardid`, `userid`, `empstsid`) values ('".trim($myrows[6])."', '".$card."', '".trim($myrows[3])."', '3,Not Active')";
							}*/						
							sql_query($query);
							
							$query="delete from `tbtsys_accessa` where `userid` = '".trim($myrows[6])."' and `nidid`='$myrows[1]'";
							sql_query($query);	
													
							$query="insert into `tbtsys_accessa` (`userid`, `nidid`, `leveluser`, `accessbyid`, ";
							$query.="`timezone1`, `timezone2`, `updated`, `username`) values ('".trim($myrows[6])."', ";
							$query.="'".trim($myrows[1])."', '".(strtolower(trim($myrows[5]))==""?"All":trim($myrows[5]))."', 'No', '$myrows[3]', '$myrows[4]', '".date("Y-m-d")."', '$keico_username')";
							sql_query($query);	
							
						}else if(strtolower($myrows[0]) == "receive"){
							$myrows[0] = "Receive User";
							$query="select * from `tbempinfa` where `userid` = '".trim($myrows[6])."'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							
							//definisi kartu
							$cardid='';
							if (trim($myrows[2]<>'0')){
								$lenc=10-strlen($myrows[2]);
								for($crd=1;$crd<=4;$crd++){
									$cardid.="0";
								}
								$card=$cardid."".$myrows[2];
							}
							
							if($r){
								$query="update `tbempinfa` set `cardid` = '".$card."' where `userid` = '".trim($myrows[6])."'";							
							}/*else{
								$query="insert into `tbempinfa` (`empid`, `cardid`, `userid`, `empstsid`) values ('".
										trim($myrows[6])."', '".$card."', '".trim($myrows[3])."', '2,Permanent')";
							}*/					
							sql_query($query);
							//cek 
							$query="delete from `tbtsys_accessa` where `userid` = '".trim($myrows[6])."' and `nidid`='$myrows[1]'";
							sql_query($query);	
													
							$query="insert into `tbtsys_accessa` (`userid`, `nidid`, `leveluser`, `accessbyid`, 
									`timezone1`, `timezone2`, `updated`, `username`) values ('".trim($myrows[6])."', 
									'".trim($myrows[1])."', '".(strtolower(trim($myrows[5]))=="user"?"User":"Master")."', 
									'No', '$myrows[3]', '$myrows[4]', '".date("Y-m-d")."', '$keico_username')";
							sql_query($query);
						}else if(strtolower($myrows[0]) == "deleteuser" || strtolower($myrows[0]) == "deleteall"){
							if(strtolower($myrows[0]) == "deleteuser")
								$myrows[0] = "Delete User";
							else
								$myrows[0] = "Delete All";
								
							if(strtolower(trim($myrows[4])) == "yes"){
								//$query="update `tbempinfa` set `empstsid` = '3,Not Active' where `userid` = '".trim($myrows[3])."'";
								//sql_query($query);
							}
						}else if(strtolower($myrows[0]) == "timezone"){
							$myrows[0] = "Time Zone";
						}else if(strtolower($myrows[0]) == "holiday"){
							$myrows[0] = "Holiday Send";
						}
						
						if(strtolower($myrows[0]) == "send user" || strtolower($myrows[0]) == "delete user" || strtolower($myrows[0]) == "delete all"){
							$text.= "<strong>".$myrows[0]."</strong> :<br />
								 <div style='width:145px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No. Machine</div> 
								 <div style='float:left;'>= ".$myrows[1]."</div><div style='clear:both'></div>
								 <div style='width:145px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IP</div> 
								 <div style='float:left;'>= ".$myrows[2]."</div><div style='clear:both'></div>
								 <div style='width:145px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;User ID</div> 
								 <div style='float:left;'>= ".$myrows[3]."</div><div style='clear:both'></div>";
								 
								 if(strtolower($myrows[0]) == "send user"){
									  $text.= "<div style='width:145px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Change Info Status</div> 
								 				<div style='float:left;'>= ".ucfirst($myrows[5])."</div><div style='clear:both'></div>
												<div style='width:145px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Change Template Status</div> 
								 				<div style='float:left;'>= ".ucfirst($myrows[4])."</div><div style='clear:both'></div><br /><br />";
								 } else {
									  $text.= "<div style='width:145px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Status</div> 
								 				<div style='float:left;'>= ".ucfirst($myrows[4])."</div><div style='clear:both'></div><br /><br />";
								 }
						}else if(strtolower($myrows[0]) == "receive user"){
							$text.= "<strong>".$myrows[0]."</strong> :<br />
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No. Machine</div> 
								 <div style='float:left;'>= ".$myrows[1]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IP</div> 
								 <div style='float:left;'>= ".$myrows[1]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Card ID</div> 
								 <div style='float:left;'>= ".$myrows[2]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Time Zone</div> 
								 <div style='float:left;'>= ".$myrows[3]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Level</div> 
								 <div style='float:left;'>= ".$myrows[4]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;User ID</div> 
								 <div style='float:left;'>= ".$myrows[6]."</div><br /><br />";
						}else if(strtolower($myrows[0]) == "Send DateTime"){
							$text.= "<strong>".$myrows[0]."</strong> :<br />
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No. Machine</div> 
								 <div style='float:left;'>= ".$myrows[1]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IP</div> 
								 <div style='float:left;'>= ".$myrows[2]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Status</div> 
								 <div style='float:left;'>= ".$myrows[3]."</div><br /><br />";
						}else if(strtolower($myrows[0]) == "time zone"){
							$text.= "<strong>".$myrows[0]."</strong> :<br />
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No. Machine</div> 
								 <div style='float:left;'>= ".$myrows[1]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IP</div> 
								 <div style='float:left;'>= ".$myrows[2]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Index</div> 
								 <div style='float:left;'>= ".$myrows[3]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Status</div> 
								 <div style='float:left;'>= ".$myrows[4]."</div><br /><br />";
						}else if(strtolower($myrows[0]) == "holiday send"){
							$text.= "<strong>".$myrows[0]."</strong> :<br />
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No. Machine</div> 
								 <div style='float:left;'>= ".$myrows[1]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;IP</div> 
								 <div style='float:left;'>= ".$myrows[2]."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Holiday</div> 
								 <div style='float:left;'>= ".date("d F Y", strtotime($myrows[3]))."</div><div style='clear:both'></div>
								 <div style='width:100px; float:left;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Status</div> 
								 <div style='float:left;'>= ".$myrows[4]."</div><br /><br />";
						}else if(strtolower($myrows[0]) == "reguser"){
							$query="select * from `tbempinfa` where `userid` = '".trim($myrows[2])."'";
							$mysql=sql_query($query);
							$r=sql_fetch_array($mysql);
							if ($i==0){
								$text.= "<strong>".$myrows[0]."</strong> :<br />";
								$datamy="reguser";
								echo "
								<table width='850' border='0' cellspacing='2' cellpadding='2'>
									<tr>
										<td height='5'></td>
									</tr>
									<tr>
										<td>
										<br />
										<table width='100%' cellspacing='0' cellpadding='0' border='0' style='margin-20px'>
											<tbody>
												<tr>
													<td>
														<div id='listluar'>
															<table width='100%' border='0' cellpadding='1' cellspacing='0'>
																<tbody>
																	<tr>
																		<td>
																			<div class='listheader'>
																				<table width='100%' border='0' cellpadding='0' cellspacing='0'>
																					<tbody>
																						<tr>
																							<td width='5' align='center'></td>
																							<td width='25' align='center'></td>
																							<td width='25' align='center'></td>
																							<td width='25' align='center'></td>
																						</tr>
																					</tbody>
																				</table>
																			</div>
																		</td>
																	</tr>
																</tbody>
															</table>
															<table width='100%' border='0' cellpadding='1' cellspacing='0'>
																<tbody>
																	<tr bgcolor=#F9F9F9>
																		
																		<td class='fieldlisth' align=center>NIK</td>
																		<td class='fieldlisth' align=center>User ID</td>
																		<td class='fieldlisth' align=center>Name</td>
																		<td class='fieldlisth' align=center>Level</td>
																		<td class='fieldlisth' align=center>CardID</td>
																		<td class='fieldlisth' align=center>Division</td>
																		<td class='fieldlisth' align=center>Department</td>
																	</tr>";
															}
														echo "
															<tr>
																<td class='fieldvalue'>".(empty($r['empid'])?$myrows[2]:$r['empid'])."</td>
																<td class='fieldvalue'>$myrows[2]</td>
																<td class='fieldvalue'>{$r["firstname"]} {$r["midname"]} {$r["lastname"]}</td>
																<td class='fieldvalue'>$myrows[4]</td>
																<td class='fieldvalue'>$myrows[3]</td>
															";
																$divisionid_ex=explode(",",$r["divisionid"]);
																$divisionid_name=$divisionid_ex[1];
															echo "
																<td class='fieldvalue'>{$divisionid_name}</td>";
																$deptid_ex=explode(",",$r["deptid"]);
																$deptid_name=$deptid_ex[1];
															echo "
																<td class='fieldvalue'>{$deptid_name}</td>
															</tr>";
							
							}
						}
					}
				}
			
				if ($datamy=="reguser") echo "</table>";	
				$text.="Total Records : $num<br /><br />";
				
				$value=1;
			}		
	}
	
	@unlink("um/finish.dat");
	@unlink("setting/um.dat");
	@unlink($mytext);
	if($value==0){
		if(strtolower($_GET["action"]) == "timezone"){
			header("location:".$_SERVER["PHP_SELF"]."?menu=tbttimezonea.php");
		}else if(strtolower($_GET["action"]) == "holidaysend"){
			header("location:".$_SERVER["PHP_SELF"]."?menu=tbtholsenda.php");
		}else{
			header("location:".$_SERVER["PHP_SELF"]."?menu=tbtusermanagementa.php");
		}
	}
?>
<?php echo $text;?>
</body>
</html>