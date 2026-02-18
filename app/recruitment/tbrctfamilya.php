<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Family Employee";
	
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$empid=$_GET['id'];		
	
	$query="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	}

	if ($_POST["save"]){
		$empid=$_POST['empid'];
		$namefamily=$_POST['name_family'];
		$status=$_POST['status_family'];
		$address=$_POST['address'];
		$telpnum=$_POST['telpnum'];
		$datepicker=$_POST["datepicker"];
		$sex=$_POST['sex'];
		$lastedu=$_POST['lastedu'];
		$lastactivity=$_POST['lastactivity'];
		$descr=$_POST['descr'];
		$namefamily2=$_POST["name_family2"];
		$status2=$_POST["status_family2"];
		$address2=$_POST["address2"];
		$telpnum2=$_POST["telpnum2"];
		$position=$_POST["position"];
		$statusInfo=$_POST['statusInfo'];
		
		save();
	}else{
		$namefamily2=$_GET["name"];
		$status2=$_GET["status"];
		$address2=$_GET["address"];
		$telpnum2=$_GET["telp"];
		
		if(!empty($namefamily2) || !empty($status2) || !empty($address2) || !empty($telpnum2)){ 
			$query="SELECT * FROM `tbrctfamilya` WHERE `empid`='$empid' AND `name_family`='$namefamily2' and 
					`status_family`='$status2' and `address`='$address2' and `telpnum`='$telpnum2'";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$namefamily=$r['name_family'];
				$status=$r['status_family'];
				$address=$r['address'];
				$telpnum=$r['telpnum'];
				$datepicker=$r['born'];
				$sex=$r['sex'];
				$lastedu=$r['lastedu'];
				$lastactivity=$r['lastactivity'];
				$descr=$r['descr'];
				$position=$r['position'];
				$statusInfo=$r['statusInfo'];
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $namefamily;global $status;global $address;
		global $telpnum;global $namefamily2;global $status2;global $address2;global $telpnum2;global $bornd;global $sex;
		global $lastedu;global $lastactivity;global $descr;global $datepicker;global $name;global $status;global $fndmenu;
		global $arrmenuupd;global $arrmenuwrt;global $hal; global $uri; global $position; global $statusInfo;
	
		if(!empty($namefamily2) || !empty($status2) || !empty($address2) || !empty($telpnum2)){
				$query="UPDATE `tbrctfamilya` SET `updated`='$now', `username`='$keico_username', `empid` = '$empid', 
						`name_family`='$namefamily', `status_family`='$status', `address`='$address', `telpnum`=
						'$telpnum', `born`='$datepicker', `sex`='$sex', `lastedu`='$lastedu', `lastactivity`=
						'$lastactivity', `descr`='$descr', `position`='$position', `statusInfo`='$statusInfo' WHERE `empid`='$empid' AND `name_family`='$namefamily2' 
						and `status_family`='$status2' and `address`='$address2' and ";
				$query.="`telpnum`='$telpnum2'";
				$aktif=1;
		}else{  
			$query="INSERT INTO `tbrctfamilya` (`empid`, `name_family`, `status_family`, `address`, `telpnum`, 
						`born`,`sex`,`lastedu`,`lastactivity`,`descr`,`updated`,`username`, `position`, `statusInfo`) VALUES ('$empid', 
						'$namefamily', '$status', '$address', '$telpnum', '$datepicker', '$sex', '$lastedu', 
						'$lastactivity','$descr','$now','$keico_username', '$position', '$statusInfo')"; 
			$aktif=0;
		}
	  	
		$hasil=sql_query($query);    	  
		
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$name);
				}
				
				echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
				</script>";
				
				echo "<script language='javascript'>
						alert('Save process success..');
						window.location='".$uri."?menu=tbrctpersinfa.php&id_emp=$empid';
					  </script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail..";}
			echo "<script language='javascript'>alert('Save process fail..');</script>";
		}
	}
	
	$property="style='background:#FFF' readonly='readonly'"; 
  	if(empty($datepicker)){$datepicker=date("Y-m-d", mktime(0, 0, 0, date("m"), date("d"), date("Y") - 20));}
?>
<html>
	<head>
		<title>Recruitment -> Log Family Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				$( "#datepicker" ).datepicker({ 
					changeYear:true,                        
					changeMonth:true,
					dateFormat: 'yy-mm-dd'
				});
				
				$( "#datepicker" ).datepicker( "option", "showAnim", "slideDown" );
				
				if($("#fullname").val()==""){
					$("#fullname").val(parent.document.getElementById("firstname").value);
				}
			});
	
			function cekDate(varID){
				var re= /^[0-9]{4}\-(0[1-9]|1[012])\-(0[1-9]|[12][0-9]|3[01])/;
				var el= document.getElementById(varID);
				var M= el.value.match(re);
				if(!M){alert('Date not valid..'); return false;}
			}
	
			function tanyasave(){
				var empid=document.getElementById("empid").value.replace(" ","");
				var nameFam=document.getElementById("name_family").value;
				var statusFam=document.getElementById("status_family").value;
				var addressFam=$('#address').val();
				var telpFam=document.getElementById("telpnum").value;
				var edit="<a href='?menu=tbrctfamilya.php&id=" + empid + "&name=" + nameFam + "&status=" + statusFam + "&address=" + addressFam + "&telp=" + telpFam + "' id='link_edit21'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&name=" + nameFam + "&status=" + statusFam + "&address=" + addressFam + "&telp=" + telpFam + "', 'family')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && nameFam.replace(" ","")!="" && statusFam.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Family").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + nameFam + "</td><td class='fieldvalue'>" + statusFam + "</td><td class='fieldvalue'>" + addressFam + "</td><td class='fieldvalue'>" + telpFam + "</td></tr>";
						return cekDate("datepicker");
					}else{
						return false;
					}
				}else{
					if(empid==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(nameFam==""){
						document.getElementById("name_family").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("name_family").setAttribute("style","1px solid #CCC");
					}
					
					if(statusFam==""){
						document.getElementById("status_family").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("status_family").setAttribute("style","1px solid #CCC");
					}
					return false;
				}
			}
		</script>
	</head>
	<!--FORM =======================================================================================================================-------->
	<body>
		<p class="title_top_content">Applicant Family Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctfamilya.php" onsubmit="return tanyasave();">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Applicant Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Recruit ID</strong></td>
						<td width="270"><input name="empid" type="text" id="empid" value="<?php echo $empid; ?>" size="30" <?php echo $property;?>/></td>
						<td width="161">&nbsp;</td>
						<td width="270">&nbsp;</td>
					</tr>
					<tr>
						<td scope="row"><strong>Full Name</strong></td>
						<td width="270"><input name="fullname" id="fullname" type="text" value="<?php echo $name; ?>" size="45" <?php echo $property;?>/></td>
						<td scope="row">&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box2">Family Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Family Name</strong></td>
						<td width="270">
							<input type="text" name="name_family" id="name_family" value="<?php echo $namefamily; ?>" size="35"/>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="name_family2" id="name_family2" value="<?php echo $namefamily2; ?>"/>
						</td>
						<td width="161"><strong>Position</strong></td>
						<td width="270">
							<input type="position" name="position" value="<?php echo $position;?>"/>
							<!--<select name="sex">
								<option value='1,Male' <?php if ($sex=='1,Male') { print "selected ";}?>>1,Male</option>
								<option value='2,Female' <?php if ($sex=='2,Female') { print "selected ";}?>>2,Female</option>
							</select>-->
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Status</strong></td>
						<td width="270">
							<select name="status_family" id="status_family">
								<option value=""></option>
								<?php
									$st=array(1 => "Children", "Father", "Husband", "Mother", "Siblings", "Wife");
									
									for($i=1;$i<=count($st);$i++){
										$ya=(strtolower($status)==strtolower($st[$i]))?"selected":"";
										echo "<option value='".$st[$i]."' $ya> ".$st[$i]."</option>";
									}
								?>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="status_family2" id="status_family2" value="<?php echo $status2; ?>"/>        
						</td>
						<td><strong>Last Education</strong></td>
						<td>
							<select name="lastedu" id="lastedu">
								<option value=""></option>
								<?php 
									$sqlquery="SELECT * FROM `tbteducationa` order by `grade` asc";
									$Rquery=sql_query($sqlquery);
						
									while($data=sql_fetch_array($Rquery)){ 
										$edu=$data['eduid'].','.$data['descr'];
										$ya=(strtolower($edu) == strtolower($lastedu))?"selected":"";
										echo "<option value='$edu' $ya> $edu</option>";
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Address</strong></td>
							<td width="270" rowspan="2">
								<textarea id="address" name="address" cols="25" onKeyPress="return NotCharSpecial(event)"><?php echo $address; ?></textarea>
								<input type="hidden" name="address2" id="address2" value="<?php echo $address2; ?>"/>
							</td>
							<td>
								<strong>Profession</strong>
							</td>
							<td>
								<input name="lastactivity" type="text" value="<?php echo $lastactivity; ?>" maxlength="32" size="32" onKeyPress="return NumberNString(event)">
							</td>
					</tr>
					<tr>
						<td width="123">&nbsp;</td>
						<td valign="top"><strong>Description</strong></td>
						<td rowspan="3">
							<textarea name="descr" cols="25" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Telp Number </strong></td>
						<td width="270">
							<input type="text" name="telpnum" id="telpnum" value="<?php echo $telpnum; ?>" onKeyPress="return NumberOnly(event)"/>
							<input type="hidden" name="telpnum2" id="telpnum2" value="<?php echo $telpnum2; ?>"/>
						</td>
						<td valign="top">&nbsp;</td>
					</tr>
					<tr>
						<td width="123"><strong>Born Date</strong></td>
						<td width="270">
							<input type="text" name="datepicker" id="datepicker" value="<?php echo $datepicker;?>" onFocus="this.select();" onKeyPress="return DateValue(event)"><img src="image/iconCalendar.gif" width="20" height="20" onMouseOver="this.style.cursor='pointer'" onClick="document.getElementById('datepicker').focus();" style="position:absolute">
						</td>
						<td>&nbsp;</td>
					</tr>
					<tr>
						<td width="123"><strong>Status Info</strong></td>
						<td width="270">
							<input type="radio" name="statusInfo" value="live"/>Live &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <input type="radio" name="statusInfo" value="late"/>Late
						</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:hidden">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" class="title_in_box2">Control And Information Form</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" class="button_add" value="Save">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
							&nbsp;&nbsp;&nbsp;* = Require</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</form>
		<br /><br />
		<br /><br />
	</body>
	<!--END FORM=======================================================================================================================-------->
</html>