<?php
	include "function_file/function_getsys.php";
	getSystem();

	$valuemenu="tbrctpersinfa.php";
	$fndmenu=intval(@array_search($valuemenu,$arrmenu));
	$myurls=explode("/", $_SERVER["PHP_SELF"]);
	$uris=explode("?", $myurls[count($myurls) - 1]);
	$uri=$uris[0];
	$hal="Log Organization Applicant";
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
		// $certificate=$_POST['certificate'];
		// $descr=$_POST['descr'];
		// $weight=intval($_POST['weighting']);
		$organizationName=$_POST['organizationName'];
		$yearfr2=$_POST['yearfr2'];
		$certificate2=$_POST['certificate2'];
		$descr2=$_POST['descr2'];
		$lembagaSertifikasi=$_POST['lembagaSertifikasi'];
		$position=$_POST['Position'];
		$organizationType=$_POST['organizationType'];
		
		save();
	}else{
		$organizationName = $_GET['organizationName'];
		
		$yearfr2 = $_GET['year'];
		
		if(!empty($yearfr2) || !empty($certificate2)){
			$query="SELECT * FROM `tbrctorganizna` WHERE `empid`='$empid' and `organizationName` like 
					'%$certificate2%' and `year`='$yearfr2'";
			
			$mysql=sql_query($query);
			$r=sql_fetch_array($mysql);
			$organizationName=$r['organizationName'];
			$yearfr=$r['yearfr'];
			$position=$_POST['position'];
			$organizationType=$_POST['organizationType'];
		}
	}

	function save() {
		global $keico_username;global $now;global $empid;global $yearfr;global $certificate;global $descr;global $yearfr2;
		global $certificate2;global $descr2;global $msg;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;
	  	global $empid; global $uri; global $lembagaSertifikasi; global $bidang; global $organizationName; global $position;
		global $organizationType;
		
		if(!empty($yearfr2) || !empty($certificate2) || !empty($descr2)){			
				$query="UPDATE `tbrctorganizna` SET ";
				$query.="`organizationName`='$organizationName', `year`='$yearfr', `position`='$position', `organizationType`='$organizationType'";
				$query.="WHERE `empid`='$empid' and `organizationName` like '%$organizationName%' ";
				$query.="and `year`='$yearfr2'";
				$aktif=1;			
		}else{  			
				$query="INSERT INTO `tbrctorganizna` (`empid`, `organizationName`, `year`, `position`, `organizationType`) VALUES  ";
				$query.="('$empid', '$organizationName', '$yearfr', '$position', '$organizationType')";  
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
		<title>Recruitment -> Log Organization Employee</title>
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
		<form action="<?php echo $uri; ?>?menu=tbrctorganizationa.php" method="post" name="frmTable" onsubmit="return tanyasave();">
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
						<td height="30" colspan="2" class="title_in_box2">Organization Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="123"><strong>Organization Name</strong></td>
						<td width="713">
							<span style="border:1px solid #CCCCCC; border-top:0;">
								<input type="text" name="organizationName" value="<?php echo $organizationName;?>"/>
							</span>
							<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
							<input type="hidden" name="certificate2" id="certificate2" value="<?php echo $certificate2; ?>"/>
						</td>
					</tr>
					<tr>
						<td width="123"><strong>Position</strong></td>
						<td width="713">
							<input type="text" name="Position" id="Position" value="<?php echo $Position; ?>" style="width:300px;"/>
						</td>
					</tr>					
					<tr>
						<td width="123"><strong>Organization Type</strong></td>
						<td width="713">
							<input type="text" name="organizationType" id="organizationType" value="<?php echo $organizationType; ?>" style="width:300px;"/>
						</td>
					</tr>					
					<tr>
						<td width="123"><strong>Year</strong></td>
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