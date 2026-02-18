<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Language Employee";
	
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
	
	if($_POST["save"]){
		$empid=$_POST['empid'];
		$langid=$_POST['langid'];
		$authority=$_POST['authority'];
		$passiveval=$_POST['passiveval'];
		$activeval=$_POST['activeval'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$langid2=$_POST['langid2'];
		$authority2=$_POST['authority2'];
		$passiveval2=$_POST['passiveval2'];
		$activeval2=$_POST['activeval2'];
		$descr2=$_POST['descr2'];
		$speaking=$_POST['speaking'];
		$writing=$_POST['writing'];
		$reading=$_POST['reading'];
		
		save();
	}else{
		$langid2=$_GET['lang'];		
		
		if(!empty($authority2) || !empty($passiveval2) || !empty($activeval2) || !empty($langid2) || !empty($descr2)){
			$query="SELECT * FROM `tbrctlanguagea` WHERE `empid`='$empid' AND `langid`='$langid2'";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$langid=$r['langid'];
				$authority=$r['authority'];
				$passiveval=$r['passiveval'];
				$activeval=$r['activeval'];
				$descr=$r['descr'];
				$weight=intval($r['weighting']);
				$speaking=$r['speaking'];
				$writing=$r['writing'];
				$reading=$r['reading'];
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $langid;global $authority;global $passiveval;
		global $activeval;global $descr;global $langid2;global $authority2;global $passiveval2;global $activeval2;
		global $descr2;global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	  	global $empid; global $uri; global $speaking; global $writing; global $reading;
		
		if(!empty($authority2) || !empty($passiveval2) || !empty($activeval2) || !empty($langid2) || !empty($descr2)){			
			$query="UPDATE `tbrctlanguagea` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', 
					`langid`='$langid', `authority`='$authority', `passiveval`='$passiveval', `activeval`=
					'$activeval', `descr`='$descr', `weighting`='$weight', `speaking`='$speaking', `writing`='$writing', `reading`='$reading' WHERE `empid`='$empid' AND `langid`=
					'$langid2' AND `authority`='$authority2' AND `passiveval`='$passiveval2' AND `activeval`=
					'$activeval2' AND `descr`='$descr2'";
			$aktif=1;			
		}else{			
			$query="INSERT INTO `tbrctlanguagea` (`empid`, `langid`, `authority`, `passiveval`, `activeval`, 
					`descr`, `weighting`, `updated`, `username`, `speaking`, `writing`, `reading`) VALUES ('$empid', '$langid', '$authority', 
					'$passiveval', '$activeval', '$descr', $weight, '$now', '$keico_username', '$speaking', '$writing', '$reading')";
			$aktif=0;			
		}
			//echo $query;exit;
		$hasil=sql_query($query);   
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$langid);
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
?>
<html>
	<head>
		<title>Recruitment -> Log Language Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">	
			$(document).ready(function(){
				$('#trPassive').hide();
				$('#trActive').hide();
				
				if($("#fullname").val()==""){
					$("#fullname").val(parent.document.getElementById("firstname").value);
				}
			});
			function tanyasave(){
				var empid=document.getElementById("empid").value.replace(" ","");
				var langid=document.getElementById("langid").value;
				var authority = document.getElementById("authority").value;
				var passiveval = document.getElementById("passiveval").value;
				var activeval = document.getElementById("activeval").value;
				var descr = document.getElementById("descr").value;
				var edit = "<a href='?menu=tbrctlanguagea.php&id=" + empid + "&lang=" + langid + "' id='link_edit61'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&lang=" + langid + "&autorithy=" + authority + "&passive=" + passiveval + "&active=" + activeval + "&descr=" + descr + "', 'language')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && langid.replace(" ","")!="" && authority.replace(" ","")!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Language").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + langid + "</td><td class='fieldvalue'>" + authority + "</td><td class='fieldvalue'>" + passiveval + "</td><td class='fieldvalue'>" + activeval + "</td><td class='fieldvalue'>" + descr + "</td></tr>";
					}else{
						return false;
					}
				}else{
					if(empid==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(langid==""){
						document.getElementById("langid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("langid").setAttribute("style","1px solid #CCC");
					}
					
					if(authority==""){
						document.getElementById("authority").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("authority").setAttribute("style","1px solid #CCC");
					}
					
					return false;
				}
			}
	
			function changeValue(){
				var val = document.getElementById("authority").value;
				
				if (val == "1,Pasive"){
					$('#trPassive').show();
					$('#trActive').hide();
				}
				
				if (val == "2,Active"){
					$('#trPassive').hide();
					$('#trActive').show();
				}
				
				if (val == "3,Both"){
					$('#trPassive').show();
					$('#trActive').show();
				}
				
				
			}
		</script>
	</head>
	<!--FORM======================================================================================================================-->
	<body>
		<p class="title_top_content">Employee Languange Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctlanguagea.php" onsubmit="return tanyasave()">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Employee Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Emp ID</strong></td>
						<td width="270"><input type="text" name="empid" id="empid" value="<?php echo $empid; ?>" <?php echo $property;?>/></td>
						<td width="161">&nbsp;</td>
						<td width="270">&nbsp;</td>
					</tr>
					<tr>
						<td scope="row"><strong>Full Name</strong></td>
						<td width="270"><input name="fullname" id="fullname" type="text" value="<?php echo $name; ?>" size="35" <?php echo $property;?>/></td>
						<td scope="row">&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
				</table>
			</div>
			<div style="clear:both; height:10px;"></div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box2">Skill Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123"><strong>Language</strong></td>
						<td width="713">
							<select name="langid" id="langid">
								<option value="" ></option>
								<?php 
									$sqlquery="SELECT * FROM `tbtlanga`";
									$Rquery=sql_query($sqlquery);
									
									while($data=sql_fetch_array($Rquery)){ 
										$lang=$data['langid'].','.$data['descr'];
										$ya=(strtolower($lang)== strtolower($langid))?"selected":"";
										echo "<option value='$lang' $ya> $lang</option>";
									}
								?>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="langid2" id="langid2" value="<?php echo $langid2; ?>"/>
						</td>
					</tr>
					<tr>
						<td><strong>Skill</strong></td>
						<td>
							<select name="authority" id="authority" onChange="changeValue()">
								<?php 
									if($authority=="1,Pasive"){
										$ya1="selected";$ya2="";$ya3="";
									}else if($authority=="2,Active"){
										$ya1="";$ya2="";$ya3="selected";
									}else if($authority=="3,Both"){
										$ya1="";$ya2="";$ya3="selected";
									}
								?>
								<option value=""></option>
								<option value="1,Pasive" <?php echo $ya1;?>>1,Pasive</option>
								<option value="2,Active" <?php echo $ya2;?>>2,Active</option>
								<option value="3,Both" <?php echo $ya3;?>>3,Both</option>
							</select>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="authority2" id="authority2" value="<?php echo $authority2; ?>"/>
						</td>
					</tr>
					<tr id="trPassive">
						<td valign="middle">
							<strong>Passive Value</strong></td>
						<td>
							<input id="passiveval" name="passiveval" type="text" value="<?php echo $passiveval; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
							<input type="hidden" name="passiveval2" id="passiveval2" value="<?php echo $passiveval2; ?>"/>
						</td>
					</tr>
					<tr id="trActive">
						<td valign="middle">
							<strong>Active Value</strong>
						</td>
						<td>
							<input id="activeval" name="activeval" type="text" value="<?php echo $activeval; ?>" maxlength="3" size="3" style="text-align:right" onKeyPress="return NumberOnly(event)"/>
							<input type="hidden" name="activeval2" id="activeval2" value="<?php echo $activeval2; ?>"/>
						</td>
					</tr>
					<tr>
						<td><strong>Speaking Value</strong></td>
						<td><input type="text" name="speaking" value="<?php echo $speaking;?>"/></td>
					</tr>
					<tr>
						<td><strong>Writing Value</strong></td>
						<td><input type="text" name="writing" value="<?php echo $writing;?>"/></td>
					</tr>
					<tr>
						<td><strong>Reading Value</strong></td>
						<td><input type="text" name="reading" value="<?php echo $reading;?>"/></td>
					</tr>
					<tr>
						<td valign="top">
							<strong>Description</strong>
						</td>
						<td>
							<textarea name="descr" id="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
						</td>
					</tr>
					<tr>
						<td><strong>Weighting</strong></td>
						<td>
							<select name="weighting">
								<option value=""></option>
								<?php
									for ($i=1;$i<=4;$i++){
										if($i==$weight){$ya="selected";}else{$ya="";}
								?>
								<option value="<?php echo $i;?>" <?php echo $ya;?>> <?php echo $i;?></option>
								<?php
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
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
							<input type="submit" name="save" class="button_add" value="Save" >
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
	</body>
	<!--FORM======================================================================================================================-->
</html>
