<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$hal="Log Skill Employee";
	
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
		$skills=$_POST['skills'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$skills2=$_POST['skills2'];
		$descr2=$_POST['descr2'];
		$level=$_POST['level'];
		
		save();
	}else{
		$skills2=$_GET['skill'];	
		$length=strlen($skills2) - 1;  
		
		if(!empty($skills2) ){
			$query="SELECT * FROM `tbrctskillsa` WHERE `empid`='$empid' AND `skills` like '%$skills2%' ";
			$mysql=sql_query($query);
			
			while($r=sql_fetch_array($mysql)){
				$skills=$r['skills'];
				$descr=$r['descr'];
				$descr2=$r['descr'];
				$weight=intval($r['weighting']);
				$level=$r['level'];
			}
		}
	}

	function save() {
		global $keico_username;global $now;global $msg;global $empid;global $skills;global $descr;global $skills2;
		global $descr2;global $name;global $weight;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	    global $empid; global $uri; global $level;
		
		if(!empty($skills2) || !empty($descr2)){		
				$query="UPDATE `tbrctskillsa` SET `updated`='$now', `username`='$keico_username', `empid`='$empid', ";
				$query.="`skills`='$skills', `descr`='$descr', `weighting`='$weight', `level`='$level' WHERE `empid`='$empid' AND `skills` like '%$skills2%' ";
				$query.="AND `descr`='$descr2'";
				$aktif=1;			
		}else{			
				$query="INSERT INTO `tbrctskillsa` (`empid`, `skills`, `descr`, `weighting`, `updated`, `username`, `level`) ";
				$query.="VALUES ('$empid', '$skills', '$descr', '$weight', '$now', '$keico_username', '$level')";  
				$aktif=0; 			
		}
		
		$hasil=sql_query($query);
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$skills);
				}
				
				echo "<script>
						parent.frames.document.getElementById('cboxClose').click();
						</script>";
					
				echo "<script language='javascript'>alert('Save process success..');window.location='".$uri."?menu=tbrctpersinfa.php&id_emp=$empid';</script>";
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
		<title>Recruitment -> Log Employee Skills</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(document).ready(function(){
				if($("#fullname").val()==""){
					$("#fullname").val(parent.document.getElementById("firstname").value);
				}
			});
			function tanyasave(){
				var empid=document.getElementById("empid").value.replace(" ","");
				var skills = document.getElementById("skills").value;
				var descr = document.getElementById("descr").value;
				var edit = "<a href='?menu=tbrctskilla.php&id=" + empid + "&skill=" + skills + "' id='link_edit71'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&skill=" + skills + "&descr=" + descr + "', 'skill')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && skills!=""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Skill").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + skills + "</td><td class='fieldvalue'>" + descr + "</td></tr>";
					}else{
						return false;
					}
				}else{
					if(empid==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(skills==""){	
						document.getElementById("skills").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("skills").setAttribute("style","border-color:#ff0000");
					}
					return false;
				}
			}
	
			
		</script>
	</head>
	<!--FORM=====================================================================================================================-->
	<body>
		<p class="title_top_content">Employee Skills Log</p>
		<form method="POST" name="frmTable" action="<?php echo $uri; ?>?menu=tbrctskilla.php" onsubmit="return tanyasave()">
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
						<td height="30" colspan="2" class="title_in_box2">Skill Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123"><strong>Skill</strong></td>
						<td width="713">
							<span style="border:1px solid #CCCCCC; border-top:0;">
								<select name="skills" id="skills">
									<option value="" selected></option>
									<?php 
									$query="select * from `tbtskilla`";
									$mysql=sql_query($query);
									
									while($r=sql_fetch_array($mysql)){
										$comp=$r['skillid'].",".$r['descr'];
										$ya=($comp==$skills)?"selected":"";
										echo "<option value='$comp' $ya> $comp</option>";  
									}
									?>
								</select>
							</span>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="skills2" id="skills2" value="<?php echo $skills2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Level</strong></td>
						<td width="713">
							<select name="level" id="level">
								<option></option>
								<?php
									$arr_Level=array(1=>"Basic","Intermediate","Advance");
									for($a=1;$a<=3;$a++){
										$levelVal=$arr_Level[$a];
										echo "<option value='$levelVal'>".$levelVal."</option>";
									}
								?>
							</select>
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Description</strong></td>
						<td>
							<textarea id="descr" name="descr" cols="35" rows="3" onKeyPress="return NotCharSpecial(event)"><?php echo $descr; ?></textarea>
							<input type="hidden" name="descr2" id="descr2" value="<?php echo $descr2; ?>"/>
						</td>
					</tr>
					<tr>
						<td valign="top"><strong>Weighting</strong></td>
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
								&nbsp;&nbsp;&nbsp;* = Require
							</span>
						</td>
					</tr>
					<tr>
						<td height="5"></td>
					</tr>
				</table>
			</div>
		</form>
	</body>
	<!--END FORM=============================================================================================================-->
</html>
