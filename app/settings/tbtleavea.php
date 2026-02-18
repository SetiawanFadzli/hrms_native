<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu	=	"tbtlistleavea.php";
	$fndmenu	=	intval(array_search($valuemenu,$arrmenu));
	$hal		=	"Table Leave";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=".$valuemenu);exit();}
	
	if($_POST["save"]){
		$leaveid	=	$_POST['leaveid'];
		$leavename	=	$_POST['leavename'];
		$maxdays	=	intval($_POST['maxdays']);
		if($maxdays<=0) $maxdays=1;
		$reduceleave=	$_POST['reduceleave'];
		$present	=	$_POST['present'];
		$payed		=	$_POST['payed'];
		$deccredit	=	$_POST['deccredit'];
		$descr		=	$_POST['descr'];
		$holiday	=	$_POST['holiday'];
		
		save();
	}else{
		$leaveid 	=	getMyCookies("leaveidatts");
		$sqlquery	=	"SELECT * FROM `tbtleavea` WHERE `leaveid`='$leaveid'";
		$Rquery		=	sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$leavename	=	$data['leavename'];
			$reduceleave=	$data['reduceleave'];
			$present	=	$data['present'];
			$maxdays	=	$data['maxdays'];
			$payed		=	$data['payed'];
			$deccredit	=	$data['deccredit'];
			$descr		=	$data['descr'];
			$holiday	=	$data['holiday'];
		}
		
		setMyCookies("leavenameatts", $leavename);
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $leaveid;global $leavename;global $maxdays;
		global $reduceleave;global $payed;global $deccredit;global $descr;global $username;global $fndmenu;
	  	global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;global $present;global $holiday;
	
		if (getMyCookies("leaveidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized	=	0;
			}
		
			if ($authorized==1){
				$keyid	=	getMyCookies("leaveidatts");
				
				if(strtolower($keyid) != strtolower($leaveid)) {
					cekID($langid);
					
					if($num > 0) {
						echo "<script language='javascript'>alert('Leave ID has used by another leave in list..');</script>";
						$msg	=	"Save process fail.. Leave ID has used by another leave in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif	=	1;
			}else{
				$msg	=	"You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){
					$authorized	=	1;
				}else{
					$authorized	=	0;
				}
			}else{
				$authorized		=	0;
			}
		
			if ($authorized==1){
				cekID($leaveid);
				
				if($num > 0) {
					echo "<script language='javascript'>alert('Leave ID has used by another leave in list..');</script>";
					$msg	=	"Save process fail.. Leave ID has used by another leave in list..";
				}else{
					insertROW();
					$aktif	=	0;
				}
			}else{
				$msg	=	"You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($query);
	  	
		if ($hasil){ 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $leaveid);
				}else{					
					$dumpid		=	getMyCookies("leaveidatts");
					$dumpname	=	getMyCookies("leavenameatts");
					
					Log_User("Update", $hal, $dumpid." => ".$leaveid);
					
					$query		=	"update `tbaleavea` set `holiday`='".$holiday."',`leaveid`='".$leaveid.",".$leavename."' where `leaveid`='".$dumpid.",".$dumpname."'";
					sql_query($query);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistleavea.php';</script>";
			}
		}else{
			if(empty($msg)){$msg	=	"Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
	  	}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $leaveid;global $leavename;global $maxdays;
		global $reduceleave;global $payed;global $deccredit;global $descr;global $username;global $fndmenu;
	  	global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;global $present; global $holiday;
		
		$query =	"INSERT INTO `tbtleavea` (`leaveid`, `leavename`, `maxdays`, `payed`, `deccredit`, ";
		$query.=	"`descr`, `reduceleave`, `present`, `updated`, `username`, `holiday`) VALUES ('$leaveid', '$leavename', ";
		$query.=	"'$maxdays', '$payed', '$deccredit', '$descr', '$reduceleave', '$present', '$now', '$keico_username', '$holiday')";
	}
	
	function deleteROW($id){
		$query	=	"delete from `tbtleavea` where `leaveid` = '$id'";
		
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery	=	"select * from `tbtleavea` where `leaveid` = '$id'";
		$mysql	=	sql_query($Rquery);
		$num	=	sql_num_rows($mysql);
	}
?>
<html>
	<head>
		<title>Table -> Leave</title>
		<?php echo $grabber; ?>
		<script language="javascript">
			function tanyasave(){
				var frm=document.forms["frmTable"];
				var leaveid=frm.leaveid.value.replace(" ","");
				var leavename=frm.leavename.value.replace(" ","");
			
				if (leaveid!="" || leavename!=""){
					if(confirm("Do yo want to save data ?")){
						return true;
					}else{
						return false;
					}
				}else{		
					alert('Require is empty..');
					return false;
				}
			}
		</script>
	</head>
	<body>
		<p class="title_top_content">Leave</p>
		<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtleavea.php">
			<div style="border:1px solid #CCC; width:850px; overflow:auto">
				<table width="850" border="0" cellspacing="2" cellpadding="2">
					<tr>
						<td height="30" colspan="2" class="title_in_box1">Leave Information</td>
					</tr>
					<tr>
						<td height="5" colspan="2"></td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Leave ID</strong></td>
						<td width="786"><input name="leaveid" type="text" value="<?php echo $leaveid; ?>" size="7" maxlength="3"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Leave Name</strong></td>
						<td width="786"><input name="leavename" type="text" value="<?php echo $leavename; ?>" size="35"/>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Max Days</strong></td>
						<td width="786"><input name="maxdays" type="text" value="<?php echo $maxdays; ?>" maxlength="2" size="3" onKeyPress="return NumberOnly(event)"> 
						  &nbsp;&nbsp;days
						</td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Reduce Leave</strong></td>
						<td width="786">
							<select name="reduceleave" id="reduceleave">
								<option value="1" <?php if ($reduceleave==1) { echo "selected"; } ?> >Yes</option>
								<option value="0" <?php if ($reduceleave==0) { echo "selected"; } ?> >No</option>
							</select>
						</td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Present</strong></td>
						<td width="786" height="27">
							<select name="present" id="present">
								<option value="1" <?php if ($present==1) { echo "selected"; } ?> >Yes</option>
								<option value="0" <?php if ($present==0) { echo "selected"; } ?> >No</option>
							</select>
						</td>
					</tr>
					<tr>
						<td width="126" height="27"><strong>Holiday</strong></td>
						<td width="786" height="27">
							<select name="holiday" id="holiday">
								<option value="1" <?php if ($holiday==1) { echo "selected"; } ?> >Yes</option>
								<option value="0" <?php if ($holiday==0) { echo "selected"; } ?> >No</option>
							</select>
						</td>
					</tr>
					<tr>
						<td height="27"><strong>Description</strong></td>
						<td height="27">
							<textarea style="margin-top:10px;" name="descr" id="descr" cols="35" rows="2"><?php echo $descr; ?></textarea>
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
						<td height="30" class="title_in_box2"></td>
					</tr>
					<tr>
						<th height="5" class="asADS" scope="row"></th>
					</tr>
					<tr>
						<td class="asADS">
							<input type="submit" name="save" class="button_add" value="Save" onClick="return tanyasave()">
							<input type="submit" name="reload" class="button_other" value="Reload">
							<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistleavea.php'">
							<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
							<span style="color:#F00000;font-weight:bold"><br /><br />
								&nbsp;&nbsp;&nbsp;* = Require
							</span>
						</td>
					</tr>
					<tr>
						<th height="5" class="asADS" scope="row"></th>
					</tr>
				</table>
			</div>
		</form>
	</body>
</html>