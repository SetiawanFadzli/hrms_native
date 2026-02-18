<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtraattsa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Training Attendance";
	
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
	
	if((strtolower($_GET["action"]) == "findemp")||(strtolower($_GET["action"]) == "findemp2")){
		if($_GET['action'] == "findemp"){
			$findid=$_POST["tfind"];
			$load="onLoad='showFind();'";
		}else{
			$findid=$_POST["tfind2"];
			$load="onLoad='showFind2();'";
		}
	}
	
	if($_GET["action"] == "selected"){
		$norequest=$_GET["norequest"];
		$query="select * from `tbtrarequesta` where `norequest` = '$norequest'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		$topic=$r['topic'];
		$typetra=$r['typetra'];
		$location=$r['location'];
		
		$tr=$r['mentorid'];		
		
		$datefr=$r['datefr'];
		$datetl=$r['datetl'];
		
		$query="select * from `tbtratypea` where `trainingid` = '".$typetra."'";
		$sql2=sql_query($query);
		$row=sql_fetch_array($sql2);
		$typetra=$row["trainingname"];
		// $mentorid=getMyCookies("mentorid");
		// $query="select * from `tbtramentora` where `mentorid` = '$mentorid'";
		// $sql=sql_query($query);
		// $r=sql_fetch_array($sql);
		// $name=$r['name'];
	}else if($_GET["action"] == "selected2"){
		$mentorid=$_GET["mentorid"];
		$query="select * from `tbtramentora` where `mentorid` = '$mentorid'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		$name=$r['name'];
				
		$norequest=getMyCookies("norequest");
		$query="select * from `tbtrarequesta` where `norequest` = '$norequest'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		$topic=$r['topic'];
		$typetra=$r['typetra'];
		$location=$r['location'];
		
		$query="select * from `tbtratypea` where `trainingid` = '".$typetra."'";
		$sql2=sql_query($query);
		$row=sql_fetch_array($sql2);
		$typetra=$row["trainingname"];
	}else if($_POST["save"]){
		$norequest=$_POST["norequest"];
		$topic=$_POST["topic"];
		$datet=$_POST["datet"];
		$mentorid=$_POST["mentorid"];
		$name=$_POST["name"];
		$hour1=$_POST["hour1"];
		$hour2=$_POST["hour2"];
		$minute1=$_POST["minute1"];
		$minute2=$_POST["minute2"];
		$typetra=$_POST["typetra"];
		$location=$_POST["location"];
		$postn=$_POST["postn"];
		
		for($i=0;$i<$postn;$i++){
			if($i!=0) $list.=",";
			if($i!=0) $s1.=",";
			if($i!=0) $s2.=",";
			if($i!=0) $s3.=",";
			if($i!=0) $s4.=",";
			if($_POST["chk".$i] == "on") $list.="c"; else $list.="u";
			if(!empty($_POST["s1".$i])) $s1.=$_POST["s1".$i]; else $s1.="";
			if(!empty($_POST["s2".$i])) $s2.=$_POST["s2".$i]; else $s2.="";
			if(!empty($_POST["s3".$i])) $s3.=$_POST["s3".$i]; else $s3.="";
			if(!empty($_POST["s4".$i])) $s4.=$_POST["s4".$i]; else $s4.="";
		}
		
		$timefr=$hour1.":".$minute1;
		$timetl=$hour2.":".$minute2;
		
		$query="select * from `tbtraattsa` where `norequest` = '$norequest' and `datet` = '$datet'";
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		
		if(!$r){
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				$ex_s1=explode(",",$s1);
				$count_s1=count($ex_s1);
				$ex_list=explode(",",$list);
				
				for($x=0;$x<=$count_s1;$x++){
					if($ex_list[$x]=="c"){
						$fid=$ex_s1[$x];
						$topic=$topic;
						$typetra=$typetra;
						$organizer="-";
						$location = $location;
						$datepicker = $_POST['datefr'];
						$datepicker2 = $_POST['datetl'];
						$s="select * from `tbemptraininga` where `empid`='".$fid."' and `idtraining`='$norequest'";
						$q=sql_query($s);
						$d=sql_num_rows($q);
						
						if($d==0){
						
							$query2="insert into `tbemptraininga` (`empid`, `topic`, `typetra`,  `provider`, `address`, ";
							$query2.="`datefr`, `datetl`, `updated`, `username`, `descr`,`idtraining`) values ('".$fid."', '$topic', '$typetra', ";
							$query2.="'$organizer', '$location', '$datepicker', '$datepicker2', '$now', '$keico_username', '$descr', '$norequest')";
							
							sql_query($query2);
						}
					}
				}
				// exit;
			
				$query="insert into `tbtraattsa` (`norequest`, `topic`, `mentorid`, `name`, `datet`, `timefr`, `timetl`, `typetra`, ";
				$query.="`location`, `chkarr`, `attendee`, `names`, `title_attendee`, `position_attendee`, `updated`, `username`) values ";
				$query.="('$norequest', '$topic', '$mentorid', '$name', '$datet', '$timefr', '$timetl', '$typetra', '$location', '$list', '$s1', ";
				$query.="'$s2', '$s3', '$s4', '$now', '$keico_username')";			
				$aktif=0;
			}else{
				$msg="You don't have access to write data..";
			}
		}else{
			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
				
			if ($authorized==1){
				
			
				$ex_s1=explode(",",$s1);
				$count_s1=count($ex_s1);
				$ex_list=explode(",",$list);
				
				for($x=0;$x<=$count_s1;$x++){
					if($ex_list[$x]=="c"){
						$fid=$ex_s1[$x];
						$topic=$topic;
						$typetra=$typetra;
						$organizer="-";
						$location = $location;
						$datepicker = $_POST['datefr'];
						$datepicker2 = $_POST['datetl'];
						
						$s="select * from `tbemptraininga` WHERE `empid`='$fid' and `datefr`='$datepicker' and `datetl`='$datepicker2' and `topic`='$topic'";
						
						$q=sql_query($s);
						$c=sql_num_rows($q);
						
						if($c==0){
							$query2="insert into `tbemptraininga` (`empid`, `topic`, `typetra`,  `provider`, `address`, ";
							$query2.="`datefr`, `datetl`, `updated`, `username`, `descr`) values ('".$fid."', '$topic', '$typetra', ";
							$query2.="'$organizer', '$location', '$datepicker', '$datepicker2', '$now', '$keico_username', '$descr')";
							
							sql_query($query2);
						}
					}
				}
			
			
				$query="update `tbtraattsa` set `topic`='$topic', `mentorid`='$mentorid', `name`='$name', `timefr`='$timefr', ";
				$query.="`timetl`='$timetl', `typetra`='$typetra', `location`='$location', `chkarr`='$list', `attendee`='$s1', `names`='$s2', ";
				$query.="`title_attendee`='$s3', `position_attendee`='$s4', `updated`='$now', `username`='$keico_username' where ";
				$query.="`norequest`='$norequest' and `datet`='$datet'";	
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";
			}
		}
		
		$s1=@explode(",", $s1);
		$s2=@explode(",", $s2);
		$s3=@explode(",", $s3);
		$s4=@explode(",", $s4);
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $idinterview);
				}else{
					Log_User("Update", $hal, $idinterview);
				}
				$msg="Save process success";
			}
		}else{
			if(empty($msg)){$msg="Save process fail";}
		}
	}else if($_POST["delete"]){
		$norequest=$_POST["norequest"];
		$datet=$_POST["datet"];
		
		if ($fndmenu>0){
			if($arrmenudel[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
		}else{
			$authorized=0;
		}
		
		if ($authorized==1){
			$query="delete from `tbtraattsa` where `norequest` = '$norequest' and `datet` = '$datet'";
				
			$hasil=sql_query($query);
			
			if ($hasil){ 
				Log_User("Delete", $hal, $norequest." | ".$datet);
				$msg="Delete process success";
			}else{
				$msg="Delete process fail";
			}
		}else{
			$msg="You don't have access to delete data..";
		}
	}else if(strtolower($_GET["action"]) == "dateselect"){
		$norequest=$_POST["norequest"];
		$topic=$_POST['topic'];
		$typetra=$_POST['typetra'];
		$datet=$_POST["datet"];
		$location=$_POST["location"];
		
		$query="select * from `tbtraattsa` where `datet` = '$datet' and `norequest` = '$norequest'";
		
		$sql=sql_query($query);
		$r=sql_fetch_array($sql);
		 $mentorid=$_POST['mentorid'];
		$name=$_POST['name'];
		$timefr=$r['timefr'];
		$timetl=$r['timetl'];
		
		if(empty($typetra)) $typetra=$r['typetra'];
		if(empty($location)) $location=$r['location'];
		if(empty($mentorid)) $mentorid=$_POST['mentorid'];
		if(empty($name)) $name=$_POST['name'];
		
		if(empty($timefr)){
			$hour1=$_POST['hour1'];
			$minute1=$_POST['minute1'];
		}
		
		if(empty($timetl)){
			$hour2=$_POST['hour2'];
			$minute2=$_POST['minute2'];
		}
		
		$lists=@explode(",", $r['chkarr']);
		$s1=@explode(",", $r['attendee']);
		$s2=@explode(",", $r['names']);
		$s3=@explode(",", $r['title_attende']);
		$s4=@explode(",", $r['position_attende']);
		
		if(!empty($timefr) && !empty($timetl)){
			$hour1=substr($timefr, 0, 2);
			$minute1=substr($timefr, 3, 2);
			$hour2=substr($timetl, 0, 2);
			$minute2=substr($timetl, 3, 2);
		}else if(!empty($timefr) && empty($timetl)){
			$hour1=substr($timefr, 0, 2);
			$minute1=substr($timefr, 3, 2);
			
			if(mktime($hour1,$minute1,0, 1, 1, 1980) < mktime(17,0,0, 1, 1, 1980)){
				$hour2="17";
				$minute2="00";
			}else{
				$hour2=$hour1;
				$minute2=$minute1;
			}
		}else if(empty($timefr) && !empty($timetl)){
			$hour2=substr($timetl, 0, 2);
			$minute2=substr($timetl, 3, 2);
			
			if(mktime($hour2,$minute2,0, 1, 1, 1980) < mktime(8,0,0, 1, 1, 1980)){
				$hour1="08";
				$minute1="00";
			}else{
				$hour1=$hour2;
				$minute1=$minute2;
			}
		}else{
			$s="select * from `tbtrarequesta` where `norequest`='$norequest'";
			$q=sql_query($s);
			$d=sql_fetch_array($q);
			$hour_start=$d['hour_start'];
			$hour_end=$d['hour_end'];
			$hour_start_ex=explode(":",$hour_start);
			$hour_end_ex=explode(":",$hour_end);
			$hour1=$hour_start_ex[0];
			$minute1=$hour_start_ex[1];
			$hour2=$hour_end_ex[0];
			$minute2=$hour_end_ex[1];
		}
	}else{
		$s="select * from `tbtrarequesta` where `norequest`='$norequest'";
		$q=sql_query($s);
		$d=sql_fetch_array($q);
		$hour_start=$d['hour_start'];
		$hour_end=$d['hour_end'];
		$hour_start_ex=explode(":",$hour_start);
		$hour_end_ex=explode(":",$hour_end);
		$hour1=$hour_start_ex[0];
		$minute1=$hour_start_ex[1];
		$hour2=$hour_end_ex[0];
		$minute2=$hour_end_ex[1];
	}
	
	setMyCookies("mentorid",$mentorid);		
	setMyCookies("norequest",$norequest);
?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Training -> Training Attendance</title>
		<?php echo $grabber; ?>
		<script language="javascript">
			function cekHour(varID1, varID2){
				varValue1=document.getElementById(varID1).value;
				varValue2=document.getElementById(varID2).value;
				
				if(parseInt(varValue1, 10) > 24){
					if(parseInt(varValue2, 10) > 0){
						document.getElementById(varID1).value="00";
						document.getElementById(varID2).value="00";
					}else{
						document.getElementById(varID1).value="00";
					}
				}
				
				if(varValue1.length == 1){
					document.getElementById(varID1).value='0' + parseInt(varValue1, 10);
				}
			}
	
			function cekMinute(varID){
				var varValue=document.getElementById(varID).value;
				
				if(parseInt(varValue, 10) > 59){
					document.getElementById(varID).value="59";
				}
				
				if(varValue.length == 1){
					document.getElementById(varID).value='0' + varValue;
				}
			}
	
			function keynumbers(e){
				var unicode=e.charCode? e.charCode : e.keyCode
				if (unicode!=8){ if (unicode<48||unicode>57) return false }
			}
	
			function tanyasave(){
				var a=document.getElementById("norequest").value;
				var b=document.getElementById("datet").value;
				var c=document.getElementById("mentorid").value;
				
				if(confirm('Do you want to save this data ?!')){
					if(a=="" || b=="" || c==""){					
						alert('Require is empty..');
						return false;
					}else{
						return true;
					}
				}else{
					return false;
				}
			}
	
			function tanyadel(){
				var a=document.getElementById("norequest").value;
				var b=document.getElementById("datet").value;
				var c=document.getElementById("mentorid").value;
				
				if(confirm('Do you want to delete this data ?!')){
					return true;
				}else{
					return false;
				}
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
				document.getElementById("srcEMP2").style.display="none";	
				var likeslide=$(function (){$("#container").show("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").hide("drop", { direction: "down" }, 1000);});
			}
	
			function showFind(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP").show("drop", { direction: "down" }, 1000);});
			}
			
			function showFind2(){
				document.getElementById("container").style.display="none";	
				document.getElementById("srcEMP2").style.display="block";	
				var likeslide=$(function (){$("#container").hide("drop", { direction: "down" }, 1000);});
				var likeslide=$(function (){$("#srcEMP2").show("drop", { direction: "down" }, 1000);});
			}
		</script>
	</head>
	<!--FORM==============================================================================================================-->
	<body <?php echo $load;?> >
		<p class="title_top_content">Training Attendance</p>
		<form action="<?php echo $uri; ?>?menu=tbtraattsa.php" method="post" name="frmTRA">
			<div id="container">
				<table border="0" cellspacing="2" cellpadding="2" style="border:1px solid #CCC">
					<tr>
						<td height="30" class="title_in_box1">Sorting Method</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td height="27" scope="row" style="padding:0">
							<table width="843" border="0" cellspacing="2" cellpadding="2">
								<tr>
									<td width="121" height="27"><strong>Training :</strong></td>
									<td width="290">&nbsp;</td>
									<td width="121"><strong>Mentor :</strong></td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td height="27"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Request Number</strong></td>
									<td>
										<input name="norequest" type="text" id="norequest" size="26" readonly value="<?php echo $norequest;?>">
										<input type="button" name="searchemp" id="search" value="search" onClick="showFind()">
										<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
									</td>
									<td>
										<strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ID</strong>
									</td>
									<td>
										<input name="mentorid" type="text" id="mentorid" size="18" readonly  value="<?php echo $mentorid;?>">
										<input type="button" name="searchemp2" id="search2" value="search" onClick="showFind2()">
										<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
									</td>
								</tr>
								<tr>
									<td valign="top" style="padding-top:5px;">
										<strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Topic</strong>
									</td>
									<td style="padding-top:3px;">
										<textarea name="topic" cols="25" rows="3" readonly id="topic" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:80%"><?php echo $topic;?></textarea>
									</td>
									<td valign="top">
										<strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name</strong>
									</td>
									<td valign="top">
										<input name="name" type="text" id="name" size="30" readonly  value="<?php echo $name;?>"></td>
								</tr>
								<tr>
									<td colspan="4" height="10"></td>
								</tr>
								<tr>
									<td height="27"><strong>Date</strong></td>
									<td>
										<select name="datet" id="datet" onChange="frmTRA.action='<?php echo $uri; ?>?menu=tbtraattsa.php&action=dateselect'; frmTRA.submit();">
											<?php
												$query="select * from `tbtrarequesta` where `norequest` = '$norequest'";
												$sql=sql_query($query);
												$r=sql_fetch_array($sql);
												$datefr=$r['datefr'];
												$datetl=$r['datetl'];
						
												if(!empty($datefr) && !empty($datetl)){
													$y=substr($datefr, 0, 4);
													$m=substr($datefr, 5, 2);
													$d=substr($datefr, 8, 2);
													
													$y2=substr($datetl, 0, 4);
													$m2=substr($datetl, 5, 2);
													$d2=substr($datetl, 8, 2);
												
													$date = @mktime(0,0,0,$m,$d,$y);
													$date1 = @mktime(0,0,0,$m2,$d2,$y2); 
													$difference = $date1-$date; 
													$daysago = floor($difference /60/60/24);
													
													echo "<option value=''></option>";
													
													$i = 1;
													$date = $date - 86400;
													
													while ($i <= $daysago +1) {
														if ($i != 0) { $date = $date + 86400; }
														$today = date('Y-m-d',$date);
														$ya=($today==$datet)?"selected":"";
														echo "<option value='$today' $ya> $today</option>";
														$i++;
													}
												}else{
													echo "<option value='' selected> -- empty date -- </option>";
												}
											?>
										</select>
										<input type="hidden" value="<?php echo $datefr;?>" name="datefr"/>
										<input type="hidden" value="<?php echo $datetl;?>" name="datetl"/>
										<span style="position:absolute;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
									</td>
									<td><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Time</strong></td>
									<td>
										<input name="hour1" type="text" id="hour1" style="width: 25px;" maxlength="2" onChange="cekHour('hour1', 'minute1')" style="text-align:center" value="<?php echo $hour1;?>" onKeyPress="return NumberOnly(event)">
										:
										<input name="minute1" type="text" id="minute1" style="width: 25px;" maxlength="2" onKeyPress="return NumberOnly(event)" onChange="cekMinute('minute1')" style="text-align:center" value="<?php echo $minute1;?>">
										&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;
										<input name="hour2" type="text" id="hour2" style="width: 25px;" maxlength="2" onKeyPress="return NumberOnly(event)" onChange="cekHour('hour2', 'minute2')" style="text-align:center" value="<?php echo $hour2;?>">
										:
										<input name="minute2" type="text" id="minute2" style="width: 25px;" maxlength="2" onKeyPress="return NumberOnly(event)" onChange="cekMinute('minute2')" style="text-align:center" value="<?php echo $minute2;?>">
									</td>
								</tr>
								<tr>
									<td height="27"><strong>Training Type</strong></td>
									<td><input name="typetra" type="text" id="typetra" size="25" readonly  value="<?php echo $typetra;?>"></td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td valign="top" style="padding-top:5px"><strong>Location</strong></td>
									<td style="padding-top:5px"><textarea name="location" cols="25" rows="3" id="location" onKeyPress="return NotCharSpecial(event);" style="font-family:Verdana, Geneva, sans-serif; font-size:11px; width:80%"><?php echo $location;?></textarea></td>
									<td>&nbsp;</td>
									<td valign="top"><input name="save" type="submit" value="Save" onClick="return tanyasave(); changeHour('hour1', 'minute1'); changeMinute('minute1'); changeHour('hour2', 'minute2'); changeMinute('minute2');" class="button_add" />
										<input name="delete" type="submit" value="Delete" onClick="return tanyadel();" class="button_delete" /><br /><br />
										<span style="color:#F00000">&nbsp;&nbsp;&nbsp;* = Require</span>
										<?php if(!empty($msg)) echo "<br /><br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$msg";?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
				<div style="clear:both; height:10px"></div>	
				<table width="849" border="0" cellpadding="2" cellspacing="2" style="border:1px solid #CCC">
					<tr>
						<td height="30" class="title_in_box2">Attendee List</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td height="27" align="center" style="padding:0" >
							<table width="830" border="1" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
								<tr bgcolor="#F3F3F3">
									<th width="67" height="28" style="padding: 5px; font-size:10px;">Attendees</th>
									<th width="136" style="padding: 5px; font-size:10px;">Employee ID</th>
									<th width="140" style="padding: 5px; font-size:10px;">Full Name</th>
									<th width="231" style="padding: 5px font-size:10px;;">Position</th>
									<th width="231" style="padding: 5px; font-size:10px;">Status</th>
								</tr>
								<?php		
									$query="select * from `tbtrarequesta` where `norequest` = '$norequest'";
									
									$sql=sql_query($query);
									$r=sql_fetch_array($sql);
									$numb=sql_num_rows($sql);
								
									if(!empty($list)) $lists=@explode(",", $list);
									if(!empty($r['attendee'])) $attendee=@explode(",", $r['attendee']);
									if(!empty($r['names'])) $names=@explode(",", $r['names']);
									if(!empty($r['title_attendee'])) $titles=@explode(",", $r['title_attendee']);
									if(!empty($r['position_attendee'])) $positions=@explode(",", $r['position_attendee']);
								
									if($numb>0){
										for($n=0;$n<count($attendee);$n++){
											/*$s="select `firstname`,`midname`,`lastname`, `positionid` from `tbempinfa` where `empid`='$attendee[$n]'";
											$q=sql_query($s);
											$d=sql_fetch_array($q);
											$name_emp=trim(trim($d['firstname'] ." ".$d['midname']) . " " . $d['lastname']);
											
											list($position_emp_id,$position_emp_name)=explode(",",$d['positionid']);*/
											
								?>
											<tr>
												<td height="28" align="center" style="font-size:9px;padding:0"><input type="checkbox" name="chk<?php echo $n;?>" id="chk<?php echo $n;?>" 
													<?php 
														$fnd="";
														$fnd=@in_array($attendee[$n], $s1, true);
														
														if($fnd == true){
															$fnd=array_search($attendee[$n], $s1);
															if (strtolower($lists[$fnd]) == "c"){ echo " checked";}
														}
														
														if (strtolower($lists[$fnd]) == "c"){
															$present="Present";
														}else{
															$present="Absent";
														}
													?> /> 
												</td>
												<td height="28" align="center" style="font-size:9px;padding:0"><input name="s1<?php echo $n;?>" type="text" id="s1<?php echo $n;?>" size="24" readonly style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $attendee[$n];?>"></td>
												<td align="center" style="padding:0"><input name="s2<?php echo $n;?>" type="text" id="s2<?php echo $n;?>" size="30" readonly style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $names[$n];?>"></td>
												<td align="center" style="padding:0"><input name="s4<?php echo $n;?>" type="text" id="s4<?php echo $n;?>" size="35" readonly style="font-size:11px;background:#FFF; border:none; width:100%;" value="<?php echo $positions[$n];?>"></td>
												<?php 
													if($present=="Absent"){
												?>
														<td align="center" style="padding:0"><strong><input name="s4<?php echo $n;?>" type="text" id="s4<?php echo $n;?>" size="35" readonly style="font-size:11px;background:#FFF; border:none; width:100%; color:#F00" value="<?php echo $present;?>"></strong></td>
												<?php 
													}else { 
												?>
														<td align="center" style="padding:0"><strong><input name="s4<?php echo $n;?>" type="text" id="s4<?php echo $n;?>" size="35" readonly style="font-size:11px;background:#FFF; border:none; font-style:inherit; width:100%; color:#00F" value="<?php echo $present;?>"></strong></td>
												<?php 
													} 
												?>
											</tr>
								<?php
										}
									} else {
								?>		
										<tr>
											<td colspan="6" align="center" height="25" style="padding:0">No result for display</td>
										</tr>
								<?php
									}
								?>        
							</table>
							<input name="postn" type="hidden" value="<?php echo $n;?>">
							<br />
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
 <?php
 printListTra("frmTRA");
 ?>
 <?php 
printListMent("frmTRA",1);
?>
</form>
</body>
</html>