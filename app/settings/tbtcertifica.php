<?php
	include "function_file/function_getsys.php";
	getSystem();
	
	$valuemenu="tbtlistcertifica.php";
	$fndmenu=intval(array_search($valuemenu,$arrmenu));
	$hal="Table Certification";
	
	if($arrmenuread[$fndmenu]!="c"){header("location:".$_SERVER["PHP_SELF"]."?menu=tbtlistcertifica.php");exit();}
	
	if ($_POST["save"]){
		$certificid=$_POST['certificid'];
		$grade=$_POST['grade'];
		$descr=$_POST['descr'];
		$validity=$_POST['validity'];
		save();
	}else{
		$certificid = getMyCookies("certificidatts");
		$sqlquery="SELECT * FROM `tbtcertifica` WHERE `certificid`='$certificid'";
		$Rquery=sql_query($sqlquery);
		while($data=sql_fetch_array($Rquery)){
			$grade=$data['grade'];
			$descr=$data['descr'];
			$validity=$data['validity'];
		}
	}
	
	function save() {
		global $keico_username;global $now;global $msg;global $certificid;global $grade;global $descr;global $updated;global $validity;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;global $num;
	
		if (getMyCookies("certificidatts")!=""){ 			
			if ($fndmenu>0){
				if($arrmenuupd[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				$keyid=getMyCookies("certificidatts");
				if(strtolower($keyid) != strtolower($certificid)) {
					cekID($certificid);
					if($num > 0) {
						echo "<script language='javascript'>alert('Certification ID has used by another certificate in list..');</script>";
						$msg="Save process fail.. Certification ID has used by another certificate in list..";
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
				if($arrmenuwrt[$fndmenu]=="c"){$authorized=1;}else{$authorized=0;}
			}else{
				$authorized=0;
			}
		
			if ($authorized==1){
				cekID($certificid);
				if($num > 0) {
					echo "<script language='javascript'>alert('Certification ID has used by another skill in list..');</script>";
					$msg="Save process fail.. Certification ID has used by another skil in list..";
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
					Log_User("Add", $hal, $certificid);
				}else{
					Log_User("Update", $hal, getMyCookies("certificidatts")." => ".$certificid);
				}
				
				echo "<script language='javascript'>alert('Save process success..'); window.location='".$_SERVER["PHP_SELF"]."?menu=tbtlistcertifica.php';</script>";
			}
		}else{
			if(empty($msg)){$msg="Save process fail.."; echo "<script language='javascript'>alert('Save process fail..');</script>";}
		}
	}
	
	function insertROW(){
		global $keico_username;global $now;global $msg;global $certificid;global $grade;global $descr;global $updated;global $validity;
		global $username;global $fndmenu;global $arrmenuupd;global $arrmenuwrt;global $hal;global $query;
		
		$query="INSERT INTO `tbtcertifica` (`certificid`, `grade`, `descr`, `updated`, `username`, `validity`) ";
		$query.="VALUES ('$certificid', '$grade', '$descr', '$now', '$keico_username', '$validity')";
	}
	
	function deleteROW($id){
		$query="delete from `tbtcertifica` where `certificid` = '$id'";
		sql_query($query);
	}
	
	function cekID($id){
		global $num;
		
		$Rquery="select * from `tbtcertifica` where `certificid` = '$id'";
		$mysql=sql_query($Rquery);
		$num=sql_num_rows($mysql);
	}
?>
<html>
<head>
<title>Table -> Education</title>
<?php echo $grabber; ?>
<script language="javascript">	
	function tanyasave(){
		var frm=document.forms["frmTable"];
		var certificid=frm.certificid.value.replace(" ","");
		var descr=frm.descr.value.replace(" ","");
		if (certificid!="" || descr!=""){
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
<p class="title_top_content">Certificate</p>
<form method="POST" name="frmTable" action="<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtcertifica.php">
  <div style="border:1px solid #CCC; width:850px; overflow:auto">
    <table width="850" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td height="30" colspan="2" class="title_in_box1">Certificate Information</td>
      </tr>
      <tr>
        <td height="5" colspan="2"></td>
      </tr>
      <tr>
        <td width="126" height="27"><strong>Certificate code</strong></td>
		<?php
		if(isset($_GET['action'])){
			if($_GET['action']=="edit"){
				$readon="readonly='readonly'";
			}else{
				$readon="";
			}
		}
		?>
        <td width="786"><input <?php echo $readon;?> type="text" name="certificid" value="<?php echo $certificid; ?>"/><span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27" valign="top"><strong>Description</strong></td>
        <td><textarea name="descr" id="descr" cols="35" rows="3"><?php echo $descr; ?></textarea>          <span style="vertical-align:top;color:#F00000">&nbsp;&nbsp;&nbsp;*</span></td>
      </tr>
      <tr>
        <td height="27"><strong>Grade</strong></td>
        <td><input name="grade" type="text" value="<?php echo $grade; ?>" maxlength="1" size="3" style="text-align:center" onKeyPress="return NumberOnly(event)">
          1-4 point</td>
      </tr>
      <tr>
        <td height="27"><strong>Validity</strong></td>
        <td><input name="validity" type="text" id="validity" style="text-align:center" onKeyPress="return NumberOnly(event)" value="<?php echo $validity; ?>" size="3" maxlength="1"> 
          year(s)</td>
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
            <input type="button" name="cancel" class="button_delete" value="Cancel" onClick="window.location='<?php echo $_SERVER["PHP_SELF"]; ?>?menu=tbtlistcertifica.php'">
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

