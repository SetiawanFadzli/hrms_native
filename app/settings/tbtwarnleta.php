<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistwarnleta.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Ethnic";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistwarnleta.php");exit();}
	
	if ($_POST["save"]){
		$warningletterid=$_POST['warningletterid'];
		$name=$_POST['name'];
		$max_point=$_POST['max_point'];
		$descr=$_POST['descr'];
		
		save();
	}else{
		$warningletterid = getMyCookies("warningletteridatts");
		$sqlquery="SELECT * FROM `tbtwarningletter` WHERE `warningletterid`='$warningletterid'";
		$Rquery=sql_query($sqlquery);
		
		while($data=sql_fetch_array($Rquery)){
			$name=$data['name'];
			$max_point=$data['max_point'];
			$descr=$data['descr'];
		}
	}
	
	function save() {
		global $keico_username; global $now; global $msg; global $warningletterid; global $name; global $max_point; global $descr; global $updated;
		global $username; global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $hal; global $query; global $num;
	
		if (getMyCookies("warningletteridatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("warningletteridatts");
				if(strtolower($keyid) != strtolower($warningletterid)) {
					cekID($warningletterid);
					
					if($num > 0) {
						echo "<script language='javascript'>alert('Environ ID has used by another environment in list..');</script>";
						$msg="Save process fail.. Environ ID has used by another environment in list..";
					}else{
						deleteROW($keyid);
						insertROW();
					}
				}else{					
					deleteROW($keyid);
					insertROW();
				}
				
				$aktif=1;
			}else{
				$msg="You don't have access to update data..";	
				echo "<script language='javascript'>alert('You don`t have access to update data..');</script>";
			}
		}else{  
			if ($fndmenu>0){
				if($arrmenuwrt[$fndmenu]=="c"){
					$authorized=1;
				}else{
					$authorized=0;
				}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				
				cekID($warningletterid);
				
				if($num > 0) {
					echo "<script language='javascript'>alert('Environ ID has used by another environment in list..');</script>";
					$msg="Save process fail.. Environ ID has used by another environment in list..";
				}else{
					insertROW();
					$aktif=0;
				}
			}else{
				$msg="You don't have access to write data..";	
				echo "<script language='javascript'>alert('You don`t have access to write data..');</script>";
			}
		}
		
		$hasil=sql_query($query);
		if ($hasil)  { 
			if(empty($msg)){
				if($aktif==0){
					Log_User("Add", $hal, $warningletterid);
				}else{
					Log_User("Update", $hal, getMyCookies("warningletteridatts")." => ".$warningletterid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistwarnleta.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username; global $now; global $msg; global $warningletterid; global $name; global $max_point; global $descr;global $updated;
		global $username; global $fndmenu; global $arrmenuupd; global $arrmenuwrt; global $hal; global $query;
		
		$query="INSERT INTO `tbtwarningletter` (`warningletterid`, `name`, `max_point`, `descr`, `updated`, `username`) ";
		$query.="VALUES ('$warningletterid', '$name', '$max_point', '$descr', '$now', '$keico_username')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtwarningletter` where `warningletterid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtwarningletter` where `warningletterid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Settings -> Warning Letter</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var warningletterid=frm.warningletterid.value.replace(" ","");
		var name=frm.name.value.replace(" ","");
		var max_point=frm.max_point.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (warningletterid!="" || name!="" || max_point!="" || descr!=""){
			if(confirm("Do yo want to save data ?")){
				return true;
			}else{
				return false;
			}
		}else{		
			alert('Required is empty..');
			return false;
		}
	}
</script>
</head>

<body>
<p class="title_top_content">WARNING LETTER</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtwarnleta.php">
	<div style="border:1px solid #CCC; width:850px; overflow:auto">
		<table width="850" border="0" cellspacing="2" cellpadding="2">
			<tr>
				<td height="30" colspan="2" class="title_in_box1">Warning Letter Information</td>
			</tr>
			<tr>
				<td height="5" colspan="2"></td>
			</tr>
			<tr>
				<td width="126" height="27">
					<strong>Warning Letter ID</strong>
				</td>
				<td width="786">
					<input name="warningletterid" type="text" value="<?php echo $warningletterid; ?>" readonly/>          
					<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;Auto increment</span>
				</td>
			</tr>
			<tr>
				<td height="27" valign="top">
					<strong>Name</strong>
				</td>
				<td>
					<input name="name" type="text" value="<?php echo $name;?>"/>
				</td>
			</tr>
			<tr>
				<td height="27" valign="top">
					<strong>Max Point</strong>
				</td>
				<td>
					<input name="max_point" type="text" value="<?php echo $max_point;?>"/>
				</td>
			</tr>
			<tr>
				<td height="27" valign="top">
					<strong>Warning Letter Description</strong>
				</td>
				<td>
					<textarea name="descr" id="descr" cols="35" rows="3">
						<?php echo $descr; ?>
					</textarea>
					<span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span>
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
					<input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistwarnleta.php'">
					<?php if(!empty($msg)){echo "&nbsp;&nbsp;&nbsp;$msg";}?>
					<span style="color:#F00000;font-weight:bold"><br /><br />
					&nbsp;&nbsp;&nbsp;* = Required</span>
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

