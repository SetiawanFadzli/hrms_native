<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$hal="Log Certificate Applicant";
	$empid=$_GET['id'];		
	
	$query="SELECT * FROM `tbrctpersinfa` WHERE `empid`='$empid'";
	$mysql=sql_query($query);
	
	while($r=sql_fetch_array($mysql)){
		$name=$r['firstname'];
		$name.=(!empty($r['midname']))?" ".$r['midname']:"";
		$name.=(!empty($r['lastname']))?" ".$r['lastname']:"";
	}
	
	if ($_POST['save']){
		$empid=$_POST['empid'];
		$yearfr=(!empty($_POST['yearfr']))?$_POST['yearfr']:date("Y");
		$certificate=$_POST['certificate'];
		$descr=$_POST['descr'];
		$weight=intval($_POST['weighting']);
		$yearfr2=$_POST['yearfr2'];
		$certificate2=$_POST['certificate2'];
		$descr2=$_POST['descr2'];
		$lembagaSertifikasi=$_POST['lembagaSertifikasi'];
		$bidang=$_POST['bidang'];
		
		save();
	}else{
		$certificate2 = $_GET['certificate'];
		$length=strlen($certificate2) - 1;
		$yearfr2 = $_GET['year'];
		
		if(!empty($yearfr2) || !empty($certificate2)){
			$query="SELECT * FROM `tbrctcertificatea` WHERE `empid`='$empid' and `certificate` like 
					'%$certificate2%' and `yearfr`='$yearfr2'";
			
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$certificate=$r['certificate'];
			$yearfr=$r['yearfr'];
			$descr=$r['descr'];
			$descr2=$r['descr'];
			$weight=intval($r['weighting']);
			$lembagaSertifikasi=$r['lembagaSertifikasi'];
			$bidang=$r['bidang'];
			
		}
	}

	function save() {
		global $keico_username;global $now;global $empid;global $yearfr;global $certificate;global $descr;global $yearfr2;
		global $certificate2;global $descr2;global $msg;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	  	global $empid; global $uri; global $lembagaSertifikasi; global $bidang;
		
		if(!empty($yearfr2) || !empty($certificate2) || !empty($descr2)){			
				$query="UPDATE `tbrctcertificatea` SET `updated`='$now', `username`='$keico_username',  ";
				$query.="`certificate`='$certificate', `yearfr`='$yearfr', `descr`='$descr', `lembagaSertifikasi`='$lembagaSertifikasi',`bidang`='$bidang'";
				$query.="WHERE `empid`='$empid' and `certificate` like '%$certificate2%' ";
				$query.="and `yearfr`='$yearfr2' and `descr`='$descr2'";
				$aktif=1;			
		}else{  			
				$query="INSERT INTO `tbrctcertificatea` (`empid`, `certificate`, `yearfr`, `descr`, `updated`,`username`,`lembagaSertifikasi`,`bidang`) VALUES  ";
				$query.="('$empid', '$certificate', '$yearfr', '$descr', '$now','$keico_username','$lembagaSertifikasi','$bidang')";  
				$aktif=0;			
		}
	  	
		$hasil=sql_query($query);    	  
		
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $empid);
				}else{
					Log_User("Update", $hal, $empid." | ".$certificate);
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
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Recruitment -> Log Certificate Employee</title>
		<?php echo $grabber; ?>
		<script language="javascript" type="text/javascript">
			$(function() {
				if($("#fullname").val()==""){
					$("#fullname").val(parent.document.getElementById("firstname").value);
				}
			});
			function tanyasave(){
				var empid = document.getElementById("empid").value.replace(" ","");
				var certificate = document.getElementById("certificate").value;
				var yearfr = document.getElementById("yearfr").value;
				var descr = $('#descr').val();
				var edit = "<a href='?menu=tbrctcertificatea.php&id=" + empid + "&certificate=" + certificate + "&year=" + yearfr + "' id='link_edit51'><img src='image/edit.gif' width='17' height='17' align='center' title='Edit Records' /></a>";
				var delet = "<a href='javascript:void()' onClick='deleteRCD('empid=" + empid + "&certificate=" + certificate + "&year=" + yearfr + "&descr=" + descr + "', 'certificate')' onMouseOver='this.cursor.style='pointer''><img src='image/delete.gif' width='19' height='19' align='center' title='Delete Records' /></a>";
				
				if (empid!="" && certificate != ""){
					if(confirm("Do yo want to save data ?")){
						parent.document.getElementById("Certificate").innerHTML+="<tr><td class='fieldlist' align='center'><div style='text-align:center'>" + edit + "</div></td><td class='fieldlist' align='center'><div style='text-align:center'>" + delet + "</div></td><td class='fieldvalue'>" + certificate + "</td><td class='fieldvalue'>" + yearfr + "</td><td class='fieldvalue'>" + descr + "</td></tr>";
					
					}else{
						return false;
					}
				}else{
					if(empid==""){
						document.getElementById("empid").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("empid").setAttribute("style","1px solid #CCC");
					}
					
					if(certificate==""){
						document.getElementById("certificate").setAttribute("style","border-color:#ff0000");
					}else{
						document.getElementById("certificate").setAttribute("style","1px solid #CCC");
					}
					return false;
				}
			}
	
			
		</script>
	</head>
	<!--F0RM ============================================================================================================-->
	<body>
		<p class="title_top_content">Applicant Certificate Log</p>
		<form action="<?php echo $uri; ?>?menu=tbrctcertificatea.php" method="post" name="frmTable" onsubmit="return tanyasave();">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="4" class="title_in_box1">Employee Information</td>
					</tr>
					<tr>
						<td height="5" colspan="4"></td>
					</tr>
					<tr>
						<td width="123"><strong>Applicant ID</strong></td>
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
				  <tr>
						<td height="5" colspan="4"></td>
				  </tr>
				</table>
			</div>
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box2">Certificate Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123"><strong>Certificate Name</strong></td>
						<td width="713">
							<span style="border:1px solid #CCCCCC; border-top:0;">
								<select name="certificate" id="certificate">
									<option value=""></option>
									<?php 
									$query="select * from `tbtcertifica`";
									$mysql=sql_query($query);
									  
									while($r=sql_fetch_array($mysql)){
										$comp=$r['certificid'].",".$r['descr'];
										$ya=($comp==$certificate)?"selected":"";
										echo "<option value='$comp' $ya> $comp</option>";  
									}
									?>
								</select>
							</span>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="certificate2" id="certificate2" value="<?php echo $certificate2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Institute Name</strong></td>
						<td width="713">
							<input type="text" name="lembagaSertifikasi" id="lembagaSertifikasi" value="<?php echo $lembagaSertifikasi; ?>" style="width:300px;"/>
						</td>
					</tr>					
					<tr>
						<td width="123"><strong>Sector</strong></td>
						<td width="713">
							<input type="text" name="bidang" id="bidang" value="<?php echo $bidang; ?>" style="width:300px;"/>
						</td>
					</tr>					
					<tr>
						<td width="123"><strong>Expired Year</strong></td>
						<td width="713">
							<select name="yearfr" id="yearfr">
							<?php
								for($i=1980;$i<=date("Y");$i++){
									$ya=($i==$yearfr+0)?"selected":"";	
									echo "<option value='$i' $ya> $i</option>";
								}
							?>
							</select>
							<input type="hidden" name="yearfr2" id="yearfr2" value="<?php echo $yearfr2; ?>"/>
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
						<td valign="top" style="visibility:hidden"><strong>Weighting</strong></td>
						<td>
							<select name="weighting" style="visibility:hidden">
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
							<input type="submit" name="save" id="save" class="button_add" value="Save">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold">
							<br /><br />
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
	<!--END F0RM ============================================================================================================-->
</html>